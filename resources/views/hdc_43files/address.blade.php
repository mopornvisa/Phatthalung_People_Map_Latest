

<!DOCTYPE html>

<html lang="th">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>แฟ้ม ADDRESS | {{ $hospitalName }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"

          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"

          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap"

          rel="stylesheet">

    <style>

        :root {

            --gov-primary: #0B4F6C;

            --gov-primary-dark: #083B50;

            --gov-accent: #0F766E;

            --gov-bg: #F4F7FB;

            --gov-border: #E2E8F0;

            --gov-text: #1F2937;

            --gov-muted: #64748B;

        }

        * {

            box-sizing: border-box;

        }

        body {

            margin: 0;

            background: var(--gov-bg);

            color: var(--gov-text);

            font-family: 'Prompt', sans-serif;

            font-size: 13px;

        }

        .page-wrapper {

            max-width: 1600px;

            margin: auto;

            padding: 28px 32px;

            min-height: 100vh;

        }

        .gov-header,

        .summary-card,

        .filter-card,

        .table-card {

            background: #fff;

            border: 1px solid var(--gov-border);

            border-radius: 16px;

            box-shadow: 0 3px 18px rgba(15, 23, 42, .035);

        }

        .gov-header {

            overflow: hidden;

            margin-bottom: 24px;

        }

        .gov-header-top {

            padding: 14px 26px;

            background: #F8FAFC;

            border-bottom: 1px solid var(--gov-border);

        }

        .back-link {

            display: inline-flex;

            align-items: center;

            gap: 8px;

            color: var(--gov-primary);

            text-decoration: none;

            font-size: 12px;

            font-weight: 600;

        }

        .back-link:hover {

            color: var(--gov-accent);

        }

        .gov-header-content {

            display: flex;

            align-items: center;

            gap: 20px;

            padding: 28px 30px;

        }

        .gov-title-icon {

            width: 64px;

            height: 64px;

            flex-shrink: 0;

            border-radius: 16px;

            background: #E8F2F5;

            color: var(--gov-primary);

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 30px;

        }

        .header-path {

            color: var(--gov-accent);

            font-size: 11px;

            font-weight: 600;

            margin-bottom: 6px;

        }

        .page-title {

            margin: 0;

            color: var(--gov-primary-dark);

            font-size: 28px;

            font-weight: 700;

        }

        .page-subtitle {

            margin-top: 6px;

            color: var(--gov-muted);

            font-size: 13px;

            line-height: 1.8;

        }

        .hospital-text {

            display: inline-flex;

            align-items: center;

            gap: 5px;

            margin-top: 12px;

            padding: 7px 12px;

            background: #F0F7F7;

            border: 1px solid #D8EAE8;

            border-radius: 8px;

            color: #365B5B;

            font-size: 11px;

        }

        .section-title {

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 12px;

            margin-bottom: 14px;

        }

        .section-title h5 {

            margin: 0;

            color: var(--gov-primary-dark);

            font-size: 16px;

            font-weight: 700;

        }

        .section-title span {

            color: var(--gov-muted);

            font-size: 11px;

            background: #E8EEF3;

            border-radius: 20px;

            padding: 5px 10px;

        }

        .summary-card {

            padding: 22px 24px;

            height: 100%;

        }

        .summary-inner {

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 12px;

        }

        .summary-label {

            color: var(--gov-muted);

            font-size: 12px;

            font-weight: 500;

            margin-bottom: 10px;

        }

        .summary-value {

            color: var(--gov-primary-dark);

            font-size: 32px;

            font-weight: 700;

            line-height: 1.2;

        }

        .summary-unit {

            color: var(--gov-muted);

            font-size: 12px;

            font-weight: 400;

        }

        .summary-icon {

            width: 50px;

            height: 50px;

            border-radius: 14px;

            background: #E8F2F5;

            color: var(--gov-primary);

            display: flex;

            justify-content: center;

            align-items: center;

            font-size: 23px;

        }

        .filter-card,

        .table-card {

            overflow: hidden;

        }

        .filter-header,

        .table-card-header {

            padding: 17px 22px;

            border-bottom: 1px solid var(--gov-border);

        }

        .filter-title {

            margin: 0;

            color: var(--gov-primary-dark);

            font-size: 14px;

            font-weight: 700;

        }

        .filter-body {

            padding: 22px;

        }

        .form-label {

            color: #475569;

            font-size: 12px;

            font-weight: 600;

            margin-bottom: 8px;

        }

        .form-control,

        .form-select,

        .input-group-text {

            min-height: 44px;

            border-color: #D5DEE8;

            border-radius: 8px;

            font-size: 12px;

        }

        .input-group-text {

            background: #F8FAFC;

            color: #64748B;

            border-radius: 8px 0 0 8px;

        }

        .input-group > .form-control {

            border-radius: 0 8px 8px 0;

        }

        .form-control:focus,

        .form-select:focus {

            border-color: var(--gov-accent);

            box-shadow: 0 0 0 3px rgba(15, 118, 110, .1);

        }

        .btn-search {

            background: var(--gov-primary);

            color: #fff;

            border: 1px solid var(--gov-primary);

            border-radius: 8px;

            min-height: 44px;

            font-size: 12px;

            font-weight: 600;

        }

        .btn-search:hover {

            background: var(--gov-primary-dark);

            color: #fff;

        }

        .btn-reset {

            border: 1px solid #D5DEE8;

            background: #fff;

            color: #64748B;

            border-radius: 8px;

            min-height: 44px;

        }

        .table-card-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 15px;

        }

        .table-caption {

            color: var(--gov-accent);

            font-size: 11px;

            font-weight: 600;

            margin-bottom: 4px;

        }

        .table-title {

            margin: 0;

            color: var(--gov-primary-dark);

            font-size: 16px;

            font-weight: 700;

        }

        .result-count {

            color: var(--gov-primary);

            font-size: 12px;

            background: #E8F2F5;

            border-radius: 20px;

            padding: 7px 12px;

            white-space: nowrap;

        }

        .table-responsive {

            max-height: 650px;

            overflow: auto;

        }

        .table {

            margin-bottom: 0;

            min-width: 1100px;

        }

        .table thead th {

            position: sticky;

            top: 0;

            z-index: 5;

            background: #F1F5F9;

            color: #475569;

            font-size: 11px;

            font-weight: 700;

            padding: 15px 14px;

            border-bottom: 1px solid #DCE4ED;

            white-space: nowrap;

        }

        .table tbody td {

            padding: 15px 14px;

            border-bottom: 1px solid #EDF1F5;

            font-size: 12px;

            vertical-align: middle;

            color: #475569;

            white-space: nowrap;

        }

        .table tbody tr:hover {

            background: #F7FAFC;

        }

        .code-text {

            font-family: ui-monospace, Consolas, monospace;

            color: #64748B;

            font-size: 11px;

        }

        .address-text {

            color: #1E293B !important;

            font-weight: 600;

            white-space: normal !important;

            min-width: 230px;

        }

        .badge-soft {

            display: inline-flex;

            align-items: center;

            gap: 5px;

            padding: 6px 10px;

            border-radius: 20px;

            font-size: 11px;

            font-weight: 600;

        }

        .badge-registered {

            background: #ECFDF5;

            color: #166534;

        }

        .badge-contact {

            background: #EFF6FF;

            color: #1D4ED8;

        }

        .btn-detail {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 6px;

            background: #E8F2F5;

            color: var(--gov-primary);

            border: 1px solid #D2E4EA;

            border-radius: 8px;

            padding: 8px 12px;

            font-size: 11px;

            font-weight: 600;

        }

        .btn-detail:hover {

            background: var(--gov-primary-dark);

            color: #fff;

        }

        .address-modal .modal-content {

            border: 0;

            border-radius: 18px;

            overflow: hidden;

        }

        .address-modal .modal-header {

            background: var(--gov-primary);

            color: #fff;

            padding: 20px 24px;

            border: 0;

        }

        .address-modal .modal-body {

            background: #F8FAFC;

            padding: 24px;

        }

        .detail-section-title {

            font-size: 13px;

            font-weight: 700;

            color: var(--gov-primary-dark);

            margin: 8px 0 14px;

            padding-bottom: 10px;

            border-bottom: 1px solid var(--gov-border);

        }

        .detail-item {

            background: #fff;

            border: 1px solid var(--gov-border);

            border-radius: 10px;

            padding: 13px 15px;

            height: 100%;

        }

        .detail-label {

            color: var(--gov-muted);

            font-size: 11px;

            margin-bottom: 6px;

        }

        .detail-value {

            color: #1E293B;

            font-size: 12px;

            font-weight: 600;

            word-break: break-word;

        }

        .empty-state {

            padding: 48px !important;

            text-align: center;

            color: #94A3B8 !important;

        }

        .pagination-box {

            padding: 18px 22px;

            border-top: 1px solid var(--gov-border);

        }

        .pagination-box .pagination {

            margin-bottom: 0;

            flex-wrap: wrap;

            gap: 4px;

        }

        .pagination-box .page-link {

            border-radius: 7px !important;

            color: var(--gov-primary);

            border-color: var(--gov-border);

            font-size: 12px;

        }

        .pagination-box .page-item.active .page-link {

            background: var(--gov-primary);

            border-color: var(--gov-primary);

            color: #fff;

        }

        .footer-text {

            text-align: center;

            color: #94A3B8;

            font-size: 11px;

            margin-top: 22px;

        }

        @media (max-width: 768px) {

            .page-wrapper {

                padding: 16px;

            }

            .gov-header-content {

                padding: 22px;

                align-items: flex-start;

            }

            .gov-title-icon {

                width: 48px;

                height: 48px;

                font-size: 22px;

            }

            .page-title {

                font-size: 22px;

            }

            .filter-body {

                padding: 18px;

            }

            .table-card-header {

                flex-direction: column;

                align-items: flex-start;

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

            <a href="{{ route('hdc_43files.charat', [

                'hospitalCode' => $hospitalCode

            ]) }}"

               class="back-link">

                <i class="bi bi-arrow-left"></i>

                กลับไปหน้ารายการ 43 แฟ้ม

            </a>

        </div>

        <div class="gov-header-content">

            <div class="gov-title-icon">

                <i class="bi bi-geo-alt"></i>

            </div>

            <div>

                <div class="header-path">

                    ระบบข้อมูลสุขภาพ 43 แฟ้ม / แฟ้ม ADDRESS

                </div>

                <h1 class="page-title">

                    ข้อมูลที่อยู่

                </h1>

                <div class="page-subtitle">

                    ข้อมูลที่อยู่ตามทะเบียนบ้านและที่อยู่ที่ติดต่อได้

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

            ภาพรวมข้อมูลที่อยู่

        </h5>

        <span>แฟ้ม ADDRESS</span>

    </div>

    <div class="row g-3 mb-4">

        <div class="col-lg-4 col-md-6">

            <div class="summary-card">

                <div class="summary-inner">

                    <div>

                        <div class="summary-label">

                            รายการที่อยู่ทั้งหมด

                        </div>

                        <div class="summary-value">

                            {{ number_format($total) }}

                            <span class="summary-unit">รายการ</span>

                        </div>

                    </div>

                    <div class="summary-icon">

                        <i class="bi bi-house-door"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4 col-md-6">

            <div class="summary-card">

                <div class="summary-inner">

                    <div>

                        <div class="summary-label">

                            ที่อยู่ตามทะเบียนบ้าน

                        </div>

                        <div class="summary-value">

                            {{ number_format($registeredCount) }}

                            <span class="summary-unit">รายการ</span>

                        </div>

                    </div>

                    <div class="summary-icon">

                        <i class="bi bi-house-check"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4 col-md-6">

            <div class="summary-card">

                <div class="summary-inner">

                    <div>

                        <div class="summary-label">

                            ที่อยู่ที่ติดต่อได้

                        </div>

                        <div class="summary-value">

                            {{ number_format($contactCount) }}

                            <span class="summary-unit">รายการ</span>

                        </div>

                    </div>

                    <div class="summary-icon">

                        <i class="bi bi-geo-alt"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- FILTER --}}

    <section class="filter-card mb-4">

        <div class="filter-header">

            <h5 class="filter-title">

                <i class="bi bi-funnel me-2"></i>

                ค้นหาและกรองข้อมูลที่อยู่

            </h5>

        </div>

        <div class="filter-body">

            <form method="GET"

                  action="{{ route('hdc_43files.charat.address') }}">

                <input type="hidden"

                       name="hospital_code"

                       value="{{ $hospitalCode }}">

                <input type="hidden"

                       name="per_page"

                       value="{{ request('per_page', 10) }}">

                <div class="row g-3">

                    <div class="col-lg-6">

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

                                   placeholder="ค้นหา ทะเบียนบุคคล, เลขบัตรประชาชน, รหัสบ้าน, บ้านเลขที่, หมู่บ้าน, ซอย, ถนน, ตำบล, อำเภอ หรือจังหวัด">

                        </div>

                    </div>

                    <div class="col-lg-3 col-md-6">

                        <label class="form-label">

                            ประเภทที่อยู่

                        </label>

                        <select name="address_type"

        class="form-select">

    <option value="">ทุกประเภท</option>

    @foreach($addressTypes as $type)

        <option value="{{ $type->code }}"

            {{ request('address_type') === (string) $type->code ? 'selected' : '' }}>

            {{ $type->code }} - {{ $type->description }}

        </option>

    @endforeach

