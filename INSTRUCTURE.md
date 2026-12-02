# INSTRUCTURE: Samakan ukuran font tabel Bagian B dengan Bagian C (+ tautan sumber opsional di backend)

## Status (yang sudah benar, JANGAN diubah)
Format tabel Bagian B sudah disetujui: struktur `rowspan`, garis, lebar kolom tetap, header hanya satu kali, daftar bernomor pada Instansi dan Rekomendasi, dan **tautan sumber sudah tampil** (judul, jarak, label "Sumber:" abu-abu kecil, URL biru bergaris bawah, membungkus di dalam sel; tanpa URL maka tidak ada label atau baris kosong). Label "Sumber:" dan URL tetap berukuran 11px seperti acuan yang sudah disetujui.

## Aturan kerja (WAJIB, ini dokumen pemerintah)
1. Jangan berasumsi dan jangan mengarang. Buktikan dengan **mengukur PDF hasil render**, bukan hanya membaca nilai di CSS.
2. Setelah setiap perubahan, render ulang PDF dan periksa.
3. Jangan mengubah hal di luar pekerjaan di bawah. Jika perbaikan berdampak ke hal yang sudah benar, laporkan.
4. Jika ada yang tidak bisa dicapai, katakan terus terang.
5. Di akhir, laporkan apa yang diubah, penyebab yang terbukti, dan hal yang tidak bisa dipastikan.

---

## Pekerjaan 1: Ukuran font tabel Bagian B harus TERLIHAT SAMA dengan Bagian C

### Gejala
Pada PDF, teks di tabel Bagian B tampak **lebih kecil** daripada teks Bagian C (dan Bagian A), padahal pada CSS nilai ukurannya tampak sama (15px). Pemilik sistem meminta ukuran teks tabel **sama dengan Bagian C**.

### Temuan dari kode (belum terbukti, wajib dikonfirmasi lewat pengukuran)
- **Jenis font berbeda.** Teks Bagian A dan C memakai font bawaan dokumen, sedangkan tabel Bagian B dipaksa memakai `freesans, Arial, sans-serif`. Dua jenis font berbeda pada nilai px yang sama bisa tampak berbeda besar.
- **Kemungkinan mPDF mengecilkan tabel otomatis.** Total lebar kolom pada `<colgroup>` adalah 245,0 mm, sama persis dengan lebar area yang tersedia (kertas landscape 297 mm dikurangi margin kiri 23 mm dan kanan 19 mm dikurangi indentasi Bagian B 10 mm). Tanpa kelonggaran sama sekali, selisih sekecil apa pun (border, pembulatan) berisiko membuat mPDF menyusutkan tabel agar muat, sehingga huruf mengecil.
- Tinggi baris (line-height) tabel 1.2, sedangkan Bagian C 1.5, sehingga tabel tampak lebih padat. Ini **bukan** ukuran font. **Jangan diubah**; cukup laporkan.

### Langkah (kerjakan berurutan)
1. **Ukur dulu.** Dari PDF hasil render, ekstrak **ukuran font aktual dan nama font** untuk (a) teks tabel Bagian B (judul berita, kategori, instansi, rekomendasi, header), dan (b) teks isi Bagian C. Gunakan alat ekstraksi PDF yang melaporkan font dan ukuran per potongan teks. Catat keempat nilainya di laporan.
2. **Jika ukuran aktual tabel lebih kecil dari nominalnya** (15px = 11,25pt): berarti tabel dikecilkan. Cari penyebab yang terbukti, lalu perbaiki dengan memberi kelonggaran lebar (jumlah lebar kolom sedikit di bawah lebar area yang tersedia, tanpa mengubah proporsi kolom secara mencolok) dan/atau menonaktifkan penyusutan tabel otomatis pada konfigurasi mPDF untuk dokumen ini (periksa nama dan nilai bawaan opsinya pada versi mPDF yang terpasang; jangan menebak). Ukur ulang sampai ukuran aktual sama dengan Bagian C.
3. **Jika ukuran aktual sama tetapi jenis font berbeda:** samakan jenis font dengan Bagian C. Hapus override `freesans` pada elemen tabel Bagian B agar tabel memakai pengaturan font yang sama persis dengan Bagian C. Periksa font yang **benar-benar tertanam** untuk Bagian C di PDF (jangan menebak dari CSS), lalu pastikan tabel memakai font yang sama. 
   - Konsekuensi yang diterima pemilik: font yang lebih lebar membuat lebih banyak teks membungkus dan baris lebih tinggi. Itu wajar. Yang tidak boleh: lebar kolom berubah, garis tidak lurus, teks terpotong, atau tabel melebar/mengecil.
4. Terapkan pada **semua teks tabel**: header, No, Kategori, Jumlah Aduan, Judul Berita, Sumber (nama platform), Instansi, Rekomendasi. Pengecualian yang tetap: label "Sumber:" dan URL tetap 11px.
5. Tinggi baris (line-height), padding, lebar kolom, warna, dan perataan teks **tidak diubah**, kecuali terbukti perlu agar tabel tetap rapi (jika diubah, laporkan alasannya).
6. Paragraf pengantar Bagian B ("Isu yang berkembang...") **tidak diubah** kecuali pemilik meminta.

