<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | NovaStack</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notiflix@3.2.8/src/notiflix.min.css">

    <style>
        body {
            margin: 0;
            background: #f6f7fb;
            font-family: Poppins, sans-serif;
        }

        .left-panel {
            min-height: 100vh;
            background: linear-gradient(135deg, #5b3df5, #7d36ff, #17b4ff);
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            width: 280px;
            height: 280px;
            background: rgba(255, 255, 255, .08);
            border-radius: 50%;
            top: -90px;
            left: -90px;
        }

        .left-panel::after {
            content: '';
            position: absolute;
            width: 220px;
            height: 220px;
            background: rgba(255, 255, 255, .08);
            border-radius: 50%;
            bottom: -70px;
            right: -70px;
        }

        .brand-card {
            width: 78%;
            border: 1px solid rgba(255, 255, 255, .15);
            background: rgba(255, 255, 255, .08);
            backdrop-filter: blur(12px);
            border-radius: 25px;
            color: #fff;
            padding: 40px;
        }

        .logo {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: rgba(255, 255, 255, .18);
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
        }

        .form-card {
            width: 470px;
            background: #fff;
            border-radius: 25px;
            padding: 45px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, .08);
        }

        .form-control {
            height: 58px;
            border-radius: 15px;
        }

        .btn-purple {
            height: 55px;
            border-radius: 15px;
            background: linear-gradient(to right, #5344f5, #7b2fff);
            border: none;
            color: #fff;
            font-size: 18px;
            font-weight: 600;
        }

        .btn-purple:hover {
            color: #fff;
        }

        .hidden {
            display: none !important;
        }
    </style>

</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center left-panel">

                <div class="brand-card">

                    <div class="d-flex align-items-center mb-5">
                        <div class="logo">N</div>
                        <h2 class="ms-3 fw-bold">NovaStack</h2>
                    </div>

                    <h1 class="fw-bold mb-3">Forgot Password?</h1>

                    <p class="fs-5 opacity-75">
                        No worries! Enter your registered email address and we'll send you a password reset link.
                    </p>

                    <div class="text-center my-5">
                        <i class="bi bi-envelope-lock display-1"></i>
                    </div>

                    <ul class="list-unstyled fs-5">
                        <li class="mb-3"><i class="bi bi-check-circle-fill me-2"></i>Secure password recovery</li>
                        <li class="mb-3"><i class="bi bi-check-circle-fill me-2"></i>Instant email verification</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Fast & Safe reset process</li>
                    </ul>

                </div>

            </div>

            <div class="col-lg-6 d-flex align-items-center justify-content-center">

                <div class="form-card">

                    <h1 class="fw-bold" id="form-title">Forgot Password</h1>

                    <p class="text-muted mb-4">
                        Enter your email address below. We'll send you a reset password link.
                    </p>

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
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


                    {{-- send otp  page --}}
                    <form id="sendotp">
                        @csrf
                        <div class="mb-4">
                            <input type="email" id="global-email" name="email" class="form-control"
                                placeholder="Enter Email Address" required>
                        </div>
                        <button type="submit" class="btn btn-purple w-100">
                            <i class="bi bi-send"></i>
                            Send Reset Link
                        </button>
                    </form>


                    {{-- enter otp page  --}}
                    <form id="verifyotp" class="hidden">
                        @csrf
                        <div class="mb-4">
                            <input type="hidden" name="email" id="otp-email">
                            <input type="number" name="otp" class="form-control" placeholder="Enter OTP" required>
                        </div>
                        <button type="submit" class="btn btn-purple w-100">
                            <i class="bi bi-send"></i>
                            Verify Otp
                        </button>
                    </form>

                    {{-- password reset page  --}}
                    <form id="resetpassword" action="/password-reset" method="post" class="hidden">
                        @csrf

                        <input type="hidden" name="email" id="reset-email">

                        <div class="mb-3">
                            <input type="password" name="password" class="form-control" placeholder="New Password"
                                required>
                        </div>

                        <div class="mb-3">
                            <input type="password" name="password_confirmation" class="form-control"
                                placeholder="Confirm Password" required>
                        </div>

                        <button type="submit" class="btn btn-purple w-100">
                            Reset Password
                        </button>
                    </form>

                    <div class="text-center mt-4">

                        <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">

                            <i class="bi bi-arrow-left"></i>

                            Back to Login

                        </a>

                    </div>

                </div>

            </div>

        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/notiflix@3.2.8/dist/notiflix-aio-3.2.8.min.js"></script>

    <script>
        // send otp
        $(document).ready(function() {
            $('#sendotp').submit(function(e) {
                e.preventDefault();
                Notiflix.Loading.standard('Send email...');
                $.ajax({
                    url: "{{ route('forget.password.post') }}",
                    type: "POST",
                    data: $(this).serialize(),
                    success: function(response) {
                        $('#verifyotp').removeClass('hidden');
                        $('#sendotp').addClass('hidden');
                        $('#form-title').text('Enter OTP');
                        var email = $('#global-email').val();
                        $('#otp-email').val(email);
                        Notiflix.Loading.remove();
                        Notiflix.Notify.success('Send Otp successfully');
                    },
                    error: function(xhr) {
                        Notiflix.Loading.remove();
                        if (xhr.responseJSON.message) {
                            Notiflix.Notify.failure(xhr.responseJSON.message);
                            console.log(xhr.responseJSON.message);
                        }
                    }
                });

            });



            // verify otp
            $('#verifyotp').submit(function(e) {
                e.preventDefault();
                Notiflix.Loading.standard('Verify OTP...');
                $.ajax({
                    url: "/verify-otp",
                    type: "POST",
                    data: $(this).serialize(),
                    success: function(response) {
                        $('#sendotp').addClass('hidden');
                        $('#verifyotp').addClass('hidden');
                        $('#resetpassword').removeClass('hidden');
                        var email = $('#global-email').val();
                        $('#reset-email').val(email);
                        $('#form-title').text('Set New Password');
                        Notiflix.Loading.remove();
                        Notiflix.Notify.success('OTP Verify successfully');
                    },
                    error: function(xhr) {
                        console.log(xhr.responseJSON);

                        if (xhr.responseJSON.message) {
                            console.log(xhr.responseJSON.message);
                        }

                        Notiflix.Loading.remove();
                    }
                });

            });

        });


        $('#resetpassword').submit(function() {
            // e.preventDefault();
            Notiflix.Loading.standard(' Password Reset...');


        })
    </script>
</body>

</html>
