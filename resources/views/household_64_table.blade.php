{{-- resources/views/household_64.blade.php --}}
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

@php
  $survey_year = $survey_year ?? request('survey_year','');
@endphp

<title>ข้อมูลครัวเรือน {{ $survey_year ? "ปี {$survey_year}" : "ทุกปี" }}</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

  .ga-filter{
    background:#fff;
    border:1px solid #d8e8ef;
    border-radius:14px;
    min-height:46px;
    font-size:13px;
    color:#1f2937;
    box-shadow:none !important;
  }

  .ga-filter:focus{
    border-color:#0ea5a4;
    box-shadow:0 0 0 .15rem rgba(14,165,164,.12) !important;
  }

  .ga-btn{
    background:linear-gradient(135deg,#0ea5a4 0%,#2d74da 100%);
    border:none;
    color:#fff;
    border-radius:14px;
    min-height:46px;
    font-size:13px;
    font-weight:700;
    box-shadow:0 8px 18px rgba(45,116,218,.18);
  }

  .ga-btn:hover{
    color:#fff;
    opacity:.96;
    transform:translateY(-1px);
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

  .ga-kpi{
    background:linear-gradient(135deg,#ffffff 0%,#f9fcff 100%);
    border:1px solid #dcecf2;
    padding:18px;
    min-height:110px;
    border-radius:22px;
    box-shadow:0 10px 24px rgba(2, 6, 23, .05);
    position:relative;
    overflow:hidden;
    height:100%;
     min-height:120px;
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
    line-height:1.2;
    position:relative;
    z-index:1;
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
  background:#fff;
  border:1px solid #dcecf2;
  margin-top:18px;
  border-radius:22px;
  overflow:hidden;
  box-shadow:0 14px 32px rgba(15,23,42,.08);
}

.ga-table-head{
  display:flex;
  justify-content:space-between;
  align-items:center;
  flex-wrap:wrap;
  gap:12px;
  padding:18px 20px;
  border-bottom:1px solid #e5edf4;
  background:linear-gradient(135deg,#ffffff 0%,#eefaf7 100%);
}

.ga-table-head-title{
  font-size:16px;
  font-weight:800;
  color:#0f172a;
}

.ga-table-head-sub{
  font-size:12px;
  color:#64748b;
  margin-top:4px;
}

.table-responsive{
  padding:0;
  overflow:auto !important;
  max-height:72vh;
}

.ga-table{
  width:100%;
  min-width:1280px;
  margin-bottom:0;
  border-collapse:separate;
  border-spacing:0;
  font-size:12px;
}

.ga-table thead th{
  background:linear-gradient(180deg,#e8f2fb,#d7e8f6) !important;
  color:#0f172a !important;
  border:none !important;
  border-right:1px solid #cbdceb !important;
  border-bottom:1px solid #cbdceb !important;
  text-align:center;
  vertical-align:middle;
  white-space:nowrap;
  padding:10px 8px;
  font-weight:800;
  position:sticky;
  top:0;
  z-index:10;
}

.ga-table thead .filter-row th{
  background:#f8fbff !important;
  padding:8px 7px;
  top:41px;
  z-index:9;
}

.ga-table tbody td{
  border:none;
  border-right:1px solid #e2eaf2;
  border-bottom:1px solid #e2eaf2;
  padding:11px 9px;
  vertical-align:middle;
  background:#fff;
  white-space:nowrap;
}

.ga-table tbody tr:nth-child(even) td{
  background:#f8fbff;
}

.ga-table tbody tr:hover td{
  background:#edf8ff;
}

.ga-table tbody td:first-child{
  font-weight:800;
  color:#0B5B6B;
}

.ga-table .form-control,
.ga-table .form-select{
  border-radius:10px;
  border:1px solid #d7e2ea;
  min-height:36px;
  font-size:12px;
  box-shadow:none !important;
}

.ga-table .form-control:focus,
.ga-table .form-select:focus{
  border-color:#0ea5a4;
  box-shadow:0 0 0 .12rem rgba(14,165,164,.12) !important;
} 
  .ga-empty{
    padding:28px 10px !important;
    color:#94a3b8;
    font-size:13px;
  }

  .subcode{
    font-size:11px;
    color:#6b7280;
    line-height:1.1;
    margin-top:2px;
  }

  .ga-badge-soft{
    display:inline-flex;
    align-items:center;
    gap:.35rem;
    padding:.38rem .7rem;
    border-radius:999px;
    font-size:11px;
    font-weight:700;
  }

  .ga-badge-green{
    background:#dcfce7;
    color:#166534;
    border:1px solid #bbf7d0;
  }

  .ga-badge-red{
    background:#fee2e2;
    color:#b91c1c;
    border:1px solid #fecaca;
  }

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
      justify-content:flex-start;
      flex-direction:column;
      align-items:stretch;
    }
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
  @media (max-width: 768px){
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

    .ga-filter,
    .ga-btn,
    .ga-btn-light{
      min-height:56px;
      font-size:16px;
      border-radius:16px;
    }

    .loading-ring{
      width: 90px;
      height: 90px;
    }

    .loading-text{
      font-size: 14px;
    }
    
  }
  
  
.detail-section{
  background:#fff;
  border:1px solid #dbeafe;
  border-radius:18px;
  overflow:hidden;
  box-shadow:0 10px 24px rgba(15,23,42,.06);
}

.detail-section-title{
  padding:13px 16px;
  background:linear-gradient(135deg,#ecfeff,#f8fafc);
  border-bottom:1px solid #dbeafe;
  font-size:14px;
  font-weight:800;
  color:#0B5B6B;
  display:flex;
  align-items:center;
  gap:8px;
}

.detail-table{
  width:100%;
  margin:0;
  font-size:13px;
}

.detail-table th{
  width:18%;
  background:#f8fafc;
  color:#475569;
  font-weight:800;
  border-color:#e5edf4 !important;
  padding:12px 14px !important;
  white-space:nowrap;
}

.detail-table td{
  width:32%;
  color:#0f172a;
  font-weight:700;
  border-color:#e5edf4 !important;
  padding:12px 14px !important;
  background:#fff;
}

.detail-kpi{
  background:linear-gradient(135deg,#ffffff,#f8fffd);
  border:1px solid #dbeafe;
  border-radius:18px;
  padding:16px;
  height:100%;
  box-shadow:0 8px 18px rgba(15,23,42,.05);
}

.detail-kpi-label{
  font-size:12px;
  color:#64748b;
  font-weight:700;
  margin-bottom:6px;
}

.detail-kpi-value{
  font-size:24px;
  color:#0B7F6F;
  font-weight:900;
  line-height:1.2;
}

.member-table{
  margin:0;
  font-size:13px;
}

.member-table thead th{
  background:linear-gradient(135deg,#0B5B6B,#0B7F6F) !important;
  color:#fff !important;
  border-color:#0B7F6F !important;
  padding:11px 12px !important;
  font-weight:800;
}

.member-table tbody td{
  padding:11px 12px !important;
  border-color:#e5edf4 !important;
  background:#fff;
  font-weight:600;
}

.member-table tbody tr:nth-child(even) td{
  background:#f8fafc;
}

.member-no{
  width:30px;
  height:30px;
  border-radius:999px;
  background:#e0f2fe;
  color:#0369a1;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  font-weight:900;
}
@media(max-width:768px){
  .detail-grid{
    grid-template-columns:1fr;
  }
}


/* ===== Welfare-style clean filters for household page ===== */
.filter-card-clean{
  padding:20px!important;
  border-radius:28px!important;
  overflow:visible!important;
}
.filter-section{
  padding-bottom:16px;
  margin-bottom:16px;
  border-bottom:1px dashed #dbe7ef;
}
.filter-section:last-of-type{
  padding-bottom:0;
  margin-bottom:0;
  border-bottom:0;
}
.filter-section-title{
  display:flex;
  align-items:center;
  gap:8px;
  font-size:13px;
  font-weight:800;
  color:#0B5B6B;
  margin-bottom:12px;
}
.filter-section-title i{
  width:30px;
  height:30px;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  border-radius:11px;
  background:#ecfdf5;
  color:#0B7F6F;
}
.filter-grid-clean{
  display:grid;
  grid-template-columns:repeat(6,minmax(0,1fr));
  gap:14px 16px;
  align-items:end;
}
.area-grid{
  grid-template-columns:
  1fr
  1fr
  1fr
  1fr
  .9fr
  .9fr;
}
.filter-field{min-width:0;}
.filter-input-full,
.filter-field .input-icon-wrap{
  max-width:none!important;
  width:100%!important;
}
.filter-card-clean .ga-input,
.filter-card-clean .ga-filter,
.filter-card-clean .ga-btn-light,
.filter-card-clean .ga-btn-export{
  width:100%;
  min-height:46px!important;
  border-radius:16px!important;
  font-size:13px!important;
  font-weight:700!important;
}
.filter-card-clean .ga-input,
.filter-card-clean .ga-filter{
  border:1px solid #d8e8ef!important;
  background:#fff!important;
  box-shadow:0 4px 12px rgba(15,23,42,.035)!important;
}
.filter-card-clean .ga-input:focus,
.filter-card-clean .ga-filter:focus{
  border-color:#0ea5a4!important;
  box-shadow:0 0 0 .18rem rgba(14,165,164,.12)!important;
}
.search-main-btn{
  min-height:42px;
  border-radius:999px;
  padding:0 22px;
  background:linear-gradient(135deg,#0B7F6F,#0ea5a4);
  color:#fff;
  border:none;
  font-size:13px;
  font-weight:800;
  box-shadow:0 10px 22px rgba(11,127,111,.18);
}
.search-main-btn:hover{color:#fff;transform:translateY(-1px);}
.ga-table thead .filter-row{display:none!important;}
.ga-table{min-width:1080px!important;}
.ga-table tbody td{padding:14px 12px!important;vertical-align:middle!important;}
.ga-table tbody tr:hover td{background:#f0fdfa!important;}
@media(max-width:1200px){
  .filter-grid-clean,.area-grid{grid-template-columns:repeat(2,minmax(0,1fr));}
}
@media(max-width:768px){
  .filter-grid-clean,.area-grid{grid-template-columns:1fr;}
}


/* ===== Welfare-like hero for household ===== */
.household-hero{
  position:relative;
  overflow:hidden;
  background:radial-gradient(circle at 85% 15%,rgba(255,255,255,.25),transparent 25%),
             linear-gradient(135deg,#0B7F6F 0%,#0B5B6B 55%,#064E45 100%);
  border-radius:28px;
  padding:26px;
  color:#fff;
  margin-bottom:20px;
  box-shadow:0 18px 38px rgba(11,127,111,.25);
}
.household-hero::before{
  content:'';
  position:absolute;
  width:180px;
  height:180px;
  border-radius:50%;
  right:-60px;
  bottom:-70px;
  background:rgba(255,255,255,.12);
}
.household-hero>*{position:relative;z-index:1;}
.hero-icon{
  width:64px;
  height:64px;
  border-radius:22px;
  display:flex;
  align-items:center;
  justify-content:center;
  background:rgba(255,255,255,.18);
  border:1px solid rgba(255,255,255,.25);
  font-size:32px;
}
.hero-title{
  font-size:26px;
  font-weight:800;
  margin:0;
}
.hero-sub{
  font-size:13px;
  opacity:.92;
  margin-top:6px;
}
.hero-chip{
  display:inline-flex;
  align-items:center;
  gap:8px;
  background:rgba(255,255,255,.16);
  border:1px solid rgba(255,255,255,.28);
  color:#fff;
  padding:9px 14px;
  border-radius:999px;
  font-size:13px;
  font-weight:700;
}


/* ===== Household table polish like welfare ===== */
.household-code{
  font-weight:800;
  color:#0B7F6F;
}
.household-sub{
  font-size:11px;
  color:#64748b;
  margin-top:3px;
}
.person-mini{
  min-width:230px;
}
.person-mini .name{
  font-size:13px;
  font-weight:800;
  color:#0f172a;
}
.person-mini .id{
  display:block;
  font-size:11px;
  color:#64748b;
  margin-top:4px;
}
.address-mini{
  min-width:280px;
  white-space:normal;
  line-height:1.55;
}
.contact-mini{
  font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono","Courier New",monospace;
  color:#334155;
}
.detail-btn{
  background:linear-gradient(135deg,#0B7F6F,#0ea5a4)!important;
  color:#fff!important;
  border:none!important;
  border-radius:14px!important;
  padding:.48rem .85rem!important;
  font-size:12px!important;
  font-weight:800!important;
  box-shadow:0 8px 18px rgba(11,127,111,.18)!important;
}
.detail-btn:hover{
  color:#fff!important;
  transform:translateY(-1px);
}


/* ===== FORCE HOUSEHOLD PAGE TO MATCH WELFARE STYLE ===== */
body{font-family:'Prompt',sans-serif!important;margin:0;color:#0f172a;}
.app-bg{
  min-height:100vh!important;
  background:radial-gradient(circle at 10% 5%,rgba(14,165,164,.20),transparent 28%),
             radial-gradient(circle at 95% 10%,rgba(45,116,218,.15),transparent 30%),
             linear-gradient(135deg,#dff5f7 0%,#ecf9f3 48%,#f6fbff 100%)!important;
}
.page-wrap{max-width:1500px!important;margin:30px auto!important;padding:0 18px 36px!important;}
.ga-page{
  background:rgba(255,255,255,.88)!important;
  border:1px solid rgba(255,255,255,.75)!important;
  border-radius:30px!important;
  padding:22px!important;
  box-shadow:0 18px 38px rgba(15,23,42,.09)!important;
  backdrop-filter:blur(8px)!important;
}
.ga-topbar{display:none!important;}

.hero{
  position:relative!important;
  overflow:hidden!important;
  background:radial-gradient(circle at 85% 15%,rgba(255,255,255,.25),transparent 25%),
             linear-gradient(135deg,#0B7F6F 0%,#0B5B6B 55%,#064E45 100%)!important;
  border-radius:28px!important;
  padding:26px!important;
  color:#fff!important;
  margin-bottom:20px!important;
  box-shadow:0 18px 38px rgba(11,127,111,.25)!important;
}
.hero::before{
  content:''!important;
  position:absolute!important;
  width:180px!important;
  height:180px!important;
  border-radius:50%!important;
  right:-60px!important;
  bottom:-70px!important;
  background:rgba(255,255,255,.12)!important;
}
.hero::after{
  content:''!important;
  position:absolute!important;
  width:90px!important;
  height:90px!important;
  border-radius:50%!important;
  right:90px!important;
  top:-30px!important;
  background:rgba(255,255,255,.10)!important;
}
.hero>*{position:relative!important;z-index:1!important;}
.hero-icon{
  width:64px!important;
  height:64px!important;
  border-radius:22px!important;
  display:flex!important;
  align-items:center!important;
  justify-content:center!important;
  background:rgba(255,255,255,.18)!important;
  border:1px solid rgba(255,255,255,.25)!important;
  font-size:32px!important;
}
.hero-title{font-size:26px!important;font-weight:800!important;margin:0!important;}
.hero-sub{font-size:13px!important;opacity:.92!important;margin-top:6px!important;}
.edu-chip{
  display:inline-flex!important;
  align-items:center!important;
  gap:8px!important;
  background:rgba(255,255,255,.16)!important;
  border:1px solid rgba(255,255,255,.28)!important;
  color:#fff!important;
  padding:9px 14px!important;
  border-radius:999px!important;
  font-size:13px!important;
  font-weight:700!important;
}

.ga-filter-card,.ga-kpi,.ga-note,.ga-table-panel{
  background:linear-gradient(135deg,#fff,#f9fcff)!important;
  border:1px solid #dcecf2!important;
  border-radius:24px!important;
  box-shadow:0 10px 24px rgba(15,23,42,.06)!important;
}
.ga-kpi{
  padding:18px!important;
  height:100%!important;
  min-height:125px!important;
  position:relative!important;
  overflow:hidden!important;
  background:linear-gradient(135deg,#ffffff 0%,#f6fffb 100%)!important;
  border:1px solid #d7eee8!important;
  transition:.2s ease!important;
}
.ga-kpi:hover{
  transform:translateY(-4px)!important;
  box-shadow:0 20px 40px rgba(11,127,111,.15)!important;
  border-color:#9ddccd!important;
}
.ga-kpi::after{
  content:''!important;
  width:95px!important;
  height:95px!important;
  border-radius:50%!important;
  position:absolute!important;
  right:-28px!important;
  top:-28px!important;
  background:linear-gradient(135deg,rgba(11,127,111,.16),rgba(11,91,107,.08))!important;
}
.ga-kpi-label{
  color:#64748b!important;
  font-size:12px!important;
  font-weight:700!important;
  display:flex!important;
  align-items:center!important;
  gap:7px!important;
  position:relative!important;
  z-index:1!important;
}
.ga-kpi-value{
  font-size:30px!important;
  font-weight:800!important;
  color:#0B5B6B!important;
  margin:8px 0 0!important;
  line-height:1!important;
  position:relative!important;
  z-index:1!important;
}
.ga-kpi-unit{
  font-size:12px!important;
  color:#94a3b8!important;
  margin-top:6px!important;
  position:relative!important;
  z-index:1!important;
}
.ga-note{
  padding:14px 16px!important;
  margin-bottom:18px!important;
  font-size:12px!important;
  color:#475569!important;
  background:linear-gradient(135deg,#ffffff 0%,#ecfdf5 100%)!important;
  border:1px solid #bfe8df!important;
}
.ga-note i{color:#0B7F6F!important;}

.filter-card-clean{
  padding:20px!important;
  border-radius:28px!important;
  overflow:visible!important;
  margin-bottom:18px!important;
}
.filter-section{
  padding-bottom:16px!important;
  margin-bottom:16px!important;
  border-bottom:1px dashed #dbe7ef!important;
}
.filter-section:last-of-type{
  padding-bottom:0!important;
  margin-bottom:0!important;
  border-bottom:0!important;
}
.filter-section-title{
  display:flex!important;
  align-items:center!important;
  gap:8px!important;
  font-size:13px!important;
  font-weight:800!important;
  color:#0B5B6B!important;
  margin-bottom:12px!important;
}
.filter-section-title i{
  width:30px!important;
  height:30px!important;
  display:inline-flex!important;
  align-items:center!important;
  justify-content:center!important;
  border-radius:11px!important;
  background:#ecfdf5!important;
  color:#0B7F6F!important;
}
.filter-grid-clean{
  display:grid!important;
  grid-template-columns:repeat(4,minmax(0,1fr))!important;
  gap:14px 16px!important;
  align-items:end!important;
}
.area-grid{grid-template-columns:1.2fr 1.2fr .85fr .85fr!important;}
.filter-field{min-width:0!important;}
.filter-input-full,.filter-field .input-icon-wrap{
  max-width:none!important;
  width:100%!important;
}
.filter-card-clean .ga-input,
.filter-card-clean .ga-filter,
.filter-card-clean .ga-btn-light,
.filter-card-clean .ga-btn-export{
  width:100%!important;
  min-height:46px!important;
  border-radius:16px!important;
  font-size:13px!important;
  font-weight:700!important;
}
.filter-card-clean .ga-input,
.filter-card-clean .ga-filter{
  border:1px solid #d8e8ef!important;
  background:#fff!important;
  box-shadow:0 4px 12px rgba(15,23,42,.035)!important;
}
.ga-filter-actions{
  margin-top:16px!important;
  padding-top:16px!important;
  border-top:1px dashed #d8e8ef!important;
  display:flex!important;
  justify-content:space-between!important;
  align-items:center!important;
  gap:12px!important;
  flex-wrap:wrap!important;
}
.search-main-btn{
  min-height:42px!important;
  border-radius:999px!important;
  padding:0 22px!important;
  background:linear-gradient(135deg,#0B7F6F,#0ea5a4)!important;
  color:#fff!important;
  border:none!important;
  font-size:13px!important;
  font-weight:800!important;
  box-shadow:0 10px 22px rgba(11,127,111,.18)!important;
}
.ga-table-panel{
  overflow:hidden!important;
  margin-top:18px!important;
  border-radius:26px!important;
}
.ga-table-head{
  padding:18px 20px!important;
  border-bottom:1px solid #e5edf4!important;
  background:linear-gradient(135deg,#f8fcff,#f3fbf8)!important;
}
.ga-table{
  min-width:980px!important;
  width:100%!important;
  font-size:13px!important;
}
.ga-table thead th{
  background:#d9e7f5!important;
  border:1px solid #bfcddd!important;
  text-align:center!important;
  white-space:nowrap!important;
  vertical-align:middle!important;
  color:#1e293b!important;
  font-weight:800!important;
  padding:10px 8px!important;
}
.ga-table tbody td{
  border:1px solid #d5dfeb!important;
  padding:.78rem!important;
  vertical-align:middle!important;
  font-size:13px!important;
  background:#fff!important;
  color:#1e293b!important;
}
.ga-table tbody tr:nth-child(even) td{background:#f8fbff!important;}
.ga-table tbody tr:hover td{background:#eefdf8!important;}
@media(max-width:1200px){
  .filter-grid-clean,.area-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important;}
}
@media(max-width:768px){
  .filter-grid-clean,.area-grid{grid-template-columns:1fr!important;}
  .hero-title{font-size:19px!important;}
  .hero{padding:18px!important;}
}


/* ===== Chart + AI insight section ===== */
.ga-chart-card,
.ga-ai-card{
  position:relative;
  overflow:hidden;
  padding:20px;
  height:100%;
  background:linear-gradient(135deg,#ffffff 0%,#f7fffd 100%);
  border:1px solid #d7eee8;
  border-radius:28px;
  box-shadow:0 14px 30px rgba(15,23,42,.07);
  transition:.22s ease;
}
.ga-chart-card:hover,
.ga-ai-card:hover{
  transform:translateY(-4px);
  box-shadow:0 24px 44px rgba(11,127,111,.14);
  border-color:#9ddccd;
}
.ga-chart-card::before,
.ga-ai-card::before{
  content:'';
  position:absolute;
  width:150px;
  height:150px;
  border-radius:50%;
  right:-62px;
  top:-66px;
  background:linear-gradient(135deg,rgba(11,127,111,.13),rgba(45,116,218,.09));
}
.ga-chart-title,
.ga-ai-title{
  position:relative;
  z-index:2;
  font-size:16px;
  font-weight:800;
  color:#0B5B6B;
  display:flex;
  align-items:center;
  gap:8px;
  margin-bottom:6px;
}
.ga-chart-sub,
.ga-ai-sub{
  position:relative;
  z-index:2;
  font-size:12px;
  color:#64748b;
  margin-bottom:14px;
}
.chart-box{
  position:relative;
  z-index:2;
  height:270px;
}
.ai-summary-list{
  position:relative;
  z-index:2;
  display:grid;
  gap:10px;
}
.ai-summary-item{
  display:flex;
  align-items:flex-start;
  gap:10px;
  padding:12px 14px;
  border-radius:18px;
  background:#ffffff;
  border:1px solid #dcecf2;
  box-shadow:0 6px 14px rgba(15,23,42,.04);
}
.ai-summary-item i{
  width:30px;
  height:30px;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  border-radius:11px;
  background:#ecfdf5;
  color:#0B7F6F;
  flex:0 0 30px;
}
.ai-summary-item strong{
  color:#0f172a;
  font-size:13px;
}
.ai-summary-item div{
  color:#64748b;
  font-size:12px;
  line-height:1.5;
}


/* ===== Fix chart canvas display ===== */
.chart-box canvas{
  width:100%!important;
  height:100%!important;
  display:block!important;
}



/* ===== Clean AI Insight Panel ===== */
.ai-executive-panel{
  position:relative!important;
  overflow:hidden!important;
  margin-bottom:18px!important;
  border-radius:28px!important;
  background:linear-gradient(135deg,#ffffff 0%,#f7fffd 100%)!important;
  border:1px solid #d7eee8!important;
  box-shadow:0 14px 30px rgba(15,23,42,.07)!important;
  color:#0f172a!important;
}
.ai-executive-panel::before{
  content:''!important;
  position:absolute!important;
  right:-55px!important;
  top:-65px!important;
  width:190px!important;
  height:190px!important;
  border-radius:999px!important;
  background:linear-gradient(135deg,rgba(11,127,111,.12),rgba(45,116,218,.08))!important;
}
.ai-executive-panel::after{
  content:''!important;
  position:absolute!important;
  left:-70px!important;
  bottom:-90px!important;
  width:180px!important;
  height:180px!important;
  border-radius:999px!important;
  background:rgba(14,165,164,.07)!important;
}
.ai-executive-inner{
  position:relative!important;
  z-index:2!important;
  padding:22px!important;
}
.ai-executive-head{
  display:flex!important;
  align-items:center!important;
  justify-content:space-between!important;
  gap:14px!important;
  flex-wrap:wrap!important;
  padding-bottom:16px!important;
  margin-bottom:16px!important;
  border-bottom:1px dashed #dbe7ef!important;
}
.ai-brand{
  display:flex!important;
  align-items:center!important;
  gap:13px!important;
}
.ai-brand-icon{
  width:54px!important;
  height:54px!important;
  border-radius:18px!important;
  display:flex!important;
  align-items:center!important;
  justify-content:center!important;
  background:linear-gradient(135deg,#0B7F6F,#0ea5a4)!important;
  color:#fff!important;
  font-size:26px!important;
  box-shadow:0 10px 20px rgba(11,127,111,.18)!important;
}
.ai-brand-title{
  margin:0!important;
  font-size:20px!important;
  font-weight:900!important;
  color:#0B5B6B!important;
  line-height:1.25!important;
}
.ai-brand-sub{
  margin-top:5px!important;
  color:#64748b!important;
  font-size:12px!important;
  line-height:1.55!important;
  max-width:760px!important;
}
.ai-status-pill{
  display:inline-flex!important;
  align-items:center!important;
  gap:8px!important;
  padding:8px 12px!important;
  border-radius:999px!important;
  background:#ecfdf5!important;
  border:1px solid #bfe8df!important;
  color:#0B7F6F!important;
  font-size:12px!important;
  font-weight:800!important;
}
.ai-status-dot{
  width:8px!important;
  height:8px!important;
  border-radius:50%!important;
  background:#22c55e!important;
  box-shadow:0 0 0 5px rgba(34,197,94,.13)!important;
}
.ai-metric-strip{
  display:grid!important;
  grid-template-columns:repeat(4,minmax(0,1fr))!important;
  gap:12px!important;
  margin-bottom:14px!important;
}
.ai-metric{
  border-radius:20px!important;
  padding:15px!important;
  background:#fff!important;
  border:1px solid #dcecf2!important;
  box-shadow:0 8px 18px rgba(15,23,42,.04)!important;
  overflow:hidden!important;
}
.ai-metric::after{
  display:none!important;
}
.ai-metric-label{
  font-size:11px!important;
  color:#64748b!important;
  font-weight:800!important;
  margin-bottom:8px!important;
}
.ai-metric-value{
  font-size:25px!important;
  line-height:1!important;
  font-weight:900!important;
  color:#0B5B6B!important;
}
.ai-metric-unit{
  margin-top:6px!important;
  font-size:11px!important;
  color:#94a3b8!important;
}
.ai-insight-grid{
  display:grid!important;
  grid-template-columns:1.25fr 1fr!important;
  gap:12px!important;
}
.ai-main-insight{
  border-radius:22px!important;
  padding:18px!important;
  background:linear-gradient(135deg,#ecfdf5,#ffffff)!important;
  border:1px solid #bfe8df!important;
  color:#0f172a!important;
  box-shadow:none!important;
}
.ai-main-label{
  display:inline-flex!important;
  align-items:center!important;
  gap:7px!important;
  padding:7px 11px!important;
  border-radius:999px!important;
  background:#0B7F6F!important;
  color:#fff!important;
  font-size:12px!important;
  font-weight:900!important;
  margin-bottom:10px!important;
}
.ai-main-title{
  font-size:17px!important;
  font-weight:900!important;
  color:#0B5B6B!important;
  margin-bottom:7px!important;
}
.ai-main-desc{
  font-size:13px!important;
  color:#475569!important;
  line-height:1.7!important;
}
.ai-side-insights{
  display:grid!important;
  gap:10px!important;
}
.ai-mini-card{
  display:flex!important;
  align-items:flex-start!important;
  gap:11px!important;
  border-radius:18px!important;
  padding:13px!important;
  background:#fff!important;
  border:1px solid #dcecf2!important;
  box-shadow:0 8px 18px rgba(15,23,42,.04)!important;
}
.ai-mini-card:hover{
  transform:translateY(-2px)!important;
  background:#f8fffd!important;
}
.ai-mini-icon{
  width:36px!important;
  height:36px!important;
  border-radius:13px!important;
  display:flex!important;
  align-items:center!important;
  justify-content:center!important;
  background:#ecfdf5!important;
  color:#0B7F6F!important;
  flex:0 0 36px!important;
}
.ai-mini-title{
  font-size:13px!important;
  font-weight:900!important;
  color:#0f172a!important;
  margin-bottom:3px!important;
}
.ai-mini-desc{
  font-size:12px!important;
  color:#64748b!important;
  line-height:1.55!important;
}
.ai-action-row{
  display:flex!important;
  gap:8px!important;
  flex-wrap:wrap!important;
  margin-top:12px!important;
}
.ai-action-chip{
  display:inline-flex!important;
  align-items:center!important;
  gap:6px!important;
  padding:7px 10px!important;
  border-radius:999px!important;
  background:#fff!important;
  border:1px solid #dcecf2!important;
  color:#0B5B6B!important;
  font-size:11px!important;
  font-weight:800!important;
}
@media(max-width:1200px){
  .ai-metric-strip{grid-template-columns:repeat(2,minmax(0,1fr))!important;}
  .ai-insight-grid{grid-template-columns:1fr!important;}
}
@media(max-width:768px){
  .ai-executive-inner{padding:17px!important;}
  .ai-brand-title{font-size:18px!important;}
  .ai-brand-icon{width:48px!important;height:48px!important;font-size:23px!important;}
  .ai-metric-strip{grid-template-columns:1fr!important;}
}


/* ===== FINAL CLEAN HOUSEHOLD TABLE PAGE ===== */
body{
  font-family:'Prompt',sans-serif!important;
  color:#0f172a!important;
}
.app-bg{
  min-height:100vh!important;
  background:
    radial-gradient(circle at 10% 5%,rgba(14,165,164,.18),transparent 28%),
    radial-gradient(circle at 95% 10%,rgba(45,116,218,.12),transparent 30%),
    linear-gradient(135deg,#dff5f7 0%,#ecf9f3 48%,#f6fbff 100%)!important;
}
.page-wrap{
  max-width:1500px!important;
  margin:30px auto!important;
  padding:0 18px 36px!important;
}
.ga-page{
  background:rgba(255,255,255,.90)!important;
  border:1px solid rgba(255,255,255,.78)!important;
  border-radius:32px!important;
  padding:24px!important;
  box-shadow:0 22px 45px rgba(15,23,42,.10)!important;
  backdrop-filter:blur(8px)!important;
}
.hero{
  position:relative!important;
  overflow:hidden!important;
  border-radius:32px!important;
  padding:28px!important;
  color:#fff!important;
  background:
    radial-gradient(circle at 84% 12%,rgba(255,255,255,.24),transparent 26%),
    linear-gradient(135deg,#053b45 0%,#0B5B6B 44%,#0B7F6F 100%)!important;
  box-shadow:0 22px 48px rgba(11,91,107,.25)!important;
  margin-bottom:18px!important;
}
.hero::before{
  content:'TABLE'!important;
  position:absolute!important;
  right:-18px!important;
  bottom:-45px!important;
  font-size:130px!important;
  font-weight:900!important;
  line-height:1!important;
  color:rgba(255,255,255,.055)!important;
  letter-spacing:-8px!important;
  background:none!important;
  width:auto!important;
  height:auto!important;
}
.hero::after{display:none!important;}
.hero>*{position:relative!important;z-index:2!important;}
.hero-icon{
  width:66px!important;
  height:66px!important;
  border-radius:23px!important;
  display:flex!important;
  align-items:center!important;
  justify-content:center!important;
  background:rgba(255,255,255,.16)!important;
  border:1px solid rgba(255,255,255,.24)!important;
  font-size:31px!important;
}
.hero-title{
  font-size:28px!important;
  font-weight:900!important;
  margin:0!important;
}
.hero-sub{
  margin-top:7px!important;
  font-size:13px!important;
  color:rgba(255,255,255,.86)!important;
}
.edu-chip{
  background:rgba(255,255,255,.15)!important;
  border:1px solid rgba(255,255,255,.24)!important;
  color:#fff!important;
  border-radius:999px!important;
  padding:9px 14px!important;
  font-size:13px!important;
  font-weight:900!important;
}

/* note */
.table-page-note{
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:14px;
  flex-wrap:wrap;
  padding:15px 16px;
  margin-bottom:18px;
  border-radius:22px;
  background:linear-gradient(135deg,#ffffff,#ecfdf5);
  border:1px solid #bfe8df;
  box-shadow:0 12px 26px rgba(15,23,42,.055);
}
.note-left{
  display:flex;
  align-items:center;
  gap:12px;
}
.note-left>i{
  width:42px;
  height:42px;
  border-radius:15px;
  display:flex;
  align-items:center;
  justify-content:center;
  background:#dcfce7;
  color:#0B7F6F;
  font-size:18px;
}
.note-title{
  font-size:14px;
  font-weight:900;
  color:#0B5B6B;
}
.note-sub{
  font-size:12px;
  color:#64748b;
  margin-top:2px;
}
.note-dashboard-btn{
  display:inline-flex;
  align-items:center;
  gap:7px;
  min-height:40px;
  padding:0 15px;
  border-radius:999px;
  background:linear-gradient(135deg,#0B7F6F,#0ea5a4);
  color:#fff!important;
  text-decoration:none;
  font-size:12px;
  font-weight:900;
  box-shadow:0 10px 22px rgba(11,127,111,.16);
}

/* filter */
.filter-card-clean{
  padding:20px!important;
  border-radius:28px!important;
  overflow:visible!important;
  background:linear-gradient(135deg,#ffffff,#f8fffd)!important;
  border:1px solid #d7eee8!important;
  box-shadow:0 14px 30px rgba(15,23,42,.06)!important;
  margin-bottom:18px!important;
}
.filter-section{
  padding-bottom:16px!important;
  margin-bottom:16px!important;
  border-bottom:1px dashed #dbe7ef!important;
}
.filter-section:last-of-type{
  padding-bottom:0!important;
  margin-bottom:0!important;
  border-bottom:0!important;
}
.filter-section-title{
  display:flex!important;
  align-items:center!important;
  gap:8px!important;
  font-size:13px!important;
  font-weight:900!important;
  color:#0B5B6B!important;
  margin-bottom:12px!important;
}
.filter-section-title i{
  width:32px!important;
  height:32px!important;
  display:inline-flex!important;
  align-items:center!important;
  justify-content:center!important;
  border-radius:12px!important;
  background:#ecfdf5!important;
  color:#0B7F6F!important;
}
.filter-grid-clean{
  display:grid!important;
  grid-template-columns:repeat(4,minmax(0,1fr))!important;
  gap:14px 16px!important;
  align-items:end!important;
}
.area-grid{
  grid-template-columns:1.2fr 1.2fr .9fr .9fr!important;
}
.filter-card-clean .ga-input,
.filter-card-clean .ga-filter,
.filter-card-clean .ga-btn-light,
.filter-card-clean .ga-btn-export{
  width:100%!important;
  min-height:46px!important;
  border-radius:16px!important;
  font-size:13px!important;
  font-weight:800!important;
}
.filter-card-clean .ga-input,
.filter-card-clean .ga-filter,
.filter-card-clean .ga-btn-light{
  border:1px solid #d8e8ef!important;
  background:#fff!important;
  box-shadow:0 4px 12px rgba(15,23,42,.035)!important;
}
.ga-filter-actions{
  margin-top:16px!important;
  padding-top:16px!important;
  border-top:1px dashed #d8e8ef!important;
  display:flex!important;
  justify-content:space-between!important;
  align-items:center!important;
  gap:12px!important;
  flex-wrap:wrap!important;
}
.ga-filter-actions-text{
  display:flex!important;
  align-items:center!important;
  gap:10px!important;
}
.ga-filter-actions-text i{
  width:38px!important;
  height:38px!important;
  border-radius:14px!important;
  display:flex!important;
  align-items:center!important;
  justify-content:center!important;
  color:#0B7F6F!important;
  background:#dcfce7!important;
  border:1px solid #bbf7d0!important;
}
.search-main-btn{
  min-height:42px!important;
  border-radius:999px!important;
  padding:0 22px!important;
  background:linear-gradient(135deg,#0B7F6F,#0ea5a4)!important;
  color:#fff!important;
  border:none!important;
  font-size:13px!important;
  font-weight:900!important;
  box-shadow:0 10px 22px rgba(11,127,111,.18)!important;
}
.ga-chip{
  border-radius:999px!important;
  background:#eefaf7!important;
  color:#0B5B6B!important;
  border:1px solid #bfe8df!important;
  font-size:13px!important;
  font-weight:800!important;
}

/* table */
.ga-table-panel{
  overflow:hidden!important;
  margin-top:18px!important;
  border-radius:28px!important;
  background:#fff!important;
  border:1px solid #d7eee8!important;
  box-shadow:0 18px 38px rgba(15,23,42,.08)!important;
}
.ga-table-head{
  padding:18px 20px!important;
  border-bottom:1px solid #e5edf4!important;
  background:linear-gradient(135deg,#ffffff,#eefaf7)!important;
}
.ga-table-head-title{
  font-size:17px!important;
  font-weight:900!important;
  color:#0B5B6B!important;
}
.ga-table-head-sub{
  font-size:12px!important;
  color:#64748b!important;
  margin-top:4px!important;
}
.table-responsive{
  max-height:72vh!important;
  overflow:auto!important;
}
.ga-table{
  min-width:1080px!important;
  width:100%!important;
  margin:0!important;
  border-collapse:separate!important;
  border-spacing:0!important;
  font-size:13px!important;
}
.ga-table thead th{
  position:sticky!important;
  top:0!important;
  z-index:5!important;
  background:linear-gradient(180deg,#e8f2fb,#d7e8f6)!important;
  color:#0f172a!important;
  border-right:1px solid #cbdceb!important;
  border-bottom:1px solid #cbdceb!important;
  text-align:center!important;
  vertical-align:middle!important;
  white-space:nowrap!important;
  padding:12px 10px!important;
  font-weight:900!important;
}
.ga-table tbody td{
  border-right:1px solid #e2eaf2!important;
  border-bottom:1px solid #e2eaf2!important;
  padding:14px 12px!important;
  vertical-align:middle!important;
  background:#fff!important;
}
.ga-table tbody tr:nth-child(even) td{
  background:#f8fbff!important;
}
.ga-table tbody tr:hover td{
  background:#f0fdfa!important;
}
.household-code{
  font-size:14px!important;
  font-weight:900!important;
  color:#0B7F6F!important;
}
.household-sub{
  margin-top:3px!important;
  color:#64748b!important;
  font-size:11px!important;
}
.person-mini .name{
  color:#0f172a!important;
  font-weight:900!important;
}
.person-mini .id{
  margin-top:4px!important;
  color:#64748b!important;
  font-size:11px!important;
}
.address-mini{
  white-space:normal!important;
  line-height:1.55!important;
}
.contact-mini{
  font-weight:800!important;
  color:#334155!important;
}
.detail-btn{
  background:linear-gradient(135deg,#0B7F6F,#0ea5a4)!important;
  color:#fff!important;
  border:none!important;
  border-radius:999px!important;
  padding:.55rem 1rem!important;
  font-size:12px!important;
  font-weight:900!important;
  box-shadow:0 8px 18px rgba(11,127,111,.18)!important;
}
.detail-btn:hover{
  color:#fff!important;
  transform:translateY(-1px)!important;
}
.pagination{
  gap:6px!important;
  justify-content:center!important;
}
.page-link{
  border-radius:999px!important;
  color:#0B7F6F!important;
  border:1px solid #d7e2ea!important;
}
.page-item.active .page-link{
  background:#0B7F6F!important;
  border-color:#0B7F6F!important;
  color:#fff!important;
}

@media(max-width:1200px){
  .filter-grid-clean,.area-grid{
    grid-template-columns:repeat(2,minmax(0,1fr))!important;
  }
}
@media(max-width:768px){
  .page-wrap{margin:18px auto!important;padding:0 12px 24px!important;}
  .ga-page{padding:14px!important;border-radius:24px!important;}
  .hero{padding:20px!important;border-radius:26px!important;}
  .hero-title{font-size:21px!important;}
  .hero-icon{width:54px!important;height:54px!important;font-size:26px!important;}
  .filter-grid-clean,.area-grid{
    grid-template-columns:1fr!important;
  }
  .ga-filter-actions{
    align-items:stretch!important;
  }
  .ga-filter-actions .d-flex{
    width:100%!important;
  }
}



/* ===== Detailed Active Filter Summary ===== */
.active-filter-box{
  margin-top:18px!important;
  margin-bottom:18px!important;
  padding:18px 20px!important;
  border-radius:26px!important;
  background:
    radial-gradient(circle at 92% 10%,rgba(45,116,218,.08),transparent 26%),
    linear-gradient(135deg,#ffffff 0%,#f0fdfa 100%)!important;
  border:1px solid #bfe8df!important;
  box-shadow:0 14px 30px rgba(15,23,42,.05)!important;
}

.active-filter-head{
  display:flex!important;
  justify-content:space-between!important;
  align-items:center!important;
  gap:10px!important;
  margin-bottom:14px!important;
  flex-wrap:wrap!important;
}

.active-filter-title{
  display:flex!important;
  align-items:center!important;
  gap:8px!important;
  font-size:14px!important;
  font-weight:900!important;
  color:#0B5B6B!important;
}

.active-filter-title i{
  width:34px!important;
  height:34px!important;
  border-radius:12px!important;
  display:flex!important;
  align-items:center!important;
  justify-content:center!important;
  background:#dcfce7!important;
  color:#0B7F6F!important;
}

.active-filter-count{
  padding:7px 14px!important;
  border-radius:999px!important;
  background:#eefaf7!important;
  border:1px solid #bfe8df!important;
  color:#0B5B6B!important;
  font-size:12px!important;
  font-weight:800!important;
}

.active-filter-detail-grid{
  display:grid!important;
  grid-template-columns:repeat(3,minmax(0,1fr))!important;
  gap:12px!important;
}

.active-filter-group{
  border-radius:20px!important;
  background:#fff!important;
  border:1px solid #dcecf2!important;
  padding:14px!important;
  box-shadow:0 8px 18px rgba(15,23,42,.035)!important;
}

.active-filter-group-title{
  display:flex!important;
  align-items:center!important;
  gap:8px!important;
  font-size:12px!important;
  font-weight:900!important;
  color:#0B5B6B!important;
  margin-bottom:10px!important;
}

.active-filter-group-title i{
  width:28px!important;
  height:28px!important;
  border-radius:10px!important;
  display:flex!important;
  align-items:center!important;
  justify-content:center!important;
  background:#ecfdf5!important;
  color:#0B7F6F!important;
}

.active-filter-row{
  display:grid!important;
  grid-template-columns:95px 1fr!important;
  gap:8px!important;
  align-items:start!important;
  padding:7px 0!important;
  border-bottom:1px dashed #e2e8f0!important;
  font-size:12px!important;
}

.active-filter-row:last-child{
  border-bottom:0!important;
  padding-bottom:0!important;
}

.active-filter-label{
  color:#64748b!important;
  font-weight:800!important;
}

.active-filter-value{
  color:#0f172a!important;
  font-weight:900!important;
  word-break:break-word!important;
}

.active-filter-empty{
  color:#94a3b8!important;
  font-size:12px!important;
  font-weight:700!important;
  padding:8px 0!important;
}

@media(max-width:1200px){
  .active-filter-detail-grid{
    grid-template-columns:1fr!important;
  }
}


/* ===== Member detail: show all household members ===== */
.member-match-note{
  display:inline-flex;
  align-items:center;
  gap:6px;
  margin-bottom:10px;
  padding:7px 11px;
  border-radius:999px;
  background:#ecfdf5;
  border:1px solid #bfe8df;
  color:#0B5B6B;
  font-size:12px;
  font-weight:800;
}
.member-highlight td{
  background:#ecfdf5!important;
}
.member-highlight .member-no{
  background:#0B7F6F!important;
  color:#fff!important;
}


/* === PPM household detail modal: balanced compact layout === */
#householdDetailModal .modal-dialog{max-width:1040px}
#householdDetailModal .household-modal{border:0;border-radius:22px;overflow:hidden;box-shadow:0 24px 75px rgba(10,46,49,.23)}
#householdDetailModal .household-modal-header{padding:19px 25px;background:linear-gradient(115deg,#084e56,#087e70);color:#fff;border:0;gap:16px}
#householdDetailModal .household-modal-symbol{width:42px;height:42px;display:grid;place-items:center;border-radius:12px;background:rgba(255,255,255,.15);font-size:20px;flex:none}
#householdDetailModal .modal-title{font-size:19px;font-weight:700;line-height:1.35}
#householdDetailModal .household-modal-caption{font-size:12px;opacity:.88;margin-top:4px}
#householdDetailModal .household-modal-body{background:#f5f9f8;padding:18px 22px 20px}
#householdDetailModal .household-summary-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-bottom:15px}
#householdDetailModal .household-summary-card{background:#fff;border:1px solid #dcece8;border-radius:14px;padding:13px 16px;min-width:0;box-shadow:0 2px 8px rgba(15,65,60,.025)}
#householdDetailModal .household-summary-label{color:#607b78;font-size:12px;font-weight:600;display:flex;gap:7px;align-items:center}
#householdDetailModal .household-summary-label i{color:#0a8a79;font-size:14px}
#householdDetailModal .household-summary-value{color:#087d70;font-size:23px;font-weight:700;line-height:1.25;margin-top:5px;overflow-wrap:anywhere}
#householdDetailModal .household-info-section{background:#fff;border:1px solid #dcece8;border-radius:14px;overflow:hidden;margin-bottom:14px}
#householdDetailModal .household-info-section:last-child{margin-bottom:0}
#householdDetailModal .household-section-heading{display:flex;align-items:center;gap:10px;padding:11px 15px;background:#f0faf7;border-bottom:1px solid #e0efeb}
#householdDetailModal .household-section-icon{display:grid;place-items:center;width:31px;height:31px;border-radius:9px;background:#d8f2e9;color:#087d70;font-size:15px;flex:none}
#householdDetailModal .household-section-heading h6{font-size:13px;font-weight:700;color:#0b635c;margin:0}
#householdDetailModal .household-section-heading small{font-size:11px;color:#78908a}
#householdDetailModal .household-info-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 22px;padding:4px 15px}
#householdDetailModal .household-info-item{display:grid;grid-template-columns:125px minmax(0,1fr);align-items:start;gap:8px;padding:10px 0;border-bottom:1px solid #edf2f0;font-size:12px;min-width:0}
#householdDetailModal .household-info-item:nth-last-child(-n+2){border-bottom:0}
#householdDetailModal .household-info-item span{color:#6b7f7d;font-weight:500}
#householdDetailModal .household-info-item strong{color:#223b39;font-weight:600;overflow-wrap:anywhere}
#householdDetailModal .household-member-scroll{max-height:270px;overflow:auto}
#householdDetailModal .member-table{font-size:12px;min-width:620px}
#householdDetailModal .member-table thead th{background:#087b70!important;color:#fff!important;border-color:#087b70!important;padding:10px 12px!important;font-weight:600;position:sticky;top:0;z-index:2}
#householdDetailModal .member-table tbody td{padding:10px 12px!important;font-weight:500}
#householdDetailModal .household-modal-footer{padding:12px 22px;border-top:1px solid #e5eeeb;background:#fff}
#householdDetailModal .household-modal-close{background:#087f70;color:#fff;border:0;border-radius:10px;padding:8px 22px;font-size:13px;font-weight:600}
#householdDetailModal .household-modal-close:hover{background:#06685e;color:#fff}
@media(max-width:767px){
 #householdDetailModal .household-modal-header{padding:15px}
 #householdDetailModal .household-modal-body{padding:12px}
 #householdDetailModal .household-summary-grid{gap:8px}
 #householdDetailModal .household-summary-card{padding:10px}
 #householdDetailModal .household-summary-value{font-size:17px}
 #householdDetailModal .household-info-grid{grid-template-columns:1fr}
 #householdDetailModal .household-info-item:nth-last-child(2){border-bottom:1px solid #edf2f0}
 #householdDetailModal .household-info-item{grid-template-columns:110px minmax(0,1fr)}
}


/* Compact vertical spacing only — preserve all font sizes and modal width */
#householdDetailModal .household-modal-header{padding-top:14px!important;padding-bottom:14px!important}
#householdDetailModal .household-modal-body{padding-top:10px!important;padding-bottom:10px!important}
#householdDetailModal .household-summary-grid{margin-bottom:8px!important;gap:10px!important}
#householdDetailModal .household-summary-card{padding-top:8px!important;padding-bottom:8px!important}
#householdDetailModal .household-summary-value{margin-top:2px!important}
#householdDetailModal .household-info-section{margin-bottom:8px!important}
#householdDetailModal .household-section-heading{padding-top:7px!important;padding-bottom:7px!important}
#householdDetailModal .household-info-grid{padding-top:0!important;padding-bottom:0!important}
#householdDetailModal .household-info-item{padding-top:5px!important;padding-bottom:5px!important}
#householdDetailModal .member-table thead th{padding-top:7px!important;padding-bottom:7px!important}
#householdDetailModal .member-table tbody td{padding-top:6px!important;padding-bottom:6px!important}
#householdDetailModal .household-modal-footer{padding-top:7px!important;padding-bottom:7px!important}

</style>
</head>

<body class="app-bg">

@include('layouts.topbar')

@php
  $teal  = '#0B7F6F';
  $teal2 = '#0B5B6B';

  $prefixMap = [
    '1' => 'เด็กชาย',
    '2' => 'เด็กหญิง',
    '3' => 'นาย',
    '4' => 'นางสาว',
    '5' => 'นาง',
  ];

  $q          = request('q','');
  $survey_no  = request('survey_no','');

  $HC         = request('HC','');
  $AGRI       = request('AGRI','');
  $AGRI_NO    = request('AGRI_NO','');
  $MBNO       = request('MBNO','');
  $MB         = request('MB','');
  $MM         = request('MM','');
  $TMP        = request('TMP','');
  $AMP        = request('AMP','');
  $JUN        = request('JUN','');
  $POSTCODE   = request('POSTCODE','');
  $PREFIX     = request('PREFIX','');
  $PERSON     = request('PERSON','');
  $popid      = request('popid','');
  $TEL        = request('TEL','');

  $tambon_name_thai   = request('tambon_name_thai','');
  $district_name_thai = request('district_name_thai','');
  $province_name_thai = request('province_name_thai','');

$startYear   = 2564;
$currentYear = (int) date('Y') + 543;

$yearList = collect($yearList ?? range($startYear, $currentYear))
    ->map(fn($y) => (string) $y)
    ->unique()
    ->sortDesc()
    ->values();

  $surveys      = $surveys ?? collect();
  $totalRows    = method_exists($surveys, 'total') ? (int)$surveys->total() : (int)$surveys->count();
  $canPaginate  = method_exists($surveys, 'links');

  $tableName   = $tableName ?? 'survey_profile64';
  $debugCount  = $debugCount ?? $totalRows;

  $houseCount = method_exists($surveys, 'count') ? $surveys->count() : count($surveys);
  $agriYesCount = collect(method_exists($surveys, 'items') ? $surveys->items() : $surveys)
      ->filter(function($row){
          $v = strtolower(trim((string) data_get($row,'AGRI','')));
          return in_array($v, ['1','y','yes','มี','true'], true);
      })->count();
@endphp

@php
  $HC = $HC ?? request('HC','');
  $MBNO = $MBNO ?? request('MBNO','');
  $MB = $MB ?? request('MB','');
  $MM = $MM ?? request('MM','');
  $PERSON = $PERSON ?? request('PERSON','');
  $popid = $popid ?? request('popid','');
  $TEL = $TEL ?? request('TEL','');
  $survey_year = $survey_year ?? request('survey_year','');
  $q = $q ?? request('q','');

  $surveys = $surveys ?? collect();
  $totalRows = isset($totalRows)
      ? (int) $totalRows
      : (method_exists($surveys, 'total') ? (int) $surveys->total() : (method_exists($surveys, 'count') ? (int) $surveys->count() : 0));

  $houseCount = isset($houseCount)
      ? (int) $houseCount
      : (method_exists($surveys, 'count') ? (int) $surveys->count() : 0);

  $agriYesCount = isset($agriYesCount)
      ? (int) $agriYesCount
      : collect(method_exists($surveys, 'items') ? $surveys->items() : $surveys)
          ->filter(function($row){
              $v = strtolower(trim((string) data_get($row,'AGRI','')));
              return in_array($v, ['1','y','yes','มี','true'], true);
          })->count();

  $debugCount = isset($debugCount) ? (int) $debugCount : $totalRows;
@endphp


@php
  /*
   * ใช้ข้อมูลทั้งหมดที่ Controller ส่งมา ($allChartData / chart*) 
   * เพื่อให้กราฟและ AI Insight นับตามข้อมูลที่กรองทั้งหมด ไม่ใช่แค่ 25 แถวในหน้าปัจจุบัน
   */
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
      : $agriYesCount;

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

<div class="page-wrap">
  <div class="ga-page shadow-soft">

    <div class="hero">
      <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
        <div class="d-flex align-items-center gap-3">
          <div class="hero-icon">
            <i class="bi bi-house-heart-fill"></i>
          </div>
          <div>
            <h1 class="hero-title">ข้อมูลครัวเรือน {{ $survey_year ? "ปี {$survey_year}" : "ทุกปี" }}</h1>
            <div class="hero-sub">
              ค้นหา กรองข้อมูล ดูรายละเอียด และส่งออก Excel
            </div>
          </div>
        </div>

        <div class="edu-chip">
          <i class="bi bi-database-fill"></i>
          พบข้อมูล <strong>{{ number_format($debugCount ?? $totalRows) }}</strong> รายการ
        </div>
      </div>
    </div>

    


    <div class="table-page-note">
      <div class="note-left">
        <i class="bi bi-info-circle-fill"></i>
        <div>
          <div class="note-title">ตารางข้อมูลครัวเรือน</div>
          <div class="note-sub">กรอกเงื่อนไขแล้วตารางจะแสดงเฉพาะครัวเรือนที่ตรงกับการค้นหา และรายละเอียดเพิ่มเติมจะแสดงสมาชิกทั้งหมดในครัวเรือนนั้น</div>
        </div>
      </div>

      <a href="{{ route('household_64.dashboard') }}" class="note-dashboard-btn">
        <i class="bi bi-bar-chart-fill"></i>
        Dashboard ครัวเรือน
      </a>
    </div>
    <div class="ga-filter-card filter-card-clean">
      <form method="GET" action="{{ route('household_64') }}" id="searchForm">
        @php
          $actionUrl = route('household_64');

          $baseQueryParams = array_filter([
              'q' => $q,
              'survey_year' => $survey_year,
              'HC' => $HC,
              'MBNO' => $MBNO,
              'MB' => $MB,
              'MM' => $MM,
              'PERSON' => $PERSON,
              'popid' => $popid,
              'TEL' => $TEL,
          ], fn($v) => $v !== '' && $v !== null);
        @endphp

<div class="filter-section">
          <div class="filter-section-title">
            <i class="bi bi-house-door-fill"></i>
            ข้อมูลครัวเรือน
          </div>

          <div class="filter-grid-clean">
            <div class="filter-field">
              <label class="ga-filter-label">ปีที่สำรวจ</label>
              <select class="form-select ga-input" name="survey_year">
                <option value="">ทั้งหมด</option>
                @foreach($yearList as $y)
                  <option value="{{ $y }}" @selected((string)$survey_year === (string)$y)>
                    {{ $y }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="filter-field">
              <label class="ga-filter-label">เลขครัวเรือน</label>
              <div class="input-icon-wrap filter-input-full">
                <i class="bi bi-search"></i>
                <input class="form-control ga-input"
                       name="HC"
                       value="{{ request('HC', $HC) }}"
                       placeholder="ค้นหาเลขครัวเรือน">
              </div>
            </div>

            <div class="filter-field">
              <label class="ga-filter-label">เลขบัตรประชาชน</label>
              <div class="input-icon-wrap filter-input-full">
                <i class="bi bi-search"></i>
                <input class="form-control ga-input"
                       name="popid"
                       value="{{ request('popid', $popid) }}"
                       placeholder="ค้นหาเลขบัตร">
              </div>
            </div>

            <div class="filter-field">
              <label class="ga-filter-label">ชื่อ</label>
              <div class="input-icon-wrap filter-input-full">
                <i class="bi bi-search"></i>
                <input class="form-control ga-input"
                       name="PERSON"
                       value="{{ request('PERSON', $PERSON) }}"
                       placeholder="ค้นหาชื่อ">
              </div>
            </div>

            <div class="filter-field">
              <label class="ga-filter-label">บ้านเลขที่</label>
              <div class="input-icon-wrap filter-input-full">
                <i class="bi bi-search"></i>
                <input class="form-control ga-input"
                       name="MBNO"
                       value="{{ request('MBNO', $MBNO) }}"
                       placeholder="บ้านเลขที่">
              </div>
            </div>

            <div class="filter-field">
              <label class="ga-filter-label">หมู่ที่</label>
              <div class="input-icon-wrap filter-input-full">
                <i class="bi bi-search"></i>
                <input class="form-control ga-input"
                       name="MB"
                       value="{{ request('MB', $MB) }}"
                       placeholder="หมู่ที่">
              </div>
            </div>

            <div class="filter-field">
              <label class="ga-filter-label">หมู่บ้าน</label>
              <div class="input-icon-wrap filter-input-full">
                <i class="bi bi-search"></i>
                <input class="form-control ga-input"
                       name="MM"
                       value="{{ request('MM', $MM) }}"
                       placeholder="หมู่บ้าน">
              </div>
            </div>

            <div class="filter-field">
    <label class="ga-filter-label">โทรศัพท์</label>

    <div class="input-icon-wrap filter-input-full">
        <i class="bi bi-search"></i>

        <input class="form-control ga-input"
               name="TEL"
               value="{{ request('TEL', $TEL ?? 'ไม่มี') }}"
               placeholder="เบอร์โทร">
    </div>
</div>
          </div>
        </div>

        <div class="filter-section">
          <div class="filter-section-title">
            <i class="bi bi-geo-alt-fill"></i>
            พื้นที่และการทำงาน
          </div>

          <div class="filter-grid-clean area-grid">
            <div class="filter-field">
              <label class="ga-filter-label">อำเภอ</label>
              <div class="dropdown">
                <button class="btn ga-btn-light w-100 dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        data-no-loading="1">
                  <i class="bi bi-geo-alt-fill me-1"></i>
                  {{ !empty($district_name_thai) ? "อ.{$district_name_thai}" : "เลือกอำเภอ" }}
                </button>

                <ul class="dropdown-menu rounded-4 border-0 shadow w-100">
                  <li>
                    <a class="dropdown-item text-danger"
                       data-no-loading="1"
                       href="{{ $actionUrl }}?{{ http_build_query(array_merge($baseQueryParams, [
                         'district_name_thai'=>'',
                         'tambon_name_thai'=>'',
                       ])) }}">
                      ล้างตัวกรองอำเภอ
                    </a>
                  </li>
                  <li><hr class="dropdown-divider"></li>

                  @foreach($districtList ?? [] as $d)
                    <li>
                      <a class="dropdown-item"
                         data-no-loading="1"
                         href="{{ $actionUrl }}?{{ http_build_query(array_merge($baseQueryParams, [
                           'district_name_thai'=>$d,
                           'tambon_name_thai'=>'',
                         ])) }}">
                        อ.{{ $d }}
                      </a>
                    </li>
                  @endforeach
                </ul>
              </div>
            </div>

            <div class="filter-field">
              <label class="ga-filter-label">ตำบล</label>
              <div class="dropdown">
                <button class="btn ga-btn-light w-100 dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        data-no-loading="1"
                        @if(empty($district_name_thai)) disabled @endif>
                  <i class="bi bi-pin-map-fill me-1"></i>
                  {{ !empty($tambon_name_thai) ? "ต.{$tambon_name_thai}" : "เลือกตำบล" }}
                </button>

                <ul class="dropdown-menu rounded-4 border-0 shadow w-100">
                  <li>
                    <a class="dropdown-item text-danger"
                       data-no-loading="1"
                       href="{{ $actionUrl }}?{{ http_build_query(array_merge($baseQueryParams, [
                         'district_name_thai'=>$district_name_thai,
                         'tambon_name_thai'=>'',
                       ])) }}">
                      ล้างตัวกรองตำบล
                    </a>
                  </li>
                  <li><hr class="dropdown-divider"></li>

                  @foreach($subdistrictList ?? [] as $sd)
                    <li>
                      <a class="dropdown-item"
                         data-no-loading="1"
                         href="{{ $actionUrl }}?{{ http_build_query(array_merge($baseQueryParams, [
                           'district_name_thai'=>$district_name_thai,
                           'tambon_name_thai'=>$sd,
                         ])) }}">
                        ต.{{ $sd }}
                      </a>
                    </li>
                  @endforeach
                </ul>
              </div>
            </div>

            <div class="filter-field">
              <label class="ga-filter-label">ส่งออกรายงาน</label>
              <a class="ga-btn-export w-100 justify-content-center"
                 href="{{ route('household_64.export', request()->query()) }}"
                 onclick="showLoading(); setTimeout(hideLoading, 2500);">
                <i class="bi bi-file-earmark-excel-fill"></i>
                Export Excel
              </a>
            </div>

            <div class="filter-field">
              <label class="ga-filter-label">รีเซ็ตตัวกรอง</label>
              <a class="btn ga-btn-light w-100" href="{{ route('household_64') }}">
                <i class="bi bi-arrow-clockwise me-1"></i>
                ล้างทั้งหมด
              </a>
            </div>
          </div>
        </div>

        <div class="ga-filter-actions">
          <div class="ga-filter-actions-text">
            <i class="bi bi-funnel-fill"></i>
            <div>
              <div style="font-weight:700;color:#0f172a;">
                ค้นหาและกรองข้อมูลครัวเรือน
              </div>
              <div style="font-size:12px;color:#64748b;">
                เลือก/กรอกเงื่อนไขให้เสร็จก่อน แล้วกดค้นหา
              </div>
            </div>
          </div>

          <div class="d-flex gap-2 flex-wrap align-items-center">
            <button type="submit" class="btn search-main-btn">
              <i class="bi bi-search me-1"></i>
              ค้นหา
            </button>

            <div class="ga-chip">
              พบข้อมูลตามเงื่อนไข <strong>{{ number_format($debugCount) }}</strong> แถว
            </div>
          </div>
        </div>
      </form>
    </div>


    

{{-- ================= ACTIVE FILTER DETAIL ================= --}}
@php
    $householdFilters = [];
    $areaFilters = [];
    $workFilters = [];

    if(!empty($survey_year)){
        $householdFilters[] = ['label' => 'ปีที่สำรวจ', 'value' => $survey_year];
    }

    if(!empty($HC)){
        $householdFilters[] = ['label' => 'เลขครัวเรือน', 'value' => $HC];
    }

    if(!empty($popid)){
        $householdFilters[] = ['label' => 'เลขบัตร', 'value' => $popid];
    }

    if(!empty($PERSON)){
        $householdFilters[] = ['label' => 'ชื่อ', 'value' => $PERSON];
    }

    if(!empty($MBNO)){
        $householdFilters[] = ['label' => 'บ้านเลขที่', 'value' => $MBNO];
    }

    if(!empty($MB)){
        $householdFilters[] = ['label' => 'หมู่ที่', 'value' => $MB];
    }

    if(!empty($MM)){
        $householdFilters[] = ['label' => 'หมู่บ้าน', 'value' => $MM];
    }

    if(!empty($TEL)){
        $householdFilters[] = ['label' => 'โทรศัพท์', 'value' => $TEL];
    }

    if(!empty($district_name_thai)){
        $areaFilters[] = ['label' => 'อำเภอ', 'value' => $district_name_thai];
    }

    if(!empty($tambon_name_thai)){
        $areaFilters[] = ['label' => 'ตำบล', 'value' => $tambon_name_thai];
    }

    if(!empty($province_name_thai)){
        $areaFilters[] = ['label' => 'จังหวัด', 'value' => $province_name_thai];
    }

    if(!empty($TMP)){
        $areaFilters[] = ['label' => 'รหัสตำบล', 'value' => $TMP];
    }

    if(!empty($AMP)){
        $areaFilters[] = ['label' => 'รหัสอำเภอ', 'value' => $AMP];
    }

    if(!empty($JUN)){
        $areaFilters[] = ['label' => 'รหัสจังหวัด', 'value' => $JUN];
    }

    if(!empty($POSTCODE)){
        $areaFilters[] = ['label' => 'ไปรษณีย์', 'value' => $POSTCODE];
    }

    if(!empty($AGRI)){
        $workFilters[] = ['label' => 'เกษตร', 'value' => $AGRI];
    }

    if(!empty($AGRI_NO)){
        $workFilters[] = ['label' => 'รหัสเกษตร', 'value' => $AGRI_NO];
    }

    if(!empty($q)){
        $workFilters[] = ['label' => 'คำค้นหา', 'value' => $q];
    }

    $activeFilterCount = count($householdFilters) + count($areaFilters) + count($workFilters);
@endphp

@if($activeFilterCount > 0)
<div class="active-filter-box">
    <div class="active-filter-head">
        <div class="active-filter-title">
            <i class="bi bi-funnel-fill"></i>
            เงื่อนไขที่ใช้กรองตารางข้อมูล
        </div>

        <div class="active-filter-count">
            {{ $activeFilterCount }} เงื่อนไข
        </div>
    </div>

    <div class="active-filter-detail-grid">
        <div class="active-filter-group">
            <div class="active-filter-group-title">
                <i class="bi bi-house-door-fill"></i>
                ข้อมูลครัวเรือน
            </div>

            @forelse($householdFilters as $item)
                <div class="active-filter-row">
                    <div class="active-filter-label">{{ $item['label'] }}</div>
                    <div class="active-filter-value">{{ $item['value'] }}</div>
                </div>
            @empty
                <div class="active-filter-empty">ไม่ได้กรอกเงื่อนไขกลุ่มนี้</div>
            @endforelse
        </div>

        <div class="active-filter-group">
            <div class="active-filter-group-title">
                <i class="bi bi-geo-alt-fill"></i>
                พื้นที่
            </div>

            @forelse($areaFilters as $item)
                <div class="active-filter-row">
                    <div class="active-filter-label">{{ $item['label'] }}</div>
                    <div class="active-filter-value">{{ $item['value'] }}</div>
                </div>
            @empty
                <div class="active-filter-empty">ไม่ได้กรอกเงื่อนไขกลุ่มนี้</div>
            @endforelse
        </div>

        
    </div>
</div>
@endif



    <div class="ga-table-panel">
      <div class="ga-table-head">
        <div>
          <div class="ga-table-head-title">ตารางข้อมูลครัวเรือน</div>
          <div class="ga-table-head-sub">แสดงข้อมูลเลขครัวเรือน ที่อยู่ ข้อมูลบุคคล และข้อมูลติดต่อ</div>
        </div>
      </div>

      <form method="GET" action="{{ route('household_64') }}" id="tableDisplayForm">
        @if($q !== '')
          <input type="hidden" name="q" value="{{ $q }}">
        @endif

        <div class="table-responsive">
          <table class="table ga-table table-hover align-middle mb-0 text-nowrap">
            <thead>

<tr>
    <th style="min-width:160px;">เลขครัวเรือน / ปี</th>
    <th style="min-width:300px;">ที่อยู่ครัวเรือน</th>
  
    <th style="min-width:160px;">โทรศัพท์</th>
    <th style="min-width:150px;">รายละเอียด</th>
</tr>

</thead>
            <tbody>
            @forelse($surveys as $row)
              @php
                $agriVal = strtolower(trim((string) data_get($row,'AGRI','')));
                $hasAgri = in_array($agriVal, ['1','y','yes','มี','true'], true);

                $prefixVal   = trim((string) data_get($row,'PREFIX',''));
                $prefixLabel = $prefixMap[$prefixVal] ?? ($prefixVal ?: '-');
              @endphp

              
               <tr>

    <td>
        <div class="household-code">{{ data_get($row,'HC') ?: '-' }}</div>
        <div class="household-sub">ปี {{ data_get($row,'survey_year') ?: '-' }}</div>
    </td>

    <td class="address-mini">
        <div class="fw-bold">
          บ้านเลขที่ {{ data_get($row,'MBNO') ?: '-' }}
          หมู่ที่ {{ data_get($row,'MB') ?: '-' }}
        </div>
        <div class="text-muted small">
          บ้าน{{ data_get($row,'MM') ?: '-' }}
          ต.{{ data_get($row,'tambon_name_thai') ?: '-' }}
          อ.{{ data_get($row,'district_name_thai') ?: '-' }}
        </div>
    </td>


    <td class="contact-mini">
        {{ data_get($row,'TEL') ?: '-' }}
    </td>

    <td class="text-center" style="width:1%;white-space:nowrap;">

    <button type="button"
            class="detail-btn d-inline-flex align-items-center gap-1"
            data-bs-toggle="modal"
            data-bs-target="#householdDetailModal"

            data-hc="{{ data_get($row,'HC') }}"
            data-year="{{ data_get($row,'survey_year') }}"
            data-survey-no="{{ data_get($row,'survey_no') }}"
            data-agri="{{ $hasAgri ? 'มี' : 'ไม่มี' }}"
            data-agri-no="{{ data_get($row,'AGRI_NO') }}"
            data-mbno="{{ data_get($row,'MBNO') }}"
            data-mb="{{ data_get($row,'MB') }}"
            data-mm="{{ data_get($row,'MM') }}"
            data-tambon="{{ data_get($row,'tambon_name_thai') }}"
            data-district="{{ data_get($row,'district_name_thai') }}"
            data-province="{{ data_get($row,'province_name_thai') }}"
            data-postcode="{{ data_get($row,'POSTCODE') }}"
            data-prefix="{{ $prefixLabel }}"
            data-person="{{ data_get($row,'PERSON') }}"
            data-popid="{{ data_get($row,'popid') }}"
            @php
            $rowHc   = data_get($row,'HC');
            $rowYear = data_get($row,'survey_year');

            $key = $rowHc . '_' . $rowYear;

$rowMembers = $membersByHc[$key] ?? collect();
            @endphp

            data-tel="{{ data_get($row,'TEL') }}"
            data-members='@json($rowMembers)'>

        <i class="bi bi-eye"></i>
        <span>ดูรายละเอียด</span>

    </button>

</td>

</tr>
            @empty
              <tr>
                <td colspan="5" class="text-center ga-empty">ไม่มีข้อมูล</td>
              </tr>
            @endforelse
            </tbody>
          </table>
        </div>
      </form>

      @if($canPaginate)
        <div class="p-3 border-top text-center bg-white">
          {{ $surveys->links('pagination::bootstrap-5') }}
        </div>
      @endif
    </div>

  </div>
</div>
<div class="modal fade" id="householdDetailModal" tabindex="-1" aria-labelledby="householdDetailTitle" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content household-modal">
      <div class="modal-header household-modal-header">
        <div class="d-flex align-items-center gap-3">
          <span class="household-modal-symbol"><i class="bi bi-house-door-fill"></i></span>
          <div>
            <h5 class="modal-title" id="householdDetailTitle">รายละเอียดข้อมูลครัวเรือน</h5>
            <div class="household-modal-caption">เลขครัวเรือน <strong id="d_hc_head">-</strong><span class="mx-2">•</span>ปีสำรวจ <strong id="d_year_head">-</strong></div>
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="ปิด"></button>
      </div>
      <div class="modal-body household-modal-body">
        <div class="household-summary-grid">
          <div class="household-summary-card">
            <div class="household-summary-label"><i class="bi bi-upc-scan"></i> เลขครัวเรือน</div>
            <div class="household-summary-value" id="d_hc">-</div>
          </div>
          <div class="household-summary-card">
            <div class="household-summary-label"><i class="bi bi-calendar3"></i> ปีที่สำรวจ</div>
            <div class="household-summary-value" id="d_year">-</div>
          </div>
          <div class="household-summary-card">
            <div class="household-summary-label"><i class="bi bi-journal-check"></i> สมุดเกษตร</div>
            <div class="household-summary-value" id="d_agri">-</div>
          </div>
        </div>

        <section class="household-info-section">
          <div class="household-section-heading"><span class="household-section-icon"><i class="bi bi-geo-alt-fill"></i></span><div><h6>ที่อยู่ครัวเรือน</h6><small>ข้อมูลที่ตั้งและการสำรวจ</small></div></div>
          <div class="household-info-grid">
            <div class="household-info-item"><span>บ้านเลขที่</span><strong id="d_mbno">-</strong></div>
            <div class="household-info-item"><span>หมู่ที่</span><strong id="d_mb">-</strong></div>
            <div class="household-info-item"><span>หมู่บ้าน</span><strong id="d_mm">-</strong></div>
            <div class="household-info-item"><span>ตำบล</span><strong id="d_tambon">-</strong></div>
            <div class="household-info-item"><span>อำเภอ</span><strong id="d_district">-</strong></div>
            <div class="household-info-item"><span>จังหวัด</span><strong id="d_province">-</strong></div>
            <div class="household-info-item"><span>รหัสไปรษณีย์</span><strong id="d_postcode">-</strong></div>
            <div class="household-info-item"><span>ครั้งที่สำรวจ</span><strong id="d_surveyNo">-</strong></div>
          </div>
        </section>

        <section class="household-info-section">
          <div class="household-section-heading"><span class="household-section-icon"><i class="bi bi-person-vcard-fill"></i></span><div><h6>ผู้ให้ข้อมูล / การติดต่อ</h6><small>ข้อมูลผู้ให้สัมภาษณ์และช่องทางติดต่อ</small></div></div>
          <div class="household-info-grid">
            <div class="household-info-item"><span>ชื่อผู้ให้ข้อมูล</span><strong id="d_person">-</strong></div>
            <div class="household-info-item"><span>เลขเกษตร</span><strong id="d_agriNo">-</strong></div>
            <div class="household-info-item"><span>เลขบัตรประชาชน</span><strong id="d_popid">-</strong></div>
            <div class="household-info-item"><span>เบอร์โทรศัพท์</span><strong id="d_tel">-</strong></div>
          </div>
        </section>

        <section class="household-info-section household-members-section">
          <div class="household-section-heading"><span class="household-section-icon"><i class="bi bi-people-fill"></i></span><div><h6>รายชื่อสมาชิกในครัวเรือน</h6><small>สมาชิกทั้งหมดที่เชื่อมโยงกับครัวเรือนนี้</small></div></div>
          <div class="table-responsive household-member-scroll">
            <table class="table member-table align-middle mb-0">
              <thead><tr><th class="text-center">ลำดับ</th><th>ชื่อ - สกุล</th><th class="text-center">อายุ</th><th class="text-center">เพศ</th><th>เลขบัตรประชาชน</th></tr></thead>
              <tbody id="householdMembers"><tr><td colspan="5" class="text-center text-muted py-3">ไม่มีข้อมูล</td></tr></tbody>
            </table>
          </div>
        </section>
      </div>
      <div class="modal-footer household-modal-footer"><button type="button" class="btn household-modal-close" data-bs-dismiss="modal">ปิดหน้าต่าง</button></div>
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

function showLoadingThenSubmit(form, delay = 700){
  if (!form) return;
  showLoading();
  setTimeout(() => form.submit(), delay);
}


function initHouseholdCharts(){
  if (typeof Chart === 'undefined') {
    console.warn('Chart.js ยังไม่โหลด');
    return;
  }

  const agriLabels = @json($chartAgriData['labels'] ?? []);
  const agriData   = @json($chartAgriData['data'] ?? []);

  const areaRows = @json($chartAreaData ?? []);
  const yearRows = @json($chartYearData ?? []);

  const agriEl = document.getElementById('householdAgriChart');
  if (agriEl) {
    new Chart(agriEl, {
      type: 'doughnut',
      data: {
        labels: agriLabels,
        datasets: [{
          data: agriData,
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '68%',
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              boxWidth: 12,
              font: { family: 'Prompt', size: 11 }
            }
          },
          tooltip: {
            callbacks: {
              label: function(ctx){
                return ctx.label + ': ' + Number(ctx.raw || 0).toLocaleString() + ' รายการ';
              }
            }
          }
        }
      }
    });
  }

  const areaEl = document.getElementById('householdAreaChart');
  if (areaEl) {
    new Chart(areaEl, {
      type: 'bar',
      data: {
        labels: areaRows.map(x => x.area),
        datasets: [{
          label: 'จำนวนรายการ',
          data: areaRows.map(x => x.count),
          borderRadius: 10
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        indexAxis: 'y',
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: function(ctx){
                return Number(ctx.raw || 0).toLocaleString() + ' รายการ';
              }
            }
          }
        },
        scales: {
          x: {
            beginAtZero: true,
            ticks: { precision: 0 }
          },
          y: {
            grid: { display: false },
            ticks: {
              font: { family: 'Prompt', size: 11 }
            }
          }
        }
      }
    });
  }

  const yearEl = document.getElementById('householdYearChart');
  if (yearEl) {
    new Chart(yearEl, {
      type: 'line',
      data: {
        labels: yearRows.map(x => x.year),
        datasets: [{
          label: 'จำนวนรายการ',
          data: yearRows.map(x => x.count),
          tension: .35,
          fill: true,
          pointRadius: 4,
          pointHoverRadius: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: function(ctx){
                return Number(ctx.raw || 0).toLocaleString() + ' รายการ';
              }
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: { precision: 0 }
          },
          x: {
            ticks: {
              font: { family: 'Prompt', size: 11 }
            }
          }
        }
      }
    });
  }
}


document.addEventListener('DOMContentLoaded', function(){
  initHouseholdCharts();
  const searchForm = document.getElementById('searchForm');

  if (searchForm) {
    searchForm.addEventListener('submit', function(){
      showLoading();
    });

    searchForm.querySelectorAll('input[type="text"], input:not([type]), select').forEach(el => {
      el.addEventListener('keydown', function(e){
        if (e.key === 'Enter') {
          e.preventDefault();
          showLoadingThenSubmit(searchForm, 350);
        }
      });
    });
  }

document.querySelectorAll('a[href]').forEach(link => {

  if (
   
    link.closest('.top-header') || link.dataset.noLoading === '1'
  ) {
    return;
  }

  link.addEventListener('click', function(){

    if (
      link.classList.contains('dropdown-item') ||
      link.href.includes('/export')
    ) {
      return;
    }

    showLoading();
  });

});
window.addEventListener('pageshow', function(){
    hideLoading();
  });

});
const householdDetailModal = document.getElementById('householdDetailModal');

if (householdDetailModal) {

    householdDetailModal.addEventListener('show.bs.modal', function (event) {

        const btn = event.relatedTarget;

        const setText = (id, value) => {
            const el = document.getElementById(id);
            if (el) el.textContent = value || '-';
        };

        setText('d_hc', btn.dataset.hc);
        setText('d_year', btn.dataset.year);
        setText('d_hc_head', btn.dataset.hc);
        setText('d_year_head', btn.dataset.year);
        setText('d_surveyNo', btn.dataset.surveyNo);
        setText('d_agri', btn.dataset.agri);
        setText('d_agriNo', btn.dataset.agriNo);
        setText('d_mbno', btn.dataset.mbno);
        setText('d_mb', btn.dataset.mb);
        setText('d_mm', btn.dataset.mm);
        setText('d_tambon', btn.dataset.tambon);
        setText('d_district', btn.dataset.district);
        setText('d_province', btn.dataset.province);
        setText('d_postcode', btn.dataset.postcode);
        setText('d_prefix', btn.dataset.prefix);
        setText('d_person', btn.dataset.person);
        setText('d_popid', btn.dataset.popid);
        setText('d_tel', btn.dataset.tel);
        const memberBody = document.getElementById('householdMembers');
let members = [];

try {
    members = JSON.parse(btn.dataset.members || '[]');
} catch (e) {
    members = [];
}

if (memberBody) {
    if (members.length === 0) {
        memberBody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center text-muted py-3">ไม่มีข้อมูล</td>
            </tr>
        `;
    } else {
        memberBody.innerHTML = members.map((m, index) => {
            const sexText = m.sex == 1 ? 'ชาย' : (m.sex == 2 ? 'หญิง' : '-');

            return `
                <tr>
                    <td class="text-center"><span class="member-no">${index + 1}</span></td>
                    <td>${m.first_name || ''} ${m.last_name || ''}</td>
                    <td>${m.age || '-'}</td>
                    <td>${sexText}</td>
                    <td class="font-monospace">${m.popid || '-'}</td>
                </tr>
            `;
        }).join('');
    }
}

    });

}
</script>

</body>
</html>