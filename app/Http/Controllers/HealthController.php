<?php

namespace App\Http\Controllers;



use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Http;

use Illuminate\Support\Facades\Cache;

use Illuminate\Pagination\LengthAwarePaginator;

use App\Exports\HealthExport;

use Maatwebsite\Excel\Facades\Excel;



class HealthController extends Controller

{

    private bool $sequentialDetails = false;

    private const HEALTH = [1=>'ปกติ',2=>'ป่วยเรื้อรังที่ไม่ติดเตียง (เช่น หัวใจ เบาหวาน)',3=>'พิการพึ่งตนเองได้',4=>'ผู้ป่วยติดเตียง/พิการพึ่งตัวเองไม่ได้'];

    private const LEVELS = ['very_hard'=>'อยู่ลำบาก','hard'=>'อยู่ยาก','good'=>'อยู่พอได้','fair'=>'อยู่ดี'];

    private const PREFIX = [1=>'นาย',2=>'นาง',3=>'นางสาว',4=>'เด็กชาย',5=>'เด็กหญิง'];



    private function fetch($endpoint, $params): array

    {

        $base = rtrim((string)config('services.pppconnext.base_url'), '/');

        $token = (string)config('services.pppconnext.token');

        if (!$base || !$token) throw new \RuntimeException('ยังไม่ได้ตั้งค่าการเชื่อมต่อ');

        $cacheKey = "ppm:health:v6:".hash("sha256", $base."|".hash("sha256",$token)."|".$endpoint."|".json_encode($params));

        return Cache::remember($cacheKey, now()->addMinutes(10), function() use($base,$token,$endpoint,$params) {

        $res = Http::withToken($token)->acceptJson()->connectTimeout(8)->timeout(90)->get($base.'/api/open/'.$endpoint,$params);

        $data = $res->json();

        if (!$res->successful() || !is_array($data) || empty($data['success'])) throw new \RuntimeException('ไม่สามารถโหลดข้อมูลต้นทางได้: HTTP '.$res->status().' endpoint '.$endpoint.' page '.($params['page']??1));

        return $data;

        });

    }



    // Fetch a small batch concurrently; cached pages are reused.
    private function fetchPages(array $params, array $pages): array
    {
        $base = rtrim((string)config('services.pppconnext.base_url'), '/');
        $token = (string)config('services.pppconnext.token');
        $endpoint = 'report-five-dimensions/detail.php';
        $out = []; $missing = []; $keys = [];
        foreach ($pages as $page) {
            $query = $params + ['page'=>$page];
            $keys[$page] = 'ppm:health:v6:'.hash('sha256',$base.'|'.hash('sha256',$token).'|'.$endpoint.'|'.json_encode($query));
            $cached = Cache::get($keys[$page]);
            if (is_array($cached)) $out[$page] = $cached;
            else $missing[$page] = $query;
        }
        if ($missing) {
            // Use sequential requests after the first pool failure in this request.
            $responses = [];
            if (!$this->sequentialDetails) {
                try {
                    $responses = Http::pool(function ($pool) use ($missing,$base,$token,$endpoint) {
                        $requests = [];
                        foreach ($missing as $page=>$query) {
                            $requests[] = $pool->as('p'.$page)->withToken($token)->acceptJson()
                                ->connectTimeout(4)->timeout(30)->get($base.'/api/open/'.$endpoint,$query);
                        }
                        return $requests;
                    });
                } catch (\Throwable $e) {
                    $this->sequentialDetails = true;
                }
            }
            foreach ($missing as $page=>$query) {
                $response = $responses['p'.$page] ?? null;
                $data = $response instanceof \Illuminate\Http\Client\Response && $response->successful() ? $response->json() : null;
                if (!is_array($data) || empty($data['success'])) {
                    $this->sequentialDetails = true;
                    \Illuminate\Support\Facades\Log::warning('Health API sequential fallback', ['page'=>$page,'status'=>$response instanceof \Illuminate\Http\Client\Response ? $response->status() : null]);
                    $data = $this->fetch($endpoint,$query);
                }
                Cache::put($keys[$page],$data,now()->addMinutes(10));
                $out[$page] = $data;
            }
        }
        return $out;
    }

