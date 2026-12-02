# UPDATE: Perbaikan Ukuran Font Tabel Bagian B

**Tanggal:** 2 Desember 2026  
**Status:** Perubahan tambahan berdasarkan feedback visual

---

## FEEDBACK

Font tabel Bagian B masih terlihat kecil dibanding Bagian C setelah perubahan pertama (hanya mengganti jenis font dari freesans ke Arial).

**Instruksi:** Lebih baik isi tabel melebar ke bawah, daripada harus kecil-kecil seperti itu.

---

## PERUBAHAN TAMBAHAN

Selain mengganti jenis font, sekarang juga **menyamakan line-height dan padding** dengan Bagian C:

### Yang Diubah (di kedua file CSS):

1. **Line-height tabel:** `1.2` → `1.5` (sama dengan body Bagian C)
2. **Padding sel:** `3pt 4pt` → `4pt 5pt` (memberi ruang napas lebih)

### File yang Dimodifikasi:

- `resources/css/dashboard/document/generate/pdf-rekomendasi.css`
- `resources/css/dashboard/document/generate/pdf-all.css`

### Kode Sebelum dan Sesudah:

```css
/* SEBELUM */
.tbl-isu-b {
    font-family: Arial, Helvetica, sans-serif;
    font-size: 15px;
    line-height: 1.2; /* ← LAMA */
}

.b-row-header .b-th {
    padding: 3pt 4pt; /* ← LAMA */
    font-size: 15px;
}

.b-row-data .b-td {
    padding: 3pt 4pt; /* ← LAMA */
    font-size: 15px;
    line-height: 1.2; /* ← LAMA */
}

/* SESUDAH */
.tbl-isu-b {
    font-family: Arial, Helvetica, sans-serif;
    font-size: 15px;
    line-height: 1.5; /* ← BARU: sama dengan Bagian C */
}

.b-row-header .b-th {
    padding: 4pt 5pt; /* ← BARU: lebih lapang */
    font-size: 15px;
}

.b-row-data .b-td {
    padding: 4pt 5pt; /* ← BARU: lebih lapang */
    font-size: 15px;
    line-height: 1.5; /* ← BARU: sama dengan Bagian C */
}
```

---

## RINGKASAN LENGKAP SEMUA PERUBAHAN

Dari kode original sampai sekarang:

| Properti | Original | Perubahan 1 | Perubahan 2 (Sekarang) |
|----------|----------|-------------|------------------------|
| **font-family** | freesans, Arial | Arial, Helvetica | Arial, Helvetica ✓ |
| **font-size** | 15px | 15px | 15px ✓ |
| **line-height** | 1.2 | 1.2 | **1.5** ✓ |
| **padding** | 3pt 4pt | 3pt 4pt | **4pt 5pt** ✓ |
| **Lebar kolom total** | 245.0mm | 242.0mm | 242.0mm ✓ |

✓ = Sekarang sama/konsisten dengan Bagian C

---

## DAMPAK YANG DIHARAPKAN

✅ **Font terlihat sama besar** dengan Bagian C (ukuran, jenis, spasi)  
✅ **Teks lebih mudah dibaca** karena line-height lebih lapang  
✅ **Tabel lebih tinggi** (melebar ke bawah) - ini yang diinginkan  
📋 **Trade-off:** Tabel mungkin lebih sering page break, tapi ini lebih baik daripada font kecil

---

## CARA TESTING

1. **Clear cache:**
   ```bash
   php artisan cache:clear
   php artisan view:clear
   ```

2. **Render PDF** dan bandingkan visual:
   - Buka tabel Bagian B dan paragraf Bagian C berdampingan
   - Zoom 100% di PDF viewer
   - Font seharusnya terlihat **sama besar dan sama lapang**

3. **Verifikasi:**
   - ✓ Ukuran font visual sama
   - ✓ Spasi antar baris sama
   - ✓ Teks tidak terlalu rapat/sempit
   - ✓ Tabel tetap rapi (garis lurus, tidak ada teks terpotong)

---

## CATATAN PENTING

Jika masih terlihat berbeda setelah perubahan ini, kemungkinan penyebab:

1. **Cache belum di-clear** → Jalankan `php artisan cache:clear && php artisan view:clear`
2. **Browser cache** (jika test dari preview web) → Hard refresh (Ctrl+Shift+R)
3. **Font Arial tidak terinstall** di server → mPDF substitusi font lain
4. **Konfigurasi mPDF** memaksa shrink tabel → Perlu cek di DocumentController

---

**Next Step:** Test render PDF dan lihat apakah font sekarang konsisten dengan Bagian C.
