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
    /* Tabel lampiran medsos */
    .tbl-medsos {
        width: 100%;
        border-collapse: collapse;
        font-size: 9.5px;
        margin: 6px 0;
    }
    .tbl-medsos th,
    .tbl-medsos td {
        border: 1px solid #000;
        padding: 3px 4px;
        vertical-align: top;
        text-align: left;
    }
    .tbl-medsos th {
        background: #fff;
        font-weight: bold;
        text-align: center;
    }
    .tbl-medsos td.col-no { text-align: center; white-space: nowrap; }
    .tbl-medsos td.col-news { text-align: justify; }
    .tbl-medsos td.col-instansi { text-align: left; }
    .tbl-medsos td.col-img { text-align: center; vertical-align: middle; }
    .tbl-title {
        font-weight: bold;
        font-size: 11px;
        text-align: center;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .tbl-subtitle {
        font-size: 10px;
        text-align: center;
        margin-bottom: 6px;
    }
    .ph { color:#9ca3af; font-style:italic; }
    .kop-prev {
        width:100%;
        border-collapse:collapse;
        border-bottom: 3px solid #000;
        margin-bottom: 8px;
        padding-bottom: 6px;
    }
    .footer-prev {
        width:100%;
        border-collapse:collapse;
        margin-top: 12px;
        font-size: 8px;
    }
    .ttd-prev {
        width: 275px;
        margin-left: auto;
        margin-right: 0;
        border-collapse: collapse;
        margin-top: 16px;
    }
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

    {{-- Kop Surat --}}
    <table class="kop-prev">
        <tr>
            <td style="width:56px; vertical-align:middle; text-align:left; padding-bottom:4px;">
                <img src="{{ asset('assets/logo-karawangkab.svg') }}" alt="Logo" style="width:52px; height:auto;">
            </td>
            <td style="text-align:center; vertical-align:middle; padding-bottom:4px;">
                <div style="font-size:12px; font-weight:normal;">PEMERINTAH KABUPATEN KARAWANG</div>
                <div style="font-size:13px; font-weight:bold; text-transform:uppercase;">DINAS KOMUNIKASI DAN INFORMATIKA</div>
                <div style="font-size:9px;">Jl. Jenderal Ahmad Yani Nomor 1 Karawang, Kode Pos 41312</div>
                <div style="font-size:8px;">Laman: https://diskominfo.karawangkab.go.id &nbsp; Pos-El: diskominfo@karawangkab.go.id</div>
            </td>
        </tr>
    </table>

    {{-- Judul Tabel --}}
    <div class="tbl-title">TABEL ASPIRASI MASYARAKAT DAN TRENDING TOPIK PADA MEDIA SOSIAL</div>
    <div class="tbl-subtitle">
        HARI (<span id="prevTanggal">{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</span>)
    </div>

    {{-- Tabel Data --}}
    <table class="tbl-medsos">
        <tbody>
            <tr>
                <th style="width:20px;">No.</th>
                <th style="width:18%;">Akun Medsos</th>
                <th style="width:18%;">Gambar</th>
                <th>Isi Berita</th>
                <th style="width:22%;">Instansi</th>
            </tr>
            <tbody id="prevMedsosTable">
                <tr>
                    <td class="col-no">1</td>
                    <td class="ph">-</td>
                    <td class="col-img ph">-</td>
                    <td class="col-news ph">-</td>
                    <td class="col-instansi ph">-</td>
                </tr>
            </tbody>
        </tbody>
    </table>

    {{-- TTD --}}
    <table class="ttd-prev">
        <tr>
            <td style="font-weight:bold; font-size:10px; text-align:left; padding-bottom:6px; line-height:1.3;">
                KEPALA DINAS KOMUNIKASI DAN INFORMATIKA<br>KABUPATEN KARAWANG
            </td>
        </tr>
        <tr>
            <td>
                <table style="width:100%; border:1px solid #000; border-collapse:collapse;">
                    <tr>
                        <td style="width:48px; vertical-align:top; padding:6px 4px 6px 6px;">
                            <img src="{{ asset('assets/logo-karawangkab.svg') }}" alt="Logo" style="width:42px; height:auto;">
                        </td>
                        <td style="vertical-align:top; font-size:8px; line-height:1.4; text-align:left; padding:6px 6px 6px 0;">
                            <div>Ditandatangani secara elektronik oleh:</div>
                            <div style="height:32px;"></div>
                            <div style="font-weight:bold;">POLTAK S.M.L TORUAN, S.S.T.P., M.M.</div>
                            <div>Pembina Utama Muda</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- Footer QR --}}
    <table class="footer-prev">
        <tr>
            <td style="width:50px; vertical-align:top; padding-right:6px;">
                <img src="{{ asset('assets/QR.png') }}" alt="QR Code" style="width:44px; height:auto;">
            </td>
            <td style="vertical-align:top; line-height:1.3;">
                <ul style="margin:0; padding-left:12px; list-style-type:disc;">
                    <li style="margin-bottom:2px;">UU ITE No 11 Tahun 2008 Pasal 5 ayat 1: "Informasi Elektronik dan/atau Dokumen Elektronik dan/atau hasil cetaknya merupakan alat bukti hukum yang sah."</li>
                    <li style="margin-bottom:2px;">Dokumen ini ditandatangani secara elektronik menggunakan <strong>sertifikat elektronik</strong> yang diterbitkan <strong>BSrE</strong>.</li>
                    <li>Dokumen ini dapat dibuktikan keasliannya dengan memindai QR Code.</li>
                </ul>
            </td>
        </tr>
    </table>

</div>
