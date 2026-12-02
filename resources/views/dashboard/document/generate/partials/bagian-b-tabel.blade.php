{{--
  Partial: Tabel Bagian B — Hasil Pemantauan Isu Publik dan Rekomendasi Komunikasi
  Variabel yang dibutuhkan: $recomendation (dengan relasi issues, dears, dll.)

  Pendekatan BARU (rowspan):
  - Satu Isu dengan N Judul Berita = N baris <tr>
  - Kolom No, Kategori, Jumlah Aduan, Instansi, Rekomendasi: rowspan=N (hanya di baris pertama)
  - Kolom Judul Berita dan Sumber: sel biasa di setiap baris
  - Garis vertikal Judul|Sumber otomatis lurus, sejajar header, menerus sampai dasar record
  - Header TIDAK di <thead> agar tidak berulang di halaman berikutnya
--}}

@php
    /*
     * Normalisasi duplikasi kata "oleh":
     * Template sudah menulis "didominasi oleh", jadi strip awalan "oleh " dari data.
     */
    $dominationText = preg_replace('/^\s*oleh\s+/iu', '', trim($recomendation->domination ?? ''));
    
    /*
     * Helper: Sisipkan zero-width space (U+200B) pada kata-kata yang lebih panjang
     * dari batas kolom agar mPDF dapat memutus baris di titik yang tepat.
     *
     * $maxLength dihitung dari lebar konten kolom (setelah dikurangi padding 2×4pt)
     * dibagi lebar huruf terlebar (worst-case W/M pada font DejaVu):
     *   15px (11.25pt) → avg worst ≈ 8.44pt/char
     *   11px (8.25pt)  → avg worst ≈ 6.19pt/char
     *
     * Kolom dan intervalnya (halaman landscape 255mm konten):
     *   Kategori    30.2mm  font 15px → 9  char
     *   Judul       47.2mm  font 15px → 14 char
     *   URL/sumber  23.0mm  font 11px → 9  char
     *   Instansi    30.2mm  font 15px → 9  char
     *   Rekomendasi 82.3mm  font 15px → 26 char
     *
     * Hanya token yang lebih panjang dari threshold yang dipotong;
     * kata biasa tidak tersentuh.
     * Data di database tidak diubah — transformasi hanya saat render PDF.
     * Dilindungi function_exists agar aman jika partial di-include lebih dari sekali.
     */
    if (!function_exists('insertSoftBreaks')) {
        function insertSoftBreaks(string $text, int $maxLength = 26): string {
            if (empty($text)) return $text;

            // Pecah per token (pertahankan whitespace sebagai token terpisah)
            $tokens = preg_split('/(\s+)/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
            $result = [];

            foreach ($tokens as $token) {
                if (mb_strlen($token) > $maxLength && !preg_match('/\s/u', $token)) {
                    // Token tanpa spasi dan lebih panjang dari threshold → sisipkan ZWS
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
    <table class="tbl-isu-b">
        <colgroup>
            <col style="width: 9.7mm;"><!-- No. 4% -->
            <col style="width: 30.2mm;"><!-- Kategori 12.5% -->
            <col style="width: 19.4mm;"><!-- Aduan 8% -->
            <col style="width: 47.2mm;"><!-- Judul Berita 19.5% -->
            <col style="width: 23.0mm;"><!-- Sumber 9.5% -->
            <col style="width: 30.2mm;"><!-- Instansi 12.5% -->
            <col style="width: 82.3mm;"><!-- Rekomendasi 34% -->
        </colgroup>
        <tbody>
            {{-- Header sebagai baris pertama tbody, agar tidak berulang --}}
            <tr class="b-row-header">
                <th class="b-th" width="9.7mm">No.</th>
                <th class="b-th" width="30.2mm">Kategori Isu</th>
                <th class="b-th" width="19.4mm">Jumlah<br>Aduan</th>
                <th class="b-th" width="47.2mm">Judul Berita</th>
                <th class="b-th" width="23.0mm">Sumber</th>
                <th class="b-th" width="30.2mm">Instansi Terkait</th>
                <th class="b-th" width="82.3mm">Rekomendasi Komunikasi</th>
            </tr>
            @foreach ($recomendation->issues as $isuIdx => $issue)
                @php
                    /* Filter judul yang benar-benar tidak memiliki data sama sekali */
                    $tittles = $issue->r_tittles
                        ->filter(fn($t) => $t->long_tittle || $t->source || $t->r_source)
                        ->values();

                    $instansiRows = $issue->r_instations->values();
                    $rekkomRows = $issue->comunications->values();
                    
                    /* Jika tidak ada judul, tetap render 1 baris dengan "-" */
                    $numRows = max($tittles->count(), 1);
                @endphp
                
                @for ($rowIdx = 0; $rowIdx < $numRows; $rowIdx++)
                    @php
                        $isFirstRow = ($rowIdx === 0);
                        $tittle = $tittles->get($rowIdx);
                        $label = $tittle && $tittle->r_source ? $tittle->r_source->display_label : '-';
                    @endphp
                    
                    <tr class="b-row-data">
                        @if ($isFirstRow)
                            {{-- No. --}}
                            <td class="b-td b-td-no" rowspan="{{ $numRows }}">{{ $isuIdx + 1 }}</td>

                            {{-- Kategori Isu (interval 9: worst-case W/M pada 30.2mm, font 15px) --}}
                            <td class="b-td b-td-kategori" rowspan="{{ $numRows }}">{{ insertSoftBreaks($issue->category, 9) }}</td>

                            {{-- Jumlah Aduan --}}
                            <td class="b-td b-td-aduan" rowspan="{{ $numRows }}">{{ number_format($issue->number_of_complaints) }}</td>
                        @endif
                        
                        {{-- Judul Berita dengan tautan sumber opsional di bawahnya --}}
                        <td class="b-td b-td-berita">
                            @if ($tittle)
                                @php
                                    $judul = $tittle->long_tittle ?? '';
                                    $url   = $tittle->source ?? '';
                                    
                                    // Judul: 47.2mm, font 15px → interval 14 char (worst-case W/M)
                                    $judulProcessed = insertSoftBreaks($judul, 14);
                                    // URL: 23.0mm, font 11px → interval 9 char
                                    $urlProcessed = insertSoftBreaks($url, 9);
                                @endphp
                                
                                @if ($judul !== '')
                                    <div class="b-judul-text">{{ $judulProcessed }}</div>
                                @endif
                                
                                @if ($url !== '' && trim($url) !== '')
                                    @if ($judul !== '')
                                        <div style="height: 3pt;"></div>
                                    @endif
                                    <div class="b-sumber-label">Sumber:</div>
                                    <a href="{{ $url }}" class="b-sumber-link">{{ $urlProcessed }}</a>
                                @endif
                                
                                @if ($judul === '' && ($url === '' || trim($url) === ''))
                                    -
                                @endif
                            @else
                                -
                            @endif
                        </td>
                        
                        {{-- Sumber (platform) --}}
                        <td class="b-td b-td-sumber">{{ $label }}</td>
                        
                        @if ($isFirstRow)
                            {{-- Instansi Terkait (interval 9: worst-case W/M pada 30.2mm, font 15px) --}}
                            <td class="b-td b-td-instansi" rowspan="{{ $numRows }}">
                                @if ($instansiRows->count() > 0)
                                    <ol class="b-inst-list">
                                        @foreach ($instansiRows as $ins)
                                            <li>{{ insertSoftBreaks($ins->name, 9) }}</li>
                                        @endforeach
                                    </ol>
                                @else
                                    -
                                @endif
                            </td>

                            {{-- Rekomendasi Komunikasi (interval 26: worst-case W/M pada 82.3mm, font 15px) --}}
                            <td class="b-td b-td-rekkom" rowspan="{{ $numRows }}">
                                @if ($rekkomRows->count() > 0)
                                    <ol class="b-rekkom-list">
                                        @foreach ($rekkomRows as $kom)
                                            <li>{!! nl2br(e(insertSoftBreaks($kom->content, 26))) !!}</li>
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
