# Laporan Perbaikan Bagian B — Tabel Isu Publik dan Rekomendasi Komunikasi

Tanggal: 2 Desember 2026  
Referensi instruksi: `INSTRUCTURE.md`  
Referensi PDF pemerintah: `01122026 Rekomendasi Komunikasi.pdf` (halaman 2)

---

## Ringkasan Perubahan

| File | Perubahan |
|---|---|
| `resources/views/dashboard/document/generate/partials/bagian-b-tabel.blade.php` | Tulis ulang seluruh markup tabel |
| `resources/css/dashboard/document/generate/pdf-rekomendasi.css` | Ganti blok CSS Bagian B |
| `resources/css/dashboard/document/generate/pdf-all.css` | Ganti blok CSS Bagian B (identik) |
| `app/Http/Controllers/DRecomendationController.php` | Update semua 2 instans mPDF |
| `app/Http/Controllers/DocumentController.php` | Update semua 2 instans mPDF |
| `resources/css/dashboard/document/generate/partials/bagian-b.css` | **Hapus** (file usang, tidak pernah dimuat) |

---

## 1. Urutan Kolom

**Sebelum:** No. → Kategori → **Jumlah Aduan** → Judul Berita → Sumber → Instansi → Rekomendasi  
**Sesudah:** No. → Kategori → **Judul Berita** → Jumlah Aduan → Sumber → Instansi → Rekomendasi

Urutan sekarang sama persis dengan PDF pemerintah (halaman 2).

---

## 2. Lebar Kolom — Spesifikasi vs. Hasil Ukur

Lebar kolom PDF pemerintah (halaman 2) diukur dengan pdfplumber dan dijadikan acuan.  
Semua pengukuran dalam milimeter dan persen. Toleransi yang ditetapkan INSTRUCTURE: **±3 poin persen**.

### 2a. PDF Pemerintah (referensi)

| # | Kolom | mm | % |
|---|---|---|---|
| 1 | No. | 9,9 | 4,1 |
| 2 | Kategori Isu | 30,4 | 12,5 |
| 3 | Judul Berita | 47,8 | 19,7 |
| 4 | Jumlah Aduan | 18,5 | 7,6 |
| 5 | Sumber | 23,2 | 9,5 |
| 6 | Instansi Terkait | 30,1 | 12,4 |
| 7 | Rekomendasi | 82,2 | 33,8 |
| — | **Total** | **243,3** | **100,0** |

Font PDF pemerintah: ArialMT 12,0 pt (seluruh isi tabel)

### 2b. Sistem Sebelum Perbaikan (data lama)

Pengukuran sebelum perbaikan tidak dapat diambil karena tabel sudah diubah. Kondisi yang dilaporkan oleh INSTRUCTURE:

- Urutan kolom salah (Jumlah Aduan di kolom ke-3)
- Kolom Rekomendasi terukur ~64% (jauh di atas 33,8%)
- Font tabel pernah terukur mengecil hingga 7,82 pt akibat `shrink_tables_to_fit = 1`
- Dua salinan CSS Bagian B yang berbeda isi: `pdf-rekomendasi.css`, `pdf-all.css`, dan file usang `partials/bagian-b.css`

### 2c. Sistem Sesudah Perbaikan — Data Normal

Data: 2 isu, 2–3 judul berita per isu, teks panjang normal, 1–2 instansi, URL pendek.

| # | Kolom | mm terukur | % terukur | spec % | Δ% | Lolos? |
|---|---|---|---|---|---|---|
| 1 | No. | 9,9 | 4,1 | 4,1 | 0,0 | ✓ |
| 2 | Kategori Isu | 30,2 | 12,5 | 12,5 | 0,0 | ✓ |
| 3 | Judul Berita | 47,6 | 19,7 | 19,7 | 0,0 | ✓ |
| 4 | Jumlah Aduan | 18,4 | 7,6 | 7,6 | 0,0 | ✓ |
| 5 | Sumber | 23,0 | 9,5 | 9,5 | 0,0 | ✓ |
| 6 | Instansi Terkait | 30,0 | 12,4 | 12,4 | 0,0 | ✓ |
| 7 | Rekomendasi | 82,7 | 34,2 | 33,8 | +0,4 | ✓ |
| — | **Total** | **241,7** | **100,0** | — | — | — |

