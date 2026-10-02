<style>
    .track-table thead th {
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
    .track-table tbody td {
        padding: 14px 16px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.9rem;
        color: #334155;
    }
    .track-table tbody tr:last-child td { border-bottom: none; }
    .track-table tbody tr:hover td { background-color: #f8fafc; }

    /* Badge aksi */
    .badge-action {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.76rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .badge-create { background-color: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
    .badge-edit   { background-color: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
    .badge-delete { background-color: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }

    /* Badge tipe dokumen */
    .badge-doc {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 9px;
        border-radius: 5px;
        font-size: 0.74rem;
        font-weight: 600;
    }
    .badge-rek  { background-color: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
    .badge-med  { background-color: #f0f9ff; color: #0284c7; border: 1px solid #bae6fd; }
    .badge-kor  { background-color: #fffbeb; color: #d97706; border: 1px solid #fde68a; }

    .staff-avatar {
        width: 32px; height: 32px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: #fff;
        font-size: 0.78rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .empty-state {
        text-align: center;
        padding: 56px 24px;
        color: #94a3b8;
    }
    .empty-state i { font-size: 2.5rem; margin-bottom: 12px; display: block; }
    .pagination-wrap {
        padding: 12px 20px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
    }
    .pagination-info { font-size: 0.82rem; color: #64748b; }
    .pagination .page-link {
        border-radius: 6px !important;
        margin: 0 2px;
        font-size: 0.82rem;
        color: #475569;
        border-color: #e2e8f0;
    }
    .pagination .page-item.active .page-link {
        background-color: #2563eb;
        border-color: #2563eb;
        color: #fff;
    }
    .pagination .page-link:hover { background-color: #f1f5f9; color: #1e293b; }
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
