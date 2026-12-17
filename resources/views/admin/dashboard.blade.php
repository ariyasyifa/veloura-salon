@extends('layouts.admin')

@section('title', 'Dashboard | Veloura')

@section('content')
<style>
    .dashboard-title {
        color: #633b4c;
        font-weight: 700;
        letter-spacing: -0.5px;
    }

    .dashboard-subtitle {
        color: #927b83;
        font-size: 14px;
    }

    .welcome-panel {
        background: linear-gradient(120deg, #633b4c, #85566a);
        color: white;
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 25px;
    }

    .welcome-panel p {
        color: #f1e4e9;
        margin-bottom: 0;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #f0e3e7;
        border-radius: 15px;
        padding: 23px;
        height: 100%;
        transition: .2s;
    }

    .stat-card:hover {
        border-color: #d9b2c0;
        transform: translateY(-3px);
    }

    .stat-label {
        color: #927b83;
        font-size: 14px;
    }

    .stat-number {
        color: #633b4c;
        font-size: 30px;
        font-weight: 700;
        margin: 10px 0 4px;
    }

    .stat-line {
        width: 35px;
        height: 3px;
        background: #c58da1;
        border-radius: 5px;
        margin-bottom: 18px;
    }

    .content-panel {
        background: white;
        border: 1px solid #f0e3e7;
        border-radius: 15px;
        padding: 24px;
        height: 100%;
    }

    .panel-title {
        color: #633b4c;
        font-weight: 700;
        font-size: 17px;
    }

    .quick-link {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 0;
        color: #633b4c;
        text-decoration: none;
        border-bottom: 1px solid #f3e9ec;
    }

    .quick-link:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .quick-link:hover {
        color: #b76e88;
    }

    .quick-link small {
        display: block;
        color: #927b83;
        margin-top: 4px;
    }

    .link-arrow {
        color: #b76e88;
        font-size: 20px;
    }

    .brand-note {
        background: #fff7f9;
        border-radius: 12px;
        padding: 20px;
        color: #633b4c;
    }
</style>

<div class="mb-4">
    <h2 class="dashboard-title">Dashboard</h2>
    <p class="dashboard-subtitle mb-0">
        Ringkasan dan pengelolaan Veloura Salon Kecantikan.
    </p>
</div>

<div class="welcome-panel">
    <div class="row align-items-center">
        <div class="col-md-9">
            <p class="small mb-2">PANEL ADMINISTRATOR</p>
            <h3 class="fw-bold mb-2">Selamat Datang di Veloura</h3>
            <p>Kelola operasional salon dengan mudah melalui satu dashboard.</p>
        </div>
        <div class="col-md-3 text-md-end mt-3 mt-md-0">
            <span style="font-size:13px; letter-spacing:2px;">
                VELOURA
            </span>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-line"></div>
            <div class="stat-label">Total Pelanggan</div>
            <h3 class="stat-number">{{ $totalPelanggan }}</h3>
            <small class="text-secondary">Pelanggan terdaftar</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-line"></div>
            <div class="stat-label">Total Pegawai</div>
            <h3 class="stat-number">{{ $totalPegawai }}</h3>
            <small class="text-secondary">Pegawai salon</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-line"></div>
            <div class="stat-label">Total Booking</div>
            <h3 class="stat-number">{{ $totalBooking }}</h3>
            <small class="text-secondary">Booking pelanggan</small>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="content-panel">
            <h5 class="panel-title">Menu Pengelolaan</h5>
            <p class="dashboard-subtitle">
                Akses cepat ke data salon.
            </p>

            <a href="{{ route('admin.layanan') }}" class="quick-link">
                <span>
                    <strong>Data Layanan</strong>
                    <small>Kelola nama layanan, harga, dan durasi</small>
                </span>
                <span class="link-arrow">›</span>
            </a>

            <a href="{{ route('admin.pelanggan') }}" class="quick-link">
                <span>
                    <strong>Data Pelanggan</strong>
                    <small>Lihat informasi pelanggan</small>
                </span>
                <span class="link-arrow">›</span>
            </a>

            <a href="{{ route('admin.pegawai') }}" class="quick-link">
                <span>
                    <strong>Data Pegawai</strong>
                    <small>Kelola data pegawai salon</small>
                </span>
                <span class="link-arrow">›</span>
            </a>

            <a href="{{ route('admin.booking') }}" class="quick-link">
                <span>
                    <strong>Data Booking</strong>
                    <small>Kelola pemesanan pelanggan</small>
                </span>
                <span class="link-arrow">›</span>
            </a>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="content-panel">
            <h5 class="panel-title">Informasi Salon</h5>
            <p class="dashboard-subtitle">
                Ringkas, rapi, dan mudah dikelola.
            </p>

            <div class="brand-note mt-3">
                <div class="small mb-2"
                     style="letter-spacing:1.5px; color:#98717f;">
                    OUR PHILOSOPHY
                </div>
                <h5 class="fw-bold">Beauty in Every Detail</h5>
                <p class="mb-0 small">
                    Veloura menghadirkan pengalaman perawatan
                    kecantikan dengan pelayanan yang nyaman
                    dan berkualitas.
                </p>
            </div>

            <a href="{{ route('admin.jadwal') }}" class="quick-link">
                <span>
                    <strong>Jadwal Pegawai</strong>
                    <small>Periksa jadwal kerja</small>
                </span>
                <span class="link-arrow">›</span>
            </a>

            <a href="{{ route('admin.laporan') }}" class="quick-link">
                <span>
                    <strong>Laporan Pendapatan</strong>
                    <small>Lihat laporan keuangan</small>
                </span>
                <span class="link-arrow">›</span>
            </a>
        </div>
    </div>
</div>
@endsection
```