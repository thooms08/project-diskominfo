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
        background-color: #FFFF00;
        font-weight: bold;
        text-align: center;
        vertical-align: middle;
        color: #000;
    }
    .tbl-koran td.col-no    { text-align: center; vertical-align: middle; white-space: nowrap; width: 20pt; }
    .tbl-koran td.col-media { text-align: left; vertical-align: top; width: 18%; }
    .tbl-koran td.col-img   { text-align: center; vertical-align: middle; width: 80pt; }
    .tbl-koran td.col-news  { text-align: justify; vertical-align: top; }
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
                    @if(!empty($row['image_paths']))
                        @foreach($row['image_paths'] as $imgPath)
                        <img src="{{ $imgPath }}"
                             alt="Gambar"
                             style="max-width:72pt;width:100%;height:auto;display:block;margin:0 auto 3pt;">
                        @endforeach
                    @else
                        -
                    @endif
                </td>
                <td class="col-news">{{ $row['news'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
