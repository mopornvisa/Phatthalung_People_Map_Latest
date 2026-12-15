<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EducationExport;

class EducationDashboardController extends Controller
{
    public static function riskExpression(): string
    {
        return "CASE WHEN TRY_CONVERT(INT, NULLIF(LTRIM(RTRIM(CONVERT(nvarchar(50), u.a13))), '')) = 3 THEN 3 WHEN TRY_CONVERT(INT, NULLIF(LTRIM(RTRIM(CONVERT(nvarchar(50), u.a3_1))), '')) BETWEEN 15 AND 150 AND (TRY_CONVERT(INT, NULLIF(LTRIM(RTRIM(CONVERT(nvarchar(50), u.a9_2))), '')) = 0 OR TRY_CONVERT(INT, NULLIF(LTRIM(RTRIM(CONVERT(nvarchar(50), u.a10))), '')) = 0) THEN 2 WHEN TRY_CONVERT(INT, NULLIF(LTRIM(RTRIM(CONVERT(nvarchar(50), u.a13))), '')) = 2 OR (TRY_CONVERT(INT, NULLIF(LTRIM(RTRIM(CONVERT(nvarchar(50), u.a3_1))), '')) BETWEEN 7 AND 14 AND (TRY_CONVERT(INT, NULLIF(LTRIM(RTRIM(CONVERT(nvarchar(50), u.a9_2))), '')) = 0 OR TRY_CONVERT(INT, NULLIF(LTRIM(RTRIM(CONVERT(nvarchar(50), u.a10))), '')) = 0)) THEN 1 WHEN TRY_CONVERT(INT, NULLIF(LTRIM(RTRIM(CONVERT(nvarchar(50), u.a3_1))), '')) IS NULL OR TRY_CONVERT(INT, NULLIF(LTRIM(RTRIM(CONVERT(nvarchar(50), u.a3_1))), '')) NOT BETWEEN 0 AND 150 OR TRY_CONVERT(INT, NULLIF(LTRIM(RTRIM(CONVERT(nvarchar(50), u.a13))), '')) IS NULL OR TRY_CONVERT(INT, NULLIF(LTRIM(RTRIM(CONVERT(nvarchar(50), u.a13))), '')) NOT IN (1,2,3) OR (TRY_CONVERT(INT, NULLIF(LTRIM(RTRIM(CONVERT(nvarchar(50), u.a3_1))), '')) >= 7 AND (TRY_CONVERT(INT, NULLIF(LTRIM(RTRIM(CONVERT(nvarchar(50), u.a9_2))), '')) IS NULL OR TRY_CONVERT(INT, NULLIF(LTRIM(RTRIM(CONVERT(nvarchar(50), u.a9_2))), '')) NOT IN (0,1) OR TRY_CONVERT(INT, NULLIF(LTRIM(RTRIM(CONVERT(nvarchar(50), u.a10))), '')) IS NULL OR TRY_CONVERT(INT, NULLIF(LTRIM(RTRIM(CONVERT(nvarchar(50), u.a10))), '')) NOT IN (0,1))) THEN -1 ELSE 0 END";
    }

