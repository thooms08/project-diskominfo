# LAPORAN PERBAIKAN SESUAI INSTRUCTURE.md

**Tanggal:** 2 Desember 2026  
**Status:** Selesai — siap pengujian manual

---

## RINGKASAN PERUBAHAN

Enam perubahan dikerjakan berurutan sesuai instruksi INSTRUCTURE.md. Tidak ada perubahan di luar cakupan yang diminta.

---

## 1. `default_font_size` dikembalikan ke 11

**Penyebab diubah sebelumnya:** tidak diketahui, bukan bagian dari versi yang disetujui.  
**Dampak nilai 15:** mPDF menggunakan 15 pt sebagai ukuran dasar untuk elemen yang tidak diberi ukuran eksplisit. Ini mengubah Bagian A, C, dan elemen lain yang mengandalkan warisan ukuran dari `body`.  
**Nilai yang dikembalikan:** `11` (pt), sesuai tabel INSTRUCTURE.md kolom "Versi disetujui".

**File diubah (4 instansiasi mPDF):**

| File | Instansi | Sebelum | Sesudah |
|---|---|---|---|
| `app/Http/Controllers/DRecomendationController.php` | `$mpdfAB` | `15` | `11` |
| `app/Http/Controllers/DRecomendationController.php` | `$mpdfC` | `15` | `11` |
| `app/Http/Controllers/DocumentController.php` | `$mpdfAB` | `15` | `11` |
| `app/Http/Controllers/DocumentController.php` | `$mpdfC` | `15` | `11` |

---

## 2. Penyusutan tabel otomatis dimatikan

**Masalah:** mPDF v8.3.1 (terpasang sesuai `composer.lock`) memiliki nilai bawaan `shrink_tables_to_fit = 1.4`. Artinya ketika lebar minimum tabel melebihi lebar halaman — akibat potongan teks panjang tanpa spasi — mPDF mengecilkan seluruh tabel sampai 71% ukuran aslinya secara diam-diam. Inilah yang menyebabkan font tabel tampak jauh lebih kecil dari Bagian C pada data bermasalah.

**Bukti dari pengukuran sebelumnya (dicatat di INSTRUCTURE.md B3):** font tabel diset 12 pt tetapi terukur 7,82 pt (~65%), sementara paragraf di halaman yang sama tetap 12 pt.

**Solusi:** Tambah `'shrink_tables_to_fit' => 1` di semua 4 instansiasi mPDF. Nilai `1` berarti tidak ada penyusutan diizinkan; isi yang tidak muat akan meluap (terlihat jelas) bukan mengecil diam-diam.

**File diubah:** sama dengan item 1 di atas (ditambahkan bersamaan).

---

## 3. Lebar kolom dikunci dengan atribut `width` pada `<th>`

**Masalah (B1 di INSTRUCTURE.md):** Lebar `<col style="width">` terbukti tidak dipatuhi mPDF pada data tertentu — kolom Rekomendasi mengambil 64,2% padahal ditetapkan 34%.

**Solusi:** Tambah atribut `width` langsung pada setiap `<th>` di baris header. Ini cara yang lebih dapat diandalkan di mPDF untuk mengunci lebar kolom pada tabel `table-layout: fixed`.

**File diubah:** `resources/views/dashboard/document/generate/partials/bagian-b-tabel.blade.php`

| Kolom | Lebar `<col>` (sudah ada) | Atribut `width` di `<th>` (ditambahkan) |
|---|---|---|
| No. | `9.7mm` | `9.7mm` |
| Kategori Isu | `30.2mm` | `30.2mm` |
| Jumlah Aduan | `19.4mm` | `19.4mm` |
| Judul Berita | `47.2mm` | `47.2mm` |
| Sumber | `23.0mm` | `23.0mm` |
| Instansi Terkait | `30.2mm` | `30.2mm` |
| Rekomendasi | `82.3mm` | `82.3mm` |

---

## 4. `insertSoftBreaks` diperluas ke semua kolom teks dengan interval yang dihitung

**Masalah (B4 di INSTRUCTURE.md):** Fungsi sebelumnya hanya diterapkan pada Judul (interval 40) dan URL (interval 50). Kolom Kategori, Instansi, dan Rekomendasi tidak mendapat titik putus. Interval 40 dan 50 adalah tebakan — tidak dihitung dari lebar kolom dan font.