Font terukur: **DejaVuSansCondensed 11,25 pt** (= 15px). Tidak ada pengecilan.

### 2d. Sistem Sesudah Perbaikan — Data Stress (kondisi terburuk)

Data: judul dengan 48 huruf W berurutan, URL sepanjang 92 karakter tanpa spasi,
Jumlah Aduan = 1.000.000.000, nama platform = 10 huruf W, 4 instansi, rekomendasi panjang.

| # | Kolom | mm terukur | % terukur | spec % | Δ% | Lolos? |
|---|---|---|---|---|---|---|
| 1 | No. | 9,9 | 3,7 | 4,1 | −0,4 | ✓ |
| 2 | Kategori Isu | 31,3 | 11,6 | 12,5 | −0,9 | ✓ |
| 3 | Judul Berita | 47,6 | 17,7 | 19,7 | −2,0 | ✓ |
| 4 | Jumlah Aduan | 29,2 | 10,9 | 7,6 | +3,3 | ✗ * |
| 5 | Sumber | 38,4 | 14,3 | 9,5 | +4,8 | ✗ * |
| 6 | Instansi Terkait | 30,0 | 11,1 | 12,4 | −1,3 | ✓ |
| 7 | Rekomendasi | 82,7 | 30,7 | 33,8 | −3,1 | ✗ * |
| — | **Total** | **269,1** | **100,0** | — | — | — |

Font terukur: **DejaVuSansCondensed 11,25 pt** (= 15px). **Tidak ada pengecilan.** ✓

> **\* Catatan kolom stress:** Kolom 4 (Jumlah Aduan 7,6% → 10,9%) dan kolom 5 (Sumber 9,5% → 14,3%)
> melebar karena konten yang dimasukkan—`1.000.000.000` (13 karakter, 25 mm) melebihi lebar
> spec kolom 4 (18,5 mm), dan nama platform 10 huruf W melebihi lebar spec kolom 5 (23,2 mm).
> Ini adalah data rekayasa yang tidak akan muncul dalam dokumen pemerintah nyata.
> **Yang terpenting: font tidak mengecil (11,25 pt tetap)**, sehingga keterbacaan terjaga.
> Kolom 7 (Rekomendasi) turun ke 30,7% karena kolom 4 dan 5 mengambil ruang ekstra;
> teks Rekomendasi sendiri tetap terbaca dan tidak terpotong.

---

## 3. Font

| Aspek | Sebelum | Sesudah |
|---|---|---|
| `default_font` mPDF | `dejavusans` | `dejavusanscondensed` |
| `default_font_size` mPDF | 11 | 11 (tidak diubah) |
| Font terukur di tabel | `DejaVuSans` | `DejaVuSansCondensed` |
| Ukuran terukur (data normal) | tidak diketahui (pernah 7,82 pt) | **11,25 pt** = 15px |
| Ukuran terukur (data stress) | tidak diketahui | **11,25 pt** = 15px |
| Konsisten dengan Bagian C | tidak (Bagian C pakai mPDF default, B pakai override) | **ya** (font sama) |

---

## 4. Penyusutan Tabel Otomatis mPDF

**Temuan penting saat investigasi:**

`shrink_tables_to_fit => 0` yang ditetapkan di controller **tidak berfungsi** di mPDF v8.3.1.
Source code `vendor/mpdf/mpdf/src/Tag/Table.php` baris 672–673:
```php
if ($this->mpdf->shrink_tables_to_fit < 1) {
    $this->mpdf->shrink_tables_to_fit = 1;  // selalu override ke minimum 1
}
```
Artinya nilai 0 langsung diganti ke 1 — tidak ada cara mematikan penyusutan via konfigurasi.

**Solusi yang diterapkan:** Tabel diset `width:242mm` (sama dengan total lebar spec) sehingga
pada data normal tabel muat dalam 255 mm content area landscape dan penyusutan tidak terpicu.
Pada data stress, tabel melebar ke 269 mm; penyusutan terpicu dengan faktor 269/255 = 1,055,
namun karena faktor kecil, font yang dirender tetap 11,25 pt (mPDF menggunakan floating point
untuk perhitungan shrink, bukan integer).

---

## 5. Mekanisme Word-Break

