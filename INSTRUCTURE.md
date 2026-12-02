# INSTRUCTURE: Tabel Bagian B mengecil otomatis pada data tertentu (data baru), padahal data lama normal

## Aturan kerja (WAJIB, ini dokumen pemerintah)
1. **AI mengukur sendiri PDF hasil render dan melampirkan angkanya di laporan.** Dilarang menyerahkan pengukuran kepada pemilik sistem, dan dilarang menulis klaim tanpa bukti ukur (contoh: "font tertanam Arial", "penyebab terbukti" tanpa angka).
2. Jangan mengarang. Jika sesuatu tidak bisa dibuktikan, tulis "tidak bisa dipastikan".
3. Jangan mengubah hal di luar pekerjaan ini. Perubahan yang tidak diminta oleh dokumen ini harus **dikembalikan** (lihat bagian "Perubahan yang tidak diminta").
4. Setelah setiap perubahan, render ulang PDF **dengan kedua jenis data** (data lama yang normal dan data baru yang bermasalah) lalu ukur.

---

## Gejala
- Pada **data lama**, tabel Bagian B tampil normal: ukuran font besar dan konsisten dengan Bagian A dan C.
- Pada **data baru** (yang berisi teks sangat panjang tanpa spasi pada Judul Berita, URL sumber panjang, dan Rekomendasi panjang), isi tabel tampil **sangat kecil**, jauh lebih kecil daripada paragraf pengantar di halaman yang sama (lihat screenshot gejala).
- Jadi masalahnya **bergantung pada isi data**, bukan semata pada CSS. CSS yang sama menghasilkan tabel normal untuk data lama dan tabel kecil untuk data baru.
- Kebutuhan pemilik: **ukuran font tabel Bagian B harus selalu sama besar dengan Bagian A dan C, apa pun isi datanya.** Tidak boleh ada pengecilan.

## Bukti yang sudah terukur (bukan dugaan)

### B1. Lebar kolom di PDF tidak mengikuti `<colgroup>`
Dari screenshot gejala, garis vertikal tabel diukur per piksel. Lebar kolom terukur versus yang ditetapkan pada `<col>`:

| Kolom | Lebar terukur | Lebar yang ditetapkan |
|---|---|---|
| No. | 1,2% | 4% |
| Kategori Isu | 3,5% | 12,5% |
| Jumlah Aduan | 1,9% | 8% |
| Judul Berita | 20,1% | 19,5% |
| Sumber | 4,8% | 9,5% |
| Instansi Terkait | 4,3% | 12,5% |
| **Rekomendasi** | **64,2%** | **34%** |

Artinya mPDF **tidak** memakai lebar `<col>`; lebar kolom ditentukan otomatis dari isi. Kolom Rekomendasi (teks panjang) mengambil sebagian besar lebar, dan kolom lain dipersempit. Pada template saat ini, lebar hanya ditetapkan di `<col>`, sedangkan sel header (`<th>`) tidak punya lebar.

### B2. Tidak ada pengaturan penyusutan tabel di mPDF
Pada semua pembuatan objek mPDF di controller surat rekomendasi dan controller PDF gabungan (4 tempat: instans A+B dan instans C pada masing-masing controller) tidak ada pengaturan `shrink_tables_to_fit` atau sejenisnya. Berarti perilaku **bawaan** mPDF (menyusutkan tabel agar muat di halaman) berlaku.

### B3. Pengukuran sebelumnya membuktikan tabel pernah disusutkan
Pada PDF sistem versi sebelumnya yang diukur dengan ekstraksi PDF: teks tabel diset 12 pt tetapi terukur **7,82 pt** (sekitar 65%), sementara paragraf pengantar di halaman yang sama tetap 12,00 pt. Itu bukti penyusutan khusus tabel.

### B4. Titik putus teks panjang tidak cukup rapat dan tidak merata
Fungsi `insertSoftBreaks` memberi titik putus (zero-width space) hanya **setiap 40 karakter** (judul) dan **setiap 50 karakter** (URL), dan **hanya** pada Judul Berita dan URL. Perhitungan kasar: 40 karakter pada 15px kira-kira 250 pt (sekitar 88 mm), padahal kolom Judul hanya 47,2 mm; URL 50 karakter lebih lebar lagi. Kolom Kategori, Instansi, dan Rekomendasi tidak diberi titik putus sama sekali.

