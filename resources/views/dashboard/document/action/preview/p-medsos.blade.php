<style>
    #paperMeasure,
    .preview-sheet-content {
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
    .preview-sheet-viewport {
        position: absolute;
        top: 13px;
        left: 47px;
        right: 40px;
        overflow: hidden;
    }
    .preview-sheet-content {
        position: absolute;
        left: 0;
        width: 100%;
    }

    /* ===== Judul ===== */
    .tbl-title {
        font-size: 16px;
        font-weight: bold;
        text-align: center;
        text-transform: uppercase;
        margin: 0 0 2px 0;
        line-height: 1.3;
    }
    .tbl-subtitle {
        font-size: 16px;
        font-weight: bold;
        text-align: center;
        margin: 0 0 8px 0;
    }

    /* ===== Tabel ===== */
    .tbl-medsos {
        width: 100%;
        border-collapse: collapse;
        font-size: 9.5px;
        margin: 4px 0;
        table-layout: auto;
    }
    .tbl-medsos th,
    .tbl-medsos td {
        border: 1px solid #000;
        padding: 3px 4px;
        vertical-align: top;
    }
    .tbl-medsos th {
        background-color: #8DA8DA;
        font-weight: bold;
        text-align: center;
        vertical-align: middle;
        color: #000;
    }
    .tbl-medsos td.col-no    { text-align: center; vertical-align: middle; white-space: nowrap; width: 20px; }
    .tbl-medsos td.col-news  { text-align: justify; }
    .tbl-medsos td.col-inst  { text-align: left; vertical-align: top; }
    .tbl-medsos td.col-img   {
        text-align: center;
        vertical-align: middle;
        width: 90px;
        min-width: 90px;
    }
    .tbl-medsos td.col-img img {
        max-width: 82px;
        width: 100%;
        height: auto;
        display: block;
        margin: 0 auto;
        border-radius: 2px;
    }
    .ph { color:#9ca3af; font-style:italic; }
</style>

{{-- ============================================================
     KANAN: PRATINJAU
     ============================================================ --}}
<div class="split-preview">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-2 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-eye text-primary"></i>
                <span class="fw-semibold">Pratinjau Lampiran</span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="paper-wrap">
                <div id="previewPages"></div>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     KONTEN LAMPIRAN — tersembunyi, diukur & di-clone oleh JS
     ============================================================ --}}
<div id="paperMeasure">

    {{-- Judul (tanpa kop surat) --}}
    <div class="tbl-title">TABEL ASPIRASI MASYARAKAT DAN TRENDING TOPIK PADA MEDIA SOSIAL</div>
    <div class="tbl-subtitle">
        <span id="prevTanggal">{{ mb_strtoupper(\Carbon\Carbon::now()->translatedFormat('l, d F Y')) }}</span>
    </div>

    {{-- Tabel Data --}}
    <table class="tbl-medsos">
        <tbody>
            {{-- Header baris (tidak pakai thead agar tidak repeat di halaman baru) --}}
            <tr>
                <th style="width:20px;">No.</th>
                <th style="width:15%;">Akun Medsos</th>
                <th style="width:90px;">Gambar</th>
                <th>Isi Berita</th>
                <th style="width:20%;">Instansi</th>
            </tr>
            {{-- Data rows diisi JS --}}
            <tbody id="prevMedsosTable">
                <tr>
                    <td class="col-no">1</td>
                    <td class="ph">-</td>
                    <td class="col-img ph">-</td>
                    <td class="col-news ph">-</td>
                    <td class="col-inst ph">-</td>
                </tr>
            </tbody>
        </tbody>
    </table>

</div>
