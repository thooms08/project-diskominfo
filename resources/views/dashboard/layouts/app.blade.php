<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - SIPENDO</title>

    <!-- Roboto -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    {{-- CSS dari Vite di head, JS dipindah ke bawah body agar Bootstrap & Swal sudah tersedia --}}
    @vite(['resources/css/app.css'])

    @stack('styles')
</head>
<body>

{{-- ── FAB Backdrop ── --}}
<div id="fabBackdrop"></div>

{{-- ══════════════════════════════════════
     FAB NAVIGATION — kiri bawah
══════════════════════════════════════ --}}
<div id="fabNav">
    {{-- Main FAB --}}
    <button class="fab-main" id="fabMainBtn" aria-label="Menu navigasi">
        <i class="fa-solid fa-bars fab-icon-open"></i>
        <i class="fa-solid fa-xmark fab-icon-close"></i>
    </button>

    {{-- Menu items (urutan bawah ke atas = tampil atas ke bawah) --}}
    <div class="fab-menu" id="fabMenu">
        {{-- Beranda --}}
        <div class="fab-item">
            <a href="{{ route('dashboard') }}"
               class="fab-mini {{ request()->routeIs('dashboard') ? 'active' : '' }}"
               aria-label="Beranda">
                <i class="fa-solid fa-house"></i>
            </a>
            <span class="fab-label">Beranda</span>
        </div>

        {{-- Penerbitan Dokumen --}}
        <div class="fab-item">
            <a href="{{ route('documents.index') }}"
               class="fab-mini {{ request()->routeIs('documents.*') ? 'active' : '' }}"
               aria-label="Penerbitan Dokumen">
                <i class="fa-solid fa-file-signature"></i>
            </a>
            <span class="fab-label">Penerbitan Dokumen</span>
        </div>

        @if(Auth::user()->role === 'admin')
        {{-- Akun Staff --}}
        <div class="fab-item">
            <a href="{{ route('staff.index') }}"
               class="fab-mini {{ request()->routeIs('staff.*') ? 'active' : '' }}"
               aria-label="Akun Staff">
                <i class="fa-solid fa-users"></i>
            </a>
            <span class="fab-label">Akun Staff</span>
        </div>

        {{-- Riwayat Aktivitas --}}
        <div class="fab-item">
            <a href="{{ route('track.index') }}"
               class="fab-mini {{ request()->routeIs('track.*') ? 'active' : '' }}"
               aria-label="Riwayat Aktivitas">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </a>
            <span class="fab-label">Riwayat Aktivitas</span>
        </div>
        @endif
    </div>
</div>

{{-- Form logout (trigger dari dropdown avatar) --}}
<form action="{{ route('logout') }}" method="POST" id="formLogout" class="d-none">
    @csrf
</form>

{{-- ══════════════════════════════════════
     PAGE CONTENT
══════════════════════════════════════ --}}
<div id="page-content-wrapper">

    {{-- Top App Bar --}}
    <header class="top-app-bar">
        {{-- Brand kiri --}}
        <a href="{{ route('dashboard') }}" class="topbar-brand">
            <div class="topbar-brand-icon"><i class="fa-solid fa-landmark"></i></div>
            <span class="topbar-brand-name d-none d-sm-inline">SIPENDO</span>
        </a>

        {{-- Page title --}}
        <h1 class="top-app-bar-title">@yield('title', 'Dashboard')</h1>

        {{-- User area --}}
        <div class="topbar-user">
            {{-- Nama & role (hidden di mobile kecil) --}}
            <div class="topbar-user-text d-none d-md-block">
                <div class="topbar-user-name">{{ Auth::user()->name }}</div>
                <div>
                    @if(Auth::user()->role === 'admin')
                        <span class="role-chip admin">Administrator</span>
                    @else
                        <span class="role-chip staff">Staff Pegawai</span>
                    @endif
                </div>
            </div>

            {{-- Avatar + dropdown --}}
            <div style="position:relative;">
                <button class="avatar-btn" id="avatarBtn" aria-label="Menu pengguna" aria-haspopup="true" aria-expanded="false">
                    <i class="fa-solid fa-user"></i>
                </button>

                <div class="avatar-dropdown" id="avatarDropdown" role="menu">
                    {{-- Header info --}}
                    <div class="avatar-dropdown-header">
                        <div class="avatar-dropdown-name">{{ Auth::user()->name }}</div>
                        <div class="avatar-dropdown-sub">{{ Auth::user()->email }}</div>
                    </div>

                    @if(Auth::user()->role === 'admin')
                    {{-- Profil Saya — hanya admin --}}
                    <a href="{{ route('profile.show') }}"
                       class="avatar-dropdown-item {{ request()->routeIs('profile.*') ? 'fw-semibold' : '' }}"
                       role="menuitem">
                        <i class="fa-solid fa-circle-user"></i>
                        <span>Profil Saya</span>
                    </a>
                    @endif

                    {{-- Keluar --}}
                    <button type="button" class="avatar-dropdown-item danger" id="btnLogout" role="menuitem">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        <span>Keluar</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    {{-- Konten halaman --}}
    <main class="content-area">
        @yield('content')
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- JS dari Vite setelah Bootstrap & SweetAlert2 agar semua library tersedia --}}
@vite(['resources/js/app.js'])

@stack('scripts')
</body>
</html>
