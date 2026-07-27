<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5" />
    <title>LuxeStay Admin — Hotel Management Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,400&family=Outfit:wght@200;300;400;500;600&display=swap"
        rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --gold: #c8a86e;
            --gold-deep: #9a7e49;
            --bg: #f7f5f0;
            --surface: #fff;
            --ink: #18191a;
            --muted: #6e6e74;
            --shadow: 0 24px 60px rgba(24, 25, 26, .06), 0 6px 16px rgba(24, 25, 26, .04);
            --shadow-sm: 0 2px 8px rgba(24, 25, 26, .05);
            --font-body: 'Outfit', system-ui, sans-serif;
            --font-display: 'Cormorant Garamond', serif;
        }

        [data-bs-theme="dark"] {
            --bg: #131316;
            --surface: #1a1a1e;
            --ink: #f3f3f1;
            --muted: #a09fa6;
            --shadow: 0 24px 60px rgba(0, 0, 0, .35), 0 6px 16px rgba(0, 0, 0, .2);
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, .25);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-body);
            background: var(--bg);
            color: var(--ink);
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }

        h1,
        h2,
        h3,
        h4,
        h5 {
            font-family: var(--font-display);
            font-weight: 300;
            letter-spacing: -.02em;
            line-height: 1.15;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        ::selection {
            background: rgba(200, 168, 110, .15);
            color: inherit;
        }

        .glass {
            background: rgba(255, 255, 255, .72);
            backdrop-filter: blur(22px) saturate(1.8);
            -webkit-backdrop-filter: blur(22px) saturate(1.8);
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 20px;
        }

        [data-bs-theme="dark"] .glass {
            background: rgba(26, 26, 27, .75);
            border: 1px solid rgba(255, 255, 255, .06);
        }

        .nav-top {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: rgba(247, 245, 240, .82);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(24, 25, 26, .06);
        }

        [data-bs-theme="dark"] .nav-top {
            background: rgba(19, 19, 22, .82);
            border-color: rgba(255, 255, 255, .06);
        }

        .sidebar {
            position: fixed;
            top: 72px;
            left: 0;
            bottom: 0;
            width: 260px;
            background: rgba(255, 255, 255, .65);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-right: 1px solid rgba(24, 25, 26, .06);
            overflow-y: auto;
            padding: 1.25rem .75rem;
            transition: transform .35s ease;
        }

        [data-bs-theme="dark"] .sidebar {
            background: rgba(26, 26, 27, .7);
            border-color: rgba(255, 255, 255, .06);
        }

        .sidebar.collapsed {
            transform: translateX(-100%);
        }

        @media(min-width:992px) {
            .sidebar.collapsed {
                transform: translateX(-100%);
            }
        }

        .main {
            margin-left: 260px;
            padding: 2rem;
            transition: margin-left .35s ease;
        }

        @media(max-width:991.98px) {
            .main {
                margin-left: 0;
                padding: 1.25rem;
            }

            .sidebar {
                z-index: 1025;
                box-shadow: var(--shadow);
            }
        }

        .main.full {
            margin-left: 0;
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }

        .card-body {
            padding: 1.25rem;
        }

        .badge-gold {
            background: var(--gold);
            color: #fff;
            font-weight: 500;
            font-size: .7rem;
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        .btn-gold {
            background: var(--gold);
            color: #fff;
            border: none;
        }

        .btn-gold:hover {
            background: var(--gold-deep);
            color: #fff;
        }

        .text-gold {
            color: var(--gold);
        }

        .table-modern th {
            font-weight: 500;
            font-size: .8rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--muted);
            border-bottom: 2px solid rgba(24, 25, 26, .06);
            padding: 1rem .75rem;
        }

        .table-modern td {
            padding: 1rem .75rem;
            vertical-align: middle;
            color: var(--ink);
            border-bottom: 1px solid rgba(24, 25, 26, .05);
        }

        .form-control {
            border-radius: 12px;
            padding: .65rem .9rem;
            background: rgba(24, 25, 26, .02);
            border: 1px solid rgba(24, 25, 26, .08);
            font-size: .95rem;
        }

        .form-control:focus {
            box-shadow: 0 0 0 .2rem rgba(200, 168, 110, .2);
            border-color: var(--gold);
            background: #fff;
        }

        [data-bs-theme="dark"] .form-control {
            background: rgba(255, 255, 255, .04);
            border-color: rgba(255, 255, 255, .06);
        }

        .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: var(--shadow);
            background: var(--surface);
        }

        .toast-custom {
            background: var(--surface);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, .2);
            box-shadow: var(--shadow);
            border-radius: 14px;
            color: var(--ink);
        }

        .breadcrumb {
            font-size: .85rem;
            color: var(--muted);
            margin-bottom: 1.25rem;
        }
    </style>
</head>

