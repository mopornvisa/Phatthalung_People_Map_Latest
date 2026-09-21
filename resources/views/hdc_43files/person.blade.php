<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>แฟ้ม PERSON | {{ $hospitalName ?? 'รพ.สต.บ้านชะรัด' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <style>
        :root{--gov-primary:#0B4F6C;--gov-primary-dark:#083B50;--gov-accent:#0F766E;--gov-bg:#F4F7FB;--gov-border:#E2E8F0;--gov-text:#1F2937;--gov-muted:#64748B;--male-bg:#EFF6FF;--male-text:#1D4ED8;--female-bg:#FDF2F8;--female-text:#BE185D;--area-bg:#ECFDF5;--area-text:#166534}
        *{box-sizing:border-box}
        body{margin:0;background:var(--gov-bg);color:var(--gov-text);font-family:'Prompt',sans-serif;font-size:13px}
        .page-wrapper{max-width:1600px;margin:auto;padding:28px 32px;min-height:100vh}
        .gov-header,.summary-card,.filter-card,.table-card{background:#fff;border:1px solid var(--gov-border);border-radius:16px;box-shadow:0 3px 18px rgba(15,23,42,.035)}
        .gov-header{overflow:hidden;margin-bottom:24px}
        .gov-header-top{padding:14px 26px;background:#F8FAFC;border-bottom:1px solid var(--gov-border)}
        .back-link{display:inline-flex;align-items:center;gap:8px;color:var(--gov-primary);text-decoration:none;font-size:12px;font-weight:600}
        .back-link:hover{color:var(--gov-accent)}
        .gov-header-content{display:flex;align-items:center;gap:20px;padding:28px 30px}
        .gov-title-icon{width:64px;height:64px;flex-shrink:0;border-radius:16px;background:#E8F2F5;color:var(--gov-primary);display:flex;align-items:center;justify-content:center;font-size:30px}
        .header-path{color:var(--gov-accent);font-size:11px;font-weight:600;margin-bottom:6px;letter-spacing:.2px}
        .page-title{margin:0;color:var(--gov-primary-dark);font-size:28px;font-weight:700;letter-spacing:-.5px}
        .page-subtitle{margin-top:6px;color:var(--gov-muted);font-size:13px;line-height:1.8}
        .hospital-text{display:inline-flex;align-items:center;gap:5px;margin-top:12px;padding:7px 12px;background:#F0F7F7;border:1px solid #D8EAE8;border-radius:8px;color:#365B5B;font-size:11px}
        .section-title{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px}
        .section-title h5{margin:0;color:var(--gov-primary-dark);font-size:16px;font-weight:700}
        .section-title span{color:var(--gov-muted);font-size:11px;background:#E8EEF3;border-radius:20px;padding:5px 10px}
        .summary-card{padding:22px 24px;height:100%;transition:transform .2s,box-shadow .2s}
        .summary-card:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(15,23,42,.07)}
        .summary-inner{display:flex;justify-content:space-between;align-items:center;gap:12px}
        .summary-label{color:var(--gov-muted);font-size:12px;font-weight:500;margin-bottom:10px}
        .summary-value{color:var(--gov-primary-dark);font-size:32px;font-weight:700;line-height:1.2;letter-spacing:-.7px}
        .summary-unit{color:var(--gov-muted);font-size:12px;font-weight:400;letter-spacing:0}
        .summary-icon{width:50px;height:50px;border-radius:14px;background:#E8F2F5;color:var(--gov-primary);display:flex;justify-content:center;align-items:center;font-size:23px}
        .summary-card:nth-child(1){border-color:var(--gov-border)}
        .filter-card,.table-card{overflow:hidden}
        .filter-header,.table-card-header{padding:17px 22px;background:#fff;border-bottom:1px solid var(--gov-border)}
        .filter-title{margin:0;color:var(--gov-primary-dark);font-size:14px;font-weight:700}
        .filter-body{padding:22px}
        .form-label{color:#475569;font-size:12px;font-weight:600;margin-bottom:8px}
        .form-control,.form-select,.input-group-text{min-height:44px;border-color:#D5DEE8;border-radius:8px;font-size:12px}
        .input-group-text{background:#F8FAFC;color:#64748B;border-radius:8px 0 0 8px}
        .input-group>.form-control{border-radius:0 8px 8px 0}
        .form-control:focus,.form-select:focus{border-color:var(--gov-accent);box-shadow:0 0 0 3px rgba(15,118,110,.1)}
        .btn-search{background:var(--gov-primary);color:#fff;border:1px solid var(--gov-primary);border-radius:8px;min-height:44px;font-size:12px;font-weight:600}
        .btn-search:hover,.btn-detail:hover{background:var(--gov-primary-dark);border-color:var(--gov-primary-dark);color:#fff}
        .btn-reset{border:1px solid #D5DEE8;background:#fff;color:#64748B;border-radius:8px;min-height:44px}
        .btn-reset:hover{background:#F1F5F9;color:var(--gov-primary)}
        .table-card-header{display:flex;justify-content:space-between;align-items:center;gap:15px}
        .table-caption{color:var(--gov-accent);font-size:11px;font-weight:600;margin-bottom:4px}
        .table-title{margin:0;color:var(--gov-primary-dark);font-size:16px;font-weight:700}
        .result-count{color:var(--gov-primary);font-size:12px;font-weight:500;background:#E8F2F5;border-radius:20px;padding:7px 12px;white-space:nowrap}
        .table-responsive{max-height:650px;overflow:auto}
        .table{margin-bottom:0;min-width:1000px}
        .table thead th{position:sticky;top:0;z-index:5;background:#F1F5F9;color:#475569;font-size:11px;font-weight:700;padding:15px 14px;border-bottom:1px solid #DCE4ED;white-space:nowrap}
        .table tbody td{padding:15px 14px;border-bottom:1px solid #EDF1F5;font-size:12px;vertical-align:middle;color:#475569;white-space:nowrap}
        .table tbody tr:hover{background:#F7FAFC}
        .person-name{font-weight:600;color:#1E293B!important}
        .code-text{font-family:ui-monospace,SFMono-Regular,Consolas,monospace;color:#64748B;font-size:11px;letter-spacing:.2px}
        .badge-soft{display:inline-flex;align-items:center;gap:5px;padding:6px 10px;border-radius:20px;font-size:11px;font-weight:600}
        .sex-male{background:var(--male-bg);color:var(--male-text)}
        .sex-female{background:var(--female-bg);color:var(--female-text)}
        .type-area{background:var(--area-bg);color:var(--area-text)}
        .btn-detail{display:inline-flex;align-items:center;justify-content:center;gap:6px;background:#E8F2F5;color:var(--gov-primary);border:1px solid #D2E4EA;border-radius:8px;padding:8px 12px;font-size:11px;font-weight:600}
        .person-modal .modal-content{border:0;border-radius:18px;overflow:hidden;box-shadow:0 20px 60px rgba(15,23,42,.18)}
        .person-modal .modal-header{background:var(--gov-primary);color:#fff;padding:20px 24px;border:0}
        .person-modal .modal-body{background:#F8FAFC;padding:24px}
        .detail-section-title{font-size:13px;font-weight:700;color:var(--gov-primary-dark);margin:8px 0 14px;padding-bottom:10px;border-bottom:1px solid var(--gov-border)}
        .detail-item{background:#fff;border:1px solid var(--gov-border);border-radius:10px;padding:13px 15px;height:100%}
        .detail-label{color:var(--gov-muted);font-size:11px;margin-bottom:6px}
        .detail-value{color:#1E293B;font-size:12px;font-weight:600;word-break:break-word}
        .empty-state{padding:48px!important;text-align:center;color:#94A3B8!important}
        .empty-state i{font-size:36px}
        .pagination-box{padding:18px 22px;border-top:1px solid var(--gov-border)}
        .pagination-box .pagination{margin-bottom:0;flex-wrap:wrap;gap:4px}
        .pagination-box .page-link{border-radius:7px!important;color:var(--gov-primary);border-color:var(--gov-border);font-size:12px}
        .pagination-box .page-item.active .page-link{background:var(--gov-primary);border-color:var(--gov-primary);color:#fff}
        .footer-text{text-align:center;color:#94A3B8;font-size:11px;margin-top:22px}
        @media(max-width:768px){.page-wrapper{padding:16px}.gov-header-content{padding:22px;align-items:flex-start;gap:14px}.gov-title-icon{width:48px;height:48px;font-size:22px;border-radius:12px}.page-title{font-size:22px}.filter-body{padding:18px}.table-card-header{flex-direction:column;align-items:flex-start}.summary-value{font-size:28px}.person-modal .modal-body{padding:16px}}
    
       /* ซ่อน Showing 1 to 20 of 2589 results ของ Laravel */
.pagination-box nav > .d-none.flex-sm-fill.d-sm-flex > div:first-child {
    display: none !important;
}

/* ให้เลขหน้าอยู่ด้านขวาเหมือนเดิม */
.pagination-box nav > .d-none.flex-sm-fill.d-sm-flex {
    justify-content: flex-end !important;
}
        
    </style>
</head>

<body>

@include('layouts.topbar')

<div class="page-wrapper">

    {{-- =========================================
         HEADER
    ========================================== --}}
    <section class="gov-header">

        <div class="gov-header-top">

            <a href="{{ route('hdc_43files.charat') }}"
               class="back-link">

                <i class="bi bi-arrow-left"></i>
                กลับไปหน้ารายการ 43 แฟ้ม

            </a>

        </div>


        <div class="gov-header-content">

            <div class="gov-title-icon">
                <i class="bi bi-person-vcard"></i>
            </div>

            <div>

                <div class="header-path">
                    ระบบข้อมูลสุขภาพ 43 แฟ้ม / แฟ้ม PERSON
                </div>

                <h1 class="page-title">
                    ข้อมูลประชาชน
                </h1>

                <div class="page-subtitle">
                    ข้อมูลทั่วไปของบุคคลในเขตรับผิดชอบและผู้มารับบริการ
                </div>

                <div class="hospital-text">
                    <i class="bi bi-hospital me-1"></i>
                    หน่วยบริการ:
                    <strong>
                        {{ $hospitalName ?? 'รพ.สต.บ้านชะรัด' }}
                    </strong>
                </div>

            </div>

        </div>

    </section>


    {{-- =========================================
         SUMMARY
    ========================================== --}}

    <div class="section-title">

        <h5>
            <i class="bi bi-bar-chart me-2"></i>
            ภาพรวมข้อมูลประชาชน
        </h5>

        <span>
            แฟ้ม PERSON
        </span>

    </div>


    <div class="row g-3 mb-4">

        <div class="col-lg-4 col-md-6">

            <div class="summary-card">

                <div class="summary-inner">

                    <div>

                        <div class="summary-label">
                            ประชาชนทั้งหมด
                        </div>

                        <div class="summary-value">

                            {{ number_format($total) }}

                            <span class="summary-unit">
                                คน
                            </span>

                        </div>

                    </div>

                    <div class="summary-icon">
                        <i class="bi bi-people"></i>
                    </div>

                </div>

            </div>

        </div>


        <div class="col-lg-4 col-md-6">

            <div class="summary-card">

                <div class="summary-inner">

                    <div>

                        <div class="summary-label">
                            เพศชาย
                        </div>

                        <div class="summary-value">

                            {{ number_format($male) }}

                            <span class="summary-unit">
                                คน
                            </span>

                        </div>

                    </div>

                    <div class="summary-icon">
                        <i class="bi bi-gender-male"></i>
                    </div>

                </div>

            </div>

        </div>


        <div class="col-lg-4 col-md-6">

            <div class="summary-card">

                <div class="summary-inner">

                    <div>

                        <div class="summary-label">
                            เพศหญิง
                        </div>

                        <div class="summary-value">

                            {{ number_format($female) }}

                            <span class="summary-unit">
                                คน
                            </span>

                        </div>

                    </div>

                    <div class="summary-icon">
                        <i class="bi bi-gender-female"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================
         FILTER
    ========================================== --}}
    <section class="filter-card mb-4">

        <div class="filter-header">

            <div class="filter-title">

                <i class="bi bi-funnel me-2"></i>
                ค้นหาและกรองข้อมูลประชาชน

            </div>

        </div>


        <div class="filter-body">

            <form method="GET"
                  action="{{ route('hdc_43files.charat.person') }}">
                <input type="hidden" name="per_page" value="{{ request('per_page', 10) }}">

                <div class="row g-3">


                    <div class="col-lg-5">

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
                                   placeholder="CID, PID, HN, ชื่อ หรือนามสกุล">

                        </div>

                    </div>


                    <div class="col-lg-2 col-md-6">

                        <label class="form-label">
                            เพศ
                        </label>

                        <select name="sex"
                                class="form-select">

                            <option value="">
                                ทุกเพศ
                            </option>

                            <option value="1"
                                {{ request('sex') == '1' ? 'selected' : '' }}>

                                ชาย

                            </option>

                            <option value="2"
                                {{ request('sex') == '2' ? 'selected' : '' }}>

                                หญิง

                            </option>

                        </select>

                    </div>


                    <div class="col-lg-2 col-md-6">

                        <label class="form-label">
                            สถานะบุคคล
                        </label>

                        <select name="typearea"
                                class="form-select">

                            <option value="">
                                ทุกสถานะ
                            </option>

                            <option value="1"
                                {{ request('typearea') == '1' ? 'selected' : '' }}>
                                1 - มีชื่อในทะเบียนบ้านและอยู่จริง
                            </option>

                            <option value="2"
                                {{ request('typearea') == '2' ? 'selected' : '' }}>
                                2 - มีชื่อในทะเบียนบ้านแต่ไม่อยู่จริง
                            </option>

                            <option value="3"
                                {{ request('typearea') == '3' ? 'selected' : '' }}>
                                3 - อาศัยในเขต แต่ทะเบียนบ้านอยู่นอกเขต
                            </option>

                            <option value="4"
                                {{ request('typearea') == '4' ? 'selected' : '' }}>
                                4 - บุคคลนอกเขต / ผู้มารับบริการ
                            </option>

                            <option value="5"
                                {{ request('typearea') == '5' ? 'selected' : '' }}>
                                5 - อาศัยในเขตแต่ไม่ได้อยู่ตามทะเบียนบ้าน
                            </option>

                        </select>

                    </div>


                    <div class="col-lg-3 col-md-12 d-flex align-items-end">

                        <div class="d-flex gap-2 w-100">

                            <button type="submit"
                                    class="btn btn-search flex-fill">

                                <i class="bi bi-search me-1"></i>
                                ค้นหา

                            </button>

                            <a href="{{ route('hdc_43files.charat.person') }}"
                               class="btn btn-reset px-3"
                               title="ล้างการค้นหา">

                                <i class="bi bi-arrow-counterclockwise"></i>

                            </a>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </section>


    {{-- =========================================
         TABLE
    ========================================== --}}
    <section class="table-card">

        <div class="table-card-header">

            <div>

                <div class="table-caption">
                    43 แฟ้ม / PERSON
                </div>

                <h5 class="table-title">
                    รายการข้อมูลประชาชน
                </h5>

            </div>


            <div class="result-count">

                <i class="bi bi-people me-1"></i>

                พบ

                <strong>
                    {{ number_format($persons->total()) }}
                </strong>

                รายการ

            </div>

        </div>


        <div class="table-responsive">

            <table class="table align-middle">

                <thead>
                    <tr>

                        <th class="text-center">
                            ลำดับ
                        </th>

                        <th>
                            CID
                        </th>

                        <th>
                            ชื่อ - นามสกุล
                        </th>

                        <th class="text-center">
                            เพศ
                        </th>

                        <th>
                            วันเกิด
                        </th>

                        <th>
                            สถานะบุคคล
                        </th>

                        <th class="text-center">
                            รายละเอียด
                        </th>

                    </tr>
                </thead>


                <tbody>
@if($persons->count() > 0)

    @foreach($persons as $person)

    @php
        // คำนำหน้าจากตาราง prename
        $prename = $person->prename_name ?? $person->PRENAME ?? '';

        $fmtDate = function($v) {
            return (!empty($v) && strlen($v) == 8)
                ? substr($v,6,2).'/'.substr($v,4,2).'/'.(intval(substr($v,0,4)) + 543)
                : '-';
        };

        $birthDisplay = $fmtDate($person->BIRTH);
        $moveinDisplay = $fmtDate($person->MOVEIN);
        $dischargeDate = $fmtDate($person->DDISCHARGE);

        $updateDisplay = '-';

        if (!empty($person->D_UPDATE) && strlen($person->D_UPDATE) >= 14) {
            $updateDisplay =
                substr($person->D_UPDATE,6,2).'/'
                .substr($person->D_UPDATE,4,2).'/'
                .(intval(substr($person->D_UPDATE,0,4)) + 543).' '
                .substr($person->D_UPDATE,8,2).':'
                .substr($person->D_UPDATE,10,2);
        }
    @endphp

    <tr>
        <td class="text-center text-muted">
            {{ $persons->firstItem() + $loop->index }}
        </td>

        <td class="code-text">
            {{ $person->CID ?: '-' }}
        </td>

        <td class="person-name">
            {{ $prename }}{{ $person->NAME }} {{ $person->LNAME }}
        </td>

        <td class="text-center">
            @if($person->SEX == '1')
                <span class="badge-soft sex-male">
                    <i class="bi bi-gender-male"></i>
                    {{ $person->sex_name ?? $person->SEX }}
                </span>
            @elseif($person->SEX == '2')
                <span class="badge-soft sex-female">
                    <i class="bi bi-gender-female"></i>
                    {{ $person->sex_name ?? $person->SEX }}
                </span>
            @else
                <span class="text-muted">
                    {{ $person->sex_name ?? '-' }}
                </span>
            @endif
        </td>

        <td>
            {{ $birthDisplay }}
        </td>

        <td>
           
            <div class="small text-muted mt-1">
    {{ $person->person_status_name ?? '-' }}
</div>
        </td>

        <td class="text-center">
            <button
                type="button"
                class="btn btn-detail"
                data-bs-toggle="modal"
                data-bs-target="#personModal{{ $loop->index }}">
                <i class="bi bi-eye"></i>
                ดูเพิ่มเติม
            </button>
        </td>
    </tr>

    @push('person-modals')
    {{-- MODAL --}}
    <div class="modal fade person-modal"
         id="personModal{{ $loop->index }}"
         tabindex="-1"
         aria-hidden="true">

        <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold mb-1">
                            {{ $prename }}{{ $person->NAME }} {{ $person->LNAME }}
                        </h5>
                        <div class="small opacity-75">
                            รายละเอียดข้อมูลแฟ้ม PERSON
                        </div>
                    </div>

                    <button type="button"
                            class="btn-close btn-close-white"
                            data-bs-dismiss="modal"
                            aria-label="ปิด">
                    </button>
                </div>

                <div class="modal-body">

                    @php
                        $groups = [

                            'ข้อมูลบุคคล' => [
                                'รหัสหน่วยบริการ' => $person->HOSPCODE,
                                'เลขบัตรประชาชน' => $person->CID,
                                'ทะเบียนบุคคล' => $person->PID,
                                'รหัสบ้าน' => $person->HID,
                                'คำนำหน้า' => $person->prename_name ?? $person->PRENAME,
                                'ชื่อ' => $person->NAME,
                                'นามสกุล' => $person->LNAME,
                                'เลขผู้ป่วยนอก' => $person->HN,
                                'เพศ' => $person->sex_name ?? $person->SEX,
                                'วันเกิด' => $birthDisplay,
                                'สถานะสมรส' => $person->marital_status_name ?? $person->MSTATUS,
                            ],

                            'ข้อมูลครอบครัวและชุมชน' => [
                                'ชื่ออาชีพ' => $person->occupation_new_name ?? $person->OCCUPATION_NEW,
                                'เชื้อชาติ' => $person->race_name ?? $person->RACE,
                                'สัญชาติ' => $person->nation_name ?? $person->NATION,
                                'ศาสนา' => $person->religion_name ?? $person->RELIGION,
                                'ระดับการศึกษา' => $person->education_name ?? $person->EDUCATION,
                                'สถานะในครอบครัว' => $person->family_status_name ?? $person->FSTATUS,
                                'เลขบัตรประชาชน บิดา' => $person->FATHER,
                                'เลขบัตรประชาชน มารดา' => $person->MOTHER,
                                'เลขบัตรประชาชน คู่สมรส' => $person->COUPLE,
                                'สถานะในชุมชน' => $person->community_status_name ?? $person->VSTATUS,
                                'วันที่ย้ายเข้าเขตพื้นที่' => $moveinDisplay,
                            ],

                            'ข้อมูลสุขภาพและสถานะ' => [
                                'สถานะบุคคล' => $person->discharge_name ?? $person->DISCHARGE,
                                'วันที่จำหน่าย' => $dischargeDate,
                                'หมู่เลือด' => $person->blood_group_name ?? $person->ABOGROUP,
                                'รหัสความเป็นคนต่างด้าว' => $person->alien_status_name ?? $person->LABOR,
                                'เลขที่ Passport' => $person->PASSPORT,
                                'สถานะการอยู่อาศัยในเขตรับผิดชอบ' => $person->person_status_name ?? $person->TYPEAREA,
                            ],

                            'ข้อมูลติดต่อและระบบ' => [
                                'โทรศัพท์' => $person->TELEPHONE,
                                'โทรศัพท์มือถือ' => $person->MOBILE,
                                'รหัสหน่วยบริการ 9 หลัก' => $person->HOSPCODE9,
                                'วันที่ปรับปรุงข้อมูล' => $updateDisplay,
                            ],

                        ];
                    @endphp

                    @foreach($groups as $groupTitle => $items)
                        <div class="detail-section-title">
                            {{ $groupTitle }}
                        </div>

                        <div class="row g-3 mb-4">
                            @foreach($items as $label => $value)
                                <div class="col-lg-4 col-md-6">
                                    <div class="detail-item">
                                        <div class="detail-label">
                                            {{ $label }}
                                        </div>
                                        <div class="detail-value">
                                            {{ $value ?: '-' }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach

                </div>

                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button"
                            class="btn btn-secondary px-4"
                            data-bs-dismiss="modal">
                        ปิด
                    </button>
                </div>

            </div>
        </div>
    </div>


    @endpush

    @endforeach

@else

    <tr>
        <td colspan="7" class="empty-state">
            <i class="bi bi-inbox"></i>
            <div class="mt-2 fw-semibold">
                ไม่พบข้อมูลประชาชน
            </div>
            <div class="small mt-1">
                กรุณาลองเปลี่ยนคำค้นหาหรือตัวกรอง
            </div>
        </td>
    </tr>

@endif

</tbody>
            </table>

        </div>


        <div class="pagination-box">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <div class="text-muted small">
                    @if($persons->total() > 0)
                        แสดง {{ number_format($persons->firstItem()) }}–{{ number_format($persons->lastItem()) }}
                        จาก {{ number_format($persons->total()) }} รายการ
                    @else
                        ไม่พบข้อมูล
                    @endif
                </div>
                <form method="GET" action="{{ route('hdc_43files.charat.person') }}" class="d-flex align-items-center gap-2">
                    @foreach(request()->except(['per_page', 'page']) as $key => $value)
                        @if(is_scalar($value))
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endif
                    @endforeach
                    <label for="personPageSize" class="small text-muted text-nowrap">แสดง</label>
                    <select id="personPageSize" name="per_page" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
                        @foreach([10, 20, 50] as $size)
                            <option value="{{ $size }}" {{ (int) request('per_page', 10) === $size ? 'selected' : '' }}>{{ $size }} รายการ</option>
                        @endforeach
                    </select>
                </form>
            </div>
           <div class="person-pagination-links">
    {{ $persons->links('pagination::bootstrap-5') }}
</div>

        </div>

    </section>


    <div class="footer-text">

        ระบบข้อมูลสุขภาพ 43 แฟ้ม
        • {{ $hospitalName ?? 'รพ.สต.บ้านชะรัด' }}
        • แฟ้ม PERSON

    </div>

</div>

@stack('person-modals')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
