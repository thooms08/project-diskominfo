# INSTRUCTURE: BANGUN ULANG tabel Bagian B dari nol (format sama dengan PDF pemerintah)

## Tugas
**Hapus seluruh pengaturan tabel isu Bagian B yang sekarang (markup dan CSS), lalu buat ulang dengan sederhana** sesuai spesifikasi di bawah. Acuan format yang benar adalah **PDF asli dari pemerintah** (`01122026_Rekomendasi_Komunikasi.pdf`, halaman 2). Buka file itu, lihat tabelnya, dan samakan. Jangan membuat desain baru.

Inti permintaan pemilik sistem:
- Ukuran font **header kolom dan isi record = 15px**, sama dengan Bagian A dan C.
- **Lebar record mengikuti lebar kolom.** Kolom tidak boleh melebar. Jika teks panjang, teks cukup **turun ke bawah** di dalam sel.
- Cukup memakai `rowspan` dan `colspan`. Jangan membuat solusi rumit.

## Aturan kerja (WAJIB, ini dokumen pemerintah)
1. Jangan mengarang. Setiap klaim berhasil harus ditopang **angka hasil ukur dari PDF yang dirender** (cara ukur ada di bagian bawah).
2. Jangan mengubah hal di luar Bagian B (Bagian A, C, lampiran, form, backend, data).
3. Jika ada yang tidak bisa dicapai, katakan terus terang.

---

## 1. Apa yang dihapus dan apa yang dipertahankan

**Hapus dan tulis ulang:**
- Markup tabel isu di partial Bagian B (seluruh `<table class="tbl-isu-b">` beserta isinya).
- Seluruh aturan CSS tabel isu Bagian B (`.tbl-isu-b`, `.b-row-*`, `.b-th*`, `.b-td*`, `.b-judul-*`, `.b-sumber-*`, `.b-inst-*`, `.b-rekkom-*`, dan turunannya) pada **kedua** stylesheet yang dimuat (stylesheet surat tunggal dan stylesheet gabungan).
- File CSS Bagian B terpisah yang **tidak dimuat oleh template mana pun** dan isinya usang. Ganti dengan satu sumber CSS Bagian B yang **benar-benar dimuat** oleh semua template yang merender Bagian B (4 template), sehingga tidak ada lagi dua salinan yang bisa berbeda.
- Aturan lama `.tbl-isu` (tabel generasi lama) hanya boleh dihapus jika terbukti **tidak dipakai** di repositori (cari dulu). Jangan menyentuh `.tbl-medsos` dan `.tbl-koran` (lampiran).

**Pertahankan:**
- Judul "B. HASIL PEMANTAUAN ISU PUBLIK DAN REKOMENDASI KOMUNIKASI" dan paragraf pengantar, serta "Data terlampir.".
- Pengaturan halaman landscape pada template induk.
- Logika data: filter Judul Berita yang benar-benar kosong, `nl2br(e(...))` untuk Rekomendasi, URL sumber opsional.

## 2. Spesifikasi tabel baru (diukur dari PDF pemerintah, halaman 2)

Halaman landscape A4. Tabel pemerintah: lebar sekitar 243 mm, margin kiri sekitar 34,7 mm, margin kanan sekitar 18,9 mm. Font di PDF pemerintah Arial 12 pt di semua bagian.

### Urutan kolom dan lebar (WAJIB sama)
| # | Header | Lebar (mm) | Lebar (%) |
|---|---|---|---|
| 1 | No. | 9,9 | 4,1 |
| 2 | Kategori Isu | 30,4 | 12,5 |
| 3 | **Judul Berita** | 47,8 | 19,7 |
| 4 | **Jumlah Aduan** | 18,5 | 7,6 |
| 5 | Sumber | 23,2 | 9,5 |
| 6 | Instansi Terkait | 30,1 | 12,4 |
| 7 | Rekomendasi Komunikasi | 82,2 | 33,8 |

