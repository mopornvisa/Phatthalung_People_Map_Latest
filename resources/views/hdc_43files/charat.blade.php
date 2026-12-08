<!DOCTYPE html>

<html lang="th">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>43 แฟ้ม {{ $hospitalName }} | Phatthalung People Map</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"

          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"

          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap"

          rel="stylesheet">

    <style>

        :root{

            --gov-primary:#0B4F6C;

            --gov-primary-dark:#083B50;

            --gov-accent:#0F766E;

            --gov-bg:#F4F6F8;

            --gov-border:#D8DEE6;

            --gov-text:#1F2937;

            --gov-muted:#6B7280;

            --green-bg:#ECFDF5;

            --green-text:#166534;

            --blue-bg:#EFF6FF;

            --blue-text:#1D4ED8;

            --yellow-bg:#FFFBEB;

            --yellow-text:#92400E;

        }

        body{

            font-family:'Prompt',sans-serif;

            background:var(--gov-bg);

            color:var(--gov-text);

        }

        .page-wrap{

            padding:28px;

            min-height:100vh;

        }

        /* ===============================

           ส่วนหัว

        \\=============================== */

        .gov-header{

            background:#fff;

            border:1px solid var(--gov-border);

            border-top:5px solid var(--gov-primary);

            margin-bottom:20px;

            box-shadow:0 2px 6px rgba(0,0,0,.04);

        }

        .gov-header-top{

            padding:13px 22px;

            border-bottom:1px solid var(--gov-border);

            background:#F8FAFC;

        }

        .back-link{

            display:inline-flex;

            align-items:center;

            gap:6px;

            color:var(--gov-primary);

            text-decoration:none;

            font-size:13px;

            font-weight:600;

        }

        .back-link:hover{

            color:var(--gov-primary-dark);

        }

        .gov-header-content{

            display:flex;

            justify-content:space-between;

            align-items:center;

            gap:20px;

            padding:26px 30px;

        }

        .gov-title{

            display:flex;

            align-items:center;

            gap:16px;

        }

        .gov-title-icon{

            width:58px;

            height:58px;

            flex-shrink:0;

            border:1px solid var(--gov-border);

            background:#F8FAFC;

            color:var(--gov-primary);

            display:flex;

            align-items:center;

            justify-content:center;

            font-size:27px;

        }

        .gov-header h1{

            margin:0;

            color:var(--gov-primary-dark);

            font-size:27px;

            font-weight:700;

        }

        .gov-header p{

            margin:6px 0 0;

            color:var(--gov-muted);

            font-size:13px;

            line-height:1.7;

        }

        /* ===============================

           KPI

        \\=============================== */

        .kpi-grid{

            display:grid;

            grid-template-columns:repeat(4,1fr);

            gap:14px;

            margin-bottom:20px;

        }

        .kpi-card{

            background:#fff;

            border:1px solid var(--gov-border);

            border-left:4px solid var(--gov-primary);

            padding:18px 20px;

            box-shadow:0 2px 5px rgba(0,0,0,.03);

        }

        .kpi-card .label{

            color:var(--gov-muted);

            font-size:12px;

            font-weight:600;

        }

        .kpi-card .value{

            color:var(--gov-primary-dark);

            font-size:30px;

            line-height:1;

            font-weight:700;

            margin-top:10px;

        }

        /* ===============================

           MAIN

        \\=============================== */

        .main-grid{

            display:grid;

            grid-template-columns:270px minmax(0,1fr);

            gap:18px;

            align-items:start;

        }

        .panel{

            background:#fff;

            border:1px solid var(--gov-border);

            box-shadow:0 2px 6px rgba(0,0,0,.03);

        }

        .panel-header{

            padding:15px 18px;

            background:#F8FAFC;

            border-bottom:1px solid var(--gov-border);

        }

        .panel-header h5{

            margin:0;

            font-size:15px;

            font-weight:700;

            color:var(--gov-primary-dark);

        }

        .panel-body{

            padding:18px;

        }

        /* ===============================

           หมวดแฟ้ม

        \\=============================== */

        .category-row{

            padding:13px 0;

            border-bottom:1px solid #EEF1F4;

        }

        .category-row:first-child{

            padding-top:0;

        }

        .category-row:last-child{

            border-bottom:none;

            padding-bottom:0;

        }

        .category-title{

            display:flex;

            justify-content:space-between;

            align-items:center;

            gap:10px;

        }

        .category-title strong{

            color:#374151;

            font-size:13px;

            font-weight:600;

        }

        .category-count{

            min-width:35px;

            height:28px;

            padding:0 8px;

            background:#F1F5F9;

            border:1px solid var(--gov-border);

            display:flex;

            align-items:center;

            justify-content:center;

            font-size:13px;

            font-weight:700;

            color:var(--gov-primary-dark);

        }

        .category-row small{

            display:block;

            color:var(--gov-muted);

            font-size:11px;

            margin-top:5px;

        }

        /* ===============================

           รายการแฟ้ม

        \\=============================== */

        .data-head{

            display:flex;

            justify-content:space-between;

            align-items:center;

            gap:14px;

            flex-wrap:wrap;

        }

        .data-head-title{

            font-weight:700;

            color:var(--gov-primary-dark);

        }

        .data-head-sub{

            color:var(--gov-muted);

            font-size:12px;

            margin-top:4px;

        }

        .file-count{

            color:var(--gov-primary);

            font-size:12px;

            font-weight:600;

        }

        /* ===============================

           Search

        \\=============================== */

        .search-area{

            padding:15px 18px;

            border-bottom:1px solid var(--gov-border);

        }

        .search-box{

            max-width:430px;

        }

        .search-box .input-group-text,

        .search-box .form-control{

            border-color:#CBD5E1;

            border-radius:0;

            font-size:13px;

        }

        .search-box .form-control{

            padding:9px 12px;

        }

        .search-box .form-control:focus{

            box-shadow:none;

            border-color:var(--gov-primary);

        }

        /* ===============================

           TABLE

        \\=============================== */

        .table-responsive{

            margin:0;

        }

        .file-table{

            min-width:900px;

            width:100%;

            table-layout:fixed;

            margin:0;

        }

        .file-table thead th{

            background:#F1F5F9;

            color:#374151;

            border-bottom:1px solid #CBD5E1;

            padding:13px 12px;

            font-size:12px;

            font-weight:700;

            vertical-align:middle;

        }

        .file-table tbody td{

            border-color:#E5E7EB;

            padding:13px 12px;

            font-size:12px;

            vertical-align:middle;

        }

        .file-table tbody tr:hover{

            background:#F9FAFB;

        }

        .sequence{

            color:var(--gov-muted);

            font-weight:600;

        }

        .file-info{

            display:flex;

            align-items:center;

            gap:10px;

        }

        .file-icon{

            width:36px;

            height:36px;

            flex-shrink:0;

            background:#F8FAFC;

            border:1px solid var(--gov-border);

            display:flex;

            align-items:center;

            justify-content:center;

            color:var(--gov-primary);

            font-size:16px;

        }

        .file-code{

            display:block;

            color:var(--gov-primary-dark);

            font-weight:700;

            font-size:13px;

            word-break:break-word;

        }

        .file-name{

            color:var(--gov-muted);

            font-size:11px;

            margin-top:2px;

        }

        .description{

            color:#4B5563;

            line-height:1.6;

        }

        /* ===============================

           Badge

        \\=============================== */

        .type-badge{

            display:inline-flex;

            align-items:center;

            gap:5px;

            padding:6px 9px;

            border:1px solid;

            font-size:11px;

            font-weight:600;

            white-space:nowrap;

        }

        .type-accumulate{

            background:var(--green-bg);

            border-color:#BBF7D0;

            color:var(--green-text);

        }

        .type-service{

            background:var(--blue-bg);

            border-color:#BFDBFE;

            color:var(--blue-text);

        }

        .type-survey{

            background:var(--yellow-bg);

            border-color:#FDE68A;

            color:var(--yellow-text);

        }

        /* ===============================

           ปุ่ม

        \\=============================== */

        .btn-detail{

            display:inline-flex;

            align-items:center;

            justify-content:center;

            gap:5px;

            background:var(--gov-primary);

            color:#fff;

            border:1px solid var(--gov-primary);

            padding:7px 12px;

            text-decoration:none;

            font-size:11px;

            font-weight:600;

            white-space:nowrap;

        }

        .btn-detail:hover{

            background:var(--gov-primary-dark);

            border-color:var(--gov-primary-dark);

            color:#fff;

        }

        .bulk-actions{

            display:flex;

            align-items:center;

            gap:10px;

            flex-wrap:wrap;

        }

        .btn-import-all{

            display:inline-flex;

            align-items:center;

            justify-content:center;

            gap:7px;

            background:var(--gov-accent);

            color:#fff;

            border:1px solid var(--gov-accent);

            padding:10px 16px;

            font-size:12px;

            font-weight:600;

            white-space:nowrap;

        }

        .btn-import-all:hover{

            background:#0b5f59;

            border-color:#0b5f59;

            color:#fff;

        }

        .btn-history-all,

        .btn-delete-all{

            display:inline-flex;

            align-items:center;

            justify-content:center;

            gap:7px;

            padding:10px 16px;

            font-size:12px;

            font-weight:600;

            white-space:nowrap;

            border:1px solid;

            background:#fff;

        }

        .btn-history-all{

            color:#92400E;

            border-color:#F59E0B;

        }

        .btn-history-all:hover{

            background:#FFFBEB;

            color:#78350F;

        }

        .btn-delete-all{

            color:#B91C1C;

            border-color:#EF4444;

        }

        .btn-delete-all:hover{

            background:#FEF2F2;

            color:#991B1B;

        }

        .import-dropzone{

            border:1px dashed #94A3B8;

            background:#F8FAFC;

            padding:20px;

        }

        .import-hint{

            color:var(--gov-muted);

            font-size:11px;

            line-height:1.7;

        }

        .status-disabled{

            display:inline-flex;

            align-items:center;

            justify-content:center;

            gap:5px;

            color:#6B7280;

            border:1px solid #D1D5DB;

            background:#F9FAFB;

            padding:6px 9px;

            font-size:10px;

            white-space:nowrap;

        }

        .no-result{

            padding:30px;

            text-align:center;

            color:var(--gov-muted);

            font-size:13px;

            border-top:1px solid var(--gov-border);

        }

        .file-pagination{

            display:flex;

            align-items:center;

            justify-content:space-between;

            gap:14px;

            flex-wrap:wrap;

            padding:16px 20px;

            border-top:1px solid var(--gov-border);

            background:#fff;

        }

        .pagination-info{

            font-size:12px;

            color:var(--gov-muted);

        }

        .pagination-actions{

            display:flex;

            align-items:center;

            gap:8px;

            flex-wrap:wrap;

            font-size:12px;

        }

        .pagination-actions select{

            width:auto;

            min-width:110px;

            border-radius:8px;

        }

        .pagination-actions .btn{

            border-radius:8px;

            min-width:34px;

        }

        .page-number{

            font-weight:600;

            color:var(--gov-primary);

            padding:0 5px;

        }

        @media(max-width:1100px){

            .main-grid{

                grid-template-columns:1fr;

            }

            .summary-panel{

                display:none;

            }

        }

        @media(max-width:768px){

            .page-wrap{

                padding:16px;

            }

            .gov-header-content{

                padding:20px;

                align-items:flex-start;

            }

            .gov-title{

                align-items:flex-start;

            }

            .gov-title-icon{

                width:48px;

                height:48px;

                font-size:22px;

            }

            .gov-header h1{

                font-size:21px;

            }

            .kpi-grid{

                grid-template-columns:repeat(2,1fr);

            }

            .kpi-card{

                padding:14px;

            }

            .kpi-card .value{

                font-size:25px;

            }

            .file-pagination{

                align-items:flex-start;

            }

            .pagination-actions{

                width:100%;

            }

        }

    </style>

