<style>
    /* ── M3 Table ── */
    .history-table thead th {
        background-color: #EAEEF5;
        color: #43474E;
        font-size: 0.76rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        border-bottom: 1px solid #C3C7CF;
        padding: 12px 16px;
        white-space: nowrap;
        font-family: 'Roboto', sans-serif;
    }
    .history-table tbody td {
        padding: 14px 16px;
        vertical-align: middle;
        border-bottom: 1px solid #EAEEF5;
        font-size: 0.9rem;
        color: #1A1C1E;
        font-family: 'Roboto', sans-serif;
    }
    .history-table tbody tr:last-child td { border-bottom: none; }
    .history-table tbody tr:hover td { background-color: #F7F9FC; }

    /* ── M3 Tonal Assist Chips — document badges ── */
    .doc-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 9px;
        border-radius: 9999px;
        font-size: 0.74rem;
        font-weight: 600;
        margin-right: 4px;
        margin-bottom: 3px;
    }
    .doc-badge-rek  { background-color: #C8F0D8; color: #0A4F26; border: 1px solid #86EFAC; }
    .doc-badge-med  { background-color: #C6E8FF; color: #00325B; border: 1px solid #7DD3FC; }
    .doc-badge-kor  { background-color: #FDEDC7; color: #4B3A00; border: 1px solid #FCD34D; }
    .doc-badge-none { background-color: #EAEEF5; color: #73777F; border: 1px solid #C3C7CF; font-style: italic; }

    /* ── M3 action buttons ── */
    .btn-aksi {
        padding: 6px 12px;
        border-radius: 9999px;
        font-size: 0.78rem;
        font-weight: 500;
        border: 1px solid transparent;
        transition: background-color 0.18s ease, box-shadow 0.18s ease;
        line-height: 1.2;
        font-family: 'Roboto', sans-serif;
    }
    .btn-aksi-edit  { background-color: #D8E6FF; color: #001946; border-color: #A8C4F4; }
    .btn-aksi-edit:hover  { background-color: #BDD4FF; color: #001946; }
    .btn-aksi-hapus { background-color: #FFDAD6; color: #410002; border-color: #FFB4AB; }
    .btn-aksi-hapus:hover { background-color: #FFB4AB; color: #410002; }
    .btn-aksi-unduh { background-color: #C8F0D8; color: #0A4F26; border-color: #86EFAC; }
    .btn-aksi-unduh:hover { background-color: #A6E8C0; color: #0A4F26; }

    /* ── M3 Modal action list items ── */
    .modal-action-item {
        display: flex;
        align-items: center;
        gap: 0.875rem;
        padding: 0.875rem 1rem;
        border: 1px solid #C3C7CF;
        border-radius: 12px;
        background-color: #EAEEF5;
        text-decoration: none;
        color: #1A1C1E;
        font-weight: 500;
        font-size: 0.9rem;
        transition: background-color 0.18s ease, border-color 0.18s ease;
        cursor: pointer;
        width: 100%;
        text-align: left;
        font-family: 'Roboto', sans-serif;
    }
    .modal-action-item:hover { border-color: #73777F; background-color: #E0E4EC; color: #1A1C1E; }
    .modal-action-item.danger { color: #410002; border-color: #FFB4AB; background-color: #FFDAD6; }
    .modal-action-item.danger:hover { background-color: #FFB4AB; border-color: #FF897D; color: #410002; }
    .modal-action-item.disabled-item { opacity: 0.4; cursor: not-allowed; pointer-events: none; }

    .modal-action-icon {
        width: 36px; height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 0.92rem;
    }
    .dev-badge {
        font-size: 0.68rem; font-weight: 600;
        background-color: #EAEEF5; color: #43474E;
        border-radius: 9999px; padding: 2px 8px;
        margin-left: auto; white-space: nowrap;
    }

    .history-row-hidden { display: none; }

    /* ── M3 "Lihat Semua" tonal button ── */
    .btn-lihat-semua {
        display: block; width: 100%; padding: 13px;
        background-color: #EAEEF5; border: none;
        border-top: 1px solid #C3C7CF;
        color: #1A6EE8; font-size: 0.875rem; font-weight: 600;
        text-align: center; cursor: pointer;
        transition: background-color 0.18s ease;
        font-family: 'Roboto', sans-serif;
    }
    .btn-lihat-semua:hover { background-color: #D8E6FF; }
    .btn-lihat-semua i { margin-right: 6px; }
</style>

@php $limit = 20; $rowNum = 0; @endphp

<table class="table history-table mb-0">
    <thead>
        <tr>
            <th style="width:40px;">#</th>
            <th>Dokumen dalam Paket</th>
            <th>No. Surat</th>
            <th>Dibuat</th>
            <th style="width:160px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($bundles as $index => $bundle)
        {{-- Skip paket yang sama sekali kosong --}}
        @if(!$bundle->recomendation && !$bundle->socmed && !$bundle->newspaper)
            @continue
        @endif
        @php $bid = 'b-' . $bundle->id; $rowNum++; @endphp
        <tr class="history-row {{ $rowNum > $limit ? 'history-row-hidden' : '' }}" data-id="{{ $bundle->id }}">
            <td class="text-secondary">{{ $rowNum }}</td>

            {{-- Badge dokumen yang ada di bundle ini --}}
            <td>
                <div class="d-flex flex-wrap align-items-center">
                    @if($bundle->recomendation)
                        <span class="doc-badge doc-badge-rek">
                            <i class="fa-solid fa-file-signature" style="font-size:.7rem;"></i> Rekomendasi
                        </span>
                    @endif
                    @if($bundle->socmed)
                        <span class="doc-badge doc-badge-med">
                            <i class="fa-solid fa-hashtag" style="font-size:.7rem;"></i> Media Sosial
                        </span>
                    @endif
                    @if($bundle->newspaper)
                        <span class="doc-badge doc-badge-kor">
                            <i class="fa-solid fa-newspaper" style="font-size:.7rem;"></i> Koran
                        </span>
                    @endif
                    @if(!$bundle->recomendation && !$bundle->socmed && !$bundle->newspaper)
                        <span class="doc-badge doc-badge-none">Kosong</span>
                    @endif
                </div>
            </td>

            {{-- No. Surat dari rekomendasi jika ada --}}
            <td>
                <span class="{{ $bundle->recomendation ? 'fw-medium' : 'text-secondary' }}">
                    {{ $bundle->recomendation?->reference_number ?: '-' }}
                </span>
            </td>

            <td class="text-secondary" style="font-size:0.85rem;">
                {{ $bundle->created_at->format('d M Y, H:i') }}
            </td>

            <td>
                <div class="d-flex gap-1">
                    <button type="button" class="btn-aksi btn-aksi-edit"
                            data-bs-toggle="modal" data-bs-target="#modalEdit-{{ $bid }}">
                        <i class="fa-solid fa-file-pen"></i>
                    </button>
                    <button type="button" class="btn-aksi btn-aksi-hapus"
                            data-bs-toggle="modal" data-bs-target="#modalHapus-{{ $bid }}">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                    <button type="button" class="btn-aksi btn-aksi-unduh"
                            data-bs-toggle="modal" data-bs-target="#modalUnduh-{{ $bid }}">
                        <i class="fa-solid fa-download"></i>
                    </button>
                </div>
            </td>
        </tr>

        {{-- ======================================================
             MODAL EDIT — 3 pilihan: edit yg ada, buat yg belum ada
             ====================================================== --}}
        <div class="modal fade" id="modalEdit-{{ $bid }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow" style="border-radius:16px;overflow:hidden;">
                    <div class="modal-header bg-light border-bottom px-4 pt-4 pb-3">
                        <h5 class="modal-title fw-bold text-dark">
                            <i class="fa-solid fa-pen-to-square text-primary me-2"></i>Edit / Buat Dokumen
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body px-4 py-4">
                        <p class="text-secondary mb-4" style="font-size:0.88rem;">
                            Pilih dokumen yang ingin diedit atau dibuat.
                        </p>
                        <div class="d-flex flex-column gap-3">

                            {{-- Surat Rekomendasi --}}
                            @if($bundle->recomendation)
                                <a href="{{ route('documents.recommendation.edit', $bundle->recomendation->uuid) }}"
                                   class="modal-action-item">
                                    <div class="modal-action-icon" style="background-color:#f0fdf4;color:#16a34a;">
                                        <i class="fa-solid fa-file-signature"></i>
                                    </div>
                                    <div>
                                        <div>Edit Surat Rekomendasi</div>
                                        <div style="font-size:0.78rem;color:#64748b;font-weight:400;">{{ $bundle->recomendation->reference_number }}</div>
                                    </div>
                                    <i class="fa-solid fa-chevron-right ms-auto text-secondary" style="font-size:0.75rem;"></i>
                                </a>
                            @else
                                <a href="{{ route('documents.recommendation') }}" class="modal-action-item">
                                    <div class="modal-action-icon" style="background-color:#f0fdf4;color:#16a34a;">
                                        <i class="fa-solid fa-file-signature"></i>
                                    </div>
                                    <div>
                                        <div>Buat Surat Rekomendasi</div>
                                        <div style="font-size:0.78rem;color:#94a3b8;font-weight:400;">Belum dibuat</div>
                                    </div>
                                    <i class="fa-solid fa-chevron-right ms-auto text-secondary" style="font-size:0.75rem;"></i>
                                </a>
                            @endif

                            {{-- Lampiran Media Sosial --}}
                            @if($bundle->socmed)
                                <a href="{{ route('documents.social-media.edit', $bundle->socmed->uuid) }}"
                                   class="modal-action-item">
                                    <div class="modal-action-icon" style="background-color:#f0f9ff;color:#0284c7;">
                                        <i class="fa-solid fa-hashtag"></i>
                                    </div>
                                    <div>
                                        <div>Edit Lampiran Media Sosial</div>
                                        <div style="font-size:0.78rem;color:#64748b;font-weight:400;">Sudah dibuat</div>
                                    </div>
                                    <i class="fa-solid fa-chevron-right ms-auto text-secondary" style="font-size:0.75rem;"></i>
                                </a>
                            @else
                                <a href="{{ route('documents.social-media') }}?bundle_uuid={{ $bundle->uuid }}" class="modal-action-item">
                                    <div class="modal-action-icon" style="background-color:#f0f9ff;color:#0284c7;">
                                        <i class="fa-solid fa-hashtag"></i>
                                    </div>
                                    <div>
                                        <div>Buat Lampiran Media Sosial</div>
                                        <div style="font-size:0.78rem;color:#94a3b8;font-weight:400;">Belum dibuat</div>
                                    </div>
                                    <i class="fa-solid fa-chevron-right ms-auto text-secondary" style="font-size:0.75rem;"></i>
                                </a>
                            @endif

                            {{-- Lampiran Koran --}}
                            @if($bundle->newspaper)
                                <a href="{{ route('documents.newspaper.edit', $bundle->newspaper->uuid) }}"
                                   class="modal-action-item">
                                    <div class="modal-action-icon" style="background-color:#fffbeb;color:#d97706;">
                                        <i class="fa-solid fa-newspaper"></i>
                                    </div>
                                    <div>
                                        <div>Edit Lampiran Koran</div>
                                        <div style="font-size:0.78rem;color:#64748b;font-weight:400;">Sudah dibuat</div>
                                    </div>
                                    <i class="fa-solid fa-chevron-right ms-auto text-secondary" style="font-size:0.75rem;"></i>
                                </a>
                            @else
                                <a href="{{ route('documents.newspaper') }}?bundle_uuid={{ $bundle->uuid }}" class="modal-action-item">
                                    <div class="modal-action-icon" style="background-color:#fffbeb;color:#d97706;">
                                        <i class="fa-solid fa-newspaper"></i>
                                    </div>
                                    <div>
                                        <div>Buat Lampiran Koran</div>
                                        <div style="font-size:0.78rem;color:#94a3b8;font-weight:400;">Belum dibuat</div>
                                    </div>
                                    <i class="fa-solid fa-chevron-right ms-auto text-secondary" style="font-size:0.75rem;"></i>
                                </a>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ======================================================
             MODAL HAPUS
             ====================================================== --}}
        <div class="modal fade" id="modalHapus-{{ $bid }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow" style="border-radius:16px;overflow:hidden;">
                    <div class="modal-header bg-light border-bottom px-4 pt-4 pb-3">
                        <h5 class="modal-title fw-bold text-dark">
                            <i class="fa-solid fa-trash text-danger me-2"></i>Hapus Dokumen
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body px-4 py-4">
                        <p class="text-secondary mb-4" style="font-size:0.88rem;">Pilih dokumen yang ingin dihapus. Tindakan tidak dapat dibatalkan.</p>
                        <div class="d-flex flex-column gap-3">

                            {{-- Hapus Rekomendasi --}}
                            @if($bundle->recomendation)
                                <button type="button"
                                        class="modal-action-item danger btn-konfirmasi-hapus"
                                        data-form-id="formHapus-rek-{{ $bid }}"
                                        data-label="{{ $bundle->recomendation->reference_number ?: 'surat ini' }}"
                                        data-jenis="Surat Rekomendasi">
                                    <div class="modal-action-icon" style="background-color:#fef2f2;color:#dc2626;">
                                        <i class="fa-solid fa-file-signature"></i>
                                    </div>
                                    <span>Hapus Surat Rekomendasi</span>
                                </button>
                                <form id="formHapus-rek-{{ $bid }}"
                                      action="{{ route('documents.recommendation.destroy', $bundle->recomendation->uuid) }}"
                                      method="POST" class="d-none">
                                    @csrf @method('DELETE')
                                </form>
                            @else
                                <div class="modal-action-item disabled-item">
                                    <div class="modal-action-icon" style="background-color:#f1f5f9;color:#94a3b8;">
                                        <i class="fa-solid fa-file-signature"></i>
                                    </div>
                                    <span class="text-secondary">Hapus Surat Rekomendasi</span>
                                    <span class="dev-badge ms-auto">Belum dibuat</span>
                                </div>
                            @endif

                            {{-- Hapus Medsos --}}
                            @if($bundle->socmed)
                                <button type="button"
                                        class="modal-action-item danger btn-konfirmasi-hapus"
                                        data-form-id="formHapus-med-{{ $bid }}"
                                        data-label="lampiran media sosial ini"
                                        data-jenis="Lampiran Media Sosial">
                                    <div class="modal-action-icon" style="background-color:#fef2f2;color:#dc2626;">
                                        <i class="fa-solid fa-hashtag"></i>
                                    </div>
                                    <span>Hapus Lampiran Media Sosial</span>
                                </button>
                                <form id="formHapus-med-{{ $bid }}"
                                      action="{{ route('documents.social-media.destroy', $bundle->socmed->uuid) }}"
                                      method="POST" class="d-none">
                                    @csrf @method('DELETE')
                                </form>
                            @else
                                <div class="modal-action-item disabled-item">
                                    <div class="modal-action-icon" style="background-color:#f1f5f9;color:#94a3b8;">
                                        <i class="fa-solid fa-hashtag"></i>
                                    </div>
                                    <span class="text-secondary">Hapus Lampiran Media Sosial</span>
                                    <span class="dev-badge ms-auto">Belum dibuat</span>
                                </div>
                            @endif

                            {{-- Hapus Koran --}}
                            @if($bundle->newspaper)
                                <button type="button"
                                        class="modal-action-item danger btn-konfirmasi-hapus"
                                        data-form-id="formHapus-kor-{{ $bid }}"
                                        data-label="lampiran koran ini"
                                        data-jenis="Lampiran Koran">
                                    <div class="modal-action-icon" style="background-color:#fef2f2;color:#dc2626;">
                                        <i class="fa-solid fa-newspaper"></i>
                                    </div>
                                    <span>Hapus Lampiran Koran</span>
                                </button>
                                <form id="formHapus-kor-{{ $bid }}"
                                      action="{{ route('documents.newspaper.destroy', $bundle->newspaper->uuid) }}"
                                      method="POST" class="d-none">
                                    @csrf @method('DELETE')
                                </form>
                            @else
                                <div class="modal-action-item disabled-item">
                                    <div class="modal-action-icon" style="background-color:#f1f5f9;color:#94a3b8;">
                                        <i class="fa-solid fa-newspaper"></i>
                                    </div>
                                    <span class="text-secondary">Hapus Lampiran Koran</span>
                                    <span class="dev-badge ms-auto">Belum dibuat</span>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ======================================================
             MODAL UNDUH — 3 tombol download terpisah
             ====================================================== --}}
        <div class="modal fade" id="modalUnduh-{{ $bid }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow" style="border-radius:16px;overflow:hidden;">
                    <div class="modal-header bg-light border-bottom px-4 pt-4 pb-3">
                        <h5 class="modal-title fw-bold text-dark">
                            <i class="fa-solid fa-download text-success me-2"></i>Unduh Dokumen
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body px-4 py-4">
                        <p class="text-secondary mb-4" style="font-size:0.88rem;">Pilih dokumen yang ingin diunduh dalam format PDF.</p>
                        <div class="d-flex flex-column gap-3">

                            {{-- Unduh Semua (Surat Siap Jadi) --}}
                            <a href="{{ route('documents.download-all', $bundle->uuid) }}"
                               class="modal-action-item" target="_blank"
                               style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);border-color:#86efac;">
                                <div class="modal-action-icon" style="background-color:#16a34a;color:#fff;">
                                    <i class="fa-solid fa-file-zipper"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">Unduh Surat Siap Jadi</div>
                                    <div style="font-size:0.78rem;color:#15803d;font-weight:400;">Rekomendasi + Media + Koran dalam 1 PDF</div>
                                </div>
                                <i class="fa-solid fa-chevron-right ms-auto text-secondary" style="font-size:0.75rem;"></i>
                            </a>

                            <hr style="margin:4px 0;border-color:#e2e8f0;">

                            {{-- Unduh Rekomendasi --}}
                            @if($bundle->recomendation)
                                <a href="{{ route('documents.recommendation.download-pdf', $bundle->recomendation->uuid) }}"
                                   class="modal-action-item" target="_blank">
                                    <div class="modal-action-icon" style="background-color:#f0fdf4;color:#16a34a;">
                                        <i class="fa-solid fa-file-pdf"></i>
                                    </div>
                                    <span>Unduh Surat Rekomendasi</span>
                                    <i class="fa-solid fa-chevron-right ms-auto text-secondary" style="font-size:0.75rem;"></i>
                                </a>
                            @else
                                <div class="modal-action-item disabled-item">
                                    <div class="modal-action-icon" style="background-color:#f1f5f9;color:#94a3b8;">
                                        <i class="fa-solid fa-file-pdf"></i>
                                    </div>
                                    <span class="text-secondary">Unduh Surat Rekomendasi</span>
                                    <span class="dev-badge ms-auto">Belum dibuat</span>
                                </div>
                            @endif

                            {{-- Unduh Medsos --}}
                            @if($bundle->socmed)
                                <a href="{{ route('documents.social-media.download-pdf', $bundle->socmed->uuid) }}"
                                   class="modal-action-item" target="_blank">
                                    <div class="modal-action-icon" style="background-color:#f0f9ff;color:#0284c7;">
                                        <i class="fa-solid fa-file-pdf"></i>
                                    </div>
                                    <span>Unduh Lampiran Media Sosial</span>
                                    <i class="fa-solid fa-chevron-right ms-auto text-secondary" style="font-size:0.75rem;"></i>
                                </a>
                            @else
                                <div class="modal-action-item disabled-item">
                                    <div class="modal-action-icon" style="background-color:#f1f5f9;color:#94a3b8;">
                                        <i class="fa-solid fa-file-pdf"></i>
                                    </div>
                                    <span class="text-secondary">Unduh Lampiran Media Sosial</span>
                                    <span class="dev-badge ms-auto">Belum dibuat</span>
                                </div>
                            @endif

                            {{-- Unduh Koran --}}
                            @if($bundle->newspaper)
                                <a href="{{ route('documents.newspaper.download-pdf', $bundle->newspaper->uuid) }}"
                                   class="modal-action-item" target="_blank">
                                    <div class="modal-action-icon" style="background-color:#fffbeb;color:#d97706;">
                                        <i class="fa-solid fa-file-pdf"></i>
                                    </div>
                                    <span>Unduh Lampiran Koran</span>
                                    <i class="fa-solid fa-chevron-right ms-auto text-secondary" style="font-size:0.75rem;"></i>
                                </a>
                            @else
                                <div class="modal-action-item disabled-item">
                                    <div class="modal-action-icon" style="background-color:#f1f5f9;color:#94a3b8;">
                                        <i class="fa-solid fa-file-pdf"></i>
                                    </div>
                                    <span class="text-secondary">Unduh Lampiran Koran</span>
                                    <span class="dev-badge ms-auto">Belum dibuat</span>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>

        @endforeach
    </tbody>
</table>

@if($rowNum > $limit)
<button type="button" class="btn-lihat-semua" id="btnLihatSemua">
    <i class="fa-solid fa-chevron-down"></i>
    Lihat Semua ({{ $rowNum }} paket dokumen)
</button>
@endif

<script>
(function () {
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

    document.querySelectorAll('.btn-konfirmasi-hapus').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var formId = btn.getAttribute('data-form-id');
            var label  = btn.getAttribute('data-label');
            var jenis  = btn.getAttribute('data-jenis');

            var modalEl = btn.closest('.modal');
            if (modalEl) {
                var bsModal = bootstrap.Modal.getInstance(modalEl);
                if (bsModal) bsModal.hide();
            }

            Swal.fire({
                title: 'Hapus ' + jenis + '?',
                html: '<strong>' + label + '</strong> akan dihapus permanen beserta semua data terkait.',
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
