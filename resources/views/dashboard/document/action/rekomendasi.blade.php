@extends('dashboard.layouts.app')

@section('title', 'Surat Rekomendasi')

@push('styles')
<style>
    .page-title {
        color: #1e293b;
        font-weight: 700;
        letter-spacing: -0.5px;
    }
    .back-link {
        color: #64748b;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .back-link:hover {
        color: #2563eb;
    }
    .back-link i {
        transition: transform 0.2s ease;
    }
    .back-link:hover i {
        transform: translateX(-4px);
    }
    .split-wrapper  { display:flex; gap:1.5rem; align-items:flex-start; }
    .split-form     { flex:0 0 48%; max-width:48%; }
    .split-preview  { flex:1; position:sticky; top:80px; }
    @media(max-width:1199px){
        .split-wrapper { flex-direction:column; }
        .split-form,.split-preview { flex:none; max-width:100%; width:100%; }
        .split-preview { position:static; }
    }
    .form-control, .form-select {
        border-color: #e2e8f0;
        background-color: #f8fafc;
        border-radius: 8px;
        transition: all 0.2s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #2563eb;
        background-color: #ffffff;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }
    textarea {
        resize: none !important;
    }
    .form-section-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 1.25rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    .form-section-header {
        background-color: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        padding: 12px 20px;
        border-radius: 12px 12px 0 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .step-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        background-color: #eff6ff;
        color: #2563eb;
        border-radius: 50%;
        font-weight: 700;
        font-size: 0.85rem;
    }
    .item-card {
        background: #f8fafc; 
        border: 1px solid #e2e8f0;
        border-radius: 10px; 
        padding: 1.25rem; 
        margin-bottom: 1rem; 
        position: relative;
    }
    .btn-remove-item, .btn-remove-isu { 
        position: absolute; 
        top: 0.75rem; 
        right: 0.75rem; 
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
    .btn-soft-primary {
        background-color: #eff6ff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
        font-weight: 500;
        border-radius: 6px;
        transition: all 0.2s;
    }
    .btn-soft-primary:hover {
        background-color: #dbeafe;
        color: #1d4ed8;
    }
    .paper-wrap {
        background: #334155;
        border-radius: 12px;
        padding: 1.25rem;
        max-height: 82vh;
        overflow-y: auto;
        border: 1px solid #1e293b;
    }
    #previewPages { }
    .preview-sheet {
        background:#fff;
        width:560px;
        height:791px;
        margin:0 auto 16px;
        overflow:hidden;
        position:relative;
        box-shadow:0 10px 25px rgba(0,0,0,.3);
        padding: 13px 40px 56px 47px;
        box-sizing: border-box;
        border-radius: 4px;
    }

    .preview-sheet-viewport {
        position: absolute;
        top: 13px;
        left: 47px;
        right: 40px;
        height: 722px;
        overflow: hidden;
    }
    .preview-sheet-content {
        position: absolute;
        left: 0;
        width: 100%;
    }
    .preview-page-label {
        text-align:center;
        color:#94a3b8;
        font-size:11px;
        font-family: 'Inter', sans-serif;
        font-weight: 500;
        margin-bottom:8px;
        letter-spacing:1px;
        text-transform: uppercase;
    }
    #paperMeasure, .preview-sheet-content {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 11px;
        line-height: 1.5;
        color: #000;
    }
    #paperMeasure {
        background: #fff;
        width: 473px;
        padding: 0;
        position: absolute;
        top: -99999px;
        left: 0;
        pointer-events: none;
        z-index: -1;
    }
    :root {
        --sidebar-w: 260px; 
    }
    .action-bar-container {
        position: fixed;
        bottom: 0;
        left: var(--sidebar-w);
        right: 0;
        background-color: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(8px);
        border-top: 1px solid #e2e8f0;
        padding: 1rem 2rem;
        display: flex;
        justify-content: flex-end;
        z-index: 1020;
        box-shadow: 0 -10px 30px rgba(0,0,0,0.05);
        transition: left 0.3s ease-in-out;
    }
    .btn-save {
        background: linear-gradient(135deg, #2563eb, #1e3a8a);
        color: #ffffff;
        border: none;
        padding: 12px 32px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.4);
        color: #ffffff;
    }
    .split-wrapper {
        padding-bottom: 80px; 
    }
    .kop-wrap { 
        display:flex; 
        align-items:center; 
        gap:10px; 
        padding-bottom:7px; 
        border-bottom:3px solid #000; 
        margin-bottom:9px; 
    }
    .kop-logo { 
        width:52px; 
        flex-shrink:0; 
    }
    .kop-text { 
        flex:1; 
        text-align:center; 
    }
    .kop-text .k-pemerintah { 
        font-size:13px; 
        font-weight:normal; 
    }
    .kop-text .k-dinas      { 
        font-size:14px; 
        font-weight:bold; 
        text-transform:uppercase; 
    }
    .kop-text .k-alamat1    { 
        font-size:10px; 
    }
    .kop-text .k-alamat2    { 
        font-size:8px; 
    }
    .meta-wrap { 
        display:flex; 
        justify-content:space-between; 
        margin:8px 0 7px; 
        font-size:11px; 
    }
    .meta-left table td { 
        padding:1px 3px 1px 0; 
        vertical-align:top; 
    }
    .meta-left table td:nth-child(2) { 
        padding-right:5px; 
    }
    .meta-right { 
        text-align:right; 
        white-space:nowrap; 
        font-size:11px; 
    }
    .yth-wrap  { 
        margin:7px 0; 
        font-size:11px; 
    }
    .yth-table { 
        border-collapse:collapse; 
    }
    .yth-table td { 
        padding:1px 0; 
        vertical-align:top; 
    }
    .yth-table .td-yth { 
        white-space:nowrap; 
        padding-right:5px; 
    }
    .yth-table .td-no  { 
        padding-right:3px; 
        white-space:nowrap; 
    }
    .yth-di    { 
        margin-left:22px; 
        margin-top:3px; 
    }
    .yth-kota  { 
        letter-spacing:5px; 
        margin-left:28px; 
    }
    .surat-body { 
        font-size:11px; 
        text-align:justify; 
    }
    .surat-body p { 
        margin:4px 0; 
    }
    .surat-title { 
        font-weight:bold; 
        margin:9px 0 0; 
        display:table; 
        width:100%; }
    .surat-title .st-point { 
        display:table-cell; 
        white-space:nowrap; 
        padding-right:4px; 
        vertical-align:top; 
        width:16px; 
    }
    .surat-title .st-text { 
        display:table-cell; 
        vertical-align:top; 
    }
    .surat-section-body { 
        padding-left:16px; 
        margin-bottom:4px; 
    }
    .surat-section-body p { 
        margin:4px 0; 
    }
    .surat-list  { 
        margin:3px 0 3px 0; 
        padding-left:16px; 
    }
    .surat-list li { 
        margin-bottom:2px; 
    }
    .tbl-isu { 
        width:100%; 
        border-collapse:collapse; 
        font-size:9.5px; 
        margin:5px 0; 
    }
    .tbl-isu th, .tbl-isu td { 
        border:1px solid #000; 
        padding:2.5px 3.5px; 
        vertical-align:middle; 
        text-align:center;
        box-sizing: border-box;
        background-clip: padding-box;
    }
    .tbl-isu th { 
        background:#fff; 
        font-weight:bold; 
    }
    .ttd-wrap { 
        margin-top:18px; 
    }
    .ttd-label { 
        font-weight: bold; 
        font-size: 11px; 
        text-align: left; 
        width: 275px; 
        margin-left: auto; 
        margin-right: 0; 
    }
    .tte-box { 
        border:1px solid #000; 
        display:flex; 
        align-items:flex-start; 
        gap:8px; 
        padding:8px 10px; 
        width:275px; 
        margin:8px 0 0 auto; 
    }
    .tte-logo { 
        width:46px; 
        flex-shrink:0; 
    }
    .tte-text  { 
        font-size:9px; 
        line-height:1.4; 
        text-align:left; 
    }
    .tte-text .tte-nama { 
        font-weight:bold; 
    }
    .tte-spacer { 
        display:block; 
        min-height:36px; 
    }

    .footer-qr { 
        display:flex; 
        align-items:flex-start; 
        gap:8px; 
        margin-top:14px; 
        padding-top:8px; 
        border-top: none; 
        font-size:8.5px; 
    }
    .footer-qr img { 
        width:46px; 
        flex-shrink:0; 
    }
    .footer-qr-text p { 
        margin:1.5px 0; 
    }
    .ph { 
        color:#9ca3af; 
        font-style:italic; 
        }
