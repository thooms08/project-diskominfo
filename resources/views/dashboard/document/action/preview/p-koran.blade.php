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
    /* Judul */
    .tbl-title {
        font-size: 16px;
        font-weight: bold;
        text-align: center;
        text-transform: uppercase;
        margin: 0 0 0 0;
        line-height: 1.3;
    }
    .tbl-subtitle {
        font-size: 16px;
        font-weight: bold;
        text-align: center;
        margin: 0 0 8px 0;
    }
    /* Tabel */
    .tbl-koran {
        width: 100%;
        border-collapse: collapse;
        font-size: 9.5px;
        margin: 4px 0;
        table-layout: auto;
    }
    .tbl-koran th,
    .tbl-koran td {
        border: 1px solid #000;
        padding: 3px 4px;
        vertical-align: top;
    }
    .tbl-koran th {
        background-color: #FFFF00;
        font-weight: bold;
        text-align: center;
        vertical-align: middle;
        color: #000;
    }
    .tbl-koran td.col-no    { text-align: center; vertical-align: middle; white-space: nowrap; width: 20px; }
    .tbl-koran td.col-media { text-align: left; vertical-align: top; width: 18%; }
    .tbl-koran td.col-img   { text-align: center; vertical-align: middle; width: 90px; min-width: 90px; }
    .tbl-koran td.col-img img { max-width: 82px; width: 100%; height: auto; display: block; margin: 0 auto; border-radius: 2px; }
    .tbl-koran td.col-news  { text-align: justify; vertical-align: top; }
    .ph { color: #9ca3af; font-style: italic; }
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

    {{-- Judul (2 baris + tanggal, tanpa kop surat) --}}
    <div class="tbl-title">TABEL PEMBERITAAN REKOMENDASI KOMUNIKASI</div>
    <div class="tbl-title">PADA MEDIA CETAK LOKAL KARAWANG</div>
    <div class="tbl-subtitle">
        <span id="prevTanggal">{{ mb_strtoupper(\Carbon\Carbon::now()->translatedFormat('l, d F Y')) }}</span>
    </div>

    {{-- Tabel Data --}}
    <table class="tbl-koran">
        <tbody>
            <tr>
                <th style="width:20px;">No.</th>
                <th style="width:18%;">Nama Media</th>
                <th style="width:90px;">Gambar</th>
                <th>Inti Berita</th>
            </tr>
            <tbody id="prevKoranTable">
                <tr>
                    <td class="col-no">1</td>
                    <td class="col-media ph">-</td>
                    <td class="col-img ph">-</td>
                    <td class="col-news ph">-</td>
                </tr>
            </tbody>
        </tbody>
    </table>

</div>