</head>

<body>

@include('layouts.topbar')

<div class="page-wrap">

    {{-- =========================

         MESSAGE

    \\========================== --}}

    @if(session('success'))

        <div class="alert alert-success rounded-0 shadow-sm mb-3">

            <i class="bi bi-check-circle-fill me-1"></i>

            {{ session('success') }}

        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-danger rounded-0 shadow-sm mb-3">

            <i class="bi bi-exclamation-triangle-fill me-1"></i>

            {{ session('error') }}

        </div>

    @endif

    @if($errors->any())

        <div class="alert alert-danger rounded-0 shadow-sm mb-3">

            <strong>

                กรุณาตรวจสอบข้อมูล

            </strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- =========================

         HEADER

    \\========================== --}}

    <div class="gov-header">

        <div class="gov-header-top">

            <a href="{{ route('hdc_43files.index') }}"

               class="back-link">

                <i class="bi bi-arrow-left"></i>

                กลับไปหน้ารายการหน่วยบริการ

            </a>

        </div>

        <div class="gov-header-content">

            <div class="gov-title">

                <div class="gov-title-icon">

                    <i class="bi bi-hospital"></i>

                </div>

                <div>

                    <h1>

                        ข้อมูลสุขภาพมาตรฐาน 43 แฟ้ม

                    </h1>

                    <p>

                        หน่วยบริการ:

                        <strong>

                            {{ $hospitalName }}

                        </strong>

                        <br>

                        ระบบ Phatthalung People Map

                    </p>

                </div>

            </div>

           @php

    $canManage43Files =

        (session('login_type') ?? session('user_role')) === 'admin'

        || in_array(session('user_agency'), [

            'หน่วยงานภาครัฐอื่น ๆ',

            'ดูแลระบบ',

        ]);

