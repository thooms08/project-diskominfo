# INSTRUCTURE.md: Tabel Bagian B, Cara Hibrida (tetap mPDF)

Dokumen ini menggantikan instruksi sebelumnya.

## Tujuan
- Record PENDEK: pakai `rowspan`; garis dalam record hanya di Judul Berita dan Sumber.
- Record PANJANG: tanpa `rowspan`, dipecah menjadi baris kecil agar mengalir antarhalaman.
- Jangan pindah ke Chromium. Controller tidak diubah.

## File yang diubah
`bagian-b-tabel.blade.php`, `pdf-all.css`, `pdf-rekomendasi.css`

## 1. Helper (di blok @php paling atas)
```php
if (!function_exists('bEstimateLines')) {
    function bEstimateLines(?string $text, int $perLine): int {
        $total = 0;
        foreach (preg_split('/\R/u', trim($text ?? '')) as $line) {
            $total += max(1, (int) ceil(mb_strlen($line) / $perLine));
        }
        return $total;
    }
}
if (!function_exists('bChunkText')) {
    // Potong HANYA di akhir baris asli atau akhir kalimat, tidak di tengah kalimat
    function bChunkText(?string $text, int $max = 180): array {
        $chunks = [];
        foreach (preg_split('/\R/u', trim($text ?? '')) as $line) {
            $buf = '';
            foreach (preg_split('/(?<=[.!?;])\s+/u', trim($line)) as $sentence) {
                if ($buf !== '' && mb_strlen($buf.' '.$sentence) > $max) {
                    $chunks[] = $buf;
                    $buf = $sentence;
                } else {
                    $buf = $buf === '' ? $sentence : $buf.' '.$sentence;
                }
            }
            $chunks[] = $buf; // baris kosong tetap dipertahankan
        }
        return $chunks;
    }
}
```

## 2. Struktur tabel: header kolom sekali, garis tepi di tiap halaman
mPDF mengulang `<thead>` dan `<tfoot>` di setiap halaman. Keduanya diisi HANYA baris kosong sebagai garis penutup.

```blade
<table class="tbl-isu-b" style="width:242mm">
    {{-- colgroup tetap --}}
    <thead>
        <tr><td colspan="7" class="b-edge-top"></td></tr>
    </thead>
    <tfoot>
        <tr><td colspan="7" class="b-edge-bottom"></td></tr>
    </tfoot>
    <tbody>
        {{-- baris header nama kolom (b-row-header), baris pengatur lebar, lalu data --}}
    </tbody>
</table>
```
- Nama kolom TIDAK boleh berada di `<thead>`, supaya hanya muncul sekali.

## 3. Penentuan panjang (di dalam @foreach issue)
Hapus MODE A, MODE B, `$multiTitle`, dan `$cc`.
```php
$rekLines  = $rekkomRows->sum(fn($k) => bEstimateLines($k->content, 45));
$instLines = $instansiRows->sum(fn($i) => bEstimateLines($i->name, 13));
$judLines  = $tittles->sum(fn($t) => bEstimateLines($t->long_tittle, 22)
                 + ($t->source ? bEstimateLines($t->source, 32) + 1 : 0));
$isLong = max($rekLines, $instLines, $judLines) > 20; // angka awal, setel dari hasil PDF
```

## 4. Record pendek (`!$isLong`)
- `$numRows = max($tittles->count(), 1);`
- Satu `<tr class="b-row-data">` per judul.
- No, Kategori, Jumlah Aduan, Instansi, Rekomendasi hanya di baris pertama dengan `rowspan="{{ $numRows }}"`.
- Judul Berita dan Sumber ada di setiap baris.
- Semua instansi dan rekomendasi berada dalam satu sel masing-masing (`<ol>`).

## 5. Record panjang (`$isLong`)
Susun potongan rekomendasi:
```php
$parts = [];
foreach ($rekkomRows as $n => $kom) {
    foreach (bChunkText($kom->content) as $c => $text) {
        $parts[] = ['no' => $n + 1, 'first' => $c === 0, 'text' => $text];
    }
}
$numRows = max($parts ? count($parts) : 0, $tittles->count(), 1);
```
Aturan tiap baris `$r`:
- TANPA `rowspan`. Tujuh `<td>` selalu ada.
- `<tr class="b-row-data b-split">`
- No, Kategori, Jumlah Aduan, seluruh daftar Instansi: hanya di `$r === 0`, selain itu kosong.
- Judul Berita dan Sumber: `$tittles->get($r)`, kosong jika tidak ada.
- Rekomendasi: `$parts[$r]`, di-escape dengan `{!! nl2br(e(insertSoftBreaks(...))) !!}`.
  - Jika rekomendasi lebih dari satu, pakai `<ol class="b-rekkom-list" start="{{ $part['no'] }}">`. Potongan lanjutan memakai `<li style="list-style-type:none">` agar indentasi sama tanpa nomor baru.
- Class garis:
  - `$r === 0`: semua sel diberi `b-top`.
  - `$r > 0` dan ada judul: hanya sel Judul Berita dan Sumber diberi `b-top`.
  - Baris terakhir record terakhir tabel: semua sel diberi `b-bottom`.

Kolom Judul, Sumber, isi sel lainnya mengikuti markup yang sudah ada (label "Sumber:", link, tanda `-` jika kosong di baris pertama).

## 6. CSS (kedua file)
Hapus `.b-c-first`, `.b-c-mid`, `.b-c-last`, lalu tambahkan:
```css
.b-row-data.b-split .b-td {
    border-top: 0;
    border-bottom: 0;
    padding-top: 1pt;
    padding-bottom: 1pt;
}
.b-row-data.b-split .b-td-rekkom,
.b-row-data.b-split .b-rekkom-list,
.b-row-data.b-split .b-rekkom-list li {
    text-align: left; /* agar sambungan antar potongan tidak terlihat */
    padding-bottom: 0;
}
/* baris kosong penutup tabel di tiap halaman */
.tbl-isu-b .b-edge-top,
.tbl-isu-b .b-edge-bottom {
    border: 0;
    padding: 0;
    height: 0;
    font-size: 0;
    line-height: 0;
}
.tbl-isu-b .b-edge-top { border-bottom: 0.75pt solid #000; }
.tbl-isu-b .b-edge-bottom { border-top: 0.75pt solid #000; }
.b-row-data.b-split .b-td.b-top { border-top: 0.75pt solid #000; }
.b-row-data.b-split .b-td.b-bottom { border-bottom: 0.75pt solid #000; }
```
Jangan memakai border putih.

## 7. Pengujian (lihat hasil PDF di semua route unduh)
0. Nama kolom muncul hanya sekali, di halaman pertama Bagian B.
1. Record pendek, 7 judul: sama dengan screenshot acuan.
2. Record 1 judul dengan 4 rekomendasi sangat panjang: mulai di halaman yang sama dengan header, tanpa halaman kosong.
3. Record panjang dengan banyak judul.
4. Satu paragraf rekomendasi tanpa enter yang sangat panjang.
5. Record pendek setelah record panjang: garis pemisah muncul.
6. Di setiap halaman yang terpotong: ada garis di bawah (halaman lama) dan di atas (halaman lanjutan), tanpa celah atau garis ganda.

Jika `border-top: 0` tidak menghilangkan garis, atau garis di batas halaman hilang, laporkan dengan screenshot. Jangan mengganti pendekatan tanpa persetujuan.