<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>ลืมรหัสผ่าน | Phatthalung People Map</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body{
            font-family:'Prompt',sans-serif;
            min-height:100vh;
            background:
                linear-gradient(rgba(5,43,40,.62),rgba(5,43,40,.62)),
                url("{{ asset('images/phatthalung1.jpg') }}");
            background-size:cover;
            background-position:center;
        }

        .forgot-card{
            width:100%;
            max-width:390px;
            background:rgba(255,255,255,.96);
            border:1px solid rgba(255,255,255,.75);
            border-radius:28px;
            padding:28px 24px;
            box-shadow:0 22px 55px rgba(15,23,42,.24);
            backdrop-filter:blur(14px);
        }

        .logo-box{
            width:82px;
            height:82px;
            margin:auto;
            border-radius:24px;
            background:linear-gradient(135deg,#e9faf6,#ffffff);
            display:flex;
            align-items:center;
            justify-content:center;
            box-shadow:0 10px 24px rgba(11,127,111,.16);
            margin-bottom:14px;
        }

        .logo-box img{
            width:62px;
            height:62px;
            object-fit:contain;
        }

        .title{
            color:#0B5B6B;
            font-weight:800;
            font-size:23px;
            margin-bottom:4px;
        }

        .sub-title{
            color:#64748b;
            font-size:12px;
            margin-bottom:22px;
        }

        .form-label{
            font-size:12px;
            font-weight:700;
            color:#475569;
            margin-bottom:6px;
        }

        .form-control{
            height:46px;
            border-radius:14px;
            border:1px solid #d8e8ef;
            font-size:13px;
            background:#fff;
        }

        .form-control:focus{
            border-color:#0B7F6F;
            box-shadow:0 0 0 .18rem rgba(11,127,111,.13);
        }

        .btn-reset{
            height:46px;
            border-radius:14px;
            border:none;
            background:linear-gradient(135deg,#0B7F6F,#0B5B6B);
            color:#fff;
            font-weight:700;
            font-size:14px;
            box-shadow:0 10px 24px rgba(11,127,111,.20);
        }

        .btn-reset:hover{
            color:#fff;
            transform:translateY(-1px);
        }

        .back-link{
            color:#64748b;
            text-decoration:none;
            font-size:12px;
        }

        .back-link:hover{
            color:#0B7F6F;
        }

        .alert{
            border-radius:14px;
            font-size:12px;
        }

        @media(max-width:576px){
            .forgot-card{
                padding:22px 18px;
                border-radius:24px;
            }
        }
    </style>
</head>

<body class="d-flex align-items-center justify-content-center p-3">

<div class="forgot-card">

    <div class="text-center">

        <div class="logo-box">
            <img src="{{ asset('images/phatthalung-logo.png') }}" alt="logo">
        </div>

        <div class="title">
            ลืมรหัสผ่าน
        </div>

        <div class="sub-title">
            กรอกอีเมลที่ใช้ลงทะเบียน เพื่อดำเนินการตั้งรหัสผ่านใหม่
        </div>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger d-flex align-items-center">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <div>
            {{ session('error') }}
        </div>
    </div>
@endif
    @if($errors->any())
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle me-1"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4">

            <label class="form-label">
                <i class="bi bi-envelope-fill me-1"></i>
                อีเมล
            </label>

            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="form-control"
                placeholder="กรอกอีเมลที่ใช้ลงทะเบียน"
                required
                autofocus
            >

        </div>

        <button type="submit" class="btn btn-reset w-100">
            <i class="bi bi-key-fill me-2"></i>
            ขอรีเซ็ตรหัสผ่าน
        </button>

    </form>

    <div class="text-center mt-4">

        <a href="{{ url('/login') }}" class="back-link">
            <i class="bi bi-arrow-left me-1"></i>
            กลับเข้าสู่ระบบ
        </a>

    </div>

</div>

</body>
</html>