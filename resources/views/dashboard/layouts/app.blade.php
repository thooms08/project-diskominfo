<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - SIPENDO</title>

    <!-- Roboto — Material Design 3 typeface -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    <!-- Bootstrap (layout grid & utilities) & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    @stack('styles')

    <style>
        /* ── M3 Color Tokens ── */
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

            /* Sidebar uses a dark "inverse surface" tone */
            --md-inverse-surface:        #0D1B2A;
            --md-inverse-on-surface:     #E8EDF4;
            --md-inverse-on-surface-dim: #8E9BB0;

            /* Shapes */
            --md-shape-extra-large: 28px;
            --md-shape-large:       16px;
            --md-shape-medium:      12px;
            --md-shape-small:        8px;
            --md-shape-full:      9999px;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Roboto', sans-serif;
            overflow-x: hidden;
            background-color: var(--md-surface);
            color: var(--md-on-surface);
            margin: 0;
        }

        /* ═══════════════════════════════════════
           SIDEBAR — M3 Navigation Drawer
        ═══════════════════════════════════════ */
        #sidebar {
            min-width: 256px;
            max-width: 256px;
            height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
            overflow-x: hidden;
            background-color: var(--md-inverse-surface);
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            flex-shrink: 0;
        }

        #sidebar.collapsed {
            margin-left: -256px;
        }

        /* Drawer header */
        .sidebar-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.07);
        }

        .sidebar-logo-icon {
            width: 36px;
            height: 36px;
            border-radius: var(--md-shape-medium);
            background-color: var(--md-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: var(--md-on-primary);
            font-size: 0.95rem;
        }

        .sidebar-brand-name {
            font-size: 1.0625rem;
            font-weight: 700;
            color: var(--md-inverse-on-surface);
            letter-spacing: 0.4px;
        }

        /* Navigation section label — M3 Label Small */
        .nav-section-label {
            font-size: 0.6875rem;
            font-weight: 600;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: var(--md-inverse-on-surface-dim);
            padding: 16px 20px 8px;
        }

        /* M3 Navigation Drawer Item */
        .nav-item-m3 {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 13px 16px;
            margin: 2px 10px;
            border-radius: var(--md-shape-full);
            color: var(--md-inverse-on-surface-dim);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            letter-spacing: 0.1px;
            transition: background-color 0.18s ease, color 0.18s ease;
            position: relative;
        }

        .nav-item-m3 .nav-icon {
            font-size: 1.05rem;
            width: 22px;
            text-align: center;
            flex-shrink: 0;
            transition: color 0.18s ease;
        }

        /* Hover — M3 state layer */
        .nav-item-m3:hover {
            background-color: rgba(255,255,255,0.08);
            color: var(--md-inverse-on-surface);
        }

        /* Active — M3 Secondary Container tonal highlight */
        .nav-item-m3.active {
            background-color: rgba(26, 110, 232, 0.22);
            color: #FFFFFF;
        }

        .nav-item-m3.active .nav-icon {
            color: #90BAFF; /* M3 primary tonal on dark */
        }

        /* Logout button */
        .nav-logout {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 13px 16px;
            margin: 2px 10px;
            border-radius: var(--md-shape-full);
            color: #F28B82; /* M3 error tonal */
            background: transparent;
            border: none;
            width: calc(100% - 20px);
            font-family: 'Roboto', sans-serif;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            text-align: left;
            transition: background-color 0.18s ease, color 0.18s ease;
        }

        .nav-logout:hover {
            background-color: rgba(242, 139, 130, 0.12);
            color: #FFB4AB;
        }

        .nav-logout .nav-icon {
            font-size: 1.05rem;
            width: 22px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 12px 10px 16px;
            border-top: 1px solid rgba(255,255,255,0.07);
        }

        /* ═══════════════════════════════════════
           TOPBAR — M3 Top App Bar
        ═══════════════════════════════════════ */
        #page-content-wrapper {
            width: 100%;
            min-width: 0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
        }

        .top-app-bar {
            display: flex;
            align-items: center;
            padding: 0 20px;
            height: 64px;
            background-color: #FFFFFF;
            border-bottom: 1px solid var(--md-outline-variant);
            position: sticky;
            top: 0;
            z-index: 900;
            /* M3 elevation level 0 — flat with divider */
            box-shadow: none;
        }

        /* M3 Title Large */
        .top-app-bar-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--md-on-surface);
            letter-spacing: 0.1px;
            margin: 0 0 0 16px;
            flex: 1;
        }

        /* M3 Icon Button — hamburger */
        .icon-btn {
            width: 40px;
            height: 40px;
            border-radius: var(--md-shape-full);
            border: none;
            background: transparent;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 0;
            transition: background-color 0.18s ease;
            flex-shrink: 0;
        }

        .icon-btn:hover { background-color: var(--md-surface-container); }

        .icon-btn span {
            display: block;
            width: 22px;
            height: 2px;
            background-color: var(--md-on-surface-variant);
            border-radius: 2px;
            transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .icon-btn span:nth-child(1) { transition-delay: 0.15s; }
        .icon-btn span:nth-child(2) { transition-delay: 0.08s; }
        .icon-btn span:nth-child(3) { transition-delay: 0s; }

        .icon-btn.is-active span:nth-child(1) { transform: translateX(5px);  transition-delay: 0s; }
        .icon-btn.is-active span:nth-child(2) { transform: translateX(-4px); transition-delay: 0.08s; }
        .icon-btn.is-active span:nth-child(3) { transform: translateX(3px);  transition-delay: 0.15s; }

        /* User info section */
        .topbar-user {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-left: auto;
        }

        .topbar-user-text {
            text-align: right;
        }

        .topbar-user-name {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--md-on-surface);
            line-height: 1.3;
        }

        /* M3 Badge / Assist Chip for role */
        .role-chip {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: var(--md-shape-full);
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.3px;
            margin-top: 3px;
        }

        .role-chip.admin {
            background-color: var(--md-primary-container);
            color: var(--md-on-primary-container);
        }

        .role-chip.staff {
            background-color: #DDE5F5;
            color: #1A3461;
        }

        /* M3 Avatar */
        .avatar-m3 {
            width: 40px;
            height: 40px;
            border-radius: var(--md-shape-full);
            background-color: var(--md-primary);
            color: var(--md-on-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
            /* M3 elevation level 1 tonal */
            box-shadow: 0 1px 3px rgba(26,110,232,0.25);
        }

        /* ═══════════════════════════════════════
           CONTENT AREA
        ═══════════════════════════════════════ */
        .content-area {
            flex: 1;
            padding: 24px;
            background-color: var(--md-surface);
            min-height: calc(100vh - 64px);
        }
    </style>
</head>
<body>

<div class="d-flex" id="wrapper">

    <!-- ── Sidebar / Navigation Drawer ── -->
    <div id="sidebar">
        <!-- Header -->
        <div class="sidebar-header">
            <div class="sidebar-logo-icon">
                <i class="fa-solid fa-landmark"></i>
            </div>
            <span class="sidebar-brand-name">SIPENDO</span>
        </div>

        <!-- Nav items -->
        <div class="mt-2 flex-grow-1">
            <div class="nav-section-label">Menu</div>

            <a href="{{ route('dashboard') }}"
               class="nav-item-m3 @if(request()->routeIs('dashboard')) active @endif">
                <i class="fa-solid fa-house nav-icon"></i>
                <span>Beranda</span>
            </a>

            <a href="{{ route('documents.index') }}"
               class="nav-item-m3 @if(request()->routeIs('documents.*')) active @endif">
                <i class="fa-solid fa-file-signature nav-icon"></i>
                <span>Penerbitan Dokumen</span>
            </a>

            <a href="{{ route('staff.index') }}"
               class="nav-item-m3 @if(request()->routeIs('staff.*')) active @endif">
                <i class="fa-solid fa-users nav-icon"></i>
                <span>Akun Staff</span>
            </a>

            @if(Auth::user()->role === 'admin')
            <a href="{{ route('track.index') }}"
               class="nav-item-m3 @if(request()->routeIs('track.*')) active @endif">
                <i class="fa-solid fa-clock-rotate-left nav-icon"></i>
                <span>Riwayat Aktivitas</span>
            </a>
            @endif
        </div>

        <!-- Footer / Logout -->
        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="nav-logout">
                    <i class="fa-solid fa-arrow-right-from-bracket nav-icon"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>

    <!-- ── Page Content ── -->
    <div id="page-content-wrapper">

        <!-- Top App Bar -->
        <header class="top-app-bar">
            <button class="icon-btn" id="sidebarToggle" aria-label="Toggle sidebar">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <h1 class="top-app-bar-title d-none d-md-block">@yield('title', 'Dashboard')</h1>

            <div class="topbar-user">
                <div class="topbar-user-text d-none d-sm-block">
                    <div class="topbar-user-name">{{ Auth::user()->name }}</div>
                    <div>
                        @if(Auth::user()->role === 'admin')
                            <span class="role-chip admin">Administrator</span>
                        @else
                            <span class="role-chip staff">Staff Pegawai</span>
                        @endif
                    </div>
                </div>
                <div class="avatar-m3">
                    <i class="fa-solid fa-user"></i>
                </div>
            </div>
        </header>

        <!-- Konten halaman -->
        <main class="content-area">
            @yield('content')
        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('sidebarToggle').addEventListener('click', function () {
        document.getElementById('sidebar').classList.toggle('collapsed');
        this.classList.toggle('is-active');
    });
</script>

@stack('scripts')
</body>
</html>