</select>

                    </div>

                    <div class="col-lg-3 col-md-6 d-flex align-items-end">

                        <div class="d-flex gap-2 w-100">

                            <button type="submit"

                                    class="btn btn-search flex-fill">

                                <i class="bi bi-search me-1"></i>

                                ค้นหา

                            </button>

                            <a href="{{ route('hdc_43files.charat.address', [

                                'hospital_code' => $hospitalCode

                            ]) }}"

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

    {{-- TABLE --}}

    <section class="table-card">

        <div class="table-card-header">

            <div>

                <div class="table-caption">

                    43 แฟ้ม / ADDRESS

                </div>

                <h5 class="table-title">

                    รายการข้อมูลที่อยู่

                </h5>

            </div>

            <div class="result-count">

                <i class="bi bi-house-door me-1"></i>

                พบ {{ number_format($addresses->total()) }} รายการ

            </div>

        </div>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        <th class="text-center">ลำดับ</th>

                        <th>ทะเบียนบุคคล</th>

                        <th>เลขบัตรประชาชน </th>

                        <th>ประเภทที่อยู่</th> 

                        <th>บ้านเลขที่</th>

                        <th>หมู่ที่</th>

                        <th>ตำบล</th>

                        <th>อำเภอ</th>

                        <th>จังหวัด</th>

                        <th class="text-center">รายละเอียด</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($addresses as $address)

           @php

    $addressTypeName = $address->address_type_name

        ?? $address->ADDRESSTYPE

        ?? 'ไม่ระบุประเภท';

    $houseTypeName = $address->house_type_name

        ?? $address->HOUSETYPE

        ?? '-';

                        $updatedAt = '-';

                        if (!empty($address->D_UPDATE)

                            && preg_match('/^\d{14}$/', $address->D_UPDATE)) {

                            $updatedAt =

                                substr($address->D_UPDATE, 6, 2) . '/'

                                . substr($address->D_UPDATE, 4, 2) . '/'

                                . (intval(substr($address->D_UPDATE, 0, 4)) + 543)

                                . ' '

                                . substr($address->D_UPDATE, 8, 2) . ':'

                                . substr($address->D_UPDATE, 10, 2);

                        }

                        $addressParts = array_filter([

                            $address->HOUSENO

                                ? 'บ้านเลขที่ ' . $address->HOUSENO

                                : null,

                            $address->VILLAGE

                                ? 'หมู่ ' . $address->VILLAGE

                                : null,

                            $address->VILLANAME ?: null,

                            $address->SOISUB

                                ? 'ซอยแยก ' . $address->SOISUB

                                : null,

                            $address->SOIMAIN

                                ? 'ซอย ' . $address->SOIMAIN

                                : null,

                            $address->ROAD

                                ? 'ถนน ' . $address->ROAD

                                : null,

                        ]);

                    @endphp

                    <tr>

                        <td class="text-center text-muted">

                            {{ $addresses->firstItem() + $loop->index }}

                        </td>

                        <td class="code-text">

                            {{ $address->PID ?: '-' }}

                        </td>

                        <td class="code-text">

                            {{ $address->CID ?: '-' }}

                        </td>

                        <td>

                            @if((string) $address->ADDRESSTYPE === '1')

                                <span class="badge-soft badge-registered">

                                    {{ $addressTypeName }}

                                </span>

                            @elseif((string) $address->ADDRESSTYPE === '2')

                                <span class="badge-soft badge-contact">

                                    {{ $addressTypeName }}

                                </span>

                            @else

                                {{ $addressTypeName }}

                            @endif

                        </td>

                        <td>

                            {{ $address->HOUSENO ?: '-' }}

                        </td>

                        <td>

                            {{ $address->VILLAGE ?: '-' }}

                        </td>

                        <td>

    {{ $address->subdistrict_name ?? '-' }}