    public static function filteredQuery(Request $request)
    {
        $request->validate([
            'tracking_status' => 'nullable|in:-1,0,1,2,3',
            'age_min' => 'nullable|integer|min:0|max:150|required_with:age_max',
            'age_max' => 'nullable|integer|min:0|max:150|required_with:age_min|gte:age_min',
        ]);
        $conn = DB::connection('sqlsrv');
        $profile = $conn->table('PPAOS93.dbo.survey_profile64')
            ->selectRaw('HC, MIN(AMP) as AMP, MIN(TMP) as TMP, MIN(district_name_thai) as district_name_thai, MIN(tambon_name_thai) as tambon_name_thai, MIN(MBNO) as MBNO, MIN(MB) as MB, MIN(MM) as MM, MIN(POSTCODE) as POSTCODE')
            ->whereNotNull('HC')->groupBy('HC');
        $query = $conn->table('PPAOS93.dbo.survey_a as u')
            ->leftJoinSub($profile, 'p', function ($join) {
                $join->on(DB::raw('LTRIM(RTRIM(p.HC))'), '=', DB::raw('LTRIM(RTRIM(u.HC))'));
            })
            ->leftJoin('PPAOS93.dbo.district as d', function ($join) {
                $join->on(DB::raw("COALESCE(NULLIF(LTRIM(RTRIM(p.AMP)), ''), NULLIF(LTRIM(RTRIM(u.AMP)), ''))"), '=', 'd.district_id');
            })
            ->leftJoin('PPAOS93.dbo.tambon as t', function ($join) {
                $join->on(DB::raw("LEFT(COALESCE(NULLIF(LTRIM(RTRIM(p.TMP)), ''), NULLIF(LTRIM(RTRIM(u.TMP)), '')), 7)"), '=', 't.tambon_id');
            });
        foreach (['survey_year'=>'survey_year','sex'=>'a4','speak_thai'=>'a9_1','read_thai'=>'a9_2','write_thai'=>'a10','education_status'=>'a13'] as $key=>$column) {
            if ($request->filled($key)) $query->where('u.'.$column, $request->input($key));
        }
        if ($request->filled('education_level')) {
            $level = (string) $request->input('education_level');
            $expr = "NULLIF(LTRIM(RTRIM(CONVERT(nvarchar(50), u.a11))), '')";
            if ($level === 'unknown') {
                $query->whereRaw("$expr IS NULL");
            } elseif ($level === 'other') {
                $query->whereRaw("$expr IS NOT NULL")
                      ->whereRaw("$expr NOT IN ('0','1','2','3','4','5','6','7','8','9')");
            } else {
                $query->whereRaw("$expr = ?", [$level]);
            }
        }
        foreach (['household_code'=>'HC','fname'=>'a2_2','lname'=>'a2_3','cid'=>'popid'] as $key=>$column) {
            if ($request->filled($key)) $query->where('u.'.$column, 'like', '%'.$request->input($key).'%');
        }
        if ($request->filled('person_search')) {
            $term = '%'.trim((string)$request->input('person_search')).'%';
            $query->where(function ($q) use ($term) {
                $q->where('u.a2_2', 'like', $term)
                  ->orWhere('u.a2_3', 'like', $term)
                  ->orWhere('u.popid', 'like', $term)
                  ->orWhereRaw("CONCAT(LTRIM(RTRIM(u.a2_2)), ' ', LTRIM(RTRIM(u.a2_3))) LIKE ?", [$term]);
            });
        }
        foreach (['district'=>'d.district_name_thai','subdistrict'=>'t.tambon_name_thai'] as $key=>$column) {
            $value = trim((string)$request->input($key, ''));
            if ($value !== '') $query->whereRaw("LTRIM(RTRIM($column)) = ?", [$value]);
        }
        if ($request->filled('age_min') && $request->filled('age_max')) {
            $min = (int)$request->age_min; $max = (int)$request->age_max;
            if ($min !== 0 || $max !== 150) {
                $query->whereRaw("TRY_CONVERT(INT, NULLIF(LTRIM(RTRIM(CONVERT(nvarchar(50), u.a3_1))), '')) BETWEEN ? AND ?", [$min,$max]);
            }
        }
        if ($request->filled('tracking_status')) {
            $query->whereRaw('('.self::riskExpression().') = ?', [(int) $request->input('tracking_status')]);
        }
        return $query;
    }

    public static function detailQuery($query)
    {
        return $query->select([
            'u.survey_year','u.HC','u.a1','u.a2_2','u.a2_3','u.popid','u.a3_1','u.a4','u.a9_1','u.a9_2','u.a10','u.a11','u.a12','u.a13','u.a13_1',
            'p.MBNO','p.MB','p.MM','p.POSTCODE',
            DB::raw(self::riskExpression().' as tracking_status'),
            DB::raw("COALESCE(NULLIF(LTRIM(RTRIM(d.district_name_thai)), ''), NULLIF(LTRIM(RTRIM(p.district_name_thai)), '')) as district_name_thai"),
            DB::raw("COALESCE(NULLIF(LTRIM(RTRIM(t.tambon_name_thai)), ''), NULLIF(LTRIM(RTRIM(p.tambon_name_thai)), '')) as tambon_name_thai")
        ])->orderByDesc('u.survey_year')->orderBy('u.HC')->orderBy('u.a1');
    }