</style>
@endpush

@section('content')
@php $isEdit = isset($recomendation); @endphp
<div class="mb-4">
    <a href="{{ route('documents.index') }}"
       class="text-decoration-none back-link d-inline-flex align-items-center gap-2 mb-2"
       style="font-size:.9rem;">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Penerbitan Dokumen
    </a>
    <h4 class="page-title mb-1">{{ $isEdit ? 'Edit Surat Rekomendasi' : 'Buat Surat Rekomendasi' }}</h4>
    <p class="text-secondary mb-0" style="font-size:.95rem;">Isi formulir di sebelah kiri. Pratinjau diperbarui secara langsung di sebelah kanan.</p>
</div>

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
    <strong>Terdapat kesalahan pada formulir:</strong>
    <ul class="mb-0 mt-2">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<form id="formRekomendasi"
      action="{{ $isEdit ? route('documents.recommendation.update', $recomendation->uuid) : route('documents.recommendation.store') }}"
      method="POST">
@csrf
@if($isEdit) @method('PUT') @endif
<input type="hidden" name="_action" id="formAction" value="save">

<div class="split-wrapper">

{{-- ============================================================
     KIRI: FORM
     ============================================================ --}}
<div class="split-form">

    {{-- 1. Data Utama --}}
    <div class="form-section-card">
        <div class="form-section-header">
            <div class="d-flex align-items-center gap-3">
                <span class="step-badge">1</span>
                <span class="fw-semibold text-dark">Data Utama Surat</span>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="mb-4">
                <label for="reference_number" class="form-label fw-semibold text-dark">
                    Nomor Surat <span class="text-danger">*</span>
                </label>
                <input type="text"
                       class="form-control @error('reference_number') is-invalid @enderror"
                       id="reference_number" name="reference_number"
                       value="{{ old('reference_number', $isEdit ? $recomendation->reference_number : '') }}"
                       placeholder="Contoh: 005/123/DISKOMINFO/IX/2026">
                @error('reference_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Yang Terhormat (masuk kontainer 1) --}}
            <div class="mb-4">
                <label class="form-label fw-semibold text-dark d-flex align-items-center justify-content-between">
                    <span>Yang Terhormat <span class="text-danger">*</span></span>
                    <button type="button" class="btn btn-sm btn-soft-primary px-3" id="btnTambahDear">
                        <i class="fa-solid fa-plus me-1"></i> Tambah
                    </button>
                </label>
                <p class="text-secondary mb-3" style="font-size:.88rem;">Tambahkan nama penerima surat sesuai urutan.</p>
                <div id="dearContainer">
                    @php
                        $dearList = old('dears')
                            ? old('dears')
                            : ($isEdit ? $recomendation->dears->pluck('name')->toArray() : ['']);
                    @endphp
                    @foreach($dearList as $di => $dearName)
                    <div class="item-card dear-item">
                        <label class="form-label fw-semibold text-dark" style="font-size:.88rem;">Penerima ke-{{ $di + 1 }}</label>
                        <input type="text" class="form-control dear-input" name="dears[]"
                               value="{{ $dearName }}"
                               placeholder="Contoh: Kepala Dinas Kominfo Karawang">
                        <button type="button" class="btn btn-sm btn-outline-danger border-0 btn-remove-item {{ count($dearList) <= 1 ? 'd-none' : '' }}">
                            <i class="fa-solid fa-xmark fs-6"></i>
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="mb-0">
                <label for="domination" class="form-label fw-semibold text-dark">
                    Di Dominasikan <span class="text-danger">*</span>
                </label>
                <textarea class="form-control @error('domination') is-invalid @enderror"
                          id="domination" name="domination" rows="5"
                          placeholder="Contoh: isu yang berkembang didominasi oleh Kepegawaian, Lalu Lintas dan Kekeringan...">{{ old('domination', $isEdit ? $recomendation->domination : '') }}</textarea>
                @error('domination')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    {{-- 2. Data Isu --}}
    <div class="form-section-card">
        <div class="form-section-header">
            <div class="d-flex align-items-center gap-3">
                <span class="step-badge">2</span>
                <span class="fw-semibold text-dark">Data Isu dan Aduan</span>
            </div>
            <button type="button" class="btn btn-sm btn-soft-primary px-3" id="btnTambahIsu">
                <i class="fa-solid fa-plus me-1"></i> Tambah Isu
            </button>
        </div>
        <div class="card-body p-4">
            <p class="text-secondary mb-3" style="font-size:.88rem;">Setiap isu dapat memiliki lebih dari satu instansi terkait.</p>
            <div id="isuContainer">
                @php
                    $sources = ['instagram','facebook','tiktok','youtube','X','linkind','threads'];
                    $slabels = ['Instagram','Facebook','TikTok','YouTube','X (Twitter)','LinkedIn','Threads'];
                    $isuList = old('issues')
                        ? old('issues')
                        : ($isEdit ? $recomendation->issues->map(fn($isu) => [
                            'category'             => $isu->category,
                            'main_topic'           => $isu->main_topic,
                            'number_of_complaints' => $isu->number_of_complaints,
                            'source'               => $isu->source,
                            'r_instations'             => $isu->r_instations->pluck('name')->toArray(),
                          ])->toArray() : [['category'=>'','main_topic'=>'','number_of_complaints'=>1,'source'=>'instagram','r_instations'=>['']]]);
                @endphp
                @foreach($isuList as $ii => $isu)
                <div class="item-card isu-item">
                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                        <span class="fw-bold text-dark" style="font-size:.95rem;">Isu ke-{{ $ii + 1 }}</span>
                        <button type="button" class="btn btn-sm btn-outline-danger border-0 btn-remove-isu {{ count($isuList) <= 1 ? 'd-none' : '' }}">
                            <i class="fa-solid fa-xmark fs-6"></i>
                        </button>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark" style="font-size:.85rem;">Kategori Isu <span class="text-danger">*</span></label>
                            <input type="text" class="form-control isu-category"
                                   name="issues[{{ $ii }}][category]"
                                   value="{{ $isu['category'] ?? '' }}"
                                   placeholder="Contoh: Infrastruktur">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark" style="font-size:.85rem;">Topik Utama <span class="text-danger">*</span></label>
                            <textarea class="form-control isu-topic"
                                      name="issues[{{ $ii }}][main_topic]" rows="4"
                                      placeholder="Deskripsikan topik utama isu...">{{ $isu['main_topic'] ?? '' }}</textarea>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label fw-semibold text-dark" style="font-size:.85rem;">Jumlah Aduan <span class="text-danger">*</span></label>
                            <input type="number" class="form-control isu-complaints"
                                   name="issues[{{ $ii }}][number_of_complaints]"
                                   value="{{ $isu['number_of_complaints'] ?? 1 }}" min="1">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label fw-semibold text-dark" style="font-size:.85rem;">Sumber <span class="text-danger">*</span></label>
                            <select class="form-select isu-source" name="issues[{{ $ii }}][source]">
                                @foreach($sources as $si => $sv)
                                    <option value="{{ $sv }}" {{ ($isu['source'] ?? '') === $sv ? 'selected' : '' }}>
                                        {{ $slabels[$si] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mt-2 p-3 bg-white rounded-3 border">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label class="form-label fw-semibold text-dark mb-0" style="font-size:.85rem;">
                                Instansi Terkait <span class="text-danger">*</span>
                            </label>
                            <button type="button" class="btn btn-outline-secondary btn-sm btn-tambah-instansi">
                                <i class="fa-solid fa-plus"></i> Instansi
                            </button>
                        </div>
                        <div class="instansi-container">
                            @php $agencyList = $isu['r_instations'] ?? ['']; @endphp
                            @foreach($agencyList as $ai => $agencyName)
                            <div class="d-flex gap-2 mb-2 instansi-item">
                                <input type="text" class="form-control instansi-input"
                                       name="issues[{{ $ii }}][r_instations][]"
                                       value="{{ $agencyName }}"
                                       placeholder="Nama instansi terkait">
                                <button type="button"
                                        class="btn btn-outline-danger btn-remove-instansi {{ count($agencyList) <= 1 ? 'd-none' : '' }}"
                                        style="flex-shrink:0;">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- 3. Rekomendasi Komunikasi --}}
    <div class="form-section-card">
        <div class="form-section-header">
            <div class="d-flex align-items-center gap-3">
                <span class="step-badge">3</span>
                <span class="fw-semibold text-dark">Rekomendasi Komunikasi</span>
            </div>
            <button type="button" class="btn btn-sm btn-soft-primary px-3" id="btnTambahRekkom">
                <i class="fa-solid fa-plus me-1"></i> Tambah
            </button>
        </div>
        <div class="card-body p-4">
            <p class="text-secondary mb-3" style="font-size:.88rem;">Setiap butir akan diberi nomor otomatis pada surat.</p>
            <div id="rekkomContainer">
                @php
                    $rekkomList = old('comunications')
                        ? old('comunications')
                        : ($isEdit ? $recomendation->comunications->pluck('content')->toArray() : ['']);
                @endphp
                @foreach($rekkomList as $ri => $rekkomContent)
                <div class="item-card rekkom-item">
                    <label class="form-label fw-semibold text-dark" style="font-size:.88rem;">Butir ke-{{ $ri + 1 }}</label>
                    <textarea class="form-control rekkom-input" name="comunications[]"
                              rows="4"
                              placeholder="Isi rekomendasi komunikasi...">{{ $rekkomContent }}</textarea>
                    <button type="button" class="btn btn-sm btn-outline-danger border-0 btn-remove-item {{ count($rekkomList) <= 1 ? 'd-none' : '' }}">
                        <i class="fa-solid fa-xmark fs-6"></i>
                    </button>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- 4. Kesimpulan dan Penutup --}}
    <div class="form-section-card">
        <div class="form-section-header">
            <div class="d-flex align-items-center gap-3">
                <span class="step-badge">4</span>
                <span class="fw-semibold text-dark">Kesimpulan dan Penutup</span>
            </div>
        </div>
        <div class="card-body p-4">
            <textarea class="form-control @error('conclusion') is-invalid @enderror"
                      id="conclusion" name="conclusion" rows="6"
                      placeholder="Masukkan kesimpulan dan penutup surat...">{{ old('conclusion', $isEdit ? $recomendation->conclusion : '') }}</textarea>
            @error('conclusion')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

