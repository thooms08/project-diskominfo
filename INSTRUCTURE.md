# INSTRUCTUR.md — Ubah Ukuran Kotak TTE (Tanda Tangan Elektronik) Menjadi 7 × 2,5 cm

> Baca SELURUH file ini sebelum mengubah apa pun.
> Tugas kamu HANYA satu: mengubah ukuran **kotak TTE** di **output PDF** (Bagian C surat rekomendasi) menjadi **lebar 7 cm × tinggi 2,5 cm**.
> Ukuran ini diminta oleh mentor. **Jangan mengubah hal lain apa pun.**

---

## 1. YANG DIUBAH

Kotak TTE adalah kotak ber-border yang berisi logo Karawang di kiri dan teks di kanan:

```
┌────────────────────────────────────────┐
│ (logo)   Ditandatangani secara          │
│          elektronik oleh:               │
│          POLTAK S.M.L TORUAN, S.S.T.P., │
│          M.M.                           │
│          Pembina Utama Muda             │
└────────────────────────────────────────┘
```

Target ukuran kotak (termasuk garis tepi): **7 cm (lebar) × 2,5 cm (tinggi)**.
Kondisi sekarang (hasil ukur pada replika): ± 8,05 cm × 2,18 cm, jadi lebar harus dikecilkan dan tinggi dibesarkan.

## 2. ATURAN KERAS (JANGAN DILANGGAR)

1. **Hanya boleh mengubah 4 file, dan hanya bagian TTE di dalamnya:**
   - `resources/views/dashboard/document/generate/pdf-rekomendasi.blade.php`
   - `resources/views/dashboard/document/generate/pdf-all.blade.php`
   - `resources/css/dashboard/document/generate/pdf-rekomendasi.css`
   - `resources/css/dashboard/document/generate/pdf-all.css`
2. **Di file blade**, satu-satunya perubahan yang diizinkan adalah mengganti `<br><br>` di dalam `<td class="tte-text-cell">` (langkah 1). Tidak ada perubahan lain.
3. **Di file CSS**, hanya boleh mengubah/menambah aturan berawalan `.tte-` (langkah 2).
4. **Dilarang menyentuh:**
   - Teks "KEPALA DINAS KOMUNIKASI DAN INFORMATIKA / KABUPATEN KARAWANG" dan class `.ttd-label-cell`, `.ttd-spacer-cell`, `.ttd-outer`, `.ttd-wrap`, `.ttd-box-cell`
   - Isi teks TTE (nama, jabatan, kalimat "Ditandatangani secara elektronik oleh:")
   - Tembusan, Bagian A, Bagian B (tabel isu), Bagian C selain kotak TTE
   - Margin halaman, tag `<pagebreak>`, konfigurasi `new Mpdf([...])`
   - Semua controller (`DRecomendationController.php`, `DocumentController.php`)
   - **Semua file pratinjau/preview** (`p-rekomendasi.blade.php`, `p-rekomendasi.css`, dan JS preview)
   - Model, Route, Migration
5. **Dilarang refactor, rename class, atau "merapikan" apa pun.** Jangan ubah ukuran font di luar `.tte-text-cell`.
6. Kalau perlu mengubah sesuatu di luar daftar yang diizinkan, **berhenti dan tanyakan**, jangan menebak.

## 3. HASIL UJI (sudah dibuktikan, jangan diulang)

Pengujian memakai mPDF 8.2.5 dengan struktur dan CSS TTE yang sama dengan project ini:

- `width: 7cm` pada `.tte-box-table` **dipatuhi** mPDF → lebar luar 7,0 cm.
- `height` pada **tabel** (`.tte-box-table`) atau pada `tr` **tidak dipatuhi** mPDF (tinggi hanya mengikuti isi). Tinggi harus dipasang pada **`td`**.
- `height: 2.52cm` pada `td` menghasilkan tinggi luar kotak **2,50 cm** (selisih 0,02 cm karena garis tepi).
- Dengan padding dan jarak lama (`padding: 6pt 8pt` dan `<br><br>`), isi kotak setinggi ± 2,87 cm sehingga kotak membengkak melebihi 2,5 cm. Karena itu padding dikecilkan dan `<br><br>` diganti spacer berukuran tetap supaya isi muat.

## 4. LANGKAH PERBAIKAN

### Langkah 1 — Ganti `<br><br>` di kedua file blade

Di `pdf-rekomendasi.blade.php` **dan** `pdf-all.blade.php`, di dalam `<td class="tte-text-cell">`, ganti:

```blade
<div>Ditandatangani secara elektronik oleh:</div>
<br><br>
<div style="font-weight:bold;">POLTAK S.M.L TORUAN, S.S.T.P., M.M.</div>
```

menjadi:

```blade
<div>Ditandatangani secara elektronik oleh:</div>
<div class="tte-gap">&nbsp;</div>
<div style="font-weight:bold;">POLTAK S.M.L TORUAN, S.S.T.P., M.M.</div>
```