@endphp

@if($canManage43Files)

    <div class="bulk-actions">

        <button type="button"

                class="btn-import-all"

                data-bs-toggle="modal"

                data-bs-target="#importAllFilesModal">

            <i class="bi bi-file-earmark-zip"></i>

            นำเข้าข้อมูล 43 แฟ้ม

        </button>

        <button type="button"

                class="btn-history-all"

                data-bs-toggle="modal"

                data-bs-target="#historyAllFilesModal">

            <i class="bi bi-clock-history"></i>

            ประวัติ / ย้อนกลับข้อมูล

        </button>

        <button type="button"

                class="btn-delete-all"

                data-bs-toggle="modal"

                data-bs-target="#deleteAllFilesModal">

            <i class="bi bi-trash3"></i>

            ลบข้อมูลทั้งชุด

        </button>

    </div>

@endif

        </div>

    </div>

    {{-- =========================

         KPI

    \\========================== --}}

    <div class="kpi-grid">

        <div class="kpi-card">

            <div class="label">

                <i class="bi bi-folder2-open me-1"></i>

                แฟ้มทั้งหมด

            </div>

            <div class="value">

                {{ $files->count() }}

            </div>

        </div>

        <div class="kpi-card">

            <div class="label">

                <i class="bi bi-archive me-1"></i>

                แฟ้มสะสม

            </div>

            <div class="value">

                {{ $accumulateCount }}

            </div>

        </div>

        <div class="kpi-card">

            <div class="label">

                <i class="bi bi-hospital me-1"></i>

                แฟ้มบริการ

            </div>

            <div class="value">

                {{ $serviceCount }}

            </div>

        </div>

        <div class="kpi-card">

            <div class="label">

                <i class="bi bi-clipboard-data me-1"></i>

                แฟ้มบริการกึ่งสำรวจ

            </div>

            <div class="value">

                {{ $surveyCount }}

            </div>

        </div>

    </div>

    {{-- =========================

         MAIN

    \\========================== --}}

    <div class="main-grid">

        <div class="panel summary-panel">

            <div class="panel-header">

                <h5>

                    <i class="bi bi-list-ul me-2"></i>

                    สรุปประเภทแฟ้ม

                </h5>

            </div>

            <div class="panel-body">

                <div class="category-row">

                    <div class="category-title">

                        <strong>

                            แฟ้มสะสม

                        </strong>

                        <span class="category-count">

                            {{ $accumulateCount }}

                        </span>

                    </div>

                    <small>

                        ข้อมูลพื้นฐานและข้อมูลสะสม

                    </small>

                </div>

                <div class="category-row">

                    <div class="category-title">

                        <strong>

                            แฟ้มบริการ

                        </strong>

                        <span class="category-count">

                            {{ $serviceCount }}

                        </span>

                    </div>

                    <small>

                        ข้อมูลการรับบริการสุขภาพ

                    </small>

                </div>

                <div class="category-row">

                    <div class="category-title">

                        <strong>

                            แฟ้มบริการกึ่งสำรวจ

                        </strong>

                        <span class="category-count">

                            {{ $surveyCount }}

                        </span>

                    </div>

                    <small>

                        ข้อมูลสำรวจและติดตาม

                    </small>

                </div>

            </div>

        </div>

        <div class="panel">

            <div class="panel-header">

                <div class="data-head">

                    <div>

                        <div class="data-head-title">

                            <i class="bi bi-table me-2"></i>

                            รายการแฟ้มข้อมูล

                        </div>

                        <div class="data-head-sub">

                            หน่วยบริการ:

                            {{ $hospitalName }}

                        </div>

                    </div>

                    <div class="file-count">

                        จำนวน

                        {{ $files->count() }}

                        แฟ้ม

                    </div>

                </div>

            </div>

            {{-- SEARCH --}}

            <div class="search-area">

                <div class="input-group search-box">

                    <span class="input-group-text bg-white">

                        <i class="bi bi-search"></i>

                    </span>

                    <input type="text"

                           id="searchFile"

                           class="form-control"

                           placeholder="ค้นหาชื่อแฟ้ม เช่น PERSON, SERVICE">

                </div>

            </div>

            {{-- TABLE --}}

            <div class="table-responsive">

                <table class="table file-table">

                    <colgroup>

                        <col style="width:7%">

                        <col style="width:25%">

                        <col style="width:29%">

                        <col style="width:21%">

                        <col style="width:18%">

                    </colgroup>

                    <thead>

                    <tr>

                        <th>

                            ลำดับ

                        </th>

                        <th>

                            ชื่อแฟ้ม

                        </th>

                        <th>

                            คำอธิบาย

                        </th>

                        <th>

                            ประเภทแฟ้ม

                        </th>

                        <th class="text-center">

                            จัดการ

                        </th>

                    </tr>

                    </thead>

                    <tbody id="fileTableBody">

                    @forelse($files as $index => $file)

                        <tr>

                            <td>

                                <span class="sequence">

                                    {{ $index + 1 }}

                                </span>

                            </td>

                            <td>

                                <div class="file-info">

                                    <div class="file-icon">

                                        <i class="bi bi-folder2-open"></i>

                                    </div>

                                    <div>

                                        <span class="file-code">

                                            {{ $file->file_code }}

                                        </span>

                                        <div class="file-name">

                                            {{ $file->file_name_th }}

                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td>

                                <div class="description">

                                    {{ $file->description }}

                                </div>

                            </td>

                            <td>

                                @if($file->file_type === 'แฟ้มสะสม')

                                    <span class="type-badge type-accumulate">

                                        <i class="bi bi-archive"></i>

                                        {{ $file->file_type }}

                                    </span>

                                @elseif($file->file_type === 'แฟ้มบริการ')

                                    <span class="type-badge type-service">

                                        <i class="bi bi-hospital"></i>

                                        {{ $file->file_type }}

                                    </span>

                                @else

                                    <span class="type-badge type-survey">

                                        <i class="bi bi-clipboard-data"></i>

                                        {{ $file->file_type }}

                                    </span>

                                @endif

                            </td>