</div>
{{-- /KIRI --}}

{{-- INCLUDE PRATINJAU --}}
@include('dashboard.document.action.preview.p-rekomendasi')

</div>{{-- /split-wrapper --}}
<div class="action-bar-container">
    <button type="button" id="btnOpenModal" class="btn-save">
        <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Surat
    </button>
</div>
</form>

<!-- ============================================================
     MODAL SIMPAN / DOWNLOAD BARU
     ============================================================ -->
<div class="modal fade" id="modalSimpan" tabindex="-1" aria-labelledby="modalSimpanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 16px; overflow: hidden;">
            
            <!-- Header Modal -->
            <div class="modal-header bg-light border-bottom-0 px-4 pt-4 pb-2">
                <h5 class="modal-title fw-bold text-dark" id="modalSimpanLabel">
                    <i class="fa-solid fa-file-signature text-primary me-2"></i>Pilih Aksi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            
            <!-- Body Modal -->
            <div class="modal-body px-4 py-4 text-center">
                <div class="mb-3">
                    <i class="fa-regular fa-circle-question text-primary opacity-75" style="font-size: 4rem;"></i>
                </div>
                <p class="text-secondary mb-0" style="font-size: 1.05rem;">
                    Pilih apakah surat akan <strong>disimpan</strong> ke daftar dokumen, atau langsung <strong>Download PDF</strong>.
                </p>
            </div>
            
            <!-- Footer Modal -->
            <div class="modal-footer border-top-0 d-flex justify-content-center gap-3 px-4 pb-4">
                <button type="button" id="btnSimpanSaja" class="btn btn-outline-primary px-4 py-2 fw-bold" style="border-radius: 8px;">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Saja
                </button>
                <button type="button" id="btnCetakSurat" class="btn btn-primary px-4 py-2 fw-bold" style="border-radius: 8px; background: linear-gradient(135deg, #2563eb, #1e3a8a); border: none; box-shadow: 0 4px 12px rgba(37,99,235,0.3);">
                    <i class="fa-solid fa-file-pdf me-1"></i> Download PDF
                </button>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function () {
'use strict';

var SHEET_H = 791;   
var sourceLabel = {
    instagram:'Instagram', facebook:'Facebook', tiktok:'TikTok',
    youtube:'YouTube', X:'X (Twitter)', linkind:'LinkedIn', threads:'Threads'
};

function esc(s) {
    return String(s)
        .replace(/&/g,'&amp;').replace(/</g,'&lt;')
        .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

/* ---------- UPDATE DATA DI #paperMeasure ---------- */
function updateMeasure() {
    var nomor = document.getElementById('reference_number').value.trim();
    var nEl = document.getElementById('prevNomor');
    if (nEl) {
        nEl.textContent = nomor || 'Belum diisi';
        nEl.className   = nomor ? '' : 'ph';
    }

    var dom = document.getElementById('domination').value.trim();
    var dEl = document.getElementById('prevDominasi');
    if (dEl) {
        dEl.textContent = dom || '...';
        dEl.className   = dom ? '' : 'ph';
    }
    
    var con = document.getElementById('conclusion').value.trim();
    var cEl = document.getElementById('prevConclusion');
    if (cEl) {
        cEl.textContent = con || 'Belum diisi...';
        cEl.className   = con ? 'text-conclusion' : 'ph text-conclusion'; 
    }

    var dearTable  = document.getElementById('prevDears');
    if (dearTable) {
        dearTable.innerHTML = '';
        var dearInputs = document.querySelectorAll('.dear-input');
        dearInputs.forEach(function (inp, i) {
            var v  = inp.value.trim() || '...';
            var tr = document.createElement('tr');
            if (i === 0) {
                var tdYth      = document.createElement('td');
                tdYth.className = 'td-yth';
                tdYth.rowSpan  = dearInputs.length;
                tdYth.textContent = 'Yth.';
                tr.appendChild(tdYth);
            }
            var tdNo   = document.createElement('td'); tdNo.className = 'td-no'; tdNo.textContent = (i + 1) + '.';
            var tdNama = document.createElement('td'); tdNama.textContent = v;
            if (!inp.value.trim()) tdNama.className = 'ph';
            tr.appendChild(tdNo); tr.appendChild(tdNama);
            dearTable.appendChild(tr);
        });
    }

    var rkList   = document.getElementById('prevRekkom');
    if (rkList) {
        rkList.innerHTML = '';
        var rkInputs = document.querySelectorAll('.rekkom-input');
        if (rkInputs.length === 0) {
            rkList.innerHTML = '<li class="ph">Belum diisi...</li>';
        } else {
            rkInputs.forEach(function (inp) {
                var v  = inp.value.trim();
                var li = document.createElement('li');
                li.textContent = v || '...';
                if (!v) li.className = 'ph';
                rkList.appendChild(li);
            });
        }
    }

    var tbody = document.getElementById('prevIsuTable');
    if (tbody) {
        tbody.innerHTML = '';
        document.querySelectorAll('.isu-item').forEach(function (card, i) {
            var cat   = card.querySelector('.isu-category')?.value.trim()   || '-';
            var topic = card.querySelector('.isu-topic')?.value.trim()      || '-';
            var comp  = card.querySelector('.isu-complaints')?.value.trim() || '-';
            var src   = card.querySelector('.isu-source')?.value            || '-';
            var insts = Array.from(card.querySelectorAll('.instansi-input'))
                            .map(function (e) { return e.value.trim(); }).filter(Boolean);
            var instHtml = '-';
            if (insts.length > 0) {
                instHtml = insts.map(function (ins, idx) {
                    return '<div class="agency-list-item">' + (idx + 1) + '. ' + esc(ins) + '</div>';
                }).join('');
            }
            var tr = document.createElement('tr');
            tr.innerHTML =
                '<td>' + (i + 1) + '</td>' +
                '<td>' + esc(cat) + '</td>' +
                '<td class="col-topik">' + esc(topic) + '</td>' +
                '<td style="text-align:center;">' + esc(comp) + '</td>' +
                '<td>' + esc(sourceLabel[src] || src) + '</td>' +
                '<td class="col-instansi">' + instHtml + '</td>';

            tbody.appendChild(tr);
        });
    }
}

/* ---------- RENDER HALAMAN-HALAMAN PRATINJAU ---------- */
var PAD_TOP   = 13;
var PAD_BOT   = 56;
var CONTENT_H = SHEET_H - PAD_TOP - PAD_BOT;

function getPageOffsets() {
    var measure = document.getElementById('paperMeasure');
    if (!measure) return [0];

    var measureRect = measure.getBoundingClientRect();
    var totalH      = measure.scrollHeight;
    if (totalH <= CONTENT_H) return [0];

    var selectors = 'tr, p, li, .surat-title, .ttd-wrap, .footer-qr, .meta-wrap, .yth-wrap';
    var breakableElements = measure.querySelectorAll(selectors);

    var offsets  = [0];
    var currentY = 0;

    while (currentY + CONTENT_H < totalH - 5) {
        var targetY = currentY + CONTENT_H;
        var breakY  = targetY;

        // 1. CEK KHUSUS TABEL: Mencegah border atas / header tabel terpotong terpisah
        var tables = measure.querySelectorAll('table');
        var tableBreakFound = false;

        for (var t = 0; t < tables.length; t++) {
            var tbl = tables[t];
            var tblRect = tbl.getBoundingClientRect();
            var tblTop  = tblRect.top - measureRect.top;

            // Cari batas bawah baris pertama tbody (atau header)
            var firstBodyRow = tbl.querySelector('tbody tr');
            var headerCutoff = firstBodyRow 
                ? (firstBodyRow.getBoundingClientRect().bottom - measureRect.top)
                : (tblTop + 40);

            // Jika targetY memotong area border/margin atas, thead, atau baris pertama tbody
            if (targetY >= tblTop - 6 && targetY <= headerCutoff) {
                if (tblTop > currentY + 10) {
                    // Potong 3px SEBELUM tabel (di area margin kosong di atas tabel)
                    breakY = Math.max(currentY + 10, tblTop - 3);
                    tableBreakFound = true;
                    break;
                }
            }
        }

        // 2. JIKA BUKAN KENA HEADER TABEL, gunakan pemotongan elemen standar
        if (!tableBreakFound) {
            for (var i = 0; i < breakableElements.length; i++) {
                var el       = breakableElements[i];
                var rect     = el.getBoundingClientRect();
                var elTop    = rect.top - measureRect.top;
                var elBottom = rect.bottom - measureRect.top;

                if (elTop > currentY + 10 && elTop < targetY && elBottom > targetY) {
                    var targetEl = el;

                    if (el.tagName === 'TR') {
                        var inThead = el.closest('thead') !== null;
                        var isFirstBodyRow = (el.parentElement && el.parentElement.tagName === 'TBODY' && !el.previousElementSibling);
                        
                        if (inThead || isFirstBodyRow) {
                            var tableEl = el.closest('table');
                            if (tableEl) {
                                var tableTop = tableEl.getBoundingClientRect().top - measureRect.top;
                                if (tableTop > currentY + 10) {
                                    targetEl = tableEl;
                                }
                            }
                        }
                    }

                    var targetRect = targetEl.getBoundingClientRect();
                    breakY = targetRect.top - measureRect.top;
                    break;
                }
            }
        }

        if (breakY <= currentY) {
            breakY = targetY;
        }

        offsets.push(breakY);
        currentY = breakY;
    }

    return offsets;
}

function renderPages() {
    updateMeasure();

    var measure   = document.getElementById('paperMeasure');
    var container = document.getElementById('previewPages');
    if (!measure || !container) return;

    void measure.offsetHeight;
    
    var pageOffsets = getPageOffsets();
    var numPages    = pageOffsets.length;

    container.innerHTML = '';

    for (var p = 0; p < numPages; p++) {
        var label       = document.createElement('div');
        label.className = 'preview-page-label';
        label.textContent = 'Halaman ' + (p + 1) + ' dari ' + numPages;
        container.appendChild(label);

        var sheet       = document.createElement('div');
        sheet.className = 'preview-sheet';

        var viewport       = document.createElement('div');
        viewport.className = 'preview-sheet-viewport';

        var pageHeight = (p < numPages - 1) ? (pageOffsets[p + 1] - pageOffsets[p]) : CONTENT_H;
        var viewportHeight = pageHeight;
        viewport.style.height = viewportHeight + 'px';

        var inner       = measure.cloneNode(true);
        inner.removeAttribute('id');
        inner.querySelectorAll('[id]').forEach(function (el) { el.removeAttribute('id'); });

        inner.className = 'preview-sheet-content';
        inner.style.cssText = 'position:absolute;top:' + (-pageOffsets[p]) + 'px;left:0;width:100%;opacity:1;pointer-events:none;';

        viewport.appendChild(inner);
        sheet.appendChild(viewport);
        container.appendChild(sheet);
    }
}

/* ---------- DEBOUNCE ---------- */
var renderTimer;
function scheduleRender() {
    clearTimeout(renderTimer);
    renderTimer = setTimeout(renderPages, 120);
}

/* ---------- DEAR ---------- */
function renumberDears() {
    var items = document.querySelectorAll('.dear-item');
    items.forEach(function (item, i) {
        item.querySelector('label').textContent = 'Penerima ke-' + (i + 1);
        item.querySelector('.btn-remove-item').classList.toggle('d-none', items.length <= 1);
    });
}
function bindDearItem(item) {
    item.querySelector('.btn-remove-item').addEventListener('click', function () {
        item.remove(); renumberDears(); scheduleRender();
    });
    item.querySelector('.dear-input').addEventListener('input', scheduleRender);
}
document.querySelectorAll('.dear-item').forEach(bindDearItem);
document.getElementById('btnTambahDear').addEventListener('click', function () {
    var c   = document.getElementById('dearContainer');
    var div = document.createElement('div');
    div.className = 'item-card dear-item';
    div.innerHTML =
        '<label class="form-label fw-semibold text-dark" style="font-size:.88rem;">Penerima ke-X</label>' +
        '<input type="text" class="form-control dear-input" name="dears[]" placeholder="Contoh: Kepala Dinas Kominfo Karawang">' +
        '<button type="button" class="btn btn-sm btn-outline-danger border-0 btn-remove-item"><i class="fa-solid fa-xmark fs-6"></i></button>';
    c.appendChild(div);
    bindDearItem(div);
    renumberDears();
    scheduleRender();
});

/* ---------- REKOMENDASI KOMUNIKASI ---------- */
function renumberRekkom() {
    var items = document.querySelectorAll('.rekkom-item');
    items.forEach(function (item, i) {
        item.querySelector('label').textContent = 'Butir ke-' + (i + 1);
        item.querySelector('.btn-remove-item').classList.toggle('d-none', items.length <= 1);
    });
}
function bindRekkomItem(item) {
    item.querySelector('.btn-remove-item').addEventListener('click', function () {
        item.remove(); renumberRekkom(); scheduleRender();
    });
    item.querySelector('.rekkom-input').addEventListener('input', scheduleRender);
}
document.querySelectorAll('.rekkom-item').forEach(bindRekkomItem);
document.getElementById('btnTambahRekkom').addEventListener('click', function () {
    var c   = document.getElementById('rekkomContainer');
    var div = document.createElement('div');
    div.className = 'item-card rekkom-item';
    div.innerHTML =
        '<label class="form-label fw-semibold text-dark" style="font-size:.88rem;">Butir ke-X</label>' +
        '<textarea class="form-control rekkom-input" name="comunications[]" rows="4" placeholder="Isi rekomendasi komunikasi..."></textarea>' +
        '<button type="button" class="btn btn-sm btn-outline-danger border-0 btn-remove-item"><i class="fa-solid fa-xmark fs-6"></i></button>';
    c.appendChild(div);
    bindRekkomItem(div);
    renumberRekkom();
    scheduleRender();
});

/* ---------- ISU ---------- */
function buildIsuItem(idx) {
    var sources = ['instagram','facebook','tiktok','youtube','X','linkind','threads'];
    var slabels = ['Instagram','Facebook','TikTok','YouTube','X (Twitter)','LinkedIn','Threads'];
    var opts    = sources.map(function (s, i) { return '<option value="' + s + '">' + slabels[i] + '</option>'; }).join('');
    var div     = document.createElement('div');
    div.className = 'item-card isu-item';
    div.innerHTML =
        '<div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">' +
            '<span class="fw-bold text-dark" style="font-size:.95rem;">Isu ke-' + (idx + 1) + '</span>' +
            '<button type="button" class="btn btn-sm btn-outline-danger border-0 btn-remove-isu"><i class="fa-solid fa-xmark fs-6"></i></button>' +
        '</div>' +
        '<div class="row g-3 mb-3">' +
            '<div class="col-12"><label class="form-label fw-semibold text-dark" style="font-size:.85rem;">Kategori Isu <span class="text-danger">*</span></label>' +
                '<input type="text" class="form-control isu-category" name="issues[' + idx + '][category]" placeholder="Contoh: Infrastruktur"></div>' +
            '<div class="col-12"><label class="form-label fw-semibold text-dark" style="font-size:.85rem;">Topik Utama <span class="text-danger">*</span></label>' +
                '<textarea class="form-control isu-topic" name="issues[' + idx + '][main_topic]" rows="4" placeholder="Deskripsikan topik utama isu..."></textarea></div>' +
            '<div class="col-sm-6"><label class="form-label fw-semibold text-dark" style="font-size:.85rem;">Jumlah Aduan <span class="text-danger">*</span></label>' +
                '<input type="number" class="form-control isu-complaints" name="issues[' + idx + '][number_of_complaints]" value="1" min="1"></div>' +
            '<div class="col-sm-6"><label class="form-label fw-semibold text-dark" style="font-size:.85rem;">Sumber <span class="text-danger">*</span></label>' +
                '<select class="form-select isu-source" name="issues[' + idx + '][source]">' + opts + '</select></div>' +
        '</div>' +
        '<div class="mt-2 p-3 bg-white rounded-3 border">' +
            '<div class="d-flex align-items-center justify-content-between mb-2">' +
                '<label class="form-label fw-semibold text-dark mb-0" style="font-size:.85rem;">Instansi Terkait <span class="text-danger">*</span></label>' +
                '<button type="button" class="btn btn-outline-secondary btn-sm btn-tambah-instansi"><i class="fa-solid fa-plus"></i> Instansi</button>' +
            '</div>' +
            '<div class="instansi-container">' +
                '<div class="d-flex gap-2 mb-2 instansi-item">' +
                    '<input type="text" class="form-control instansi-input" name="issues[' + idx + '][r_instations][]" placeholder="Nama instansi terkait">' +
                    '<button type="button" class="btn btn-outline-danger btn-remove-instansi d-none" style="flex-shrink:0;"><i class="fa-solid fa-xmark"></i></button>' +
                '</div>' +
            '</div>' +
        '</div>';
    return div;
}
function renumberIsus() {
    document.querySelectorAll('.isu-item').forEach(function (card, i) {
        card.querySelector('.fw-bold.text-dark').textContent = 'Isu ke-' + (i + 1);
        card.querySelector('.isu-category').name   = 'issues[' + i + '][category]';
        card.querySelector('.isu-topic').name      = 'issues[' + i + '][main_topic]';
        card.querySelector('.isu-complaints').name = 'issues[' + i + '][number_of_complaints]';
        card.querySelector('.isu-source').name     = 'issues[' + i + '][source]';
        card.querySelectorAll('.instansi-input').forEach(function (inp) {
            inp.name = 'issues[' + i + '][r_instations][]';
        });
        card.querySelector('.btn-remove-isu').classList.toggle(
            'd-none', document.querySelectorAll('.isu-item').length <= 1
        );
    });
}
function bindIsuEvents(card) {
    card.querySelector('.btn-remove-isu').addEventListener('click', function () {
        card.remove(); renumberIsus(); scheduleRender();
    });
    card.querySelector('.btn-tambah-instansi').addEventListener('click', function () {
        var cont = card.querySelector('.instansi-container');
        var item = document.createElement('div');
        item.className = 'd-flex gap-2 mb-2 instansi-item';
        item.innerHTML =
            '<input type="text" class="form-control instansi-input" name="__ph__" placeholder="Nama instansi terkait">' +
            '<button type="button" class="btn btn-outline-danger btn-remove-instansi" style="flex-shrink:0;"><i class="fa-solid fa-xmark"></i></button>';
        cont.appendChild(item);
        item.querySelector('.btn-remove-instansi').addEventListener('click', function () {
            item.remove(); renumberIsus(); scheduleRender();
        });
        item.querySelector('.instansi-input').addEventListener('input', scheduleRender);
        renumberIsus();
    });
    card.querySelectorAll('.isu-category,.isu-topic,.isu-complaints,.isu-source,.instansi-input')
        .forEach(function (el) { el.addEventListener('input', scheduleRender); });
    card.querySelectorAll('.btn-remove-instansi').forEach(function (btn) {
        btn.addEventListener('click', function () {
            btn.closest('.instansi-item').remove(); renumberIsus(); scheduleRender();
        });
    });
}
document.querySelectorAll('.isu-item').forEach(bindIsuEvents);
document.getElementById('btnTambahIsu').addEventListener('click', function () {
    var c    = document.getElementById('isuContainer');
    var idx  = c.querySelectorAll('.isu-item').length;
    var card = buildIsuItem(idx);
    c.appendChild(card);
    bindIsuEvents(card);
    renumberIsus();
    scheduleRender();
});

['reference_number', 'domination', 'conclusion'].forEach(function (id) {
    var el = document.getElementById(id);
    if (el) el.addEventListener('input', scheduleRender);
});

var modalEl    = document.getElementById('modalSimpan');
var bsModal    = new bootstrap.Modal(modalEl);
var formAction = document.getElementById('formAction');
var form       = document.getElementById('formRekomendasi');
var indexUrl   = "{{ route('documents.index') }}";

document.getElementById('btnOpenModal').addEventListener('click', function () {
    bsModal.show();
});

function submitViaAjax(action) {
    formAction.value = action;
    bsModal.hide();

    var formData = new FormData(form);

    /* Set loading state */
    var btnSimpan = document.getElementById('btnSimpanSaja');
    var btnCetak  = document.getElementById('btnCetakSurat');
    btnSimpan.disabled = true;
    btnCetak.disabled  = true;
    document.getElementById('btnOpenModal').disabled = true;

    fetch(form.action, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
        body: formData,
    })
    .then(function (res) { return res.json(); })
    .then(function (data) {
        if (!data.success) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: data.message || 'Terjadi kesalahan, silakan coba lagi.',
            });
            btnSimpan.disabled = false;
            btnCetak.disabled  = false;
            document.getElementById('btnOpenModal').disabled = false;
            return;
        }

        /* Tandai form sudah tersimpan agar guard beforeunload tidak aktif */
        if (typeof formSubmittingRef !== 'undefined') formSubmittingRef.value = true;
        window.__formSubmitting = true;

        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: data.message,
            timer: 1800,
            timerProgressBar: true,
            showConfirmButton: false,
        }).then(function () {
            if (action === 'print' && data.download_url) {
                /* Buka download di tab baru agar browser langsung download PDF */
                window.open(data.download_url, '_blank');
            }
            window.location.href = indexUrl;
        });
    })
    .catch(function () {
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: 'Terjadi kesalahan jaringan, silakan coba lagi.',
        });
        btnSimpan.disabled = false;
        btnCetak.disabled  = false;
        document.getElementById('btnOpenModal').disabled = false;
    });
}