### Pastikan perubahan dilakukan pada CSS yang benar-benar dimuat
- Template PDF memuat CSS Bagian B dari **dua stylesheet** (stylesheet surat rekomendasi dan stylesheet surat gabungan); salinannya harus **identik**.
- Terdapat file CSS Bagian B terpisah yang **tidak dimuat** oleh template mana pun yang terlihat dan isinya sudah usang (masih versi lama: ukuran 12pt dan nested table). Jangan mengandalkan file itu. Buktikan lewat render stylesheet mana yang berlaku. Sebaiknya satukan CSS Bagian B menjadi satu sumber yang dimuat kedua dokumen dan hapus salinan usang, supaya tidak terjadi perbedaan lagi.

### Uji (render PDF, ukur, dan lihat)
1. Ukuran font aktual teks tabel = ukuran font aktual teks Bagian C (angka hasil ekstraksi dilaporkan). Jenis font yang tertanam juga sama.
2. Bandingkan berdampingan di PDF yang sama (zoom 100%): teks tabel dan teks Bagian C tampak sama besar.
3. Judul string panjang tanpa spasi dan URL sangat panjang: lebar kolom tetap, teks turun ke bawah, huruf tidak mengecil.
4. Satu Isu dengan banyak Judul Berita dan Rekomendasi panjang sehingga tabel melewati lebih dari satu halaman: header tidak berulang, tidak ada teks hilang atau terpotong, garis tetap lurus.
5. Tampilan sama pada PDF surat tunggal dan PDF gabungan.

### Kriteria selesai
- [ ] Ukuran dan jenis font tabel terukur sama dengan Bagian C (angka dilaporkan).
- [ ] Tidak ada penyusutan tabel otomatis.
- [ ] Lebar kolom, garis, header satu kali, dan tautan sumber tidak berubah.
- [ ] CSS yang diubah adalah yang benar-benar dimuat, dan semua salinan identik (atau sudah disatukan).

---

## Pekerjaan 2: Input URL sumber OPSIONAL di backend (periksa dulu, jangan dikerjakan ulang bila sudah selesai)

Pengguna harus bisa menyimpan Judul Berita **tanpa** mengisi URL sumber. Verifikasi dulu apakah ini sudah dikerjakan. Jika sudah, cukup laporkan buktinya (uji simpan dengan dan tanpa URL). Jika belum, kerjakan:

1. **Form (tambah dan ubah):** hapus penanda wajib pada kolom URL sumber (`required`, tanda bintang wajib, dll.).
2. **JavaScript** yang menambah dan mengelola baris Judul Berita: pastikan tidak ada validasi yang memaksa URL terisi.
3. **Backend: identifikasi dulu, lalu ubah.** Telusuri alur simpan dan ubah dari form sampai database dan temukan di mana URL sumber diwajibkan. Periksa semuanya:
   - **Controller** (simpan/tambah dan ubah/update): validasi inline dan logika yang mengasumsikan URL pasti terisi.
   - **Form Request / class validasi terpisah**, bila ada: aturan `required` (termasuk pada baris berulang seperti `titles.*.source`).
   - **Model**: `fillable`/`guarded`, `casts`, mutator/accessor.
   - **Migrasi / skema tabel**: apakah kolom URL sumber `NOT NULL`.
   - **Seeder/factory** dan kode lain yang membuat data Judul Berita.
   - Semua tempat lain yang membaca nilai ini (daftar/detail, ekspor, template PDF) agar tidak error atau menampilkan "null" saat URL tidak ada.
4. **Ubah menjadi opsional (nullable) di semua lapisan yang terbukti mewajibkannya:**
   - Validasi: dari `required` menjadi `nullable`. Jika sudah ada validasi format URL, pertahankan **hanya saat kolom diisi**.
   - Normalisasi: string kosong atau hanya spasi disimpan sebagai `NULL`, konsisten pada tambah dan ubah.
   - **Basis data:** jika kolom `NOT NULL`, ubah menjadi nullable lewat **migrasi baru** (jangan mengedit migrasi lama yang sudah pernah dijalankan). Migrasi aman: tidak menghapus atau mengubah data yang ada, dengan `down()` yang benar. Tentukan cara mengubah kolom dengan memeriksa versi Laravel dan paket di `composer.json`/`composer.lock`; jangan menebak.
   - Laporkan migrasi yang dibuat dan perintah menjalankannya. Jika kolom sudah nullable dan tidak ada yang mewajibkan, laporkan bahwa tidak ada yang perlu diubah.
5. Data lama yang sudah memiliki URL harus tetap utuh dan tetap tampil.
6. Uji: simpan Isu dengan beberapa Judul Berita, sebagian dengan URL dan sebagian tanpa, di halaman tambah dan ubah. Pastikan tersimpan di database nyata dan PDF-nya benar.

### Kriteria selesai
- [ ] URL sumber opsional di form (tambah dan ubah), JavaScript, controller/Form Request, model, dan basis data (nullable lewat migrasi baru bila sebelumnya NOT NULL).
- [ ] Nilai kosong disimpan sebagai `NULL` secara konsisten; tidak ada kode lain yang error atau menampilkan "null".
- [ ] Simpan dengan dan tanpa URL berhasil di database nyata, lalu PDF dirender dari data itu.

---

## Temuan tambahan (laporkan; perbaiki hanya dengan cara paling kecil)
Template tabel Bagian B mendeklarasikan sebuah fungsi PHP (`insertSoftBreaks`) di dalam blok `@php` pada partial. Jika partial itu ter-include lebih dari satu kali dalam satu proses PHP, deklarasi ulang fungsi bisa menimbulkan error fatal. Saat ini tampaknya hanya di-include sekali per dokumen, jadi belum tentu terjadi. Periksa, dan bila benar berisiko, lindungi dengan `function_exists` atau pindahkan ke helper. Perubahan ini tidak boleh mengubah tampilan PDF.