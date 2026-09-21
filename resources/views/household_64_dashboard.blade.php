{{-- resources/views/household_64_dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

@php
  $survey_year = $survey_year ?? request('survey_year','');
@endphp

<title>Dashboard ข้อมูลครัวเรือน {{ $survey_year ? "ปี {$survey_year}" : "ทุกปี" }}</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
:root{
  --dss-teal:#0B7F6F;
  --dss-teal-dark:#0B5B6B;
  --dss-blue:#2d74da;
  --dss-bg:#eef9f7;
  --dss-line:#d7eee8;
  --dss-text:#0f172a;
  --dss-muted:#64748b;
}

*{box-sizing:border-box;}

body{
  margin:0;
  font-family:'Prompt',system-ui,sans-serif;
  color:var(--dss-text);
}

.dss-bg{
  min-height:100vh;
  background:
    radial-gradient(circle at 10% 4%,rgba(14,165,164,.22),transparent 28%),
    radial-gradient(circle at 95% 10%,rgba(45,116,218,.14),transparent 30%),
    linear-gradient(135deg,#dff5f7 0%,#ecf9f3 48%,#f6fbff 100%);
}

.dss-wrap{
  max-width:1500px;
  margin:30px auto;
  padding:0 18px 36px;
}

.dss-page{
  background:rgba(255,255,255,.90);
  border:1px solid rgba(255,255,255,.78);
  border-radius:32px;
  padding:24px;
  box-shadow:0 22px 45px rgba(15,23,42,.10);
  backdrop-filter:blur(8px);
}

/* HERO */
.dss-hero{
  position:relative;
  overflow:hidden;
  border-radius:34px;
  padding:30px;
  color:#fff;
  background:
    radial-gradient(circle at 84% 12%,rgba(255,255,255,.24),transparent 26%),
    radial-gradient(circle at 12% 92%,rgba(45,116,218,.24),transparent 28%),
    linear-gradient(135deg,#053b45 0%,#0B5B6B 42%,#0B7F6F 76%,#10b981 100%);
  box-shadow:0 24px 56px rgba(11,91,107,.28);
  margin-bottom:18px;
}

.dss-hero::before{
  content:'DSS';
  position:absolute;
  right:-18px;
  bottom:-52px;
  font-size:178px;
  font-weight:900;
  line-height:1;
  letter-spacing:-12px;
  color:rgba(255,255,255,.07);
}

.dss-hero-main{
  position:relative;
  z-index:2;
  display:flex;
  justify-content:space-between;
  gap:20px;
  align-items:flex-start;
  flex-wrap:wrap;
}

.dss-hero-title-box{
  display:flex;
  align-items:center;
  gap:16px;
}

.dss-hero-icon{
  width:72px;
  height:72px;
  border-radius:25px;
  display:flex;
  align-items:center;
  justify-content:center;
  background:rgba(255,255,255,.16);
  border:1px solid rgba(255,255,255,.24);
  box-shadow:inset 0 1px 0 rgba(255,255,255,.18);
  font-size:35px;
  flex:0 0 72px;
}

.dss-hero h1{
  margin:0;
  font-size:30px;
  line-height:1.18;
  font-weight:900;
}

.dss-hero p{
  margin:8px 0 0;
  max-width:850px;
  color:rgba(255,255,255,.86);
  font-size:13px;
  line-height:1.75;
}

.dss-hero-pills{
  display:flex;
  justify-content:flex-end;
  gap:8px;
  flex-wrap:wrap;
}

.dss-pill{
  display:inline-flex;
  align-items:center;
  gap:7px;
  border-radius:999px;
  padding:9px 13px;
  background:rgba(255,255,255,.14);
  border:1px solid rgba(255,255,255,.22);
  color:#fff;
  font-size:12px;
  font-weight:800;
}

/* Filter */
.dss-filter-card{
  border-radius:28px;
  padding:18px;
  background:linear-gradient(135deg,#ffffff,#f8fffd);
  border:1px solid var(--dss-line);
  box-shadow:0 14px 30px rgba(15,23,42,.06);
  margin-bottom:18px;
}

.dss-filter-head{
  display:flex;
  justify-content:space-between;
  align-items:center;
  flex-wrap:wrap;
  gap:10px;
  margin-bottom:12px;
}

.dss-filter-title{
  margin:0;
  display:flex;
  align-items:center;
  gap:8px;
  color:var(--dss-teal-dark);
  font-size:16px;
  font-weight:900;
}

.dss-filter-sub{
  color:var(--dss-muted);
  font-size:12px;
}

.dss-filter-grid{
  display:grid;
  grid-template-columns:1fr 1fr auto auto;
  gap:12px;
  align-items:end;
}

.dss-label{
  font-size:12px;
  font-weight:800;
  color:#64748b;
  margin-bottom:6px;
}

.dss-input{
  min-height:46px;
  border-radius:16px;
  border:1px solid #d8e8ef;
  font-size:13px;
  font-weight:700;
  box-shadow:none!important;
}

.dss-input:focus{
  border-color:var(--dss-teal);
  box-shadow:0 0 0 .16rem rgba(11,127,111,.12)!important;
}

.dss-btn-primary,
.dss-btn-light{
  min-height:46px;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:7px;
  border-radius:999px;
  padding:0 18px;
  font-size:13px;
  font-weight:900;
  text-decoration:none;
  white-space:nowrap;
}

.dss-btn-primary{
  border:none;
  background:linear-gradient(135deg,var(--dss-teal),#0ea5a4);
  color:#fff!important;
  box-shadow:0 10px 22px rgba(11,127,111,.18);
}

.dss-btn-light{
  border:1px solid #d8e8ef;
  background:#fff;
  color:#334155!important;
}

/* KPI */
.dss-kpi-grid{
  display:grid;
  grid-template-columns:repeat(4,minmax(0,1fr));
  gap:14px;
  margin-bottom:18px;
}

.dss-kpi{
  position:relative;
  overflow:hidden;
  border-radius:26px;
  padding:18px;
  background:linear-gradient(135deg,#ffffff 0%,#f8fffd 100%);
  border:1px solid var(--dss-line);
  box-shadow:0 14px 30px rgba(15,23,42,.07);
}

.dss-kpi::after{
  content:'';
  position:absolute;
  right:-30px;
  top:-36px;
  width:98px;
  height:98px;
  border-radius:999px;
  background:linear-gradient(135deg,rgba(11,127,111,.13),rgba(45,116,218,.08));
}

.dss-kpi-top{
  position:relative;
  z-index:2;
  display:flex;
  justify-content:space-between;
  gap:10px;
  align-items:center;
  margin-bottom:12px;
}

.dss-kpi-label{
  color:#64748b;
  font-size:12px;
  font-weight:900;
}

.dss-kpi-icon{
  width:40px;
  height:40px;
  border-radius:15px;
  display:flex;
  align-items:center;
  justify-content:center;
  background:#ecfdf5;
  color:var(--dss-teal);
  flex:0 0 40px;
}

.dss-kpi-value{
  position:relative;
  z-index:2;
  color:var(--dss-teal-dark);
  font-size:30px;
  font-weight:900;
  line-height:1;
}

.dss-kpi-caption{
  position:relative;
  z-index:2;
  margin-top:7px;
  color:#94a3b8;
  font-size:11px;
  line-height:1.45;
}

/* AI */
.dss-ai{
  position:relative;
  overflow:hidden;
  border-radius:32px;
  padding:24px;
  background:linear-gradient(135deg,#ffffff 0%,#f6fffb 100%);
  border:1px solid var(--dss-line);
  box-shadow:0 18px 38px rgba(15,23,42,.08);
  margin-bottom:18px;
}

.dss-ai::before{
  content:'AI';
  position:absolute;
  right:-16px;
  bottom:-48px;
  font-size:174px;
  line-height:1;
  font-weight:900;
  letter-spacing:-11px;
  color:rgba(11,127,111,.045);
}

.dss-ai-head{
  position:relative;
  z-index:2;
  display:flex;
  justify-content:space-between;
  align-items:flex-start;
  flex-wrap:wrap;
  gap:16px;
  padding-bottom:16px;
  border-bottom:1px dashed #dbe7ef;
  margin-bottom:16px;
}

.dss-ai-brand{
  display:flex;
  align-items:center;
  gap:14px;
}

.dss-ai-icon{
  width:60px;
  height:60px;
  border-radius:21px;
  display:flex;
  align-items:center;
  justify-content:center;
  background:linear-gradient(135deg,var(--dss-teal-dark),var(--dss-teal));
  color:#fff;
  box-shadow:0 12px 24px rgba(11,127,111,.20);
  font-size:29px;
  flex:0 0 60px;
}

.dss-ai-title{
  margin:0;
  font-size:22px;
  font-weight:900;
  color:var(--dss-teal-dark);
}

.dss-ai-sub{
  margin-top:6px;
  color:#64748b;
  font-size:12px;
  line-height:1.65;
}

.dss-ai-status{
  display:inline-flex;
  align-items:center;
  gap:8px;
  border-radius:999px;
  padding:9px 12px;
  background:#ecfdf5;
  border:1px solid #bfe8df;
  color:var(--dss-teal);
  font-size:12px;
  font-weight:900;
}

.dss-ai-status span{
  width:8px;
  height:8px;
  border-radius:50%;
  background:#22c55e;
  box-shadow:0 0 0 5px rgba(34,197,94,.13);
}

.dss-ai-layout{
  position:relative;
  z-index:2;
  display:grid;
  grid-template-columns:1.15fr .85fr;
  gap:16px;
}

.dss-ai-key{
  border-radius:24px;
  padding:18px;
  color:#fff;
  background:linear-gradient(135deg,var(--dss-teal-dark),var(--dss-teal));
  box-shadow:0 16px 32px rgba(11,127,111,.18);
}

.dss-ai-key-label{
  display:inline-flex;
  align-items:center;
  gap:7px;
  padding:7px 10px;
  border-radius:999px;
  background:rgba(255,255,255,.14);
  border:1px solid rgba(255,255,255,.20);
  font-size:12px;
  font-weight:900;
  margin-bottom:12px;
}

.dss-ai-key-title{
  font-size:20px;
  font-weight:900;
  margin-bottom:8px;
}

.dss-ai-key-desc{
  font-size:13px;
  line-height:1.75;
  color:rgba(255,255,255,.88);
}

.dss-ai-list{
  display:grid;
  gap:10px;
}

.dss-ai-mini{
  display:flex;
  gap:12px;
  align-items:flex-start;
  border-radius:20px;
  padding:14px;
  background:#fff;
  border:1px solid #dcecf2;
  box-shadow:0 8px 18px rgba(15,23,42,.04);
}

.dss-ai-mini-icon{
  width:38px;
  height:38px;
  border-radius:14px;
  display:flex;
  align-items:center;
  justify-content:center;
  background:#ecfdf5;
  color:var(--dss-teal);
  flex:0 0 38px;
}

.dss-ai-mini-title{
  color:#0f172a;
  font-size:13px;
  font-weight:900;
  margin-bottom:3px;
}

.dss-ai-mini-desc{
  color:#64748b;
  font-size:12px;
  line-height:1.6;
}

/* Charts */
.dss-section-head{
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:12px;
  flex-wrap:wrap;
  margin:2px 0 12px;
}

.dss-section-title{
  margin:0;
  color:var(--dss-teal-dark);
  font-size:17px;
  font-weight:900;
  display:flex;
  align-items:center;
  gap:8px;
}

.dss-section-sub{
  color:#64748b;
  font-size:12px;
}

.dss-chart-grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:16px;
  margin-bottom:18px;
}

.dss-chart-card{
  position:relative;
  overflow:hidden;
  border-radius:28px;
  padding:20px;
  background:linear-gradient(135deg,#ffffff 0%,#f8fffd 100%);
  border:1px solid var(--dss-line);
  box-shadow:0 14px 30px rgba(15,23,42,.07);
}

.dss-chart-card::before{
  content:'';
  position:absolute;
  right:-58px;
  top:-68px;
  width:160px;
  height:160px;
  border-radius:999px;
  background:linear-gradient(135deg,rgba(11,127,111,.10),rgba(45,116,218,.06));
}

.dss-chart-wide{
  grid-column:1 / -1;
}

.dss-chart-head{
  position:relative;
  z-index:2;
  display:flex;
  justify-content:space-between;
  gap:12px;
  align-items:flex-start;
  margin-bottom:12px;
}

.dss-chart-title{
  display:flex;
  align-items:center;
  gap:8px;
  color:var(--dss-teal-dark);
  font-size:16px;
  font-weight:900;
}

.dss-chart-sub{
  margin-top:4px;
  color:#64748b;
  font-size:12px;
}

.dss-chart-chip{
  display:inline-flex;
  align-items:center;
  gap:6px;
  padding:7px 10px;
  border-radius:999px;
  background:#ecfdf5;
  border:1px solid #bfe8df;
  color:var(--dss-teal);
  font-size:11px;
  font-weight:900;
  white-space:nowrap;
}

.dss-chart-box{
  position:relative;
  z-index:2;
  height:310px;
}

.dss-chart-wide .dss-chart-box{
  height:360px;
}

.dss-chart-box canvas{
  width:100%!important;
  height:100%!important;
  display:block!important;
}

.dss-note{
  border-radius:20px;
  padding:14px 16px;
  background:linear-gradient(135deg,#ffffff,#ecfdf5);
  border:1px solid #bfe8df;
  color:#475569;
  font-size:12px;
  margin-bottom:18px;
}

.dss-bottom-actions{
  display:flex;
  justify-content:flex-end;
  gap:10px;
  flex-wrap:wrap;
}

@media(max-width:1200px){
  .dss-kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr));}
  .dss-chart-grid{grid-template-columns:1fr;}
  .dss-ai-layout{grid-template-columns:1fr;}
  .dss-filter-grid{grid-template-columns:1fr 1fr;}
}

@media(max-width:768px){
  .dss-wrap{margin:18px auto;padding:0 12px 24px;}
  .dss-page{padding:14px;border-radius:24px;}
  .dss-hero{padding:20px;border-radius:26px;}
  .dss-hero-title-box{align-items:flex-start;}
  .dss-hero-icon{width:56px;height:56px;flex-basis:56px;font-size:27px;border-radius:19px;}
  .dss-hero h1{font-size:22px;}
  .dss-kpi-grid{grid-template-columns:1fr;}
  .dss-filter-grid{grid-template-columns:1fr;}
  .dss-ai{padding:18px;border-radius:26px;}
  .dss-ai-brand{align-items:flex-start;}
  .dss-ai-icon{width:50px;height:50px;flex-basis:50px;font-size:24px;border-radius:18px;}
  .dss-ai-title{font-size:18px;}
  .dss-chart-box,.dss-chart-wide .dss-chart-box{height:280px;}
}

/* ===== FINAL REDUCE REPETITION / CLEAN DSS DASHBOARD ===== */

/* ให้ Hero เด่นแค่อันเดียว */
.dss-hero{
  border-radius:32px!important;
  padding:30px!important;
  box-shadow:0 24px 54px rgba(11,91,107,.26)!important;
  margin-bottom:18px!important;
}
.dss-hero::before{
  opacity:1!important;
}

/* Filter ให้เรียบ ไม่แย่งสายตา */
.dss-filter-card{
  border-radius:22px!important;
  padding:16px!important;
  background:#fff!important;
  border:1px solid #dcecf2!important;
  box-shadow:0 8px 20px rgba(15,23,42,.045)!important;
}

/* KPI เรียบ: ไม่ใช้วงกลมตกแต่งซ้ำ */
.dss-kpi-grid{
  gap:12px!important;
  margin-bottom:18px!important;
}
.dss-kpi{
  border-radius:22px!important;
  padding:17px!important;
  background:#fff!important;
  border:1px solid #e2edf2!important;
  box-shadow:0 8px 20px rgba(15,23,42,.045)!important;
}
.dss-kpi::after{
  display:none!important;
}
.dss-kpi-icon{
  background:#f0fdfa!important;
  color:#0B7F6F!important;
}
.dss-kpi-value{
  font-size:28px!important;
  color:#0B5B6B!important;
}
.dss-kpi-caption{
  color:#64748b!important;
}

/* AI ให้เป็น section เด่นอันเดียว */
.dss-ai{
  border-radius:28px!important;
  padding:24px!important;
  color:#fff!important;
  background:
    radial-gradient(circle at 88% 12%,rgba(255,255,255,.18),transparent 25%),
    linear-gradient(135deg,#062f3a 0%,#0B5B6B 42%,#0B7F6F 100%)!important;
  border:none!important;
  box-shadow:0 22px 46px rgba(11,91,107,.25)!important;
}
.dss-ai::before{
  color:rgba(255,255,255,.055)!important;
}
.dss-ai-head{
  border-bottom:1px solid rgba(255,255,255,.18)!important;
}
.dss-ai-icon{
  background:rgba(255,255,255,.16)!important;
  border:1px solid rgba(255,255,255,.22)!important;
  box-shadow:inset 0 1px 0 rgba(255,255,255,.16)!important;
}
.dss-ai-title{
  color:#fff!important;
}
.dss-ai-sub{
  color:rgba(255,255,255,.78)!important;
}
.dss-ai-status{
  background:rgba(255,255,255,.14)!important;
  border:1px solid rgba(255,255,255,.22)!important;
  color:#fff!important;
}
.dss-ai-layout{
  grid-template-columns:1.15fr .85fr!important;
}
.dss-ai-key{
  background:rgba(255,255,255,.13)!important;
  border:1px solid rgba(255,255,255,.16)!important;
  box-shadow:none!important;
  backdrop-filter:blur(8px)!important;
}
.dss-ai-key-label{
  background:rgba(255,255,255,.16)!important;
}
.dss-ai-list{
  display:grid!important;
  grid-template-columns:1fr!important;
  gap:10px!important;
}
.dss-ai-mini{
  background:rgba(255,255,255,.12)!important;
  border:1px solid rgba(255,255,255,.16)!important;
  box-shadow:none!important;
  backdrop-filter:blur(8px)!important;
}
.dss-ai-mini-icon{
  background:rgba(255,255,255,.16)!important;
  color:#fff!important;
}
.dss-ai-mini-title{
  color:#fff!important;
}
.dss-ai-mini-desc{
  color:rgba(255,255,255,.78)!important;
}

/* Chart ให้ clean ไม่แย่ง Hero/AI */
.dss-chart-card{
  border-radius:22px!important;
  padding:18px!important;
  background:#fff!important;
  border:1px solid #e2edf2!important;
  box-shadow:0 8px 20px rgba(15,23,42,.045)!important;
}
.dss-chart-card::before{
  display:none!important;
}
.dss-chart-title{
  font-size:15px!important;
}
.dss-chart-chip{
  background:#f8fafc!important;
  border:1px solid #e2e8f0!important;
  color:#475569!important;
}
.dss-chart-box{
  height:295px!important;
}
.dss-chart-wide .dss-chart-box{
  height:330px!important;
}

/* Note + Action ลดความเด่น */
.dss-note{
  background:#fff!important;
  border:1px solid #e2edf2!important;
  color:#64748b!important;
  box-shadow:none!important;
}
.dss-bottom-actions{
  margin-top:4px!important;
}

/* ลดความซ้ำจากหัวข้อ */
.dss-section-head{
  margin-top:4px!important;
}
.dss-section-title{
  font-size:16px!important;
}

/* มือถือ */
@media(max-width:1200px){
  .dss-ai-layout{grid-template-columns:1fr!important;}
}
@media(max-width:768px){
  .dss-hero{padding:20px!important;}
  .dss-ai{padding:18px!important;}
  .dss-chart-box,.dss-chart-wide .dss-chart-box{height:270px!important;}
}

</style>
</head>

<body class="dss-bg">
@include('layouts.topbar')

@php
  $survey_year = $survey_year ?? request('survey_year','');
  $district_name_thai = $district_name_thai ?? request('district_name_thai','');

  // ปีที่สำรวจอัตโนมัติ
 // แสดงปี 2564 - ปีปัจจุบัน แม้ปีนั้นยังไม่มีข้อมูล
$startYear   = 2564;
$currentYear = (int) date('Y') + 543;

$yearList = collect(range($startYear, $currentYear))
    ->map(fn($y) => (string) $y)
    ->sortDesc()
    ->values();

  $surveys = $surveys ?? collect();
  $totalRows = isset($totalRows)
      ? (int) $totalRows
      : (method_exists($surveys, 'total') ? (int) $surveys->total() : (method_exists($surveys, 'count') ? (int) $surveys->count() : 0));

  $debugCount = isset($debugCount) ? (int) $debugCount : $totalRows;
  $houseCount = method_exists($surveys, 'count') ? (int) $surveys->count() : 0;

  $allChartData = collect($allChartData ?? []);

  if (!isset($chartYearData)) {
      $chartYearData = $allChartData
          ->groupBy(fn($row) => (string) (data_get($row, 'survey_year') ?: 'ไม่ระบุ'))
          ->map(fn($items, $year) => ['year' => $year, 'count' => $items->count()])
          ->sortBy('year')
          ->values();
  }

  if (!isset($chartAreaData)) {
      $chartAreaData = $allChartData
          ->groupBy(fn($row) => (string) (data_get($row, 'district_name_thai') ?: data_get($row, 'AMP') ?: 'ไม่ระบุ'))
          ->map(fn($items, $area) => ['area' => $area, 'count' => $items->count()])
          ->sortByDesc('count')
          ->take(8)
          ->values();
  }

  $chartTotalForInsight = $allChartData->count() > 0 ? $allChartData->count() : $debugCount;

  $agriYesCountAll = $allChartData->count() > 0
      ? $allChartData->filter(function($row){
          $v = strtolower(trim((string) data_get($row,'AGRI','')));
          return in_array($v, ['1','y','yes','มี','true'], true);
        })->count()
      : (isset($agriYesCountAll) ? (int)$agriYesCountAll : 0);

  if (!isset($chartAgriData)) {
      $chartAgriData = [
          'labels' => ['ครัวเรือนเกษตร', 'อื่น ๆ'],
          'data' => [
              (int) $agriYesCountAll,
              max((int) $chartTotalForInsight - (int) $agriYesCountAll, 0),
          ],
      ];
  }

  $topArea = $chartAreaData->first();
  $topYear = $chartYearData->sortByDesc('count')->first();

  $agriPercent = $chartTotalForInsight > 0
      ? round(($agriYesCountAll / $chartTotalForInsight) * 100, 1)
      : 0;
@endphp

<div class="dss-wrap">
  <div class="dss-page">

    <section class="dss-hero">
      <div class="dss-hero-main">
        <div class="dss-hero-title-box">
          <div class="dss-hero-icon">
            <i class="bi bi-speedometer2"></i>
          </div>
          <div>
            <h1>Dashboard วิเคราะห์ข้อมูลครัวเรือน</h1>
            <p>
              ระบบแสดงผลข้อมูลเชิงสถิติและเชิงวิเคราะห์ เพื่อสนับสนุนการติดตามสถานการณ์
              วิเคราะห์ตามพื้นที่/ช่วงเวลา และใช้ประกอบการตัดสินใจเชิงยุทธศาสตร์ของผู้บริหาร
            </p>
          </div>
        </div>

        <div class="dss-hero-pills">
          <span class="dss-pill"><i class="bi bi-geo-alt-fill"></i> วิเคราะห์เชิงพื้นที่</span>
          <span class="dss-pill"><i class="bi bi-calendar3"></i> วิเคราะห์ตามช่วงเวลา</span>
          <span class="dss-pill"><i class="bi bi-cpu-fill"></i> AI Insight</span>
        </div>
      </div>
    </section>

    <section class="dss-filter-card">
      <form method="GET" action="{{ route('household_64.dashboard') }}">
        <div class="dss-filter-head">
          <div>
            <h2 class="dss-filter-title">
              <i class="bi bi-funnel-fill"></i>
              ตัวกรอง Dashboard
            </h2>
            <div class="dss-filter-sub">เลือกเงื่อนไขเพื่ออัปเดตกราฟและ AI Insight</div>
          </div>
        </div>

        <div class="dss-filter-grid">
          <div>
            <div class="dss-label">ปีที่สำรวจ</div>
            <select class="form-select dss-input" name="survey_year">
              <option value="">ทุกปี</option>
              @foreach($yearList as $y)
                <option value="{{ $y }}" @selected((string)$survey_year === (string)$y)>
                  {{ $y }}
                </option>
              @endforeach
            </select>
          </div>

          <div>
            <div class="dss-label">อำเภอ</div>
            <select class="form-select dss-input" name="district_name_thai">
              <option value="">ทุกอำเภอ</option>
              @foreach($districtList ?? [] as $d)
                <option value="{{ $d }}" @selected((string)$district_name_thai === (string)$d)>
                  อ.{{ $d }}
                </option>
              @endforeach
            </select>
          </div>

          <button type="submit" class="btn dss-btn-primary">
            <i class="bi bi-search"></i>
            วิเคราะห์
          </button>

          <a href="{{ route('household_64.dashboard') }}" class="dss-btn-light">
            <i class="bi bi-arrow-clockwise"></i>
            ล้างตัวกรอง
          </a>
        </div>
      </form>
    </section>

    <section class="dss-kpi-grid">
      <div class="dss-kpi">
        <div class="dss-kpi-top">
          <div class="dss-kpi-label">ข้อมูลตามเงื่อนไข</div>
          <div class="dss-kpi-icon"><i class="bi bi-database-fill"></i></div>
        </div>
        <div class="dss-kpi-value">{{ number_format($debugCount) }}</div>
        <div class="dss-kpi-caption">รายการทั้งหมดที่นำมาวิเคราะห์</div>
      </div>

      <div class="dss-kpi">
        <div class="dss-kpi-top">
          <div class="dss-kpi-label">ครัวเรือนเกษตร</div>
          <div class="dss-kpi-icon"><i class="bi bi-tree-fill"></i></div>
        </div>
        <div class="dss-kpi-value">{{ number_format($agriYesCountAll) }}</div>
        <div class="dss-kpi-caption">คิดเป็น {{ $agriPercent }}% ของข้อมูลที่กรอง</div>
      </div>

      <div class="dss-kpi">
        <div class="dss-kpi-top">
          <div class="dss-kpi-label">พื้นที่ข้อมูลสูงสุด</div>
          <div class="dss-kpi-icon"><i class="bi bi-geo-alt-fill"></i></div>
        </div>
        <div class="dss-kpi-value" style="font-size:22px;">
          {{ $topArea['area'] ?? 'ไม่ระบุ' }}
        </div>
        <div class="dss-kpi-caption">
          @if($topArea)
            {{ number_format($topArea['count']) }} รายการ
          @else
            ยังไม่มีข้อมูลเพียงพอ
          @endif
        </div>
      </div>

      <div class="dss-kpi">
        <div class="dss-kpi-top">
          <div class="dss-kpi-label">ปีที่พบมากสุด</div>
          <div class="dss-kpi-icon"><i class="bi bi-calendar-check-fill"></i></div>
        </div>
        <div class="dss-kpi-value">{{ $topYear['year'] ?? '-' }}</div>
        <div class="dss-kpi-caption">
          @if($topYear)
            {{ number_format($topYear['count']) }} รายการ
          @else
            ยังไม่มีข้อมูลเพียงพอ
          @endif
        </div>
      </div>
    </section>

    <section class="dss-ai">
      <div class="dss-ai-head">
        <div class="dss-ai-brand">
          <div class="dss-ai-icon">
            <i class="bi bi-cpu-fill"></i>
          </div>
          <div>
            <h2 class="dss-ai-title">AI Insight วิเคราะห์ข้อมูลครัวเรือน</h2>
            <div class="dss-ai-sub">
              สรุปประเด็นสำคัญจากข้อมูลที่กรอง เพื่อช่วยมองสถานการณ์ครัวเรือนเชิงพื้นที่และเชิงเวลาได้เร็วขึ้น
            </div>
          </div>
        </div>

        <div class="dss-ai-status">
          <span></span>
          วิเคราะห์จากข้อมูลสถิติจริง
        </div>
      </div>

      <div class="dss-ai-layout">
        <div class="dss-ai-key">
          <div class="dss-ai-key-label">
            <i class="bi bi-stars"></i>
            Key Insight
          </div>
          <div class="dss-ai-key-title">
            @if($topArea)
              {{ $topArea['area'] }} เป็นพื้นที่ที่มีข้อมูลเด่นที่สุด
            @else
              ยังไม่มีข้อมูลพื้นที่เพียงพอ
            @endif
          </div>
          <div class="dss-ai-key-desc">
            @if($topArea)
              จากข้อมูลตามเงื่อนไขกรอง พบว่า <strong>{{ $topArea['area'] }}</strong>
              มีจำนวนข้อมูลสูงสุด {{ number_format($topArea['count']) }} รายการ
              ควรติดตามร่วมกับแนวโน้มตามปีสำรวจ และสัดส่วนครัวเรือนเกษตร เพื่อใช้วางแผนเชิงพื้นที่
            @else
              ระบบยังไม่พบข้อมูลเพียงพอสำหรับวิเคราะห์ แนะนำให้เลือกปีหรือพื้นที่ก่อนดู Dashboard
            @endif
          </div>
        </div>

        <div class="dss-ai-list">
          <div class="dss-ai-mini">
            <div class="dss-ai-mini-icon">
              <i class="bi bi-tree-fill"></i>
            </div>
            <div>
              <div class="dss-ai-mini-title">สัดส่วนครัวเรือนเกษตร</div>
              <div class="dss-ai-mini-desc">
                พบครัวเรือนเกษตร {{ number_format($agriYesCountAll) }} รายการ หรือประมาณ {{ $agriPercent }}% ของข้อมูลที่กรอง
              </div>
            </div>
          </div>

          <div class="dss-ai-mini">
            <div class="dss-ai-mini-icon">
              <i class="bi bi-graph-up-arrow"></i>
            </div>
            <div>
              <div class="dss-ai-mini-title">แนวโน้มตามช่วงเวลา</div>
              <div class="dss-ai-mini-desc">
                @if($topYear)
                  ปี {{ $topYear['year'] }} มีข้อมูลมากสุด {{ number_format($topYear['count']) }} รายการ ควรใช้ดูแนวโน้มรายปี
                @else
                  ยังไม่มีข้อมูลปีสำรวจเพียงพอสำหรับสรุปแนวโน้ม
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <div class="dss-section-head">
      <div>
        <h3 class="dss-section-title">
          <i class="bi bi-bar-chart-fill"></i>
          Visualization Dashboard
        </h3>
        <div class="dss-section-sub">
          กราฟสรุปตามพื้นที่และช่วงเวลา
        </div>
      </div>
    </div>

    <section class="dss-chart-grid">
      <div class="dss-chart-card">
        <div class="dss-chart-head">
          <div>
            <div class="dss-chart-title">
              <i class="bi bi-pie-chart-fill"></i>
              สัดส่วนครัวเรือนเกษตร
            </div>
            <div class="dss-chart-sub">เปรียบเทียบครัวเรือนเกษตรกับข้อมูลอื่น ๆ</div>
          </div>
          <span class="dss-chart-chip">Pie Chart</span>
        </div>
        <div class="dss-chart-box">
          <canvas id="householdAgriChart"></canvas>
        </div>
      </div>

      <div class="dss-chart-card">
        <div class="dss-chart-head">
          <div>
            <div class="dss-chart-title">
              <i class="bi bi-bar-chart-fill"></i>
              จำนวนครัวเรือนตามพื้นที่
            </div>
            <div class="dss-chart-sub">จัดอันดับพื้นที่ที่พบข้อมูลสูงสุด</div>
          </div>
          <span class="dss-chart-chip">Bar Chart</span>
        </div>
        <div class="dss-chart-box">
          <canvas id="householdAreaChart"></canvas>
        </div>
      </div>

      <div class="dss-chart-card dss-chart-wide">
        <div class="dss-chart-head">
          <div>
            <div class="dss-chart-title">
              <i class="bi bi-activity"></i>
              แนวโน้มข้อมูลตามปีสำรวจ
            </div>
            <div class="dss-chart-sub">วิเคราะห์ข้อมูลตามช่วงเวลาเพื่อดูการเปลี่ยนแปลงรายปี</div>
          </div>
          <span class="dss-chart-chip">Line Chart</span>
        </div>
        <div class="dss-chart-box">
          <canvas id="householdYearChart"></canvas>
        </div>
      </div>
    </section>

    <div class="dss-note">
      <i class="bi bi-info-circle me-1"></i>
      Dashboard สำหรับสรุปข้อมูลเชิงสถิติและสนับสนุนการตัดสินใจเชิงพื้นที่
    </div>

    <div class="dss-bottom-actions">
      <a href="{{ route('household_64') }}" class="dss-btn-primary">
        <i class="bi bi-table"></i>
        ไปหน้าตารางข้อมูลครัวเรือน
      </a>
    </div>

  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
  if (typeof Chart === 'undefined') return;

  const agriLabels = @json($chartAgriData['labels'] ?? []);
  const agriData   = @json($chartAgriData['data'] ?? []);
  const areaRows   = @json($chartAreaData ?? []);
  const yearRows   = @json($chartYearData ?? []);

  const defaultOptions = {
    responsive:true,
    maintainAspectRatio:false,
    plugins:{
      legend:{
        position:'bottom',
        labels:{boxWidth:12,font:{family:'Prompt',size:11}}
      },
      tooltip:{
        callbacks:{
          label:function(ctx){
            const label = ctx.label || ctx.dataset.label || '';
            return label + ': ' + Number(ctx.raw || 0).toLocaleString() + ' รายการ';
          }
        }
      }
    }
  };

  const agriEl = document.getElementById('householdAgriChart');
  if (agriEl) {
    new Chart(agriEl, {
      type:'doughnut',
      data:{
        labels:agriLabels,
        datasets:[{
          data:agriData,
          backgroundColor:['#0B7F6F','#d9eef0'],
          borderWidth:0
        }]
      },
      options:{
        ...defaultOptions,
        cutout:'68%'
      }
    });
  }

  const areaEl = document.getElementById('householdAreaChart');
  if (areaEl) {
    new Chart(areaEl, {
      type:'bar',
      data:{
        labels:areaRows.map(x => x.area),
        datasets:[{
          label:'จำนวนรายการ',
          data:areaRows.map(x => x.count),
          backgroundColor:'#0B7F6F',
          borderRadius:10
        }]
      },
      options:{
        responsive:true,
        maintainAspectRatio:false,
        indexAxis:'y',
        plugins:{
          legend:{display:false},
          tooltip:{
            callbacks:{
              label:function(ctx){
                return Number(ctx.raw || 0).toLocaleString() + ' รายการ';
              }
            }
          }
        },
        scales:{
          x:{beginAtZero:true,ticks:{precision:0}},
          y:{grid:{display:false},ticks:{font:{family:'Prompt',size:11}}}
        }
      }
    });
  }

  const yearEl = document.getElementById('householdYearChart');
  if (yearEl) {
    new Chart(yearEl, {
      type:'line',
      data:{
        labels:yearRows.map(x => x.year),
        datasets:[{
          label:'จำนวนรายการ',
          data:yearRows.map(x => x.count),
          borderColor:'#0B7F6F',
          backgroundColor:'rgba(11,127,111,.12)',
          tension:.36,
          fill:true,
          pointRadius:4,
          pointHoverRadius:6
        }]
      },
      options:{
        responsive:true,
        maintainAspectRatio:false,
        plugins:{
          legend:{display:false},
          tooltip:{
            callbacks:{
              label:function(ctx){
                return Number(ctx.raw || 0).toLocaleString() + ' รายการ';
              }
            }
          }
        },
        scales:{
          y:{beginAtZero:true,ticks:{precision:0}},
          x:{ticks:{font:{family:'Prompt',size:11}}}
        }
      }
    });
  }
});
</script>

</body>
</html>
