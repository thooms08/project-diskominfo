# ANALISIS MASALAH FONT TABEL BAGIAN B

**Tanggal:** 2 Desember 2026  
**Status:** File dikembalikan ke semula, CSS embedded GAGAL

---

## ❌ PERCOBAAN YANG GAGAL

### CSS Embedded di Blade Template
- **Hasil:** Tabel tampil seperti teks biasa dengan border aneh
- **Penyebab:** mPDF tidak bisa parse CSS embedded dengan baik di dalam partial blade
- **Kesimpulan:** CSS harus tetap di file `.css` eksternal

---

## 🔍 KONDISI SAAT INI

File dikembalikan ke versi sebelum CSS embedded menggunakan:
```bash
git checkout resources/views/dashboard/document/generate/partials/bagian-b-tabel.blade.php
```

### CSS yang Aktif Sekarang:
Lokasi: `resources/css/dashboard/document/generate/pdf-rekomendasi.css`

```css
/* Tabel utama */
.tbl-isu-b {
    font-family: Arial, Helvetica, sans-serif;
    font-size: 15px;        /* ← Seharusnya cukup besar */
    line-height: 1.5;
}

/* Header */
.b-row-header .b-th {
    font-size: 15px;        /* ← OK */
    padding: 4pt 5pt;
}

/* Data rows */
.b-row-data .b-td {
    font-size: 15px;        /* ← OK */
    padding: 4pt 5pt;
    line-height: 1.5;
}

/* MASALAH ADA DI SINI */
.b-sumber-label {
    font-size: 11px;        /* ← TERLALU KECIL! */
    color: #444;
}
```

---

## 🎯 KEMUNGKINAN PENYEBAB FONT MASIH KECIL

### 1. Label "Sumber:" Terlalu Kecil
- Font size: **11px** (seharusnya 15px)
- Ini membuat bagian sumber terlihat sangat kecil

### 2. mPDF Auto-Shrink Table
- mPDF punya fitur auto-shrink tabel jika terlalu lebar
- Total lebar kolom: **242mm** dari **245mm** tersedia
- Masih risiko di-shrink otomatis

### 3. Property `table-layout` Dihapus
- Sebelumnya: `table-layout: fixed`
- Sekarang: tidak ada
- Ini bisa bikin kolom menyusut otomatis

---

## 💡 SOLUSI YANG DISARANKAN

### OPSI 1: Perbaiki Font Size Label Sumber (RECOMMENDED)
Ubah di CSS eksternal:
```css
.b-sumber-label {
    font-size: 15px;        /* dari 11px */
    font-weight: bold;
    color: #000;            /* dari #444 */
}
```

### OPSI 2: Tambahkan `table-layout: fixed` Kembali
```css
.tbl-isu-b {
    table-layout: fixed;    /* Paksa kolom tidak menyusut */
    width: 100%;
}
```

### OPSI 3: Naikkan Font Size Semua Elemen
```css
.tbl-isu-b {
    font-size: 16px;        /* dari 15px */
}
.b-row-header .b-th {
    font-size: 16px;
}
.b-row-data .b-td {
    font-size: 16px;
}
```

---

## 🚨 CATATAN PENTING

1. **CSS embedded di blade TIDAK BEKERJA** untuk mPDF
2. Perubahan harus dilakukan di file CSS eksternal
3. Setelah ubah CSS, harus **clear cache**: `php artisan view:clear`
4. Test dengan download PDF baru (bukan yang sudah ter-cache)

---

## 📂 FILE YANG HARUS DIUBAH

Jika ingin perbaiki:
1. `resources/css/dashboard/document/generate/pdf-rekomendasi.css`
2. `resources/css/dashboard/document/generate/pdf-all.css` (untuk surat gabungan)

**JANGAN** ubah file blade lagi untuk embed CSS!

---

**Next Step:** Pilih salah satu opsi dan test hasilnya.
