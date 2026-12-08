
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ข้อมูลสุขภาพ 43 แฟ้ม รพ.สต. | Phatthalung People Map</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --gov-primary: #0B4F6C;
            --gov-primary-dark: #07384D;
            --gov-accent: #0F766E;
            --gov-bg: #F4F7FA;
            --gov-card: #FFFFFF;
            --gov-border: #DCE3EA;
            --gov-text: #1F2937;
            --gov-muted: #6B7280;
            --gov-shadow: 0 8px 24px rgba(15,23,42,.06);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Prompt', sans-serif;
            background:
                radial-gradient(circle at top right, rgba(15,118,110,.07), transparent 26%),
                linear-gradient(180deg, #F8FAFC 0%, var(--gov-bg) 100%);
            color: var(--gov-text);
        }

        .page-wrap {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
            padding: 30px;
            min-height: 100vh;
        }

        /* HEADER */

        .gov-header {
            position: relative;
            overflow: hidden;
            background: linear-gradient(
                135deg,
                var(--gov-primary-dark),
                var(--gov-primary) 62%,
                #0A6573
            );
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 18px;
            padding: 30px 32px;
            margin-bottom: 22px;
            box-shadow: 0 14px 35px rgba(8,59,80,.16);
        }

        .gov-header::after {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            right: -80px;
            top: -110px;
            background: rgba(255,255,255,.08);
        }

        .gov-header-content {
            position: relative;
            z-index: 2;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .gov-title {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .gov-title-icon {
            width: 64px;
            height: 64px;
            flex-shrink: 0;
            border: 1px solid rgba(255,255,255,.22);
            border-radius: 16px;
            background: rgba(255,255,255,.12);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        .gov-header h1 {
            margin: 0;
            font-size: 29px;
            font-weight: 700;
            color: #fff;
        }

        .gov-header p {
            margin: 7px 0 0;
            color: rgba(255,255,255,.82);
            font-size: 13px;
            line-height: 1.75;
        }

        /* SECTION */

        .page-section {
            background: var(--gov-card);
            border: 1px solid var(--gov-border);
            border-radius: 18px;
            box-shadow: var(--gov-shadow);
            overflow: hidden;
        }

        .section-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--gov-border);
            background: linear-gradient(180deg, #FBFCFD, #F8FAFC);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .section-header h5 {
            margin: 0;
            font-weight: 700;
            font-size: 16px;
            color: var(--gov-primary-dark);
            display: flex;
            align-items: center;
        }

        .section-header h5 i {
            width: 34px;
            height: 34px;
            margin-right: 10px !important;
            border-radius: 10px;
            background: #EAF3F6;
            color: var(--gov-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .section-header .small {
            background: #EEF4F7;
            color: var(--gov-primary) !important;
            border: 1px solid #D9E7EC;
            border-radius: 999px;
            padding: 7px 11px;
            font-weight: 600;
        }

        .section-body {
            padding: 22px;
        }

        /* SEARCH */

        .search-panel {
            background: #F8FAFC;
            border: 1px solid var(--gov-border);
            border-radius: 14px;
            padding: 18px;
            margin-bottom: 22px;
        }

        .search-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--gov-primary-dark);
            margin-bottom: 9px;
        }

        .search-input {
            border: 1px solid #D5DEE6;
            border-radius: 10px;
            min-height: 44px;
            font-size: 13px;
        }

        .search-input:focus {
            border-color: var(--gov-accent);
            box-shadow: 0 0 0 .2rem rgba(15,118,110,.1);
        }

        .search-icon {
            background: #fff;
            border: 1px solid #D5DEE6;
            border-right: 0;
            border-radius: 10px 0 0 10px;
            color: var(--gov-muted);
        }

        .search-panel .input-group .form-control {
            border-radius: 0 10px 10px 0;
        }

        .btn-search {
            background: var(--gov-primary);
            border: 1px solid var(--gov-primary);
            color: #fff;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            min-height: 44px;
        }

        .btn-search:hover {
            background: var(--gov-primary-dark);
            color: #fff;
        }

        .btn-clear {
            border: 1px solid #D5DEE6;
            background: #fff;
            color: var(--gov-muted);
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            min-height: 44px;
        }

        .btn-clear:hover {
            background: #F1F5F9;
            color: var(--gov-primary);
        }

        /* HOSPITAL CARD */

        .hospital-card {
            position: relative;
            overflow: hidden;
            border: 1px solid var(--gov-border);
            border-radius: 16px;
            background: #fff;
            height: 100%;
            transition:
                transform .2s ease,
                box-shadow .2s ease,
                border-color .2s ease;
        }

        .hospital-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(
                180deg,
                var(--gov-primary),
                var(--gov-accent)
            );
        }

        .hospital-card:hover {
            transform: translateY(-3px);
            border-color: #B9CBD4;
            box-shadow: 0 12px 28px rgba(15,23,42,.09);
        }

        .hospital-card-header {
            background: linear-gradient(180deg, #FFFFFF, #FAFCFD);
            border-bottom: 1px solid #EDF1F4;
            padding: 17px 18px 15px 20px;
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .hospital-icon {
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            border-radius: 13px;
            background: linear-gradient(135deg, #EAF3F6, #E9F7F4);
            border: 1px solid #D7E8EA;
            color: var(--gov-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .hospital-card-header h4 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: var(--gov-primary-dark);
            line-height: 1.45;
        }

        .hospital-card-body {
            padding: 17px 18px 19px 20px;
            display: flex;
            flex-direction: column;
            min-height: 245px;
        }

        .hospital-card-body p {
            margin: 0 0 14px;
            color: var(--gov-muted);
            font-size: 12px;
            line-height: 1.75;
        }

        .hospital-meta {
            border: 1px solid #E7EDF2;
            background: #FAFCFD;
            border-radius: 12px;
            padding: 11px 13px;
            margin-top: 2px;
            margin-bottom: 16px;
            font-size: 11px;
            color: var(--gov-muted);
            line-height: 1.9;
        }

        .hospital-meta strong {
            color: #374151;
            font-weight: 600;
        }

        .hospital-card-body .btn-open {
            margin-top: auto;
        }

        /* BUTTON */

        .btn-open {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            width: 100%;
            background: linear-gradient(
                135deg,
                var(--gov-primary),
                #0A6573
            );
            color: #fff;
            border: 1px solid var(--gov-primary);
            border-radius: 11px;
            padding: 10px 14px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: .2s ease;
            box-shadow: 0 5px 12px rgba(11,79,108,.12);
        }

        .btn-open:hover {
            background: linear-gradient(
                135deg,
                var(--gov-primary-dark),
                var(--gov-primary)
            );
            border-color: var(--gov-primary-dark);
            color: #fff;
            transform: translateY(-1px);
        }

        /* PAGINATION */

        .pagination-wrap {
            border-top: 1px solid var(--gov-border);
            margin-top: 24px;
            padding-top: 20px;
        }

        .pagination-info {
            font-size: 12px;
            color: var(--gov-muted);
        }

        .pagination {
            margin-bottom: 0;
            flex-wrap: wrap;
            gap: 4px;
        }

        .page-link {
            border: 1px solid var(--gov-border);
            border-radius: 9px !important;
            color: var(--gov-primary);
            font-size: 12px;
            min-width: 36px;
            text-align: center;
        }

        .page-link:hover {
            background: #EAF3F6;
            color: var(--gov-primary-dark);
        }

        .page-item.active .page-link {
            background: var(--gov-primary);
            border-color: var(--gov-primary);
            color: #fff;
        }

        /* EMPTY */

        .empty-box {
            text-align: center;
            padding: 52px 20px;
            color: var(--gov-muted);
            border: 1px dashed #CBD5E1;
            border-radius: 14px;
            background: #FAFCFD;
        }

        .empty-box i {
            color: #94A3B8;
        }

        /* MODAL LOADER */

        .modern-loader {
            position: relative;
            width: 105px;
            height: 105px;
            margin: 0 auto 25px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .loader-ring {
            position: absolute;
            width: 105px;
            height: 105px;
            border-radius: 50%;
            border: 4px solid #E5EEF2;
            border-top-color: #0B4F6C;
            border-right-color: #0F766E;
            animation: loaderSpin 1.1s linear infinite;
        }

        .loader-center {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: linear-gradient(135deg, #EAF3F6, #E9F7F4);
            border: 1px solid #D4E7EA;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0B4F6C;
            font-size: 30px;
            box-shadow: 0 7px 20px rgba(11,79,108,.10);
        }

        .loader-center i {
            animation: gearSpin 4s linear infinite;
        }

        @keyframes loaderSpin {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }

        @keyframes gearSpin {
            from { transform: rotate(0deg); }
            to   { transform: rotate(-360deg); }
        }

        @media (prefers-reduced-motion: reduce) {
            .loader-ring,
            .loader-center i {
                animation: none;
            }
        }

        @media (max-width: 768px) {
            .page-wrap {
                padding: 16px;
            }

            .gov-header {
                padding: 23px 20px;
                border-radius: 15px;
            }

            .gov-header-content {
                flex-direction: column;
                align-items: flex-start;
            }

            .gov-title {
                align-items: flex-start;
            }

            .gov-title-icon {
                width: 52px;
                height: 52px;
                border-radius: 13px;
                font-size: 24px;
            }

            .gov-header h1 {
                font-size: 22px;
            }

            .gov-header p {
                font-size: 12px;
            }

            .page-section {
                border-radius: 15px;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .section-body {
                padding: 16px;
            }

            .hospital-card-body {
                min-height: auto;
            }

            .search-panel {
                padding: 14px;
            }
        }
    </style>
</head>

<body>

@include('layouts.topbar')

<div class="page-wrap">

    {{-- =========================================
         ส่วนหัวของหน้า
    ========================================= --}}

    <div class="gov-header">
        <div class="gov-header-content">
            <div class="gov-title">

                <div class="gov-title-icon">
                    <i class="bi bi-hospital"></i>
                </div>

                <div>
                    <h1>ข้อมูลสุขภาพมาตรฐาน 43 แฟ้ม</h1>

                    <p>
                        หน่วยบริการโรงพยาบาลส่งเสริมสุขภาพตำบล (รพ.สต.)
                        ในระบบ Phatthalung People Map
                    </p>
                </div>

            </div>
        </div>
    </div>

    {{-- =========================================
         รายการหน่วยบริการ
    ========================================= --}}

    <div class="page-section">

        <div class="section-header">

            <h5>
                <i class="bi bi-building me-2"></i>
                รายการหน่วยบริการ
            </h5>

            <span class="text-muted small">
                จำนวนทั้งหมด {{ $hospitals->total() }} หน่วยบริการ
            </span>

        </div>

        <div class="section-body">

            {{-- =========================================
                 ค้นหาหน่วยบริการ
            ========================================= --}}

            <form method="GET"
                  action="{{ route('hdc_43files.index') }}"
                  class="search-panel">

                <div class="search-label">
                    <i class="bi bi-search me-1"></i>
                    ค้นหาหน่วยบริการ
                </div>

                <div class="row g-2 align-items-center">

                    <div class="col-md-8">

                        <div class="input-group">

                            <span class="input-group-text search-icon">
                                <i class="bi bi-search"></i>
                            </span>

                            <input
                                type="text"
                                name="search"
                                class="form-control search-input"
                                value="{{ request('search') }}"
                                placeholder="ค้นหาชื่อ รพ.สต., รหัสหน่วยบริการ, อำเภอ หรือตำบล"
                            >

                        </div>

                    </div>

                    <div class="col-md-2 d-grid">

                        <button type="submit" class="btn btn-search">
                            <i class="bi bi-search me-1"></i>
                            ค้นหา
                        </button>

                    </div>

                    <div class="col-md-2 d-grid">

                        <a href="{{ route('hdc_43files.index') }}"
                           class="btn btn-clear d-flex align-items-center justify-content-center gap-1">

                            <i class="bi bi-arrow-counterclockwise"></i>
                            ล้างการค้นหา

                        </a>

                    </div>

                </div>

            </form>

            {{-- =========================================
                 การ์ดหน่วยบริการ
            ========================================= --}}

            <div class="row g-3">

                @forelse($hospitals as $hospital)

                    <div class="col-md-6 col-xl-4">

                        <div class="hospital-card">

                            <div class="hospital-card-header">

                                <div class="hospital-icon">
                                    <i class="bi bi-hospital-fill"></i>
                                </div>

                                <h4>{{ $hospital->name }}</h4>

                            </div>

                            <div class="hospital-card-body">

                                <p>
                                    {{ $hospital->district ?? '-' }}

                                    @if(!empty($hospital->province))
                                        จังหวัด{{ $hospital->province }}
                                    @endif
                                </p>

                                <div class="hospital-meta">

                                    <div>
                                        <strong>รหัสหน่วยบริการ 5 หลัก:</strong>
                                        {{ $hospital->code_5 ?? '-' }}
                                    </div>

                                    <div>
                                        <strong>รหัส 9 หลัก:</strong>
                                        {{ $hospital->code_9 ?? '-' }}
                                    </div>

                                    <div>
                                        <strong>ประเภท:</strong>
                                        {{ $hospital->service_unit_type ?? '-' }}
                                    </div>

                                    <div>
                                        <strong>อำเภอ:</strong>
                                        {{ $hospital->district ?? '-' }}
                                    </div>

                                    <div>
                                        <strong>ตำบล:</strong>
                                        {{ $hospital->subdistrict ?? '-' }}
                                    </div>

                                    <div>
                                        <strong>หมู่:</strong>
                                        {{ $hospital->village_no ?? '-' }}
                                    </div>

                                    <div>
                                        <strong>สถานะ:</strong>
                                        {{ $hospital->usage_status ?? '-' }}
                                    </div>

                                </div>

                                {{-- =========================================
                                     เปิดเฉพาะ:
                                     รพ.สต.บ้านหัวหรั่ง ตำบลชะรัด

                                     หน่วยบริการอื่น:
                                     แสดง Modal อยู่ระหว่างการพัฒนา
                                ========================================= --}}

                                @php
                                    $hospitalName = trim($hospital->name ?? '');
                                    $subdistrict = trim($hospital->subdistrict ?? '');

                                    $isHuahrang =
                                        str_contains($hospitalName, 'บ้านหัวหรั่ง')
                                        && (
                                            str_contains($hospitalName, 'ชะรัด')
                                            || $subdistrict === 'ชะรัด'
                                            || $subdistrict === 'ตำบลชะรัด'
                                        );
                                @endphp

                                @if($isHuahrang)

                                    <a href="{{ route('hdc_43files.charat') }}"
                                       class="btn-open">

                                        <i class="bi bi-folder2-open"></i>
                                        เข้าดูข้อมูล 43 แฟ้ม

                                    </a>

                                @else

                                    <button type="button"
                                            class="btn-open"
                                            data-bs-toggle="modal"
                                            data-bs-target="#developingSystemModal">

                                        <i class="bi bi-folder2-open"></i>
                                        เข้าดูข้อมูล 43 แฟ้ม

                                    </button>

                                @endif

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="empty-box">

                            <i class="bi bi-building-x fs-2 d-block mb-2"></i>

                            <div>
                                ไม่พบข้อมูลหน่วยบริการ
                            </div>

                            <div class="small mt-2">
                                ลองค้นหาด้วยชื่อ รหัสหน่วยบริการ
                                อำเภอ หรือตำบลอีกครั้ง
                            </div>

                        </div>

                    </div>

                @endforelse

            </div>

            {{-- =========================================
                 แบ่งหน้า
            ========================================= --}}

            @if($hospitals->hasPages())

                <div class="pagination-wrap">

                    <div class="d-flex flex-column flex-md-row
                                justify-content-between align-items-center gap-3">

                        <div class="pagination-info">
                            แสดง {{ $hospitals->firstItem() }}
                            ถึง {{ $hospitals->lastItem() }}
                            จาก {{ $hospitals->total() }} หน่วยบริการ
                        </div>

                        <div>
                            {{ $hospitals->onEachSide(1)->links('pagination::bootstrap-5') }}
                        </div>

                    </div>

                </div>

            @endif

        </div>

    </div>

</div>

{{-- =========================================================
     MODAL : ระบบอยู่ระหว่างการพัฒนา
     ใช้สำหรับหน่วยบริการอื่นที่ยังไม่เปิดให้เข้าดูข้อมูล
========================================================= --}}

<div class="modal fade"
     id="developingSystemModal"
     tabindex="-1"
     aria-labelledby="developingSystemModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow-lg"
             style="border-radius:20px; overflow:hidden;">

            <div class="modal-body text-center"
                 style="padding:42px 35px 35px;">

                <div class="modern-loader">

                    <div class="loader-ring"></div>

                    <div class="loader-center">
                        <i class="bi bi-gear-fill"></i>
                    </div>

                </div>

                <div style="
                    display:inline-flex;
                    align-items:center;
                    gap:6px;
                    background:#ECFDF5;
                    border:1px solid #BBF7D0;
                    color:#166534;
                    border-radius:999px;
                    padding:6px 12px;
                    font-size:11px;
                    font-weight:600;
                    margin-bottom:15px;
                ">

                    <i class="bi bi-hourglass-split"></i>
                    อยู่ระหว่างดำเนินการ

                </div>

                <h5 id="developingSystemModalLabel"
                    class="fw-bold mb-3"
                    style="color:#07384D; font-size:22px;">

                    ระบบอยู่ระหว่างการพัฒนา

                </h5>

                <p style="
                    color:#6B7280;
                    font-size:14px;
                    line-height:1.9;
                    margin-bottom:10px;
                ">

                    ข้อมูลสุขภาพมาตรฐาน 43 แฟ้ม
                    <br>
                    ของหน่วยบริการนี้ยังอยู่ระหว่างการพัฒนา
                    <br>
                    และเชื่อมโยงข้อมูลเข้าสู่ระบบ

                </p>

                <div style="
                    background:#F8FAFC;
                    border:1px solid #E2E8F0;
                    border-radius:12px;
                    padding:13px 15px;
                    margin:22px 0 25px;
                    color:#6B7280;
                    font-size:12px;
                    line-height:1.7;
                ">

                    <i class="bi bi-info-circle-fill me-1"
                       style="color:#0B4F6C;"></i>

                    กรุณาเข้าใช้งานอีกครั้งภายหลัง

                </div>

                <button type="button"
                        class="btn"
                        data-bs-dismiss="modal"
                        style="
                            min-width:160px;
                            background:linear-gradient(135deg,#0B4F6C,#0A6573);
                            border:0;
                            color:#FFFFFF;
                            border-radius:10px;
                            padding:11px 24px;
                            font-size:13px;
                            font-weight:600;
                            box-shadow:0 6px 16px rgba(11,79,108,.16);
                        ">

                    <i class="bi bi-check-lg me-1"></i>
                    รับทราบ

                </button>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>