Hanya baris `<br><br>` yang diganti. Baris lain di dalam kotak TTE tidak boleh berubah.

### Langkah 2 — Ubah aturan `.tte-*` di kedua file CSS

Di `pdf-rekomendasi.css` **dan** `pdf-all.css`, cari aturan yang sudah ada, lalu ubah **nilainya** menjadi seperti berikut (edit di tempat, jangan menambah duplikat). Aturan `.tte-gap` adalah baru, tambahkan tepat di bawah `.tte-text-cell`.

```css
.tte-box-table {
    width: 7cm;
    border: 1pt solid #000;
    border-collapse: collapse;
}

.tte-box-table td {
    padding: 3pt 6pt;
    vertical-align: middle;
    height: 2.52cm;
}

.tte-logo-cell {
    width: 36pt;
    text-align: center;
}

.tte-logo {
    width: 32pt;
    height: auto;
}

.tte-text-cell {
    font-size: 11px;
    line-height: 1.25;
    text-align: left;
}

.tte-gap {
    height: 8pt;
    line-height: 8pt;
    font-size: 6pt;
}
```

Catatan penting:
- **Jangan** memindahkan `height` ke `.tte-box-table` atau `tr`; tidak akan berpengaruh di mPDF.
- **Jangan** mengubah `height: 2.52cm` menjadi `2.5cm`; hasilnya jadi 2,48 cm.
- **Jangan** menambah `!important`.
- Kalau aturan `.tte-box-table td` lama berada di bawah atau terpisah dari yang baru, pastikan hanya ada satu definisi akhir dengan nilai di atas.

### Langkah 3 — Bersihkan cache dan uji

```
php artisan view:clear
```

Generate PDF dari (a) halaman surat rekomendasi tunggal dan (b) PDF gabungan (`pdf-all`). Keduanya harus menghasilkan kotak TTE yang sama.

## 5. CARA MENGUKUR (wajib dilakukan)

Ukur kotak TTE di PDF hasil generate, dari garis tepi luar kiri ke kanan dan dari garis tepi atas ke bawah:
- Buka PDF di viewer dengan zoom 100% dan pakai alat pengukur (mis. Adobe Acrobat: Tools → Measure), **atau**
- Render ke gambar 200 dpi (`pdftoppm -r 200 -png file.pdf out`) lalu ukur jumlah pixel: 1 cm = 78,74 px.

Toleransi: lebar 7,0 cm ± 0,1 cm dan tinggi 2,5 cm ± 0,1 cm.

## 6. KRITERIA SELESAI

- [ ] Lebar kotak TTE = 7 cm (± 0,1) dan tinggi = 2,5 cm (± 0,1) di PDF tunggal **dan** PDF gabungan.
- [ ] Semua teks (kalimat pembuka, nama, jabatan) dan logo **berada di dalam kotak**, tidak terpotong dan tidak keluar garis tepi.
- [ ] Teks "KEPALA DINAS KOMUNIKASI DAN INFORMATIKA / KABUPATEN KARAWANG" di atas kotak tidak berubah posisi atau ukuran.
- [ ] Kotak tetap berada di sisi kanan, rata kiri terhadap judul jabatan, sama seperti sebelumnya.
- [ ] Tembusan tetap berada di bawah TTE dan tidak bergeser ke halaman baru akibat perubahan ini (kecuali memang sebelumnya sudah begitu).
- [ ] `git diff` hanya menampilkan 4 file di bagian 2, dan di blade hanya baris `<br><br>` yang berubah.
- [ ] File preview, controller, dan Bagian A/B tidak berubah.

## 7. JIKA ADA MASALAH

- Kalau isi tidak muat dan kotak membengkak lebih dari 2,6 cm, **jangan mengubah font, nama, atau ukuran kotak**. Laporkan angka yang terukur dan kemungkinan penyebabnya.
- Kalau logo sebenarnya (`logo-karawangkab.png`) punya rasio yang membuat tinggi logo lebih dari ± 2 cm, laporkan. Jangan memotong atau mengubah file logo.
- Kalau satuan "7 × 2,5" ternyata bukan sentimeter, berhenti dan tanyakan ke pemberi tugas. Asumsi file ini adalah **centimeter**, lebar × tinggi.

## 8. FORMAT LAPORAN AKHIR

1. File yang diubah (path lengkap) dan ringkasan perubahan 1–2 baris per file.
2. Hasil ukur kotak TTE (lebar × tinggi dalam cm) di PDF tunggal dan PDF gabungan.
3. Konfirmasi eksplisit: "Hanya kotak TTE yang diubah. Preview, controller, margin, `<pagebreak>`, Bagian A/B, dan teks TTE tidak diubah."
4. Hal yang tidak bisa dipastikan atau masih tersisa.