### Dugaan rantai penyebab (WAJIB DIUJI, jangan dianggap fakta)
Data baru memuat potongan teks yang lebih lebar daripada kolomnya → lebar minimum tabel melebihi lebar halaman → mPDF menyusutkan seluruh tabel sampai muat → semua huruf tabel mengecil. Data lama tidak punya potongan selebar itu, jadi tidak ikut menyusut.

## Perubahan yang tidak diminta dan harus dievaluasi lalu dikembalikan
Perbandingan antara versi yang sudah disetujui dan kode sekarang:

| Hal | Versi disetujui | Kode sekarang |
|---|---|---|
| `default_font_size` mPDF (satuan **pt**, di 4 tempat pada 2 controller) | 11 | **15** (15 pt = 20 px, berbeda satuan dari CSS yang memakai px) |
| Padding sel tabel | 3pt 4pt | **5pt 6pt** (memperbesar lebar minimum kolom) |
| Tinggi baris tabel | 1.2 | **1.4** |
| Label "Sumber:" | 11px, abu-abu gelap, tidak tebal | **15px, hitam, tebal** |
| URL sumber | 11px, biru, bergaris bawah | **15px** |
| Definisi font tabel di stylesheet surat tunggal vs gabungan | Harus identik | **Tidak identik** (surat gabungan menetapkan `font-family: Arial, Helvetica, sans-serif !important` pada tabel; surat tunggal tidak) |

Tindakan: kembalikan padding, tinggi baris, serta gaya label dan URL ke versi yang disetujui (label dan URL 11px seperti screenshot acuan yang sudah disetujui pemilik), **kecuali** AI dapat menunjukkan dengan pengukuran bahwa perubahan itu diperlukan; jika demikian, laporkan alasan dan angkanya. Kembalikan `default_font_size` ke nilai semula **dan** periksa dampaknya: perubahan global ini bisa mengubah elemen yang tidak diberi ukuran eksplisit (termasuk Bagian A dan C serta lampiran). Ukuran font tabel **15px (= 11,25 pt) tetap** sama dengan Bagian C.

---

## Pekerjaan (kerjakan berurutan; ukur setelah tiap langkah)

### 1. Reproduksi dan ukur dasar
- Siapkan **dua set data**: (a) data lama yang normal; (b) data yang meniru kasus bermasalah: Judul Berita berisi string 100+ karakter tanpa spasi, URL sumber sangat panjang (misalnya URL berisi path panjang), 4 instansi, dan beberapa Rekomendasi panjang. Render PDF untuk keduanya.
- Ukur untuk masing-masing: (1) ukuran dan nama font teks tabel dan teks Bagian C per halaman; (2) lebar tiap kolom tabel (dari garis vertikal pada PDF); (3) lebar total tabel dibanding lebar area cetak. Bandingkan. Hasil harus memperlihatkan perbedaan antara (a) dan (b).

### 2. Kunci lebar kolom dengan cara yang **terbukti** dipakai mPDF
`<col style="width">` terbukti tidak dipakai (B1). Uji dan pilih cara yang benar-benar menghasilkan lebar sesuai spesifikasi, ukur dari PDF: lebar pada `<th>` baris header (atribut `width` dan/atau CSS), lebar pada sel baris pertama, atribut `width` pada `<col>`, `table-layout`, dan opsi mPDF terkait. Jangan menebak mana yang bekerja; ukur masing-masing. Target: lebar terukur tiap kolom berada dalam ±3 poin persen dari spesifikasi (4 / 12,5 / 8 / 19,5 / 9,5 / 12,5 / 34).

### 3. Matikan penyusutan tabel otomatis
- Atur opsi mPDF terkait penyusutan tabel pada **semua** pembuatan objek mPDF yang merender Bagian B, di kedua controller (surat tunggal dan PDF gabungan). Periksa nama opsi dan nilai bawaannya pada versi mPDF yang terpasang di `composer.lock`; jangan menebak.
- Alasan: penyusutan diam-diam membuat huruf dokumen resmi jauh lebih kecil tanpa peringatan. Dengan penyusutan mati, isi yang tidak muat tampak jelas (meluap), sehingga langkah 4 menjadi wajib dan teruji.

