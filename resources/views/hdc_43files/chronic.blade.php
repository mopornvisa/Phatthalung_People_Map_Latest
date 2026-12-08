<!DOCTYPE html>

<html lang="th">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>แฟ้ม CHRONIC | {{ $hospitalName }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"

          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"

          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap"

          rel="stylesheet">

    <style>

        :root{

            --gov-primary:#0B4F6C;

            --gov-primary-dark:#083B50;

            --gov-accent:#0F766E;

            --gov-bg:#F4F7FB;

            --gov-border:#E2E8F0;

            --gov-text:#1F2937;

            --gov-muted:#64748B;

        }
*{

            box-sizing:border-box;

        }

        body{

            margin:0;

            background:var(--gov-bg);

            color:var(--gov-text);

            font-family:'Prompt',sans-serif;

            font-size:13px;

        }

        .page-wrapper{

            max-width:1600px;

            margin:auto;

            padding:28px 32px;

            min-height:100vh;

        }

        .gov-header,

        .summary-card,

        .filter-card,

        .table-card{

            background:#fff;

            border:1px solid var(--gov-border);

            border-radius:16px;

            box-shadow:0 3px 18px rgba(15,23,42,.035);

        }

        /* HEADER */

        .gov-header{

            overflow:hidden;

            margin-bottom:24px;

        }

        .gov-header-top{

            padding:14px 26px;

            background:#F8FAFC;

            border-bottom:1px solid var(--gov-border);

        }

        .back-link{

            display:inline-flex;

            align-items:center;

            gap:8px;

            color:var(--gov-primary);

            text-decoration:none;

            font-size:12px;

            font-weight:600;

        }

        .back-link:hover{

            color:var(--gov-accent);

        }

        .gov-header-content{

            display:flex;

            align-items:center;

            gap:20px;

            padding:28px 30px;

        }

        .gov-title-icon{

            width:64px;

            height:64px;

            flex-shrink:0;

            border-radius:16px;

            background:#E7F4F2;

            color:#0F766E;

            display:flex;

            align-items:center;

            justify-content:center;

            font-size:30px;

        }

        .header-path{

            color:var(--gov-accent);

            font-size:11px;

            font-weight:600;

            margin-bottom:6px;

        }

        .page-title{

            margin:0;

            color:var(--gov-primary-dark);

            font-size:28px;

            font-weight:700;

        }

        .page-subtitle{

            margin-top:6px;

            color:var(--gov-muted);

            font-size:13px;

            line-height:1.8;

        }

        .hospital-text{

            display:inline-flex;

            align-items:center;

            gap:5px;

            margin-top:12px;

            padding:7px 12px;

            background:#F0F7F7;

            border:1px solid #D8EAE8;

            border-radius:8px;

            color:#365B5B;

            font-size:11px;

        }

        /* SUMMARY */

        .section-title{

            display:flex;

            justify-content:space-between;

            align-items:center;

            gap:12px;

            margin-bottom:14px;

        }

        .section-title h5{

            margin:0;

            color:var(--gov-primary-dark);

            font-size:16px;

            font-weight:700;

        }

        .section-title span{

            color:var(--gov-muted);

            font-size:11px;

            background:#E8EEF3;

            border-radius:20px;

            padding:5px 10px;

        }

        .summary-card{

            padding:22px 24px;

            height:100%;

        }

        .summary-inner{

            display:flex;

            justify-content:space-between;

            align-items:center;

            gap:12px;

        }

        .summary-label{

            color:var(--gov-muted);

            font-size:12px;

            font-weight:500;

            margin-bottom:10px;

        }

        .summary-value{

            color:var(--gov-primary-dark);

            font-size:32px;

            font-weight:700;

            line-height:1.2;

        }

        .summary-unit{

            color:var(--gov-muted);

            font-size:12px;

            font-weight:400;

        }

        .summary-icon{

            width:50px;

            height:50px;

            border-radius:14px;

            background:#E8F2F5;

            color:var(--gov-primary);

            display:flex;

            justify-content:center;

            align-items:center;

            font-size:23px;

        }

        /* FILTER */

        .filter-card,

        .table-card{

            overflow:hidden;

        }

        .filter-header,

        .table-card-header{

            padding:17px 22px;

            border-bottom:1px solid var(--gov-border);

        }

        .filter-title{

            margin:0;

            color:var(--gov-primary-dark);

            font-size:14px;

            font-weight:700;

        }

        .filter-body{

            padding:22px;

        }

        .form-label{

            color:#475569;

            font-size:12px;

            font-weight:600;

            margin-bottom:8px;

        }

        .form-control,

        .form-select,

        .input-group-text{

            min-height:44px;

            border-color:#D5DEE8;

            border-radius:8px;

            font-size:12px;

        }

        .input-group-text{

            background:#F8FAFC;

            color:#64748B;

            border-radius:8px 0 0 8px;

        }

        .input-group>.form-control{

            border-radius:0 8px 8px 0;

        }

        .btn-search{

            background:var(--gov-primary);

            color:#fff;

            border:1px solid var(--gov-primary);

            border-radius:8px;

            min-height:44px;

            font-size:12px;

            font-weight:600;

        }

        .btn-search:hover{

            background:var(--gov-primary-dark);

            color:#fff;

        }

        .btn-reset{

            border:1px solid #D5DEE8;

            background:#fff;

            color:#64748B;

            border-radius:8px;

            min-height:44px;

        }

        /* TABLE */

        .table-card-header{

            display:flex;

            justify-content:space-between;

            align-items:center;

            gap:15px;

        }

        .table-caption{

            color:var(--gov-accent);

            font-size:11px;

            font-weight:600;

            margin-bottom:4px;

        }

        .table-title{

            margin:0;

            color:var(--gov-primary-dark);

            font-size:16px;

            font-weight:700;

        }

        .result-count{

            color:var(--gov-primary);

            font-size:12px;

            background:#E8F2F5;

            border-radius:20px;

            padding:7px 12px;

            white-space:nowrap;

        }

        .table-responsive{

            max-height:650px;

            overflow:auto;

        }

        .table{

            margin-bottom:0;

            min-width:1350px;

        }

        .table thead th{

            position:sticky;

            top:0;

            z-index:5;

            background:#F1F5F9;

            color:#475569;

            font-size:11px;

            font-weight:700;

            padding:15px 14px;

            border-bottom:1px solid #DCE4ED;

            white-space:nowrap;

        }

        .table tbody td{

            padding:15px 14px;

            border-bottom:1px solid #EDF1F5;

            font-size:12px;

            vertical-align:middle;

            color:#475569;

            white-space:nowrap;

        }

        .table tbody tr:hover{

            background:#F7FAFC;

        }

        .code-text{

            font-family:ui-monospace,Consolas,monospace;

            color:#64748B;

            font-size:11px;

        }

        .disease-badge{

            display:inline-flex;

            align-items:center;

            gap:6px;

            padding:6px 10px;

            border-radius:20px;

            background:#E7F4F2;

            color:#0F766E;

            font-size:11px;

            font-weight:600;

        }

        .status-badge{

            display:inline-flex;

            padding:6px 10px;

            border-radius:20px;

            background:#F1F5F9;

            color:#475569;

            font-size:11px;

            font-weight:600;

        }

        .btn-detail{

            display:inline-flex;

            align-items:center;

            justify-content:center;

            gap:6px;

            background:#E8F2F5;

            color:var(--gov-primary);

            border:1px solid #D2E4EA;

            border-radius:8px;

            padding:8px 12px;

            font-size:11px;

            font-weight:600;

        }

        .btn-detail:hover{

            background:var(--gov-primary-dark);

            color:#fff;

        }

        .empty-state{

            padding:48px!important;

            text-align:center;

            color:#94A3B8!important;

        }

        /* MODAL */

        .chronic-modal .modal-dialog{

            max-width:1050px;

        }

        .chronic-modal .modal-content{

            border:0;

            border-radius:18px;

            overflow:hidden;

            box-shadow:0 25px 65px rgba(15,23,42,.22);

        }

        .chronic-modal .modal-header{

            padding:20px 26px;

            background:#0B4F6C;

            color:#fff;

            border:0;

        }

        .chronic-modal .modal-title{

            font-size:17px;

            font-weight:700;

        }

        .chronic-modal .modal-body{

            padding:22px;

            background:#F4F7FA;

        }

        .chronic-section{

            margin-bottom:16px;

            background:#fff;

            border:1px solid #E1E8EF;

            border-radius:12px;

            overflow:hidden;

        }

        .chronic-section-header{

            display:flex;

            align-items:center;

            gap:10px;

            padding:12px 17px;

            background:#F8FAFC;

            border-bottom:1px solid #E5EAF0;

            color:#123E52;

            font-size:12.5px;

            font-weight:700;

        }

        .chronic-section-header>i{

            display:flex;

            align-items:center;

            justify-content:center;

            width:29px;

            height:29px;

            border-radius:7px;

            background:#E7F2F2;

            color:#0F766E;

            font-size:14px;

        }

        .chronic-section-body{

            padding:15px 17px;

        }

        .info-grid{

            display:grid;

            grid-template-columns:repeat(3,minmax(0,1fr));

            border:1px solid #EDF1F5;

            border-radius:9px;

            overflow:hidden;

        }

        .info-box{

            min-height:70px;

            padding:11px 13px;

            background:#fff;

            border-right:1px solid #EDF1F5;

            border-bottom:1px solid #EDF1F5;

        }

        .info-box:nth-child(3n){

            border-right:0;

        }

        .info-label{

            margin-bottom:5px;

            color:#7B8794;

            font-size:9.5px;

            font-weight:500;

        }

        .info-value{

            color:#25364A;

            font-size:11.5px;

            font-weight:600;

            line-height:1.55;

            word-break:break-word;

        }

        /* PAGINATION */

        .pagination-box{

            padding:18px 22px;

            border-top:1px solid var(--gov-border);

        }

        .pagination-box .pagination{

            margin-bottom:0;

            flex-wrap:wrap;

            gap:4px;

        }

        .pagination-box .page-link{

            border-radius:7px!important;

            color:var(--gov-primary);

            border-color:var(--gov-border);

            font-size:12px;

        }

        .pagination-box .page-item.active .page-link{

            background:var(--gov-primary);

            border-color:var(--gov-primary);

            color:#fff;

        }

       .footer-text{

            text-align:center;

            color:#94A3B8;

            font-size:11px;

            margin-top:22px;

        }

        @media(max-width:768px){

            .page-wrapper{

                padding:15px;

            }

            .gov-header-content{

                padding:20px;

            }

            .info-grid{

                grid-template-columns:1fr;

            }

            .info-box{

                border-right:0;

            }

        }

    </style>

</head>

<body>

@include('layouts.topbar')

<div class="page-wrapper">

    {{-- HEADER --}}

    <section class="gov-header">

        <div class="gov-header-top">

            <a href="{{ route('hdc_43files.charat', ['hospitalCode' => $hospitalCode]) }}"

               class="back-link">

                <i class="bi bi-arrow-left"></i>

                กลับไปหน้ารายการ 43 แฟ้ม

            </a>

        </div>

        <div class="gov-header-content">

            <div class="gov-title-icon">

                <i class="bi bi-heart-pulse"></i>

            </div>

            <div>

                <div class="header-path">

                    ระบบข้อมูลสุขภาพ 43 แฟ้ม / แฟ้ม CHRONIC

                </div>

                <h1 class="page-title">

                    ข้อมูลผู้ป่วยโรคเรื้อรัง

                </h1>

                <div class="page-subtitle">

                    ข้อมูลผู้ป่วยโรคเรื้อรัง ทุกคนที่อาศัยอยู่ในเขตรับผิดชอบ

                    และ/หรือผู้มารับบริการที่คลินิกโรคเรื้อรังของหน่วยบริการ

                    (Clinic Follow-Up)

                </div>

                <div class="hospital-text">

                    <i class="bi bi-hospital"></i>

                    หน่วยบริการ:

                    <strong>{{ $hospitalName }}</strong>

                </div>

            </div>

        </div>

    </section>

    {{-- SUMMARY --}}

    <div class="section-title">

        <h5>

            <i class="bi bi-bar-chart me-2"></i>

            ภาพรวมข้อมูลโรคเรื้อรัง

        </h5>

        <span>แฟ้ม CHRONIC</span>

    </div>

    <div class="row g-3 mb-4">

        <div class="col-lg-4 col-md-6">

            <div class="summary-card">

                <div class="summary-inner">

                    <div>

                        <div class="summary-label">

                            รายการทั้งหมด

                        </div>

                        <div class="summary-value">

                            {{ number_format($total) }}

                            <span class="summary-unit">

                                รายการ

                            </span>

                        </div>

                    </div>

                    <div class="summary-icon">

                        <i class="bi bi-file-medical"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4 col-md-6">

            <div class="summary-card">

                <div class="summary-inner">

                    <div>

                        <div class="summary-label">

                            ผู้ป่วยที่ยังรักษาอยู่

                        </div>

                        <div class="summary-value">

                            {{ number_format($activeCount ?? 0) }}

                            <span class="summary-unit">

                                รายการ

                            </span>

                        </div>

                    </div>

                    <div class="summary-icon">

                        <i class="bi bi-heart-pulse"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4 col-md-6">

            <div class="summary-card">

                <div class="summary-inner">

                    <div>

                        <div class="summary-label">

                            จำนวนรหัสโรคเรื้อรัง

                        </div>

                        <div class="summary-value">

                            {{ number_format($diseaseCount ?? 0) }}

                            <span class="summary-unit">

                                โรค

                            </span>

                        </div>

                    </div>

                    <div class="summary-icon">

                        <i class="bi bi-clipboard2-pulse"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- SEARCH --}}

    <section class="filter-card mb-4">

        <div class="filter-header">

            <h5 class="filter-title">

                <i class="bi bi-funnel me-2"></i>

                ค้นหาและกรองข้อมูลโรคเรื้อรัง

            </h5>

        </div>

        <div class="filter-body">

            <form method="GET"

                  action="{{ route('hdc_43files.charat.chronic') }}">

                <input type="hidden"

                       name="hospital_code"

                       value="{{ $hospitalCode }}">

                <input type="hidden"

                       name="per_page"

                       value="{{ request('per_page', 10) }}">

                <div class="row g-3">

                    <div class="col-lg-7">

                        <label class="form-label">

                            ค้นหาข้อมูล

                        </label>

                        <div class="input-group">

                            <span class="input-group-text">

                                <i class="bi bi-search"></i>

                            </span>

                            <input type="text"

                                   name="search"

                                   class="form-control"

                                   value="{{ request('search') }}"

                                   placeholder="ค้นหา PID, CID, รหัสโรค, หน่วยบริการ">

                        </div>

                    </div>

                    <div class="col-lg-3">

                        <label class="form-label">

                            สถานะจำหน่าย

                        </label>

                        <select name="typedisch" class="form-select">

                            <option value="">ทุกสถานะ</option>

                            @foreach($dischargeStatuses as $status)

                                <option value="{{ $status->code }}"

                                    {{ request('typedisch') == $status->code ? 'selected' : '' }}>

                                    {{ $status->code }} - {{ $status->description }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-lg-2 d-flex align-items-end">

                        <div class="d-flex gap-2 w-100">

                            <button type="submit"

                                    class="btn btn-search flex-fill">

                                <i class="bi bi-search me-1"></i>

                                ค้นหา

                            </button>

                            <a href="{{ route('hdc_43files.charat.chronic', ['hospital_code' => $hospitalCode]) }}"

                               class="btn btn-reset px-3">

                                <i class="bi bi-arrow-counterclockwise"></i>

                            </a>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </section>

    {{-- TABLE --}}

    <section class="table-card">

        <div class="table-card-header">

            <div>

                <div class="table-caption">

                    43 แฟ้ม / CHRONIC

                </div>

                <h5 class="table-title">

                    รายการข้อมูลผู้ป่วยโรคเรื้อรัง

                </h5>

            </div>

            <div class="result-count">

                <i class="bi bi-file-medical me-1"></i>

                พบ {{ number_format($chronics->total()) }} รายการ

            </div>

        </div>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        <th class="text-center">ลำดับ</th>

                        <th>ทะเบียนบุคคล</th>

                        <th>เลขบัตรประชาชน</th>

                        <th>วันที่ตรวจพบครั้งแรก</th>

                        <th>โรคเรื้อรัง</th>

                        <th>หน่วยบริการที่วินิจฉัย</th>

                        <th>หน่วยบริการที่รักษา</th>

                        <th>สถานะล่าสุด</th>

                        <th class="text-center">

                            รายละเอียด

                        </th>

                    </tr>

                </thead>

                <tbody>

                @forelse($chronics as $chronic)

                    @php

                        $diagnosisDate = '-';

                        if (

                            !empty($chronic->DATE_DIAG) &&

                            preg_match('/^\d{8}$/', (string)$chronic->DATE_DIAG)

                        ) {

                            $year = intval(substr($chronic->DATE_DIAG,0,4)) + 543;

                            $month = substr($chronic->DATE_DIAG,4,2);

                            $day = substr($chronic->DATE_DIAG,6,2);

                            $diagnosisDate =

                                $day.'/'.$month.'/'.$year;

                        }

                        $dischargeDate = '-';

                        if (

                            !empty($chronic->DATE_DISCH) &&

                            preg_match('/^\d{8}$/', (string)$chronic->DATE_DISCH)

                        ) {

                            $year = intval(substr($chronic->DATE_DISCH,0,4)) + 543;

                            $month = substr($chronic->DATE_DISCH,4,2);

                            $day = substr($chronic->DATE_DISCH,6,2);

                            $dischargeDate =

                                $day.'/'.$month.'/'.$year;

                        }

                        $updatedAt = '-';

                        if (

                            !empty($chronic->D_UPDATE) &&

                            preg_match('/^\d{14}$/', (string)$chronic->D_UPDATE)

                        ) {

                            $year = intval(substr($chronic->D_UPDATE,0,4)) + 543;

                            $month = substr($chronic->D_UPDATE,4,2);

                            $day = substr($chronic->D_UPDATE,6,2);

                            $hour = substr($chronic->D_UPDATE,8,2);

                            $minute = substr($chronic->D_UPDATE,10,2);

                            $updatedAt =

                                $day.'/'.$month.'/'.$year.' '.$hour.':'.$minute;

                        }

                        $typeDisch = str_pad(
                           (string)($chronic->TYPEDISCH ?? ''),
                           2,
                           '0',
                           STR_PAD_LEFT
                       );

                       $statusName = $chronic->discharge_status_name ?? '-';

                    @endphp

                    <tr>

                        <td class="text-center text-muted">

                            {{ $chronics->firstItem() + $loop->index }}

                        </td>

                        <td class="code-text">

                            {{ $chronic->PID ?: '-' }}

                        </td>

                        <td class="code-text">

                            {{ $chronic->CID ?: '-' }}

                        </td>

                        <td>

                            {{ $diagnosisDate }}

                        </td>

                        <td>

    <div>

        <span class="disease-badge">

            <i class="bi bi-heart-pulse"></i>

            {{ $chronic->CHRONIC ?: '-' }}

        </span>

        @if(!empty($chronic->chronic_name_th))

            <div class="mt-1" style="font-size:11px; color:#475569; white-space:normal; max-width:320px;">{{ $chronic->chronic_name_th }}</div>

        @endif

        @if(!empty($chronic->chronic_name_en))

            <div class="mt-1" style="font-size:10px; color:#94A3B8; white-space:normal; max-width:320px;">{{ $chronic->chronic_name_en }}</div>

        @endif

    </div>

</td>

                        <td class="code-text">

                            {{ $chronic->HOSP_DX ?: '-' }}

                        </td>

                        <td class="code-text">

                            {{ $chronic->HOSP_RX ?: '-' }}

                        </td>

                        <td>

                            @if($statusName !== '-')

                                <span class="status-badge">

                                    {{ $typeDisch }}

                                    -

                                    {{ $statusName }}

                                </span>

                            @else

                                -

                            @endif

                        </td>

                        <td class="text-center">

                            <button type="button"

                                    class="btn btn-detail"

                                    data-bs-toggle="modal"

                                    data-bs-target="#chronicModal{{ $loop->index }}">

                                <i class="bi bi-eye"></i>

                                ดูเพิ่มเติม

                            </button>

                        </td>

                    </tr>

                    {{-- MODAL --}}

                    @push('chronic-modals')

                    <div class="modal fade chronic-modal"

                         id="chronicModal{{ $loop->index }}"

                         tabindex="-1"

                         aria-hidden="true">

                        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

                            <div class="modal-content">

                                <div class="modal-header">

                                    <div>

                                        <h5 class="modal-title mb-1">

                                            <i class="bi bi-heart-pulse me-2"></i>

                                            รายละเอียดข้อมูลโรคเรื้อรัง

                                        </h5>

                                        <div class="small opacity-75">

                                            PID:

                                            {{ $chronic->PID ?: '-' }}

                                            <span class="mx-2">•</span>

                                            รหัสโรค:

                                            {{ $chronic->CHRONIC ?: '-' }}

                                        </div>

                                    </div>

                                    <button type="button"

                                            class="btn-close btn-close-white"

                                            data-bs-dismiss="modal">

                                    </button>

                                </div>

                                <div class="modal-body">

                                    {{-- บุคคล --}}

                                    <div class="chronic-section">

                                        <div class="chronic-section-header">

                                            <i class="bi bi-person-vcard"></i>

                                            ข้อมูลบุคคลและหน่วยบริการ

                                        </div>

                                        <div class="chronic-section-body">

                                            <div class="info-grid">

                                                <div class="info-box">

                                                    <div class="info-label">

                                                        รหัสหน่วยบริการ 

                                                    </div>

                                                    <div class="info-value code-text">

                                                        {{ $chronic->HOSPCODE ?: '-' }}

                                                    </div>

                                                </div>

                                                <div class="info-box">

                                                    <div class="info-label">

                                                        ทะเบียนบุคคล 

                                                    </div>

                                                    <div class="info-value">

                                                        {{ $chronic->PID ?: '-' }}

                                                    </div>

                                                </div>

                                                <div class="info-box">

                                                    <div class="info-label">

                                                        เลขบัตรประชาชน 

                                                    </div>

                                                    <div class="info-value">

                                                        {{ $chronic->CID ?: '-' }}

                                                    </div>

                                                </div>

                                                <div class="info-box">

                                                    <div class="info-label">

                                                        รหัสหน่วยบริการ 9 หลัก

                                                    </div>

                                                    <div class="info-value code-text">

                                                        {{ $chronic->HOSPCODE9 ?: '-' }}

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    {{-- โรค --}}

                                    <div class="chronic-section">

                                        <div class="chronic-section-header">

                                            <i class="bi bi-clipboard2-pulse"></i>

                                            ข้อมูลการวินิจฉัยโรคเรื้อรัง

                                        </div>

                                        <div class="chronic-section-body">

                                            <div class="info-grid">

                                                <div class="info-box">

                                                    <div class="info-label">

                                                        วันที่ตรวจพบครั้งแรก

                                                    </div>

                                                    <div class="info-value">

                                                        {{ $diagnosisDate }}

                                                    </div>

                                                </div>

                                                <div class="info-box">

                                                    <div class="info-label">

                                                        รหัสวินิจฉัยโรคเรื้อรัง

                                                    </div>

                                                    <div class="info-value">

    <span class="disease-badge">{{ $chronic->CHRONIC ?: '-' }}</span>

    @if(!empty($chronic->chronic_name_th))

        <div class="mt-2"><strong>ชื่อโรคภาษาไทย:</strong><br>{{ $chronic->chronic_name_th }}</div>

    @endif

    @if(!empty($chronic->chronic_name_en))

        <div class="mt-2 text-muted"><strong>ชื่อโรคภาษาอังกฤษ:</strong><br>{{ $chronic->chronic_name_en }}</div>

    @endif

</div>

                                                </div>

                                                <div class="info-box">

                                                    <div class="info-label">

                                                        หน่วยบริการที่วินิจฉัยครั้งแรก

                                                    </div>

                                                    <div class="info-value code-text">

                                                        {{ $chronic->HOSP_DX ?: '-' }}

                                                    </div>

                                                </div>

                                                <div class="info-box">

                                                    <div class="info-label">

                                                        หน่วยบริการที่รับบริการประจำ

                                                    </div>

                                                    <div class="info-value code-text">

                                                        {{ $chronic->HOSP_RX ?: '-' }}

                                                    </div>

                                                </div>

                                                <div class="info-box">

                                                    <div class="info-label">

                                                        รหัสหน่วยบริการ 9 หลักที่วินิจฉัย

                                                    </div>

                                                    <div class="info-value code-text">

                                                        {{ $chronic->HOSP9_DX ?: '-' }}

                                                    </div>

                                                </div>

                                                <div class="info-box">

                                                    <div class="info-label">

                                                        รหัสหน่วยบริการ 9 หลักที่รับบริการประจำ

                                                    </div>

                                                    <div class="info-value code-text">

                                                        {{ $chronic->HOSP9_RX ?: '-' }}

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    {{-- สถานะ --}}

                                    <div class="chronic-section">

                                        <div class="chronic-section-header">

                                            <i class="bi bi-activity"></i>

                                            สถานะการรักษา

                                        </div>

                                        <div class="chronic-section-body">

                                            <div class="info-grid">

                                                <div class="info-box">

                                                    <div class="info-label">

                                                        วันที่จำหน่าย

                                                    </div>

                                                    <div class="info-value">

                                                        {{ $dischargeDate }}

                                                    </div>

                                                </div>

                                                <div class="info-box">

                                                    <div class="info-label">

                                                        ประเภทการจำหน่าย / สถานะล่าสุด

                                                    </div>

                                                    <div class="info-value">

                                                        @if($statusName !== '-')

                                                            <span class="status-badge">

                                                                {{ $typeDisch }}

                                                                -

                                                                {{ $statusName }}

                                                            </span>

                                                        @else

                                                            -

                                                        @endif

                                                    </div>

                                                </div>

                                                <div class="info-box">

                                                    <div class="info-label">

                                                        วันที่ปรับปรุงข้อมูล

                                                    </div>

                                                    <div class="info-value">

                                                        {{ $updatedAt }}

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <div class="modal-footer">

                                    <button type="button"

                                            class="btn btn-secondary px-4"

                                            data-bs-dismiss="modal">

                                        <i class="bi bi-x-lg me-1"></i>

                                        ปิด

                                    </button>

                                </div>

                            </div>

                        </div>

                    </div>

                    @endpush

                @empty

                    <tr>

                        <td colspan="9"

                            class="empty-state">

                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>

                            ไม่พบข้อมูลโรคเรื้อรัง

                            <div class="small mt-2">

                                กรุณาลองเปลี่ยนคำค้นหาหรือตัวกรอง

                            </div>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
      <div class="pagination-box">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

              <div class="text-muted small">
                  @if($chronics->total() > 0)
                      แสดง {{ number_format($chronics->firstItem()) }}
                      ถึง {{ number_format($chronics->lastItem()) }}
                      จาก {{ number_format($chronics->total()) }} รายการ
                  @else
                      ไม่พบข้อมูล
                  @endif
              </div>

              <div class="pagination-controls">

                  <form method="GET"
                        action="{{ route('hdc_43files.charat.chronic') }}"
                        class="d-flex align-items-center gap-2">

                      @foreach(request()->except(['per_page','page','hospital_code']) as $key => $value)
                          @if(is_scalar($value))
                              <input type="hidden"
                                     name="{{ $key }}"
                                     value="{{ $value }}">
                          @endif
                      @endforeach

                      <input type="hidden"
                             name="hospital_code"
                             value="{{ $hospitalCode }}">

                      <label class="small text-muted text-nowrap mb-0">
                          แสดง
                      </label>

                      <select name="per_page"
                              class="form-select form-select-sm"
                              onchange="this.form.submit()">
                          @foreach([10,20,50] as $size)
                              <option value="{{ $size }}"
                                  {{ (int)request('per_page',10) === $size ? 'selected' : '' }}>
                                  {{ $size }} รายการ
                              </option>
                          @endforeach
                      </select>
                  </form>

                  @if($chronics->hasPages())
                      <nav aria-label="เปลี่ยนหน้า">
                          <ul class="pagination">

                              <li class="page-item {{ $chronics->onFirstPage() ? 'disabled' : '' }}">
                                  <a class="page-link"
                                     href="{{ $chronics->onFirstPage() ? '#' : $chronics->previousPageUrl() }}"
                                     aria-label="ก่อนหน้า">‹</a>
                              </li>

                              @php
                                  $startPage = max(1, $chronics->currentPage() - 2);
                                  $endPage = min($chronics->lastPage(), $chronics->currentPage() + 2);
                              @endphp

                              @if($startPage > 1)
                                  <li class="page-item">
                                      <a class="page-link" href="{{ $chronics->url(1) }}">1</a>
                                  </li>
                                  @if($startPage > 2)
                                      <li class="page-item disabled">
                                          <span class="page-link">…</span>
                                      </li>
                                  @endif
                              @endif

                              @for($page = $startPage; $page <= $endPage; $page++)
                                  <li class="page-item {{ $page === $chronics->currentPage() ? 'active' : '' }}">
                                      <a class="page-link"
                                         href="{{ $chronics->url($page) }}">
                                          {{ $page }}
                                      </a>
                                  </li>
                              @endfor

                              @if($endPage < $chronics->lastPage())
                                  @if($endPage < $chronics->lastPage() - 1)
                                      <li class="page-item disabled">
                                          <span class="page-link">…</span>
                                      </li>
                                  @endif
                                  <li class="page-item">
                                      <a class="page-link"
                                         href="{{ $chronics->url($chronics->lastPage()) }}">
                                          {{ $chronics->lastPage() }}
                                      </a>
                                  </li>
                              @endif

                              <li class="page-item {{ $chronics->hasMorePages() ? '' : 'disabled' }}">
                                  <a class="page-link"
                                     href="{{ $chronics->hasMorePages() ? $chronics->nextPageUrl() : '#' }}"
                                     aria-label="ถัดไป">›</a>
                              </li>

                          </ul>
                      </nav>
                  @endif

              </div>
          </div>
      </div>

  </section>

    <div class="footer-text">

        ระบบข้อมูลสุขภาพ 43 แฟ้ม

        •

        {{ $hospitalName }}

        •

        แฟ้ม CHRONIC

    </div>

</div>

@stack('chronic-modals')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

