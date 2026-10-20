{{--
    g-word.blade.php
    Template Word (pratinjau HTML + mPDF Word render) — Laporan Pengaduan Pelayanan Publik
    Kertas: F4/Folio = 215.9mm x 330.2mm
    Margin: Top 25.4mm, Right 25.4mm, Bottom 30mm, Left 25.4mm
    Header distance from edge: 12.5mm | Footer: 6mm
    Font default: Times New Roman 12pt
    Line-height: 1.5

    Variabel dari controller (buildViewData):
        $periodeLabel, $narasi, $tahun, $namaTtd, $nipTtd, $pangkat
        $totalTangkar, $totalLapor, $menungguTangkar, $prosesLapor
        $waitTangkar, $prosesLapList
        $tangkar, $lapor, $top10Tangkar, $top10Lapor
        $tangkarDetails, $laporDetails
        $terbilang  — Closure(int): string
--}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<style>
/* =====================================================
   Template Word / mPDF — Times New Roman 12pt
   Kertas: F4/Folio 215.9mm x 330.2mm
   Margin: Top 25.4mm, Right 25.4mm, Bottom 30mm, Left 25.4mm
===================================================== */

@page {
    size: 215.9mm 330.2mm;
    margin-top: 25.4mm;
    margin-bottom: 30mm;
    margin-left: 25.4mm;
    margin-right: 25.4mm;
}

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Times New Roman', Times, 'timesnewroman', serif;
    font-size: 12pt;
    color: #000;
    line-height: 1.5;
}

/* ── Heading terpusat ── */
.h-center {
    text-align: center;
    font-weight: bold;
    font-size: 14pt;
    line-height: 1.5;
    margin: 0;
}

/* ── Paragraf justify dengan indent awal 1.25cm ── */
p.justify {
    text-align: justify;
    text-indent: 1.25cm;
    margin: 0;
    line-height: 1.5;
    font-size: 12pt;
}

/* ── Poin statistik: justify TANPA indent (nomor di awal teks) ── */
p.noindent {
    text-align: justify;
    text-indent: 0;
    margin-left: 0;
    margin-right: 0;
    margin-top: 0;
    margin-bottom: 0;
    line-height: 1.5;
    font-size: 12pt;
}

/* ── Baris kosong ── */
.br { line-height: 1.5; font-size: 12pt; }
.br-sm { line-height: 0.8; font-size: 8pt; }

/* ── Pemisah halaman ── */
.page-break { page-break-after: always; }

/* ── Tabel default (BAB I menunggu/proses) — header TANPA warna background ── */
table.wd-tbl {
    width: 100%;
    border-collapse: collapse;
    font-size: 12pt;
    margin-top: 3pt;
    margin-bottom: 5pt;
}
table.wd-tbl th,
table.wd-tbl td {
    border: 1px solid #000;
    padding: 3pt 5pt;
    vertical-align: middle;
}
table.wd-tbl th {
    background-color: #D3D3D3;
    color: #000;
    font-weight: bold;
    text-align: center;
}
table.wd-tbl td.center { text-align: center; }
table.wd-tbl td.right  { text-align: right; }
table.wd-tbl tr.total-row td {
    font-weight: bold;
}

/* ── Tabel BAB III (kategori per instansi) — header biru #0070C0 ── */
table.bab3-tbl {
    width: 100%;
    border-collapse: collapse;
    font-size: 12pt;
    margin-top: 3pt;
    margin-bottom: 5pt;
}
table.bab3-tbl th,
table.bab3-tbl td {
    border: 1px solid #000;
    padding: 3pt 5pt;
    vertical-align: middle;
}
table.bab3-tbl th {
    background-color: #0070C0;
    color: #fff;
    font-weight: bold;
    text-align: center;
}
table.bab3-tbl td.center { text-align: center; }
table.bab3-tbl td.right  { text-align: right; }
table.bab3-tbl tr.total-row td { font-weight: bold; }
table.bab3-tbl tr.dom-row td   { font-weight: bold; }