    public function index(Request $request)
    {
        $base = self::filteredQuery($request);
        $conn = DB::connection('sqlsrv');
        $district = trim((string)$request->input('district',''));
        $subdistrict = trim((string)$request->input('subdistrict',''));
        $districtList = $conn->table('PPAOS93.dbo.district')->selectRaw('DISTINCT LTRIM(RTRIM(district_name_thai)) as district_name')->whereRaw("LTRIM(RTRIM(district_name_thai)) <> ''")->orderBy('district_name')->pluck('district_name');
        $subdistrictList = collect();
        if ($district !== '') {
            $subdistrictList = $conn->table('PPAOS93.dbo.tambon as t')->leftJoin('PPAOS93.dbo.district as d','t.district_id','=','d.district_id')->whereRaw('LTRIM(RTRIM(d.district_name_thai)) = ?',[$district])->selectRaw('DISTINCT LTRIM(RTRIM(t.tambon_name_thai)) as tambon_name')->whereRaw("LTRIM(RTRIM(t.tambon_name_thai)) <> ''")->orderBy('tambon_name')->pluck('tambon_name');
        }
        // นับแต่ละรายการสำรวจครั้งเดียว แม้เข้าเงื่อนไขหลายข้อ
        $status = self::riskExpression();
        $risk = 'CASE WHEN ('.$status.') > 0 THEN 1 ELSE 0 END';
        $metrics = 'COUNT(*) as total_people, SUM(CASE WHEN u.a9_2 = 0 THEN 1 ELSE 0 END) as cannot_read, SUM(CASE WHEN u.a10 = 0 THEN 1 ELSE 0 END) as cannot_write, SUM(CASE WHEN u.a13 = 3 THEN 1 ELSE 0 END) as dropout, SUM('.$risk.') as risk_total';
        foreach ([3=>'urgent',2=>'follow_up',1=>'watch',-1=>'unknown'] as $code=>$alias) {
            $metrics .= ', SUM(CASE WHEN ('.$status.') = '.$code.' THEN 1 ELSE 0 END) as '.$alias;
        }
        $summary = (clone $base)->selectRaw($metrics.', SUM(CASE WHEN u.a9_1 = 1 THEN 1 ELSE 0 END) as speak, SUM(CASE WHEN u.a9_2 = 1 THEN 1 ELSE 0 END) as read_ok, SUM(CASE WHEN u.a11 = 0 THEN 1 ELSE 0 END) as not_study, SUM(CASE WHEN u.a13 = 1 THEN 1 ELSE 0 END) as regular, SUM(CASE WHEN u.a13 = 2 THEN 1 ELSE 0 END) as sometimes')->first();
        $total = (int)$summary->total_people;
        $speakThai = (int)$summary->speak;
        $readThai = (int)$summary->read_ok;
        $cannotReadThai = (int)$summary->cannot_read;
        $cannotWriteThai = (int)$summary->cannot_write;
        $notStudy = (int)$summary->not_study;
        $studyRegular = (int)$summary->regular;
        $studySometimes = (int)$summary->sometimes;
        $dropout = (int)$summary->dropout;
        $trendByYear = (clone $base)->selectRaw('u.survey_year, '.$metrics)->whereNotNull('u.survey_year')->groupBy('u.survey_year')->orderBy('u.survey_year')->get();
        $districtExpr = "NULLIF(LTRIM(RTRIM(d.district_name_thai)), '')";
        $topRiskDistricts = (clone $base)->selectRaw($districtExpr.' as district, '.$metrics)->whereRaw($districtExpr.' IS NOT NULL')->groupByRaw($districtExpr)->havingRaw('SUM('.$risk.') > 0')->orderByDesc('risk_total')->orderBy('district')->limit(5)->get();
        $topRisk = $topRiskDistricts->first();
        $autoInsight = ['district'=>$topRisk->district ?? null,'risk_total'=>(int)($topRisk->risk_total ?? 0),'cannot_read'=>(int)($topRisk->cannot_read ?? 0),'cannot_write'=>(int)($topRisk->cannot_write ?? 0),'dropout'=>(int)($topRisk->dropout ?? 0),'urgent'=>(int)($topRisk->urgent ?? 0),'follow_up'=>(int)($topRisk->follow_up ?? 0),'watch'=>(int)($topRisk->watch ?? 0),'risk_rate'=>$topRisk ? round(100*$topRisk->risk_total/max(1,$topRisk->total_people),1) : 0];
        $educationLevelData = (clone $base)->selectRaw('u.a11 as code, COUNT(*) as total')->groupBy('u.a11')->get();
        $educationStatusData = (clone $base)->selectRaw('u.a13 as code, COUNT(*) as total')->whereIn('u.a13',[1,2,3])->groupBy('u.a13')->get();
        $rows = self::detailQuery(clone $base)->paginate(20)->withQueryString();
        return view('education.dashboard', compact('rows','total','speakThai','readThai','cannotReadThai','cannotWriteThai','notStudy','studyRegular','studySometimes','dropout','district','subdistrict','districtList','subdistrictList','trendByYear','topRiskDistricts','autoInsight','educationLevelData','educationStatusData'));
    }

    public function export(Request $request)
    {
        $year = $request->survey_year ?: 'ทั้งหมด';
        return Excel::download(new EducationExport($request), 'รายงานข้อมูลการศึกษา_'.$year.'.xlsx');
    }
}
