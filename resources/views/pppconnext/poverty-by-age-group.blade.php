@php
$years = array_map('strval', range(max(2569, (int)date('Y')+543),2563));
$year = (string) request('year', $years[0]);
if (!in_array($year,$years,true)) $year=$years[0];
$districtId = (string) request('district_id','');
$ageGroup = (string) request('age_group','');
$poverty = (string) request('poverty','');
$page = max(1,(int)request('page',1));
$detailView = request('view') === 'detail';
$ageGroups=['u7'=>'เด็กอายุต่ำกว่า 7 ปี','a7_14'=>'เด็กอายุ 7–14 ปี','a15_60'=>'วัยทำงาน 15–60 ปี','o60'=>'ผู้สูงอายุมากกว่า 60 ปี','unknown'=>'ไม่ระบุอายุ'];
$levels=['very_hard'=>['อยู่ลำบาก','#dc3434'],'hard'=>['อยู่ยาก','#df791f'],'good'=>['อยู่พอได้','#3975cf'],'fair'=>['อยู่ดี','#218a50']];
$base = rtrim((string) config('services.pppconnext.base_url', ''), '/');
$token = (string) config('services.pppconnext.token', '');
$error = '';
$fetch = function ($endpoint, $params) use ($base, $token, &$error) {
    if (!$base || !$token) { $error = 'ยังไม่ได้ตั้งค่า PPPConnext API'; return []; }
    try {
        $res = \Illuminate\Support\Facades\Http::withToken($token)->acceptJson()->timeout(120)->get($base.'/api/open/report-poverty-by-age-group/'.$endpoint.'.php', $params);
        $json = $res->json();
        if (!$res->successful() || !is_array($json) || empty($json['success'])) { $error = is_array($json) ? ($json['error'] ?? 'API ตอบกลับ HTTP '.$res->status()) : 'API ตอบกลับไม่ถูกต้อง'; return []; }
        return $json;
    } catch (\Throwable $e) { $error = 'ไม่สามารถเชื่อมต่อ API ได้'; return []; }
};

$rows=[]; $totals=[]; $items=[]; $meta=[];
if (!$detailView) {
    $summary=$fetch('summary',['province_code'=>'93','year'=>$year]);
    $rows=data_get($summary,'data.items',[]); $totals=data_get($summary,'data.totals',[]);
} else {
    if (!isset($ageGroups[$ageGroup],$levels[$poverty]) || ($districtId!=='' && !preg_match('/^93\d{2}$/',$districtId))) $error='เงื่อนไขรายละเอียดไม่ถูกต้อง';
    else {
        $args=['province_code'=>'93','year'=>$year,'age_group'=>$ageGroup,'poverty'=>$poverty,'page'=>$page];
        if ($districtId!=='') $args['district_id']=$districtId;
        $detail=$fetch('detail',$args); $items=data_get($detail,'data.items',[]); $meta=$detail['meta']??[];
    }
}
$currentPage=max(1,(int)($meta['page']??$page)); $totalPages=max(1,(int)($meta['total_pages']??1));
$link=fn($extra=[])=>url()->current().'?'.http_build_query(array_merge(['year'=>$year],$extra));
$detailArgs=['view'=>'detail','district_id'=>$districtId,'age_group'=>$ageGroup,'poverty'=>$poverty];
$fmt=fn($v)=>is_numeric($v)?number_format((float)$v):'-';
$avg=fn($v)=>is_numeric($v)?number_format((float)$v,2):'-';
$prefixes=['1'=>'นาย','2'=>'นาง','3'=>'นางสาว','4'=>'เด็กชาย','5'=>'เด็กหญิง','6'=>'พระ','7'=>'สามเณร','8'=>'ชี','9'=>'อื่นๆ'];
$prefix=fn($v)=>$prefixes[(string)$v]??($v?:'-');
$levelTotal=function($key) use ($totals,$ageGroups) { $sum=0; foreach($ageGroups as $g=>$label){$v=$totals['age_groups'][$g][$key]??null; if(!is_numeric($v)) return null; $sum+=$v;} return $sum; };
@endphp
<!doctype html>

<html lang="th">

<head>

<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">

<title>รายงานความยากจนจำแนกตามช่วงอายุ | PPM</title>

