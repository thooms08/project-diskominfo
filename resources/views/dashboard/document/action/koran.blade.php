@extends('dashboard.layouts.app')

@section('title', 'Lampiran Koran')

@section('content')
<div class="mb-4">
    <a href="{{ route('documents.create') }}" class="text-decoration-none text-muted d-inline-flex align-items-center gap-1 mb-3"
       style="font-size: 0.9rem;">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Pilih Jenis Dokumen
    </a>
    <h5 class="fw-bold mb-1">Buat Lampiran Koran</h5>
    <p class="text-muted mb-0" style="font-size: 0.9rem;">Isi formulir berikut untuk menerbitkan lampiran koran.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom py-3 d-flex align-items-center gap-2">
        <div class="rounded-circle bg-warning bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
             style="width: 36px; height: 36px;">
            <i class="fa-solid fa-newspaper text-warning"></i>
        </div>
        <span class="fw-semibold">Formulir Lampiran Koran</span>
    </div>
    <div class="card-body">
        <div class="text-center py-5 text-muted">
            <i class="fa-solid fa-screwdriver-wrench fa-2x mb-3 d-block text-secondary"></i>
            <p class="mb-1 fw-semibold">Formulir sedang dalam pengembangan.</p>
            <p class="mb-0" style="font-size: 0.88rem;">Halaman ini akan segera tersedia.</p>
        </div>
    </div>
</div>
@endsection
