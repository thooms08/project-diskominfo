@extends('dashboard.layouts.app')

@section('title', 'Beranda')

@push('styles')
<style>
    /* ── Welcome card ── */
    .welcome-card {
        background-color: #FFFFFF;
        border-radius: 20px;
        padding: 2.5rem 2rem;
        text-align: center;
        border: 1px solid var(--md-outline-variant);
        /* M3 elevation level 1 */
        box-shadow: 0 1px 2px rgba(0,0,0,0.08), 0 2px 6px rgba(0,0,0,0.05);
    }

    .welcome-icon-wrap {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background-color: var(--md-primary-container);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
    }

    .welcome-icon-wrap i {
        font-size: 2rem;
        color: var(--md-on-primary-container);
    }

    /* M3 Headline Medium */
    .welcome-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--md-on-surface);
        margin-bottom: 0.6rem;
        letter-spacing: 0.1px;
    }

    /* M3 Body Large */
    .welcome-body {
        font-size: 0.9375rem;
        color: var(--md-on-surface-variant);
        line-height: 1.65;
        max-width: 540px;
        margin: 0 auto;
    }

    .welcome-divider {
        height: 1px;
        background-color: var(--md-outline-variant);
        width: 80px;
        margin: 1.5rem auto;
        border-radius: 1px;
    }

    .welcome-meta {
        display: flex;
        justify-content: center;
        gap: 2rem;
        flex-wrap: wrap;
    }

    .welcome-meta-item {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 0.84rem;
        color: var(--md-on-surface-variant);
        font-weight: 400;
    }

    .welcome-meta-item i {
        color: var(--md-primary);
        font-size: 0.85rem;
    }

    /* ── Stat cards ── */
    .stat-card {
        border-radius: 16px;
        padding: 1.5rem 1.375rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border: 1px solid transparent;
        box-shadow: 0 1px 2px rgba(0,0,0,0.07), 0 2px 5px rgba(0,0,0,0.04);
        transition: box-shadow 0.2s ease, transform 0.2s ease;
    }

    .stat-card:hover {
        box-shadow: 0 2px 6px rgba(0,0,0,0.10), 0 4px 12px rgba(0,0,0,0.07);
        transform: translateY(-2px);
    }

    .stat-card-text h6 {
        font-size: 0.8125rem;
        font-weight: 500;
        letter-spacing: 0.2px;
        margin-bottom: 6px;
        opacity: 0.9;
    }

    .stat-card-text h3 {
        font-size: 1.875rem;
        font-weight: 700;
        margin: 0;
        line-height: 1;
    }

    .stat-card-icon {
        font-size: 2.25rem;
        opacity: 0.3;
    }

    /* Card colour variants — M3 tonal containers */
    .stat-card.primary {
        background-color: var(--md-primary);
        color: var(--md-on-primary);
        border-color: transparent;
    }

    .stat-card.secondary-green {
        background-color: #1E6B45;
        color: #FFFFFF;
        border-color: transparent;
    }

    .stat-card.tertiary {
        background-color: #7B5800;
        color: #FFFFFF;
        border-color: transparent;
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-xl-10">

        {{-- ── Welcome Card ── --}}
        <div class="welcome-card mb-4">
            <div class="welcome-icon-wrap">
                <i class="fa-solid fa-building-columns"></i>
            </div>

            @if(Auth::user()->role === 'admin')
                <h2 class="welcome-title">Selamat Datang, Admin!</h2>
                <p class="welcome-body">
                    Anda memiliki kendali penuh atas sistem e-Government ini. Kelola dokumen, akun staff, dan pantau seluruh riwayat aktivitas secara menyeluruh.
                </p>
            @else
                <h2 class="welcome-title">Selamat Datang, {{ Auth::user()->name }}!</h2>
                <p class="welcome-body">
                    Silakan lanjutkan tugas pelayanan publik Anda hari ini. Pastikan seluruh dokumen yang dibuat sesuai dengan Standar Operasional Prosedur (SOP).
                </p>
            @endif

            <div class="welcome-divider"></div>

            <div class="welcome-meta">
                <div class="welcome-meta-item">
                    <i class="fa-regular fa-clock"></i>
                    <span>{{ now()->format('H:i') }} WIB</span>
                </div>
                <div class="welcome-meta-item">
                    <i class="fa-regular fa-calendar-days"></i>
                    <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                </div>
            </div>
        </div>

        {{-- ── Stat Cards — hanya tampil untuk admin ── --}}
        @if(Auth::user()->role === 'admin')
        <div class="row g-3">
            <div class="col-12 col-md-4">
                <div class="stat-card primary">
                    <div class="stat-card-text">
                        <h6>Total Penerbitan Dokumen</h6>
                        <h3>0</h3>
                    </div>
                    <i class="fa-solid fa-file-contract stat-card-icon"></i>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="stat-card secondary-green">
                    <div class="stat-card-text">
                        <h6>Total Akun Staff</h6>
                        <h3>0</h3>
                    </div>
                    <i class="fa-solid fa-user-check stat-card-icon"></i>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="stat-card tertiary">
                    <div class="stat-card-text">
                        <h6>Total Aktivitas Penerbitan</h6>
                        <h3>0</h3>
                    </div>
                    <i class="fa-solid fa-chart-line stat-card-icon"></i>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
