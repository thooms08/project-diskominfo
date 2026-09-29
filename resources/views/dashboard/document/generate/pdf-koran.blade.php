<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Lampiran Koran</title>
<style>
    body {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 11px;
        line-height: 1.4;
        color: #000;
        margin: 0; padding: 0;
    }
    /* ===== JUDUL ===== */
    .tbl-title {
        font-size: 16px;
        font-weight: bold;
        text-align: center;
        text-transform: uppercase;
        margin: 0;
        line-height: 1.4;
    }
    .tbl-subtitle {
        font-size: 16px;
        font-weight: bold;
        text-align: center;
        margin: 0 0 10pt 0;
    }
    /* ===== TABEL DATA ===== */
    .tbl-koran {
        width: 100%;
        border-collapse: collapse;
        font-size: 10px;
        margin-bottom: 6pt;
        table-layout: auto;
    }
    .tbl-koran th,
    .tbl-koran td {
        border: 0.75pt solid #000;
        padding: 4pt 5pt;
        vertical-align: top;
    }
    .tbl-koran th {
        background-color: #8DA8DA;
        font-weight: bold;
        text-align: center;
        vertical-align: middle;
        color: #000;
    }
    .tbl-koran td.col-no    { text-align: center; vertical-align: middle; white-space: nowrap; width: 20pt; }
    .tbl-koran td.col-media { text-align: left; vertical-align: top; width: 18%; }
    .tbl-koran td.col-img   { text-align: center; vertical-align: middle; width: 80pt; }
    .tbl-koran td.col-news  { text-align: justify; vertical-align: top; }
    /* ===== TTD ===== */
    .ttd-wrap { margin-top: 16pt; width: 100%; }
    .ttd-inner { width: 275px; margin-left: auto; margin-right: 0; border-collapse: collapse; }
    .ttd-label-cell {
        font-weight: bold; font-size: 11px; text-align: left;
        padding-bottom: 6px; line-height: 1.3; white-space: nowrap;
    }
    .tte-box-table { width: 100%; border: 0.75pt solid #000; border-collapse: collapse; }
    .tte-logo-cell { width: 50px; vertical-align: middle; text-align: center; padding: 6px 4px; }
    .tte-logo { width: 44px; height: auto; display: block; margin: 0 auto; }
    .tte-text-cell {
        vertical-align: top; font-size: 9px; line-height: 1.3;
        text-align: left; padding: 6px 6px 6px 0;
    }
    /* ===== FOOTER QR ===== */
    .footer-qr { margin-top: 12pt; font-size: 8pt; color: #000; }
    .footer-qr-table { width: 100%; border-collapse: collapse; }
    .footer-qr-table td { vertical-align: top; padding: 0; }
    .footer-qr-img-cell { width: 52pt; padding-right: 8pt; }
    .footer-qr-img { width: 46pt; height: auto; display: block; }
</style>
</head>
<body>

    {{-- ===== JUDUL (tanpa kop surat) ===== --}}
    <div class="tbl-title">TABEL PEMBERITAAN REKOMENDASI KOMUNIKASI</div>
    <div class="tbl-title">PADA MEDIA CETAK LOKAL KARAWANG</div>
    <div class="tbl-subtitle">
        {{ mb_strtoupper($newspaper->created_at->translatedFormat('l, d F Y')) }}
    </div>

    {{-- ===== TABEL DATA ===== --}}
    <table class="tbl-koran">
        <tbody>
            {{-- Header — tidak pakai thead agar tidak repeat di halaman baru --}}
            <tr>
                <th style="width:20pt;">No.</th>
                <th style="width:18%;">Nama Media</th>
                <th style="width:80pt;">Gambar</th>
                <th>Inti Berita</th>
            </tr>
            @foreach($rows as $i => $row)
            <tr>
                <td class="col-no">{{ $i + 1 }}</td>
                <td class="col-media">{{ $row['media_name'] }}</td>
                <td class="col-img">
                    @if(!empty($row['image_path']))
                        <img src="{{ $row['image_path'] }}"
                             alt="Gambar"
                             style="max-width:72pt;width:100%;height:auto;display:block;margin:0 auto;">
                    @else
                        -
                    @endif
                </td>
                <td class="col-news">{{ $row['news'] }}</td>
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
                                <img src="{{ public_path('assets/logo-karawangkab.png') }}" alt="Logo" class="tte-logo">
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
                    <img src="{{ public_path('assets/QR.png') }}" alt="QR Code" class="footer-qr-img">
                </td>
                <td style="vertical-align:top;line-height:1.3;">
                    <ul style="margin:0;padding-left:14pt;list-style-type:disc;">
                        <li style="margin-bottom:2pt;">UU ITE No 11 Tahun 2008 Pasal 5 ayat 1: "Informasi Elektronik dan/atau Dokumen Elektronik dan/atau hasil cetaknya merupakan alat bukti hukum yang sah."</li>
                        <li style="margin-bottom:2pt;">Dokumen ini ditandatangani secara elektronik menggunakan <strong>sertifikat elektronik</strong> yang diterbitkan <strong>BSrE</strong>.</li>
                        <li>Dokumen ini dapat dibuktikan keasliannya dengan memindai QR Code.</li>
                    </ul>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
