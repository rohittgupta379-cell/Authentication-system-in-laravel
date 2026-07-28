<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | NovaStack</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Font: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notiflix@3.2.8/src/notiflix.min.css">


    <!-- Custom Stylesheet -->
    <style>
        :root {
            --color-primary: #4F46E5;
            --color-secondary: #7C3AED;
            --color-accent: #06B6D4;
            --color-bg: #F8FAFC;
            --color-card: #FFFFFF;
            --color-text: #111827;
            --color-text-muted: #6B7280;
            --color-border: #E5E7EB;
            --color-success: #10B981;
            --color-error: #EF4444;

            --radius-input: 12px;
            --radius-card: 20px;
            --transition-fast: 0.3s ease;
        }


        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--color-bg);
            color: var(--color-text);
            margin: 0;
        }

        .auth-page {
            height: 100vh;
            width: 100%;
            overflow: hidden;
        }

        .auth-row {
            height: 100vh;
        }


        .brand-panel {
            position: relative;
            height: 100vh;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 55%, var(--color-accent) 100%);
            overflow: hidden;
            align-items: center;
            justify-content: center;
            padding: 60px;
        }

        /* Decorative floating circles (pure CSS animation) */
        .floating-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            animation: floatShape 8s ease-in-out infinite;
        }

        .circle-1 {
            width: 220px;
            height: 220px;
            top: -60px;
            left: -60px;
        }

        .circle-2 {
            width: 160px;
            height: 160px;
            bottom: 40px;
            right: -40px;
            animation-delay: 1.5s;
        }

        .circle-3 {
            width: 100px;
            height: 100px;
            bottom: 15%;
            left: 10%;
            animation-delay: 3s;
        }

        @keyframes floatShape {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            50% {
                transform: translate(20px, -25px) scale(1.08);
            }
        }

        /* Glassmorphism content card sitting on top of the gradient */
        .brand-content {
            position: relative;
            z-index: 2;
            max-width: 460px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(12px);
            border-radius: var(--radius-card);
            padding: 48px 40px;
            color: #fff;
            animation: fadeInUp 0.7s ease;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 36px;
        }

        .logo-mark {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 18px;
        }

        .logo-text {
            font-weight: 700;
            font-size: 20px;
        }

        .brand-heading {
            font-weight: 700;
            font-size: 34px;
            margin-bottom: 14px;
        }

        .brand-description {
            font-weight: 400;
            font-size: 15px;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.85);
            margin-bottom: 32px;
        }

        /* Illustration placeholder — replace with an <img> in images/illustration.png */
        .illustration-placeholder {
            width: 100%;
            height: 160px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px dashed rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 56px;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 32px;
        }

        .brand-features {
            display: flex;
            flex-direction: column;
            gap: 12px;
            font-size: 14px;
            font-weight: 500;
        }

        .brand-features i {
            margin-right: 8px;
            color: #A7F3D0;
        }

        .form-panel {
            height: 100vh;
            overflow-y: auto;
            background-color: var(--color-bg);
        }

        .form-panel-inner {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .mobile-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 28px;
        }

        .mobile-logo .logo-mark {
            background: linear-gradient(135deg, var(--color-primary), var(--color-accent));
            color: #fff;
        }

        .mobile-logo .logo-text {
            color: var(--color-text);
        }


        .login-card {
            width: 100%;
            max-width: 450px;
            background: var(--color-card);
            border-radius: var(--radius-card);
            box-shadow: 0 20px 50px rgba(17, 24, 39, 0.1);
            padding: 40px;
            transition: box-shadow var(--transition-fast);
            animation: fadeInUp 0.6s ease;
        }

        .login-card:hover {
            box-shadow: 0 25px 60px rgba(17, 24, 39, 0.14);
        }

        .card-heading {
            font-weight: 700;
            font-size: 26px;
            margin-bottom: 6px;
            color: var(--color-text);
        }

        .card-subtitle {
            font-weight: 400;
            font-size: 14px;
            color: var(--color-text-muted);
            margin-bottom: 28px;
        }

        .input-icon-group {
            position: relative;
        }

        .custom-input {
            border: 1.5px solid var(--color-border);
            border-radius: var(--radius-input);
            font-size: 14px;
            padding-right: 42px;
            transition: border-color var(--transition-fast), box-shadow var(--transition-fast);
        }

        .custom-input:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.12);
        }

        .form-floating>label {
            color: var(--color-text-muted);
            font-size: 14px;
        }

        .field-icon {
            position: absolute;
            top: 26px;
            right: 16px;
            color: var(--color-text-muted);
            font-size: 15px;
            transition: color var(--transition-fast);
        }

        .field-icon-toggle {
            cursor: pointer;
        }

        .field-icon-toggle:hover {
            color: var(--color-primary);
        }

        /* Checkbox + links */
        .form-check-label {
            font-size: 14px;
            color: var(--color-text-muted);
        }

        .link-brand {
            color: var(--color-primary);
            font-weight: 500;
            font-size: 14px;
            text-decoration: none;
            transition: color var(--transition-fast);
        }

        .link-brand:hover {
            color: var(--color-secondary);
            text-decoration: underline;
        }

        .link-muted {
            color: var(--color-text-muted);
            font-size: 13px;
            text-decoration: none;
        }

        .link-muted:hover {
            color: var(--color-primary);
        }


        .btn-login {
            background: linear-gradient(90deg, var(--color-primary), var(--color-secondary));
            color: #fff;
            font-weight: 600;
            font-size: 15px;
            border: none;
            border-radius: var(--radius-input);
            padding: 13px;
            transition: transform var(--transition-fast), box-shadow var(--transition-fast);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.35);
            color: #fff;
        }

        .btn-login:active {
            transform: translateY(0);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: var(--color-text-muted);
            font-size: 13px;
            margin: 22px 0;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            border-bottom: 1px solid var(--color-border);
        }

        .divider span {
            padding: 0 12px;
        }

        .btn-google {
            background: #fff;
            border: 1.5px solid var(--color-border);
            color: var(--color-text);
            font-weight: 600;
            font-size: 14px;
            border-radius: var(--radius-input);
            padding: 11px;
            transition: all var(--transition-fast);
        }

        .btn-google i {
            color: #EA4335;
            margin-right: 8px;
        }

        .btn-google:hover {
            border-color: var(--color-primary);
            transform: translateY(-2px);
            background: #fafafa;
        }

        .btn-github {
            background: #111827;
            color: #fff;
            font-weight: 600;
            font-size: 14px;
            border: none;
            border-radius: var(--radius-input);
            padding: 11px;
            transition: all var(--transition-fast);
        }

        .btn-github i {
            margin-right: 8px;
        }

        .btn-github:hover {
            background: #000;
            transform: translateY(-2px);
            color: #fff;
        }

        .signup-text {
            text-align: center;
            font-size: 14px;
            color: var(--color-text-muted);
            margin-top: 22px;
            margin-bottom: 4px;
        }

        .privacy-text {
            text-align: center;
            margin-bottom: 0;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }


        /* Tablet */
        @media (max-width: 991.98px) {
            .form-panel-inner {
                padding: 32px 16px;
            }

            .login-card {
                padding: 32px 24px;
            }
        }

        /* Mobile */
        @media (max-width: 575.98px) {
            .login-card {
                padding: 28px 20px;
                border-radius: 16px;
                box-shadow: 0 10px 30px rgba(17, 24, 39, 0.08);
            }

            .card-heading {
                font-size: 22px;
            }

            .btn-login,
            .btn-google,
            .btn-github {
                padding: 12px;
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

    <div class="auth-page">
        <div class="container-fluid p-0 h-100">
            <div class="row g-0 auth-row">


                <div class="col-lg-6 d-none d-lg-flex brand-panel">

                    <!-- Decorative floating circles -->
                    <span class="floating-circle circle-1"></span>
                    <span class="floating-circle circle-2"></span>
                    <span class="floating-circle circle-3"></span>

                    <!-- Glassmorphism overlay content -->
                    <div class="brand-content">

                        <div class="brand-logo">
                            <span class="logo-mark">N</span>
                            <span class="logo-text">NovaStack</span>
                        </div>

                        <h1 class="brand-heading">Welcome Back!</h1>
                        <p class="brand-description">
                            Sign in to continue accessing your dashboard and manage everything from one secure place.
                        </p>

                        <!-- Illustration placeholder -->
                        <div class="illustration-placeholder">
                            <i class="bi bi-shield-lock"></i>
                        </div>

                        <ul class="brand-features list-unstyled">
                            <li><i class="bi bi-check-circle-fill"></i> Enterprise-grade security</li>
                            <li><i class="bi bi-check-circle-fill"></i> Real-time dashboard access</li>
                            <li><i class="bi bi-check-circle-fill"></i> Trusted by 10,000+ teams</li>
                        </ul>
                    </div>
                </div>

                <!-- ============================================
             RIGHT SIDE — Login Card
        ============================================= -->
                <div class="col-lg-6 form-panel">
                    <div class="form-panel-inner">

                        <div class="login-card">

                            <!-- Mobile-only logo (shown when left panel is hidden) -->
                            <div class="mobile-logo d-lg-none">
                                <span class="logo-mark">N</span>
                                <span class="logo-text">NovaStack</span>
                            </div>

                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <h2 class="card-heading">Welcome Back</h2>
                            <p class="card-subtitle">Please enter your details to sign in.</p>
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form id="loginForm">
                                @csrf

                                <!-- Email -->
                                <div class="input-icon-group form-floating mb-3">
                                    <input type="email"
                                        class="form-control custom-input @error('email') is-invalid @enderror"
                                        id="email" name="email" placeholder="you@example.com"
                                        value="{{ old('email') }}" autocomplete="email" required>

                                    <label for="email">Email Address</label>

                                    <i class="bi bi-envelope field-icon"></i>

                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Password -->
                                <div class="input-icon-group form-floating mb-2">
                                    <input type="password"
                                        class="form-control custom-input @error('password') is-invalid @enderror"
                                        id="password" name="password" placeholder="Password"
                                        autocomplete="current-password" required>

                                    <label for="password">Password</label>

                                    <i class="bi bi-eye field-icon field-icon-toggle" id="togglePassword"></i>

                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Remember Me -->
                                <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="remember" name="remember">

                                        <label class="form-check-label" for="remember">
                                            Remember me
                                        </label>
                                    </div>

                                    <a href="{{ url('forget-password') }}" class="link-brand small">
                                        Forgot password?
                                    </a>
                                </div>

                                <button type="submit" class="btn btn-login w-100">
                                    Login
                                </button>

                                <div class="divider">
                                    <span>OR</span>
                                </div>

                                <a href="{{ route('google.login') }}" class="btn btn-google w-100 mb-2">
                                    <i class="bi bi-google"></i> Continue with Google
                                </a>

                                <button type="button" class="btn btn-github w-100">
                                    <i class="bi bi-github"></i> Continue with GitHub
                                </button>

                                <p class="signup-text mt-3">
                                    Don't have an account?
                                    <a href="{{ route('signup') }}" class="link-brand">Sign up</a>
                                </p>
                            </form>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle (needed for form/utility behavior) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/notiflix@3/dist/notiflix-aio-3.2.7.min.js"></script>

    <script>
        // loading

        $(document).ready(function() {

            $('#loginForm').on('submit', function(e) {

                e.preventDefault();

                Notiflix.Loading.standard('Logging in...');

                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: $(this).serialize(),

                    success: function(response) {

                        Notiflix.Loading.remove();

                        if (response.status) {
                            Notiflix.Notify.success(response.message);

                            setTimeout(function() {
                                window.location.href = response.redirect;
                            }, 1000);

                        } else {
                            Notiflix.Notify.failure(response.message);
                        }
                    },

                    error: function(xhr) {

                        Notiflix.Loading.remove();

                        if (xhr.responseJSON) {

                            if (xhr.responseJSON.message) {
                                Notiflix.Notify.failure(xhr.responseJSON.message);
                            }

                            if (xhr.responseJSON.errors) {
                                $.each(xhr.responseJSON.errors, function(key, value) {
                                    Notiflix.Notify.failure(value[0]);
                                });
                            }

                        } else {
                            Notiflix.Notify.failure('Something went wrong.');
                        }
                    }

                });

            });

        });





        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');

            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', function() {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');

                    // Swap Bootstrap Icons: eye <-> eye-slash
                    toggleBtn.classList.toggle('bi-eye');
                    toggleBtn.classList.toggle('bi-eye-slash');

                    // Update accessibility label for screen readers
                    toggleBtn.setAttribute('aria-label', isPassword ? 'Hide password' :
                        'Show password');
                });

                // Allow toggling with keyboard (Enter key) for accessibility
                toggleBtn.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        toggleBtn.click();
                    }
                });
            }
        });
    </script>
</body>

</html>
