@extends('dashboard.layouts.app')

@section('title', 'Riwayat Aktivitas')

@push('styles')
<style>
    /* ── M3 Filter card ── */
    .filter-card {
        background: #FFFFFF;
        border: 1px solid #C3C7CF;
        border-radius: 16px;
        padding: 20px 24px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.06);
    }
    .filter-label {
        font-size: 0.76rem;
        font-weight: 600;
        color: #43474E;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
        font-family: 'Roboto', sans-serif;
    }

    /* M3 form controls override (inside filter-card) */
    .filter-card .form-control,
    .filter-card .form-select {
        border: 1.5px solid #C3C7CF;
        background-color: #EAEEF5;
        border-radius: 8px;
        color: #1A1C1E;
        font-family: 'Roboto', sans-serif;
        font-size: 0.875rem;
        box-shadow: none !important;
        transition: border-color 0.18s ease, background-color 0.18s ease;
    }
    .filter-card .form-control:focus,
    .filter-card .form-select:focus {
        border-color: #1A6EE8;
        border-width: 2px;
        background-color: #FFFFFF;
        outline: none;
    }

    /* M3 Tonal button — reset */
    .btn-filter-reset {
        background: #EAEEF5;
        border: 1px solid #C3C7CF;
        color: #43474E;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 500;
        padding: 8px 14px;
        font-family: 'Roboto', sans-serif;
        transition: background-color 0.18s ease;
    }
    .btn-filter-reset:hover { background: #E0E4EC; color: #1A1C1E; }

    /* M3 Filled button — apply */
    .btn-filter-apply {
        background: #1A6EE8;
        border: none;
        color: #FFFFFF;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 500;
        padding: 8px 20px;
        font-family: 'Roboto', sans-serif;
        transition: background-color 0.18s ease, box-shadow 0.18s ease;
    }
    .btn-filter-apply:hover {
        background: #1562D4;
        color: #FFFFFF;
        box-shadow: 0 1px 3px rgba(0,0,0,0.16), 0 2px 6px rgba(26,110,232,0.22);
    }

    /* M3 Card wrapper */
    .track-wrapper {
        background: #FFFFFF;
        border: 1px solid #C3C7CF;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(0,0,0,0.06);
    }
    .track-header {
        padding: 16px 24px;
        border-bottom: 1px solid #EAEEF5;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background-color: #EAEEF5;
    }
    #listContainer { min-height: 200px; }
</style>
@endpush

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-1">Riwayat Aktivitas</h5>
        <p class="text-muted mb-0" style="font-size:0.9rem;">
            Pantau semua aksi pembuatan, pengeditan, dan penghapusan dokumen oleh staff.
        </p>
    </div>
</div>

{{-- ===== FILTER CARD ===== --}}
<div class="filter-card mb-4">
    <div class="row g-3 align-items-end">

        {{-- Dari Tanggal --}}
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="filter-label">Dari Tanggal</div>
            <input type="date" id="filterFrom" class="form-control"
                   value="{{ request('from') }}">
        </div>

        {{-- Sampai Tanggal --}}
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="filter-label">Sampai Tanggal</div>
            <input type="date" id="filterTo" class="form-control"
                   value="{{ request('to') }}">
        </div>

        {{-- Jenis Dokumen --}}
        <div class="col-12 col-sm-6 col-lg-2">
            <div class="filter-label">Jenis Dokumen</div>
            <select id="filterType" class="form-select">
                <option value="all">Semua</option>
                <option value="rekomendasi">Surat Rekomendasi</option>
                <option value="medsos">Media Sosial</option>
                <option value="koran">Koran</option>
            </select>
        </div>

        {{-- Jenis Aksi --}}
        <div class="col-12 col-sm-6 col-lg-2">
            <div class="filter-label">Aksi</div>
            <select id="filterAction" class="form-select">
                <option value="all">Semua</option>
                <option value="create">Membuat</option>
                <option value="edit">Mengedit</option>
                <option value="delete">Menghapus</option>
            </select>
        </div>

        {{-- Tombol --}}
        <div class="col-12 col-lg-2 d-flex gap-2">
            <button class="btn-filter-apply w-100" id="btnApply">
                <i class="fa-solid fa-magnifying-glass me-1"></i> Filter
            </button>
            <button class="btn-filter-reset" id="btnReset" title="Reset filter">
                <i class="fa-solid fa-rotate-left"></i>
            </button>
        </div>

    </div>
</div>

{{-- ===== LIST WRAPPER ===== --}}
<div class="track-wrapper">
    <div class="track-header">
        <span class="fw-semibold text-dark" style="font-size:0.95rem;">
            <i class="fa-solid fa-list-ul me-2 text-primary"></i>Daftar Aktivitas
        </span>
        <span class="text-muted" id="infoFilter" style="font-size:0.82rem;"></span>
    </div>
    <div id="listContainer">
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Memuat...</span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    const urlList = "{{ route('track.list') }}";

    function buildParams() {
        const from   = document.getElementById('filterFrom').value;
        const to     = document.getElementById('filterTo').value;
        const type   = document.getElementById('filterType').value;
        const action = document.getElementById('filterAction').value;
        const p = new URLSearchParams();
        if (from)          p.set('from',   from);
        if (to)            p.set('to',     to);
        if (type !== 'all')   p.set('type',   type);
        if (action !== 'all') p.set('action', action);
        return p;
    }

    function updateInfoLabel() {
        const from   = document.getElementById('filterFrom').value;
        const to     = document.getElementById('filterTo').value;
        const info   = document.getElementById('infoFilter');
        if (from || to) {
            const f = from ? new Date(from).toLocaleDateString('id-ID', {day:'2-digit',month:'short',year:'numeric'}) : '—';
            const t = to   ? new Date(to).toLocaleDateString('id-ID', {day:'2-digit',month:'short',year:'numeric'}) : '—';
            info.textContent = f + ' s/d ' + t;
        } else {
            info.textContent = 'Semua waktu';
        }
    }

    function loadList(page) {
        const container = document.getElementById('listContainer');
        container.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Memuat...</span></div></div>';

        const params = buildParams();
        if (page && page > 1) params.set('page', page);

        fetch(`${urlList}?${params}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.text())
        .then(html => {
            container.innerHTML = html;
            updateInfoLabel();
            bindPagination();
        })
        .catch(() => {
            container.innerHTML = '<div class="alert alert-danger m-3">Gagal memuat data. Coba muat ulang halaman.</div>';
        });
    }

    function bindPagination() {
        container.querySelectorAll('[data-page]').forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                loadList(this.dataset.page);
            });
        });
    }

    // Alias agar bisa dipakai di bindPagination closure
    const container = document.getElementById('listContainer');

    document.getElementById('btnApply').addEventListener('click', function () {
        loadList(1);
    });

    document.getElementById('btnReset').addEventListener('click', function () {
        document.getElementById('filterFrom').value   = '';
        document.getElementById('filterTo').value     = '';
        document.getElementById('filterType').value   = 'all';
        document.getElementById('filterAction').value = 'all';
        loadList(1);
    });

    // Enter di date input langsung apply
    ['filterFrom', 'filterTo'].forEach(function (id) {
        document.getElementById(id).addEventListener('keydown', function (e) {
            if (e.key === 'Enter') loadList(1);
        });
    });

    // Muat saat halaman pertama kali terbuka
    loadList(1);
})();
</script>
@endpush