### 4. Pastikan tidak ada isi yang lebih lebar daripada kolomnya
- Terapkan pemecahan teks panjang pada **semua kolom teks** (Kategori, Judul, URL, platform, Instansi, Rekomendasi), hanya untuk tampilan PDF (data di database tidak diubah).
- Jarak antar titik putus **dihitung dari lebar kolom dan ukuran font** pada kondisi terburuk (huruf terlebar seperti `W` atau `M`, angka, simbol), memakai metrik font yang benar-benar tertanam. Jangan memakai angka tebakan seperti 40 atau 50. Kolom sempit membutuhkan potongan pendek, dan URL (11px) berbeda dari judul (15px).
- Hanya token yang jauh lebih panjang daripada kata normal yang dipotong. Kata biasa (misalnya "antarpelajar", "Infrastruktur") tidak boleh terputus di tengah tanpa perlu.
- Uji dulu apakah `word-break: break-all` / `overflow-wrap` bekerja di mPDF yang dipakai. Jika bekerja, gunakan; jika tidak, gunakan zero-width space dan pastikan mPDF benar-benar memutus baris di sana (ukur, jangan asumsi).

### 5. Samakan CSS dan konfigurasi
- CSS Bagian B di stylesheet surat tunggal dan stylesheet gabungan harus **identik** (atau disatukan menjadi satu sumber). Khusus font tabel: keduanya harus memakai deklarasi yang sama.
- Font teks tabel harus tertanam **sebagai file font yang sama** dengan Bagian C (dari pengukuran: Bagian A dan C memakai DejaVuSansCondensed 11,25 pt). Verifikasi dengan `pdffonts`/ekstraksi, bukan dari CSS.

---

## Cara mengukur (contoh; sesuaikan)

Ukuran dan nama font per halaman:
```python
import pdfplumber, collections
with pdfplumber.open("file.pdf") as pdf:
    for i, page in enumerate(pdf.pages, 1):
        c = collections.Counter((ch["fontname"].split("+")[-1], round(ch["size"], 2)) for ch in page.chars)
        print(i, round(page.width), round(page.height), c.most_common(6))
```
Lebar kolom dari garis vertikal tabel (halaman yang memuat tabel):
```python
import pdfplumber
with pdfplumber.open("file.pdf") as pdf:
    page = pdf.pages[1]  # sesuaikan halaman tabel
    xs = sorted({round(e["x0"], 1) for e in page.edges
                 if e["orientation"] == "v" and (e["bottom"] - e["top"]) > 50})
    total = xs[-1] - xs[0]
    for a, b in zip(xs, xs[1:]):
        print(round(b - a, 1), f"{100*(b-a)/total:.1f}%")
```

## Pengujian dan kriteria selesai (semua dengan angka hasil ukur di laporan)
1. **Data lama dan data baru** menghasilkan ukuran font teks tabel yang **sama** dan **sama dengan Bagian C** (11,25 pt, font tertanam yang sama).
2. Lebar kolom terukur sesuai spesifikasi (±3 poin persen) pada kedua set data, dan lebar total tabel mengisi area cetak tanpa penyusutan.
3. Uji kondisi terburuk: string `WWWWWWWW…`, `MMMMMMMM…`, deretan angka panjang, dan URL sangat panjang, masing-masing pada kolom Judul, Kategori, Instansi, Rekomendasi: ukuran font tidak turun, kolom tidak berubah lebar, tidak ada isi meluap keluar tabel atau halaman, tidak ada teks hilang.
4. Tabel melewati 2 halaman atau lebih: ukuran dan lebar kolom konsisten di semua halaman, header tidak berulang.
5. Surat tunggal dan PDF gabungan memberi hasil terukur yang sama.
6. Perubahan yang tidak diminta (tabel di atas) sudah dikembalikan, atau ada pembenaran terukur untuk yang dipertahankan.
7. Format yang sudah disetujui tidak berubah: struktur `rowspan`, garis, header satu kali, daftar bernomor, tautan sumber opsional dengan gaya yang disetujui.