<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Lampiran Media Sosial</title>
<style>
    body {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 11px;
        line-height: 1.4;
        color: #000;
        margin: 0;
        padding: 0;
    }

    /* ===== KOP ===== */
    .kop-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 0;
    }
    .kop-logo-cell {
        width: 85px;
        text-align: left;
        vertical-align: bottom;
        padding: 0 0 2px 0;
    }
    .kop-logo { width: 85px; height: auto; display: block; }
    .kop-text-cell {
        text-align: center;
        vertical-align: middle;
        padding-bottom: 4px;
        padding-top: 20px;
        padding-left: 22px;
    }
    .kop-spacer-cell { width: 85px; padding: 0; }
    .k-pemerintah {
        font-size: 18px;
        font-weight: normal;
        line-height: 1.3;
        margin: 0;
        white-space: nowrap;
    }
    .k-dinas {
        font-size: 21px;
        font-weight: bold;
        text-transform: uppercase;
        line-height: 1.3;
        margin: 4px 0 2px 0;
        white-space: nowrap;
    }
    .k-alamat1 {
        font-size: 13px;
        line-height: 1.3;
        margin: 2px 0 0 0;
        white-space: nowrap;
    }
    .k-alamat2 {
        font-size: 11px;
        line-height: 1.3;
        margin: 2px 0 0 0;
        white-space: nowrap;
    }
    .line-thick {
        border-top: 2.5px solid #000;
        margin-top: 6px;
        margin-bottom: 2px;
        height: 0; line-height: 0; font-size: 0;
    }
    .line-thin {
        border-top: 0.75px solid #000;
        margin-bottom: 10pt;
        height: 0; line-height: 0; font-size: 0;
    }

    /* ===== JUDUL ===== */
    .tbl-title {
        font-size: 12px;
        font-weight: bold;
        text-align: center;
        text-transform: uppercase;
        margin: 0 0 2px 0;
    }
    .tbl-subtitle {
        font-size: 11px;
        text-align: center;
        margin: 0 0 8pt 0;
    }

    /* ===== TABEL DATA ===== */
    .tbl-medsos {
        width: 100%;
        border-collapse: collapse;
        font-size: 10px;
        margin-bottom: 6pt;
    }
    .tbl-medsos th,
    .tbl-medsos td {
        border: 0.75pt solid #000;
        padding: 4pt 5pt;
        vertical-align: top;
    }
    .tbl-medsos th {
        background-color: #fff;
        font-weight: bold;
        text-align: center;
        vertical-align: middle;
    }
    .tbl-medsos td.col-no    { text-align: center; white-space: nowrap; vertical-align: middle; }
    .tbl-medsos td.col-news  { text-align: justify; }
    .tbl-medsos td.col-img   { text-align: center; vertical-align: middle; }
    .tbl-medsos td.col-inst  { text-align: left; vertical-align: top; }
    .tbl-medsos .img-cell img {
        max-width: 100%;
        height: auto;
        display: block;
        margin: 0 auto;
    }

    /* ===== TTD ===== */
    .ttd-wrap {
        margin-top: 16pt;
        width: 100%;
    }
    .ttd-inner {
        width: 275px;
        margin-left: auto;
        margin-right: 0;
        border-collapse: collapse;
    }
    .ttd-label-cell {
        font-weight: bold;
        font-size: 11px;
        text-align: left;
        padding-bottom: 6px;
        line-height: 1.3;
        white-space: nowrap;
    }
    .tte-box-table {
        width: 100%;
        border: 0.75pt solid #000;
        border-collapse: collapse;
    }
    .tte-logo-cell {
        width: 50px;
        vertical-align: middle;
        text-align: center;
        padding: 6px 4px;
    }
    .tte-logo { width: 44px; height: auto; display: block; margin: 0 auto; }
    .tte-text-cell {
        vertical-align: top;
        font-size: 9px;
        line-height: 1.3;
        text-align: left;
        padding: 6px 6px 6px 0;
    }

    /* ===== FOOTER QR ===== */
    .footer-qr {
        margin-top: 12pt;
        font-size: 8pt;
        color: #000;
    }
    .footer-qr-table { width: 100%; border-collapse: collapse; }
    .footer-qr-table td { vertical-align: top; padding: 0; }
    .footer-qr-img-cell { width: 52pt; padding-right: 8pt; }
    .footer-qr-img { width: 46pt; height: auto; display: block; }
