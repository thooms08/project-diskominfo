# Panduan Pengujian Tabel Bagian B

## Persiapan

### 1. Pastikan Aplikasi Berjalan
```bash
cd /home/thomas-lb/Dokumen/magang-diskominfo/project-diskominfo
docker compose up -d
```

### 2. Buat Data Uji
```bash
docker compose exec laravel.test php create-test-data.php
```

Output akan menampilkan ID Rekomendasi dan URL untuk download PDF.

---

## Skenario Pengujian

### Skenario 1: Garis Vertikal Lurus dan Menerus
**Data**: Issue #1 dengan 7 Judul Berita (seperti gambar acuan)

**Cara Uji**:
1. Buka PDF di viewer (Adobe Reader / Chrome)
2. Zoom 150% untuk melihat detail garis
3. Gunakan ruler tool (jika ada) untuk mengukur kesejajaran

**Expected**:
- ✓ Garis vertikal antara kolom "Judul Berita" dan "Sumber" lurus sempurna
- ✓ Garis sejajar dengan garis vertikal pada header
- ✓ Garis menerus dari baris pertama sampai baris ke-7 (tidak putus di tengah)
- ✓ Tinggi garis sama dengan tinggi sel kolom "Instansi Terkait" dan "Rekomendasi" di Issue yang sama

**Screenshot**: Simpan sebagai `uji-garis-vertikal.png`

---

### Skenario 2: Lebar Kolom Tetap pada Teks Panjang
**Data**: Issue #2 dengan teks tanpa spasi `LoremIpsumDolorSitAmet...`

**Cara Uji**:
1. Ukur lebar kolom "Judul Berita" pada Issue #1 (dengan teks normal)
2. Ukur lebar kolom "Judul Berita" pada Issue #2 (dengan teks panjang)
3. Bandingkan kedua ukuran

**Expected**:
- ✓ Lebar kolom "Judul Berita" pada Issue #1 = Issue #2 (tidak berubah)
- ✓ Lebar kolom "Sumber" pada Issue #1 = Issue #2
- ✓ Lebar kolom "Instansi" dan "Rekomendasi" tetap sama
- ✓ Teks panjang turun ke bawah (wrap) di dalam sel, tidak melebar keluar
- ✓ Font size tetap 12pt (tidak mengecil)

**Catatan**: Jika teks panjang tidak wrap dan malah keluar dari batas sel, berarti `word-break` atau zero-width space tidak bekerja.

**Screenshot**: Simpan sebagai `uji-lebar-kolom.png`

---

### Skenario 3: URL Panjang Tanpa Judul
**Data**: Issue #3 dengan URL > 100 karakter tanpa judul

**Cara Uji**:
1. Lihat kolom "Judul Berita" pada Issue #3
2. Periksa apakah URL ditampilkan dengan lengkap
3. Periksa apakah URL wrap di dalam sel

**Expected**:
- ✓ URL ditampilkan sebagai teks (karena judul kosong)
- ✓ URL wrap di dalam sel tanpa keluar batas
- ✓ Lebar kolom tetap sama dengan Issue lain

**Screenshot**: Simpan sebagai `uji-url-panjang.png`

---

### Skenario 4: Issue Tanpa Judul Berita
**Data**: Issue #4 tanpa Judul Berita

**Cara Uji**:
1. Cari Issue #4 (Kategori "Kesehatan") di tabel
2. Periksa kolom "Judul Berita" dan "Sumber"

**Expected**:
- ✓ Kolom "Judul Berita" berisi "-"
- ✓ Kolom "Sumber" berisi "-"
- ✓ Issue tetap tampil dengan 1 baris (tidak hilang)
- ✓ Kolom "Instansi" dan "Rekomendasi" tetap tampil normal

**Screenshot**: Simpan sebagai `uji-tanpa-judul.png`

---

### Skenario 5: Rowspan Melintasi Halaman
**Data**: Issue #5 dengan 15 Judul Berita + 3 Rekomendasi panjang

