<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Shared\Converter;

class CompRecapWordController extends Controller
{
    /**
     * Preview HTML laporan — render g-word.blade.php
     * POST /comp-recap/preview-word
     */
    public function previewWord(Request $request)
    {
        $validated = $request->validate([
            'jenis'         => 'required|in:bulanan,semester1,semester2,tahunan',
            'periodeLabel'  => 'required|string|max:120',
            'narasi'        => 'required|string|max:200',
            'tahun'         => 'required|string|size:4',
            'namaTtd'       => 'nullable|string|max:120',
            'nipTtd'        => 'nullable|string|max:30',
            'pangkat'       => 'nullable|string|max:80',
            'tangkar'       => 'required|array|min:1',
            'lapor'         => 'required|array|min:1',
            'tangkarDetails'=> 'nullable|array',
            'laporDetails'  => 'nullable|array',
        ]);

        $data = $this->buildViewData($validated);
        return view('dashboard.com-recap.generate.g-word', $data);
    }

    /**
     * Shared helper: bangun array data untuk g-word.blade.php
     */
    private function buildViewData(array $v): array
    {
        $tangkar        = $v['tangkar'];
        $lapor          = $v['lapor'];
        $tangkarDetails = $v['tangkarDetails'] ?? [];
        $laporDetails   = $v['laporDetails']   ?? [];

        $totalTangkar    = (int) array_sum(array_column($tangkar, 'total'));
        $menungguTangkar = (int) array_sum(array_column($tangkar, 'menunggu'));
        $totalLapor      = (int) array_sum(array_column($lapor,   'total'));
        $prosesLapor     = (int) array_sum(array_column($lapor,   'proses'));

        return [
            'periodeLabel'    => strtoupper($v['periodeLabel']),
            'narasi'          => $v['narasi'],
            'tahun'           => $v['tahun'],
            'namaTtd'         => $v['namaTtd']  ?? 'POLTAK S.M.L. TORUAN S.STP., MM',
            'nipTtd'          => $v['nipTtd']   ?? '19760726 199603 1 003',
            'pangkat'         => $v['pangkat']  ?? 'Pembina Tingkat I',
            'tangkar'         => $tangkar,
            'lapor'           => $lapor,
            'top10Tangkar'    => array_slice($tangkar, 0, 10),
            'top10Lapor'      => array_slice($lapor,   0, 10),
            'tangkarDetails'  => $tangkarDetails,
            'laporDetails'    => $laporDetails,
            'totalTangkar'    => $totalTangkar,
            'totalLapor'      => $totalLapor,
            'menungguTangkar' => $menungguTangkar,
            'prosesLapor'     => $prosesLapor,
            'waitTangkar'     => array_values(array_filter($tangkar, fn($r) => (int)($r['menunggu'] ?? 0) > 0)),
            'prosesLapList'   => array_values(array_filter($lapor,   fn($r) => (int)($r['proses']   ?? 0) > 0)),
            'terbilang'       => fn(int $n) => self::terbilang($n),
        ];
    }

