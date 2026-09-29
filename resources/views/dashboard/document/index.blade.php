@extends('dashboard.layouts.app')

@section('title', 'Penerbitan Dokumen')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
    .page-title {
        color: #1e293b;
        font-weight: 700;
        letter-spacing: -0.5px;
    }
    .btn-primary-custom {
        background-color: #2563eb;
        color: #ffffff;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.2s ease;
        box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2);
    }
    .btn-primary-custom:hover {
        background-color: #1d4ed8;
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 6px 10px -1px rgba(37, 99, 235, 0.3);
    }
    .stat-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        transition: all 0.2s ease;
    }
    .stat-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        transform: translateY(-3px);
    }
    .icon-box {
        width: 52px;
        height: 52px;
        border-radius: 10px;
    }
    .icon-box-primary { background-color: #eff6ff; color: #2563eb; }
    .icon-box-success { background-color: #f0fdf4; color: #16a34a; }
    .icon-box-info    { background-color: #f0f9ff; color: #0284c7; }
    .icon-box-warning { background-color: #fffbeb; color: #d97706; }

    .table-container {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        background-color: #ffffff;
    }
    .search-input-group .input-group-text,
    .search-input-group .form-control {
        border-color: #e2e8f0;
        background-color: #f8fafc;
        box-shadow: none;
        transition: all 0.2s;
    }
    .search-input-group .form-control:focus {
        border-color: #94a3b8;
        background-color: #ffffff;
    }
    .empty-state { color: #94a3b8; }

    /* Modal pilihan dokumen */
    .doc-choice-card {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem 1.25rem;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background-color: #f8fafc;
        text-decoration: none;
        color: #1e293b;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .doc-choice-card:hover {
        border-color: #2563eb;
        background-color: #eff6ff;
        color: #2563eb;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.12);
    }
    .doc-choice-icon {
        width: 44px;
        height: 44px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.1rem;
    }

    /* Animasi baris tabel slide dari kanan */
    @keyframes slideInFromRight {
        from {
            opacity: 0;
            transform: translateX(60px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    .row-animate {
        animation: slideInFromRight 0.35s ease both;
    }
</style>
@endpush

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="page-title mb-1">Penerbitan Dokumen</h4>
        <p class="text-secondary mb-0" style="font-size: 0.95rem;">Kelola dan pantau semua dokumen yang telah diterbitkan.</p>
    </div>
    <button type="button" class="btn-primary-custom d-flex align-items-center gap-2"
            data-bs-toggle="modal" data-bs-target="#modalPilihDokumen">
        <i class="fa-solid fa-plus"></i> <span>Penerbitan Dokumen</span>
    </button>
</div>

<!-- Statistik ringkas -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card h-100 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon-box icon-box-primary d-flex align-items-center justify-content-center flex-shrink-0 ms-1">
                    <i class="fa-solid fa-file-lines fa-lg"></i>
                </div>
                <div>
                    <div class="fs-4 fw-bold text-dark">{{ $recomendations->count() + $socmeds->count() + $newspapers->count() }}</div>
                    <div class="text-secondary fw-medium" style="font-size: 0.85rem;">Total Dokumen</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card h-100 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon-box icon-box-success d-flex align-items-center justify-content-center flex-shrink-0 ms-1">
                    <i class="fa-solid fa-file-signature fa-lg"></i>
                </div>
                <div>
                    <div class="fs-4 fw-bold text-dark">{{ $recomendations->count() }}</div>
                    <div class="text-secondary fw-medium" style="font-size: 0.85rem;">Surat Rekomendasi</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card h-100 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon-box icon-box-info d-flex align-items-center justify-content-center flex-shrink-0 ms-1">
                    <i class="fa-solid fa-hashtag fa-lg"></i>
                </div>
                <div>
                    <div class="fs-4 fw-bold text-dark">{{ $socmeds->count() }}</div>
                    <div class="text-secondary fw-medium" style="font-size: 0.85rem;">Media Sosial</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card h-100 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon-box icon-box-warning d-flex align-items-center justify-content-center flex-shrink-0 ms-1">
                    <i class="fa-solid fa-newspaper fa-lg"></i>
                </div>
                <div>
                    <div class="fs-4 fw-bold text-dark">{{ $newspapers->count() }}</div>
                    <div class="text-secondary fw-medium" style="font-size: 0.85rem;">Lampiran Koran</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel riwayat dokumen -->
<div class="table-container shadow-sm mb-5">
    <div class="border-bottom d-flex align-items-center justify-content-between px-4 py-3 bg-white">
        <span class="fw-semibold text-dark">Riwayat Penerbitan</span>
        <div class="input-group search-input-group" style="max-width: 280px;">
            <span class="input-group-text border-end-0">
                <i class="fa-solid fa-magnifying-glass text-muted"></i>
            </span>
            <input type="text" id="searchInput" class="form-control border-start-0 ps-0" placeholder="Cari dokumen...">
        </div>
    </div>
    <div class="p-0">
        @if($documents->isEmpty())
            <div class="text-center py-5 empty-state">
                <i class="fa-solid fa-folder-open mb-3 d-block" style="font-size: 3.5rem; opacity: 0.5;"></i>
                <h6 class="text-dark mb-1 fw-semibold">Belum ada dokumen</h6>
                <p class="mb-0" style="font-size: 0.9rem;">Dokumen yang Anda terbitkan akan muncul di sini.</p>
                <button type="button" class="btn btn-sm btn-outline-primary mt-3 fw-medium"
                        style="border-radius: 6px;"
                        data-bs-toggle="modal" data-bs-target="#modalPilihDokumen">
                    Buat Dokumen Pertama
                </button>
            </div>
        @else
            @include('dashboard.document.partials.history-list', ['documents' => $documents])
        @endif
    </div>
</div>

<!-- Modal Pilih Jenis Dokumen -->
<div class="modal fade" id="modalPilihDokumen" tabindex="-1" aria-labelledby="modalPilihDokumenLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header bg-light border-bottom px-4 pt-4 pb-3">
                <h5 class="modal-title fw-bold text-dark" id="modalPilihDokumenLabel">
                    <i class="fa-solid fa-file-circle-plus text-primary me-2"></i>Pilih Jenis Dokumen
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body px-4 py-4">
                <p class="text-secondary mb-4" style="font-size: 0.92rem;">Pilih jenis dokumen yang ingin diterbitkan.</p>
                <div class="d-flex flex-column gap-3">
                    <a href="{{ route('documents.recommendation') }}" class="doc-choice-card">
                        <div class="doc-choice-icon icon-box-success">
                            <i class="fa-solid fa-file-signature"></i>
                        </div>
                        <div>
                            <div class="fw-semibold">Buat Surat Rekomendasi</div>
                            <div class="text-secondary fw-normal" style="font-size: 0.83rem;">Surat rekomendasi komunikasi publik</div>
                        </div>
                        <i class="fa-solid fa-chevron-right ms-auto text-secondary" style="font-size: 0.8rem;"></i>
                    </a>
                    <a href="{{ route('documents.social-media') }}" class="doc-choice-card">
                        <div class="doc-choice-icon icon-box-info">
                            <i class="fa-solid fa-hashtag"></i>
                        </div>
                        <div>
                            <div class="fw-semibold">Buat Lampiran Media</div>
                            <div class="text-secondary fw-normal" style="font-size: 0.83rem;">Lampiran data media sosial</div>
                        </div>
                        <i class="fa-solid fa-chevron-right ms-auto text-secondary" style="font-size: 0.8rem;"></i>
                    </a>
                    <a href="{{ route('documents.newspaper') }}" class="doc-choice-card">
                        <div class="doc-choice-icon icon-box-warning">
                            <i class="fa-solid fa-newspaper"></i>
                        </div>
                        <div>
                            <div class="fw-semibold">Buat Lampiran Koran</div>
                            <div class="text-secondary fw-normal" style="font-size: 0.83rem;">Lampiran data pemberitaan koran</div>
                        </div>
                        <i class="fa-solid fa-chevron-right ms-auto text-secondary" style="font-size: 0.8rem;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function () {

    /* ---- Flash: simpan berhasil ---- */
    @if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Berhasil Disimpan',
        text: '{{ session('success') }}',
        confirmButtonColor: '#2563eb',
        confirmButtonText: 'Oke',
        timer: 4000,
        timerProgressBar: true,
    });
    @endif

    /* ---- Flash: hapus berhasil ---- */
    @if(session('success_delete'))
    Swal.fire({
        icon: 'success',
        title: 'Berhasil Dihapus',
        text: '{{ session('success_delete') }}',
        confirmButtonColor: '#2563eb',
        confirmButtonText: 'Oke',
        timer: 3000,
        timerProgressBar: true,
    });
    @endif

    /* ---- Animasi baris slide dari kanan (setelah flash, delay sedikit) ---- */
    function animateRows() {
        var rows = document.querySelectorAll('.history-row');
        rows.forEach(function (row, i) {
            row.style.animationDelay = (i * 0.06) + 's';
            row.classList.add('row-animate');
        });
    }

    @if(session('success') || session('success_delete'))
    /* Beri waktu SweetAlert muncul dulu, baru animasi baris */
    setTimeout(animateRows, 400);
    @else
    animateRows();
    @endif

    /* ---- Pencarian live di tabel ---- */
    var searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            var q = this.value.toLowerCase();
            document.querySelectorAll('.history-row').forEach(function (row) {
                var text = row.textContent.toLowerCase();
                row.style.display = text.includes(q) ? '' : 'none';
            });
        });
    }

})();
</script>
@endpush