<td class="text-center">

    @php

        $canViewPersonalData =

            (session('login_type') ?? session('user_role')) === 'admin'

            || in_array(session('user_agency'), [

                'หน่วยงานภาครัฐอื่น ๆ',

                'ดูแลระบบ',

            ]);

    @endphp

    {{-- แฟ้ม PERSON --}}

    @if($file->file_code === 'PERSON')

        @if($canViewPersonalData)

            <a href="{{ route('hdc_43files.charat.person') }}"

               class="btn-detail">

                <i class="bi bi-eye"></i>

                ดูข้อมูล

            </a>

        @else

            <button type="button"

                    class="btn-detail"

                    data-bs-toggle="modal"

                    data-bs-target="#noPermissionPersonModal">

                <i class="bi bi-eye"></i>

                ดูข้อมูล

            </button>

        @endif

    {{-- แฟ้ม ADDRESS --}}

    @elseif($file->file_code === 'ADDRESS')

        @if($canViewPersonalData)

            <a href="{{ route('hdc_43files.charat.address', [

                'hospital_code' => $hospitalCode

            ]) }}"

               class="btn-detail">

                <i class="bi bi-eye"></i>

                ดูข้อมูล

            </a>

        @else

            <button type="button"

                    class="btn-detail"

                    data-bs-toggle="modal"

                    data-bs-target="#noPermissionPersonModal">

                <i class="bi bi-eye"></i>

                ดูข้อมูล

            </button>

        @endif
{{-- แฟ้ม DEATH --}}
@elseif($file->file_code === 'DEATH')

    @if($canViewPersonalData)

        <a href="{{ route('hdc_43files.charat.death', [
            'hospital_code' => $hospitalCode
        ]) }}"
           class="btn-detail">
            <i class="bi bi-eye"></i>
            ดูข้อมูล
        </a>

    @else

        <button type="button"
                class="btn-detail"
                data-bs-toggle="modal"
                data-bs-target="#noPermissionPersonModal">
            <i class="bi bi-eye"></i>
            ดูข้อมูล
        </button>

    @endif
    {{-- แฟ้ม CHRONIC --}}