    private function clean($v): string { return trim((string)$v); }

    private function area($v): string { return preg_replace('/^(อำเภอ|อ\.|ตำบล|ต\.)\s*/u','',$this->clean($v)); }

    private function key($year,$hc): string { return json_encode([$this->clean($year),$this->clean($hc)]); }

    private function nameKey($v): string { return preg_replace('/\s+/u','',$this->clean($v)); }



    private function load(Request $request, bool $export = false, ?array &$summaryOut = null, ?callable $sink = null, ?callable $progress = null): array

    {

        $year = $this->clean($request->get('survey_year')) ?: 'all';

        if ($year !== 'all' && !preg_match('/^25\d{2}$/',$year)) abort(422,'ปีไม่ถูกต้อง');

        $params = ['province_code'=>'93','year'=>$year];

         $districtList = collect();

        try { $districtList = Cache::remember('ppm_health_district_sql_v6', 3600, fn()=>DB::connection('sqlsrv')->table('dbo.survey_a')->distinct()->pluck('district_name_thai')->map(fn($v)=>$this->area($v))->filter()->unique()->sort()->values()); } catch (\Throwable $e) { report($e); }

        $district = $this->area($request->get('district'));

        if ($district !== '') {

            $areas = collect(data_get($this->fetch('report-person/summary.php',$params),'data.items',[]));

            $match = $areas->filter(fn($a)=>$this->area($a['district_name']??'')===$district);

            if ($match->count()!==1 || empty($match->first()['district_id'])) throw new \RuntimeException('ไม่พบอำเภอที่เลือก');

            $params['district_id']=$match->first()['district_id'];

        }

        $params['dim']='human';

        $summary=$this->fetch('report-five-dimensions/summary.php',$params);

        $items=collect(data_get($summary,'data.sections',[]))->flatMap(fn($s)=>$s['items']??[])->filter(fn($a)=>strtolower($a['field_name']??'')==='a6')->values();

        $items=$items->filter(fn($a)=>isset(self::HEALTH[(string)($a['field_value']??'')]) || trim((string)($a['label']??''))==='ไม่ระบุ')->values();

        $summaryOut = $items->all();

        if ($items->isEmpty()) throw new \RuntimeException('ไม่พบข้อมูลสรุปสุขภาพ');

        $rows=collect(); $issues=[];

        $localFilters = collect(['subdistrict','house_id','fname','lname','cid','prefix','sex','agey','age_range'])->contains(fn($f)=>$request->filled($f));

        $unknownOnly = $request->get('poverty') === 'ยังตรวจสอบข้อมูลไม่สำเร็จ';

        $fast = !$export && !$localFilters && !$unknownOnly;

        $offset=(max(1,(int)$request->get('page',1))-1)*20;

        $total=0;

        $subdistrictList=collect();

        if ($district !== '' && !$sink) {

            try { $subdistrictList=Cache::remember('ppm_health_tambon_v6_'.hash('sha256',$district.'|'.$year),3600,fn()=>DB::connection('sqlsrv')->table('dbo.survey_a')->where('district_name_thai',$district)->when($year!=='all',fn($q)=>$q->where('survey_year',$year))->distinct()->pluck('tambon_name_thai')->filter()->sort()->values()); } catch (\Throwable $e) { report($e); $issues[]='โหลดรายชื่อตำบลไม่สำเร็จ'; }

        }

        $planned = 0; $processed = 0; $written = 0;
        if ($progress) {
            foreach ($items as $item) {
                $health = self::HEALTH[(string)($item['field_value']??'')] ?? '';
                if ($request->filled('health') && $request->health !== ($health ?: '__NULL__')) continue;
                $level = array_search($request->get('poverty'), self::LEVELS, true);
                $planned += (int)($item[$level === false ? 'total' : $level] ?? 0);
            }
            $progress('api',0,$planned,0);
        }

        foreach ($items as $item) {

            $code=(string)($item['field_value']??'');

            if (!isset(self::HEALTH[$code]) && trim((string)($item['label']??'')) !== 'ไม่ระบุ') continue;

            $health=self::HEALTH[$code]??'';

            if ($request->filled('health') && $request->health !== ($health?:'__NULL__')) continue;

            $levels = (!$request->filled('poverty') || $unknownOnly) ? [''=>''] : self::LEVELS;

            foreach($levels as $level=>$label) {

                if (!$unknownOnly && $request->filled('poverty') && $request->poverty!==$label) continue;

                $countKey = $level === '' ? 'total' : $level;

                if (!isset($item[$countKey]) || !is_numeric($item[$countKey])) throw new \RuntimeException('ข้อมูลสรุปไม่ครบ');

                $expected=(int)$item[$countKey]; if (!$expected) continue;

                $group=collect(); $seen=0;

                $start=$total; $total+=$expected;

                if($fast && ($offset >= $total || $offset+20 <= $start)) continue;

                $from=max(0,$offset-$start); $to=min($expected,$offset+20-$start);

                $pageSize=null; $prefetched=[]; $pageCount=0;

                for($page=1;;$page++) {

                    if ($progress) $progress('api',$processed,$planned,$written);
                    $detailParams=$params+['field_name'=>'a6','field_value'=>$code,'poverty'=>$level];
                    if ($export && !$sink && $page>1) {
                        if (!isset($prefetched[$page])) $prefetched=$this->fetchPages($detailParams,range($page,min($page+3,$pageCount)));
                        $data=$prefetched[$page]; unset($prefetched[$page]);
                    } else $data=$sink ? $this->fetchExportPage($detailParams+['page'=>$page]) : $this->fetch('report-five-dimensions/detail.php',$detailParams+['page'=>$page]);

                    $list=data_get($data,'data.items'); $pages=data_get($data,'meta.total_pages');

                    if (!is_array($list)||!is_numeric($pages)||$pages<1 || (int)data_get($data,'meta.page',$page)!==$page) throw new \RuntimeException('ข้อมูลแบ่งหน้าไม่ครบ');

                    if ($page===1) {

                        $pageSize=count($list); $pageCount=(int)$pages;

                        if (!$pageSize || (int)$pages !== (int)ceil($expected/$pageSize)) throw new \RuntimeException('จำนวนหน้าไม่ตรงกับยอดสรุป');

                    }

                    if (count($list)!==min($pageSize,$expected-($page-1)*$pageSize)) throw new \RuntimeException('จำนวนรายละเอียดไม่ตรงกับยอดสรุป');

                    foreach($list as $i=>$a) {

                        if($fast && (($page-1)*$pageSize+$i<$from || ($page-1)*$pageSize+$i >= $to)) continue;

                        $full=$this->clean($a['full_name']??''); $title=''; $fname=$full; $lname='';

                        foreach(['เด็กหญิง','เด็กชาย','นางสาว','นาย','นาง'] as $prefix) { if(str_starts_with($full,$prefix)) { $title=$prefix; $fname=trim(substr($full,strlen($prefix))); break; } }

                        $parts=preg_split('/\s+/u',$fname,2); $fname=$parts[0]??''; $lname=$parts[1]??'';

                        $group->push((object)[ 'survey_Year'=>$this->normalizeYear($a['survey_year']??''), 'house_Id'=>$this->clean($a['hc']??''), 'human_Member_fname'=>$fname, 'human_Member_lname'=>$lname, 'human_Member_title'=>$title, 'human_Order'=>'', 'human_Age_y'=>'', 'human_Sex'=>'', 'human_Health'=>$health, 'poverty_level_label'=>($this->clean($a['poverty_level_label']??$label)==='พออยู่ได้' ? 'อยู่พอได้' : ($this->clean($a['poverty_level_label']??$label) ?: 'ยังตรวจสอบข้อมูลไม่สำเร็จ')), 'api_address'=>$a['address']??'', 'survey_District'=>$district, 'survey_Subdistrict'=>'', 'human_Member_cid'=>'', 'survey_Informer_phone'=>'', 'latitude'=>'', 'longitude'=>'', 'house_Number'=>'', 'village_No'=>'', 'village_Name'=>'', 'survey_Postcode'=>'', '_full_name'=>$a['full_name']??'', '_member_no'=>$a['member_no']??'']);

                    }

                    $seen += count($list);
                    $processed += count($list);
                    if ($progress) $progress('api',$processed,$planned,$written);
                    if ($sink && ($group->count() >= 1000 || $page >= (int)$pages)) {
                        if ($progress) $progress('sql',$processed,$planned,$written);
                        $this->enrich($group);
                        $filtered=$this->filterRows($group,$request);
                        $sink($filtered);
                        $written += $filtered->count();
                        if ($progress) $progress('write',$processed,$planned,$written);
                        $group=collect();
                    }
                    if ($page >= (int)$pages || ($fast && $page*$pageSize >= $to)) break;

                    if ($fast && $page===1) $page=max(1,(int)floor($from/$pageSize));

                }

                if (!$fast && ($sink ? $seen : $group->count())!==$expected) $issues[]="$label / ".($health?:'ไม่ระบุ').": สรุป $expected รายการ รายละเอียด {$group->count()} รายการ";

                if (!$sink) $rows=$rows->concat($group);

            }

        }

        if ($sink) return [$rows,$items,$districtList,$subdistrictList,$issues,0,false];
        try { $this->enrich($rows); } catch (\Throwable $e) { report($e); if (collect(['subdistrict','cid','sex','agey','age_range'])->contains(fn($f)=>$request->filled($f))) throw new \RuntimeException('ไม่สามารถตรวจสอบตัวกรอง SQL'); $issues[]='ข้อมูลเพิ่มเติมจาก SQL ไม่ครบ'; }

        if ($subdistrictList->isEmpty()) $subdistrictList=$rows->pluck('survey_Subdistrict')->filter()->unique()->sort()->values();

        $rows=$this->filterRows($rows,$request);

        return [$rows,$items,$districtList,$subdistrictList,$issues,$fast ? $total : $rows->count(),$fast];

    }



