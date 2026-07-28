<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SaaS Navbar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">
    <style>
        /* ===== Design Tokens (easy to customize) ===== */
        :root {
            --bg: #ffffff;
            --bg-elevated: #ffffff;
            --text: #0f172a;
            --text-muted: #64748b;
            --border: rgba(15, 23, 42, 0.08);
            --accent-1: #6366f1;
            --accent-2: #06b6d4;
            --shadow: rgba(15, 23, 42, 0.08);
        }

        [data-theme="dark"] {
            --bg: #0b0f19;
            --bg-elevated: #10162a;
            --text: #f1f5f9;
            --text-muted: #94a3b8;
            --border: rgba(255, 255, 255, 0.08);
            --shadow: rgba(0, 0, 0, 0.4);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            transition: background 0.3s ease, color 0.3s ease;
            min-height: 200vh;
        }

        .logo-font {
            font-family: 'Sora', sans-serif;
        }

        /* ===== Navbar ===== */
        #navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: var(--bg-elevated);
            border-bottom: 1px solid var(--border);
            transition: box-shadow 0.3s ease, background 0.3s ease;
        }

        #navbar.scrolled {
            box-shadow: 0 4px 24px var(--shadow);
        }

        .nav-wrap {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 72px;
            gap: 24px;
        }

        /* Logo */
        .brand {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 20px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .brand-mark {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--accent-1), var(--accent-2));
        }

        /* Nav links */
        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
            list-style: none;
        }

        .nav-links a {
            position: relative;
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
            transition: color 0.25s ease;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -20px;
            width: 0%;
            height: 2px;
            background: linear-gradient(90deg, var(--accent-1), var(--accent-2));
            transition: width 0.25s ease;
        }

        .nav-links a:hover {
            color: var(--text);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        /* Search bar */
        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 8px 14px;
            width: 180px;
            transition: width 0.3s ease, border-color 0.3s ease;
        }

        .search-box:focus-within {
            width: 260px;
            border-color: var(--accent-1);
        }

        .search-box input {
            border: none;
            outline: none;
            background: transparent;
            color: var(--text);
            font-size: 14px;
            width: 100%;
            font-family: 'Inter', sans-serif;
        }

        .search-box svg {
            flex-shrink: 0;
            color: var(--text-muted);
            width: 16px;
            height: 16px;
        }

        /* Right actions */
        .actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .theme-toggle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid var(--border);
            background: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.4s ease, border-color 0.3s ease;
        }

        .theme-toggle:hover {
            border-color: var(--accent-1);
        }

        .theme-toggle svg {
            width: 18px;
            height: 18px;
            color: var(--text);
            transition: transform 0.5s ease;
        }

        .theme-toggle.spin svg {
            transform: rotate(180deg);
        }

        .btn {
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            font-size: 14px;
            padding: 9px 18px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.25s ease;
            white-space: nowrap;
        }

        .btn-login {
            color: var(--text);
            background: transparent;
            border: 1px solid var(--border);
        }

        .btn-login:hover {
            border-color: var(--accent-1);
        }

        .btn-signup {
            color: #fff;
            background: linear-gradient(135deg, var(--accent-1), var(--accent-2));
            border: none;
        }

        .btn-signup:hover {
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
            transform: translateY(-1px);
        }

        /* Hamburger */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            width: 26px;
            cursor: pointer;
            background: none;
            border: none;
        }

        .hamburger span {
            height: 2px;
            background: var(--text);
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        /* Mobile menu */
        #mobileMenu {
            display: none;
            max-height: 0;
            overflow: hidden;
            background: var(--bg-elevated);
            border-top: 1px solid var(--border);
            transition: max-height 0.35s ease;
        }

        #mobileMenu.open {
            max-height: 480px;
        }

        #mobileMenu .mobile-inner {
            padding: 20px 24px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        #mobileMenu a {
            color: var(--text);
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
        }

        .mobile-actions {
            display: flex;
            gap: 10px;
            margin-top: 8px;
        }

        .mobile-actions .btn {
            flex: 1;
            text-align: center;
        }

        @media (max-width: 900px) {

            .nav-links,
            .search-box,
            .actions .btn-login,
            .actions .btn-signup {
                display: none;
            }

            .hamburger {
                display: flex;
            }

            #mobileMenu {
                display: block;
            }
        }

        /* Demo content */
        .demo-content {
            max-width: 1280px;
            margin: 0 auto;
            padding: 60px 24px;
        }

        .demo-content h1 {
            font-family: 'Sora', sans-serif;
            font-size: 32px;
            margin-bottom: 12px;
        }

        .demo-content p {
            color: var(--text-muted);
            font-size: 16px;
            line-height: 1.6;
            max-width: 560px;
        }

        .btn-login {
            background: linear-gradient(135deg, #6a5af9, #8e44ec);
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(106, 90, 249, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(106, 90, 249, 0.4);
            background: linear-gradient(135deg, #5a4cf0, #7a36e6);
            color: #fff;
        }
    </style>
</head>

<body>

    <nav id="navbar">
        <div class="nav-wrap">

            <!-- Logo -->
            <div class="brand logo-font">
                <span class="brand-mark"></span>
                NovaStack
            </div>

            <!-- Desktop Nav Links -->
            <ul class="nav-links">
                <li><a href="#">Home</a></li>
                <li><a href="#">About</a></li>
                <li><a href="#">Services</a></li>
                <li><a href="#">Products</a></li>
                <li><a href="#">Contact</a></li>
            </ul>

            <!-- Search -->
            <div class="search-box">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="7" />
                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                </svg>
                <input type="text" placeholder="Search...">
            </div>

            <!-- Actions -->
            <div class="actions">
                <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
                    <svg id="themeIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="5" />
                        <line x1="12" y1="1" x2="12" y2="3" />
                        <line x1="12" y1="21" x2="12" y2="23" />
                        <line x1="4.22" y1="4.22" x2="5.64" y2="5.64" />
                        <line x1="18.36" y1="18.36" x2="19.78" y2="19.78" />
                        <line x1="1" y1="12" x2="3" y2="12" />
                        <line x1="21" y1="12" x2="23" y2="12" />
                        <line x1="4.22" y1="19.78" x2="5.64" y2="18.36" />
                        <line x1="18.36" y1="5.64" x2="19.78" y2="4.22" />
                    </svg>
                </button>
                @guest
                    <a href="{{ url('/login') }}" class="btn btn-login">Login</a>
                    <a href="{{ url('/signup') }}" class="btn btn-signup">Sign Up</a>
                @endguest
                @auth
                    <form id="logoutForm">
                        @csrf
                        <button type="submit" class="btn btn-login">
                            <i class="bi bi-power me-1"></i> Logout
                        </button>
                    </form>
                @endauth

                <!-- Hamburger -->
                <button class="hamburger" id="hamburger" aria-label="Menu">
                    <span id="bar1"></span>
                    <span id="bar2"></span>
                    <span id="bar3"></span>
                </button>
            </div>

        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu">
            <div class="mobile-inner">
                <a href="#">Home</a>
                <a href="#">About</a>
                <a href="#">Services</a>
                <a href="#">Products</a>
                <a href="#">Contact</a>
                <div class="search-box" style="width:100%;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <input type="text" placeholder="Search...">
                </div>
                <div class="mobile-actions">
                    <a href="{{ url('/login') }}" class="btn btn-login">Login</a>
                    <a href="{{ url('/signup') }}" class="btn btn-signup">Sign Up</a>
                </div>
            </div>
        </div>
    </nav>


    <!-- Demo content to show sticky + scroll behavior -->

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/notiflix@3/dist/notiflix-aio-3.2.7.min.js"></script>

    <script>
        // ===== Theme toggle =====
        const themeToggle = document.getElementById('themeToggle');
        const html = document.documentElement;

        themeToggle.addEventListener('click', () => {
            const isDark = html.getAttribute('data-theme') === 'dark';
            html.setAttribute('data-theme', isDark ? 'light' : 'dark');
            themeToggle.classList.toggle('spin');
        });

        // ===== Mobile hamburger =====
        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobileMenu');
        const bar1 = document.getElementById('bar1');
        const bar2 = document.getElementById('bar2');
        const bar3 = document.getElementById('bar3');
        let menuOpen = false;

        hamburger.addEventListener('click', () => {
            menuOpen = !menuOpen;
            mobileMenu.classList.toggle('open');
            if (menuOpen) {
                bar1.style.transform = 'translateY(7px) rotate(45deg)';
                bar2.style.opacity = '0';
                bar3.style.transform = 'translateY(-7px) rotate(-45deg)';
            } else {
                bar1.style.transform = 'none';
                bar2.style.opacity = '1';
                bar3.style.transform = 'none';
            }
        });




        $(document).ready(function() {

            $('#logoutForm').on('submit', function(e) {

                e.preventDefault();

                $.ajax({
                    url: '/logout',
                    type: 'GET',
                    beforeSend: function() {
                        Notiflix.Loading.standard('Logging out...');
                    },
                    success: function(response) {

                        Notiflix.Loading.remove();

                        Notiflix.Notify.success(response.message);

                        setTimeout(function() {
                            window.location.href = response.redirect;
                        }, 1000);

                    },

                    error: function(xhr) {

                        Notiflix.Loading.remove();

                        Notiflix.Notify.failure(xhr.responseJSON.message);

                    }
                });

            });

        });
        // ===== Sticky shadow on scroll =====
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 20);
        });
    </script>

</body>

</html>
