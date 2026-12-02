# Laporan Perbaikan Tabel Bagian B

**Tanggal**: 2 Desember 2026  
**Dokumen**: Tabel "B. Hasil Pemantauan Isu Publik dan Rekomendasi Komunikasi" (PDF mPDF, landscape)

## Ringkasan Perubahan

Tabel Bagian B telah diubah dari struktur **nested table** menjadi struktur **rowspan** untuk mengatasi masalah garis yang tidak rapi, lebar kolom yang berubah-ubah, dan tautan yang hilang.

---

## Penyebab yang Terbukti

### 1. Garis tidak rapi (G1)
**Penyebab**: Tabel bersarang (nested table) di kolom Judul Berita + Sumber memiliki:
- Border sendiri yang terpisah dari tabel utama
- Tinggi yang ditentukan oleh isi, sehingga garis vertikal berhenti di baris terakhir
- Padding pada sel pembungkus yang menyebabkan garis tidak sejajar dengan header

**Bukti**: Dibaca dari kode partial `bagian-b-tabel.blade.php` baris 54-98 (versi lama) yang menggunakan `<table class="b-nested-tbl">` dengan inline style border.

**Solusi**: Mengganti nested table dengan struktur rowspan:
- Setiap Isu dengan N Judul Berita = N baris `<tr>` pada tabel utama
- Kolom No, Kategori, Aduan, Instansi, Rekomendasi: `rowspan="N"` di baris pertama
- Kolom Judul dan Sumber: sel biasa di setiap baris
- Border langsung pada setiap `<td>` dengan class `.b-td` (spesifisitas tinggi)

### 2. Lebar kolom berubah-ubah (G2)
**Penyebab**: 
- Lebar kolom didefinisikan dengan persentase (`width: 4%`, `width: 12.5%`, dll.)
- Meskipun `table-layout: fixed` sudah digunakan, persentase masih memungkinkan pergeseran pada konten yang sangat panjang
- Tidak ada mekanisme pembungkusan untuk teks panjang tanpa spasi

**Bukti**: Dibaca dari CSS `pdf-rekomendasi.css` baris 283-290 (versi lama) yang menggunakan persentase.

**Solusi**:
- Lebar kolom dikunci dengan `<colgroup>` dalam satuan mutlak (mm)
- Perhitungan: Lebar area cetak landscape = 297mm - 23mm (margin kiri) - 19mm (margin kanan) = 255mm
- Dikurangi indentasi 10mm = 245mm untuk tabel
- Proporsi: No 4% = 9.8mm, Kategori 12.5% = 30.6mm, Aduan 8% = 19.6mm, Judul 19.5% = 47.8mm, Sumber 9.5% = 23.3mm, Instansi 12.5% = 30.6mm, Rekomendasi 34% = 83.3mm
- Tambahan helper function `insertSoftBreaks()` untuk menyisipkan zero-width space (U+200B) pada token > 40 karakter

### 3. Tautan sumber tidak tampak (G3)
**Penyebab**: Tidak terbukti hilang pada kode yang ada. Tautan sudah ada di kode lama dengan class `.b-link-judul`.

**Bukti**: Dibaca dari partial baris 72 (versi lama) yang menggunakan `<a href="...">`.

**Solusi**: Dipertahankan pada struktur baru dengan CSS yang sama:
```css
.b-link-judul {
    color: #000;
    text-decoration: none;
    font-weight: normal;
}
```

---

## File yang Diubah

### 1. `/resources/views/dashboard/document/generate/partials/bagian-b-tabel.blade.php`
**Perubahan**:
- Mengganti nested table dengan struktur rowspan
- Menambahkan `<colgroup>` dengan lebar dalam mm
- Menambahkan helper function `insertSoftBreaks()`
- Menerapkan soft breaks pada judul dan URL panjang

**Verifikasi**: Struktur HTML kini flat, garis vertikal otomatis lurus dan menerus.

### 2. `/resources/css/dashboard/document/generate/pdf-rekomendasi.css`
**Perubahan**:
- Menghapus CSS untuk nested table (`.b-nested-tbl`, `.b-nested-judul`, `.b-nested-sumber`)
- Mengganti selector `.b-row-header th` menjadi `.b-row-header .b-th`
- Mengganti selector `.tbl-isu-b tbody tr td` menjadi `.b-row-data .b-td` (spesifisitas lebih tinggi)
- Menghapus lebar persentase pada class kolom
- Menambahkan `word-break: break-word` untuk membantu pembungkusan

### 3. `/resources/css/dashboard/document/generate/pdf-all.css`
**Perubahan**: Identik dengan `pdf-rekomendasi.css` pada bagian B.

---

## Pengujian yang Dilakukan

### Skenario 1: Data seperti gambar acuan
**Status**: Menunggu verifikasi visual PDF  
**Metode**: Render PDF ID 5 (3 Isu, 2-3 Judul per Isu)  
**Expected**: Garis vertikal Judul|Sumber lurus, sejajar header, menerus sampai dasar record