**PERHATIAN: urutan kolom pada tabel sistem sekarang BERBEDA dari PDF pemerintah.** Sistem sekarang menaruh "Jumlah Aduan" di kolom ke-3 (sebelum Judul Berita). Pada PDF pemerintah, **Judul Berita ada di kolom ke-3 dan Jumlah Aduan di kolom ke-4**, jadi Jumlah Aduan berada **di antara Judul Berita dan Sumber**. Ikuti urutan pemerintah. Total lebar kolom tidak boleh melebihi area cetak (landscape 297 mm dikurangi margin kiri 23 mm, margin kanan 19 mm, dan indentasi Bagian B 10 mm = 245 mm); jumlah di atas 242,1 mm, jadi muat dengan sedikit kelonggaran.

### Struktur baris (`rowspan`)
Untuk satu Isu dengan N Judul Berita, buat **N baris**:
- **Satu kali (baris pertama) dengan `rowspan="N"`:** No., Kategori Isu, **Jumlah Aduan**, Instansi Terkait, Rekomendasi Komunikasi.
- **Di setiap baris:** Judul Berita dan Sumber (platform), berpasangan.
- Jika Isu tidak memiliki Judul Berita: 1 baris dengan "-" pada Judul dan Sumber.

### Garis (terukur dari PDF pemerintah)
- Garis horizontal **penuh** hanya di: atas header, bawah header, dan bawah record terakhir tiap Isu.
- Garis horizontal **di antara Judul Berita** hanya ada pada kolom **Judul Berita dan kolom Sumber**. Kolom **Jumlah Aduan tidak** punya garis di antaranya (sel besar menyatu), begitu juga No., Kategori, Instansi, Rekomendasi.
- Header hanya **satu kali** (jangan dibungkus `<thead>`, tidak boleh berulang di halaman berikutnya).

### Header dan isi
- Header: **15px, tebal, rata tengah**, latar putih. "Jumlah Aduan" dan "Instansi Terkait" dua baris.
- Isi record: **15px**, tidak tebal. Perataan: No. kiri; Kategori kiri; **Judul Berita justify**; Jumlah Aduan tengah; Sumber tengah; Instansi kiri; **Rekomendasi justify**; semua `vertical-align: top`.
- Padding sel rapat: **3pt atas-bawah, 4pt kiri-kanan**. Tinggi baris **1.2**.
- Instansi dan Rekomendasi memakai daftar bernomor dengan hanging indent (`<ol>/<li>`). Rekomendasi: `nl2br(e($isi))`.
- **Tautan sumber (opsional)** di dalam sel Judul Berita, di bawah judul: satu jarak kosong, label "Sumber:" (11px, abu-abu gelap), lalu URL (11px, biru, bergaris bawah, bisa diklik, membungkus di dalam sel). Jika URL kosong: tidak ada label dan tidak ada baris kosong. Ini adalah **satu-satunya pengecualian ukuran 11px** (sesuai gambar yang sudah disetujui pemilik).
- Font tabel harus **file font yang sama** dengan Bagian C (hasil ukur sebelumnya: DejaVuSansCondensed). Jangan memakai font lain di tabel.

## 3. Lebar kolom tetap, record mengikuti kolom (inti permintaan)

Pengukuran sebelumnya membuktikan mPDF **tidak** mematuhi `<col style="width">`: lebar kolom di PDF ditentukan otomatis dari isi (kolom Rekomendasi sempat terukur 64% padahal ditetapkan 34%), dan tabel yang dianggap terlalu lebar **disusutkan otomatis** sehingga huruf mengecil (pernah terukur 12 pt menjadi 7,82 pt). Karena itu pembangunan ulang **harus** memenuhi tiga syarat teknis ini, jika tidak masalah yang sama akan kembali:

1. **Lebar kolom harus benar-benar dipakai mPDF.** Tetapkan lebar dengan cara yang **terbukti** dipatuhi (uji pada sel header baris pertama dan/atau sel baris pertama, jangan hanya `<col>`). Pilih cara yang menghasilkan lebar terukur sesuai tabel di atas (toleransi ±3 poin persen) pada data apa pun.
2. **Matikan penyusutan tabel otomatis mPDF** pada semua pembuatan objek mPDF yang merender Bagian B (surat tunggal dan PDF gabungan, termasuk instans A+B). Periksa nama dan nilai bawaan opsinya pada versi mPDF di `composer.lock`; jangan menebak. Penyusutan diam-diam tidak boleh terjadi.
3. **Isi yang tidak bisa dipecah harus dipecah di dalam kolomnya.** Teks panjang tanpa spasi (judul, URL, string acak) harus turun ke baris berikutnya dan **tidak boleh lebih lebar daripada kolom**. Jarak titik putus dihitung dari lebar kolom dan ukuran font pada kondisi terburuk (huruf lebar seperti `W`/`M`, angka), dan diterapkan pada **semua kolom teks**, bukan hanya Judul dan URL. Hanya token yang jauh lebih panjang daripada kata normal yang dipotong; kata biasa tidak boleh terputus tanpa perlu. Uji apakah `word-break`/`overflow-wrap` bekerja di mPDF yang dipakai; jika tidak, gunakan zero-width space dan pastikan mPDF benar-benar memutus baris di sana.

