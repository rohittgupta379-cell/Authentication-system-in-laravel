{{-- <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .otp-card {
            width: 100%;
            max-width: 420px;
            padding: 30px;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .btn-verify {
            background: linear-gradient(90deg, #667eea, #764ba2);
            color: #fff;
            border: none;
        }

        .btn-verify:hover {
            opacity: 0.9;
        }
    </style>
</head>

<body>

    <div class="otp-card">
        <h4 class="text-center mb-3">Verify Your Email</h4>
        <p class="text-muted text-center">Enter the OTP sent to your email</p>
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('otp.verify') }}">
            @csrf

            <input type="hidden" name="email" value="{{ session('email') }}">

            <div class="mb-3">
                <label class="form-label">OTP Code</label>
                <input type="text" name="otp" class="form-control" placeholder="Enter 6-digit OTP" required
                    maxlength="6">
            </div>

            <button type="submit" class="btn btn-verify w-100">
                Verify OTP
            </button>
        </form>

        <div class="text-center mt-3">
            <small class="text-muted">
                Didn’t receive OTP? <a href="">Resend</a>
            </small>
        </div>
    </div>

</body>

</html> --}}





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            background: #f6f7fb;
        }

        .main-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* LEFT PANEL */

        .left-side {
            width: 50%;
            background: linear-gradient(135deg,#5d4dff,#7d39ff,#00b4ff);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }

        .left-side::before{
            content:'';
            position:absolute;
            width:220px;
            height:220px;
            border-radius:50%;
            background:rgba(255,255,255,.08);
            top:-50px;
            left:-70px;
        }

        .left-side::after{
            content:'';
            position:absolute;
            width:180px;
            height:180px;
            border-radius:50%;
            background:rgba(255,255,255,.08);
            right:-40px;
            bottom:-30px;
        }

        .info-card{
            width:100%;
            max-width:500px;
            padding:45px;
            border-radius:25px;
            background:rgba(255,255,255,.10);
            backdrop-filter:blur(12px);
            border:1px solid rgba(255,255,255,.15);
        }

        .logo{
            font-size:30px;
            font-weight:bold;
            margin-bottom:40px;
        }

        .logo span{
            display:inline-block;
            width:45px;
            height:45px;
            border-radius:12px;
            background:rgba(255,255,255,.18);
            text-align:center;
            line-height:45px;
            margin-right:10px;
        }

        .shield-box{
            margin:40px 0;
            border:1px dashed rgba(255,255,255,.25);
            border-radius:20px;
            padding:50px;
            text-align:center;
        }

        .shield-box i{
            font-size:70px;
        }

        .feature{
            margin:15px 0;
        }

        .feature i{
            color:#6CFF98;
        }

        /* RIGHT */

        .right-side{
            width:50%;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:40px;
        }

        .otp-card{
            width:100%;
            max-width:470px;
            background:#fff;
            border-radius:25px;
            padding:45px;
            box-shadow:0 20px 50px rgba(0,0,0,.08);
        }

        h2{
            font-weight:700;
        }

        .form-control{
            height:58px;
            border-radius:15px;
            padding-left:18px;
        }

        .btn-purple{
            height:55px;
            border:none;
            color:white;
            border-radius:14px;
            background:linear-gradient(90deg,#4f46ff,#8a2eff);
            font-weight:600;
        }

        .btn-purple:hover{
            color:#fff;
            opacity:.95;
        }

        .otp-input{
            font-size:22px;
            text-align:center;
            letter-spacing:8px;
            font-weight:bold;
        }

        @media(max-width:991px){

            .left-side{
                display:none;
            }

            .right-side{
                width:100%;
            }

        }

    </style>

</head>

<body>

<div class="main-wrapper">

    <div class="left-side">

        <div class="info-card">

            <div class="logo">
                <span>N</span> NovaStack
            </div>

            <h1 class="fw-bold mb-3">
                Verify Your Email
            </h1>

            <p class="fs-5">
                Enter the secure verification code sent to your email to activate your account.
            </p>

            <div class="shield-box">
                <i class="bi bi-envelope-check"></i>
            </div>

            <div class="feature">
                <i class="bi bi-check-circle-fill"></i>
                Email Verification
            </div>

            <div class="feature">
                <i class="bi bi-check-circle-fill"></i>
                Secure OTP Authentication
            </div>

            <div class="feature">
                <i class="bi bi-check-circle-fill"></i>
                Fast Account Activation
            </div>

        </div>

    </div>

    <div class="right-side">

        <div class="otp-card">

            <h2>Verify OTP</h2>

            <p class="text-muted mb-4">
                Enter the 6-digit code sent to your email.
            </p>

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="verify-otp" method="POST" action="{{ route('verifyRegisterOtp') }}">
                @csrf

                <input type="hidden" name="email" value="{{ session('email') }}">

                <div class="mb-4">

                    <input
                        type="text"
                        name="otp"
                        maxlength="6"
                        class="form-control otp-input"
                        placeholder="000000"
                        required>

                </div>

                <button class="btn btn-purple w-100">
                    <i class="bi bi-shield-check"></i>
                    Verify OTP
                </button>

            </form>

            <div class="text-center mt-4">

                Didn't receive the code?

                <a href="" class="text-decoration-none fw-semibold">
                    Resend OTP
                </a>

            </div>

        </div>

    </div>

</div>
 <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/notiflix@3/dist/notiflix-aio-3.2.7.min.js"></script>
<script>
      // loading
      Notiflix.Notify.success('Send Otp successfully');
        $(document).ready(function() {

            $('#verify-otp').on('submit', function() {

                
                Notiflix.Loading.standard('Please wait...');

                $(this).find('button[type="submit"]')
                    .prop('disabled', true)
                    .html('Please Wait...');

            });

        });
</script>
</body>

</html>