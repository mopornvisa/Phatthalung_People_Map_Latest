@php
    $year = (string) request('year', '2569');
    if ($year !== 'all' && !preg_match('/^25\d{2}$/', $year)) $year = '2569';
    $dimLabels = ['human'=>'ทุนมนุษย์','physical'=>'ทุนกายภาพ','financial'=>'ทุนทางเศรษฐกิจ','natural'=>'ทุนธรรมชาติ','social'=>'ทุนทางสังคม'];
    $dim = (string) request('dim', 'human');
    if (!array_key_exists($dim, $dimLabels)) $dim = 'human';
    $districtId = trim((string) request('district_id', ''));
    $view = request('view') === 'detail' ? 'detail' : 'summary';
    $page = max(1, (int) request('page', 1));
    $fieldName = (string) request('field_name', '');
    $fieldValue = (string) request('field_value', '');
    $poverty = (string) request('poverty', '');
    $levels = ['very_hard'=>'อยู่ลำบาก','hard'=>'อยู่ยาก','good'=>'อยู่พอได้','fair'=>'อยู่ดี'];
    $base = rtrim((string) config('services.pppconnext.base_url', ''), '/');
    $token = (string) config('services.pppconnext.token', '');
    $error = '';
    $payload = [];
    $params = ['province_code'=>'93','year'=>$year,'dim'=>$dim];
    if ($districtId !== '') $params['district_id'] = $districtId;
    if ($view === 'detail') $params += ['field_name'=>$fieldName,'field_value'=>$fieldValue,'poverty'=>$poverty,'page'=>$page];
    $endpoint = $view === 'detail' ? 'detail.php' : 'summary.php';
    if ($base === '' || $token === '') {
        $error = 'ยังไม่ได้ตั้งค่าการเชื่อมต่อข้อมูลในระบบ';
    } else {
        try {
            $response = \Illuminate\Support\Facades\Http::withToken($token)->acceptJson()->timeout(60)
                ->get($base . '/api/open/report-five-dimensions/' . $endpoint, $params);
            if (!$response->successful()) {
                $error = 'ไม่สามารถดึงข้อมูลได้ (HTTP ' . $response->status() . ')';
            } else {
                $payload = $response->json() ?: [];
                if (!is_array($payload) || !($payload['success'] ?? false)) {
                    $error = (string) ($payload['error'] ?? 'ไม่สามารถดึงข้อมูลได้');
                }
            }
        } catch (\Throwable $e) {
            $error = 'ไม่สามารถเชื่อมต่อข้อมูลได้ กรุณาลองใหม่อีกครั้ง';
        }
    }
    $sections = data_get($payload, 'data.sections', []);
    $items = data_get($payload, 'data.items', []);
    if (!is_array($sections)) $sections = [];
    if (!is_array($items)) $items = [];
    $meta = data_get($payload, 'meta', []);
    $currentPage = max(1, (int) ($meta['page'] ?? $page));
    $totalPages = max(1, (int) ($meta['total_pages'] ?? 1));
    $fmt = fn ($n) => is_numeric($n) ? number_format((float) $n) : '-';
    $link = fn ($extra = []) => url()->current() . '?' . http_build_query(array_merge(['year'=>$year,'dim'=>$dim], $districtId !== '' ? ['district_id'=>$districtId] : [], $extra));
    $years = ['2569','2568','2567','2566','2565','2564','2563'];