    public function downloadWord(Request $request)
    {
        $validated = $request->validate([
            'jenis'         => 'required|in:bulanan,semester1,semester2,tahunan',
            'periodeLabel'  => 'required|string|max:120',
            'narasi'        => 'required|string|max:200',
            'tahun'         => 'required|string|size:4',
            'namaLaporan'   => 'nullable|string|max:120',
            'namaTtd'       => 'nullable|string|max:120',
            'nipTtd'        => 'nullable|string|max:30',
            'pangkat'       => 'nullable|string|max:80',
            'tangkar'       => 'required|array|min:1',
            'lapor'         => 'required|array|min:1',
            'tangkarDetails'=> 'nullable|array',
            'laporDetails'  => 'nullable|array',
        ]);

        $periodeLabel    = strtoupper($validated['periodeLabel']);
        $narasi          = $validated['narasi'];   // "Bulan Agustus 2025" / "Semester I Tahun 2025 ..."
        $tahun           = $validated['tahun'];
        $namaTtd         = $validated['namaTtd']  ?? 'POLTAK S.M.L. TORUAN S.STP., MM';
        $nipTtd          = $validated['nipTtd']   ?? '19760726 199603 1 003';
        $pangkat         = $validated['pangkat']  ?? 'Pembina Tingkat I';
        $tangkar         = $validated['tangkar'];
        $lapor           = $validated['lapor'];
        $tangkarDetails  = $validated['tangkarDetails'] ?? [];
        $laporDetails    = $validated['laporDetails']   ?? [];

        // ── Statistik ──
        $totalTangkar    = (int) array_sum(array_column($tangkar, 'total'));
        $menungguTangkar = (int) array_sum(array_column($tangkar, 'menunggu'));
        $totalLapor      = (int) array_sum(array_column($lapor,   'total'));
        $prosesLapor     = (int) array_sum(array_column($lapor,   'proses'));

        $waitTangkar  = array_values(array_filter($tangkar, fn($r) => (int)($r['menunggu'] ?? 0) > 0));
        $prosesLapList = array_values(array_filter($lapor,  fn($r) => (int)($r['proses']   ?? 0) > 0));

        // ── PhpWord setup ──
        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Times New Roman');
        $phpWord->setDefaultFontSize(12);

        // Ukuran halaman A4, margin persis seperti asli
        // Asli menggunakan margin: atas 2.54, kanan 2.54, bawah 2.54, kiri 3.0 cm
        $section = $phpWord->addSection([
            'paperSize'    => 'A4',
            'marginTop'    => Converter::cmToTwip(2.54),
            'marginBottom' => Converter::cmToTwip(2.54),
            'marginLeft'   => Converter::cmToTwip(3.0),
            'marginRight'  => Converter::cmToTwip(2.54),
        ]);

        // ── Style helpers ──
        // Asli: Times New Roman, 12pt, bold untuk heading
        $fBold   = ['bold' => true,  'name' => 'Times New Roman', 'size' => 12];
        $fNormal = ['bold' => false, 'name' => 'Times New Roman', 'size' => 12];
        $fItalic = ['italic' => true,'name' => 'Times New Roman', 'size' => 12];

        // Paragraph styles yang sering dipakai
        // Line spacing asli: 1.5 (onoroff = 360 twip = line240*1.5)
        $psCenter = ['alignment' => Jc::CENTER,
                     'lineHeight' => 1.5, 'spaceAfter' => 0, 'spaceBefore' => 0];
        $psJustify= ['alignment' => Jc::BOTH,
                     'lineHeight' => 1.5,
                     'spaceAfter' => 0, 'spaceBefore' => 0,
                     'indentation' => ['firstLine' => Converter::cmToTwip(1.25)]];
        $psLeft   = ['lineHeight' => 1.5, 'spaceAfter' => 0, 'spaceBefore' => 0];

        // ─────────────────────────────────────
        // KATA PENGANTAR (halaman i)
        // ─────────────────────────────────────
        $p = $section->addParagraph();
        $p->setParagraphStyle(array_merge($psCenter, ['spaceBefore' => Converter::cmToTwip(2)]));
        $p->addText('KATA PENGANTAR', $fBold);

        $section->addParagraph(); // spasi kosong

        $pengantarParas = [
            'Puji syukur kepada Allah SWT atas rahmat-Nya, buku Laporan Pengaduan Pelayanan Publik di '
            . 'Lingkungan Pemerintah Kabupaten Karawang ' . $narasi . ' dapat diselesaikan. Buku laporan '
            . 'ini dibuat sebagai bahan monitoring, evaluasi, maupun perencanaan pembangunan serta pelayanan '
            . 'publik di Lingkungan Pemerintah Kabupaten Karawang.',

            'Sesuai dengan amanat UU 25 tahun 2009 tentang Pelayanan Publik, bahwa pengelolaan pengaduan '
            . 'masyarakat memiliki arti yang sangat penting bagi peningkatan kualitas pelayanan publik. '
            . 'Pengawasan yang dilakukan oleh masyarakat terhadap penyelenggaraan pembangunan merupakan '
            . 'kontrol sosial yang sangat penting untuk mewujudkan pemerintah yang bersih dan bebas dari '
            . 'korupsi, kolusi, dan nepotisme. Oleh karena itu pengaduan masyarakat perlu ditangani secara '
            . 'cepat, tepat, efektif, efisien dan dapat dipertanggungjawabkan.',

            'Buku Laporan Pengaduan Pelayanan Publik ini dapat memberikan informasi bagi penyelenggara '
            . 'Pemerintahan untuk menciptakan transparansi dan akuntabilitas pelaksanaan pemerintahan sehingga '
            . 'dapat membangun kepercayaan masyarakat atas pelayanan publik yang diberikan. Hal ini sejalan '
            . 'dengan Peraturan Daerah Kabupaten Karawang Nomor 15 Tahun 2016 tentang Penyelenggaraan '
            . 'Pelayanan Publik serta Peraturan Bupati Karawang Nomor 88 Tahun ' . $tahun . ' tentang '
            . 'Pengelolaan Pengaduan Pelayanan Publik di Lingkungan Pemerintah Daerah.',

            'Buku laporan pengaduan ini memuat laporan pengaduan dari Aplikasi Tanggap Karawang (TANGKAR) '
            . 'dan Sistem Pengelolaan Pengaduan Pelayanan Publik Nasional Layanan Aspirasi dan Pengaduan '
            . 'Online Rakyat (SP4N LAPOR!) dari Android, website, lapor.go.id, facebook, instagram, twitter, '
            . 'whatsapp, sms gateway, email, dalam ' . $narasi . '.',

            'Atas nama pimpinan, diucapkan terima kasih dan penghargaan setinggi-tingginya kepada Tim '
            . 'Pengelolaan Pengaduan Pelayanan Publik Pemerintah Kabupaten Karawang, khususnya kepada '
            . 'Pejabat Penghubung dan Admin Unit Penyelenggara Pelayanan (UPP) pada Perangkat Daerah '
            . 'Kabupaten Karawang serta Instansi Vertikal / BUMN / BUMD di Kabupaten Karawang; dan semua '
            . 'pihak yang terlibat langsung maupun secara tidak langsung dalam pengelolaan pengaduan.',
        ];

        foreach ($pengantarParas as $txt) {
            $p = $section->addParagraph();
            $p->setParagraphStyle($psJustify);
            $p->addText($txt, $fNormal);
        }

        $section->addParagraph();

        // TTD Kata Pengantar
        $p = $section->addParagraph();
        $p->setParagraphStyle(array_merge($psCenter, ['spaceBefore' => 0]));
        $p->addText('Karawang,  ' . $tahun, $fNormal);

        $p = $section->addParagraph();
        $p->setParagraphStyle($psCenter);
        $p->addText('KEPALA DINAS KOMUNIKASI DAN INFORMATIKA KABUPATEN KARAWANG', $fNormal);

        $section->addParagraph();
        $section->addParagraph();
        $section->addParagraph();

        $p = $section->addParagraph();
        $p->setParagraphStyle($psCenter);
        $p->addText($namaTtd, $fBold);

        $p = $section->addParagraph();
        $p->setParagraphStyle($psCenter);
        $p->addText($pangkat, $fNormal);

        $p = $section->addParagraph();
        $p->setParagraphStyle($psCenter);
        $p->addText('NIP. ' . $nipTtd, $fNormal);

        // ─────────────────────────────────────
        // BAB I — PENDAHULUAN (halaman baru)
        // ─────────────────────────────────────
        $section->addPageBreak();

        $p = $section->addParagraph();
        $p->setParagraphStyle($psCenter);
        $p->addText('BAB I', $fBold);

        $p = $section->addParagraph();
        $p->setParagraphStyle(array_merge($psCenter, ['spaceAfter' => Converter::cmToTwip(0.5)]));
        $p->addText('PENDAHULUAN', $fBold);

        // Paragraf-paragraf BAB I sesuai asli
        $bab1Paras = [
            'Setiap warga negara berhak untuk mendapatkan pelayanan publik yang berkualitas, hal ini sesuai '
            . 'dengan amanat Undang - Undang Nomor 25 Tahun 2009 tentang Pelayanan Publik. Dimana tingkat '
            . 'kepuasan masyarakat terhadap pelayanan publik, menjadi salah satu tolak ukur capaian '
            . 'keberhasilan kinerja pemerintah. Salah satu upaya dalam meningkatkan kualitas pelayanan publik '
            . 'adalah memperkuat partisipasi masyarakat melalui pengelolaan pengaduan pelayanan publik yang '
            . 'cepat, tepat, efektif, efisien dan dapat dipertanggungjawabkan.',

            'Hal tersebut telah diatur dalam Peraturan Presiden Nomor 76 Tahun 2013 tentang Pengelolaan '
            . 'Pengaduan Pelayanan Publik, dan di tingkat daerah melalui Peraturan Bupati Karawang Nomor 88 '
            . 'Tahun ' . $tahun . ' tentang Pengelolaan Pengaduan Pelayanan Publik di Lingkungan Pemerintah '
            . 'Daerah. Peraturan ini telah memberikan kepastian dan jaminan hukum bagi setiap masyarakat '
            . 'untuk dapat berpartisipasi aktif dalam penyelenggaraan pelayanan publik.',

            'Sebagai bentuk keseriusan Pemerintah Kabupaten Karawang dalam mengelola pengaduan pelayanan '
            . 'publik, yaitu dengan menyediakan Layanan Pengaduan Tanggap Karawang (Tangkar) dan SP4N Lapor. '
            . 'Tangkar dan SP4N Lapor dibentuk untuk merealisasikan kebijakan "No Wrong Door Policy", yang '
            . 'menjamin hak masyarakat agar pengaduan dari manapun dan jenis apapun, akan disalurkan kepada '
            . 'penyelenggara pelayanan publik yang berwenang menanganinya.',

            'Bentuk keseriusan tersebut di tuangkan dalam Aplikasi Tangkar dan SP4N Lapor yang merupakan '
            . 'jembatan komunikasi antara masyarakat dengan Pemerintah Daerah, sehingga terjalin komunikasi '
            . 'dua arah, interaktif dan dialogis, yang cepat merespon bila ada keluhan dan permasalahan di '
            . 'tengah masyarakat. Dengan adanya Tangkar dan SP4N Lapor, diharapkan pengaduan masyarakat '
            . 'mengenai pelayanan publik di Kabupaten Karawang dapat ditangani dengan cepat, transparan, dan '
            . 'akuntabel. Selain itu Out Put Aplikasi Tangkar dan SP4N Lapor tersebut dapat dipergunakan oleh '
            . 'pembuat kebijakan pada Dinas/Instansi terkait sebagai referensi dalam menyusun bahan kebijakan '
            . 'perencanaan, pelaksanaan, monitoring dan evaluasi dalam rangka peningkatan pelayanan prima '
            . 'kepada masyarakat.',
        ];

        foreach ($bab1Paras as $txt) {
            $p = $section->addParagraph();
            $p->setParagraphStyle($psJustify);
            $p->addText($txt, $fNormal);
        }

        // Kalimat pembuka statistik
        $p = $section->addParagraph();
        $p->setParagraphStyle($psJustify);
        $p->addText(
            'Laporan rekapitulasi pengaduan Tangkar dan SP4N Lapor ' . $narasi . ' sebagai berikut:',
            $fNormal
        );

        // Bullet-style list (tidak bulleted di asli, tapi menjorok)
        $psList = ['lineHeight' => 1.5, 'spaceAfter' => 0, 'spaceBefore' => 0,
                   'indentation' => ['left' => Converter::cmToTwip(1.25)]];

        $p = $section->addParagraph();
        $p->setParagraphStyle($psList);
        $p->addText('Total pengaduan sejumlah ', $fNormal);
        $p->addText(
            number_format($totalTangkar, 0, ',', '.') . ' (' . self::terbilang($totalTangkar) . ')',
            $fBold
        );
        $p->addText(' pengaduan di Aplikasi Tangkar;', $fNormal);

        $p = $section->addParagraph();
        $p->setParagraphStyle($psList);
        $p->addText('Total pengaduan sejumlah ', $fNormal);
        $p->addText(
            number_format($totalLapor, 0, ',', '.') . ' (' . self::terbilang($totalLapor) . ')',
            $fBold
        );
        $p->addText(' pengaduan melalui SP4N Lapor!', $fNormal);

        // Tabel menunggu Tangkar
        if (count($waitTangkar) > 0) {
            $p = $section->addParagraph();
            $p->setParagraphStyle($psList);
            $p->addText('Total pengaduan yang menunggu tindak lanjut sejumlah ', $fNormal);
            $p->addText($menungguTangkar . ' (' . self::terbilang($menungguTangkar) . ')', $fBold);
            $p->addText(' pengaduan di Aplikasi Tangkar, di mana terdapat pada:', $fNormal);

            $p = $section->addParagraph();
            $p->setParagraphStyle(array_merge($psCenter, ['spaceAfter' => Converter::cmToTwip(0.2)]));
            $p->addText(
                'Tabel 1. Tabel Pengaduan Masyarakat Yang Menunggu Tindak Lanjut di ' . $narasi,
                $fItalic
            );

            $tbl = $section->addTable([
                'unit'        => \PhpOffice\PhpWord\SimpleType\TblWidth::PERCENT,
                'width'       => 100 * 50,
                'borderSize'  => 6,
                'borderColor' => '000000',
                'cellMargin'  => 100,
            ]);

            // Header baris
            $tbl->addRow();
            $tbl->addCell(500,  ['bgColor' => 'D3D3D3'])->addText('No',       $fBold, ['alignment' => Jc::CENTER]);
            $tbl->addCell(5500, ['bgColor' => 'D3D3D3'])->addText('OPD',      $fBold, ['alignment' => Jc::CENTER]);
            $tbl->addCell(1500, ['bgColor' => 'D3D3D3'])->addText('Menunggu', $fBold, ['alignment' => Jc::CENTER]);

            foreach ($waitTangkar as $i => $r) {
                $tbl->addRow();
                $tbl->addCell(500)->addText($i + 1, $fNormal, ['alignment' => Jc::CENTER]);
                $tbl->addCell(5500)->addText($r['opd'] ?? '', $fNormal);
                $tbl->addCell(1500)->addText((string)($r['menunggu'] ?? 0), $fNormal, ['alignment' => Jc::CENTER]);
            }
            $tbl->addRow();
            $cellTotal = $tbl->addCell(6000);
            $cellTotal->addText('TOTAL JUMLAH PENGADUAN', $fBold, ['alignment' => Jc::CENTER]);
            $tbl->addCell(1500)->addText((string)$menungguTangkar, $fBold, ['alignment' => Jc::CENTER]);

            $section->addParagraph();
        } else {
            $p = $section->addParagraph();
            $p->setParagraphStyle($psList);
            $p->addText('Tidak ada pengaduan yang menunggu pada SP4N Lapor!', $fNormal);
        }

        // Tidak ada proses di Tangkar (sesuai format asli ada kalimat ini)
        $p = $section->addParagraph();
        $p->setParagraphStyle($psList);
        $p->addText('Tidak ada pengaduan yang masih dalam proses di Aplikasi Tangkar', $fNormal);

        // Tabel proses LAPOR
        if (count($prosesLapList) > 0) {
            $p = $section->addParagraph();
            $p->setParagraphStyle($psList);
            $p->addText('Total pengaduan yang masih dalam proses tindak lanjut sejumlah ', $fNormal);
            $p->addText($prosesLapor . ' (' . self::terbilang($prosesLapor) . ')', $fBold);
            $p->addText(' pengaduan di SP4N Lapor!', $fNormal);

            $p = $section->addParagraph();
            $p->setParagraphStyle(array_merge($psCenter, ['spaceAfter' => Converter::cmToTwip(0.2)]));
            $p->addText(
                'Tabel 3. Tabel Pengaduan Masyarakat Yang Dalam Proses Tindak Lanjut di ' . $narasi,
                $fItalic
            );

            $tbl3 = $section->addTable([
                'unit'        => \PhpOffice\PhpWord\SimpleType\TblWidth::PERCENT,
                'width'       => 100 * 50,
                'borderSize'  => 6,
                'borderColor' => '000000',
                'cellMargin'  => 100,
            ]);
            $tbl3->addRow();
            $tbl3->addCell(500,  ['bgColor' => 'D3D3D3'])->addText('No',    $fBold, ['alignment' => Jc::CENTER]);
            $tbl3->addCell(5500, ['bgColor' => 'D3D3D3'])->addText('ODP',   $fBold, ['alignment' => Jc::CENTER]);
            $tbl3->addCell(1500, ['bgColor' => 'D3D3D3'])->addText('Proses',$fBold, ['alignment' => Jc::CENTER]);
            foreach ($prosesLapList as $i => $r) {
                $tbl3->addRow();
                $tbl3->addCell(500)->addText($i + 1, $fNormal, ['alignment' => Jc::CENTER]);
                $tbl3->addCell(5500)->addText($r['unit'] ?? '', $fNormal);
                $tbl3->addCell(1500)->addText((string)($r['proses'] ?? 0), $fNormal, ['alignment' => Jc::CENTER]);
            }
            $tbl3->addRow();
            $tbl3->addCell(6000)->addText('TOTAL JUMLAH PENGADUAN', $fBold, ['alignment' => Jc::CENTER]);
            $tbl3->addCell(1500)->addText((string)$prosesLapor, $fBold, ['alignment' => Jc::CENTER]);
            $section->addParagraph();
        } else {
            $p = $section->addParagraph();
            $p->setParagraphStyle($psList);
            $p->addText('Tidak ada pengaduan yang masih dalam proses di SP4N Lapor!', $fNormal);
        }

        // ─────────────────────────────────────
        // BAB II — REKAPITULASI (halaman baru)
        // ─────────────────────────────────────
        $section->addPageBreak();

        // Heading BAB II — TANGKAR
        $p = $section->addParagraph();
        $p->setParagraphStyle($psCenter);
        $p->addText('BAB II', $fBold);

        $p = $section->addParagraph();
        $p->setParagraphStyle($psCenter);
        $p->addText('REKAPITULASI PENGADUAN PELAYANAN PUBLIK', $fBold);

        $p = $section->addParagraph();
        $p->setParagraphStyle($psCenter);
        $p->addText('MELALUI APLIKASI TANGKAR', $fBold);

        $p = $section->addParagraph();
        $p->setParagraphStyle(array_merge($psCenter, ['spaceAfter' => Converter::cmToTwip(0.5)]));
        $p->addText($periodeLabel, $fBold);

        // Narasi 10 besar Tangkar
        $p = $section->addParagraph();
        $p->setParagraphStyle($psJustify);
        $p->addText(
            'Berikut ini rekapitulasi 10 besar jumlah pengaduan pelayanan publik terbanyak melalui aplikasi '
            . 'Tangkar selama ' . $narasi . ' per unit organisasi, yaitu sebagai berikut:',
            $fNormal
        );

        $top10T = array_slice($tangkar, 0, 10);
        foreach ($top10T as $r) {
            $p = $section->addParagraph();
            $p->setParagraphStyle($psList);
            $p->addText(($r['opd'] ?? ''), $fBold);
            $p->addText(
                ' sebanyak ' . number_format((int)$r['total'], 0, ',', '.') . ' pengaduan'
                . ', dengan capaian penyelesaian sebanyak '
                . number_format((int)$r['selesai'], 0, ',', '.') . ' pengaduan atau '
                . $r['persen'] . '%;',
                $fNormal
            );
        }

        // Rekapitulasi SP4N LAPOR — lanjut di halaman yang sama (sesuai asli, tidak page break)
        $section->addParagraph();

        $p = $section->addParagraph();
        $p->setParagraphStyle($psCenter);
        $p->addText('REKAPITULASI PENGADUAN PELAYANAN PUBLIK', $fBold);

        $p = $section->addParagraph();
        $p->setParagraphStyle($psCenter);
        $p->addText('MELALUI SP4N LAPOR!', $fBold);

        $p = $section->addParagraph();
        $p->setParagraphStyle(array_merge($psCenter, ['spaceAfter' => Converter::cmToTwip(0.5)]));
        $p->addText($periodeLabel, $fBold);

        $p = $section->addParagraph();
        $p->setParagraphStyle($psJustify);
        $p->addText(
            'Berikut ini rekapitulasi 10 besar jumlah pengaduan pelayanan publik terbanyak melalui SP4N Lapor! '
            . 'selama ' . $narasi . ' per unit organisasi, yaitu sebagai berikut:',
            $fNormal
        );

        $top10L = array_slice($lapor, 0, 10);
        foreach ($top10L as $r) {
            $p = $section->addParagraph();
            $p->setParagraphStyle($psList);
            $p->addText(($r['unit'] ?? ''), $fBold);
            $p->addText(
                ' sebanyak ' . number_format((int)$r['total'], 0, ',', '.') . ' pengaduan'
                . ', dengan capaian penyelesaian sebanyak '
                . number_format((int)$r['selesai'], 0, ',', '.') . ' pengaduan atau '
                . $r['persen'] . '%;',
                $fNormal
            );
        }

        // Kalimat penutup BAB II
        $section->addParagraph();
        $p = $section->addParagraph();
        $p->setParagraphStyle($psJustify);
        $p->addText(
            'Rincian lengkap rekapitulasi pengaduan pelayanan publik terbanyak melalui Tangkar dan SP4N Lapor '
            . 'selama ' . $narasi . ' dapat dilihat pada Lampiran;',
            $fNormal
        );

        // ─────────────────────────────────────
        // BAB III — RINCIAN PER INSTANSI
        // (hanya tampil jika ada file detail)
        // ─────────────────────────────────────
        $hasDetail = count($tangkarDetails) > 0 || count($laporDetails) > 0;
        if ($hasDetail) {
            $section->addPageBreak();

            $p = $section->addParagraph();
            $p->setParagraphStyle($psCenter);
            $p->addText('BAB III', $fBold);

            $p = $section->addParagraph();
            $p->setParagraphStyle($psCenter);
            $p->addText('RINCIAN PENGADUAN PELAYANAN PUBLIK', $fBold);

            $p = $section->addParagraph();
            $p->setParagraphStyle($psCenter);
            $p->addText('PER INSTANSI MELALUI APLIKASI TANGKAR DAN SP4N LAPOR!', $fBold);

            $p = $section->addParagraph();
            $p->setParagraphStyle(array_merge($psCenter, ['spaceAfter' => Converter::cmToTwip(0.5)]));
            $p->addText($periodeLabel, $fBold);

            $instNum = 1;

            // Detail Tangkar
            foreach ($tangkarDetails as $d) {
                $instansi   = $d['instansi'] ?? 'Instansi';
                $totalInst  = (int)($d['total'] ?? 0);
                $rows       = $d['rows'] ?? [];

                // Dominasi kategori (baris pertama)
                $dominasi = !empty($rows) ? ($rows[0]['kategori'] ?? '') : '';
                $domJml   = !empty($rows) ? (int)($rows[0]['jumlah'] ?? 0) : 0;

                $p = $section->addParagraph();
                $p->setParagraphStyle(array_merge($psLeft, ['spaceBefore' => Converter::cmToTwip(0.3)]));
                $p->addText($instNum . '. ' . strtoupper($instansi), $fBold);

                $p = $section->addParagraph();
                $p->setParagraphStyle($psLeft);
                $p->addText($instNum . '.1 PENGADUAN MELALUI APLIKASI TANGKAR', $fBold);

                if ($totalInst > 0 && $dominasi) {
                    $p = $section->addParagraph();
                    $p->setParagraphStyle($psJustify);
                    $p->addText(
                        'Dari total ' . number_format($totalInst, 0, ',', '.') . ' pengaduan yang masuk ke '
                        . $instansi . ' di ' . $narasi . ', didominasi tentang '
                        . strtoupper($dominasi) . ' sebanyak '
                        . number_format($domJml, 0, ',', '.') . ' pengaduan. '
                        . 'Jenis/Katagori pengaduan yang ditujukan ' . $instansi . ' sebagai berikut:',
                        $fNormal
                    );
                }

                if (!empty($rows)) {
                    $tblD = $section->addTable([
                        'unit'        => \PhpOffice\PhpWord\SimpleType\TblWidth::PERCENT,
                        'width'       => 100 * 50,
                        'borderSize'  => 6,
                        'borderColor' => '000000',
                        'cellMargin'  => 100,
                    ]);
                    $tblD->addRow();
                    $tblD->addCell(5500, ['bgColor' => 'D3D3D3'])->addText('KATEGORI', $fBold, ['alignment' => Jc::CENTER]);
                    $tblD->addCell(2000, ['bgColor' => 'D3D3D3'])->addText('JUMLAH',   $fBold, ['alignment' => Jc::CENTER]);
                    foreach ($rows as $row) {
                        $tblD->addRow();
                        $tblD->addCell(5500)->addText($row['kategori'] ?? '', $fNormal);
                        $tblD->addCell(2000)->addText((string)($row['jumlah'] ?? 0), $fNormal, ['alignment' => Jc::CENTER]);
                    }
                    $tblD->addRow();
                    $tblD->addCell(5500)->addText('TOTAL PENGADUAN', $fBold);
                    $tblD->addCell(2000)->addText((string)$totalInst, $fBold, ['alignment' => Jc::CENTER]);
                    $section->addParagraph();
                }

                $instNum++;
            }

            // Detail LAPOR
            foreach ($laporDetails as $d) {
                $instansi  = $d['instansi'] ?? 'Instansi';
                $totalInst = (int)($d['total'] ?? 0);
                $rows      = $d['rows'] ?? [];
                $dominasi  = !empty($rows) ? ($rows[0]['kategori'] ?? '') : '';
                $domJml    = !empty($rows) ? (int)($rows[0]['jumlah'] ?? 0) : 0;

                $p = $section->addParagraph();
                $p->setParagraphStyle(array_merge($psLeft, ['spaceBefore' => Converter::cmToTwip(0.3)]));
                $p->addText($instNum . '. ' . strtoupper($instansi), $fBold);

                $p = $section->addParagraph();
                $p->setParagraphStyle($psLeft);
                $p->addText($instNum . '.1 PENGADUAN MELALUI SP4N LAPOR!', $fBold);

                if ($totalInst > 0 && $dominasi) {
                    $p = $section->addParagraph();
                    $p->setParagraphStyle($psJustify);
                    $p->addText(
                        'Dari total ' . number_format($totalInst, 0, ',', '.') . ' pengaduan yang masuk ke '
                        . $instansi . ' di ' . $narasi . ', didominasi tentang '
                        . strtoupper($dominasi) . ' sebanyak '
                        . number_format($domJml, 0, ',', '.') . ' pengaduan. '
                        . 'Jenis/Katagori pengaduan yang ditujukan ' . $instansi . ' sebagai berikut:',
                        $fNormal
                    );
                }

                if (!empty($rows)) {
                    $tblD = $section->addTable([
                        'unit'        => \PhpOffice\PhpWord\SimpleType\TblWidth::PERCENT,
                        'width'       => 100 * 50,
                        'borderSize'  => 6,
                        'borderColor' => '000000',
                        'cellMargin'  => 100,
                    ]);
                    $tblD->addRow();
                    $tblD->addCell(5500, ['bgColor' => 'D3D3D3'])->addText('KATEGORI', $fBold, ['alignment' => Jc::CENTER]);
                    $tblD->addCell(2000, ['bgColor' => 'D3D3D3'])->addText('JUMLAH',   $fBold, ['alignment' => Jc::CENTER]);
                    foreach ($rows as $row) {
                        $tblD->addRow();
                        $tblD->addCell(5500)->addText($row['kategori'] ?? '', $fNormal);
                        $tblD->addCell(2000)->addText((string)($row['jumlah'] ?? 0), $fNormal, ['alignment' => Jc::CENTER]);
                    }
                    $tblD->addRow();
                    $tblD->addCell(5500)->addText('TOTAL PENGADUAN', $fBold);
                    $tblD->addCell(2000)->addText((string)$totalInst, $fBold, ['alignment' => Jc::CENTER]);
                    $section->addParagraph();
                }

                $instNum++;
            }
        }

        // ─────────────────────────────────────
        // Generate & stream
        // ─────────────────────────────────────
        $tmpDir  = storage_path('app');
        if (!is_dir($tmpDir)) { mkdir($tmpDir, 0755, true); }
        $tmpPath = $tmpDir . '/laporan-' . uniqid() . '.docx';

        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tmpPath);

