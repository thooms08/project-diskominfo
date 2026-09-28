<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Surat Rekomendasi {{ $recomendation->reference_number }}</title>
<style>
    body {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 12px; 
        line-height: 1.4;
        color: #000;
        margin: 0;
        padding: 0;
    }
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
    .kop-logo {
        width: 85px;
        height: auto;
        display: block;
    }
    .kop-text-cell {
        text-align: center;
        vertical-align: middle; 
        padding-bottom: 4px;   
        padding-top: 20px;
        padding-left: 22px;
    }
    .kop-spacer-cell {
        width: 85px;
        padding: 0;
    }
    .k-pemerintah {
        font-size: 20px;
        font-weight: normal;
        line-height: 1.3;
        margin: 0;
        white-space: nowrap;
    }
    .k-dinas {
        font-size: 23px;
        font-weight: bold;
        text-transform: uppercase;
        line-height: 1.3;
        margin: 5px 0 2px 0; 
        white-space: nowrap;
    }
    .k-alamat1 {
        font-size: 14px;
        line-height: 1.3;
        margin: 3px 0 0 0;
        white-space: nowrap;
    }
    .k-alamat2 {
        font-size: 12px;
        line-height: 1.3;
        margin: 2px 0 0 0;
        white-space: nowrap;
    }
    .line-thick {
        border-top: 2.5px solid #000; 
        margin-top: 6px;              
        margin-bottom: 2px;          
        height: 0;
        line-height: 0;
        font-size: 0;
    }
    .line-thin {
        border-top: 0.75px solid #000; 
        margin-bottom: 12pt;           
        height: 0;
        line-height: 0;
        font-size: 0;
    }
    .yth-td-label {
        white-space: nowrap;
        padding-right: 15pt;
    }
    .meta-table, .yth-section, .surat-body, .tembusan-wrap {
        font-size: 12px; 
    }
    
    .meta-table {
        width: 100%;
        border-collapse: collapse;
        margin: 8pt 0 7pt;
    }
    .meta-table td {
        vertical-align: top;
        padding: 0;
    }
    .meta-left { width: 60%; }
    .meta-left-inner {
        width: 100%;
        border-collapse: collapse;
    }
    .meta-left-inner td {
        padding: 1pt 3pt 1pt 0;
        vertical-align: top;
    }
    .meta-left-inner .td-colon {
        white-space: nowrap;
        padding-right: 5pt;
        width: 8pt;
    }
    .meta-right {
        text-align: right;
        white-space: nowrap;
    }
    .yth-section {
        margin: 8pt 0;
    }
    .yth-table {
        border-collapse: collapse;
        width: 100%;
    }
    .yth-table td {
        vertical-align: top;
        padding: 1px 0;
    }
    .yth-label {
        width: 45px;
        white-space: nowrap;
        vertical-align: top;
    }
    .yth-no {
        width: 22px;
        white-space: nowrap;
        vertical-align: top;
    }
    .yth-name {
        vertical-align: top;
    }
    .yth-di {
        padding-top: 4px;
        vertical-align: top;
    }
    .yth-kota {
        padding-top: 3px;
        padding-left: 24px;   
        letter-spacing: 2px; 
        font-weight: normal;
        vertical-align: top;
    }
    .surat-body { 
        text-align: justify; 
    }
    .surat-body p { 
        margin: 4pt 0; 
    }
    .section-title {
        font-weight: bold;
        margin: 9pt 0 0;
        width: 100%;
    }
    .section-title-table {
        width: 100%;
        border-collapse: collapse;
    }
    .section-title-table td {
        padding: 0;
        vertical-align: top;
        font-weight: bold; 
    }
    .st-point {
        white-space: nowrap;
        padding-right: 4pt;
        width: 16pt;
    }
    .section-body {
        padding-left: 16pt;
        margin-bottom: 4pt;
    }
    .section-body p { margin: 4pt 0; }
    .surat-list {
        margin: 3pt 0;
        padding-left: 16pt;
    }
    .surat-list li { margin-bottom: 2pt; }
    .tbl-isu {
        width: 100%;
        border-collapse: collapse;
        font-size: 10px;
        margin: 5pt 0;
    }
    .tbl-isu th, .tbl-isu td {
        border: 0.75pt solid #000;
        padding: 3.5pt 5pt;
        vertical-align: middle;
        text-align: center;
    }
    .tbl-isu th {
        background-color: #fff;
        font-weight: bold;
    }
    .tbl-isu td.col-topik {
        text-align: justify;
    }

    .tbl-isu td.col-instansi {
        text-align: left;   
        vertical-align: top;
    }

    .agency-list-item {
        margin-bottom: 2px;
        white-space: nowrap;
    }
    .ttd-wrap {
        margin-top: 18pt;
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
    .tte-logo {
        width: 44px;
        height: auto;
        display: block;
        margin: 0 auto;
    }
    .tte-text-cell {
        vertical-align: top;
        font-size: 10px;
        line-height: 1.3;
        text-align: left;
        padding: 6px 6px 6px 0;
    }

    .tembusan-wrap { margin-top: 18pt; }
    .footer-qr {
        margin-top: 14pt;
        padding-top: 8pt;
        border-top: none;
        font-size: 8.5pt;
        color: #000;
    }
    .footer-qr-table { 
        width: 100%; 
        border-collapse: collapse; 
    }
    .footer-qr-table td { 
        vertical-align: top; 
        padding: 0; 
    }
    .footer-qr-img-cell { 
        width: 52pt; 
        padding-right: 8pt; 
    }
    .footer-qr-img { 
        width: 46pt; 
        height: auto; 
        display: block; 
        }
</style>
</head>
<body>

    {{-- ===== KOP SURAT ===== --}}
    <table class="kop-table">
        <tr>
            <td class="kop-logo-cell">
                <img src="{{ public_path('assets/logo-karawangkab.png') }}"
                     alt="Logo Karawang"
                     class="kop-logo">
            </td>
            <td class="kop-text-cell">
                <div class="k-pemerintah">PEMERINTAH KABUPATEN KARAWANG</div>
                <div class="k-dinas">DINAS KOMUNIKASI DAN INFORMATIKA</div>
                <div class="k-alamat1">Jl. Jenderal Ahmad Yani Nomor 1 Karawang, Kode Pos 41312</div>
                <div class="k-alamat2">Laman: https://diskominfo.karawangkab.go.id &nbsp;&nbsp; Pos-El: diskominfo@karawangkab.go.id</div>
            </td>
            {{-- Spacer mirror: sama lebar dengan kop-logo-cell agar teks center terhadap halaman --}}
            <td class="kop-spacer-cell"></td>
        </tr>
    </table>
    <div class="line-thick"></div>
    <div class="line-thin"></div>

    {{-- ===== META SURAT ===== --}}
    <table class="meta-table">
        <tr>
            <td class="meta-left">
                <table class="meta-left-inner">
                    <tr>
                        <td>Nomor</td>
                        <td class="td-colon">:</td>
                        <td>{{ $recomendation->reference_number }}</td>
                    </tr>
                    <tr>
                        <td>Sifat</td>
                        <td class="td-colon">:</td>
                        <td>Biasa</td>
                    </tr>
                    <tr>
                        <td>Lampiran</td>
                        <td class="td-colon">:</td>
                        <td>1 (satu) berkas</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:top;">Hal</td>
                        <td class="td-colon" style="vertical-align:top;">:</td>
                        <td>Rekomendasi Komunikasi Publik Hasil Pemantauan Isu dan Aduan Masyarakat Kabupaten Karawang</td>
                    </tr>
                </table>
            </td>
            <td class="meta-right">
                Karawang, {{ $recomendation->created_at->translatedFormat('d F Y') }}
            </td>
        </tr>
    </table>

   {{-- ===== YANG TERHORMAT ===== --}}
    <div class="yth-section">
        <table class="yth-table">
            @foreach($recomendation->dears as $i => $dear)
            <tr>
                @if($i === 0)
                    <td class="yth-label" rowspan="{{ $recomendation->dears->count() + 2 }}">Yth.</td>
                @endif
                <td class="yth-no">{{ $i + 1 }}.</td>
                <td class="yth-name">{{ $dear->name }}</td>
            </tr>
            @endforeach
            <tr>
                <td colspan="2" class="yth-di">di -</td>
            </tr>
            <tr>
                <td colspan="2" class="yth-kota">K A R A W A N G</td>
            </tr>
        </table>
    </div>

    {{-- ===== BODY SURAT ===== --}}
    <div class="surat-body">

        <p> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Dengan hormat, berikut ini kami sampaikan Rekomendasi Komunikasi Atas Hasil Pemantauan Isu Publik dan Aduan Masyarakat, periode {{ $recomendation->created_at->translatedFormat('l, d F Y') }} per pukul 12.00 WIB. </p>
        <div class="section-title">
            <table class="section-title-table"><tr>
                <td class="st-point">A.</td><td>PENDAHULUAN</td>
            </tr></table>
        </div>
        <div class="section-body">
            <p>
                Berdasarkan Peraturan Menteri Komunikasi dan Informatika Republik Indonesia
                Nomor 4 Tahun 2024 tentang Penyelenggaraan Urusan Pemerintahan Konkuren
                Bidang Komunikasi dan Informatika, Pasal 8 menjelaskan bahwa Sub Kegiatan
                Monitoring Informasi Kebijakan, Opini, dan Aspirasi Publik, salah satu aktivitasnya
                adalah melakukan pemantauan isu publik serta pemantauan aduan masyarakat.
            </p>
            <p>Pemantauan isu publik dilakukan dengan cara:</p>
            <ol class="surat-list">
                <li> Mengumpulkan informasi dari media massa dan media sosial</li>
                <li> Menganalisis informasi kebijakan</li>
                <li> Menyusun rekomendasi komunikasi atas hasil analisis, termasuk isu terindikasikrisis.</li>
            </ol>
            <p>Pemantauan aduan masyarakat dilakukan dengan cara:</p>
            <ol class="surat-list">
                <li> Mengumpulkan data aduan masyarakat</li>
                <li> Mengumpulkan data aduan masyarakat</li>
                <li> Menyusun rekomendasi komunikasi</li>
            </ol>
        </div>
        <div class="section-title">
            <table class="section-title-table"><tr>
                <td class="st-point">B.</td><td>HASIL PEMANTAUAN ISU PUBLIK DAN ADUAN MASYARAKAT</td>
            </tr></table>
        </div>
        <div class="section-body">
            <p>
                Isu yang berkembang di Kabupaten Karawang saat ini didominasi oleh
                {{ $recomendation->domination }}
                dengan rekapitulasi sebagai berikut:
            </p>
            <table class="tbl-isu">
                <tbody>
                    <tr>
                        <th style="width:20pt;">No.</th>
                        <th style="width:14%;">Kategori Isu</th>
                        <th>Topik Utama</th>
                        <th style="width:40pt;">Jumlah Aduan</th>
                        <th style="width:50pt;">Sumber</th>
                        <th style="width:22%;">Instansi Terkait</th>
                    </tr>
                    @foreach($recomendation->issues as $i => $issue)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $issue->category }}</td>
                        <td class="col-topik">{{ $issue->main_topic }}</td>
                        <td>{{ number_format($issue->number_of_complaints) }}</td>
                        <td>{{ ucfirst($issue->source) }}</td>
                        <td class="col-instansi">
                            @foreach($issue->recomendation_instations as $ecomendation_instation)
                                <div class="agency-list-item">{{ $loop->iteration }}. {{ $ecomendation_instation->name }}</div>
                            @endforeach
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <p><em>Data terlampir.</em></p>
        </div>
        <div class="section-title">
            <table class="section-title-table"><tr>
                <td class="st-point">C.</td><td>REKOMENDASI KOMUNIKASI</td>
            </tr></table>
        </div>
        <div class="section-body">
            <ol class="surat-list">
                @foreach($recomendation->comunications as $comm)
                    <li>{{ $comm->content }}</li>
                @endforeach
            </ol>
        </div>
        <div class="section-title">
            <table class="section-title-table"><tr>
                <td class="st-point">D.</td><td>KESIMPULAN DAN PENUTUP</td>
            </tr></table>
        </div>
        <div class="section-body">
            <p>Kesimpulan atas hasil pemantauan isu yang memerlukan perhatian segera adalah:</p>
            <p style="white-space:pre-line;"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; {{ $recomendation->conclusion }}</p>
            <p> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Demikian laporan hasil pemantauan isu publik dan aduan masyarakat di wilayah Kabupaten Karawang ini disampaikan, sebagai bahan pertimbangan dalam penyusunan strategi komunikasi publik bagi SKPD terkait melalui kanal media sosial. Atas perhatiannya, kami ucapkan terima kasih.
            </p>
        </div>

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
                                         alt="Logo Karawang"
                                         class="tte-logo">
                                </td>
                                <td class="tte-text-cell">
                                    <div>Ditandatangani secara elektronik oleh:</div>
                                    
                                    {{-- Spasi Kosong 2 Baris di mPDF --}}
                                    <br><br>

                                    <div style="font-weight: bold;">POLTAK S.M.L TORUAN, S.S.T.P., M.M.</div>
                                    <div>Pembina Utama Muda</div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        {{-- ===== TEMBUSAN ===== --}}
        <div class="tembusan-wrap">
            <div>Tembusan:</div>
            <ol class="surat-list" style="margin-top:2pt;">
                <li>Bupati Karawang;</li>
                <li>Wakil Bupati Karawang;</li>
                <li>Sekretaris Daerah Kabupaten Karawang.</li>
            </ol>
        </div>

    </div>

    {{-- ===== FOOTER QR ===== --}}
    <div class="footer-qr">
        <table class="footer-qr-table">
            <tr>
                <td class="footer-qr-img-cell">
                    <img src="{{ public_path('assets/QR.png') }}"
                         alt="QR Code"
                         class="footer-qr-img">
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
                        <li style="margin-bottom:2pt;">
                            Dokumen ini dapat dibuktikan keasliannya dengan memindai QR Code.
                        </li>
                    </ul>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