    private function filterRows($rows, Request $request)
    {
        $rows=$rows->filter(function($r) use($request){

            if ($request->get('poverty') === 'ยังตรวจสอบข้อมูลไม่สำเร็จ' && $r->poverty_level_label !== 'ยังตรวจสอบข้อมูลไม่สำเร็จ') return false;

            foreach(['house_id'=>'house_Id','fname'=>'human_Member_fname','lname'=>'human_Member_lname','cid'=>'human_Member_cid'] as $f=>$col) if($request->filled($f)&&!str_contains((string)$r->$col,$this->clean($request->get($f)))) return false;

            if($request->filled('subdistrict')&&$this->area($r->survey_Subdistrict)!==$this->area($request->subdistrict)) return false;

            if($request->filled('prefix')&&$r->human_Member_title!==(self::PREFIX[$request->prefix]??null)) return false;

            if($request->filled('sex')&&$r->human_Sex!==$request->sex) return false;

            if($request->filled('agey')&&(!is_numeric($r->human_Age_y)||(int)$r->human_Age_y!==(int)$request->agey)) return false;

            if($request->filled('age_range')) { if(!is_numeric($r->human_Age_y)) return false; $age=(int)$r->human_Age_y; $range=$request->age_range; if($range==='98+') return $age>=98; if(!preg_match('/^(\d+)-(\d+)$/',$range,$m)) return false; return $age>=(int)$m[1]&&$age<=(int)$m[2]; }

            return true;

        })->values();

        return $rows;
    }

