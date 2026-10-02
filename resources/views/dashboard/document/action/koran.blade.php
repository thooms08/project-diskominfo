@extends('dashboard.layouts.app')

@section('title', 'Lampiran Koran')

@push('styles')
<style>
    .page-title { color:#1e293b; font-weight:700; letter-spacing:-0.5px; }
    .back-link { color:#64748b; font-weight:500; transition:all 0.2s ease; }
    .back-link:hover { color:#2563eb; }
    .back-link i { transition:transform 0.2s ease; }
    .back-link:hover i { transform:translateX(-4px); }

    .split-wrapper  { display:flex; gap:1.5rem; align-items:flex-start; }
    .split-form     { flex:0 0 48%; max-width:48%; }
    .split-preview  { flex:1; position:sticky; top:80px; }
    @media(max-width:1199px){
        .split-wrapper { flex-direction:column; }
        .split-form,.split-preview { flex:none; max-width:100%; width:100%; }
        .split-preview { position:static; }
    }
    .form-control, .form-select {
        border-color:#e2e8f0; background-color:#f8fafc;
        border-radius:8px; transition:all 0.2s;
    }
    .form-control:focus, .form-select:focus {
        border-color:#2563eb; background-color:#ffffff;
        box-shadow:0 0 0 3px rgba(37,99,235,0.1);
    }
    textarea { resize:none !important; }
    .form-section-card {
        background-color:#ffffff; border:1px solid #e2e8f0;
        border-radius:12px; margin-bottom:1.25rem;
        box-shadow:0 2px 4px rgba(0,0,0,0.02);
    }
    .form-section-header {
        background-color:#ffffff; border-bottom:1px solid #e2e8f0;
        padding:12px 20px; border-radius:12px 12px 0 0;
        display:flex; align-items:center; justify-content:space-between;
    }
    .step-badge {
        display:inline-flex; align-items:center; justify-content:center;
        width:28px; height:28px; background-color:#eff6ff; color:#2563eb;
        border-radius:50%; font-weight:700; font-size:0.85rem;
    }
    .item-card {
        background:#f8fafc; border:1px solid #e2e8f0;
        border-radius:10px; padding:1.25rem;
        margin-bottom:1rem; position:relative;
    }
    .btn-remove-item { position:absolute; top:0.75rem; right:0.75rem; }
    .btn-soft-primary {
        background-color:#eff6ff; color:#2563eb;
        border:1px solid #bfdbfe; font-weight:500;
        border-radius:6px; transition:all 0.2s;
    }
    .btn-soft-primary:hover { background-color:#dbeafe; color:#1d4ed8; }
    .paper-wrap {
        background:#334155; border-radius:12px;
        padding:1.25rem; max-height:82vh; overflow-y:auto;
        border:1px solid #1e293b;
    }
    .preview-sheet {
        background:#fff; width:560px;
        margin:0 auto 16px; overflow:hidden; position:relative;
        box-shadow:0 10px 25px rgba(0,0,0,.3);
        border-radius:4px; box-sizing:border-box;
    }
    .preview-page-label {
        text-align:center; color:#94a3b8; font-size:11px;
        font-family:'Inter',sans-serif; font-weight:500;
        margin-bottom:8px; letter-spacing:1px; text-transform:uppercase;
    }
    :root { --sidebar-w:260px; }
    .action-bar-container {
        position:fixed; bottom:0; left:var(--sidebar-w); right:0;
        background-color:rgba(255,255,255,0.95); backdrop-filter:blur(8px);
        border-top:1px solid #e2e8f0; padding:1rem 2rem;
        display:flex; justify-content:flex-end;
        z-index:1020; box-shadow:0 -10px 30px rgba(0,0,0,0.05);
        transition:left 0.3s ease-in-out;
    }
    .btn-save {
        background:linear-gradient(135deg,#2563eb,#1e3a8a); color:#ffffff;
        border:none; padding:12px 32px; border-radius:8px;
        font-weight:600; font-size:1rem; letter-spacing:0.5px;
        transition:all 0.3s ease; box-shadow:0 4px 12px rgba(37,99,235,0.3);
    }
    .btn-save:hover {
        transform:translateY(-2px);
        box-shadow:0 8px 20px rgba(37,99,235,0.4); color:#ffffff;
    }
    .split-wrapper { padding-bottom:80px; }
    .img-preview-wrap {
        display: none;
        margin-top: 0.75rem;
        border-radius: 8px;
        background-color: #f1f5f9;
        border: 1px dashed #cbd5e1;
        position: relative;
        min-height: 150px;
        align-items: center;
        justify-content: center;
        padding: 10px;
    }
    .img-preview-wrap.show { display: flex; }
    .img-preview-wrap img {
        max-width: 100%;
        max-height: 250px;
        object-fit: contain;
        border-radius: 4px;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    }
    .btn-remove-preview {
        position: absolute;
        top: -10px;
        right: -10px;
        width: 26px;
        height: 26px;
        padding: 0;
        border-radius: 50%;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Multi-image */
    .images-container { display: flex; flex-direction: column; gap: 8px; }
    .image-item {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 8px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .image-item .img-preview-wrap { margin-top: 0; min-height: 100px; }
    .btn-tambah-gambar {
        background-color: #fffbeb;
        color: #d97706;
        border: 1px dashed #fcd34d;
        border-radius: 8px;
        padding: 8px;
        width: 100%;
        text-align: center;
        font-size: 0.85rem;
        font-weight: 500;
        transition: all 0.2s;
        cursor: pointer;
    }
    .btn-tambah-gambar:hover { background-color: #fef3c7; }
</style>
@endpush

@section('content')
@php $isEdit = isset($newspaper); @endphp
<div class="mb-4">
    <a href="{{ route('documents.index') }}"
       class="text-decoration-none back-link d-inline-flex align-items-center gap-2 mb-2"
       style="font-size:.9rem;">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Penerbitan Dokumen
    </a>
    <h4 class="page-title mb-1">{{ $isEdit ? 'Edit Lampiran Koran' : 'Buat Lampiran Koran' }}</h4>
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

<form id="formKoran"
      action="{{ $isEdit ? route('documents.newspaper.update', $newspaper->uuid) : route('documents.newspaper.store') }}"
      method="POST"
      enctype="multipart/form-data">
@csrf
@if($isEdit) @method('PUT') @endif
<input type="hidden" name="_action" id="formAction" value="save">
<input type="hidden" name="bundle_uuid" value="{{ $bundleUuid ?? '' }}">

<div class="split-wrapper">

{{-- ============================================================
     KIRI: FORM
     ============================================================ --}}
<div class="split-form">
    <div class="form-section-card">
        <div class="form-section-header">
            <div class="d-flex align-items-center gap-3">
                <span class="step-badge"><i class="fa-solid fa-newspaper" style="font-size:.75rem;"></i></span>
                <span class="fw-semibold text-dark">Data Pemberitaan Koran</span>
            </div>
            <button type="button" class="btn btn-sm btn-soft-primary px-3" id="btnTambahBaris">
                <i class="fa-solid fa-plus me-1"></i> Tambah Baris
            </button>
        </div>
        <div class="card-body p-4">
            <p class="text-secondary mb-3" style="font-size:.88rem;">Setiap baris merepresentasikan satu entri pada tabel lampiran.</p>
            <div id="barisContainer">
                @php
                    $barisList = [];
                    if (old('rows')) {
                        $barisList = old('rows');
                    } elseif ($isEdit) {
                        $barisList = ($allRows ?? collect([$newspaper]))->map(fn($row) => [
                            'media_name'     => $row->media_name,
                            'news'           => $row->news,
                            'existing_images'=> $row->n_images->pluck('image')->toArray(),
                        ])->toArray();
                    } else {
                        $barisList = [['media_name'=>'','news'=>'']];
                    }
                @endphp
                @foreach($barisList as $bi => $baris)
                <div class="item-card baris-item">
                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                        <span class="fw-bold text-dark" style="font-size:.95rem;">Baris ke-{{ $bi + 1 }}</span>
                        <button type="button" class="btn btn-sm btn-outline-danger border-0 btn-remove-baris {{ count($barisList) <= 1 ? 'd-none' : '' }}">
                            <i class="fa-solid fa-xmark fs-6"></i>
                        </button>
                    </div>

                    {{-- Nama Media --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark" style="font-size:.85rem;">
                            Nama Media <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control baris-media"
                               name="rows[{{ $bi }}][media_name]"
                               value="{{ $baris['media_name'] ?? '' }}"
                               placeholder="Contoh: Radar Karawang">
                    </div>

                    {{-- Gambar (multiple) --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark" style="font-size:.85rem;">
                            Gambar <span class="text-secondary fw-normal">(maks. 2 MB per file, JPG/PNG/WEBP)</span>
                        </label>
                        <div class="images-container">
                            @php $existingImages = $baris['existing_images'] ?? []; @endphp
                            @if(!empty($existingImages))
                                @foreach($existingImages as $existingImg)
                                <div class="image-item">
                                    <input type="hidden" name="rows[{{ $bi }}][existing_images][]" value="{{ $existingImg }}">
                                    <div class="img-preview-wrap show">
                                        <button type="button" class="btn btn-danger btn-sm btn-remove-preview shadow"><i class="fa-solid fa-xmark"></i></button>
                                        <img src="{{ asset('storage/assets/newspaper-images/' . $existingImg) }}" alt="Preview">
                                    </div>
                                </div>
                                @endforeach
                            @endif
                            <div class="image-item">
                                <div class="border rounded p-1 bg-light">
                                    <input type="file" class="form-control baris-image border-0 shadow-none bg-transparent"
                                           name="rows[{{ $bi }}][images][]"
                                           accept="image/jpeg,image/png,image/webp">
                                </div>
                                <div class="img-preview-wrap">
                                    <button type="button" class="btn btn-danger btn-sm btn-remove-preview shadow"><i class="fa-solid fa-xmark"></i></button>
                                    <img src="" alt="Preview">
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn-tambah-gambar mt-2">
                            <i class="fa-solid fa-plus me-1"></i> Tambah Gambar
                        </button>
                    </div>

                    {{-- Inti Berita --}}
                    <div class="mb-0">
                        <label class="form-label fw-semibold text-dark" style="font-size:.85rem;">
                            Inti Berita <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control baris-news"
                                  name="rows[{{ $bi }}][news]"
                                  rows="4"
                                  placeholder="Tulis inti/ringkasan berita dari koran...">{{ $baris['news'] ?? '' }}</textarea>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
{{-- /KIRI --}}

{{-- INCLUDE PRATINJAU --}}
@include('dashboard.document.action.preview.p-koran')

</div>{{-- /split-wrapper --}}

<div class="action-bar-container">
    <button type="button" id="btnOpenModal" class="btn-save">
        <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Lampiran
    </button>
</div>
</form>

<!-- MODAL SIMPAN / DOWNLOAD -->
<div class="modal fade" id="modalSimpan" tabindex="-1" aria-labelledby="modalSimpanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius:16px;overflow:hidden;">
            <div class="modal-header bg-light border-bottom-0 px-4 pt-4 pb-2">
                <h5 class="modal-title fw-bold text-dark" id="modalSimpanLabel">
                    <i class="fa-solid fa-newspaper text-warning me-2"></i>Pilih Aksi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body px-4 py-4 text-center">
                <div class="mb-3">
                    <i class="fa-regular fa-circle-question text-primary opacity-75" style="font-size:4rem;"></i>
                </div>
                <p class="text-secondary mb-0" style="font-size:1.05rem;">
                    Pilih apakah lampiran akan <strong>disimpan</strong> ke daftar dokumen, atau langsung <strong>Download PDF</strong>.
                </p>
            </div>
            <div class="modal-footer border-top-0 d-flex justify-content-center gap-3 px-4 pb-4">
                <button type="button" id="btnSimpanSaja" class="btn btn-outline-primary px-4 py-2 fw-bold" style="border-radius:8px;">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Saja
                </button>
                <button type="button" id="btnCetakSurat" class="btn btn-primary px-4 py-2 fw-bold"
                        style="border-radius:8px;background:linear-gradient(135deg,#2563eb,#1e3a8a);border:none;box-shadow:0 4px 12px rgba(37,99,235,0.3);">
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
   PREVIEW
   ============================================================ */
var SHEET_H   = 791;
var PAD_TOP   = 13;
var PAD_BOT   = 56;
var CONTENT_H = SHEET_H - PAD_TOP - PAD_BOT;

function esc(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function updateMeasure() {
    var tbody = document.getElementById('prevKoranTable');
    if (!tbody) return;
    tbody.innerHTML = '';

    document.querySelectorAll('.baris-item').forEach(function (card, i) {
        var media    = (card.querySelector('.baris-media')?.value  || '').trim();
        var news     = (card.querySelector('.baris-news')?.value   || '').trim();
        /* Kumpulkan semua preview gambar dalam baris ini */
        var allPreviews = Array.from(card.querySelectorAll('.img-preview-wrap.show img'))
            .map(function (img) { return img.src; })
            .filter(function (src) { return src && !src.endsWith('/'); });

        var imgHtml = allPreviews.length
            ? allPreviews.map(function (src) {
                return '<img src="' + src + '" style="max-width:82px;width:100%;height:auto;display:block;margin:0 auto 4px;border-radius:2px;">';
              }).join('')
            : '<span class="ph">-</span>';

        var tr = document.createElement('tr');
        tr.innerHTML =
            '<td class="col-no">' + (i + 1) + '</td>' +
            '<td class="col-media">' + (media ? esc(media) : '<span class="ph">-</span>') + '</td>' +
            '<td class="col-img">' + imgHtml + '</td>' +
            '<td class="col-news">' + (news ? esc(news) : '<span class="ph">-</span>') + '</td>';
        tbody.appendChild(tr);
    });
}

function getPageOffsets() {
    var measure = document.getElementById('paperMeasure');
    if (!measure) return [0];
    var totalH = measure.scrollHeight;
    if (totalH <= CONTENT_H) return [0];
    var selectors   = 'tr, p, .tbl-title, .tbl-subtitle';
    var breakElems  = measure.querySelectorAll(selectors);
    var measureRect = measure.getBoundingClientRect();
    var offsets = [0], currentY = 0;
    while (currentY + CONTENT_H < totalH - 5) {
        var targetY = currentY + CONTENT_H, breakY = targetY;
        for (var i = 0; i < breakElems.length; i++) {
            var el = breakElems[i];
            var rect = el.getBoundingClientRect();
            var elTop = rect.top - measureRect.top;
            var elBot = rect.bottom - measureRect.top;
            if (elTop > currentY + 10 && elTop < targetY && elBot > targetY) {
                breakY = elTop; break;
            }
        }
        if (breakY <= currentY) breakY = targetY;
        offsets.push(breakY); currentY = breakY;
    }
    return offsets;
}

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
        var sheet    = document.createElement('div');
        sheet.className = 'preview-sheet';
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
function scheduleRender() { clearTimeout(renderTimer); renderTimer = setTimeout(renderPages, 150); }

/* ============================================================
   BARIS ITEMS
   ============================================================ */
function renumberBaris() {
    var items = document.querySelectorAll('.baris-item');
    items.forEach(function (card, i) {
        card.querySelector('.fw-bold.text-dark').textContent = 'Baris ke-' + (i + 1);
        card.querySelector('.btn-remove-baris').classList.toggle('d-none', items.length <= 1);
        card.querySelector('.baris-media').name = 'rows[' + i + '][media_name]';
        card.querySelectorAll('.baris-image').forEach(function (inp) {
            inp.name = 'rows[' + i + '][images][]';
        });
        card.querySelector('.baris-news').name  = 'rows[' + i + '][news]';
    });
}

function bindImageItem(imageItem, card) {
    var imgInput    = imageItem.querySelector('.baris-image');
    var previewWrap = imageItem.querySelector('.img-preview-wrap');
    var previewImg  = imageItem.querySelector('.img-preview-wrap img');
    var btnRemove   = imageItem.querySelector('.btn-remove-preview');

    if (imgInput) {
        imgInput.addEventListener('change', function () {
            var file = imgInput.files[0];
            if (!file) { previewWrap.classList.remove('show'); return; }
            if (file.size > 2 * 1024 * 1024) {
                Swal.fire({ icon:'warning', title:'File terlalu besar', text:'Ukuran gambar maksimal 2 MB.' });
                imgInput.value = '';
                previewWrap.classList.remove('show');
                return;
            }
            var reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
                previewWrap.classList.add('show');
                scheduleRender();
            };
            reader.readAsDataURL(file);
        });
    }

    if (btnRemove) {
        btnRemove.addEventListener('click', function () {
            var container = card.querySelector('.images-container');
            var allItems  = container.querySelectorAll('.image-item');
            if (allItems.length > 1) {
                imageItem.remove();
            } else {
                if (imgInput) imgInput.value = '';
                if (previewImg) previewImg.src = '';
                previewWrap.classList.remove('show');
                var hiddenInput = imageItem.querySelector('input[type=hidden]');
                if (hiddenInput) hiddenInput.remove();
            }
            renumberBaris();
            scheduleRender();
        });
    }
}

function bindBarisEvents(card) {
    card.querySelector('.btn-remove-baris').addEventListener('click', function () {
        card.remove(); renumberBaris(); scheduleRender();
    });

    card.querySelectorAll('.image-item').forEach(function (item) {
        bindImageItem(item, card);
    });

    var btnTambahGambar = card.querySelector('.btn-tambah-gambar');
    if (btnTambahGambar) {
        btnTambahGambar.addEventListener('click', function () {
            var cont   = card.querySelector('.images-container');
            var rowIdx = Array.from(document.querySelectorAll('.baris-item')).indexOf(card);
            var newItem = document.createElement('div');
            newItem.className = 'image-item';
            newItem.innerHTML =
                '<div class="border rounded p-1 bg-light">' +
                    '<input type="file" class="form-control baris-image border-0 shadow-none bg-transparent"' +
                    ' name="rows[' + rowIdx + '][images][]" accept="image/jpeg,image/png,image/webp">' +
                '</div>' +
                '<div class="img-preview-wrap">' +
                    '<button type="button" class="btn btn-danger btn-sm btn-remove-preview shadow"><i class="fa-solid fa-xmark"></i></button>' +
                    '<img src="" alt="Preview">' +
                '</div>';
            cont.appendChild(newItem);
            bindImageItem(newItem, card);
            renumberBaris();
        });
    }

    card.querySelectorAll('.baris-media,.baris-news').forEach(function (el) {
        el.addEventListener('input', scheduleRender);
    });
}

document.querySelectorAll('.baris-item').forEach(bindBarisEvents);

document.getElementById('btnTambahBaris').addEventListener('click', function () {
    var c   = document.getElementById('barisContainer');
    var idx = c.querySelectorAll('.baris-item').length;
    var div = document.createElement('div');
    div.className = 'item-card baris-item';
    div.innerHTML =
        '<div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">' +
            '<span class="fw-bold text-dark" style="font-size:.95rem;">Baris ke-' + (idx + 1) + '</span>' +
            '<button type="button" class="btn btn-sm btn-outline-danger border-0 btn-remove-baris"><i class="fa-solid fa-xmark fs-6"></i></button>' +
        '</div>' +
        '<div class="mb-3">' +
            '<label class="form-label fw-semibold text-dark" style="font-size:.85rem;">Nama Media <span class="text-danger">*</span></label>' +
            '<input type="text" class="form-control baris-media" name="rows[' + idx + '][media_name]" placeholder="Contoh: Radar Karawang">' +
        '</div>' +
        '<div class="mb-3">' +
            '<label class="form-label fw-semibold text-dark" style="font-size:.85rem;">Gambar <span class="text-secondary fw-normal">(maks. 2 MB per file, JPG/PNG/WEBP)</span></label>' +
            '<div class="images-container">' +
                '<div class="image-item">' +
                    '<div class="border rounded p-1 bg-light">' +
                        '<input type="file" class="form-control baris-image border-0 shadow-none bg-transparent" name="rows[' + idx + '][images][]" accept="image/jpeg,image/png,image/webp">' +
                    '</div>' +
                    '<div class="img-preview-wrap">' +
                        '<button type="button" class="btn btn-danger btn-sm btn-remove-preview shadow"><i class="fa-solid fa-xmark"></i></button>' +
                        '<img src="" alt="Preview">' +
                    '</div>' +
                '</div>' +
            '</div>' +
            '<button type="button" class="btn-tambah-gambar mt-2"><i class="fa-solid fa-plus me-1"></i> Tambah Gambar</button>' +
        '</div>' +
        '<div class="mb-0">' +
            '<label class="form-label fw-semibold text-dark" style="font-size:.85rem;">Inti Berita <span class="text-danger">*</span></label>' +
            '<textarea class="form-control baris-news" name="rows[' + idx + '][news]" rows="4" placeholder="Tulis inti/ringkasan berita dari koran..."></textarea>' +
        '</div>';
    c.appendChild(div);
    bindBarisEvents(div);
    renumberBaris();
    scheduleRender();
});

/* ============================================================
   MODAL & AJAX SUBMIT
   ============================================================ */
var modalEl  = document.getElementById('modalSimpan');
var bsModal  = new bootstrap.Modal(modalEl);
var form     = document.getElementById('formKoran');
var indexUrl = "{{ route('documents.index') }}";

document.getElementById('btnOpenModal').addEventListener('click', function () { bsModal.show(); });

function submitViaAjax(action) {
    document.getElementById('formAction').value = action;
    bsModal.hide();

    var formData = new FormData(form);
    var btnSimpan = document.getElementById('btnSimpanSaja');
    var btnCetak  = document.getElementById('btnCetakSurat');
    var btnOpen   = document.getElementById('btnOpenModal');
    btnSimpan.disabled = true; btnCetak.disabled = true; btnOpen.disabled = true;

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
            Swal.fire({ icon:'error', title:'Gagal', text:msg });
            btnSimpan.disabled = false; btnCetak.disabled = false; btnOpen.disabled = false;
            return;
        }
        window.__formSubmitting = true;
        Swal.fire({
            icon:'success', title:'Berhasil!', text:data.message,
            timer:1800, timerProgressBar:true, showConfirmButton:false,
        }).then(function () {
            if (action === 'print' && data.download_url) window.open(data.download_url, '_blank');
            window.location.href = indexUrl;
        });
    })
    .catch(function () {
        Swal.fire({ icon:'error', title:'Gagal', text:'Terjadi kesalahan jaringan.' });
        btnSimpan.disabled = false; btnCetak.disabled = false; btnOpen.disabled = false;
    });
}

document.getElementById('btnSimpanSaja').addEventListener('click', function () { submitViaAjax('save'); });
document.getElementById('btnCetakSurat').addEventListener('click', function () { submitViaAjax('print'); });

if (document.readyState === 'complete') { renderPages(); }
else { window.addEventListener('load', renderPages); }

/* Sidebar sync */
(function () {
    var sidebarToggle = document.getElementById('sidebarToggle');
    var sidebar       = document.getElementById('sidebar');
    if (!sidebarToggle || !sidebar) return;
    sidebarToggle.addEventListener('click', function () {
        setTimeout(function () {
            var isCollapsed = sidebar.classList.contains('collapsed');
            document.documentElement.style.setProperty('--sidebar-w', isCollapsed ? '0px' : '260px');
        }, 0);
    });
})();

/* Guard beforeunload */
(function () {
    var formSubmitting = false;
    function getFormSnapshot() {
        var data = [];
        form.querySelectorAll('input:not([type=file]), textarea, select').forEach(function (el) {
            if (el.type === 'hidden') return;
            data.push(el.value);
        });
        return data.join('||');
    }
    var snapshotAwal = '';
    window.addEventListener('load', function () { setTimeout(function () { snapshotAwal = getFormSnapshot(); }, 500); });
    function formDirty() { return snapshotAwal !== '' && getFormSnapshot() !== snapshotAwal; }
    form.addEventListener('submit', function () { formSubmitting = true; });
    window.addEventListener('beforeunload', function (e) {
        if (formDirty() && !formSubmitting && !window.__formSubmitting) { e.preventDefault(); e.returnValue = ''; }
    });
    var backLink = document.querySelector('.back-link');
    if (backLink) {
        backLink.addEventListener('click', function (e) {
            if (!formDirty()) return;
            e.preventDefault();
            var tujuan = backLink.getAttribute('href');
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title:'Tinggalkan halaman?',
                    html:'Data yang sudah diinput <strong>akan hilang</strong> karena belum disimpan.',
                    icon:'warning', showCancelButton:true,
                    confirmButtonColor:'#dc2626', cancelButtonColor:'#64748b',
                    confirmButtonText:'Ya, Tinggalkan', cancelButtonText:'Tetap di Sini', reverseButtons:true,
                }).then(function (result) {
                    if (result.isConfirmed) { window.__formSubmitting = true; window.location.href = tujuan; }
                });
            } else {
                if (confirm('Data belum disimpan. Yakin meninggalkan halaman?')) { window.__formSubmitting = true; window.location.href = tujuan; }
            }
        });
    }
})();

window.addEventListener('resize', function () { clearTimeout(renderTimer); renderTimer = setTimeout(renderPages, 300); });

})();
</script>
@endpush
