<style>
    .history-table thead th {
        background-color: #f8fafc;
        color: #64748b;
        font-size: 0.78rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #e2e8f0;
        padding: 12px 16px;
        white-space: nowrap;
    }
    .history-table tbody td {
        padding: 14px 16px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.9rem;
        color: #334155;
    }
    .history-table tbody tr:last-child td {
        border-bottom: none;
    }
    .history-table tbody tr:hover td {
        background-color: #f8fafc;
    }
    .badge-jenis {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 0.78rem;
        font-weight: 600;
    }
    .badge-rekomendasi {
        background-color: #f0fdf4;
        color: #16a34a;
        border: 1px solid #bbf7d0;
    }
    .btn-aksi {
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 500;
        border: 1px solid transparent;
        transition: all 0.18s ease;
        line-height: 1;
    }
    .btn-aksi-edit {
        background-color: #eff6ff;
        color: #2563eb;
        border-color: #bfdbfe;
    }
    .btn-aksi-edit:hover {
        background-color: #dbeafe;
        color: #1d4ed8;
    }
    .btn-aksi-hapus {
        background-color: #fef2f2;
        color: #dc2626;
        border-color: #fecaca;
    }
    .btn-aksi-hapus:hover {
        background-color: #fee2e2;
        color: #b91c1c;
    }
    .btn-aksi-unduh {
        background-color: #f0fdf4;
        color: #16a34a;
        border-color: #bbf7d0;
    }
    .btn-aksi-unduh:hover {
        background-color: #dcfce7;
        color: #15803d;
    }
    .modal-action-item {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        padding: 0.85rem 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background-color: #f8fafc;
        text-decoration: none;
        color: #1e293b;
        font-weight: 500;
        font-size: 0.92rem;
        transition: all 0.18s ease;
        cursor: pointer;
        width: 100%;
        text-align: left;
    }
    .modal-action-item:hover {
        border-color: #94a3b8;
        background-color: #f1f5f9;
        color: #0f172a;
    }
    .modal-action-item.danger {
        color: #dc2626;
        border-color: #fecaca;
        background-color: #fef2f2;
    }
    .modal-action-item.danger:hover {
        background-color: #fee2e2;
        border-color: #fca5a5;
        color: #b91c1c;
    }
    .modal-action-item.disabled-item {
        opacity: 0.45;
        cursor: not-allowed;
        pointer-events: none;
    }
    .modal-action-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 0.95rem;
    }
    .dev-badge {
        font-size: 0.68rem;
        font-weight: 600;
        background-color: #e2e8f0;
        color: #64748b;
        border-radius: 4px;
        padding: 2px 6px;
        margin-left: auto;
        white-space: nowrap;
    }
    /* Baris tersembunyi (di atas 20) */
    .history-row-hidden {
        display: none;
    }
    /* Tombol lihat semua */
    .btn-lihat-semua {
        display: block;
        width: 100%;
        padding: 12px;
        background-color: #f8fafc;
        border: none;
        border-top: 1px solid #e2e8f0;
        color: #2563eb;
        font-size: 0.88rem;
        font-weight: 600;
        text-align: center;
        cursor: pointer;
        transition: background-color 0.18s ease;
    }
    .btn-lihat-semua:hover {
        background-color: #eff6ff;
    }
    .btn-lihat-semua i {
        margin-right: 6px;
    }
</style>

@php $limit = 20; @endphp

