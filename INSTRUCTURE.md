# INSTRUCTUR.md — Samakan PRATINJAU (Preview) Surat Rekomendasi dengan Output PDF

> Baca SELURUH file ini sebelum mengubah apa pun.
> Tugas kamu HANYA satu: membuat tampilan **pratinjau di browser** terlihat sama dengan **output PDF** yang sudah final.

---

## 0. ATURAN KERAS (JANGAN DILANGGAR)

1. **PDF sudah benar. Jangan diubah sama sekali.** Itu adalah acuan (sumber kebenaran), bukan target perbaikan.
2. **Dilarang menyentuh file berikut** (baca boleh, ubah tidak boleh):
   - `resources/views/dashboard/document/generate/pdf-rekomendasi.blade.php`
   - `resources/views/dashboard/document/generate/pdf-all.blade.php`
   - `resources/css/dashboard/document/generate/pdf-rekomendasi.css`
   - `resources/css/dashboard/document/generate/pdf-all.css`
   - `app/Http/Controllers/DRecomendationController.php`
   - `app/Http/Controllers/DocumentController.php`
   - Semua Model, Migration, Route, dan file lain di luar daftar "BOLEH DIUBAH" di bawah.
3. **Dilarang refactor, rename, merapikan, atau "memperbaiki sekalian"** hal lain yang tidak diminta. Jangan ubah nama `id`, nama class yang sudah dipakai JS, nama fungsi, atau struktur data.
4. **Dilarang mengubah logika bisnis** (validasi form, simpan data, bundle, activity log, dsb).
5. **Dilarang menambah library/package/framework baru.** Cukup HTML, CSS, JS yang sudah ada.
6. **Ubah sekecil mungkin.** Kalau sebuah masalah bisa diselesaikan lewat CSS, jangan ubah JS. Kalau bisa lewat 1 baris, jangan tulis 20 baris.
7. Kalau ada hal yang tidak jelas atau butuh mengubah file di luar daftar BOLEH, **berhenti dan tanyakan**, jangan menebak.

## 1. FILE YANG BOLEH DIUBAH (hanya ini)

Cari file-file preview berikut di repo (nama bisa sedikit berbeda, cari dengan `grep` untuk `paperMeasure`, `previewPages`, `prevIsuTable`):

- Blade preview: `p-rekomendasi.blade.php`
- CSS preview: `p-rekomendasi.css`
- JavaScript preview: file JS yang mengisi `#previewPages` dan `#prevIsuTable` (paginasi + render baris tabel). Cari dengan `grep -rn "paperMeasure\|previewPages\|prevIsuTable" resources/`.

## 2. LANGKAH KERJA WAJIB (urut)

1. **Baca dulu** (jangan ubah): blade PDF, CSS PDF, controller PDF (bagian `new Mpdf([...])`), lalu blade preview, CSS preview, JS preview.
2. **Catat** (di jawaban akhir) perbedaan antara PDF dan preview yang kamu temukan, sebelum mengubah.
3. **Kerjakan satu masalah per langkah**, urutan: A (kop) → B (margin & font) → C (tabel Bagian B) → D (Bagian C) → E (paginasi JS). Setelah tiap langkah, pastikan preview masih tampil dan tidak error di console.
4. Jangan lanjut ke langkah berikutnya kalau langkah sebelumnya merusak tampilan atau memunculkan error JS.
5. Di akhir, buat laporan sesuai bagian 6.

## 3. DATA ACUAN DARI PDF (sudah final, jangan diubah)

Konfigurasi mPDF: A4, `margin_top 5`, `margin_right 15`, `margin_bottom 21`, `margin_left 17.5` (mm), font isi 15px.

| Halaman | Orientasi | Atas | Kanan | Bawah | Kiri |
|---|---|---|---|---|---|
| A (halaman 1) | Portrait | 5mm | 15mm | 21mm | 17.5mm |
| B (tabel) | Landscape | 25mm | 15mm | 15mm | 15mm |
| C (kesimpulan + TTE) | Portrait | 20mm | 15mm | 21mm | 17.5mm (+ padding isi 6mm kiri & kanan lewat `.surat-body-c`) |

> Verifikasi angka pagebreak di atas dengan membaca tag `<pagebreak ...>` di blade PDF. Kalau berbeda, **ikuti blade PDF**.

