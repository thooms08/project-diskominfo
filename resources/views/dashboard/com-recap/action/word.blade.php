@extends('dashboard.layouts.app')
@section('title', 'Buat Laporan Word')
@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush
@section('content')

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="page-title mb-1">Buat Laporan Word</h4>
            <p class="text-secondary mb-0" style="font-size:0.95rem;">
                Unggah data pengaduan dan rekapitulasi Tangkar &amp; SP4N LAPOR! (.xlsx, periode yang sama). Sistem
                menghitung jumlah instansi, urutan, dan jumlah pengaduan secara otomatis, lalu pratinjau sebelum mengunduh.
            </p>
        </div>
        <a href="{{ route('comp-recap.index') }}" class="word-btn-back d-flex align-items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> <span>Kembali</span>
        </a>
    </div>

    <div class="word-split-wrapper">

        <div class="word-section-label">
            <i class="fa-solid fa-circle-info"></i> Informasi Laporan
        </div>

        <div class="mb-3">
            <label class="word-field-label" for="inputNamaLaporan">Nama Laporan <span class="text-danger">*</span></label>
            <input type="text" id="inputNamaLaporan" class="form-control form-control-sm"
                placeholder="cth. Laporan Pengaduan Agustus 2025" maxlength="120">
        </div>

        <div class="mb-4">
            <label class="word-field-label" for="selectBulan">Periode Laporan <span class="text-danger">*</span></label>
            <select id="selectBulan" class="form-select form-select-sm">
                <option value="">-- Pilih Bulan --</option>
                @php $bulanList = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember']; @endphp
                @foreach ($bulanList as $i => $bln)
                    <option value="{{ $i + 1 }}">{{ $bln }}</option>
                @endforeach
            </select>
            <div class="word-hint-format mt-1">
                <i class="fa-solid fa-circle-info" style="font-size:.72rem;"></i>
                Data dihitung dari Januari sampai bulan yang dipilih. Tahun mengikuti data Excel.
            </div>
        </div>

        <div class="word-section-label">
            <span class="word-badge-lapor">LAPOR!</span> Data Mentah SP4N LAPOR!
        </div>
        <div class="mb-3">
            <label class="word-field-label">
                File pengaduan LAPOR! <span class="text-danger">*</span>
                <span class="word-field-hint">1 file</span>
            </label>
            <div class="word-upload-zone" id="dropZoneLapor">
                <input type="file" id="fileLapor" accept=".xlsx" class="d-none">
                <div class="word-upload-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                <div class="word-upload-text">Seret atau <span class="word-upload-link">pilih file</span></div>
                <div class="word-upload-hint">.xlsx — maks. 256 MB</div>
                <div class="word-upload-name d-none" id="nameLapor"></div>
            </div>
            <div class="word-hint-format mt-1">
                <i class="fa-solid fa-circle-info" style="font-size:.72rem;"></i>
                Kolom wajib: Tanggal Laporan Masuk | Kategori Laporan | Status Detail | Instansi Terdisposisi
            </div>
        </div>
        <div class="mb-3">
            <label class="word-field-label">
                Rekapitulasi LAPOR! <span class="text-danger">*</span>
                <span class="word-field-hint">periode sama dengan file pengaduan</span>
            </label>
            <div class="word-upload-zone" id="dropZoneRekap">
                <input type="file" id="fileRekapLapor" accept=".xlsx" class="d-none">
                <div class="word-upload-icon"><i class="fa-solid fa-table-list"></i></div>
                <div class="word-upload-text">Seret atau <span class="word-upload-link">pilih file</span></div>
                <div class="word-upload-hint">.xlsx — No | Unit Kerja | Total | Belum | Proses | Selesai</div>
                <div class="word-upload-name d-none" id="nameRekap"></div>
            </div>
        </div>
        <div id="parseError" class="word-alert-error d-none">
            <i class="fa-solid fa-triangle-exclamation me-2"></i>
            <span id="parseErrorMsg"></span>
        </div>

        <div class="word-panel word-panel-right">
            <div class="word-panel-header">
                <i class="fa-solid fa-file-word text-primary me-2"></i>
                <span class="fw-semibold">Pratinjau Laporan</span>
                <span class="ms-auto text-muted" style="font-size:0.78rem;" id="previewStatus">Belum ada data</span>
            </div>

            <div class="wd-notes d-none" id="analysisNotes"></div>
            <div class="wd-mapping d-none" id="mappingPanel"></div>
