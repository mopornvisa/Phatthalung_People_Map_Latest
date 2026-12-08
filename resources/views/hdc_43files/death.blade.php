<!DOCTYPE html>

<html lang="th">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>แฟ้ม DEATH | {{ $hospitalName }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        :root{--gov-primary:#0B4F6C;--gov-primary-dark:#083B50;--gov-accent:#0F766E;--gov-bg:#F4F7FB;--gov-border:#E2E8F0;--gov-text:#1F2937;--gov-muted:#64748B}

        *{box-sizing:border-box} body{margin:0;background:var(--gov-bg);color:var(--gov-text);font-family:'Prompt',sans-serif;font-size:13px}

        .page-wrapper{max-width:1600px;margin:auto;padding:28px 32px;min-height:100vh}

        .gov-header,.summary-card,.filter-card,.table-card{background:#fff;border:1px solid var(--gov-border);border-radius:16px;box-shadow:0 3px 18px rgba(15,23,42,.035)}

        .gov-header{overflow:hidden;margin-bottom:24px}.gov-header-top{padding:14px 26px;background:#F8FAFC;border-bottom:1px solid var(--gov-border)}

        .back-link{display:inline-flex;align-items:center;gap:8px;color:var(--gov-primary);text-decoration:none;font-size:12px;font-weight:600}.back-link:hover{color:var(--gov-accent)}

        .gov-header-content{display:flex;align-items:center;gap:20px;padding:28px 30px}.gov-title-icon{width:64px;height:64px;flex-shrink:0;border-radius:16px;background:#FDECEC;color:#B42318;display:flex;align-items:center;justify-content:center;font-size:30px}

        .header-path{color:var(--gov-accent);font-size:11px;font-weight:600;margin-bottom:6px}.page-title{margin:0;color:var(--gov-primary-dark);font-size:28px;font-weight:700}.page-subtitle{margin-top:6px;color:var(--gov-muted);font-size:13px;line-height:1.8}

        .hospital-text{display:inline-flex;align-items:center;gap:5px;margin-top:12px;padding:7px 12px;background:#F0F7F7;border:1px solid #D8EAE8;border-radius:8px;color:#365B5B;font-size:11px}

        .section-title{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px}.section-title h5{margin:0;color:var(--gov-primary-dark);font-size:16px;font-weight:700}.section-title span{color:var(--gov-muted);font-size:11px;background:#E8EEF3;border-radius:20px;padding:5px 10px}

        .summary-card{padding:22px 24px;height:100%}.summary-inner{display:flex;justify-content:space-between;align-items:center;gap:12px}.summary-label{color:var(--gov-muted);font-size:12px;font-weight:500;margin-bottom:10px}.summary-value{color:var(--gov-primary-dark);font-size:32px;font-weight:700;line-height:1.2}.summary-unit{color:var(--gov-muted);font-size:12px;font-weight:400}.summary-icon{width:50px;height:50px;border-radius:14px;background:#E8F2F5;color:var(--gov-primary);display:flex;justify-content:center;align-items:center;font-size:23px}

        .filter-card,.table-card{overflow:hidden}.filter-header,.table-card-header{padding:17px 22px;border-bottom:1px solid var(--gov-border)}.filter-title{margin:0;color:var(--gov-primary-dark);font-size:14px;font-weight:700}.filter-body{padding:22px}

        .form-label{color:#475569;font-size:12px;font-weight:600;margin-bottom:8px}.form-control,.form-select,.input-group-text{min-height:44px;border-color:#D5DEE8;border-radius:8px;font-size:12px}.input-group-text{background:#F8FAFC;color:#64748B;border-radius:8px 0 0 8px}.input-group>.form-control{border-radius:0 8px 8px 0}.form-control:focus,.form-select:focus{border-color:var(--gov-accent);box-shadow:0 0 0 3px rgba(15,118,110,.1)}

        .btn-search{background:var(--gov-primary);color:#fff;border:1px solid var(--gov-primary);border-radius:8px;min-height:44px;font-size:12px;font-weight:600}.btn-search:hover{background:var(--gov-primary-dark);color:#fff}.btn-reset{border:1px solid #D5DEE8;background:#fff;color:#64748B;border-radius:8px;min-height:44px}

        .table-card-header{display:flex;justify-content:space-between;align-items:center;gap:15px}.table-caption{color:var(--gov-accent);font-size:11px;font-weight:600;margin-bottom:4px}.table-title{margin:0;color:var(--gov-primary-dark);font-size:16px;font-weight:700}.result-count{color:var(--gov-primary);font-size:12px;background:#E8F2F5;border-radius:20px;padding:7px 12px;white-space:nowrap}

        .table-responsive{max-height:650px;overflow:auto}.table{margin-bottom:0;min-width:1250px}.table thead th{position:sticky;top:0;z-index:5;background:#F1F5F9;color:#475569;font-size:11px;font-weight:700;padding:15px 14px;border-bottom:1px solid #DCE4ED;white-space:nowrap}.table tbody td{padding:15px 14px;border-bottom:1px solid #EDF1F5;font-size:12px;vertical-align:middle;color:#475569;white-space:nowrap}.table tbody tr:hover{background:#F7FAFC}.code-text{font-family:ui-monospace,Consolas,monospace;color:#64748B;font-size:11px}

        .badge-soft{display:inline-flex;align-items:center;gap:5px;padding:6px 10px;border-radius:20px;font-size:11px;font-weight:600}.badge-in{background:#ECFDF5;color:#166534}.badge-out{background:#FFF7ED;color:#C2410C}.badge-preg{background:#F5F3FF;color:#6D28D9}

        .btn-detail{display:inline-flex;align-items:center;justify-content:center;gap:6px;background:#E8F2F5;color:var(--gov-primary);border:1px solid #D2E4EA;border-radius:8px;padding:8px 12px;font-size:11px;font-weight:600}.btn-detail:hover{background:var(--gov-primary-dark);color:#fff}

        .death-modal .modal-content{border:0;border-radius:18px;overflow:hidden}.death-modal .modal-header{background:var(--gov-primary);color:#fff;padding:20px 24px;border:0}.death-modal .modal-body{background:#F8FAFC;padding:24px}.detail-section-title{font-size:13px;font-weight:700;color:var(--gov-primary-dark);margin:8px 0 14px;padding-bottom:10px;border-bottom:1px solid var(--gov-border)}.detail-item{background:#fff;border:1px solid var(--gov-border);border-radius:10px;padding:13px 15px;height:100%}.detail-label{color:var(--gov-muted);font-size:11px;margin-bottom:6px}.detail-value{color:#1E293B;font-size:12px;font-weight:600;word-break:break-word}.empty-state{padding:48px!important;text-align:center;color:#94A3B8!important}

        .pagination-box{padding:18px 22px;border-top:1px solid var(--gov-border)}.pagination-box .pagination{margin-bottom:0;flex-wrap:wrap;gap:4px}.pagination-box .page-link{border-radius:7px!important;color:var(--gov-primary);border-color:var(--gov-border);font-size:12px}.pagination-box .page-item.active .page-link{background:var(--gov-primary);border-color:var(--gov-primary);color:#fff}.footer-text{text-align:center;color:#94A3B8;font-size:11px;margin-top:22px}

       /* =========================================================

   DEATH DETAIL MODAL - CLEAN & ORGANIZED

========================================================= */

.death-modal .modal-dialog{

    max-width:1100px;

}

.death-modal .modal-content{

    border:0;

    border-radius:18px;

    overflow:hidden;

    box-shadow:0 24px 60px rgba(15,23,42,.20);

}

.death-modal .modal-header{

    background:var(--gov-primary);

    color:#fff;

    padding:20px 26px;

    border:0;

}

.death-modal .modal-title{

    font-size:18px;

    font-weight:700;

}

.death-modal .modal-body{

    background:#F6F8FB;

    padding:24px;

}

/* หัวข้อแต่ละหมวด */

.detail-section-title{

    display:flex;

    align-items:center;

    gap:9px;

    margin:8px 0 12px;

    padding:0;

    border:0;

    color:#163E52;

    font-size:14px;

    font-weight:700;

}

.detail-section-title::before{

    content:"";

    width:4px;

    height:20px;

    border-radius:10px;

    background:#0F766E;

}

/* กล่องข้อมูลทั่วไป */

.detail-item{

    background:#fff;

    border:1px solid #E2E8F0;

    border-radius:10px;

    padding:13px 15px;

    height:100%;

    box-shadow:none;

}

.detail-label{

    color:#64748B;

    font-size:10.5px;

    font-weight:500;

    margin-bottom:5px;

}

.detail-value{

    color:#1E293B;

    font-size:12px;

    font-weight:600;

    line-height:1.6;

}

/* ===========================

   ข้อมูลโรค

=========================== */

.disease-item{

    position:relative;

    padding:15px 16px 15px 18px;

    border-left:3px solid #0F766E;

}

.disease-head{

    display:flex;

    align-items:center;

    gap:9px;

    margin-bottom:9px;

}

.disease-code{

    display:inline-flex;

    align-items:center;

    justify-content:center;

    margin:0;

    padding:4px 9px;

    border-radius:6px;

    background:#E8F2F5;

    color:#0B4F6C;

    font-family:ui-monospace,Consolas,monospace;

    font-size:11px;

    font-weight:700;

}

.disease-th{

    color:#1E293B;

    font-size:12.5px;

    font-weight:600;

    line-height:1.6;

    margin-bottom:3px;

}

.disease-en{

    color:#64748B;

    font-size:10.5px;

    font-weight:400;

    line-height:1.55;

}

/* เส้นคั่นหมวด */

.detail-group{

    margin-bottom:24px;

}

.detail-group + .detail-group{

    padding-top:4px;

}

/* footer */

.death-modal .modal-footer{

    background:#fff;

    border-top:1px solid #E5E7EB !important;

    padding:14px 24px !important;

}

.death-modal .modal-footer .btn{

    min-width:90px;

    border-radius:8px;

    font-size:12px;

}

/* มือถือ */

@media(max-width:768px){

    .death-modal .modal-body{

        padding:16px;

    }

    .death-modal .modal-header{

        padding:17px 18px;

    }

}

/* =========================================================
   DEATH MODAL FINAL - CLEAN & EASY TO READ
========================================================= */
.death-modal .modal-dialog{max-width:1080px}
.death-modal .modal-content{border:0;border-radius:18px;overflow:hidden;box-shadow:0 25px 65px rgba(15,23,42,.22)}
.death-modal .modal-header{padding:20px 26px;background:#0B4F6C;color:#fff;border:0}
.death-modal .modal-title{font-size:17px;font-weight:700}
.death-modal .modal-body{padding:22px;background:#F4F7FA}
.death-section{margin-bottom:16px;background:#fff;border:1px solid #E1E8EF;border-radius:12px;overflow:hidden}
.death-section-header{display:flex;align-items:center;gap:10px;padding:12px 17px;background:#F8FAFC;border-bottom:1px solid #E5EAF0;color:#123E52;font-size:12.5px;font-weight:700}
.death-section-header>i{display:flex;align-items:center;justify-content:center;width:29px;height:29px;flex-shrink:0;border-radius:7px;background:#E7F2F2;color:#0F766E;font-size:14px}
.section-helper{margin-top:2px;color:#94A3B8;font-size:9.5px;font-weight:400}
.death-section-body{padding:15px 17px}
.info-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));border:1px solid #EDF1F5;border-radius:9px;overflow:hidden}
.info-box{min-height:64px;padding:11px 13px;background:#fff;border-right:1px solid #EDF1F5;border-bottom:1px solid #EDF1F5}
.info-box:nth-child(3n){border-right:0}
.info-label{margin-bottom:5px;color:#7B8794;font-size:9.5px;font-weight:500}
.info-value{color:#25364A;font-size:11.5px;font-weight:600;line-height:1.55;word-break:break-word}
.cause-table-header{display:grid;grid-template-columns:180px 90px minmax(0,1fr);gap:12px;padding:8px 12px;margin-bottom:2px;background:#F8FAFC;border-radius:7px;color:#94A3B8;font-size:9.5px;font-weight:600}
.cause-list{width:100%}
.cause-row{display:grid;grid-template-columns:180px 90px minmax(0,1fr);gap:12px;align-items:center;padding:12px;border-bottom:1px solid #EDF1F5}
.cause-row:last-child{border-bottom:0}.cause-row:hover{background:#FAFCFD}
.cause-label{display:flex;align-items:center;gap:9px;color:#475569;font-size:10.5px;font-weight:600}
.cause-letter{display:flex;align-items:center;justify-content:center;width:27px;height:27px;flex-shrink:0;border-radius:7px;background:#EEF3F6;color:#476171;font-size:10px;font-weight:700}
.cause-letter.other{background:#F4F1F8;color:#75558B}
.cause-code{display:inline-flex;align-items:center;justify-content:center;min-width:58px;padding:5px 8px;border-radius:6px;background:#E7F1F4;color:#0B4F6C;font-family:ui-monospace,Consolas,monospace;font-size:10.5px;font-weight:700}
.cause-description{min-width:0}.cause-th{color:#243444;font-size:11.5px;font-weight:600;line-height:1.5}.cause-en{margin-top:2px;color:#7C8A9A;font-size:9.5px;font-weight:400;line-height:1.45}.cause-empty{color:#A0AAB5;font-size:10.5px}
.cause-row.main-cause{margin-top:7px;border:1px solid #CEE5E1;border-radius:9px;background:#F2F9F7}.cause-row.main-cause:hover{background:#F2F9F7}.cause-letter.main{background:#0F766E;color:#fff}.main-cause-title{color:#0F5F59;font-size:11px;font-weight:700}.main-cause-subtitle{margin-top:1px;color:#8AA09E;font-size:8.5px;font-weight:500}.main-code{background:#DDEFEA;color:#0F5F59}
.status-code{display:inline-flex;align-items:center;justify-content:center;min-width:25px;height:22px;padding:0 6px;margin-right:5px;border-radius:5px;background:#E8F2F5;color:#0B4F6C;font-size:9.5px;font-weight:700}
.death-modal .modal-footer{padding:13px 22px!important;background:#fff;border-top:1px solid #E5EAF0!important}.death-modal .modal-footer .btn{min-width:85px;border-radius:7px;font-size:11px}
@media(max-width:768px){.death-modal .modal-body{padding:13px}.info-grid{grid-template-columns:1fr}.info-box{border-right:0}.cause-table-header{display:none}.cause-row{grid-template-columns:1fr;gap:7px;align-items:start}.cause-code{width:max-content}}

</style>

</head>

<body>

@include('layouts.topbar')

<div class="page-wrapper">

    <section class="gov-header">

        <div class="gov-header-top">

            <a href="{{ route('hdc_43files.charat', ['hospitalCode' => $hospitalCode]) }}" class="back-link"><i class="bi bi-arrow-left"></i> กลับไปหน้ารายการ 43 แฟ้ม</a>

        </div>

        <div class="gov-header-content">

            <div class="gov-title-icon"><i class="bi bi-heart-pulse"></i></div>

            <div>

                <div class="header-path">ระบบข้อมูลสุขภาพ 43 แฟ้ม / แฟ้ม DEATH</div>

                <h1 class="page-title">ข้อมูลการเสียชีวิต</h1>

                <div class="page-subtitle">ข้อมูลประวัติการเสียชีวิตของประชาชนในเขตรับผิดชอบ และผู้ป่วยที่มารับบริการ</div>

                <div class="hospital-text"><i class="bi bi-hospital"></i> หน่วยบริการ: <strong>{{ $hospitalName }}</strong></div>

            </div>

        </div>

    </section>

    <div class="section-title"><h5><i class="bi bi-bar-chart me-2"></i>ภาพรวมข้อมูลการเสียชีวิต</h5><span>แฟ้ม DEATH</span></div>

    <div class="row g-3 mb-4">

        <div class="col-lg-3 col-md-6"><div class="summary-card"><div class="summary-inner"><div><div class="summary-label">รายการทั้งหมด</div><div class="summary-value">{{ number_format($total) }} <span class="summary-unit">รายการ</span></div></div><div class="summary-icon"><i class="bi bi-file-medical"></i></div></div></div></div>

        <div class="col-lg-3 col-md-6"><div class="summary-card"><div class="summary-inner"><div><div class="summary-label">เสียชีวิตในสถานพยาบาล</div><div class="summary-value">{{ number_format($inHospitalCount) }} <span class="summary-unit">รายการ</span></div></div><div class="summary-icon"><i class="bi bi-hospital"></i></div></div></div></div>

        <div class="col-lg-3 col-md-6"><div class="summary-card"><div class="summary-inner"><div><div class="summary-label">เสียชีวิตนอกสถานพยาบาล</div><div class="summary-value">{{ number_format($outHospitalCount) }} <span class="summary-unit">รายการ</span></div></div><div class="summary-icon"><i class="bi bi-house-heart"></i></div></div></div></div>

        <div class="col-lg-3 col-md-6"><div class="summary-card"><div class="summary-inner"><div><div class="summary-label">เกี่ยวข้องกับการตั้งครรภ์/คลอด</div><div class="summary-value">{{ number_format($pregnancyDeathCount) }} <span class="summary-unit">รายการ</span></div></div><div class="summary-icon"><i class="bi bi-person-hearts"></i></div></div></div></div>

    </div>

    <section class="filter-card mb-4">

        <div class="filter-header"><h5 class="filter-title"><i class="bi bi-funnel me-2"></i>ค้นหาและกรองข้อมูลการเสียชีวิต</h5></div>

        <div class="filter-body">

            <form method="GET" action="{{ route('hdc_43files.charat.death') }}">

                <input type="hidden" name="hospital_code" value="{{ $hospitalCode }}">

                <input type="hidden" name="per_page" value="{{ request('per_page', 10) }}">

                <div class="row g-3">

                    <div class="col-lg-5">

                        <label class="form-label">ค้นหาข้อมูล</label>

                        <div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span><input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="ค้นหา PID, CID, AN, SEQ, รหัสโรค, สาเหตุการตาย หรือหน่วยบริการ"></div>

                    </div>

                    <div class="col-lg-2 col-md-6">

                        <label class="form-label">สถานที่ตาย</label>

                        <select name="death_place" class="form-select">

                            <option value="">ทุกสถานที่</option>

                            @foreach($deathPlaces as $place)

                                <option value="{{ $place->code }}" {{ request('death_place') === (string)$place->code ? 'selected' : '' }}>{{ $place->code }} - {{ $place->description }}</option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-lg-3 col-md-6">

                        <label class="form-label">การตั้งครรภ์และการคลอด</label>

                        <select name="pregdeath" class="form-select">

                            <option value="">ทั้งหมด</option>

                            @foreach($pregnancyDeliveryStatuses as $status)

                                <option value="{{ $status->code }}" {{ request('pregdeath') === (string)$status->code ? 'selected' : '' }}>{{ $status->code }} - {{ $status->description }}</option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-lg-2 d-flex align-items-end"><div class="d-flex gap-2 w-100"><button type="submit" class="btn btn-search flex-fill"><i class="bi bi-search me-1"></i>ค้นหา</button><a href="{{ route('hdc_43files.charat.death', ['hospital_code'=>$hospitalCode]) }}" class="btn btn-reset px-3" title="ล้างการค้นหา"><i class="bi bi-arrow-counterclockwise"></i></a></div></div>

                </div>

            </form>

        </div>

    </section>

    <section class="table-card">

        <div class="table-card-header"><div><div class="table-caption">43 แฟ้ม / DEATH</div><h5 class="table-title">รายการข้อมูลการเสียชีวิต</h5></div><div class="result-count"><i class="bi bi-file-medical me-1"></i>พบ {{ number_format($deaths->total()) }} รายการ</div></div>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead><tr><th class="text-center">ลำดับ</th><th>ทะเบียนบุคคล</th><th>เลขบัตรประชาชน</th><th>วันที่เสียชีวิต</th><th>สถานที่ตาย</th><th>สาเหตุการตาย</th><th>การตั้งครรภ์/การคลอด</th><th>หน่วยบริการที่เสียชีวิต</th><th class="text-center">รายละเอียด</th></tr></thead>

                <tbody>

                @forelse($deaths as $death)

                   @php

    // ชื่อสถานะการตั้งครรภ์
    // ถ้ารหัสไม่มีใน pregnancy_delivery_status ให้แสดง -
    $pregnancyDeliveryName = $death->pregnancy_delivery_name ?? '-';

    // ชื่อสถานที่ตาย
    $deathPlaceName = $death->death_place_name ?? '-';


    /*
    |--------------------------------------------------------------------------
    | วันที่เสียชีวิต
    |--------------------------------------------------------------------------
    | รูปแบบจากฐานข้อมูล: YYYYMMDD
    | ตัวอย่าง 20260221
    | แสดงผล: 21/02/2569
    */

    $deathDate = '-';

    if (
        !empty($death->DDEATH) &&
        preg_match('/^\d{8}$/', (string) $death->DDEATH)
    ) {

        $year  = intval(substr($death->DDEATH, 0, 4)) + 543;
        $month = substr($death->DDEATH, 4, 2);
        $day   = substr($death->DDEATH, 6, 2);

        $deathDate = $day . '/' . $month . '/' . $year;
    }


    /*
    |--------------------------------------------------------------------------
    | วันที่ปรับปรุงข้อมูล
    |--------------------------------------------------------------------------
    | รูปแบบจากฐานข้อมูล: YYYYMMDDHHMMSS
    | ตัวอย่าง 20260221143000
    | แสดงผล: 21/02/2569 14:30
    */

    $updatedAt = '-';

    if (
        !empty($death->D_UPDATE) &&
        preg_match('/^\d{14}$/', (string) $death->D_UPDATE)
    ) {

        $year   = intval(substr($death->D_UPDATE, 0, 4)) + 543;
        $month  = substr($death->D_UPDATE, 4, 2);
        $day    = substr($death->D_UPDATE, 6, 2);
        $hour   = substr($death->D_UPDATE, 8, 2);
        $minute = substr($death->D_UPDATE, 10, 2);

        $updatedAt =
            $day . '/' .
            $month . '/' .
            $year . ' ' .
            $hour . ':' .
            $minute;
    }


    /*
    |--------------------------------------------------------------------------
    | หน่วยบริการที่เสียชีวิต
    |--------------------------------------------------------------------------
    */

    $deathHospital = !empty($death->HOSP9_DEATH)
        ? $death->HOSP9_DEATH
        : (!empty($death->HOSPDEATH)
            ? $death->HOSPDEATH
            : '-');

@endphp

                    <tr>

                        <td class="text-center text-muted">{{ $deaths->firstItem() + $loop->index }}</td>

                        <td class="code-text">{{ $death->PID ?: '-' }}</td>

                        <td class="code-text">{{ $death->CID ?: '-' }}</td>

                        <td>{{ $deathDate }}</td>

                        <td>@if((string)$death->PDEATH==='1')<span class="badge-soft badge-in"><i class="bi bi-hospital"></i>{{ $deathPlaceName }}</span>@elseif((string)$death->PDEATH==='2')<span class="badge-soft badge-out"><i class="bi bi-geo-alt"></i>{{ $deathPlaceName }}</span>@else{{ $deathPlaceName }}@endif</td>

                        <td class="code-text">{{ $death->CDEATH ?: ($death->CDEATH_A ?: '-') }}</td>

                        <td>

    @if(!empty($death->pregnancy_delivery_name))

        <span class="badge-soft badge-preg">

            {{ $death->pregnancy_delivery_name }}

        </span>

    @else

        -

    @endif

</td>

                        <td class="code-text">{{ $deathHospital }}</td>

                        <td class="text-center"><button type="button" class="btn btn-detail" data-bs-toggle="modal" data-bs-target="#deathModal{{ $loop->index }}"><i class="bi bi-eye"></i>ดูเพิ่มเติม</button></td>

                    </tr>

                    @push('death-modals')
<div class="modal fade death-modal" id="deathModal{{ $loop->index }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold mb-1"><i class="bi bi-file-medical me-2"></i>รายละเอียดข้อมูลการเสียชีวิต</h5>
                    <div class="small opacity-75">PID: {{ $death->PID ?: '-' }} <span class="mx-2">•</span> วันที่เสียชีวิต: {{ $deathDate }}</div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="ปิด"></button>
            </div>

            <div class="modal-body">
                <div class="death-section">
                    <div class="death-section-header"><i class="bi bi-person-vcard"></i><span>ข้อมูลบุคคลและหน่วยบริการ</span></div>
                    <div class="death-section-body"><div class="info-grid">
                        <div class="info-box"><div class="info-label">ทะเบียนบุคคล </div><div class="info-value">{{ $death->PID ?: '-' }}</div></div>
                        <div class="info-box"><div class="info-label">เลขบัตรประชาชน </div><div class="info-value">{{ $death->CID ?: '-' }}</div></div>
                        <div class="info-box"><div class="info-label">วันที่เสียชีวิต</div><div class="info-value">{{ $deathDate }}</div></div>
                        <div class="info-box"><div class="info-label">รหัสหน่วยบริการ</div><div class="info-value code-text">{{ $death->HOSPCODE ?: '-' }}</div></div>
                        <div class="info-box"><div class="info-label">รหัสหน่วยบริการ 9 หลัก</div><div class="info-value code-text">{{ $death->HOSPCODE9 ?: '-' }}</div></div>
                        <div class="info-box"><div class="info-label">เลขที่ผู้ป่วยใน </div><div class="info-value">{{ $death->AN ?: '-' }}</div></div>
                    </div></div>
                </div>

                <div class="death-section">
                    <div class="death-section-header"><i class="bi bi-clipboard2-pulse"></i><div><div>สาเหตุการเสียชีวิต</div></div></div>
                    <div class="death-section-body">
                        <div class="cause-table-header"><div>รายการ</div><div>รหัส</div><div>รายละเอียดโรค</div></div>
                        <div class="cause-list">
<div class="cause-row">
    <div class="cause-label"><span class="cause-letter">A</span><span>สาเหตุการตาย A</span></div>
    <div>@if(!empty($death->CDEATH_A))<span class="cause-code">{{ $death->CDEATH_A }}</span>@else<span class="cause-empty">-</span>@endif</div>
    <div class="cause-description">
        @if(!empty($death->CDEATH_A))
            <div class="cause-th">{{ $death->cdeath_a_name_th ?: 'ไม่พบชื่อโรคภาษาไทย' }}</div>
            <div class="cause-en">{{ $death->cdeath_a_name_en ?: 'English name not found' }}</div>
        @else
            <span class="cause-empty">ไม่มีข้อมูล</span>
        @endif
    </div>
</div>
<div class="cause-row">
    <div class="cause-label"><span class="cause-letter">B</span><span>สาเหตุการตาย B</span></div>
    <div>@if(!empty($death->CDEATH_B))<span class="cause-code">{{ $death->CDEATH_B }}</span>@else<span class="cause-empty">-</span>@endif</div>
    <div class="cause-description">
        @if(!empty($death->CDEATH_B))
            <div class="cause-th">{{ $death->cdeath_b_name_th ?: 'ไม่พบชื่อโรคภาษาไทย' }}</div>
            <div class="cause-en">{{ $death->cdeath_b_name_en ?: 'English name not found' }}</div>
        @else
            <span class="cause-empty">ไม่มีข้อมูล</span>
        @endif
    </div>
</div>
<div class="cause-row">
    <div class="cause-label"><span class="cause-letter">C</span><span>สาเหตุการตาย C</span></div>
    <div>@if(!empty($death->CDEATH_C))<span class="cause-code">{{ $death->CDEATH_C }}</span>@else<span class="cause-empty">-</span>@endif</div>
    <div class="cause-description">
        @if(!empty($death->CDEATH_C))
            <div class="cause-th">{{ $death->cdeath_c_name_th ?: 'ไม่พบชื่อโรคภาษาไทย' }}</div>
            <div class="cause-en">{{ $death->cdeath_c_name_en ?: 'English name not found' }}</div>
        @else
            <span class="cause-empty">ไม่มีข้อมูล</span>
        @endif
    </div>
</div>
<div class="cause-row">
    <div class="cause-label"><span class="cause-letter">D</span><span>สาเหตุการตาย D</span></div>
    <div>@if(!empty($death->CDEATH_D))<span class="cause-code">{{ $death->CDEATH_D }}</span>@else<span class="cause-empty">-</span>@endif</div>
    <div class="cause-description">
        @if(!empty($death->CDEATH_D))
            <div class="cause-th">{{ $death->cdeath_d_name_th ?: 'ไม่พบชื่อโรคภาษาไทย' }}</div>
            <div class="cause-en">{{ $death->cdeath_d_name_en ?: 'English name not found' }}</div>
        @else
            <span class="cause-empty">ไม่มีข้อมูล</span>
        @endif
    </div>
</div>
<div class="cause-row">
    <div class="cause-label"><span class="cause-letter other">+</span><span>โรคหรือภาวะอื่น</span></div>
    <div>@if(!empty($death->ODISEASE))<span class="cause-code">{{ $death->ODISEASE }}</span>@else<span class="cause-empty">-</span>@endif</div>
    <div class="cause-description">
        @if(!empty($death->ODISEASE))
            <div class="cause-th">{{ $death->odisease_name_th ?: 'ไม่พบชื่อโรคภาษาไทย' }}</div>
            <div class="cause-en">{{ $death->odisease_name_en ?: 'English name not found' }}</div>
        @else
            <span class="cause-empty">ไม่มีข้อมูล</span>
        @endif
    </div>
</div>
<div class="cause-row main-cause">
    <div class="cause-label"><span class="cause-letter main">✓</span><span>สาเหตุการตาย (CDEATH)</span></div>
    <div>@if(!empty($death->CDEATH))<span class="cause-code main-code">{{ $death->CDEATH }}</span>@else<span class="cause-empty">-</span>@endif</div>
    <div class="cause-description">
        @if(!empty($death->CDEATH))
            <div class="cause-th">{{ $death->cdeath_name_th ?: 'ไม่พบชื่อโรคภาษาไทย' }}</div>
            <div class="cause-en">{{ $death->cdeath_name_en ?: 'English name not found' }}</div>
        @else
            <span class="cause-empty">ไม่มีข้อมูล</span>
        @endif
    </div>
</div>
                        </div>
                    </div>
                </div>

                <div class="death-section">
                    <div class="death-section-header"><i class="bi bi-geo-alt"></i><span>สถานที่ตายและข้อมูลที่เกี่ยวข้อง</span></div>
                    <div class="death-section-body"><div class="info-grid">
                        <div class="info-box"><div class="info-label">สถานที่ตาย</div><div class="info-value">@if(!empty($death->death_place_name))<span class="status-code">{{ $death->PDEATH }}</span>{{ $death->death_place_name }}@else-@endif</div></div>
                        <div class="info-box"><div class="info-label">การตั้งครรภ์และการคลอด</div><div class="info-value">@if(!empty($death->pregnancy_delivery_name))<span class="status-code">{{ $death->PREGDEATH }}</span>{{ $death->pregnancy_delivery_name }}@else-@endif</div></div>
                        <div class="info-box"><div class="info-label">หน่วยบริการที่เสียชีวิต</div><div class="info-value code-text">{{ $deathHospital }}</div></div>
                        <div class="info-box"><div class="info-label">รหัสหน่วยบริการที่เสียชีวิต</div><div class="info-value code-text">{{ $death->HOSPDEATH ?: '-' }}</div></div>
                        <div class="info-box"><div class="info-label">รหัสหน่วยบริการ 9 หลักที่เสียชีวิต</div><div class="info-value code-text">{{ $death->HOSP9_DEATH ?: '-' }}</div></div>
                    </div></div>
                </div>

                <div class="death-section mb-0">
                    <div class="death-section-header"><i class="bi bi-database"></i><span>ข้อมูลผู้ให้บริการและระบบ</span></div>
                    <div class="death-section-body"><div class="info-grid">
                        <div class="info-box"><div class="info-label">เลขที่ผู้ให้บริการ</div><div class="info-value">{{ $death->PROVIDER ?: '-' }}</div></div>
                        <div class="info-box"><div class="info-label">ลำดับที่ (SEQ)</div><div class="info-value">{{ $death->SEQ ?: '-' }}</div></div>
                        <div class="info-box"><div class="info-label">วันที่ปรับปรุงข้อมูล</div><div class="info-value">{{ $updatedAt }}</div></div>
                    </div></div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal"><i class="bi bi-x-lg me-1"></i>ปิด</button>
            </div>
        </div>
    </div>
</div>
@endpush

                @empty

                    <tr><td colspan="9" class="empty-state"><i class="bi bi-inbox fs-2 d-block mb-2"></i>ไม่พบข้อมูลการเสียชีวิต<div class="small mt-2">กรุณาลองเปลี่ยนคำค้นหาหรือตัวกรอง</div></td></tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination-box">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">

                <div class="text-muted small">@if($deaths->total()>0)แสดง {{ number_format($deaths->firstItem()) }} ถึง {{ number_format($deaths->lastItem()) }} จาก {{ number_format($deaths->total()) }} รายการ @else ไม่พบข้อมูล @endif</div>

                <form method="GET" action="{{ route('hdc_43files.charat.death') }}" class="d-flex align-items-center gap-2">

                    @foreach(request()->except(['per_page','page','hospital_code']) as $key=>$value)@if(is_scalar($value))<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif @endforeach

                    <input type="hidden" name="hospital_code" value="{{ $hospitalCode }}">

                    <label for="deathPageSize" class="small text-muted text-nowrap">แสดง</label>

                    <select id="deathPageSize" name="per_page" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">@foreach([10,20,50] as $size)<option value="{{ $size }}" {{ (int)request('per_page',10)===$size?'selected':'' }}>{{ $size }} รายการ</option>@endforeach</select>

                </form>

            </div>

            {{ $deaths->links('pagination::bootstrap-5') }}

        </div>

    </section>

    <div class="footer-text">ระบบข้อมูลสุขภาพ 43 แฟ้ม • {{ $hospitalName }} • แฟ้ม DEATH</div>

</div>

@stack('death-modals')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
