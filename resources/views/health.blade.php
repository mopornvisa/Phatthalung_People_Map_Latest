<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>ข้อมูลสุขภาพ</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body{
      font-family:'Prompt',system-ui,sans-serif;
      margin:0;
      color:#0f172a;
    }

    .app-bg{
      background:
        radial-gradient(circle at top left, rgba(14,165,164,.18), transparent 26%),
        radial-gradient(circle at top right, rgba(45,116,218,.14), transparent 26%),
        linear-gradient(135deg,#dff5f7 0%,#eaf8f3 45%,#f4f9fc 100%);
      min-height:100vh;
    }

    .shadow-soft{
      box-shadow:0 14px 34px rgba(2, 6, 23, .08) !important;
    }

    .page-wrap{
      max-width:1450px;
      margin:34px auto;
      padding:0 18px 32px;
    }

    .ga-page{
      background:rgba(255,255,255,.86);
      border:1px solid rgba(255,255,255,.7);
      padding:22px;
      border-radius:28px;
      box-shadow:0 16px 36px rgba(2, 6, 23, .08);
      backdrop-filter:blur(8px);
    }

    .ga-topbar{
      background:linear-gradient(135deg,#ffffff 0%,#f7fcff 100%);
      border:1px solid #d8ebf2;
      padding:16px 18px;
      margin-bottom:18px;
      border-radius:22px;
      box-shadow:0 10px 24px rgba(2, 6, 23, .05);
    }

    .ga-brand{
      display:flex;
      justify-content:space-between;
      align-items:center;
      flex-wrap:wrap;
      gap:12px;
    }

    .ga-title{
      font-size:20px;
      font-weight:700;
      color:#0f172a;
      display:flex;
      align-items:center;
      gap:12px;
      line-height:1.25;
    }

    .ga-title i{
      font-size:24px;
      color:#0ea5a4;
      width:46px;
      height:46px;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      border-radius:16px;
      background:linear-gradient(135deg,#d7fbf1 0%,#dbeafe 100%);
      box-shadow:inset 0 1px 0 rgba(255,255,255,.7);
    }

    .ga-subtitle{
      margin-top:8px;
      color:#64748b;
      font-size:13px;
      line-height:1.5;
    }

    .ga-chip{
      display:inline-flex;
      align-items:center;
      gap:.45rem;
      padding:.5rem .9rem;
      border-radius:999px;
      background:#eefaf7;
      color:#0B5B6B;
      border:1px solid #bfe8df;
      font-size:13px;
      font-weight:600;
    }

    .ga-filter-card{
      background:linear-gradient(135deg,#ffffff 0%,#f9fcff 100%);
      border:1px solid #dcecf2;
      border-radius:22px;
      padding:18px;
      margin-bottom:18px;
      box-shadow:0 10px 24px rgba(2, 6, 23, .05);
    }

    .ga-filter-label{
      display:block;
      font-size:12px;
      font-weight:600;
      color:#64748b;
      margin-bottom:6px;
    }

    .ga-btn-light{
      background:#fff;
      border:1px solid #d8e8ef;
      color:#334155;
      border-radius:14px;
      min-height:46px;
      font-size:13px;
      font-weight:700;
    }

    .ga-btn-light:hover{
      background:#f8fbfd;
      color:#0f172a;
    }

    .ga-btn-export{
      background:linear-gradient(135deg,#16a34a 0%,#22c55e 100%);
      border:none;
      color:#fff;
      border-radius:16px;
      min-height:48px;
      padding:0 18px;
      font-size:13px;
      font-weight:700;
      box-shadow:0 10px 22px rgba(34,197,94,.22);
      display:inline-flex;
      align-items:center;
      justify-content:center;
      gap:8px;
      transition:.2s ease;
      text-decoration:none;
    }

    .ga-btn-export:hover{
      color:#fff;
      transform:translateY(-2px);
      box-shadow:0 14px 28px rgba(34,197,94,.28);
    }

    .ga-filter-actions{
      margin-top:16px;
      padding-top:16px;
      border-top:1px dashed #d8e8ef;
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:12px;
      flex-wrap:wrap;
    }

    .ga-filter-actions-text{
      display:flex;
      align-items:center;
      gap:10px;
      color:#475569;
      font-size:13px;
      font-weight:500;
    }

    .ga-filter-actions-text i{
      width:36px;
      height:36px;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      border-radius:12px;
      color:#15803d;
      background:linear-gradient(135deg,#dcfce7 0%,#ecfdf5 100%);
      border:1px solid #bbf7d0;
      font-size:16px;
    }

    .ga-kpi{
      background:linear-gradient(135deg,#ffffff 0%,#f9fcff 100%);
      border:1px solid #dcecf2;
      padding:18px;
      min-height:122px;
      border-radius:22px;
      box-shadow:0 10px 24px rgba(2, 6, 23, .05);
      position:relative;
      overflow:hidden;
      height:100%;
      transition:.2s ease;
    }

    .ga-kpi:hover{
      transform:translateY(-2px);
      box-shadow:0 14px 28px rgba(2, 6, 23, .08);
    }

    .ga-kpi.active{
      outline:2px solid #0B7F6F;
      box-shadow:0 0 0 4px rgba(11,127,111,.08);
    }

    .ga-kpi::after{
      content:'';
      position:absolute;
      right:-20px;
      top:-20px;
      width:90px;
      height:90px;
      border-radius:50%;
      background:linear-gradient(135deg, rgba(14,165,164,.12), rgba(45,116,218,.08));
    }

    .ga-kpi-label{
      color:#64748b;
      font-size:12px;
      margin-bottom:8px;
      line-height:1.35;
      position:relative;
      z-index:1;
      display:flex;
      align-items:center;
      gap:.45rem;
    }

    .ga-kpi-value{
      color:#0f172a;
      font-size:26px;
      font-weight:700;
      margin:0;
      line-height:1.2;
      position:relative;
      z-index:1;
    }

    .ga-kpi-unit{
      color:#94a3b8;
      font-size:13px;
      margin-top:4px;
      position:relative;
      z-index:1;
    }

    .ga-kpi-badge{
      margin-top:10px;
      position:relative;
      z-index:1;
    }

    .ga-note{
      margin-bottom:18px;
      background:linear-gradient(135deg,#ffffff 0%,#f9fcff 100%);
      border:1px solid #dcecf2;
      border-radius:18px;
      padding:14px 16px;
      box-shadow:0 10px 24px rgba(2, 6, 23, .05);
      color:#475569;
      font-size:12px;
    }

    .ga-note i{
      color:#0ea5a4;
    }

    .ga-table-panel{
      background:linear-gradient(135deg,#ffffff 0%,#fbfdff 100%);
      border:1px solid #dcecf2;
      margin-top:18px;
      border-radius:22px;
      overflow:hidden;
      box-shadow:0 10px 24px rgba(2, 6, 23, .05);
    }

    .ga-table-head{
      display:flex;
      justify-content:space-between;
      align-items:center;
      flex-wrap:wrap;
      gap:10px;
      padding:16px 18px;
      border-bottom:1px solid #e5edf4;
      background:linear-gradient(135deg,#f8fcff 0%,#f3fbf8 100%);
    }

    .ga-table-head-title{
      font-size:15px;
      font-weight:700;
      color:#0f172a;
    }

    .ga-table-head-sub{
      font-size:12px;
      color:#64748b;
    }

    .table-responsive{
      overflow-x:auto !important;
      overflow-y:visible !important;
      position:relative;
      padding:0 14px 12px 14px;
    }

    .ga-table{
      width:100%;
      min-width:1200px;
      margin-bottom:0;
      border-collapse:collapse;
      font-size:12px;
    }

    .ga-table thead th{
      background:#d9e7f5 !important;
      color:#1e293b !important;
      border:1px solid #bfcddd !important;
      text-align:center;
      vertical-align:middle;
      white-space:nowrap;
      padding:8px 6px !important;
      font-weight:700;
      line-height:1.25;
    }

    .ga-table thead .filter-row th{
      background:#eef5fb !important;
      position:sticky;
      top:42px;
      z-index:20;
      vertical-align:top !important;
      padding:.45rem .5rem !important;
      height:58px;
    }

    .ga-table tbody td{
      border:1px solid #d5dfeb;
      padding:.8rem .75rem !important;
      vertical-align:middle;
      background:#fff;
      white-space:nowrap;
      font-size:14px;
    }

    .ga-table tbody tr:nth-child(even) td{
      background:#f8fbff;
    }

    .ga-table tbody tr:hover td{
      background:#eef5fc;
    }

    .ga-empty{
      padding:28px 10px !important;
      color:#94a3b8;
      font-size:13px;
    }

    .filter-cell{
      display:flex;
      align-items:flex-start;
      min-height:38px;
      margin:0;
    }

    .filter-cell > .form-select,
    .filter-cell > .form-control,
    .filter-cell > .dropdown{
      width:100%;
      margin:0 !important;
    }

    .filter-cell .form-select,
    .filter-cell .form-control{
      height:38px !important;
      min-height:38px !important;
      margin:0 !important;
      position:relative;
      z-index:21;
      font-size:13px;
      border-radius:10px;
      border-color:#dbe4ec;
    }

    .input-icon-wrap{
      position:relative;
      width:100%;
    }

    .input-icon-wrap .bi-search{
      position:absolute;
      left:10px;
      top:50%;
      transform:translateY(-50%);
      font-size:13px;
      color:#94a3b8;
      z-index:3;
    }

    .input-icon-wrap .form-control{
      padding-left:32px !important;
    }

    .dd-scroll{ max-height:320px; overflow:auto; }

    .pagination{ gap:6px; }

    .page-link{
      border-radius:999px!important;
      padding:6px 12px;
      border:1px solid #d7e2ea;
      color:#0B7F6F;
      font-size:13px;
    }

    .page-link:hover{
      background:rgba(11,127,111,.08);
      border-color:#0B7F6F;
      color:#0B7F6F;
    }

    .page-item.active .page-link{
      background:#0B7F6F;
      border-color:#0B7F6F;
      color:#fff;
    }

    .page-item.disabled .page-link{
      color:#9aa7b2;
      background:#fff;
    }

    .health-badge{
      border-radius:999px;
      padding:.45rem .85rem;
      font-weight:600;
      font-size:.82rem;
      display:inline-block;
    }

    .loading-overlay{
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.55);
      backdrop-filter: blur(3px);
      -webkit-backdrop-filter: blur(3px);
      display: none;
      align-items: center;
      justify-content: center;
      z-index: 99999;
    }

    .loading-modal{
      text-align: center;
      animation: fadeInUp .25s ease;
    }

    .loading-ring{
      width: 108px;
      height: 108px;
      border: 7px solid rgba(255,255,255,.95);
      border-radius: 50%;
      margin: 0 auto 18px;
      position: relative;
      box-shadow: 0 8px 30px rgba(0,0,0,.18);
      animation: ringPulse 1.4s ease-in-out infinite;
      background: rgba(255,255,255,.02);
    }

    .loading-needle{
      position: absolute;
      width: 10px;
      height: 38px;
      background: #ffffff;
      border-radius: 999px;
      left: 50%;
      top: 50%;
      transform-origin: center 85%;
      transform: translate(-50%, -85%) rotate(45deg);
      box-shadow: 0 0 10px rgba(255,255,255,.35);
      animation: needleSpin 1.2s ease-in-out infinite;
    }

    .loading-needle::after{
      content: '';
      position: absolute;
      bottom: -5px;
      left: 50%;
      transform: translateX(-50%);
      width: 14px;
      height: 14px;
      background: #ffffff;
      border-radius: 50%;
    }

    .loading-text{
      color: #ffffff;
      font-size: 16px;
      font-weight: 700;
      letter-spacing: .2px;
      text-shadow: 0 2px 10px rgba(0,0,0,.18);
    }

    @keyframes needleSpin{
      0%   { transform: translate(-50%, -85%) rotate(-35deg); }
      50%  { transform: translate(-50%, -85%) rotate(45deg); }
      100% { transform: translate(-50%, -85%) rotate(-35deg); }
    }

    @keyframes ringPulse{
      0%,100%{ transform: scale(1); opacity: 1; }
      50%{ transform: scale(1.03); opacity: .95; }
    }

    @keyframes fadeInUp{
      from{ opacity: 0; transform: translateY(8px); }
      to{ opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 992px){
      .ga-filter-actions{
        flex-direction:column;
        align-items:stretch;
      }

      .ga-btn-export{
        width:100%;
      }
    }

    @media (max-width: 767.98px){
      .page-wrap{
        padding:0 12px 24px;
        margin:18px auto;
      }

      .ga-page{
        padding:14px;
        border-radius:22px;
      }

      .ga-title{
        font-size:16px;
      }

      .ga-kpi-value{
        font-size:22px;
      }

      .ga-filter-card{
        padding:16px;
        border-radius:22px;
      }

      .ga-btn-light{
        min-height:56px;
        font-size:16px;
        border-radius:16px;
      }

      .ga-btn-export{
        min-height:58px;
        font-size:16px;
        border-radius:18px;
      }

      .loading-ring{
        width: 90px;
        height: 90px;
      }

      .loading-text{
        font-size: 14px;
      }
    }
  
    /* Refined original mint dashboard */
    .page-wrap{max-width:1500px;margin:24px auto;}
    .ga-page{padding:20px;}
    .ga-topbar,.ga-filter-card{padding:14px 16px;margin-bottom:14px;}
    .ga-kpi{padding:15px;border-top:3px solid var(--health-color,#0B7F6F);}
    .ga-kpi-label{min-height:38px;font-size:13px;font-weight:600;color:#334155;}
    .ga-kpi-label i{color:var(--health-color);font-size:18px;}
    .ga-kpi-value{font-size:30px;font-variant-numeric:tabular-nums;}
    .ga-kpi::after{width:70px;height:70px;opacity:.6;}
    .ga-kpi-badge .badge{font-size:11px;font-weight:500;}
    .ga-table{min-width:1120px;}
    .ga-table tbody td{padding:9px 7px!important;font-size:13px;}
    .ga-table thead th{padding:9px 5px!important;}
    .ga-table thead .filter-row th{height:auto;padding:6px!important;}
    .ga-table-head{padding:12px 16px;}
    .ga-table .health-badge{font-size:12px;padding:5px 9px;}
    .poverty-tag{display:inline-block;padding:5px 10px;border-radius:8px;background:#f1f5f9;color:#475569;font-size:12px;font-weight:600;}
    .poverty-tag[data-level="อยู่ลำบาก"]{background:#fee2e2;color:#b91c1c;}
    .poverty-tag[data-level="อยู่ยาก"]{background:#ffedd5;color:#9a3412;}
    .poverty-tag[data-level="อยู่พอได้"]{background:#dbeafe;color:#1d4ed8;}
    .poverty-tag[data-level="อยู่ดี"]{background:#dcfce7;color:#166534;}
    @media(min-width:1200px){.health-grid>.col-xl{flex:0 0 20%;max-width:20%;}}
    @media(max-width:767px){.ga-page{padding:12px;}.ga-kpi-value{font-size:26px;}}

  
    #detailModal .modal-dialog{max-width:980px}
    #detailModal .modal-content{border:0;border-radius:20px;overflow:hidden;background:#fff}
    #detailModal .modal-header{padding:16px 24px;border-bottom:1px solid #e5eeeb;background:#fff;color:#164e46}
    #detailModal .modal-body{padding:22px 24px;background:#fff}
    #detailModal .profile-head{display:flex;align-items:center;gap:15px;padding-bottom:18px;border-bottom:1px solid #e5eeeb;margin-bottom:18px}
    #detailModal .profile-avatar{flex:none;width:54px;height:54px;display:grid;place-items:center;background:#e5f5ef;color:#08765f;border-radius:16px;font-size:26px}
    #detailModal .profile-name{font-size:20px;font-weight:600;color:#142d29;overflow-wrap:anywhere}
    #detailModal .profile-meta{font-size:13px;color:#64748b;margin-top:5px}
    #detailModal .detail-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px}
    #detailModal .detail-section{min-width:0}
    #detailModal .section-title{font-size:14px;font-weight:600;color:#08765f;margin:0 0 10px;display:flex;gap:8px;align-items:center}
    #detailModal .detail-line{display:grid;grid-template-columns:116px minmax(0,1fr);gap:10px;padding:9px 0;border-bottom:1px solid #edf1ef;font-size:13px;align-items:start}
    #detailModal .detail-label{color:#64748b;font-weight:400}
    #detailModal .detail-value{color:#20352f;font-weight:500;overflow-wrap:anywhere;line-height:1.65}
    #detailModal .status-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin:0 0 20px}
    #detailModal .status-item{background:#f3f8f6;border-radius:12px;padding:11px 14px;min-width:0}
    #detailModal .status-item .detail-label{font-size:12px;margin-bottom:4px}
    #detailModal .status-value{font-size:14px;font-weight:600;color:#334155;overflow-wrap:anywhere}
    #detailModal .status-value[data-tone="green"]{color:#08765f} #detailModal .status-value[data-tone="orange"]{color:#a15b10} #detailModal .status-value[data-tone="red"]{color:#b42335} #detailModal .status-value[data-tone="blue"]{color:#1769a5}
    #detailModal .map-section{margin-top:22px}
    #detailModal .map-frame{border:1px solid #e2eae6;border-radius:14px;overflow:hidden;background:#f6f9f7}
    #detailModal iframe{display:block;width:100%;height:260px;border:0}
    #detailModal .modal-footer{padding:12px 24px;border-top:1px solid #e5eeeb;background:#fff}
    @media(max-width:767px){#detailModal .modal-body{padding:16px}#detailModal .modal-header,#detailModal .modal-footer{padding:12px 16px}#detailModal .detail-grid{grid-template-columns:1fr;gap:18px}#detailModal .profile-name{font-size:17px}#detailModal .detail-line{grid-template-columns:105px minmax(0,1fr)}#detailModal iframe{height:220px}}

  
.ppm-export-overlay{position:fixed;inset:0;z-index:100000;background:#0b261f88;display:flex;align-items:center;justify-content:center;padding:18px;backdrop-filter:blur(5px)}
.ppm-export-dialog{position:relative;width:min(450px,100%);background:#fff;border-radius:22px;padding:30px;text-align:center;color:#1c4538;box-shadow:0 28px 85px #0c302b45}
.ppm-export-symbol{width:64px;height:64px;margin:0 auto 17px;display:grid;place-items:center;border-radius:20px;background:#e3f6ed;color:#138266;font-size:32px}
.ppm-export-track{height:10px;background:#e8f1ec;border-radius:20px;overflow:hidden}.ppm-export-fill{height:100%;background:#16926e;transition:width .2s}.ppm-export-fill.indeterminate{width:35%;animation:exportMove 1.5s infinite ease-in-out}@keyframes exportMove{from{transform:translateX(-100%)}to{transform:translateX(300%)}}
</style>
</head>

<body class="app-bg">

@php
  $teal  = $teal  ?? '#0B7F6F';
  $teal2 = $teal2 ?? '#0B5B6B';
  $actionUrl = $actionUrl ?? route('health.index');

  $health      = $health ?? '';
  $district    = $district ?? '';
  $subdistrict = $subdistrict ?? '';
  $districtList    = $districtList ?? collect([]);
  $subdistrictList = $subdistrictList ?? collect([]);

  $house_id    = $house_id ?? '';
  $survey_year = $survey_year ?? '';
  $fname       = $fname ?? '';
  $lname       = $lname ?? '';
  $cid         = $cid ?? '';
  $agey        = $agey ?? '';
  $sex         = $sex ?? '';
  $age_range   = $age_range ?? request('age_range','');

  // =========================================================
  // ปีที่สำรวจอัตโนมัติ
  // =========================================================
  $startYear   = 2564;
  $currentYear = (int) date('Y') + 543;

  // สร้างปีตั้งแต่ปีปัจจุบันย้อนหลังถึงปีเริ่มต้น
  // และรวมกับปีที่ Controller ส่งมา (ถ้ามี)
  $yearList = collect($yearList ?? [])
      ->merge(range($currentYear, $startYear))
      ->map(fn($y) => (string) $y)
      ->unique()
      ->sortDesc()
      ->values();

  $HEALTH_OPTIONS = $HEALTH_OPTIONS ?? [
    'ปกติ',
    'ป่วยเรื้อรังที่ไม่ติดเตียง (เช่น หัวใจ เบาหวาน)',
    'พิการพึ่งตนเองได้',
    'ผู้ป่วยติดเตียง/พิการพึ่งตัวเองไม่ได้',
  ];

  $HEALTH_NULL_TOKEN = $HEALTH_NULL_TOKEN ?? '__NULL__';

  $counts = $counts ?? [];
  $rows   = $rows ?? collect([]);

  $healthBadge = function($h){
    $h = trim((string)$h);
    if ($h === 'ปกติ') return ['bg'=>'#0B7F6F','text'=>'#fff','label'=>$h, 'icon'=>'bi-heart-pulse-fill'];
    if ($h === 'ป่วยเรื้อรังที่ไม่ติดเตียง (เช่น หัวใจ เบาหวาน)') return ['bg'=>'#F6C277','text'=>'#1f2937','label'=>'ป่วยเรื้อรังไม่ติดเตียง', 'icon'=>'bi-activity'];
    if ($h === 'พิการพึ่งตนเองได้') return ['bg'=>'#0F9BD8','text'=>'#fff','label'=>$h, 'icon'=>'bi-person-check-fill'];
    if ($h === 'ผู้ป่วยติดเตียง/พิการพึ่งตัวเองไม่ได้') return ['bg'=>'#DC3545','text'=>'#fff','label'=>'ติดเตียง/พึ่งตัวเองไม่ได้', 'icon'=>'bi-person-fill-lock'];
    return ['bg'=>'#6B7280','text'=>'#fff','label'=>($h ?: 'ไม่ระบุ'), 'icon'=>'bi-question-circle-fill'];
  };

  $baseQueryParams = array_filter([
    'health'=>$health,
    'house_id'=>$house_id,
    'survey_year'=>$survey_year,
    'prefix'=>request('prefix',''),
    'poverty'=>request('poverty',''),
    'fname'=>$fname,
    'lname'=>$lname,
    'cid'=>$cid,
    'age_range'=>$age_range,
    'agey'=>$agey,
    'sex'=>$sex,
  ]);

  $totalRows = method_exists($rows,'total') ? (int)$rows->total() : count($rows);
@endphp

@include('layouts.topbar')

<div class="page-wrap">
  <div class="ga-page shadow-soft">

    <div class="ga-topbar">
      <div class="ga-brand">
        <div>
          <div class="ga-title">
            <i class="bi bi-heart-pulse-fill"></i>
            <span>ข้อมูลสุขภาพ</span>
          </div>
        </div>

        <span class="ga-chip">
          รายชื่อทั้งหมด <strong>{{ number_format($totalRows) }}</strong> รายการ
        </span>
      </div>
    </div>

    

    <div class="row g-3 mb-3 health-grid">
      @foreach(array_merge($HEALTH_OPTIONS, [$HEALTH_NULL_TOKEN]) as $healthIndex => $opt)
        @php
          $isActive = ($health === $opt);
          $apiItem = collect($apiSummary['items'] ?? [])->first(fn($item) => $opt === $HEALTH_NULL_TOKEN ? trim((string)($item['label'] ?? '')) === 'ไม่ระบุ' : (string)($item['field_value'] ?? '') === (string)($healthIndex + 1));
          $count = $apiItem['total'] ?? null;
          $b = $healthBadge($opt);
        @endphp

        <div class="col-md-6 col-xl">
          <a class="text-decoration-none"
             href="{{ $actionUrl }}?{{ http_build_query(array_filter([
                'health'=>$opt,
                'district'=>$district,
                'subdistrict'=>$subdistrict,
                'house_id'=>$house_id,
                'survey_year'=>$survey_year,
                'prefix'=>request('prefix',''),
    'poverty'=>request('poverty',''),
    'fname'=>$fname,
                'lname'=>$lname,
                'cid'=>$cid,
                'age_range'=>$age_range,
                'agey'=>$agey,
                'sex'=>$sex,
             ])) }}">
            <div style="--health-color:{{ $b['bg'] }}" class="ga-kpi {{ $isActive ? 'active' : '' }}">
              <div class="ga-kpi-label">
                <i class="bi {{ $b['icon'] }}"></i>
                {{ $opt === $HEALTH_NULL_TOKEN ? 'ไม่ระบุ' : $b['label'] }}
              </div>
              <h3 class="ga-kpi-value">{{ is_numeric($count) ? number_format($count) : '—' }}</h3>
              <div class="ga-kpi-unit">รวม</div>
              <div class="mt-3 pt-2 border-top" style="position:relative;z-index:1;font-size:12px">
                @foreach(['very_hard'=>['อยู่ลำบาก','#dc3545'],'hard'=>['อยู่ยาก','#b66b16'],'good'=>['อยู่พอได้','#2563eb'],'fair'=>['อยู่ดี','#15803d']] as $key=>$level)
                  <div class="d-flex justify-content-between py-1"><span style="color:{{ $level[1] }}">{{ $level[0] }}</span><strong>{{ is_numeric($apiItem[$key] ?? null) ? number_format($apiItem[$key]) : '—' }}</strong></div>
                @endforeach
                @if(is_numeric($apiItem['unspecified'] ?? null))
                  <div class="d-flex justify-content-between py-1"><span style="color:#64748b">ยังไม่ยืนยันระดับ</span><strong>{{ number_format($apiItem['unspecified']) }}</strong></div>
                @endif
              </div>
              <div class="ga-kpi-badge">
                <span class="badge rounded-pill" style="background:{{ $b['bg'] }};color:{{ $b['text'] }};">
                  {{ $isActive ? 'กำลังกรอง' : 'กดเพื่อกรอง' }}
                </span>
              </div>
            </div>
          </a>
        </div>
      @endforeach
    </div>
    
    @if($subdistrict !== '' || $house_id !== '' || $fname !== '' || $lname !== '' || $cid !== '' || $age_range !== '' || $agey !== '' || $sex !== '' || request('prefix'))<div class="small text-secondary mb-2">ยอดสรุปตามปีและอำเภอ ตัวกรองเพิ่มเติมมีผลเฉพาะรายชื่อ</div>@endif
    @if(!empty($apiSummary['items']) && collect($apiSummary['items'])->every(fn($i)=>is_numeric($i['total'] ?? null)))
      <div class="small fw-bold mb-3">รวม {{ number_format(collect($apiSummary['items'])->sum('total')) }} รายการ</div>
    @endif
    @if(!empty($apiNotice))<div class="alert alert-warning">{{ $apiNotice }}</div>@endif
    @if(!empty($apiSummary['error']))<div class="alert alert-warning">{{ $apiSummary['error'] }}</div>@endif

    @if(empty($apiSummary['error']) && in_array(request('poverty'), ['ยังไม่ยืนยันระดับ','ยังตรวจสอบข้อมูลไม่สำเร็จ'], true))
      <div class="alert alert-secondary py-2">{{ request('poverty') }}: {{ number_format($rows->total()) }} รายการที่พบตามตัวกรองปัจจุบัน</div>
    @endif


    <div class="ga-filter-card">
      <div class="row g-3 align-items-end">
        <div class="col-md-3">
          <label class="ga-filter-label">อำเภอ</label>
          <div class="dropdown">
            <button class="btn ga-btn-light w-100 dropdown-toggle" data-bs-toggle="dropdown">
              <i class="bi bi-geo-alt-fill me-1"></i>
              {{ !empty($district) ? "อ.{$district}" : "เลือกอำเภอ" }}
            </button>

            <ul class="dropdown-menu rounded-4 border-0 shadow dd-scroll w-100">
              <li>
                <a class="dropdown-item text-danger"
                   href="{{ $actionUrl }}?{{ http_build_query(array_filter(array_merge($baseQueryParams, ['district'=>'', 'subdistrict'=>'']))) }}">
                  ล้างตัวกรองอำเภอ
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>

              @foreach($districtList as $d)
                <li>
                  <a class="dropdown-item"
                     href="{{ $actionUrl }}?{{ http_build_query(array_filter(array_merge($baseQueryParams, ['district'=>$d, 'subdistrict'=>'']))) }}">
                    อ.{{ $d }}
                  </a>
                </li>
              @endforeach
            </ul>
          </div>
        </div>

        <div class="col-md-3">
          <label class="ga-filter-label">ตำบล</label>
          <div class="dropdown">
            <button class="btn ga-btn-light w-100 dropdown-toggle"
                    data-bs-toggle="dropdown"
                    @if(empty($district)) disabled @endif>
              <i class="bi bi-pin-map-fill me-1"></i>
              {{ !empty($subdistrict) ? "ต.{$subdistrict}" : "เลือกตำบล" }}
            </button>

            <ul class="dropdown-menu rounded-4 border-0 shadow dd-scroll w-100">
              <li>
                <a class="dropdown-item text-danger"
                   href="{{ $actionUrl }}?{{ http_build_query(array_filter(array_merge($baseQueryParams, ['district'=>$district, 'subdistrict'=>'']))) }}">
                  ล้างตัวกรองตำบล
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>

              @foreach($subdistrictList as $sd)
                <li>
                  <a class="dropdown-item"
                     href="{{ $actionUrl }}?{{ http_build_query(array_filter(array_merge($baseQueryParams, ['district'=>$district, 'subdistrict'=>$sd]))) }}">
                    ต.{{ $sd }}
                  </a>
                </li>
              @endforeach
            </ul>
          </div>
        </div>

        <div class="col-md-3">
          <label class="ga-filter-label">ส่งออกรายงาน</label>
          <a class="ga-btn-export w-100 justify-content-center"
     id="healthExportBtn" data-no-loading="1"
     href="{{ route('health.export', request()->query()) }}">
            <i class="bi bi-file-earmark-excel-fill"></i> Export Excel
          </a>
        </div>

        <div class="col-md-3">
          <label class="ga-filter-label">รีเซ็ตตัวกรอง</label>
          <a class="btn ga-btn-light w-100" href="{{ $actionUrl }}">
            <i class="bi bi-arrow-clockwise me-1"></i> ล้างทั้งหมด
          </a>
        </div>
      </div>
    </div>
    <div class="ga-table-panel">
      <div class="ga-table-head">
        <div>
          <div class="ga-table-head-title">ตารางรายชื่อบุคคล</div>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap text-muted" style="font-size:12px;">
          @if($health === $HEALTH_NULL_TOKEN)
            <span class="badge rounded-pill bg-secondary-subtle text-secondary border">ไม่ระบุ</span>
          @elseif($health !== '')
            <span class="badge rounded-pill bg-success-subtle text-success border">กรองตามสถานะสุขภาพ</span>
          @else
            <span class="badge rounded-pill bg-light text-dark border">ทั้งหมด</span>
          @endif
        </div>
      </div>

      <form method="GET" action="{{ $actionUrl }}" id="filterForm">
        @if(!empty($district)) <input type="hidden" name="district" value="{{ $district }}"> @endif
        @if(!empty($subdistrict)) <input type="hidden" name="subdistrict" value="{{ $subdistrict }}"> @endif

        <div class="table-responsive">
          <table class="table ga-table align-middle mb-0">
            <thead>
              <tr>
                <th style="min-width:90px;">ปีที่สำรวจ</th>
                <th style="min-width:140px;">รหัสบ้าน</th>
                <th>คำนำหน้า</th>
                <th style="min-width:140px;">ชื่อ</th>
                <th style="min-width:140px;">สกุล</th>
                <th style="min-width:120px;">อายุ</th>
                <th style="min-width:120px;">เพศ</th>
                <th style="min-width:280px;">สุขภาพ</th>
                <th>ระดับความเป็นอยู่</th><th style="min-width:140px;">รายละเอียด</th>
              </tr>

              <tr class="filter-row">
                <th>
                  <div class="filter-cell">
                    <select class="form-select form-select-sm" name="survey_year">
                      <option value="">ปีที่สำรวจ (ทั้งหมด)</option>
                      @foreach($yearList as $y)
                        <option value="{{ $y }}" @selected((string)$survey_year === (string)$y)>{{ $y }}</option>
                      @endforeach
                    </select>
                  </div>
                </th>

                <th>
                  <div class="filter-cell">
                    <div class="input-icon-wrap" style="max-width:130px">
                      <i class="bi bi-search"></i>
                      <input class="form-control form-control-sm" name="house_id" value="{{ $house_id }}" placeholder="รหัสบ้าน">
                    </div>
                  </div>
                </th>

                <th><div class="filter-cell"><select class="form-select form-select-sm" name="prefix">
                    <option value="">ทั้งหมด</option>
                    @foreach(['1'=>'นาย','2'=>'นาง','3'=>'นางสาว','4'=>'เด็กชาย','5'=>'เด็กหญิง'] as $code=>$label)
                    <option value="{{ $code }}" @selected((string)request('prefix') === (string)$code)>{{ $label }}</option>
                    @endforeach
                  </select></div></th>
                <th>
                  <div class="filter-cell">
                    <div class="input-icon-wrap" style="max-width:140px">
                      <i class="bi bi-search"></i>
                      <input class="form-control form-control-sm" name="fname" value="{{ $fname }}" placeholder="ชื่อ">
                    </div>
                  </div>
                </th>

                <th>
                  <div class="filter-cell">
                    <div class="input-icon-wrap" style="max-width:140px">
                      <i class="bi bi-search"></i>
                      <input class="form-control form-control-sm" name="lname" value="{{ $lname }}" placeholder="สกุล">
                    </div>
                  </div>
                </th>

                <th>
                  <div class="filter-cell">
                    <select class="form-select form-select-sm" name="age_range">
                      <option value="">ช่วงอายุ (ทั้งหมด)</option>
                      <option value="0-15"  @selected($age_range==='0-15')>0 – 15 ปี</option>
                      <option value="16-28" @selected($age_range==='16-28')>16 – 28 ปี</option>
                      <option value="29-44" @selected($age_range==='29-44')>29 – 44 ปี</option>
                      <option value="45-59" @selected($age_range==='45-59')>45 – 59 ปี</option>
                      <option value="60-78" @selected($age_range==='60-78')>60 – 78 ปี</option>
                      <option value="79-97" @selected($age_range==='79-97')>79 – 97 ปี</option>
                      <option value="98+"   @selected($age_range==='98+')>98 ปีขึ้นไป</option>
                    </select>
                  </div>
                </th>

                <th>
                  <div class="filter-cell">
                    <select class="form-select form-select-sm" name="sex">
                      <option value="">เพศ (ทั้งหมด)</option>
                      <option value="ชาย" @selected($sex === 'ชาย')>ชาย</option>
                      <option value="หญิง" @selected($sex === 'หญิง')>หญิง</option>
                    </select>
                  </div>
                </th>

                <th>
                  <div class="filter-cell">
                    <select class="form-select form-select-sm" name="health">
                      <option value="">สุขภาพ (ทั้งหมด)</option>
                      <option value="{{ $HEALTH_NULL_TOKEN }}" @selected($health === $HEALTH_NULL_TOKEN)>ไม่ระบุ</option>
                      @foreach($HEALTH_OPTIONS as $opt)
                        <option value="{{ $opt }}" @selected($health === $opt)>{{ $opt }}</option>
                      @endforeach
                    </select>
                  </div>
                </th>

                <th><select class="form-select form-select-sm" name="poverty"><option value="">ทั้งหมด</option>@foreach(['อยู่ลำบาก','อยู่ยาก','อยู่พอได้','อยู่ดี'] as $level)<option value="{{ $level }}" @selected(request('poverty') === $level)>{{ $level }}</option>@endforeach</select></th><th></th>
              </tr>
            </thead>

            <tbody>
              @forelse($rows as $r)
                @php $b = $healthBadge($r->human_Health ?? ''); @endphp

                <tr
                  data-house="{{ e($r->house_Id ?? '') }}"
                  data-district="{{ e($r->survey_District ?? '') }}"
                  data-subdistrict="{{ e($r->survey_Subdistrict ?? '') }}"
                  data-year="{{ e($r->survey_Year ?? '') }}"
                  data-order="{{ e($r->human_Order ?? '') }}"
                  data-title="{{ $r->human_Member_title ?? '' }}"
                  data-poverty="{{ $r->poverty_level_label ?? '' }}"
                  data-api-address="{{ $r->api_address ?? '' }}"
                  data-sex="{{ e($r->human_Sex ?? '') }}"
                  data-agey="{{ e($r->human_Age_y ?? '') }}"
                  data-health="{{ e($r->human_Health ?? '') }}"
                  data-lat="{{ e($r->latitude ?? '') }}"
                  data-lng="{{ e($r->longitude ?? '') }}"
                  data-cid="{{ e($r->human_Member_cid ?? '') }}"
                  data-phone="{{ e($r->survey_Informer_phone ?? '') }}"
                  data-fname="{{ e($r->human_Member_fname ?? '') }}"
                  data-lname="{{ e($r->human_Member_lname ?? '') }}"
                  data-house-number="{{ e($r->house_Number ?? '') }}"
                  data-village-no="{{ e($r->village_No ?? '') }}"
                  data-village-name="{{ e($r->village_Name ?? '') }}"
                  data-postcode="{{ e($r->survey_Postcode ?? '') }}"
                >
                  <td class="ps-3 fw-semibold">{{ $r->survey_Year ?? '-' }}</td>
                  <td class="fw-semibold">{{ $r->house_Id ?? '-' }}</td>
                  <td>{{ $r->human_Member_title ?: '-' }}</td>
                  <td>{{ $r->human_Member_fname ?? '-' }}</td>
                  <td>{{ $r->human_Member_lname ?? '-' }}</td>
                  <td>{{ ($r->human_Age_y ?? '') === '' ? '-' : $r->human_Age_y }}</td>
                  <td>{{ $r->human_Sex ?: '-' }}</td>
                  <td>
                    <span class="health-badge" style="background:{{ $b['bg'] }};color:{{ $b['text'] }};">
                      {{ $b['label'] }}
                    </span>
                  </td>
                  <td><span class="poverty-tag" data-level="{{ $r->poverty_level_label ?? '' }}">{{ trim((string)($r->poverty_level_label ?? '')) ?: 'ยังตรวจสอบข้อมูลไม่สำเร็จ' }}</span></td>
                  <td class="text-end pe-3" style="width:1%;white-space:nowrap;">
                    <button type="button"
                            class="btn btn-sm fw-semibold d-inline-flex align-items-center gap-1"
                            style="background:linear-gradient(135deg,#0ea5a4 0%,#2d74da 100%);color:#fff;border:none;border-radius:14px;padding:.5rem .9rem;box-shadow:0 8px 18px rgba(45,116,218,.18);"
                            data-bs-toggle="modal" data-bs-target="#detailModal"
                            onclick="openDetail(this.closest('tr'))">
                      <i class="bi bi-eye"></i>
                      <span>ดูรายละเอียด</span>
                    </button>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="10" class="text-center ga-empty">ไม่พบข้อมูล</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </form>

      @if($rows instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div class="py-3">
          <div class="text-center text-muted small mb-2">
            แสดง {{ $rows->firstItem() }}–{{ $rows->lastItem() }}
            จาก {{ number_format($rows->total()) }} รายการ
          </div>
          <div class="d-flex justify-content-center">
            {{ $rows->onEachSide(1)->links('pagination::bootstrap-5') }}
          </div>
        </div>
      @endif
    </div>
  </div>
</div>

<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
    <div class="modal-content shadow-lg">
      <div class="modal-header">
        <h2 class="modal-title fs-6 fw-semibold" id="detailModalTitle"><i class="bi bi-person-vcard me-2"></i>รายละเอียดบุคคล</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="ปิด"></button>
      </div>
      <div class="modal-body">
        <div class="profile-head">
          <div class="profile-avatar"><i class="bi bi-person"></i></div>
          <div class="flex-grow-1" style="min-width:0">
            <div class="profile-name"><span id="m_title"></span><span id="m_fname"></span> <span id="m_lname"></span></div>
            <div class="profile-meta">อายุ <span id="m_agey"></span> ปี <span class="mx-2">·</span> เพศ <span id="m_sex"></span> <span class="mx-2">·</span> สมาชิกคนที่ <span id="m_order"></span></div>
          </div>
        </div>
        <div class="status-row">
          <div class="status-item"><div class="detail-label"><i class="bi bi-heart-pulse me-1"></i>สุขภาพ</div><div class="status-value" id="m_health"></div></div>
          <div class="status-item"><div class="detail-label"><i class="bi bi-bar-chart me-1"></i>ระดับความเป็นอยู่</div><div class="status-value" id="m_poverty"></div></div>
        </div>
        <div class="detail-grid">
          <section class="detail-section">
            <h3 class="section-title"><i class="bi bi-house-door"></i> ข้อมูลครัวเรือน</h3>
            <div class="detail-line"><span class="detail-label">รหัสบ้าน</span><span class="detail-value" id="m_house"></span></div>
            <div class="detail-line"><span class="detail-label">ปีที่สำรวจ</span><span class="detail-value" id="m_year"></span></div>
            <div class="detail-line"><span class="detail-label">ที่อยู่</span><div class="detail-value" id="m_address"></div></div>
          </section>
          <section class="detail-section">
            <h3 class="section-title"><i class="bi bi-person-lines-fill"></i> ข้อมูลติดต่อและพิกัด</h3>
            <div class="detail-line"><span class="detail-label">บัตรประชาชน</span><span class="detail-value" id="m_cid"></span></div>
            <div class="detail-line"><span class="detail-label">เบอร์ติดต่อ</span><div class="detail-value d-flex flex-wrap align-items-center justify-content-between gap-2"><span id="m_phone"></span><a id="m_call" class="btn btn-sm btn-outline-success rounded-pill d-none" target="_self"><i class="bi bi-telephone me-1"></i>โทร</a></div></div>
            <div class="detail-line"><span class="detail-label">ละติจูด</span><span class="detail-value" id="m_lat"></span></div>
            <div class="detail-line"><span class="detail-label">ลองจิจูด</span><span class="detail-value" id="m_lng"></span></div>
          </section>
        </div>
        <section class="map-section">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2"><h3 class="section-title mb-0"><i class="bi bi-geo-alt"></i> ตำแหน่งครัวเรือน</h3><a id="m_map_link" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-success rounded-pill d-none">Google Maps <i class="bi bi-arrow-up-right"></i></a></div>
          <div class="map-frame"><div id="m_map_wrap" style="display:none"><iframe id="m_map_iframe" title="แผนที่ตำแหน่งครัวเรือน" loading="lazy"></iframe></div><div id="m_map_empty" class="text-center text-secondary small py-4">ไม่มีพิกัดแผนที่</div></div>
        </section>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">ปิดรายละเอียด</button></div>
    </div>
  </div>
</div>

<div id="loadingOverlay" class="loading-overlay">
  <div class="loading-modal">
    <div class="loading-ring">
      <div class="loading-needle"></div>
    </div>
    <div class="loading-text">กำลังประมวลผล</div>
  </div>
</div>

<script>
  function showLoading() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) overlay.style.display = 'flex';
  }

  function hideLoading() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) overlay.style.display = 'none';
  }

  function submitWithLoading(form, delay = 0) {
    if (!form) return;
    showLoading();
    setTimeout(() => form.submit(), delay);
  }

  function openDetail(row){
    const d = row.dataset;

    const set = (id, val, fallback='-') => {
      const el = document.getElementById(id);
      if (!el) return;
      const v = (val ?? '').toString().trim();
      el.textContent = v !== '' ? v : fallback;
    };

    set('m_house', d.house);
    const cleanAddress = value => {
      const v = String(value ?? '').trim();
      return /^(?:-|—|null|undefined|ไม่ระบุ)$/i.test(v) ? '' : v;
    };
    const house = cleanAddress(d.houseNumber);
    const moo = cleanAddress(d.villageNo);
    const village = cleanAddress(d.villageName);
    const tambon = cleanAddress(d.subdistrict);
    const amphoe = cleanAddress(d.district);
    const postcode = cleanAddress(d.postcode);
    const apiAddress = cleanAddress(d.apiAddress);
    const sqlAddress = [
      house && 'บ้านเลขที่ ' + house,
      moo && 'หมู่ที่ ' + moo,
      village && (/^บ้าน/.test(village) ? village : 'บ้าน ' + village),
      tambon && 'ต. ' + tambon,
      amphoe && 'อ. ' + amphoe,
      (house || moo || village || tambon || amphoe) && 'จ.พัทลุง',
      postcode
    ].filter(Boolean).join(' ');
    const completeAddress = house && tambon && amphoe;
    set('m_address', completeAddress ? sqlAddress : (apiAddress || sqlAddress));
    set('m_year', d.year);

    const latv = (d.lat ?? '').toString().trim();
    const lngv = (d.lng ?? '').toString().trim();
    set('m_lat', latv);
    set('m_lng', lngv);

    set('m_order', d.order);
    set('m_sex', d.sex);
    set('m_agey', d.agey);
    set('m_title', d.title, '');
    set('m_poverty', d.poverty, 'ยังตรวจสอบข้อมูลไม่สำเร็จ');
    set('m_fname', d.fname);
    set('m_lname', d.lname);
    set('m_cid', d.cid);
    set('m_phone', d.phone);

    const hv = (d.health ?? '').toString().trim();
    const healthEl = document.getElementById('m_health');
    if (healthEl) {
      healthEl.textContent = hv || 'ไม่ระบุ';
      healthEl.dataset.tone = hv === 'ปกติ' ? 'green' : hv.includes('ไม่ติดเตียง') ? 'orange' : hv.includes('ติดเตียง') ? 'red' : hv.includes('พิการ') ? 'blue' : '';
    }
    const povertyEl = document.getElementById('m_poverty');
    if (povertyEl) povertyEl.dataset.tone = ({'อยู่ลำบาก':'red','อยู่ยาก':'orange','อยู่พอได้':'blue','อยู่ดี':'green'})[d.poverty] || '';

    const phone = (d.phone ?? '').toString().trim();
    const callBtn = document.getElementById('m_call');
    if (callBtn) {
      const clean = phone.replace(/\s+/g,'');
      if (clean) {
        callBtn.href = `tel:${clean}`;
        callBtn.classList.remove('d-none');
      } else {
        callBtn.href = '#';
        callBtn.classList.add('d-none');
      }
    }

    const wrap   = document.getElementById('m_map_wrap');
    const empty  = document.getElementById('m_map_empty');
    const iframe = document.getElementById('m_map_iframe');
    const link   = document.getElementById('m_map_link');

    const latNum = Number(latv);
    const lngNum = Number(lngv);
    const hasLatLng = String(latv ?? '').trim() !== '' && String(lngv ?? '').trim() !== ''
      && Number.isFinite(latNum) && Number.isFinite(lngNum)
      && latNum >= -90 && latNum <= 90 && lngNum >= -180 && lngNum <= 180
      && !(latNum === 0 && lngNum === 0);

    if (wrap && empty && iframe && link) {
      if (hasLatLng) {
        const q = encodeURIComponent(`${latNum},${lngNum}`);
        iframe.src = `https://www.google.com/maps?q=${q}&z=16&output=embed`;
        link.href  = `https://www.google.com/maps?q=${q}&z=16`;
        wrap.style.display  = 'block';
        empty.style.display = 'none';
        link.classList.remove('d-none');
      } else {
        iframe.src = '';
        link.href  = '#';
        wrap.style.display  = 'none';
        empty.style.display = 'block';
        link.classList.add('d-none');
      }
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('filterForm');

    if (filterForm) {
      filterForm.addEventListener('submit', function(e){
        e.preventDefault();
        submitWithLoading(filterForm);
      });
    }

    document.querySelectorAll('#filterForm thead select').forEach(el => {
      el.addEventListener('change', () => submitWithLoading(filterForm, 0));
    });

    document.querySelectorAll('#filterForm thead input').forEach(el => {
      el.addEventListener('keydown', function(e){
        if (e.key === 'Enter') {
          e.preventDefault();
          submitWithLoading(filterForm, 0);
        }
      });
    });

   document.querySelectorAll('a[href]').forEach(link => {
  if (
    link.href &&
    !link.href.startsWith('javascript:') &&
    !link.hasAttribute('target') &&
    !link.closest('.modal') &&
    !link.dataset.bsToggle &&
    !link.dataset.noLoading
  ) {
    link.addEventListener('click', function(){
      showLoading();
    });
  }
});

    window.addEventListener('pageshow', function(){
      hideLoading();
    });
  });
</script>


<script>
document.getElementById('healthExportBtn')?.addEventListener('click', async function(e){
 e.preventDefault(); const btn=this; if(btn.dataset.busy)return; btn.dataset.busy='1';
 const overlay=document.createElement('div'); overlay.className='ppm-export-overlay';
 overlay.innerHTML=`<div class="ppm-export-dialog" role="dialog" aria-modal="true"><div class="ppm-export-symbol"><i class="bi bi-file-earmark-excel"></i></div><h5 class="fw-bold">กำลังเตรียมไฟล์ Excel</h5><p class="small text-secondary" id="exportMessage" aria-live="polite">กำลังส่งงาน...</p><div class="ppm-export-track"><div class="ppm-export-fill indeterminate"></div></div><div class="small mt-2" id="exportStatus"></div><button type="button" class="btn btn-outline-success mt-4" id="exportClose">ซ่อนหน้าต่าง</button></div>`;
 document.body.appendChild(overlay);
 const msg=overlay.querySelector('#exportMessage'), status=overlay.querySelector('#exportStatus'), fill=overlay.querySelector('.ppm-export-fill');
 overlay.querySelector('#exportClose').onclick=()=>{overlay.style.display='none';};
 const base=new URL(btn.href); const storageKey='ppm-health-export-job:'+base.search;
 try {
  let id=sessionStorage.getItem(storageKey);
  if(!id){
   const res=await fetch(@json(route('health.export.start')),{method:'POST',credentials:'same-origin',headers:{'X-CSRF-TOKEN':@json(csrf_token()),'Accept':'application/json','Content-Type':'application/json'},body:JSON.stringify(Object.fromEntries(base.searchParams))});
   if(!res.ok)throw new Error('HTTP '+res.status); id=(await res.json()).id; sessionStorage.setItem(storageKey,id);
  }
  const poll=new URL(base);poll.search='';poll.searchParams.set('job',id);
  while(true){
   const res=await fetch(poll,{credentials:'same-origin',cache:'no-store',headers:{Accept:'application/json'}});
   if(!res.ok){if(res.status===404)sessionStorage.removeItem(storageKey);throw new Error('HTTP '+res.status);}
   const d=await res.json();
   if(d.status==='failed'){sessionStorage.removeItem(storageKey);throw new Error('งานส่งออกไม่สำเร็จ กรุณาตรวจสอบ Worker และ Log');}
   if(d.status==='done'){
    fill.classList.remove('indeterminate');fill.style.width='100%';msg.textContent='ไฟล์พร้อมดาวน์โหลด';status.textContent='100% • '+Number(d.written).toLocaleString()+' รายการ';
    poll.searchParams.set('download','1');
    const a=document.createElement('a');
    a.href=poll.href;
    a.setAttribute('download','');
    a.setAttribute('data-no-loading','1');
    a.style.display='none';
    document.body.appendChild(a);
    a.click();
    a.remove();
    sessionStorage.removeItem(storageKey);
    overlay.querySelector('h5').textContent='เตรียมไฟล์ Excel สำเร็จ';
    msg.textContent='ส่งคำขอดาวน์โหลดแล้ว';
    setTimeout(()=>overlay.remove(),1200);
    break;
   }
   msg.textContent = ({
    queued: 'กำลังเตรียมข้อมูล',
    summary: 'กำลังตรวจสอบข้อมูล',
    api: 'กำลังรวบรวมข้อมูล',
    sql: 'กำลังประมวลผลข้อมูล',
    write: 'กำลังสร้างไฟล์ Excel'
})[d.stage] || 'กำลังประมวลผล';
   if(d.total>0){const n=Math.min(99,Math.floor(d.processed/d.total*100));fill.classList.remove('indeterminate');fill.style.width=n+'%';status.textContent=n+'% • ตรวจสอบ '+Number(d.processed).toLocaleString()+' / '+Number(d.total).toLocaleString()+' • ส่งออกแล้ว '+Number(d.written).toLocaleString();}
   if(Date.now()/1000-d.updated>300)msg.textContent+=' (ยังไม่ได้รับสถานะใหม่เกิน 5 นาที)';
   await new Promise(r=>setTimeout(r,2000));
  }
 }catch(err){overlay.style.display='';msg.textContent=err.message;fill.classList.remove('indeterminate');status.textContent='กด Export อีกครั้งเพื่อตรวจสอบงาน';}
 finally{delete btn.dataset.busy;overlay.querySelector('#exportClose').textContent='ปิด';overlay.querySelector('#exportClose').onclick=()=>overlay.remove();}
});
</script>
</body>
</html>
