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

    @stack('styles')

    <style>
        /* ══════════════════════════════════════
           M3 COLOR TOKENS
        ══════════════════════════════════════ */
        :root {
            --md-primary:                #1A6EE8;
            --md-on-primary:             #FFFFFF;
            --md-primary-container:      #D8E6FF;
            --md-on-primary-container:   #001946;

            --md-surface:                #F7F9FC;
            --md-surface-container:      #EAEEF5;
            --md-surface-container-high: #E0E4EC;
            --md-on-surface:             #1A1C1E;
            --md-on-surface-variant:     #43474E;

            --md-outline:                #73777F;
            --md-outline-variant:        #C3C7CF;
            --md-error:                  #BA1A1A;

            --md-inverse-surface:        #0D1B2A;
            --md-inverse-on-surface:     #E8EDF4;
            --md-inverse-on-surface-dim: #8E9BB0;

            --md-shape-full: 9999px;
            --md-shape-large: 16px;
            --md-shape-medium: 12px;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--md-surface);
            color: var(--md-on-surface);
            margin: 0;
            overflow-x: hidden;
        }

        /* ══════════════════════════════════════
           LAYOUT — tanpa sidebar permanen
        ══════════════════════════════════════ */
        #page-content-wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .content-area {
            flex: 1;
            padding: 24px;
            background-color: var(--md-surface);
        }

        /* ══════════════════════════════════════
           TOP APP BAR
        ══════════════════════════════════════ */
        .top-app-bar {
            display: flex;
            align-items: center;
            padding: 0 16px 0 8px;
            height: 64px;
            background-color: #FFFFFF;
            border-bottom: 1px solid var(--md-outline-variant);
            position: sticky;
            top: 0;
            z-index: 800;
        }

        .top-app-bar-title {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--md-on-surface);
            letter-spacing: 0.1px;
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 50%;
            pointer-events: none;
        }

        /* Brand logo di topbar */
        .topbar-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-right: 12px;
            text-decoration: none;
            flex-shrink: 0;
        }
        .topbar-brand-icon {
            width: 32px; height: 32px;
            border-radius: var(--md-shape-medium);
            background-color: var(--md-primary);
            color: var(--md-on-primary);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.85rem;
            flex-shrink: 0;
        }
        .topbar-brand-name {
            font-size: 1rem;
            font-weight: 700;
            color: var(--md-on-surface);
            letter-spacing: 0.3px;
        }

        /* ── M3 Icon Button (generic) ── */
        .icon-btn {
            width: 40px; height: 40px;
            border-radius: var(--md-shape-full);
            border: none; background: transparent;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            padding: 0;
            color: var(--md-on-surface-variant);
            font-size: 1.1rem;
            transition: background-color 0.18s ease;
            flex-shrink: 0;
            text-decoration: none;
        }
        .icon-btn:hover { background-color: var(--md-surface-container); }

        /* ══════════════════════════════════════
           AVATAR DROPDOWN (topbar kanan)
        ══════════════════════════════════════ */
        /* User area — dorong ke ujung kanan */
        .topbar-user { display: flex; align-items: center; gap: 10px; margin-left: auto; }

        .topbar-user-text { text-align: right; }
        .topbar-user-name {
            font-size: 0.85rem; font-weight: 600;
            color: var(--md-on-surface); line-height: 1.3;
        }
        .role-chip {
            display: inline-flex; align-items: center;
            padding: 1px 7px;
            border-radius: var(--md-shape-full);
            font-size: 0.68rem; font-weight: 600;
            letter-spacing: 0.2px; margin-top: 2px;
        }
        .role-chip.admin  { background-color: var(--md-primary-container); color: var(--md-on-primary-container); }
        .role-chip.staff  { background-color: #DDE5F5; color: #1A3461; }

        /* Avatar button */
        .avatar-btn {
            width: 40px; height: 40px;
            border-radius: var(--md-shape-full);
            background-color: var(--md-primary);
            color: var(--md-on-primary);
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem; flex-shrink: 0; cursor: pointer;
            border: none;
            box-shadow: 0 1px 3px rgba(26,110,232,0.25);
            transition: background-color 0.18s ease, box-shadow 0.18s ease;
            position: relative;
        }
        .avatar-btn:hover, .avatar-btn.open {
            background-color: #1562D4;
            box-shadow: 0 2px 6px rgba(26,110,232,0.38);
        }

        /* Dropdown menu */
        .avatar-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            min-width: 200px;
            background-color: #FFFFFF;
            border: 1px solid var(--md-outline-variant);
            border-radius: var(--md-shape-large);
            box-shadow: 0 4px 12px rgba(0,0,0,0.12), 0 2px 4px rgba(0,0,0,0.08);
            z-index: 2000;
            overflow: hidden;
            opacity: 0;
            transform: translateY(-8px) scale(0.97);
            pointer-events: none;
            transition: opacity 0.18s ease, transform 0.18s ease;
            transform-origin: top right;
        }
        .avatar-dropdown.show {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }

        /* Dropdown header */
        .avatar-dropdown-header {
            padding: 14px 16px 10px;
            border-bottom: 1px solid var(--md-surface-container);
        }
        .avatar-dropdown-name {
            font-size: 0.875rem; font-weight: 600;
            color: var(--md-on-surface); line-height: 1.3;
        }
        .avatar-dropdown-sub {
            font-size: 0.75rem; color: var(--md-on-surface-variant);
            margin-top: 1px;
        }

        /* Dropdown item */
        .avatar-dropdown-item {
            display: flex; align-items: center; gap: 12px;
            padding: 11px 16px;
            font-size: 0.875rem; font-weight: 500;
            color: var(--md-on-surface);
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.15s ease;
            background: transparent; border: none; width: 100%; text-align: left;
            font-family: 'Roboto', sans-serif;
        }
        .avatar-dropdown-item i {
            width: 18px; text-align: center;
            font-size: 0.9rem; flex-shrink: 0;
            color: var(--md-on-surface-variant);
        }
        .avatar-dropdown-item:hover { background-color: var(--md-surface-container); }
        .avatar-dropdown-item.danger { color: var(--md-error); }
        .avatar-dropdown-item.danger i { color: var(--md-error); }
        .avatar-dropdown-item.danger:hover { background-color: #FFDAD6; }

        /* ══════════════════════════════════════
           FAB NAVIGATION (kiri bawah)
        ══════════════════════════════════════ */

        /* Backdrop overlay saat menu FAB terbuka */
        #fabBackdrop {
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.32);
            z-index: 1100;
            opacity: 0; pointer-events: none;
            transition: opacity 0.25s ease;
        }
        #fabBackdrop.show { opacity: 1; pointer-events: auto; }

        /* FAB container */
        #fabNav {
            position: fixed;
            left: 20px;
            bottom: 24px;
            z-index: 1200;
            display: flex;
            flex-direction: column-reverse;
            align-items: flex-start;
            gap: 12px;
        }

        /* Main FAB button */
        .fab-main {
            width: 56px; height: 56px;
            border-radius: var(--md-shape-full);
            background-color: var(--md-primary);
            color: var(--md-on-primary);
            border: none; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem;
            box-shadow: 0 3px 8px rgba(26,110,232,0.35), 0 1px 3px rgba(0,0,0,0.12);
            transition: background-color 0.2s ease, box-shadow 0.2s ease, transform 0.3s cubic-bezier(0.4,0,0.2,1);
            position: relative;
            z-index: 1;
            flex-shrink: 0;
        }
        .fab-main:hover {
            background-color: #1562D4;
            box-shadow: 0 6px 16px rgba(26,110,232,0.4), 0 2px 4px rgba(0,0,0,0.14);
        }
        .fab-main.open {
            transform: rotate(45deg);
            background-color: #1562D4;
        }
        /* Icon dalam FAB */
        .fab-main .fab-icon-open,
        .fab-main .fab-icon-close {
            position: absolute;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }
        .fab-main .fab-icon-close {
            opacity: 0; transform: rotate(-45deg) scale(0.7);
        }
        .fab-main.open .fab-icon-open {
            opacity: 0; transform: rotate(45deg) scale(0.7);
        }
        .fab-main.open .fab-icon-close {
            opacity: 1; transform: rotate(0deg) scale(1);
        }

        /* FAB mini items (menu) */
        .fab-menu {
            display: flex;
            flex-direction: column-reverse;
            gap: 10px;
            align-items: flex-start;
        }

        .fab-item {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 10px;
            opacity: 0;
            transform: translateY(16px) scale(0.9);
            pointer-events: none;
            transition: opacity 0.2s ease, transform 0.2s ease;
            text-decoration: none;
        }
        /* Staggered animation */
        .fab-item:nth-child(1) { transition-delay: 0s; }
        .fab-item:nth-child(2) { transition-delay: 0.04s; }
        .fab-item:nth-child(3) { transition-delay: 0.08s; }
        .fab-item:nth-child(4) { transition-delay: 0.12s; }

        #fabNav.open .fab-item {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }
        #fabNav.open .fab-item:nth-child(1) { transition-delay: 0.12s; }
        #fabNav.open .fab-item:nth-child(2) { transition-delay: 0.08s; }
        #fabNav.open .fab-item:nth-child(3) { transition-delay: 0.04s; }
        #fabNav.open .fab-item:nth-child(4) { transition-delay: 0s; }

        /* Mini FAB icon button */
        .fab-mini {
            width: 40px; height: 40px;
            border-radius: var(--md-shape-full);
            background-color: var(--md-inverse-surface);
            color: var(--md-inverse-on-surface);
            border: none; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.95rem; flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            transition: background-color 0.18s ease;
            text-decoration: none;
        }
        .fab-mini:hover { background-color: #1A2F44; }
        .fab-mini.active {
            background-color: var(--md-primary);
            color: var(--md-on-primary);
        }

        /* Label — tinggi sama dengan icon (40px) agar sejajar */
        .fab-label {
            background-color: var(--md-inverse-surface);
            color: var(--md-inverse-on-surface);
            font-size: 0.8rem; font-weight: 500;
            padding: 0 14px;
            height: 40px;
            display: flex;
            align-items: center;
            border-radius: var(--md-shape-full);
            white-space: nowrap;
            box-shadow: 0 2px 6px rgba(0,0,0,0.18);
            letter-spacing: 0.1px;
            line-height: 1;
        }
    </style>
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
<script>
(function () {
    'use strict';

    /* ══════════════════════════════════════
       FAB NAVIGATION
    ══════════════════════════════════════ */
    const fabMain     = document.getElementById('fabMainBtn');
    const fabNav      = document.getElementById('fabNav');
    const fabBackdrop = document.getElementById('fabBackdrop');

    function openFab() {
        fabNav.classList.add('open');
        fabMain.classList.add('open');
        fabBackdrop.classList.add('show');
        fabMain.setAttribute('aria-expanded', 'true');
    }

    function closeFab() {
        fabNav.classList.remove('open');
        fabMain.classList.remove('open');
        fabBackdrop.classList.remove('show');
        fabMain.setAttribute('aria-expanded', 'false');
    }

    fabMain.addEventListener('click', function () {
        fabNav.classList.contains('open') ? closeFab() : openFab();
    });

    fabBackdrop.addEventListener('click', closeFab);

    // Tutup FAB saat item menu diklik
    document.querySelectorAll('#fabMenu .fab-mini').forEach(function (el) {
        el.addEventListener('click', closeFab);
    });

    /* ══════════════════════════════════════
       AVATAR DROPDOWN
    ══════════════════════════════════════ */
    const avatarBtn      = document.getElementById('avatarBtn');
    const avatarDropdown = document.getElementById('avatarDropdown');

    function openDropdown() {
        avatarDropdown.classList.add('show');
        avatarBtn.classList.add('open');
        avatarBtn.setAttribute('aria-expanded', 'true');
    }

    function closeDropdown() {
        avatarDropdown.classList.remove('show');
        avatarBtn.classList.remove('open');
        avatarBtn.setAttribute('aria-expanded', 'false');
    }

    avatarBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        avatarDropdown.classList.contains('show') ? closeDropdown() : openDropdown();
    });

    // Klik di luar tutup dropdown
    document.addEventListener('click', function (e) {
        if (!avatarBtn.contains(e.target) && !avatarDropdown.contains(e.target)) {
            closeDropdown();
        }
    });

    // Tutup dengan Escape
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeDropdown();
            closeFab();
        }
    });

    /* ══════════════════════════════════════
       KONFIRMASI LOGOUT
    ══════════════════════════════════════ */
    const btnLogout  = document.getElementById('btnLogout');
    const formLogout = document.getElementById('formLogout');

    if (btnLogout && formLogout) {
        btnLogout.addEventListener('click', function () {
            closeDropdown();
            Swal.fire({
                title:              'Keluar dari sistem?',
                text:               'Anda akan keluar dari sesi ini.',
                icon:               'question',
                showCancelButton:   true,
                confirmButtonColor: '#BA1A1A',
                cancelButtonColor:  '#73777F',
                confirmButtonText:  'Ya, Keluar',
                cancelButtonText:   'Batal',
                reverseButtons:     true,
            }).then(function (result) {
                if (result.isConfirmed) {
                    formLogout.submit();
                }
            });
        });
    }

})();
</script>

@stack('scripts')
</body>
</html>