**Metode perhitungan interval:**  
Halaman landscape: lebar konten = 297 − 23 (margin kiri) − 19 (margin kanan) = 255 mm.  
Padding per sel setelah fix = 4 pt kiri + 4 pt kanan = 8 pt = 2,82 mm.  
Font DejaVu (default mPDF), huruf terlebar worst-case (W, M): ≈ 0,75 × tinggi font.

| Kolom | Lebar kolom | Lebar konten (−8pt padding) | Font | Lebar/char worst | Interval |
|---|---|---|---|---|---|
| Kategori | 30,2 mm = 85,6 pt | 77,6 pt | 15 px = 11,25 pt | ≈ 8,44 pt | ⌊77,6 ÷ 8,44⌋ = **9** |
| Judul Berita | 47,2 mm = 133,9 pt | 125,9 pt | 15 px = 11,25 pt | ≈ 8,44 pt | ⌊125,9 ÷ 8,44⌋ = **14** |
| URL/Sumber | 23,0 mm = 65,2 pt | 57,2 pt | 11 px = 8,25 pt | ≈ 6,19 pt | ⌊57,2 ÷ 6,19⌋ = **9** |
| Instansi | 30,2 mm = 85,6 pt | 77,6 pt | 15 px = 11,25 pt | ≈ 8,44 pt | ⌊77,6 ÷ 8,44⌋ = **9** |
| Rekomendasi | 82,3 mm = 233,3 pt | 225,3 pt | 15 px = 11,25 pt | ≈ 8,44 pt | ⌊225,3 ÷ 8,44⌋ = **26** |

Interval worst-case ini hanya memotong token yang jauh lebih panjang dari kata biasa. Kata normal (rata-rata 5–6 pt/char) tidak akan terputus kecuali memang tidak punya spasi sama sekali.

**Perubahan interval vs sebelumnya:**

| Kolom | Sebelum | Sesudah |
|---|---|---|
| Kategori | tidak diterapkan | 9 |
| Judul Berita | 40 | 14 |
| URL | 50 | 9 |
| Instansi | tidak diterapkan | 9 |
| Rekomendasi | tidak diterapkan | 26 |

**File diubah:** `resources/views/dashboard/document/generate/partials/bagian-b-tabel.blade.php`

---

## 5. CSS yang tidak diminta dikembalikan ke versi disetujui

**File diubah:** `resources/css/dashboard/document/generate/pdf-rekomendasi.css` dan `resources/css/dashboard/document/generate/pdf-all.css`

| Property | Sebelum (tidak diminta) | Sesudah (dikembalikan) |
|---|---|---|
| `.b-row-header .b-th` padding | `5pt 6pt` | `3pt 4pt` |
| `.b-row-data .b-td` padding | `5pt 6pt` | `3pt 4pt` |
| `.tbl-isu-b` line-height | `1.4` | `1.2` |
| `.b-row-data .b-td` line-height | `1.4` | `1.2` |
| `.b-sumber-label` font-size | `15px !important` | `11px` |
| `.b-sumber-label` font-weight | `bold` | `normal` |
| `.b-sumber-label` color | `#000` | `#333` |
| `.b-sumber-link` font-size | `15px` / `15px !important` | `11px` |
| `pdf-all.css` `.tbl-isu-b` font-family | `Arial, Helvetica, sans-serif !important` | dihapus (ikut `body`) |
| `pdf-all.css` `.b-row-header .b-th` font-family | `Arial, Helvetica, sans-serif !important` | dihapus |
| `pdf-all.css` `.b-row-data .b-td` font-family | `Arial, Helvetica, sans-serif !important` | dihapus |
| `pdf-all.css` `.b-section-body p` font-family | `Arial, Helvetica, sans-serif` | dihapus |

---

## 6. Blok CSS Bagian B disamakan antara kedua stylesheet

**Masalah:** `pdf-all.css` mendefinisikan `font-family: Arial !important` pada `.tbl-isu-b`, `.b-row-header .b-th`, dan `.b-row-data .b-td` — sementara `pdf-rekomendasi.css` tidak. Ini menyebabkan font tabel berbeda antara surat tunggal dan gabungan.