/* ── Tabel Lampiran — header hijau #92D050, teks HITAM ── */
table.lamp-tbl {
    width: 100%;
    border-collapse: collapse;
    font-size: 12pt;
    margin-top: 3pt;
    margin-bottom: 5pt;
}
table.lamp-tbl th,
table.lamp-tbl td {
    border: 1px solid #000;
    padding: 3pt 5pt;
    vertical-align: middle;
}
table.lamp-tbl th {
    background-color: #92D050;
    color: #000;
    font-weight: bold;
    text-align: center;
}
table.lamp-tbl td.center { text-align: center; }
table.lamp-tbl td.right  { text-align: right; }
table.lamp-tbl tr.total-row td { font-weight: bold; }

/* ── Caption tabel: 10pt italic center ── */
.tbl-caption {
    text-align: center;
    font-style: italic;
    font-size: 10pt;
    margin-bottom: 2pt;
}

/* ── Judul instansi BAB III ── */
.inst-title {
    font-weight: bold;
    font-size: 12pt;
    margin-top: 8pt;
    margin-bottom: 0;
    line-height: 1.5;
}
.inst-sub {
    font-weight: bold;
    font-size: 12pt;
    margin: 0;
    line-height: 1.5;
}

/* ── Daftar isi ── */
table.daftar-isi {
    width: 100%;
    border-collapse: collapse;
    font-size: 12pt;
}
table.daftar-isi td { border: none; vertical-align: bottom; padding: 1pt 0; }
table.daftar-isi .di-dots { border-bottom: 1px dotted #000; padding: 1pt 4pt; }
table.daftar-isi .di-num  { width: 8%; text-align: right; }
</style>
</head>
<body>

{{-- ═══════════════════════════════════════════════════════════════
     mPDF HEADER — wajib di awal <body> sebelum konten
═══════════════════════════════════════════════════════════════ --}}
<htmlpageheader name="main-header">
<table width="100%" style="border-collapse:collapse;">
  <tr>
    <td style="background:#00B0F0;padding:4pt 6pt;">
      <span style="color:#fff;font-weight:normal;font-size:7pt;text-transform:uppercase;font-family:'Times New Roman',Times,serif;">PENGADUAN PELAYANAN PUBLIK PEMERINTAH KABUPATEN KARAWANG</span>
    </td>
    <td style="background:#00B0F0;padding:4pt 6pt;text-align:right;">
      <span style="color:#fff;font-weight:bold;font-size:7pt;text-transform:uppercase;font-family:'Times New Roman',Times,serif;">{{ $periodeLabel }}</span>
    </td>
  </tr>
  <tr>
    <td colspan="2" style="background:#4472C4;height:4px;padding:0;line-height:0;font-size:0;">&nbsp;</td>
  </tr>
</table>
</htmlpageheader>

{{-- ═══════════════════════════════════════════════════════════════
     mPDF FOOTER
═══════════════════════════════════════════════════════════════ --}}
<htmlpagefooter name="main-footer">
<table width="100%" style="border-collapse:collapse;">
  <tr>
    <td style="font-size:8pt;color:#1565C0;font-style:italic;text-transform:uppercase;border:none;font-family:'Times New Roman',Times,serif;">DINAS KOMUNIKASI DAN INFORMATIKA KABUPATEN KARAWANG</td>
    <td style="text-align:right;border:none;">
      <span style="background:#00B0F0;color:#fff;font-weight:bold;font-size:8pt;padding:2pt 6pt;font-family:'Times New Roman',Times,serif;">{PAGENO}</span>
    </td>
  </tr>
</table>
</htmlpagefooter>

<sethtmlpageheader name="main-header" value="on" show-this-page="1" />
<sethtmlpagefooter name="main-footer" value="on" />

{{-- ═══════════════════════════════════════════════════════════════
     HALAMAN 1 — KATA PENGANTAR
═══════════════════════════════════════════════════════════════ --}}
<p class="h-center">KATA PENGANTAR</p>
<p class="br">&nbsp;</p>

<p class="justify">Puji syukur kepada Allah SWT atas rahmat-Nya, buku Laporan Pengaduan Pelayanan Publik di Lingkungan Pemerintah Kabupaten Karawang {{ $narasi }} dapat diselesaikan. Buku laporan ini dibuat sebagai bahan monitoring, evaluasi, maupun perencanaan pembangunan serta pelayanan publik di Lingkungan Pemerintah Kabupaten Karawang.</p>
<p class="br-sm">&nbsp;</p>
<p class="justify">Sesuai dengan amanat UU 25 tahun 2009 tentang Pelayanan Publik, bahwa pengelolaan pengaduan masyarakat memiliki arti yang sangat penting bagi peningkatan kualitas pelayanan publik. Pengawasan yang dilakukan oleh masyarakat terhadap penyelenggaraan pembangunan merupakan kontrol sosial yang sangat penting untuk mewujudkan pemerintah yang bersih dan bebas dari korupsi, kolusi, dan nepotisme. Oleh karena itu pengaduan masyarakat perlu ditangani secara cepat, tepat, efektif, efisien dan dapat dipertanggungjawabkan.</p>
<p class="br-sm">&nbsp;</p>
<p class="justify">Buku Laporan Pengaduan Pelayanan Publik ini dapat memberikan informasi bagi penyelenggara Pemerintahan untuk menciptakan transparansi dan akuntabilitas pelaksanaan pemerintahan sehingga dapat membangun kepercayaan masyarakat atas pelayanan publik yang diberikan. Hal ini sejalan dengan Peraturan Daerah Kabupaten Karawang Nomor 15 Tahun 2016 tentang Penyelenggaraan Pelayanan Publik serta Peraturan Bupati Karawang Nomor 88 Tahun {{ $tahun }} tentang Pengelolaan Pengaduan Pelayanan Publik di Lingkungan Pemerintah Daerah.</p>
<p class="br-sm">&nbsp;</p>
<p class="justify">Buku laporan pengaduan ini memuat laporan pengaduan dari Aplikasi Tanggap Karawang (TANGKAR) dan Sistem Pengelolaan Pengaduan Pelayanan Publik Nasional Layanan Aspirasi dan Pengaduan Online Rakyat (SP4N LAPOR!) dari Android, website, lapor.go.id, facebook, instagram, twitter, whatsapp, sms gateway, email, dalam {{ $narasi }}.</p>
<p class="br-sm">&nbsp;</p>
<p class="justify">Atas nama pimpinan, diucapkan terima kasih dan penghargaan setinggi-tingginya kepada Tim Pengelolaan Pengaduan Pelayanan Publik Pemerintah Kabupaten Karawang, khususnya kepada Pejabat Penghubung dan Admin Unit Penyelenggara Pelayanan (UPP) pada Perangkat Daerah Kabupaten Karawang serta Instansi Vertikal / BUMN / BUMD di Kabupaten Karawang; dan semua pihak yang terlibat langsung maupun secara tidak langsung dalam pengelolaan pengaduan.</p>

<p class="br">&nbsp;</p>

{{-- TTD — tabel tanpa border, kanan tengah --}}
<table border="0" style="width:100%;border:none;border-collapse:collapse;font-size:12pt;">
    <tr>
        <td style="width:50%;border:none;">&nbsp;</td>
        <td style="width:50%;border:none;text-align:center;line-height:1.8;">
            <p style="text-align:center;margin:0;line-height:1.8;">Karawang, &nbsp;&nbsp;{{ $tahun }}</p>
            <p style="text-align:center;margin:0;line-height:1.8;">KEPALA DINAS KOMUNIKASI DAN INFORMATIKA KABUPATEN KARAWANG</p>
            <br/><br/><br/>
            <p style="text-align:center;margin:0;line-height:1.8;"><u><strong>{{ $namaTtd }}</strong></u></p>
            <p style="text-align:center;margin:0;line-height:1.8;">{{ $pangkat }}</p>
            <p style="text-align:center;margin:0;line-height:1.8;">NIP. {{ $nipTtd }}</p>
        </td>
    </tr>
</table>

<div class="page-break"></div>

{{-- ═══════════════════════════════════════════════════════════════
     HALAMAN 2 — DAFTAR ISI
═══════════════════════════════════════════════════════════════ --}}
<p class="h-center">DAFTAR ISI</p>
<p class="br">&nbsp;</p>

<table class="daftar-isi">
    <tr>
        <td style="width:60%;">Kata Pengantar</td>
        <td class="di-dots">&nbsp;</td>
        <td class="di-num">i</td>
    </tr>
    <tr>
        <td>Daftar Isi</td>
        <td class="di-dots">&nbsp;</td>
        <td class="di-num">ii</td>
    </tr>
    <tr>
        <td>BAB I &nbsp;&nbsp; PENDAHULUAN</td>
        <td class="di-dots">&nbsp;</td>
        <td class="di-num">1</td>
    </tr>
    <tr>
        <td>BAB II &nbsp;&nbsp; REKAPITULASI PENGADUAN PELAYANAN PUBLIK MELALUI APLIKASI TANGKAR DAN SP4N LAPOR!</td>
        <td class="di-dots">&nbsp;</td>
        <td class="di-num">2</td>
    </tr>
    @if(count($tangkarDetails) > 0 || count($laporDetails) > 0)
    <tr>
        <td>BAB III &nbsp;&nbsp; RINCIAN PENGADUAN PER INSTANSI</td>
        <td class="di-dots">&nbsp;</td>
        <td class="di-num">5</td>
    </tr>
    @endif
    <tr>
        <td>Lampiran Rekapitulasi Tangkar</td>
        <td class="di-dots">&nbsp;</td>
        <td class="di-num">{{ (count($tangkarDetails) > 0 || count($laporDetails) > 0) ? 'L-1' : 'L-1' }}</td>
    </tr>
    <tr>
        <td>Lampiran Rekapitulasi SP4N LAPOR!</td>
        <td class="di-dots">&nbsp;</td>
        <td class="di-num">L-2</td>
    </tr>
</table>

<div class="page-break"></div>

{{-- ═══════════════════════════════════════════════════════════════
     HALAMAN 3 — BAB I: PENDAHULUAN
═══════════════════════════════════════════════════════════════ --}}
<p class="h-center">BAB I</p>
<p class="h-center">PENDAHULUAN</p>
<p class="br">&nbsp;</p>

<p class="justify">Setiap warga negara berhak untuk mendapatkan pelayanan publik yang berkualitas, hal ini sesuai dengan amanat Undang - Undang Nomor 25 Tahun 2009 tentang Pelayanan Publik. Dimana tingkat kepuasan masyarakat terhadap pelayanan publik, menjadi salah satu tolak ukur capaian keberhasilan kinerja pemerintah. Salah satu upaya dalam meningkatkan kualitas pelayanan publik adalah memperkuat partisipasi masyarakat melalui pengelolaan pengaduan pelayanan publik yang cepat, tepat, efektif, efisien dan dapat dipertanggungjawabkan.</p>
<p class="br-sm">&nbsp;</p>
<p class="justify">Hal tersebut telah diatur dalam Peraturan Presiden Nomor 76 Tahun 2013 tentang Pengelolaan Pengaduan Pelayanan Publik, dan di tingkat daerah melalui Peraturan Bupati Karawang Nomor 88 Tahun {{ $tahun }} tentang Pengelolaan Pengaduan Pelayanan Publik di Lingkungan Pemerintah Daerah. Peraturan ini telah memberikan kepastian dan jaminan hukum bagi setiap masyarakat untuk dapat berpartisipasi aktif dalam penyelenggaraan pelayanan publik.</p>
<p class="br-sm">&nbsp;</p>
<p class="justify">Sebagai bentuk keseriusan Pemerintah Kabupaten Karawang dalam mengelola pengaduan pelayanan publik, yaitu dengan menyediakan Layanan Pengaduan Tanggap Karawang (Tangkar) dan SP4N Lapor. Tangkar dan SP4N Lapor dibentuk untuk merealisasikan kebijakan "No Wrong Door Policy", yang menjamin hak masyarakat agar pengaduan dari manapun dan jenis apapun, akan disalurkan kepada penyelenggara pelayanan publik yang berwenang menanganinya.</p>
<p class="br-sm">&nbsp;</p>
<p class="justify">Bentuk keseriusan tersebut di tuangkan dalam Aplikasi Tangkar dan SP4N Lapor yang merupakan jembatan komunikasi antara masyarakat dengan Pemerintah Daerah, sehingga terjalin komunikasi dua arah, interaktif dan dialogis, yang cepat merespon bila ada keluhan dan permasalahan di tengah masyarakat. Dengan adanya Tangkar dan SP4N Lapor, diharapkan pengaduan masyarakat mengenai pelayanan publik di Kabupaten Karawang dapat ditangani dengan cepat, transparan, dan akuntabel. Selain itu Out Put Aplikasi Tangkar dan SP4N Lapor tersebut dapat dipergunakan oleh pembuat kebijakan pada Dinas/Instansi terkait sebagai referensi dalam menyusun bahan kebijakan perencanaan, pelaksanaan, monitoring dan evaluasi dalam rangka peningkatan pelayanan prima kepada masyarakat.</p>
<p class="br-sm">&nbsp;</p>
<p class="justify">Laporan rekapitulasi pengaduan Tangkar dan SP4N Lapor {{ $narasi }} sebagai berikut:</p>

<p class="noindent">1. &nbsp;&nbsp;Total pengaduan sejumlah <strong>{{ number_format($totalTangkar, 0, ',', '.') }} ({{ $terbilang($totalTangkar) }})</strong> pengaduan di Aplikasi Tangkar;</p>
<p class="noindent">2. &nbsp;&nbsp;Total pengaduan sejumlah <strong>{{ number_format($totalLapor, 0, ',', '.') }} ({{ $terbilang($totalLapor) }})</strong> pengaduan melalui SP4N Lapor!</p>

@if(count($waitTangkar) > 0)
<p class="noindent">3. &nbsp;&nbsp;Total pengaduan yang menunggu tindak lanjut sejumlah <strong>{{ $menungguTangkar }} ({{ $terbilang($menungguTangkar) }})</strong> pengaduan di Aplikasi Tangkar, di mana terdapat pada:</p>
<p class="br-sm">&nbsp;</p>
<p class="tbl-caption">Tabel 1. Tabel Pengaduan Masyarakat Yang Menunggu Tindak Lanjut di {{ $narasi }}</p>
<table class="wd-tbl">
    <thead>
        <tr>
            <th style="width:8%;">No</th>
            <th>OPD</th>
            <th style="width:18%;">Menunggu</th>
        </tr>
    </thead>
    <tbody>
        @foreach($waitTangkar as $i => $r)
        <tr>
            <td class="center">{{ $i + 1 }}</td>
            <td>{{ $r['opd'] ?? '' }}</td>
            <td class="center">{{ $r['menunggu'] ?? 0 }}</td>
        </tr>
        @endforeach
        <tr class="total-row">
            <td colspan="2" class="center">TOTAL JUMLAH PENGADUAN</td>
            <td class="center">{{ $menungguTangkar }}</td>
        </tr>
    </tbody>
</table>
<p class="br-sm">&nbsp;</p>
@else
<p class="noindent">3. &nbsp;&nbsp;Tidak ada pengaduan yang menunggu pada Aplikasi Tangkar.</p>
@endif

<p class="noindent">4. &nbsp;&nbsp;Tidak ada pengaduan yang masih dalam proses di Aplikasi Tangkar.</p>

@if(count($prosesLapList) > 0)
<p class="noindent">5. &nbsp;&nbsp;Total pengaduan yang masih dalam proses tindak lanjut sejumlah <strong>{{ $prosesLapor }} ({{ $terbilang($prosesLapor) }})</strong> pengaduan di SP4N Lapor!</p>
<p class="br-sm">&nbsp;</p>
<p class="tbl-caption">Tabel 2. Tabel Pengaduan Masyarakat Yang Dalam Proses Tindak Lanjut di {{ $narasi }}</p>
<table class="wd-tbl">
    <thead>
        <tr>
            <th style="width:8%;">No</th>
            <th>ODP</th>
            <th style="width:18%;">Proses</th>
        </tr>
    </thead>
    <tbody>
        @foreach($prosesLapList as $i => $r)
        <tr>
            <td class="center">{{ $i + 1 }}</td>
            <td>{{ $r['unit'] ?? '' }}</td>
            <td class="center">{{ $r['proses'] ?? 0 }}</td>
        </tr>
        @endforeach
        <tr class="total-row">
            <td colspan="2" class="center">TOTAL JUMLAH PENGADUAN</td>
            <td class="center">{{ $prosesLapor }}</td>
        </tr>
    </tbody>
</table>
@else
<p class="noindent">5. &nbsp;&nbsp;Tidak ada pengaduan yang masih dalam proses di SP4N Lapor!</p>
@endif

<div class="page-break"></div>

{{-- ═══════════════════════════════════════════════════════════════
     HALAMAN 4 — BAB II: REKAPITULASI
═══════════════════════════════════════════════════════════════ --}}
<p class="h-center">BAB II</p>
<p class="h-center">REKAPITULASI PENGADUAN PELAYANAN PUBLIK</p>
<p class="h-center">MELALUI APLIKASI TANGKAR</p>
<p class="h-center">{{ $periodeLabel }}</p>
<p class="br">&nbsp;</p>

<p class="justify">Berikut ini rekapitulasi 10 besar jumlah pengaduan pelayanan publik terbanyak melalui aplikasi Tangkar selama {{ $narasi }} per unit organisasi, yaitu sebagai berikut:</p>

@foreach($top10Tangkar as $r)
<p class="noindent"><strong>{{ $r['opd'] ?? '' }}</strong> sebanyak {{ number_format((int)($r['total'] ?? 0), 0, ',', '.') }} pengaduan, dengan capaian penyelesaian sebanyak {{ number_format((int)($r['selesai'] ?? 0), 0, ',', '.') }} pengaduan atau {{ $r['persen'] ?? 0 }}%;</p>
@endforeach

<p class="br">&nbsp;</p>
<p class="h-center">REKAPITULASI PENGADUAN PELAYANAN PUBLIK</p>
<p class="h-center">MELALUI SP4N LAPOR!</p>
<p class="h-center">{{ $periodeLabel }}</p>
<p class="br">&nbsp;</p>

<p class="justify">Berikut ini rekapitulasi 10 besar jumlah pengaduan pelayanan publik terbanyak melalui SP4N Lapor! selama {{ $narasi }} per unit organisasi, yaitu sebagai berikut:</p>

@foreach($top10Lapor as $r)
<p class="noindent"><strong>{{ $r['unit'] ?? '' }}</strong> sebanyak {{ number_format((int)($r['total'] ?? 0), 0, ',', '.') }} pengaduan, dengan capaian penyelesaian sebanyak {{ number_format((int)($r['selesai'] ?? 0), 0, ',', '.') }} pengaduan atau {{ $r['persen'] ?? 0 }}%;</p>
@endforeach

<p class="br-sm">&nbsp;</p>
<p class="justify">Rincian lengkap rekapitulasi pengaduan pelayanan publik terbanyak melalui Tangkar dan SP4N Lapor selama {{ $narasi }} dapat dilihat pada Lampiran;</p>

<div class="page-break"></div>

{{-- ═══════════════════════════════════════════════════════════════
     HALAMAN 5+ — BAB III (jika ada detail per instansi)
═══════════════════════════════════════════════════════════════ --}}
@if(count($tangkarDetails) > 0 || count($laporDetails) > 0)
<p class="h-center">BAB III</p>
<p class="h-center">RINCIAN PENGADUAN PELAYANAN PUBLIK</p>
<p class="h-center">PER INSTANSI MELALUI APLIKASI TANGKAR DAN SP4N LAPOR!</p>
<p class="h-center">{{ $periodeLabel }}</p>
<p class="br">&nbsp;</p>

@php $instNum = 1; @endphp

{{-- Detail Tangkar --}}
@foreach($tangkarDetails as $d)
@php
    $instansi  = $d['instansi'] ?? 'Instansi';
    $totalInst = (int)($d['total'] ?? 0);
    $rows      = $d['rows'] ?? [];
    $dominasi  = !empty($rows) ? ($rows[0]['kategori'] ?? '') : '';
    $domJml    = !empty($rows) ? (int)($rows[0]['jumlah'] ?? 0) : 0;
@endphp
<p class="inst-title">{{ $instNum }}. {{ strtoupper($instansi) }}</p>
<p class="inst-sub">{{ $instNum }}.1 PENGADUAN MELALUI APLIKASI TANGKAR</p>
@if($totalInst > 0 && $dominasi)
<p class="justify">Dari total {{ number_format($totalInst, 0, ',', '.') }} pengaduan yang masuk ke {{ $instansi }} di {{ $narasi }}, didominasi tentang <strong>{{ strtoupper($dominasi) }}</strong> sebanyak {{ number_format($domJml, 0, ',', '.') }} pengaduan. Jenis/Katagori pengaduan yang ditujukan {{ $instansi }} sebagai berikut:</p>
@endif
@if(count($rows) > 0)
<table class="bab3-tbl" style="width:60%;">
    <thead>
        <tr>
            <th>KATEGORI</th>
            <th style="width:22%;">JUMLAH</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rows as $idx => $row)
        <tr @if($idx === 0) class="dom-row" @endif>
            <td>{{ $row['kategori'] ?? '' }}</td>
            <td class="center">{{ $row['jumlah'] ?? 0 }}</td>
        </tr>
        @endforeach
        <tr class="total-row">
            <td><strong>TOTAL PENGADUAN</strong></td>
            <td class="center"><strong>{{ $totalInst }}</strong></td>
        </tr>
    </tbody>
