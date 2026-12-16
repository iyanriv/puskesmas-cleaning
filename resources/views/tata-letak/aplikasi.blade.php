<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        /* ===== SIKAP BERSIH — BRAND CSS VARIABLES ===== */
        :root {
            --brand-primary:       #31999E;
            --brand-primary-hover: #267A7E;
            --brand-primary-dark:  #205F63;
            --brand-light:         #E6F4F3;
            --brand-pale:          #F3FAF9;
            --color-background:    #F7F9FB;
            --color-surface:       #FFFFFF;
            --color-border:        #DFE7EF;
            --color-text:          #263746;
            --color-text-muted:    #64748B;
            --color-accent:        #F2B65D;
            --color-success:       #27845A;
            --color-warning:       #B7791F;
            --color-danger:        #C24141;

            /* Override Bootstrap $primary & $success → teal */
            --bs-primary:          #31999E;
            --bs-primary-rgb:      49, 153, 158;
            --bs-success:          #31999E;
            --bs-success-rgb:      49, 153, 158;
        }

        /* ===== BOOTSTRAP CLASS OVERRIDE: success → teal ===== */
        /* text-success */
        .text-success { color: var(--brand-primary) !important; }
        /* bg-success */
        .bg-success   { background-color: var(--brand-primary) !important; }
        /* btn-success */
        .btn-success {
            background-color: var(--brand-primary) !important;
            border-color: var(--brand-primary) !important;
            color: #fff !important;
        }
        .btn-success:hover, .btn-success:focus {
            background-color: var(--brand-primary-hover) !important;
            border-color: var(--brand-primary-hover) !important;
        }
        /* btn-outline-success */
        .btn-outline-success {
            color: var(--brand-primary) !important;
            border-color: var(--brand-primary) !important;
        }
        .btn-outline-success:hover {
            background-color: var(--brand-primary) !important;
            color: #fff !important;
        }
        /* bg-success-subtle */
        .bg-success-subtle {
            background-color: var(--brand-light) !important;
        }
        /* text-success inside bg-success-subtle */
        .bg-success-subtle .text-success { color: var(--brand-primary-dark) !important; }
        /* border-success */
        .border-success { border-color: var(--brand-primary) !important; }
        .border-success-subtle { border-color: #C8E9E8 !important; }
        /* progress bar */
        .progress-bar.bg-success { background-color: var(--brand-primary) !important; }
        /* badge bg-success */
        .badge.bg-success { background-color: var(--brand-primary) !important; }
        /* spinner */
        .spinner-border.text-success { color: var(--brand-primary) !important; }
        /* accent-color checkbox/radio */
        input[type="checkbox"], input[type="radio"] { accent-color: var(--brand-primary); }
        /* #12a65a hardcoded override via CSS variable binding — 
           handled per-component below for inline styles using old hex */
    </style>
    <title>SIKAP Bersih | Sistem Informasi Kebersihan dan Penilaian</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-sikapbersih.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-sikapbersih.png') }}">
    <meta name="description" content="SIKAP Bersih — Sistem Informasi Kebersihan dan Penilaian berbasis web untuk monitoring aktivitas kebersihan, penilaian kinerja Cleaning Service, dan pelaporan di Puskesmas Cempaka Putih.">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    @stack('styles')
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: var(--color-background); color: var(--color-text); }

        /* ================================================
           SIDEBAR LAYOUT (Admin, Supervisor, Gudang)
           ================================================ */
        .sidebar-layout .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
            z-index: 1040;
            transition: transform 0.3s ease;
            background-color: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.03);
        }
        .sidebar-header { padding: 1.25rem 1.5rem; }
        .sidebar-body { flex: 1; overflow-y: auto; padding: 1rem 0.75rem; }
        .sidebar-footer { padding: 1.25rem 1.5rem; background-color: #fcfcfc; }
        
        .sidebar-nav .nav-item { margin-bottom: 0.25rem; }
        .sidebar-nav .nav-link {
            color: #4b5563;
            padding: 0.75rem 1rem;
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.2s;
            display: flex; align-items: center;
        }
        .sidebar-nav .nav-link i { font-size: 1.1rem; margin-right: 0.75rem; width: 20px; text-align: center; }
        .sidebar-nav .nav-link:hover {
            background-color: var(--brand-pale);
            color: var(--brand-primary);
        }
        .sidebar-nav .nav-link.active {
            background-color: var(--brand-light);
            color: var(--brand-primary);
            font-weight: 600;
        }
        .sidebar-nav .nav-link.parent-active {
            background-color: var(--brand-pale);
            color: var(--brand-primary);
            font-weight: 600;
        }
        .sidebar-nav .nav-link .sidebar-chevron {
            margin-left: auto;
            margin-right: 0;
            width: auto;
            font-size: 0.8rem;
            transition: transform 0.2s ease;
        }
        .sidebar-nav .nav-link[aria-expanded="true"] .sidebar-chevron {
            transform: rotate(180deg);
        }
        .sidebar-collapse {
            display: grid;
            grid-template-rows: 0fr;
            transition: grid-template-rows 0.22s ease;
        }
        .sidebar-collapse.show {
            grid-template-rows: 1fr;
        }
        .sidebar-collapse-inner {
            overflow: hidden;
        }
        .sidebar-submenu {
            list-style: none;
            padding: 0.2rem 0 0.25rem 0.75rem;
            margin: 0.15rem 0 0.25rem 1.25rem;
            border-left: 2px solid #e2e8f0;
        }
        .sidebar-submenu .nav-item {
            margin-bottom: 0.15rem;
        }
        .sidebar-submenu .nav-link {
            padding: 0.5rem 0.85rem;
            font-size: 0.88rem;
            border-radius: 10px;
        }
        .sidebar-submenu .nav-link i {
            font-size: 0.95rem;
            margin-right: 0.6rem;
            width: 18px;
        }
        .sidebar-section-label {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #94a3b8;
            padding: 0.75rem 1rem 0.3rem;
            list-style: none;
        }
        
        .main-content-wrapper {
            margin-left: 260px;
            min-height: 100vh;
        }
        
        .mobile-header {
            display: none;
            padding: 0.75rem 1rem;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
            background-color: white;
        }
        
        .avatar-sm { width: 38px; height: 38px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; background-color: var(--brand-light); color: var(--brand-primary); flex-shrink: 0; }
        .sidebar-overlay { display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.4); z-index: 1030; backdrop-filter: blur(2px); }

        /* Responsive Sidebar */
        @media (max-width: 991.98px) {
            .sidebar-layout .sidebar { transform: translateX(-100%); }
            .sidebar-layout .sidebar.show { transform: translateX(0); }
            .sidebar-overlay.show { display: block; }
            .main-content-wrapper { margin-left: 0; }
            .mobile-header { display: flex !important; }
        }

        /* ================================================
           CONTAINER TABEL & STICKY HEADER
           ================================================ */
        .table-scroll-container {
            max-height: 60vh;
            overflow-y: auto;
            overflow-x: auto;
            position: relative;
        }
        .table-scroll-container thead th {
            position: sticky;
            top: 0;
            z-index: 5;
            background-color: #f8f9fa;
            box-shadow: inset 0 -1px 0 #dee2e6;
        }
        .table-scroll-container::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .table-scroll-container::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 4px;
        }
        .table-scroll-container::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        .table-scroll-container::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* ================================================
           CONTRAST & ICON BUBBLE UTILITIES
           ================================================ */
        .bg-white.bg-opacity-10, 
        .bg-white.bg-opacity-15, 
        .bg-white.bg-opacity-20, 
        .bg-white.bg-opacity-25 {
            background-color: rgba(255, 255, 255, 0.18) !important;
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.28) !important;
        }

        .bg-warning.bg-opacity-10, 
        .bg-warning.bg-opacity-15, 
        .bg-warning.bg-opacity-20 {
            background-color: rgba(245, 158, 11, 0.15) !important;
            color: #d97706 !important;
        }

        .bg-danger.bg-opacity-10, 
        .bg-danger.bg-opacity-15 {
            background-color: rgba(239, 68, 68, 0.12) !important;
            color: #dc2626 !important;
        }

        .bg-success.bg-opacity-10, 
        .bg-success.bg-opacity-15 {
            background-color: rgba(16, 185, 129, 0.12) !important;
            color: #059669 !important;
        }

        .bg-primary.bg-opacity-10, 
        .bg-primary.bg-opacity-15 {
            background-color: rgba(59, 130, 246, 0.12) !important;
            color: #2563eb !important;
        }

        .bg-info.bg-opacity-10, 
        .bg-info.bg-opacity-15 {
            background-color: rgba(6, 182, 212, 0.12) !important;
            color: #0891b2 !important;
        }

        /* ================================================
           MOBILE CONTAINER (CS & Mobile UI)
           ================================================ */
        .mobile-container {
            margin: 0 auto;
            background-color: #f7f9fa;
            min-height: 100vh;
            position: relative;
            padding-bottom: 90px;
            overflow-x: hidden;
        }
        @media (min-width: 992px) {
            .mobile-container { max-width: 100%; box-shadow: none; padding-bottom: 2rem; }
        }
        @media (min-width: 768px) and (max-width: 991.98px) {
            .mobile-container { max-width: 720px; box-shadow: 0 0 20px rgba(0,0,0,0.05); }
        }
        @media (max-width: 767.98px) {
            .mobile-container { max-width: 100%; box-shadow: none; }
        }

        .header-section {  
            background: linear-gradient(135deg, #31999E 0%, #267A7E 50%, #205F63 100%);
            padding: 2rem 1.5rem 4rem 1.5rem;
            color: white;
        }
        @media (min-width: 992px) {
            .header-section {   border-radius: 0 0 40px 40px; padding: 2.5rem 3rem 5rem 3rem; }
        }
        @media (max-width: 991.98px) {
            .header-section {   border-radius: 0 0 30px 30px; }
        }

        .overlap-menu {
            margin-top: -3.5rem;
            background-color: white;
            border-radius: 24px;
            padding: 1.5rem;
            box-shadow: 0 8px 24px rgba(0,0,0,0.04);
            position: relative;
            z-index: 10;
            margin-left: 1.5rem;
            margin-right: 1.5rem;
        }
        @media (min-width: 992px) {
            .overlap-menu { margin-left: 3rem; margin-right: 3rem; padding: 2rem; }
        }

        .bottom-nav {
            position: fixed; bottom: 0; left: 50%; transform: translateX(-50%);
            width: 100%; max-width: 100%;
            background-color: white;
            display: flex; justify-content: space-between;
            padding: 0.6rem 0.5rem;
            border-top: 1px solid #f0f0f0;
            z-index: 1050;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.05);
        }
        @media (min-width: 992px) {
            .bottom-nav { display: none !important; }
        }
        .bottom-nav .nav-item {
            display: flex; flex-direction: column; align-items: center;
            flex: 1;
            text-decoration: none; color: #888;
            font-size: 0.7rem; font-weight: 500;
            padding: 0.4rem 0; border-radius: 12px;
            transition: all 0.2s ease;
            position: relative;
        }
        .bottom-nav .nav-item.active { color: var(--brand-primary); background-color: var(--brand-light); }
        .bottom-nav .nav-item i { font-size: 1.3rem; margin-bottom: 0.2rem; }
        
        .has-bottom-nav { padding-bottom: 90px !important; }
        @media (min-width: 992px) { .has-bottom-nav { padding-bottom: 2rem !important; } }
    </style>
