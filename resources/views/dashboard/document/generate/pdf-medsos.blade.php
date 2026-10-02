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

    /* ===== JUDUL ===== */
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
        margin: 0 0 10pt 0;
    }

    /* ===== TABEL DATA ===== */
    .tbl-medsos {
        width: 100%;
        border-collapse: collapse;
        font-size: 10px;
        margin-bottom: 6pt;
        table-layout: auto;
    }
    .tbl-medsos th,
    .tbl-medsos td {
        border: 0.75pt solid #000;
        padding: 4pt 5pt;
        vertical-align: top;
    }
    .tbl-medsos th {
        background-color: #8DA8DA;
        font-weight: bold;
        text-align: center;
        vertical-align: middle;
        color: #000;
    }
    .tbl-medsos td.col-no {
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
        width: 20pt;
    }
    .tbl-medsos td.col-account {
        text-align: left;
        vertical-align: top;
        width: 15%;
    }
    .tbl-medsos td.col-img {
        text-align: center;
        vertical-align: middle;
        width: 80pt;
    }
    .tbl-medsos td.col-news {
        text-align: justify;
        vertical-align: top;
    }
    .tbl-medsos td.col-inst {
        text-align: left;
        vertical-align: top;
        width: 20%;
    }
</style>
</head>
<body>

    {{-- ===== JUDUL (tanpa kop surat) ===== --}}
    <div class="tbl-title">TABEL ASPIRASI MASYARAKAT DAN TRENDING TOPIK PADA MEDIA SOSIAL</div>
        <div class="tbl-subtitle">
            {{ mb_strtoupper($socmed->created_at->translatedFormat('l, d F Y')) }}
        </div>

    {{-- ===== TABEL DATA ===== --}}
    <table class="tbl-medsos">
        <tbody>
            {{-- Header (tidak pakai thead agar tidak repeat di halaman berikutnya) --}}
            <tr>
                <th style="width:20pt;">No.</th>
                <th style="width:15%;">Akun Medsos</th>
                <th style="width:80pt;">Gambar</th>
                <th>Isi Berita</th>
                <th style="width:20%;">Instansi</th>
            </tr>
            @foreach($rows as $i => $row)
            <tr>
                <td class="col-no">{{ $i + 1 }}</td>
                <td class="col-account">{{ $row['socmed_account'] }}</td>
                <td class="col-img">
                    @if(!empty($row['image_paths']))
                        @foreach($row['image_paths'] as $imgPath)
                        <img src="{{ $imgPath }}"
                             alt="Gambar"
                             style="max-width:72pt; width:100%; height:auto; display:block; margin:0 auto 3pt;">
                        @endforeach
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

</body>
</html>
