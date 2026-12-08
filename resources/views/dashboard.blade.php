{{-- resources/views/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard | Phatthalung People Map</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/countup.js@2.8.0/dist/countUp.umd.js"></script>

<style>
:root{
    --main:#0B7F6F;
    --main2:#0B5B6B;
    --soft:#eefaf7;
    --dark:#0f172a;
    --muted:#64748b;
    --line:#dbe7e5;
    --card:#ffffff;
    --blue:#0ea5e9;
    --orange:#f59e0b;
    --red:#ef4444;
}

*{font-family:'Prompt',sans-serif;}

body{
    margin:0;
    background:
        radial-gradient(circle at top left, rgba(11,127,111,.12), transparent 30%),
        radial-gradient(circle at top right, rgba(14,165,233,.10), transparent 28%),
        linear-gradient(135deg,#f6fbf9,#f8fbff);
    color:var(--dark);
}

.dashboard-page{
    padding:18px;
    width:100%;
}

.hero{
    background:linear-gradient(135deg,#063f3a,#0B7F6F 55%,#14b8a6);
    border-radius:24px;
    padding:22px 24px;
    color:white;
    box-shadow:0 15px 40px rgba(11,127,111,.18);
    margin-bottom:16px;
}

.hero h1{
    font-size:28px;
    font-weight:800;
    margin:0;
}

.hero p{
    margin:8px 0 0;
    opacity:.9;
    max-width:900px;
    line-height:1.7;
    font-size:14px;
}

.filter-card{
    background:rgba(255,255,255,.95);
    backdrop-filter:blur(12px);
    border:1px solid var(--line);
    border-radius:22px;
    padding:14px;
    box-shadow:0 10px 28px rgba(15,23,42,.05);
    margin-bottom:16px;
    position:relative;
    z-index:20;
    overflow:visible;
}

.filter-btn{
    height:44px;
    border-radius:14px;
    font-size:14px;
    font-weight:600;
}

.dropdown-menu{
    border:none;
    border-radius:18px;
    padding:10px;
    box-shadow:0 18px 40px rgba(15,23,42,.12);
    z-index:9999;
}

.dropdown-item{
    border-radius:12px;
    padding:10px 12px;
    font-size:14px;
}

.dropdown-item:hover{
    background:#f1f5f9;
}

.dropdown-menu-scrollable{
    max-height:260px;
    overflow:auto;
}

.active-chip{
    display:inline-flex;
    gap:6px;
    align-items:center;
    padding:7px 13px;
    border-radius:999px;
    background:#f8fafc;
    border:1px solid #e2e8f0;
    font-size:12px;
    font-weight:600;
    color:#475569;
}

.kpi-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:14px;
    margin-bottom:16px;
}

.kpi-card{
    background:var(--card);
    border:1px solid var(--line);
    border-radius:22px;
    padding:16px;
    box-shadow:0 10px 30px rgba(15,23,42,.05);
    position:relative;
    overflow:hidden;
    transition:.25s ease;
}

.kpi-card:hover{
    transform:translateY(-4px);
}

.kpi-card:after{
    content:"";
    position:absolute;
    width:120px;
    height:120px;
    border-radius:50%;
    right:-40px;
    top:-40px;
    background:rgba(11,127,111,.08);
}

.kpi-icon{
    width:42px;
    height:42px;
    border-radius:14px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:18px;
    margin-bottom:10px;
    background:linear-gradient(135deg,var(--main),var(--main2));
}

.kpi-label{
    color:var(--muted);
    font-size:13px;
    font-weight:600;
}

.kpi-value{
    font-size:26px;
    font-weight:800;
    margin-top:2px;
    line-height:1.1;
}

.kpi-sub{
    font-size:11px;
    color:#64748b;
    margin-top:5px;
}

.dashboard-grid{
    display:grid;
    grid-template-columns:repeat(12,1fr);
    gap:14px;
}

.panel{
    background:white;
    border:1px solid var(--line);
    border-radius:24px;
    box-shadow:0 10px 30px rgba(15,23,42,.05);
    overflow:hidden;
}

.col-4x{grid-column:span 4;}
.col-5x{grid-column:span 5;}
.col-7x{grid-column:span 7;}
.col-8x{grid-column:span 8;}
.col-12x{grid-column:span 12;}

.panel-head{
    padding:14px 18px;
    border-bottom:1px solid #edf2f7;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.panel-title{
    font-size:15px;
    font-weight:800;
    margin:0;
}

.panel-sub{
    font-size:11px;
    color:var(--muted);
    margin-top:2px;
}

.panel-body{
    padding:16px;
}

.chart-box{height:260px;}
.chart-lg{height:340px;}

.summary-table{
    width:100%;
    border-collapse:separate;
    border-spacing:0 10px;
}

.summary-table td{
    padding:10px 12px;
    background:#f8fafc;
    font-size:13px;
}

.summary-table td:first-child{
    border-radius:12px 0 0 12px;
    color:#475569;
    font-weight:700;
}

.summary-table td:last-child{
    border-radius:0 12px 12px 0;
    text-align:right;
    font-weight:800;
    color:var(--dark);
}

.progress-soft{
    height:10px;
    background:#e2e8f0;
    border-radius:999px;
    overflow:hidden;
}

.progress-soft span{
    display:block;
    height:100%;
    background:linear-gradient(90deg,var(--main),#2dd4bf);
    border-radius:999px;
}

.footer-note{
    text-align:center;
    color:var(--muted);
    font-size:12px;
    padding:20px 0 4px;
}

canvas{
    max-height:100% !important;
}




/* dashboard interaction animation */
.panel,
.kpi-card{
    transition:all .28s ease;
    animation:fadeUp .55s ease both;
}

.kpi-card:nth-child(1){animation-delay:.03s;}
.kpi-card:nth-child(2){animation-delay:.08s;}
.kpi-card:nth-child(3){animation-delay:.13s;}
.kpi-card:nth-child(4){animation-delay:.18s;}

.panel:nth-child(1){animation-delay:.08s;}
.panel:nth-child(2){animation-delay:.14s;}
.panel:nth-child(3){animation-delay:.20s;}
.panel:nth-child(4){animation-delay:.26s;}

.panel:hover,
.kpi-card:hover{
    transform:translateY(-6px);
    box-shadow:0 18px 45px rgba(15,23,42,.10);
}

@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(14px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

#loadingOverlay{
    position:fixed;
    inset:0;
    background:rgba(15,23,42,.36);
    backdrop-filter:blur(5px);
    z-index:99999;
    display:none;
    align-items:center;
    justify-content:center;
}

.loading-card{
    background:rgba(255,255,255,.96);
    border-radius:22px;
    padding:22px 28px;
    box-shadow:0 20px 55px rgba(15,23,42,.18);
    display:flex;
    align-items:center;
    gap:14px;
    color:#0B5B6B;
    font-weight:800;
}

.loading-card .spinner-border{
    width:1.7rem;
    height:1.7rem;
}

@media(max-width:1200px){
    .kpi-grid{grid-template-columns:repeat(2,1fr);}
    .col-4x,.col-5x,.col-7x,.col-8x{grid-column:span 12;}
}

@media(max-width:768px){
    .dashboard-page{padding:12px;}
    .hero{padding:18px;border-radius:20px;}
    .hero h1{font-size:22px;}
    .kpi-grid{grid-template-columns:1fr;}
    .chart-box{height:230px;}
    .chart-lg{height:280px;}
}

/* ===== PPM reference-inspired dashboard ===== */
.kpi-grid{gap:16px}
.kpi-card{min-height:112px;padding:20px 22px;border:0;color:white;display:flex;align-items:center;gap:17px;box-shadow:0 10px 22px rgba(30,41,59,.13)}
.kpi-card:nth-child(1){background:linear-gradient(120deg,#0694bc,#1ccce0)}
.kpi-card:nth-child(2){background:linear-gradient(120deg,#079c78,#25d19b)}
.kpi-card:nth-child(3){background:linear-gradient(120deg,#8128e5,#c78cf3)}
.kpi-card:nth-child(4){background:linear-gradient(120deg,#b76c35,#edc798)}
.kpi-card:after{width:180px;height:180px;right:-85px;top:-95px;background:rgba(255,255,255,.13)}
.kpi-card .kpi-icon{flex:0 0 65px;width:65px;height:65px;border-radius:50%;border:3px solid rgba(255,255,255,.72);background:transparent!important;margin:0;font-size:28px;position:relative;z-index:1}
.kpi-card .kpi-label,.kpi-card .kpi-value,.kpi-card .kpi-sub{color:white;position:relative;z-index:1}
.kpi-card .kpi-label{font-size:13px;font-weight:600;opacity:.96}
.kpi-card .kpi-value{font-size:29px;margin:0}
.kpi-card .kpi-sub{font-size:11px;opacity:.86}
.kpi-copy{min-width:0}
.reference-layout{display:grid;grid-template-columns:minmax(0, .95fr) minmax(0,1.35fr);gap:18px;margin-bottom:18px;align-items:stretch}
.reference-panel{background:#fff;border:1px solid #e1e9f0;border-radius:26px;overflow:hidden;box-shadow:0 8px 25px rgba(15,23,42,.06);min-width:0}
.reference-panel-head{padding:14px 18px;display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;border-bottom:1px solid #e5edf5}
.reference-panel-head h2{font-size:15px;font-weight:800;margin:0}
.reference-panel-head .ref-tag{border:1px solid #dce6ee;background:#f5f8fb;border-radius:9px;padding:4px 9px;color:#52647a;font-size:12px}
#ppmProvinceMap{height:625px;min-height:440px;width:100%;background:#eaf2ed}
.map-help{padding:9px 15px;color:#66788b;font-size:11px;background:#fff}
.capital-board{padding:14px;background:#f8fbff;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
.capital-group{border:1px solid var(--group-border);background:var(--group-bg);border-radius:18px;padding:12px;min-width:0}
.capital-group-title{display:flex;justify-content:center;margin:0 0 11px}
.capital-group-title span{background:var(--group-main);color:#fff;border-radius:24px;padding:9px 22px;font-size:13px;font-weight:800;box-shadow:0 6px 15px rgba(15,23,42,.10)}
.capital-items{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}
.capital-item{background:#fff;border:1px solid var(--group-border);border-radius:14px;padding:12px 10px;min-height:105px;min-width:0}
.capital-item .item-icon{width:32px;height:32px;display:inline-flex;align-items:center;justify-content:center;border:2px solid var(--group-main);color:var(--group-main);border-radius:50%;font-size:17px;margin-right:6px;vertical-align:middle}
.capital-item .item-count{font-weight:800;font-size:17px;color:var(--group-main)}
.capital-item .item-description{display:block;font-size:11px;line-height:1.5;margin-top:8px;color:#344155}
.capital-item .item-unit{font-size:10px;font-weight:600;color:#64748b}
.capital-item .item-pending{color:#8a97a5;font-size:12px;font-weight:700}
.capital-group.human{--group-main:#2246c5;--group-border:#9cb1f0;--group-bg:#eff3ff}
.capital-group.physical{--group-main:#12a34b;--group-border:#a0d8b5;--group-bg:#edf9f1}
.capital-group.economic{--group-main:#e47a00;--group-border:#f3c78d;--group-bg:#fff8ed}
.capital-group.natural{--group-main:#9c4214;--group-border:#d9b5a4;--group-bg:#fbf4f0}
.capital-note{font-size:11px;color:#64748b;padding:0 16px 14px;background:#f8fbff}
@media(max-width:1200px){.reference-layout{grid-template-columns:1fr}#ppmProvinceMap{height:440px}}
@media(max-width:700px){.capital-board{grid-template-columns:1fr}.capital-item{min-height:88px}.kpi-card{padding:14px}.kpi-card .kpi-icon{width:50px;height:50px;flex-basis:50px;font-size:21px}.kpi-card .kpi-value{font-size:24px}}


/* PPM: overview cards grounded in existing DashboardController data */
.ppm-overview-panel{display:flex;flex-direction:column}
.ppm-overview-subtitle{font-size:12px;color:#708090;margin-top:5px}
.ppm-overview-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;padding:14px;background:#f6faf8;flex:1;align-content:start}
.ppm-overview-card{border:1px solid #dce9e4;background:white;border-radius:17px;padding:14px;min-width:0;box-shadow:0 3px 12px rgba(22,65,53,.035)}
.ppm-overview-card-title{display:flex;align-items:center;gap:9px;font-size:14px;font-weight:800;color:#185b4b;margin-bottom:12px;padding-bottom:10px;border-bottom:1px solid #e9f0ed}
.ppm-overview-card-title i{width:32px;height:32px;display:inline-flex;align-items:center;justify-content:center;border-radius:10px;background:#e5f5ef;color:#15936e;font-size:17px}
.ppm-overview-card.health .ppm-overview-card-title i{background:#eaf1ff;color:#356bd5}
.ppm-overview-card.welfare .ppm-overview-card-title i{background:#e8f8ef;color:#1a9b66}
.ppm-overview-card.household .ppm-overview-card-title i{background:#fff3e8;color:#c87927}
.ppm-overview-card.capital .ppm-overview-card-title i{background:#f1ebff;color:#8056bd}
.ppm-metric-row{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:8px 0;border-bottom:1px dashed #e6eeeb;font-size:12px;color:#42576a}
.ppm-metric-row:last-of-type{border-bottom:0}
.ppm-metric-row strong{white-space:nowrap;color:#173c36;font-size:15px;font-weight:800;font-variant-numeric:tabular-nums}
.ppm-metric-row small{font-size:11px;font-weight:500;color:#7b8a92}
.ppm-card-footnote{font-size:11px;color:#7b8992;margin:10px 0 0;line-height:1.5}
.ppm-capital-empty{font-size:12px;line-height:1.6;color:#75878b;padding:12px 0}
.ppm-overview-note{padding:10px 15px 13px;background:#f6faf8;color:#74858b;font-size:11px;line-height:1.6}
@media(max-width:700px){.ppm-overview-grid{grid-template-columns:1fr}.ppm-overview-card{padding:12px}}


/* =====================================================
   PPM DESIGN SYSTEM — editorial / clean civic dashboard
   ===================================================== */
:root{--ppm-ink:#17332f;--ppm-muted:#70847e;--ppm-green:#15745e;--ppm-pale:#eff7f3;--ppm-stroke:#e1ebe6}
body{background:#f3f7f5;color:var(--ppm-ink)}
.dashboard-page{max-width:1780px;margin:0 auto;padding:24px 30px 46px}
.hero{position:relative;overflow:hidden;padding:30px 34px;border-radius:22px;margin-bottom:20px;background:linear-gradient(108deg,#103b33 0%,#176f59 65%,#298e73 100%);box-shadow:0 14px 32px rgba(17,72,56,.13)}
.hero:before{content:'';position:absolute;width:380px;height:380px;right:-90px;top:-180px;border:1px solid rgba(255,255,255,.14);border-radius:50%;box-shadow:0 0 0 45px rgba(255,255,255,.035),0 0 0 95px rgba(255,255,255,.025);pointer-events:none}
.hero h1{font-size:clamp(22px,2vw,32px);font-weight:700;letter-spacing:-.6px;line-height:1.35}
.hero p{font-size:13px;color:#e1f4eb;max-width:690px;margin-top:10px;opacity:1}
.hero .text-end{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.22);padding:12px 20px;border-radius:16px;backdrop-filter:blur(5px)}
.filter-card{border:1px solid var(--ppm-stroke);border-radius:18px;box-shadow:0 5px 20px rgba(16,65,49,.035);padding:17px 20px;margin-bottom:22px;background:#fff}
.filter-card .filter-btn{border-radius:11px;min-height:42px;font-size:12px;font-weight:600}
.filter-card .dropdown-menu{border:1px solid var(--ppm-stroke);border-radius:12px;box-shadow:0 16px 35px rgba(15,60,48,.12)}
.kpi-grid{gap:15px;margin-bottom:21px}
.kpi-card{min-height:130px;border-radius:18px!important;padding:22px!important;box-shadow:0 9px 24px rgba(25,64,56,.075)!important;gap:16px;transition:transform .2s,box-shadow .2s}
.kpi-card:hover{transform:translateY(-3px);box-shadow:0 16px 32px rgba(25,64,56,.12)!important}
.kpi-card:nth-child(1){background:linear-gradient(125deg,#1c7b8c,#2daab0)}
.kpi-card:nth-child(2){background:linear-gradient(125deg,#167a5b,#32a67d)}
.kpi-card:nth-child(3){background:linear-gradient(125deg,#6b58a9,#9680cc)}
.kpi-card:nth-child(4){background:linear-gradient(125deg,#b2754e,#d79b70)}
.kpi-card .kpi-icon{flex:0 0 55px;width:55px;height:55px;border:1px solid rgba(255,255,255,.45);background:rgba(255,255,255,.14)!important;border-radius:15px;font-size:24px}
.kpi-card .kpi-value{font-size:clamp(25px,2.3vw,36px);font-weight:800;line-height:1.2;letter-spacing:-1px}
.kpi-card .kpi-label{font-size:12px;line-height:1.5;font-weight:500;opacity:.94}
.reference-layout{grid-template-columns:minmax(0,1.05fr) minmax(0,1.15fr);gap:18px;margin-bottom:20px}
.reference-panel,.panel{border:1px solid var(--ppm-stroke);border-radius:19px;box-shadow:0 6px 24px rgba(23,68,53,.045);background:#fff}
.reference-panel-head{padding:19px 22px;border-bottom:1px solid #eaf0ec;min-height:74px}
.reference-panel-head h2{font-size:16px;font-weight:700;letter-spacing:-.2px;color:#173d32}
.reference-panel-head h2 i{color:#23836c}
.reference-panel-head .ref-tag{border:1px solid #d5e8dd;background:#f0f8f3;color:#33785d;border-radius:30px;font-size:10px;font-weight:700;padding:5px 11px}
#ppmProvinceMap{height:640px;min-height:480px;background:#dce8dd}
.map-help{padding:13px 20px;border-top:1px solid #e8eee9;color:#71867b;font-size:11px}
.ppm-overview-subtitle{font-size:11px;color:#87968e;line-height:1.65}
.ppm-overview-grid{padding:17px;background:#f8faf8;gap:13px}
.ppm-overview-card{border:1px solid #e5ece7;border-radius:15px;padding:17px 16px;box-shadow:0 3px 12px rgba(19,67,50,.025);transition:border-color .2s,transform .2s}
.ppm-overview-card:hover{border-color:#b5d7c7;transform:translateY(-2px)}
.ppm-overview-card-title{font-size:13px;line-height:1.5;gap:9px;margin-bottom:9px;padding-bottom:12px;color:#29483c}
.ppm-overview-card-title i{width:35px;height:35px;flex-shrink:0;border-radius:11px}
.ppm-metric-row{font-size:11.5px;padding:9px 0;gap:8px;line-height:1.45}
.ppm-metric-row strong{font-size:14px;color:#173f32}
.ppm-metric-row small{font-size:10px}
.ppm-card-footnote{font-size:10px;line-height:1.65}
.ppm-overview-note{background:#f8faf8;padding:12px 18px;font-size:10px;border-top:1px solid #eaf0ec}
.panel{overflow:hidden}
.panel-head{background:#fff;border-bottom:1px solid #edf2ef;padding:18px 20px}
.panel-title{font-size:15px!important;color:#244437!important;font-weight:700!important}
.panel-sub{font-size:11px;color:#82928a}
.panel-body{padding:19px 20px}
.dashboard-grid{gap:18px;margin-top:2px}
.chart-box{min-height:260px}
.summary-table{font-size:12px}
.row.g-3.mb-3{margin-bottom:21px!important}
.row.g-3.mb-3 .panel{height:100%}
.leaflet-control-zoom a{color:#247b61!important}
@media(max-width:1300px){.reference-layout{grid-template-columns:1fr}#ppmProvinceMap{height:460px;min-height:380px}.ppm-overview-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:800px){.dashboard-page{padding:14px}.hero{padding:22px 20px}.reference-panel-head{padding:16px}.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.kpi-card{min-height:108px;padding:15px!important}.kpi-card .kpi-icon{width:45px;height:45px;flex-basis:45px;font-size:20px}.ppm-overview-grid{padding:12px}}
@media(max-width:550px){.kpi-grid{grid-template-columns:1fr}.ppm-overview-grid{grid-template-columns:1fr}.hero .text-end{display:none}.reference-panel-head h2{font-size:14px}#ppmProvinceMap{height:350px;min-height:350px}.ppm-overview-card{padding:15px}}


/* PPM focused dashboard — streamlined analytics */
.ppm-section-heading{display:flex;align-items:center;justify-content:space-between;gap:16px;margin:26px 0 15px;flex-wrap:wrap}
.ppm-section-eyebrow{font-size:10px;letter-spacing:2px;font-weight:800;color:#21836c}
.ppm-section-heading h2{font-size:21px;font-weight:800;margin:4px 0 5px;color:#163e33}
.ppm-section-heading p{font-size:12px;color:#72847c;margin:0}
.ppm-section-pill{border-radius:999px;background:#e7f5ed;color:#24785c;font-size:11px;font-weight:700;padding:9px 14px}
.dashboard-grid .panel{min-width:0}
.dashboard-grid .panel-head{min-height:78px}
.dashboard-grid .chart-box,.dashboard-grid .chart-lg{height:340px;min-height:340px}
.dashboard-grid .panel-body{padding:20px 22px 23px}
@media(max-width:1200px){.dashboard-grid .col-5x,.dashboard-grid .col-7x{grid-column:span 12}}
@media(max-width:600px){.ppm-section-heading h2{font-size:18px}.dashboard-grid .chart-box,.dashboard-grid .chart-lg{height:285px;min-height:285px}}


/* PPM 2026 — refined visual system, keeps all existing data bindings */
:root{--ppm-ink:#17382f;--ppm-muted:#70867d;--ppm-stroke:#e0ebe5;--ppm-green:#176e55}
html{scroll-behavior:smooth}
body{background:radial-gradient(ellipse 70% 35% at 3% 0%,#e5f3e9 0%,transparent 65%),#f5f8f6;color:var(--ppm-ink)}
.dashboard-page{max-width:1660px;margin:auto;padding:26px 30px 52px}
.hero{padding:34px 38px;border-radius:24px;background:linear-gradient(110deg,#123f35 0%,#17674f 62%,#269875 100%);box-shadow:0 18px 36px rgba(20,91,69,.14);margin-bottom:22px}
.hero:before{right:-100px;top:-145px;width:390px;height:390px}
.hero h1{font-size:clamp(23px,2.3vw,34px);letter-spacing:-.4px}
.hero p{font-size:13px;line-height:1.85;color:#e0f5e9}
.filter-card{border:1px solid #dcebe3;border-radius:20px;padding:19px 22px;box-shadow:0 6px 22px rgba(29,80,57,.045);margin-bottom:23px}
.filter-btn{height:46px!important;border-radius:12px!important;font-weight:600!important;transition:all .2s}
.filter-btn:hover{transform:translateY(-1px)}
.active-chip{border:1px solid #e2ede6;background:#f5faf6;color:#557669;padding:7px 12px}
.kpi-grid{gap:17px;margin-bottom:22px}
.kpi-card{min-height:142px!important;padding:22px 23px!important;border-radius:21px!important;box-shadow:0 10px 24px rgba(29,67,53,.095)!important;overflow:hidden;isolation:isolate}
.kpi-card:after{width:190px;height:190px;right:-94px;top:-98px;background:rgba(255,255,255,.11)}
.kpi-card:before{content:'';position:absolute;bottom:-66px;right:30px;width:130px;height:130px;border:1px solid rgba(255,255,255,.18);border-radius:50%;pointer-events:none}
.kpi-card:nth-child(1){background:linear-gradient(125deg,#176d89,#2fa8b7)}
.kpi-card:nth-child(2){background:linear-gradient(125deg,#146e58,#2ba97c)}
.kpi-card:nth-child(3){background:linear-gradient(125deg,#69559d,#9b84c8)}
.kpi-card:nth-child(4){background:linear-gradient(125deg,#a46c49,#d49a73)}
.kpi-card .kpi-icon{flex:0 0 58px;width:58px;height:58px;border-radius:18px;border:1px solid rgba(255,255,255,.37);background:rgba(255,255,255,.13)!important;font-size:25px}
.kpi-card .kpi-value{font-size:clamp(26px,2.4vw,38px);letter-spacing:-.8px}
.kpi-card .kpi-label{font-size:12px;line-height:1.7}
.reference-layout{grid-template-columns:minmax(0,1fr) minmax(0,1.12fr);gap:20px;margin-bottom:28px}
.reference-panel,.panel{border:1px solid var(--ppm-stroke);border-radius:21px;box-shadow:0 7px 24px rgba(29,72,52,.045)}
.reference-panel-head{padding:19px 22px;min-height:76px;background:#fff}
.reference-panel-head h2{font-size:16px;color:#214b3b}
.reference-panel-head .ref-tag{background:#eaf6ef;border:1px solid #d7eadc;color:#287355;font-size:11px}
#ppmProvinceMap{height:630px;min-height:460px}
.map-help{padding:14px 20px;background:#fff;color:#788d81}
.ppm-overview-grid{background:#f8fbf9;gap:14px;padding:17px}
.ppm-overview-card{border-radius:17px;padding:18px 17px;border:1px solid #e3ede7;box-shadow:0 4px 14px rgba(30,77,51,.025)}
.ppm-overview-card:hover{transform:translateY(-3px);border-color:#b5d6c3;box-shadow:0 9px 20px rgba(30,77,51,.07)}
.ppm-overview-card-title{font-size:13px;color:#244c3d;margin-bottom:10px}
.ppm-metric-row{padding:10px 0;font-size:11.5px;line-height:1.5}
.ppm-metric-row strong{font-size:14px}
.ppm-overview-note{background:#f8fbf9;padding:13px 19px}
.ppm-section-heading{margin:29px 0 18px}
.ppm-section-eyebrow{font-size:10px;letter-spacing:2.2px;color:#278b65}
.ppm-section-heading h2{font-size:23px;font-weight:800;margin-top:6px}
.ppm-section-pill{background:#e8f5ec;border:1px solid #d8ebdd;color:#2b7958}
.dashboard-grid{gap:20px}
.dashboard-grid .panel{transition:box-shadow .2s ease,transform .2s ease}
.dashboard-grid .panel:hover{transform:translateY(-2px);box-shadow:0 13px 30px rgba(29,72,52,.085)}
.dashboard-grid .panel-head{min-height:83px;padding:19px 22px;background:linear-gradient(180deg,#fff,#fbfdfb)}
.dashboard-grid .panel-title{font-size:15px!important;color:#214b3b!important}
.dashboard-grid .panel-sub{margin-top:5px;line-height:1.6}
.dashboard-grid .panel-body{padding:23px 24px 27px}
.dashboard-grid .chart-box,.dashboard-grid .chart-lg{height:360px;min-height:360px}
.footer-note{padding:32px 0 0;color:#85978e}
@media(max-width:1300px){.reference-layout{grid-template-columns:1fr}#ppmProvinceMap{height:470px;min-height:390px}}
@media(max-width:850px){.dashboard-page{padding:15px}.hero{padding:25px 23px}.filter-card{padding:15px}.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.kpi-card{min-height:120px!important;padding:17px!important}.ppm-overview-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.dashboard-grid .chart-box,.dashboard-grid .chart-lg{height:310px;min-height:310px}}
@media(max-width:550px){.hero{padding:23px 19px}.hero h1{font-size:23px}.kpi-grid,.ppm-overview-grid{grid-template-columns:1fr}.kpi-card{min-height:110px!important}.kpi-card .kpi-icon{flex-basis:51px;width:51px;height:51px}.reference-panel-head{padding:16px}#ppmProvinceMap{height:350px;min-height:350px}.dashboard-grid .panel-body{padding:16px}.dashboard-grid .chart-box,.dashboard-grid .chart-lg{height:275px;min-height:275px}}
@media(prefers-reduced-motion:reduce){.panel,.kpi-card{animation:none!important;transition:none!important}}


/* PPM improvements: priority group, capital insight, mobile readability */
.ppm-overview-card.vulnerable .ppm-overview-card-title i{background:#fff1e9;color:#d47a3a}
.ppm-capital-feature{display:flex;flex-direction:column;gap:6px;border-radius:13px;padding:17px;background:linear-gradient(135deg,#f1f8f2,#eaf4ee);border:1px solid #dcebe0}
.ppm-feature-caption{font-size:11px;color:#647d6d}
.ppm-capital-feature strong{font-size:19px;color:#176a50}
.ppm-feature-number{font-size:25px;font-weight:800;color:#1d755a}
.ppm-feature-number small{font-size:11px;font-weight:500;color:#718c7c}
.reference-panel-head .ref-tag{white-space:normal;text-align:center}
.dashboard-grid .col-12x{grid-column:span 12}
@media(max-width:650px){.reference-panel-head{align-items:flex-start}.ppm-overview-grid{gap:10px}.ppm-section-heading{align-items:flex-start}.dashboard-grid .panel-head{min-height:70px}}
/* PPM five-capital summary cards */
.ppm-five-capitals{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:9px;margin:12px 0}
.ppm-five-capital{padding:12px;border-radius:12px;background:#f5f9f7;border:1px solid #e1ebe5;min-width:0}
.ppm-five-capital-name{display:flex;align-items:center;gap:7px;color:#34584c;font-size:11px;font-weight:700;line-height:1.5}
.ppm-five-capital-name i{font-size:15px;color:#207c62}
.ppm-five-capital-score{margin-top:7px;color:#185b47;font-size:21px;font-weight:800;font-variant-numeric:tabular-nums}
.ppm-five-capital-score small{font-size:10px;font-weight:500;color:#74897d}
.ppm-five-capital.human{background:#f1f5ff}.ppm-five-capital.human i{color:#3468c9}
.ppm-five-capital.financial{background:#fff8ee}.ppm-five-capital.financial i{color:#c17b22}
.ppm-five-capital.natural{background:#faf5ed}.ppm-five-capital.natural i{color:#986c36}
.ppm-five-capital.social{background:#f6f1ff}.ppm-five-capital.social i{color:#8058b5}
.ppm-five-capitals-link{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:12px;padding:10px 12px;border-radius:10px;background:#e8f6ee;color:#16684e;font-size:11px;font-weight:700;text-decoration:none;line-height:1.6}
.ppm-five-capitals-link:hover{background:#d6eddf;color:#105b42}
@media(max-width:420px){.ppm-five-capitals{grid-template-columns:1fr}}
 
/* PPM complete poverty situation redesign */
.ppm-capital-overview{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;padding:18px;background:#f8fbf9}
.ppm-capital-tile{--c:#2462b5;background:#f2f6ff;border:1px solid #dce5f7;border-left:4px solid var(--c);border-radius:16px;padding:17px;min-height:146px}
.ppm-capital-tile.physical{--c:#169a58;background:#f0fbf5;border-color:#d4ecdf}
.ppm-capital-tile.financial{--c:#df850b;background:#fff9ef;border-color:#f2e2c6}
.ppm-capital-tile.natural{--c:#995022;background:#fbf5ef;border-color:#e9d8cb}
.ppm-capital-tile.social{--c:#8750ca;background:#f7f2ff;border-color:#e5d8f7;grid-column:span 2}
.ppm-capital-tile-top{display:flex;align-items:center;gap:9px;color:var(--c);font-size:14px}
.ppm-capital-tile-top i{font-size:23px}
.ppm-capital-tile-value{font-size:27px;font-weight:800;color:var(--c);margin:10px 0 3px}
.ppm-capital-tile-value small{font-size:11px;color:#72837c;font-weight:500}
.ppm-capital-tile p{font-size:11px;color:#6d7e77;margin:0}
.ppm-overview-report{display:inline-block;margin-left:8px;color:#167b5c;font-weight:700;text-decoration:none}
.ppm-capital-analysis{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:20px;margin:0 0 25px}
.ppm-capital-analysis .panel{min-width:0}
.ppm-analysis-radar{height:355px;max-width:600px;margin:0 auto 14px}
.ppm-capital-mini-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:9px}
.ppm-capital-mini{background:#f4f8f6;border:1px solid #e1ebe5;border-radius:12px;padding:12px;display:flex;flex-direction:column;gap:5px}
.ppm-capital-mini span{font-size:11px;color:#657d70}
.ppm-capital-mini strong{font-size:22px;color:#1d785a}
.ppm-capital-mini small{font-size:10px;color:#7b8e84}
.ppm-capital-table th{background:#edf5f0;color:#245d47;font-size:12px;padding:14px}
.ppm-capital-table td{font-size:12px;padding:13px}
.ppm-capital-table td i{color:#208968}
.ppm-levels-title{font-size:13px;font-weight:800;color:#284e3c;margin:18px 0 10px}
.ppm-levels-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:6px}
.ppm-levels-grid span{border-radius:8px;padding:10px 3px;text-align:center;font-size:11px;font-weight:700;background:#fcebea;color:#b53d34}
.ppm-levels-grid span:nth-child(2){background:#fff2e4;color:#b36c17}
.ppm-levels-grid span:nth-child(3){background:#eaf3ff;color:#286db8}
.ppm-levels-grid span:nth-child(4){background:#e6f6ec;color:#218153}
.ppm-levels-note{font-size:11px;color:#72837c;line-height:1.8;margin:13px 0}
@media(max-width:1200px){.ppm-capital-analysis{grid-template-columns:1fr}}
@media(max-width:600px){.ppm-capital-overview{grid-template-columns:1fr}.ppm-capital-tile.social{grid-column:span 1}.ppm-capital-mini-grid{grid-template-columns:repeat(2,1fr)}.ppm-analysis-radar{height:290px}}
.ppm-compare-summary{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:9px;margin-bottom:20px}
.ppm-compare-total,.ppm-compare-score{border:1px solid #dbeae2;background:#f3faf6;border-radius:12px;padding:12px;display:flex;flex-direction:column;gap:5px}
.ppm-compare-total{background:#eaf7f0;border-color:#bfe3cf}
.ppm-compare-total span,.ppm-compare-score span{font-size:11px;color:#607d6e}
.ppm-compare-total strong,.ppm-compare-score strong{font-size:23px;color:#167c55}
.ppm-compare-total small{font-size:10px;color:#607d6e}
.ppm-compare-heading{font-size:14px;font-weight:700;margin:18px 0 12px;color:#23634b}
.ppm-compare-table{min-width:680px}
.ppm-compare-table th,.ppm-compare-table td{font-size:11px;padding:9px 7px}
.ppm-compare-table tfoot th{background:#eaf5ee}
@media(max-width:600px){.ppm-compare-summary{grid-template-columns:repeat(2,minmax(0,1fr))}}

/* ===== PPM NOV 2026 | Modern analytical dashboard ===== */
:root{--ui-ink:#172d3a;--ui-sub:#657b88;--ui-line:#e5edf0;--ui-teal:#0d897a;--ui-canvas:#f4f7fa}
body{background:var(--ui-canvas);color:var(--ui-ink)}
.dashboard-page{max-width:1740px;padding:26px clamp(16px,2.4vw,42px) 60px}
.hero{background:linear-gradient(110deg,#122e43 0%,#125b60 57%,#15957d 100%);border-radius:24px;padding:34px 38px;margin-bottom:14px;box-shadow:0 18px 38px rgba(18,57,74,.13)}
.hero:before{width:430px;height:430px;top:-210px;right:-85px;box-shadow:0 0 0 54px rgba(255,255,255,.025),0 0 0 110px rgba(255,255,255,.018)}
.hero h1{max-width:880px;font-size:clamp(23px,2.1vw,33px);line-height:1.4;letter-spacing:0}
.hero p{max-width:760px;color:#d9eff0;font-size:12px}
.hero .text-end{min-width:120px;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.17);border-radius:15px}
.ppm-quick-nav{display:flex;gap:8px;flex-wrap:wrap;margin:0 0 17px}
.ppm-quick-nav a{display:inline-flex;gap:8px;align-items:center;padding:9px 15px;background:#fff;color:#486674;border:1px solid #e0e9ee;border-radius:11px;text-decoration:none;font-size:12px;font-weight:600;transition:.2s}
.ppm-quick-nav a:hover{color:#087b72;border-color:#b9ddd7;transform:translateY(-1px)}
.ppm-quick-nav i{color:#0c9384}
.filter-card{border:1px solid var(--ui-line);border-radius:18px;padding:18px 20px;margin-bottom:19px;box-shadow:0 4px 18px rgba(22,57,70,.035)}
.filter-btn{height:44px!important;border-radius:10px!important}
.active-chip{border-color:#e0e9ec;background:#f7fafb;color:#536d78}
.kpi-grid{gap:15px;margin-bottom:22px}
.kpi-card{background:#fff!important;color:#193647!important;min-height:137px!important;border:1px solid #e3ebef!important;border-radius:18px!important;padding:21px!important;box-shadow:0 5px 20px rgba(25,62,78,.045)!important;gap:15px}
.kpi-card:before{display:none}.kpi-card:after{background:var(--kpi-wash);width:135px;height:135px;right:-57px;top:-63px}
.kpi-card:nth-child(1){--kpi-color:#128b91;--kpi-wash:#e8f7f7}.kpi-card:nth-child(2){--kpi-color:#138d6d;--kpi-wash:#e7f8f0}.kpi-card:nth-child(3){--kpi-color:#7663ba;--kpi-wash:#f1edfb}.kpi-card:nth-child(4){--kpi-color:#c4863c;--kpi-wash:#fdf4e7}
.kpi-card .kpi-icon{background:var(--kpi-wash)!important;color:var(--kpi-color);border:0;border-radius:15px;width:55px;height:55px;flex-basis:55px;font-size:24px}
.kpi-card .kpi-value{color:#172f40;font-size:clamp(27px,2.4vw,37px);letter-spacing:-1px}
.kpi-card .kpi-label{color:#617984;font-size:12px;opacity:1}
.reference-layout{grid-template-columns:minmax(0,1fr) minmax(0,1.16fr);gap:19px;align-items:stretch;margin-bottom:28px}
.reference-panel,.panel{border:1px solid var(--ui-line);border-radius:20px;box-shadow:0 5px 22px rgba(21,56,74,.045);background:#fff}
.reference-panel-head{min-height:76px;padding:19px 22px;background:#fff;border-bottom:1px solid #eaf0f3}
.reference-panel-head h2{color:#1d3d4d;font-size:15px}
.reference-panel-head h2 i{color:#0f9487}
.reference-panel-head .ref-tag{background:#eff8f6;border:1px solid #d9eae6;color:#278173}
#ppmProvinceMap{height:620px;min-height:450px;background:#e8f0ed}
.map-help{font-size:11px;line-height:1.8}
.ppm-capital-overview{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;padding:17px;background:#f8fafc;align-content:start;flex:1}
.ppm-capital-tile{min-height:141px;border:1px solid #e3ebf0;border-left:0;background:#fff!important;border-radius:15px;padding:17px;position:relative;overflow:hidden;transition:transform .2s,box-shadow .2s}
.ppm-capital-tile:before{content:'';position:absolute;inset:0 auto 0 0;width:4px;background:var(--c)}
.ppm-capital-tile:hover{transform:translateY(-2px);box-shadow:0 9px 20px rgba(26,57,72,.07)}
.ppm-capital-tile.human{--c:#3467d5}.ppm-capital-tile.physical{--c:#1a9b65}.ppm-capital-tile.financial{--c:#e58a21}.ppm-capital-tile.natural{--c:#a7653c}.ppm-capital-tile.social{--c:#8b5ad0;grid-column:span 2;min-height:114px}
.ppm-capital-tile-top{font-size:13px}.ppm-capital-tile-top i{display:grid;place-items:center;width:34px;height:34px;background:color-mix(in srgb,var(--c) 10%,white);border-radius:10px;font-size:17px}
.ppm-capital-tile-value{font-size:30px;margin:10px 0 3px;letter-spacing:-.7px}
.ppm-capital-tile p{font-size:11px;line-height:1.6}
.ppm-overview-note{background:#f8fafc;border-top:1px solid #e8eff2;font-size:11px;line-height:1.8;padding:12px 18px}
.ppm-section-heading{margin:29px 0 17px}.ppm-section-heading h2{color:#183747;font-size:23px}.ppm-section-eyebrow{color:#0c9384}
.ppm-section-pill{background:#e8f5f3;color:#168878;border:1px solid #d4ebe6}
.ppm-capital-analysis{grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr);gap:19px;margin-bottom:25px;align-items:start}
.ppm-capital-analysis .panel{height:100%}
.panel-head,.dashboard-grid .panel-head{min-height:76px;padding:18px 21px;background:#fff}
.panel-title,.dashboard-grid .panel-title{color:#203f50!important;font-size:15px!important}
.panel-sub{font-size:11px;line-height:1.7;color:#758c97}
.panel-body,.dashboard-grid .panel-body{padding:20px 22px 24px}
.ppm-analysis-radar{height:360px;max-width:520px;margin:0 auto 20px}
.ppm-capital-mini-grid{grid-template-columns:repeat(3,minmax(0,1fr));gap:9px}
.ppm-capital-mini{background:#f7fafc;border:1px solid #e7edf0;border-radius:12px;padding:12px 13px}
.ppm-capital-mini span{color:#647e89}.ppm-capital-mini strong{color:#0d7d73}
.ppm-compare-summary{grid-template-columns:repeat(3,minmax(0,1fr));gap:9px}
.ppm-compare-total,.ppm-compare-score{background:#f7fafb;border-color:#e2ebee;border-radius:12px}
.ppm-compare-total{background:#eaf7f4;border-color:#cce8e0}
.ppm-compare-total strong,.ppm-compare-score strong{color:#187e71;font-size:22px}
.ppm-compare-heading{margin-top:21px;color:#244b58}
.ppm-compare-table{min-width:690px;border-collapse:separate;border-spacing:0}
.ppm-capital-table th{background:#f0f6f7;color:#2b5360;white-space:nowrap}
.ppm-capital-table td{color:#3d5662}
.ppm-capital-table td,.ppm-capital-table th{padding:11px 10px;font-size:11px;border-color:#e5edf0}
.ppm-capital-table tbody tr:hover td{background:#edf8f6}
.dashboard-grid{gap:19px}.dashboard-grid .panel{min-width:0}.dashboard-grid .panel:hover{transform:none;box-shadow:0 9px 25px rgba(24,64,79,.065)}
.dashboard-grid .col-7x:first-child{grid-column:span 12}
.dashboard-grid .chart-box,.dashboard-grid .chart-lg{height:335px;min-height:335px}
.footer-note{color:#8295a0}
@media(max-width:1300px){.reference-layout,.ppm-capital-analysis{grid-template-columns:1fr}#ppmProvinceMap{height:450px;min-height:360px}.ppm-capital-analysis .panel{height:auto}}
@media(max-width:850px){.dashboard-page{padding:15px}.hero{padding:25px 22px}.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.kpi-card{min-height:116px!important}.dashboard-grid .chart-box,.dashboard-grid .chart-lg{height:300px;min-height:300px}}
@media(max-width:570px){.hero{padding:24px 19px}.hero h1{font-size:22px}.ppm-quick-nav a{flex:1;justify-content:center;font-size:11px}.kpi-grid,.ppm-capital-overview{grid-template-columns:1fr}.ppm-capital-tile.social{grid-column:span 1}.ppm-capital-mini-grid,.ppm-compare-summary{grid-template-columns:repeat(2,minmax(0,1fr))}.kpi-card{min-height:105px!important}.reference-panel-head{padding:16px}.ppm-analysis-radar{height:290px}.dashboard-grid .panel-body{padding:15px}}
@media(prefers-reduced-motion:reduce){.ppm-capital-tile{transition:none}}

/* Province map premium styling */
.ppm-map-wrap{position:relative;isolation:isolate;background:#e8f2ee}
#ppmProvinceMap{height:620px;min-height:450px;background:#e8f2ee}
.ppm-map-floating{position:absolute;top:18px;left:18px;z-index:500;display:flex;align-items:center;gap:11px;padding:12px 17px;border-radius:16px;background:rgba(255,255,255,.95);box-shadow:0 10px 30px rgba(20,53,45,.16);backdrop-filter:blur(10px);pointer-events:none}
.ppm-map-floating strong{display:block;font-size:12px;color:#164f42;letter-spacing:1.2px;font-weight:800}
.ppm-map-floating small{display:block;font-size:11px;color:#647d73;margin-top:2px}
.ppm-map-dot{width:13px;height:13px;background:#12a483;border-radius:50%;box-shadow:0 0 0 5px #d9f7ec}
.ppm-map-actions{position:absolute;left:18px;bottom:22px;z-index:500}
.ppm-map-actions button{background:#fff;border:1px solid #d6e8e0;color:#176a54;border-radius:12px;padding:10px 14px;font-size:12px;font-weight:700;box-shadow:0 5px 20px rgba(20,53,45,.12)}
.ppm-map-actions button:hover{background:#edf8f2}
.ppm-map-wrap .leaflet-control-layers{border:0;border-radius:12px;box-shadow:0 5px 20px rgba(20,53,45,.15)}
.ppm-map-wrap .leaflet-control-zoom{border:0;box-shadow:0 5px 20px rgba(20,53,45,.15)}
.ppm-map-wrap .leaflet-control-zoom a{border-radius:8px!important}
@media(max-width:600px){#ppmProvinceMap{height:390px;min-height:390px}.ppm-map-floating{top:12px;left:12px;padding:9px 11px}.ppm-map-actions{left:12px;bottom:14px}}
.ppm-map-filter{position:absolute;top:75px;left:16px;z-index:600;width:220px;max-width:calc(100% - 32px);background:rgba(255,255,255,.97);border:1px solid #d9e9e2;border-radius:16px;padding:13px;box-shadow:0 8px 28px rgba(16,53,42,.13);display:flex;flex-direction:column;gap:5px}
.ppm-map-filter label{font-size:11px;font-weight:700;color:#345e50}
.ppm-map-filter select{width:100%;border:1px solid #d8e8df;background:#f9fcfa;border-radius:9px;padding:8px;font-size:12px;color:#244f3d}
.ppm-map-count{font-size:11px;color:#0a8065;margin-top:5px;font-weight:700}
@media(max-width:600px){.ppm-map-filter{top:68px;width:180px;padding:9px}.ppm-map-filter select{padding:6px}}
.ppm-district-label-icon{background:transparent;border:0}
.ppm-district-label-icon span{display:block;width:110px;text-align:center;color:#133c48;font-size:12px;font-weight:800;letter-spacing:.1px;text-shadow:-1px -1px 0 #fff,1px -1px 0 #fff,-1px 1px 0 #fff,1px 1px 0 #fff,0 2px 6px #fff;white-space:nowrap}
/* District hover information card */
.ppm-district-tooltip.leaflet-tooltip{font-family:Prompt,sans-serif;background:#142238;color:#f8fafc;border:1px solid #34465e;border-radius:13px;padding:12px 15px;box-shadow:0 12px 30px rgba(0,0,0,.26);min-width:210px;white-space:normal;font-weight:400}
.ppm-district-tooltip.leaflet-tooltip:before{border-top-color:#142238}
.ppm-hover-title{font-size:14px;font-weight:700;margin-bottom:9px;border-bottom:1px solid #34465e;padding-bottom:8px}
.ppm-hover-row{display:flex;justify-content:space-between;gap:18px;align-items:center;margin:6px 0;font-size:12px}
.ppm-hover-row strong{font-size:13px;font-weight:700;color:white}
.ppm-hover-muted{color:#aab8ca}
.ppm-hover-score{color:#f6aa40!important}
#ppmProvinceMap{min-height:520px}
.ppm-map-wrap .leaflet-tile-pane{filter:contrast(1.09) saturate(1.15)}

/* Refined 5-capital overview: clean, consistent horizontal score rows */
.ppm-overview-panel{min-width:0}
.ppm-capital-overview.ppm-capital-redesign{display:flex;flex-direction:column;gap:11px;padding:20px;background:#f7f9fb;align-content:initial;justify-content:flex-start}
.ppm-capital-intro{display:flex;align-items:center;gap:12px;padding:4px 3px 9px;margin-bottom:2px}
.ppm-capital-intro-icon{display:grid;place-items:center;flex:0 0 43px;width:43px;height:43px;border-radius:13px;background:#e6f3ef;color:#14846d;font-size:21px}
.ppm-capital-intro>div:nth-child(2){display:flex;flex-direction:column;gap:3px;min-width:0;flex:1}
.ppm-capital-intro strong{font-size:14px;color:#1c3947;font-weight:800}
.ppm-capital-intro span{font-size:11px;color:#7c8c95}
.ppm-capital-intro-count{font-size:25px!important;font-weight:800;color:#1b7c6b!important;white-space:nowrap;letter-spacing:-1px}
.ppm-capital-intro-count small{font-size:11px;font-weight:600;letter-spacing:0;color:#789087}
.ppm-capital-redesign .ppm-capital-tile{display:block;grid-column:auto!important;min-height:0!important;padding:14px 16px 13px;border:1px solid #e6ecef;border-radius:14px;background:#fff!important;box-shadow:0 3px 12px rgba(24,54,69,.025)}
.ppm-capital-redesign .ppm-capital-tile:before{width:3px;border-radius:14px 0 0 14px}
.ppm-capital-redesign .ppm-capital-tile-top{display:flex;gap:12px;align-items:center;color:inherit}
.ppm-capital-redesign .ppm-capital-icon{display:grid;place-items:center;flex:0 0 43px;width:43px;height:43px;border-radius:12px;background:color-mix(in srgb,var(--c) 11%,white);color:var(--c)}
.ppm-capital-redesign .ppm-capital-icon i{display:block;width:auto;height:auto;background:transparent;border-radius:0;font-size:20px}
.ppm-capital-redesign .ppm-capital-tile-label{min-width:0;flex:1}
.ppm-capital-redesign .ppm-capital-tile-label strong{display:block;font-size:13px;font-weight:800;color:#253e4b}
.ppm-capital-redesign .ppm-capital-tile-label p{font-size:10.5px;color:#85939b;margin:4px 0 0;line-height:1.5}
.ppm-capital-redesign .ppm-capital-tile-value{margin:0;text-align:right;font-size:26px;line-height:1.1;letter-spacing:-.8px;font-variant-numeric:tabular-nums;white-space:nowrap}
.ppm-capital-redesign .ppm-capital-tile-value small{display:block;margin-top:5px;font-size:10px;letter-spacing:0;color:#83929b}
.ppm-capital-score-track{height:4px;background:#eef2f5;border-radius:10px;margin:13px 0 0 55px;overflow:hidden}
.ppm-capital-score-line{display:block;width:100%;height:100%;background:linear-gradient(90deg,color-mix(in srgb,var(--c) 35%,white),var(--c));border-radius:10px;opacity:.55}
@media(max-width:650px){.ppm-capital-overview.ppm-capital-redesign{padding:13px;gap:9px}.ppm-capital-redesign .ppm-capital-tile{padding:12px}.ppm-capital-redesign .ppm-capital-tile-value{font-size:23px}.ppm-capital-redesign .ppm-capital-icon{flex-basis:38px;width:38px;height:38px}.ppm-capital-score-track{margin-left:50px}}


/* PPM Insights — compact editorial section header */
.ppm-insight-heading{position:relative;display:flex;align-items:center;gap:17px;margin:24px 0 16px;padding:20px 24px;background:linear-gradient(110deg,#ffffff 0%,#f5fbf8 100%);border:1px solid #e1ece7;border-left:4px solid #168d73;border-radius:17px;box-shadow:0 5px 20px rgba(20,65,58,.035)}
.ppm-insight-heading-icon{width:49px;height:49px;flex:none;display:grid;place-items:center;border-radius:14px;background:#e1f4ec;color:#13876b;font-size:23px}
.ppm-insight-heading-copy{flex:1;min-width:0}
.ppm-insight-heading-kicker{display:flex;align-items:center;gap:8px;font-size:10px;font-weight:800;letter-spacing:.8px;color:#12836e}
.ppm-insight-heading-kicker>span:first-child{width:7px;height:7px;border-radius:50%;background:#17a780}
.ppm-insight-heading-separator{color:#b4c7bf;font-weight:400}
.ppm-insight-heading h2{font-size:clamp(19px,1.75vw,25px);line-height:1.35;letter-spacing:-.35px;color:#173b43;font-weight:800;margin:5px 0 4px}
.ppm-insight-heading h2 em{font-style:normal;color:#13866e}
.ppm-insight-heading p{font-size:12px;line-height:1.6;color:#71868a;margin:0}
.ppm-insight-heading-tag{display:inline-flex;align-items:center;gap:7px;white-space:nowrap;align-self:center;border-radius:100px;padding:8px 13px;border:1px solid #d5e9df;background:#fff;color:#317966;font-size:11px;font-weight:700}
@media(max-width:700px){.ppm-insight-heading{padding:17px;gap:12px;align-items:flex-start;flex-wrap:wrap}.ppm-insight-heading-icon{width:42px;height:42px;font-size:20px}.ppm-insight-heading-tag{margin-left:54px}.ppm-insight-heading h2{font-size:19px}}
</style>
</head>

<body>

@php
// =========================================================
// ปีข้อมูลอัตโนมัติ
// =========================================================

// ปีเริ่มต้นของข้อมูลในระบบ
$startYear = 2564;

// ปีปัจจุบัน พ.ศ.
$currentYear = (int) date('Y') + 543;

// สร้างรายการปีอัตโนมัติ ตั้งแต่ปีเริ่มต้นถึงปีปัจจุบัน
$YEAR_OPTIONS = array_merge(
    ['all'],
    array_map('strval', range($startYear, $currentYear))
);

// รับค่าปีจาก URL
$year = (string) request('year', 'all');

// ถ้าปีที่ส่งมาไม่อยู่ในรายการ ให้กลับเป็น "ทั้งหมด"
if (!in_array($year, $YEAR_OPTIONS, true)) {
    $year = 'all';
}

// ข้อความปีที่ใช้แสดงบน Dashboard
$yearLabel = ($year === 'all')
    ? $startYear . '–' . $currentYear
    : $year;

$view = $view ?? request('view', 'district');

$districtList = $districtList ?? [
    'เมืองพัทลุง','กงหรา','เขาชัยสน','ควนขนุน','ตะโหมด','บางแก้ว',
    'ปากพะยูน','ศรีบรรพต','ป่าบอน','ป่าพะยอม','ศรีนครินทร์'
];

$district    = $district ?? request('district','');
$subdistrict = $subdistrict ?? request('subdistrict','');
$human_Sex   = $human_Sex ?? request('human_Sex','');
$age_range   = $age_range ?? request('age_range','');

$AGE_RANGES = $AGE_RANGES ?? [
    ''=>'อายุ: ทั้งหมด',
    '0-15'=>'0–15 ปี',
    '16-28'=>'16–28 ปี',
    '29-44'=>'29–44 ปี',
    '45-59'=>'45–59 ปี',
    '60-78'=>'60–78 ปี',
    '79-97'=>'79–97 ปี',
    '98+'=>'98 ปีขึ้นไป',
];

$subdistrictList = $subdistrictList ?? collect([]);

$totalHouseholds = $totalHouseholds ?? 0;
$totalMembers = $totalMembers ?? 0;
$poorHouseholds = $poorHouseholds ?? 0;

// PPPConnext API: ใช้เฉพาะ KPI ที่ API รองรับ และเฉพาะตัวกรองปี/ภาพรวมจังหวัด
// API นี้ไม่ได้รับตัวกรองตำบล เพศ หรือช่วงอายุ จึงไม่ใช้แทนผลลัพธ์ที่กรองละเอียด
$ppmApiKpi = false;
$ppmApiDistricts = null;
$ppmApiError = null;
$ppmCanUseApiKpi = $district === '' && $subdistrict === '' && $human_Sex === '' && $age_range === '';
if ($ppmCanUseApiKpi) {
    $ppmBase = rtrim((string) config('services.pppconnext.base_url', ''), '/');
    $ppmToken = (string) config('services.pppconnext.token', '');
    if ($ppmBase !== '' && $ppmToken !== '') {
        try {
            $ppmResponse = \Illuminate\Support\Facades\Http::withToken($ppmToken)
                ->acceptJson()->timeout(15)->get($ppmBase . '/api/open/report-family/summary.php', [
                    'province_code' => '93', 'year' => $year,
                ]);
            $ppmPayload = $ppmResponse->successful() ? $ppmResponse->json() : null;
            $ppmCards = data_get($ppmPayload, 'data.cards', []);
            if (is_array($ppmPayload) && ($ppmPayload['success'] ?? false)
                && is_array($ppmCards) && is_numeric($ppmCards['family_count'] ?? null)
                && is_numeric($ppmCards['person_count'] ?? null)) {
                $totalHouseholds = (int) $ppmCards['family_count'];
                $totalMembers = (int) $ppmCards['person_count'];
                $ppmApiKpi = true;
                $ppmRows = data_get($ppmPayload, 'data.items', []);
                if (is_array($ppmRows)) {
                    $ppmApiDistricts = count(array_unique(array_filter(array_map(
                        fn($r) => (string) ($r['district_id'] ?? ''), $ppmRows
                    ))));
                }
            } else {
                $ppmApiError = 'API ไม่ส่งยอดครัวเรือน/สมาชิกที่ตรวจสอบได้';
            }
        } catch (\Throwable $e) {
            $ppmApiError = 'เชื่อมต่อ PPPConnext API ไม่สำเร็จ';
        }
    } else {
        $ppmApiError = 'ยังไม่ได้ตั้งค่า PPPConnext API';
    }
}


// รายงานเปรียบเทียบทุนดำรงชีพ 5 มิติ (ข้อมูลจังหวัดจาก API)
$ppmCompareYear = $year === 'all' ? (string) $currentYear : $year;
$ppmCompare = [];
$ppmCompareError = null;
$ppmCompareAvailable = false;
$ppmCompareScopeOk = $district === '' && $subdistrict === '' && $human_Sex === '' && $age_range === '';
if ($ppmCompareScopeOk) {
    $ppmCompareBase = rtrim((string) config('services.pppconnext.base_url', ''), '/');
    $ppmCompareToken = (string) config('services.pppconnext.token', '');
    if ($ppmCompareBase !== '' && $ppmCompareToken !== '') {
        try {
            $ppmCompare = \Illuminate\Support\Facades\Cache::remember(
                'ppm_five_dimensions_compare_93_' . $ppmCompareYear,
                now()->addMinutes(10),
                function () use ($ppmCompareBase, $ppmCompareToken, $ppmCompareYear) {
                    $response = \Illuminate\Support\Facades\Http::withToken($ppmCompareToken)
                        ->acceptJson()->timeout(25)->get(
                            $ppmCompareBase . '/api/open/report-five-dimensions-compare/summary.php',
                            ['province_code' => '93', 'year' => $ppmCompareYear]
                        );
                    if (!$response->successful()) {
                        throw new \RuntimeException('HTTP ' . $response->status());
                    }
                    $payload = $response->json();
                    if (!is_array($payload) || !($payload['success'] ?? false)) {
                        throw new \RuntimeException('API ส่งผลลัพธ์ไม่สำเร็จ');
                    }
                    return (array) ($payload['data'] ?? []);
                }
            );
            $ppmCompareAvailable = true;
        } catch (\Throwable $e) {
            $ppmCompareError = 'ไม่สามารถดึงรายงานเปรียบเทียบทุน 5 มิติได้';
        }
    } else {
        $ppmCompareError = 'ยังไม่ได้กำหนดค่าการเชื่อมต่อ API';
    }
}
$ppmCompareCards = (array) ($ppmCompare['summary'] ?? []);
$ppmCompareYears = (array) ($ppmCompare['series_year'] ?? []);
$ppmCompareSurveys = (array) ($ppmCompare['series_survey'] ?? []);
$ppmCompareActiveYear = (string) ($ppmCompare['survey_year'] ?? $ppmCompareYear);
$ppmCompareKeyMap = ['human'=>'ch1','physical'=>'ch2','financial'=>'ch3','natural'=>'ch4','social'=>'ch5'];
$ppmCompareRadar = array_map(
    fn($key) => is_numeric($ppmCompareCards['avg_'.$key] ?? null) ? (float) $ppmCompareCards['avg_'.$key] : null,
    array_values($ppmCompareKeyMap)
);
$ppmCompareRadarForChart = ($ppmCompareScopeOk && $ppmCompareAvailable) ? $ppmCompareRadar : [null, null, null, null, null];
$ppmCompareDims = [
    'ch1' => 'ทุนมนุษย์',
    'ch2' => 'ทุนกายภาพ',
    'ch3' => 'ทุนเศรษฐกิจ',
    'ch4' => 'ทุนธรรมชาติ',
    'ch5' => 'ทุนทางสังคม',
];

$welfareTotal = $welfareTotal ?? 0;

$welfareReceived = $welfareReceived ?? 0;

$welfareNotReceived = $welfareNotReceived ?? 0;

$sexCounts = $sexCounts ?? ['ชาย'=>0,'หญิง'=>0];
$sexTotal = ($sexCounts['ชาย'] ?? 0) + ($sexCounts['หญิง'] ?? 0);

$poorPercent = $totalHouseholds > 0 ? round(($poorHouseholds / $totalHouseholds) * 100) : 0;
$femalePercent = $sexTotal > 0 ? round((($sexCounts['หญิง'] ?? 0) / $sexTotal) * 100) : 0;

$labels = $labels ?? [];
$datasets = $datasets ?? [];

$capSummary = $capSummary ?? [
    'human'=>0,
    'physical'=>0,
    'financial'=>0,
    'natural'=>0,
    'social'=>0,
];

$capStd = $capStd ?? [
    'human'=>0,
    'physical'=>0,
    'financial'=>0,
    'natural'=>0,
    'social'=>0,
];

$capRadarSafe = $capRadar ?? [
    (float)($capSummary['human'] ?? 0),
    (float)($capSummary['physical'] ?? 0),
    (float)($capSummary['financial'] ?? 0),
    (float)($capSummary['natural'] ?? 0),
    (float)($capSummary['social'] ?? 0),
];

$capRadarStdSafe = $capRadarStd ?? [
    (float)($capStd['human'] ?? 0),
    (float)($capStd['physical'] ?? 0),
    (float)($capStd['financial'] ?? 0),
    (float)($capStd['natural'] ?? 0),
    (float)($capStd['social'] ?? 0),
];

$baseParams = [
    'year'=>$year,
    'district'=>$district,
    'subdistrict'=>$subdistrict,
    'human_Sex'=>$human_Sex,
    'age_range'=>$age_range,
    'view'=>$view,
];

$sexCountsSafe = $sexCounts;
$ageGroupsSafe = $ageGroups ?? ['0–14 ปี'=>0, '15–59 ปี'=>0, '60 ปีขึ้นไป'=>0, 'ไม่ระบุอายุ'=>0];
@endphp

@include('layouts.topbar')

<div class="dashboard-page">

    <section class="hero">
        <div class="d-flex flex-wrap justify-content-between gap-3 align-items-center">
            <div>
                <h1>Dashboard ภาพรวมสถานการณ์ความยากจนจังหวัดพัทลุง</h1>
                <p>
                    สำรวจข้อมูลประชาชน ครัวเรือน สุขภาพ สวัสดิการ และทุนครัวเรือน 5 ด้าน
                    สำหรับสนับสนุนการวิเคราะห์ข้อมูลเชิงพื้นที่และการตัดสินใจ
                </p>
            </div>
            <div class="text-end">
                <div style="font-size:13px;opacity:.8;">ปีข้อมูล</div>
                <div style="font-size:30px;font-weight:800;">{{ $yearLabel }}</div>
            </div>
        </div>
    </section>

    <nav class="ppm-quick-nav" aria-label="ทางลัดส่วนข้อมูล">
        <a href="#ppm-overview"><i class="bi bi-map"></i> ภาพรวมพื้นที่</a>
        <a href="#ppm-five-analysis"><i class="bi bi-pentagon"></i> วิเคราะห์ทุน 5 มิติ</a>
        <a href="#ppm-population"><i class="bi bi-graph-up-arrow"></i> ข้อมูลประชากร</a>
    </nav>

    <section class="filter-card">
        <div class="row g-3">

            <div class="col-12 col-md-2">
                <div class="dropdown">
                    <button class="btn btn-outline-success w-100 filter-btn dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-calendar2-week me-1"></i> ปี {{ $yearLabel }}
                    </button>
                    <ul class="dropdown-menu w-100">
                        @foreach($YEAR_OPTIONS as $y)
                            @php
                                $yLabel = ($y === 'all')
                                    ? $startYear . '–' . $currentYear
                                    : $y;
                            @endphp
                            <li>
                                <a class="dropdown-item {{ $year === $y ? 'active' : '' }}"
                                   href="{{ route('dashboard', array_filter(array_merge($baseParams, ['year'=>$y,'subdistrict'=>'']))) }}">
                                    {{ $yLabel }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="col-12 col-md-3">
                <div class="dropdown">
                    <button class="btn btn-success w-100 filter-btn dropdown-toggle"
                            style="background:#0B7F6F;border-color:#0B7F6F;"
                            data-bs-toggle="dropdown"
                            data-bs-auto-close="outside">
                        <i class="bi bi-geo-alt-fill me-1"></i>
                        {{ $district ? 'อ.'.$district : 'เลือกอำเภอ' }}
                    </button>
                    <ul class="dropdown-menu w-100 dropdown-menu-scrollable">
                        @foreach($districtList as $d)
                            <li>
                                <a class="dropdown-item"
                                   href="{{ route('dashboard', array_filter(array_merge($baseParams, ['district'=>$d,'subdistrict'=>'']))) }}">
                                    อ.{{ $d }}
                                </a>
                            </li>
                        @endforeach
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger"
                               href="{{ route('dashboard', array_filter(array_merge($baseParams, ['district'=>'','subdistrict'=>'']))) }}">
                                ล้างอำเภอ
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-12 col-md-3">
                <div class="dropdown">
                    <button class="btn btn-outline-success w-100 filter-btn dropdown-toggle"
                            data-bs-toggle="dropdown"
                            data-bs-auto-close="outside"
                            @if(empty($district)) disabled @endif>
                        <i class="bi bi-pin-map-fill me-1"></i>
                        {{ $subdistrict ? 'ต.'.$subdistrict : 'เลือกตำบล' }}
                    </button>
                    <ul class="dropdown-menu w-100 dropdown-menu-scrollable">
                        @if(empty($district))
                            <li><span class="dropdown-item text-muted">กรุณาเลือกอำเภอก่อน</span></li>
                        @else
                            <li>
                                <a class="dropdown-item text-danger"
                                   href="{{ route('dashboard', array_filter(array_merge($baseParams, ['subdistrict'=>'']))) }}">
                                    ล้างตำบล
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            @foreach($subdistrictList as $sd)
                                <li>
                                    <a class="dropdown-item {{ $subdistrict===$sd ? 'active' : '' }}"
                                       href="{{ route('dashboard', array_filter(array_merge($baseParams, ['subdistrict'=>$sd]))) }}">
                                        ต.{{ $sd }}
                                    </a>
                                </li>
                            @endforeach
                        @endif
                    </ul>
                </div>
            </div>

            <div class="col-12 col-md-2">
                <div class="dropdown">
                    <button class="btn btn-outline-info w-100 filter-btn dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-gender-ambiguous me-1"></i>
                        {{ $human_Sex ? 'เพศ: '.$human_Sex : 'เพศทั้งหมด' }}
                    </button>
                    <ul class="dropdown-menu w-100">
                        <li><a class="dropdown-item" href="{{ route('dashboard', array_filter(array_merge($baseParams, ['human_Sex'=>'']))) }}">ทั้งหมด</a></li>
                        <li><a class="dropdown-item" href="{{ route('dashboard', array_filter(array_merge($baseParams, ['human_Sex'=>'ชาย']))) }}">ชาย</a></li>
                        <li><a class="dropdown-item" href="{{ route('dashboard', array_filter(array_merge($baseParams, ['human_Sex'=>'หญิง']))) }}">หญิง</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-12 col-md-2">
                <div class="dropdown">
                    <button class="btn btn-outline-warning w-100 filter-btn dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-hourglass-split me-1"></i>
                        {{ $age_range ? ($AGE_RANGES[$age_range] ?? $age_range) : 'อายุทั้งหมด' }}
                    </button>
                    <ul class="dropdown-menu w-100 dropdown-menu-scrollable">
                        @foreach($AGE_RANGES as $key => $label)
                            <li>
                                <a class="dropdown-item {{ $age_range===$key ? 'active' : '' }}"
                                   href="{{ route('dashboard', array_filter(array_merge($baseParams, ['age_range'=>$key]))) }}">
                                    {{ $label }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="col-12">
                <div class="d-flex flex-wrap gap-2">
                    <span class="active-chip"><i class="bi bi-calendar2-week text-success"></i> {{ $yearLabel }}</span>
                    <span class="active-chip"><i class="bi bi-geo-alt-fill text-success"></i> {{ $district ? 'อ.'.$district : 'ทุกอำเภอ' }}</span>
                    <span class="active-chip"><i class="bi bi-pin-map-fill text-success"></i> {{ $subdistrict ? 'ต.'.$subdistrict : 'ทุกตำบล' }}</span>
                    <span class="active-chip"><i class="bi bi-gender-ambiguous text-success"></i> {{ $human_Sex ?: 'ทุกเพศ' }}</span>
                    <span class="active-chip"><i class="bi bi-hourglass-split text-success"></i> {{ $age_range ? ($AGE_RANGES[$age_range] ?? $age_range) : 'ทุกช่วงอายุ' }}</span>

                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-danger rounded-pill px-3 ms-auto">
                        <i class="bi bi-arrow-clockwise me-1"></i> ล้างค่าทั้งหมด
                    </a>
                </div>
            </div>

        </div>
    </section>

    <section class="kpi-grid">
        <div class="kpi-card"><div class="kpi-icon"><i class="bi bi-house-door-fill"></i></div><div class="kpi-copy"><div class="kpi-value countup" data-count="{{ $totalHouseholds }}">0</div><div class="kpi-label">จำนวนครัวเรือน </div></div></div>
        <div class="kpi-card"><div class="kpi-icon"><i class="bi bi-people-fill"></i></div><div class="kpi-copy"><div class="kpi-value countup" data-count="{{ $totalMembers }}">0</div><div class="kpi-label">จำนวนสมาชิก </div></div></div>
        <div class="kpi-card"><div class="kpi-icon"><i class="bi bi-map-fill"></i></div><div class="kpi-copy"><div class="kpi-value">{{ $totalDistricts === null ? "—" : number_format($totalDistricts) }}</div><div class="kpi-label">อำเภอที่มีข้อมูลตามตัวกรอง</div></div></div>
        <div class="kpi-card"><div class="kpi-icon"><i class="bi bi-geo-alt-fill"></i></div><div class="kpi-copy"><div class="kpi-value">{{ $totalSubdistricts === null ? "—" : number_format($totalSubdistricts) }}</div><div class="kpi-label">ตำบลที่มีข้อมูลตามตัวกรอง</div></div></div>
    </section>
    @if($ppmCanUseApiKpi && !$ppmApiKpi)
        <div class="alert alert-warning mt-2" role="status">ข้อมูลสรุปยังใช้ฐานข้อมูลเดิม เนื่องจาก {{ $ppmApiError ?? 'API ไม่พร้อมใช้งาน' }} — ไม่ได้ยืนยันว่าตรงกับ PPPConnext</div>
    @endif
    @php
      // พิกัดศูนย์กลางตำบลจาก PPAOS93.dbo.tambon (ไม่ใช่จุดครัวเรือนหรือเส้นขอบเขต)
      $ppmTambonPoints = [];
      $ppmTambonMapError = null;
      $ppmDistrictNames = [
        '9301'=>'เมืองพัทลุง','9302'=>'กงหรา','9303'=>'เขาชัยสน',
        '9304'=>'ตะโหมด','9305'=>'ควนขนุน','9306'=>'ปากพะยูน',
        '9307'=>'ศรีบรรพต','9308'=>'ป่าบอน','9309'=>'บางแก้ว',
        '9310'=>'ป่าพะยอม','9311'=>'ศรีนครินทร์',
      ];
      try {
        $ppmTambonRows = \Illuminate\Support\Facades\DB::connection('sqlsrv')
          ->table('PPAOS93.dbo.tambon')
          ->select('tambon_id','province_id','district_id','tambon_name_thai','lat','lng')
          ->where('province_id',93)
          ->whereNotNull('lat')->whereNotNull('lng')
          ->get();
        foreach ($ppmTambonRows as $pt) {
          $lat = (float) $pt->lat;
          $lng = (float) $pt->lng;
          if (!is_finite($lat) || !is_finite($lng) || $lat < 6.5 || $lat > 8.5 || $lng < 99 || $lng > 101.5) continue;
          $districtCode = trim((string)$pt->district_id);
          $districtCode = strlen($districtCode) > 4 ? substr($districtCode,0,4) : str_pad($districtCode,4,'0',STR_PAD_LEFT);
          $districtName = $ppmDistrictNames[$districtCode] ?? 'อำเภอรหัส '.$districtCode;
          $ppmTambonPoints[] = [
            'id'=>(string)$pt->tambon_id,
            'district_code'=>$districtCode,
            'district'=>$districtName,
            'tambon'=>(string)$pt->tambon_name_thai,
            'lat'=>$lat,'lng'=>$lng,
          ];
        }
      } catch (\Throwable $e) {
        $ppmTambonMapError = 'ไม่สามารถโหลดพิกัดตำบลจากฐานข้อมูลได้ กรุณาตรวจสอบการเชื่อมต่อ SQL Server และสิทธิ์อ่านตาราง tambon';
      }
    @endphp
    {{-- ภาพรวมแผนที่และข้อมูลตามตัวกรอง (ไม่มีพิกัดรายบุคคลในหน้า Dashboard) --}}
    <section class="reference-layout" id="ppm-overview">
      <div class="reference-panel">
        <div class="reference-panel-head"><h2><i class="bi bi-map-fill me-2"></i>สำรวจพื้นที่จังหวัดพัทลุง</h2><span class="ref-tag"><i class="bi bi-geo-alt-fill me-1"></i>แผนที่จังหวัดพัทลุง</span></div>
        <div class="ppm-map-wrap">
          <div id="ppmProvinceMap" aria-label="แผนที่จังหวัดพัทลุง"></div>
          <div class="ppm-map-floating"><span class="ppm-map-dot"></span><div><strong>PHATTHALUNG</strong><small>แผนที่จังหวัดพัทลุง · ภาคใต้</small></div></div>
          <div class="ppm-map-actions"><button type="button" id="ppmMapReset" title="กลับไปยังจังหวัดพัทลุง"><i class="bi bi-crosshair"></i> กลับสู่จังหวัด</button></div>
          <div class="ppm-map-filter">
            <label for="ppmMapDistrict">เลือกอำเภอ</label>
            <select id="ppmMapDistrict" aria-label="เลือกอำเภอบนแผนที่"><option value="">ทุกอำเภอ</option></select>
            <label for="ppmMapTambon">เลือกตำบล</label>
            <select id="ppmMapTambon" aria-label="เลือกตำบลบนแผนที่"><option value="">ทุกตำบล</option></select>
            <div id="ppmMapPointCount" class="ppm-map-count">กำลังโหลดจุดตำบล...</div>
          </div>
        </div>
        @if($ppmTambonMapError)<div class="alert alert-warning mx-3 mt-2 mb-0">{{ $ppmTambonMapError }}</div>@endif
        <div class="map-help"><i class="bi bi-info-circle me-1"></i>แสดงภาพถ่ายดาวเทียมพร้อมจุดตำบลจากฐานข้อมูล • แสดงเส้นแบ่งเขต 11 อำเภอและ 65 ตำบลจากข้อมูล GeoJSON • จุดไม่ใช่ตำแหน่งครัวเรือน</div>
      </div>
      <div class="reference-panel ppm-overview-panel">
        <div class="reference-panel-head">
          <div>
            <h2><i class="bi bi-grid-1x2-fill me-2"></i>ภาพรวมสถานการณ์ทุนดำรงชีพ 5 มิติ</h2>
            <div class="ppm-overview-subtitle">จังหวัดพัทลุง • คะแนนเฉลี่ยจากรายงานเปรียบเทียบทุน 5 มิติ (ระดับจังหวัด)</div>
          </div>
          <span class="ref-tag">ปี {{ $ppmCompareActiveYear }}</span>
        </div>
        @php
          $capitalItems = [
            'human'=>['ทุนมนุษย์','bi-people-fill','การศึกษา ทักษะ และศักยภาพสมาชิก'],
            'physical'=>['ทุนกายภาพ','bi-house-door-fill','ที่อยู่อาศัยและสาธารณูปโภค'],
            'financial'=>['ทุนทางเศรษฐกิจ','bi-wallet2','รายได้ อาชีพ และทรัพย์สิน'],
            'natural'=>['ทุนธรรมชาติ','bi-tree-fill','ที่ดินและทรัพยากรธรรมชาติ'],
            'social'=>['ทุนทางสังคม','bi-people-fill','การรวมกลุ่มและการช่วยเหลือกัน'],
          ];
          $hasCapitalScores = $ppmCompareScopeOk && $ppmCompareAvailable;
        @endphp
        @if(!$ppmCompareScopeOk)
          <div class="alert alert-info m-3">ข้อมูลภาพรวมนี้เป็นระดับจังหวัด กรุณาล้างตัวกรองอำเภอ ตำบล เพศ และอายุ เพื่อให้คะแนนตรงกับรายงานเปรียบเทียบ</div>
        @elseif(!$ppmCompareAvailable)
          <div class="alert alert-warning m-3">{{ $ppmCompareError ?? 'ยังไม่สามารถดึงข้อมูลทุน 5 มิติได้' }}</div>
        @endif
        <div class="ppm-capital-overview ppm-capital-redesign">
          <div class="ppm-capital-intro">
            <div class="ppm-capital-intro-icon"><i class="bi bi-bar-chart-steps"></i></div>
            <div><strong>ดัชนีทุนดำรงชีพ</strong><span>เปรียบเทียบคะแนนเฉลี่ยทั้ง 5 มิติในปีที่เลือก</span></div>
            <span class="ppm-capital-intro-count">05 <small>มิติ</small></span>
          </div>
          @foreach($capitalItems as $key => $info)
            @php
              $capitalScore = $hasCapitalScores ? ($ppmCompareCards['avg_'.($ppmCompareKeyMap[$key] ?? '')] ?? null) : null;
              $capitalValid = is_numeric($capitalScore);
              $capitalNumber = $capitalValid ? (float)$capitalScore : null;
            @endphp
            <div class="ppm-capital-tile {{ $key }}">
              <div class="ppm-capital-tile-top">
                <span class="ppm-capital-icon"><i class="bi {{ $info[1] }}"></i></span>
                <div class="ppm-capital-tile-label"><strong>{{ $info[0] }}</strong><p>{{ $info[2] }}</p></div>
                <div class="ppm-capital-tile-value">{{ $capitalValid ? number_format($capitalNumber, 2) : '—' }}<small>คะแนนเฉลี่ย</small></div>
              </div>
              <div class="ppm-capital-score-track"><span class="ppm-capital-score-line"></span></div>
            </div>
          @endforeach
        </div>
        <div class="ppm-overview-note">
          <i class="bi bi-info-circle me-1"></i> คะแนนเฉลี่ยจาก API เดียวกับตารางเปรียบเทียบด้านล่าง • ไม่ใช่จำนวนครัวเรือน
          <a class="ppm-overview-report" href="{{ \Illuminate\Support\Facades\Route::has('ppm.poverty.five-dimensions') ? route('ppm.poverty.five-dimensions', ['year'=>$year]) : url('/ppm/poverty/five-dimensions?year='.urlencode($year)) }}">ดูรายงานรายละเอียด <i class="bi bi-arrow-up-right"></i></a>
        </div>
      </div>
    </section>


    <div class="ppm-insight-heading">
      <div class="ppm-insight-heading-icon"><i class="bi bi-graph-up-arrow"></i></div>
      <div class="ppm-insight-heading-copy">
        <div class="ppm-insight-heading-kicker"><span></span> PPM INSIGHTS <span class="ppm-insight-heading-separator">/</span> ข้อมูลเพื่อการตัดสินใจ</div>
        <h2>วิเคราะห์ข้อมูลเชิงลึก <em>จังหวัดพัทลุง</em></h2>
        <p>เจาะลึกทุนดำรงชีพ 5 มิติ พร้อมเปรียบเทียบข้อมูลรายปีเพื่อสนับสนุนการวางแผนพัฒนาพื้นที่</p>
      </div>
      <span class="ppm-insight-heading-tag"><i class="bi bi-geo-alt"></i> ภาพรวมระดับจังหวัด</span>
    </div>

    <section class="ppm-capital-analysis" id="ppm-five-analysis">
      <div class="panel">
        <div class="panel-head"><div><h3 class="panel-title">ดัชนีทุนดำรงชีพ 5 มิติ</h3><div class="panel-sub">กราฟคะแนนเฉลี่ยทุน 5 มิติจากรายงานเปรียบเทียบ (API)</div></div><i class="bi bi-pentagon text-success fs-4"></i></div>
        <div class="panel-body">
          <div class="ppm-analysis-radar"><canvas id="capitalsRadarOverview"></canvas></div>
          <div class="ppm-capital-mini-grid">
            @foreach($capitalItems as $key=>$info)
              <div class="ppm-capital-mini {{ $key }}"><span>{{ $info[0] }}</span><strong>{{ $hasCapitalScores && is_numeric($ppmCompareCards['avg_'.($ppmCompareKeyMap[$key] ?? '')] ?? null) ? number_format((float)$ppmCompareCards['avg_'.$ppmCompareKeyMap[$key]],2) : '—' }}</strong><small>ค่าเฉลี่ยจาก API</small></div>
            @endforeach
          </div>
        </div>
      </div>
      <div class="panel">
        <div class="panel-head">
          <div><h3 class="panel-title">เปรียบเทียบข้อมูลทุน 5 มิติ</h3><div class="panel-sub">ข้อมูลจังหวัดพัทลุง • ปี พ.ศ. {{ $ppmCompareActiveYear }} • แหล่งข้อมูล PPPConnext</div></div>
          <i class="bi bi-table text-success fs-4"></i>
        </div>
        <div class="panel-body">
          @if(!$ppmCompareScopeOk)
            <div class="alert alert-info mb-0">รายงานนี้เป็นภาพรวมระดับจังหวัด ไม่รองรับตัวกรองอำเภอ ตำบล เพศ หรืออายุ กรุณาล้างตัวกรองเหล่านั้นเพื่อดูข้อมูล</div>
          @elseif(!$ppmCompareAvailable)
            <div class="alert alert-warning mb-0">{{ $ppmCompareError ?? 'ยังไม่มีข้อมูลรายงาน' }}</div>
          @else
            <div class="ppm-compare-summary">
              <div class="ppm-compare-total"><span>ครัวเรือนที่ใช้วิเคราะห์</span><strong>{{ is_numeric($ppmCompareCards['family_count'] ?? null) ? number_format((float)$ppmCompareCards['family_count']) : '—' }}</strong><small>ครัวเรือน</small></div>
              @foreach($ppmCompareDims as $dim => $dimLabel)
                <div class="ppm-compare-score"><span>{{ $dimLabel }}</span><strong>{{ is_numeric($ppmCompareCards['avg_'.$dim] ?? null) ? number_format((float)$ppmCompareCards['avg_'.$dim],2) : '—' }}</strong></div>
              @endforeach
            </div>
            <h4 class="ppm-compare-heading"><i class="bi bi-calendar3 me-1"></i> เปรียบเทียบย้อนหลัง 3 ปี</h4>
            <div class="table-responsive">
              <table class="table table-bordered table-striped align-middle ppm-capital-table ppm-compare-table">
                <thead><tr><th>ปีสำรวจ</th><th class="text-end">ครัวเรือน</th>@foreach($ppmCompareDims as $dimLabel)<th class="text-end">{{ $dimLabel }}</th>@endforeach</tr></thead>
                <tbody>
                  @forelse($ppmCompareYears as $item)
                    <tr>
                      <td>{{ $item['survey_year'] ?? '—' }}</td>
                      <td class="text-end">{{ is_numeric($item['family_count'] ?? null) ? number_format((float)$item['family_count']) : '—' }}</td>
                      @foreach($ppmCompareDims as $dim => $dimLabel)
                        <td class="text-end">{{ is_numeric($item[$dim] ?? null) ? number_format((float)$item[$dim],2) : '—' }}</td>
                      @endforeach
                    </tr>
                  @empty
                    <tr><td colspan="7" class="text-center text-muted">ไม่พบข้อมูลย้อนหลัง</td></tr>
                  @endforelse
                </tbody>
                @if(count($ppmCompareYears))
                  <tfoot><tr><th>ผลรวมรายการ / ค่าเฉลี่ยรายแถว</th><th class="text-end">{{ number_format(collect($ppmCompareYears)->sum(fn($r)=>(float)($r['family_count']??0))) }}</th>
                  @foreach($ppmCompareDims as $dim=>$dimLabel)
                    <th class="text-end">{{ number_format(collect($ppmCompareYears)->avg(fn($r)=>(float)($r[$dim]??0)) ?? 0,2) }}</th>
                  @endforeach
                  </tr></tfoot>
                @endif
              </table>
            </div>
            <h4 class="ppm-compare-heading"><i class="bi bi-clipboard-data me-1"></i> เปรียบเทียบตามครั้งสำรวจ ปี {{ $ppmCompareActiveYear }}</h4>
            <div class="table-responsive">
              <table class="table table-bordered table-striped align-middle ppm-capital-table ppm-compare-table">
                <thead><tr><th>ครั้งสำรวจ</th><th class="text-end">ครัวเรือน</th>@foreach($ppmCompareDims as $dimLabel)<th class="text-end">{{ $dimLabel }}</th>@endforeach</tr></thead>
                <tbody>
                  @forelse($ppmCompareSurveys as $item)
                    <tr>
                      <td>{{ $item['survey_no'] ?? '—' }}</td>
                      <td class="text-end">{{ is_numeric($item['family_count'] ?? null) ? number_format((float)$item['family_count']) : '—' }}</td>
                      @foreach($ppmCompareDims as $dim => $dimLabel)
                        <td class="text-end">{{ is_numeric($item[$dim] ?? null) ? number_format((float)$item[$dim],2) : '—' }}</td>
                      @endforeach
                    </tr>
                  @empty
                    <tr><td colspan="7" class="text-center text-muted">ไม่พบข้อมูลตามครั้งสำรวจ</td></tr>
                  @endforelse
                </tbody>
                @if(count($ppmCompareSurveys))
                  <tfoot><tr><th>ผลรวมรายการ / ค่าเฉลี่ยรายแถว</th><th class="text-end">{{ number_format(collect($ppmCompareSurveys)->sum(fn($r)=>(float)($r['family_count']??0))) }}</th>
                  @foreach($ppmCompareDims as $dim=>$dimLabel)
                    <th class="text-end">{{ number_format(collect($ppmCompareSurveys)->avg(fn($r)=>(float)($r[$dim]??0)) ?? 0,2) }}</th>
                  @endforeach
                  </tr></tfoot>
                @endif
              </table>
            </div>
            <p class="ppm-levels-note mb-0">หมายเหตุ: การ์ดสรุปและกราฟ Radar ใช้คะแนนเฉลี่ยจากรายงานเปรียบเทียบทุน 5 มิติชุดเดียวกัน</p>
          @endif
        </div>
      </div>
    </section>

    <section class="dashboard-grid" id="ppm-population">

        <div class="panel col-7x">
            <div class="panel-head">
                <div>
                    <h3 class="panel-title">สถานะสุขภาพประชากร</h3>
                    <div class="panel-sub">แสดงผลตามอำเภอ/ตำบลและตัวกรองที่เลือก</div>
                </div>
                <i class="bi bi-bar-chart-fill text-success fs-4"></i>
            </div>
            <div class="panel-body">
                <div class="chart-box">
                    <canvas id="healthChart"></canvas>
                </div>
            </div>
        </div>

        

        <div class="panel col-7x">
            <div class="panel-head">
                <div>
                    <h3 class="panel-title">จำนวนครัวเรือนรายอำเภอ</h3>
                    <div class="panel-sub">จัดอันดับจำนวนครัวเรือนตามตัวกรอง</div>
                </div>
                <i class="bi bi-building text-primary fs-4"></i>
            </div>
            <div class="panel-body">
                <div class="chart-lg">
                    <canvas id="districtHouseholdChart"></canvas>
                </div>
            </div>
        </div>

        <div class="panel col-5x">
            <div class="panel-head">
                <div>
                    <h3 class="panel-title">สถานะสวัสดิการ</h3>
                    <div class="panel-sub">ได้รับ / ไม่ได้รับสวัสดิการ</div>
                </div>
                <i class="bi bi-shield-check text-danger fs-4"></i>
            </div>
            <div class="panel-body">
                <div class="chart-lg">
                    <canvas id="welfareChart"></canvas>
                </div>
            </div>
        </div>

        <div class="panel col-12x">
          <div class="panel-head"><div><h3 class="panel-title">โครงสร้างประชากรตามช่วงอายุ</h3><div class="panel-sub">นับจากอายุที่บันทึกไว้ในฐานสมาชิก ตามตัวกรองที่เลือก</div></div><i class="bi bi-people-fill text-success fs-4"></i></div>
          <div class="panel-body"><div class="chart-box" style="height:280px;min-height:280px"><canvas id="ageChart"></canvas></div></div>
        </div>
    </section>

    <div class="footer-note">
        Phatthalung People Map • ระบบฐานข้อมูลพัทลุงโมเดล
    </div>

</div>

<script>

const overviewRadarEl = document.getElementById('capitalsRadarOverview');
if (overviewRadarEl) {
  new Chart(overviewRadarEl, {
    type:'radar',
    data:{
      labels:['ทุนมนุษย์','ทุนกายภาพ','ทุนเศรษฐกิจ','ทุนธรรมชาติ','ทุนทางสังคม'],
      datasets:[
        {label:'คะแนนเฉลี่ยจาก API',data:@json($ppmCompareRadarForChart),borderColor:'#168665',backgroundColor:'rgba(22,134,101,.17)',pointBackgroundColor:'#168665',borderWidth:3}
      ]
    },
    options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom',labels:{font:{family:'Prompt'}}}},scales:{r:{beginAtZero:true,pointLabels:{font:{family:'Prompt',size:12}}}}}
  });
}

const labelsFromServer = @json($labels ?? []);
const datasetsFromServer = @json($datasets ?? []);

const labels = Array.isArray(labelsFromServer) && labelsFromServer.length
    ? labelsFromServer
    : ['ไม่มีข้อมูล'];

const datasetsRaw = Array.isArray(datasetsFromServer)
    ? JSON.parse(JSON.stringify(datasetsFromServer))
    : [];

const labelShortMap = {
    'ปกติ':'ปกติ',
    'ป่วยเรื้อรังที่ไม่ติดเตียง (เช่น หัวใจ เบาหวาน)':'เรื้อรัง',
    'พิการพึ่งตนเองได้':'พิการ',
    'ผู้ป่วยติดเตียง/พิการพึ่งตัวเองไม่ได้':'ติดเตียง',
    'ไม่ระบุ':'ไม่ระบุ',
};

const palette = {
    'ปกติ':'#0B7F6F',
    'เรื้อรัง':'#ef4444',
    'พิการ':'#0ea5e9',
    'ติดเตียง':'#f59e0b',
    'ไม่ระบุ':'#64748b',
};

const healthDatasets = datasetsRaw.map(ds=>{
    const short = labelShortMap[ds.label] || ds.label;

    return {
        label:short,
        data:Array.isArray(ds.data) && ds.data.length
            ? ds.data.map(v=>Number(v||0))
            : labels.map(()=>0),
        backgroundColor:palette[short] ?? '#64748b',
        borderRadius:12,
        borderSkipped:false,
        barPercentage:.7,
        categoryPercentage:.55,
        maxBarThickness:34,
    };
});

new Chart(document.getElementById('healthChart'),{
    type:'bar',
    data:{
        labels,
        datasets:healthDatasets.length ? healthDatasets : [{
            label:'ไม่มีข้อมูล',
            data:labels.map(()=>0),
            backgroundColor:'#cbd5e1',
            borderRadius:12
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false,
        animation:{duration:1400,easing:'easeOutQuart'},
        plugins:{
            legend:{
                position:'bottom',
                labels:{usePointStyle:true,boxWidth:8,padding:14,font:{family:'Prompt',size:11}}
            }
        },
        scales:{
            x:{
                stacked:false,
                grid:{display:false},
                ticks:{font:{family:'Prompt'}}
            },
            y:{
                beginAtZero:true,
                grid:{color:'#edf2f7'},
                ticks:{font:{family:'Prompt'}}
            }
        }
    }
});

const householdsByDistrict = @json($householdsByDistrict ?? []);
const householdsByTambon = @json($householdsByTambon ?? []);
const districtRows = Array.isArray(householdsByDistrict)
    ? householdsByDistrict.slice(0, 12)
    : [];

new Chart(document.getElementById('districtHouseholdChart'),{
    type:'bar',
    data:{
        labels:districtRows.length ? districtRows.map(v=>v.label) : ['ไม่มีข้อมูล'],
        datasets:[{
            label:'ครัวเรือน',
            data:districtRows.length ? districtRows.map(v=>Number(v.total || 0)) : [0],
            backgroundColor:'#0ea5e9',
            borderRadius:12,
            maxBarThickness:32
        }]
    },
    options:{
        indexAxis:'y',
        responsive:true,
        maintainAspectRatio:false,
        animation:{duration:1400,easing:'easeOutQuart'},
        plugins:{
            legend:{display:false}
        },
        scales:{
            x:{
                beginAtZero:true,
                grid:{color:'#edf2f7'},
                ticks:{font:{family:'Prompt'}}
            },
            y:{
                grid:{display:false},
                ticks:{font:{family:'Prompt'}}
            }
        }
    }
});

const welfareReceived = Number(@json($welfareReceived ?? 0));
const welfareNotReceived = Number(@json($welfareNotReceived ?? 0));
const welfareSum = welfareReceived + welfareNotReceived;

new Chart(document.getElementById('welfareChart'),{
    type:'doughnut',
    data:{
        labels:welfareSum > 0 ? ['ได้รับ','ไม่ได้รับ'] : ['ไม่มีข้อมูล'],
        datasets:[{
            data:welfareSum > 0 ? [welfareReceived,welfareNotReceived] : [1],
            backgroundColor:welfareSum > 0 ? ['#0B7F6F','#ef4444'] : ['#cbd5e1'],
            borderWidth:0,
            hoverOffset:10
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false,
        cutout:'72%',
        animation:{duration:1400,easing:'easeOutQuart'},
        plugins:{
            legend:{
                position:'bottom',
                labels:{usePointStyle:true,boxWidth:8,padding:14,font:{family:'Prompt',size:11}}
            }
        }
    }
});




// โครงสร้างประชากรตามช่วงอายุ: ส่งจาก Controller โดยไม่เปิดเผยข้อมูลรายบุคคล
const ageGroups = @json($ageGroupsSafe);
const ageChartEl = document.getElementById('ageChart');
if (ageChartEl) {
  new Chart(ageChartEl, {
    type:'bar',
    data:{labels:Object.keys(ageGroups),datasets:[{label:'จำนวนสมาชิก (คน)',data:Object.values(ageGroups).map(v=>Number(v||0)),backgroundColor:['#53a7a2','#2b8b71','#db9c66','#a7b8b0'],borderRadius:10,maxBarThickness:85}]},
    options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{x:{grid:{display:false},ticks:{font:{family:'Prompt'}}},y:{beginAtZero:true,ticks:{precision:0,font:{family:'Prompt'}},grid:{color:'#edf2f0'}}}}
  });
}

// Interactive Phatthalung province map: attractive base maps and real boundary when available.
if (document.getElementById('ppmProvinceMap') && window.L) {
  const provinceCenter = [7.62, 100.08];
  const ppmMap = L.map('ppmProvinceMap', {scrollWheelZoom:false, zoomControl:false, preferCanvas:true}).setView(provinceCenter, 9);
  L.control.zoom({position:'bottomright'}).addTo(ppmMap);
  const streets = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom:19, attribution:'&copy; OpenStreetMap contributors'
  });
  const satellite = L.layerGroup([
    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
      maxZoom:19, attribution:'Tiles &copy; Esri'
    }),
    L.tileLayer('https://services.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {maxZoom:19, attribution:'Labels &copy; Esri'})
  ]);
  streets.addTo(ppmMap);
  L.control.layers({'แผนที่ถนน':streets,'ภาพถ่ายดาวเทียม':satellite}, null, {position:'topright',collapsed:false}).addTo(ppmMap);
  const provinceMarker = L.circleMarker(provinceCenter, {
    radius:7,color:'#ffffff',weight:3,fillColor:'#0c866e',fillOpacity:1
  }).addTo(ppmMap).bindPopup('<strong>จังหวัดพัทลุง</strong><br>Phatthalung, Thailand');
  let provinceOutline = null;
  let provinceBounds = null;
  const resetView = () => provinceBounds ? ppmMap.fitBounds(provinceBounds,{padding:[28,28],maxZoom:10}) : ppmMap.setView(provinceCenter,9);
  document.getElementById('ppmMapReset')?.addEventListener('click',resetView);
  // Request the actual administrative polygon from OpenStreetMap; never fabricate province borders.
  const boundaryUrl = 'https://nominatim.openstreetmap.org/search?state=Phatthalung&country=Thailand&format=jsonv2&polygon_geojson=1&limit=3';
  fetch(boundaryUrl, {headers:{'Accept':'application/json'}})
    .then(r => {if(!r.ok) throw new Error('boundary unavailable'); return r.json();})
    .then(rows => {
      const entry = rows.find(r => r.geojson && ['Polygon','MultiPolygon'].includes(r.geojson.type) && (r.addresstype==='state'||r.type==='administrative'));
      if(!entry) return;
      provinceOutline = L.geoJSON(entry.geojson, {
        style:{color:'#087b66',weight:3,opacity:1,fillColor:'#2dd4bf',fillOpacity:.10,dashArray:null}
      }).addTo(ppmMap);
      provinceBounds = provinceOutline.getBounds();
      if(provinceBounds.isValid()) resetView();
    }).catch(() => { /* Keep base map usable if boundary provider is offline. */ });
  // Render real tambon coordinates from SQL Server. These are point locations, not administrative polygons.
  const tambonPoints = @json($ppmTambonPoints);
  const districtSelect = document.getElementById('ppmMapDistrict');
  const tambonSelect = document.getElementById('ppmMapTambon');
  const pointCount = document.getElementById('ppmMapPointCount');
  ppmMap.createPane('tambonMarkers');
  ppmMap.getPane('tambonMarkers').style.zIndex = 640;
  const markerLayer = L.layerGroup().addTo(ppmMap);
  ppmMap.createPane('districtAreas');
  ppmMap.getPane('districtAreas').style.zIndex = 420;
  ppmMap.getPane('districtAreas').style.pointerEvents = 'auto';
  const districtSvgRenderer = L.svg({pane:'districtAreas',padding:0.5});
  ppmMap.createPane('districtLabels');
  ppmMap.getPane('districtLabels').style.zIndex = 650;
  ppmMap.getPane('districtLabels').style.pointerEvents = 'none';
  let districtBoundaryLayer = null;
  let districtLabelLayer = L.layerGroup().addTo(ppmMap);
  let districtGeoData = null;
  const districtColors = ['#169f88','#4d91e8','#e8a449','#9971d9','#d5787a','#36a5bb','#cf8b49','#83a852','#ac79ba','#e0ad58','#69a5a1'];
  const districtCodes = [...new Set(tambonPoints.map(p => p.district_code))].sort();
  const colorForDistrict = code => districtColors[Math.max(0,districtCodes.indexOf(code)) % districtColors.length];
  const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  districtCodes.forEach(code => {
    const p = tambonPoints.find(item => item.district_code === code);
    districtSelect.add(new Option('อ.' + p.district, code));
  });
  function updateTambonOptions() {
    const code = districtSelect.value;
    tambonSelect.innerHTML = '';
    tambonSelect.add(new Option('ทุกตำบล', ''));
    tambonPoints.filter(p => !code || p.district_code === code)
      .sort((a,b) => a.tambon.localeCompare(b.tambon,'th'))
      .forEach(p => tambonSelect.add(new Option('ต.' + p.tambon, p.id)));
  }
  function drawTambons() {
    markerLayer.clearLayers();
    const districtCode = districtSelect.value;
    const tambonId = tambonSelect.value;
    const visible = tambonPoints.filter(p => (!districtCode || p.district_code === districtCode) && (!tambonId || p.id === tambonId));
    visible.forEach(p => {
      L.circleMarker([p.lat,p.lng], {
        pane:'tambonMarkers',radius:tambonId ? 10 : 5.5, color:'#fff', weight:2,
        fillColor:colorForDistrict(p.district_code), fillOpacity:.95
      }).bindPopup('<strong>ต.' + escapeHtml(p.tambon) + '</strong><br>อ.' + escapeHtml(p.district) +
        '<br><small>พิกัด: ' + p.lat.toFixed(5) + ', ' + p.lng.toFixed(5) + '</small>').addTo(markerLayer);
    });
    pointCount.textContent = 'แสดง ' + visible.length.toLocaleString('th-TH') + ' ตำบล / ' +
      new Set(visible.map(p => p.district_code)).size.toLocaleString('th-TH') + ' อำเภอ';
    if (visible.length) {
      const bounds = L.latLngBounds(visible.map(p => [p.lat,p.lng]));
      ppmMap.fitBounds(bounds.pad(.2),{padding:[28,28],maxZoom:tambonId ? 13 : districtCode ? 11 : 10});
    }
  }
  districtSelect.addEventListener('change', () => {updateTambonOptions();drawTambons();});
  tambonSelect.addEventListener('change',drawTambons);
  updateTambonOptions();
  drawTambons();

  // Tambon polygons: load the actual public GeoJSON file (65 features).
  // District colors remain in their own lower pane; tambon lines are drawn above.
  ppmMap.createPane('tambonAreas');
  ppmMap.getPane('tambonAreas').style.zIndex = 610;
  ppmMap.getPane('tambonAreas').style.pointerEvents = 'auto';
  const tambonSvgRenderer = L.svg({pane:'tambonAreas', padding:0.5});
  let tambonBoundaryLayer = null;
  let tambonGeoData = null;

  function refreshTambonBoundary() {
    if (!tambonBoundaryLayer) return;
    const districtCode = String(districtSelect.value || '');
    // Show no tambon boundaries until a district has been selected.
    // Rebuild only the selected district's polygons (not all 65).
    const visibleFeatures = districtCode && tambonGeoData
      ? tambonGeoData.features.filter(f => String(f.properties?.district_code || '') === districtCode)
      : [];
    tambonBoundaryLayer.clearLayers();
    if (visibleFeatures.length) {
      tambonBoundaryLayer.addData({type:'FeatureCollection', features:visibleFeatures});
    }
    const chosen = tambonPoints.find(p => String(p.id) === String(tambonSelect.value));
    tambonBoundaryLayer.eachLayer(layer => {
      const props = layer.feature.properties || {};
      const selected = chosen && String(props.district_code) === String(chosen.district_code)
        && String(props.name_th).trim() === String(chosen.tambon).trim();
      const inDistrict = !districtCode || String(props.district_code) === districtCode;
      layer.setStyle({
        color: selected ? '#e11d48' : '#ffffff',
        weight: selected ? 4.5 : 2.6,
        opacity: inDistrict ? 1 : 0.8,
        fillColor: colorForDistrict(String(props.district_code)),
        fillOpacity: selected ? 0.22 : 0,
        lineJoin: 'round'
      });
    });
    tambonBoundaryLayer.bringToFront();
  }

  districtSelect.addEventListener('change', refreshTambonBoundary);
  tambonSelect.addEventListener('change', () => {
    refreshTambonBoundary();
    const chosen = tambonPoints.find(p => String(p.id) === String(tambonSelect.value));
    if (!chosen || !tambonBoundaryLayer) return;
    tambonBoundaryLayer.eachLayer(layer => {
      const p = layer.feature.properties || {};
      if (String(p.district_code) === String(chosen.district_code) &&
          String(p.name_th).trim() === String(chosen.tambon).trim()) {
        ppmMap.fitBounds(layer.getBounds(), {padding:[24,24], maxZoom:13});
      }
    });
  });

  fetch("{{ asset('geojson/phatthalung_65_subdistricts.geojson') }}", {cache:'no-store'})
    .then(response => {
      if (!response.ok) throw new Error('GeoJSON HTTP ' + response.status);
      return response.json();
    })
    .then(data => {
      if (data.type !== 'FeatureCollection' || !Array.isArray(data.features)) {
        throw new Error('Invalid GeoJSON FeatureCollection');
      }
      tambonGeoData = data;
      tambonBoundaryLayer = L.geoJSON(tambonGeoData, {
        pane:'tambonAreas',
        renderer:tambonSvgRenderer,
        style: feature => ({
          pane:'tambonAreas', renderer:tambonSvgRenderer,
          color:'#ffffff', weight:2.6, opacity:1, fillOpacity:0
        }),
        onEachFeature:(feature, layer) => {
          const props = feature.properties || {};
          const normalizeTambonHover = v => String(v ?? '').replace(/^(อำเภอ|อ\.|ตำบล|ต\.)/g, '').replace(/\s+/g, '').trim();
          const parentDistrict = tambonPoints.find(p => String(p.district_code) === String(props.district_code))?.district || '';
          const matchedTambon = (Array.isArray(householdsByTambon) ? householdsByTambon : []).find(r =>
            normalizeTambonHover(r.district) === normalizeTambonHover(parentDistrict) &&
            normalizeTambonHover(r.tambon) === normalizeTambonHover(props.name_th)
          );
          const fmtTambon = value => value != null && Number.isFinite(Number(value)) ? Number(value).toLocaleString('th-TH') : '—';
          const tambonHoverHtml = `<div class="ppm-hover-title">📍 ต.${escapeHtml(props.name_th || '')}</div>
            <div class="ppm-hover-row"><span class="ppm-hover-muted">🏠 ครัวเรือน</span><strong>${fmtTambon(matchedTambon?.total)}</strong></div>
            <div class="ppm-hover-row"><span class="ppm-hover-muted">👥 สมาชิก</span><strong>${fmtTambon(matchedTambon?.members)}</strong></div>`;
          layer.bindTooltip(tambonHoverHtml, {sticky:true, direction:'top', offset:[0,-12], opacity:1, className:'ppm-district-tooltip'});
          layer.on('mouseover', () => {layer.setStyle({color:'#f59e0b',weight:4});layer.bringToFront();});
          layer.on('mouseout', refreshTambonBoundary);
          layer.on('click', () => {
            districtSelect.value = String(props.district_code || '');
            updateTambonOptions();
            const match = tambonPoints.find(p => String(p.district_code) === String(props.district_code)
              && String(p.tambon).trim() === String(props.name_th).trim());
            tambonSelect.value = match ? match.id : '';
            drawTambons();
            refreshTambonBoundary();
            ppmMap.fitBounds(layer.getBounds(), {padding:[24,24],maxZoom:13});
          });
        }
      }).addTo(ppmMap);
      refreshTambonBoundary();
      const count = tambonGeoData.features.length;
      console.info('PPM Tambon GeoJSON loaded:', count, 'features; shown after district selection');
      if (count !== 65) console.warn('Expected 65 tambons, got', count);
    })
    .catch(error => {
      console.error('PPM Tambon polygons load error:', error);
      pointCount.textContent += ' • โหลดขอบเขตตำบลไม่สำเร็จ';
    });

  // Administrative district polygons from geoBoundaries ADM2. If unavailable,
  // keep the original, correctly located tambon point layer.
  const districtNameLookup = {
    'mueang phatthalung':'เมืองพัทลุง','kong ra':'กงหรา','khao chaison':'เขาชัยสน',
    'tamot':'ตะโหมด','khuan khanun':'ควนขนุน','pak phayun':'ปากพะยูน',
    'si banphot':'ศรีบรรพต','pa bon':'ป่าบอน','bang kaeo':'บางแก้ว',
    'pa phayom':'ป่าพะยอม','srinagarindra':'ศรีนครินทร์'
  };
  const normalizeDistrict = name => String(name || '').toLowerCase().replace(/^amphoe\s*/,'').trim();
  const districtColorByName = name => {
    const target = normalizeDistrict(name);
    const idx = Object.keys(districtNameLookup).findIndex(k => k === target || target.includes(k) || k.includes(target));
    return districtColors[(idx >= 0 ? idx : 0) % districtColors.length];
  };
  // Use only district-specific statistics already supplied to this dashboard.
  const hoverDistrictStats = Array.isArray(householdsByDistrict) ? householdsByDistrict : [];
  const normalizeHoverName = v => String(v ?? '').replace(/^อำเภอ|^อ\./g,'').replace(/\s+/g,'').trim();
  const districtHoverHtml = label => {
    const match = hoverDistrictStats.find(r => normalizeHoverName(r.label ?? r.district ?? r.name) === normalizeHoverName(label));
    const household = match && Number.isFinite(Number(match.total)) ? Number(match.total).toLocaleString('th-TH') : '—';
    // Do not substitute province-wide values for district member counts or scores.
    const members = match && match.members != null && Number.isFinite(Number(match.members)) ? Number(match.members).toLocaleString('th-TH') : '—';
    const scoreRaw = match?.avg_score ?? match?.average_score ?? null;
    const score = scoreRaw != null && Number.isFinite(Number(scoreRaw)) ? Number(scoreRaw).toFixed(2) : '—';
    
return `<div class="ppm-hover-title">📍 อ.${escapeHtml(label)}</div>
  <div class="ppm-hover-row">
    <span class="ppm-hover-muted">🏠 ครัวเรือน</span>
    <strong>${household}</strong>
  </div>
  <div class="ppm-hover-row">
    <span class="ppm-hover-muted">👥 สมาชิก</span>
    <strong>${members}</strong>
  </div>`;
};

  const districtLabel = name => {
    const key = normalizeDistrict(name);
    return districtNameLookup[key] || name || 'อำเภอ';
  };
  function styleDistrictFeature(feature) {
    const name = feature.properties?.shapeName || feature.properties?.ADM2_EN || feature.properties?.name || '';
    return {renderer:districtSvgRenderer,pane:'districtAreas',color:'#153f38',weight:3.2,opacity:1,fillColor:districtColorByName(name),fillOpacity:0.42,lineCap:'round',lineJoin:'round'};
  }
  function refreshDistrictPolygons() {
    if (!districtBoundaryLayer) return;
    const selectedCode = districtSelect.value;
    const selectedName = tambonPoints.find(p=>p.district_code===selectedCode)?.district;
    districtBoundaryLayer.eachLayer(layer => {
      const name = layer.feature?.properties?.shapeName || layer.feature?.properties?.ADM2_EN || '';
      const label = districtLabel(name);
      const selected = !selectedName || selectedName === label;
      layer.setStyle({...styleDistrictFeature(layer.feature),fillOpacity:selected ? .42 : .12,weight:selected ? 3.2 : 2});
      if (selected) layer.bringToFront();
    });
  }
  // Embedded GeoJSON: no separate file, external API, or asset URL required.
  const embeddedPhatthalungDistricts = {"type":"FeatureCollection","features":[{"type":"Feature","properties":{"shapeName":"Bang Kaeo","shapeISO":"","shapeID":"78962969B48542053253102","shapeGroup":"THA","shapeType":"ADM2"},"geometry":{"type":"Polygon","coordinates":[[[100.27618305600004,7.478396521000036],[100.22339341800006,7.478232900000023],[100.20662604500006,7.475488573000064],[100.19890461000006,7.476080643000046],[100.19592082800006,7.478621082000075],[100.18851794700004,7.47923593400003],[100.18049476100003,7.471822286000076],[100.18172807000008,7.469326954000053],[100.18076570800008,7.467440944000032],[100.17346050000003,7.467811052000059],[100.17360608500007,7.474326705000067],[100.17241438600007,7.474782942000047],[100.16962497100008,7.468476102000068],[100.16455473800005,7.467895325000029],[100.15466226400008,7.460804663000033],[100.15030142000006,7.460674346000076],[100.14626011200005,7.463040937000073],[100.14235368700008,7.456482159000075],[100.14403477300004,7.453523011000073],[100.13984624100004,7.446875397000042],[100.13897916200006,7.44209980100004],[100.13437842300004,7.436876102000042],[100.13458889400005,7.432893484000033],[100.12786627900005,7.429689216000043],[100.12466217900004,7.424931616000038],[100.12780141100006,7.410750714000073],[100.12418042600007,7.408768297000051],[100.12456827100004,7.406803155000034],[100.12283872700004,7.406139291000045],[100.12267993400008,7.404327428000045],[100.12089043100008,7.404895208000028],[100.11968955900005,7.401924430000065],[100.11711665300004,7.403760552000051],[100.11698592200008,7.401948614000048],[100.11503880900005,7.402559911000026],[100.11425648100004,7.400859221000076],[100.11082785100007,7.399535983000021],[100.11145085300006,7.397330310000029],[100.10909342400004,7.398301796000055],[100.10908771100009,7.39601373000005],[100.11071253700004,7.39546623800004],[100.10826646300006,7.393683372000055],[100.11012724700004,7.393128294000064],[100.11032759500006,7.391021637000051],[100.10741548900006,7.390667357000041],[100.10481844800006,7.387347788000056],[100.10063690700008,7.386480824000046],[100.10386677800005,7.385367786000074],[100.10176577500005,7.384375795000039],[100.10292731600003,7.380339697000068],[100.09878867000003,7.383319334000021],[100.10066743100003,7.378226668000025],[100.10274448600006,7.37781138500003],[100.09880240700005,7.37374998100006],[100.10169156000006,7.373569993000046],[100.10233798000007,7.368196745000034],[100.10871251000003,7.360179629000072],[100.11085472200006,7.355764295000029],[100.11623981500009,7.354453573000058],[100.13153956700006,7.359592229000043],[100.13479124600008,7.358902287000035],[100.13781810800003,7.355167265000034],[100.14803282800005,7.354884047000041],[100.15078488900008,7.352675208000051],[100.15330339200005,7.353608806000068],[100.15607561500008,7.352537143000063],[100.15603953400006,7.354897931000039],[100.15831921300008,7.355428136000057],[100.15825958100004,7.356839333000039],[100.16357401900007,7.358420088000059],[100.16252123000004,7.361511577000044],[100.16633638800005,7.362566289000029],[100.16870001800004,7.368141890000061],[100.17458594200008,7.370324960000062],[100.17910816400007,7.369836468000074],[100.18089484800004,7.377193126000066],[100.19647123700008,7.382220637000046],[100.18934038800006,7.391957438000077],[100.19138259100004,7.394391555000027],[100.22109793700008,7.402510499000073],[100.23005033900006,7.414144544000067],[100.24693273600008,7.413250389000041],[100.25859503600009,7.417233970000041],[100.28163444400008,7.437325329000032],[100.27618305600004,7.478396521000036]]]}},{"type":"Feature","properties":{"shapeName":"Khao Chaison","shapeISO":"","shapeID":"78962969B96011402806004","shapeGroup":"THA","shapeType":"ADM2"},"geometry":{"type":"Polygon","coordinates":[[[100.27618305600004,7.478396521000036],[100.27306896200008,7.496562275000031],[100.26063753900007,7.496598071000051],[100.23717696200004,7.538591283000073],[100.23331465400008,7.575677573000064],[100.16802318400005,7.572276590000058],[100.16269528200007,7.575652296000044],[100.15841548800006,7.576227446000075],[100.15709454900008,7.570577716000059],[100.12554932800003,7.561886873000049],[100.11703166400008,7.561455870000032],[100.11160111900006,7.554881263000027],[100.10280089400004,7.537195876000055],[100.09427883100005,7.536795760000075],[100.09258936000003,7.534804745000031],[100.08764165600007,7.535176580000041],[100.08505650300003,7.53230678500006],[100.08342507900005,7.527371801000072],[100.07856983600004,7.524172671000031],[100.07669708400005,7.518809880000049],[100.07654995800004,7.512117298000021],[100.07013706700008,7.504230935000066],[100.06948905500008,7.493127509000033],[100.06676788300007,7.488413023000021],[100.06118463600006,7.488722888000041],[100.05803537300005,7.486204667000038],[100.05611982500005,7.487088158000063],[100.05295914800007,7.485222928000042],[100.05024661500005,7.485984919000032],[100.04813957300007,7.483701287000031],[100.03980482700007,7.483636495000042],[100.03922222300008,7.482519058000037],[100.03720193600009,7.485254418000068],[100.03392397900006,7.483933144000048],[100.03380637100008,7.479536271000029],[100.04468793200004,7.469696300000066],[100.04509397200007,7.467136866000033],[100.03902859400006,7.461724161000063],[100.03909532100005,7.458068945000036],[100.03568959500006,7.45820315800006],[100.03318677400006,7.444798955000067],[100.02918589600006,7.444112462000021],[100.02689080400006,7.440819611000052],[100.01216805800004,7.439161881000075],[100.00880656300006,7.439273154000034],[100.00968875400008,7.433887407000043],[100.00544209200007,7.432993053000075],[100.00607790500004,7.429220895000071],[100.00396537200004,7.428401438000037],[100.00290667300004,7.425231618000055],[100.00061479100003,7.425759970000058],[99.99513657500006,7.423469641000054],[99.99401508100004,7.420230433000029],[99.99706546800007,7.401265622000039],[100.00061580100004,7.397181207000074],[100.00547502200004,7.382870001000072],[100.00103233400006,7.380141785000035],[100.00010743600006,7.377983887000028],[99.99991031400003,7.374773178000055],[100.00238807200009,7.369623012000034],[100.00143742900008,7.364415123000072],[100.00659114800004,7.364621554000053],[100.00911161500005,7.359100686000033],[100.01625690600008,7.356856351000033],[100.02715521600004,7.357532167000045],[100.03488869300008,7.363286662000064],[100.05148840100009,7.365516198000023],[100.05226104000008,7.367734298000073],[100.05600675700003,7.368418717000054],[100.05891397100004,7.371169049000059],[100.06192004700006,7.371297610000056],[100.06483266800007,7.373481078000054],[100.06478010400008,7.36804719600002],[100.07308238500008,7.365378920000069],[100.07689708300006,7.366374079000025],[100.07699643700005,7.363471504000074],[100.08515517300003,7.36262288000006],[100.08949531800005,7.367234930000052],[100.09162878100005,7.367178770000066],[100.10871251000003,7.360179629000072],[100.10233798000007,7.368196745000034],[100.10169156000006,7.373569993000046],[100.09880240700005,7.37374998100006],[100.10274448600006,7.37781138500003],[100.10066743100003,7.378226668000025],[100.09878867000003,7.383319334000021],[100.10292731600003,7.380339697000068],[100.10176577500005,7.384375795000039],[100.10386677800005,7.385367786000074],[100.10063690700008,7.386480824000046],[100.10481844800006,7.387347788000056],[100.10741548900006,7.390667357000041],[100.11032759500006,7.391021637000051],[100.11012724700004,7.393128294000064],[100.10826646300006,7.393683372000055],[100.11071253700004,7.39546623800004],[100.10908771100009,7.39601373000005],[100.10909342400004,7.398301796000055],[100.11145085300006,7.397330310000029],[100.11082785100007,7.399535983000021],[100.11425648100004,7.400859221000076],[100.11503880900005,7.402559911000026],[100.11698592200008,7.401948614000048],[100.11711665300004,7.403760552000051],[100.11968955900005,7.401924430000065],[100.12089043100008,7.404895208000028],[100.12267993400008,7.404327428000045],[100.12283872700004,7.406139291000045],[100.12456827100004,7.406803155000034],[100.12418042600007,7.408768297000051],[100.12780141100006,7.410750714000073],[100.12466217900004,7.424931616000038],[100.12786627900005,7.429689216000043],[100.13458889400005,7.432893484000033],[100.13437842300004,7.436876102000042],[100.13897916200006,7.44209980100004],[100.13984624100004,7.446875397000042],[100.14403477300004,7.453523011000073],[100.14235368700008,7.456482159000075],[100.14626011200005,7.463040937000073],[100.15030142000006,7.460674346000076],[100.15466226400008,7.460804663000033],[100.16455473800005,7.467895325000029],[100.16962497100008,7.468476102000068],[100.17241438600007,7.474782942000047],[100.17360608500007,7.474326705000067],[100.17346050000003,7.467811052000059],[100.18076570800008,7.467440944000032],[100.18172807000008,7.469326954000053],[100.18049476100003,7.471822286000076],[100.18851794700004,7.47923593400003],[100.19592082800006,7.478621082000075],[100.19890461000006,7.476080643000046],[100.20662604500006,7.475488573000064],[100.22339341800006,7.478232900000023],[100.27618305600004,7.478396521000036]]]}},{"type":"Feature","properties":{"shapeName":"Khuan Khanun","shapeISO":"","shapeID":"78962969B61181446150659","shapeGroup":"THA","shapeType":"ADM2"},"geometry":{"type":"Polygon","coordinates":[[[99.98509613100003,7.862672904000021],[99.98064427500003,7.847216968000055],[99.98863728900005,7.848143597000046],[99.98887606600005,7.846716624000067],[99.99293683700006,7.846162794000065],[99.99402224000005,7.844795308000073],[99.98970009800007,7.844121803000064],[99.99052392600004,7.833529953000038],[99.98892853800004,7.828150568000069],[99.98737820400004,7.827942820000032],[99.98788629800003,7.825561693000054],[99.98033758400004,7.801375839000059],[99.97787972600008,7.803482228000064],[99.97563658100006,7.800809627000035],[99.97574619700003,7.797867684000039],[99.96962272400003,7.797870112000055],[99.96705699600005,7.799387333000027],[99.96403996400005,7.797370003000026],[99.96055578200009,7.798915299000043],[99.95852766400009,7.802423841000063],[99.95403442800006,7.802309083000068],[99.95237946300006,7.800442332000046],[99.95058393500005,7.801743535000071],[99.94908840300008,7.799363946000028],[99.94809871600006,7.800554435000038],[99.94694752500004,7.799906824000061],[99.94337653500008,7.795719014000042],[99.93806586500006,7.794811580000044],[99.93711788500008,7.795992345000059],[99.93274745100007,7.796200574000068],[99.93122286500005,7.792607472000043],[99.93230632200004,7.792416919000061],[99.93059818200004,7.791360144000066],[99.93647172800007,7.790205714000024],[99.93882666300004,7.786088532000065],[99.93789469000006,7.782446202000074],[99.94025590600006,7.778821958000037],[99.93774606000005,7.779764170000021],[99.93565890600007,7.778702338000073],[99.93522365200005,7.776248156000065],[99.92693686300004,7.774686688000031],[99.92598336400005,7.77391669800005],[99.92727862300006,7.771897373000058],[99.92572339300006,7.769478565000043],[99.91872056700004,7.768067623000036],[99.91953443400007,7.749339452000072],[99.92122638300003,7.742269035000049],[99.92358015600007,7.740489918000037],[99.92549114000008,7.734045858000059],[99.92332333200005,7.714884828000038],[99.91988051400006,7.708009750000031],[99.91739921900006,7.70640594300005],[99.91597961600007,7.701998200000048],[99.90938535600009,7.697925686000076],[99.91012552000007,7.696641702000022],[99.90795424100008,7.695318874000066],[99.90622388300005,7.688680992000059],[99.91375240900004,7.680182430000059],[99.92210703600006,7.674886861000061],[99.92869424800006,7.673359179000045],[99.92797261200008,7.66473873800004],[99.93761706300006,7.659311113000058],[99.95575756100004,7.659280395000053],[99.95972289900004,7.661058232000073],[99.97571105200007,7.662021154000058],[99.97809705400005,7.647078007000061],[99.97737852000006,7.643030363000037],[99.97944664800008,7.642043593000039],[99.97919712400005,7.640672689000041],[99.98132041800005,7.643017189000034],[99.98537777600006,7.64170170500006],[99.98717770000007,7.638339728000062],[99.99774405200009,7.635384692000059],[100.00713396200007,7.637394092000022],[100.00780588400005,7.635783906000029],[100.01303831500007,7.640309355000056],[100.01508673000006,7.639226764000057],[100.01555919200007,7.640401620000034],[100.02408297800008,7.639884889000029],[100.02659942800005,7.643748970000047],[100.03212224500004,7.642498049000039],[100.03695031400008,7.64647347500005],[100.03818690000008,7.645998356000064],[100.03850338900008,7.648079886000062],[100.04522779400008,7.655465149000065],[100.05018263500006,7.654347293000058],[100.05354637200008,7.655571006000059],[100.05283614200005,7.667020414000035],[100.05899175400003,7.67600722100002],[100.05829414600004,7.678198515000076],[100.05441307900008,7.67956067700004],[100.05268333700008,7.685145766000062],[100.05627350400005,7.687809627000036],[100.05687037300004,7.693977563000033],[100.06808702500007,7.69867518600006],[100.07337831800004,7.706976810000072],[100.07224900800009,7.712242489000062],[100.07578956400005,7.713555769000038],[100.07762588900005,7.711127806000036],[100.08471723400004,7.710333286000036],[100.08539788600007,7.712655623000046],[100.08700702400006,7.712714818000052],[100.08690619900005,7.714385070000048],[100.08948033500008,7.715814196000053],[100.08959303100005,7.718820007000033],[100.09279559700008,7.720914039000036],[100.09589471900006,7.720868907000067],[100.09815762200009,7.723375760000067],[100.10329712700008,7.723173279000036],[100.10969792300006,7.730520108000064],[100.11869377400006,7.729446480000036],[100.12403069400006,7.733502069000053],[100.12910524400007,7.733597860000032],[100.13219619900008,7.737348930000053],[100.13490052800006,7.738100695000071],[100.13853456400005,7.734008293000045],[100.14165625800007,7.73290931400004],[100.14185643700006,7.729154461000064],[100.14389854600006,7.727572307000059],[100.21843506600004,7.712163715000031],[100.21681618200006,7.728265876000023],[100.20824012900005,7.751800182000068],[100.20262755500005,7.774176307000062],[100.20371300700003,7.774885740000059],[100.20067081800005,7.777578658000039],[100.17749518400007,7.876479127000039],[100.17131794700003,7.873429776000023],[100.14537875200006,7.87102311700005],[100.14080814600004,7.868302548000031],[100.13376276200006,7.875308363000045],[100.12696184100008,7.877935796000031],[100.10997971000006,7.879246248000072],[100.10424276400005,7.878020364000065],[100.09799593500009,7.875810987000023],[100.09784470400007,7.872821342000066],[100.09488901600008,7.870735336000052],[100.09213071300007,7.870677451000063],[100.08709780100008,7.861005667000029],[100.08458852000007,7.85996629400006],[100.07167720200005,7.846057169000062],[100.07276436400008,7.840786970000067],[100.06423775300004,7.843593135000049],[100.05588618200005,7.838037611000061],[100.05110625900005,7.842926225000042],[100.04547502400004,7.843292004000034],[100.04243366000009,7.841668647000063],[100.03368224500008,7.846725463000041],[100.01900917900008,7.845013839000046],[100.01495420300006,7.847901731000036],[100.01033501600006,7.84835057500004],[99.99940772700006,7.853368003000071],[99.98509613100003,7.862672904000021]]]}},{"type":"Feature","properties":{"shapeName":"Kong Ra","shapeISO":"","shapeID":"78962969B88814874297751","shapeGroup":"THA","shapeType":"ADM2"},"geometry":{"type":"Polygon","coordinates":[[[100.01216805800004,7.439161881000075],[100.01326682200005,7.449642826000058],[100.00820611700004,7.451317563000032],[100.00362420800008,7.449854752000022],[100.00337308900004,7.453110337000055],[100.00544642200003,7.453227429000037],[100.00621796800004,7.457161778000057],[100.00937214500004,7.457632371000045],[100.00885878200006,7.460666434000075],[100.01149493400004,7.461559174000058],[100.01297756600007,7.464833395000028],[100.01692000200006,7.465730199000063],[100.01666590300005,7.470038191000071],[100.01502868700004,7.471084611000038],[100.02037239500004,7.473344083000029],[100.02030332000004,7.475880467000025],[100.01835461600007,7.477141184000061],[100.01971916500008,7.477731428000027],[100.01931957400006,7.482642540000029],[100.01696323100003,7.483591949000072],[100.01849190700005,7.485042958000065],[100.01731088300005,7.492779059000043],[100.02026053300006,7.495030313000029],[100.02268287600003,7.504283346000022],[100.02456466700005,7.504832701000055],[100.02815256300005,7.509534466000048],[100.02932188100004,7.518850330000021],[100.03137885300004,7.520088637000072],[100.02124047100006,7.521019401000046],[100.01229512500004,7.529028022000034],[99.99798972400004,7.528259342000069],[99.98904785300005,7.529919814000039],[99.98814782500006,7.52003705900006],[99.98560199800005,7.519607045000043],[99.98460758900006,7.515994816000045],[99.97670520400004,7.511808133000045],[99.96402320800007,7.510522854000044],[99.96508546000007,7.52236294000005],[99.95533514000005,7.513580999000055],[99.95278707700004,7.50921164500005],[99.95018991200004,7.512968948000037],[99.94586110500006,7.513424590000056],[99.94437381400007,7.514977697000063],[99.94233639000004,7.513686983000071],[99.93925850500005,7.514310585000032],[99.93934980500006,7.512389282000072],[99.93509848500008,7.512951154000064],[99.93601115500007,7.511964027000033],[99.92756894400009,7.50434983100007],[99.92618914300004,7.498917243000051],[99.92343854000006,7.49868835500007],[99.92258204200004,7.501691028000039],[99.92099600900008,7.502180045000046],[99.91666808700006,7.498124669000049],[99.91349149000007,7.497813872000052],[99.91118962100006,7.488989058000072],[99.90739220800003,7.488636920000033],[99.90656244200005,7.489735599000028],[99.90768033700004,7.492047260000049],[99.90604270800009,7.492328128000054],[99.90220717300008,7.487123071000042],[99.89989481500004,7.486713293000037],[99.89849300100008,7.488446751000026],[99.89389343200008,7.486420723000037],[99.88052772900005,7.476092402000063],[99.86700739200006,7.483706374000064],[99.86012710400007,7.480538398000022],[99.85013342400003,7.47307356500005],[99.84749717800008,7.470464254000035],[99.84888757100003,7.465067916000066],[99.85701652800009,7.46120989700006],[99.85949344700003,7.452707704000034],[99.86293997900003,7.450619578000044],[99.85964748600009,7.446885319000046],[99.86213503600004,7.44367502700004],[99.86090681500008,7.440693262000025],[99.86492283300004,7.439937087000033],[99.86793778500004,7.43716313300007],[99.87208395100004,7.43039920700005],[99.87210677900003,7.425225534000049],[99.87574015500007,7.422268038000027],[99.87697584900008,7.417430509000042],[99.88531608400007,7.412938890000021],[99.88549052800005,7.407955626000046],[99.88719739900006,7.405283286000042],[99.89127971400006,7.403332308000074],[99.89418508700004,7.397857381000051],[99.89298014100007,7.393193246000067],[99.89571591700008,7.386675010000033],[99.90169254400007,7.379019051000057],[99.90031380300007,7.372530034000022],[99.89602327100005,7.366906500000027],[99.89614272500006,7.36381616500006],[99.89915373200006,7.358372483000039],[99.90394378700006,7.355516069000032],[99.90532632600008,7.350761189000025],[99.90384392200008,7.34718127800005],[99.90264112400007,7.343619685000021],[99.90476026200008,7.338554496000029],[99.90365289600004,7.336476486000038],[99.90906234900007,7.330933853000033],[99.90915698200007,7.326272343000028],[99.91239769800006,7.319686561000026],[99.91790013300005,7.318231470000057],[99.93777964600008,7.317778505000035],[99.93923913200007,7.317020572000047],[99.93986396200006,7.313511952000056],[99.94595803300007,7.314140510000072],[99.94840068700006,7.31835133200002],[99.95458099900009,7.312912752000045],[99.96273411500005,7.313833079000062],[99.97109708600004,7.319921955000041],[99.97128078800006,7.324323031000063],[99.97296361900004,7.326455696000039],[99.97783914900003,7.324725704000059],[99.98151024800006,7.325960180000038],[99.98332047100007,7.323553687000071],[99.98603463300009,7.323932245000037],[99.98618659000005,7.322482920000027],[99.98760712500007,7.323510249000037],[99.98711829300004,7.324958297000023],[99.99118298400003,7.327333064000072],[99.99362440900006,7.328462684000044],[99.99574858600005,7.327518602000055],[99.99807623700008,7.331868582000027],[99.99706890700008,7.335413516000074],[99.99994957600006,7.335100504000025],[100.00276746100008,7.338445957000033],[100.00445096800007,7.337957733000053],[100.00384305300008,7.340172669000026],[100.00567066800005,7.339533188000075],[100.00531082700007,7.34131510900005],[100.00735118500006,7.340488331000074],[100.00782215500004,7.342022310000061],[100.01100806800008,7.34078996300002],[100.01281091000004,7.344414396000047],[100.01385720800005,7.342417082000054],[100.01766126800004,7.34629999200007],[100.01956831100006,7.346362184000043],[100.01974580100006,7.347670041000072],[100.01633008800007,7.348327168000026],[100.01625690600008,7.356856351000033],[100.00911161500005,7.359100686000033],[100.00659114800004,7.364621554000053],[100.00143742900008,7.364415123000072],[100.00238807200009,7.369623012000034],[99.99991031400003,7.374773178000055],[100.00010743600006,7.377983887000028],[100.00103233400006,7.380141785000035],[100.00547502200004,7.382870001000072],[100.00061580100004,7.397181207000074],[99.99706546800007,7.401265622000039],[99.99401508100004,7.420230433000029],[99.99513657500006,7.423469641000054],[100.00061479100003,7.425759970000058],[100.00290667300004,7.425231618000055],[100.00396537200004,7.428401438000037],[100.00607790500004,7.429220895000071],[100.00544209200007,7.432993053000075],[100.00968875400008,7.433887407000043],[100.00880656300006,7.439273154000034],[100.01216805800004,7.439161881000075]]]}},{"type":"Feature","properties":{"shapeName":"Mueang Phatthalung","shapeISO":"","shapeID":"78962969B3121314060328","shapeGroup":"THA","shapeType":"ADM2"},"geometry":{"type":"Polygon","coordinates":[[[100.23331465400008,7.575677573000064],[100.22005766600006,7.695345519000057],[100.21843506600004,7.712163715000031],[100.14389854600006,7.727572307000059],[100.14185643700006,7.729154461000064],[100.14165625800007,7.73290931400004],[100.13853456400005,7.734008293000045],[100.13490052800006,7.738100695000071],[100.13219619900008,7.737348930000053],[100.12910524400007,7.733597860000032],[100.12403069400006,7.733502069000053],[100.11869377400006,7.729446480000036],[100.10969792300006,7.730520108000064],[100.10329712700008,7.723173279000036],[100.09815762200009,7.723375760000067],[100.09589471900006,7.720868907000067],[100.09279559700008,7.720914039000036],[100.08959303100005,7.718820007000033],[100.08948033500008,7.715814196000053],[100.08690619900005,7.714385070000048],[100.08700702400006,7.712714818000052],[100.08539788600007,7.712655623000046],[100.08471723400004,7.710333286000036],[100.07762588900005,7.711127806000036],[100.07578956400005,7.713555769000038],[100.07224900800009,7.712242489000062],[100.07337831800004,7.706976810000072],[100.06808702500007,7.69867518600006],[100.05687037300004,7.693977563000033],[100.05627350400005,7.687809627000036],[100.05268333700008,7.685145766000062],[100.05441307900008,7.67956067700004],[100.05829414600004,7.678198515000076],[100.05899175400003,7.67600722100002],[100.05283614200005,7.667020414000035],[100.05354637200008,7.655571006000059],[100.05018263500006,7.654347293000058],[100.04522779400008,7.655465149000065],[100.03850338900008,7.648079886000062],[100.03818690000008,7.645998356000064],[100.03695031400008,7.64647347500005],[100.03212224500004,7.642498049000039],[100.02659942800005,7.643748970000047],[100.02408297800008,7.639884889000029],[100.01555919200007,7.640401620000034],[100.01508673000006,7.639226764000057],[100.01303831500007,7.640309355000056],[100.00780588400005,7.635783906000029],[100.00713396200007,7.637394092000022],[99.99774405200009,7.635384692000059],[99.98717770000007,7.638339728000062],[99.98602414800007,7.622205705000056],[99.98771451400006,7.587683640000023],[99.97199067500009,7.583118161000073],[99.97211855000006,7.581367129000057],[99.97010502500007,7.579955380000058],[99.97161806500009,7.57429638900004],[99.97972504300009,7.576463016000048],[99.98603956300008,7.573176040000021],[99.99235661000006,7.572093211000038],[99.98717457200007,7.562304285000039],[99.98904785300005,7.529919814000039],[99.99798972400004,7.528259342000069],[100.01229512500004,7.529028022000034],[100.02124047100006,7.521019401000046],[100.03137885300004,7.520088637000072],[100.02932188100004,7.518850330000021],[100.02815256300005,7.509534466000048],[100.02456466700005,7.504832701000055],[100.02268287600003,7.504283346000022],[100.02026053300006,7.495030313000029],[100.01731088300005,7.492779059000043],[100.01849190700005,7.485042958000065],[100.01696323100003,7.483591949000072],[100.01931957400006,7.482642540000029],[100.01971916500008,7.477731428000027],[100.01835461600007,7.477141184000061],[100.02030332000004,7.475880467000025],[100.02037239500004,7.473344083000029],[100.01502868700004,7.471084611000038],[100.01666590300005,7.470038191000071],[100.01692000200006,7.465730199000063],[100.01297756600007,7.464833395000028],[100.01149493400004,7.461559174000058],[100.00885878200006,7.460666434000075],[100.00937214500004,7.457632371000045],[100.00621796800004,7.457161778000057],[100.00544642200003,7.453227429000037],[100.00337308900004,7.453110337000055],[100.00362420800008,7.449854752000022],[100.00820611700004,7.451317563000032],[100.01326682200005,7.449642826000058],[100.01216805800004,7.439161881000075],[100.02689080400006,7.440819611000052],[100.02918589600006,7.444112462000021],[100.03318677400006,7.444798955000067],[100.03568959500006,7.45820315800006],[100.03909532100005,7.458068945000036],[100.03902859400006,7.461724161000063],[100.04509397200007,7.467136866000033],[100.04468793200004,7.469696300000066],[100.03380637100008,7.479536271000029],[100.03392397900006,7.483933144000048],[100.03720193600009,7.485254418000068],[100.03922222300008,7.482519058000037],[100.03980482700007,7.483636495000042],[100.04813957300007,7.483701287000031],[100.05024661500005,7.485984919000032],[100.05295914800007,7.485222928000042],[100.05611982500005,7.487088158000063],[100.05803537300005,7.486204667000038],[100.06118463600006,7.488722888000041],[100.06676788300007,7.488413023000021],[100.06948905500008,7.493127509000033],[100.07013706700008,7.504230935000066],[100.07654995800004,7.512117298000021],[100.07669708400005,7.518809880000049],[100.07856983600004,7.524172671000031],[100.08342507900005,7.527371801000072],[100.08505650300003,7.53230678500006],[100.08764165600007,7.535176580000041],[100.09258936000003,7.534804745000031],[100.09427883100005,7.536795760000075],[100.10280089400004,7.537195876000055],[100.11160111900006,7.554881263000027],[100.11703166400008,7.561455870000032],[100.12554932800003,7.561886873000049],[100.15709454900008,7.570577716000059],[100.15841548800006,7.576227446000075],[100.16269528200007,7.575652296000044],[100.16802318400005,7.572276590000058],[100.23331465400008,7.575677573000064]]]}},{"type":"Feature","properties":{"shapeName":"Pa Bon","shapeISO":"","shapeID":"78962969B61161891494947","shapeGroup":"THA","shapeType":"ADM2"},"geometry":{"type":"Polygon","coordinates":[[[100.13479124600008,7.358902287000035],[100.13631085000009,7.354511264000053],[100.13332075200003,7.348286029000064],[100.12947827600004,7.344560578000028],[100.12920195200007,7.335083476000023],[100.12181454800003,7.327156614000046],[100.12041564000003,7.322009183000034],[100.11662253100008,7.317046179000045],[100.11736564800003,7.311238998000022],[100.12311408200009,7.301096245000053],[100.12292778800008,7.297445071000027],[100.11643010000006,7.296532847000037],[100.11227719400006,7.293763851000051],[100.11332155100007,7.291902348000065],[100.117367,7.290513815000054],[100.11875312200004,7.285950369000034],[100.12334024900008,7.284296186000063],[100.12286733000008,7.280577616000073],[100.11998440500008,7.276703533000045],[100.12286778000004,7.274601783000037],[100.12384455300008,7.269164418000059],[100.11290586600006,7.265413626000054],[100.11077952100004,7.263262132000023],[100.10728790400003,7.26412250900006],[100.10498459500008,7.267295420000039],[100.09503315700005,7.265284459000043],[100.09461899700005,7.260315677000051],[100.09318360500004,7.258552211000051],[100.09424222800004,7.256012287000033],[100.09211001400007,7.254228304000037],[100.09309643000006,7.248716088000037],[100.08649624900005,7.24178868000007],[100.08449130800005,7.242301901000076],[100.08377126500005,7.241150839000056],[100.08531541800005,7.238094945000057],[100.08406076100005,7.235972445000073],[100.07961935200007,7.23514904600006],[100.07625525000009,7.23175010500006],[100.06903559100004,7.230555919000039],[100.06841977300007,7.227261938000026],[100.06577591800004,7.227086814000074],[100.06369874400008,7.223900655000023],[100.05699754200003,7.222892787000035],[100.05701623300007,7.219965543000058],[100.05102138400008,7.216716445000031],[100.05096743600006,7.212495767000064],[100.05333236000007,7.206081503000064],[100.04945491600006,7.198564733000069],[100.03851365900005,7.202252590000057],[100.03270949600005,7.202779490000069],[100.02704558900007,7.208337608000022],[100.01166657700008,7.210323190000054],[100.00857060400006,7.213927365000075],[99.99937808400006,7.207629187000066],[99.99860191400006,7.21000420200005],[99.99558896000008,7.212195731000065],[99.99320090300006,7.21182959600003],[99.98891612600005,7.214638064000042],[99.98153427600005,7.216370115000075],[99.97577834500004,7.211966955000037],[99.97257101500009,7.211334394000062],[99.96839592400005,7.198945789000049],[99.95808786500004,7.199451934000024],[99.95971219000006,7.195221643000025],[99.95672947900005,7.188706781000064],[99.96069577100008,7.181558765000034],[99.95869505700006,7.177056943000025],[99.96083234200006,7.175027693000061],[99.96099462900008,7.170721115000049],[99.96260732000007,7.16831624200006],[99.96938304700006,7.165854617000036],[99.96988321400005,7.16037564800007],[99.97185003100009,7.156941252000024],[99.97078816200008,7.153628825000055],[99.97187617100008,7.150188324000055],[99.97874677400006,7.147490604000041],[99.98020038500005,7.142099901000051],[99.98651145000008,7.13634520200003],[99.98999962500005,7.124876615000062],[100.00031215300004,7.112109063000048],[100.00263713700008,7.113521326000068],[100.00396561200006,7.110632348000024],[100.00573309500004,7.111481423000043],[100.00949246400006,7.110549791000039],[100.01078535400006,7.10883005900007],[100.01294130200006,7.109341560000075],[100.02596670700007,7.102831481000067],[100.02664263100007,7.095060828000044],[100.02530933900005,7.09261185400004],[100.02822832700008,7.090332414000045],[100.03088631800006,7.092924238000023],[100.03424291000005,7.100735110000073],[100.03693622800006,7.101410385000065],[100.03825465600005,7.108695436000062],[100.04538887700005,7.109003134000034],[100.04911172400006,7.107588647000057],[100.05226368600006,7.110016848000043],[100.05721977100006,7.10757965800002],[100.06772590800006,7.111924581000039],[100.06774216100007,7.118956828000023],[100.06099124700006,7.123805774000061],[100.06006684500005,7.126256420000061],[100.06355719600003,7.135058448000052],[100.06239284300005,7.137225974000046],[100.06844435200009,7.138615137000045],[100.07504355200007,7.147160039000028],[100.08374420800004,7.146219036000048],[100.09631985300007,7.151639204000048],[100.09841254600008,7.155891710000049],[100.09996098100004,7.155517252000038],[100.10510926500007,7.16088730000007],[100.10557321400006,7.163255160000062],[100.11521148200006,7.166803088000052],[100.11964130400008,7.164526028000068],[100.12079709300008,7.166467641000054],[100.12171135100004,7.164759661000062],[100.12487896900006,7.164676698000051],[100.12369816200004,7.163359157000059],[100.12902044600008,7.15916106700007],[100.13398963900005,7.158839011000055],[100.13408767900006,7.154939497000044],[100.13614934400005,7.152267503000076],[100.14156219500006,7.152152882000053],[100.14371600600003,7.149477395000076],[100.14526003900005,7.150307195000039],[100.14779170900005,7.148963802000026],[100.15239506400007,7.152859872000022],[100.15294781400007,7.150857639000037],[100.15623068200006,7.148702920000062],[100.15790947100004,7.15162718800002],[100.16004648900008,7.151502515000061],[100.15974291900005,7.153012261000072],[100.16195360500006,7.15535974900007],[100.16580991100005,7.155867870000066],[100.16476731400007,7.158796231000053],[100.16804088700007,7.160099589000026],[100.16604531400009,7.162862227000062],[100.16801429900005,7.16283493100002],[100.16820679000006,7.165026318000059],[100.17026008100004,7.164626258000055],[100.17235271200008,7.172299570000064],[100.17453600400006,7.173041874000035],[100.17514446200005,7.175328547000049],[100.17756910000008,7.174196512000037],[100.17983110200004,7.176183145000039],[100.18314717300007,7.176999224000042],[100.18386800700006,7.175817754000036],[100.18498172100004,7.177850028000023],[100.18725465100005,7.176732327000025],[100.19038745600005,7.180495794000024],[100.19521047200004,7.182619810000062],[100.19771943900008,7.180946619000053],[100.20124906500007,7.18444977200005],[100.20222214900008,7.183303437000063],[100.20628196200005,7.183718660000068],[100.20859518800006,7.186878291000028],[100.21281904100005,7.185897012000055],[100.21570448000006,7.189716758000031],[100.22049187400006,7.19097268400003],[100.22395840300004,7.193822906000037],[100.22551613700006,7.192511586000023],[100.23271663500009,7.194170125000028],[100.23593210400009,7.191960666000057],[100.24130614600006,7.19248394300007],[100.25021941100005,7.199448048000022],[100.25780832100008,7.196931857000038],[100.26150097500005,7.201274481000041],[100.26224210900006,7.200521809000065],[100.26928573600009,7.20403866700002],[100.27149967200006,7.208124678000047],[100.27362826300003,7.207690023000055],[100.27998371100006,7.210909797000056],[100.28398039400008,7.210071950000042],[100.29288789100008,7.211357232000069],[100.30078493800005,7.208505521000063],[100.30460917100004,7.208608298000058],[100.31203304500008,7.220400958000027],[100.31141749700004,7.222063426000034],[100.31467823600008,7.226613868000072],[100.31360804100007,7.227378356000031],[100.31441921100009,7.229572966000035],[100.31673402100006,7.231349110000053],[100.31309901900005,7.235140563000073],[100.30655532800006,7.246634267000047],[100.30232554500009,7.242049897000072],[100.29816604000007,7.242271490000064],[100.29263788400004,7.240092564000065],[100.28552953600007,7.242033040000024],[100.27825001000008,7.240863994000051],[100.27116251100006,7.24502712900005],[100.26800196700003,7.243695567000032],[100.26490594500007,7.244942060000028],[100.26056380000006,7.242362909000065],[100.25926996900006,7.235706159000074],[100.25537326400007,7.234978942000055],[100.25298296000005,7.232404837000047],[100.25052032300005,7.232456951000074],[100.24758878300008,7.23650191400003],[100.24677388900005,7.242963474000021],[100.24312816500009,7.243573821000041],[100.24063984700007,7.24908077300006],[100.23798041000003,7.248389271000065],[100.23636111200005,7.250928174000023],[100.23552371800008,7.262136740000074],[100.22749256500003,7.259509589000061],[100.22101356400003,7.255492],[100.21696871200004,7.255986372000052],[100.21703046500005,7.259074743000042],[100.21301995200008,7.259532746000048],[100.20980156200005,7.258928036000043],[100.20527830900005,7.254479816000071],[100.20126291000008,7.255033322000031],[100.19792021000006,7.257268362000048],[100.19773571400003,7.259745930000065],[100.20113753700008,7.262777329000073],[100.20117152800003,7.269342765000033],[100.20375127700004,7.271366838000063],[100.20818881400004,7.271347933000072],[100.21239847000004,7.275112329000024],[100.21186177400006,7.277280630000064],[100.21566403000008,7.279060925000067],[100.21478127100005,7.281122297000024],[100.21655373600004,7.281775598000024],[100.21557879700003,7.28971993600004],[100.22088299100005,7.290592314000037],[100.22704644300006,7.288310872000068],[100.22714312700003,7.292864119000058],[100.23139876200008,7.294579235000072],[100.23246256200008,7.292667557000073],[100.23352644300007,7.293085340000061],[100.23473285600005,7.288146862000076],[100.23627942400003,7.288582182000027],[100.23541939400008,7.296180281000034],[100.23662482400005,7.298360428000024],[100.23952549600006,7.298747706000029],[100.24155618800006,7.30126350200004],[100.24946142500005,7.30050449600003],[100.25258883100008,7.301841344000024],[100.25329086300007,7.306056098000056],[100.25699384700005,7.308631646000038],[100.24458888400005,7.328911488000074],[100.22815429600007,7.350988651000023],[100.21172560100007,7.361538795000058],[100.19647123700008,7.382220637000046],[100.18089484800004,7.377193126000066],[100.17910816400007,7.369836468000074],[100.17458594200008,7.370324960000062],[100.16870001800004,7.368141890000061],[100.16633638800005,7.362566289000029],[100.16252123000004,7.361511577000044],[100.16357401900007,7.358420088000059],[100.15825958100004,7.356839333000039],[100.15831921300008,7.355428136000057],[100.15603953400006,7.354897931000039],[100.15607561500008,7.352537143000063],[100.15330339200005,7.353608806000068],[100.15078488900008,7.352675208000051],[100.14803282800005,7.354884047000041],[100.13781810800003,7.355167265000034],[100.13479124600008,7.358902287000035]]]}},{"type":"Feature","properties":{"shapeName":"Pa Phayom","shapeISO":"","shapeID":"78962969B75084248147684","shapeGroup":"THA","shapeType":"ADM2"},"geometry":{"type":"Polygon","coordinates":[[[99.73824742400006,7.858896272000038],[99.73313428000006,7.854229662000023],[99.73277308900003,7.849018002000037],[99.73782744300007,7.844184469000027],[99.73810837400003,7.840093066000065],[99.74573094700008,7.836899024000047],[99.75172403600004,7.832122947000073],[99.75220744200004,7.824877908000076],[99.75621041300008,7.822407736000059],[99.75866181400005,7.812211188000049],[99.75810723700005,7.804058820000023],[99.76377489700008,7.799810869000055],[99.76363926300007,7.797114081000075],[99.76662097500008,7.795669588000067],[99.77084418700008,7.788793476000023],[99.77085332500008,7.783464862000073],[99.76718881500005,7.781357799000034],[99.76560070100004,7.77832735800007],[99.76892145800008,7.773057676000064],[99.76715917600006,7.768826581000042],[99.77383259100009,7.765221155000063],[99.77693613700006,7.760196037000071],[99.78355589400007,7.759485862000076],[99.78372030800006,7.757513951000021],[99.78079423300005,7.753444134000063],[99.78320619000004,7.750184700000034],[99.78300016800006,7.747813360000066],[99.78784765600005,7.743538328000056],[99.79444571100004,7.757124528000077],[99.80491876700006,7.761049014000037],[99.81053093000008,7.756523194000067],[99.81547028300008,7.755142990000024],[99.82121777200007,7.757188713000062],[99.82614833900004,7.760908227000073],[99.82880641600008,7.760466648000033],[99.83067721300006,7.761895310000057],[99.83143863200007,7.758285068000021],[99.83773508700006,7.753903051000066],[99.83789247200008,7.748391697000045],[99.84058513600007,7.747208375000071],[99.84439690500005,7.750318551000021],[99.84731264500004,7.760255794000045],[99.85150432800003,7.76393734800007],[99.85964335700004,7.76373174400004],[99.86420083800004,7.765766893000034],[99.86528664600007,7.763731426000049],[99.86962662900004,7.764913586000034],[99.87560493400008,7.759624794000047],[99.87788093600005,7.759322351000037],[99.88286270800006,7.761451957000077],[99.88580987500006,7.759230782000031],[99.88959527000009,7.758944614000029],[99.89341946400003,7.761182250000047],[99.89634334100003,7.761170536000066],[99.89597562300008,7.76259890700004],[99.89879351100006,7.763668542000062],[99.90273980500007,7.761215264000043],[99.90704951100008,7.762086231000069],[99.90697626000008,7.766459945000065],[99.91081920000005,7.769424968000067],[99.91745337100008,7.780246957000031],[99.92015637400004,7.782531267000024],[99.92298393800007,7.782436423000036],[99.92726051900007,7.789975767000044],[99.93059818200004,7.791360144000066],[99.93230632200004,7.792416919000061],[99.93122286500005,7.792607472000043],[99.93274745100007,7.796200574000068],[99.93711788500008,7.795992345000059],[99.93806586500006,7.794811580000044],[99.94337653500008,7.795719014000042],[99.94694752500004,7.799906824000061],[99.94809871600006,7.800554435000038],[99.94908840300008,7.799363946000028],[99.95058393500005,7.801743535000071],[99.95237946300006,7.800442332000046],[99.95403442800006,7.802309083000068],[99.95852766400009,7.802423841000063],[99.96055578200009,7.798915299000043],[99.96403996400005,7.797370003000026],[99.96705699600005,7.799387333000027],[99.96962272400003,7.797870112000055],[99.97574619700003,7.797867684000039],[99.97563658100006,7.800809627000035],[99.97787972600008,7.803482228000064],[99.98033758400004,7.801375839000059],[99.98788629800003,7.825561693000054],[99.98737820400004,7.827942820000032],[99.98892853800004,7.828150568000069],[99.99052392600004,7.833529953000038],[99.98970009800007,7.844121803000064],[99.99402224000005,7.844795308000073],[99.99293683700006,7.846162794000065],[99.98887606600005,7.846716624000067],[99.98863728900005,7.848143597000046],[99.98064427500003,7.847216968000055],[99.98509613100003,7.862672904000021],[99.97577593200003,7.873057570000071],[99.96591987800008,7.876757827000063],[99.96530626400005,7.884641869000063],[99.96636232100008,7.886189005000062],[99.96379616400009,7.891303648000076],[99.96452716200008,7.900315488000047],[99.96241242000008,7.905740901000058],[99.95804762500006,7.904871767000031],[99.95292344800004,7.900860748000071],[99.94754209400008,7.886340588000053],[99.94339408700006,7.884315172000072],[99.94196056400006,7.880546866000032],[99.93808187600007,7.878650158000028],[99.93681588200008,7.879271757000026],[99.93259139000008,7.876155005000044],[99.93298975800008,7.875176692000025],[99.93130273600008,7.875794854000048],[99.92664472000007,7.872247177000077],[99.92565269800008,7.871304115000044],[99.92640244200004,7.869365955000035],[99.92521119000008,7.870360279000067],[99.92434382100004,7.868635518000076],[99.92172140100007,7.86814860800007],[99.92498986000004,7.86674122900007],[99.92315073000003,7.864939475000028],[99.90207933300007,7.880267382000056],[99.88482223900007,7.890203682000049],[99.88314525400006,7.89348863400005],[99.86790329300004,7.886911982000072],[99.86190721700007,7.886441939000065],[99.85892304700008,7.889047911000034],[99.85061010700008,7.887643076000074],[99.84952907000007,7.889393128000052],[99.84203898800007,7.891267691000053],[99.83797342900004,7.88827445000004],[99.83766110800008,7.88569818700006],[99.83246959400009,7.886389377000057],[99.82865600400004,7.884606166000026],[99.82255781600009,7.887757572000055],[99.81975119900005,7.883931608000069],[99.81566449100006,7.885896240000022],[99.81347160100006,7.88963639900004],[99.80837798800007,7.892876596000065],[99.80382628200005,7.890274481000063],[99.80032567300003,7.882662506000031],[99.78768135500007,7.880825676000029],[99.77807332900005,7.876159979000022],[99.77689472100008,7.872869196000067],[99.76855709600005,7.865145359000053],[99.76618844000006,7.865627554000071],[99.76076035500006,7.858697335000045],[99.75586909900005,7.857223364000049],[99.75254816400007,7.858293728000035],[99.74961100500008,7.855298794000021],[99.74707202500008,7.856237727000064],[99.74662428800008,7.858731243000022],[99.74234767100006,7.857595985000046],[99.73824742400006,7.858896272000038]]]}},{"type":"Feature","properties":{"shapeName":"Pak Phayun","shapeISO":"","shapeID":"78962969B11812729202220","shapeGroup":"THA","shapeType":"ADM2"},"geometry":{"type":"Polygon","coordinates":[[[100.19647123700008,7.382220637000046],[100.21172560100007,7.361538795000058],[100.22815429600007,7.350988651000023],[100.24458888400005,7.328911488000074],[100.25699384700005,7.308631646000038],[100.25329086300007,7.306056098000056],[100.25258883100008,7.301841344000024],[100.24946142500005,7.30050449600003],[100.24155618800006,7.30126350200004],[100.23952549600006,7.298747706000029],[100.23662482400005,7.298360428000024],[100.23541939400008,7.296180281000034],[100.23627942400003,7.288582182000027],[100.23473285600005,7.288146862000076],[100.23352644300007,7.293085340000061],[100.23246256200008,7.292667557000073],[100.23139876200008,7.294579235000072],[100.22714312700003,7.292864119000058],[100.22704644300006,7.288310872000068],[100.22088299100005,7.290592314000037],[100.21557879700003,7.28971993600004],[100.21655373600004,7.281775598000024],[100.21478127100005,7.281122297000024],[100.21566403000008,7.279060925000067],[100.21186177400006,7.277280630000064],[100.21239847000004,7.275112329000024],[100.20818881400004,7.271347933000072],[100.20375127700004,7.271366838000063],[100.20117152800003,7.269342765000033],[100.20113753700008,7.262777329000073],[100.19773571400003,7.259745930000065],[100.19792021000006,7.257268362000048],[100.20126291000008,7.255033322000031],[100.20527830900005,7.254479816000071],[100.20980156200005,7.258928036000043],[100.21301995200008,7.259532746000048],[100.21703046500005,7.259074743000042],[100.21696871200004,7.255986372000052],[100.22101356400003,7.255492],[100.22749256500003,7.259509589000061],[100.23552371800008,7.262136740000074],[100.23636111200005,7.250928174000023],[100.23798041000003,7.248389271000065],[100.24063984700007,7.24908077300006],[100.24312816500009,7.243573821000041],[100.24677388900005,7.242963474000021],[100.24758878300008,7.23650191400003],[100.25052032300005,7.232456951000074],[100.25298296000005,7.232404837000047],[100.25537326400007,7.234978942000055],[100.25926996900006,7.235706159000074],[100.26056380000006,7.242362909000065],[100.26490594500007,7.244942060000028],[100.26800196700003,7.243695567000032],[100.27116251100006,7.24502712900005],[100.27825001000008,7.240863994000051],[100.28552953600007,7.242033040000024],[100.29263788400004,7.240092564000065],[100.29816604000007,7.242271490000064],[100.30232554500009,7.242049897000072],[100.30655532800006,7.246634267000047],[100.31309901900005,7.235140563000073],[100.31673402100006,7.231349110000053],[100.32459743200008,7.236033010000028],[100.32881928100005,7.236195480000049],[100.33462171600007,7.239473051000061],[100.33323294300004,7.24348008000004],[100.34072355000006,7.248179800000059],[100.34151058200007,7.250734073000046],[100.33935224200007,7.260455642000068],[100.34157554800004,7.275336281000023],[100.34530496400004,7.273715485000025],[100.34844690400007,7.277631129000042],[100.35968994900009,7.277948086000038],[100.36144348600004,7.280754862000038],[100.35708484400004,7.29138351000006],[100.35734084900008,7.298392532000037],[100.36248595400008,7.30265982700007],[100.37391721100005,7.304335950000052],[100.37469457500004,7.310228572000028],[100.37668877600004,7.312800705000029],[100.37849772900006,7.313251323000031],[100.37969970900008,7.308951441000033],[100.37926234400004,7.298886923000055],[100.38482689800009,7.289485941000066],[100.38303026600005,7.281552415000021],[100.38407996200004,7.27740362000003],[100.38822801800006,7.273098968000056],[100.39510546700006,7.269241577000059],[100.40056939600004,7.262803061000056],[100.40375788900008,7.262849558000028],[100.40863688100006,7.265361569000049],[100.41126236100007,7.274240571000064],[100.42427142100007,7.279387814000074],[100.42735717500005,7.282659673000069],[100.427823,7.286253975000022],[100.42573531900007,7.293223976000036],[100.42869945400008,7.308940025000027],[100.41475045400006,7.329260052000052],[100.41066353900004,7.339721867000037],[100.40979364600008,7.350901460000046],[100.40606568400005,7.361804041000028],[100.40041143200006,7.382131044000062],[100.39889610300008,7.400209071000063],[100.39619682000006,7.405449278000049],[100.38613010100005,7.416372299000045],[100.38258349800009,7.424991975000069],[100.38770697700005,7.497098089000076],[100.38646803700004,7.511846887000047],[100.35568193400007,7.527819914000077],[100.30915631600004,7.504807868000057],[100.29601357300004,7.495415506000029],[100.27306896200008,7.496562275000031],[100.27618305600004,7.478396521000036],[100.28163444400008,7.437325329000032],[100.25859503600009,7.417233970000041],[100.24693273600008,7.413250389000041],[100.23005033900006,7.414144544000067],[100.22109793700008,7.402510499000073],[100.19138259100004,7.394391555000027],[100.18934038800006,7.391957438000077],[100.19647123700008,7.382220637000046]]]}},{"type":"Feature","properties":{"shapeName":"Si Banphot","shapeISO":"","shapeID":"78962969B76143579725906","shapeGroup":"THA","shapeType":"ADM2"},"geometry":{"type":"Polygon","coordinates":[[[99.81111686800006,7.648636847000034],[99.80889351200005,7.647659266000062],[99.80892406200007,7.644788234000032],[99.79475365900004,7.645744997000065],[99.78770864400008,7.644569083000022],[99.79005159300004,7.641148853000061],[99.79597181300005,7.638469794000059],[99.79843165500006,7.629622432000076],[99.80957527600003,7.62213580100007],[99.80688509500004,7.620138272000077],[99.80625839100009,7.611691157000052],[99.80259955200006,7.609067974000027],[99.80035566400005,7.603995808000036],[99.80066455200006,7.597793920000072],[99.80310946600008,7.597901592000028],[99.80578203500005,7.595331087000034],[99.81049344100006,7.596634531000063],[99.81669498600007,7.600742962000027],[99.82420411600003,7.598256926000033],[99.83454349200008,7.603904139000065],[99.84388378000006,7.599076187000037],[99.86203005000004,7.615095588000031],[99.86333314500007,7.618922446000056],[99.86789424700004,7.62343536700007],[99.87240673100007,7.626288535000072],[99.87499725300006,7.625779605000048],[99.87925448700008,7.622078069000054],[99.87750380000006,7.617088574000036],[99.88056839400008,7.614835065000022],[99.88555226100004,7.613926905000028],[99.89301223100006,7.606772425000031],[99.89991622300005,7.609145542000022],[99.90118980600005,7.610830595000039],[99.90540528100007,7.608233232000032],[99.90924000800004,7.611969336000072],[99.90833335900004,7.620505621000063],[99.91109270900006,7.624570235000022],[99.91861359300003,7.627521878000039],[99.92018128100005,7.631590796000069],[99.92454815800005,7.631206949000045],[99.92529352600008,7.629962844000033],[99.93006808200005,7.630230767000057],[99.93362816700005,7.632699512000045],[99.93582250800006,7.630774910000071],[99.93909914000005,7.633417081000061],[99.93986086800004,7.632062803000053],[99.94235261400007,7.63722752700005],[99.94091876700008,7.638246355000035],[99.94182404900005,7.640423318000046],[99.94062053200008,7.641874776000066],[99.94408728500008,7.641544725000074],[99.94672580200006,7.645098800000028],[99.94795009900008,7.644355272000041],[99.95120362200004,7.64702896700004],[99.95634069500005,7.646664796000039],[99.95682153800004,7.648566644000027],[99.95708532600008,7.647382372000038],[99.95822155200005,7.648397734000071],[99.95954826800005,7.64731073300004],[99.96091425600008,7.64912915900004],[99.96378619100005,7.646469040000056],[99.96626025900008,7.646180643000037],[99.96864056700008,7.648647522000033],[99.97053467600006,7.646431178000057],[99.97365144100007,7.64761519800004],[99.97554279700006,7.642973085000051],[99.97737852000006,7.643030363000037],[99.97809705400005,7.647078007000061],[99.97571105200007,7.662021154000058],[99.95972289900004,7.661058232000073],[99.95575756100004,7.659280395000053],[99.93761706300006,7.659311113000058],[99.92797261200008,7.66473873800004],[99.92869424800006,7.673359179000045],[99.92210703600006,7.674886861000061],[99.91375240900004,7.680182430000059],[99.90622388300005,7.688680992000059],[99.90795424100008,7.695318874000066],[99.91012552000007,7.696641702000022],[99.90938535600009,7.697925686000076],[99.91597961600007,7.701998200000048],[99.91739921900006,7.70640594300005],[99.91988051400006,7.708009750000031],[99.92332333200005,7.714884828000038],[99.92549114000008,7.734045858000059],[99.92358015600007,7.740489918000037],[99.92122638300003,7.742269035000049],[99.91953443400007,7.749339452000072],[99.91872056700004,7.768067623000036],[99.92572339300006,7.769478565000043],[99.92727862300006,7.771897373000058],[99.92598336400005,7.77391669800005],[99.92693686300004,7.774686688000031],[99.93522365200005,7.776248156000065],[99.93565890600007,7.778702338000073],[99.93774606000005,7.779764170000021],[99.94025590600006,7.778821958000037],[99.93789469000006,7.782446202000074],[99.93882666300004,7.786088532000065],[99.93647172800007,7.790205714000024],[99.93059818200004,7.791360144000066],[99.92726051900007,7.789975767000044],[99.92298393800007,7.782436423000036],[99.92015637400004,7.782531267000024],[99.91745337100008,7.780246957000031],[99.91081920000005,7.769424968000067],[99.90697626000008,7.766459945000065],[99.90704951100008,7.762086231000069],[99.90273980500007,7.761215264000043],[99.89879351100006,7.763668542000062],[99.89597562300008,7.76259890700004],[99.89634334100003,7.761170536000066],[99.89341946400003,7.761182250000047],[99.88959527000009,7.758944614000029],[99.88580987500006,7.759230782000031],[99.88286270800006,7.761451957000077],[99.87788093600005,7.759322351000037],[99.87560493400008,7.759624794000047],[99.86962662900004,7.764913586000034],[99.86528664600007,7.763731426000049],[99.86420083800004,7.765766893000034],[99.85964335700004,7.76373174400004],[99.85150432800003,7.76393734800007],[99.84731264500004,7.760255794000045],[99.84439690500005,7.750318551000021],[99.84058513600007,7.747208375000071],[99.83789247200008,7.748391697000045],[99.83773508700006,7.753903051000066],[99.83143863200007,7.758285068000021],[99.83067721300006,7.761895310000057],[99.82880641600008,7.760466648000033],[99.82614833900004,7.760908227000073],[99.82121777200007,7.757188713000062],[99.81547028300008,7.755142990000024],[99.81053093000008,7.756523194000067],[99.80491876700006,7.761049014000037],[99.79444571100004,7.757124528000077],[99.78784765600005,7.743538328000056],[99.78372996500008,7.734399834000044],[99.78588728100004,7.728972480000039],[99.78499293300007,7.725319472000024],[99.78902236600004,7.718660237000051],[99.78885054600005,7.712214386000028],[99.79172403600006,7.700302559000022],[99.79853324200008,7.697541492000028],[99.79882260800008,7.694804688000033],[99.80262605100006,7.690491759000054],[99.80155102700007,7.687052460000075],[99.81551983400004,7.683601645000067],[99.81851533000008,7.679306914000051],[99.81653852500006,7.675113972000077],[99.81958136800006,7.66921601100006],[99.81678101600005,7.665503057000024],[99.81739123200003,7.659013788000038],[99.81485868500005,7.650293686000055],[99.81111686800006,7.648636847000034]]]}},{"type":"Feature","properties":{"shapeName":"Srinagarindra","shapeISO":"","shapeID":"78962969B8078558348171","shapeGroup":"THA","shapeType":"ADM2"},"geometry":{"type":"Polygon","coordinates":[[[99.97737852000006,7.643030363000037],[99.97554279700006,7.642973085000051],[99.97365144100007,7.64761519800004],[99.97053467600006,7.646431178000057],[99.96864056700008,7.648647522000033],[99.96626025900008,7.646180643000037],[99.96378619100005,7.646469040000056],[99.96091425600008,7.64912915900004],[99.95954826800005,7.64731073300004],[99.95822155200005,7.648397734000071],[99.95708532600008,7.647382372000038],[99.95682153800004,7.648566644000027],[99.95634069500005,7.646664796000039],[99.95120362200004,7.64702896700004],[99.94795009900008,7.644355272000041],[99.94672580200006,7.645098800000028],[99.94408728500008,7.641544725000074],[99.94062053200008,7.641874776000066],[99.94182404900005,7.640423318000046],[99.94091876700008,7.638246355000035],[99.94235261400007,7.63722752700005],[99.93986086800004,7.632062803000053],[99.93909914000005,7.633417081000061],[99.93582250800006,7.630774910000071],[99.93362816700005,7.632699512000045],[99.93006808200005,7.630230767000057],[99.92529352600008,7.629962844000033],[99.92454815800005,7.631206949000045],[99.92018128100005,7.631590796000069],[99.91861359300003,7.627521878000039],[99.91109270900006,7.624570235000022],[99.90833335900004,7.620505621000063],[99.90924000800004,7.611969336000072],[99.90540528100007,7.608233232000032],[99.90118980600005,7.610830595000039],[99.89991622300005,7.609145542000022],[99.89301223100006,7.606772425000031],[99.88555226100004,7.613926905000028],[99.88056839400008,7.614835065000022],[99.87750380000006,7.617088574000036],[99.87925448700008,7.622078069000054],[99.87499725300006,7.625779605000048],[99.87240673100007,7.626288535000072],[99.86789424700004,7.62343536700007],[99.86333314500007,7.618922446000056],[99.86203005000004,7.615095588000031],[99.84388378000006,7.599076187000037],[99.83454349200008,7.603904139000065],[99.82420411600003,7.598256926000033],[99.81669498600007,7.600742962000027],[99.81049344100006,7.596634531000063],[99.80578203500005,7.595331087000034],[99.80310946600008,7.597901592000028],[99.80066455200006,7.597793920000072],[99.79690365200008,7.590823080000064],[99.79886780100009,7.587626422000028],[99.79882057200007,7.584421678000069],[99.80328443900004,7.583180671000036],[99.80661540600005,7.577288854000074],[99.81254516600006,7.573281655000073],[99.81693935600003,7.566206191000049],[99.82067736700009,7.562998230000062],[99.82149195200009,7.559015810000062],[99.82735535900008,7.552435338000066],[99.83649608600007,7.549065597000038],[99.83581136500004,7.544513609000035],[99.83726114800004,7.541306658000053],[99.82928068100006,7.532752986000048],[99.82871656900005,7.526107611000043],[99.81875919500004,7.521538894000059],[99.82064834300007,7.518871703000059],[99.82188617500003,7.514914763000036],[99.82041722800005,7.512598021000031],[99.82271084700005,7.50839684500005],[99.83302058300006,7.504051200000049],[99.83441895100003,7.501057495000055],[99.83685303800007,7.499708750000025],[99.84257708300004,7.499019179000072],[99.84324542600007,7.494103339000048],[99.85235255700007,7.484478893000073],[99.85374586000006,7.479575839000063],[99.85001431700005,7.476718842000025],[99.85013342400003,7.47307356500005],[99.86012710400007,7.480538398000022],[99.86700739200006,7.483706374000064],[99.88052772900005,7.476092402000063],[99.89389343200008,7.486420723000037],[99.89849300100008,7.488446751000026],[99.89989481500004,7.486713293000037],[99.90220717300008,7.487123071000042],[99.90604270800009,7.492328128000054],[99.90768033700004,7.492047260000049],[99.90656244200005,7.489735599000028],[99.90739220800003,7.488636920000033],[99.91118962100006,7.488989058000072],[99.91349149000007,7.497813872000052],[99.91666808700006,7.498124669000049],[99.92099600900008,7.502180045000046],[99.92258204200004,7.501691028000039],[99.92343854000006,7.49868835500007],[99.92618914300004,7.498917243000051],[99.92756894400009,7.50434983100007],[99.93601115500007,7.511964027000033],[99.93509848500008,7.512951154000064],[99.93934980500006,7.512389282000072],[99.93925850500005,7.514310585000032],[99.94233639000004,7.513686983000071],[99.94437381400007,7.514977697000063],[99.94586110500006,7.513424590000056],[99.95018991200004,7.512968948000037],[99.95278707700004,7.50921164500005],[99.95533514000005,7.513580999000055],[99.96508546000007,7.52236294000005],[99.96402320800007,7.510522854000044],[99.97670520400004,7.511808133000045],[99.98460758900006,7.515994816000045],[99.98560199800005,7.519607045000043],[99.98814782500006,7.52003705900006],[99.98904785300005,7.529919814000039],[99.98717457200007,7.562304285000039],[99.99235661000006,7.572093211000038],[99.98603956300008,7.573176040000021],[99.97972504300009,7.576463016000048],[99.97161806500009,7.57429638900004],[99.97010502500007,7.579955380000058],[99.97211855000006,7.581367129000057],[99.97199067500009,7.583118161000073],[99.98771451400006,7.587683640000023],[99.98602414800007,7.622205705000056],[99.98717770000007,7.638339728000062],[99.98537777600006,7.64170170500006],[99.98132041800005,7.643017189000034],[99.97919712400005,7.640672689000041],[99.97944664800008,7.642043593000039],[99.97737852000006,7.643030363000037]]]}},{"type":"Feature","properties":{"shapeName":"Tamot","shapeISO":"","shapeID":"78962969B20479375564270","shapeGroup":"THA","shapeType":"ADM2"},"geometry":{"type":"Polygon","coordinates":[[[100.10871251000003,7.360179629000072],[100.09162878100005,7.367178770000066],[100.08949531800005,7.367234930000052],[100.08515517300003,7.36262288000006],[100.07699643700005,7.363471504000074],[100.07689708300006,7.366374079000025],[100.07308238500008,7.365378920000069],[100.06478010400008,7.36804719600002],[100.06483266800007,7.373481078000054],[100.06192004700006,7.371297610000056],[100.05891397100004,7.371169049000059],[100.05600675700003,7.368418717000054],[100.05226104000008,7.367734298000073],[100.05148840100009,7.365516198000023],[100.03488869300008,7.363286662000064],[100.02715521600004,7.357532167000045],[100.01625690600008,7.356856351000033],[100.01633008800007,7.348327168000026],[100.01974580100006,7.347670041000072],[100.01956831100006,7.346362184000043],[100.01766126800004,7.34629999200007],[100.01385720800005,7.342417082000054],[100.01281091000004,7.344414396000047],[100.01100806800008,7.34078996300002],[100.00782215500004,7.342022310000061],[100.00735118500006,7.340488331000074],[100.00531082700007,7.34131510900005],[100.00567066800005,7.339533188000075],[100.00384305300008,7.340172669000026],[100.00445096800007,7.337957733000053],[100.00276746100008,7.338445957000033],[99.99994957600006,7.335100504000025],[99.99706890700008,7.335413516000074],[99.99807623700008,7.331868582000027],[99.99574858600005,7.327518602000055],[99.99362440900006,7.328462684000044],[99.99118298400003,7.327333064000072],[99.98711829300004,7.324958297000023],[99.98760712500007,7.323510249000037],[99.98618659000005,7.322482920000027],[99.98603463300009,7.323932245000037],[99.98332047100007,7.323553687000071],[99.98151024800006,7.325960180000038],[99.97783914900003,7.324725704000059],[99.97296361900004,7.326455696000039],[99.97128078800006,7.324323031000063],[99.97109708600004,7.319921955000041],[99.96273411500005,7.313833079000062],[99.95458099900009,7.312912752000045],[99.94840068700006,7.31835133200002],[99.94595803300007,7.314140510000072],[99.93986396200006,7.313511952000056],[99.93976069200005,7.310062983000023],[99.93735010300009,7.307007661000057],[99.93950344500007,7.303381542000068],[99.94096705100009,7.287326454000038],[99.94204945600006,7.286503886000048],[99.94077370300005,7.280759768000053],[99.94471044500006,7.270595134000075],[99.94698064600004,7.269367948000024],[99.94713437800004,7.265749164000056],[99.94474014100007,7.264126136000073],[99.94085056600005,7.255762062000031],[99.93823625600004,7.255731203000039],[99.93596563900007,7.253488485000048],[99.93210597500007,7.244644226000048],[99.93337291900008,7.240037613000027],[99.93588006600004,7.240167568000061],[99.93565032200007,7.23874548200007],[99.93969390800004,7.23582338600005],[99.93843295600004,7.232532252000055],[99.94135781800009,7.231480261000058],[99.94309733900008,7.226191636000067],[99.94707767600005,7.223009115000025],[99.94655014800009,7.219694553000068],[99.94910239500007,7.217194531000075],[99.94862180200005,7.213248693000025],[99.94460076400009,7.214766147000034],[99.94405297200007,7.213786484000025],[99.94856212600007,7.203698755000062],[99.95197423100007,7.200973429000044],[99.95808786500004,7.199451934000024],[99.96839592400005,7.198945789000049],[99.97257101500009,7.211334394000062],[99.97577834500004,7.211966955000037],[99.98153427600005,7.216370115000075],[99.98891612600005,7.214638064000042],[99.99320090300006,7.21182959600003],[99.99558896000008,7.212195731000065],[99.99860191400006,7.21000420200005],[99.99937808400006,7.207629187000066],[100.00857060400006,7.213927365000075],[100.01166657700008,7.210323190000054],[100.02704558900007,7.208337608000022],[100.03270949600005,7.202779490000069],[100.03851365900005,7.202252590000057],[100.04945491600006,7.198564733000069],[100.05333236000007,7.206081503000064],[100.05096743600006,7.212495767000064],[100.05102138400008,7.216716445000031],[100.05701623300007,7.219965543000058],[100.05699754200003,7.222892787000035],[100.06369874400008,7.223900655000023],[100.06577591800004,7.227086814000074],[100.06841977300007,7.227261938000026],[100.06903559100004,7.230555919000039],[100.07625525000009,7.23175010500006],[100.07961935200007,7.23514904600006],[100.08406076100005,7.235972445000073],[100.08531541800005,7.238094945000057],[100.08377126500005,7.241150839000056],[100.08449130800005,7.242301901000076],[100.08649624900005,7.24178868000007],[100.09309643000006,7.248716088000037],[100.09211001400007,7.254228304000037],[100.09424222800004,7.256012287000033],[100.09318360500004,7.258552211000051],[100.09461899700005,7.260315677000051],[100.09503315700005,7.265284459000043],[100.10498459500008,7.267295420000039],[100.10728790400003,7.26412250900006],[100.11077952100004,7.263262132000023],[100.11290586600006,7.265413626000054],[100.12384455300008,7.269164418000059],[100.12286778000004,7.274601783000037],[100.11998440500008,7.276703533000045],[100.12286733000008,7.280577616000073],[100.12334024900008,7.284296186000063],[100.11875312200004,7.285950369000034],[100.117367,7.290513815000054],[100.11332155100007,7.291902348000065],[100.11227719400006,7.293763851000051],[100.11643010000006,7.296532847000037],[100.12292778800008,7.297445071000027],[100.12311408200009,7.301096245000053],[100.11736564800003,7.311238998000022],[100.11662253100008,7.317046179000045],[100.12041564000003,7.322009183000034],[100.12181454800003,7.327156614000046],[100.12920195200007,7.335083476000023],[100.12947827600004,7.344560578000028],[100.13332075200003,7.348286029000064],[100.13631085000009,7.354511264000053],[100.13479124600008,7.358902287000035],[100.13153956700006,7.359592229000043],[100.11623981500009,7.354453573000058],[100.11085472200006,7.355764295000029],[100.10871251000003,7.360179629000072]]]}}]};
  Promise.resolve(embeddedPhatthalungDistricts)
    .then(geo=>{
      const features=(geo.features || []).filter(f=>{
        const name=normalizeDistrict(f.properties?.shapeName || f.properties?.ADM2_EN || '');
        return Object.keys(districtNameLookup).some(k=>k===name || name.includes(k) || k.includes(name));
      });
      if(!features.length){console.warn('PPM: no district boundaries matched',geo);pointCount.textContent += ' • ไม่พบข้อมูลขอบเขต';return;}
      districtGeoData={type:'FeatureCollection',features};
      districtBoundaryLayer=L.geoJSON(districtGeoData,{
        pane:'districtAreas',
        renderer:districtSvgRenderer,
        style:styleDistrictFeature,
        onEachFeature:(feature,layer)=>{
          const name=feature.properties?.shapeName || feature.properties?.ADM2_EN || '';
          const label=districtLabel(name);
          layer.bindTooltip(districtHoverHtml(label),{sticky:true,direction:'top',offset:[0,-12],opacity:1,className:'ppm-district-tooltip'});
          layer.on('mouseover',()=>{layer.setStyle({weight:4,color:'#0c5e56',fillOpacity:.52});layer.bringToFront();});
          layer.on('mouseout',()=>refreshDistrictPolygons());
          layer.on('click',()=>{
            const p=tambonPoints.find(p=>p.district===label);
            if(p){districtSelect.value=p.district_code;updateTambonOptions();drawTambons();refreshDistrictPolygons();refreshTambonBoundary();}
            ppmMap.fitBounds(layer.getBounds(),{padding:[28,28],maxZoom:11});
          });
        }
      }).addTo(ppmMap);
      // Dedicated pane keeps colored polygons above the map tiles but below markers.
      // District labels are fixed at the centroid of each district polygon.
      districtBoundaryLayer.eachLayer(layer=>{
        const name=layer.feature?.properties?.shapeName || layer.feature?.properties?.ADM2_EN || '';
        const center=layer.getBounds().getCenter();
        L.marker(center,{interactive:false,pane:'districtLabels',icon:L.divIcon({
          className:'ppm-district-label-icon',
          html:'<span>'+escapeHtml(districtLabel(name))+'</span>',iconSize:[110,24],iconAnchor:[55,12]
        })}).addTo(districtLabelLayer);
      });
      // Keep markers visible above polygons.
      markerLayer.eachLayer(layer=>layer.bringToFront?.());
      if(!districtSelect.value) ppmMap.fitBounds(districtBoundaryLayer.getBounds(),{padding:[28,28],maxZoom:10});
      refreshDistrictPolygons();
      console.info('PPM: district boundaries drawn:',districtBoundaryLayer.getLayers().length);
      pointCount.textContent += ' • เส้นเขต '+districtBoundaryLayer.getLayers().length+' อำเภอ';
    }).catch(err=>{ console.error('PPM district boundary error:',err); pointCount.textContent += ' • แสดงเส้นเขตอำเภอไม่สำเร็จ'; });
  districtSelect.addEventListener('change',refreshDistrictPolygons);

  // Reset the two local map filters too.
  document.getElementById('ppmMapReset')?.addEventListener('click', () => {
    districtSelect.value = '';updateTambonOptions();drawTambons();refreshTambonBoundary();refreshDistrictPolygons();
  });

  setTimeout(() => ppmMap.invalidateSize(), 250);
}

/* countup KPI + loading while filtering */
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.countup').forEach(el => {
        const num = Number(el.dataset.count || 0);

        if (window.countUp && window.countUp.CountUp) {
            const counter = new window.countUp.CountUp(el, num, {
                duration: 1.35,
                separator: ','
            });

            if (!counter.error) {
                counter.start();
                return;
            }
        }

        el.textContent = new Intl.NumberFormat('th-TH').format(num);
    });

    const loading = document.getElementById('loadingOverlay');

    document.querySelectorAll('.filter-card a.dropdown-item, .filter-card a.btn').forEach(el => {
        el.addEventListener('click', () => {
            if (loading) loading.style.display = 'flex';
        });
    });
});

</script>

<div id="loadingOverlay">
    <div class="loading-card">
        <div class="spinner-border text-success" role="status"></div>
        <div>กำลังโหลดข้อมูล...</div>
    </div>
</div>

</body>
</html>