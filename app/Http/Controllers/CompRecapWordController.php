<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Shared\Converter;

class CompRecapWordController extends Controller
{
    /* ─────────────────────────────────────────────────────────────
     | Download PDF via mPDF
     | POST /comp-recap/download-pdf
     ──────────────────────────────────────────────────────────────*/
    public function downloadPdf(Request $request)
    {
        $validated = $request->validate([
            'jenis'          => 'required|in:bulanan,semester1,semester2,tahunan',
            'periodeLabel'   => 'required|string|max:120',
            'narasi'         => 'required|string|max:200',
            'tahun'          => 'required|string|size:4',
            'namaTtd'        => 'nullable|string|max:120',
            'nipTtd'         => 'nullable|string|max:30',
            'pangkat'        => 'nullable|string|max:80',
            'tangkar'        => 'required|array|min:1',
            'lapor'          => 'required|array|min:1',
            'tangkarDetails' => 'nullable|array',
            'laporDetails'   => 'nullable|array',
        ]);

        $html = view('dashboard.com-recap.generate.g-pdf', $this->buildViewData($validated))->render();

        // Buat tmp dir jika belum ada
        $tmpDir = storage_path('app/mpdf-tmp');
        if (!is_dir($tmpDir)) {
            mkdir($tmpDir, 0755, true);
        }

        $mpdf = new \Mpdf\Mpdf([
            'mode'              => 'utf-8',
            'format'            => 'A4',
            'orientation'       => 'P',
            'margin_top'        => 30,    // memberi ruang untuk header
            'margin_right'      => 25.4,
            'margin_bottom'     => 28,    // memberi ruang untuk footer
            'margin_left'       => 30.0,
            'margin_header'     => 5,
            'margin_footer'     => 5,
            'default_font'      => 'dejavuserif',
            'default_font_size' => 12,
            'tempDir'           => $tmpDir,
        ]);

        $mpdf->SetDirectionality('ltr');
        $mpdf->WriteHTML($html);

        $safeLabel = preg_replace('/[^a-zA-Z0-9\-]/', '-', strtoupper($validated['periodeLabel']));
        $filename  = 'Laporan-Pengaduan-' . $safeLabel . '.pdf';

        return response(
            $mpdf->Output($filename, \Mpdf\Output\Destination::STRING_RETURN),
            200,
            [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]
        );
    }

    /* ─────────────────────────────────────────────────────────────
     | Preview HTML (render g-word.blade.php)
     | POST /comp-recap/preview-word
     ──────────────────────────────────────────────────────────────*/
    public function previewWord(Request $request)
    {
        $validated = $request->validate([
            'jenis'          => 'required|in:bulanan,semester1,semester2,tahunan',
            'periodeLabel'   => 'required|string|max:120',
            'narasi'         => 'required|string|max:200',
            'tahun'          => 'required|string|size:4',
            'namaTtd'        => 'nullable|string|max:120',
            'nipTtd'         => 'nullable|string|max:30',
            'pangkat'        => 'nullable|string|max:80',
            'tangkar'        => 'required|array|min:1',
            'lapor'          => 'required|array|min:1',
            'tangkarDetails' => 'nullable|array',
            'laporDetails'   => 'nullable|array',
        ]);

        return view('dashboard.com-recap.generate.g-word', $this->buildViewData($validated));
    }

