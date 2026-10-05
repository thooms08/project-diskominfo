<style>
    /* ── Off-screen measure container — disembunyikan dari tampilan ── */
    #paperMeasure,
    .preview-sheet-content {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 11px;
        line-height: 1.5;
        color: #000;
    }
    #paperMeasure {
        background: #fff;
        width: 473px;
        padding: 13px 40px 56px 47px;
        position: absolute;
        top: -99999px;
        left: 0;
        pointer-events: none;
        z-index: -1;
        box-sizing: border-box;
    }
    .preview-sheet-viewport {
        position: absolute;
        top: 13px;
        left: 47px;
        right: 40px;
        overflow: hidden;
    }
    .preview-sheet-content {
        position: absolute;
        left: 0;
        width: 100%;
    }

    .surat-section-body p.alenia {
        text-indent: 32px;
        text-align: justify;
    }
    .text-conclusion {
        text-indent: 32px;
        text-align: justify;
        white-space: pre-line;
    }
    .tbl-isu td.col-topik {
        text-align: justify;
        vertical-align: top;
    }
    .tbl-isu td.col-instansi {
        text-align: left;
        vertical-align: top;
    }
    .agency-list-item {
        margin-bottom: 2px;
        white-space: nowrap;
    }
    .kop{
        width:100%;
        border-collapse:collapse;
        border-bottom:3px solid #000;
        margin-bottom:9px;
        padding-bottom:7px;
    }
    .ttd{
        width:275px;
        margin-left:auto;
        margin-right:0;
        border-collapse:collapse;
    }
    /* Reuse styles dari medsos/koran untuk surat body */
    .meta-wrap { display:flex; justify-content:space-between; margin:8px 0 7px; font-size:11px; }
    .meta-left table td { padding:1px 3px 1px 0; vertical-align:top; }
    .meta-left table td:nth-child(2) { padding-right:5px; }
    .meta-right { text-align:right; white-space:nowrap; font-size:11px; }
    .yth-wrap  { margin:7px 0; font-size:11px; }
    .yth-table { border-collapse:collapse; }
    .yth-table td { padding:1px 0; vertical-align:top; }
    .yth-table .td-yth { white-space:nowrap; padding-right:5px; }
    .yth-table .td-no  { padding-right:3px; white-space:nowrap; }
    .yth-di    { margin-left:22px; margin-top:3px; }
    .yth-kota  { letter-spacing:5px; margin-left:28px; }
    .surat-body { font-size:11px; text-align:justify; }
    .surat-body p { margin:4px 0; }
    .surat-title { font-weight:bold; margin:9px 0 0; display:table; width:100%; }
    .surat-title .st-point { display:table-cell; white-space:nowrap; padding-right:4px; vertical-align:top; width:16px; }
    .surat-title .st-text  { display:table-cell; vertical-align:top; }
    .surat-section-body { padding-left:16px; margin-bottom:4px; }
    .surat-section-body p { margin:4px 0; }
    .surat-list { margin:3px 0; padding-left:16px; }
    .surat-list li { margin-bottom:2px; }
    .tbl-isu { width:100%; border-collapse:collapse; font-size:9.5px; margin:5px 0; }
    .tbl-isu th, .tbl-isu td { border:1px solid #000; padding:2.5px 3.5px; vertical-align:middle; text-align:center; box-sizing:border-box; }
    .tbl-isu th { background:#fff; font-weight:bold; }
    .ph { color:#9ca3af; font-style:italic; }
</style>
{{-- ============================================================
     KANAN: PRATINJAU
     ============================================================ --}}
<div class="split-preview">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-2 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-eye text-primary"></i>
                <span class="fw-semibold">Pratinjau Surat</span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="paper-wrap">
                {{-- Halaman-halaman kertas dirender oleh JS --}}
                <div id="previewPages"></div>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     KONTEN SURAT — tersembunyi (off-screen), diukur & di-clone oleh JS.
     ============================================================ --}}
<div id="paperMeasure">

    {{-- Kop --}}
    <table class="kop">
        <tr>
            <td style="width:60px; vertical-align:middle; text-align:left;">
                <img src="{{ asset('assets/logo-karawangkab.svg') }}" alt="Logo Karawang" style="width:52px; height:auto;">
            </td>
            <td style="text-align:center; vertical-align:middle;">
                <div style="font-size:13px; font-weight:normal;">PEMERINTAH KABUPATEN KARAWANG</div>
                <div style="font-size:14px; font-weight:bold; text-transform:uppercase;">DINAS KOMUNIKASI DAN INFORMATIKA</div>
                <div style="font-size:10px;">Jl. Jenderal Ahmad Yani Nomor 1 Karawang, Kode Pos 41312</div>
                <div style="font-size:8px;">Laman: https://diskominfo.karawangkab.go.id &nbsp; Pos-El: diskominfo@karawangkab.go.id</div>
            </td>
        </tr>
    </table>

    {{-- Meta --}}
    <div class="meta-wrap">
        <div class="meta-left">
            <table>
                <tr><td>Nomor</td><td>:</td><td id="prevNomor" class="ph">Belum diisi</td></tr>
                <tr><td>Sifat</td><td>:</td><td>Biasa</td></tr>
                <tr><td>Lampiran</td><td>:</td><td>1 (satu) berkas</td></tr>
                <tr>
                    <td style="vertical-align:top;">Hal</td>
                    <td style="vertical-align:top;">:</td>
                    <td style="max-width:220px;">Rekomendasi Komunikasi Publik Hasil Pemantauan Isu dan Aduan Masyarakat Kabupaten Karawang</td>
                </tr>
            </table>
        </div>
        <div class="meta-right">
            Karawang, <span id="prevTanggal">{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</span>
        </div>
    </div>

    {{-- Yth --}}
    <div class="yth-wrap">
        <table id="prevDears" class="yth-table"></table>
        <div class="yth-di">di -</div>
        <div class="yth-kota">KARAWANG</div>
    </div>

    {{-- Body --}}
    <div class="surat-body">
        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Dengan hormat, berikut ini kami sampaikan Rekomendasi Komunikasi Atas Hasil Pemantauan Isu Publik dan Aduan Masyarakat, periode <span id="prevPeriode">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span> per pukul 12.00 WIB.</p>

        <div class="surat-title"><span class="st-point">A.</span><span class="st-text">PENDAHULUAN</span></div>
        <div class="surat-section-body">
            <p>Berdasarkan Peraturan Menteri Komunikasi dan Informatika Republik Indonesia
                Nomor 4 Tahun 2024 tentang Penyelenggaraan Urusan Pemerintahan Konkuren
                Bidang Komunikasi dan Informatika, Pasal 8 menjelaskan bahwa Sub Kegiatan
                Monitoring Informasi Kebijakan, Opini, dan Aspirasi Publik, salah satu aktivitasnya
                adalah melakukan pemantauan isu publik serta pemantauan aduan masyarakat.
            </p>
            <p>Pemantauan isu publik dilakukan dengan cara:</p>
            <ol class="surat-list">
                <li> Mengumpulkan informasi dari media massa dan media sosial</li>
                <li> Menganalisis informasi kebijakan</li>
                <li> Menyusun rekomendasi komunikasi atas hasil analisis, termasuk isu terindikasikrisis.</li>
            </ol>
            <p>Pemantauan aduan masyarakat dilakukan dengan cara:</p>
            <ol class="surat-list">
                <li> Mengumpulkan data aduan masyarakat</li>
                <li> Mengumpulkan data aduan masyarakat</li>
                <li> Menyusun rekomendasi komunikasi</li>
            </ol>
        </div>

        <div class="surat-title"><span class="st-point">B.</span><span class="st-text">HASIL PEMANTAUAN ISU PUBLIK DAN ADUAN MASYARAKAT</span></div>
        <div class="surat-section-body">
            <p>Isu yang berkembang di Kabupaten Karawang saat ini didominasi oleh <span id="prevDominasi" class="ph">...</span> dengan rekapitulasi sebagai berikut:</p>
           <table class="tbl-isu">
                <thead>
                    <tr>
                        <th style="width:22px;">No.</th>
                        <th>Kategori Isu</th>
                        <th>Topik Utama</th>
                        <th style="width:42px;">Jml. Aduan</th>
                        <th style="width:58px;">Sumber</th>
                        <th style="width:22%;">Instansi Terkait</th>
                    </tr>
                </thead>
                <tbody id="prevIsuTable">
                    <tr>
                        <td>1</td>
                        <td class="ph">-</td>
                        <td class="ph col-topik">-</td>
                        <td class="ph">-</td>
                        <td class="ph">-</td>
                        <td class="ph col-instansi">-</td>
                    </tr>
                </tbody>
            </table>
            <p><em>Data terlampir.</em></p>
        </div>

        <div class="surat-title"><span class="st-point">C.</span><span class="st-text">REKOMENDASI KOMUNIKASI</span></div>
        <div class="surat-section-body">
            <ol id="prevRekkom" class="surat-list">
                <li class="ph">Belum diisi...</li>
            </ol>
        </div>

        <div class="surat-title"><span class="st-point">D.</span><span class="st-text">KESIMPULAN DAN PENUTUP</span></div>
        <div class="surat-section-body">
            <p>Kesimpulan atas hasil pemantauan isu yang memerlukan perhatian segera adalah:</p>
            <p id="prevConclusion" class="ph text-conclusion">Belum diisi...</p>
            <p class="alenia" >Demikian laporan hasil pemantauan isu publik dan aduan masyarakat di wilayah Kabupaten Karawang ini disampaikan, sebagai bahan pertimbangan dalam penyusunan strategi komunikasi publik bagi SKPD terkait melalui kanal media sosial. Atas perhatiannya, kami ucapkan terima kasih.</p>
        </div>

        {{-- TTD --}}
        <div style="margin-top:18px;">
            <table class="ttd">
                <tr>
                    <td style="font-weight:bold; font-size:11px; text-align:left; padding-bottom:8px; line-height:1.3;">
                        KEPALA DINAS KOMUNIKASI DAN INFORMATIKA<br>KABUPATEN KARAWANG
                    </td>
                </tr>
                <tr>
                    <td>
                        <table style="width:100%; border:1px solid #000; border-collapse:collapse;">
                            <tr>
                                <td style="width:52px; vertical-align:top; padding:8px 4px 8px 8px;">
                                    <img src="{{ asset('assets/logo-karawangkab.svg') }}" alt="Logo" style="width:46px; height:auto;">
                                </td>
                                <td style="vertical-align:top; font-size:9px; line-height:1.4; text-align:left; padding:8px 8px 8px 0;">
                                    <div>Ditandatangani secara elektronik oleh:</div>
                                    <div style="height:36px;"></div>
                                    <div style="font-weight:bold;">POLTAK S.M.L TORUAN, S.S.T.P., M.M.</div>
                                    <div>Pembina Utama Muda</div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        {{-- Tembusan --}}
        <div style="margin-top:18px; font-size:11px;">
            <div>Tembusan:</div>
            <ol class="surat-list" style="margin-top:2px;">
                <li>Bupati Karawang;</li>
                <li>Wakil Bupati Karawang;</li>
                <li>Sekretaris Daerah Kabupaten Karawang.</li>
            </ol>
        </div>
    </div>
</div>