</style>
</head>
<body>

    {{-- ===== KOP SURAT ===== --}}
    <table class="kop-table">
        <tr>
            <td class="kop-logo-cell">
                <img src="{{ public_path('assets/logo-karawangkab.png') }}"
                     alt="Logo Karawang" class="kop-logo">
            </td>
            <td class="kop-text-cell">
                <div class="k-pemerintah">PEMERINTAH KABUPATEN KARAWANG</div>
                <div class="k-dinas">DINAS KOMUNIKASI DAN INFORMATIKA</div>
                <div class="k-alamat1">Jl. Jenderal Ahmad Yani Nomor 1 Karawang, Kode Pos 41312</div>
                <div class="k-alamat2">Laman: https://diskominfo.karawangkab.go.id &nbsp;&nbsp; Pos-El: diskominfo@karawangkab.go.id</div>
            </td>
            <td class="kop-spacer-cell"></td>
        </tr>
    </table>
    <div class="line-thick"></div>
    <div class="line-thin"></div>

    {{-- ===== JUDUL ===== --}}
    <div class="tbl-title">TABEL ASPIRASI MASYARAKAT DAN TRENDING TOPIK PADA MEDIA SOSIAL</div>
    <div class="tbl-subtitle">
        HARI ({{ $socmed->created_at->translatedFormat('d F Y') }})
    </div>

    {{-- ===== TABEL DATA ===== --}}
    <table class="tbl-medsos">
        <tbody>
            <tr>
                <th style="width:20pt;">No.</th>
                <th style="width:18%;">Akun Medsos</th>
                <th style="width:18%;">Gambar</th>
                <th>Isi Berita</th>
                <th style="width:22%;">Instansi</th>
            </tr>
            @foreach($rows as $i => $row)
            <tr>
                <td class="col-no">{{ $i + 1 }}</td>
                <td>{{ $row['socmed_account'] }}</td>
                <td class="col-img img-cell">
                    @if(!empty($row['image_path']))
                        <img src="{{ $row['image_path'] }}" alt="Gambar"
                             style="width:80pt; height:auto; max-height:80pt; object-fit:contain;">
                    @else
                        -
                    @endif
                </td>
                <td class="col-news">{{ $row['news'] }}</td>
                <td class="col-inst">
                    @foreach($row['instations'] as $ii => $inst)
                        <div>{{ $ii + 1 }}. {{ $inst }}</div>
                    @endforeach
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ===== TTD / TTE ===== --}}
    <div class="ttd-wrap">
        <table class="ttd-inner">
            <tr>
                <td class="ttd-label-cell">
                    KEPALA DINAS KOMUNIKASI DAN INFORMATIKA<br>KABUPATEN KARAWANG
                </td>
            </tr>
            <tr>
                <td>
                    <table class="tte-box-table">
                        <tr>
                            <td class="tte-logo-cell">
                                <img src="{{ public_path('assets/logo-karawangkab.png') }}"
                                     alt="Logo Karawang" class="tte-logo">
                            </td>
                            <td class="tte-text-cell">
                                <div>Ditandatangani secara elektronik oleh:</div>
                                <br><br>
                                <div style="font-weight:bold;">POLTAK S.M.L TORUAN, S.S.T.P., M.M.</div>
                                <div>Pembina Utama Muda</div>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    {{-- ===== FOOTER QR ===== --}}
    <div class="footer-qr">
        <table class="footer-qr-table">
            <tr>
                <td class="footer-qr-img-cell">
                    <img src="{{ public_path('assets/QR.png') }}"
                         alt="QR Code" class="footer-qr-img">
                </td>
                <td style="vertical-align:top; line-height:1.3;">
                    <ul style="margin:0; padding-left:14pt; list-style-type:disc;">
                        <li style="margin-bottom:2pt;">
                            UU ITE No 11 Tahun 2008 Pasal 5 ayat 1: "Informasi Elektronik dan/atau Dokumen Elektronik
                            dan/atau hasil cetaknya merupakan alat bukti hukum yang sah."
                        </li>
                        <li style="margin-bottom:2pt;">
                            Dokumen ini ditandatangani secara elektronik menggunakan
                            <strong>sertifikat elektronik</strong> yang diterbitkan <strong>BSrE</strong>.
                        </li>
                        <li>
                            Dokumen ini dapat dibuktikan keasliannya dengan memindai QR Code.
                        </li>
                    </ul>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