</table>
<p class="br-sm">&nbsp;</p>
@endif
@php $instNum++; @endphp
@endforeach

{{-- Detail LAPOR --}}
@foreach($laporDetails as $d)
@php
    $instansi  = $d['instansi'] ?? 'Instansi';
    $totalInst = (int)($d['total'] ?? 0);
    $rows      = $d['rows'] ?? [];
    $dominasi  = !empty($rows) ? ($rows[0]['kategori'] ?? '') : '';
    $domJml    = !empty($rows) ? (int)($rows[0]['jumlah'] ?? 0) : 0;
@endphp
<p class="inst-title">{{ $instNum }}. {{ strtoupper($instansi) }}</p>
<p class="inst-sub">{{ $instNum }}.1 PENGADUAN MELALUI SP4N LAPOR!</p>
@if($totalInst > 0 && $dominasi)
<p class="justify">Dari total {{ number_format($totalInst, 0, ',', '.') }} pengaduan yang masuk ke {{ $instansi }} di {{ $narasi }}, didominasi tentang <strong>{{ strtoupper($dominasi) }}</strong> sebanyak {{ number_format($domJml, 0, ',', '.') }} pengaduan. Jenis/Katagori pengaduan yang ditujukan {{ $instansi }} sebagai berikut:</p>
@endif
@if(count($rows) > 0)
<table class="bab3-tbl" style="width:60%;font-size:10pt;">
    <thead>
        <tr>
            <th>KATEGORI</th>
            <th style="width:22%;">JUMLAH</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rows as $idx => $row)
        <tr @if($idx === 0) class="dom-row" @endif>
            <td>{{ $row['kategori'] ?? '' }}</td>
            <td class="center">{{ $row['jumlah'] ?? 0 }}</td>
        </tr>
        @endforeach
        <tr class="total-row">
            <td><strong>TOTAL PENGADUAN</strong></td>
            <td class="center"><strong>{{ $totalInst }}</strong></td>
        </tr>
    </tbody>
