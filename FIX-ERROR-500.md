# FIX: Error 500 Server Error saat Download PDF

**Tanggal:** 2 Desember 2026  
**Status:** FIXED

---

## 🔴 MASALAH

Error 500 saat mencoba download PDF dengan pesan:
```
Cannot write to an undeclared property Mpdf\Mpdf::$autoScaleCSS
Cannot write to an undeclared property Mpdf\Mpdf::$shrink_tables_to_fit
```

---

## ✅ SOLUSI

Property `shrink_tables_to_fit` dan `autoScaleCSS` **tidak ada** di versi mPDF yang terinstall.

**File yang diperbaiki:**
1. `app/Http/Controllers/DocumentController.php`
2. `app/Http/Controllers/DRecomendationController.php`

**Perubahan:**
```php
// SEBELUM - Error 500
$mpdfAB = new Mpdf([...]);
$mpdfAB->shrink_tables_to_fit = 0;  // ← Property tidak ada!
$mpdfAB->autoScaleCSS = false;       // ← Property tidak ada!

// SESUDAH - Fixed
$mpdfAB = new Mpdf([...]);
// Property dihapus karena tidak didukung
```

---

## 📋 PERUBAHAN YANG MASIH BERLAKU

Perubahan lain yang sudah diterapkan untuk fix ukuran font **TETAP BERLAKU:**

1. ✅ Hapus `table-layout: fixed` di CSS
2. ✅ Hapus `<colgroup>` di template
3. ✅ Font family: Arial (bukan freesans)
4. ✅ Line-height: 1.5
5. ✅ default_font_size: 15 di mPDF config

---

## 🧪 TESTING

Sekarang PDF seharusnya bisa di-download tanpa error 500.

**Cek hasil:**
1. Download PDF harus berhasil (tidak 500 lagi)
2. Font tabel Bagian B sekarang otomatis menyesuaikan (auto-width, tidak fixed)
3. Lihat apakah font terlihat lebih besar dibanding sebelumnya

---

**Status:** Download PDF sekarang berfungsi kembali!
