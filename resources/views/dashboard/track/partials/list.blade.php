<style>
    /* ── M3 Table ── */
    .track-table thead th {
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
    .track-table tbody td {
        padding: 14px 16px;
        vertical-align: middle;
        border-bottom: 1px solid #EAEEF5;
        font-size: 0.9rem;
        color: #1A1C1E;
        font-family: 'Roboto', sans-serif;
    }
    .track-table tbody tr:last-child td { border-bottom: none; }
    .track-table tbody tr:hover td { background-color: #F7F9FC; }

    /* ── M3 Action badge chips ── */
    .badge-action {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 0.74rem;
        font-weight: 600;
        white-space: nowrap;
        font-family: 'Roboto', sans-serif;
    }
    .badge-create { background-color: #C8F0D8; color: #0A4F26; border: 1px solid #86EFAC; }
    .badge-edit   { background-color: #D8E6FF; color: #001946; border: 1px solid #A8C4F4; }
    .badge-delete { background-color: #FFDAD6; color: #410002; border: 1px solid #FFB4AB; }

    /* ── M3 Document type chips ── */
    .badge-doc {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 9px;
        border-radius: 9999px;
        font-size: 0.73rem;
        font-weight: 600;
        font-family: 'Roboto', sans-serif;
    }
    .badge-rek  { background-color: #C8F0D8; color: #0A4F26; border: 1px solid #86EFAC; }
    .badge-med  { background-color: #C6E8FF; color: #00325B; border: 1px solid #7DD3FC; }
    .badge-kor  { background-color: #FDEDC7; color: #4B3A00; border: 1px solid #FCD34D; }

    /* ── Staff avatar ── */
    .staff-avatar {
        width: 32px; height: 32px;
        border-radius: 50%;
        background-color: #1A6EE8;
        color: #FFFFFF;
        font-size: 0.78rem; font-weight: 700;
        display: inline-flex;
        align-items: center; justify-content: center;
        flex-shrink: 0;
    }

    /* ── Empty state ── */
    .empty-state { text-align: center; padding: 56px 24px; color: #73777F; }
    .empty-state i { font-size: 2.5rem; margin-bottom: 12px; display: block; }

    /* ── Pagination ── */
    .pagination-wrap {
        padding: 12px 20px;
        border-top: 1px solid #EAEEF5;
        display: flex; align-items: center;
        justify-content: space-between;
        flex-wrap: wrap; gap: 8px;
    }
    .pagination-info { font-size: 0.82rem; color: #43474E; font-family: 'Roboto', sans-serif; }
    .pagination .page-link {
        border-radius: 8px !important;
        margin: 0 2px;
        font-size: 0.82rem;
        color: #43474E;
        border-color: #C3C7CF;
        font-family: 'Roboto', sans-serif;
    }
    .pagination .page-item.active .page-link {
        background-color: #1A6EE8;
        border-color: #1A6EE8;
        color: #FFFFFF;
    }
    .pagination .page-link:hover { background-color: #EAEEF5; color: #1A1C1E; }
</style>

@if($logs->isEmpty())
    <div class="empty-state">
        <i class="fa-solid fa-clock-rotate-left"></i>
        <div class="fw-semibold mb-1" style="font-size:1rem;color:#475569;">Belum ada aktivitas</div>
        <div style="font-size:0.85rem;">Belum ada aktivitas yang tercatat pada rentang waktu ini.</div>
    </div>
@else
    <div class="table-responsive">
        <table class="table track-table mb-0">
            <thead>
                <tr>
                    <th style="width:44px;">#</th>
                    <th>Staff</th>
                    <th>Aksi</th>
                    <th>Dokumen</th>
                    <th>Label / Identitas</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $index => $log)
                <tr>
                    {{-- Nomor urut global berdasarkan paginasi --}}
                    <td class="text-secondary" style="font-size:0.82rem;">
                        {{ ($logs->currentPage() - 1) * $logs->perPage() + $index + 1 }}
                    </td>

                    {{-- Staff --}}
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="staff-avatar">
                                {{ strtoupper(substr($log->user?->name ?? '?', 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold" style="font-size:0.88rem;line-height:1.3;">
                                    {{ $log->user?->name ?? '(akun dihapus)' }}
                                </div>
                                <div class="text-muted" style="font-size:0.76rem;">
                                    {{ $log->user?->username ?? '-' }}
                                </div>
                            </div>
                        </div>
                    </td>

                    {{-- Aksi --}}
                    <td>
                        @if($log->action === 'create')
                            <span class="badge-action badge-create">
                                <i class="fa-solid fa-plus" style="font-size:.65rem;"></i> Membuat
                            </span>
                        @elseif($log->action === 'edit')
                            <span class="badge-action badge-edit">
                                <i class="fa-solid fa-pen" style="font-size:.65rem;"></i> Mengedit
                            </span>
                        @else
                            <span class="badge-action badge-delete">
                                <i class="fa-solid fa-trash" style="font-size:.65rem;"></i> Menghapus
                            </span>
                        @endif
                    </td>

                    {{-- Tipe Dokumen --}}
                    <td>
                        @if($log->document_type === 'rekomendasi')
                            <span class="badge-doc badge-rek">
                                <i class="fa-solid fa-file-signature" style="font-size:.65rem;"></i>
                                Surat Rekomendasi
                            </span>
                        @elseif($log->document_type === 'medsos')
                            <span class="badge-doc badge-med">
                                <i class="fa-solid fa-hashtag" style="font-size:.65rem;"></i>
                                Media Sosial
                            </span>
                        @else
                            <span class="badge-doc badge-kor">
                                <i class="fa-solid fa-newspaper" style="font-size:.65rem;"></i>
                                Koran
                            </span>
                        @endif
                    </td>

                    {{-- Label / Identitas dokumen --}}
                    <td>
                        <span class="{{ $log->document_label ? 'fw-medium' : 'text-secondary fst-italic' }}">
                            {{ $log->document_label ?: '(tidak ada label)' }}
                        </span>
                    </td>

                    {{-- Waktu --}}
                    <td style="white-space:nowrap;">
                        <div style="font-size:0.87rem;">
                            {{ $log->created_at->format('d M Y') }}
                        </div>
                        <div class="text-muted" style="font-size:0.78rem;">
                            {{ $log->created_at->format('H:i') }} WIB
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Paginasi --}}
    @if($logs->hasPages())
    <div class="pagination-wrap">
        <div class="pagination-info">
            Menampilkan {{ $logs->firstItem() }}–{{ $logs->lastItem() }}
            dari {{ $logs->total() }} aktivitas
        </div>
        <nav>
            <ul class="pagination mb-0">
                {{-- Prev --}}
                @if($logs->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link"><i class="fa-solid fa-chevron-left" style="font-size:.7rem;"></i></span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="#" data-page="{{ $logs->currentPage() - 1 }}">
                            <i class="fa-solid fa-chevron-left" style="font-size:.7rem;"></i>
                        </a>
                    </li>
                @endif

                {{-- Angka halaman --}}
                @foreach($logs->getUrlRange(max(1, $logs->currentPage() - 2), min($logs->lastPage(), $logs->currentPage() + 2)) as $page => $url)
                    <li class="page-item {{ $page == $logs->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="#" data-page="{{ $page }}">{{ $page }}</a>
                    </li>
                @endforeach

                {{-- Next --}}
                @if($logs->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="#" data-page="{{ $logs->currentPage() + 1 }}">
                            <i class="fa-solid fa-chevron-right" style="font-size:.7rem;"></i>
                        </a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <span class="page-link"><i class="fa-solid fa-chevron-right" style="font-size:.7rem;"></i></span>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
    @else
    <div class="pagination-wrap">
        <div class="pagination-info">
            Menampilkan {{ $logs->total() }} aktivitas
        </div>
    </div>
    @endif
@endif
