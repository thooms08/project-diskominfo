{{--
  Partial: Tabel Bagian B — Hasil Pemantauan Isu Publik dan Rekomendasi Komunikasi
  Variabel yang dibutuhkan: $recomendation (dengan relasi issues.r_tittles.r_source,
                                            issues.r_instations, issues.comunications)

  Urutan kolom (sesuai PDF pemerintah halaman 2):
    1. No.                 ~4.1%   9.9mm
    2. Kategori Isu        ~12.5%  30.4mm
    3. Judul Berita        ~19.7%  47.8mm   ← Judul SEBELUM Aduan
    4. Jumlah Aduan        ~7.6%   18.5mm
    5. Sumber              ~9.5%   23.2mm
    6. Instansi Terkait    ~12.4%  30.1mm
    7. Rekomendasi         ~33.8%  82.2mm

  Struktur rowspan untuk 1 Isu dengan N Judul Berita:
    - N baris <tr>
    - Baris pertama saja: No., Kategori, Jumlah Aduan, Instansi, Rekomendasi (rowspan=N)
    - Setiap baris: Judul Berita, Sumber

  Header ada di <tbody> (bukan <thead>) agar tidak berulang di halaman berikutnya.

  Tautan sumber URL (11px, opsional) tampil di bawah judul di dalam sel Judul Berita.
--}}