Struktur penting di PDF:
- Kop surat: logo | teks tengah | spacer, lalu **dua garis**: `.line-thick` (3pt) dan `.line-thin` (1pt). **Garis ini yang hilang di preview.**
- Tabel Bagian B di PDF memakai **7 kolom** (tanpa kolom Tanggal), kelas `tbl-isu-b`, `b-th`, `b-td`, `b-td-*`, lebar kolom: No 4.1% | Kategori 12.5% | Judul Berita 19.7% | Jml Aduan 7.6% | Sumber 9.5% | Instansi 12.4% | Rekomendasi 34.2%.
- Header tabel B ada di dalam `<tbody>` sebagai baris pertama (`b-row-header`), bukan `<thead>`.
- Bagian B isi diberi `margin-left: 10mm` (`.b-section-body`).

## 4. FAKTOR SKALA (preview → PDF)

Preview memakai lebar halaman tetap. Pakai angka ini, jangan mengarang:

- Portrait: lebar **473px** = 210mm → 1mm = **2.252px**, tinggi halaman = **669px**.
- Landscape: lebar **669px** = 297mm, tinggi = **473px**.
- Skala font dari PDF: **0.596** (mis. 15px → **8.9px**, 24px → **14.3px**, 11.5px → **6.85px**, 13px → **7.75px**, 11px → **6.55px**).

Konversi margin (mm → px):

| mm | px |
|---|---|
| 5 | 11 |
| 6 | 13.5 |
| 10 | 22.5 |
| 15 | 34 |
| 17.5 | 39 |
| 20 | 45 |
| 21 | 47 |
| 25 | 56 |

Maka padding area ukur (`.measure-portrait` / `.measure-landscape`) harus:
- Halaman A: `padding: 11px 34px 47px 39px`
- Halaman B: `padding: 56px 34px 34px 34px`
- Halaman C: `padding: 45px 34px 47px 39px` + isi `.surat-body-c` padding kiri/kanan `13.5px`

## 5. DAFTAR MASALAH YANG HARUS DIPERBAIKI

### A. Garis kop surat hilang di preview
- Di blade preview, setelah `</table>` kop, tambahkan:
  ```html
  <div class="line-thick"></div>
  <div class="line-thin"></div>
  ```
- Samakan struktur kop dengan PDF: kolom logo, kolom teks, kolom spacer (class `kop-logo-cell`, `kop-text-cell`, `kop-spacer-cell`, `k-pemerintah`, `k-dinas`, `k-alamat1`, `k-alamat2`).
- Di CSS preview, tambahkan gaya kop hasil skala (nilai dari PDF × 0.596): `.k-dinas` ≈ 14.3px bold, alamat ≈ 6.85px, `.line-thick` ≈ `border-top: 2.4px solid #000`, `.line-thin` ≈ `border-top: 0.8px solid #000`.
- **Jangan** hapus gaya `.kop` yang sudah ada kalau masih dipakai; cukup tambah/timpa.

### B. Margin dan font tidak proporsional
- Ubah `padding` pada `.measure-portrait` dan `.measure-landscape` sesuai bagian 4.
- Set `font-family: Arial, Helvetica, sans-serif; font-size: 8.9px; line-height: 1.5;` pada area ukur dan isi surat.
- Tambah varian `.measure-c` (padding atas 45px) khusus `#paperMeasureC`, karena atas C = 20mm sedangkan A = 5mm.
- Pastikan `.preview-sheet-viewport.landscape` memakai `top/left/right` yang sama dengan padding landscape (56px / 34px / 34px).
- **Penting:** angka padding di CSS dan angka di JS paginasi harus **konsisten**. Cari di JS semua angka tetap untuk tinggi halaman / padding / margin (mis. 669, 473, 13, 40, 47, 56, 45) dan sesuaikan ke nilai di bagian 4. Jangan biarkan ada dua sumber angka yang berbeda.

