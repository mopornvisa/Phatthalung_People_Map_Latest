<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>ตั้งรหัสผ่านใหม่ | Phatthalung People Map</title>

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

.reset-card{
    width:100%;
    max-width:390px;
    background:rgba(255,255,255,.95);
    border:1px solid rgba(255,255,255,.75);
    border-radius:28px;
    padding:26px 24px;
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
    margin-bottom:2px;
}

.sub-title{
    color:#64748b;
    font-size:12px;
    margin-bottom:20px;
}

.form-label{
    font-size:12px;
    font-weight:700;
    color:#475569;
    margin-bottom:5px;
}

.form-control{
    height:45px;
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

.eye-btn{
    position:absolute;
    right:15px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    color:#64748b;
    font-size:16px;
}

.eye-btn:hover{
    color:#0B7F6F;
}

.email-box{
    background:#f8fafc;
    border:1px solid #e2e8f0;
    border-radius:14px;
    padding:10px 12px;
    font-size:12px;
    color:#64748b;
    margin-bottom:18px;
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
    .reset-card{
        padding:22px 18px;
        border-radius:24px;
    }
}
</style>

</head>

<body class="d-flex align-items-center justify-content-center p-3">

<div class="reset-card">

    <div class="text-center">

        <div class="logo-box">
            <img src="{{ asset('images/phatthalung-logo.png') }}" alt="logo">
        </div>

        <div class="title">
            ตั้งรหัสผ่านใหม่
        </div>

        <div class="sub-title">
            Phatthalung People Map • ระบบฐานข้อมูลพัทลุงโมเดล
        </div>

    </div>

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle me-1"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle me-1"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <div class="email-box">
        <i class="bi bi-envelope-fill me-1"></i>
        {{ $email }}
    </div>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">

        <div class="mb-3">

            <label class="form-label">
                <i class="bi bi-lock-fill me-1"></i>
                รหัสผ่านใหม่
            </label>

            <div class="position-relative">

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control pe-5"
                    placeholder="กรอกรหัสผ่านใหม่"
                    minlength="6"
                    required
                >

                <span onclick="togglePassword('password','eye1')" class="eye-btn">
                    <i class="bi bi-eye" id="eye1"></i>
                </span>

            </div>

        </div>

        <div class="mb-4">

            <label class="form-label">
                <i class="bi bi-shield-lock-fill me-1"></i>
                ยืนยันรหัสผ่านใหม่
            </label>

            <div class="position-relative">

                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    class="form-control pe-5"
                    placeholder="กรอกรหัสผ่านใหม่อีกครั้ง"
                    minlength="6"
                    required
                >

                <span onclick="togglePassword('password_confirmation','eye2')" class="eye-btn">
                    <i class="bi bi-eye" id="eye2"></i>
                </span>

            </div>

        </div>

        <button type="submit" class="btn btn-reset w-100">
            <i class="bi bi-check-circle me-2"></i>
            บันทึกรหัสผ่านใหม่
        </button>

    </form>

    <div class="text-center mt-4">
        <a href="{{ url('/login') }}" class="back-link">
            <i class="bi bi-arrow-left me-1"></i>
            กลับเข้าสู่ระบบ
        </a>
    </div>

</div>

<script>
function togglePassword(inputId, iconId){

    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);

    if(input.type === 'password'){
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    }else{
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}
</script>

</body>
</html>