</head>
<body>
    <div id="app">
        @php
            $isLoginPage = request()->routeIs('login');
            $isCsUser = auth()->check() && in_array(auth()->user()->peran->nama_peran ?? '', ['cs', 'pj_lantai']);
            $isMobileUI = request()->routeIs('dasbor.cs', 'barang.katalog', 'barang.keranjang', 'barang.ajukan', 'sampah.buat')
                || ($isCsUser && request()->routeIs('tugas-mingguan.*', 'operan.*', 'sampah.rekapan'));
            $showBottomNav = $isCsUser && $isMobileUI;
            $useSidebar = auth()->check() && !$isMobileUI && !$isLoginPage;
        @endphp

        @if($useSidebar)
            {{-- ==========================================
                 LAYOUT SIDEBAR (Admin, Supervisor, Gudang)
                 ========================================== --}}
            <div class="sidebar-layout d-flex">
                <!-- Overlay for Mobile -->
                <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

                <!-- Sidebar -->
                <nav class="sidebar border-end" id="sidebar">
                    <div class="sidebar-header border-bottom">
                        <a class="text-decoration-none fw-bold d-flex align-items-center" href="{{ auth()->user()->ruteDasbor() }}" style="color: var(--brand-primary); font-size: 1.1rem;">
                            <img src="{{ asset('images/logo-sikapbersih.png') }}" alt="Logo SIKAP Bersih" style="height: 40px; width: auto; margin-right: 10px; object-fit: contain;"> SIKAP Bersih
                        </a>
                    </div>
                    
                    <div class="sidebar-body">
                        <div class="text-uppercase text-secondary fw-bold mb-2 ms-2" style="font-size: 0.7rem; letter-spacing: 0.5px;">Menu Navigasi</div>
                        <ul class="nav flex-column sidebar-nav">
                            @if(auth()->user()->peran->nama_peran == 'admin')
                                @php
                                    $isAdminMasterActive = request()->routeIs('admin.pengguna.*', 'admin.area.*', 'admin.barang.*', 'admin.jenis-pekerjaan.*');
                                    $isAdminStokActive = request()->routeIs('stok-masuk.*', 'stok-keluar.*', 'stok-barang.*');
                                @endphp
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('dasbor.admin') ? 'active' : '' }}" href="{{ route('dasbor.admin') }}">
                                        <i class="bi bi-speedometer2"></i> Dasbor
                                    </a>
                                </li>

                                {{-- Dropdown: Data Master --}}
                                <li class="nav-item">
                                    <button type="button"
                                            class="nav-link w-100 border-0 bg-transparent text-start {{ $isAdminMasterActive ? 'parent-active' : '' }}"
                                            aria-expanded="{{ $isAdminMasterActive ? 'true' : 'false' }}"
                                            aria-controls="submenuAdminMaster"
                                            onclick="toggleSidebarSubmenu(this, 'submenuAdminMaster')">
                                        <i class="bi bi-database"></i> Data Master
                                        <i class="bi bi-chevron-down sidebar-chevron"></i>
                                    </button>
                                    <div class="sidebar-collapse {{ $isAdminMasterActive ? 'show' : '' }}" id="submenuAdminMaster">
                                        <div class="sidebar-collapse-inner">
                                            <ul class="sidebar-submenu">
                                                <li class="nav-item">
                                                    <a class="nav-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}" href="{{ route('admin.pengguna.index') }}">
                                                        <i class="bi bi-people"></i> Pengguna
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{ request()->routeIs('admin.area.*') ? 'active' : '' }}" href="{{ route('admin.area.index') }}">
                                                        <i class="bi bi-building"></i> Area
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{ request()->routeIs('admin.barang.*') ? 'active' : '' }}" href="{{ route('admin.barang.index') }}">
                                                        <i class="bi bi-box"></i> Barang
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{ request()->routeIs('admin.jenis-pekerjaan.*') ? 'active' : '' }}" href="{{ route('admin.jenis-pekerjaan.index') }}">
                                                        <i class="bi bi-list-check"></i> Jenis Pekerjaan
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </li>

                                {{-- Dropdown: Logistik & Stok --}}
                                <li class="nav-item">
                                    <button type="button"
                                            class="nav-link w-100 border-0 bg-transparent text-start {{ $isAdminStokActive ? 'parent-active' : '' }}"
                                            aria-expanded="{{ $isAdminStokActive ? 'true' : 'false' }}"
                                            aria-controls="submenuAdminStok"
                                            onclick="toggleSidebarSubmenu(this, 'submenuAdminStok')">
                                        <i class="bi bi-boxes"></i> Logistik & Stok
                                        <i class="bi bi-chevron-down sidebar-chevron"></i>
                                    </button>
                                    <div class="sidebar-collapse {{ $isAdminStokActive ? 'show' : '' }}" id="submenuAdminStok">
                                        <div class="sidebar-collapse-inner">
                                            <ul class="sidebar-submenu">
                                                <li class="nav-item">
                                                    <a class="nav-link {{ request()->routeIs('stok-masuk.*') ? 'active' : '' }}" href="{{ route('stok-masuk.index') }}">
                                                        <i class="bi bi-box-arrow-in-down"></i> Stok Masuk / Restok
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{ request()->routeIs('stok-keluar.*') ? 'active' : '' }}" href="{{ route('stok-keluar.index') }}">
                                                        <i class="bi bi-box-arrow-up-right"></i> Barang Keluar
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{ request()->routeIs('stok-barang.*') ? 'active' : '' }}" href="{{ route('stok-barang.index') }}">
                                                        <i class="bi bi-clipboard2-data"></i> Stok Barang
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </li>

                                <li class="sidebar-section-label">Operasional</li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.penilaian-pj.*') ? 'active' : '' }}" href="{{ route('admin.penilaian-pj.index') }}">
                                        <i class="bi bi-clipboard-check"></i> Penilaian PJ Lantai
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('tugas-mingguan.*') ? 'active' : '' }}" href="{{ route('tugas-mingguan.index') }}">
                                        <i class="bi bi-calendar-check"></i> Tugas Mingguan CS
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('sampah.rekapan') ? 'active' : '' }}" href="{{ route('sampah.rekapan') }}">
                                        <i class="bi bi-recycle"></i> Bank Sampah
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('operan.*') ? 'active' : '' }}" href="{{ route('operan.index') }}">
                                        <i class="bi bi-arrow-left-right"></i> Operan Shift
                                    </a>
                                </li>

                                <li class="sidebar-section-label">Laporan</li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
                                        <i class="bi bi-graph-up"></i> Laporan Terpadu
                                    </a>
                                </li>
                            @elseif(auth()->user()->peran->nama_peran == 'supervisor' || auth()->user()->peran->nama_peran == 'pj_lantai')
                                @php
                                    $tugasPerluVerifikasi = \App\Models\TugasMingguan::where('status', 'selesai')->count();
                                    $permintaanMenunggSpv = auth()->user()->peran->nama_peran === 'supervisor'
                                        ? \App\Models\PermintaanBarang::where('status_request', 'menunggu_spv')->count()
                                        : 0;
                                @endphp
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('dasbor.supervisor') ? 'active' : '' }}" href="{{ route('dasbor.supervisor') }}">
                                        <i class="bi bi-speedometer2"></i> Dasbor
                                    </a>
                                </li>

                                <li class="sidebar-section-label">Operasional</li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('tugas-mingguan.*') ? 'active' : '' }}" href="{{ route('tugas-mingguan.index') }}">
                                        <i class="bi bi-calendar-check"></i> Tugas Mingguan CS
                                        @if($tugasPerluVerifikasi > 0)
                                            <span class="badge bg-danger rounded-pill ms-auto" style="font-size:0.65rem;">{{ $tugasPerluVerifikasi }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('operan.*') ? 'active' : '' }}" href="{{ route('operan.index') }}">
                                        <i class="bi bi-arrow-left-right"></i> Operan Shift
                                    </a>
                                </li>
                                @if(auth()->user()->peran->nama_peran === 'supervisor')
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('barang.supervisor') ? 'active' : '' }}" href="{{ route('barang.supervisor') }}">
                                        <i class="bi bi-shield-check"></i> Persetujuan Barang CS
                                        @if($permintaanMenunggSpv > 0)
                                            <span class="badge bg-warning text-dark rounded-pill ms-auto" style="font-size:0.65rem;">{{ $permintaanMenunggSpv }}</span>
                                        @endif
                                    </a>
                                </li>
                                @endif
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.penilaian-pj.*') ? 'active' : '' }}" href="{{ route('admin.penilaian-pj.index') }}">
                                        <i class="bi bi-clipboard-check"></i> Penilaian PJ Lantai
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('sampah.rekapan') ? 'active' : '' }}" href="{{ route('sampah.rekapan') }}">
                                        <i class="bi bi-recycle"></i> Bank Sampah
                                    </a>
                                </li>

                                <li class="sidebar-section-label">Logistik & Laporan</li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('stok-barang.*') ? 'active' : '' }}" href="{{ route('stok-barang.index') }}">
                                        <i class="bi bi-boxes"></i> Stok Barang
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
                                        <i class="bi bi-graph-up"></i> Laporan Terpadu
                                    </a>
                                </li>
                            @elseif(auth()->user()->peran->nama_peran == 'gudang')
                                @php
                                    $antriGudang = \App\Models\PermintaanBarang::where('status_request', 'disetujui_spv')->count();
                                @endphp
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('dasbor.gudang') ? 'active' : '' }}" href="{{ route('dasbor.gudang') }}">
                                        <i class="bi bi-speedometer2"></i> Dasbor
                                    </a>
                                </li>

                                <li class="sidebar-section-label">Data Master</li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.barang.*') ? 'active' : '' }}" href="{{ route('admin.barang.index') }}">
                                        <i class="bi bi-box"></i> Barang
                                    </a>
                                </li>

                                <li class="sidebar-section-label">Pelayanan CS</li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('barang.gudang') ? 'active' : '' }}" href="{{ route('barang.gudang') }}">
                                        <i class="bi bi-box-seam"></i> Permintaan Barang CS
                                        @if($antriGudang > 0)
                                            <span class="badge bg-info text-dark rounded-pill ms-auto" style="font-size:0.65rem;">{{ $antriGudang }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('barang.rekapan-pemakaian*') ? 'active' : '' }}"
                                       href="{{ route('barang.rekapan-pemakaian') }}">
                                        <i class="bi bi-table"></i> Rekapan Pemakaian
                                    </a>
                                </li>

                                <li class="sidebar-section-label">Logistik & Stok</li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('stok-masuk.*') ? 'active' : '' }}" href="{{ route('stok-masuk.index') }}">
                                        <i class="bi bi-box-arrow-in-down"></i> Stok Masuk / Restok
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('stok-keluar.*') ? 'active' : '' }}" href="{{ route('stok-keluar.index') }}">
                                        <i class="bi bi-box-arrow-up-right"></i> Barang Keluar
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('stok-barang.*') ? 'active' : '' }}" href="{{ route('stok-barang.index') }}">
                                        <i class="bi bi-clipboard2-data"></i> Stok Barang
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                    
                    <div class="sidebar-footer border-top">
                        <div class="d-flex align-items-center mb-3">
                            <div class="avatar-sm"><i class="bi bi-person-fill"></i></div>
                            <div class="ms-2">
                                <div class="fw-bold text-dark text-truncate" style="max-width: 140px; font-size: 0.9rem;">{{ auth()->user()->name }}</div>
                                <div class="text-secondary" style="font-size: 0.75rem;">{{ ucfirst(auth()->user()->peran->nama_peran) }}</div>
                            </div>
                        </div>
                        <a href="{{ route('profil.ganti-password') }}" class="btn btn-light btn-sm w-100 text-start rounded-3 mb-2 text-dark">
                            <i class="bi bi-key me-2 text-secondary"></i> Ganti Password
                        </a>
                        <button type="button" class="btn btn-outline-danger btn-sm w-100 text-start rounded-3"
                                data-bs-toggle="modal" data-bs-target="#modalKonfirmasiKeluar">
                            <i class="bi bi-box-arrow-right me-2"></i> Keluar
                        </button>
                    </div>
                </nav>

                {{-- Modal Konfirmasi Logout — di LUAR sidebar agar tidak terhalang --}}
                <div class="modal fade" id="modalKonfirmasiKeluar" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-sm">
                        <div class="modal-content rounded-4 border-0 shadow">
                            <div class="modal-body text-center px-4 pt-4 pb-3">
                                <div class="mb-3" style="font-size:2.5rem;">👋</div>
                                <h6 class="fw-bold mb-1">Yakin ingin keluar?</h6>
                                <p class="text-muted mb-0" style="font-size:0.85rem;">
                                    Sesi Anda akan diakhiri dan perlu login kembali.
                                </p>
                            </div>
                            <div class="modal-footer border-0 pt-0 px-4 pb-4" style="gap:0.5rem;">
                                <button type="button" class="btn btn-light rounded-3"
                                        style="flex:1;" data-bs-dismiss="modal">Batal</button>
                                <button type="button" class="btn btn-danger rounded-3 fw-semibold"
                                        style="flex:1;" onclick="document.getElementById('formLogoutSidebar').submit()">
                                    <i class="bi bi-box-arrow-right me-1"></i> Ya, Keluar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <form id="formLogoutSidebar" action="{{ route('logout') }}" method="POST" style="display:none;">
                    @csrf
                </form>

                <!-- Main Content -->
                <div class="main-content-wrapper flex-grow-1">
                    <!-- Mobile Header (Visible only on lg and down) -->
                    <div class="mobile-header bg-white shadow-sm border-bottom">
                        <button class="btn btn-light border-0 px-2 py-1 rounded-3" type="button" onclick="toggleSidebar()">
                            <i class="bi bi-list fs-3 text-dark"></i>
                        </button>
                        <div class="fw-bold fs-5 d-flex align-items-center" style="color: var(--brand-primary);">
                            <img src="{{ asset('images/logo-sikapbersih.png') }}" alt="Logo SIKAP Bersih" style="height: 36px; margin-right: 8px; object-fit: contain;"> SIKAP Bersih
                        </div>
                        <div style="width: 42px;"></div> <!-- Spacer for centering -->
                    </div>

                    <main class="container-fluid px-md-4 py-4">
                        @yield('content')
                    </main>
                </div>
            </div>

            <script>
                function toggleSidebar() {
                    document.getElementById('sidebar').classList.toggle('show');
                    document.getElementById('sidebarOverlay').classList.toggle('show');
                }

                function toggleSidebarSubmenu(btn, targetId) {
                    const target = document.getElementById(targetId);
                    if (!target) return;
                    const isOpen = target.classList.toggle('show');
                    btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                }
            </script>

        @else
            {{-- ==========================================
                 LAYOUT MOBILE UI (Login, Dasbor CS, dll)
                 ========================================== --}}
            @if($isLoginPage)
                @yield('content')
            @else
                <main class="@unless($isMobileUI) container-fluid px-md-4 pb-5 @endunless @if($showBottomNav) has-bottom-nav @endif">
                    @yield('content')
                </main>
            @endif

            @if($showBottomNav)
                <div class="bottom-nav">
                    <a href="{{ route('dasbor.cs') }}" class="nav-item {{ request()->routeIs('dasbor.cs') ? 'active' : '' }}">
                        <i class="bi bi-house-door"></i><span>Beranda</span>
                    </a>
                    <a href="{{ route('tugas-mingguan.index') }}" class="nav-item {{ request()->is('tugas-mingguan*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-check"></i><span>Tugas</span>
                    </a>
                    <a href="{{ route('operan.index') }}" class="nav-item {{ request()->is('operan*') ? 'active' : '' }}" style="position:relative;">
                        <i class="bi bi-arrow-left-right"></i>
                        @php
                            $jumlahOperanNav = \App\Models\OperanShift::where('penerima_id', auth()->id())
                                ->where('status_terima', 'menunggu')->count();
                        @endphp
                        <span id="badge-operan-nav"
                              style="position:absolute;top:4px;right:10px;background:#ef4444;color:white;
                                     font-size:0.6rem;font-weight:700;width:16px;height:16px;border-radius:50%;
                                     display:{{ $jumlahOperanNav > 0 ? 'flex' : 'none' }};
                                     align-items:center;justify-content:center;line-height:1;">
                            {{ $jumlahOperanNav }}
                        </span>
                        <span>Operan</span>
                    </a>
                    <a href="{{ route('barang.katalog') }}" class="nav-item {{ request()->is('barang*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam"></i><span>Barang</span>
                    </a>
                    <a href="{{ route('sampah.buat') }}" class="nav-item {{ request()->is('sampah*') ? 'active' : '' }}">
                        <i class="bi bi-recycle"></i><span>Sampah</span>
                    </a>
                </div>
            @endif
        @endif
    </div>

    @stack('scripts')
</body>
</html>
