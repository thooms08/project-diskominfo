@if($staffList->isEmpty())
<div class="text-center py-5 text-muted">
    <i class="fa-solid fa-users-slash fa-2x mb-3 d-block"></i>
    <p class="mb-0">
        @if($tab === 'non-active')
            Tidak ada akun staff non-aktif.
        @else
            Belum ada akun staff aktif.
        @endif
    </p>
</div>
@else
<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th scope="col" style="width: 50px;">#</th>
                <th scope="col">Nama Lengkap</th>
                <th scope="col">Username</th>
                <th scope="col">Email</th>
                <th scope="col" style="width: 120px;">Status</th>
                <th scope="col" style="width: 140px;" class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($staffList as $index => $staff)
            <tr>
                <td class="text-muted">{{ $index + 1 }}</td>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 36px; height: 36px; font-size: 1rem;">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <span class="fw-semibold">{{ $staff->name }}</span>
                    </div>
                </td>
                <td>
                    <code class="text-dark bg-light px-2 py-1 rounded" style="font-size: 0.85rem;">
                        {{ $staff->username }}
                    </code>
                </td>
                <td class="text-muted">{{ $staff->email }}</td>
                <td>
                    @if($staff->status === 'active')
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                            <i class="fa-solid fa-circle-check me-1"></i> Aktif
                        </span>
                    @else
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                            <i class="fa-solid fa-circle-xmark me-1"></i> Non-Aktif
                        </span>
                    @endif
                </td>
                <td class="text-center">
                    <button type="button"
                            class="btn btn-sm btn-outline-warning btn-edit-staff me-1"
                            data-id="{{ $staff->id }}"
                            title="Edit akun {{ $staff->name }}">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </button>
                    <button type="button"
                            class="btn btn-sm btn-outline-danger btn-hapus-staff"
                            data-id="{{ $staff->id }}"
                            data-nama="{{ $staff->name }}"
                            title="Hapus akun {{ $staff->name }}">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="d-flex align-items-center justify-content-between px-1 pt-3 pb-1">
    <small class="text-muted">
        Menampilkan <strong>{{ $staffList->count() }}</strong> akun staff
        {{ $tab === 'non-active' ? 'non-aktif' : 'aktif' }}.
    </small>
</div>
@endif
