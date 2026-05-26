<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Admin Dashboard | Phatthalung People Map</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
:root{
    --green:#0B7F6F;
    --blue:#0B5B6B;
    --line:#dcebe7;
    --text:#0f172a;
    --muted:#64748b;
}

body{
    font-family:'Prompt',sans-serif;
    background:
        radial-gradient(circle at top left,rgba(11,127,111,.15),transparent 30%),
        linear-gradient(135deg,#eef8f6,#f8fafc 55%,#edf7fb);
    color:var(--text);
    min-height:100vh;
    font-size:14px;
}

.page-wrap{
    padding:28px;
}

.hero-card{
    background:linear-gradient(135deg,#075f55,#0B7F6F,#0B5B6B);
    color:#fff;
    border-radius:28px;
    padding:30px;
    box-shadow:0 22px 55px rgba(11,91,107,.25);
    position:relative;
    overflow:hidden;
    margin-bottom:22px;
}

.hero-card:after{
    content:"";
    position:absolute;
    right:-70px;
    top:-80px;
    width:240px;
    height:240px;
    border-radius:50%;
    background:rgba(255,255,255,.13);
}

.hero-title{
    font-size:26px;
    font-weight:800;
    margin:0;
}

.hero-sub{
    margin-top:6px;
    opacity:.9;
    font-size:13px;
}

.hero-action{
    height:42px;
    border-radius:14px;
    font-weight:700;
    position:relative;
    z-index:1;
}

.stat-card{
    background:#fff;
    border:1px solid #e5f0ed;
    border-radius:24px;
    padding:22px 24px;
    box-shadow:0 10px 28px rgba(15,23,42,.07);
    height:100%;
    transition:.18s ease;
}

.stat-card:hover{
    transform:translateY(-3px);
    box-shadow:0 16px 36px rgba(15,23,42,.10);
}

.stat-label{
    font-size:13px;
    font-weight:700;
    color:var(--muted);
}

.stat-value{
    font-size:40px;
    font-weight:800;
    line-height:1;
    margin-top:8px;
}

.stat-icon{
    width:62px;
    height:62px;
    border-radius:20px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
    font-size:27px;
}

.bg-green{background:linear-gradient(135deg,#0B7F6F,#0B5B6B);}
.bg-orange{background:linear-gradient(135deg,#f59e0b,#b45309);}
.bg-blue{background:linear-gradient(135deg,#2563eb,#1e40af);}
.bg-red{background:linear-gradient(135deg,#dc2626,#991b1b);}

.table-card{
    background:#fff;
    border:1px solid var(--line);
    border-radius:24px;
    box-shadow:0 12px 32px rgba(15,23,42,.07);
    overflow:hidden;
}

.card-head{
    padding:18px 22px;
    border-bottom:1px solid #e5eceb;
    background:linear-gradient(180deg,#fff,#f8fafc);
    color:var(--blue);
    font-weight:800;
}

.table{
    margin-bottom:0;
    font-size:13px;
}

.table th{
    background:#f8fafc;
    color:#475569;
    font-size:12px;
    font-weight:800;
    padding:14px 12px;
    white-space:nowrap;
}

.table td{
    padding:14px 12px;
    vertical-align:middle;
}

.table tbody tr{
    transition:.16s ease;
}

.table tbody tr:hover{
    background:#f8fffd;
}

.user-dot{
    width:38px;
    height:38px;
    border-radius:14px;
    background:linear-gradient(135deg,var(--green),var(--blue));
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:800;
    flex:0 0 auto;
}

.role-pill{
    background:#0f172a;
    color:#fff;
    border-radius:999px;
    padding:7px 12px;
    font-size:11px;
    font-weight:800;
}

.badge-action{
    background:#eef8f6;
    color:#0B5B6B;
    border:1px solid #d8ebe7;
    border-radius:999px;
    padding:7px 12px;
    font-weight:800;
    font-size:12px;
}

.empty-box{
    text-align:center;
    padding:55px 10px;
    color:#94a3b8;
}

.empty-box i{
    font-size:42px;
    display:block;
    margin-bottom:8px;
}

@media(max-width:768px){
    .page-wrap{padding:14px;}
    .hero-card{padding:22px;border-radius:22px;}
    .hero-title{font-size:22px;}
    .stat-value{font-size:34px;}
}
</style>
</head>

<body>

@include('layouts.topbar')

<div class="page-wrap">

    <div class="hero-card d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="position-relative" style="z-index:1;">
            <h1 class="hero-title">
                <i class="bi bi-speedometer2 me-2"></i>
                Admin Dashboard
            </h1>
            <div class="hero-sub">
                ภาพรวมผู้ใช้งาน ระบบสิทธิ์ และกิจกรรมล่าสุดของระบบ
            </div>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.users.index') }}" class="btn btn-light hero-action px-4">
                <i class="bi bi-people-fill me-1"></i>
                จัดการผู้ใช้
            </a>

            <a href="{{ route('system.logs.index') }}" class="btn btn-outline-light hero-action px-4">
                <i class="bi bi-clock-history me-1"></i>
                System Logs
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">ผู้ใช้งานทั้งหมด</div>
                        <div class="stat-value">{{ number_format($totalUsers) }}</div>
                    </div>
                    <div class="stat-icon bg-green">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">รออนุมัติ</div>
                        <div class="stat-value">{{ number_format($pendingUsers) }}</div>
                    </div>
                    <div class="stat-icon bg-orange">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">ผู้ดูแลระบบ</div>
                        <div class="stat-value">{{ number_format($adminUsers) }}</div>
                    </div>
                    <div class="stat-icon bg-blue">
                        <i class="bi bi-shield-check"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">กิจกรรมวันนี้</div>
                        <div class="stat-value">{{ number_format($todayLogs) }}</div>
                    </div>
                    <div class="stat-icon bg-red">
                        <i class="bi bi-activity"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="table-card">
        <div class="card-head d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-clock-history me-2"></i>
                กิจกรรมล่าสุด
            </div>

            <a href="{{ route('system.logs.index') }}" class="btn btn-sm btn-success rounded-pill px-3 fw-bold">
                ดูทั้งหมด
            </a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th width="70">#</th>
                        <th>ผู้ใช้</th>
                        <th>สิทธิ์</th>
                        <th>หน่วยงาน</th>
                        <th>กิจกรรม</th>
                        <th>รายละเอียด</th>
                        <th>เวลา</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($latestLogs as $log)
                    <tr>
                        <td class="text-center fw-bold">{{ $log->id }}</td>

                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="user-dot">
                                    {{ mb_substr($log->username ?? '-', 0, 1) }}
                                </div>
                                <div>
                                    <strong>{{ $log->username ?? '-' }}</strong>
                                    <div class="text-muted small">
                                        {{ $log->ip_address ?? '-' }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td>
                            <span class="role-pill">
                                {{ $log->role ?? '-' }}
                            </span>
                        </td>

                        <td>{{ $log->agency ?? '-' }}</td>

                        <td>
                            <span class="badge-action">
                                {{ $log->action }}
                            </span>
                        </td>

                        <td>{{ $log->detail ?? '-' }}</td>

                        <td class="text-nowrap">
                            {{ $log->created_at ? $log->created_at->format('d/m/Y H:i') : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-box">
                                <i class="bi bi-inbox"></i>
                                ยังไม่มีประวัติการใช้งาน
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>