@endphp
<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>ลักษณะครัวเรือนยากจนตามทุนดำรงชีพ 5 มิติ | PPM</title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
*{box-sizing:border-box}body{background:#f4f8f6;color:#243b31;font:14px Prompt,sans-serif}.wrap{max-width:1450px;margin:auto;padding:25px}.hero{padding:32px 36px;border-radius:21px;background:linear-gradient(115deg,#104b3b,#21846a);color:white}.hero h1{font-size:clamp(22px,2.4vw,30px);font-weight:700;margin:8px 0}.hero p{color:#d5f4e6;margin:0}.filter{display:flex;align-items:center;gap:14px;flex-wrap:wrap;background:#eaf6ef;border:1px solid #c9e5d6;border-left:5px solid #21846a;padding:14px 18px;border-radius:14px;margin:18px 0}.filter label{font-weight:600}.filter select{padding:9px 13px;border:1px solid #a7cdbb;border-radius:9px;background:white}.dims{display:flex;gap:9px;flex-wrap:wrap;margin:18px 0}.dim{display:inline-flex;align-items:center;gap:8px;padding:12px 17px;border:1px solid #d7e8df;background:white;color:#226e56;border-radius:12px;text-decoration:none;font-weight:600}.dim.active,.dim:hover{background:#18765e;color:white}.panel{background:white;border:1px solid #e0eae5;border-radius:17px;padding:23px;margin:17px 0;box-shadow:0 5px 20px #164c3210}.panel h2{font-size:18px;font-weight:700;color:#155b47;margin:0 0 16px}.section-title{font-weight:700;color:#215a47;font-size:15px;margin:23px 0 10px}.scroll{overflow:auto;border:1px solid #e5eee9;border-radius:12px}table{width:100%;border-collapse:collapse;min-width:750px;margin:0}th,td{padding:12px;border-bottom:1px solid #edf2ef}th{background:#eef7f2;color:#325b4c;font-weight:600}tbody tr:hover{background:#f7fbf8}.num{text-align:right;white-space:nowrap}.count{font-weight:700;color:#176b52;text-decoration:none}.count:hover{text-decoration:underline}.muted{color:#77897f}.alert-custom{background:#fff0ee;color:#9e332c;border-radius:10px;padding:13px}.btn-soft{display:inline-block;padding:8px 13px;background:#e4f4ec;color:#14674f;text-decoration:none;border-radius:9px}.pager{display:flex;justify-content:space-between;gap:12px;align-items:center;margin-top:17px}.note{font-size:12px;color:#7c8d83;margin-top:14px}.detail-modal .modal-dialog{max-width:min(1350px,96vw)}.detail-modal .modal-content{border-radius:18px;overflow:hidden}.detail-modal .modal-header{background:#f1faf5}.loading{text-align:center;padding:55px;color:#56816c}@media(max-width:700px){.wrap{padding:12px}.hero{padding:22px}.panel{padding:14px}.dim{padding:10px}.pager{flex-wrap:wrap}}
</style>
</head>
<body>
@include('layouts.topbar')
<main class="wrap">
<header class="hero"><div>PHATTHALUNG PEOPLE MAP · PPM</div><h1>ลักษณะครัวเรือนยากจนตามทุนดำรงชีพ 5 มิติ</h1><p><i class="bi bi-geo-alt me-1"></i> จังหวัดพัทลุง </p></header>
<section class="filter"><label for="surveyYear"><i class="bi bi-calendar3 me-1"></i> ปีสำรวจ</label><select id="surveyYear" onchange="location.href=this.value"><option value="{{ $link(['year'=>'all','view'=>'summary']) }}" {{ $year === 'all' ? 'selected' : '' }}>ทุกปีสำรวจ</option>@foreach($years as $y)<option value="{{ $link(['year'=>$y,'view'=>'summary']) }}" {{ $year === $y ? 'selected' : '' }}>ปี {{ $y }}</option>@endforeach</select><span class="muted"><i class="bi bi-geo-alt"></i> จังหวัดพัทลุง</span></section>
<nav class="dims" aria-label="ทุนดำรงชีพ 5 มิติ">@foreach($dimLabels as $key=>$label)<a class="dim {{ $dim === $key ? 'active' : '' }}" href="{{ $link(['dim'=>$key,'view'=>'summary']) }}">{{ $label }}</a>@endforeach</nav>
@if($error)<div class="alert-custom">{{ $error }}</div>@endif
<section class="panel">
@if($view === 'summary')
<h2><i class="bi bi-bar-chart-line me-1"></i> รายงาน{{ $dimLabels[$dim] }} จำแนกตามระดับความเป็นอยู่</h2>
@if(empty($sections))<p class="muted">ไม่พบข้อมูลสำหรับปีและมิติที่เลือก</p>@endif
@foreach($sections as $section)
<div class="section-title">{{ $section['label'] ?? $section['title'] ?? $section['name'] ?? 'รายการข้อมูล' }}</div>
<div class="scroll"><table><thead><tr><th>คุณลักษณะ</th>@foreach($levels as $levelLabel)<th class="num">{{ $levelLabel }}</th>@endforeach<th class="num">รวม</th></tr></thead><tbody>
@forelse(($section['items'] ?? []) as $item)
<tr><td>{{ $item['label'] ?? '-' }}</td>
@foreach($levels as $key=>$label)
@php $n = $item[$key] ?? 0; @endphp
<td class="num">@if(is_numeric($n) && $n > 0)<a class="count ppm-detail-trigger" data-label="{{ $item['label'] ?? '' }} · {{ $label }}" href="{{ $link(['view'=>'detail','field_name'=>$item['field_name'] ?? '', 'field_value'=>$item['field_value'] ?? '', 'poverty'=>$key,'page'=>1]) }}">{{ $fmt($n) }}</a>@else{{ $fmt($n) }}@endif</td>
@endforeach
@php $total = $item['total'] ?? 0; @endphp
<td class="num">@if(is_numeric($total) && $total > 0)<a class="count ppm-detail-trigger" data-label="{{ $item['label'] ?? '' }} · รวม" href="{{ $link(['view'=>'detail','field_name'=>$item['field_name'] ?? '', 'field_value'=>$item['field_value'] ?? '', 'poverty'=>'','page'=>1]) }}">{{ $fmt($total) }}</a>@else{{ $fmt($total) }}@endif</td></tr>
@empty<tr><td colspan="6" class="muted">ไม่พบข้อมูล</td></tr>@endforelse
</tbody></table></div>
@endforeach
@else
<a class="btn-soft mb-3" href="{{ $link(['view'=>'summary']) }}">← กลับหน้าสรุป</a>
<h2>รายละเอียดครัวเรือน · {{ $dimLabels[$dim] }} {{ $levels[$poverty] ?? 'ทุกระดับ' }}</h2>
<div class="scroll"><table><thead><tr><th>#</th><th>ปีสำรวจ</th><th>รหัสบ้าน</th><th>ชื่อ-นามสกุล</th><th>ที่อยู่</th><th>ระดับความเป็นอยู่</th></tr></thead><tbody>
@forelse($items as $item)<tr><td>{{ $item['seq'] ?? '-' }}</td><td>{{ $item['survey_year'] ?? '-' }}</td><td>{{ $item['hc'] ?? '-' }}</td><td>{{ $item['full_name'] ?? '-' }}</td><td>{{ $item['address'] ?? '-' }}</td><td>{{ $item['poverty_level_label'] ?? '-' }}</td></tr>@empty<tr><td colspan="6" class="muted">ไม่พบข้อมูล</td></tr>@endforelse
</tbody></table></div>
<div class="pager"><span>@if($currentPage>1)<a class="btn-soft" href="{{ $link(['view'=>'detail','field_name'=>$fieldName,'field_value'=>$fieldValue,'poverty'=>$poverty,'page'=>$currentPage-1]) }}">← ก่อนหน้า</a>@endif</span><span>หน้า {{ $currentPage }} / {{ $totalPages }}</span><span>@if($currentPage<$totalPages)<a class="btn-soft" href="{{ $link(['view'=>'detail','field_name'=>$fieldName,'field_value'=>$fieldValue,'poverty'=>$poverty,'page'=>$currentPage+1]) }}">ถัดไป →</a>@endif</span></div>
@endif
</section>
<p class="note">รายละเอียดรายครัวเรือนเป็นข้อมูลส่วนบุคคล ควรจำกัดสิทธิ์เข้าถึงตามบทบาทผู้ใช้งาน</p>
</main>
<div class="modal fade detail-modal" id="detailModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable"><div class="modal-content"><div class="modal-header"><h2 class="modal-title fs-5" id="detailTitle">รายละเอียดครัวเรือน</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="ปิด"></button></div><div class="modal-body" id="detailBody"></div><div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">ปิด</button></div></div></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(()=>{const el=document.getElementById('detailModal');if(!el||!window.bootstrap)return;const modal=new bootstrap.Modal(el),body=document.getElementById('detailBody'),title=document.getElementById('detailTitle');let controller;async function load(url,label,open=false){if(controller)controller.abort();controller=new AbortController();title.textContent='รายละเอียดครัวเรือน · '+label;body.innerHTML='<div class="loading"><span class="spinner-border spinner-border-sm me-2"></span>กำลังโหลดข้อมูล...</div>';if(open)modal.show();try{const res=await fetch(url,{signal:controller.signal,credentials:'same-origin',headers:{'X-Requested-With':'XMLHttpRequest'}});if(!res.ok)throw Error('HTTP '+res.status);const doc=new DOMParser().parseFromString(await res.text(),'text/html');const panel=doc.querySelector('main.wrap section.panel');if(!panel)throw Error('ไม่พบข้อมูล');body.replaceChildren(panel);body.querySelectorAll('a[href]').forEach(a=>{const u=new URL(a.href,location.href);if(u.searchParams.get('view')==='detail')a.addEventListener('click',e=>{e.preventDefault();load(u.href,label)});else if(u.searchParams.get('view')==='summary')a.remove()});body.scrollTop=0}catch(e){if(e.name!=='AbortError')body.innerHTML='<div class="alert alert-danger">โหลดข้อมูลไม่สำเร็จ กรุณาลองใหม่</div>'}}document.querySelectorAll('.ppm-detail-trigger').forEach(a=>a.addEventListener('click',e=>{e.preventDefault();load(a.href,a.dataset.label||'รายละเอียด',true)}));el.addEventListener('hidden.bs.modal',()=>{if(controller)controller.abort()})})();
</script>
</body></html>