<body>

    <!-- Top Navbar -->
    <nav class="nav-top px-3 px-lg-4 py-3 d-flex align-items-center gap-3">
        <button class="btn btn-sm btn-outline-secondary d-none d-lg-inline-block" onclick="toggleSidebar()"
            aria-label="Toggle sidebar" title="Toggle sidebar">
            <i class="bi bi-list text-gold fs-5"></i>
        </button>
        <button class="btn btn-sm btn-outline-secondary d-lg-none" onclick="toggleSidebar()"
            aria-label="Toggle sidebar">
            <i class="bi bi-list fs-6"></i>
        </button>

        <nav aria-label="breadcrumb" class="flex-grow-1 d-none d-md-block">
            <ol class="breadcrumb mb-0" id="breadcrumb">
                <li class="breadcrumb-item"><a href="#" onclick="showSection('dashboard')">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page" id="breadcrumb-active">Overview</li>
            </ol>
        </nav>

        <form class="d-none d-md-block" onsubmit="event.preventDefault(); applySearch();">
            <div class="position-relative" style="max-width:320px;">
                <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                <input type="text" class="form-control ps-5" placeholder="Search..." id="searchInput"
                    oninput="applySearch()" />
            </div>
        </form>

        <div class="d-flex align-items-center gap-3 ms-auto">
            <button class="btn btn-sm btn-outline-secondary" onclick="toggleTheme()" title="Toggle theme"
                aria-label="Toggle theme">
                <i class="bi bi-moon-stars" id="themeIcon"></i>
            </button>
            <div class="dropdown">
                <button class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-2"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell fs-5 text-gold"></i>
                    <span class="badge bg-danger position-absolute top-0 start-100 translate-middle rounded-pill"
                        style="font-size:.6rem;">3</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end p-2" style="min-width:300px;">
                    <li class="dropdown-header fw-semibold">Notifications</li>
                    <li><a class="dropdown-item d-flex gap-3 py-2" href="#">
                            <span
                                class="badge-gold rounded-circle d-inline-flex align-items-center justify-content-center"
                                style="width:32px;height:32px;">B</span>
                            <div>
                                <div class="fw-semibold small">New booking — Suite 402</div>
                                <div class="text-muted small">2 min ago</div>
                            </div>
                        </a></li>
                    <li><a class="dropdown-item d-flex gap-3 py-2" href="#">
                            <span
                                class="badge-gold rounded-circle d-inline-flex align-items-center justify-content-center"
                                style="width:32px;height:32px;">G</span>
                            <div>
                                <div class="fw-semibold small">Guest check-in — Mr. Chen</div>
                                <div class="text-muted small">18 min ago</div>
                            </div>
                        </a></li>
                    <li><a class="dropdown-item d-flex gap-3 py-2" href="#">
                            <span
                                class="badge-gold rounded-circle d-inline-flex align-items-center justify-content-center"
                                style="width:32px;height:32px;">P</span>
                            <div>
                                <div class="fw-semibold small">Payment received — $1,240</div>
                                <div class="text-muted small">1 hr ago</div>
                            </div>
                        </a></li>
                </ul>
            </div>

            <div class="dropdown">
                <button class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-2"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="https://i.pravatar.cc/150?img=11" alt="Profile" class="rounded-circle" width="28"
                        height="28" />
                    <span class="d-none d-lg-inline small fw-medium">Admin</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end p-2" style="min-width:220px;">
                    <li><a class="dropdown-item" href="#" onclick="showSection('profile')">Profile</a></li>
                    <li><a class="dropdown-item" href="#" onclick="showSection('settings')">Settings</a></li>
                    <li>
                        <hr class="dropdown-divider" />
                    </li>
                    <li><a class="dropdown-item text-danger" href="#" onclick="showSection('login')">Log
                            out</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="d-flex">
        <aside class="sidebar" id="sidebar" role="navigation" aria-label="Main navigation">
            <a href="#" onclick="showSection('dashboard')" class="d-flex align-items-center gap-2 mb-4 px-2">
                <span class="fs-3 fw-bold" style="font-family:var(--font-display);color:var(--gold);">LuxeStay</span>
                <span class="badge-gold rounded-pill px-2 py-1 small">Admin</span>
            </a>

            <nav class="nav flex-column gap-1">
                <a href="#" onclick="showSection('dashboard')" class="nav-link active" data-page="dashboard">
                    <i class="bi bi-grid-1x2-fill me-2"></i> Dashboard
                </a>
                <a href="#" onclick="showSection('rooms')" class="nav-link" data-page="rooms">
                    <i class="bi bi-building me-2"></i> Room Management
                </a>
                <a href="#" onclick="showSection('bookings')" class="nav-link" data-page="bookings">
                    <i class="bi bi-calendar-check me-2"></i> Bookings
                </a>
                <a href="#" onclick="showSection('guests')" class="nav-link" data-page="guests">
                    <i class="bi bi-people-fill me-2"></i> Guests
                </a>
                <a href="#" onclick="showSection('restaurant-menu')" class="nav-link"
                    data-page="restaurant-menu">
                    <i class="bi bi-cup-hot me-2"></i> Restaurant
                </a>
                <a href="#" onclick="showSection('services')" class="nav-link" data-page="services">
                    <i class="bi bi-stars me-2"></i> Services
                </a>
                <a href="#" onclick="showSection('gallery')" class="nav-link" data-page="gallery">
                    <i class="bi bi-images me-2"></i> Gallery
                </a>
                <a href="#" onclick="showSection('blog')" class="nav-link" data-page="blog">
                    <i class="bi bi-journal-text me-2"></i> Blog
                </a>
                <a href="#" onclick="showSection('testimonials')" class="nav-link" data-page="testimonials">
                    <i class="bi bi-quote me-2"></i> Testimonials
                </a>
                <a href="#" onclick="showSection('contact-messages')" class="nav-link"
                    data-page="contact-messages">
                    <i class="bi bi-envelope-fill me-2"></i> Messages
                </a>
                <a href="#" onclick="showSection('payments')" class="nav-link" data-page="payments">
                    <i class="bi bi-credit-card-2-front me-2"></i> Payments
                </a>
                <a href="#" onclick="showSection('staff')" class="nav-link" data-page="staff">
                    <i class="bi bi-person-badge me-2"></i> Staff
                </a>
                <a href="#" onclick="showSection('reports')" class="nav-link" data-page="reports">
                    <i class="bi bi-bar-chart-line me-2"></i> Reports
                </a>
                <hr />
                <a href="#" onclick="showSection('settings')" class="nav-link" data-page="settings">
                    <i class="bi bi-gear me-2"></i> Settings
                </a>
                <a href="#" onclick="showSection('profile')" class="nav-link" data-page="profile">
                    <i class="bi bi-person-circle me-2"></i> Profile
                </a>
                <a href="#" onclick="showSection('login')" class="nav-link text-danger" data-page="login">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a>
            </nav>
        </aside>

        <main class="main" id="main" role="main">

            <!-- LOGIN -->
          

            <!-- DASHBOARD -->
            <section id="dashboard" class="section-page">
                <h2 class="mb-1">Dashboard</h2>
                <p class="text-muted mb-4">Welcome back — luxury stays, seamlessly managed.</p>

                <div class="row g-4 mb-4">
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="card p-3">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <h6 class="mb-0 text-muted fw-medium" style="font-size:.8rem;">Total Rooms</h6>
                                <i class="bi bi-building text-gold fs-5"></i>
                            </div>
                            <h3 class="mb-1">128</h3>
                            <small class="text-muted">Across 4 categories</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="card p-3">
                            <div class="flex-row d-flex align-items-center justify-content-between mb-2">
                                <h6 class="mb-0 text-muted fw-medium" style="font-size:.8rem;">Available</h6>
                                <i class="bi bi-door-open text-success fs-5"></i>
                            </div>
                            <h3 class="mb-1">42</h3>
                            <small class="text-muted">Ready for booking</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="card p-3">
                            <h6 class="mb-0 text-muted fw-medium" style="font-size:.8rem;">Booked</h6>
                            <i class="bi bi-calendar-check text-gold fs-5 float-end"></i>
                            <h3 class="mb-1">86</h3>
                            <small class="text-muted">Currently reserved</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="card p-3">
                            <h6 class="mb-0 text-muted fw-medium" style="font-size:.8rem;">Today's Check-ins</h6>
                            <i class="bi bi-box-arrow-in-right text-info fs-5 float-end"></i>
                            <h3 class="mb-1">9</h3>
                            <small class="text-muted">Today</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="card p-3">
                            <h6 class="mb-0 text-muted fw-medium" style="font-size:.8rem;">Today's Check-outs</h6>
                            <i class="bi bi-box-arrow-right text-warning fs-5 float-end"></i>
                            <h3 class="mb-1">4</h3>
                            <small class="text-muted">Today</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="card p-3">
                            <h6 class="mb-0 text-muted fw-medium" style="font-size:.8rem;">Total Guests</h6>
                            <i class="bi bi-people text-gold fs-5 float-end"></i>
                            <h3 class="mb-1">312</h3>
                            <small class="text-muted">Active stays</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="card p-3">
                            <h6 class="mb-0 text-muted fw-medium" style="font-size:.8rem;">Revenue</h6>
                            <i class="bi bi-currency-dollar text-success fs-5 float-end"></i>
                            <h3 class="mb-1">$84,320</h3>
                            <small class="text-muted">This month</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="card p-3">
                            <h6 class="mb-0 text-muted fw-medium" style="font-size:.8rem;">Pending Bookings</h6>
                            <i class="bi bi-hourglass-split text-warning fs-5 float-end"></i>
                            <h3 class="mb-1">7</h3>
                            <small class="text-muted">Awaiting approval</small>
                        </div>
                    </div>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-lg-8">
                        <div class="card p-4">
                            <h4 class="mb-3" style="font-weight:300;">Monthly Revenue</h4>
                            <div style="height:260px;">
                                <canvas id="chartRevenue" aria-label="Monthly Revenue" role="img"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card p-4">
                            <h4 class="mb-3" style="font-weight:300;">Room Occupancy</h4>
                            <div style="height:260px;">
                                <canvas id="chartOccupancy" aria-label="Occupancy" role="img"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="card p-4">
                            <h4 class="mb-3" style="font-weight:300;">Booking Analytics</h4>
                            <div style="height:240px;">
                                <canvas id="chartBookings" aria-label="Booking Analytics" role="img"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card p-4">
                            <h4 class="mb-3" style="font-weight:300;">Guest Statistics</h4>
                            <div style="height:240px;">
                                <canvas id="chartGuests" aria-label="Guest Statistics" role="img"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <h4 class="mt-5 mb-3" style="font-weight:300;">Recent Bookings</h4>
                <div class="table-responsive">
                    <table class="table table-modern" id="tableDashboardBookings">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Guest</th>
                                <th>Room</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#B-1021</td>
                                <td>Elena Rossi</td>
                                <td>Deluxe King</td>
                                <td>Jun 14</td>
                                <td>Jun 18</td>
                                <td>$1,880</td>
                                <td><span class="badge rounded-pill"
                                        style="background:var(--gold);color:#fff;">Confirmed</span></td>
                            </tr>
                            <tr>
                                <td>#B-1022</td>
                                <td>David Chen</td>
                                <td>Suite 302</td>
                                <td>Jun 15</td>
                                <td>Jun 19</td>
                                <td>$3,240</td>
                                <td><span class="badge rounded-pill" style="background:#28a745;color:#fff;">Checked
                                        In</span></td>
                            </tr>
                            <tr>
                                <td>#B-1020</td>
                                <td>Amara Patel</td>
                                <td>Standard Twin</td>
                                <td>Jun 12</td>
                                <td>Jun 15</td>
                                <td>$720</td>
                                <td><span class="badge rounded-pill bg-secondary">Completed</span></td>
                            </tr>
                            <tr>
                                <td>#B-1019</td>
                                <td>Thomas Reed</td>
                                <td>Penthouse</td>
                                <td>Jun 18</td>
                                <td>Jun 22</td>
                                <td>$5,600</td>
                                <td><span class="badge rounded-pill"
                                        style="background:var(--gold-deep);color:#fff;">Pending</span></td>
                            </tr>
                            <tr>
                                <td>#B-1018</td>
                                <td>Sofia Okoro</td>
                                <td>Junior Suite</td>
                                <td>Jun 16</td>
                                <td>Jun 20</td>
                                <td>$2,100</td>
                                <td><span class="badge rounded-pill bg-danger">Cancelled</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h4 class="mt-4 mb-3" style="font-weight:300;">Latest Guests</h4>
                <div class="table-responsive">
                    <table class="table table-modern" id="tableDashboardGuests">
                        <thead>
                            <tr>
                                <th>Guest</th>
                                <th>Email</th>
                                <th>Room</th>
                                <th>Country</th>
                                <th>Check In</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Elena Rossi</td>
                                <td>elena@mail.com</td>
                                <td>Deluxe King</td>
                                <td>Italy</td>
                                <td>Jun 14</td>
                            </tr>
                            <tr>
                                <td>David Chen</td>
                                <td>david@mail.com</td>
                                <td>Suite 302</td>
                                <td>USA</td>
                                <td>Jun 15</td>
                            </tr>
                            <tr>
                                <td>Amara Patel</td>
                                <td>amara@mail.com</td>
                                <td>Standard Twin</td>
                                <td>UK</td>
                                <td>Jun 12</td>
                            </tr>
                            <tr>
                                <td>Thomas Reed</td>
                                <td>thomas@mail.com</td>
                                <td>Penthouse</td>
                                <td>Australia</td>
                                <td>Jun 18</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- ROOMS -->
            <section id="rooms" class="section-page" style="display:none;">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                    <h2 class="mb-0">Room Management</h2>
                    <button class="btn btn-gold" onclick="openRoomModal('add')">Add Room</button>
                </div>
                <p class="text-muted mb-3">Manage rooms, categories, amenities, and availability.</p>

                <div class="table-responsive glass p-0" style="border-radius:14px;">
                    <table class="table table-modern mb-0" id="tableRooms">
                        <thead class="sticky-top">
                            <tr>
                                <th>Image</th>
                                <th>Number</th>
                                <th>Type</th>
                                <th>Price</th>
                                <th>Capacity</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="roomsBody"></tbody>
                    </table>
                </div>

                <!-- Room Modal -->
                <div class="modal fade" id="roomModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header border-0 pb-0">
                                <h5 class="modal-title" id="roomModalTitle">Add Room</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                    onclick="closeRoomModal()"></button>
                            </div>
                            <div class="modal-body">
                                <form onsubmit="event.preventDefault(); saveRoom();">
                                    <div class="mb-3">
                                        <label class="form-label small">Room Image</label>
                                        <input type="file" class="form-control" id="roomImage"
                                            accept="image/*" />
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-6"><label class="form-label small">Room Number</label><input
                                                type="text" class="form-control" id="roomNum"
                                                placeholder="201" /></div>
                                        <div class="col-6"><label class="form-label small">Type</label><input
                                                type="text" class="form-control" id="roomType"
                                                placeholder="Deluxe King" /></div>
                                    </div>
                                    <div class="row g-2 mt-1">
                                        <div class="col-6"><label class="form-label small">Price /
                                                Night</label><input type="number" class="form-control"
                                                id="roomPrice" placeholder="320" /></div>
                                        <div class="col-6"><label class="form-label small">Capacity</label><input
                                                type="number" class="form-control" id="roomCap"
                                                placeholder="2" /></div>
                                    </div>
                                    <div class="mb-2 mt-2"><label class="form-label small">Description</label>
                                        <textarea class="form-control" id="roomDesc" rows="2" placeholder="Elegant space with ocean view..."></textarea>
                                    </div>
                                    <div class="mb-3"><label class="form-label small">Status</label>
                                        <select class="form-select" id="roomStatus">
                                            <option>Available</option>
                                            <option>Booked</option>
                                            <option>Maintenance</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-gold w-100">Save Room</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- BOOKINGS -->
            <section id="bookings" class="section-page" style="display:none;">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                    <h2 class="mb-0">Booking Management</h2>
                    <button class="btn btn-gold" onclick="showToast('Booking form opened')">New Booking</button>
                </div>
                <p class="text-muted mb-3">Review, approve, or cancel reservations.</p>
                <div class="table-responsive glass p-0" style="border-radius:14px;">
                    <table class="table table-modern mb-0" id="tableBookings">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Guest</th>
                                <th>Room</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Guests</th>
                                <th>Payment</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="bookingsBody"></tbody>
                    </table>
                </div>
            </section>

            <!-- GUESTS -->
            <section id="guests" class="section-page" style="display:none;">
                <h2 class="mb-1">Guest Management</h2>
                <p class="text-muted mb-4">Guest profiles, history, and preferences.</p>
                <div class="table-responsive glass p-0" style="border-radius:14px;">
                    <table class="table table-modern mb-0" id="tableGuests">
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Country</th>
                                <th>Bookings</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="guestsBody"></tbody>
                    </table>
                </div>
            </section>

            <!-- RESTAURANT MENU -->
            <section id="restaurant-menu" class="section-page" style="display:none;">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                    <h2 class="mb-0">Menu Management</h2>
                    <button class="btn btn-gold" onclick="openMenuModal()">Add Food</button>
                </div>
                <p class="text-muted mb-3">Menu items, categories, pricing, and availability.</p>
                <div class="table-responsive glass p-0" style="border-radius:14px;">
                    <table class="table table-modern mb-0" id="tableMenu">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Food</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Available</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="menuBody"></tbody>
                    </table>
                </div>

                <div class="modal fade" id="menuModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <form class="modal-content" onsubmit="event.preventDefault(); saveMenuItem();">
                            <div class="modal-header border-0 pb-0">
                                <h5 class="modal-title">Add Food</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                    onclick="closeMenuModal()"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-2"><label class="form-label small">Image</label><input
                                        type="file" class="form-control" accept="image/*" id="menuImage" /></div>
                                <div class="row g-2">
                                    <div class="col-6"><label class="form-label small">Name</label><input
                                            type="text" class="form-control" id="menuFood" /></div>
                                    <div class="col-6"><label class="form-label small">Category</label><input
                                            type="text" class="form-control" id="menuCat"
                                            placeholder="Main Course" /></div>
                                </div>
                                <div class="row g-2 mt-1">
                                    <div class="col-6"><label class="form-label small">Price</label><input
                                            type="number" class="form-control" id="menuPrice" /></div>
                                    <div class="col-6"><label class="form-label small">Status</label><select
                                            class="form-select" id="menuStatus">
                                            <option>Available</option>
                                            <option>Not Available</option>
                                        </select></div>
                                </div>
                                <button type="submit" class="btn btn-gold w-100 mt-2">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>

            <!-- SERVICES -->
            <section id="services" class="section-page" style="display:none;">
                <h2 class="mb-3">Services Management</h2>
                <p class="text-muted mb-3">Add, edit, and manage hotel services.</p>
                <div class="row g-3" id="serviceGrid"></div>
                <button class="btn btn-gold mt-3" onclick="addService()">Add Service</button>
            </section>

            <!-- GALLERY -->
            <section id="gallery" class="section-page" style="display:none;">
                <h2 class="mb-1">Gallery</h2>
                <p class="text-muted mb-3">Upload images and manage the visual library.</p>
                <div class="d-flex gap-3 mb-3">
                    <input type="file" class="form-control" id="galleryFile" accept="image/*" />
                    <button class="btn btn-gold" onclick="uploadImage()">Upload</button>
                </div>
                <div class="row g-3" id="galleryGrid"></div>
            </section>

            <!-- BLOG -->
            <section id="blog" class="section-page" style="display:none;">
                <h2 class="mb-1">Blog</h2>
                <p class="text-muted mb-3">Content, categories, and publication.</p>
                <button class="btn btn-gold mb-3" onclick="addBlog()">Add Blog</button>
                <div class="table-responsive glass p-0" style="border-radius:14px;">
                    <table class="table table-modern mb-0" id="tableBlog">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Author</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="blogBody"></tbody>
                    </table>
                </div>
            </section>

            <!-- TESTIMONIALS -->
            <section id="testimonials" class="section-page" style="display:none;">
                <h2 class="mb-3">Testimonials</h2>
                <p class="text-muted mb-3">Guest reviews and ratings.</p>
                <div class="row" id="testimonialsGrid"></div>
            </section>

            <!-- CONTACT MESSAGES -->
            <section id="contact-messages" class="section-page" style="display:none;">
                <h2 class="mb-3">Contact Messages</h2>
                <p class="text-muted mb-3">Inquiries and messages from guests.</p>
                <div id="messagesGrid"></div>
            </section>

            <!-- PAYMENTS -->
            <section id="payments" class="section-page" style="display:none;">
                <h2 class="mb-1">Payments</h2>
                <p class="text-muted mb-3">Invoices, transactions, and revenue.</p>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="card p-3">
                            <h6 class="mb-0 text-muted small">Total Revenue</h6>
                            <h3 class="text-success mb-0">$312,840</h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card p-3">
                            <h6 class="mb-0 text-muted small">Today</h6>
                            <h3 class="mb-0">$8,240</h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card p-3">
                            <h6 class="mb-0 text-muted small">Pending</h6>
                            <h3 class="mb-0">$4,300</h3>
                        </div>
                    </div>
                </div>
                <div class="table-responsive glass p-0" style="border-radius:14px;">
                    <table class="table table-modern mb-0" id="tablePayments">
                        <thead>
                            <tr>
                                <th>Invoice No</th>
                                <th>Guest</th>
                                <th>Room</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="paymentsBody"></tbody>
                    </table>
                </div>
            </section>

            <!-- STAFF -->
            <section id="staff" class="section-page" style="display:none;">
                <h2 class="mb-3">Staff Management</h2>
                <p class="text-muted mb-3">Employees, departments, and attendance.</p>
                <div class="table-responsive glass p-0" style="border-radius:14px;">
                    <table class="table table-modern mb-0" id="tableStaff">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Department</th>
                                <th>Position</th>
                                <th>Attendance</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="staffBody"></tbody>
                    </table>
                </div>
            </section>

            <!-- REPORTS -->
            <section id="reports" class="section-page" style="display:none;">
                <h2 class="mb-3">Reports</h2>
                <p class="text-muted mb-3">Performance metrics and analytics.</p>
                <div class="card p-4">
                    <h5>Monthly Revenue Trend</h5>
                    <canvas id="reportChart" height="200" class="mt-2"></canvas>
                </div>
            </section>

            <!-- SETTINGS -->
            <section id="settings" class="section-page" style="display:none;">
                <h2 class="mb-3">Settings</h2>
                <p class="text-muted mb-3">Hotel details, branding, and preferences.</p>
                <form onsubmit="event.preventDefault(); showToast('Settings saved');">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Hotel Logo URL</label><input
                                class="form-control"
                                value="https://images.unsplash.com/photo-1566073771179-6a718f82852e?q=80&w=200&auto=format" />
                        </div>
                        <div class="col-md-6"><label class="form-label">Hotel Name</label><input class="form-control"
                                value="LuxeStay" /></div>
                    </div>
                    <div class="row g-3 mt-1">
                        <div class="col-md-6"><label class="form-label">Address</label><input class="form-control"
                                value="42 Ocean Drive, Miami Beach" /></div>
                        <div class="col-md-6"><label class="form-label">Phone</label><input class="form-control"
                                value="+1 (305) 555-0199" /></div>
                    </div>
                    <div class="row g-3 mt-1">
                        <div class="col-md-6"><label class="form-label">Email</label><input class="form-control"
                                value="hello@luxestay.com" /></div>
                        <div class="col-md-6"><label class="form-label">Currency</label><input class="form-control"
                                value="USD" /></div>
                    </div>
                    <div class="mt-2"><label class="form-label">Social Media Links</label>
                        <textarea class="form-control" rows="2">Instagram: @luxestay | Facebook: /luxestay</textarea>
                    </div>
                    <div class="mt-3"><button class="btn btn-gold">Save Settings</button></div>
                </form>
            </section>

            <!-- PROFILE -->
            <section id="profile" class="section-page" style="display:none;">
                <h2 class="mb-3">Profile</h2>
                <div class="row g-4">
                    <div class="col-md-4 text-center">
                        <img src="https://i.pravatar.cc/150?img=11" alt="Profile" class="rounded-circle mb-3"
                            width="100" height="100" />
                        <h4>Admin User</h4>
                        <p class="text-muted small">Manager</p>
                    </div>
                    <div class="col-md-8">
                        <form onsubmit="event.preventDefault(); showToast('Profile updated');">
                            <h5>Personal Details</h5>
                            <div class="row g-2 mt-1">
                                <div class="col-6"><label class="form-label small">First Name</label><input
                                        class="form-control" value="Alex" /></div>
                                <div class="col-6"><label class="form-label small">Last Name</label><input
                                        class="form-control" value="Marin" /></div>
                            </div>
                            <div class="mt-2"><label class="form-label small">Email</label><input
                                    class="form-control" value="admin@luxestay.com" /></div>
                            <hr />
                            <h5>Change Password</h5>
                            <div class="row g-2 mt-1">
                                <div class="col-6"><label class="form-label small">New Password</label><input
                                        type="password" class="form-control" /></div>
                                <div class="col-6"><label class="form-label small">Confirm</label><input
                                        type="password" class="form-control" /></div>
                            </div>
                            <button type="submit" class="btn btn-gold mt-3">Save Changes</button>
                        </form>
                    </div>
                </div>
            </section>

        </main>
    </div>

    <!-- Toast -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index:1100;">
        <div id="toast" class="toast-custom p-3 d-none" role="alert" aria-live="assertive"
            aria-atomic="true">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill text-gold fs-5"></i>
                <span id="toastMsg" class="fw-medium small">Success</span>
                <button type="button" class="btn-close btn-close-white ms-auto" onclick="hideToast()"></button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentPage = 'dashboard';

        // Data stores
        const roomsData = [{
                num: '101',
                type: 'Standard Twin',
                price: '180',
                cap: '2',
                status: 'Available',
                desc: 'Bright twin room with garden view.',
                img: 'https://images.unsplash.com/photo-1611892441796-b36674598840?q=80&w=300&fit=crop'
            },
            {
                num: '102',
                type: 'Deluxe King',
                price: '320',
                cap: '2',
                status: 'Booked',
                desc: 'Spacious king with ocean view.',
                img: 'https://images.unsplash.com/photo-1590490360182-c33d57733427?q=80&w=300&fit=crop'
            },
            {
                num: '201',
                type: 'Junior Suite',
                price: '450',
                cap: '3',
                status: 'Available',
                desc: 'Elegant suite with lounge.',
                img: 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?q=80&w=300&fit=crop'
            },
            {
                num: '301',
                type: 'Penthouse',
                price: '920',
                cap: '4',
                status: 'Maintenance',
                desc: 'Premium penthouse with terrace.',
                img: 'https://images.unsplash.com/photo-1582719471384-894fbb16e074?q=80&w=300&fit=crop'
            },
        ];

        const bookingsData = [{
                id: '#B-1021',
                guest: 'Elena Rossi',
                room: 'Deluxe King',
                checkIn: 'Jun 14',
                checkOut: 'Jun 18',
                guests: '2',
                amount: '$1,880',
                method: 'Credit Card',
                status: 'Confirmed'
            },
            {
                id: '#B-1022',
                guest: 'David Chen',
                room: 'Suite 302',
                checkIn: 'Jun 15',
                checkOut: 'Jun 19',
                guests: '2',
                amount: '$3,240',
                method: 'Credit Card',
                status: 'Checked In'
            },
            {
                id: '#B-1019',
                guest: 'Thomas Reed',
                room: 'Penthouse',
                checkIn: 'Jun 18',
                checkOut: 'Jun 22',
                guests: '2',
                amount: '$5,600',
                method: 'Wire',
                status: 'Pending'
            },
        ];

        const guestsData = [{
                name: 'Elena Rossi',
                phone: '+39 333 123456',
                email: 'elena@mail.com',
                country: 'Italy',
                bookings: '3',
                status: 'Active',
                img: 'https://i.pravatar.cc/150?img=5'
            },
            {
                name: 'David Chen',
                phone: '+1 415 5550123',
                email: 'david@mail.com',
                country: 'USA',
                bookings: '7',
                status: 'Active',
                img: 'https://i.pravatar.cc/150?img=3'
            },
            {
                name: 'Amara Patel',
                phone: '+44 7700 900123',
                email: 'amara@mail.com',
                country: 'UK',
                bookings: '2',
                status: 'Active',
                img: 'https://i.pravatar.cc/150?img=9'
            },
            {
                name: 'Thomas Reed',
                phone: '+61 412 345678',
                email: 'thomas@mail.com',
                country: 'Australia',
                bookings: '1',
                status: 'Pending',
                img: 'https://i.pravatar.cc/150?img=15'
            },
        ];

        const menuData = [{
                name: 'Truffle Risotto',
                category: 'Main Course',
                price: '42',
                status: 'Available',
                img: 'https://images.unsplash.com/photo-1476124369491-e7addf5db371?q=80&w=300&fit=crop'
            },
            {
                name: 'Seared Salmon',
                category: 'Main Course',
                price: '38',
                status: 'Available',
                img: 'https://images.unsplash.com/photo-1467003909585-2f8a7270028e?q=80&w=300&fit=crop'
            },
            {
                name: 'Tiramisu',
                category: 'Dessert',
                price: '14',
                status: 'Not Available',
                img: 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?q=80&w=300&fit=crop'
            },
        ];

        const servicesData = [{
                title: 'Spa & Wellness',
                desc: 'Full service spa treatments.'
            },
            {
                title: 'Private Dining',
                desc: 'Exclusive chef-curated experiences.'
            },
            {
                title: 'Concierge',
                desc: '24-hour luxury concierge.'
            },
            {
                title: 'Airport Transfer',
                desc: 'Luxury chauffeur service.'
            },
        ];

        const galleryData = [
            'https://images.unsplash.com/photo-1618773928121-c32242e63f39?q=80&w=400&fit=crop',
            'https://images.unsplash.com/photo-1598928506311-c5bd857b92ed?q=80&w=400&fit=crop',
            'https://images.unsplash.com/photo-1566073771179-6a718f82852e?q=80&w=400&fit=crop',
            'https://images.unsplash.com/photo-1582719471384-894fbb16e074?q=80&w=400&fit=crop',
        ];

        const blogData = [{
                title: 'A Summer Stay in Miami',
                category: 'Lifestyle',
                author: 'Elena Rossi',
                date: 'Jun 01, 2025',
                status: 'Published',
                img: 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=300&fit=crop'
            },
            {
                title: 'The Art of Fine Dining',
                category: 'Food & Drink',
                author: 'Chef Marco',
                date: 'Jun 10, 2025',
                status: 'Draft',
                img: 'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?q=80&w=300&fit=crop'
            },
        ];

        const testimonialsData = [{
                name: 'Elena Rossi',
                text: 'An unforgettable experience — every detail perfect.',
                rating: 5,
                img: 'https://i.pravatar.cc/150?img=5'
            },
            {
                name: 'David Chen',
                text: 'The suite exceeded every expectation.',
                rating: 5,
                img: 'https://i.pravatar.cc/150?img=3'
            },
        ];

        const messagesData = [{
                from: 'Mr. Patel',
                subject: 'Wedding Event Request',
                body: 'We would like to host a small reception on July 10th.',
                time: 'Jun 14'
            },
            {
                from: 'Ms. Rossi',
                subject: 'Special Dietary Request',
                body: 'Could the chef accommodate a vegan menu?',
                time: 'Jun 12'
            },
        ];

        const paymentsData = [{
                invoice: '#INV-204',
                guest: 'Elena Rossi',
                room: 'Deluxe King',
                amount: '$1,880',
                method: 'Credit Card',
                status: 'Paid'
            },
            {
                invoice: '#INV-203',
                guest: 'David Chen',
                room: 'Suite 302',
                amount: '$3,240',
                method: 'Credit Card',
                status: 'Paid'
            },
            {
                invoice: '#INV-202',
                guest: 'Thomas Reed',
                room: 'Penthouse',
                amount: '$5,600',
                method: 'Wire',
                status: 'Pending'
            },
        ];

        const staffData = [{
                name: 'Maria Gomez',
                dept: 'Housekeeping',
                position: 'Supervisor',
                attendance: '98%',
                img: 'https://i.pravatar.cc/150?img=10'
            },
            {
                name: 'James Lee',
                dept: 'Restaurant',
                position: 'Chef',
                attendance: '100%',
                img: 'https://i.pravatar.cc/150?img=12'
            },
            {
                name: 'Sofia Kim',
                dept: 'Concierge',
                position: 'Lead',
                attendance: '95%',
                img: 'https://i.pravatar.cc/150?img=16'
            },
        ];

        // Render functions
        function renderRooms() {
            const body = document.getElementById('roomsBody');
            body.innerHTML = '';
            roomsData.forEach((r, i) => {
                body.insertAdjacentHTML('beforeend', `<tr>
      <td><img src="${r.img}" class="rounded" width="60" height="44" style="object-fit:cover;" alt="" /></td>
      <td>#${r.num}</td><td>${r.type}</td><td>$${r.price}</td><td>${r.cap}</td>
      <td><span class="badge rounded-pill" style="background:${r.status==='Available'?'#28a745':'#c8a86e'};color:#fff;">${r.status}</span></td>
      <td>
        <button class="btn btn-sm btn-outline-secondary me-1" onclick="editRoom(${i})">Edit</button>
        <button class="btn btn-sm btn-outline-danger" onclick="deleteRoom(${i})">Delete</button>
      </td>
    </tr>`);
            });
        }

        function renderBookings() {
            const body = document.getElementById('bookingsBody');
            body.innerHTML = '';
            bookingsData.forEach(b => {
                body.insertAdjacentHTML('beforeend', `<tr>
      <td><strong>${b.id}</strong></td><td>${b.guest}</td><td>${b.room}</td><td>${b.checkIn}</td><td>${b.checkOut}</td><td>${b.guests}</td>
      <td>${b.amount}</td><td><span class="badge rounded-pill" style="background:${b.status==='Confirmed'?'var(--gold)':b.status==='Checked In'?'#28a745':'#888'};color:#fff;">${b.status}</span></td>
      <td>
        <button class="btn btn-sm btn-outline-secondary me-1" onclick="showToast('Booking ${b.id} details')">View</button>
        <button class="btn btn-sm btn-outline-primary me-1" onclick="showToast('Booking ${b.id} edited')">Edit</button>
        <button class="btn btn-sm btn-outline-danger" onclick="deleteBooking('${b.id}')">Cancel</button>
      </td>
    </tr>`);
            });
        }

        function renderGuests() {
            const body = document.getElementById('guestsBody');
            body.innerHTML = '';
            guestsData.forEach(g => {
                body.insertAdjacentHTML('beforeend', `<tr>
      <td><img src="${g.img}" class="rounded-circle" width="36" height="36" alt="" /></td>
      <td><strong>${g.name}</strong></td><td>${g.phone}</td><td>${g.email}</td><td>${g.country}</td><td>${g.bookings}</td>
      <td><span class="badge rounded-pill" style="background:${g.status==='Active'?'#28a745':'#ffc107'};color:#fff;">${g.status}</span></td>
    </tr>`);
            });
        }

        function renderMenu() {
            const body = document.getElementById('menuBody');
            body.innerHTML = '';
            menuData.forEach((m, i) => {
                body.insertAdjacentHTML('beforeend', `<tr>
      <td><img src="${m.img}" class="rounded" width="50" height="36" style="object-fit:cover;" alt="" /></td>
      <td>${m.name}</td><td><span class="badge bg-light text-dark">${m.category}</span></td><td>$${m.price}</td>
      <td><span class="badge rounded-pill" style="background:${m.status==='Available'?'#28a745':'#888'};color:#fff;">${m.status}</span></td>
      <td><button class="btn btn-sm btn-outline-secondary me-1" onclick="showToast('Edit ${m.name}')">Edit</button><button class="btn btn-sm btn-outline-danger" onclick="deleteMenu(${i})">Delete</button></td>
    </tr>`);
            });
        }

        function renderServices() {
            const grid = document.getElementById('serviceGrid');
            grid.innerHTML = '';
            servicesData.forEach((s, i) => {
                grid.insertAdjacentHTML('beforeend', `<div class="col-md-6 col-lg-4">
      <div class="card p-3">
        <h5>${s.title}</h5>
        <p class="text-muted small mb-2">${s.desc}</p>
        <div><button class="btn btn-sm btn-outline-secondary me-1" onclick="editService(${i})">Edit</button><button class="btn btn-sm btn-outline-danger" onclick="deleteService(${i})">Delete</button></div>
      </div>
    </div>`);
            });
        }

        function renderGallery() {
            const grid = document.getElementById('galleryGrid');
            grid.innerHTML = '';
            galleryData.forEach((src, i) => {
                grid.insertAdjacentHTML('beforeend',
                    `<div class="col-6 col-md-3"><div class="card p-1 position-relative"><img src="${src}" class="img-fluid rounded" alt="Gallery" />
    <button class="btn btn-sm btn-outline-danger position-absolute top-0 end-0 m-2" onclick="deleteImage(${i})" aria-label="Delete">×</button></div></div>`
                    );
            });
        }

        function renderBlog() {
            const body = document.getElementById('blogBody');
            body.innerHTML = '';
            blogData.forEach(b => {
                body.insertAdjacentHTML('beforeend', `<tr>
      <td><img src="${b.img}" class="rounded" width="60" height="44" alt="" style="object-fit:cover;" /></td>
      <td><strong>${b.title}</strong></td><td><span class="badge bg-light text-dark">${b.category}</span></td><td>${b.author}</td><td>${b.date}</td>
      <td><span class="badge rounded-pill" style="background:${b.status==='Published'?'#28a745':'#c8a86e'};color:#fff;">${b.status}</span></td>
    </tr>`);
            });
        }

        function renderTestimonials() {
            const grid = document.getElementById('testimonialsGrid');
            grid.innerHTML = '';
            testimonialsData.forEach(t => {
                grid.insertAdjacentHTML('beforeend', `<div class="col-md-6">
      <div class="card p-4 h-100">
        <div class="d-flex align-items-center gap-3 mb-2">
          <img src="${t.img}" class="rounded-circle" width="48" height="48" alt="" />
          <h5 class="mb-0">${t.name}</h5>
        </div>
        <p class="mb-2">"${t.text}"</p>
        <div class="text-gold">${'★'.repeat(t.rating)}</div>
      </div>
    </div>`);
            });
        }

        function renderMessages() {
            const grid = document.getElementById('messagesGrid');
            grid.innerHTML = '';
            messagesData.forEach(m => {
                grid.insertAdjacentHTML('beforeend', `<div class="card p-3 mb-2">
      <div class="d-flex justify-content-between align-items-center mb-1">
        <h6 class="mb-0">${m.subject}</h6>
        <small class="text-muted">${m.time}</small>
      </div>
      <div class="small fw-medium mb-1">From: ${m.from}</div>
      <div class="small text-muted">${m.body}</div>
    </div>`);
            });
        }

        function renderPayments() {
            const body = document.getElementById('paymentsBody');
            body.innerHTML = '';
            paymentsData.forEach(p => {
                body.insertAdjacentHTML('beforeend', `<tr>
      <td><strong>${p.invoice}</strong></td><td>${p.guest}</td><td>${p.room}</td><td>$${p.amount}</td><td>${p.method}</td>
      <td><span class="badge rounded-pill" style="background:${p.status==='Paid'?'#28a745':'#c8a86e'};color:#fff;">${p.status}</span></td>
    </tr>`);
            });
        }

        function renderStaff() {
            const body = document.getElementById('staffBody');
            body.innerHTML = '';
            staffData.forEach(s => {
                body.insertAdjacentHTML('beforeend', `<tr>
      <td><img src="${s.img}" class="rounded-circle me-2" width="36" height="36" alt="" />${s.name}</td>
      <td>${s.dept}</td><td>${s.position}</td><td><span class="badge rounded-pill" style="background:${s.attendance==='100%'?'#28a745':'#c8a86e'};color:#fff;">${s.attendance}</span></td>
      <td><button class="btn btn-sm btn-outline-secondary" onclick="showToast('Staff: ${s.name}')">View</button></td>
    </tr>`);
            });
        }

        function renderAll() {
            renderRooms();
            renderBookings();
            renderGuests();
            renderMenu();
            renderServices();
            renderGallery();
            renderBlog();
            renderTestimonials();
            renderMessages();
            renderPayments();
            renderStaff();
        }

        // Navigation & page
        function showSection(id) {
            document.querySelectorAll('.section-page').forEach(s => s.style.display = 'none');
            document.getElementById(id).style.display = 'block';
            document.querySelectorAll('.nav-link').forEach(a => a.classList.remove('active'));
            const navLink = document.querySelector('.nav-link[data-page="' + id + '"]');
            if (navLink) navLink.classList.add('active');
            currentPage = id;
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
            // Breadcrumb update
            const bread = document.getElementById('breadcrumb');
            if (bread) {
                let label = id.replace(/-/g, ' ');
                label = label.replace(/\b\w/g, l => l.toUpperCase());
                bread.innerHTML =
                    `<li class="breadcrumb-item"><a href="#" onclick="showSection('dashboard')">Dashboard</a></li><li class="breadcrumb-item active">${label}</li>`;
            }
            // Render tables if needed
            if (id === 'rooms') renderRooms();
            if (id === 'bookings') renderBookings();
            if (id === 'guests') renderGuests();
            if (id === 'restaurant-menu') renderMenu();
            if (id === 'services') renderServices();
            if (id === 'gallery') renderGallery();
            if (id === 'blog') renderBlog();
            if (id === 'testimonials') renderTestimonials();
            if (id === 'contact-messages') renderMessages();
            if (id === 'payments') renderPayments();
            if (id === 'staff') renderStaff();
            if (id === 'dashboard') renderBookings();
            renderGuests();
        }

        // Sidebar
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('collapsed');
        }

        // Theme
        function toggleTheme() {
            const html = document.documentElement;
            if (html.getAttribute('data-bs-theme') === 'dark') {
                html.setAttribute('data-bs-theme', 'light');
                document.getElementById('themeIcon').className = 'bi bi-moon-stars';
            } else {
                html.setAttribute('data-bs-theme', 'dark');
                document.getElementById('themeIcon').className = 'bi bi-sun-fill';
            }
        }

        // Search filter (simple)
        function applySearch() {
            const q = (document.getElementById('searchInput').value || '').toLowerCase();
            if (q.length === 0) {
                renderAll();
                return;
            }
            // Filter rooms
            const rooms = roomsData.filter(r => r.num.toLowerCase().includes(q) || r.type.toLowerCase().includes(q));
            const b = document.getElementById('roomsBody');
            b.innerHTML = '';
            rooms.forEach(r => {
                b.insertAdjacentHTML('beforeend',
                    `<tr><td><img src="${r.img}" class="rounded" width="60" height="44" style="object-fit:cover;" alt="" /></td><td>#${r.num}</td><td>${r.type}</td><td>$${r.price}</td><td>${r.cap}</td><td><span class="badge rounded-pill" style="background:${r.status==='Available'?'#28a745':'#c8a86e'};color:#fff;">${r.status}</span></td><td><button class="btn btn-sm btn-outline-secondary" onclick="showToast('Search result')">Edit</button></td></tr>`
                    );
            });
        }

        // Toast
        function showToast(msg) {
            const t = document.getElementById('toast');
            const m = document.getElementById('toastMsg');
            m.textContent = msg;
            t.classList.remove('d-none');
            setTimeout(hideToast, 3000);
        }

        function hideToast() {
            document.getElementById('toast').classList.add('d-none');
        }

        function showLoginToast() {
            showToast('Welcome back');
        }

        // Modal helpers
        function openRoomModal(mode) {
            document.getElementById('roomModalTitle').textContent = mode === 'add' ? 'Add Room' : 'Edit Room';
            document.getElementById('roomModal').classList.add('show');
            document.getElementById('roomModal').style.display = 'block';
            document.body.classList.add('modal-open');
            document.body.insertAdjacentHTML('beforeend', '<div class="modal-backdrop fade show"></div>');
        }

        function closeRoomModal() {
            document.getElementById('roomModal').classList.remove('show');
            document.getElementById('roomModal').style.display = 'none';
            document.body.classList.remove('modal-open');
            const backdrop = document.querySelector('.modal-backdrop');
            if (backdrop) backdrop.remove();
        }

        function saveRoom() {
            const num = document.getElementById('roomNum').value || 'New';
            const type = document.getElementById('roomType').value || 'Standard';
            const price = document.getElementById('roomPrice').value || '0';
            const cap = document.getElementById('roomCap').value || '2';
            const status = document.getElementById('roomStatus').value;
            const desc = document.getElementById('roomDesc').value;
            roomsData.push({
                num: type + ' ' + num,
                type: type,
                price: price,
                cap: cap,
                status: status,
                desc: desc,
                img: 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?q=80&w=300&fit=crop'
            });
            closeRoomModal();
            renderRooms();
            showToast('Room saved');
        }

        function openMenuModal() {
            document.getElementById('menuModal').classList.add('show');
            document.getElementById('menuModal').style.display = 'block';
            document.body.classList.add('modal-open');
            document.body.insertAdjacentHTML('beforeend', '<div class="modal-backdrop fade show"></div>');
        }

        function closeMenuModal() {
            document.getElementById('menuModal').classList.remove('show');
            document.getElementById('menuModal').style.display = 'none';
            document.body.classList.remove('modal-open');
            const backdrop = document.querySelector('.modal-backdrop');
            if (backdrop) backdrop.remove();
        }

        function saveMenuItem() {
            const name = document.getElementById('menuFood').value || 'New Item';
            const cat = document.getElementById('menuCat').value || 'Category';
            const price = document.getElementById('menuPrice').value || '0';
            const status = document.getElementById('menuStatus').value;
            menuData.push({
                name: name,
                category: cat,
                price: price,
                status: status,
                img: 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?q=80&w=300&fit=crop'
            });
            closeMenuModal();
            renderMenu();
            showToast('Menu item saved');
        }

        function editRoom(i) {
            const r = roomsData[i];
            openRoomModal('edit');
            document.getElementById('roomNum').value = r.num;
            document.getElementById('roomType').value = r.type;
            document.getElementById('roomPrice').value = r.price;
            document.getElementById('roomCap').value = r.cap;
            document.getElementById('roomStatus').value = r.status;
            document.getElementById('roomDesc').value = r.desc;
            showToast('Editing room ' + r.num);
        }

        function deleteRoom(i) {
            roomsData.splice(i, 1);
            renderRooms();
            showToast('Room deleted');
        }

        function deleteBooking(id) {
            const idx = bookingsData.findIndex(b => b.id === id);
            if (idx >= 0) {
                bookingsData.splice(idx, 1);
                renderBookings();
                showToast('Booking cancelled');
            }
        }

        function deleteMenu(i) {
            menuData.splice(i, 1);
            renderMenu();
            showToast('Menu item deleted');
        }

        function deleteImage(i) {
            galleryData.splice(i, 1);
            renderGallery();
            showToast('Image deleted');
        }

        function addService() {
            const title = prompt('Service title?') || 'New Service';
            const desc = prompt('Service description?') || 'Luxury service description.';
            servicesData.push({
                title: title,
                desc: desc
            });
            renderServices();
            showToast('Service added');
        }

        function editService(i) {
            const title = prompt('Edit title:', servicesData[i].title);
            if (title) {
                servicesData[i].title = title;
                servicesData[i].desc = prompt('Edit description:', servicesData[i].desc);
                renderServices();
                showToast('Service updated');
            }
        }

        function deleteService(i) {
            servicesData.splice(i, 1);
            renderServices();
            showToast('Service deleted');
        }

        function uploadImage() {
            const file = document.getElementById('galleryFile').files[0];
            if (!file) return;
            const url = 'https://images.unsplash.com/photo-1566073771179-6a718f82852e?q=80&w=400&fit=crop';
            galleryData.push(url);
            renderGallery();
            showToast('Image uploaded');
            document.getElementById('galleryFile').value = '';
        }

        function addBlog() {
            blogData.push({
                title: 'New Blog',
                category: 'Lifestyle',
                author: 'Admin',
                date: 'Jun 20, 2025',
                status: 'Draft',
                img: 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=300&fit=crop'
            });
            renderBlog();
            showToast('Blog added');
        }

        // Chart initialization
        function initCharts() {
            const ctxRev = document.getElementById('chartRevenue');
            if (ctxRev) {
                new Chart(ctxRev, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                        datasets: [{
                            label: 'Revenue ($)',
                            data: [24000, 38000, 42000, 58000, 72000, 84320],
                            borderColor: '#c8a86e',
                            backgroundColor: 'rgba(200,168,110,.1)',
                            tension: .4,
                            fill: true,
                            pointBackgroundColor: '#fff',
                            pointBorderColor: '#c8a86e'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }
            const ctxOcc = document.getElementById('chartOccupancy');
            if (ctxOcc) {
                new Chart(ctxOcc, {
                    type: 'doughnut',
                    data: {
                        labels: ['Booked', 'Available', 'Maintenance'],
                        datasets: [{
                            data: [67, 33, 0],
                            backgroundColor: ['#c8a86e', '#28a745', '#888'],
                            borderColor: '#fff',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            }
            const ctxBook = document.getElementById('chartBookings');
            if (ctxBook) {
                new Chart(ctxBook, {
                    type: 'bar',
                    data: {
                        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                        datasets: [{
                            label: 'Bookings',
                            data: [3, 5, 4, 7, 6, 9, 8],
                            backgroundColor: '#c8a86e',
                            borderRadius: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }
            const ctxGuest = document.getElementById('chartGuests');
            if (ctxGuest) {
                new Chart(ctxGuest, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                        datasets: [{
                            label: 'Guests',
                            data: [180, 240, 210, 280, 320, 312],
                            borderColor: '#28a745',
                            tension: .4,
                            fill: false,
                            pointBackgroundColor: '#28a745'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }
            const ctxReport = document.getElementById('reportChart');
            if (ctxReport) {
                new Chart(ctxReport, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                        datasets: [{
                            label: 'Revenue',
                            data: [24000, 38000, 42000, 58000, 72000, 84320],
                            borderColor: '#c8a86e',
                            tension: .4,
                            fill: true,
                            backgroundColor: 'rgba(200,168,110,.15)'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false
                    }
                });
            }
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', () => {
            renderAll();
            initCharts();
            showSection('dashboard');
        });
    </script>
</body>

</html>