document.getElementById('btnSimpanSaja').addEventListener('click', function () {
    submitViaAjax('save');
});

document.getElementById('btnCetakSurat').addEventListener('click', function () {
    submitViaAjax('print');
});
if (document.readyState === 'complete') {
    renderPages();
} else {
    window.addEventListener('load', renderPages);
}

/*
 * Mode edit: field sudah di-populate oleh PHP (server-side render).
 * Yang perlu dilakukan JS di sini adalah:
 * 1. Bind events ke semua item yang di-render PHP (dear, rekkom, isu).
 * 2. Trigger renderPages() agar preview langsung terisi dari nilai form yang sudah ada.
 */
@if($isEdit)
/* Bind events ke dear items yang di-render server */
document.querySelectorAll('.dear-item').forEach(bindDearItem);
renumberDears();

/* Bind events ke rekkom items yang di-render server */
document.querySelectorAll('.rekkom-item').forEach(bindRekkomItem);
renumberRekkom();

/* Bind events ke isu items yang di-render server */
document.querySelectorAll('.isu-item').forEach(bindIsuEvents);
renumberIsus();
@endif

window.addEventListener('resize', function () {
    clearTimeout(renderTimer);
    renderTimer = setTimeout(renderPages, 300);
});

})();
(
    function () {
    var sidebarToggle = document.getElementById('sidebarToggle');
    var sidebar       = document.getElementById('sidebar');
    if (!sidebarToggle || !sidebar) return;

    function syncActionBar() {
        var isCollapsed = sidebar.classList.contains('collapsed');
        document.documentElement.style.setProperty('--sidebar-w', isCollapsed ? '0px' : '260px');
    }

    sidebarToggle.addEventListener('click', function () {
        setTimeout(syncActionBar, 0);
    });
})();