Perubahan tak diminta dari AI sebelumnya yang harus dikembalikan: `default_font_size` mPDF (4 tempat di 2 controller) kembali ke nilai semula **11**, kecuali AI menunjukkan dengan pengukuran bahwa itu diperlukan; padding ke 3pt/4pt dan tinggi baris ke 1.2 (sudah termasuk spesifikasi di atas).

## 4. Cara mengukur (wajib, lampirkan angkanya)

Ukuran dan nama font per halaman:
```python
import pdfplumber, collections
with pdfplumber.open("hasil.pdf") as pdf:
    for i, page in enumerate(pdf.pages, 1):
        c = collections.Counter((ch["fontname"].split("+")[-1], round(ch["size"], 2)) for ch in page.chars)
        print(i, round(page.width), round(page.height), c.most_common(6))
```
Lebar kolom dan garis tabel:
```python
import pdfplumber
with pdfplumber.open("hasil.pdf") as pdf:
    page = pdf.pages[1]  # halaman tabel; sesuaikan
    xs = sorted({round(e["x0"], 1) for e in page.edges
                 if e["orientation"] == "v" and (e["bottom"] - e["top"]) > 40})
    total = xs[-1] - xs[0]
    for a, b in zip(xs, xs[1:]):
        if b - a > 2:
            print(round((b - a) / 72 * 25.4, 1), "mm", f"{100*(b-a)/total:.1f}%")
```
Bandingkan hasilnya dengan PDF pemerintah (halaman 2) dan dengan teks Bagian C pada PDF yang sama.

## 5. Pengujian dan kriteria selesai (semua dengan angka hasil ukur)
Render dan ukur dengan **data lama** dan **data baru** (data baru memuat teks panjang tanpa spasi pada Judul Berita, URL panjang, 4 instansi, rekomendasi panjang):
- [ ] Urutan kolom persis seperti tabel di atas (Judul Berita lalu Jumlah Aduan lalu Sumber).
- [ ] Ukuran font tabel terukur **15px = 11,25 pt**, sama dengan teks Bagian C, pada **kedua** set data (tidak ada pengecilan).
- [ ] Lebar kolom terukur sesuai tabel (±3 poin persen) pada kedua set data. Rekomendasi sekitar 34%, bukan lebih.
- [ ] Garis horizontal antar judul hanya di kolom Judul Berita dan Sumber; Jumlah Aduan menyatu tanpa garis.
- [ ] Header satu kali, tidak berulang saat tabel lebih dari satu halaman; tidak ada teks hilang atau terpotong.
- [ ] Kondisi terburuk lolos: string `WWWWWWWW…`, `MMMMMMMM…`, deretan angka panjang, URL sangat panjang, serta angka Jumlah Aduan besar (misalnya `1,000,000,000`) pada setiap kolom: kolom tidak melebar, huruf tidak mengecil, tidak meluap keluar halaman.
- [ ] Hasil sama pada surat tunggal dan PDF gabungan.
- [ ] Hanya ada **satu sumber CSS Bagian B** yang dimuat; tidak ada salinan lama tersisa.
- [ ] Laporan memuat tabel angka hasil ukur: sebelum dan sesudah, kedua set data.

## Catatan untuk dilaporkan (JANGAN diubah sendiri)
Kalimat pengantar pada PDF pemerintah berbunyi "...saat ini didominasi Tawuran Antarpelajar sebagai berikut:" (tanpa kata "oleh"), sedangkan template sekarang menulis "didominasi oleh {isi}". Laporkan perbedaan ini ke pemilik sistem; jangan diubah tanpa persetujuan.