### C. Tabel Bagian B harus sama dengan PDF (7 kolom)
- Header preview: No. | Kategori Isu | Judul Berita & Sumber | Jml. Aduan | Sumber Platform | Instansi Terkait | Rekomendasi Komunikasi (tanpa kolom Tanggal).
- Tambahkan `<colgroup>` dengan lebar kolom persis seperti bagian 3.
- Gunakan kelas: `tbl-isu tbl-isu-b`, baris header `b-row-header` dengan `th.b-th`, baris data `b-row-data` dengan `td.b-td` + `b-td-no|kategori|berita|aduan|sumber|instansi|rekkom`.
- **JS render baris** (yang mengisi `#prevIsuTable`) harus menghasilkan baris data dengan struktur di atas, 7 sel, tanpa sel Tanggal.
- **JANGAN hapus baris header** saat JS mengisi ulang `#prevIsuTable`. Kalau JS sekarang melakukan `innerHTML = ''` atau sejenisnya, ubah supaya header tetap ada (render ulang header bersama baris data, atau hanya hapus `.b-row-data`).
- Isi sel Judul Berita: judul (tidak tebal), jarak kecil, label "Sumber:" kecil, lalu URL (biru, bergaris bawah, `word-break: break-all`), sama seperti PDF.
- Instansi dan Rekomendasi tampil sebagai daftar bernomor (`b-inst-list`, `b-rekkom-list`) dengan `padding-left ≈ 9.5px`.
- Sel yang memakai `rowspan` (No, Kategori, Jml. Aduan, Instansi, Rekomendasi) harus tetap `rowspan` ketika satu isu punya beberapa judul berita, sama seperti blade PDF.
- Ukuran teks tabel: 8.9px; label/URL sumber: 6.55px; border ≈ 0.45px; padding sel ≈ `1.8px 2.4px`.
- Bagian B isi (`.b-section-body`) diberi `margin-left: 22.5px`.

### D. Bagian C (Kesimpulan, TTE, Tembusan)
- `#paperMeasureC` pakai class `measure-portrait measure-c`.
- Wrapper isi: `class="surat-body surat-body-c"` dengan `padding-left/right: 13.5px`.
- Kotak TTE dan label jabatan harus mengikuti proporsi PDF (kotak di kolom kanan ±45% lebar, spacer kiri ±55%). Ukuran font TTE ≈ 6.55px, label jabatan ≈ 7.75px bold, tembusan ≈ 7.75px.
- Teks kesimpulan mempertahankan baris baru (`white-space: pre-line`) seperti PDF.

### E. Paginasi JS
- Tinggi satu halaman portrait = **669px**, landscape = **473px**.
- Area isi halaman = tinggi halaman − padding atas − padding bawah (sesuai halaman A/B/C masing-masing).
- Pastikan perhitungan potong halaman memakai angka ini, bukan angka lama.
- Jangan ubah mekanisme pagination secara umum (cara clone/ukur/potong). Cukup ganti konstanta dan pastikan baris tabel B yang ber-`rowspan` tidak terpotong di tengah satu isu bila PDF juga tidak memotongnya.

## 6. KRITERIA SELESAI (cek satu per satu)

- [ ] Garis tebal dan garis tipis di bawah kop terlihat di preview.
- [ ] Margin kiri-kanan halaman A, B, dan C di preview proporsional dengan PDF (A dan C sama; B lebih lebar karena landscape).
- [ ] Bagian C tidak lebih mepet dari bagian A.
- [ ] Tabel B di preview punya 7 kolom, urutan dan lebar sama dengan PDF.
- [ ] Header tabel B tidak hilang setelah data diisi atau diubah di form.
- [ ] Jumlah halaman preview kurang lebih sama dengan PDF untuk data yang sama (toleransi: font browser tidak identik dengan DejaVu Sans milik mPDF).
- [ ] Tidak ada error di console browser.
- [ ] `git diff` hanya menampilkan file preview (blade, CSS, JS preview). **Jika ada file lain berubah, kembalikan.**
- [ ] File PDF (blade, CSS, controller) tidak berubah sama sekali.

## 7. FORMAT LAPORAN AKHIR

Tulis ringkas:
1. Daftar file yang diubah (path lengkap).
2. Untuk tiap file: apa yang diubah dan alasannya (maksimal 1–2 baris per perubahan).
3. Hal yang **tidak** bisa dipastikan (mis. perbedaan font browser vs DejaVu Sans) dan saran jika ada.
4. Konfirmasi eksplisit: "File PDF dan controller tidak diubah."

## 8. CATATAN UNTUK AGENT

- Perbedaan font adalah wajar: PDF memakai DejaVu Sans, browser biasanya Arial. Jangan mengubah PDF untuk menyamakannya. Kalau ingin mendekatkan, hanya boleh mengubah `font-family` di CSS preview.
- Kalau sebuah class CSS preview yang lama (mis. `.meta-wrap`, `.surat-title`, `.yth-wrap`) belum ada ukurannya dalam skala, tambahkan di CSS preview dengan angka hasil skala 0.596 dari CSS PDF, jangan ubah CSS PDF.
- Jika setelah mengikuti semua langkah tampilan masih berbeda, **laporkan selisihnya dengan angka** (px / mm) dan tunggu arahan, jangan mengutak-atik file lain.