@elseif($file->file_code === 'CHRONIC')

    @if($canViewPersonalData)

        <a href="{{ route('hdc_43files.charat.chronic', [
            'hospital_code' => $hospitalCode
        ]) }}"
           class="btn-detail">

            <i class="bi bi-eye"></i>
            ดูข้อมูล
        </a>

    @else

        <button type="button"
                class="btn-detail"
                data-bs-toggle="modal"
                data-bs-target="#noPermissionPersonModal">

            <i class="bi bi-eye"></i>
            ดูข้อมูล
        </button>

    @endif
    {{-- แฟ้ม CARD --}}
@elseif($file->file_code === 'CARD')

    @if($canViewPersonalData)

        <a href="{{ route('hdc_43files.charat.card', [
            'hospital_code' => $hospitalCode
        ]) }}"
           class="btn-detail">

            <i class="bi bi-eye"></i>
            ดูข้อมูล

        </a>

    @else

        <button type="button"
                class="btn-detail"
                data-bs-toggle="modal"
                data-bs-target="#noPermissionPersonModal">

            <i class="bi bi-eye"></i>
            ดูข้อมูล

        </button>

    @endif

{{-- แฟ้มอื่น ๆ --}}
@else

    <span class="status-disabled">
        <i class="bi bi-clock"></i>
        ยังไม่เปิดใช้งาน
    </span>

@endif

</td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5"

                                class="text-center text-muted py-5">

                                ยังไม่มีข้อมูลแฟ้ม

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}

            <div class="file-pagination">

                <div class="pagination-info"

                     id="filePageInfo"

                     aria-live="polite">

                </div>

                <div class="pagination-actions">

                    <label for="filePageSize">

                        แสดง

                    </label>

                    <select id="filePageSize"

                            class="form-select form-select-sm">

                        <option value="10" selected>

                            10 รายการ

                        </option>

                        <option value="20">

                            20 รายการ

                        </option>

                        <option value="50">

                            50 รายการ

                        </option>

                    </select>

                    <button type="button"

                            id="filePrev"

                            class="btn btn-outline-secondary btn-sm">

                        <i class="bi bi-chevron-left"></i>

                    </button>

                    <span id="filePageNumber"

                          class="page-number">

                    </span>

                    <button type="button"

                            id="fileNext"

                            class="btn btn-outline-secondary btn-sm">

                        <i class="bi bi-chevron-right"></i>

                    </button>

                </div>

            </div>

            <div id="noSearchResult"

                 class="no-result d-none">

                <i class="bi bi-search me-1"></i>

                ไม่พบแฟ้มข้อมูลที่ค้นหา

            </div>

        </div>

    </div>

</div>

{{-- =========================================================

     MODAL IMPORT

\\========================================================= --}}