    /* ─────────────────────────────────────────────────────────────
     | Download .docx
     | POST /comp-recap/download-word
     ──────────────────────────────────────────────────────────────*/
    public function downloadWord(Request $request)
    {
        $validated = $request->validate([
            'jenis'          => 'required|in:bulanan,semester1,semester2,tahunan',
            'periodeLabel'   => 'required|string|max:120',
            'narasi'         => 'required|string|max:200',
            'tahun'          => 'required|string|size:4',
            'namaLaporan'    => 'nullable|string|max:120',
            'namaTtd'        => 'nullable|string|max:120',
            'nipTtd'         => 'nullable|string|max:30',
            'pangkat'        => 'nullable|string|max:80',
            'tangkar'        => 'required|array|min:1',
            'lapor'          => 'required|array|min:1',
            'tangkarDetails' => 'nullable|array',
            'laporDetails'   => 'nullable|array',
        ]);

        $periodeLabel   = strtoupper($validated['periodeLabel']);
        $narasi         = $validated['narasi'];
        $tahun          = $validated['tahun'];
        $namaTtd        = $validated['namaTtd']  ?? 'POLTAK S.M.L. TORUAN S.STP., MM';
        $nipTtd         = $validated['nipTtd']   ?? '19760726 199603 1 003';
        $pangkat        = $validated['pangkat']  ?? 'Pembina Tingkat I';
        $tangkar        = $validated['tangkar'];
        $lapor          = $validated['lapor'];
        $tangkarDetails = $validated['tangkarDetails'] ?? [];
        $laporDetails   = $validated['laporDetails']   ?? [];

        // Statistik
        $totalTangkar    = (int) array_sum(array_column($tangkar, 'total'));
        $menungguTangkar = (int) array_sum(array_column($tangkar, 'menunggu'));
        $totalLapor      = (int) array_sum(array_column($lapor,   'total'));
        $prosesLapor     = (int) array_sum(array_column($lapor,   'proses'));
        $waitTangkar     = array_values(array_filter($tangkar, fn($r) => (int)($r['menunggu'] ?? 0) > 0));
        $prosesLapList   = array_values(array_filter($lapor,   fn($r) => (int)($r['proses']   ?? 0) > 0));

        // ── PhpWord ──────────────────────────────────────────────
        $word = new PhpWord();
        $word->setDefaultFontName('Times New Roman');
        $word->setDefaultFontSize(12);

        // Section: F4/Folio 215.9mm x 330.2mm
        $section = $word->addSection([
            'pageSizeW'    => Converter::cmToTwip(21.59),
            'pageSizeH'    => Converter::cmToTwip(33.02),
            'marginTop'    => Converter::cmToTwip(2.54),
            'marginBottom' => Converter::cmToTwip(3.0),
            'marginLeft'   => Converter::cmToTwip(2.54),
            'marginRight'  => Converter::cmToTwip(2.54),
            'headerHeight' => Converter::cmToTwip(1.25),
            'footerHeight' => Converter::cmToTwip(0.6),
        ]);

        // ── Header: 2 baris — #00B0F0 + separator #4472C4 ──
        $header = $section->addHeader();
        $hdrTbl = $header->addTable([
            'borderSize' => 0, 'borderColor' => 'ffffff',
            'width' => 100 * 50, 'unit' => \PhpOffice\PhpWord\SimpleType\TblWidth::PERCENT,
            'cellMarginTop' => 40, 'cellMarginBottom' => 40,
        ]);
        $hdrTbl->addRow();
        $hdrCell1 = $hdrTbl->addCell(null, ['bgColor' => '00B0F0']);
        $hdrCell1->addText(
            'PENGADUAN PELAYANAN PUBLIK PEMERINTAH KABUPATEN KARAWANG',
            ['name' => 'Times New Roman', 'size' => 7, 'color' => 'ffffff'],
            ['alignment' => Jc::START]
        );
        $hdrCell2 = $hdrTbl->addCell(null, ['bgColor' => '00B0F0']);
        $hdrCell2->addText(
            $periodeLabel,
            ['name' => 'Times New Roman', 'size' => 7, 'bold' => true, 'color' => 'ffffff'],
            ['alignment' => Jc::END]
        );
        $hdrTbl->addRow(Converter::cmToTwip(0.11));
        $sepCell = $hdrTbl->addCell(null, ['bgColor' => '4472C4', 'gridSpan' => 2]);
        $sepCell->addText('', [], []);

        // ── Footer ──
        $footer = $section->addFooter();
        $ftrTbl = $footer->addTable([
            'borderSize' => 0, 'borderColor' => 'ffffff',
            'width' => 100 * 50, 'unit' => \PhpOffice\PhpWord\SimpleType\TblWidth::PERCENT,
        ]);
        $ftrTbl->addRow();
        $ftrCell1 = $ftrTbl->addCell(null);
        $ftrCell1->addText(
            'DINAS KOMUNIKASI DAN INFORMATIKA KABUPATEN KARAWANG',
            ['name' => 'Times New Roman', 'size' => 8, 'italic' => true, 'color' => '1565C0'],
            ['alignment' => Jc::START]
        );
        $ftrCell2 = $ftrTbl->addCell(null, ['bgColor' => '00B0F0']);
        $ftrCell2->addPreserveText('{PAGE}', ['name' => 'Times New Roman', 'size' => 8, 'bold' => true, 'color' => 'ffffff'], ['alignment' => Jc::CENTER]);

        // ── Paragraph styles (array) ─────────────────────────────
        //  PhpWord 1.4: style dikirim sebagai array ke tiap add* method
        $psCenter  = ['alignment' => Jc::CENTER,  'lineHeight' => 1.5];
        $psJustify = ['alignment' => Jc::BOTH,    'lineHeight' => 1.5,
                      'indentation' => ['firstLine' => Converter::cmToTwip(1.25)]];
        $psLeft    = ['alignment' => Jc::START,   'lineHeight' => 1.5,
                      'indentation' => ['left' => Converter::cmToTwip(1.25)]];
        $psLeftNoIn= ['alignment' => Jc::START,   'lineHeight' => 1.5];

        // ── Font styles ──────────────────────────────────────────
        $fBold   = ['bold' => true,  'name' => 'Times New Roman', 'size' => 12];
        $fNormal = ['name' => 'Times New Roman', 'size' => 12];

        // ── Helper: tambah baris kosong ──────────────────────────
        $blank = function() use ($section, $psLeftNoIn, $fNormal) {
            $section->addText('', $fNormal, $psLeftNoIn);
        };

        // ── Helper: tambah tabel dengan header berwarna (default: abu-abu) ─
        $makeTable = function(array $headers, array $widths, string $headerBg = 'D3D3D3', string $headerColor = '000000') use ($section, $fBold) {
            $tbl = $section->addTable([
                'borderSize'  => 6,
                'borderColor' => '000000',
                'cellMargin'  => 80,
                'width'       => 100 * 50,
                'unit'        => \PhpOffice\PhpWord\SimpleType\TblWidth::PERCENT,
            ]);
            $tbl->addRow();
            foreach ($headers as $i => $h) {
                $cell = $tbl->addCell($widths[$i], ['bgColor' => $headerBg]);
                $cell->addText($h, array_merge($fBold, ['color' => $headerColor]), ['alignment' => Jc::CENTER]);
            }
            return $tbl;
        };

        // ═════════════════════════════════════════════════════════
        // HALAMAN 1 — KATA PENGANTAR
        // ═════════════════════════════════════════════════════════
        $section->addText('KATA PENGANTAR', $fBold, $psCenter);
        $blank();

        $pengantarParas = [
            'Puji syukur kepada Allah SWT atas rahmat-Nya, buku Laporan Pengaduan Pelayanan Publik di Lingkungan Pemerintah Kabupaten Karawang ' . $narasi . ' dapat diselesaikan. Buku laporan ini dibuat sebagai bahan monitoring, evaluasi, maupun perencanaan pembangunan serta pelayanan publik di Lingkungan Pemerintah Kabupaten Karawang.',
            'Sesuai dengan amanat UU 25 tahun 2009 tentang Pelayanan Publik, bahwa pengelolaan pengaduan masyarakat memiliki arti yang sangat penting bagi peningkatan kualitas pelayanan publik. Pengawasan yang dilakukan oleh masyarakat terhadap penyelenggaraan pembangunan merupakan kontrol sosial yang sangat penting untuk mewujudkan pemerintah yang bersih dan bebas dari korupsi, kolusi, dan nepotisme. Oleh karena itu pengaduan masyarakat perlu ditangani secara cepat, tepat, efektif, efisien dan dapat dipertanggungjawabkan.',
            'Buku Laporan Pengaduan Pelayanan Publik ini dapat memberikan informasi bagi penyelenggara Pemerintahan untuk menciptakan transparansi dan akuntabilitas pelaksanaan pemerintahan sehingga dapat membangun kepercayaan masyarakat atas pelayanan publik yang diberikan. Hal ini sejalan dengan Peraturan Daerah Kabupaten Karawang Nomor 15 Tahun 2016 tentang Penyelenggaraan Pelayanan Publik serta Peraturan Bupati Karawang Nomor 88 Tahun ' . $tahun . ' tentang Pengelolaan Pengaduan Pelayanan Publik di Lingkungan Pemerintah Daerah.',
            'Buku laporan pengaduan ini memuat laporan pengaduan dari Aplikasi Tanggap Karawang (TANGKAR) dan Sistem Pengelolaan Pengaduan Pelayanan Publik Nasional Layanan Aspirasi dan Pengaduan Online Rakyat (SP4N LAPOR!) dari Android, website, lapor.go.id, facebook, instagram, twitter, whatsapp, sms gateway, email, dalam ' . $narasi . '.',
            'Atas nama pimpinan, diucapkan terima kasih dan penghargaan setinggi-tingginya kepada Tim Pengelolaan Pengaduan Pelayanan Publik Pemerintah Kabupaten Karawang, khususnya kepada Pejabat Penghubung dan Admin Unit Penyelenggara Pelayanan (UPP) pada Perangkat Daerah Kabupaten Karawang serta Instansi Vertikal / BUMN / BUMD di Kabupaten Karawang; dan semua pihak yang terlibat langsung maupun secara tidak langsung dalam pengelolaan pengaduan.',
        ];
        foreach ($pengantarParas as $txt) {
            $section->addText($txt, $fNormal, $psJustify);
        }

        $blank();
        $section->addText('Karawang,   ' . $tahun, $fNormal, $psCenter);
        $section->addText('KEPALA DINAS KOMUNIKASI DAN INFORMATIKA KABUPATEN KARAWANG', $fNormal, $psCenter);
        $section->addText('', $fNormal, $psCenter);
        $section->addText('', $fNormal, $psCenter);
        $section->addText('', $fNormal, $psCenter);
        $section->addText($namaTtd, $fBold, $psCenter);
        $section->addText($pangkat, $fNormal, $psCenter);
        $section->addText('NIP. ' . $nipTtd, $fNormal, $psCenter);

        // ═════════════════════════════════════════════════════════
        // HALAMAN 2 — BAB I: PENDAHULUAN
        // ═════════════════════════════════════════════════════════
        $section->addPageBreak();
        $section->addText('BAB I', $fBold, $psCenter);
        $section->addText('PENDAHULUAN', $fBold, $psCenter);
        $blank();

        $bab1Paras = [
            'Setiap warga negara berhak untuk mendapatkan pelayanan publik yang berkualitas, hal ini sesuai dengan amanat Undang - Undang Nomor 25 Tahun 2009 tentang Pelayanan Publik. Dimana tingkat kepuasan masyarakat terhadap pelayanan publik, menjadi salah satu tolak ukur capaian keberhasilan kinerja pemerintah. Salah satu upaya dalam meningkatkan kualitas pelayanan publik adalah memperkuat partisipasi masyarakat melalui pengelolaan pengaduan pelayanan publik yang cepat, tepat, efektif, efisien dan dapat dipertanggungjawabkan.',
            'Hal tersebut telah diatur dalam Peraturan Presiden Nomor 76 Tahun 2013 tentang Pengelolaan Pengaduan Pelayanan Publik, dan di tingkat daerah melalui Peraturan Bupati Karawang Nomor 88 Tahun ' . $tahun . ' tentang Pengelolaan Pengaduan Pelayanan Publik di Lingkungan Pemerintah Daerah. Peraturan ini telah memberikan kepastian dan jaminan hukum bagi setiap masyarakat untuk dapat berpartisipasi aktif dalam penyelenggaraan pelayanan publik.',
            'Sebagai bentuk keseriusan Pemerintah Kabupaten Karawang dalam mengelola pengaduan pelayanan publik, yaitu dengan menyediakan Layanan Pengaduan Tanggap Karawang (Tangkar) dan SP4N Lapor. Tangkar dan SP4N Lapor dibentuk untuk merealisasikan kebijakan "No Wrong Door Policy", yang menjamin hak masyarakat agar pengaduan dari manapun dan jenis apapun, akan disalurkan kepada penyelenggara pelayanan publik yang berwenang menanganinya.',
            'Bentuk keseriusan tersebut di tuangkan dalam Aplikasi Tangkar dan SP4N Lapor yang merupakan jembatan komunikasi antara masyarakat dengan Pemerintah Daerah, sehingga terjalin komunikasi dua arah, interaktif dan dialogis, yang cepat merespon bila ada keluhan dan permasalahan di tengah masyarakat. Dengan adanya Tangkar dan SP4N Lapor, diharapkan pengaduan masyarakat mengenai pelayanan publik di Kabupaten Karawang dapat ditangani dengan cepat, transparan, dan akuntabel. Selain itu Out Put Aplikasi Tangkar dan SP4N Lapor tersebut dapat dipergunakan oleh pembuat kebijakan pada Dinas/Instansi terkait sebagai referensi dalam menyusun bahan kebijakan perencanaan, pelaksanaan, monitoring dan evaluasi dalam rangka peningkatan pelayanan prima kepada masyarakat.',
        ];
        foreach ($bab1Paras as $txt) {
            $section->addText($txt, $fNormal, $psJustify);
        }

        $section->addText(
            'Laporan rekapitulasi pengaduan Tangkar dan SP4N Lapor ' . $narasi . ' sebagai berikut:',
            $fNormal, $psJustify
        );

        // Bullet statistik — pakai TextRun untuk mixed bold/normal dalam satu baris
        $run1 = $section->addTextRun($psLeft);
        $run1->addText('Total pengaduan sejumlah ', $fNormal);
        $run1->addText(number_format($totalTangkar, 0, ',', '.') . ' (' . self::terbilang($totalTangkar) . ')', $fBold);
        $run1->addText(' pengaduan di Aplikasi Tangkar;', $fNormal);

        $run2 = $section->addTextRun($psLeft);
        $run2->addText('Total pengaduan sejumlah ', $fNormal);
        $run2->addText(number_format($totalLapor, 0, ',', '.') . ' (' . self::terbilang($totalLapor) . ')', $fBold);
        $run2->addText(' pengaduan melalui SP4N Lapor!', $fNormal);

        // Tabel menunggu Tangkar
        if (count($waitTangkar) > 0) {
            $run3 = $section->addTextRun($psLeft);
            $run3->addText('Total pengaduan yang menunggu tindak lanjut sejumlah ', $fNormal);
            $run3->addText($menungguTangkar . ' (' . self::terbilang($menungguTangkar) . ')', $fBold);
            $run3->addText(' pengaduan di Aplikasi Tangkar, di mana terdapat pada:', $fNormal);

            $section->addText(
                'Tabel 1. Tabel Pengaduan Masyarakat Yang Menunggu Tindak Lanjut di ' . $narasi,
                ['italic' => true, 'name' => 'Times New Roman', 'size' => 12],
                $psCenter
            );

            $tbl1 = $makeTable(['No', 'OPD', 'Menunggu'], [500, 5500, 1500], 'FFFFFF', '000000');
            foreach ($waitTangkar as $i => $r) {
                $tbl1->addRow();
                $tbl1->addCell(500)->addText((string)($i + 1), $fNormal, ['alignment' => Jc::CENTER]);
                $tbl1->addCell(5500)->addText($r['opd'] ?? '', $fNormal);
                $tbl1->addCell(1500)->addText((string)($r['menunggu'] ?? 0), $fNormal, ['alignment' => Jc::CENTER]);
            }
            $tbl1->addRow();
            $tbl1->addCell(6000)->addText('TOTAL JUMLAH PENGADUAN', $fBold, ['alignment' => Jc::CENTER]);
            $tbl1->addCell(1500)->addText((string)$menungguTangkar, $fBold, ['alignment' => Jc::CENTER]);
            $blank();
        } else {
            $section->addText('Tidak ada pengaduan yang menunggu pada SP4N Lapor!', $fNormal, $psLeft);
        }

        $section->addText('Tidak ada pengaduan yang masih dalam proses di Aplikasi Tangkar', $fNormal, $psLeft);

        // Tabel proses LAPOR
        if (count($prosesLapList) > 0) {
            $run4 = $section->addTextRun($psLeft);
            $run4->addText('Total pengaduan yang masih dalam proses tindak lanjut sejumlah ', $fNormal);
            $run4->addText($prosesLapor . ' (' . self::terbilang($prosesLapor) . ')', $fBold);
            $run4->addText(' pengaduan di SP4N Lapor!', $fNormal);

            $section->addText(
                'Tabel 3. Tabel Pengaduan Masyarakat Yang Dalam Proses Tindak Lanjut di ' . $narasi,
                ['italic' => true, 'name' => 'Times New Roman', 'size' => 12],
                $psCenter
            );

            $tbl3 = $makeTable(['No', 'ODP', 'Proses'], [500, 5500, 1500], 'FFFFFF', '000000');
            foreach ($prosesLapList as $i => $r) {
                $tbl3->addRow();
                $tbl3->addCell(500)->addText((string)($i + 1), $fNormal, ['alignment' => Jc::CENTER]);
                $tbl3->addCell(5500)->addText($r['unit'] ?? '', $fNormal);
                $tbl3->addCell(1500)->addText((string)($r['proses'] ?? 0), $fNormal, ['alignment' => Jc::CENTER]);
            }
            $tbl3->addRow();
            $tbl3->addCell(6000)->addText('TOTAL JUMLAH PENGADUAN', $fBold, ['alignment' => Jc::CENTER]);
            $tbl3->addCell(1500)->addText((string)$prosesLapor, $fBold, ['alignment' => Jc::CENTER]);
            $blank();
        } else {
            $section->addText('Tidak ada pengaduan yang masih dalam proses di SP4N Lapor!', $fNormal, $psLeft);
        }

        // ═════════════════════════════════════════════════════════
        // HALAMAN 3 — BAB II: REKAPITULASI
        // ═════════════════════════════════════════════════════════
        $section->addPageBreak();
        $section->addText('BAB II', $fBold, $psCenter);
        $section->addText('REKAPITULASI PENGADUAN PELAYANAN PUBLIK', $fBold, $psCenter);
        $section->addText('MELALUI APLIKASI TANGKAR', $fBold, $psCenter);
        $section->addText($periodeLabel, $fBold, $psCenter);
        $blank();

        $section->addText(
            'Berikut ini rekapitulasi 10 besar jumlah pengaduan pelayanan publik terbanyak melalui aplikasi Tangkar selama ' . $narasi . ' per unit organisasi, yaitu sebagai berikut:',
            $fNormal, $psJustify
        );

        foreach (array_slice($tangkar, 0, 10) as $r) {
            $runT = $section->addTextRun($psLeft);
            $runT->addText(($r['opd'] ?? ''), $fBold);
            $runT->addText(
                ' sebanyak ' . number_format((int)($r['total'] ?? 0), 0, ',', '.') . ' pengaduan, dengan capaian penyelesaian sebanyak ' . number_format((int)($r['selesai'] ?? 0), 0, ',', '.') . ' pengaduan atau ' . ($r['persen'] ?? 0) . '%;',
                $fNormal
            );
        }

        $blank();
        $section->addText('REKAPITULASI PENGADUAN PELAYANAN PUBLIK', $fBold, $psCenter);
        $section->addText('MELALUI SP4N LAPOR!', $fBold, $psCenter);
        $section->addText($periodeLabel, $fBold, $psCenter);
        $blank();

        $section->addText(
            'Berikut ini rekapitulasi 10 besar jumlah pengaduan pelayanan publik terbanyak melalui SP4N Lapor! selama ' . $narasi . ' per unit organisasi, yaitu sebagai berikut:',
            $fNormal, $psJustify
        );

        foreach (array_slice($lapor, 0, 10) as $r) {
            $runL = $section->addTextRun($psLeft);
            $runL->addText(($r['unit'] ?? ''), $fBold);
            $runL->addText(
                ' sebanyak ' . number_format((int)($r['total'] ?? 0), 0, ',', '.') . ' pengaduan, dengan capaian penyelesaian sebanyak ' . number_format((int)($r['selesai'] ?? 0), 0, ',', '.') . ' pengaduan atau ' . ($r['persen'] ?? 0) . '%;',
                $fNormal
            );
        }

        $blank();
        $section->addText(
            'Rincian lengkap rekapitulasi pengaduan pelayanan publik terbanyak melalui Tangkar dan SP4N Lapor selama ' . $narasi . ' dapat dilihat pada Lampiran;',
            $fNormal, $psJustify
        );

        // ═════════════════════════════════════════════════════════
        // HALAMAN 4+ — BAB III: RINCIAN PER INSTANSI
        // ═════════════════════════════════════════════════════════
        $hasDetail = count($tangkarDetails) > 0 || count($laporDetails) > 0;
        if ($hasDetail) {
            $section->addPageBreak();
            $section->addText('BAB III', $fBold, $psCenter);
            $section->addText('RINCIAN PENGADUAN PELAYANAN PUBLIK', $fBold, $psCenter);
            $section->addText('PER INSTANSI MELALUI APLIKASI TANGKAR DAN SP4N LAPOR!', $fBold, $psCenter);
            $section->addText($periodeLabel, $fBold, $psCenter);
            $blank();

            $instNum = 1;
            foreach ($tangkarDetails as $d) {
                $instansi  = $d['instansi'] ?? 'Instansi';
                $totalInst = (int)($d['total'] ?? 0);
                $rows      = $d['rows'] ?? [];
                $dominasi  = !empty($rows) ? ($rows[0]['kategori'] ?? '') : '';
                $domJml    = !empty($rows) ? (int)($rows[0]['jumlah'] ?? 0) : 0;

                $section->addText($instNum . '. ' . strtoupper($instansi), $fBold, $psLeftNoIn);
                $section->addText($instNum . '.1 PENGADUAN MELALUI APLIKASI TANGKAR', $fBold, $psLeftNoIn);

                if ($totalInst > 0 && $dominasi) {
                    $section->addText(
                        'Dari total ' . number_format($totalInst, 0, ',', '.') . ' pengaduan yang masuk ke ' . $instansi . ' di ' . $narasi . ', didominasi tentang ' . strtoupper($dominasi) . ' sebanyak ' . number_format($domJml, 0, ',', '.') . ' pengaduan. Jenis/Katagori pengaduan yang ditujukan ' . $instansi . ' sebagai berikut:',
                        $fNormal, $psJustify
                    );
                }

                if (!empty($rows)) {
                    $tblD = $makeTable(['KATEGORI', 'JUMLAH'], [5500, 2000], '0070C0', 'ffffff');
                    foreach ($rows as $row) {
                        $tblD->addRow();
                        $tblD->addCell(5500)->addText($row['kategori'] ?? '', $fNormal);
                        $tblD->addCell(2000)->addText((string)($row['jumlah'] ?? 0), $fNormal, ['alignment' => Jc::CENTER]);
                    }
                    $tblD->addRow();
                    $tblD->addCell(5500)->addText('TOTAL PENGADUAN', $fBold);
                    $tblD->addCell(2000)->addText((string)$totalInst, $fBold, ['alignment' => Jc::CENTER]);
                    $blank();
                }
                $instNum++;
            }

            foreach ($laporDetails as $d) {
                $instansi  = $d['instansi'] ?? 'Instansi';
                $totalInst = (int)($d['total'] ?? 0);
                $rows      = $d['rows'] ?? [];
                $dominasi  = !empty($rows) ? ($rows[0]['kategori'] ?? '') : '';
                $domJml    = !empty($rows) ? (int)($rows[0]['jumlah'] ?? 0) : 0;

                $section->addText($instNum . '. ' . strtoupper($instansi), $fBold, $psLeftNoIn);
                $section->addText($instNum . '.1 PENGADUAN MELALUI SP4N LAPOR!', $fBold, $psLeftNoIn);

                if ($totalInst > 0 && $dominasi) {
                    $section->addText(
                        'Dari total ' . number_format($totalInst, 0, ',', '.') . ' pengaduan yang masuk ke ' . $instansi . ' di ' . $narasi . ', didominasi tentang ' . strtoupper($dominasi) . ' sebanyak ' . number_format($domJml, 0, ',', '.') . ' pengaduan. Jenis/Katagori pengaduan yang ditujukan ' . $instansi . ' sebagai berikut:',
                        $fNormal, $psJustify
                    );
                }

                if (!empty($rows)) {
                    $tblD = $makeTable(['KATEGORI', 'JUMLAH'], [5500, 2000], '0070C0', 'ffffff');
                    foreach ($rows as $row) {
                        $tblD->addRow();
                        $tblD->addCell(5500)->addText($row['kategori'] ?? '', $fNormal);
                        $tblD->addCell(2000)->addText((string)($row['jumlah'] ?? 0), $fNormal, ['alignment' => Jc::CENTER]);
                    }
                    $tblD->addRow();
                    $tblD->addCell(5500)->addText('TOTAL PENGADUAN', $fBold);
                    $tblD->addCell(2000)->addText((string)$totalInst, $fBold, ['alignment' => Jc::CENTER]);
                    $blank();
                }
                $instNum++;
            }
        }

        // ═════════════════════════════════════════════════════════
        // LAMPIRAN — TANGKAR
        // ═════════════════════════════════════════════════════════
        $section->addPageBreak();
        $section->addText('LAPORAN', $fBold, $psCenter);
        $section->addText('REKAPITULASI PENGADUAN TANGKAR', $fBold, $psCenter);
        $section->addText($periodeLabel, $fBold, $psCenter);
        $blank();

        $totTangkarTotal    = (int) array_sum(array_column($tangkar, 'total'));
        $totTangkarMenunggu = (int) array_sum(array_column($tangkar, 'menunggu'));
        $totTangkarProses   = (int) array_sum(array_column($tangkar, 'proses'));
        $totTangkarSelesai  = (int) array_sum(array_column($tangkar, 'selesai'));
        $totTangkarPersen   = $totTangkarTotal > 0 ? round($totTangkarSelesai / $totTangkarTotal * 100, 2) : 0;

        $tblLampT = $makeTable(['No', 'OPD', 'Total', 'Menunggu', 'Proses', 'Selesai', '%'],
                               [700, 5500, 1200, 1200, 1200, 1200, 1200], '92D050', '000000');
        foreach ($tangkar as $i => $r) {
            $tblLampT->addRow();
            $tblLampT->addCell(700)->addText((string)($i + 1), $fNormal, ['alignment' => Jc::CENTER]);
            $tblLampT->addCell(5500)->addText($r['opd'] ?? '', $fNormal);
            $tblLampT->addCell(1200)->addText((string)($r['total'] ?? 0), $fNormal, ['alignment' => Jc::CENTER]);
            $tblLampT->addCell(1200)->addText((string)($r['menunggu'] ?? 0), $fNormal, ['alignment' => Jc::CENTER]);
            $tblLampT->addCell(1200)->addText((string)($r['proses'] ?? 0), $fNormal, ['alignment' => Jc::CENTER]);
            $tblLampT->addCell(1200)->addText((string)($r['selesai'] ?? 0), $fNormal, ['alignment' => Jc::CENTER]);
            $tblLampT->addCell(1200)->addText(($r['persen'] ?? 0) . '%', $fNormal, ['alignment' => Jc::CENTER]);
        }
        $tblLampT->addRow();
        $tblLampT->addCell(6200)->addText('TOTAL KESELURUHAN', $fBold, ['alignment' => Jc::CENTER]);
        $tblLampT->addCell(1200)->addText((string)$totTangkarTotal, $fBold, ['alignment' => Jc::CENTER]);
        $tblLampT->addCell(1200)->addText((string)$totTangkarMenunggu, $fBold, ['alignment' => Jc::CENTER]);
        $tblLampT->addCell(1200)->addText((string)$totTangkarProses, $fBold, ['alignment' => Jc::CENTER]);
        $tblLampT->addCell(1200)->addText((string)$totTangkarSelesai, $fBold, ['alignment' => Jc::CENTER]);
        $tblLampT->addCell(1200)->addText($totTangkarPersen . '%', $fBold, ['alignment' => Jc::CENTER]);

        // ═════════════════════════════════════════════════════════
        // LAMPIRAN — SP4N LAPOR!
        // ═════════════════════════════════════════════════════════
        $section->addPageBreak();
        $section->addText('LAPORAN', $fBold, $psCenter);
        $section->addText('REKAPITULASI PENGADUAN SP4N LAPOR!', $fBold, $psCenter);
        $section->addText($periodeLabel, $fBold, $psCenter);
        $blank();

        $totLaporTotal    = (int) array_sum(array_column($lapor, 'total'));
        $totLaporMenunggu = (int) array_sum(array_column($lapor, 'menunggu'));
        $totLaporProses   = (int) array_sum(array_column($lapor, 'proses'));
        $totLaporSelesai  = (int) array_sum(array_column($lapor, 'selesai'));
        $totLaporPersen   = $totLaporTotal > 0 ? round($totLaporSelesai / $totLaporTotal * 100, 2) : 0;

        $tblLampL = $makeTable(['No', 'Unit', 'Total', 'Menunggu', 'Proses', 'Selesai', '%'],
                               [700, 5500, 1200, 1200, 1200, 1200, 1200], '92D050', '000000');
        foreach ($lapor as $i => $r) {
            $tblLampL->addRow();
            $tblLampL->addCell(700)->addText((string)($i + 1), $fNormal, ['alignment' => Jc::CENTER]);
            $tblLampL->addCell(5500)->addText($r['unit'] ?? '', $fNormal);
            $tblLampL->addCell(1200)->addText((string)($r['total'] ?? 0), $fNormal, ['alignment' => Jc::CENTER]);
            $tblLampL->addCell(1200)->addText((string)($r['menunggu'] ?? 0), $fNormal, ['alignment' => Jc::CENTER]);
            $tblLampL->addCell(1200)->addText((string)($r['proses'] ?? 0), $fNormal, ['alignment' => Jc::CENTER]);
            $tblLampL->addCell(1200)->addText((string)($r['selesai'] ?? 0), $fNormal, ['alignment' => Jc::CENTER]);
            $tblLampL->addCell(1200)->addText(($r['persen'] ?? 0) . '%', $fNormal, ['alignment' => Jc::CENTER]);
        }
        $tblLampL->addRow();
        $tblLampL->addCell(6200)->addText('TOTAL KESELURUHAN', $fBold, ['alignment' => Jc::CENTER]);
        $tblLampL->addCell(1200)->addText((string)$totLaporTotal, $fBold, ['alignment' => Jc::CENTER]);
        $tblLampL->addCell(1200)->addText((string)$totLaporMenunggu, $fBold, ['alignment' => Jc::CENTER]);
        $tblLampL->addCell(1200)->addText((string)$totLaporProses, $fBold, ['alignment' => Jc::CENTER]);
        $tblLampL->addCell(1200)->addText((string)$totLaporSelesai, $fBold, ['alignment' => Jc::CENTER]);
        $tblLampL->addCell(1200)->addText($totLaporPersen . '%', $fBold, ['alignment' => Jc::CENTER]);

        // ── Simpan & stream ──────────────────────────────────────
        $tmpDir  = storage_path('app');
        if (!is_dir($tmpDir)) {
            mkdir($tmpDir, 0755, true);
        }
        $tmpPath = $tmpDir . '/laporan-' . uniqid() . '.docx';

        $writer = IOFactory::createWriter($word, 'Word2007');
        $writer->save($tmpPath);

        $safeLabel = preg_replace('/[^a-zA-Z0-9\-]/', '-', $periodeLabel);
        $filename  = 'Laporan-Pengaduan-' . $safeLabel . '.docx';

        return response()->download($tmpPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    /* ── Build data untuk blade template ────────────────────────*/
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
            'periodeLabel'   => strtoupper($v['periodeLabel']),
            'narasi'         => $v['narasi'],
            'tahun'          => $v['tahun'],
            'namaTtd'        => $v['namaTtd']  ?? 'POLTAK S.M.L. TORUAN S.STP., MM',
            'nipTtd'         => $v['nipTtd']   ?? '19760726 199603 1 003',
            'pangkat'        => $v['pangkat']  ?? 'Pembina Tingkat I',
            'tangkar'        => $tangkar,
            'lapor'          => $lapor,
            'top10Tangkar'   => array_slice($tangkar, 0, 10),
            'top10Lapor'     => array_slice($lapor,   0, 10),
            'tangkarDetails' => $tangkarDetails,
            'laporDetails'   => $laporDetails,
            'totalTangkar'   => $totalTangkar,
            'totalLapor'     => $totalLapor,
            'menungguTangkar'=> $menungguTangkar,
            'prosesLapor'    => $prosesLapor,
            'waitTangkar'    => array_values(array_filter($tangkar, fn($r) => (int)($r['menunggu'] ?? 0) > 0)),
            'prosesLapList'  => array_values(array_filter($lapor,   fn($r) => (int)($r['proses']   ?? 0) > 0)),
            'terbilang'      => fn(int $n) => self::terbilang($n),
        ];
    }

