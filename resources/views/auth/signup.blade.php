<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | NovaStack</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Font: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom Stylesheet -->
    <style>
        /* =====================================================
   DESIGN TOKENS — change these to re-theme the whole page
===================================================== */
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

        /* =====================================================
   BASE / RESET
===================================================== */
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
            min-height: 100vh;
            width: 100%;
        }

        .auth-row {
            min-height: 100vh;
        }

        /* =====================================================
   LEFT SIDE — BRANDING PANEL
===================================================== */
        .brand-panel {
            position: relative;
            min-height: 100vh;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 55%, var(--color-accent) 100%);
            overflow: hidden;
            align-items: center;
            justify-content: center;
            padding: 60px;
        }

        /* Decorative floating shapes (pure CSS animation, no JS) */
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

        /* Illustration placeholder — replace with images/signup-illustration.png */
        .illustration-placeholder {
            width: 100%;
            height: 150px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px dashed rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 52px;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 28px;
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

        /* =====================================================
   RIGHT SIDE — FORM PANEL
===================================================== */
        .form-panel {
            min-height: 100vh;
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
            margin-bottom: 24px;
        }

        .mobile-logo .logo-mark {
            background: linear-gradient(135deg, var(--color-primary), var(--color-accent));
            color: #fff;
        }

        .mobile-logo .logo-text {
            color: var(--color-text);
        }

        /* =====================================================
   SIGNUP CARD
===================================================== */
        .signup-card {
            width: 100%;
            max-width: 480px;
            background: var(--color-card);
            border-radius: var(--radius-card);
            box-shadow: 0 20px 50px rgba(17, 24, 39, 0.1);
            padding: 40px;
            transition: box-shadow var(--transition-fast);
            animation: fadeInUp 0.6s ease;
        }

        .signup-card:hover {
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
            margin-bottom: 26px;
        }

        /* =====================================================
   FORM INPUTS (floating labels + icon)
===================================================== */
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

        /* Error message placeholder — toggle "show" class via JS validation */
        .error-message {
            display: none;
            color: var(--color-error);
            font-size: 12.5px;
            margin-top: 6px;
        }

        .error-message.show {
            display: block;
        }

        .custom-input.is-invalid {
            border-color: var(--color-error);
        }

        .custom-input.is-valid {
            border-color: var(--color-success);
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

        /* =====================================================
   BUTTONS
===================================================== */
        .btn-register {
            background: linear-gradient(90deg, var(--color-primary), var(--color-secondary));
            color: #fff;
            font-weight: 600;
            font-size: 15px;
            border: none;
            border-radius: var(--radius-input);
            padding: 13px;
            transition: transform var(--transition-fast), box-shadow var(--transition-fast);
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.35);
            color: #fff;
        }

        .btn-register:active {
            transform: translateY(0);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: var(--color-text-muted);
            font-size: 13px;
            margin: 20px 0;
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

        .login-text {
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

        /* =====================================================
   ANIMATIONS
===================================================== */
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

        /* =====================================================
   RESPONSIVE ADJUSTMENTS
===================================================== */

        /* Tablet */
        @media (max-width: 991.98px) {
            .form-panel-inner {
                padding: 32px 16px;
            }

            .signup-card {
                padding: 32px 24px;
            }
        }

        /* Mobile */
        @media (max-width: 575.98px) {
            .signup-card {
                padding: 26px 18px;
                border-radius: 16px;
                box-shadow: 0 10px 30px rgba(17, 24, 39, 0.08);
            }

            .card-heading {
                font-size: 22px;
            }

            .btn-register,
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

                <!-- ============================================
             LEFT SIDE — Branding Panel
        ============================================= -->
                <div class="col-lg-6 d-none d-lg-flex brand-panel">

                    <!-- Decorative floating shapes -->
                    <span class="floating-circle circle-1"></span>
                    <span class="floating-circle circle-2"></span>
                    <span class="floating-circle circle-3"></span>

                    <!-- Glassmorphism overlay content -->
                    <div class="brand-content">

                        <div class="brand-logo">
                            <span class="logo-mark">N</span>
                            <span class="logo-text">NovaStack</span>
                        </div>

                        <h1 class="brand-heading">Create Your Account</h1>
                        <p class="brand-description">
                            Join thousands of users and start your journey with our secure and powerful platform.
                        </p>

                        <!-- Illustration placeholder — replace with images/signup-illustration.png -->
                        <div class="illustration-placeholder">
                            <i class="bi bi-person-plus"></i>
                        </div>

                        <ul class="brand-features list-unstyled">
                            <li><i class="bi bi-check-circle-fill"></i> Free forever on the starter plan</li>
                            <li><i class="bi bi-check-circle-fill"></i> Bank-level data encryption</li>
                            <li><i class="bi bi-check-circle-fill"></i> Set up your workspace in minutes</li>
                        </ul>
                    </div>
                </div>

                <!-- ============================================
             RIGHT SIDE — Registration Card
        ============================================= -->
                <div class="col-lg-6 form-panel">
                    <div class="form-panel-inner">

                        <div class="signup-card">

                            <!-- Mobile-only logo (shown when left panel is hidden) -->
                            <div class="mobile-logo d-lg-none">
                                <span class="logo-mark">N</span>
                                <span class="logo-text">NovaStack</span>
                            </div>

                            <h2 class="card-heading">Create Account</h2>
                            <p class="card-subtitle">Fill in your details to get started.</p>

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('register.store') }}" method="POST">
                                @csrf

                                <!-- Full Name -->
                                <div class="input-icon-group form-floating mb-3">
                                    <input type="text" class="form-control custom-input" name="name"
                                        id="fullName" placeholder="Full Name" autocomplete="name" required>
                                    <label for="fullName">Full Name</label>
                                    <i class="bi bi-person field-icon"></i>
                                    <div class="error-message" id="fullNameError">Please enter your full name.</div>
                                </div>

                                <!-- Email -->
                                <div class="input-icon-group form-floating mb-3">
                                    <input type="email" class="form-control custom-input" id="email"
                                        name="email" placeholder="you@example.com" autocomplete="email" required>
                                    <label for="email">Email Address</label>
                                    <i class="bi bi-envelope field-icon"></i>
                                    <div class="error-message" id="emailError">Please enter a valid email address.</div>
                                </div>

                                <!-- Phone -->
                                <div class="input-icon-group form-floating mb-3">
                                    <input type="tel" class="form-control custom-input" id="phone"
                                        name="phone" placeholder="Phone Number" autocomplete="tel" required>
                                    <label for="phone">Phone Number</label>
                                    <i class="bi bi-telephone field-icon"></i>
                                    <div class="error-message" id="phoneError">Please enter a valid 10-digit number.
                                    </div>
                                </div>


                                <!-- Password -->
                                <div class="input-icon-group form-floating mb-2">
                                    <input type="password" class="form-control custom-input" id="password"
                                        name="password" placeholder="Password" autocomplete="new-password" required>
                                    <label for="password">Password</label>
                                    <i class="bi bi-eye field-icon field-icon-toggle" id="togglePassword" role="button"
                                        tabindex="0" aria-label="Show password"></i>
                                    <div class="error-message" id="passwordError">Minimum 8 characters required.</div>
                                </div>

                                <!-- Confirm Password -->
                                <div class="input-icon-group form-floating mb-3 mt-2">
                                    <input type="password"
                                        class="form-control custom-input @error('password_confirmation') is-invalid @enderror"
                                        id="password_confirmation" name="password_confirmation"
                                        placeholder="Confirm Password" autocomplete="new-password" required>

                                    <label for="password_confirmation">Confirm Password</label>

                                    <i class="bi bi-eye field-icon field-icon-toggle" id="toggleConfirmPassword"
                                        role="button" tabindex="0" aria-label="Show password"></i>

                                    @error('password_confirmation')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Terms & Conditions -->
                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="checkbox" id="terms" required>
                                    <label class="form-check-label" for="terms">
                                        I agree to the <a href="#" class="link-brand">Terms &amp; Conditions</a>
                                    </label>
                                </div>

                                <!-- Register button -->
                                <button type="submit" class="btn btn-register w-100">
                                    Register
                                </button>

                                <!-- Divider -->
                                <div class="divider">
                                    <span>OR</span>
                                </div>

                                <!-- Social buttons -->
                                <a href="{{ route('google.login') }}" class="btn btn-google w-100 mb-2">
                                    <i class="bi bi-google"></i> Continue with Google
                                </a>
                                <button type="button" class="btn btn-github w-100">
                                    <i class="bi bi-github"></i> Continue with GitHub
                                </button>

                                <!-- Footer links -->
                                <p class="login-text">
                                    Already have an account? <a href="{{ url('/login') }}"
                                        class="link-brand">Login</a>
                                </p>
                                <p class="privacy-text">
                                    <a href="#" class="link-muted">Privacy Policy</a>
                                </p>

                            </form>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->

</body>

</html>