<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root{--ink:#193a35;--muted:#71857e;--green:#087b63;--mint:#e9f6f0;--line:#e4eee9;--bg:#f5f8f7}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--ink);font:14px Prompt,sans-serif}.wrap{max-width:1460px;margin:auto;padding:30px 28px 56px}
a{text-decoration:none}.hero{position:relative;overflow:hidden;border-radius:26px;background:linear-gradient(112deg,#073d36 0%,#086c59 62%,#139e7a 100%);color:white;padding:34px 38px;box-shadow:0 18px 38px rgba(6,87,68,.15)}.hero:after{content:'';position:absolute;width:360px;height:360px;right:-100px;top:-190px;border:70px solid rgba(255,255,255,.065);border-radius:50%;pointer-events:none}.hero-kicker{font-size:11px;font-weight:700;letter-spacing:2px;color:#b2f2d9}.hero h1{font-size:clamp(23px,2.35vw,34px);font-weight:700;margin:10px 0 8px;line-height:1.4}.hero p{color:#d5f3e7;margin:0;font-size:13px}.hero-inner{position:relative;z-index:1;display:flex;align-items:center;justify-content:space-between;gap:22px}.hero-symbol{width:78px;height:78px;display:grid;place-items:center;border:1px solid #ffffff42;border-radius:23px;background:#ffffff18;font-size:37px;flex-shrink:0}
.ppm-year-filter{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin:22px 0 24px;padding:18px 22px;background:#fff;border:1px solid var(--line);border-radius:19px;box-shadow:0 5px 20px #173d2b08}.ppm-year-heading{display:flex;align-items:center;gap:13px}.ppm-year-icon{display:grid;place-items:center;width:45px;height:45px;border-radius:14px;background:var(--mint);color:var(--green);font-size:20px}.ppm-year-label{font-size:15px;font-weight:700}.ppm-year-subtitle{font-size:12px;color:var(--muted);margin-top:3px}.ppm-year-actions{display:flex;align-items:center;gap:15px;flex-wrap:wrap}.ppm-year-actions select{font:600 14px Prompt,sans-serif;padding:11px 42px 11px 15px;min-width:172px;color:#17644f;background:#f7fbf9;border:1px solid #cce5da;border-radius:11px;cursor:pointer}.ppm-year-actions select:focus{outline:3px solid #9de0c4}.ppm-year-scope{font-size:12px;color:#5b786c;background:#f0f6f3;border-radius:20px;padding:9px 13px}
.section-heading{display:flex;justify-content:space-between;align-items:center;gap:12px;margin:30px 0 14px}.section-heading h2{font-size:19px;font-weight:700;margin:0}.section-heading p{font-size:12px;color:var(--muted);margin:5px 0 0}.section-tag{color:#08765f;background:#e5f5ee;border-radius:30px;padding:8px 12px;font-size:11px;font-weight:700}
.ppm-cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:15px;margin:0 0 24px}.ppm-card{background:white;border:1px solid var(--line);border-radius:19px;padding:22px 23px;position:relative;overflow:hidden;box-shadow:0 6px 20px #173d2b08;transition:transform .2s,box-shadow .2s}.ppm-card:hover{transform:translateY(-3px);box-shadow:0 12px 28px #173d2b13}.ppm-card:before{content:'';position:absolute;top:0;left:0;bottom:0;width:4px;background:var(--accent,#0b8b70)}.ppm-card:nth-child(2){--accent:#4d93bd}.ppm-card:nth-child(3){--accent:#dd7e59}.ppm-card:nth-child(4){--accent:#e4ae47}.ppm-card:nth-child(5){--accent:#6b9d83}.ppm-card:nth-child(6){--accent:#8a8fc2}.metric-top{display:flex;align-items:center;justify-content:space-between;gap:10px}.metric-label{font-size:13px;color:#5f746b;font-weight:500}.metric-icon{width:39px;height:39px;border-radius:12px;background:color-mix(in srgb,var(--accent,#0b8b70) 12%,white);color:var(--accent,#0b8b70);display:grid;place-items:center;font-size:18px}.ppm-card strong{display:block;font-size:clamp(25px,2.7vw,35px);color:#173f34;line-height:1.35;margin:15px 0 2px;font-weight:700;font-variant-numeric:tabular-nums}.ppm-card small{color:#82958b;font-size:12px}
.panel{background:white;border:1px solid var(--line);border-radius:21px;padding:24px;margin:18px 0;box-shadow:0 6px 22px #173d2b08}.panel h2{font-size:18px;font-weight:700;margin:0 0 16px}.panel-head{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:18px}.panel-head h2{margin:0}.panel-sub{font-size:12px;color:var(--muted);margin-top:5px}.panel-head-icon{width:43px;height:43px;border-radius:13px;display:grid;place-items:center;background:#e9f6f0;color:var(--green);font-size:21px}.scroll{overflow:auto;border:1px solid #e5eee9;border-radius:13px}table{width:100%;min-width:880px;border-collapse:collapse;margin:0}th,td{padding:14px 15px;text-align:left;border-bottom:1px solid #edf2ef;white-space:nowrap}th{background:#f1f7f4;color:#4b7060;font-weight:600;font-size:12px}tbody tr:last-child td{border-bottom:0}tbody tr:hover{background:#f6fbf8}td.num,th.num{text-align:right;font-variant-numeric:tabular-nums}.ppm-btn{display:inline-flex;align-items:center;gap:6px;border:0;background:#e5f5ed;color:#096e54;padding:9px 14px;border-radius:10px;font-weight:600;transition:.2s}.ppm-btn:hover{background:#087b63;color:#fff}.back{margin-bottom:17px}.pager{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-top:18px;color:#5c766a}.ppm-alert{margin-top:15px;background:#fff1ee;border:1px solid #f4d5cf;color:#a4342c;padding:14px 18px;border-radius:12px}.id{font-variant-numeric:tabular-nums}.note{font-size:11px;color:#84948b;margin-top:18px;line-height:1.8}.ppm-detail-modal .modal-dialog{max-width:min(1450px,96vw)}.ppm-detail-modal .modal-content{border:0;border-radius:20px;overflow:hidden;box-shadow:0 24px 75px #0a2e2740}.ppm-detail-modal .modal-header{padding:20px 26px;background:#f3faf6;border-bottom:1px solid #e2eee7}.ppm-detail-modal .modal-title{font-weight:700;color:#145d49}.ppm-detail-modal .modal-body{padding:24px;min-height:160px}.ppm-detail-modal .modal-body .panel{padding:0;margin:0;border:0;box-shadow:none}.ppm-detail-modal .modal-footer{border-top:1px solid #e6eee9}.ppm-loading{text-align:center;padding:65px 10px;color:#4d7665}
@media(max-width:850px){.ppm-cards{grid-template-columns:repeat(2,minmax(0,1fr))}.hero-symbol{display:none}}@media(max-width:600px){.wrap{padding:14px 12px 35px}.hero{padding:25px 22px;border-radius:19px}.hero h1{font-size:22px}.ppm-year-filter{padding:14px;gap:13px}.ppm-year-actions{width:100%;justify-content:space-between}.ppm-year-actions select{min-width:145px}.ppm-cards{gap:10px}.ppm-card{padding:16px}.ppm-card strong{font-size:24px}.metric-icon{width:33px;height:33px}.panel{padding:15px}.pager{flex-wrap:wrap}.ppm-detail-modal .modal-body{padding:12px}.section-heading{align-items:flex-start}.section-tag{display:none}}

/* Export progress dialog */
.ppm-export-overlay{position:fixed;inset:0;z-index:20000;background:rgba(11,38,31,.55);display:flex;align-items:center;justify-content:center;padding:18px;backdrop-filter:blur(5px)}
.ppm-export-dialog{position:relative;width:min(450px,100%);background:#fff;border-radius:22px;padding:30px;box-shadow:0 28px 85px #0c302b45;text-align:center;color:#1c4538}
.ppm-export-symbol{height:64px;width:64px;margin:0 auto 17px;display:grid;place-items:center;border-radius:20px;background:#e3f6ed;color:#138266;font-size:32px}
.ppm-export-title{font-size:20px;font-weight:700;margin:0 0 8px}.ppm-export-message{font-size:13px;color:#6a8076;margin:0 0 20px;line-height:1.8}
.ppm-export-track{height:10px;border-radius:20px;background:#e8f1ec;overflow:hidden}.ppm-export-fill{height:100%;width:0;background:linear-gradient(90deg,#16926e,#4fbc91);transition:width .25s ease;border-radius:20px}
.ppm-export-meta{display:flex;justify-content:space-between;gap:12px;margin-top:9px;color:#658276;font-size:12px}.ppm-export-percent{font-weight:700;color:#128064}
.ppm-export-x{position:absolute;top:13px;right:14px;width:34px;height:34px;display:grid;place-items:center;border:0;border-radius:50%;background:#f1f5f3;color:#48685b;font-size:23px;line-height:1;cursor:pointer}.ppm-export-x:hover{background:#ffe8e6;color:#a33b32}.ppm-export-close{margin-top:22px;border:0;border-radius:10px;background:#177c61;color:white;padding:10px 22px;font:600 13px Prompt,sans-serif;cursor:pointer}

@media(min-width:1200px){.ppm-cards{grid-template-columns:repeat(6,minmax(0,1fr));gap:12px}.ppm-card{padding:17px 14px}.ppm-card strong{font-size:clamp(22px,2vw,30px)}}
.ppm-card:nth-child(1){--accent:#8059b0} .ppm-card:nth-child(2){--accent:#078e80} .ppm-card:nth-child(3){--accent:#dc3434}.ppm-card:nth-child(4){--accent:#df791f}.ppm-card:nth-child(5){--accent:#3975cf}.ppm-card:nth-child(6){--accent:#218a50}
.ppm-card{background:color-mix(in srgb,var(--accent) 7%,white);border-color:color-mix(in srgb,var(--accent) 25%,white)}.metric-label{color:#30443e;font-weight:600}.scroll tbody tr:nth-child(even){background:#f5f9f7}.scroll td.num{font-weight:600}.scroll table th{white-space:nowrap}
</style>


<style>
.ppm-table-tools{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin:15px 0}
.ppm-search-box{display:flex;align-items:center;gap:9px;min-width:230px;max-width:410px;flex:1;background:#fff;border:1px solid #d8e9e1;border-radius:12px;padding:0 13px;color:#28735e}
.ppm-search-box:focus-within{border-color:#169577;box-shadow:0 0 0 3px #16a0851a}
.ppm-search-box input{width:100%;height:42px;border:0;outline:0;background:transparent;font:inherit;color:#1a493d}
.ppm-table-actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.ppm-export-btn{display:inline-flex;align-items:center;gap:8px;border:1px solid #b9decf;border-radius:11px;padding:10px 15px;background:#e7f7ef;color:#146c52;font:600 13px Prompt,sans-serif;cursor:pointer}
.ppm-export-btn:hover{background:#d1efe1}
.ppm-search-count{color:#70877b;font-size:12px}
.ppm-no-results{padding:20px;color:#70877b;text-align:center}
@media(max-width:650px){.ppm-table-tools{align-items:stretch}.ppm-search-box{max-width:none;flex-basis:100%}}
</style>
<style>.compare-tabs{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin:20px 0}.compare-tab{padding:16px;text-align:center;background:white;border:1px solid #d8e9e1;border-radius:14px;color:#17644f;font-weight:600}.compare-tab.active{background:#087b63;color:white}.compare-legend{display:flex;gap:22px;flex-wrap:wrap;font-size:12px;margin-bottom:12px;color:#60776d}.matched{color:#087b63;font-weight:700}.exclusion{color:#b45d20;font-weight:700}.ppm-detail-trigger{text-decoration:underline}.pair-head{text-align:center;background:#dcefe6;border-left:2px solid white}.compare-scroll th,.compare-scroll td{white-space:nowrap}.compare-scroll tbody tr:nth-child(even){background:#f5f9f7}.compare-scroll table{width:max-content;min-width:100%}.compare-scroll td:nth-child(3),.compare-scroll th:first-child:nth-last-child(n+4){font-weight:600}@media(max-width:700px){.compare-tabs{grid-template-columns:1fr}}</style><style>.age-table th,.age-table td{padding:10px 12px;text-align:center}.age-table th{border:1px solid #e0ebe5}.age-table td{border-right:1px solid #edf2ef}.age-table th:nth-child(3),.age-table td:nth-child(3){text-align:left}.age-table .pair-head{text-align:center}.age-table tfoot{background:#e3f3eb;font-weight:700}.age-table a{font-weight:700;text-decoration:underline}.age-table .zero{color:#9aa9a2}</style></head>

<body>

@include('layouts.topbar')

<main class="wrap">
<header class="hero"><div class="hero-inner"><div><div class="hero-kicker">PHATTHALUNG PEOPLE MAP / PPM</div><h1>รายงานความยากจนจำแนกตามช่วงอายุ</h1><p><i class="bi bi-geo-alt me-1"></i> จังหวัดพัทลุง </p></div><div class="hero-symbol"><i class="bi bi-bar-chart-line"></i></div></div></header>
<section class="ppm-year-filter"><div class="ppm-year-heading"><span class="ppm-year-icon"><i class="bi bi-calendar3"></i></span><div><div class="ppm-year-label">ปีสำรวจ</div><div class="ppm-year-subtitle">เลือกปีที่ต้องการแสดงข้อมูล</div></div></div><div class="ppm-year-actions"><select id="ppmSurveyYear" onchange="location.href=this.value" aria-label="ปีสำรวจ">@foreach($years as $y)<option value="{{ $link(['year'=>$y]) }}" @selected($year===$y)>ปี {{ $y }}</option>@endforeach</select><span class="ppm-year-scope">ภาพรวม 11 อำเภอ</span></div></section>

@if(!$detailView && !$error && count($rows))
<div class="ppm-cards">
@foreach([['ครัวเรือน',$fmt($totals['family_count']??null),'ครัวเรือน','house-door'],['สมาชิกทั้งหมด',$fmt($totals['person_count']??null),'คน','people'],['อยู่ลำบาก',$fmt($levelTotal('very_hard')),'คน','exclamation-circle'],['อยู่ยาก',$fmt($levelTotal('hard')),'คน','person'],['อยู่พอได้',$fmt($levelTotal('good')),'คน','person-check'],['อยู่ดี',$fmt($levelTotal('fair')),'คน','check-circle']] as $card)
<div class="ppm-card"><div class="metric-top"><span class="metric-label">{{ $card[0] }}</span><span class="metric-icon"><i class="bi bi-{{ $card[3] }}"></i></span></div><strong>{{ $card[1] }}</strong><small>{{ $card[2] }}</small></div>
@endforeach
</div>
@endif
<section class="panel">
@if($error)<div class="ppm-alert">{{ $error }}</div>@endif
@if(!$detailView)
<div class="panel-head"><div><h2>รายงานความยากจนจำแนกตามช่วงอายุ รายอำเภอ</h2><div class="panel-sub">ปี {{ $year }} · คลิกจำนวนคนที่มากกว่า 0 เพื่อดูรายละเอียด</div></div><span class="panel-head-icon"><i class="bi bi-table"></i></span></div>
<div class="scroll compare-scroll age-table"><table><thead><tr>@foreach(['#','จังหวัด','อำเภอ','ครัวเรือน','คน','อายุเฉลี่ย'] as $h)<th rowspan="2">{{ $h }}</th>@endforeach @foreach($ageGroups as $label)<th colspan="4" class="pair-head">{{ $label }}</th>@endforeach</tr><tr>@foreach($ageGroups as $label)@foreach($levels as $level)<th style="color:{{ $level[1] }}" data-export="{{ $label.' '.$level[0] }}">{{ $level[0] }}</th>@endforeach @endforeach</tr></thead><tbody>
@forelse($rows as $row)
<tr><td>{{ $loop->iteration }}</td><td>พัทลุง</td><td>{{ $row['district_name']??'-' }}</td><td>{{ $fmt($row['family_count']??null) }}</td><td>{{ $fmt($row['person_count']??null) }}</td><td>{{ $avg($row['avg_age']??null) }}</td>
@foreach($ageGroups as $g=>$label)@foreach($levels as $k=>$level)
@php $v=$row['age_groups'][$g][$k]??0; @endphp
<td>@if($v>0 && !empty($row['district_id']))<a class="ppm-detail-trigger" style="color:{{ $level[1] }}" data-district="{{ ($row['district_name']??'').' · '.$label.' · '.$level[0] }}" href="{{ $link(['view'=>'detail','district_id'=>$row['district_id'],'age_group'=>$g,'poverty'=>$k,'page'=>1]) }}">{{ $fmt($v) }}</a>@else <span class="zero">{{ $fmt($v) }}</span>@endif</td>
@endforeach @endforeach</tr>
@empty<tr><td colspan="26">ไม่พบข้อมูล</td></tr>@endforelse
</tbody>
@if(count($rows) && count($totals))<tfoot><tr><td></td><td>พัทลุง</td><td>รวมทั้งจังหวัด</td><td>{{ $fmt($totals['family_count']??null) }}</td><td>{{ $fmt($totals['person_count']??null) }}</td><td>{{ $avg($totals['avg_age']??null) }}</td>@foreach($ageGroups as $g=>$label)@foreach($levels as $k=>$level)@php $v=$totals['age_groups'][$g][$k]??0; @endphp<td>@if($v>0)<a class="ppm-detail-trigger" style="color:{{ $level[1] }}" data-district="{{ 'รวมทั้งจังหวัด · '.$label.' · '.$level[0] }}" href="{{ $link(['view'=>'detail','district_id'=>'','age_group'=>$g,'poverty'=>$k,'page'=>1]) }}">{{ $fmt($v) }}</a>@else {{ $fmt($v) }} @endif</td>@endforeach @endforeach</tr></tfoot>@endif
</table></div>
@else
<a class="ppm-btn back" href="{{ $link() }}">ย้อนกลับ</a><div class="panel-head"><div><h2>รายละเอียดสมาชิก · {{ $districtId===''?'รวมทั้งจังหวัด':'รหัสอำเภอ '.$districtId }}</h2><div class="panel-sub">{{ $ageGroups[$ageGroup]??'-' }} · {{ $levels[$poverty][0]??'-' }} · ปี {{ $year }}</div></div></div>
<div class="scroll"><table><thead><tr>@foreach(['#','ปี','รหัสบ้าน','ลำดับสมาชิก','คำนำหน้า','ชื่อ','สกุล','ที่อยู่','อายุ','สถานะ'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead><tbody>@forelse($items as $item)<tr>@foreach(['seq','survey_year','hc','member_no','prefix','member_name','member_surname','address','age','poverty_level_label'] as $k)<td>{{ $k==='prefix'?$prefix($item[$k]??''):($item[$k]??'-') }}</td>@endforeach</tr>@empty<tr><td colspan="10">ไม่พบข้อมูล</td></tr>@endforelse</tbody></table></div>
<div class="pager"><span>@if($currentPage>1)<a class="ppm-btn" href="{{ $link($detailArgs+['page'=>$currentPage-1]) }}">ก่อนหน้า</a>@endif</span><span>หน้า {{ $currentPage }} / {{ $totalPages }}</span><span>@if($currentPage<$totalPages)<a class="ppm-btn" href="{{ $link($detailArgs+['page'=>$currentPage+1]) }}">ถัดไป</a>@endif</span></div>
@endif
</section><p class="note">ข้อมูลจาก PPPConnext · ไม่แสดงเลขบัตรประชาชน · จำกัดสิทธิ์เข้าถึงข้อมูลรายบุคคล</p></main>
<div class="modal fade ppm-detail-modal" id="ppmDetailModal" tabindex="-1" aria-labelledby="ppmModalTitle" aria-hidden="true">

  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

    <div class="modal-content">

      <div class="modal-header">

        <div><small class="text-muted">PPPConnext · รายละเอียดสมาชิก</small><h2 class="modal-title fs-5" id="ppmModalTitle">ข้อมูลรายอำเภอ</h2></div>

        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="ปิด"></button>

      </div>

      <div class="modal-body" id="ppmModalBody" aria-live="polite"></div>

      <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">ปิดหน้าต่าง</button></div>

    </div>

  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

(() => {

  const modalEl = document.getElementById('ppmDetailModal');

  if (!modalEl || !window.bootstrap) return;

  const modal = new bootstrap.Modal(modalEl);

  const body = document.getElementById('ppmModalBody');

  const title = document.getElementById('ppmModalTitle');

  let controller;

  async function showDetail(url, district, open = false) {

    if (controller) controller.abort();

    controller = new AbortController();

    title.textContent = 'รายละเอียดสมาชิก · ' + district;

    body.innerHTML = '<div class="ppm-loading"><span class="spinner-border spinner-border-sm me-2"></span>กำลังโหลดข้อมูล...</div>';

    if (open) modal.show();

    try {

      const res = await fetch(url, { signal: controller.signal, credentials: 'same-origin', headers: {'X-Requested-With':'XMLHttpRequest'} });

      if (!res.ok) throw new Error('HTTP ' + res.status);

      const doc = new DOMParser().parseFromString(await res.text(), 'text/html');

      const panel = doc.querySelector('main.wrap section.panel');

      if (!panel) throw new Error('ไม่พบตารางรายละเอียด');

      panel.dataset.exportUrl = url;
      body.replaceChildren(panel);

      body.querySelectorAll('a[href]').forEach(a => {

        const u = new URL(a.href, location.href);

        if (u.searchParams.get('view') === 'detail') {

          a.addEventListener('click', e => { e.preventDefault(); showDetail(u.href, district); });

        } else if (!u.searchParams.get('view') || u.searchParams.get('view') === 'summary') {

          a.remove();

        }

      });

      body.scrollTop = 0;

    } catch (err) {

      if (err.name === 'AbortError') return;

      body.innerHTML = '<div class="alert alert-danger">โหลดข้อมูลไม่สำเร็จ กรุณาลองอีกครั้ง</div>';

    }

  }

  document.querySelectorAll('.ppm-detail-trigger').forEach(a => a.addEventListener('click', e => {

    e.preventDefault();

    showDetail(a.href, a.dataset.district || 'ไม่ระบุอำเภอ', true);

  }));

  modalEl.addEventListener('hidden.bs.modal', () => { if (controller) controller.abort(); });

})();

</script>


<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script>
/* Search loaded rows and export real Excel (.xlsx) files. */
(function () {
  function showExportProgress(onCancel) {
    const overlay = document.createElement('div');
    overlay.className = 'ppm-export-overlay';
    overlay.setAttribute('role','dialog');
    overlay.setAttribute('aria-modal','true');
    overlay.setAttribute('aria-label','ความคืบหน้าการส่งออก Excel');
    overlay.innerHTML = `<div class="ppm-export-dialog">
      <button type="button" class="ppm-export-x" aria-label="ยกเลิกการส่งออก" title="ยกเลิกการส่งออก">&times;</button>
      <div class="ppm-export-symbol"><i class="bi bi-file-earmark-excel"></i></div>
      <h3 class="ppm-export-title">กำลังเตรียมไฟล์ Excel</h3>
      <p class="ppm-export-message" aria-live="polite">กำลังรวบรวมข้อมูล กรุณารอสักครู่...</p>
      <div class="ppm-export-track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><div class="ppm-export-fill"></div></div>
      <div class="ppm-export-meta"><span class="ppm-export-step">กำลังเริ่มต้น...</span><span class="ppm-export-percent">0%</span></div>
      <button type="button" class="ppm-export-close" style="display:none">ปิด</button>
    </div>`;
    document.body.appendChild(overlay);
    const title = overlay.querySelector('.ppm-export-title');
    const message = overlay.querySelector('.ppm-export-message');
    const step = overlay.querySelector('.ppm-export-step');
    const percent = overlay.querySelector('.ppm-export-percent');
    const fill = overlay.querySelector('.ppm-export-fill');
    const track = overlay.querySelector('.ppm-export-track');
    const close = overlay.querySelector('.ppm-export-close');
    const remove = () => overlay.remove();
    const x = overlay.querySelector('.ppm-export-x');
    x.addEventListener('click', () => { onCancel(); remove(); });
    close.addEventListener('click',remove);
    return {
      update(value, detail, description) {
        const n = Math.min(100,Math.max(0,Math.round(value)));
        fill.style.width=n+'%'; percent.textContent=n+'%'; track.setAttribute('aria-valuenow',String(n));
        step.textContent=detail; if(description) message.textContent=description;
      },
      success(rows) {
        x.style.display='none';
        this.update(100,'ส่งออกสำเร็จ','จัดเตรียมไฟล์ Excel จำนวน '+rows.toLocaleString('th-TH')+' รายการเรียบร้อยแล้ว');
        title.textContent='สร้างไฟล์ Excel สำเร็จ';
        overlay.querySelector('.ppm-export-symbol').innerHTML='<i class="bi bi-check-circle-fill"></i>';
        close.style.display='inline-block'; close.focus();
      },
      error(reason) {
        x.style.display='none';
        title.textContent='ส่งออก Excel ไม่สำเร็จ';
        message.textContent=reason+' — ไม่มีการส่งออกไฟล์ที่ข้อมูลไม่ครบ';
        step.textContent='เกิดข้อผิดพลาด';
        overlay.querySelector('.ppm-export-symbol').innerHTML='<i class="bi bi-exclamation-triangle-fill"></i>';
        close.style.display='inline-block'; close.focus();
      }
    };
  }
  function attachTools(panel) {
    if (!panel || panel.querySelector('.ppm-table-tools')) return;
    const table = panel.querySelector('.scroll table');
    if (!table) return;
    const scroll = table.closest('.scroll');
    const bar = document.createElement('div');
    bar.className = 'ppm-table-tools';
    bar.innerHTML = '<label class="ppm-search-box"><i class="bi bi-search"></i><input type="search" aria-label="ค้นหาข้อมูลในตาราง" placeholder="ค้นหาอำเภอ ชื่อ รหัสบ้าน หรือข้อมูลในตาราง..."></label><div class="ppm-table-actions"><span class="ppm-search-count" aria-live="polite"></span><button type="button" class="ppm-export-btn"><i class="bi bi-file-earmark-excel"></i> Export Excel</button></div>';
    scroll.before(bar);
    const input = bar.querySelector('input');
    const count = bar.querySelector('.ppm-search-count');
    const rows = [...table.querySelectorAll('tbody tr')].filter(tr => tr.querySelectorAll('td').length > 1);
    function visibleRows() { return rows.filter(tr => !tr.hidden); }
    function update() {
      const term = input.value.trim().toLocaleLowerCase('th');
      rows.forEach(tr => {
        tr.hidden = !!term && !tr.textContent.toLocaleLowerCase('th').includes(term);
      });
      count.textContent = 'แสดง ' + visibleRows().length.toLocaleString('th-TH') + ' / ' + rows.length.toLocaleString('th-TH') + ' รายการ';
    }
    input.addEventListener('input', update);
    update();
    bar.querySelector('button').addEventListener('click', async () => {
      if (!window.XLSX) {
        alert('ไม่สามารถโหลดเครื่องมือ Excel ได้ กรุณาตรวจสอบอินเทอร์เน็ต');
        return;
      }
      const button = bar.querySelector('button');
      const oldLabel = button.innerHTML;
      button.disabled = true;
      const exportController = new AbortController();
      const ensureActive = () => { if (exportController.signal.aborted) throw new DOMException('ยกเลิกการส่งออก', 'AbortError'); };
      const progress = showExportProgress(() => exportController.abort());
      await new Promise(resolve => requestAnimationFrame(resolve));
      try {
        ensureActive();
        const headers = [...table.querySelectorAll('thead th')].filter(th => th.colSpan === 1).map(th => th.dataset.export || th.innerText.trim());
        const exportIndexes = headers.map((h, i) => ({h, i})).filter(x => x.h !== 'รายละเอียด');
        const data = [exportIndexes.map(x => x.h)];
        // Search export uses only matching rows on the current page.
        const searchTerm = input.value.trim().toLocaleLowerCase('th');
        const appendRows = sourceTable => {
          [...sourceTable.querySelectorAll('tbody tr')].forEach(tr => {
            const cells = [...tr.querySelectorAll('td')];
            if (cells.length <= 1) return;
            if (searchTerm && !tr.textContent.toLocaleLowerCase('th').includes(searchTerm)) return;
            data.push(exportIndexes.map(x => {
              const value = (cells[x.i]?.textContent ?? '').trim();
              // Preserve household and citizen identifiers as text.
              const identifier = /รหัส|บัตร|เลข|ลำดับ|^#|^ปี$|ที่อยู่|ชื่อ|อำเภอ|ระดับ/.test(x.h);
              if (!identifier && /^-?\d{1,3}(?:,\d{3})*(?:\.\d+)?$/.test(value)) {
                return Number(value.replace(/,/g, ''));
              }
              return value;
            }));
          });
        };
        const inDetail = !!panel.closest('.modal') || new URL(location.href).searchParams.get('view') === 'detail';
        if (searchTerm) {
          // Export exactly the currently displayed search matches; do not fetch other pages.
          // Server-side API search is required to search across all database pages.
          progress.update(65, 'กำลังเตรียมเฉพาะผลการค้นหา', 'ส่งออกเฉพาะรายการที่ตรงกับคำค้นหาบนหน้าจอ โดยไม่โหลดข้อมูลหน้าอื่น');
          appendRows(table);
          progress.update(90, 'คัดกรองผลการค้นหาเรียบร้อย');
        } else if (inDetail) {
          // The API is paginated. Retrieve all pages automatically, without changing the UI.
          const pageText = panel.querySelector('.pager')?.textContent || '';
          const match = pageText.match(/หน้า\s*([\d,]+)\s*\/\s*([\d,]+)/);
          if (!match && panel.querySelector('.pager')) throw new Error('ไม่สามารถอ่านจำนวนหน้าทั้งหมดจาก API ได้');
          const current = match ? Number(match[1].replace(/,/g, '')) : 1;
          const total = match ? Number(match[2].replace(/,/g, '')) : 1;
          if (!Number.isSafeInteger(total) || total < 1 || total > 100000) throw new Error('จำนวนหน้าข้อมูลไม่ถูกต้อง');
          const pageUrl = panel.querySelector('.pager a[href*="page="]')?.href;
          const baseUrl = new URL(panel.dataset.exportUrl || pageUrl || location.href, location.href);
          if (!baseUrl.searchParams.get('age_group') || !baseUrl.searchParams.get('poverty')) throw new Error('ไม่พบเงื่อนไขช่วงอายุสำหรับส่งออก');
          baseUrl.searchParams.set('view', 'detail');
          // Include the currently loaded page, and fetch all remaining pages.
          progress.update(0,'พบข้อมูล '+total.toLocaleString('th-TH')+' หน้า','ระบบกำลังดึงข้อมูลทุกหน้าให้อัตโนมัติ โดยไม่ต้องเปลี่ยนหน้าเอง');
          for (let i = 1; i <= total; i++) {
            button.textContent = `กำลังรวบรวม ${i}/${total} หน้า...`;
            if (i === current) { appendRows(table); progress.update(i / total * 90,'รวบรวมแล้ว '+i+' / '+total+' หน้า'); continue; }
            baseUrl.searchParams.set('page', String(i));
            ensureActive();
            const response = await fetch(baseUrl.toString(), {signal:exportController.signal,credentials:'same-origin',headers:{'X-Requested-With':'XMLHttpRequest'}});
            ensureActive();
            if (!response.ok) throw new Error('โหลดหน้าที่ ' + i + ' ไม่สำเร็จ (HTTP ' + response.status + ')');
            const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
            if (doc.querySelector('.ppm-alert')) throw new Error('API โหลดข้อมูลหน้าที่ ' + i + ' ไม่สำเร็จ');
            const nextTable = doc.querySelector('main.wrap section.panel .scroll table');
            if (!nextTable) throw new Error('ไม่พบตารางข้อมูลหน้าที่ ' + i);
            ensureActive();
            appendRows(nextTable);
            progress.update(i / total * 90,'รวบรวมแล้ว '+i+' / '+total+' หน้า');
          }
        } else {
          // Summary contains all districts in a single table.
          appendRows(table);
          if (table.tFoot && !searchTerm) data.push([...table.tFoot.rows[0].cells].map(c=>c.textContent.trim()));
          progress.update(90,'รวบรวมข้อมูลครบแล้ว');
        }
        ensureActive();
        if (data.length === 1) throw new Error(searchTerm ? 'ไม่พบข้อมูลที่ตรงกับคำค้นหา จึงไม่มีรายการสำหรับส่งออก Excel' : 'ไม่มีข้อมูลสำหรับส่งออก');
        button.textContent = 'กำลังสร้างไฟล์ Excel...';
        progress.update(95,'กำลังสร้างไฟล์ .xlsx',searchTerm ? 'กำลังส่งออกเฉพาะข้อมูลที่ตรงกับคำค้นหา: '+input.value.trim() : 'รวบรวมข้อมูลครบแล้ว กำลังจัดรูปแบบและดาวน์โหลด');
        await new Promise(resolve => requestAnimationFrame(resolve));
        ensureActive();
        const ws = XLSX.utils.aoa_to_sheet(data);
        ws['!cols'] = exportIndexes.map((x, i) => ({wch:Math.min(55,Math.max(16,x.h.length*2,...data.slice(1,101).map(row=>String(row[i]??'').length)))}));
        ws['!autofilter'] = {ref:ws['!ref']};
        const wb = XLSX.utils.book_new();
        const year = document.getElementById('ppmSurveyYear')?.selectedOptions[0]?.textContent.trim().replace(/\s+/g, '') || 'ทุกปี';
        const districtHeading = panel.querySelector('h2')?.textContent.trim() || '';
        const district = districtHeading.match(/อำเภอ\s*(.+)$/)?.[1]?.trim() || '';
        const safePart = value => String(value).replace(/[\\/:*?"<>|]/g, '').trim();
        // Excel worksheet tabs cannot exceed 31 characters or contain : \ / ? * [ ]
        const sheetName = (inDetail ? 'อำเภอ' + (district || 'ไม่ระบุ') : 'สรุปรายอำเภอ')
          .replace(/[\\/:?*\[\]]/g, '').slice(0, 31) || 'รายงานช่วงอายุ';
        XLSX.utils.book_append_sheet(wb, ws, sheetName);
        const comparison = new URL(panel.dataset.exportUrl || location.href, location.href).searchParams;
        const suffix = inDetail ? '_' + [comparison.get('age_group'), comparison.get('poverty'), comparison.get('district_id')].filter(Boolean).join('_') : '_ช่วงอายุ';
        const fileName = inDetail
          ? 'ข้อมูลสมาชิกจำแนกช่วงอายุ_' + safePart(district ? 'อำเภอ' + district : 'รายอำเภอ') + '_' + safePart(year) + suffix + '.xlsx'
          : 'สรุปความยากจนจำแนกช่วงอายุ_' + safePart(year) + suffix + '.xlsx';
        ensureActive();
        XLSX.writeFile(wb, fileName);
        progress.success(data.length - 1);
      } catch (err) {
        if (err.name !== 'AbortError') progress.error(err.message);
      } finally {
        button.disabled = false;
        button.innerHTML = oldLabel;
      }
    });
  }
  document.querySelectorAll('main.wrap section.panel').forEach(attachTools);
  const modalBody = document.getElementById('ppmModalBody');
  if (modalBody) new MutationObserver(() => modalBody.querySelectorAll('section.panel').forEach(attachTools))
    .observe(modalBody,{childList:true,subtree:false});
})();
</script>
</body></html>