        $safeLabel = preg_replace('/[^a-zA-Z0-9\-]/', '-', $periodeLabel);
        $filename  = "Laporan-Pengaduan-{$safeLabel}.docx";

        return response()->download($tmpPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    private static function terbilang(int $n): string
    {
        if ($n === 0) return 'Nol';
        $satuan = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan',
                   'Sepuluh', 'Sebelas', 'Dua Belas', 'Tiga Belas', 'Empat Belas', 'Lima Belas',
                   'Enam Belas', 'Tujuh Belas', 'Delapan Belas', 'Sembilan Belas'];
        $ber = function (int $x) use (&$ber, $satuan): string {
            if ($x < 20) return $satuan[$x];
            if ($x < 100) {
                $tens = ['','','Dua Puluh','Tiga Puluh','Empat Puluh','Lima Puluh',
                         'Enam Puluh','Tujuh Puluh','Delapan Puluh','Sembilan Puluh'];
                return $tens[intdiv($x, 10)] . ($x % 10 ? ' ' . $satuan[$x % 10] : '');
            }
            if ($x < 1000) {
                $h = intdiv($x, 100);
                return ($h === 1 ? 'Seratus' : $satuan[$h] . ' Ratus')
                    . ($x % 100 ? ' ' . $ber($x % 100) : '');
            }
            if ($x < 1_000_000) {
                $r = intdiv($x, 1000);
                return ($r === 1 ? 'Seribu' : $ber($r) . ' Ribu')
                    . ($x % 1000 ? ' ' . $ber($x % 1000) : '');
            }
            if ($x < 1_000_000_000) {
                $jt = intdiv($x, 1_000_000);
                return $ber($jt) . ' Juta' . ($x % 1_000_000 ? ' ' . $ber($x % 1_000_000) : '');
            }
            return (string) $x;
        };
        return $ber($n);
    }
}
