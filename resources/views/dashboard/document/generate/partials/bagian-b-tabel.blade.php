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
     * Helper: Sisipkan zero-width space untuk membantu pembungkusan teks panjang.
     * Dipanggil hanya saat render PDF, data di database tidak diubah.
     * Dilindungi dengan function_exists untuk mencegah error jika partial di-include berulang.
     */
    if (!function_exists('insertSoftBreaks')) {
        function insertSoftBreaks($text, $maxLength = 50) {
            if (empty($text)) return $text;
            
            // Split by whitespace
            $words = preg_split('/(\s+)/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
            $result = [];
            
            foreach ($words as $word) {
                if (mb_strlen($word) > $maxLength && !preg_match('/\s/', $word)) {
                    // Insert zero-width space every $maxLength characters
                    $chunks = mb_str_split($word, $maxLength);
                    $result[] = implode("\u{200B}", $chunks);
                } else {
                    $result[] = $word;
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

    {{-- ═══════════════════════════════════════════════════════════════════
         TABEL ISU — 7 kolom, table-layout:fixed, struktur rowspan
         Header TIDAK di <thead> agar tidak berulang di halaman berikutnya
         ═══════════════════════════════════════════════════════════════════ --}}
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
                <th class="b-th">No.</th>
                <th class="b-th">Kategori Isu</th>
                <th class="b-th">Jumlah<br>Aduan</th>
                <th class="b-th">Judul Berita</th>
                <th class="b-th">Sumber</th>
                <th class="b-th">Instansi Terkait</th>
                <th class="b-th">Rekomendasi Komunikasi</th>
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

                            {{-- Kategori Isu --}}
                            <td class="b-td b-td-kategori" rowspan="{{ $numRows }}">{{ $issue->category }}</td>

                            {{-- Jumlah Aduan --}}
                            <td class="b-td b-td-aduan" rowspan="{{ $numRows }}">{{ number_format($issue->number_of_complaints) }}</td>
                        @endif
                        
                        {{-- Judul Berita dengan tautan sumber opsional di bawahnya --}}
                        <td class="b-td b-td-berita">
                            @if ($tittle)
                                @php
                                    $judul = $tittle->long_tittle ?? '';
                                    $url   = $tittle->source ?? '';
                                    
                                    // Apply soft breaks to long text
                                    $judulProcessed = insertSoftBreaks($judul, 40);
                                    $urlProcessed = insertSoftBreaks($url, 50);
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
                            {{-- Instansi Terkait --}}
                            <td class="b-td b-td-instansi" rowspan="{{ $numRows }}">
                                @if ($instansiRows->count() > 0)
                                    <ol class="b-inst-list">
                                        @foreach ($instansiRows as $ins)
                                            <li>{{ $ins->name }}</li>
                                        @endforeach
                                    </ol>
                                @else
                                    -
                                @endif
                            </td>

                            {{-- Rekomendasi Komunikasi --}}
                            <td class="b-td b-td-rekkom" rowspan="{{ $numRows }}">
                                @if ($rekkomRows->count() > 0)
                                    <ol class="b-rekkom-list">
                                        @foreach ($rekkomRows as $kom)
                                            <li>{!! nl2br(e($kom->content)) !!}</li>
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
