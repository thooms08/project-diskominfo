@extends('dashboard.layouts.app')

@section('title', 'Beranda') <!-- Ini akan mengubah teks title di topbar secara otomatis -->

@section('content')
    <div class="row justify-content-center mt-3">
        <div class="col-md-10">
            <!-- Kartu Sambutan -->
            <div class="card shadow-sm border-0" style="border-radius: 12px;">
                <div class="card-body text-center p-5">
                    <!-- Ilustrasi Sederhana -->
                    <div class="mb-4">
                        <i class="fa-solid fa-building-columns text-secondary" style="font-size: 4rem; opacity: 0.3;"></i>
                    </div>

                    @if(Auth::user()->role == 'admin')
                        <h2 class="text-success fw-bold mb-3">Selamat Datang, Admin!</h2>
                        <p class="lead text-muted">Anda memiliki kendali penuh atas sistem e-Government ini. Anda dapat mengelola dokumen, staff, dan memantau riwayat aktivitas secara menyeluruh.</p>
                    @elseif(Auth::user()->role == 'staff')
                        <h2 class="text-info fw-bold mb-3">Selamat Datang, Staff!</h2>
                        <p class="lead text-muted">Silakan lanjutkan tugas pelayanan publik Anda hari ini. Pastikan seluruh dokumen yang dibuat sesuai dengan Standar Operasional Prosedur (SOP).</p>
                    @endif
                    
                    <hr class="my-4 w-75 mx-auto">
                    
                    <div class="d-flex justify-content-center gap-4 text-muted">
                        <div>
                            <i class="fa-regular fa-clock me-1"></i> Waktu Login: {{ now()->format('H:i') }} WIB
                        </div>
                        <div>
                            <i class="fa-regular fa-calendar me-1"></i> Tanggal: {{ now()->format('d M Y') }}
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Tambahan Widget Info (Opsional, agar dashboard tidak terlalu kosong) -->
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card bg-primary text-white shadow-sm border-0">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Total Penerbitan Dokumen</h6>
                                <h3 class="fw-bold mt-2">0</h3>
                            </div>
                            <i class="fa-solid fa-file-contract fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-white shadow-sm border-0">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Total Akun Staff</h6>
                                <h3 class="fw-bold mt-2">0</h3>
                            </div>
                            <i class="fa-solid fa-user-check fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-warning text-dark shadow-sm border-0">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Total Aktivitas Penerbitan Dokumen</h6>
                                <h3 class="fw-bold mt-2">0</h3>
                            </div>
                            <i class="fa-solid fa-spinner fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection