<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - SIPENDO</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    @stack('styles')
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            background-color: #f8fafc; /* Abu-abu kebiruan sangat terang */
            color: #334155;
        }

        /* --- SIDEBAR STYLING --- */
        #sidebar {
            min-width: 260px;
            max-width: 260px;
            height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
            background-color: #1e293b; /* Navy/Slate Gelap */
            transition: all 0.3s ease-in-out;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            flex-shrink: 0;
        }
        
        #sidebar.collapsed {
            margin-left: -260px;
        }

        .sidebar-brand {
            color: #f8fafc; /* Warna teks logo jadi putih terang */
            letter-spacing: 0.5px;
        }

        #sidebar .nav-link {
            color: #94a3b8; /* Warna teks menu abu-abu terang */
            padding: 12px 18px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s ease;
            border-radius: 10px;
            margin: 4px 16px;
        }

        #sidebar .nav-link i {
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
            transition: all 0.2s ease;
        }

        #sidebar .nav-link:hover,
        #sidebar .nav-link.active {
            color: #ffffff; 
            /* Background transparan biru, ngasih efek glass */
            background-color: rgba(59, 130, 246, 0.15); 
            /* Garis biru tipis di sebelah kiri sebagai penegas */
            box-shadow: inset 4px 0 0 #3b82f6; 
        }

        #sidebar .nav-link.active i {
            color: #60a5fa; /* Ikon warna biru terang pas aktif */
        }

        /* --- PAGE CONTENT & TOPBAR --- */
        #page-content-wrapper {
            width: 100%;
            transition: all 0.3s ease-in-out;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }

        .btn-toggle {
            background-color: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #475569;
            border-radius: 8px;
            padding: 8px 12px;
            transition: all 0.2s;
        }

        .btn-toggle:hover {
            background-color: #e2e8f0;
            color: #1e293b;
        }

        .user-info {
            font-size: 0.95rem;
            color: #1e293b;
            line-height: 1.2;
        }

        .user-role {
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .avatar-circle {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8); /* Gradasi biru modern */
            color: #ffffff;
            width: 42px; 
            height: 42px; 
            font-size: 1.2rem;
            box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.3);
        }


        
        .btn-logout-naked {
            color: #f87171; /* Merah pastel/soft */
            background: transparent;
            border: none;
            padding: 12px 18px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .btn-logout-naked:hover {
            background-color: rgba(239, 68, 68, 0.1); /* Glass effect merah pas di-hover */
            color: #fca5a5;
        }

        .btn-logout-naked i {
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }
        .content-area {
            min-height: calc(100vh - 75px); /* Menyesuaikan tinggi selain navbar */
        }
        /* --- TOMBOL TOGGLE NAKED & ANIMASI GARIS --- */
        .btn-toggle-naked {
            background: transparent;
            border: none;
            padding: 5px;
            display: flex;
            flex-direction: column;
            gap: 5px; /* Jarak antar garis */
            cursor: pointer;
            outline: none;
        }

        /* Styling dasar 3 garis */
        .btn-toggle-naked span {
            display: block;
            width: 26px;
            height: 2.5px;
            background-color: #475569; /* Warna abu-abu gelap */
            border-radius: 4px;
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Delay animasi pas balik ke posisi awal (berurutan dari bawah ke atas) */
        .btn-toggle-naked span:nth-child(1) { transition-delay: 0.2s; }
        .btn-toggle-naked span:nth-child(2) { transition-delay: 0.1s; }
        .btn-toggle-naked span:nth-child(3) { transition-delay: 0s; }

        /* Efek gerak maju-mundur pas tombol diklik (is-active) */
        /* Delay dibalik dari atas ke bawah biar efek gelombangnya dapet */
        .btn-toggle-naked.is-active span:nth-child(1) {
            transform: translateX(6px);
            transition-delay: 0s;
        }
        .btn-toggle-naked.is-active span:nth-child(2) {
            transform: translateX(-4px);
            transition-delay: 0.1s;
        }
        .btn-toggle-naked.is-active span:nth-child(3) {
            transform: translateX(4px);
            transition-delay: 0.2s;
        }
    </style>
</head>
<body>

<div class="d-flex" id="wrapper">

    <!-- Sidebar -->
    <div id="sidebar" class="shadow-sm">
        <div class="sidebar-heading text-center py-4 fs-5 fw-bold sidebar-brand border-bottom">
            <div class="d-flex align-items-center justify-content-center gap-2">
                <div class="bg-primary text-white rounded-3 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                    <i class="fa-solid fa-landmark fs-6"></i>
                </div>
                <span>SIPENDO</span>
            </div>
        </div>
        <div class="list-group list-group-flush mt-4 flex-grow-1">
            <a href="{{ route('dashboard') }}"
               class="nav-link text-decoration-none @if(request()->routeIs('dashboard')) active @endif">
                <i class="fa-solid fa-house"></i> <span>Beranda</span>
            </a>
            <a href="{{ route('documents.index') }}"
               class="nav-link text-decoration-none @if(request()->routeIs('documents.*')) active @endif">
                <i class="fa-solid fa-file-signature"></i> <span>Penerbitan Dokumen</span>
            </a>
            <a href="{{ route('staff.index') }}"
               class="nav-link text-decoration-none @if(request()->routeIs('staff.*')) active @endif">
                <i class="fa-solid fa-users"></i> <span>Akun Staff</span>
            </a>
            @if(Auth::user()->role === 'admin')
            <a href="{{ route('track.index') }}"
               class="nav-link text-decoration-none @if(request()->routeIs('track.*')) active @endif">
                <i class="fa-solid fa-clock-rotate-left"></i> <span>Riwayat Aktivitas</span>
            </a>
            @endif

        </div>
        <div class="mt-auto pt-3 mb-4 mx-3" style="border-top: 1px solid rgba(255, 255, 255, 0.08);">
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn-logout-naked text-start">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>

    <div id="page-content-wrapper">
        <!-- Topbar -->
        <nav class="navbar navbar-expand-lg px-4 py-3 sticky-top">
            <button class="btn-toggle-naked" id="sidebarToggle">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <h4 class="mb-0 ms-3 fw-bold text-dark d-none d-md-block">@yield('title', 'Dashboard')</h4>
            <div class="ms-auto d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block">
                    <div class="user-info fw-bold">{{ Auth::user()->name }}</div>
                    <div class="user-role text-uppercase mt-1">
                        @if(Auth::user()->role === 'admin')
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-2 py-1">Administrator</span>
                        @else
                            <span class="badge bg-info bg-opacity-10 text-info-emphasis border border-info-subtle px-2 py-1">Staff Pegawai</span>
                        @endif
                    </div>
                </div>
                <div class="avatar-circle rounded-circle d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-user"></i>
                </div>
            </div>
        </nav>
        <!-- Konten -->
        <div class="container-fluid p-4 content-area">
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('sidebarToggle').addEventListener('click', function (e) {
        e.preventDefault();
        document.getElementById('sidebar').classList.toggle('collapsed');
        this.classList.toggle('is-active');
    });
</script>

@stack('scripts')
</body>
</html>