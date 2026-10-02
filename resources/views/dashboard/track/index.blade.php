@extends('dashboard.layouts.app')

@section('title', 'Riwayat Aktivitas')

@push('styles')
<style>
    .filter-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px 24px;
    }
    .filter-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        margin-bottom: 6px;
    }
    .btn-filter-reset {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        color: #475569;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 500;
        padding: 8px 16px;
        transition: all 0.18s ease;
    }
    .btn-filter-reset:hover {
        background: #e2e8f0;
        color: #1e293b;
    }
    .btn-filter-apply {
        background: #2563eb;
        border: 1px solid #2563eb;
        color: #fff;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 500;
        padding: 8px 20px;
        transition: all 0.18s ease;
    }
    .btn-filter-apply:hover {
        background: #1d4ed8;
        border-color: #1d4ed8;
        color: #fff;
    }
    .track-wrapper {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
    }
    .track-header {
        padding: 16px 24px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    #listContainer {
        min-height: 200px;
    }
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