**Cara Uji**:
1. Scroll ke halaman 2 (jika Issue #5 melintasi halaman)
2. Periksa apakah sel dengan rowspan (No, Kategori, Instansi, Rekomendasi) tetap tampil
3. Periksa apakah ada teks yang terpotong atau hilang

**Expected**:
- ✓ Sel dengan rowspan tetap tampil di halaman berikutnya
- ✓ Tidak ada teks yang terpotong di batas halaman
- ✓ Garis border tetap rapi di batas halaman
- ✓ Tidak ada halaman kosong yang tidak perlu

**Jika Gagal**: 
- Jika sel rowspan tidak tampil atau terpotong, catat error ini
- Ini indikasi mPDF tidak mendukung rowspan melintasi page-break
- Perlu fallback ke nested table (dengan perbaikan yang sudah direncanakan)

**Screenshot**: Simpan sebagai `uji-rowspan-lintas-halaman.png`

---

### Skenario 6: Header Tidak Berulang
**Cara Uji**:
1. Scroll ke halaman 2 Bagian B (jika ada)
2. Periksa apakah header tabel berulang

**Expected**:
- ✓ Header (baris "No. | Kategori Isu | Jumlah Aduan | ...") HANYA tampil sekali
- ✓ Tidak ada header tambahan di halaman berikutnya
- ✓ Halaman berikutnya langsung menampilkan data Issue

**Screenshot**: Simpan sebagai `uji-header.png`

---

### Skenario 7: Tautan Sumber Berfungsi
**Cara Uji**:
1. Klik pada judul berita di kolom "Judul Berita"
2. Periksa apakah tautan terbuka di browser

**Expected**:
- ✓ Judul berita adalah link yang bisa diklik
- ✓ Klik membuka URL yang sesuai (meskipun URL adalah contoh)
- ✓ Warna link hitam (bukan biru default)
- ✓ Tidak ada garis bawah (underline)

**Screenshot**: Simpan sebagai `uji-tautan.png` (cursor hover pada link)

---

## Kriteria Keberhasilan

Perbaikan dianggap **BERHASIL** jika semua skenario di atas lulus dengan ✓.

Perbaikan dianggap **GAGAL** jika salah satu dari kriteria berikut tidak terpenuhi:
- Garis vertikal tidak lurus atau putus di tengah
- Lebar kolom berubah pada teks panjang
- Font mengecil pada teks panjang
- Rowspan melintasi halaman tidak bekerja (teks hilang/terpotong)

---

## Troubleshooting

### Jika Teks Panjang Tidak Wrap
**Diagnosis**: Zero-width space tidak dipahami oleh mPDF versi yang dipakai.

**Solusi**:
1. Cek versi mPDF: `docker compose exec laravel.test composer show mpdf/mpdf`
2. Jika versi < 8.1, upgrade: `composer update mpdf/mpdf`
3. Jika tetap gagal, ganti helper function dengan `<wbr>` tag:
   ```php
   function insertSoftBreaks($text, $maxLength = 50) {
       return preg_replace('/(.{' . $maxLength . '})/u', '$1<wbr>', $text);
   }
   ```

### Jika Rowspan Melintasi Halaman Gagal
**Diagnosis**: mPDF bug atau keterbatasan pada rowspan besar.

**Solusi**: Gunakan fallback nested table dengan perbaikan:
1. Buka `partials/bagian-b-tabel.blade.php`
2. Kembalikan ke struktur nested table
3. Tambahkan fix padding:
   ```php
   <td class="b-td-nested" colspan="2" style="padding: 0 !important;">
   ```
4. Gunakan lebar eksplisit pada nested table:
   ```php
   <col style="width: 47.8mm;">
   <col style="width: 23.3mm;">
   ```

### Jika Font Mengecil
**Diagnosis**: mPDF opsi `shrink_tables_to_fit` aktif.

**Solusi**: Nonaktifkan pada controller `DRecomendationController`:
```php
$mpdfAB = new Mpdf([
    // ... konfigurasi lain
    'shrink_tables_to_fit' => 0,
]);
```

---

## Pelaporan Hasil

Setelah semua skenario diuji, buat laporan dengan format:

```
=== HASIL PENGUJIAN TABEL BAGIAN B ===
Tanggal: [tanggal]
Tester: [nama]
Rekomendasi ID: [id]

Skenario 1: [✓ / ✗] [catatan jika gagal]
Skenario 2: [✓ / ✗] [catatan jika gagal]
Skenario 3: [✓ / ✗] [catatan jika gagal]
Skenario 4: [✓ / ✗] [catatan jika gagal]
Skenario 5: [✓ / ✗] [catatan jika gagal]
Skenario 6: [✓ / ✗] [catatan jika gagal]
Skenario 7: [✓ / ✗] [catatan jika gagal]

Kesimpulan: [BERHASIL / GAGAL / BERHASIL DENGAN CATATAN]

Screenshot: [daftar file screenshot]

Catatan tambahan:
[tulis catatan jika ada]
```

Simpan laporan sebagai `HASIL-PENGUJIAN-BAGIAN-B.txt`.

---

## Kontak

Jika menemukan masalah atau memerlukan bantuan:
1. Simpan screenshot masalah
2. Catat ID Rekomendasi yang diuji
3. Catat pesan error (jika ada)
4. Hubungi tim pengembang