@php
    /*
     * Normalisasi duplikasi kata "oleh":
     * Template sudah menulis "didominasi oleh", jadi strip awalan "oleh " dari data.
     */
    $dominationText = preg_replace('/^\s*oleh\s+/iu', '', trim($recomendation->domination ?? ''));

    /*
     * insertSoftBreaks: sisipkan zero-width space (U+200B) di dalam token panjang tanpa spasi
     * agar mPDF dapat memutus baris di titik yang tepat tanpa mengubah data di DB.
     *
     * Ambang per kolom (konten bersih setelah padding 2×4pt), dihitung dari karakter
     * terlebar yang mungkin muncul ('m' = 3.72mm di DejaVuSansCondensed 11.25pt):
     *   Kategori/Instansi  30mm  font 11.25pt → floor(30/3.72) = 8  char
     *   Judul Berita       47mm  font 11.25pt → floor(47/3.72) = 12 char
     *   URL sumber         23mm  font  8.25pt → 8.25/11.25×3.72=2.73mm → floor(23/2.73) = 8  char
     *   Rekomendasi        82mm  font 11.25pt → floor(82/3.72) = 22 char
     *
     * Hanya token yang lebih panjang dari threshold yang disentuh;
     * kata biasa tidak terputus.
     */
    if (!function_exists('insertSoftBreaks')) {
        function insertSoftBreaks(string $text, int $maxLength = 22): string {
            if (empty($text)) return $text;
            $tokens = preg_split('/(\s+)/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
            $result = [];
            foreach ($tokens as $token) {
                if (mb_strlen($token) > $maxLength && !preg_match('/\s/u', $token)) {
                    $chunks = mb_str_split($token, $maxLength);
                    $result[] = implode("\u{200B}", $chunks);
                } else {
                    $result[] = $token;
                }
            }
            return implode('', $result);
        }
    }
@endphp

<div class="b-section-title">
    <table class="section-title-table">
        <tr>
            <td class="st-point">B.</td>
            <td>HASIL PEMANTAUAN ISU PUBLIK DAN REKOMENDASI KOMUNIKASI</td>
        </tr>
    </table>
</div>
<div class="b-section-body">
    <p>Isu yang berkembang di Kabupaten Karawang saat ini didominasi oleh
        {{ $dominationText }}
        sebagai berikut:</p>

    <table class="tbl-isu-b" style="width:242mm">
        <colgroup>
            <col style="width:4.1%">    {{-- No.                9.9mm --}}
            <col style="width:12.5%">   {{-- Kategori Isu       30.4mm --}}
            <col style="width:19.7%">   {{-- Judul Berita       47.8mm --}}
            <col style="width:7.6%">    {{-- Jumlah Aduan       18.5mm --}}
            <col style="width:9.5%">    {{-- Sumber             23.2mm --}}
            <col style="width:12.4%">   {{-- Instansi Terkait   30.1mm --}}
            <col style="width:34.2%">   {{-- Rekomendasi        82.2mm --}}
        </colgroup>
        <tbody>
            {{-- ═══ HEADER — satu kali, di tbody agar tidak berulang ═══ --}}
            <tr class="b-row-header">
                <th class="b-th b-th-no"       style="width:4.1%;max-width:4.1%"  >No.</th>
                <th class="b-th b-th-kategori"  style="width:12.5%;max-width:12.5%">Kategori Isu</th>
                <th class="b-th b-th-berita"    style="width:19.7%;max-width:19.7%">Judul Berita</th>
                <th class="b-th b-th-aduan"     style="width:7.6%;max-width:7.6%"  >Jumlah<br>Aduan</th>
                <th class="b-th b-th-sumber"    style="width:9.5%;max-width:9.5%"  >Sumber</th>
                <th class="b-th b-th-instansi"  style="width:12.4%;max-width:12.4%">Instansi<br>Terkait</th>
                <th class="b-th b-th-rekkom"    style="width:34.2%;max-width:34.2%">Rekomendasi Komunikasi</th>
            </tr>
            {{-- ═══ Baris pengunci lebar kolom via td (mPDF membaca lebar dari baris td pertama) ═══ --}}
            <tr style="height:0;font-size:0;line-height:0;border:none">
                <td style="width:4.1%;max-width:4.1%;border:none;padding:0"></td>
                <td style="width:12.5%;max-width:12.5%;border:none;padding:0"></td>
                <td style="width:19.7%;max-width:19.7%;border:none;padding:0"></td>
                <td style="width:7.6%;max-width:7.6%;border:none;padding:0"></td>
                <td style="width:9.5%;max-width:9.5%;border:none;padding:0"></td>
                <td style="width:12.4%;max-width:12.4%;border:none;padding:0"></td>
                <td style="width:34.2%;max-width:34.2%;border:none;padding:0"></td>
            </tr>

            {{-- ═══ DATA ═══ --}}
            @foreach ($recomendation->issues as $isuIdx => $issue)
                @php
                    /*
                     * Filter judul: tampilkan baris hanya jika ada long_tittle ATAU source ATAU r_source.
                     * Jika tidak ada satupun judul, tetap render 1 baris dengan "-".
                     */
                    $tittles = $issue->r_tittles
                        ->filter(fn($t) => ($t->long_tittle ?? '') !== '' || ($t->source ?? '') !== '' || $t->r_source)
                        ->values();

                    $instansiRows = $issue->r_instations->values();
                    $rekkomRows   = $issue->comunications->values();
                    $numRows      = max($tittles->count(), 1);
                @endphp

                @for ($rowIdx = 0; $rowIdx < $numRows; $rowIdx++)
                    @php
                        $isFirstRow = ($rowIdx === 0);
                        $tittle     = $tittles->get($rowIdx);
                        $judul      = $tittle ? ($tittle->long_tittle ?? '') : '';
                        $url        = $tittle ? ($tittle->source ?? '') : '';
                        $platform   = ($tittle && $tittle->r_source) ? $tittle->r_source->display_label : '-';
                    @endphp

                    <tr class="b-row-data">

                        @if ($isFirstRow)
                            {{-- No. --}}
                            <td class="b-td b-td-no" rowspan="{{ $numRows }}">{{ $isuIdx + 1 }}</td>

                            {{-- Kategori Isu --}}
                            <td class="b-td b-td-kategori" rowspan="{{ $numRows }}">{{ insertSoftBreaks($issue->category ?? '', 8) }}</td>
                        @endif

                        {{-- Judul Berita (+ URL sumber opsional, 11px) --}}
                        <td class="b-td b-td-berita">
                            @if ($judul !== '')
                                <span class="b-judul-text">{{ insertSoftBreaks($judul, 12) }}</span>
                            @endif
                            @if (trim($url) !== '')
                                @if ($judul !== '')
                                    <div class="b-sumber-spacer"></div>
                                @endif
                                <span class="b-sumber-label">Sumber:</span>
                                <a href="{{ $url }}" class="b-sumber-link">{{ insertSoftBreaks($url, 8) }}</a>
                            @endif
                            @if ($judul === '' && trim($url) === '')
                                -
                            @endif
                        </td>

                        @if ($isFirstRow)
                            {{-- Jumlah Aduan --}}
                            <td class="b-td b-td-aduan" rowspan="{{ $numRows }}">{{ number_format($issue->number_of_complaints ?? 0) }}</td>
                        @endif

                        {{-- Sumber (platform) --}}
                        <td class="b-td b-td-sumber">{{ $platform }}</td>

                        @if ($isFirstRow)
                            {{-- Instansi Terkait --}}
                            <td class="b-td b-td-instansi" rowspan="{{ $numRows }}">
                                @if ($instansiRows->isNotEmpty())
                                    <ol class="b-inst-list">
                                        @foreach ($instansiRows as $ins)
                                            <li>{{ insertSoftBreaks($ins->name ?? '', 8) }}</li>
                                        @endforeach
                                    </ol>
                                @else
                                    -
                                @endif
                            </td>

                            {{-- Rekomendasi Komunikasi --}}
                            <td class="b-td b-td-rekkom" rowspan="{{ $numRows }}">
                                @if ($rekkomRows->isNotEmpty())
                                    <ol class="b-rekkom-list">
                                        @foreach ($rekkomRows as $kom)
                                            <li>{!! nl2br(e(insertSoftBreaks($kom->content ?? '', 22))) !!}</li>
                                        @endforeach
                                    </ol>
                                @else
                                    -
                                @endif
                            </td>
                        @endif

                    </tr>
                @endfor
            @endforeach
        </tbody>
    </table>

    <p class="b-data-terlampir"><em>Data terlampir.</em></p>
</div>