</td>

<td>

    {{ $address->district_name ?? '-' }}

</td>

<td>

    {{ $address->province_name ?? '-' }}

</td>

                        <td class="text-center">

                            <button type="button"

                                    class="btn btn-detail"

                                    data-bs-toggle="modal"

                                    data-bs-target="#addressModal{{ $loop->index }}">

                                <i class="bi bi-eye"></i>

                                ดูเพิ่มเติม

                            </button>

                        </td>

                    </tr>

                    @push('address-modals')

                        <div class="modal fade address-modal"

                             id="addressModal{{ $loop->index }}"

                             tabindex="-1"

                             aria-hidden="true">

                            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

                                <div class="modal-content">

                                    <div class="modal-header">

                                        <div>

                                            <h5 class="modal-title fw-bold mb-1">

                                                รายละเอียดข้อมูลที่อยู่

                                            </h5>

                                            <div class="small opacity-75">

                                                PID: {{ $address->PID }}

                                                \| {{ $addressTypeName }}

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

                                                'ข้อมูลบุคคลและหน่วยบริการ' => [

                                                    'รหัสหน่วยบริการ' => $address->HOSPCODE,

                                                    'รหัสหน่วยบริการ 9 หลัก' => $address->HOSPCODE9,

                                                    'ทะเบียนบุคคล ' => $address->PID,

                                                    'เลขบัตรประชาชน ' => $address->CID,

                                                    'ประเภทที่อยู่' => $addressTypeName,

                                                    'รหัสบ้าน' => $address->HOUSE_ID,

                                                ],

                                                'ข้อมูลบ้านและอาคาร' => [

                                                    'ประเภทที่พักอาศัย' => $houseTypeName,

                                                    'เลขห้อง' => $address->ROOMNO,

                                                    'ชื่ออาคารชุด' => $address->CONDO,

                                                    'บ้านเลขที่' => $address->HOUSENO,

                                                    'ชื่อหมู่บ้านจัดสรร' => $address->VILLANAME,

                                                ],

                                                'ข้อมูลที่ตั้ง' => [

                                                    'หมู่ที่' => $address->VILLAGE,

                                                    'ซอยแยก' => $address->SOISUB,

                                                    'ซอยหลัก' => $address->SOIMAIN,

                                                    'ถนน' => $address->ROAD,

                                                    'ตำบล' => $address->subdistrict_name ?? '-',

                                                    'อำเภอ' => $address->district_name ?? '-',

                                                    'จังหวัด' => $address->province_name ?? '-',

                                                ],

                                                 'ข้อมูลระบบ' => [

                                                    'วันที่ปรับปรุงข้อมูล' => $updatedAt,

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

                                                                {{ $value !== null && $value !== ''

                                                                    ? $value

                                                                    : '-' }}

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

                @empty

                    <tr>

                        <td colspan="10"

                            class="empty-state">

                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>

                            ไม่พบข้อมูลที่อยู่

                            <div class="small mt-2">

                                กรุณาลองเปลี่ยนคำค้นหาหรือตัวกรอง

                            </div>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination-box">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">

                <div class="text-muted small">

                    @if($addresses->total() > 0)

                        แสดง {{ number_format($addresses->firstItem()) }}

                        ถึง {{ number_format($addresses->lastItem()) }}

                        จาก {{ number_format($addresses->total()) }} รายการ

                    @else

                        ไม่พบข้อมูล

                    @endif

                </div>

                <form method="GET"

                      action="{{ route('hdc_43files.charat.address') }}"

                      class="d-flex align-items-center gap-2">

                    @foreach(request()->except(['per_page', 'page']) as $key => $value)

                        @if(is_scalar($value))

                            <input type="hidden"

                                   name="{{ $key }}"

                                   value="{{ $value }}">

                        @endif

                    @endforeach

                    <input type="hidden"

                           name="hospital_code"

                           value="{{ $hospitalCode }}">

                    <label for="addressPageSize"

                           class="small text-muted text-nowrap">

                        แสดง

                    </label>

                    <select id="addressPageSize"

                            name="per_page"

                            class="form-select form-select-sm"

                            style="width:auto"

                            onchange="this.form.submit()">

                        @foreach([10, 20, 50] as $size)

                            <option value="{{ $size }}"

                                {{ (int) request('per_page', 10) === $size

                                    ? 'selected'

                                    : '' }}>

                                {{ $size }} รายการ

                            </option>

                        @endforeach

                    </select>

                </form>

            </div>

            {{-- แสดงเฉพาะปุ่มเปลี่ยนหน้า ไม่แสดงข้อความ Showing ... results --}}
           @if($addresses->hasPages())
               <nav aria-label="เปลี่ยนหน้า" class="d-flex justify-content-end">
                   <ul class="pagination mb-0">
                       <li class="page-item {{ $addresses->onFirstPage() ? 'disabled' : '' }}">
                           <a class="page-link" href="{{ $addresses->onFirstPage() ? '#' : $addresses->previousPageUrl() }}">‹</a>
                       </li>
                       @php
                           $startPage = max(1, $addresses->currentPage() - 2);
                           $endPage = min($addresses->lastPage(), $addresses->currentPage() + 2);
                       @endphp
                       @if($startPage > 1)
                           <li class="page-item"><a class="page-link" href="{{ $addresses->url(1) }}">1</a></li>
                           @if($startPage > 2)
                               <li class="page-item disabled"><span class="page-link">…</span></li>
                           @endif
                       @endif
                       @for($page = $startPage; $page <= $endPage; $page++)
                           <li class="page-item {{ $page == $addresses->currentPage() ? 'active' : '' }}">
                               <a class="page-link" href="{{ $addresses->url($page) }}">{{ $page }}</a>
                           </li>
                       @endfor
                       @if($endPage < $addresses->lastPage())
                           @if($endPage < $addresses->lastPage() - 1)
                               <li class="page-item disabled"><span class="page-link">…</span></li>
                           @endif
                           <li class="page-item"><a class="page-link" href="{{ $addresses->url($addresses->lastPage()) }}">{{ $addresses->lastPage() }}</a></li>
                       @endif
                       <li class="page-item {{ $addresses->hasMorePages() ? '' : 'disabled' }}">
                           <a class="page-link" href="{{ $addresses->hasMorePages() ? $addresses->nextPageUrl() : '#' }}">›</a>
                       </li>
                   </ul>
               </nav>
           @endif

        </div>

    </section>

    <div class="footer-text">

        ระบบข้อมูลสุขภาพ 43 แฟ้ม

        • {{ $hospitalName }}

        • แฟ้ม ADDRESS

    </div>

</div>

@stack('address-modals')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>