    private function normalizeYear($value): string

    {

        $year = $this->clean($value);

        if (preg_match('/^20\d{2}$/', $year)) return (string)((int)$year + 543);

        if (preg_match('/^6\d$/', $year)) return '25'.$year;

        return $year;

    }



    // Prefer a unique value, or a strictly newer timestamp when values conflict.

    private function latestUnambiguous($records)

    {

        $records=$records->values();

        if ($records->count() <= 1) return $records->first();

        $stamp=fn($v)=>strtotime((string)($v->last_edit??$v->create_time??''));

        $first=$records->first();

        $t=$stamp($first);

        if (!$t || $records->slice(1)->contains(fn($v)=>!$stamp($v)||$stamp($v)>=$t)) return null;

        return $first;

    }



    private function enrich($rows): void

    {

        $db=DB::connection('sqlsrv'); $failed=false;
        $profileCols=['HC','survey_year','TEL','lat','lng'];
        try {
            $available=Cache::remember('ppm_health_profile_columns_v8',3600,fn()=>collect($db->select("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA='dbo' AND TABLE_NAME='survey_profile64'"))->pluck('COLUMN_NAME')->map(fn($v)=>strtolower($v))->all());
            foreach (['MBNO','MB','MM','POSTCODE','last_edit','create_time'] as $col) if(in_array(strtolower($col),$available,true)) $profileCols[]=$col;
        } catch (\Throwable $e) { report($e); }

        foreach($rows->groupBy('survey_Year') as $year=>$group) {

            if (!preg_match('/^25\d{2}$/',(string)$year)) continue;

            foreach($group->groupBy('house_Id')->chunk(300) as $batch) {

                $ids=$batch->keys()->map(fn($v)=>(string)$v)->filter(fn($v)=>$v!=='')->all(); if(!$ids) continue;

                 $members=collect(); $profiles=collect();

                try { $members=$db->table('dbo.survey_a')->whereIn('survey_year',[$year,(string)((int)$year-543),substr((string)$year,-2)])->whereIn('HC',$ids)->get(['HC','survey_year','a1','a2_1','a2_2','a2_3','a3_1','a4','popid','district_name_thai','tambon_name_thai'])->groupBy(fn($r)=>$this->clean($r->HC)); } catch (\Throwable $e) { report($e); $failed=true; }

                try { $profiles=$db->table('dbo.survey_profile64')

                    ->whereIn('HC',$ids)

                    ->whereIn('survey_year', array_values(array_unique([$year, (string)((int)$year-543), substr((string)$year,-2)])))

                    ->get($profileCols)->groupBy(fn($r)=>$this->clean($r->HC)); } catch (\Throwable $e) { report($e); $failed=true; }

                foreach($batch as $hc=>$records) foreach($records as $r) {

                    $p=$profiles->get($this->clean($hc),collect())

                        ->filter(fn($v)=>$this->normalizeYear($v->survey_year??'')===(string)$year)

                        ->sortByDesc(fn($v)=>(string)($v->last_edit??$v->create_time??''));

                    // Household data is matched by HC and survey year, independently of member matching.

                    $valid = $p->filter(function($v) {

                        return is_numeric($v->lat ?? null) && is_numeric($v->lng ?? null)

                            && abs((float)$v->lat)<=90 && abs((float)$v->lng)<=180

                            && !((float)$v->lat==0 && (float)$v->lng==0);

                    });

                    $home=$p->first(); if($home) { $r->house_Number=$home->MBNO??''; $r->village_No=$home->MB??''; $r->village_Name=$home->MM??''; $r->survey_Postcode=$home->POSTCODE??''; }

                    $point=$valid->first();

                    if($point) { $r->latitude=$point->lat; $r->longitude=$point->lng; }

                    $phones=$p->filter(fn($v)=>trim((string)($v->TEL??''))!=='');

                    $phone=$phones->first();

                    if($phone) $r->survey_Informer_phone=trim((string)$phone->TEL);

                    $m=$members->get($this->clean($hc),collect())->filter(function($m) use($r){

                        if ($this->normalizeYear($m->survey_year??'') !== $r->survey_Year) return false;

                        $name=$this->nameKey(($m->a2_2??'').' '.($m->a2_3??'')); $prefix=self::PREFIX[$m->a2_1??'']??($m->a2_1??''); $full=$this->nameKey($r->_full_name);

                        return $name!=='' && ($full===$name || $full===$this->nameKey($prefix.$name)) ;

                    });

                    if($m->count()>1 && $r->_member_no!=='') $m=$m->filter(fn($v)=>$this->clean($v->a1??'')===$this->clean($r->_member_no));

                    if($m->count()!==1) continue; $m=$m->first();

                    $r->human_Order=$m->a1??''; $r->human_Age_y=$m->a3_1??''; $r->human_Sex=[1=>'ชาย',2=>'หญิง'][$m->a4??'']??''; $r->human_Member_cid=$m->popid??''; $r->survey_District=$m->district_name_thai??$r->survey_District; $r->survey_Subdistrict=$m->tambon_name_thai??'';

                }

            }

        }

        if($failed) throw new \RuntimeException('ข้อมูล SQL Server บางส่วนไม่ครบ');

    }