/* ============================================================
   GUARD: cegah kehilangan data saat form belum tersimpan
   Aktif di mode buat baru maupun edit, selama ada perubahan
   yang belum disimpan.
   ============================================================ */
(function () {
    var formSubmitting = false;

    /* Snapshot nilai awal semua field saat halaman pertama kali dimuat */
    function getFormSnapshot() {
        var data = [];
        document.getElementById('formRekomendasi')
            .querySelectorAll('input, textarea, select')
            .forEach(function (el) {
                if (el.type === 'hidden') return;
                data.push(el.value);
            });
        return data.join('||');
    }

    var snapshotAwal = '';
    /* Ambil snapshot setelah DOM siap dan renderPages sudah selesai */
    window.addEventListener('load', function () {
        setTimeout(function () {
            snapshotAwal = getFormSnapshot();
        }, 500);
    });

    function formDirty() {
        return snapshotAwal !== '' && getFormSnapshot() !== snapshotAwal;
    }

    /* Tandai sedang submit supaya beforeunload tidak terpicu */
    document.getElementById('formRekomendasi').addEventListener('submit', function () {
        formSubmitting = true;
    });

    /* 1. Refresh / tutup tab / navigasi browser: dialog bawaan browser */
    window.addEventListener('beforeunload', function (e) {
        if (formDirty() && !formSubmitting && !window.__formSubmitting) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    /* 2. Tombol "Kembali": SweetAlert2 / Fallback Confirm */
    var backLink = document.querySelector('.back-link');
    if (backLink) {
        backLink.addEventListener('click', function (e) {
            if (!formDirty()) return; /* Jika belum ada perubahan, langsung berpindah halaman */

            e.preventDefault();
            var tujuan = backLink.getAttribute('href');

            /* Cek apakah library SweetAlert2 tersedia */
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Tinggalkan halaman?',
                    html: 'Data yang sudah diinput <strong>akan hilang</strong> karena belum disimpan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Tinggalkan',
                    cancelButtonText: 'Tetap di Sini',
                    reverseButtons: true,
                }).then(function (result) {
                    if (result.isConfirmed) {
                        formSubmitting = true; /* Matikan guard sebelum navigasi */
                        window.location.href = tujuan;
                    }
                });
            } else {
                /* Fallback menggunakan konfirmasi bawaan browser jika SweetAlert2 belum di-import */
                if (confirm('Data yang sudah diinput akan hilang karena belum disimpan. Yakin ingin meninggalkan halaman?')) {
                    formSubmitting = true;
                    window.location.href = tujuan;
                }
            }
        });
    }
})();
</script>
@endpush