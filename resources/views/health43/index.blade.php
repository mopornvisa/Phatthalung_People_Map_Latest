<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>43 แฟ้ม รพ.สต. | Phatthalung People Map</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700;800&display=swap');

        :root{
            --primary:#0F766E;
            --primary-dark:#115E59;
            --accent:#0EA5A4;
            --bg:#F8FAFC;
            --text:#0F172A;
            --muted:#64748B;
            --border:#E2E8F0;
        }

        body{
            font-family:'Prompt',sans-serif;
            background:
                radial-gradient(circle at top right, rgba(15,118,110,.08), transparent 32%),
                radial-gradient(circle at bottom left, rgba(14,165,164,.08), transparent 28%),
                var(--bg);
            color:var(--text);
        }

        .health43-wrap{
            padding:30px;
            min-height:100vh;
        }

        .hero-box{
            position:relative;
            overflow:hidden;
            background:linear-gradient(135deg,#0F766E 0%,#115E59 100%);
            color:#fff;
            border-radius:32px;
            padding:38px;
            box-shadow:0 20px 40px rgba(15,118,110,.25);
            margin-bottom:24px;
        }

        .hero-box::before{
            content:'';
            position:absolute;
            right:-60px;
            top:-70px;
            width:260px;
            height:260px;
            background:rgba(255,255,255,.08);
            border-radius:50%;
        }

        .hero-box::after{
            content:'';
            position:absolute;
            right:90px;
            bottom:-80px;
            width:190px;
            height:190px;
            background:rgba(255,255,255,.06);
            border-radius:50%;
        }

        .hero-title{
            position:relative;
            z-index:2;
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:24px;
        }

        .hero-title h1{
            font-size:36px;
            font-weight:800;
            margin:0;
        }

        .hero-title p{
            color:rgba(255,255,255,.9);
            margin:10px 0 0;
            line-height:1.8;
        }

        .hero-icon{
            width:96px;
            height:96px;
            border-radius:28px;
            background:rgba(255,255,255,.16);
            border:1px solid rgba(255,255,255,.25);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:46px;
        }

        .kpi-grid{
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:16px;
            margin-bottom:24px;
        }

        .kpi-card{
            position:relative;
            overflow:hidden;
            background:#fff;
            border-radius:24px;
            padding:22px;
            box-shadow:0 4px 12px rgba(15,23,42,.04),0 12px 28px rgba(15,23,42,.06);
            transition:.25s;
        }

        .kpi-card:hover{
            transform:translateY(-5px);
        }

        .kpi-card::after{
            content:'';
            position:absolute;
            width:82px;
            height:82px;
            right:-24px;
            top:-24px;
            border-radius:50%;
            background:#ECFDF5;
        }

        .kpi-card span{
            color:var(--muted);
            font-size:13px;
            font-weight:700;
            position:relative;
            z-index:2;
        }

        .kpi-card h3{
            color:var(--primary);
            font-size:34px;
            font-weight:800;
            margin:6px 0 0;
            position:relative;
            z-index:2;
        }

        .main-grid{
            display:grid;
            grid-template-columns:310px 1fr;
            gap:20px;
        }

        .side-card,
        .data-card{
            background:#fff;
            border:1px solid var(--border);
            border-radius:28px;
            padding:24px;
            box-shadow:0 12px 30px rgba(15,23,42,.06);
        }

        .side-card h5,
        .data-card h5{
            font-weight:800;
            margin-bottom:16px;
        }

        .category-item{
            padding:16px;
            border-radius:18px;
            background:#ECFDF5;
            border-left:5px solid var(--primary);
            margin-bottom:12px;
            transition:.25s;
        }

        .category-item:hover{
            transform:translateX(5px);
        }

        .category-item strong{
            color:var(--primary-dark);
        }

        .category-item small{
            color:var(--muted);
            line-height:1.6;
        }

        .category-item h3{
            font-size:30px;
            font-weight:800;
        }

        .search-box .input-group-text,
        .search-box .form-control{
            border-color:var(--border);
        }

        .search-box .input-group-text{
            border-radius:999px 0 0 999px;
        }

        .search-box .form-control{
            border-radius:0 999px 999px 0;
            padding:10px 16px;
        }

        .table thead th{
            background:#F1F5F9;
            color:#334155;
            font-weight:700;
            border:none;
            padding:15px;
        }

        .table tbody td{
            padding:15px;
            vertical-align:middle;
            border-color:#EEF2F7;
        }

        .table tbody tr{
            transition:.2s;
        }

        .table tbody tr:hover{
            background:#F0FDFA;
        }

        .file-code{
            color:var(--primary);
            font-weight:900;
        }

        .badge-soft{
            background:#ECFDF5;
            color:#047857;
            padding:7px 12px;
            border-radius:999px;
            font-size:12px;
            font-weight:700;
            white-space:nowrap;
        }

        .btn-detail{
            display:inline-flex;
            align-items:center;
            gap:6px;
            background:linear-gradient(135deg,var(--primary),var(--accent));
            color:#fff;
            border-radius:999px;
            padding:9px 16px;
            font-size:13px;
            font-weight:700;
            text-decoration:none;
            box-shadow:0 6px 16px rgba(15,118,110,.25);
        }

        .btn-detail:hover{
            background:linear-gradient(135deg,var(--primary-dark),var(--primary));
            color:#fff;
        }

        @media(max-width:992px){
            .main-grid{
                grid-template-columns:1fr;
            }

            .kpi-grid{
                grid-template-columns:repeat(2,1fr);
            }
        }

        @media(max-width:576px){
            .health43-wrap{
                padding:16px;
            }

            .hero-title{
                flex-direction:column;
                align-items:flex-start;
            }

            .hero-title h1{
                font-size:29px;
            }

            .kpi-grid{
                grid-template-columns:1fr;
            }
        }
    </style>
</head>

<body>

@include('layouts.topbar')

<div class="health43-wrap">

    <div class="hero-box">
        <div class="hero-title">
            <div>
                <h1>
                    <i class="bi bi-folder2-open me-2"></i>
                    43 แฟ้ม รพ.สต.
                </h1>
                <p>
                    โครงสร้างมาตรฐานข้อมูลด้านสุขภาพ สำหรับต่อยอดการเชื่อมโยงข้อมูลสุขภาพในระบบ Phatthalung People Map
                </p>
            </div>

            <div class="hero-icon">
                <i class="bi bi-database-fill-check"></i>
            </div>
        </div>
    </div>

    <div class="kpi-grid">
        <div class="kpi-card">
            <span><i class="bi bi-folder2-open me-1"></i> แฟ้มทั้งหมด</span>
            <h3>{{ $files->count() }}</h3>
        </div>

        <div class="kpi-card">
            <span><i class="bi bi-archive-fill me-1"></i> แฟ้มสะสม</span>
            <h3>{{ $accumulateCount }}</h3>
        </div>

        <div class="kpi-card">
            <span><i class="bi bi-hospital-fill me-1"></i> แฟ้มบริการ</span>
            <h3>{{ $serviceCount }}</h3>
        </div>

        <div class="kpi-card">
            <span><i class="bi bi-clipboard-data-fill me-1"></i> แฟ้มบริการกึ่งสำรวจ</span>
            <h3>{{ $surveyCount }}</h3>
        </div>
    </div>

    <div class="main-grid">

        <div class="side-card">
            <h5>
                <i class="bi bi-pie-chart-fill me-2 text-success"></i>
                สรุปหมวดแฟ้ม
            </h5>

            <div class="category-item">
                <strong>🗂️ แฟ้มสะสม</strong>
                <h3 class="mt-2 mb-0 text-success">{{ $accumulateCount }}</h3>
                <small>ข้อมูลพื้นฐานและข้อมูลสะสม</small>
            </div>

            <div class="category-item">
                <strong>🏥 แฟ้มบริการ</strong>
                <h3 class="mt-2 mb-0 text-primary">{{ $serviceCount }}</h3>
                <small>ข้อมูลการรับบริการสุขภาพ</small>
            </div>

            <div class="category-item">
                <strong>📊 แฟ้มกึ่งสำรวจ</strong>
                <h3 class="mt-2 mb-0 text-warning">{{ $surveyCount }}</h3>
                <small>ข้อมูลสำรวจและติดตาม</small>
            </div>
        </div>

        <div class="data-card">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <h5 class="mb-0">
                        <i class="bi bi-table me-2 text-success"></i>
                        รายการแฟ้มข้อมูลทั้งหมด
                    </h5>
                    <div class="text-muted small mt-1">
                        แสดงข้อมูลจากฐานข้อมูล health_43_files
                    </div>
                </div>

                <span class="badge-soft">
                    {{ $files->count() }} แฟ้ม
                </span>
            </div>

            <div class="row mb-3">
                <div class="col-md-5">
                    <div class="input-group search-box">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search"></i>
                        </span>

                        <input
                            type="text"
                            id="searchFile"
                            class="form-control"
                            placeholder="ค้นหาแฟ้ม เช่น PERSON, SERVICE">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>ลำดับ</th>
                            <th>ชื่อแฟ้ม</th>
                            <th>คำอธิบาย</th>
                            <th>ประเภทแฟ้ม</th>
                            <th class="text-center">จัดการ</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($files as $index => $file)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong class="file-code">
                                    <i class="bi bi-folder2-open me-1"></i>
                                    {{ $file->file_code }}
                                </strong>

                                <div class="text-muted small">
                                    {{ $file->file_name_th }}
                                </div>
                            </td>

                            <td>{{ $file->description }}</td>

                            <td>
                                @if($file->file_type == 'แฟ้มสะสม')
                                    <span class="badge bg-success">
                                        {{ $file->file_type }}
                                    </span>
                                @elseif($file->file_type == 'แฟ้มบริการ')
                                    <span class="badge bg-primary">
                                        {{ $file->file_type }}
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark">
                                        {{ $file->file_type }}
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <a href="#" class="btn-detail">
                                    <i class="bi bi-eye-fill"></i>
                                    ดูข้อมูล
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                ยังไม่มีข้อมูล 43 แฟ้มในฐานข้อมูล
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.getElementById('searchFile').addEventListener('keyup', function(){
    let value = this.value.toLowerCase();

    document.querySelectorAll('tbody tr').forEach(function(row){
        row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
    });
});
</script>

</body>
</html>