<div class="modal fade"

     id="importAllFilesModal"

     tabindex="-1"

     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content rounded-0">

            <div class="modal-header">

                <div>

                    <h5 class="modal-title fw-bold">

                        <i class="bi bi-file-earmark-zip me-2"></i>

                        นำเข้าข้อมูล 43 แฟ้มพร้อมกัน

                    </h5>

                    <div class="text-muted small mt-1">

                        หน่วยบริการ:

                        {{ $hospitalName }}

                    </div>

                </div>

                <button type="button"

                        class="btn-close"

                        data-bs-dismiss="modal">

                </button>

            </div>

            <div class="modal-body">

                <div class="alert alert-info rounded-0 small">

                    <i class="bi bi-info-circle me-1"></i>

                    หากต้องการนำเข้าหลายแฟ้มพร้อมกัน

                    ให้นำไฟล์ TXT / CSV / XLSX ทั้งหมดรวมไว้ในไฟล์ ZIP

                    แล้วเลือก ZIP เพียงไฟล์เดียว

                </div>

                <form id="importAllFilesForm"

                      method="POST"

                      enctype="multipart/form-data"

                      action="{{ route(

                          'hdc_43files.import.all',

                          ['hospitalCode' => $hospitalCode]

                      ) }}">

                    @csrf

                    <div class="import-dropzone">

                        <label for="allFilesZip"

                               class="form-label fw-semibold">

                            เลือกไฟล์ข้อมูล

                        </label>

                        <input type="file"

                               class="form-control rounded-0"

                               id="allFilesZip"

                               name="all_files_zip"

                               accept=".zip,.csv,.txt,.xlsx"

                               required>

                        <div class="import-hint mt-2">

                            รองรับ

                            <strong>

                                ZIP, CSV, TXT และ XLSX

                            </strong>

                            <br>

                            ชื่อไฟล์ต้องตรงกับชื่อแฟ้ม เช่น

                            PERSON.txt,

                            ADDRESS.txt,

                            SERVICE.txt,

                            HOME.txt

                        </div>

                    </div>

                    <div class="import-hint mt-3">

                        TXT รองรับตัวคั่น

                        <strong>| , Tab หรือ ;</strong>

                        และ XLSX สามารถมีหรือไม่มี Header ได้

                    </div>

                    <div class="mt-4">

                        <label class="form-label fw-semibold">

                            วิธีนำเข้า

                        </label>

                        <div class="form-check">

                            <input class="form-check-input"

                                   type="radio"

                                   name="import_mode"

                                   id="importAppend"

                                   value="append"

                                   checked>

                            <label class="form-check-label"

                                   for="importAppend">

                                เพิ่มข้อมูลต่อจากข้อมูลเดิม

                            </label>

                        </div>

                        <div class="form-check mt-2">

                            <input class="form-check-input"

                                   type="radio"

                                   name="import_mode"

                                   id="importReplace"

                                   value="replace">

                            <label class="form-check-label"

                                   for="importReplace">

                                สำรองข้อมูลก่อน แล้วแทนที่ข้อมูลเดิมของแฟ้มที่อัปโหลด

                            </label>

                        </div>

                    </div>

                </form>

            </div>

            <div class="modal-footer">

                <button type="button"

                        class="btn btn-outline-secondary rounded-0"

                        data-bs-dismiss="modal">

                    ยกเลิก

                </button>

                <button type="submit"

                        form="importAllFilesForm"

                        class="btn btn-success rounded-0"

                        id="btnImportAllFiles"

                        disabled>

                    <i class="bi bi-cloud-arrow-up me-1"></i>

                    เริ่มนำเข้าทุกแฟ้ม

                </button>

            </div>

        </div>

    </div>

</div>

{{-- =========================================================

     MODAL HISTORY / ROLLBACK

\\========================================================= --}}

