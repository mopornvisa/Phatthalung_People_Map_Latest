<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>ข้อมูลสวัสดิการ จังหวัดพัทลุง</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>

body{font-family:'Prompt',sans-serif;margin:0;color:#0f172a;}
.app-bg{min-height:100vh;background:radial-gradient(circle at 10% 5%,rgba(14,165,164,.20),transparent 28%),radial-gradient(circle at 95% 10%,rgba(45,116,218,.15),transparent 30%),linear-gradient(135deg,#dff5f7 0%,#ecf9f3 48%,#f6fbff 100%);}
.page-wrap{max-width:1500px;margin:30px auto;padding:0 18px 36px;}
.ga-page{background:rgba(255,255,255,.88);border:1px solid rgba(255,255,255,.75);border-radius:30px;padding:22px;box-shadow:0 18px 38px rgba(15,23,42,.09);backdrop-filter:blur(8px);}
.shadow-soft{box-shadow:0 18px 38px rgba(15,23,42,.09)!important;}

.hero{position:relative;overflow:hidden;background:radial-gradient(circle at 85% 15%,rgba(255,255,255,.25),transparent 25%),linear-gradient(135deg,#0B7F6F 0%,#0B5B6B 55%,#064E45 100%);border-radius:28px;padding:26px;color:#fff;margin-bottom:20px;box-shadow:0 18px 38px rgba(11,127,111,.25);}
.hero::before{content:'';position:absolute;width:180px;height:180px;border-radius:50%;right:-60px;bottom:-70px;background:rgba(255,255,255,.12);}
.hero::after{content:'';position:absolute;width:90px;height:90px;border-radius:50%;right:90px;top:-30px;background:rgba(255,255,255,.10);}
.hero>*{position:relative;z-index:1;}
.hero-icon{width:64px;height:64px;border-radius:22px;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.18);border:1px solid rgba(255,255,255,.25);font-size:32px;}
.hero-title{font-size:26px;font-weight:800;margin:0;}
.hero-sub{font-size:13px;opacity:.92;margin-top:6px;}
.edu-chip,.ga-chip{display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.28);color:#fff;padding:9px 14px;border-radius:999px;font-size:13px;font-weight:700;}
.ga-chip{background:#eefaf7;color:#0B5B6B;border-color:#bfe8df;}

.ga-filter-card,.ga-kpi,.ga-chart-card,.ga-note,.ga-table-panel{background:linear-gradient(135deg,#fff,#f9fcff);border:1px solid #dcecf2;border-radius:24px;box-shadow:0 10px 24px rgba(15,23,42,.06);}
.ga-filter-card{padding:18px;margin-bottom:18px;}
.ga-filter-label{font-size:12px;font-weight:700;color:#64748b;margin-bottom:6px;}
.ga-btn-light{min-height:45px;border-radius:15px;font-size:13px;font-weight:700;border:1px solid #d8e8ef;background:#fff;color:#334155;}
.ga-btn-light:hover{background:#f8fbfd;color:#0f172a;}
.ga-btn-export{min-height:45px;border-radius:15px;font-size:13px;font-weight:700;background:linear-gradient(135deg,#16a34a,#22c55e);color:#fff;border:none;display:flex;align-items:center;justify-content:center;gap:8px;text-decoration:none;transition:all .2s ease;}
.ga-btn-export:hover{color:#fff;transform:translateY(-2px);box-shadow:0 12px 24px rgba(34,197,94,.30);}
.ga-filter-actions{margin-top:16px;padding-top:16px;border-top:1px dashed #d8e8ef;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;}
.ga-filter-actions-text{display:flex;align-items:center;gap:10px;font-size:13px;color:#64748b;}
.ga-filter-actions-text i{width:38px;height:38px;border-radius:14px;display:flex;align-items:center;justify-content:center;background:#dcfce7;color:#15803d;}

.ga-kpi{padding:18px;height:100%;min-height:125px;position:relative;overflow:hidden;background:linear-gradient(135deg,#ffffff 0%,#f6fffb 100%);border:1px solid #d7eee8;transition:.2s ease;}
.ga-kpi:hover{transform:translateY(-4px);box-shadow:0 20px 40px rgba(11,127,111,.15);border-color:#9ddccd;}
.ga-kpi::after{content:'';width:95px;height:95px;border-radius:50%;position:absolute;right:-28px;top:-28px;background:linear-gradient(135deg,rgba(11,127,111,.16),rgba(11,91,107,.08));}
.ga-kpi-label{color:#64748b;font-size:12px;font-weight:700;display:flex;align-items:center;gap:7px;position:relative;z-index:1;}
.ga-kpi-value{font-size:30px;font-weight:800;color:#0B5B6B;margin:8px 0 0;line-height:1;position:relative;z-index:1;}
.ga-kpi-unit{font-size:12px;color:#94a3b8;margin-top:6px;position:relative;z-index:1;}

.ga-chart-card{position:relative;overflow:hidden;padding:20px;height:100%;background:linear-gradient(135deg,#ffffff 0%,#f7fffd 100%);border:1px solid #d7eee8;border-radius:28px;box-shadow:0 14px 30px rgba(15,23,42,.07);transition:all .25s ease;}
.ga-chart-card:hover{transform:translateY(-5px);box-shadow:0 25px 50px rgba(11,127,111,.16);border-color:#9ddccd;}
.ga-chart-card::before{content:'';position:absolute;width:150px;height:150px;border-radius:50%;right:-60px;top:-65px;background:linear-gradient(135deg,rgba(11,127,111,.13),rgba(45,116,218,.09));}
.ga-chart-title{position:relative;z-index:2;font-size:16px;font-weight:800;color:#0B5B6B;display:flex;align-items:center;gap:8px;margin-bottom:6px;}
.ga-chart-sub{position:relative;z-index:2;font-size:12px;color:#64748b;margin-bottom:14px;}
.chart-box{position:relative;z-index:2;height:280px;}

.ga-note{padding:14px 16px;margin-bottom:18px;font-size:12px;color:#475569;background:linear-gradient(135deg,#ffffff 0%,#ecfdf5 100%);border:1px solid #bfe8df;}
.ga-note i{color:#0B7F6F;}

.ga-table-panel{overflow:hidden;margin-top:18px;border-radius:26px;}
.ga-table-head{padding:18px 20px;border-bottom:1px solid #e5edf4;background:linear-gradient(135deg,#f8fcff,#f3fbf8);display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;}
.ga-table-head-title{font-size:17px;font-weight:800;color:#0f172a;}
.ga-table-head-sub{font-size:13px;color:#64748b;margin-top:4px;}
.table-responsive{padding:0;overflow:auto!important;max-height:74vh;background:#fff;}
.ga-table{min-width:980px;width:100%;font-size:13px;margin-bottom:0;border-collapse:separate;border-spacing:0;}
.ga-table thead th{background:#d9e7f5!important;border:1px solid #bfcddd!important;text-align:center;white-space:nowrap;vertical-align:middle;color:#1e293b;font-weight:800;padding:10px 8px!important;position:sticky;top:0;z-index:10;}
.ga-table thead .filter-row th{background:#ffffff!important;top:43px;z-index:9;padding:9px 8px!important;}
.ga-table tbody td{border:1px solid #d5dfeb;padding:.78rem!important;white-space:nowrap;vertical-align:middle;font-size:13px;background:#fff;color:#1e293b;}
.ga-table tbody tr:nth-child(even) td{background:#f8fbff;}
.ga-table tbody tr:hover td{background:#eefdf8!important;}
.ga-table tbody td:first-child{color:#0B7F6F;font-weight:800;}

.filter-cell{display:flex;align-items:center;justify-content:center;min-height:40px;}
.input-icon-wrap{position:relative;width:100%;max-width:150px!important;}
.input-icon-wrap .bi-search{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:12px;z-index:3;}
.input-icon-wrap .form-control{padding-left:34px!important;}
.ga-table .form-control,.ga-table .form-select,.ga-table .dropdown-toggle{height:40px!important;min-height:40px!important;border-radius:14px!important;border:1px solid #d8e8ef!important;background:#fff!important;font-size:12px!important;font-weight:600!important;box-shadow:0 3px 10px rgba(15,23,42,.035)!important;}
.ga-table .form-control:focus,.ga-table .form-select:focus{border-color:#0ea5a4!important;box-shadow:0 0 0 .15rem rgba(14,165,164,.12)!important;}

.age-col{width:170px!important;min-width:170px!important;}
.age-filter-box{width:150px!important;margin:auto;padding:5px 9px 6px!important;border-radius:12px!important;background:#fff;border:1px solid #d8e8ef;box-shadow:0 3px 10px rgba(15,23,42,.035)!important;}
.age-filter-title{font-size:10px!important;font-weight:700;color:#64748b;text-align:center;margin-bottom:2px!important;line-height:1.2;}
.age-filter-title span{color:#0B7F6F;font-size:12px;font-weight:800;}
.age-slider-wrap{position:relative;height:18px!important;}
.age-range{position:absolute;left:0;top:2px;width:100%;appearance:none;background:transparent;pointer-events:none;}
.age-range::-webkit-slider-runnable-track{height:4px!important;border-radius:999px;background:#dbeafe;}
.age-min::-webkit-slider-runnable-track{background:linear-gradient(90deg,#5eead4,#bfdbfe);}
.age-max::-webkit-slider-runnable-track{background:transparent;}
.age-range::-webkit-slider-thumb{appearance:none;width:13px!important;height:13px!important;border-radius:50%;background:#0B7F6F;border:2px solid #fff;box-shadow:0 2px 6px rgba(11,127,111,.28);margin-top:-5px!important;cursor:pointer;pointer-events:auto;}

.ga-table .badge{border-radius:999px!important;padding:.5rem .85rem!important;font-size:11px!important;font-weight:800!important;}
.welfare-filter-dropdown{position:relative!important;width:100%;}
.welfare-filter-dropdown .dropdown-toggle{display:flex;align-items:center;justify-content:center!important;width:180px!important;max-width:180px!important;margin:auto!important;gap:6px;}
.welfare-filter-dropdown .dropdown-menu{z-index:999999!important;min-width:340px!important;max-width:370px!important;border-radius:20px!important;border:0!important;box-shadow:0 18px 40px rgba(15,23,42,.15)!important;}
body.welfare-dd-open .ga-table-panel,body.welfare-dd-open .table-responsive,body.welfare-dd-open .ga-table{overflow:visible!important;}

.detail-btn,.ga-table .btn-sm{background:linear-gradient(135deg,#0ea5a4,#2d74da)!important;color:#fff!important;border:none!important;border-radius:14px!important;padding:.48rem .8rem!important;font-size:12px!important;font-weight:700!important;transition:all .2s ease;box-shadow:0 8px 18px rgba(45,116,218,.18);}
.detail-btn:hover,.ga-table .btn-sm:hover{transform:translateY(-2px);box-shadow:0 14px 28px rgba(45,116,218,.25);}

.modal .modal-content{border:0!important;border-radius:28px!important;overflow:hidden;box-shadow:0 24px 60px rgba(15,23,42,.22)!important;}
.modal-header{background:linear-gradient(135deg,#0B7F6F,#0B5B6B)!important;color:#fff;border:0!important;}
.modal .card,.info-box{background:rgba(255,255,255,.78);border:1px solid #d7eee8;border-radius:24px!important;padding:18px;box-shadow:0 14px 30px rgba(15,23,42,.06);}
.pagination{gap:6px;}.page-link{border-radius:999px!important;padding:6px 12px;border:1px solid #d7e2ea;color:#0B7F6F;font-size:13px;}.page-item.active .page-link{background:#0B7F6F;border-color:#0B7F6F;color:#fff;}
.loading-overlay{position:fixed;inset:0;background:rgba(15,23,42,.55);backdrop-filter:blur(3px);display:none;align-items:center;justify-content:center;z-index:99999;}.loading-modal{text-align:center;animation:fadeInUp .25s ease;}.loading-ring{width:108px;height:108px;border:7px solid rgba(255,255,255,.95);border-radius:50%;margin:0 auto 18px;position:relative;box-shadow:0 8px 30px rgba(0,0,0,.18);animation:ringPulse 1.4s ease-in-out infinite;}.loading-needle{position:absolute;width:10px;height:38px;background:#fff;border-radius:999px;left:50%;top:50%;transform-origin:center 85%;animation:needleSpin 1.2s ease-in-out infinite;}.loading-needle::after{content:'';position:absolute;bottom:-5px;left:50%;transform:translateX(-50%);width:14px;height:14px;background:#fff;border-radius:50%;}.loading-text{color:#fff;font-size:16px;font-weight:700;}@keyframes needleSpin{0%{transform:translate(-50%,-85%) rotate(-35deg);}50%{transform:translate(-50%,-85%) rotate(45deg);}100%{transform:translate(-50%,-85%) rotate(-35deg);}}@keyframes ringPulse{0%,100%{transform:scale(1);}50%{transform:scale(1.03);}}@keyframes fadeInUp{from{opacity:0;transform:translateY(8px);}to{opacity:1;transform:translateY(0);}}
.table-responsive::-webkit-scrollbar{height:10px;width:10px;}.table-responsive::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:999px;}.table-responsive::-webkit-scrollbar-thumb:hover{background:#94a3b8;}
@media(max-width:768px){.page-wrap{margin:16px auto;padding:0 12px 24px;}.ga-page{padding:14px;border-radius:24px;}.hero-title{font-size:19px;}.hero{padding:18px;}.chart-box{height:240px;}}

/* compact combined table */
.ga-table .filter-cell.gap-2{gap:8px!important;}
.ga-table td .badge{margin-bottom:2px;}

/* ===== Premium top filters redesign ===== */
.welfare-filter-premium{
  padding:22px!important;
  border-radius:30px!important;
  background:
    radial-gradient(circle at 96% 8%,rgba(45,116,218,.08),transparent 30%),
    linear-gradient(135deg,#ffffff 0%,#f7fffd 100%)!important;
}

.filter-grid{
  display:grid;
  grid-template-columns:repeat(12,1fr);
  gap:14px 16px;
  align-items:end;
}

.filter-item{
  grid-column:span 3;
}

.small-filter{
  grid-column:span 2;
}

.person-filter-item{
  grid-column:span 4;
}

.age-filter-item{
  grid-column:span 3;
}

.welfare-filter-item{
  grid-column:span 4;
}

.action-filter-item{
  grid-column:span 2;
}

.ga-input,
.welfare-filter-premium .ga-btn-light,
.welfare-filter-premium .ga-btn-export{
  min-height:46px!important;
  border-radius:16px!important;
  font-size:13px!important;
  font-weight:700!important;
}

.ga-input{
  border:1px solid #d8e8ef!important;
  background:#fff!important;
  box-shadow:0 4px 12px rgba(15,23,42,.035)!important;
}

.ga-input:focus{
  border-color:#0ea5a4!important;
  box-shadow:0 0 0 .18rem rgba(14,165,164,.12)!important;
}

.person-inline,
.welfare-inline{
  display:flex;
  gap:10px;
  align-items:center;
  flex-wrap:wrap;
}

.person-inline .form-control{
  flex:1 1 120px;
}

.sex-select{
  width:105px!important;
  flex:0 0 105px;
}

.welfare-status-select{
  width:150px!important;
  flex:0 0 150px;
}

.welfare-filter-dropdown{
  flex:1 1 190px;
}

.welfare-type-top-btn{
  min-height:46px!important;
  border-radius:16px!important;
  background:linear-gradient(135deg,#0ea5a4,#2d74da)!important;
  color:#fff!important;
  border:none!important;
  font-size:13px!important;
  font-weight:800!important;
  box-shadow:0 10px 20px rgba(45,116,218,.20)!important;
}

.welfare-type-top-btn:hover{
  color:#fff!important;
  transform:translateY(-1px);
}

.top-age-filter{
  width:100%!important;
  max-width:none!important;
  padding:9px 14px!important;
  border-radius:16px!important;
  background:#fff!important;
}

.top-age-filter .age-filter-title{
  font-size:11px!important;
}

.premium-filter-footer{
  margin-top:18px!important;
  padding-top:18px!important;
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

.search-main-btn:hover{
  color:#fff;
  transform:translateY(-1px);
}

.ga-table thead .filter-row{
  display:none!important;
}

@media(max-width:1200px){
  .filter-item,
  .small-filter,
  .person-filter-item,
  .age-filter-item,
  .welfare-filter-item,
  .action-filter-item{
    grid-column:span 6;
  }
}

@media(max-width:768px){
  .filter-grid{
    grid-template-columns:1fr;
  }

  .filter-item,
  .small-filter,
  .person-filter-item,
  .age-filter-item,
  .welfare-filter-item,
  .action-filter-item{
    grid-column:span 1;
  }
}

/* ===== FIX welfare type dropdown clickable ===== */
.welfare-filter-premium,
.filter-grid,
.welfare-filter-item,
.welfare-inline,
.welfare-filter-dropdown{
  overflow:visible!important;
}

.welfare-filter-dropdown{
  position:relative!important;
  z-index:50!important;
}

.welfare-filter-dropdown .dropdown-menu{
  z-index:999999!important;
  pointer-events:auto!important;
}

.welfare-type-top-btn{
  pointer-events:auto!important;
  cursor:pointer!important;
}

.welfare-filter-dropdown .form-check,
.welfare-filter-dropdown .form-check-input,
.welfare-filter-dropdown .badge{
  cursor:pointer!important;
  pointer-events:auto!important;
}

/* ===== Clean top filter layout ===== */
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
  grid-template-columns:1.15fr 1.15fr 1.3fr .9fr .9fr;
}

.filter-field{
  min-width:0;
}

.filter-input-full,
.filter-field .input-icon-wrap{
  max-width:none!important;
  width:100%!important;
}

.filter-card-clean .ga-input,
.filter-card-clean .ga-btn-light,
.filter-card-clean .ga-btn-export{
  width:100%;
  min-height:46px!important;
  border-radius:16px!important;
  font-size:13px!important;
  font-weight:700!important;
}

.filter-card-clean .ga-input{
  border:1px solid #d8e8ef!important;
  background:#fff!important;
  box-shadow:0 4px 12px rgba(15,23,42,.035)!important;
}

.filter-card-clean .age-filter-box{
  width:100%!important;
  max-width:none!important;
  height:46px;
  padding:6px 12px!important;
  display:flex;
  flex-direction:column;
  justify-content:center;
}

.filter-card-clean .age-filter-title{
  font-size:10px!important;
  margin-bottom:2px!important;
}

.filter-card-clean .welfare-filter-dropdown{
  width:100%!important;
  flex:none!important;
}

.filter-card-clean .welfare-filter-dropdown .dropdown-toggle{
  width:100%!important;
  max-width:none!important;
  justify-content:center!important;
}

.filter-card-clean,
.filter-card-clean .filter-section,
.filter-card-clean .filter-grid-clean,
.filter-card-clean .welfare-filter-dropdown{
  overflow:visible!important;
}

.filter-card-clean .dropdown-menu{
  z-index:999999!important;
}

@media(max-width:1200px){
  .filter-grid-clean,
  .area-grid{
    grid-template-columns:repeat(2,minmax(0,1fr));
  }
}

@media(max-width:768px){
  .filter-grid-clean,
  .area-grid{
    grid-template-columns:1fr;
  }
}

/* ===== Clean table body: separated lines/cards ===== */
.ga-table{
  min-width:1080px!important;
}

.ga-table tbody td{
  padding:18px 14px!important;
  vertical-align:middle!important;
}

.ga-table tbody td:nth-child(3),
.ga-table tbody td:nth-child(4){
  white-space:normal!important;
}

.person-cell{
  min-width:320px;
}

.person-name{
  font-size:14px;
  font-weight:800;
  color:#0f172a;
  line-height:1.35;
  margin-bottom:4px;
}

.person-id{
  display:block;
  font-size:12px;
  color:#64748b;
  font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono","Courier New",monospace;
  margin-bottom:8px;
}

.person-meta{
  display:flex;
  flex-wrap:wrap;
  gap:6px;
}

.person-meta span{
  display:inline-flex;
  align-items:center;
  padding:5px 10px;
  border-radius:999px;
  background:#f8fafc;
  border:1px solid #e2e8f0;
  color:#334155;
  font-size:12px;
  font-weight:700;
  line-height:1;
}

.welfare-info-cell{
  min-width:340px;
}

.welfare-status-line{
  margin-bottom:8px;
}

.status-pill{
  display:inline-flex;
  align-items:center;
  padding:6px 14px;
  border-radius:999px;
  font-size:12px;
  font-weight:800;
  line-height:1;
}

.welfare-type-list{
  display:flex;
  flex-wrap:wrap;
  gap:7px;
  max-width:100%;
}

.type-pill{
  display:inline-flex;
  align-items:center;
  padding:7px 12px;
  border-radius:999px;
  background:#ffffff;
  border:1px solid #dce6ef;
  color:#0f172a;
  font-size:12px;
  font-weight:750;
  box-shadow:0 3px 8px rgba(15,23,42,.035);
  line-height:1;
}

.type-pill.muted{
  color:#64748b;
  background:#f8fafc;
}

.ga-table tbody tr{
  transition:.18s ease;
}

.ga-table tbody tr:hover td{
  background:#f0fdfa!important;
}

.detail-btn{
  min-width:118px;
}

/* ===== Fix top filter submit/search ===== */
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
.search-main-btn:hover{
  color:#fff;
  transform:translateY(-1px);
}

/* ===== Put search button on the right like household_64 ===== */
.filter-action-right{
  margin-left:auto;
  display:flex;
  align-items:center;
  justify-content:flex-end;
  gap:10px;
  flex-wrap:wrap;
}

.ga-filter-actions{
  justify-content:space-between!important;
}

@media(max-width:768px){
  .filter-action-right{
    width:100%;
    justify-content:flex-start;
  }
}

/* ===== Final filter action alignment / remove duplicate split look ===== */
.filter-action-right{
  margin-left:auto;
  display:flex;
  align-items:center;
  justify-content:flex-end;
  gap:10px;
  flex-wrap:wrap;
}
.ga-filter-actions{
  justify-content:space-between!important;
}
@media(max-width:768px){
  .filter-action-right{
    width:100%;
    justify-content:flex-start;
  }
}

/* ===== FINAL: Welfare page styled like Household page ===== */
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

/* Hero ให้เหมือนหน้าครัวเรือน */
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
  content:'WELFARE'!important;
  position:absolute!important;
  right:-18px!important;
  bottom:-45px!important;
  width:auto!important;
  height:auto!important;
  border-radius:0!important;
  background:none!important;
  font-size:118px!important;
  font-weight:900!important;
  line-height:1!important;
  color:rgba(255,255,255,.055)!important;
  letter-spacing:-8px!important;
}
.hero::after{
  display:none!important;
}
.hero>*{
  position:relative!important;
  z-index:2!important;
}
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
  line-height:1.55!important;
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

/* KPI เหมือนหน้าครัวเรือน */
.ga-kpi{
  padding:18px!important;
  height:100%!important;
  min-height:125px!important;
  position:relative!important;
  overflow:hidden!important;
  background:linear-gradient(135deg,#ffffff 0%,#f6fffb 100%)!important;
  border:1px solid #d7eee8!important;
  border-radius:24px!important;
  box-shadow:0 10px 24px rgba(15,23,42,.06)!important;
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
  font-weight:800!important;
  display:flex!important;
  align-items:center!important;
  gap:7px!important;
  position:relative!important;
  z-index:1!important;
}
.ga-kpi-value{
  font-size:30px!important;
  font-weight:900!important;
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

/* Chart เหมือนครัวเรือน */
.ga-chart-card{
  position:relative!important;
  overflow:hidden!important;
  padding:20px!important;
  height:100%!important;
  background:linear-gradient(135deg,#ffffff 0%,#f7fffd 100%)!important;
  border:1px solid #d7eee8!important;
  border-radius:28px!important;
  box-shadow:0 14px 30px rgba(15,23,42,.07)!important;
  transition:all .25s ease!important;
}
.ga-chart-card:hover{
  transform:translateY(-5px)!important;
  box-shadow:0 25px 50px rgba(11,127,111,.16)!important;
  border-color:#9ddccd!important;
}
.ga-chart-card::before{
  content:''!important;
  position:absolute!important;
  width:150px!important;
  height:150px!important;
  border-radius:50%!important;
  right:-60px!important;
  top:-65px!important;
  background:linear-gradient(135deg,rgba(11,127,111,.13),rgba(45,116,218,.09))!important;
}
.ga-chart-title{
  position:relative!important;
  z-index:2!important;
  font-size:16px!important;
  font-weight:900!important;
  color:#0B5B6B!important;
  display:flex!important;
  align-items:center!important;
  gap:8px!important;
  margin-bottom:6px!important;
}
.ga-chart-sub{
  position:relative!important;
  z-index:2!important;
  font-size:12px!important;
  color:#64748b!important;
  margin-bottom:14px!important;
}
.chart-box{
  position:relative!important;
  z-index:2!important;
  height:280px!important;
}
.chart-box canvas{
  width:100%!important;
  height:100%!important;
  display:block!important;
}

/* Note */
.ga-note{
  padding:14px 16px!important;
  margin-bottom:18px!important;
  font-size:12px!important;
  color:#475569!important;
  background:linear-gradient(135deg,#ffffff 0%,#ecfdf5 100%)!important;
  border:1px solid #bfe8df!important;
  border-radius:22px!important;
  box-shadow:0 10px 24px rgba(15,23,42,.05)!important;
}
.ga-note i{color:#0B7F6F!important;}

/* Filter เหมือนหน้าครัวเรือน */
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
  grid-template-columns:1.15fr 1.15fr 1.3fr .9fr .9fr!important;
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
.filter-input-full,
.filter-field .input-icon-wrap{
  max-width:none!important;
  width:100%!important;
}
.filter-card-clean .welfare-filter-dropdown{
  width:100%!important;
  flex:none!important;
}
.filter-card-clean .welfare-filter-dropdown .dropdown-toggle{
  width:100%!important;
  max-width:none!important;
  justify-content:center!important;
}
.filter-card-clean,
.filter-card-clean .filter-section,
.filter-card-clean .filter-grid-clean,
.filter-card-clean .welfare-filter-dropdown{
  overflow:visible!important;
}
.filter-card-clean .dropdown-menu{
  z-index:999999!important;
}

/* filter action */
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
.filter-action-right{
  margin-left:auto!important;
  display:flex!important;
  align-items:center!important;
  justify-content:flex-end!important;
  gap:10px!important;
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

/* Table ให้เหมือนหน้าครัวเรือน แต่ยังเป็นข้อมูลสวัสดิการ */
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
.person-name{
  color:#0f172a!important;
  font-weight:900!important;
}
.person-id{
  margin-top:4px!important;
  color:#64748b!important;
  font-size:11px!important;
}
.person-meta span{
  background:#f8fafc!important;
  border:1px solid #e2e8f0!important;
  color:#334155!important;
}
.status-pill,
.type-pill{
  border-radius:999px!important;
  font-size:12px!important;
  font-weight:800!important;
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

/* modal */
.modal .modal-content{
  border:0!important;
  border-radius:28px!important;
  overflow:hidden!important;
  box-shadow:0 24px 60px rgba(15,23,42,.22)!important;
}
.modal-header{
  background:linear-gradient(135deg,#0B5B6B,#0B7F6F)!important;
  color:#fff!important;
  border:0!important;
}

@media(max-width:1200px){
  .filter-grid-clean,
  .area-grid{
    grid-template-columns:repeat(2,minmax(0,1fr))!important;
  }
}
@media(max-width:768px){
  .page-wrap{margin:18px auto!important;padding:0 12px 24px!important;}
  .ga-page{padding:14px!important;border-radius:24px!important;}
  .hero{padding:20px!important;border-radius:26px!important;}
  .hero-title{font-size:21px!important;}
  .hero-icon{width:54px!important;height:54px!important;font-size:26px!important;}
  .filter-grid-clean,
  .area-grid{
    grid-template-columns:1fr!important;
  }
  .filter-action-right{
    margin-left:0!important;
    width:100%!important;
    justify-content:flex-start!important;
  }
  .chart-box{height:240px!important;}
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
  grid-template-columns:105px 1fr!important;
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

</style>
</head>

<body class="app-bg">

@include('layouts.topbar')

@php
  $teal  = '#0B7F6F';
  $teal2 = '#0B5B6B';

  $actionUrl = $actionUrl ?? route('welfare.index');

  $district = $district ?? '';
  $subdistrict = $subdistrict ?? '';

  $districtList = $districtList ?? collect([]);
  $subdistrictList = $subdistrictList ?? collect([]);

  $welfare = $welfare ?? '';

  $welfare_match = $welfare_match ?? request('welfare_match','any');
  if (!in_array($welfare_match, ['any','all'], true)) $welfare_match = 'any';

  $house_id = $house_id ?? '';
  $fname = $fname ?? '';
  $lname = $lname ?? '';
  $cid = $cid ?? '';

  $survey_year = $survey_year ?? request('survey_year','');
  $age_range   = $age_range ?? request('age_range','');
  $sex         = $sex ?? request('sex','');

  $welfare_type = (array)($welfare_type ?? []);

  $counts = $counts ?? ['received'=>0,'not_received'=>0];
  $rows = $rows ?? collect([]);

  $receivedCount = (int)($counts['received'] ?? 0);
  $notReceivedCount = (int)($counts['not_received'] ?? 0);

$types = [
    'a7_1' => 'เด็กแรกเกิด',
    'a7_2' => 'เบี้ยผู้สูงอายุ/คนชรา',
    'a7_3' => 'เบี้ยคนพิการ',
    'a7_4' => 'ประกันสังคม (ม.33)',
    'a7_5' => 'ประกันตนเอง (ม.40)',
    'a7_6' => 'บัตรสวัสดิการแห่งรัฐ',
    'unknown' => 'ไม่ระบุ',
];
  $typeCount = count($welfare_type);
  $matchLabel = $welfare_match === 'all'
    ? 'AND ได้รับ ครบทุกประเภท'
    : 'ได้รับ อย่างน้อย 1 ประเภท';

  $baseQueryParams = array_filter([
    'welfare'=>$welfare,
    'welfare_match'=>$welfare_match,
    'welfare_type'=>$welfare_type,
    'house_id'=>$house_id,
    'fname'=>$fname,
    'lname'=>$lname,
    'cid'=>$cid,
    'survey_year'=>$survey_year,
    'age_range'=>$age_range,
    'sex'=>$sex,
  ]);

$totalRows = $counts['received'] + $counts['not_received'];

@endphp

<div class="page-wrap">
  <div class="ga-page shadow-soft">

    <div class="hero welfare-hero">
        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
            <div class="d-flex align-items-center gap-3">
                <div class="hero-icon">
                    <i class="bi bi-gift-fill"></i>
                </div>
                <div>
                    <h1 class="hero-title">ข้อมูลสวัสดิการ จังหวัดพัทลุง</h1>
                    <div class="hero-sub">ค้นหา กรองข้อมูล ดูรายละเอียดรายบุคคล และวิเคราะห์ข้อมูลสวัสดิการรายพื้นที่</div>
                </div>
            </div>

            <div class="edu-chip">
                <i class="bi bi-database-fill"></i>
                ทั้งหมด <strong>{{ number_format($totalRows) }}</strong> รายการ
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-md-6">
        <div class="ga-kpi">
          <div class="ga-kpi-label">
            <i class="bi bi-check-circle-fill text-success"></i>
            ได้รับสวัสดิการ
          </div>
          <h3 class="ga-kpi-value">{{ number_format($receivedCount) }}</h3>
          <div class="ga-kpi-unit">(คน)</div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="ga-kpi">
          <div class="ga-kpi-label">
            <i class="bi bi-x-circle-fill text-secondary"></i>
            ไม่ได้รับสวัสดิการ
          </div>
          <h3 class="ga-kpi-value">{{ number_format($notReceivedCount) }}</h3>
          <div class="ga-kpi-unit">(คน)</div>
        </div>
      </div>
    </div>
 <div class="row g-3 mb-3">

  <div class="col-lg-4">
    <div class="ga-chart-card">
      <div class="ga-chart-title">
        <i class="bi bi-pie-chart-fill text-success me-1"></i>
        สถานะสวัสดิการ
      </div>

      <div class="ga-chart-sub">
        เปรียบเทียบผู้ได้รับและไม่ได้รับสวัสดิการ
      </div>

      <div class="chart-box">
        <canvas id="welfareStatusChart"></canvas>
      </div>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="ga-chart-card">
      <div class="ga-chart-title">
        <i class="bi bi-bar-chart-fill text-primary me-1"></i>
        ประเภทสวัสดิการ
      </div>

      <div class="ga-chart-sub">
        แสดงจำนวนตามประเภทสวัสดิการ
      </div>

      <div class="chart-box">
        <canvas id="welfareTypeChart"></canvas>
      </div>
    </div>
  </div>

</div>
    <div class="ga-note">
      <i class="bi bi-info-circle me-1"></i>
      ตารางด้านล่างรองรับการกรองตามปี รหัสบ้าน ชื่อ นามสกุล อายุ เพศ และประเภทสวัสดิการ พร้อมดูรายละเอียดพิกัดและข้อมูลบ้านของแต่ละรายการ
    </div>

<div class="ga-filter-card filter-card-clean">
<form method="GET" action="{{ $actionUrl }}" id="filterForm">

@if(!empty($district))
<input type="hidden" name="district" value="{{ $district }}">
@endif

@if(!empty($subdistrict))
<input type="hidden" name="subdistrict" value="{{ $subdistrict }}">
@endif

<input type="hidden" name="welfare" id="welfareHidden" value="{{ $welfare }}">
<input type="hidden" name="welfare_match" id="welfareMatchHidden" value="{{ $welfare_match }}">

<div class="filter-section">
  <div class="filter-section-title">
    <i class="bi bi-person-lines-fill"></i>
    ข้อมูลบุคคล
  </div>

  <div class="filter-grid-clean">
    <div class="filter-field">
      <label class="ga-filter-label">ปีที่สำรวจ</label>
      <select class="form-select ga-input" name="survey_year">
  <option value="">ทั้งหมด</option>

  @php
      $startYear = 2564;
      $currentYear = (int) date('Y') + 543;
  @endphp

  @foreach(range($currentYear, $startYear) as $y)
    <option value="{{ $y }}"
            @selected((string)$survey_year === (string)$y)>
      {{ $y }}
    </option>
  @endforeach
</select>
    </div>

    <div class="filter-field">
      <label class="ga-filter-label">รหัสบ้าน</label>
      <div class="input-icon-wrap filter-input-full">
        <i class="bi bi-search"></i>
        <input class="form-control ga-input"
               name="house_id"
               value="{{ $house_id }}"
               placeholder="ค้นหารหัสบ้าน">
      </div>
    </div>

    <div class="filter-field">
      <label class="ga-filter-label">ชื่อ</label>
      <div class="input-icon-wrap filter-input-full">
        <i class="bi bi-search"></i>
        <input class="form-control ga-input"
               name="fname"
               value="{{ $fname }}"
               placeholder="ชื่อ">
      </div>
    </div>

    <div class="filter-field">
      <label class="ga-filter-label">นามสกุล</label>
      <div class="input-icon-wrap filter-input-full">
        <i class="bi bi-search"></i>
        <input class="form-control ga-input"
               name="lname"
               value="{{ $lname }}"
               placeholder="นามสกุล">
      </div>
    </div>

    <div class="filter-field">
      <label class="ga-filter-label">เพศ</label>
      <select class="form-select ga-input" name="sex">
        <option value="">ทั้งหมด</option>
        <option value="1" @selected($sex === '1')>ชาย</option>
        <option value="2" @selected($sex === '2')>หญิง</option>
      </select>
    </div>

    <div class="filter-field age-field">
      <label class="ga-filter-label">ช่วงอายุ</label>
      <div class="age-filter-box top-age-clean">
        <div class="age-filter-title">
          อายุ
          <span id="ageMinLabel">{{ request('age_min',0) }}</span>
          -
          <span id="ageMaxLabel">
{{ request('age_max',100) >= 100 ? '100+' : request('age_max',100) }}
</span>
          ปี
        </div>

        <div class="age-slider-wrap">
          <input type="range"
                 id="ageMin"
                 min="0"
                 max="100"
                 value="{{ request('age_min',0) }}"
                 class="age-range age-min">

          <input type="range"
                 id="ageMax"
                 min="0"
                 max="100"
                 value="{{ request('age_max',100) }}"
                 class="age-range age-max">

          <input type="hidden"
                 name="age_min"
                 id="ageMinInput"
                 value="{{ request('age_min',0) }}">

          <input type="hidden"
                 name="age_max"
                 id="ageMaxInput"
                 value="{{ request('age_max',100) }}">
        </div>
      </div>
    </div>
  </div>
</div>

<div class="filter-section">
  <div class="filter-section-title">
    <i class="bi bi-geo-alt-fill"></i>
    พื้นที่
  </div>

  <div class="filter-grid-clean area-grid">
    <div class="filter-field">
      <label class="ga-filter-label">อำเภอ</label>
      <div class="dropdown">
        <button class="btn ga-btn-light w-100 dropdown-toggle"
                type="button"
                data-bs-toggle="dropdown">
          <i class="bi bi-geo-alt-fill me-1"></i>
          {{ !empty($district) ? "อ.{$district}" : "เลือกอำเภอ" }}
        </button>

        <ul class="dropdown-menu rounded-4 border-0 shadow w-100">
          <li>
            <a class="dropdown-item text-danger"
               href="{{ $actionUrl }}?{{ http_build_query(array_filter(array_merge($baseQueryParams, [
                 'district'=>'',
                 'subdistrict'=>'',
               ]))) }}">
              ล้างตัวกรองอำเภอ
            </a>
          </li>

          <li><hr class="dropdown-divider"></li>

          @foreach($districtList as $d)
            <li>
              <a class="dropdown-item"
                 href="{{ $actionUrl }}?{{ http_build_query(array_filter(array_merge($baseQueryParams, [
                   'district'=>$d,
                   'subdistrict'=>'',
                 ]))) }}">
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
                @if(empty($district)) disabled @endif>
          <i class="bi bi-pin-map-fill me-1"></i>
          {{ !empty($subdistrict) ? "ต.{$subdistrict}" : "เลือกตำบล" }}
        </button>

        <ul class="dropdown-menu rounded-4 border-0 shadow w-100">
          <li>
            <a class="dropdown-item text-danger"
               href="{{ $actionUrl }}?{{ http_build_query(array_filter(array_merge($baseQueryParams, [
                 'district'=>$district,
                 'subdistrict'=>'',
               ]))) }}">
              ล้างตัวกรองตำบล
            </a>
          </li>

          <li><hr class="dropdown-divider"></li>

          @foreach($subdistrictList as $sd)
            <li>
              <a class="dropdown-item"
                 href="{{ $actionUrl }}?{{ http_build_query(array_filter(array_merge($baseQueryParams, [
                   'district'=>$district,
                   'subdistrict'=>$sd,
                 ]))) }}">
                ต.{{ $sd }}
              </a>
            </li>
          @endforeach
        </ul>
      </div>
    </div>

    <div class="filter-field welfare-field">
      <label class="ga-filter-label">ข้อมูลสวัสดิการ</label>

      <div class="dropdown welfare-filter-dropdown">
        <button class="btn ga-btn-light dropdown-toggle w-100"
                type="button"
                data-bs-toggle="dropdown"
                data-bs-auto-close="outside"
                data-bs-display="static"
                aria-expanded="false">
          <i class="bi bi-funnel-fill text-success me-1"></i>
          ตัวกรองข้อมูลสวัสดิการ
        </button>

        <div class="dropdown-menu p-3 border-0 shadow rounded-4">
          <div class="fw-semibold text-secondary mb-2">
            ขั้นตอนที่ 1 : เลือกสถานะสวัสดิการ
          </div>

          <div class="d-flex gap-2 mb-3 flex-wrap">
            <button type="button"
                    class="btn btn-sm {{ $welfare==='' ? 'btn-success' : 'btn-outline-success' }}"
                    onclick="setWelfare('', true)">
              ทั้งหมด
            </button>

            <button type="button"
                    class="btn btn-sm {{ $welfare==='received' ? 'btn-success' : 'btn-outline-success' }}"
                    onclick="setWelfare('received', true)">
              ได้รับ
            </button>

            <button type="button"
                    class="btn btn-sm {{ $welfare==='not_received' ? 'btn-secondary' : 'btn-outline-secondary' }}"
                    onclick="setWelfare('not_received', true)">
              ไม่ได้รับ
            </button>
          </div>

          <div id="welfareTypeSection">
            <div class="fw-semibold text-secondary mb-2">
              ขั้นตอนที่ 2 : ประเภทสวัสดิการ
            </div>

            <div class="row g-2">
              @foreach($types as $key=>$label)
                <div class="col-6">
                  <label class="form-check w-100">
                    <input class="form-check-input"
                           type="checkbox"
                           name="welfare_type[]"
                           value="{{ $key }}"
                           @checked(in_array($key, $welfare_type))
                           onchange="handleUnknownToggle(this); ensureReceived()">

                    <span class="badge rounded-pill bg-light text-dark border w-100 text-start">
                      {{ $label }}
                    </span>
                  </label>
                </div>
              @endforeach
            </div>

            @if($typeCount > 1)
              <div class="fw-semibold text-secondary mt-3 mb-2">
                ขั้นตอนที่ 3 : เงื่อนไขการแสดงผล
              </div>

              <div class="vstack gap-2 mb-3 small">
                <label class="border rounded-3 p-2 d-flex gap-2">
                  <input type="radio" class="form-check-input mt-1"
                         name="welfare_match_ui"
                         value="any"
                         @checked($welfare_match==='any')
                         onclick="setMatch('any')">
                  <div>ได้รับ <strong>อย่างน้อย 1 ประเภท</strong></div>
                </label>

                <label class="border rounded-3 p-2 d-flex gap-2">
                  <input type="radio" class="form-check-input mt-1"
                         name="welfare_match_ui"
                         value="all"
                         @checked($welfare_match==='all')
                         onclick="setMatch('all')">
                  <div>ได้รับ <strong>ครบทุกประเภท</strong></div>
                </label>
              </div>
            @endif
          </div>

          <div class="d-flex gap-2 pt-3 mt-3 border-top">
            <button type="button"
                    class="btn btn-outline-secondary w-100"
                    onclick="clearWelfareTypes()">
              ล้างการเลือก
            </button>

            <button type="submit"
                    class="btn btn-success w-100">
              แสดงผลข้อมูล
            </button>
          </div>
        </div>
      </div>
    </div>

    <div class="filter-field action-field">
      <label class="ga-filter-label">Export</label>
      <a class="ga-btn-export w-100"
         href="{{ route('welfare.export', request()->query()) }}">
        <i class="bi bi-file-earmark-excel-fill"></i>
        Export Excel
      </a>
    </div>

    <div class="filter-field action-field">
      <label class="ga-filter-label">รีเซ็ต</label>
      <a class="btn ga-btn-light w-100"
         href="{{ $actionUrl }}">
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
        ค้นหาและกรองข้อมูลสวัสดิการ
      </div>

      <div style="font-size:12px;color:#64748b;">
        เลือก/กรอกเงื่อนไขให้เสร็จก่อน แล้วกดค้นหา
      </div>
    </div>
  </div>

  <div class="filter-action-right">
    <button type="submit"
            form="filterForm"
            class="btn search-main-btn">
      <i class="bi bi-search me-1"></i>
      ค้นหา
    </button>

    <div class="ga-chip">
      พบข้อมูลตามเงื่อนไข
      <strong>{{ number_format($totalRows) }}</strong>
      รายการ
    </div>
  </div>
</div>

</form>
</div>
{{-- ================= ACTIVE FILTER DETAIL ================= --}}
@php
    $personFilters = [];
    $areaFilters = [];
    $welfareFilters = [];

    if($survey_year){
        $personFilters[] = ['label' => 'ปีที่สำรวจ', 'value' => $survey_year];
    }

    if($house_id){
        $personFilters[] = ['label' => 'รหัสบ้าน', 'value' => $house_id];
    }

    if($fname){
        $personFilters[] = ['label' => 'ชื่อ', 'value' => $fname];
    }

    if($lname){
        $personFilters[] = ['label' => 'นามสกุล', 'value' => $lname];
    }

    if(!empty($cid)){
        $personFilters[] = ['label' => 'เลขบัตร', 'value' => $cid];
    }

    if($sex == '1'){
        $personFilters[] = ['label' => 'เพศ', 'value' => 'ชาย'];
    }

    if($sex == '2'){
        $personFilters[] = ['label' => 'เพศ', 'value' => 'หญิง'];
    }

    if(request('age_min') !== null || request('age_max') !== null){
        $ageMin = request('age_min',0);
        $ageMax = request('age_max',100);

        $personFilters[] = [
            'label' => 'ช่วงอายุ',
            'value' => "อายุ {$ageMin} - ".($ageMax >= 100 ? '100+' : $ageMax)." ปี"
        ];
    }

    if($district){
        $areaFilters[] = ['label' => 'อำเภอ', 'value' => $district];
    }

    if($subdistrict){
        $areaFilters[] = ['label' => 'ตำบล', 'value' => $subdistrict];
    }

    if($welfare == 'received'){
        $welfareFilters[] = ['label' => 'สถานะ', 'value' => 'ได้รับสวัสดิการ'];
    }
    elseif($welfare == 'not_received'){
        $welfareFilters[] = ['label' => 'สถานะ', 'value' => 'ไม่ได้รับสวัสดิการ'];
    }

    if(!empty($welfare_type)){
        $selectedTypeLabels = [];
        foreach($welfare_type as $wt){
            if(isset($types[$wt])){
                $selectedTypeLabels[] = $types[$wt];
            }
        }

        if(count($selectedTypeLabels)){
            $welfareFilters[] = [
                'label' => 'ประเภท',
                'value' => implode(' / ', $selectedTypeLabels)
            ];
        }
    }

    if(!empty($welfare_type) && count($welfare_type) > 1){
        $welfareFilters[] = ['label' => 'เงื่อนไข', 'value' => $matchLabel];
    }

    $activeFilterCount = count($personFilters) + count($areaFilters) + count($welfareFilters);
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
                <i class="bi bi-person-fill"></i>
                ข้อมูลบุคคล
            </div>

            @forelse($personFilters as $item)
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

        <div class="active-filter-group">
            <div class="active-filter-group-title">
                <i class="bi bi-gift-fill"></i>
                ข้อมูลสวัสดิการ
            </div>

            @forelse($welfareFilters as $item)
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
          <div class="ga-table-head-title">ตารางข้อมูลสวัสดิการ</div>
          <div class="ga-table-head-sub">แสดงข้อมูลบุคคล รหัสบ้าน สถานะสวัสดิการ ประเภทสวัสดิการ และรายละเอียดเพิ่มเติม</div>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap text-muted" style="font-size:12px;">
          @if($welfare === 'received')
            <span class="badge rounded-pill bg-success-subtle text-success border">ได้รับ</span>
          @elseif($welfare === 'not_received')
            <span class="badge rounded-pill bg-secondary-subtle text-secondary border">ไม่ได้รับ</span>
          @else
            <span class="badge rounded-pill bg-light text-dark border">ทั้งหมด</span>
          @endif

          @if($welfare === 'received' && $typeCount > 0)
            <span class="badge rounded-pill bg-light text-dark border">{{ $matchLabel }}</span>
          @endif
        </div>
      </div>
<form method="GET" action="{{ $actionUrl }}" id="tableDisplayForm">
        @if(!empty($district)) <input type="hidden" name="district" value="{{ $district }}"> @endif
        @if(!empty($subdistrict)) <input type="hidden" name="subdistrict" value="{{ $subdistrict }}"> @endif

        <div class="table-responsive">
          <table class="table ga-table align-middle mb-0">
            <thead>
              <tr>
                <th style="min-width:90px;">ปี</th>
                <th style="min-width:170px;">รหัสบ้าน</th>
                <th style="min-width:330px;">ข้อมูลบุคคล</th>
                <th style="min-width:360px;">ข้อมูลสวัสดิการ</th>
                <th style="min-width:150px;">รายละเอียด</th>
              </tr>

            </thead>
@php
$welfareChartLabels = $welfareChartLabels ?? [];
$welfareChartData   = $welfareChartData ?? [];

$typeChartLabels = $typeChartLabels ?? [];
$typeChartData   = $typeChartData ?? [];
$typeChartReceivedData    = $typeChartReceivedData ?? [];
$typeChartNotReceivedData = $typeChartNotReceivedData ?? [];
@endphp
            <tbody>
              @forelse($rows as $r)
                @php
                  $a70 = trim((string)($r->a7_0 ?? ''));
                  $isNotReceivedRow = ($a70 === '0');

                  $statusLabel = $isNotReceivedRow ? 'ไม่ได้รับ' : 'ได้รับ';
                  $statusClass = $isNotReceivedRow
                    ? 'bg-secondary-subtle text-secondary border'
                    : 'bg-success-subtle text-success border';

                  $wMap = [
                    'a7_1' => 'เด็กแรกเกิด',
                    'a7_2' => 'เบี้ยผู้สูงอายุ/คนชรา',
                    'a7_3' => 'เบี้ยคนพิการ',
                    'a7_4' => 'ประกันสังคม (ม.33)',
                    'a7_5' => 'ประกันตนเอง (ม.40)',
                    'a7_6' => 'บัตรสวัสดิการแห่งรัฐ',
                  ];

                  $isYes = function($v){
                    $v = trim((string)$v);
                    return $v !== '' && $v !== '0';
                  };

                  $receivedList = [];

                  if (!$isNotReceivedRow) {
                    $selectedCols = array_values(array_intersect($welfare_type, array_keys($wMap)));
                    $showCols = !empty($selectedCols) ? $selectedCols : array_keys($wMap);

                    foreach ($showCols as $col) {
                      if (isset($r->$col) && $isYes($r->$col)) {
                        $receivedList[] = $wMap[$col];
                      }
                    }

                    if (count($receivedList) === 0) {
                      $receivedList = ['ไม่ระบุ'];
                    }
                  }

                  $sexLabel = match((string)($r->a4 ?? '')) {
                    '1' => 'ชาย',
                    '2' => 'หญิง',
                    default => '-',
                  };
                @endphp

                <tr
                  data-order="{{ $r->a1 ?? '' }}"
                  data-house="{{ $r->HC ?? '' }}"
                  data-year="{{ $r->survey_year ?? '' }}"
                  data-house_number="{{ $r->house_number ?? '' }}"
                  data-village_no="{{ $r->village_no ?? '' }}"
                  data-village_name="{{ $r->village_name ?? '' }}"
                  data-postcode="{{ $r->postcode ?? '' }}"
                  data-subdistrict="{{ $r->tambon_name_thai ?? '' }}"
                  data-district="{{ $r->district_name_thai ?? '' }}"
                  data-lat="{{ $r->latx ?? '' }}"
                  data-lng="{{ $r->lngy ?? '' }}"
                  data-title=""
                  data-fname="{{ $r->a2_2 ?? '' }}"
                  data-lname="{{ $r->a2_3 ?? '' }}"
                  data-agey="{{ $r->a3_1 ?? '' }}"
                  data-sex="{{ match((string)($r->a4 ?? '')) {
                    '1' => 'ชาย',
                    '2' => 'หญิง',
                    default => '',
                  } }}"
                  data-cid="{{ $r->popid ?? '' }}"
                  data-phone="{{ $r->TEL ?? '' }}"
                  data-health=""
                  data-welfare='@json(array_values(array_unique($receivedList ?? [])))'
                >
                  <td class="ps-3 fw-bold text-success">{{ $r->survey_year ?? '-' }}</td>

                  <td>
                    <div class="fw-bold">{{ $r->HC ?? '-' }}</div>
                    <div class="text-muted small">ลำดับในครัวเรือน {{ $r->a1 ?? '-' }}</div>
                  </td>

                  <td class="person-cell">
                    <div class="person-name">
                      {{ $r->a2_2 ?? '-' }} {{ $r->a2_3 ?? '' }}
                    </div>

                    <div class="person-id">
                      <i class="bi bi-credit-card-2-front me-1"></i>
                      {{ $r->popid ?? '-' }}
                    </div>

                    <div class="person-meta">
                      <span>
                        <i class="bi bi-calendar3 me-1"></i>
                        อายุ {{ $r->a3_1 ?? '-' }} ปี
                      </span>

                      <span>
                        <i class="bi bi-person me-1"></i>
                        {{ $sexLabel }}
                      </span>
                    </div>
                  </td>

                  <td class="welfare-info-cell">
                    <div class="welfare-status-line">
                      <span class="status-pill {{ $statusClass }}">
                        {{ $statusLabel }}
                      </span>
                    </div>

                    <div class="welfare-type-list">
                      @if($isNotReceivedRow)
                        <span class="type-pill muted">-</span>
                      @else
                        @foreach(array_unique($receivedList) as $item)
                          <span class="type-pill">{{ $item }}</span>
                        @endforeach
                      @endif
                    </div>
                  </td>

                  <td class="text-center">
                    <button type="button"
                            class="detail-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#detailModal"
                            onclick="openDetail(this.closest('tr'))">
                      <i class="bi bi-eye me-1"></i>
                      รายละเอียด
                    </button>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center ga-empty py-4 text-muted">ไม่พบข้อมูล</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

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

<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
    <div class="modal-content rounded-4 shadow">

      <div class="modal-header text-white"
           style="background:linear-gradient(135deg,#0B7F6F,#0B5B6B)">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-person-vcard fs-5"></i>
          <div>
            <div class="fw-semibold small">ข้อมูลเพิ่มเติม</div>
            <div class="opacity-75" style="font-size:12px;">
              รายละเอียดบุคคล • ที่อยู่ • พิกัด
            </div>
          </div>
        </div>
        <button type="button"
        class="btn-close btn-close-white"
        data-bs-dismiss="modal"
        aria-label="Close">
</button>
      </div>

      <div class="modal-body bg-light">
        <div class="row g-3">

          <div class="col-lg-6">
            <div class="card h-100 border-0 shadow-sm rounded-4">
              <div class="card-header bg-white border-0 pb-0">
                <div class="fw-semibold text-success small">
                  <i class="bi bi-geo-alt-fill"></i> ข้อมูลบ้าน/พื้นที่
                </div>
              </div>

              <div class="card-body pt-2">
                <div class="row g-2 small">
                  <div class="col-6">
                    <div class="border rounded-3 p-2 bg-white h-100">
                      <div class="text-secondary small">รหัสบ้าน</div>
                      <div class="fw-semibold" id="m_house"></div>
                    </div>
                  </div>

                  <div class="col-6">
                    <div class="border rounded-3 p-2 bg-white h-100">
                      <div class="text-secondary small">ปีที่สำรวจ</div>
                      <div class="fw-semibold" id="m_year"></div>
                    </div>
                  </div>

                  <div class="col-12">
                    <div class="border rounded-3 p-2 bg-white">
                      <div class="text-secondary small">ที่อยู่</div>
                      <div class="fw-semibold lh-base">
                        บ้านเลขที่ <span id="m_house_number"></span>
                        หมู่ที่ <span id="m_village_no"></span>
                        บ้าน<span id="m_village_name"></span><br>
                        ตำบล<span id="m_subdistrict"></span>
                        อำเภอ<span id="m_district"></span>
                        จังหวัดพัทลุง
                        <span id="m_postcode"></span>
                      </div>
                    </div>
                  </div>

                  <div class="col-6">
                    <div class="border rounded-3 p-2 bg-white h-100">
                      <div class="text-secondary small">ละติจูด</div>
                      <div class="fw-semibold font-monospace" id="m_lat"></div>
                    </div>
                  </div>

                  <div class="col-6">
                    <div class="border rounded-3 p-2 bg-white h-100">
                      <div class="text-secondary small">ลองจิจูด</div>
                      <div class="fw-semibold font-monospace" id="m_lng"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="card h-100 border-0 shadow-sm rounded-4">
              <div class="card-header bg-white border-0 pb-0">
                <div class="fw-semibold text-success small">
                  <i class="bi bi-person-fill"></i> ข้อมูลบุคคล
                </div>
              </div>

              <div class="card-body pt-2">
                <div class="row g-2 small">
                  <div class="col-12">
                    <div class="row g-2">
                      <div class="col-4 col-md-3">
                        <div class="border rounded-3 p-2 bg-white h-100">
                          <div class="text-secondary small">ลำดับที่</div>
                          <div class="fw-semibold" id="m_order"></div>
                        </div>
                      </div>

                      <div class="col-8 col-md-9">
                        <div class="border rounded-3 p-2 bg-white h-100">
                          <div class="text-secondary small">ชื่อ - สกุล</div>
                          <div class="fw-bold fs-6">
                            <span id="m_fname"></span>
                            <span id="m_lname_wrap" class="ms-1">
                              <span id="m_lname"></span>
                            </span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-12">
                    <div class="row g-2">
                      <div class="col-6 col-md-4">
                        <div class="border rounded-3 p-2 bg-white h-100">
                          <div class="text-secondary small">อายุ</div>
                          <div class="fw-semibold">
                            <span id="m_agey"></span> <span id="m_age_suffix">ปี</span>
                          </div>
                        </div>
                      </div>

                      <div class="col-6 col-md-4">
                        <div class="border rounded-3 p-2 bg-white h-100">
                          <div class="text-secondary small">เพศ</div>
                          <div class="fw-semibold" id="m_sex"></div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-12">
                    <div class="border rounded-3 p-2 bg-white">
                      <div class="text-secondary small">บัตรประชาชน</div>
                      <div class="fw-semibold font-monospace" id="m_cid"></div>
                    </div>
                  </div>

                  <div class="col-12">
                    <div class="border rounded-3 p-2 bg-white d-flex align-items-center justify-content-between gap-2">
                      <div>
                        <div class="text-secondary small">เบอร์ติดต่อ</div>
                        <div class="fw-semibold font-monospace" id="m_phone"></div>
                      </div>
                    </div>
                  </div>

                  <div class="col-12">
                    <div class="border rounded-3 p-2 bg-success-subtle">
                      <div class="text-secondary small">สวัสดิการ</div>
                      <div class="fw-semibold" id="m_welfare"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
              <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <div class="fw-semibold text-success small">
                  <i class="bi bi-map"></i> แผนที่
                </div>
                <a id="m_map_link"
                   target="_blank"
                   class="btn btn-sm btn-outline-success rounded-pill d-none">
                  เปิด Google Maps
                </a>
              </div>

              <div id="m_map_wrap" style="display:none;">
                <iframe id="m_map_iframe"
                        class="w-100"
                        style="height:300px;border:0"
                        loading="lazy"></iframe>
              </div>

              <div id="m_map_empty" class="text-center text-secondary small py-3">
                ไม่มีพิกัดแผนที่
              </div>
            </div>
          </div>

        </div>
      </div>

      <div class="modal-footer bg-white border-0">
        <button type="button"
        class="btn btn-secondary"
        data-bs-dismiss="modal">
    ปิด
</button>
      </div>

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
  function initWelfareDropdown() {

  document.querySelectorAll('.welfare-filter-dropdown > [data-bs-toggle="dropdown"]').forEach((el) => {

    if (el.dataset.ddInit === '1') return;
    el.dataset.ddInit = '1';

    new bootstrap.Dropdown(el, {
      autoClose: 'outside',
      boundary: 'viewport',
      popperConfig(defaultBsPopperConfig) {
        return {
          ...defaultBsPopperConfig,
          strategy: 'fixed',
          placement: 'bottom-start',
          modifiers: [
            ...(defaultBsPopperConfig.modifiers || []),
            {
              name: 'offset',
              options: { offset: [0, 8] }
            },
            {
              name: 'preventOverflow',
              options: {
                boundary: document.body,
                rootBoundary: 'viewport',
                padding: 12
              }
            },
            {
              name: 'flip',
              options: {
                boundary: document.body,
                rootBoundary: 'viewport',
                fallbackPlacements: ['top-start', 'bottom-start']
              }
            }
          ]
        };
      }
    });
  });
}

  function handleUnknownToggle(changed){
    const unknown = document.querySelector('input[name="welfare_type[]"][value="unknown"]');
    if(!unknown) return;

    const others = Array.from(document.querySelectorAll('input[name="welfare_type[]"]'))
      .filter(x => x.value !== 'unknown');

    if(changed === unknown && unknown.checked){
      others.forEach(x => x.checked = false);
      setMatch('any');
      ensureReceived();
      return;
    }

    if(changed !== unknown && changed.checked){
      unknown.checked = false;
    }
  }

  function toggleWelfareTypeSection(){
    const welfare = document.getElementById('welfareHidden')?.value || '';
    const sec = document.getElementById('welfareTypeSection');
    if(!sec) return;

    if (welfare === 'not_received') {
      sec.classList.add('d-none');
      clearWelfareTypes();
      setMatch('any');
    } else {
      sec.classList.remove('d-none');
    }
  }

  function setMatch(val){
    const m = document.getElementById('welfareMatchHidden');
    if(m) m.value = val;
  }

  function showLoading() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) overlay.style.display = 'flex';
  }

  function hideLoading() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) overlay.style.display = 'none';
  }

  function submitWithLoading(form, delay = 600) {
    if (!form) return;
    showLoading();
    setTimeout(() => form.submit(), delay);
  }

  function setWelfare(val, autoSubmit = false){
    const hidden = document.getElementById('welfareHidden');
    if(hidden) hidden.value = val;

    if(val !== 'received'){
      clearWelfareTypes();
      setMatch('any');
    }

    toggleWelfareTypeSection();

    if(autoSubmit){
      submitWithLoading(document.getElementById('filterForm'));
    }
  }

  function ensureReceived(){
    const hidden = document.getElementById('welfareHidden');
    if(hidden) hidden.value = 'received';

    const m = document.getElementById('welfareMatchHidden');
    if(m && !m.value) m.value = 'any';

    toggleWelfareTypeSection();
  }

  function clearWelfareTypes(){
    document.querySelectorAll('input[name="welfare_type[]"]').forEach(cb => cb.checked = false);
  }

  function syncWelfareStatusSelect(){
    const hidden = document.getElementById('welfareHidden');
    const select = document.querySelector('.welfare-status-select');
    if(hidden && select){
      select.value = hidden.value || '';
    }
  }

  function initTopWelfareDropdownFallback(){
    document.querySelectorAll('.welfare-type-top-btn').forEach(btn => {
      if(btn.dataset.fixedClick === '1') return;
      btn.dataset.fixedClick = '1';

      btn.addEventListener('click', function(e){
        e.preventDefault();
        e.stopPropagation();

        const instance = bootstrap.Dropdown.getOrCreateInstance(btn, {
          autoClose: 'outside',
          boundary: 'viewport'
        });

        instance.toggle();
      });
    });

    document.querySelectorAll('.welfare-filter-dropdown .dropdown-menu').forEach(menu => {
      menu.addEventListener('click', function(e){
        e.stopPropagation();
      });
    });
  }

  function openDetail(tr){
    if(!tr) return;
    const get = (k) => (tr.dataset[k] ?? '').toString().trim();
    const safe = (v, dash = '-') => (v && v.trim() !== '' ? v : dash);

    document.getElementById('m_house').textContent = safe(get('house'));
    document.getElementById('m_year').textContent  = safe(get('year'));
    document.getElementById('m_house_number').textContent = safe(get('house_number'));
    document.getElementById('m_village_no').textContent   = safe(get('village_no'));
    document.getElementById('m_village_name').textContent = safe(get('village_name'), '');
    document.getElementById('m_subdistrict').textContent  = safe(get('subdistrict'));
    document.getElementById('m_district').textContent     = safe(get('district'));
    document.getElementById('m_postcode').textContent     = safe(get('postcode'), '');
    document.getElementById('m_lat').textContent = safe(get('lat'));
    document.getElementById('m_lng').textContent = safe(get('lng'));

    document.getElementById('m_order').textContent = safe(get('order'));
    document.getElementById('m_fname').textContent = safe(get('fname'));
    document.getElementById('m_agey').textContent  = safe(get('agey'));
    document.getElementById('m_sex').textContent   = safe(get('sex'));
    document.getElementById('m_cid').textContent   = safe(get('cid'));
    document.getElementById('m_phone').textContent = safe(get('phone'));

    const lname = get('lname');
    const lnameWrap = document.getElementById('m_lname_wrap');
    const lnameEl = document.getElementById('m_lname');

    if(lname){
      lnameEl.textContent = lname;
      lnameWrap.classList.remove('d-none');
    }else{
      lnameEl.textContent = '';
      lnameWrap.classList.add('d-none');
    }

    const welfareEl = document.getElementById('m_welfare');
    if (welfareEl) {
      let list = [];
      try { list = JSON.parse(get('welfare') || '[]'); } catch (e) { list = []; }

      if (!Array.isArray(list) || list.length === 0) {
        welfareEl.innerHTML = '<span class="badge rounded-pill bg-light text-dark border">ไม่ระบุ</span>';
      } else {
        welfareEl.innerHTML = list
          .map(x => `<span class="badge rounded-pill bg-light text-dark border me-1 mb-1">${String(x)}</span>`)
          .join('');
      }
    }

    // ใช้เฉพาะ latx/lngy ที่ Controller ส่งมา (ผ่าน data-lat / data-lng)
    const lat = Number(get('lat'));
    const lng = Number(get('lng'));
    const mapWrap = document.getElementById('m_map_wrap');
    const mapEmpty = document.getElementById('m_map_empty');
    const mapIframe = document.getElementById('m_map_iframe');
    const mapLink = document.getElementById('m_map_link');

    // แสดงแผนที่สำหรับพิกัดที่ถูกต้องตามช่วงละติจูด/ลองจิจูดทั่วโลก
    // ไม่จำกัดเฉพาะจังหวัดพัทลุง เพื่อเปิดตรวจสอบพิกัดต้นทางได้
    const isValidCoordinate = Number.isFinite(lat) && Number.isFinite(lng)
      && lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180
      && lat !== 0 && lng !== 0;

    if (isValidCoordinate) {
      const q = `${lat},${lng}`;
      if (mapIframe) mapIframe.src = `https://www.google.com/maps?q=${encodeURIComponent(q)}&z=16&output=embed`;
      if (mapWrap) mapWrap.style.display = '';
      if (mapEmpty) mapEmpty.style.display = 'none';
      if (mapLink) {
        mapLink.href = `https://www.google.com/maps?q=${encodeURIComponent(q)}&z=16`;
        mapLink.classList.remove('d-none');
      }
    } else {
      if (mapIframe) mapIframe.removeAttribute('src');
      if (mapWrap) mapWrap.style.display = 'none';
      if (mapEmpty) {
        mapEmpty.style.display = '';
        mapEmpty.textContent = Number.isFinite(lat) && Number.isFinite(lng) && lat !== 0 && lng !== 0
          ? 'พิกัดไม่ถูกต้อง กรุณาตรวจสอบ latx / lngy ใน survey_profile64'
          : 'ไม่มีพิกัดแผนที่';
      }
      if (mapLink) {
        mapLink.removeAttribute('href');
        mapLink.classList.add('d-none');
      }
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    const ageMin = document.getElementById('ageMin');
const ageMax = document.getElementById('ageMax');

const ageMinLabel = document.getElementById('ageMinLabel');
const ageMaxLabel = document.getElementById('ageMaxLabel');

function updateAgeLabels(){
  const minVal = parseInt(ageMin.value);
  const maxVal = parseInt(ageMax.value);

  ageMinLabel.textContent = minVal;
  ageMaxLabel.textContent = maxVal >= 100 ? '100+' : maxVal;
}

ageMin.addEventListener('input', updateAgeLabels);
ageMax.addEventListener('input', updateAgeLabels);

updateAgeLabels();
    initWelfareDropdown();
    initTopWelfareDropdownFallback();
    document.querySelectorAll('.welfare-filter-dropdown').forEach(dd => {
  dd.addEventListener('show.bs.dropdown', function () {
    document.body.classList.add('welfare-dd-open');
  });

  dd.addEventListener('hidden.bs.dropdown', function () {
    document.body.classList.remove('welfare-dd-open');
  });
});
    toggleWelfareTypeSection();

   const filterForm = document.getElementById('filterForm');

if (filterForm) {
  filterForm.addEventListener('submit', function(){
    showLoading();
  });
}

    document.querySelectorAll('#filterForm input[type="text"]').forEach(el => {
      el.addEventListener('keydown', function(e){
        if (e.key === 'Enter') {
          e.preventDefault();
          submitWithLoading(filterForm, 350);
        }
      });
    });

document.querySelectorAll('a[href]').forEach(link => {

  if (

    link.closest('.top-header') ||
    link.href.includes('/export') ||
    link.hasAttribute('target') ||
    link.dataset.bsToggle
  ) {
    return;
  }

  link.addEventListener('click', function(){
    showLoading();
  });
});
    window.addEventListener('pageshow', function(){
      hideLoading();
    });
    const welfareStatusLabels = @json($welfareChartLabels);
const welfareStatusData = @json($welfareChartData);

const welfareStatusColors = welfareStatusLabels.map(label => {
    return label.includes('ไม่ได้รับ') ? '#94a3b8' : '#22c55e';
});
new Chart(document.getElementById('welfareStatusChart'), {
    type: 'doughnut',
    data: {
        labels: welfareStatusLabels,
        datasets: [{
            data: welfareStatusData,
            backgroundColor: welfareStatusColors,
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '68%',
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

const welfareTypeLabels = @json($typeChartLabels);
const welfareTypeData = @json($typeChartData);

new Chart(document.getElementById('welfareTypeChart'), {
    type: 'bar',
    data: {
        labels: welfareTypeLabels,
        datasets: [
            {
                label: 'จำนวนรายการ',
                data: welfareTypeData,
                backgroundColor: '#0B7F6F',
                borderColor: '#0B5B6B',
                borderWidth: 1,
                borderRadius: 12,
                borderSkipped: false,
                barThickness: 28
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'bottom'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { precision: 0 }
            }
        }
    }
});
  });
  const ageMin = document.getElementById('ageMin');
const ageMax = document.getElementById('ageMax');

if(ageMin && ageMax){

  const minLabel = document.getElementById('ageMinLabel');
  const maxLabel = document.getElementById('ageMaxLabel');
function updateAgeLabels(){
  const minVal = parseInt(ageMin.value);
  const maxVal = parseInt(ageMax.value);

  ageMinLabel.textContent = minVal;
  ageMaxLabel.textContent = maxVal >= 100 ? '100+' : maxVal;
}
ageMin.addEventListener('input', updateAgeLabels);
ageMax.addEventListener('input', updateAgeLabels);

// ไม่ submit อัตโนมัติ รอให้กดปุ่มค้นหาเอง

updateAgeLabels();
  ageMin.addEventListener('input', function () {
  if (parseInt(ageMin.value) > parseInt(ageMax.value)) {
    ageMin.value = ageMax.value;
  }

  document.getElementById('ageMinInput').value = ageMin.value;
  updateAgeLabels();
});

ageMax.addEventListener('input', function () {
  if (parseInt(ageMax.value) < parseInt(ageMin.value)) {
    ageMax.value = ageMin.value;
  }

  document.getElementById('ageMaxInput').value = ageMax.value;
  updateAgeLabels();
});
  const minInput = document.getElementById('ageMinInput');
  const maxInput = document.getElementById('ageMaxInput');

  function updateAgeSlider(){

    let minVal = parseInt(ageMin.value);
    let maxVal = parseInt(ageMax.value);

    if(minVal > maxVal){
  minVal = maxVal;
  ageMin.value = minVal;
}

if(maxVal < minVal){
  maxVal = minVal;
  ageMax.value = maxVal;
}

    minLabel.textContent = minVal;
    maxLabel.textContent = maxVal;

    minInput.value = minVal;
    maxInput.value = maxVal;
  }

  ageMin.addEventListener('input', updateAgeSlider);
  ageMax.addEventListener('input', updateAgeSlider);

  ageMin.addEventListener('change', () => {
    submitWithLoading((document.getElementById('filterFormTop') || document.getElementById('filterForm')), 500);
  });

  ageMax.addEventListener('change', () => {
    submitWithLoading((document.getElementById('filterFormTop') || document.getElementById('filterForm')), 500);
  });

  updateAgeSlider();
}
</script>

<!-- Keep the Welfare table at the same row after closing the detail modal. -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('detailModal');
    const table = document.querySelector('.ga-table-panel .table-responsive');
    if (!modal || !table) return;

    let tableTop = 0;
    let tableLeft = 0;
    let pageX = 0;
    let pageY = 0;
    let openingButton = null;

    modal.addEventListener('show.bs.modal', function (event) {
        tableTop = table.scrollTop;
        tableLeft = table.scrollLeft;
        pageX = window.scrollX;
        pageY = window.scrollY;
        openingButton = event.relatedTarget || document.activeElement;
    });

    modal.addEventListener('hidden.bs.modal', function () {
        // Bootstrap restores focus to the opener, which can scroll the table.
        // Prevent that automatic scroll, then restore both scroll containers.
        if (openingButton && typeof openingButton.focus === 'function') {
            openingButton.focus({ preventScroll: true });
        }
        requestAnimationFrame(function () {
            table.scrollTop = tableTop;
            table.scrollLeft = tableLeft;
            window.scrollTo(pageX, pageY);
        });
    });
});
</script>

</body>
</html>
