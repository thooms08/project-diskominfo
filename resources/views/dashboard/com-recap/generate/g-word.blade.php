{{--
    g-word.blade.php
    Template pratinjau HTML yang merepresentasikan format dokumen Word
    persis seperti LAPORAN_AGUSTUS_2025.doc.

    Variabel yang diinjeksi dari controller:
        $periodeLabel   — string, misal "BULAN AGUSTUS 2025"
        $narasi         — string, misal "Bulan Agustus 2025"
        $tahun          — string "2025"
        $namaTtd        — string
        $nipTtd         — string
        $pangkat        — string
        $totalTangkar   — int
        $totalLapor     — int
        $menungguTangkar — int
        $prosesLapor    — int
        $waitTangkar    — array [{no, opd, menunggu}]
        $prosesLapList  — array [{no, unit, proses}]
        $tangkar        — array semua instansi Tangkar
        $lapor          — array semua instansi LAPOR
        $top10Tangkar   — array 10 besar Tangkar
        $top10Lapor     — array 10 besar LAPOR
        $tangkarDetails — array detail per instansi Tangkar [{instansi, total, rows:[{kategori,jumlah}]}]
        $laporDetails   — array detail per instansi LAPOR   [{instansi, total, rows:[{kategori,jumlah}]}]
        $terbilang      — Closure(int): string
--}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    /* =============================================
       GAYA GLOBAL — meniru format Word asli
       Font: Times New Roman 12pt
       Margin: Atas 2.54cm, Bawah 2.54cm, Kiri 3cm, Kanan 2.54cm
       Line spacing: 1.5
       Kertas: A4
    ============================================= */
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        font-family: 'Times New Roman', Times, serif;
        font-size: 12pt;
        color: #000;
        line-height: 1.5;
        background: #fff;
    }

    /* Simulasi halaman A4 */
    .page {
        width: 210mm;
        min-height: 297mm;
        margin: 0 auto 20px;
        padding: 25.4mm 25.4mm 25.4mm 30mm; /* atas kanan bawah kiri */
        background: #fff;
        page-break-after: always;
    }

    /* ── Heading terpusat ── */
    .h-center {
        text-align: center;
        font-weight: bold;
        font-size: 12pt;
        line-height: 1.5;
    }

    /* ── Paragraf justify dengan indent pertama ── */
    p.justify {
        text-align: justify;
        text-indent: 1.25cm;
        margin-bottom: 0;
        line-height: 1.5;
    }

    /* ── Paragraf tanpa indent (untuk bullet-list gaya asli) ── */
    p.noindent {
        text-align: justify;
        text-indent: 0;
        margin-left: 1.25cm;
        margin-bottom: 0;
        line-height: 1.5;
    }

    p.noindent-left {
        text-align: left;
        text-indent: 0;
        margin-bottom: 0;
        line-height: 1.5;
    }

    /* ── Spasi antara paragraf (baris kosong) ── */
    .spacer { height: 6pt; }
    .spacer-sm { height: 3pt; }

    /* ── Judul kecil instansi (BAB III) ── */
    .inst-title {
        font-weight: bold;
        font-size: 12pt;
        line-height: 1.5;
        margin-top: 8pt;
    }
    .inst-sub {
        font-weight: bold;
        font-size: 12pt;
        line-height: 1.5;
    }

    /* ── Tabel ── */
    table.wd-tbl {
        width: 100%;
        border-collapse: collapse;
        font-family: 'Times New Roman', Times, serif;
        font-size: 12pt;
        margin: 4pt 0 6pt 0;
    }
    table.wd-tbl th,
    table.wd-tbl td {
        border: 1px solid #000;
        padding: 3pt 6pt;
        vertical-align: middle;
    }
    table.wd-tbl th {
        background-color: #D3D3D3;
        font-weight: bold;
        text-align: center;
    }
    table.wd-tbl td.center { text-align: center; }
    table.wd-tbl td.right  { text-align: right; }
    table.wd-tbl tr.total-row td {
        font-weight: bold;
        background-color: #f2f2f2;
    }

    /* Caption tabel */
    .tbl-caption {
        text-align: center;
        font-style: italic;
        font-size: 12pt;
        margin-bottom: 3pt;
    }

    /* Print: sembunyikan elemen browser UI */
    @media print {
        .page { margin: 0; page-break-after: always; }
        body { background: #fff; }
    }
</style>
</head>
<body>

{{-- ═══════════════════════════════════════════
     HALAMAN 1 — KATA PENGANTAR
═══════════════════════════════════════════ --}}
<div class="page">
    <div class="spacer" style="height:40pt;"></div>
    <p class="h-center">KATA PENGANTAR</p>
    <div class="spacer"></div>

    <p class="justify">
        Puji syukur kepada Allah SWT atas rahmat-Nya, buku Laporan Pengaduan Pelayanan Publik di
        Lingkungan Pemerintah Kabupaten Karawang {{ $narasi }} dapat diselesaikan. Buku laporan ini
        dibuat sebagai bahan monitoring, evaluasi, maupun perencanaan pembangunan serta pelayanan publik
        di Lingkungan Pemerintah Kabupaten Karawang.
    </p>
    <div class="spacer-sm"></div>
    <p class="justify">
        Sesuai dengan amanat UU 25 tahun 2009 tentang Pelayanan Publik, bahwa pengelolaan pengaduan
        masyarakat memiliki arti yang sangat penting bagi peningkatan kualitas pelayanan publik.
        Pengawasan yang dilakukan oleh masyarakat terhadap penyelenggaraan pembangunan merupakan kontrol
        sosial yang sangat penting untuk mewujudkan pemerintah yang bersih dan bebas dari korupsi, kolusi,
        dan nepotisme. Oleh karena itu pengaduan masyarakat perlu ditangani secara cepat, tepat, efektif,
        efisien dan dapat dipertanggungjawabkan.
    </p>
    <div class="spacer-sm"></div>
    <p class="justify">
        Buku Laporan Pengaduan Pelayanan Publik ini dapat memberikan informasi bagi penyelenggara
        Pemerintahan untuk menciptakan transparansi dan akuntabilitas pelaksanaan pemerintahan sehingga
        dapat membangun kepercayaan masyarakat atas pelayanan publik yang diberikan. Hal ini sejalan dengan
        Peraturan Daerah Kabupaten Karawang Nomor 15 Tahun 2016 tentang Penyelenggaraan Pelayanan Publik
        serta Peraturan Bupati Karawang Nomor 88 Tahun {{ $tahun }} tentang Pengelolaan Pengaduan
        Pelayanan Publik di Lingkungan Pemerintah Daerah.
    </p>
    <div class="spacer-sm"></div>
    <p class="justify">
        Buku laporan pengaduan ini memuat laporan pengaduan dari Aplikasi Tanggap Karawang (TANGKAR) dan
        Sistem Pengelolaan Pengaduan Pelayanan Publik Nasional Layanan Aspirasi dan Pengaduan Online Rakyat
        (SP4N LAPOR!) dari Android, website, lapor.go.id, facebook, instagram, twitter, whatsapp,
        sms gateway, email, dalam {{ $narasi }}.
    </p>
    <div class="spacer-sm"></div>
    <p class="justify">
        Atas nama pimpinan, diucapkan terima kasih dan penghargaan setinggi-tingginya kepada Tim
        Pengelolaan Pengaduan Pelayanan Publik Pemerintah Kabupaten Karawang, khususnya kepada Pejabat
        Penghubung dan Admin Unit Penyelenggara Pelayanan (UPP) pada Perangkat Daerah Kabupaten Karawang
        serta Instansi Vertikal / BUMN / BUMD di Kabupaten Karawang; dan semua pihak yang terlibat
        langsung maupun secara tidak langsung dalam pengelolaan pengaduan.
    </p>

    <div class="spacer" style="height:18pt;"></div>

    {{-- TTD --}}
    <table style="width:100%;font-family:inherit;font-size:12pt;border:none;">
        <tr>
            <td style="width:50%;border:none;"></td>
            <td style="width:50%;border:none;text-align:center;">
                <p class="noindent-left" style="text-align:center;">Karawang, &nbsp; {{ $tahun }}</p>
                <p class="noindent-left" style="text-align:center;">KEPALA DINAS KOMUNIKASI DAN INFORMATIKA KABUPATEN KARAWANG</p>
                <div style="height:60pt;"></div>
                <p class="noindent-left" style="text-align:center;font-weight:bold;">{{ $namaTtd }}</p>
                <p class="noindent-left" style="text-align:center;">{{ $pangkat }}</p>
                <p class="noindent-left" style="text-align:center;">NIP. {{ $nipTtd }}</p>
            </td>
        </tr>
    </table>
</div>

{{-- ═══════════════════════════════════════════
     HALAMAN 2 — BAB I: PENDAHULUAN
═══════════════════════════════════════════ --}}
<div class="page">
    <p class="h-center">BAB I</p>
    <p class="h-center">PENDAHULUAN</p>
    <div class="spacer"></div>

    <p class="justify">
        Setiap warga negara berhak untuk mendapatkan pelayanan publik yang berkualitas, hal ini sesuai
        dengan amanat Undang - Undang Nomor 25 Tahun 2009 tentang Pelayanan Publik. Dimana tingkat
        kepuasan masyarakat terhadap pelayanan publik, menjadi salah satu tolak ukur capaian keberhasilan
        kinerja pemerintah. Salah satu upaya dalam meningkatkan kualitas pelayanan publik adalah
        memperkuat partisipasi masyarakat melalui pengelolaan pengaduan pelayanan publik yang cepat,
        tepat, efektif, efisien dan dapat dipertanggungjawabkan.
    </p>
    <div class="spacer-sm"></div>
    <p class="justify">
        Hal tersebut telah diatur dalam Peraturan Presiden Nomor 76 Tahun 2013 tentang Pengelolaan
        Pengaduan Pelayanan Publik, dan di tingkat daerah melalui Peraturan Bupati Karawang Nomor 88
        Tahun {{ $tahun }} tentang Pengelolaan Pengaduan Pelayanan Publik di Lingkungan Pemerintah
        Daerah. Peraturan ini telah memberikan kepastian dan jaminan hukum bagi setiap masyarakat untuk
        dapat berpartisipasi aktif dalam penyelenggaraan pelayanan publik.
    </p>
    <div class="spacer-sm"></div>
    <p class="justify">
        Sebagai bentuk keseriusan Pemerintah Kabupaten Karawang dalam mengelola pengaduan pelayanan
        publik, yaitu dengan menyediakan Layanan Pengaduan Tanggap Karawang (Tangkar) dan SP4N Lapor.
        Tangkar dan SP4N Lapor dibentuk untuk merealisasikan kebijakan "No Wrong Door Policy", yang
        menjamin hak masyarakat agar pengaduan dari manapun dan jenis apapun, akan disalurkan kepada
        penyelenggara pelayanan publik yang berwenang menanganinya.
    </p>
    <div class="spacer-sm"></div>
    <p class="justify">
        Bentuk keseriusan tersebut di tuangkan dalam Aplikasi Tangkar dan SP4N Lapor yang merupakan
        jembatan komunikasi antara masyarakat dengan Pemerintah Daerah, sehingga terjalin komunikasi dua
        arah, interaktif dan dialogis, yang cepat merespon bila ada keluhan dan permasalahan di tengah
        masyarakat. Dengan adanya Tangkar dan SP4N Lapor, diharapkan pengaduan masyarakat mengenai
        pelayanan publik di Kabupaten Karawang dapat ditangani dengan cepat, transparan, dan akuntabel.
        Selain itu Out Put Aplikasi Tangkar dan SP4N Lapor tersebut dapat dipergunakan oleh pembuat
        kebijakan pada Dinas/Instansi terkait sebagai referensi dalam menyusun bahan kebijakan
        perencanaan, pelaksanaan, monitoring dan evaluasi dalam rangka peningkatan pelayanan prima kepada
        masyarakat.
    </p>
    <div class="spacer-sm"></div>
    <p class="justify">
        Laporan rekapitulasi pengaduan Tangkar dan SP4N Lapor {{ $narasi }} sebagai berikut:
    </p>

    {{-- Bullet list statistik --}}
    <p class="noindent">
        Total pengaduan sejumlah <strong>{{ number_format($totalTangkar, 0, ',', '.') }}
        ({{ $terbilang($totalTangkar) }})</strong> pengaduan di Aplikasi Tangkar;
    </p>
    <p class="noindent">
        Total pengaduan sejumlah <strong>{{ number_format($totalLapor, 0, ',', '.') }}
        ({{ $terbilang($totalLapor) }})</strong> pengaduan melalui SP4N Lapor!
    </p>

    {{-- Menunggu Tangkar --}}
    @if(count($waitTangkar) > 0)
    <p class="noindent">
        Total pengaduan yang menunggu tindak lanjut sejumlah
        <strong>{{ $menungguTangkar }} ({{ $terbilang($menungguTangkar) }})</strong>
        pengaduan di Aplikasi Tangkar, di mana terdapat pada:
    </p>
    <div class="spacer-sm"></div>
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
    <div class="spacer-sm"></div>
    @else
    <p class="noindent">Tidak ada pengaduan yang menunggu pada SP4N Lapor!</p>
    @endif

    <p class="noindent">Tidak ada pengaduan yang masih dalam proses di Aplikasi Tangkar</p>

    {{-- Proses LAPOR --}}
    @if(count($prosesLapList) > 0)
    <p class="noindent">
        Total pengaduan yang masih dalam proses tindak lanjut sejumlah
        <strong>{{ $prosesLapor }} ({{ $terbilang($prosesLapor) }})</strong>
        pengaduan di SP4N Lapor!
    </p>
    <div class="spacer-sm"></div>
    <p class="tbl-caption">Tabel 3. Tabel Pengaduan Masyarakat Yang Dalam Proses Tindak Lanjut di {{ $narasi }}</p>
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
    <p class="noindent">Tidak ada pengaduan yang masih dalam proses di SP4N Lapor!</p>
    @endif
</div>

{{-- ═══════════════════════════════════════════
     HALAMAN 3 — BAB II: REKAPITULASI
═══════════════════════════════════════════ --}}
<div class="page">
    <p class="h-center">BAB II</p>
    <p class="h-center">REKAPITULASI PENGADUAN PELAYANAN PUBLIK</p>
    <p class="h-center">MELALUI APLIKASI TANGKAR</p>
    <p class="h-center">{{ $periodeLabel }}</p>
    <div class="spacer"></div>

    <p class="justify">
        Berikut ini rekapitulasi 10 besar jumlah pengaduan pelayanan publik terbanyak melalui aplikasi
        Tangkar selama {{ $narasi }} per unit organisasi, yaitu sebagai berikut:
    </p>

    @foreach($top10Tangkar as $r)
    <p class="noindent">
        <strong>{{ $r['opd'] ?? '' }}</strong> sebanyak
        {{ number_format((int)($r['total'] ?? 0), 0, ',', '.') }} pengaduan,
        dengan capaian penyelesaian sebanyak
        {{ number_format((int)($r['selesai'] ?? 0), 0, ',', '.') }} pengaduan
        atau {{ $r['persen'] ?? 0 }}%;
    </p>
    @endforeach

    <div class="spacer"></div>

    {{-- ── Rekapitulasi SP4N LAPOR ── --}}
    <p class="h-center">REKAPITULASI PENGADUAN PELAYANAN PUBLIK</p>
    <p class="h-center">MELALUI SP4N LAPOR!</p>
    <p class="h-center">{{ $periodeLabel }}</p>
    <div class="spacer"></div>

    <p class="justify">
        Berikut ini rekapitulasi 10 besar jumlah pengaduan pelayanan publik terbanyak melalui SP4N Lapor!
        selama {{ $narasi }} per unit organisasi, yaitu sebagai berikut:
    </p>

    @foreach($top10Lapor as $r)
    <p class="noindent">
        <strong>{{ $r['unit'] ?? '' }}</strong> sebanyak
        {{ number_format((int)($r['total'] ?? 0), 0, ',', '.') }} pengaduan,
        dengan capaian penyelesaian sebanyak
        {{ number_format((int)($r['selesai'] ?? 0), 0, ',', '.') }} pengaduan
        atau {{ $r['persen'] ?? 0 }}%;
    </p>
    @endforeach

    <div class="spacer-sm"></div>
    <p class="justify">
        Rincian lengkap rekapitulasi pengaduan pelayanan publik terbanyak melalui Tangkar dan SP4N Lapor
        selama {{ $narasi }} dapat dilihat pada Lampiran;
    </p>
</div>

{{-- ═══════════════════════════════════════════
     HALAMAN 4+ — BAB III: RINCIAN PER INSTANSI
     (hanya muncul jika ada file detail diupload)
═══════════════════════════════════════════ --}}
@if(count($tangkarDetails) > 0 || count($laporDetails) > 0)
<div class="page">
    <p class="h-center">BAB III</p>
    <p class="h-center">RINCIAN PENGADUAN PELAYANAN PUBLIK</p>
    <p class="h-center">PER INSTANSI MELALUI APLIKASI TANGKAR DAN SP4N LAPOR!</p>
    <p class="h-center">{{ $periodeLabel }}</p>
    <div class="spacer"></div>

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
    <p class="justify">
        Dari total {{ number_format($totalInst, 0, ',', '.') }} pengaduan yang masuk ke
        {{ $instansi }} di {{ $narasi }}, didominasi tentang
        <strong>{{ strtoupper($dominasi) }}</strong> sebanyak
        {{ number_format($domJml, 0, ',', '.') }} pengaduan. Jenis/Katagori pengaduan yang
        ditujukan {{ $instansi }} sebagai berikut:
    </p>
    @endif

    @if(count($rows) > 0)
    <table class="wd-tbl">
        <thead>
            <tr>
                <th>KATEGORI</th>
                <th style="width:22%;">JUMLAH</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rows as $row)
            <tr>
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
    <div class="spacer-sm"></div>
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
    <p class="justify">
        Dari total {{ number_format($totalInst, 0, ',', '.') }} pengaduan yang masuk ke
        {{ $instansi }} di {{ $narasi }}, didominasi tentang
        <strong>{{ strtoupper($dominasi) }}</strong> sebanyak
        {{ number_format($domJml, 0, ',', '.') }} pengaduan. Jenis/Katagori pengaduan yang
        ditujukan {{ $instansi }} sebagai berikut:
    </p>
    @endif

    @if(count($rows) > 0)
    <table class="wd-tbl">
        <thead>
            <tr>
                <th>KATEGORI</th>
                <th style="width:22%;">JUMLAH</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rows as $row)
            <tr>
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
    <div class="spacer-sm"></div>
    @endif

    @php $instNum++; @endphp
    @endforeach
</div>
@endif

</body>
</html>
