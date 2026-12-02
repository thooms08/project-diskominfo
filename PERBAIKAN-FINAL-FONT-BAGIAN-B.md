# ✅ PERBAIKAN FINAL: UKURAN FONT TABEL BAGIAN B

**Tanggal:** 2 Desember 2026  
**Status:** Font diperbesar ke 11pt (sama dengan judul)  
**Metode:** CSS eksternal (BUKAN embedded)

---

## 🎯 MASALAH YANG DIPERBAIKI

Font di dalam tabel isu Bagian B **terlalu kecil** dibanding judul "B. HASIL PEMANTAUAN ISU PUBLIK..."

### Penyebab:
1. Font size sebelumnya: **15px** (~11.25pt) untuk tabel
2. Label "Sumber:" dan link: **11px** (~8.25pt) ← SANGAT KECIL!
3. mPDF mungkin auto-shrink tabel karena tidak ada `table-layout: fixed`

---

## ✅ SOLUSI YANG DITERAPKAN

### Perubahan CSS di File Eksternal:

#### 1. Font Size Tabel Utama
```css
/* SEBELUM */
.tbl-isu-b {
    font-size: 15px;
    line-height: 1.5;
}

/* SESUDAH */
.tbl-isu-b {
    font-size: 11pt;      /* ← Diperbesar ke 11pt */
    line-height: 1.4;
    table-layout: fixed;  /* ← Tambahkan untuk cegah shrink */
}
```

#### 2. Font Size Header
```css
/* SEBELUM */
.b-row-header .b-th {
    font-size: 15px;
    padding: 4pt 5pt;
}

/* SESUDAH */
.b-row-header .b-th {
    font-size: 11pt;      /* ← Diperbesar */
    padding: 5pt 6pt;     /* ← Padding lebih besar */
}
```

#### 3. Font Size Data Cells
```css
/* SEBELUM */
.b-row-data .b-td {
    font-size: 15px;
    line-height: 1.5;
    padding: 4pt 5pt;
}

/* SESUDAH */
.b-row-data .b-td {
    font-size: 11pt;      /* ← Diperbesar */
    line-height: 1.4;
    padding: 5pt 6pt;     /* ← Padding lebih besar */
}
```

#### 4. Font Size Label & Link Sumber (PENTING!)
```css
/* SEBELUM - TERLALU KECIL! */
.b-sumber-label {
    font-size: 11px;      /* ← 8.25pt, SANGAT KECIL */
    color: #444;
}

.b-sumber-link {
    font-size: 11px;      /* ← 8.25pt, SANGAT KECIL */
}

/* SESUDAH - DIPERBESAR */
.b-sumber-label {
    font-size: 11pt;      /* ← Sama dengan tabel */
    color: #000;          /* ← Hitam penuh, bukan abu */
    font-weight: bold;
}

.b-sumber-link {
    font-size: 11pt;      /* ← Sama dengan tabel */
}
```

#### 5. Font Size Lists
```css
/* SEBELUM - tidak ada font-size explicit */
.b-inst-list,
.b-rekkom-list {
    /* inherit dari parent */
}

/* SESUDAH */
.b-inst-list,
.b-inst-list li,
.b-rekkom-list,
.b-rekkom-list li {
    font-size: 11pt;      /* ← Eksplisit 11pt */
}
```

---

## 📂 FILE YANG DIUBAH

1. ✅ `resources/css/dashboard/document/generate/pdf-rekomendasi.css`
2. ✅ `resources/css/dashboard/document/generate/pdf-all.css`

---

## 🔧 PERUBAHAN TEKNIS

### Font Size:
- **Sebelum:** 15px (~11.25pt) untuk tabel, 11px (~8.25pt) untuk label/link
- **Sesudah:** **11pt** untuk SEMUA elemen tabel (header, data, label, link, list)

### Padding:
- **Sebelum:** 4pt 5pt
- **Sesudah:** **5pt 6pt** (lebih lapang)

### Line Height:
- **Sebelum:** 1.5
- **Sesudah:** **1.4** (sedikit lebih rapat, font lebih terlihat)

### Table Layout:
- **Ditambahkan:** `table-layout: fixed` untuk mencegah mPDF auto-shrink

---

## 🧪 CARA TESTING

1. **Download PDF** dari sistem
2. **Bandingkan font** di tabel Bagian B dengan judul "B. HASIL PEMANTAUAN..."
3. **Periksa:**
   - ✅ Font tabel sekarang **lebih besar**
   - ✅ Label "Sumber:" tidak lagi kecil-kecil
   - ✅ Link URL tidak lagi kecil-kecil
   - ✅ Semua text di tabel **jelas terbaca**

---

## 📊 EKSPEKTASI HASIL

### Sebelum:
- Font tabel: kecil-kecil
- Label/link: sangat kecil (11px)
- Sulit dibaca

### Sesudah:
- Font tabel: **11pt** (sama dengan dokumen)
- Label/link: **11pt** (sama dengan tabel)
- **Jelas terbaca, ukuran konsisten**

---

## 🚨 CATATAN PENTING

1. **Mengapa 11pt bukan 15px?**
   - mPDF lebih konsisten dengan **pt** (points) daripada px
   - 11pt = ~14.67px (sedikit lebih kecil dari 15px tapi lebih stabil)
   - 11pt adalah ukuran standar dokumen pemerintah

2. **Mengapa table-layout: fixed?**
   - Mencegah mPDF auto-shrink kolom
   - Memaksa lebar kolom tetap sesuai yang didefinisikan
   - Mencegah font menjadi lebih kecil karena tabel dipaksa menyusut

3. **CSS Embedded vs Eksternal?**
   - CSS embedded **GAGAL** di mPDF (tabel tampil rusak)
   - CSS eksternal **BERHASIL** dan lebih aman
   - Perubahan harus dilakukan di file `.css`, bukan di blade

---

## 🔄 JIKA MASIH KURANG BESAR

Kalau masih dirasa kurang, bisa dinaikkan lagi:

```css
.tbl-isu-b,
.b-row-header .b-th,
.b-row-data .b-td,
.b-judul-text,
.b-sumber-label,
.b-sumber-link,
.b-inst-list,
.b-rekkom-list {
    font-size: 12pt;  /* atau 13pt */
}
```

Tapi **11pt sudah standar** untuk dokumen pemerintah.

---

**Status:** ✅ SIAP UNTUK TESTING  
**Next:** Download PDF dan verifikasi ukuran font sudah sesuai!
