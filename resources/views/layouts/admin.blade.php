<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Veloura')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --wine: #704653;
            --wine-dark: #573541;
            --rose: #b67b89;
            --cream: #faf6f2;
            --white: #ffffff;
            --text: #49383e;
            --muted: #9a858a;
            --border: #eee4e1;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--cream);
            color: var(--text);
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 14px;
        }

        .admin-layout {
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 255px;
            min-height: 100vh;
            flex-shrink: 0;
            background: var(--white);
            border-right: 1px solid var(--border);
            padding: 28px 18px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 30px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 28px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--wine);
            color: white;
            font-size: 22px;
        }

        .brand-name {
            color: var(--wine);
            font-size: 22px;
            font-weight: 750;
            letter-spacing: 2px;
            margin: 0;
        }

        .brand-subtitle {
            font-size: 9px;
            color: var(--muted);
            letter-spacing: 1.2px;
            margin-top: 3px;
        }

        .menu-label {
            color: #b3a0a4;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 0 12px;
            margin: 22px 0 12px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #78656b;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 11px;
            margin-bottom: 5px;
            font-size: 13px;
            transition: all .2s ease;
        }

        .sidebar a i {
            font-size: 17px;
            width: 21px;
            text-align: center;
        }

        .sidebar a:hover {
            background: #f8efef;
            color: var(--wine);
        }

        .sidebar a.active {
            background: var(--wine);
            color: white;
            box-shadow: 0 5px 14px rgba(112, 70, 83, .15);
        }

        .sidebar-bottom {
            margin-top: 35px;
            padding: 15px 12px;
            border-radius: 12px;
            background: #faf2f1;
            color: var(--wine);
        }

        .sidebar-bottom p {
            margin: 5px 0 0;
            font-size: 11px;
            color: var(--muted);
        }

        /* MAIN CONTENT */
        .main-area {
            min-width: 0;
            flex: 1;
        }

        .topbar {
            min-height: 78px;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 32px;
        }

        .page-heading {
            color: var(--wine-dark);
            font-size: 19px;
            font-weight: 700;
            margin: 0;
        }

        .page-subheading {
            color: var(--muted);
            font-size: 12px;
            margin-top: 5px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-icon {
            width: 39px;
            height: 39px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--wine);
            background: #f1e2e3;
            font-size: 18px;
        }

        .profile-name {
            font-size: 12px;
            font-weight: 700;
            color: var(--wine-dark);
        }

        .profile-role {
            font-size: 10px;
            color: var(--muted);
            margin-top: 3px;
        }

        .content-area {
            padding: 30px 32px;
        }

        .content-area h2 {
            color: var(--wine-dark);
            font-size: 23px;
        }

        .card {
            border: 1px solid var(--border) !important;
            border-radius: 16px !important;
            box-shadow: 0 5px 20px rgba(80, 51, 59, .035) !important;
        }

        .btn-primary {
            background: var(--wine);
            border-color: var(--wine);
        }

        .btn-primary:hover {
            background: var(--wine-dark);
            border-color: var(--wine-dark);
        }

        .table thead th {
            background: #faf2f1;
            color: var(--wine);
            font-size: 12px;
            font-weight: 650;
            border-bottom: 0;
            padding: 14px;
        }

        .table tbody td {
            padding: 14px;
            color: var(--text);
            font-size: 13px;
        }

        .form-control, .form-select {
            border-color: #e9dedd;
            border-radius: 9px;
            padding: 10px 12px;
            font-size: 13px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--rose);
            box-shadow: 0 0 0 3px rgba(182, 123, 137, .13);
        }

        .btn {
            border-radius: 9px;
        }

        @media (max-width: 767px) {
            .admin-layout {
                display: block !important;
            }

            .sidebar {
                width: 100%;
                min-height: auto;
                padding: 18px 15px;
                border-right: 0;
                border-bottom: 1px solid var(--border);
            }

            .brand {
                padding-bottom: 16px;
                margin-bottom: 15px;
            }

            .menu-label {
                margin-top: 14px;
            }

            .sidebar a {
                display: inline-flex;
                margin-right: 3px;
                padding: 10px;
            }

            .sidebar-bottom {
                display: none;
            }

            .topbar {
                padding: 16px;
            }

            .content-area {
                padding: 20px 14px;
            }

            .profile-details {
                display: none;
            }
        }
    </style>
</head>

<body>
<div class="admin-layout d-flex">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-flower1"></i>
            </div>
            <div>
                <h1 class="brand-name">VELOURA</h1>
                <div class="brand-subtitle">BEAUTY SALON</div>
            </div>
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.layanan') }}"
           class="{{ request()->routeIs('admin.layanan*') ? 'active' : '' }}">
            <i class="bi bi-scissors"></i>
            <span>Data Layanan</span>
        </a>

        <a href="{{ route('admin.pelanggan') }}"
           class="{{ request()->routeIs('admin.pelanggan*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Data Pelanggan</span>
        </a>

        <a href="{{ route('admin.pegawai') }}"
           class="{{ request()->routeIs('admin.pegawai*') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i>
            <span>Data Pegawai</span>
        </a>

        <a href="{{ route('admin.booking') }}"
           class="{{ request()->routeIs('admin.booking*') ? 'active' : '' }}">
            <i class="bi bi-calendar2-check"></i>
            <span>Data Booking</span>
        </a>

        <a href="{{ route('admin.jadwal') }}"
           class="{{ request()->routeIs('admin.jadwal*') ? 'active' : '' }}">
            <i class="bi bi-clock"></i>
            <span>Jadwal Pegawai</span>
        </a>

        <a href="{{ route('admin.laporan') }}"
           class="{{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line"></i>
            <span>Laporan Pendapatan</span>
        </a>

        <div class="menu-label">LAINNYA</div>

        <a href="{{ route('home') }}">
            <i class="bi bi-globe2"></i>
            <span>Halaman Utama</span>
        </a>

        <div class="sidebar-bottom">
            <i class="bi bi-stars"></i>
            <strong class="ms-1">Beauty in every detail</strong>
            <p>Veloura Salon Management</p>
        </div>
    </aside>

    <div class="main-area">
        <header class="topbar">
            <div>
                <h2 class="page-heading">Veloura Admin</h2>
                <div class="page-subheading">
                    Kelola salon dengan lebih mudah dan nyaman.
                </div>
            </div>

            <div class="admin-profile">
                <div class="profile-icon">
                    <i class="bi bi-person"></i>
                </div>
                <div class="profile-details">
                    <div class="profile-name">Administrator</div>
                    <div class="profile-role">Salon Management</div>
                </div>
            </div>
        </header>

        <main class="content-area">
            @yield('content')
        </main>
    </div>

</div>
</body>
</html>