@extends('dashboard.layouts.app')

@section('title', 'Surat Rekomendasi')

@push('styles')
<style>
    /* ── M3 Back link ── */
    .page-title { font-size: 1.2rem; font-weight: 700; color: #1A1C1E; letter-spacing: 0.1px; }
    .back-link { color: #43474E; font-weight: 500; text-decoration: none; transition: color 0.18s ease; display: inline-flex; align-items: center; gap: 6px; }
    .back-link:hover { color: #1A6EE8; }
    .back-link i { transition: transform 0.2s ease; }
    .back-link:hover i { transform: translateX(-3px); }

    .split-wrapper  { display: flex; gap: 1.5rem; align-items: flex-start; }
    .split-form     { flex: 0 0 48%; max-width: 48%; }
    .split-preview  { flex: 1; position: sticky; top: 80px; }
    @media(max-width:1199px){
        .split-wrapper { flex-direction: column; }
        .split-form,.split-preview { flex: none; max-width: 100%; width: 100%; }
        .split-preview { position: static; }
    }

    .form-control, .form-select {
        border: 1.5px solid #C3C7CF; background-color: #EAEEF5;
        border-radius: 8px; color: #1A1C1E;
        font-family: 'Roboto', sans-serif; font-size: 0.9375rem;
        transition: border-color 0.18s ease, background-color 0.18s ease;
        box-shadow: none !important;
    }
    .form-control::placeholder { color: #73777F; }
    .form-control:focus, .form-select:focus {
        border-color: #1A6EE8; border-width: 2px;
        background-color: #FFFFFF; outline: none;
    }
    textarea { resize: none !important; }

    .form-section-card {
        background-color: #FFFFFF; border: 1px solid #C3C7CF;
        border-radius: 16px; margin-bottom: 1.25rem;
        box-shadow: 0 1px 2px rgba(0,0,0,0.06);
    }
    .form-section-header {
        background-color: #EAEEF5; border-bottom: 1px solid #C3C7CF;
        padding: 12px 20px; border-radius: 16px 16px 0 0;
        display: flex; align-items: center; justify-content: space-between;
    }
    .step-badge {
        display: inline-flex; align-items: center; justify-content: center;
        width: 28px; height: 28px; background-color: #D8E6FF; color: #001946;
        border-radius: 50%; font-weight: 700; font-size: 0.82rem;
    }
    .item-card {
        background: #F7F9FC; border: 1px solid #C3C7CF;
        border-radius: 12px; padding: 1.125rem;
        margin-bottom: 0.875rem; position: relative;
    }
    .btn-remove-item { position: absolute; top: 0.75rem; right: 0.75rem; }
    .btn-soft-primary {
        background-color: #D8E6FF; color: #001946;
        border: 1px solid #A8C4F4; font-weight: 500;
        border-radius: 9999px; font-size: 0.8rem;
        font-family: 'Roboto', sans-serif;
        transition: background-color 0.18s ease;
    }
    .btn-soft-primary:hover { background-color: #BDD4FF; color: #001946; }

    .paper-wrap {
        background: #1A1C1E; border-radius: 16px;
        padding: 1.25rem; max-height: 82vh; overflow-y: auto;
        border: 1px solid #0D1117;
    }
    .preview-sheet {
        background: #fff; width: 560px;
        margin: 0 auto 16px; overflow: hidden; position: relative;
        box-shadow: 0 8px 24px rgba(0,0,0,0.35);
        border-radius: 4px; box-sizing: border-box;
    }
    .preview-page-label {
        text-align: center; color: #73777F; font-size: 11px;
        font-family: 'Roboto', sans-serif; font-weight: 500;
        margin-bottom: 8px; letter-spacing: 1px; text-transform: uppercase;
    }

    :root { --sidebar-w: 0px; }
    .action-bar-container {
        position: fixed; bottom: 0; left: var(--sidebar-w); right: 0;
        background-color: rgba(255,255,255,0.95); backdrop-filter: blur(10px);
        border-top: 1px solid #C3C7CF; padding: 0.875rem 2rem;
        display: flex; justify-content: flex-end;
        z-index: 1020; box-shadow: 0 -2px 8px rgba(0,0,0,0.06);
        transition: left 0.3s cubic-bezier(0.4,0,0.2,1);
    }
    .btn-save {
        background-color: #1A6EE8; color: #FFFFFF; border: none;
        padding: 11px 32px; border-radius: 9999px;
        font-family: 'Roboto', sans-serif; font-weight: 600; font-size: 0.9375rem;
        letter-spacing: 0.3px; transition: background-color 0.18s ease, box-shadow 0.18s ease;
    }
    .btn-save:hover {
        background-color: #1562D4; color: #FFFFFF;
        box-shadow: 0 1px 3px rgba(0,0,0,0.18), 0 2px 8px rgba(26,110,232,0.28);
    }
    .split-wrapper { padding-bottom: 80px; }

    .img-preview-wrap {
        display: none; margin-top: 0.75rem;
        border-radius: 8px; background-color: #EAEEF5;
        border: 1.5px dashed #C3C7CF; position: relative;
        min-height: 150px; align-items: center; justify-content: center; padding: 10px;
    }
    .img-preview-wrap.show { display: flex; }
    .img-preview-wrap img {
        max-width: 100%; max-height: 250px;
        object-fit: contain; border-radius: 4px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.12);
    }
    .btn-remove-preview {
        position: absolute; top: -10px; right: -10px;
        width: 26px; height: 26px; padding: 0;
        border-radius: 50%; z-index: 10;
        display: flex; align-items: center; justify-content: center;
    }

    .images-container { display: flex; flex-direction: column; gap: 8px; }
    .image-item {
        background: #FFFFFF; border: 1px solid #C3C7CF;
        border-radius: 10px; padding: 8px;
        display: flex; flex-direction: column; gap: 6px;
    }
    .image-item .img-preview-wrap { margin-top: 0; min-height: 100px; }
    .btn-tambah-gambar {
        background-color: #D8E6FF; color: #001946;
        border: 1px dashed #A8C4F4; border-radius: 8px;
        padding: 8px; width: 100%; text-align: center;
        font-size: 0.85rem; font-weight: 500;
        font-family: 'Roboto', sans-serif;
        transition: background-color 0.18s ease; cursor: pointer;
    }
    .btn-tambah-gambar:hover { background-color: #BDD4FF; }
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
        <div class="modal-content border-0 shadow" style="border-radius: 20px; overflow: hidden;">
            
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

/* ============================================================
   DIMENSI KERTAS A4 (sama dengan medsos)
   ============================================================ */
var SHEET_H   = 791;
var PAD_TOP   = 13;
var PAD_BOT   = 56;
var CONTENT_H = SHEET_H - PAD_TOP - PAD_BOT;

/* ── Escape HTML ── */
function esc(s) {
    return String(s)
        .replace(/&/g,'&amp;').replace(/</g,'&lt;')
        .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

/* ============================================================
   UPDATE MEASURE — isi elemen #paperMeasure dari nilai form
   ============================================================ */
function updateMeasure() {

    /* Nomor surat */
    var nomor = document.getElementById('reference_number');
    var elNomor = document.getElementById('prevNomor');
    if (elNomor) {
        var v = nomor ? nomor.value.trim() : '';
        elNomor.textContent = v || 'Belum diisi';
        elNomor.className   = v ? '' : 'ph';
    }

    /* Yang Terhormat */
    var prevDears = document.getElementById('prevDears');
    if (prevDears) {
        var dearInputs = document.querySelectorAll('.dear-input');
        var rows = Array.from(dearInputs).map(function(el, i) {
            var name = el.value.trim();
            return '<tr>' +
                '<td class="td-yth">' + (i === 0 ? 'Yth.' : '') + '</td>' +
                '<td class="td-no">' + (i + 1) + '.</td>' +
                '<td>' + (name ? esc(name) : '<span class="ph">-</span>') + '</td>' +
            '</tr>';
        });
        prevDears.innerHTML = rows.join('');
    }

    /* Dominasi */
    var domEl = document.getElementById('domination');
    var prevDom = document.getElementById('prevDominasi');
    if (prevDom) {
        var dv = domEl ? domEl.value.trim() : '';
        prevDom.textContent = dv || '...';
        prevDom.className   = dv ? '' : 'ph';
    }

    /* Tabel Isu */
    var tbody = document.getElementById('prevIsuTable');
    if (tbody) {
        tbody.innerHTML = '';
        document.querySelectorAll('.isu-item').forEach(function (card, i) {
            var cat       = (card.querySelector('.isu-category')?.value || '').trim();
            var topic     = (card.querySelector('.isu-topic')?.value    || '').trim();
            var compl     = (card.querySelector('.isu-complaints')?.value || '').trim();
            var source    = (card.querySelector('.isu-source')?.value   || '').trim();
            var agencyInputs = Array.from(card.querySelectorAll('.instansi-input'));
            var agencies  = agencyInputs.map(function(e) { return e.value.trim(); }).filter(Boolean);

            var agencyHtml = agencies.length
                ? agencies.map(function(a, ai) { return '<div class="agency-list-item">' + (ai+1) + '. ' + esc(a) + '</div>'; }).join('')
                : '<span class="ph">-</span>';

            var tr = document.createElement('tr');
            tr.innerHTML =
                '<td>' + (i + 1) + '</td>' +
                '<td>' + (cat   ? esc(cat)   : '<span class="ph">-</span>') + '</td>' +
                '<td class="col-topik">' + (topic  ? esc(topic)  : '<span class="ph">-</span>') + '</td>' +
                '<td>' + (compl ? esc(compl) : '<span class="ph">-</span>') + '</td>' +
                '<td>' + (source? esc(source): '<span class="ph">-</span>') + '</td>' +
                '<td class="col-instansi">' + agencyHtml + '</td>';
            tbody.appendChild(tr);
        });
    }

    /* Rekomendasi Komunikasi */
    var rekkomList = document.getElementById('prevRekkom');
    if (rekkomList) {
        var rekkomInputs = document.querySelectorAll('.rekkom-input');
        var items = Array.from(rekkomInputs).map(function(el) {
            var v = el.value.trim();
            return '<li class="' + (v ? '' : 'ph') + '">' + (v ? esc(v) : 'Belum diisi...') + '</li>';
        });
        rekkomList.innerHTML = items.length ? items.join('') : '<li class="ph">Belum diisi...</li>';
    }

    /* Kesimpulan */
    var concEl    = document.getElementById('conclusion');
    var prevConc  = document.getElementById('prevConclusion');
    if (prevConc) {
        var cv = concEl ? concEl.value.trim() : '';
        prevConc.textContent = cv || 'Belum diisi...';
        prevConc.className   = (cv ? 'text-conclusion' : 'ph text-conclusion');
    }
}

/* ============================================================
   PAGINASI KERTAS
   ============================================================ */
function getPageOffsets() {
    var measure = document.getElementById('paperMeasure');
    if (!measure) return [0];
    var totalH = measure.scrollHeight;
    if (totalH <= CONTENT_H) return [0];

    var selectors  = 'tr, p, li, .surat-title, .ttd-wrap, .footer-qr';
    var breakElems = measure.querySelectorAll(selectors);
    var measureRect = measure.getBoundingClientRect();
    var offsets = [0], currentY = 0;

    while (currentY + CONTENT_H < totalH - 5) {
        var targetY = currentY + CONTENT_H, breakY = targetY;
        for (var i = 0; i < breakElems.length; i++) {
            var el = breakElems[i];
            var rect = el.getBoundingClientRect();
            var elTop = rect.top  - measureRect.top;
            var elBot = rect.bottom - measureRect.top;
            if (elTop > currentY + 10 && elTop < targetY && elBot > targetY) {
                if (el.tagName === 'TR') {
                    var isFirst = el.parentElement && el.parentElement.tagName === 'TBODY' && !el.previousElementSibling;
                    if (isFirst) {
                        var tbl = el.closest('table');
                        if (tbl) elTop = tbl.getBoundingClientRect().top - measureRect.top;
                    }
                }
                breakY = elTop;
                break;
            }
        }
        if (breakY <= currentY) breakY = targetY;
        offsets.push(breakY);
        currentY = breakY;
    }
    return offsets;
}

/* ============================================================
   RENDER HALAMAN KERTAS
   ============================================================ */
function renderPages() {
    updateMeasure();
    var measure   = document.getElementById('paperMeasure');
    var container = document.getElementById('previewPages');
    if (!measure || !container) return;
    void measure.offsetHeight;

    var offsets  = getPageOffsets();
    var numPages = offsets.length;
    container.innerHTML = '';

    for (var p = 0; p < numPages; p++) {
        var label = document.createElement('div');
        label.className   = 'preview-page-label';
        label.textContent = 'Halaman ' + (p + 1) + ' dari ' + numPages;
        container.appendChild(label);

        var sheet = document.createElement('div');
        sheet.className   = 'preview-sheet';
        sheet.style.height = SHEET_H + 'px';

        var viewport = document.createElement('div');
        viewport.className = 'preview-sheet-viewport';
        var pageH = (p < numPages - 1) ? (offsets[p+1] - offsets[p]) : CONTENT_H;
        viewport.style.height = pageH + 'px';

        var inner = measure.cloneNode(true);
        inner.removeAttribute('id');
        inner.querySelectorAll('[id]').forEach(function(e){ e.removeAttribute('id'); });
        inner.className = 'preview-sheet-content';
        inner.style.cssText = 'position:absolute;top:' + (-offsets[p]) + 'px;left:0;width:100%;pointer-events:none;';

        viewport.appendChild(inner);
        sheet.appendChild(viewport);
        container.appendChild(sheet);
    }
}

var renderTimer;
function scheduleRender() {
    clearTimeout(renderTimer);
    renderTimer = setTimeout(renderPages, 150);
}

/* ============================================================
   DEAR ITEMS — tambah/hapus penerima
   ============================================================ */
function renumberDears() {
    document.querySelectorAll('.dear-item').forEach(function (card, i) {
        card.querySelector('.form-label').textContent = 'Penerima ke-' + (i + 1);
        var btnRemove = card.querySelector('.btn-remove-item');
        if (btnRemove) btnRemove.classList.toggle('d-none', document.querySelectorAll('.dear-item').length <= 1);
    });
}

document.querySelectorAll('.dear-input').forEach(function (el) {
    el.addEventListener('input', scheduleRender);
});

document.getElementById('btnTambahDear').addEventListener('click', function () {
    var c = document.getElementById('dearContainer');
    var div = document.createElement('div');
    div.className = 'item-card dear-item';
    div.innerHTML =
        '<label class="form-label fw-semibold text-dark" style="font-size:.88rem;">Penerima ke-' + (c.querySelectorAll('.dear-item').length + 1) + '</label>' +
        '<input type="text" class="form-control dear-input" name="dears[]" placeholder="Contoh: Kepala Dinas Kominfo Karawang">' +
        '<button type="button" class="btn btn-sm btn-outline-danger border-0 btn-remove-item"><i class="fa-solid fa-xmark fs-6"></i></button>';
    c.appendChild(div);
    div.querySelector('.dear-input').addEventListener('input', scheduleRender);
    div.querySelector('.btn-remove-item').addEventListener('click', function () {
        div.remove(); renumberDears(); scheduleRender();
    });
    renumberDears();
    scheduleRender();
});

document.querySelectorAll('.dear-item .btn-remove-item').forEach(function (btn) {
    btn.addEventListener('click', function () {
        btn.closest('.dear-item').remove(); renumberDears(); scheduleRender();
    });
});

/* ============================================================
   ISU ITEMS — tambah/hapus isu
   ============================================================ */
var sources = ['instagram','facebook','tiktok','youtube','X','linkind','threads'];
var slabels = ['Instagram','Facebook','TikTok','YouTube','X (Twitter)','LinkedIn','Threads'];

function renumberIsus() {
    document.querySelectorAll('.isu-item').forEach(function (card, i) {
        card.querySelector('.fw-bold.text-dark').textContent = 'Isu ke-' + (i + 1);
        var btnRemove = card.querySelector('.btn-remove-isu');
        if (btnRemove) btnRemove.classList.toggle('d-none', document.querySelectorAll('.isu-item').length <= 1);
        card.querySelector('.isu-category').name            = 'issues[' + i + '][category]';
        card.querySelector('.isu-topic').name               = 'issues[' + i + '][main_topic]';
        card.querySelector('.isu-complaints').name          = 'issues[' + i + '][number_of_complaints]';
        card.querySelector('.isu-source').name              = 'issues[' + i + '][source]';
        card.querySelectorAll('.instansi-input').forEach(function (inp) {
            inp.name = 'issues[' + i + '][r_instations][]';
        });
    });
}

function bindIsuEvents(card) {
    card.querySelector('.btn-remove-isu').addEventListener('click', function () {
        card.remove(); renumberIsus(); scheduleRender();
    });

    card.querySelectorAll('.isu-category,.isu-topic,.isu-complaints,.isu-source,.instansi-input').forEach(function (el) {
        el.addEventListener('input', scheduleRender);
        el.addEventListener('change', scheduleRender);
    });

    /* Tambah instansi */
    card.querySelector('.btn-tambah-instansi').addEventListener('click', function () {
        var cont = card.querySelector('.instansi-container');
        var idx  = Array.from(document.querySelectorAll('.isu-item')).indexOf(card);
        var item = document.createElement('div');
        item.className = 'd-flex gap-2 mb-2 instansi-item';
        item.innerHTML =
            '<input type="text" class="form-control instansi-input" name="issues[' + idx + '][r_instations][]" placeholder="Nama instansi terkait">' +
            '<button type="button" class="btn btn-outline-danger btn-remove-instansi" style="flex-shrink:0;"><i class="fa-solid fa-xmark"></i></button>';
        cont.appendChild(item);
        item.querySelector('.instansi-input').addEventListener('input', scheduleRender);
        item.querySelector('.btn-remove-instansi').addEventListener('click', function () {
            item.remove(); renumberIsus(); scheduleRender();
        });
        renumberIsus();
    });

    /* Remove instansi existing */
    card.querySelectorAll('.btn-remove-instansi').forEach(function (btn) {
        btn.addEventListener('click', function () {
            btn.closest('.instansi-item').remove(); renumberIsus(); scheduleRender();
        });
    });
}

document.querySelectorAll('.isu-item').forEach(bindIsuEvents);

document.getElementById('btnTambahIsu').addEventListener('click', function () {
    var c   = document.getElementById('isuContainer');
    var idx = c.querySelectorAll('.isu-item').length;
    var sourceOptions = sources.map(function(sv, si) {
        return '<option value="' + sv + '">' + slabels[si] + '</option>';
    }).join('');

    var div = document.createElement('div');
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
            '<select class="form-select isu-source" name="issues[' + idx + '][source]">' + sourceOptions + '</select></div>' +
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
    c.appendChild(div);
    bindIsuEvents(div);
    renumberIsus();
    scheduleRender();
});

/* ============================================================
   REKKOM ITEMS
   ============================================================ */
function renumberRekkoms() {
    document.querySelectorAll('.rekkom-item').forEach(function (card, i) {
        card.querySelector('.form-label').textContent = 'Butir ke-' + (i + 1);
        var btn = card.querySelector('.btn-remove-item');
        if (btn) btn.classList.toggle('d-none', document.querySelectorAll('.rekkom-item').length <= 1);
    });
}

document.querySelectorAll('.rekkom-input').forEach(function (el) {
    el.addEventListener('input', scheduleRender);
});

document.getElementById('btnTambahRekkom').addEventListener('click', function () {
    var c = document.getElementById('rekkomContainer');
    var div = document.createElement('div');
    div.className = 'item-card rekkom-item';
    div.innerHTML =
        '<label class="form-label fw-semibold text-dark" style="font-size:.88rem;">Butir ke-' + (c.querySelectorAll('.rekkom-item').length + 1) + '</label>' +
        '<textarea class="form-control rekkom-input" name="comunications[]" rows="4" placeholder="Isi rekomendasi komunikasi..."></textarea>' +
        '<button type="button" class="btn btn-sm btn-outline-danger border-0 btn-remove-item"><i class="fa-solid fa-xmark fs-6"></i></button>';
    c.appendChild(div);
    div.querySelector('.rekkom-input').addEventListener('input', scheduleRender);
    div.querySelector('.btn-remove-item').addEventListener('click', function () {
        div.remove(); renumberRekkoms(); scheduleRender();
    });
    renumberRekkoms();
    scheduleRender();
});

document.querySelectorAll('.rekkom-item .btn-remove-item').forEach(function (btn) {
    btn.addEventListener('click', function () {
        btn.closest('.rekkom-item').remove(); renumberRekkoms(); scheduleRender();
    });
});

/* ============================================================
   BIND FIELD UTAMA
   ============================================================ */
var fieldIds = ['reference_number', 'domination', 'conclusion'];
fieldIds.forEach(function (id) {
    var el = document.getElementById(id);
    if (el) el.addEventListener('input', scheduleRender);
});

/* ============================================================
   MODAL & AJAX SUBMIT
   ============================================================ */
var modalEl  = document.getElementById('modalSimpan');
var bsModal  = new bootstrap.Modal(modalEl);
var form     = document.getElementById('formRekomendasi');
var indexUrl = "{{ route('documents.index') }}";

document.getElementById('btnOpenModal').addEventListener('click', function () {
    bsModal.show();
});

function submitViaAjax(action) {
    document.getElementById('formAction').value = action;
    bsModal.hide();

    var formData = new FormData(form);
    var btnSimpan = document.getElementById('btnSimpanSaja');
    var btnCetak  = document.getElementById('btnCetakSurat');
    var btnOpen   = document.getElementById('btnOpenModal');
    btnSimpan.disabled = true;
    btnCetak.disabled  = true;
    btnOpen.disabled   = true;

    fetch(form.action, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
        body: formData,
    })
    .then(function (res) { return res.json(); })
    .then(function (data) {
        if (!data.success) {
            var msg = data.message || 'Terjadi kesalahan.';
            if (data.errors) msg = Object.values(data.errors).flat().join('\n');
            Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
            btnSimpan.disabled = false;
            btnCetak.disabled  = false;
            btnOpen.disabled   = false;
            return;
        }
        window.__formSubmitting = true;
        Swal.fire({
            icon: 'success', title: 'Berhasil!', text: data.message,
            timer: 1800, timerProgressBar: true, showConfirmButton: false,
        }).then(function () {
            if (action === 'print' && data.download_url) window.open(data.download_url, '_blank');
            window.location.href = indexUrl;
        });
    })
    .catch(function () {
        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan jaringan.' });
        btnSimpan.disabled = false;
        btnCetak.disabled  = false;
        btnOpen.disabled   = false;
    });
}

document.getElementById('btnSimpanSaja').addEventListener('click', function () { submitViaAjax('save'); });
document.getElementById('btnCetakSurat').addEventListener('click', function () { submitViaAjax('print'); });

/* ============================================================
   RENDER AWAL & RESIZE
   ============================================================ */
if (document.readyState === 'complete') {
    renderPages();
} else {
    window.addEventListener('load', renderPages);
}
window.addEventListener('resize', function () { clearTimeout(renderTimer); renderTimer = setTimeout(renderPages, 300); });

/* ============================================================
   GUARD: cegah kehilangan data
   ============================================================ */
(function () {
    var formSubmitting = false;

    function getFormSnapshot() {
        var data = [];
        form.querySelectorAll('input, textarea, select').forEach(function (el) {
            if (el.type === 'hidden') return;
            data.push(el.value);
        });
        return data.join('||');
    }

    var snapshotAwal = '';
    window.addEventListener('load', function () {
        setTimeout(function () { snapshotAwal = getFormSnapshot(); }, 500);
    });

    function formDirty() {
        return snapshotAwal !== '' && getFormSnapshot() !== snapshotAwal;
    }

    form.addEventListener('submit', function () { formSubmitting = true; });

    window.addEventListener('beforeunload', function (e) {
        if (formDirty() && !formSubmitting && !window.__formSubmitting) {
            e.preventDefault(); e.returnValue = '';
        }
    });

    var backLink = document.querySelector('.back-link');
    if (backLink) {
        backLink.addEventListener('click', function (e) {
            if (!formDirty()) return;
            e.preventDefault();
            var tujuan = backLink.getAttribute('href');
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Tinggalkan halaman?',
                    html: 'Data yang sudah diinput <strong>akan hilang</strong> karena belum disimpan.',
                    icon: 'warning', showCancelButton: true,
                    confirmButtonColor: '#dc2626', cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Tinggalkan', cancelButtonText: 'Tetap di Sini', reverseButtons: true,
                }).then(function (result) {
                    if (result.isConfirmed) { window.__formSubmitting = true; window.location.href = tujuan; }
                });
            } else {
                if (confirm('Data belum disimpan. Yakin meninggalkan halaman?')) {
                    window.__formSubmitting = true; window.location.href = tujuan;
                }
            }
        });
    }
})();

})();
</script>
@endpush