</table>
<p class="br-sm">&nbsp;</p>
@endif
@php $instNum++; @endphp
@endforeach

<div class="page-break"></div>
@endif

{{-- ═══════════════════════════════════════════════════════════════
     LAMPIRAN — REKAPITULASI TANGKAR
═══════════════════════════════════════════════════════════════ --}}
<p class="h-center">LAPORAN</p>
<p class="h-center">REKAPITULASI PENGADUAN TANGKAR</p>
<p class="h-center">{{ $periodeLabel }}</p>
<p class="br">&nbsp;</p>

@php
    $totTangkarTotal    = array_sum(array_column($tangkar, 'total'));
    $totTangkarMenunggu = array_sum(array_column($tangkar, 'menunggu'));
    $totTangkarProses   = array_sum(array_column($tangkar, 'proses'));
    $totTangkarSelesai  = array_sum(array_column($tangkar, 'selesai'));
    $totTangkarPersen   = $totTangkarTotal > 0 ? round($totTangkarSelesai / $totTangkarTotal * 100, 2) : 0;
@endphp

<table class="lamp-tbl">
    <thead>
        <tr>
            <th style="width:5%;">No</th>
            <th style="width:45%;">OPD</th>
            <th style="width:10%;">Total</th>
            <th style="width:10%;">Menunggu</th>
            <th style="width:10%;">Proses</th>
            <th style="width:10%;">Selesai</th>
            <th style="width:10%;">%</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tangkar as $i => $r)
        <tr>
            <td class="center">{{ $i + 1 }}</td>
            <td>{{ $r['opd'] ?? '' }}</td>
            <td class="center">{{ $r['total'] ?? 0 }}</td>
            <td class="center">{{ $r['menunggu'] ?? 0 }}</td>
            <td class="center">{{ $r['proses'] ?? 0 }}</td>
            <td class="center">{{ $r['selesai'] ?? 0 }}</td>
            <td class="center">{{ $r['persen'] ?? 0 }}%</td>
        </tr>
        @endforeach
        <tr class="total-row">
            <td colspan="2" class="center"><strong>TOTAL KESELURUHAN</strong></td>
            <td class="center"><strong>{{ $totTangkarTotal }}</strong></td>
            <td class="center"><strong>{{ $totTangkarMenunggu }}</strong></td>
            <td class="center"><strong>{{ $totTangkarProses }}</strong></td>
            <td class="center"><strong>{{ $totTangkarSelesai }}</strong></td>
            <td class="center"><strong>{{ $totTangkarPersen }}%</strong></td>
        </tr>
    </tbody>
