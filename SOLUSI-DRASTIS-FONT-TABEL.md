# SOLUSI DRASTIS: Hapus table-layout:fixed dan colgroup

**Tanggal:** 2 Desember 2026  
**Status:** PERUBAHAN DRASTIS - Biarkan mPDF atur lebar otomatis

---

## 🔴 MASALAH DARI PDF HASIL

Setelah melihat PDF yang dirender, terlihat jelas bahwa **tabel Bagian B dikecilkan ekstrem** oleh mPDF. Font terlihat SANGAT kecil dibanding Bagian A dan C.

**Root cause yang sebenarnya:**
- `table-layout: fixed` memaksa tabel menggunakan lebar kolom yang didefinisikan
- `<colgroup>` dengan lebar total 242mm terlalu ketat untuk landscape
- mPDF **menyusutkan seluruh tabel** (termasuk font) agar muat dalam area yang tersedia
- Hasilnya: font 15px terrender menjadi seperti 8-9px

---

## ✅ SOLUSI DRASTIS

**Hapus constraint yang terlalu ketat dan biarkan mPDF menghitung lebar otomatis:**

### 1. Hapus `table-layout: fixed` di CSS

**File:** 
- `resources/css/dashboard/document/generate/pdf-rekomendasi.css`
- `resources/css/dashboard/document/generate/pdf-all.css`

```css
/* SEBELUM - Memaksa fixed layout */
.tbl-isu-b {
    table-layout: fixed; /* ← DIHAPUS */
    width: 100%;
}

/* SESUDAH - Biarkan auto */
.tbl-isu-b {
    width: 100%;
    /* table-layout dihapus, default = auto */
}
```

### 2. Hapus `<colgroup>` di Template

**File:** `resources/views/dashboard/document/generate/partials/bagian-b-tabel.blade.php`

```html
<!-- SEBELUM - Lebar kolom dipaksa -->
<table class="tbl-isu-b">
    <colgroup>
        <col style="width: 9.7mm;">
        <col style="width: 30.2mm;">
        ... (7 kolom total 242mm)
    </colgroup>
    <tbody>

<!-- SESUDAH - Lebar otomatis dari konten -->
<table class="tbl-isu-b">
    <tbody>
```

---

## 📋 DAMPAK PERUBAHAN

### Yang Berubah:
✅ Lebar kolom **ditentukan otomatis** oleh mPDF berdasarkan konten  
✅ Font **TIDAK disusutkan** lagi, tetap 15px asli  
✅ Kolom dengan teks panjang akan lebih lebar secara proporsional  
✅ Tabel bisa lebih lebar/sempit tergantung konten, tapi font konsisten  

### Yang Mungkin Terjadi:
⚠️ Kolom "No." dan "Aduan" mungkin sedikit lebih lebar dari sebelumnya  
⚠️ Proporsi kolom bisa berbeda (tergantung konten terpanjang)  
⚠️ Jika konten sangat panjang, tabel bisa melebar keluar margin  

**TAPI:** Ini lebih baik daripada font kecil-kecil yang tidak terbaca!

---

## 🎯 FILOSOFI BARU

**SEBELUM:** "Paksa kolom pas di lebar yang kita tentukan, font dikecilkan kalau perlu"  
**SEKARANG:** "Font harus 15px konsisten, biarkan kolom menyesuaikan"

Ini sesuai dengan instruksi: **"Lebih baik isi tabel melebar ke bawah, daripada harus kecil-kecil"**

---

## 🧪 TESTING (WAJIB!)

```bash
# 1. Clear cache
php artisan cache:clear
php artisan view:clear

# 2. Restart server kalau perlu
```

**Lalu generate PDF baru dan cek:**

1. ✓ Font tabel Bagian B **SAMA BESAR** dengan Bagian A/C (tidak lagi kecil-kecil)
2. ✓ Teks terbaca jelas tanpa perlu zoom
3. ✓ Lebar kolom proporsional dengan konten
4. ⚠️ Jika ada kolom yang terlalu lebar, kita bisa atur `max-width` di CSS per kolom (bukan colgroup)

---

## 📁 FILE YANG DIMODIFIKASI

1. ✅ `resources/css/dashboard/document/generate/pdf-rekomendasi.css`
   - Baris ~327-335: Hapus `table-layout: fixed;`

2. ✅ `resources/css/dashboard/document/generate/pdf-all.css`
   - Baris ~428-436: Hapus `table-layout: fixed;`

3. ✅ `resources/views/dashboard/document/generate/partials/bagian-b-tabel.blade.php`
   - Baris ~63-74: Hapus seluruh blok `<colgroup>...</colgroup>`

**Total:** 3 file

---

## 🔧 JIKA MASIH ADA MASALAH

Jika setelah perubahan ini font masih kecil, kemungkinan:

1. **mPDF autosize masih aktif** → Tambahkan di controller:
   ```php
   $mpdf->autoScaleCSS = false;
   $mpdf->shrink_tables_to_fit = 0;
   ```

2. **Font tidak tertanam** → Cek `'default_font' => 'dejavusans'` diganti `'arial'`

3. **Margin terlalu sempit** → Kurangi margin landscape di template

---

**PRIORITAS:** Font konsisten 15px > Lebar kolom eksak  
**FILOSOFI:** Readability over precise column width