<table class="table history-table mb-0">
    <thead>
        <tr>
            <th style="width: 40px;">#</th>
            <th>Jenis Dokumen</th>
            <th>Nomor Surat</th>
            <th>Dibuat</th>
            <th style="width: 160px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($recomendations as $index => $rec)
        <tr class="history-row {{ $index >= $limit ? 'history-row-hidden' : '' }}" data-id="{{ $rec->id }}">
            <td class="text-secondary">{{ $index + 1 }}</td>
            <td>
                <span class="badge-jenis badge-rekomendasi">
                    <i class="fa-solid fa-file-signature" style="font-size: 0.75rem;"></i>
                    Surat Rekomendasi
                </span>
            </td>
            <td>
                <span class="fw-medium">{{ $rec->reference_number ?: '-' }}</span>
            </td>
            <td class="text-secondary" style="font-size: 0.85rem;">
                {{ $rec->created_at->format('d M Y, H:i') }}
            </td>
            <td>
                <div class="d-flex gap-1">
                    <button type="button"
                            class="btn-aksi btn-aksi-edit"
                            title="Edit"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEdit-{{ $rec->id }}">
                        <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                    </button>
                    <button type="button"
                            class="btn-aksi btn-aksi-hapus"
                            title="Hapus"
                            data-bs-toggle="modal"
                            data-bs-target="#modalHapus-{{ $rec->id }}">
                        <i class="fa-solid fa-trash me-1"></i> Hapus
                    </button>
                    <button type="button"
                            class="btn-aksi btn-aksi-unduh"
                            title="Unduh"
                            data-bs-toggle="modal"
                            data-bs-target="#modalUnduh-{{ $rec->id }}">
                        <i class="fa-solid fa-download me-1"></i> Unduh
                    </button>
                </div>
            </td>
        </tr>

        {{-- MODAL EDIT --}}
        <div class="modal fade" id="modalEdit-{{ $rec->id }}" tabindex="-1"
             aria-labelledby="modalEditLabel-{{ $rec->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow" style="border-radius: 16px; overflow: hidden;">
                    <div class="modal-header bg-light border-bottom px-4 pt-4 pb-3">
                        <h5 class="modal-title fw-bold text-dark" id="modalEditLabel-{{ $rec->id }}">
                            <i class="fa-solid fa-pen-to-square text-primary me-2"></i>Edit Dokumen
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body px-4 py-4">
                        <p class="text-secondary mb-4" style="font-size: 0.88rem;">
                            Pilih bagian dokumen yang ingin diedit.
                        </p>
                        <div class="d-flex flex-column gap-3">
                            <a href="{{ route('documents.recommendation.edit', $rec->uuid ?? $rec->id) }}"
                               class="modal-action-item">
                                <div class="modal-action-icon" style="background-color: #f0fdf4; color: #16a34a;">
                                    <i class="fa-solid fa-file-signature"></i>
                                </div>
                                <span>Edit Surat Rekomendasi</span>
                                <i class="fa-solid fa-chevron-right ms-auto text-secondary" style="font-size: 0.75rem;"></i>
                            </a>
                            <div class="modal-action-item disabled-item">
                                <div class="modal-action-icon" style="background-color: #f0f9ff; color: #0284c7;">
                                    <i class="fa-solid fa-hashtag"></i>
                                </div>
                                <span>Buat Lampiran Media</span>
                                <span class="dev-badge">Segera Hadir</span>
                            </div>
                            <div class="modal-action-item disabled-item">
                                <div class="modal-action-icon" style="background-color: #fffbeb; color: #d97706;">
                                    <i class="fa-solid fa-newspaper"></i>
                                </div>
                                <span>Buat Lampiran Koran</span>
                                <span class="dev-badge">Segera Hadir</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL HAPUS --}}
        <div class="modal fade" id="modalHapus-{{ $rec->id }}" tabindex="-1"
             aria-labelledby="modalHapusLabel-{{ $rec->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow" style="border-radius: 16px; overflow: hidden;">
                    <div class="modal-header bg-light border-bottom px-4 pt-4 pb-3">
                        <h5 class="modal-title fw-bold text-dark" id="modalHapusLabel-{{ $rec->id }}">
                            <i class="fa-solid fa-trash text-danger me-2"></i>Hapus Dokumen
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body px-4 py-4">
                        <p class="text-secondary mb-4" style="font-size: 0.88rem;">
                            Pilih bagian yang ingin dihapus. Tindakan ini tidak dapat dibatalkan.
                        </p>
                        <div class="d-flex flex-column gap-3">
                            {{-- Tombol hapus pakai data-* lalu dikonfirmasi via SweetAlert2 di JS --}}
                            <button type="button"
                                    class="modal-action-item danger btn-konfirmasi-hapus"
                                    data-form-id="formHapusRek-{{ $rec->id }}"
                                    data-nomor="{{ $rec->reference_number ?: 'surat ini' }}">
                                <div class="modal-action-icon" style="background-color: #fef2f2; color: #dc2626;">
                                    <i class="fa-solid fa-file-signature"></i>
                                </div>
                                <span>Hapus Surat Rekomendasi</span>
                            </button>
                            <form id="formHapusRek-{{ $rec->id }}"
                                  action="{{ route('documents.recommendation.destroy', $rec->uuid ?? $rec->id) }}"
                                  method="POST" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>

                            <div class="modal-action-item disabled-item">
                                <div class="modal-action-icon" style="background-color: #fef2f2; color: #dc2626;">
                                    <i class="fa-solid fa-hashtag"></i>
                                </div>
                                <span>Hapus Lampiran Media</span>
                                <span class="dev-badge">Segera Hadir</span>
                            </div>
                            <div class="modal-action-item disabled-item">
                                <div class="modal-action-icon" style="background-color: #fef2f2; color: #dc2626;">
                                    <i class="fa-solid fa-newspaper"></i>
                                </div>
                                <span>Hapus Lampiran Koran</span>
                                <span class="dev-badge">Segera Hadir</span>
                            </div>
                            <div class="modal-action-item disabled-item">
                                <div class="modal-action-icon" style="background-color: #fef2f2; color: #7f1d1d;">
                                    <i class="fa-solid fa-trash-can"></i>
                                </div>
                                <span>Hapus Semua</span>
                                <span class="dev-badge">Segera Hadir</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL UNDUH --}}
        <div class="modal fade" id="modalUnduh-{{ $rec->id }}" tabindex="-1"
             aria-labelledby="modalUnduhLabel-{{ $rec->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow" style="border-radius: 16px; overflow: hidden;">
                    <div class="modal-header bg-light border-bottom px-4 pt-4 pb-3">
                        <h5 class="modal-title fw-bold text-dark" id="modalUnduhLabel-{{ $rec->id }}">
                            <i class="fa-solid fa-download text-success me-2"></i>Unduh Dokumen
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body px-4 py-4">
                        <p class="text-secondary mb-4" style="font-size: 0.88rem;">
                            Pilih dokumen yang ingin diunduh dalam format PDF.
                        </p>
                        <div class="d-flex flex-column gap-3">
                            <a href="{{ route('documents.recommendation.download-pdf', $rec->uuid ?? $rec->id) }}"
                               class="modal-action-item">
                                <div class="modal-action-icon" style="background-color: #f0fdf4; color: #16a34a;">
                                    <i class="fa-solid fa-file-pdf"></i>
                                </div>
                                <span>Unduh Surat Rekomendasi</span>
                                <i class="fa-solid fa-chevron-right ms-auto text-secondary" style="font-size: 0.75rem;"></i>
                            </a>
                            <div class="modal-action-item disabled-item">
                                <div class="modal-action-icon" style="background-color: #f0f9ff; color: #0284c7;">
                                    <i class="fa-solid fa-file-pdf"></i>
                                </div>
                                <span>Unduh Lampiran Media</span>
                                <span class="dev-badge">Segera Hadir</span>
                            </div>
                            <div class="modal-action-item disabled-item">
                                <div class="modal-action-icon" style="background-color: #fffbeb; color: #d97706;">
                                    <i class="fa-solid fa-file-pdf"></i>
                                </div>
                                <span>Unduh Lampiran Koran</span>
                                <span class="dev-badge">Segera Hadir</span>
                            </div>
                            <div class="modal-action-item disabled-item">
                                <div class="modal-action-icon" style="background-color: #f8fafc; color: #475569;">
                                    <i class="fa-solid fa-file-zipper"></i>
                                </div>
                                <span>Unduh Semua</span>
                                <span class="dev-badge">Segera Hadir</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @endforeach
    </tbody>