<div class="modal fade"

     id="historyAllFilesModal"

     tabindex="-1"

     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content rounded-0">

            <div class="modal-header">

                <h5 class="modal-title fw-bold">

                    <i class="bi bi-clock-history me-2"></i>

                    ประวัติ / ย้อนกลับข้อมูล

                </h5>

                <button type="button"

                        class="btn-close"

                        data-bs-dismiss="modal">

                </button>

            </div>

            <div class="modal-body">

                <div class="alert alert-info rounded-0 small">

                    ระบบสำรองข้อมูลก่อนการแทนที่หรือลบข้อมูล

                    และอนุญาตให้ย้อนกลับ

                    <strong>Batch ล่าสุดที่สำเร็จ</strong>

                    เท่านั้น

                </div>

                @forelse(($importBatches ?? collect()) as $batch)

                    <div class="border p-3 mb-2 bg-white">

                        <div class="d-flex justify-content-between

                                    align-items-start gap-3">

                            <div>

                                <div class="fw-bold">

                                    {{ $batch->batch_code }}

                                </div>

                                <div class="small text-muted mt-1">

                                    @if(!empty($batch->created_at))

                                        {{ \Carbon\Carbon::parse(

                                            $batch->created_at

                                        )->format('d/m/Y H:i') }}

                                    @endif

                                    ·

                                    {{ number_format($batch->file_count ?? 0) }}

                                    แฟ้ม

                                    ·

                                    {{ number_format($batch->total_rows ?? 0) }}

                                    รายการ

                                </div>

                                <div class="small mt-2">

                                    ประเภท:

                                    <strong>

                                        {{ ($batch->action ?? '') === 'delete'

                                            ? 'ลบข้อมูล'

                                            : 'นำเข้าข้อมูล' }}

                                    </strong>

                                </div>

                                <div class="small mt-1">

                                    สถานะ:

                                    @if(($batch->status ?? '') === 'success')

                                        <span class="text-success fw-semibold">

                                            <i class="bi bi-check-circle"></i>

                                            สำเร็จ

                                        </span>

                                    @elseif(($batch->status ?? '') === 'rolled_back')

                                        <span class="text-secondary fw-semibold">

                                            <i class="bi bi-arrow-counterclockwise"></i>

                                            ย้อนกลับแล้ว

                                        </span>

                                    @elseif(($batch->status ?? '') === 'failed')

                                        <span class="text-danger fw-semibold">

                                            <i class="bi bi-x-circle"></i>

                                            ไม่สำเร็จ

                                        </span>

                                    @else

                                        <span class="text-warning fw-semibold">

                                            {{ $batch->status ?? '-' }}

                                        </span>

                                    @endif

                                </div>

                                @if(!empty($batch->message))

                                    <div class="small text-muted mt-2">

                                        {{ $batch->message }}

                                    </div>

                                @endif

                            </div>

                            @if(

                                ($batch->status ?? '') === 'success'

                                &&

                                $loop->first

                            )

                                <form method="POST"

                                      action="{{ route(

                                          'hdc_43files.rollback',

                                          [

                                              'hospitalCode' => $hospitalCode,

                                              'batchId' => $batch->id

                                          ]

                                      ) }}">

                                    @csrf

                                    <button type="submit"

                                            class="btn btn-outline-primary btn-sm rounded-0"

                                            onclick="return confirm(

                                                'ต้องการย้อนกลับข้อมูล Batch ล่าสุดนี้ใช่หรือไม่?'

                                            )">

                                        <i class="bi bi-arrow-counterclockwise me-1"></i>

                                        ย้อนกลับ

                                    </button>

                                </form>

                            @endif

                        </div>

                    </div>

                @empty

                    <div class="text-center text-muted py-5">

                        <i class="bi bi-clock-history fs-2 d-block mb-2"></i>

                        ยังไม่มีประวัติการนำเข้าหรือลบข้อมูล

                    </div>

                @endforelse

            </div>

            <div class="modal-footer">

                <button type="button"

                        class="btn btn-outline-secondary rounded-0"

                        data-bs-dismiss="modal">

                    ปิด

                </button>

            </div>

        </div>

    </div>

</div>

{{-- =========================================================

     MODAL DELETE

\\========================================================= --}}

<div class="modal fade"

     id="deleteAllFilesModal"

     tabindex="-1"

     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content rounded-0">

            <div class="modal-header">

                <h5 class="modal-title fw-bold text-danger">

                    <i class="bi bi-trash3 me-2"></i>

                    ลบข้อมูล 43 แฟ้มทั้งชุด

                </h5>

                <button type="button"

                        class="btn-close"

                        data-bs-dismiss="modal">

                </button>

            </div>

            <div class="modal-body">

                <div class="alert alert-danger rounded-0 small">

                    <strong>คำเตือน:</strong>

                    ระบบจะสำรองข้อมูลของ

                    <strong>

                        {{ $hospitalName }}

                    </strong>

                    ก่อนลบ

                    และจะลบเฉพาะข้อมูลที่มี

                    HOSPCODE ตรงกับหน่วยบริการนี้

                </div>

                <form id="deleteAllFilesForm"

                      method="POST"

                      action="{{ route(

                          'hdc_43files.delete.all',

                          ['hospitalCode' => $hospitalCode]

                      ) }}">

                    @csrf

                    @method('DELETE')

                    <label for="deleteConfirm"

                           class="form-label fw-semibold">

                        พิมพ์คำว่า

                        <span class="text-danger">

                            ลบข้อมูล

                        </span>

                        เพื่อยืนยัน

                    </label>

                    <input type="text"

                           class="form-control rounded-0"

                           id="deleteConfirm"

                           name="delete_confirm"

                           autocomplete="off"

                           placeholder="ลบข้อมูล">

                </form>

            </div>

            <div class="modal-footer">

                <button type="button"

                        class="btn btn-outline-secondary rounded-0"

                        data-bs-dismiss="modal">

                    ยกเลิก

                </button>

                <button type="submit"

                        form="deleteAllFilesForm"

                        class="btn btn-danger rounded-0"

                        id="btnDeleteAllFiles"

                        disabled>

                    <i class="bi bi-trash3 me-1"></i>

                    ยืนยันลบข้อมูลทั้งชุด

                </button>

            </div>

        </div>

    </div>

</div>

{{-- =========================================================

     MODAL : ไม่มีสิทธิ์เข้าถึงข้อมูลส่วนบุคคล

\========================================================= --}}