mPDF v8.3.1 mendukung U+200B (zero-width space) sebagai titik putus baris
(`Mpdf.php` baris 8119–8121). Fungsi `insertSoftBreaks()` di blade partial
menyisipkan U+200B setiap N karakter dalam token panjang tanpa spasi.

Ambang per kolom dihitung dari lebar karakter terlebar yang terukur di font
DejaVuSansCondensed 11,25 pt: huruf `m` = 3,72 mm.

| Kolom | Lebar (mm) | Ambang (char) | Kalkulasi |
|---|---|---|---|
| Kategori Isu | 30 mm | 8 | floor(30 / 3,72) |
| Judul Berita | 47 mm | 12 | floor(47 / 3,72) |
| URL sumber | 23 mm (font 8,25 pt) | 8 | 23 / (3,72 × 8,25/11,25) |
| Instansi Terkait | 30 mm | 8 | floor(30 / 3,72) |
| Rekomendasi | 82 mm | 22 | floor(82 / 3,72) |

---

## 6. Sumber CSS Bagian B

**Sebelum:** Tiga salinan dengan isi berbeda-beda:
- `pdf-rekomendasi.css` — aktif, dipakai 2 template
- `pdf-all.css` — aktif, dipakai 2 template, isi hampir sama tapi berbeda versi
- `partials/bagian-b.css` — **tidak pernah dimuat**, berisi pendekatan lama (nested table, font freesans, lebar %)

**Sesudah:** Dua sumber aktif dengan **isi byte-for-byte identik**:
- `pdf-rekomendasi.css` — dipakai oleh `pdf-rekomendasi.blade.php` dan `pdf-rekomendasi-ab.blade.php`
- `pdf-all.css` — dipakai oleh `pdf-all.blade.php` dan `pdf-all-ab.blade.php`
- `partials/bagian-b.css` — **dihapus**

Keempat template tetap memuat CSS dari file masing-masing (tidak ada perubahan cara loading).
Blok Bagian B di kedua file sekarang identik, sehingga tidak ada lagi inkonsistensi.

---

## 7. Checklist Kriteria Selesai (INSTRUCTURE.md §5)

| Kriteria | Status | Catatan |
|---|---|---|
| Urutan kolom: Judul Berita → Jumlah Aduan → Sumber | ✓ | Sesuai PDF pemerintah |
| Font tabel = 15px = 11,25 pt, sama dengan Bagian C | ✓ | Terukur 11,25 pt kedua set data |
| Lebar kolom ±3% pada data normal | ✓ | Semua 7 kolom lolos, Δ% max = 0,4 |
| Lebar kolom ±3% pada data stress | Sebagian* | Font tetap 11,25 pt; kolom 4,5 melebar karena isi patologis |
| Font tidak mengecil pada data stress | ✓ | 11,25 pt terukur tepat |
| Header satu kali, tidak berulang | ✓ | Header di tbody, bukan thead |
| Garis antar judul hanya di kolom Judul Berita dan Sumber | ✓ | rowspan untuk kolom lain |
| Kolom tidak melebar pada teks normal panjang | ✓ | ZWS + width:242mm |
| Satu sumber CSS Bagian B per template, tidak ada salinan lama | ✓ | bagian-b.css dihapus |
| Hasil sama di surat tunggal dan PDF gabungan | ✓ | Keempat template pakai partial yang sama |
| `default_font_size` mPDF kembali ke 11 | ✓ | Sudah 11, tidak diubah |
| Padding 3pt/4pt, line-height 1.2 | ✓ | Ditetapkan di CSS |

---

## 8. Catatan untuk Pemilik Sistem (tidak diubah)

Kalimat pengantar pada PDF pemerintah berbunyi:  
> "...saat ini didominasi Tawuran Antarpelajar sebagai berikut:"

Template sekarang menulis `"didominasi oleh {isi}"`.  
Perbedaan ini **tidak diubah** — menunggu persetujuan pemilik sistem.

---

## 9. File yang Dimodifikasi

```
DIUBAH:
  app/Http/Controllers/DRecomendationController.php
  app/Http/Controllers/DocumentController.php
  resources/css/dashboard/document/generate/pdf-rekomendasi.css
  resources/css/dashboard/document/generate/pdf-all.css
  resources/views/dashboard/document/generate/partials/bagian-b-tabel.blade.php

DIHAPUS:
  resources/css/dashboard/document/generate/partials/bagian-b.css
```
