{{-- resources/views/education/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>ข้อมูลด้านการศึกษา จังหวัดพัทลุง</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/nouislider@15.8.1/dist/nouislider.min.css">
<script src="https://cdn.jsdelivr.net/npm/nouislider@15.8.1/dist/nouislider.min.js"></script>
<style>
body{font-family:'Prompt',sans-serif;margin:0;color:#0f172a;}
.app-bg{min-height:100vh;background:radial-gradient(circle at 10% 5%,rgba(14,165,164,.20),transparent 28%),radial-gradient(circle at 95% 10%,rgba(45,116,218,.15),transparent 30%),linear-gradient(135deg,#dff5f7 0%,#ecf9f3 48%,#f6fbff 100%);}
.page-wrap{max-width:1500px;margin:30px auto;padding:0 18px 36px;}
.edu-page{background:rgba(255,255,255,.88);border:1px solid rgba(255,255,255,.75);border-radius:30px;padding:22px;box-shadow:0 18px 38px rgba(15,23,42,.09);backdrop-filter:blur(8px);}

.hero{position:relative;overflow:hidden;background:radial-gradient(circle at 85% 15%,rgba(255,255,255,.25),transparent 25%),linear-gradient(135deg,#0B7F6F 0%,#0B5B6B 55%,#064E45 100%);border-radius:28px;padding:26px;color:#fff;margin-bottom:20px;box-shadow:0 18px 38px rgba(11,127,111,.25);}
.hero::before{content:'';position:absolute;width:180px;height:180px;border-radius:50%;right:-60px;bottom:-70px;background:rgba(255,255,255,.12);}
.hero::after{content:'';position:absolute;width:90px;height:90px;border-radius:50%;right:90px;top:-30px;background:rgba(255,255,255,.10);}
.hero>*{position:relative;z-index:1;}
.hero-icon{width:64px;height:64px;border-radius:22px;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.18);border:1px solid rgba(255,255,255,.25);font-size:32px;}
.hero-title{font-size:26px;font-weight:800;margin:0;}
.hero-sub{font-size:13px;opacity:.92;margin-top:6px;}
.edu-chip{display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.28);color:#fff;padding:9px 14px;border-radius:999px;font-size:13px;font-weight:700;}

.filter-card,.kpi-card,.risk-card,.table-panel,.chart-card{background:linear-gradient(135deg,#fff,#f9fcff);border:1px solid #dcecf2;border-radius:24px;box-shadow:0 10px 24px rgba(15,23,42,.06);}
.filter-card{padding:18px;margin-bottom:18px;}
.filter-title{font-weight:800;color:#0B5B6B;display:flex;align-items:center;gap:8px;margin-bottom:14px;}
.form-label{font-size:12px;font-weight:700;color:#64748b;margin-bottom:6px;}
.edu-filter{border:1px solid #d8e8ef;border-radius:15px;min-height:45px;font-size:13px;}
.edu-filter:focus{border-color:#0ea5a4;box-shadow:0 0 0 .15rem rgba(14,165,164,.12)!important;}
.btn-clear{min-height:45px;border-radius:15px;font-size:13px;font-weight:700;border:1px solid #d8e8ef;background:#fff;}

.kpi-card{padding:18px;height:100%;min-height:125px;position:relative;overflow:hidden;background:linear-gradient(135deg,#ffffff 0%,#f6fffb 100%);border:1px solid #d7eee8;transition:.2s ease;}
.kpi-card:hover{transform:translateY(-4px);box-shadow:0 20px 40px rgba(11,127,111,.15);border-color:#9ddccd;}
.kpi-card::after{content:'';width:95px;height:95px;border-radius:50%;position:absolute;right:-28px;top:-28px;background:linear-gradient(135deg,rgba(11,127,111,.16),rgba(11,91,107,.08));}
.kpi-label{color:#64748b;font-size:12px;font-weight:700;display:flex;align-items:center;gap:7px;position:relative;z-index:1;}
.kpi-value{font-size:30px;font-weight:800;color:#0B5B6B;margin-top:8px;line-height:1;position:relative;z-index:1;}
.kpi-unit{font-size:12px;color:#94a3b8;margin-top:6px;position:relative;z-index:1;}

.chart-card{padding:18px;height:100%;background:linear-gradient(135deg,#ffffff,#f7fffb);border:1px solid #d7eee8;}
.chart-title{font-size:15px;font-weight:800;color:#0B5B6B;display:flex;align-items:center;gap:8px;margin-bottom:6px;}
.chart-sub{font-size:12px;color:#64748b;margin-bottom:14px;}
.chart-box{position:relative;height:280px;}

.risk-card{padding:16px;margin-bottom:18px;}
.risk-title{font-weight:800;color:#0B5B6B;font-size:15px;margin-bottom:12px;}
.risk-item{border-radius:18px;padding:14px;background:#fff;border:1px solid #e2e8f0;height:100%;}
.risk-item .num{font-size:22px;font-weight:800;}

.table-panel{overflow:hidden;}
.table-head{padding:16px 18px;border-bottom:1px solid #e5edf4;background:linear-gradient(135deg,#f8fcff,#f3fbf8);display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;}
.table-title{font-size:16px;font-weight:800;color:#0f172a;}
.table-responsive{padding:0 14px 12px;overflow-x:auto!important;}
.edu-table{
    min-width:1220px;
    font-size:13px;
    margin-bottom:0;
}
.edu-table thead th{background:#d9e7f5!important;border:1px solid #bfcddd!important;text-align:center;white-space:nowrap;vertical-align:middle;color:#1e293b;font-weight:800;padding:9px 7px!important;}
.edu-table tbody td{border:1px solid #d5dfeb;padding:.75rem!important;white-space:nowrap;vertical-align:middle;font-size:13px;}
.edu-table tbody tr:nth-child(even) td{background:#f8fbff;}
.edu-table tbody tr:hover td{background:#eef7fb;}
.detail-btn{background:linear-gradient(135deg,#0ea5a4,#2d74da);color:#fff;border:none;border-radius:14px;padding:.48rem .8rem;font-size:12px;font-weight:700;}
.detail-btn:hover{color:#fff;opacity:.94;}

.pagination{gap:6px;}
.page-link{border-radius:999px!important;padding:6px 12px;border:1px solid #d7e2ea;color:#0B7F6F;font-size:13px;}
.page-item.active .page-link{background:#0B7F6F;border-color:#0B7F6F;color:#fff;}

.loading-overlay{position:fixed;inset:0;background:rgba(15,23,42,.50);display:none;align-items:center;justify-content:center;z-index:99999;backdrop-filter:blur(3px);}
.loading-box{text-align:center;color:#fff;font-weight:800;}
.spinner-border{width:3rem;height:3rem;}
.modal-header{background:linear-gradient(135deg,#0B7F6F,#0B5B6B);color:#fff;}
.info-box{background:#fff;border:1px solid #e2e8f0;border-radius:18px;padding:14px;height:100%;}
.info-label{font-size:12px;color:#64748b;margin-bottom:4px;}
.info-value{font-weight:700;color:#0f172a;}

@media(max-width:768px){
    .page-wrap{margin:16px auto;padding:0 12px 24px;}
    .edu-page{padding:14px;border-radius:24px;}
    .hero-title{font-size:19px;}
    .hero{padding:18px;}
    .chart-box{height:240px;}
}
.chart-dashboard{margin:20px 0;}
.chart-grid-3{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:18px;
    margin-bottom:18px;
}
.chart-card.modern{
    position:relative;
    overflow:hidden;
    background:linear-gradient(135deg,#ffffff 0%,#f7fffd 100%);
    border:1px solid #d7eee8;
    border-radius:28px;
    padding:20px;
    box-shadow:0 14px 30px rgba(15,23,42,.07);
}
.chart-card.modern::before{
    content:'';
    position:absolute;
    width:150px;
    height:150px;
    border-radius:50%;
    right:-60px;
    top:-65px;
    background:linear-gradient(135deg,rgba(11,127,111,.13),rgba(45,116,218,.09));
}
.chart-header{
    position:relative;
    z-index:2;
    display:flex;
    justify-content:space-between;
    gap:12px;
    margin-bottom:14px;
}
.chart-title{
    font-size:16px;
    font-weight:800;
    color:#0B5B6B;
    display:flex;
    align-items:center;
    gap:8px;
}
.chart-sub{
    font-size:12px;
    color:#64748b;
    margin-top:5px;
}
.chart-badge{
    height:max-content;
    white-space:nowrap;
    font-size:12px;
    font-weight:800;
    color:#0B7F6F;
    background:#e8faf5;
    border:1px solid #bfe8df;
    padding:8px 12px;
    border-radius:999px;
}
.chart-badge.danger{
    color:#dc2626;
    background:#fff1f2;
    border-color:#fecdd3;
}
.chart-box{
    position:relative;
    z-index:2;
    width:100%;
}
.chart-box.md{height:310px;}
.chart-box.lg{height:520px;}
.district-card{padding-bottom:26px;}

@media(max-width:1200px){
    .chart-grid-3{grid-template-columns:1fr 1fr;}
}
@media(max-width:768px){
    .chart-grid-3{grid-template-columns:1fr;}
    .chart-box.md{height:280px;}
    .chart-box.lg{height:430px;}
    .chart-card.modern,
.kpi-card,
.table-panel,
.filter-card{
    transition:all .25s ease;
}

.chart-card.modern:hover{
    transform:translateY(-6px) scale(1.01);
    box-shadow:0 25px 50px rgba(11,127,111,.18);
    border-color:#9ddccd;
}

.kpi-card:hover{
    transform:translateY(-6px) scale(1.02);
    box-shadow:0 24px 44px rgba(11,127,111,.16);
}

.loading-box{
    background:rgba(255,255,255,.10);
    padding:30px 42px;
    border-radius:24px;
    border:1px solid rgba(255,255,255,.20);
    backdrop-filter:blur(12px);
    box-shadow:0 24px 60px rgba(0,0,0,.22);
}

.loading-overlay{
    background:rgba(15,23,42,.66);
}

.edu-table tbody tr{
    transition:.15s ease;
}

.edu-table tbody tr:hover td{
    background:#eefdf8!important;
}

.detail-btn{
    transition:all .2s ease;
    box-shadow:0 8px 18px rgba(45,116,218,.18);
}

.detail-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 14px 28px rgba(45,116,218,.25);
}

.chart-card.modern canvas{
    animation:chartFade .55s ease both;
}

@keyframes chartFade{
    from{opacity:0;transform:translateY(10px);}
    to{opacity:1;transform:translateY(0);}
}
}
.insight-panel{
    background:linear-gradient(135deg,#ffffff 0%,#ecfdf5 100%);
    border:1px solid #bfe8df;
    border-radius:26px;
    padding:18px 20px;
    box-shadow:0 14px 30px rgba(15,23,42,.07);
    margin-bottom:18px;
}

.insight-main{
    display:flex;
    align-items:flex-start;
    gap:14px;
}

.insight-icon{
    width:48px;
    height:48px;
    border-radius:18px;
    background:linear-gradient(135deg,#0B7F6F,#2DD4BF);
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:22px;
    box-shadow:0 12px 24px rgba(11,127,111,.22);
}

.insight-title{
    font-size:16px;
    font-weight:800;
    color:#0B5B6B;
    margin-bottom:4px;
}

.insight-text{
    font-size:13px;
    color:#334155;
    line-height:1.7;
}

.chart-grid-2{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:18px;
    margin-bottom:18px;
}

@media(max-width:992px){
    .chart-grid-2{
        grid-template-columns:1fr;
    }
}

/* ===== Balanced chart layout: เหลือกราฟหลัก 2 กราฟ ให้หน้าไม่แน่นเกินไป ===== */
.chart-dashboard{
    margin:18px 0 20px;
}

.chart-grid-balanced{
    display:grid;
    grid-template-columns:1.15fr .85fr;
    gap:18px;
    margin-bottom:18px;
}

.chart-box.balanced{
    height:330px;
}

.compact-insight{
    margin-bottom:18px;
}

.table-panel{
    margin-top:18px;
}

@media(max-width:992px){
    .chart-grid-balanced{
        grid-template-columns:1fr;
    }

    .chart-box.balanced{
        height:300px;
    }
}
.info-box{
    background:rgba(255,255,255,.78);
    border:1px solid #d7eee8;
    border-radius:24px;
    padding:18px;
    box-shadow:0 14px 30px rgba(15,23,42,.06);
}

.btn-success{
    background:linear-gradient(135deg,#16a34a,#22c55e);
    border:none;
    font-weight:700;
    transition:all .2s ease;
}
.btn-success:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 24px rgba(34,197,94,.30);
}
.loading-overlay{
    position:fixed;
    inset:0;
    background:rgba(15,23,42,.55);
    backdrop-filter:blur(3px);
    display:none;
    align-items:center;
    justify-content:center;
    z-index:99999;
}

.loading-modal{
    text-align:center;
    animation:fadeInUp .25s ease;
}

.loading-ring{
    width:108px;
    height:108px;
    border:7px solid rgba(255,255,255,.95);
    border-radius:50%;
    margin:0 auto 18px;
    position:relative;
    box-shadow:0 8px 30px rgba(0,0,0,.18);
    animation:ringPulse 1.4s ease-in-out infinite;
}

.loading-needle{
    position:absolute;
    width:10px;
    height:38px;
    background:#fff;
    border-radius:999px;
    left:50%;
    top:50%;
    transform-origin:center 85%;
    animation:needleSpin 1.2s ease-in-out infinite;
}

.loading-needle::after{
    content:'';
    position:absolute;
    bottom:-5px;
    left:50%;
    transform:translateX(-50%);
    width:14px;
    height:14px;
    background:#fff;
    border-radius:50%;
}

.loading-text{
    color:#fff;
    font-size:16px;
    font-weight:700;
}

@keyframes needleSpin{
    0%{
        transform:translate(-50%,-85%) rotate(-35deg);
    }

    50%{
        transform:translate(-50%,-85%) rotate(45deg);
    }

    100%{
        transform:translate(-50%,-85%) rotate(-35deg);
    }
}

@keyframes ringPulse{
    0%,100%{
        transform:scale(1);
    }

    50%{
        transform:scale(1.03);
    }
}

@keyframes fadeInUp{
    from{
        opacity:0;
        transform:translateY(8px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }
}


/* Modern mint filter */
.filter-card{background:#fff;border-radius:20px;padding:22px;border-color:#dce9e5;box-shadow:0 5px 20px #163c3010;}
.filter-title{font-size:16px;margin-bottom:20px;color:#174e45;}
.filter-title i{display:grid;place-items:center;width:34px;height:34px;background:#e7f6ef;border-radius:10px;color:#087e69;}
.filter-card .form-label{color:#405b55;font-weight:500;}
.filter-card .edu-filter{border-radius:10px;background-color:#f9fbfa;border-color:#dce7e3;min-height:42px;}
.age-filter-box{background:#f5faf8;border:1px solid #d8e9e2;border-radius:14px;padding:15px 20px;display:flex;flex-direction:column;gap:10px;}
.age-heading{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;}
.age-heading label{font-size:13px;font-weight:600;color:#174e45;}
#ageRangeValue{color:#087e69;font-weight:600;font-size:13px;background:#fff;border:1px solid #cce4da;border-radius:8px;padding:5px 12px;font-variant-numeric:tabular-nums;}
#ageSlider{height:6px;margin:10px 12px 3px;border:0;background:#dce8e3;box-shadow:none;}
#ageSlider .noUi-connect{background:linear-gradient(90deg,#0b7f6f,#34b99b);}
#ageSlider .noUi-handle{width:22px;height:22px;right:-11px;top:-8px;border-radius:50%;background:#fff;border:2px solid #0b7f6f;box-shadow:0 2px 6px #0b7f6f30;cursor:grab;}
#ageSlider .noUi-handle:focus-visible{outline:3px solid #8ed8c6;outline-offset:3px;}
#ageSlider .noUi-handle::before,#ageSlider .noUi-handle::after{display:none;}
.age-ticks{display:flex;justify-content:space-between;margin:0 12px;color:#647b73;font-size:11px;}
.age-help{font-size:11px;color:#647b73;}
.filter-actions{display:flex;gap:10px;align-items:center;justify-content:flex-end;height:100%;}
.filter-actions .btn{flex:1;min-height:44px;border-radius:10px;font-size:13px;font-weight:600;}
.filter-actions .btn-success{background:#0b7f6f;}
.filter-actions .btn-light{background:#fff;border:1px solid #dce7e3;color:#405b55;}
@media(max-width:768px){.filter-card{padding:15px;}.age-filter-box{padding:12px 14px;}}

/* PPM Education — unified dashboard */
.app-bg{background:#eef4f2;color:#243c38}
.page-wrap{max-width:1600px;margin:24px auto;padding:0 24px 40px}
.edu-page{background:transparent;border:0;box-shadow:none;backdrop-filter:none;padding:0}
.hero{background:linear-gradient(115deg,#103e38,#096c5d 75%,#168b75);border-radius:20px;padding:30px;box-shadow:0 8px 24px #103e3820;margin-bottom:24px}
.hero-icon{border-radius:16px;width:60px;height:60px;font-size:28px}.hero-title{font-weight:600;letter-spacing:-.4px}.hero-sub{color:#d5eee6;font-weight:300}
.filter-card,.kpi-card,.chart-card.modern,.insight-panel,.table-panel{background:#fff;border:1px solid #dce7e3;border-radius:18px;box-shadow:0 3px 12px #153e3508}
.filter-card{padding:22px;margin-bottom:24px}.filter-card .form-label{font-weight:500;color:#425e56}.filter-card .edu-filter{background-color:#fff;min-height:44px;border-radius:9px}.filter-card .edu-filter:focus{border-color:#148b75;box-shadow:0 0 0 3px #148b7518!important}
.age-filter-box{background:#f2f8f5;border-radius:12px;padding:16px 20px}.filter-actions{align-items:flex-end}.filter-actions .btn{min-height:46px}.btn-success{background:#08765f;border:1px solid #08765f}.btn-success:hover{background:#065c4b;border-color:#065c4b;transform:none;box-shadow:none}
.kpi-card{padding:16px;min-height:140px;display:flex;flex-direction:column;justify-content:center;overflow:hidden}.kpi-card::after{display:none}.kpi-label{font-weight:500;font-size:12px;display:flex;align-items:center;gap:8px;flex-wrap:wrap}.kpi-label i{display:grid;place-items:center;width:34px;height:34px;border-radius:10px;background:#e9f5ef;font-size:17px}.kpi-label i.text-danger{background:#fff0ef}.kpi-label i.text-warning{background:#fff6e2}.kpi-value{font-size:clamp(22px,2.2vw,32px);font-weight:600;color:#124d42;font-variant-numeric:tabular-nums;margin-top:14px}.kpi-unit{color:#687e76}.kpi-card:hover,.chart-card.modern:hover{transform:none;box-shadow:0 6px 20px #153e3510;border-color:#b8d9cd}
.insight-panel{border-left:4px solid #148b75;padding:18px 20px}.insight-icon{background:#e5f4ed;color:#08765f;box-shadow:none;border-radius:12px;flex-shrink:0}.insight-title,.chart-title{color:#164e43;font-weight:600}.insight-text{color:#405b55}.chart-card.modern{padding:22px}.chart-card.modern::before{display:none}.chart-badge{border-radius:8px;font-weight:500}.chart-grid-balanced{gap:20px}.chart-box.balanced{height:320px}
.table-head{background:#fff;padding:20px;border-color:#e1ebe6}.table-title{color:#164e43;font-weight:600}.table-responsive{padding:0 16px 12px}.edu-table{min-width:1100px;font-size:12px}.edu-table thead th{background:#eaf4ef!important;color:#24584b;border:0!important;border-bottom:1px solid #d4e5dd!important;padding:12px 10px!important;font-weight:600}.edu-table tbody td{border:0;border-bottom:1px solid #e6eeea;padding:12px 10px!important;font-size:12px}.edu-table tbody tr:nth-child(even) td{background:#f8fbf9}.edu-table tbody tr:hover td{background:#edf8f2!important}.detail-btn{background:#e8f4ef;color:#08765f;border:1px solid #cde5da;border-radius:8px;box-shadow:none;font-weight:500}.detail-btn:hover{background:#08765f;color:#fff;transform:none;box-shadow:none}.page-link{border-radius:8px!important}.modal-content{border-radius:20px!important}.modal-header{background:#105c4e!important}.modal-body{background:#f0f6f3!important}.info-box{background:#fff;border-radius:14px;box-shadow:none;padding:16px}.info-value{font-weight:500;overflow-wrap:anywhere}.info-label{color:#60766d}
@media(max-width:768px){.page-wrap{padding:0 12px 24px;margin:14px auto}.hero{padding:20px}.hero-title{font-size:19px}.hero-icon{width:44px;height:44px;font-size:22px;flex-shrink:0}.filter-card,.chart-card.modern{padding:15px}.kpi-card{padding:12px;min-height:130px}.chart-box.balanced{height:290px}.table-head{padding:15px}.filter-actions{align-items:center}.insight-panel{padding:14px}.chart-header{flex-wrap:wrap}}
@media(prefers-reduced-motion:reduce){.kpi-card,.chart-card.modern,.detail-btn{transition:none}.chart-card.modern canvas{animation:none}}


.chart-grid-balanced{grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}
.chart-box.balanced{height:350px}.chart-box.levels{height:400px}
.chart-note{font-size:12px;color:#64748b;margin-top:12px;line-height:1.6}
@media(max-width:992px){.chart-grid-balanced{grid-template-columns:1fr}}

/* Education profile — scoped modal */
#educationDetailModal .modal-dialog{max-width:1040px}
#educationDetailModal .ep-content{border:0;border-radius:18px!important;overflow:hidden;box-shadow:0 24px 80px #142f3450}
#educationDetailModal .ep-header{background:#124c42!important;padding:20px 26px;color:#fff;border:0;align-items:center}
.ep-eyebrow{font-size:10px;letter-spacing:1.7px;color:#b4e0d2;margin-bottom:5px}.ep-header h2{font-size:19px;font-weight:600;margin:0}
#educationDetailModal .ep-body{background:#f4f7f5!important;padding:24px;color:#243c38}
.ep-profile{display:flex;align-items:center;gap:16px;padding:20px;background:#fff;border:1px solid #dce8e2;border-radius:14px;margin-bottom:18px}.ep-avatar{width:62px;height:62px;flex-shrink:0;display:grid;place-items:center;background:#e4f3eb;color:#12745e;border-radius:16px;font-size:30px}.ep-identity{flex:1;min-width:0}.ep-identity>span,.ep-id,.ep-status>span,.ep-field>span,.ep-address>span,.ep-reason>span{font-size:12px;color:#64786f}.ep-identity h3{font-size:21px;font-weight:600;margin:4px 0;overflow-wrap:anywhere}.ep-id{overflow-wrap:anywhere}.ep-status{background:#edf5f1;border-radius:10px;padding:12px 16px;max-width:100%}.ep-status strong{display:block;font-size:14px;color:#17634f;margin-top:4px;overflow-wrap:anywhere}.ep-layout{display:grid;grid-template-columns:1fr 1.15fr;gap:18px}.ep-left,.ep-right{min-width:0}.ep-left{display:grid;gap:16px}.ep-section{background:#fff;border:1px solid #dce8e2;border-radius:14px;padding:20px}.ep-right .ep-section{height:100%}.ep-section h4{font-size:15px;font-weight:600;color:#17634f;margin:0 0 15px;display:flex;align-items:center;gap:9px}.ep-section h4 i{font-size:19px}.ep-fields{display:grid;grid-template-columns:1fr 1fr;gap:0 16px}.ep-field{display:flex;flex-direction:column;gap:5px;padding:10px 0;border-bottom:1px solid #edf1ef;min-width:0}.ep-field strong{font-size:14px;font-weight:500;overflow-wrap:anywhere}.ep-address{padding-top:12px}.ep-address div,.ep-reason div{font-size:13px;line-height:1.8;margin-top:5px;overflow-wrap:anywhere}.ep-education{display:grid;gap:4px}.ep-section h5{font-size:13px;font-weight:600;margin:22px 0 10px}.ep-skills{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:9px}.ep-skills>div{background:#f3f7f5;border-radius:10px;padding:14px 6px;display:flex;flex-direction:column;align-items:center;gap:6px;text-align:center}.ep-skills i{font-size:20px;color:#347a68}.ep-skills span{font-size:12px;color:#64786f}.ep-skills strong{font-size:14px;font-weight:600;overflow-wrap:anywhere}.ep-reason{margin-top:22px;background:#f5f7f6;border-left:3px solid #9cb8aa;padding:13px;border-radius:6px}.ep-footer{justify-content:space-between;background:#fff;border-color:#e1ebe6;padding:14px 24px}.ep-footer small{color:#64786f;font-size:11px}.ep-close{background:#17634f;color:#fff;border-radius:9px;padding:9px 18px;font-size:13px}.ep-close:hover{background:#104b3b;color:#fff}.ep-good{color:#08765f!important}.ep-bad{color:#b42318!important}.ep-warn{color:#946000!important}
@media(max-width:767px){#educationDetailModal .ep-body{padding:12px}#educationDetailModal .ep-header{padding:16px}.ep-layout{grid-template-columns:1fr;gap:12px}.ep-profile{flex-wrap:wrap;padding:14px;gap:12px}.ep-status{width:100%}.ep-identity h3{font-size:17px}.ep-avatar{width:44px;height:44px;font-size:22px}.ep-section{padding:15px}.ep-header h2{font-size:16px}}


/* Final visual refinement — compact education dashboard */
.app-bg{background:#f2f6f5;color:#243b36}
.page-wrap{max-width:1640px;padding:0 22px 36px}
.hero{background:linear-gradient(115deg,#103f38,#087c68);padding:25px 28px;border-radius:18px}
.hero-title{font-size:25px}.hero-sub{font-size:13px}.hero-icon{background:#ffffff19}
.kpi-card{min-height:124px;padding:15px 16px;border-radius:15px;border-top:3px solid #8acdbb}
.kpi-card:has(.text-danger){border-top-color:#e7a2a2}.kpi-card:has(.text-warning){border-top-color:#e5bd72}
.kpi-label{font-size:12px;gap:7px}.kpi-value{margin-top:10px}.kpi-unit{margin-top:4px}
.chart-grid-balanced{gap:16px}.chart-card.modern{padding:19px;min-width:0;border-radius:16px}.chart-header{margin-bottom:8px}.chart-title{font-size:15px}.chart-sub{margin-bottom:8px}.chart-box.balanced{height:285px}.chart-box.levels{height:340px}
.insight-panel{background:#fafffc;border-radius:14px}.chart-note{text-align:center}
.filter-card{padding:20px;border-radius:16px}.filter-card .row{--bs-gutter-y:14px;--bs-gutter-x:12px}.filter-card .edu-filter{min-height:40px;font-size:12px;background-color:#f8faf9}.filter-actions{align-items:center}.age-filter-box{padding:12px 18px}
.table-panel{border-radius:16px}.table-head{padding:18px 20px}.table-title{display:flex;align-items:center;gap:10px;font-size:17px}.table-title i{background:#e6f4ee;color:#08765f;padding:9px;border-radius:9px}.table-head .edu-chip{font-weight:500;font-size:12px;padding:7px 12px}.table-head .btn{font-size:12px;border-radius:9px!important;box-shadow:none!important}
.table-responsive{padding:0 12px 10px}.edu-table{min-width:1000px;table-layout:auto;border-collapse:separate;border-spacing:0;font-size:12px}.edu-table thead th{background:#e6f0f6!important;color:#294b60!important;padding:13px 9px!important;border-bottom:1px solid #cddde7!important;font-weight:600;font-size:12px}.edu-table thead th:first-child{border-radius:9px 0 0 0}.edu-table thead th:last-child{border-radius:0 9px 0 0}.edu-table tbody td{padding:11px 9px!important;line-height:1.55;border-bottom:1px solid #e4ece9!important;white-space:normal;color:#263d37}.edu-table tbody tr:nth-child(even) td{background:#f7faf9}.edu-table tbody tr:hover td{background:#edf7f2!important}.edu-table td:nth-child(1),.edu-table td:nth-child(5),.edu-table td:nth-child(6),.edu-table td:nth-child(7),.edu-table td:nth-child(8){text-align:center;white-space:nowrap}.edu-table td:nth-child(2){min-width:130px}.edu-table td:nth-child(3){min-width:175px}.edu-table td:nth-child(4){min-width:220px;max-width:340px}.edu-table .fw-bold,.edu-table .fw-semibold{font-weight:500!important}.edu-table .small{font-size:11px;color:#657a73!important;margin-top:3px}.edu-table .badge{font-weight:500;padding:6px 9px;font-size:11px}.detail-btn{white-space:nowrap;padding:7px 10px;font-size:11px}.edu-table td:last-child,.edu-table th:last-child{position:sticky;right:0;z-index:1;box-shadow:-5px 0 8px #163c3008}.edu-table td:last-child{background:#fff}.table-responsive::-webkit-scrollbar{height:8px}.table-responsive::-webkit-scrollbar-thumb{background:#b5cec5;border-radius:8px}
@media(max-width:768px){.page-wrap{padding:0 10px 24px}.hero{padding:18px}.hero-title{font-size:18px}.kpi-card{min-height:110px;padding:12px}.chart-card.modern,.filter-card{padding:14px}.chart-box.levels{height:350px}.table-head{padding:14px}.table-responsive{padding:0 8px 8px}.edu-table td:last-child,.edu-table th:last-child{position:static;box-shadow:none}}

/* Compact charts */
.chart-grid-balanced{gap:12px;margin-bottom:12px;align-items:stretch}
.chart-card.modern{padding:14px 16px;height:100%;min-width:0}
.chart-header{margin-bottom:4px}.chart-sub{margin-bottom:5px}
.chart-box.balanced{height:190px}.chart-box.levels{height:260px}
.chart-note{margin-top:5px;font-size:11px}
@media(min-width:1200px){.chart-grid-balanced{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:768px){.chart-box.balanced{height:190px}.chart-box.levels{height:260px}}

/* Compact age range: align with the other filter controls */
.filter-card .age-filter-box{max-width:240px;width:100%;background:transparent;border:0;border-radius:0;padding:0;gap:4px;min-width:0}
.filter-card .age-heading{min-height:19px;flex-wrap:nowrap;gap:6px}
.filter-card .age-heading label{font-size:12px;font-weight:500;color:#425e56}
.filter-card #ageRangeValue{font-size:11px;padding:1px 8px;border-radius:6px;background:#eaf5ef;white-space:nowrap}
.filter-card #ageSlider{height:5px;margin:12px 10px 5px}
.filter-card #ageSlider .noUi-handle{width:18px;height:18px;right:-9px;top:-7px}
.filter-card .age-ticks{font-size:10px;margin:0 9px;line-height:1.2}
.filter-card .compact-age-actions{align-items:flex-start;padding-top:25px;height:auto;max-width:360px}
.filter-card .compact-age-actions .btn{min-height:40px;font-size:12px}
@media(max-width:991px){.filter-card .compact-age-actions{padding-top:0}}


/* Compact individual education table */
.table-panel .table-responsive{padding:0 12px 12px;overflow-x:auto}
.table-panel .edu-table{width:100%;min-width:980px;table-layout:fixed;border-collapse:collapse;margin-bottom:0}
.table-panel .edu-table thead th,.table-panel .edu-table tbody td{padding:8px 10px!important;vertical-align:middle;border:1px solid #dce5e9!important;line-height:1.45;font-size:12px}
.table-panel .edu-table thead th{background:#dce9f4!important;color:#294b60!important;font-weight:600;border-radius:0!important}
.table-panel .edu-table th:nth-child(2),.table-panel .edu-table th:nth-child(3),.table-panel .edu-table th:nth-child(4){text-align:left}
.table-panel .edu-table td:nth-child(2),.table-panel .edu-table td:nth-child(3),.table-panel .edu-table td:nth-child(4){min-width:0;max-width:none;text-align:left;white-space:normal;overflow-wrap:anywhere}
.table-panel .edu-table tbody td{background:#fff}
.table-panel .edu-table tbody tr:nth-child(even) td{background:#f7f9fb}
.table-panel .edu-table tbody tr:hover td{background:#edf7f2!important}
.table-panel .edu-table .small{margin-top:2px;font-size:11px;line-height:1.4}
.table-panel .edu-table .badge{white-space:normal;line-height:1.35;font-size:11px;padding:5px 8px}
.table-panel .edu-table td:last-child,.table-panel .edu-table th:last-child{position:static;box-shadow:none}
.table-panel .edu-table .detail-btn{padding:6px 9px;font-size:11px;white-space:nowrap}
.table-panel .edu-table td[colspan]{text-align:center!important}

/* Full-width compact table: flexible text columns */
.table-panel .edu-table, table.edu-table{width:100%!important;min-width:975px!important;max-width:none;table-layout:fixed!important;margin:0!important}
.table-panel .edu-table thead th,.table-panel .edu-table tbody td, .edu-table thead th,.edu-table tbody td{padding:6px 7px!important;line-height:1.4!important}
.edu-table td:nth-child(2),.edu-table td:nth-child(3),.edu-table td:nth-child(4){min-width:0!important;max-width:none!important;overflow-wrap:anywhere}
.edu-table th:last-child,.edu-table td:last-child{position:static!important;box-shadow:none!important}
.edu-table .detail-btn{padding:5px 7px!important;white-space:nowrap}
.table-panel .edu-table th:nth-child(1),.table-panel .edu-table th:nth-child(n+5){text-align:center}

/* Balanced full-width columns */
.table-panel .edu-table, table.edu-table{width:100%!important;min-width:1050px!important;table-layout:fixed!important}
.table-panel .edu-table th,.table-panel .edu-table td{padding:7px 9px!important;vertical-align:middle}
.table-panel .edu-table th:nth-child(2),.table-panel .edu-table th:nth-child(3),.table-panel .edu-table th:nth-child(4){text-align:left}
.table-panel .edu-table td:nth-child(7) .badge{max-width:100%;white-space:normal}
.table-panel .edu-table .detail-btn{white-space:normal;max-width:100%}
.chart-box.levels:has(#educationLevelChart){height:320px;}

/* Compact education profile — modal only */
#educationDetailModal .modal-dialog{max-width:820px;width:calc(100% - 32px);margin-left:auto;margin-right:auto}
#educationDetailModal .ep-content{border-radius:16px!important}
#educationDetailModal .ep-header{padding:14px 20px}
#educationDetailModal .ep-header h2{font-size:17px}
#educationDetailModal .ep-body{padding:14px 18px}
#educationDetailModal .ep-profile{padding:12px 14px;gap:12px;margin-bottom:12px;border-radius:12px}
#educationDetailModal .ep-avatar{width:46px;height:46px;font-size:23px;border-radius:12px}
#educationDetailModal .ep-identity h3{font-size:17px;margin:2px 0}
#educationDetailModal .ep-status{padding:8px 12px}
#educationDetailModal .ep-status strong{font-size:12px;margin-top:2px}
#educationDetailModal .ep-layout{grid-template-columns:minmax(0,1fr) minmax(0,1.08fr);gap:12px}
#educationDetailModal .ep-left{gap:10px}
#educationDetailModal .ep-section{padding:12px 14px;border-radius:12px}
#educationDetailModal .ep-section h4{font-size:14px;margin:0 0 7px}
#educationDetailModal .ep-fields{gap:0 12px}
#educationDetailModal .ep-field{padding:6px 0;gap:2px}
#educationDetailModal .ep-field strong{font-size:13px}
#educationDetailModal .ep-address{padding-top:7px}
#educationDetailModal .ep-address div,#educationDetailModal .ep-reason div{line-height:1.5;margin-top:3px}
#educationDetailModal .ep-section h5{margin:12px 0 7px}
#educationDetailModal .ep-skills{gap:6px}
#educationDetailModal .ep-skills>div{padding:9px 4px;gap:3px}
#educationDetailModal .ep-skills i{font-size:17px}
#educationDetailModal .ep-skills strong{font-size:13px}
#educationDetailModal .ep-reason{margin-top:12px;padding:9px}
#educationDetailModal .ep-footer{padding:9px 18px}
#educationDetailModal .ep-close{padding:7px 14px}
@media(max-width:600px){#educationDetailModal .modal-dialog{width:calc(100% - 20px)}#educationDetailModal .ep-layout{grid-template-columns:1fr}#educationDetailModal .ep-body{padding:10px}#educationDetailModal .ep-profile{flex-wrap:wrap}#educationDetailModal .ep-status{width:100%}}


/* Dashboard refinements */
.hero{padding:19px 24px;margin-bottom:16px}.hero-icon{width:48px;height:48px}.filter-card{padding:16px}.filter-card .row{--bs-gutter-y:10px}.filter-card .filter-title{margin-bottom:12px}.chart-box.levels,.chart-box.levels:has(#educationLevelChart){height:260px}.status-layout{display:grid;grid-template-columns:1fr 1fr;align-items:center;gap:14px}.status-layout .chart-box{height:210px}.status-stat{display:flex;align-items:center;gap:8px;padding:8px 0;border-bottom:1px solid #e7efeb;font-size:12px}.status-stat b{margin-left:auto;white-space:nowrap}.status-dot{width:9px;height:9px;border-radius:50%;flex-shrink:0}.active-filters{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:14px;font-size:12px}.active-filters span{background:#e6f3ee;border-radius:6px;padding:5px 9px;color:#24584b}.table-panel nav>div.d-none>div:first-child{display:none}.table-panel nav>div.d-none{justify-content:center!important}.table-panel nav>div.d-flex.d-sm-none{justify-content:center!important;gap:8px}.insight-text strong{color:#08765f;font-size:15px}@media(max-width:600px){.status-layout{grid-template-columns:1fr}.status-layout .chart-box{height:180px}}

/* Education tracking guide */
.edu-guide-btn{background:#fff;border:1px solid #b8d9cd;color:#17634f;padding:8px 12px;font-weight:500}.edu-guide-btn:hover{background:#e8f4ef;color:#104b3b}
#educationGuideModal .modal-dialog{max-width:960px}#educationGuideModal .modal-content{border:0;overflow:hidden}#educationGuideModal .modal-header{padding:16px 22px}#educationGuideModal .modal-body{padding:20px;background:#f4f8f6!important}.eg-intro{font-size:13px;color:#52665f;margin-bottom:14px}.eg-rules{display:grid;gap:8px}.eg-rule{display:grid;grid-template-columns:185px 1fr;gap:12px;align-items:center;background:#fff;border:1px solid #e0e9e4;border-left:4px solid var(--eg);border-radius:10px;padding:11px 14px;font-size:13px}.eg-label{font-weight:600;color:var(--eg)}.eg-heading{font-size:15px;font-weight:600;color:#164e43;margin:20px 0 10px}.eg-table{font-size:12px;min-width:690px;margin:0}.eg-table th{background:#e6f0eb;color:#24584b;white-space:nowrap}.eg-table td,.eg-table th{padding:9px;vertical-align:middle}.eg-note{font-size:12px;line-height:1.8;color:#52665f;background:#eaf3ee;padding:12px 14px;border-radius:10px;margin-top:14px}.eg-result{font-weight:500;white-space:nowrap;color:var(--eg)}@media(max-width:600px){.eg-rule{grid-template-columns:1fr;gap:4px}#educationGuideModal .modal-body{padding:12px}}
</style>
</head>

<body class="app-bg">

@include('layouts.topbar')

@php
$educationLevels = [
    0 => 'ไม่ได้เรียน',
    1 => 'ต่ำกว่าประถม',
    2 => 'ประถมศึกษา',
    3 => 'ม.ต้น หรือเทียบเท่า',
    4 => 'ม.ปลาย หรือเทียบเท่า',
    5 => 'ปวช./ประกาศนียบัตร',
    6 => 'ปวส./อนุปริญญา',
    7 => 'ป.ตรี หรือเทียบเท่า',
    8 => 'สูงกว่าปริญญาตรี',
    9 => 'เรียนสายศาสนา',
    'unknown' => 'ไม่ระบุ',
    'other' => 'อื่น ๆ',
];

$studyLevels = [
    1 => 'ต่ำกว่าประถม',
    2 => 'ประถมศึกษา',
    3 => 'ม.ต้น หรือเทียบเท่า',
    4 => 'ม.ปลาย หรือเทียบเท่า',
    5 => 'ปวช./ประกาศนียบัตร',
    6 => 'ปวส./อนุปริญญา',
    7 => 'ป.ตรี หรือเทียบเท่า',
    8 => 'สูงกว่าปริญญาตรี',
    9 => 'เรียนสายศาสนา',
];

$educationStatuses = [
    1 => 'ไปเรียนสม่ำเสมอ',
    2 => 'หยุดเรียนเป็นระยะ ๆ',
    3 => 'ออกกลางคัน (Dropout)',
];

$sexMap = [
    1 => 'ชาย',
    2 => 'หญิง',
];

$yesNoMap = [
    0 => 'ไม่ได้',
    1 => 'ได้',
];
@endphp

<div class="page-wrap">
<div class="edu-page">

    <div class="hero">
        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
            <div class="d-flex align-items-center gap-3">
                <div class="hero-icon">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <div>
                    <h1 class="hero-title">ข้อมูลด้านการศึกษา จังหวัดพัทลุง</h1>
                    <div class="hero-sub">ค้นหาและติดตามข้อมูลการศึกษาของประชาชนในจังหวัดพัทลุง</div>
                </div>
            </div>

            <div class="edu-chip">
                <i class="bi bi-database-fill"></i>
                {{ number_format($total ?? 0) }} รายการ
            </div>
        </div>
    </div>

   
           
                    
    @php
        $trackingLabels = [-1=>'ข้อมูลไม่เพียงพอ',0=>'ไม่เข้าเกณฑ์ติดตาม',1=>'เฝ้าระวัง',2=>'ควรติดตาม',3=>'ควรติดตามเร่งด่วน'];
        $filterLabels = ['survey_year'=>'ปี','district'=>'อำเภอ','subdistrict'=>'ตำบล','household_code'=>'เลขครัวเรือน','fname'=>'ชื่อ','lname'=>'นามสกุล','cid'=>'เลขบัตร','person_search'=>'ค้นหาบุคคล','sex'=>'เพศ','speak_thai'=>'พูดไทย','read_thai'=>'อ่านไทย','write_thai'=>'เขียนไทย','education_level'=>'การศึกษาสูงสุด','education_status'=>'สถานภาพ','tracking_status'=>'สถานะติดตาม'];
        $filterMaps = ['sex'=>$sexMap,'speak_thai'=>$yesNoMap,'read_thai'=>$yesNoMap,'write_thai'=>$yesNoMap,'education_level'=>$educationLevels,'education_status'=>$educationStatuses,'tracking_status'=>$trackingLabels];
    @endphp
    <div class="active-filters"><strong>เงื่อนไขที่แสดง:</strong>
        @php $hasFilters = false; @endphp
        @foreach($filterLabels as $key=>$label)
            @if(request()->filled($key))
                @php $hasFilters = true; $value = (string)request($key); @endphp
                <span>{{ $label }}: {{ in_array($key,['cid','fname','lname','person_search','household_code']) ? 'ตามคำค้น' : ($filterMaps[$key][$value] ?? $value) }}</span>
            @endif
        @endforeach
        @if(request()->filled('age_min') && request()->filled('age_max') && ((int)request('age_min') !== 0 || (int)request('age_max') !== 150))
            @php $hasFilters = true; @endphp
            <span>อายุ {{ request('age_min') }}–{{ request('age_max') }} ปี</span>
        @endif
        @if(!$hasFilters)<span>ข้อมูลทั้งหมด</span>@endif
    </div>
    <div class="row g-3 mb-3">
        <div class="col-lg-2 col-md-4 col-6">
            <div class="kpi-card">
                <div class="kpi-label"><i class="bi bi-people-fill text-primary"></i>รายการสำรวจทั้งหมด</div>
                <div class="kpi-value">{{ number_format($total ?? 0) }}</div>
                <div class="kpi-unit">รายการ</div>
            </div>
        </div>

        <div class="col-lg-2 col-md-4 col-6">
            <div class="kpi-card">
                <div class="kpi-label"><i class="bi bi-chat-dots-fill text-success"></i>พูดไทยได้</div>
                <div class="kpi-value">{{ number_format($speakThai ?? 0) }}</div>
                <div class="kpi-unit">รายการ</div>
            </div>
        </div>

        <div class="col-lg-2 col-md-4 col-6">
            <div class="kpi-card">
                <div class="kpi-label"><i class="bi bi-book-fill text-success"></i>อ่านไทยได้</div>
                <div class="kpi-value">{{ number_format($readThai ?? 0) }}</div>
                <div class="kpi-unit">รายการ</div>
            </div>
        </div>

        <div class="col-lg-2 col-md-4 col-6">
            <div class="kpi-card">
                <div class="kpi-label"><i class="bi bi-book text-danger"></i>อ่านไทยไม่ได้</div>
                <div class="kpi-value text-danger">{{ number_format($cannotReadThai ?? 0) }}</div>
                <div class="kpi-unit">รายการ</div>
            </div>
        </div>

        <div class="col-lg-2 col-md-4 col-6">
            <div class="kpi-card">
                <div class="kpi-label"><i class="bi bi-pencil-square text-warning"></i>เขียนไทยไม่ได้</div>
                <div class="kpi-value text-warning">{{ number_format($cannotWriteThai ?? 0) }}</div>
                <div class="kpi-unit">รายการ</div>
            </div>
        </div>

        <div class="col-lg-2 col-md-4 col-6">
            <div class="kpi-card">
                <div class="kpi-label"><i class="bi bi-person-x-fill text-danger"></i>ออกกลางคัน</div>
                <div class="kpi-value text-danger">{{ number_format($dropout ?? 0) }}</div>
                <div class="kpi-unit">รายการ</div>
            </div>
        </div>
    </div>

{{-- CHART DASHBOARD --}}
<div class="chart-dashboard">

    <div class="insight-panel compact-insight">
        <div class="insight-main">
            <div class="insight-icon">
                <i class="bi bi-lightbulb-fill"></i>
            </div>
            <div>
                <div class="insight-title">Insight สรุปข้อมูลการศึกษา</div>
                <div class="insight-text">
                    @if(!empty($autoInsight['district']))
                    อำเภอที่พบรายการกลุ่มเสี่ยงมากที่สุดคือ
                    <strong>{{ $autoInsight['district'] ?? '-' }}</strong>
                    พบกลุ่มเสี่ยงรวม
                    <strong>{{ number_format($autoInsight['risk_total'] ?? 0) }}</strong>
                    รายการ ({{ $autoInsight['risk_rate'] ?? 0 }}% ของรายการในอำเภอ)
                    <span class="text-muted">
                        (เร่งด่วน {{ number_format($autoInsight['urgent'] ?? 0) }},
                        ควรติดตาม {{ number_format($autoInsight['follow_up'] ?? 0) }},
                        เฝ้าระวัง {{ number_format($autoInsight['watch'] ?? 0) }})
                    </span>
                    @else
                    ไม่พบรายการกลุ่มเสี่ยงที่ระบุอำเภอตามตัวกรอง
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="chart-grid-balanced">
        <div class="chart-card modern">
            <div class="chart-header">
                <div>
                    <div class="chart-title">
                        <i class="bi bi-graph-up-arrow"></i>
                        แนวโน้มกลุ่มเสี่ยงรายปี
                    </div>
                    <div class="chart-sub">ร้อยละของรายการสำรวจในแต่ละปี</div>
                </div>
                <div class="chart-badge">Trend</div>
            </div>
            <div class="chart-box balanced">
                <canvas id="trendYearChart"></canvas>
            </div>
        </div>

        <div class="chart-card modern">
            <div class="chart-header">
                <div>
                    <div class="chart-title">
                        <i class="bi bi-trophy-fill"></i>
                        {{ !empty($district) ? "กลุ่มเสี่ยงในอำเภอที่เลือก" : "Top 5 อำเภอที่ควรติดตาม" }}
                    </div>
                    <div class="chart-sub">เรียงตามจำนวนรายการที่เข้าเงื่อนไขอย่างน้อยหนึ่งข้อ</div>
                </div>
                <div class="chart-badge danger">Top Risk</div>
            </div>
            <div class="chart-box balanced">
                <canvas id="topRiskDistrictChart"></canvas>
            </div>
        </div>
        <div class="chart-card modern">
            <div class="chart-header"><div><div class="chart-title"><i class="bi bi-mortarboard"></i>ระดับการศึกษาสูงสุด</div><div class="chart-sub">จำนวนรายการแยกตามระดับการศึกษา</div></div></div>
            <div class="chart-box levels"><canvas id="educationLevelChart"></canvas></div>
        </div>
        <div class="chart-card modern">
            <div class="chart-header"><div><div class="chart-title"><i class="bi bi-pie-chart-fill"></i>สถานภาพการศึกษา</div><div class="chart-sub">เฉพาะรายการที่ระบุสถานภาพ 1–3</div></div></div>
            <div class="status-layout"><div class="chart-box levels"><canvas id="educationStatusChart"></canvas></div><div id="statusBreakdown"></div></div>
            <div class="chart-note" id="statusChartNote"></div>
        </div>
    </div>

</div>

    {{-- FILTER --}}
<form method="GET" action="{{ route('education.dashboard') }}" id="eduFilterForm">

    <div class="filter-card">

        <div class="filter-title">
            <i class="bi bi-sliders"></i>
            ตัวกรองข้อมูลการศึกษา
        </div>

        <div class="row g-3">

            <div class="col-lg-2 col-md-6">
                <label class="form-label">ปีข้อมูล</label>

                <select name="survey_year" class="form-select edu-filter">

                    <option value="">ทั้งหมด</option>

                    @php
                        $startYear   = 2564;
                        $currentYear = (int) date('Y') + 543;
                        $educationYears = collect(range($startYear, $currentYear))
                            ->sortDesc()
                            ->values();
                    @endphp

                    @foreach($educationYears as $y)

                        <option value="{{ $y }}"
                            @selected((string)request('survey_year') === (string)$y)>

                            {{ $y }}

                        </option>

                    @endforeach

                </select>
            </div>

            <div class="col-lg-2 col-md-6">

                <label class="form-label">อำเภอ</label>

                <select name="district" class="form-select edu-filter">

                    <option value="">ทั้งหมด</option>

                    @foreach($districtList as $d)

                        @php $d = trim((string)$d); @endphp

                        <option value="{{ $d }}"
                            @selected(trim((string)$district) === $d)>

                            {{ $d }}

                        </option>

                    @endforeach

                </select>
            </div>

            <div class="col-lg-2 col-md-6">

                <label class="form-label">ตำบล</label>

                <select name="subdistrict"
                        class="form-select edu-filter"
                        @if(empty($district)) disabled @endif>

                    <option value="">ทั้งหมด</option>

                    @foreach($subdistrictList as $sd)

                        @php $sd = trim((string)$sd); @endphp

                        <option value="{{ $sd }}"
                            @selected(trim((string)$subdistrict) === $sd)>

                            {{ $sd }}

                        </option>

                    @endforeach

                </select>
            </div>

            <div class="col-lg-2 col-md-6">

                <label class="form-label">เลขครัวเรือน</label>

                <input type="text"
                       name="household_code"
                       value="{{ request('household_code') }}"
                       class="form-control edu-filter"
                       placeholder="ค้นหาเลขครัวเรือน">

            </div>

            <div class="col-lg-2 col-md-6">

                <label class="form-label">ชื่อ</label>

                <input type="text"
                       name="fname"
                       value="{{ request('fname') }}"
                       class="form-control edu-filter"
                       placeholder="ค้นหาชื่อ">

            </div>

            <div class="col-lg-2 col-md-6">

                <label class="form-label">นามสกุล</label>

                <input type="text"
                       name="lname"
                       value="{{ request('lname') }}"
                       class="form-control edu-filter"
                       placeholder="ค้นหานามสกุล">

            </div>

            <div class="col-lg-2 col-md-6">

                <label class="form-label">เลขบัตรประชาชน</label>

                <input type="text"
                       name="cid"
                       value="{{ request('cid') }}"
                       class="form-control edu-filter"
                       placeholder="ค้นหาเลขบัตร">

            </div>

            <div class="col-lg-2 col-md-6">

                <label class="form-label">เพศ</label>

                <select name="sex" class="form-select edu-filter">

                    <option value="">ทั้งหมด</option>

                    <option value="1" @selected(request('sex')==='1')>
                        ชาย
                    </option>

                    <option value="2" @selected(request('sex')==='2')>
                        หญิง
                    </option>

                </select>
            </div>

            <div class="col-lg-2 col-md-6">

                <label class="form-label">พูดภาษาไทย</label>

                <select name="speak_thai" class="form-select edu-filter">

                    <option value="">ทั้งหมด</option>

                    <option value="1" @selected(request('speak_thai')==='1')>
                        ได้
                    </option>

                    <option value="0" @selected(request('speak_thai')==='0')>
                        ไม่ได้
                    </option>

                </select>
            </div>

            <div class="col-lg-2 col-md-6">

                <label class="form-label">อ่านภาษาไทย</label>

                <select name="read_thai" class="form-select edu-filter">

                    <option value="">ทั้งหมด</option>

                    <option value="1" @selected(request('read_thai')==='1')>
                        ได้
                    </option>

                    <option value="0" @selected(request('read_thai')==='0')>
                        ไม่ได้
                    </option>

                </select>
            </div>

            <div class="col-lg-2 col-md-6">

                <label class="form-label">เขียนภาษาไทย</label>

                <select name="write_thai" class="form-select edu-filter">

                    <option value="">ทั้งหมด</option>

                    <option value="1" @selected(request('write_thai')==='1')>
                        ได้
                    </option>

                    <option value="0" @selected(request('write_thai')==='0')>
                        ไม่ได้
                    </option>

                </select>
            </div>

            <div class="col-lg-2 col-md-6">

                <label class="form-label">การศึกษาสูงสุด</label>

                <select name="education_level" class="form-select edu-filter">

                    <option value="">ทั้งหมด</option>

                    @foreach($educationLevels as $key => $label)

                        <option value="{{ $key }}"
                            @selected((string)request('education_level') === (string)$key)>

                            {{ $label }}

                        </option>

                    @endforeach

                </select>
            </div>

            <div class="col-lg-2 col-md-6">

                <label class="form-label">สถานภาพ</label>

                <select name="education_status" class="form-select edu-filter">

                    <option value="">ทั้งหมด</option>

                    @foreach($educationStatuses as $key => $label)

                        <option value="{{ $key }}"
                            @selected((string)request('education_status') === (string)$key)>

                            {{ $label }}

                        </option>

                    @endforeach

                </select>
            </div>

            <div class="col-lg-2 col-md-6">
                <label class="form-label">สถานะติดตาม</label>
                <select name="tracking_status" class="form-select edu-filter">
                    <option value="">ทั้งหมด</option>
                    @foreach($trackingLabels as $key=>$label)
                        <option value="{{ $key }}" @selected((string)request('tracking_status') === (string)$key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 col-md-6">
                <div class="age-filter-box">
                    <div class="age-heading">
                        <label class="mb-0"><i class="bi bi-person-arms-up me-2"></i>ช่วงอายุ (ปี)</label>
                        <span id="ageRangeValue" aria-live="polite">ทั้งหมด</span>
                    </div>
                    <input type="hidden" name="age_min" id="ageMin" value="{{ request('age_min') ?? 0 }}">
                    <input type="hidden" name="age_max" id="ageMax" value="{{ request('age_max') ?? 150 }}">
                    <div id="ageSlider"></div>
                    <div class="age-ticks"><span>0</span><span>75</span><span>150 ปี</span></div>
                    
                    <div id="ageSliderError" class="small text-danger" hidden>ไม่สามารถโหลดแถบเลื่อนอายุได้</div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12">
                <div class="filter-actions compact-age-actions">
                    <button type="submit" class="btn btn-success"><i class="bi bi-search me-2"></i>ค้นหา</button>
                    <a href="{{ route('education.dashboard') }}" class="btn btn-light d-flex align-items-center justify-content-center"><i class="bi bi-arrow-clockwise me-2"></i>ล้างค่า</a>
                </div>
            </div>

        </div>

        <div class="small text-muted mt-3 pt-3 border-top">

            <i class="bi bi-lightning-charge-fill text-success me-1"></i>

            เลือกอำเภอแล้วระบบจะแสดงตำบลของอำเภอนั้นอัตโนมัติ

        </div>

    </div>

</form>

    <div class="table-panel">
        <div class="table-head">
            <div>
                <div class="table-title"><i class="bi bi-person-lines-fill"></i>รายการข้อมูลการศึกษารายบุคคล</div>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="edu-chip" style="background:#eefaf7;color:#0B5B6B;border-color:#bfe8df;">
                    พบข้อมูล <strong>{{ number_format($rows->total() ?? 0) }}</strong> รายการ
                </span>

                <button type="button" class="btn edu-guide-btn" data-bs-toggle="modal" data-bs-target="#educationGuideModal"><i class="bi bi-info-circle me-1"></i> เกณฑ์การประเมิน</button>
                <a href="{{ route('education.export', request()->query()) }}"
                   class="btn btn-success rounded-pill px-4 shadow-sm">
                    <i class="bi bi-file-earmark-excel-fill me-1"></i>
                    Export Excel
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table edu-table align-middle">
                <colgroup>
                    <col style="width:5%">
                    <col style="width:14%">
                    <col style="width:18%">
                    <col style="width:26%">
                    <col style="width:6%">
                    <col style="width:6%">
                    <col style="width:14%">
                    <col style="width:11%">
                </colgroup>
                <thead>
<tr>
    <th>ปี</th>
    <th>เลขครัวเรือน</th>
    <th>ชื่อ - นามสกุล / เลขบัตร</th>
    <th>ที่อยู่</th>
    <th>อายุ</th>
    <th>เพศ</th>
    <th>สถานะติดตาม</th>
    <th>รายละเอียด</th>
</tr>
</thead>
                  
                <tbody>
                @forelse($rows as $r)
                    @php
                        $sexLabel = $sexMap[(int)($r->a4 ?? 0)] ?? '-';
                        $speakLabel = $yesNoMap[(int)($r->a9_1 ?? -1)] ?? '-';
                        $readLabel = $yesNoMap[(int)($r->a9_2 ?? -1)] ?? '-';
                        $writeLabel = $yesNoMap[(int)($r->a10 ?? -1)] ?? '-';
                        $eduCode = trim((string)($r->a11 ?? ''));
                        $eduLabel = $eduCode === '' ? 'ไม่ระบุ' : (preg_match('/^[0-9]$/D', $eduCode) ? $educationLevels[$eduCode] : 'อื่น ๆ');
                        $studyLabel = $studyLevels[(int)($r->a12 ?? -1)] ?? '-';
                        $statusLabel = $educationStatuses[(int)($r->a13 ?? -1)] ?? '-';
                    @endphp

                    <tr>
    <td class="fw-semibold">{{ $r->survey_year ?? '-' }}</td>

    <td>
        <div class="fw-bold">{{ $r->HC ?? '-' }}</div>
        <div class="text-muted small">ลำดับในครัวเรือน {{ $r->a1 ?? '-' }}</div>
    </td>

    <td>
        <div class="fw-bold">{{ $r->a2_2 ?? '-' }} {{ $r->a2_3 ?? '' }}</div>
        <div class="text-muted small">{{ $r->popid ?? '-' }}</div>
    </td>

    <td>
        <div class="fw-semibold">
            บ้านเลขที่ {{ $r->MBNO ?? '-' }}
            หมู่ที่ {{ $r->MB ?? '-' }}
            {{ $r->MM ?? '-' }}
        </div>
        <div class="text-muted small">
            ตำบล{{ $r->tambon_name_thai ?? '-' }}
            อำเภอ{{ $r->district_name_thai ?? '-' }}
            จังหวัดพัทลุง
            {{ $r->POSTCODE ?? '-' }}
        </div>
    </td>

    <td>{{ $r->a3_1 ?? '-' }}</td>
    <td>{{ $sexLabel }}</td>

    <td>
        @php
            $tracking = [3 => ['ควรติดตามเร่งด่วน','danger'], 2 => ['ควรติดตาม','warning'], 1 => ['เฝ้าระวัง','info'], 0 => ['ไม่เข้าเกณฑ์ติดตาม','success'], -1 => ['ข้อมูลไม่เพียงพอ','secondary']][(int)($r->tracking_status ?? -1)];
        @endphp
        <span class="badge rounded-pill bg-{{ $tracking[1] }}-subtle text-{{ $tracking[1] }} border">{{ $tracking[0] }}</span>
    </td>

    <td>
        <button type="button"
                class="detail-btn"
                data-bs-toggle="modal"
                data-bs-target="#educationDetailModal"
                data-a1="{{ $r->a1 ?? '-' }}"
                data-year="{{ $r->survey_year ?? '-' }}"
                data-hc="{{ $r->HC ?? '-' }}"
                data-name="{{ trim(($r->a2_2 ?? '').' '.($r->a2_3 ?? '')) }}"
                data-popid="{{ $r->popid ?? '-' }}"
                data-district="{{ $r->district_name_thai ?? '-' }}"
                data-subdistrict="{{ $r->tambon_name_thai ?? '-' }}"
                data-house="{{ $r->MBNO ?? '-' }}"
                data-village-no="{{ $r->MB ?? '-' }}"
                data-village-name="{{ $r->MM ?? '-' }}"
                data-postcode="{{ $r->POSTCODE ?? '-' }}"
                data-age="{{ $r->a3_1 ?? '-' }}"
                data-sex="{{ $sexLabel }}"
                data-speak="{{ $speakLabel }}"
                data-read="{{ $readLabel }}"
                data-write="{{ $writeLabel }}"
                data-edu="{{ $eduLabel }}"
                data-study="{{ $studyLabel }}"
                data-status="{{ $statusLabel }}"
                data-reason="{{ $r->a13_1 ?? '-' }}">
            <i class="bi bi-eye me-1"></i> ดูรายละเอียด
        </button>
    </td>
</tr>
                      
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">ไม่พบข้อมูล</td>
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

<div class="modal fade" id="educationGuideModal" tabindex="-1" aria-labelledby="educationGuideTitle" aria-hidden="true"><div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"><div class="modal-content"><div class="modal-header"><div><div class="ep-eyebrow">PPM / EDUCATION GUIDE</div><h2 class="fs-5 mb-0" id="educationGuideTitle"><i class="bi bi-clipboard-check me-2"></i>เกณฑ์การประเมินสถานะติดตามด้านการศึกษา</h2></div><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="ปิด"></button></div><div class="modal-body"><p class="eg-intro">ระบบใช้ข้อมูลอายุ ทักษะการอ่านและเขียนภาษาไทย และสถานภาพการเรียน เพื่อคัดกรองรายการที่ควรติดตาม โดยพิจารณาตามลำดับด้านล่าง</p><div class="eg-rules"><div class="eg-rule" style="--eg:#b42318"><div class="eg-label">1. ควรติดตามเร่งด่วน</div><div>ออกจากการศึกษากลางคัน ไม่จำกัดอายุ</div></div><div class="eg-rule" style="--eg:#946000"><div class="eg-label">2. ควรติดตาม</div><div>อายุ 15 ปีขึ้นไป อ่านหรือเขียนภาษาไทยไม่ได้ อย่างใดอย่างหนึ่งหรือทั้งสองอย่าง</div></div><div class="eg-rule" style="--eg:#0369a1"><div class="eg-label">3. เฝ้าระวัง</div><div>หยุดเรียนเป็นระยะ ๆ หรืออายุ 7–14 ปี อ่านหรือเขียนภาษาไทยไม่ได้</div></div><div class="eg-rule" style="--eg:#64748b"><div class="eg-label">4. ข้อมูลไม่เพียงพอ</div><div>ข้อมูลสำคัญไม่ครบ และยังไม่พบเงื่อนไขความเสี่ยงข้างต้น</div></div><div class="eg-rule" style="--eg:#08765f"><div class="eg-label">5. ไม่เข้าเกณฑ์ติดตาม</div><div>ข้อมูลเพียงพอและไม่พบปัญหาตามเกณฑ์ที่กำหนด</div></div></div><h3 class="eg-heading"><i class="bi bi-table me-2"></i>ตัวอย่างการประเมิน</h3><div class="overflow-auto border rounded-3"><table class="table table-bordered eg-table"><thead><tr><th scope="col">อายุ (ปี)</th><th scope="col">อ่านไทย</th><th scope="col">เขียนไทย</th><th scope="col">สถานภาพการเรียน</th><th scope="col">ผลประเมิน</th><th scope="col">เหตุผล</th></tr></thead><tbody><tr><td>14</td><td>ได้</td><td>ได้</td><td>ไม่ระบุ</td><td class="eg-result" style="--eg:#64748b">ข้อมูลไม่เพียงพอ</td><td>ไม่ทราบสถานภาพการเรียน</td></tr><tr><td>14</td><td>ไม่ระบุ</td><td>ได้</td><td>เรียนสม่ำเสมอ</td><td class="eg-result" style="--eg:#64748b">ข้อมูลไม่เพียงพอ</td><td>ขาดข้อมูลทักษะการอ่าน</td></tr><tr><td>14</td><td>ไม่ได้</td><td>ได้</td><td>เรียนสม่ำเสมอ</td><td class="eg-result" style="--eg:#0369a1">เฝ้าระวัง</td><td>อยู่ในวัยเรียน แต่อ่านไทยไม่ได้</td></tr><tr><td>10</td><td>ได้</td><td>ได้</td><td>หยุดเรียนเป็นระยะ ๆ</td><td class="eg-result" style="--eg:#0369a1">เฝ้าระวัง</td><td>เรียนไม่ต่อเนื่อง</td></tr><tr><td>20</td><td>ไม่ได้</td><td>ไม่ได้</td><td>ไม่ระบุ</td><td class="eg-result" style="--eg:#946000">ควรติดตาม</td><td>อายุ 15 ปีขึ้นไป อ่านและเขียนไม่ได้</td></tr><tr><td>12</td><td>ไม่ระบุ</td><td>ไม่ระบุ</td><td>ออกกลางคัน</td><td class="eg-result" style="--eg:#b42318">ควรติดตามเร่งด่วน</td><td>พบการออกกลางคันชัดเจน</td></tr><tr><td>3</td><td>ไม่ได้</td><td>ไม่ได้</td><td>เรียนสม่ำเสมอ</td><td class="eg-result" style="--eg:#08765f">ไม่เข้าเกณฑ์ติดตาม</td><td>ยังไม่ถึงอายุที่ประเมินการอ่านเขียน</td></tr><tr><td>12</td><td>ได้</td><td>ได้</td><td>เรียนสม่ำเสมอ</td><td class="eg-result" style="--eg:#08765f">ไม่เข้าเกณฑ์ติดตาม</td><td>ไม่พบปัญหาตามเกณฑ์</td></tr></tbody></table></div><div class="eg-note"><strong><i class="bi bi-info-circle me-1"></i>ข้อควรทราบ</strong><div>• หากเข้าเกณฑ์หลายข้อ ระบบเลือกสถานะที่มีความสำคัญสูงสุดเพียงหนึ่งสถานะต่อรายการสำรวจ</div><div>• เด็กอายุต่ำกว่า 7 ปี ไม่ถูกจัดเป็นกลุ่มเสี่ยงเพียงเพราะอ่านหรือเขียนไม่ได้</div><div>• การศึกษาสูงสุดที่ไม่ระบุ ไม่ได้หมายความว่าไม่ได้เรียน และข้อมูลไม่เพียงพอไม่ได้หมายความว่าไม่มีปัญหา</div><div>• เกณฑ์นี้เป็นเกณฑ์คัดกรองเบื้องต้นของ PPM ไม่ใช่เกณฑ์มาตรฐานทางราชการ</div></div></div><div class="modal-footer"><button type="button" class="btn ep-close" data-bs-dismiss="modal">ปิดหน้าต่าง</button></div></div></div></div>
<div class="modal fade" id="educationDetailModal" tabindex="-1" aria-labelledby="eduDetailTitle" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
<div class="modal-content ep-content">
<div class="modal-header ep-header"><div><div class="ep-eyebrow">PPM / EDUCATION PROFILE</div><h2 id="eduDetailTitle">รายละเอียดข้อมูลด้านการศึกษา</h2></div><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="ปิด"></button></div>
<div class="modal-body ep-body">
<div class="ep-profile"><div class="ep-avatar"><i class="bi bi-person-fill"></i></div><div class="ep-identity"><span>ชื่อ - นามสกุล</span><h3 id="m_name">-</h3><div class="ep-id">เลขบัตรประชาชน <span id="m_popid">-</span></div></div><div class="ep-status"><span>สถานภาพการศึกษา</span><strong id="m_status">-</strong></div></div>
<div class="ep-layout"><div class="ep-left">
<section class="ep-section"><h4><i class="bi bi-person-vcard"></i> ข้อมูลบุคคล</h4><div class="ep-fields"><div class="ep-field"><span>อายุ (ปี)</span><strong id="m_age">-</strong></div><div class="ep-field"><span>เพศ</span><strong id="m_sex">-</strong></div><div class="ep-field"><span>ปีข้อมูล</span><strong id="m_year">-</strong></div><div class="ep-field"><span>ลำดับในครัวเรือน</span><strong id="m_a1">-</strong></div><div class="ep-field"><span>เลขครัวเรือน</span><strong id="m_hc">-</strong></div></div></section>
<section class="ep-section"><h4><i class="bi bi-geo-alt"></i> ที่อยู่และพื้นที่</h4><div class="ep-fields"><div class="ep-field"><span>อำเภอ</span><strong id="m_district">-</strong></div><div class="ep-field"><span>ตำบล</span><strong id="m_subdistrict">-</strong></div></div><div class="ep-address"><span>ที่อยู่</span><div id="m_address">-</div></div></section>
</div><div class="ep-right"><section class="ep-section"><h4><i class="bi bi-mortarboard"></i> ข้อมูลการศึกษา</h4><div class="ep-education"><div class="ep-field"><span>ระดับการศึกษาสูงสุด</span><strong id="m_edu">-</strong></div><div class="ep-field"><span>กำลังศึกษาระดับ</span><strong id="m_study">-</strong></div></div><h5>ทักษะภาษาไทย</h5><div class="ep-skills"><div><i class="bi bi-chat-dots"></i><span>การพูด</span><strong id="m_speak">-</strong></div><div><i class="bi bi-book"></i><span>การอ่าน</span><strong id="m_read">-</strong></div><div><i class="bi bi-pencil"></i><span>การเขียน</span><strong id="m_write">-</strong></div></div><div class="ep-reason"><span><i class="bi bi-info-circle me-1"></i> สาเหตุการหยุดเรียน / ออกกลางคัน</span><div id="m_reason">-</div></div></section></div></div>
</div><div class="modal-footer ep-footer"><small>ข้อมูลจากรายการสำรวจที่เลือก</small><button type="button" class="btn ep-close" data-bs-dismiss="modal">ปิดรายละเอียด</button></div></div></div></div>

<script>

document.addEventListener('DOMContentLoaded', function(){

    const eduForm = document.getElementById('eduFilterForm');
    const loadingOverlay = document.getElementById('loadingOverlay');

    if(eduForm){

        eduForm.addEventListener('submit', function(e){

            e.preventDefault();

            if(loadingOverlay){
                loadingOverlay.style.display = 'flex';
            }

            setTimeout(() => {
                eduForm.submit();
            }, 200);

        });

    }



    const modal = document.getElementById('educationDetailModal');

    if(modal){

        modal.addEventListener('show.bs.modal', function(event){

            const btn = event.relatedTarget;

            document.getElementById('m_year').textContent = btn.getAttribute('data-year') || '-';
            document.getElementById('m_hc').textContent = btn.getAttribute('data-hc') || '-';
            document.getElementById('m_a1').textContent = btn.getAttribute('data-a1') || '-';
            document.getElementById('m_name').textContent = btn.getAttribute('data-name') || '-';
            document.getElementById('m_popid').textContent = btn.getAttribute('data-popid') || '-';
            document.getElementById('m_district').textContent = btn.getAttribute('data-district') || '-';
            document.getElementById('m_subdistrict').textContent = btn.getAttribute('data-subdistrict') || '-';

            const house = btn.getAttribute('data-house') || '-';
            const villageNo = btn.getAttribute('data-village-no') || '-';
            const villageName = btn.getAttribute('data-village-name') || '-';
            const subdistrict = btn.getAttribute('data-subdistrict') || '-';
            const district = btn.getAttribute('data-district') || '-';
            const postcode = btn.getAttribute('data-postcode') || '-';

            const address =
                'บ้านเลขที่ ' + house +
                ' หมู่ที่ ' + villageNo +
                ' ' + villageName +
                '\nตำบล' + subdistrict +
                ' อำเภอ' + district +
                ' จังหวัดพัทลุง ' + postcode;

            document.getElementById('m_address').textContent = address;
            document.getElementById('m_address').style.whiteSpace = 'pre-line';

            document.getElementById('m_age').textContent = btn.getAttribute('data-age') || '-';
            document.getElementById('m_sex').textContent = btn.getAttribute('data-sex') || '-';
            document.getElementById('m_speak').textContent = btn.getAttribute('data-speak') || '-';
            document.getElementById('m_read').textContent = btn.getAttribute('data-read') || '-';
            document.getElementById('m_write').textContent = btn.getAttribute('data-write') || '-';
            document.getElementById('m_edu').textContent = btn.getAttribute('data-edu') || '-';
            document.getElementById('m_study').textContent = btn.getAttribute('data-study') || '-';
            document.getElementById('m_status').textContent = btn.getAttribute('data-status') || '-';
            document.getElementById('m_reason').textContent = btn.getAttribute('data-reason') || '-';
            ['m_speak','m_read','m_write','m_status'].forEach(id => {
                const el = document.getElementById(id);
                el.classList.remove('ep-good','ep-bad','ep-warn');
                const value = el.textContent.trim();
                if (value === 'ได้' || value === 'ไปเรียนสม่ำเสมอ') el.classList.add('ep-good');
                else if (value === 'ไม่ได้' || value.includes('ออกกลางคัน')) el.classList.add('ep-bad');
                else if (value.includes('หยุดเรียน')) el.classList.add('ep-warn');
            });

        });

    }

    window.addEventListener('pageshow', function(){

       if(loadingOverlay){
    loadingOverlay.style.display = 'none';
}

    });

});

if (typeof Chart !== 'undefined') {
Chart.defaults.font.family = 'Prompt';
Chart.defaults.color = '#52665f';
const trend = @json($trendByYear ?? []);
const districts = @json($topRiskDistricts ?? []);
const levels = @json($educationLevelData ?? []);
const statuses = @json($educationStatusData ?? []);
const levelNames = @json($educationLevels);
const statusNames = @json($educationStatuses);
const fmt = v => Number(v || 0).toLocaleString('th-TH');
const rate = (n,d) => Number(d) > 0 ? +(100*Number(n || 0)/Number(d)).toFixed(2) : 0;
const legend = {position:'bottom',labels:{usePointStyle:true,boxWidth:9,padding:16}};
const tooltip = {backgroundColor:'#173d35',padding:12,cornerRadius:10};
const grid = {color:'#e7efeb'};
const empty = {id:'emptyState',afterDraw(chart){
    if (chart.data.datasets.some(ds=>ds.data.some(v=>Number(v)>0))) return;
    const {ctx,chartArea:a}=chart; if(!a)return;
    ctx.save();ctx.fillStyle='#64748b';ctx.font='14px Prompt';ctx.textAlign='center';ctx.fillText('ไม่พบข้อมูลในกลุ่มนี้', (a.left+a.right)/2,(a.top+a.bottom)/2);ctx.restore();
}};
const endLabels={id:'endLabels',afterDatasetsDraw(chart){
    if(chart.canvas.id!=='topRiskDistrictChart')return;
    const ctx=chart.ctx;ctx.save();ctx.font='11px Prompt';ctx.fillStyle='#24584b';ctx.textAlign='left';ctx.textBaseline='middle';
    chart.getDatasetMeta(0).data.forEach((bar,i)=>ctx.fillText(fmt(chart.data.datasets[0].data[i]),bar.x+5,bar.y));ctx.restore();
}};
function draw(id, config){const el=document.getElementById(id);if(el)new Chart(el,{...config,plugins:[empty,endLabels]});}
const common={responsive:true,maintainAspectRatio:false,animation:{duration:450}};
const indicators=[['urgent','เร่งด่วน','#d45d60'],['follow_up','ควรติดตาม','#d69b38'],['watch','เฝ้าระวัง','#2563eb']];
draw('trendYearChart',{type:'line',data:{labels:trend.map(r=>r.survey_year),datasets:indicators.map(([key,label,color])=>({label,data:trend.map(r=>rate(r[key],r.total_people)),borderColor:color,backgroundColor:color,tension:.25,fill:false,pointRadius:3,borderWidth:2}))},options:{...common,interaction:{mode:'index',intersect:false},plugins:{legend,tooltip:{...tooltip,callbacks:{label:c=>c.dataset.label+': '+c.raw+'% ('+fmt(trend[c.dataIndex][indicators[c.datasetIndex][0]])+' รายการ)'}}},scales:{x:{grid:{display:false}},y:{beginAtZero:true,grace:'5%',grid,ticks:{callback:v=>v+'%'}}}}});
draw('topRiskDistrictChart',{type:'bar',data:{labels:districts.map(r=>r.district),datasets:[{label:'กลุ่มเสี่ยง',data:districts.map(r=>Number(r.risk_total)),backgroundColor:'#168b75',borderRadius:7,maxBarThickness:22}]},options:{...common,indexAxis:'y',layout:{padding:{right:32}},plugins:{legend:{display:false},tooltip:{...tooltip,callbacks:{label:c=>fmt(c.raw)+' รายการ ('+rate(c.raw,districts[c.dataIndex].total_people)+'%)',afterLabel:c=>{const r=districts[c.dataIndex];return ['เร่งด่วน '+fmt(r.urgent),'ควรติดตาม '+fmt(r.follow_up),'เฝ้าระวัง '+fmt(r.watch)];}}}},scales:{x:{beginAtZero:true,grid,ticks:{precision:0}},y:{grid:{display:false}}}}});
const levelCounts = Object.fromEntries(Object.keys(levelNames).map(k=>[k,0]));
levels.forEach(r=>{
    const code=String(r.code??'').trim();
    const key=code===''?'unknown':/^[0-9]$/.test(code)?code:'other';
    levelCounts[key]+=Number(r.total||0);
});
const keys=Object.keys(levelNames).filter(k=>levelCounts[k]>0);
draw('educationLevelChart',{type:'bar',data:{labels:keys.map(k=>levelNames[k]),datasets:[{data:keys.map(k=>levelCounts[k]),backgroundColor:keys.map(k=>k==='0'?'#d45d60':k==='unknown'?'#94a3b8':k==='other'?'#d69b38':'#4ba88f'),borderRadius:5,maxBarThickness:15}]},options:{...common,indexAxis:'y',plugins:{legend:{display:false},tooltip:{...tooltip,callbacks:{label:c=>fmt(c.raw)+' รายการ'}}},scales:{x:{beginAtZero:true,grid,ticks:{precision:0}},y:{grid:{display:false},ticks:{autoSkip:false}}}}});
const statusCounts=[1,2,3].map(k=>statuses.filter(r=>Number(r.code)===k).reduce((n,r)=>n+Number(r.total),0));
const statusTotal=statusCounts.reduce((a,b)=>a+b,0);
const breakdown=document.getElementById('statusBreakdown');
[1,2,3].forEach((k,i)=>{
    const row=document.createElement('div');row.className='status-stat';
    const dot=document.createElement('span');dot.className='status-dot';dot.style.background=['#168b75','#e4b34e','#d45d60'][i];
    const label=document.createElement('span');label.textContent=statusNames[k];
    const value=document.createElement('b');value.textContent=fmt(statusCounts[i])+' ('+rate(statusCounts[i],statusTotal)+'%)';
    row.append(dot,label,value);breakdown.append(row);
});
document.getElementById('statusChartNote').textContent='ระบุสถานภาพ '+fmt(statusTotal)+' รายการ • ไม่รวมรายการที่ไม่ระบุหรือรหัสอื่น';
draw('educationStatusChart',{type:'doughnut',data:{labels:[1,2,3].map(k=>statusNames[k]),datasets:[{data:statusCounts,backgroundColor:['#168b75','#e4b34e','#d45d60'],borderColor:'#fff',borderWidth:3,hoverOffset:6}]},options:{...common,cutout:'68%',plugins:{legend:{display:false},tooltip:{...tooltip,callbacks:{label:c=>c.label+': '+fmt(c.raw)+' รายการ ('+rate(c.raw,statusTotal)+'%)'}}}}});
}
</script>
<div id="loadingOverlay" class="loading-overlay">
    <div class="loading-modal">

        <div class="loading-ring">
            <div class="loading-needle"></div>
        </div>

        <div class="loading-text">
            กำลังประมวลผล
        </div>

    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const slider = document.getElementById('ageSlider');
    const min = document.getElementById('ageMin');
    const max = document.getElementById('ageMax');
    const label = document.getElementById('ageRangeValue');
    if (!slider || !min || !max || !label) return;
    function updateLabel() {
        label.textContent = Number(min.value) === 0 && Number(max.value) === 150
            ? 'ทั้งหมด' : min.value + ' – ' + max.value + ' ปี';
    }
    updateLabel();
    if (typeof noUiSlider === 'undefined') {
        document.getElementById('ageSliderError').hidden = false;
        return;
    }
    noUiSlider.create(slider, {
        start: [Number(min.value), Number(max.value)],
        connect: true, step: 1, range: {min: 0, max: 150},
        handleAttributes: [{'aria-label':'อายุต่ำสุด'}, {'aria-label':'อายุสูงสุด'}]
    });
    slider.noUiSlider.on('update', function(values) {
        min.value = Math.round(Number(values[0]));
        max.value = Math.round(Number(values[1]));
        updateLabel();
    });
});
</script>
</body>
</html>