    public function index(Request $request)

    {

        $total=0; $fast=false; $apiNotice=''; $apiSummary=['items'=>[],'error'=>'']; $all=collect(); $summaryOut=[]; $districtList=collect(); $subdistrictList=collect();

        try { [$all,$items,$districtList,$subdistrictList,$issues,$total,$fast]=$this->load($request, false, $summaryOut); $apiSummary['items']=$items->all(); if($issues) $apiNotice='ข้อสังเกตข้อมูล: '.implode(' / ',$issues); }

        catch(\Throwable $e) { report($e); $apiSummary['items']=$summaryOut; $apiSummary['error']='โหลดข้อมูลไม่สำเร็จหรือไม่ครบ กรุณาลองใหม่'; }

        $page=max(1,(int)$request->get('page',1)); $rows=new LengthAwarePaginator(($fast ? $all : $all->forPage($page,20))->values(),$total,20,$page,['path'=>$request->url(),'query'=>$request->query()]);

        $actionUrl=route('health.index'); $HEALTH_OPTIONS=array_values(self::HEALTH); $HEALTH_NULL_TOKEN='__NULL__'; $counts=[]; $yearList=range((int)date('Y')+543,2564);

        $filters=[]; foreach(['health','district','subdistrict','house_id','survey_year','prefix','fname','lname','cid','agey','sex','age_range'] as $f) $filters[$f]=(string)$request->get($f,'');

        return view('health',compact('rows','apiSummary','apiNotice','actionUrl','HEALTH_OPTIONS','HEALTH_NULL_TOKEN','counts','yearList','districtList','subdistrictList')+$filters);

    }