</table>

<div class="page-break"></div>

{{-- ═══════════════════════════════════════════════════════════════
     LAMPIRAN — REKAPITULASI SP4N LAPOR!
═══════════════════════════════════════════════════════════════ --}}
<p class="h-center">LAPORAN</p>
<p class="h-center">REKAPITULASI PENGADUAN SP4N LAPOR!</p>
<p class="h-center">{{ $periodeLabel }}</p>
<p class="br">&nbsp;</p>

@php
    $totLaporTotal    = array_sum(array_column($lapor, 'total'));
    $totLaporMenunggu = array_sum(array_column($lapor, 'menunggu'));
    $totLaporProses   = array_sum(array_column($lapor, 'proses'));
    $totLaporSelesai  = array_sum(array_column($lapor, 'selesai'));
    $totLaporPersen   = $totLaporTotal > 0 ? round($totLaporSelesai / $totLaporTotal * 100, 2) : 0;
@endphp

<table class="lamp-tbl">
    <thead>
        <tr>
            <th style="width:5%;">No</th>
            <th style="width:45%;">Unit</th>
            <th style="width:10%;">Total</th>
            <th style="width:10%;">Menunggu</th>
            <th style="width:10%;">Proses</th>
            <th style="width:10%;">Selesai</th>
            <th style="width:10%;">%</th>
        </tr>
    </thead>
    <tbody>
        @foreach($lapor as $i => $r)
        <tr>
            <td class="center">{{ $i + 1 }}</td>
            <td>{{ $r['unit'] ?? '' }}</td>
            <td class="center">{{ $r['total'] ?? 0 }}</td>
            <td class="center">{{ $r['menunggu'] ?? 0 }}</td>
            <td class="center">{{ $r['proses'] ?? 0 }}</td>
            <td class="center">{{ $r['selesai'] ?? 0 }}</td>
            <td class="center">{{ $r['persen'] ?? 0 }}%</td>
        </tr>
        @endforeach
        <tr class="total-row">
            <td colspan="2" class="center"><strong>TOTAL KESELURUHAN</strong></td>
            <td class="center"><strong>{{ $totLaporTotal }}</strong></td>
            <td class="center"><strong>{{ $totLaporMenunggu }}</strong></td>
            <td class="center"><strong>{{ $totLaporProses }}</strong></td>
            <td class="center"><strong>{{ $totLaporSelesai }}</strong></td>
            <td class="center"><strong>{{ $totLaporPersen }}%</strong></td>
        </tr>
    </tbody>
</table>

</body>
</html>