    /* ── Terbilang ──────────────────────────────────────────────*/
    private static function terbilang(int $n): string
    {
        if ($n === 0) return 'Nol';
        $satuan = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan',
                   'Sepuluh', 'Sebelas', 'Dua Belas', 'Tiga Belas', 'Empat Belas', 'Lima Belas',
                   'Enam Belas', 'Tujuh Belas', 'Delapan Belas', 'Sembilan Belas'];
        $ber = function (int $x) use (&$ber, $satuan): string {
            if ($x < 20) return $satuan[$x];
            if ($x < 100) {
                $t = ['','','Dua Puluh','Tiga Puluh','Empat Puluh','Lima Puluh',
                      'Enam Puluh','Tujuh Puluh','Delapan Puluh','Sembilan Puluh'];
                return $t[intdiv($x, 10)] . ($x % 10 ? ' ' . $satuan[$x % 10] : '');
            }
            if ($x < 1000) {
                $h = intdiv($x, 100);
                return ($h === 1 ? 'Seratus' : $satuan[$h] . ' Ratus') . ($x % 100 ? ' ' . $ber($x % 100) : '');
            }
            if ($x < 1_000_000) {
                $r = intdiv($x, 1000);
                return ($r === 1 ? 'Seribu' : $ber($r) . ' Ribu') . ($x % 1000 ? ' ' . $ber($x % 1000) : '');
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
