<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Surat Rekomendasi {{ $recomendation->reference_number }}</title>
    <style>
        {!! file_get_contents(resource_path('css/dashboard/document/generate/pdf-rekomendasi.css')) !!}

        /* CSS khusus untuk bagian C - reset semua margin/padding */
        @page page-c {
            margin-left: 15mm;
            margin-right: 15mm;
            margin-top: 20mm;
            margin-bottom: 15mm;
        }

        .page-c-content {
            margin: 0 !important;
            padding: 0 !important;
        }

        .page-c-content * {
            box-sizing: border-box !important;
        }
    </style>
</head>

<body>


    <!-- Kop Surat -->
    <table class="kop-table">
        <tr>
            <td class="kop-logo-cell">
                <img src="{{ public_path('assets/logo-karawangkab.png') }}" alt="Logo Karawang" class="kop-logo">
            </td>
            <td class="kop-text-cell">
                <div class="k-pemerintah">PEMERINTAH KABUPATEN KARAWANG</div>
                <div class="k-dinas">DINAS KOMUNIKASI DAN INFORMATIKA</div>
                <div class="k-alamat1">Jl. Jenderal Ahmad Yani Nomor 1 Karawang, Kode Pos 41312</div>
                <div class="k-alamat2">Laman: https://diskominfo.karawangkab.go.id &nbsp;&nbsp; Pos-El:
                    diskominfo@karawangkab.go.id</div>
            </td>
            <td class="kop-spacer-cell"></td>
        </tr>
    </table>
    <div class="line-thick"></div>
    <div class="line-thin"></div>

    <!-- Meta Surat -->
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
                        <td>Rekomendasi Komunikasi Publik Hasil Pemantauan Isu dan Aduan Masyarakat Kabupaten Karawang
                        </td>
                    </tr>
                </table>
            </td>
            <td class="meta-right">
                Karawang, {{ ($recomendation->letter_date ?? $recomendation->created_at)->translatedFormat('d F Y') }}
            </td>
        </tr>
    </table>

    <!-- Yang Terhormat -->
    <div class="yth-section">
        <table class="yth-table">
            @foreach ($recomendation->dears as $i => $dear)
                <tr>
                    @if ($i === 0)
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

    <!-- Body: pembuka + A. Pendahuluan -->
    <div class="surat-body">
        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Dengan hormat, berikut ini kami sampaikan Rekomendasi
            Komunikasi Atas Hasil Pemantauan Isu Publik dan Aduan Masyarakat, periode
            {{ ($recomendation->letter_date ?? $recomendation->created_at)->translatedFormat('l, d F Y') }} per pukul
            12.00 WIB.</p>

        <div class="section-title">
            <table class="section-title-table">
                <tr>
                    <td class="st-point">A.</td>
                    <td>PENDAHULUAN</td>
                </tr>
            </table>
        </div>
        <div class="section-body">
            <p>Berdasarkan Peraturan Menteri Komunikasi dan Informatika Republik Indonesia
                Nomor 4 Tahun 2024 tentang Penyelenggaraan Urusan Pemerintahan Konkuren
                Bidang Komunikasi dan Informatika, Pasal 8 menjelaskan bahwa Sub Kegiatan
                Monitoring Informasi Kebijakan, Opini, dan Aspirasi Publik, salah satu aktivitasnya
                adalah melakukan pemantauan isu publik serta pemantauan aduan masyarakat.
            </p>
            <p>Pemantauan isu publik dilakukan dengan cara:</p>
            <ol class="surat-list">
                <li>Mengumpulkan informasi dari media massa dan media sosial</li>
                <li>Menganalisis informasi kebijakan</li>
                <li>Menyusun rekomendasi komunikasi atas hasil analisis, termasuk isu terindikasi krisis.</li>
            </ol>
            <p>Pemantauan aduan masyarakat dilakukan dengan cara:</p>
            <ol class="surat-list">
                <li>Mengumpulkan data aduan masyarakat</li>
                <li>Menganalisis data aduan masyarakat</li>
                <li>Menyusun rekomendasi komunikasi</li>
            </ol>
        </div>
    </div>

    <pagebreak orientation="landscape" margin-top="25" margin-right="15" margin-bottom="15" margin-left="15" />

    <div class="surat-body">
        <div class="section-title">
            <table class="section-title-table">
                <tr>
                    <td class="st-point">B.</td>
                    <td>HASIL PEMANTAUAN ISU PUBLIK DAN REKOMENDASI KOMUNIKASI</td>
                </tr>
            </table>
        </div>
        <div class="section-body">
            <p>Isu yang berkembang di Kabupaten Karawang saat ini didominasi oleh
                {{ $recomendation->domination }}
                dengan rekapitulasi sebagai berikut:
            </p>

            <table class="tbl-isu">
                    <tr>
                        <th class="th-no">No.</th>
                        <th class="th-kategori">Kategori Isu</th>
                        <th class="th-tanggal">Tanggal</th>
                        <th class="th-berita">Judul Berita &amp; Sumber</th>
                        <th class="th-aduan">Jml. Aduan</th>
                        <th class="th-sumber">Sumber Platform</th>
                        <th class="th-instansi">Instansi Terkait</th>
                        <th class="th-rekkom">Rekomendasi Komunikasi</th>
                    </tr>
                <tbody>
                    @foreach ($recomendation->issues as $i => $issue)
                        @php
                            $tittles = $issue->r_tittles
                                ->filter(fn($t) => $t->tanggal || $t->long_tittle || $t->source || $t->r_source)
                                ->values();
                            $n = $tittles->count();
                            $instansiHtml = $issue->r_instations
                                ->map(fn($ins, $idx) => $idx + 1 . '. ' . e($ins->name))
                                ->implode('<br>');
                            $rekkomHtml = $issue->comunications
                                ->map(fn($c, $idx) => $idx + 1 . '. ' . e($c->content))
                                ->implode('<br>');
                        @endphp

                        @if ($n > 0)
                            @foreach ($tittles as $tIdx => $tittle)
                                @php
                                    $first = $tIdx === 0;
                                    $mc =
                                        $n === 1 ? '' : ($first ? 'm-first' : ($tIdx === $n - 1 ? 'm-last' : 'm-mid'));
                                @endphp
                                <tr>
                                    <td class="c-center {{ $mc }}">{!! $first ? $i + 1 : '&nbsp;' !!}</td>
                                    <td class="c-center {{ $mc }}">{!! $first ? e($issue->category) : '&nbsp;' !!}</td>
                                    <td class="c-center">
                                        {{ $tittle->tanggal ? $tittle->tanggal->format('d/m/Y') : '-' }}
                                    </td>
                                    <td class="col-berita">
                                        @if ($tittle->long_tittle)
                                            <div class="berita-judul">{{ $tittle->long_tittle }}</div>
                                        @endif
                                        @if ($tittle->source)
                                            @if ($tittle->long_tittle)
                                                <br>
                                            @endif
                                            <div class="berita-sumber-label">Sumber:</div>
                                            <a href="{{ $tittle->source }}"
                                                class="berita-source">{{ $tittle->source }}</a>
                                        @endif
                                        @if (!$tittle->long_tittle && !$tittle->source)
                                            -
                                        @endif
                                    </td>
                                    <td class="c-center {{ $mc }}">{!! $first ? number_format($issue->number_of_complaints) : '&nbsp;' !!}</td>
                                    <td class="c-center">
                                        {{ $tittle->r_source ? $tittle->r_source->display_label : '-' }}
                                    </td>
                                    <td class="col-instansi {{ $mc }}">{!! $first ? $instansiHtml : '&nbsp;' !!}</td>
                                    <td class="col-rekkom {{ $mc }}">{!! $first ? $rekkomHtml : '&nbsp;' !!}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td class="c-center">{{ $i + 1 }}</td>
                                <td class="c-center">{{ $issue->category }}</td>
                                <td class="c-center">-</td>
                                <td class="col-berita">-</td>
                                <td class="c-center">{{ number_format($issue->number_of_complaints) }}</td>
                                <td class="c-center">-</td>
                                <td class="col-instansi">{!! $instansiHtml !!}</td>
                                <td class="col-rekkom">{!! $rekkomHtml !!}</td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
            <p><em>Data terlampir.</em></p>
        </div>
    </div>

    <pagebreak orientation="portrait" resetpagenum="1" sheet-size="210mm 297mm" margin-left="15" margin-right="15"
        margin-top="20" margin-bottom="15" />

    <div class="page-c-content">
        <div class="surat-body" style="margin:0;padding:0;">
            <div class="section-title">
                <table class="section-title-table">
                    <tr>
                        <td class="st-point">C.</td>
                        <td>KESIMPULAN DAN PENUTUP</td>
                    </tr>
                </table>
            </div>
            <div class="section-body">
                <p>Kesimpulan atas hasil pemantauan isu yang memerlukan perhatian segera adalah:</p>
                <p style="white-space:pre-line;">{{ $recomendation->conclusion }}</p>
                <p>Demikian laporan hasil pemantauan isu publik dan aduan
                    masyarakat di wilayah Kabupaten Karawang ini disampaikan, sebagai bahan pertimbangan dalam
                    penyusunan
                    strategi komunikasi publik bagi SKPD terkait melalui kanal media sosial. Atas perhatiannya, kami
                    ucapkan
                    terima kasih.</p>
            </div>

            <!-- TTE -->
            <div class="ttd-wrap">
                <table class="ttd-outer">
                    <tr>
                        <td class="ttd-spacer-cell"></td>
                        <td class="ttd-label-cell">
                            KEPALA DINAS KOMUNIKASI DAN INFORMATIKA<br>KABUPATEN KARAWANG
                        </td>
                    </tr>
                    <tr>
                        <td class="ttd-spacer-cell"></td>
                        <td class="ttd-box-cell">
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

            <!-- Tembusan -->
            <div class="tembusan-wrap">
                <div>Tembusan:</div>
                <ol class="surat-list" style="margin-top:2pt;">
                    <li>Bupati Karawang;</li>
                    <li>Wakil Bupati Karawang;</li>
                    <li>Sekretaris Daerah Kabupaten Karawang.</li>
                </ol>
            </div>
        </div>
    </div>

</body>

</html>