    private function fetchExportPage(array $params): array
    {
        for ($attempt=1; $attempt<=3; $attempt++) {
            try { return $this->fetch('report-five-dimensions/detail.php',$params); }
            catch (\Throwable $e) {
                if ($attempt===3) throw $e;
                sleep($attempt*2);
            }
        }
        throw new \RuntimeException('API retry failed');
    }

    public function startExport(Request $request)
    {
        $filters = $request->only(['health','district','subdistrict','house_id','survey_year','prefix','fname','lname','cid','agey','sex','age_range','poverty']);
        foreach ($filters as $value) if (!is_scalar($value) || strlen((string)$value)>500) abort(422);
        $owner = hash('sha256', $request->session()->getId());
        $id = \App\Support\HealthExportSpool::create($owner,$filters);
        return response()->json(['id'=>$id]);
    }

    public function export(Request $request)
    {
        $id = (string)$request->query('job','');
        $state = \App\Support\HealthExportSpool::read($id);
        abort_unless($state && hash_equals($state['owner'],hash('sha256',$request->session()->getId())),404);
        if ($request->query('download') === '1') {
            abort_unless($state['status']==='done',409);
            $path=\App\Support\HealthExportSpool::path($id).'/health.xlsx';
            abort_unless(is_file($path),404);
            $now = now('Asia/Bangkok');

$date = $now->format('d-m-') . ($now->year + 543);

$fileName = 'ข้อมูลสุขภาพจังหวัดพัทลุง_' . $date . '.xlsx';

return response()->download(
    $path,
    $fileName,
    [
        'Cache-Control' => 'private, no-store',
        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    ]
);
        }
        return response()->json(array_intersect_key($state,array_flip(['status','stage','processed','total','written','updated'])))->header('Cache-Control','private, no-store');
    }

    public function runExportFile(array $filters, string $file, callable $progress): void
    {
        $writer=null;
        try {
            $writer=new HealthExport($file);
            $summary=null;
            [, , , , $issues]=$this->load(Request::create('/','GET',$filters),true,$summary,fn($batch)=>$writer->append($batch),$progress);
            if ($issues) throw new \RuntimeException(implode(' / ',$issues));
            $writer->close();
        } catch (\Throwable $e) {
            if ($writer) { try {$writer->close();} catch (\Throwable $ignored) {} }
            if (is_file($file)) unlink($file);
            throw $e;
        }
    }
}
