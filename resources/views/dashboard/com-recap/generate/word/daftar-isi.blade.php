<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        {!! file_get_contents(resource_path('css/dashboard/comp-recap/generate/word/daftar-isi.css')) !!}
    </style>
</head>

<body>

    <p class="di-title">DAFTAR ISI</p>

    <table class="di-tbl">

        <tr class="di-l1">
            <td class="di-label">Kata Pengantar</td>
            <td class="di-dots"></td>
            <td class="di-num">i</td>
        </tr>

        <tr class="di-l1">
            <td class="di-label">Daftar Isi</td>
            <td class="di-dots"></td>
            <td class="di-num">ii</td>
        </tr>

        <tr class="di-l2">
            <td class="di-label">
                <span class="di-bab-num">BAB I</span><span class="di-bab-text">&nbsp;&nbsp; Pendahuluan</span>
            </td>
            <td class="di-dots"></td>
            <td class="di-num">1</td>
        </tr>

        <tr class="di-l2">
            <td class="di-label">
                <span class="di-bab-num">BAB II</span><span class="di-bab-text">Rekapitulasi Pengaduan Pelayanan Publik
                    melalui Aplikasi Tangkar dan SP4N Lapor {{ $narasi }}</span>
            </td>
            <td class="di-dots"></td>
            <td class="di-num">2</td>
        </tr>

        @if (count($tangkarDetails) > 0 || count($laporDetails) > 0)
            <tr class="di-l2">
                <td class="di-label">
                    <span class="di-bab-num">BAB III</span><span class="di-bab-text">Rincian Pengaduan Pelayanan Publik
                        per Instansi melalui Aplikasi Tangkar dan SP4N Lapor {{ $narasi }}</span>
                </td>
                <td class="di-dots"></td>
                <td class="di-num">5</td>
            </tr>

            @php
                $subNo = 1;
                $subPage = 5;
            @endphp
            @foreach ($tangkarDetails as $d)
                <tr class="di-sub">
                    <td class="di-label">
                        <span class="di-sub-num">{{ $subNo }}.</span><span
                            class="di-sub-text">&nbsp;{{ strtoupper($d['instansi'] ?? '') }}</span>
                    </td>
                    <td class="di-dots"></td>
                    <td class="di-num">{{ $subPage }}</td>
                </tr>
                @php
                    $subNo++;
                    $subPage++;
                @endphp
            @endforeach

            @foreach ($laporDetails as $d)
                <tr class="di-sub">
                    <td class="di-label">
                        <span class="di-sub-num">{{ $subNo }}.</span><span
                            class="di-sub-text">&nbsp;{{ strtoupper($d['instansi'] ?? '') }}</span>
                    </td>
                    <td class="di-dots"></td>
                    <td class="di-num">{{ $subPage }}</td>
                </tr>
                @php
                    $subNo++;
                    $subPage++;
                @endphp
            @endforeach
        @endif

        <tr class="di-lampiran">
            <td class="di-label" colspan="3">LAMPIRAN-LAMPIRAN</td>
        </tr>

    </table>

</body>

</html>