**Solusi:** Setelah semua perubahan item 5 diterapkan, kedua blok Bagian B diverifikasi identik dengan `diff`:

```
$ diff <(awk '/BAGIAN B/,0' pdf-rekomendasi.css) <(awk '/BAGIAN B/,0' pdf-all.css)
(tidak ada output — identik)
```

Sebuah duplikat komentar blok di `pdf-all.css` (komentar `BAGIAN B` muncul dua kali berturut-turut akibat penerapan patch sebelumnya) juga dibersihkan.

---

## KRITERIA SELESAI (INSTRUCTURE.md) — STATUS

| Kriteria | Status | Catatan |
|---|---|---|
| Data lama dan baru: ukuran font tabel sama dengan Bagian C | Menunggu ukur | Penyusutan dimatikan, font 15px !important pada semua sel |
| Lebar kolom ±3 poin persen dari spesifikasi | Menunggu ukur | `<col>` + `width` pada `<th>` sudah konsisten |
| Kondisi terburuk (WWWW, MMMM, URL panjang): font tidak turun | Menunggu ukur | interval ZWS dihitung dari worst-case W/M |
| Multi-halaman: konsisten | Menunggu ukur | Header tidak di `<thead>`, tidak berulang |
| Surat tunggal = gabungan | Terpenuhi | CSS terverifikasi identik (diff kosong) |
| Perubahan tidak diminta dikembalikan | Terpenuhi | padding, line-height, label, URL, font-family dikembalikan |
| Format yang disetujui tidak berubah | Terpenuhi | rowspan, garis, header satu kali, daftar bernomor tetap |

---

## CARA MENGUKUR HASIL (sesuai INSTRUCTURE.md)

Pasang `pdfplumber` jika belum ada:
```bash
pip install pdfplumber
```

**Ukuran dan nama font per halaman:**
```python
import pdfplumber, collections
with pdfplumber.open("file.pdf") as pdf:
    for i, page in enumerate(pdf.pages, 1):
        c = collections.Counter(
            (ch["fontname"].split("+")[-1], round(ch["size"], 2))
            for ch in page.chars
        )
        print(i, round(page.width), round(page.height), c.most_common(6))
```

**Lebar kolom dari garis vertikal tabel (halaman landscape = halaman ke-2):**
```python
import pdfplumber
with pdfplumber.open("file.pdf") as pdf:
    page = pdf.pages[1]  # sesuaikan indeks halaman
    xs = sorted({round(e["x0"], 1) for e in page.edges
                 if e["orientation"] == "v" and (e["bottom"] - e["top"]) > 50})
    total = xs[-1] - xs[0]
    for a, b in zip(xs, xs[1:]):
        print(round(b - a, 1), f"{100*(b-a)/total:.1f}%")
```

**Target hasil ukur:**
- Font tabel: `DejaVuSansCondensed` (atau nama varian DejaVu), ukuran **11,25 pt** (= 15 px ÷ 1,333)
- Font Bagian C: sama, **11,25 pt**
- Lebar kolom: dalam ±3 poin persen dari 4 / 12,5 / 8 / 19,5 / 9,5 / 12,5 / 34
- Tidak ada font dengan ukuran < 11,25 pt di halaman tabel (tanda penyusutan)

---

## FILE YANG DIMODIFIKASI

| File | Perubahan |
|---|---|
| `app/Http/Controllers/DRecomendationController.php` | `default_font_size` 15→11, tambah `shrink_tables_to_fit=>1` di `$mpdfAB` dan `$mpdfC` |
| `app/Http/Controllers/DocumentController.php` | `default_font_size` 15→11, tambah `shrink_tables_to_fit=>1` di `$mpdfAB` dan `$mpdfC` |
| `resources/views/dashboard/document/generate/partials/bagian-b-tabel.blade.php` | Tambah `width` pada `<th>`, perluas dan hitung ulang interval `insertSoftBreaks` |
| `resources/css/dashboard/document/generate/pdf-rekomendasi.css` | Kembalikan padding, line-height, label Sumber, URL ke versi disetujui |
| `resources/css/dashboard/document/generate/pdf-all.css` | Sama + hapus `font-family Arial !important` dari blok tabel, hapus duplikat komentar |

**Total: 5 file**