<div class="modal fade"

     id="noPermissionPersonModal"

     tabindex="-1"

     aria-labelledby="noPermissionPersonModalLabel"

     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow-lg"

             style="border-radius:16px; overflow:hidden;">

            <div class="modal-body text-center"

                 style="padding:42px 35px 35px;">

                <div style="

                    width:82px;

                    height:82px;

                    margin:0 auto 22px;

                    border-radius:50%;

                    background:#FEF2F2;

                    border:1px solid #FECACA;

                    display:flex;

                    align-items:center;

                    justify-content:center;

                    color:#DC2626;

                    font-size:36px;

                ">

                    <i class="bi bi-shield-lock-fill"></i>

                </div>

                <h5 id="noPermissionPersonModalLabel"

                    class="fw-bold mb-3"

                    style="color:#1F2937; font-size:20px;">

                    ไม่มีสิทธิ์เข้าถึงข้อมูล

                </h5>

                <p class="mb-2"

                   style="color:#6B7280; font-size:14px; line-height:1.8;">

                    บัญชีผู้ใช้งานของคุณไม่มีสิทธิ์<br>

                    เข้าถึงข้อมูลส่วนบุคคลในแฟ้ม

                    <strong style="color:#0B4F6C;">PERSON</strong>

                </p>

                <div style="

                    color:#9CA3AF;

                    font-size:12px;

                    line-height:1.7;

                    margin-bottom:25px;

                ">

                    กรุณาติดต่อผู้ดูแลระบบ หากต้องการสิทธิ์ในการเข้าถึงข้อมูล

                </div>

                <button type="button"

                        class="btn"

                        data-bs-dismiss="modal"

                        style="

                            min-width:150px;

                            background:#0B4F6C;

                            border:1px solid #0B4F6C;

                            color:#FFFFFF;

                            border-radius:8px;

                            padding:10px 25px;

                            font-size:13px;

                            font-weight:600;

                        ">

                    <i class="bi bi-check-lg me-1"></i>

                    รับทราบ

                </button>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    /* =====================================================

       IMPORT

    \\===================================================== */

    const fileInput =

        document.getElementById('allFilesZip');

    const importButton =

        document.getElementById('btnImportAllFiles');

    if (fileInput && importButton) {

        fileInput.addEventListener('change', function () {

            const file =

                this.files && this.files[0]

                    ? this.files[0]

                    : null;

            const valid =

                file &&

                /**\.**(zip|csv|txt|xlsx)$/i.test(

                    file.name

                );

            importButton.disabled =

                !valid;

        });

    }

    /* =====================================================

       DELETE

    \\===================================================== */

    const deleteConfirm =

        document.getElementById('deleteConfirm');

    const deleteButton =

        document.getElementById('btnDeleteAllFiles');

    if (deleteConfirm && deleteButton) {

        deleteConfirm.addEventListener(

            'input',

            function () {

                deleteButton.disabled =

                    this.value.trim() !==

                    'ลบข้อมูล';

            }

        );

    }

    /* =====================================================

       SEARCH + PAGINATION

    \\===================================================== */

    const searchInput =

        document.getElementById('searchFile');

    const tbody =

        document.getElementById('fileTableBody');

    const noResult =

        document.getElementById('noSearchResult');

    const pageSize =

        document.getElementById('filePageSize');

    const prev =

        document.getElementById('filePrev');

    const next =

        document.getElementById('fileNext');

    const pageNumber =

        document.getElementById('filePageNumber');

    const pageInfo =

        document.getElementById('filePageInfo');

    if (

        !searchInput ||

        !tbody ||

        !pageSize ||

        !prev ||

        !next

    ) {

        return;

    }

    const rows =

        Array

            .from(

                tbody.querySelectorAll('tr')

            )

            .filter(

                row =>

                    row.querySelectorAll('td').length === 5

                    &&

                    !row.querySelector('[colspan]')

            );

    let currentPage = 1;

    function render() {

        const query =

            searchInput.value

                .toLocaleLowerCase()

                .trim();

        const filtered =

            rows.filter(

                row =>

                    row.textContent

                        .toLocaleLowerCase()

                        .includes(query)

            );

        const size =

            Number(

                pageSize.value

            );

        const totalPages =

            Math.max(

                1,

                Math.ceil(

                    filtered.length / size

                )

            );

        currentPage =

            Math.min(

                Math.max(

                    1,

                    currentPage

                ),

                totalPages

            );

        const start =

            (currentPage - 1)

            *

            size;

        const visible =

            new Set(

                filtered.slice(

                    start,

                    start + size

                )

            );

        rows.forEach(

            row => {

                row.hidden =

                    !visible.has(row);

            }

        );

        if (noResult) {

            noResult.classList.toggle(

                'd-none',

                filtered.length > 0 || !query

            );

        }

        if (pageInfo) {

            pageInfo.textContent =

                filtered.length

                    ? `แสดง ${start + 1}–${Math.min(

                        start + size,

                        filtered.length

                    )} จาก ${filtered.length} รายการ`

                    : 'แสดง 0 รายการ';

        }

        if (pageNumber) {

            pageNumber.textContent =

                `หน้า ${currentPage} / ${totalPages}`;

        }

        prev.disabled =

            currentPage === 1;

        next.disabled =

            currentPage === totalPages;

    }

    searchInput.addEventListener(

        'input',

        function () {

            currentPage = 1;

            render();

        }

    );

    pageSize.addEventListener(

        'change',

        function () {

            currentPage = 1;

            render();

        }

    );

    prev.addEventListener(

        'click',

        function () {

            if (currentPage > 1) {

                currentPage--;

                render();

            }

        }

    );

    next.addEventListener(

        'click',

        function () {

            currentPage++;

            render();

        }

    );

    render();

});

</script>

</body>

</html>