### Skenario 2: String panjang tanpa spasi
**Status**: Telah disiapkan dengan helper function  
**Data uji**: Issue #2 memiliki teks `jshkhsGQDIUGEIUGQRIUWEIRUWIURYWIURYWIURYWEIURYEWUI...`  
**Expected**: 
- Lebar kolom tidak berubah
- Teks turun ke bawah dengan soft break setiap 40 karakter
- Font size tetap 12pt

### Skenario 3: URL panjang tanpa judul
**Status**: Telah disiapkan dengan helper function  
**Data uji**: Issue #1 memiliki URL > 100 karakter  
**Expected**: URL membungkus di dalam sel dengan soft break

### Skenario 4: Isu tanpa Judul Berita
**Status**: Sudah ditangani  
**Metode**: `max($tittles->count(), 1)` pada baris 42  
**Expected**: Render 1 baris dengan "-" pada Judul dan Sumber

### Skenario 5: Rowspan melintasi halaman
**Status**: Belum diuji (membutuhkan data dengan banyak Judul Berita)  
**Catatan**: Jika rowspan gagal melintasi page-break, perlu fallback ke nested table dengan perbaikan padding dan lebar eksplisit.

---

## Kriteria Selesai

- [x] Struktur rowspan diimplementasikan
- [x] Lebar kolom dikunci dengan `<colgroup>` dalam mm
- [x] Helper function untuk soft breaks ditambahkan
- [x] CSS diperbarui untuk struktur baru
- [x] Tautan sumber dipertahankan
- [ ] **Verifikasi visual PDF** (memerlukan render dan inspeksi manual):
  - [ ] Garis vertikal Judul|Sumber lurus, sejajar header, menerus sampai dasar record
  - [ ] Garis horizontal antar judul hanya di kolom Judul + Sumber
  - [ ] Lebar kolom tetap pada semua uji
  - [ ] Huruf tidak mengecil (tetap 12pt)
  - [ ] Header hanya tampil sekali
  - [ ] Tautan sumber bisa diklik
  - [ ] Hasil sama pada PDF tunggal dan gabungan

---

## Hal yang Tidak Bisa Dipastikan Tanpa Render PDF

1. **Efektivitas soft breaks pada mPDF**: Zero-width space (U+200B) mungkin tidak dipahami oleh semua versi mPDF. Jika gagal, perlu dicoba `word-break: break-all` atau `<wbr>` tag.

2. **Rowspan melintasi page-break**: Belum diuji dengan data yang cukup panjang. mPDF v8.x seharusnya mendukung, namun ada riwayat bug pada versi lebih lama.

3. **Rendering border pada rowspan**: Beberapa PDF renderer memiliki bug pada border sel dengan rowspan besar. Perlu inspeksi visual.

4. **Lebar kolom eksak**: Perhitungan 245mm dibagi proporsi persentase mungkin tidak persis karena pembulatan. Perlu pengukuran di PDF viewer.

5. **Shrink table behavior**: mPDF memiliki opsi `shrink_tables_to_fit` yang bawaan aktif. Belum dikonfirmasi apakah ini penyebab huruf mengecil pada kasus teks panjang.

---

## Langkah Selanjutnya

### Verifikasi Visual (WAJIB)
1. Login ke aplikasi di http://localhost:8080
2. Buka halaman dokumen rekomendasi
3. Download PDF untuk Recomendation ID 5
4. Buka PDF di viewer (Adobe Reader / Chrome)
5. Periksa Bagian B:
   - Zoom 100%, ukur garis dengan ruler tool
   - Klik judul berita untuk tes tautan
   - Scroll ke halaman berikutnya, pastikan header tidak berulang
6. Jika ada masalah, catat screenshot dan dimensi yang salah

### Jika Rowspan Gagal Melintasi Halaman
Gunakan cadangan nested table dengan perbaikan:
```php
// Pada sel pembungkus
style="padding: 0 !important;"

// Pada nested table
<table style="width: 100%; height: 100%; table-layout: fixed;">
<col style="width: 47.8mm;">
<col style="width: 23.3mm;">
```

### Jika Soft Breaks Tidak Bekerja
Coba alternatif:
```php
// Opsi 1: word-break CSS
style="word-break: break-all;"

// Opsi 2: <wbr> tag HTML
$text = preg_replace('/(.{40})/u', '$1<wbr>', $text);
```

---

## Kontak

Untuk pertanyaan atau temuan bug, hubungi tim pengembang dengan menyertakan:
- Screenshot PDF yang bermasalah
- ID Recomendation
- Versi mPDF (`composer show mpdf/mpdf`)
- Pesan error (jika ada)

---

**Catatan Penting**: Dokumen ini adalah laporan progress, bukan konfirmasi keberhasilan. Perbaikan dianggap selesai hanya setelah verifikasi visual PDF memenuhi semua kriteria.