</table>

{{-- Tombol lihat semua, hanya muncul jika total > 20 --}}
@if($recomendations->count() > $limit)
<button type="button" class="btn-lihat-semua" id="btnLihatSemua">
    <i class="fa-solid fa-chevron-down"></i>
    Lihat Semua ({{ $recomendations->count() }} dokumen)
</button>
@endif

<script>
(function () {
    /* ---- Tombol Lihat Semua ---- */
    var btnLihat = document.getElementById('btnLihatSemua');
    if (btnLihat) {
        btnLihat.addEventListener('click', function () {
            document.querySelectorAll('.history-row-hidden').forEach(function (row) {
                row.classList.remove('history-row-hidden');
                row.classList.add('row-animate');
            });
            btnLihat.style.display = 'none';
        });
    }

    /* ---- SweetAlert2: konfirmasi hapus ---- */
    document.querySelectorAll('.btn-konfirmasi-hapus').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var formId = btn.getAttribute('data-form-id');
            var nomor  = btn.getAttribute('data-nomor');

            /* Tutup modal Bootstrap dulu sebelum Swal muncul */
            var modalEl = btn.closest('.modal');
            if (modalEl) {
                var bsModal = bootstrap.Modal.getInstance(modalEl);
                if (bsModal) bsModal.hide();
            }

            Swal.fire({
                title: 'Hapus Surat Rekomendasi?',
                html: 'Nomor surat <strong>' + nomor + '</strong> akan dihapus permanen beserta semua data terkait.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then(function (result) {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        });
    });
})();
</script>
