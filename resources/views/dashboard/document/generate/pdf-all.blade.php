<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Surat Siap Jadi</title>
<style>{!! file_get_contents(resource_path('css/dashboard/document/generate/pdf-all.css')) !!}</style>
</head>
<body>

{{-- ============================================================
     BAGIAN 1: SURAT REKOMENDASI
     ============================================================ --}}
@if($bundle->recomendation)
@php $recomendation = $bundle->recomendation; @endphp

    {{-- KOP SURAT --}}
    <table class="kop-table">
        <tr>
            <td class="kop-logo-cell">
                <img src="{{ public_path('assets/logo-karawangkab.png') }}" alt="Logo Karawang" class="kop-logo">
            </td>
            <td class="kop-text-cell">
                <div class="k-pemerintah">PEMERINTAH KABUPATEN KARAWANG</div>
                <div class="k-dinas">DINAS KOMUNIKASI DAN INFORMATIKA</div>
                <div class="k-alamat1">Jl. Jenderal Ahmad Yani Nomor 1 Karawang, Kode Pos 41312</div>
                <div class="k-alamat2">Laman: https://diskominfo.karawangkab.go.id &nbsp;&nbsp; Pos-El: diskominfo@karawangkab.go.id</div>
            </td>
            <td class="kop-spacer-cell"></td>
        </tr>
    </table>
    <div class="line-thick"></div>
    <div class="line-thin"></div>

    {{-- META SURAT --}}
    <table class="meta-table">
        <tr>
            <td class="meta-left">
                <table class="meta-left-inner">
                    <tr><td>Nomor</td><td class="td-colon">:</td><td>{{ $recomendation->reference_number }}</td></tr>
                    <tr><td>Sifat</td><td class="td-colon">:</td><td>Biasa</td></tr>
                    <tr><td>Lampiran</td><td class="td-colon">:</td><td>1 (satu) berkas</td></tr>
                    <tr>
                        <td style="vertical-align:top;">Hal</td>
                        <td class="td-colon" style="vertical-align:top;">:</td>
                        <td>Rekomendasi Komunikasi Publik Hasil Pemantauan Isu dan Aduan Masyarakat Kabupaten Karawang</td>
                    </tr>
                </table>
            </td>
            <td class="meta-right">Karawang, {{ $recomendation->created_at->translatedFormat('d F Y') }}</td>
        </tr>
    </table>

    {{-- YTH --}}
    <div class="yth-section">
        <table class="yth-table">
            @foreach($recomendation->dears as $i => $dear)
            <tr>
                @if($i === 0)
                    <td class="yth-label" rowspan="{{ $recomendation->dears->count() + 2 }}">Yth.</td>
                @endif
                <td class="yth-no">{{ $i + 1 }}.</td>
                <td class="yth-name">{{ $dear->name }}</td>
            </tr>
            @endforeach
            <tr><td colspan="2" class="yth-di">di -</td></tr>
            <tr><td colspan="2" class="yth-kota">K A R A W A N G</td></tr>
        </table>
    </div>

    {{-- BODY SURAT --}}
    <div class="surat-body">
        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Dengan hormat, berikut ini kami sampaikan Rekomendasi Komunikasi Atas Hasil Pemantauan Isu Publik dan Aduan Masyarakat, periode {{ $recomendation->created_at->translatedFormat('l, d F Y') }} per pukul 12.00 WIB.</p>

        <div class="section-title"><table class="section-title-table"><tr><td class="st-point">A.</td><td>PENDAHULUAN</td></tr></table></div>
        <div class="section-body">
            <p>Berdasarkan Peraturan Menteri Komunikasi dan Informatika Republik Indonesia Nomor 4 Tahun 2024 tentang Penyelenggaraan Urusan Pemerintahan Konkuren Bidang Komunikasi dan Informatika, Pasal 8 menjelaskan bahwa Sub Kegiatan Monitoring Informasi Kebijakan, Opini, dan Aspirasi Publik, salah satu aktivitasnya adalah melakukan pemantauan isu publik serta pemantauan aduan masyarakat.</p>
            <p>Pemantauan isu publik dilakukan dengan cara:</p>
            <ol class="surat-list">
                <li>Mengumpulkan informasi dari media massa dan media sosial</li>
                <li>Menganalisis informasi kebijakan</li>
                <li>Menyusun rekomendasi komunikasi atas hasil analisis, termasuk isu terindikasi krisis.</li>
            </ol>
            <p>Pemantauan aduan masyarakat dilakukan dengan cara:</p>
            <ol class="surat-list">
                <li>Mengumpulkan data aduan masyarakat</li>
                <li>Mengumpulkan data aduan masyarakat</li>
                <li>Menyusun rekomendasi komunikasi</li>
            </ol>
        </div>

        <div class="section-title"><table class="section-title-table"><tr><td class="st-point">B.</td><td>HASIL PEMANTAUAN ISU PUBLIK DAN ADUAN MASYARAKAT</td></tr></table></div>
        <div class="section-body">
            <p>Isu yang berkembang di Kabupaten Karawang saat ini didominasi oleh {{ $recomendation->domination }} dengan rekapitulasi sebagai berikut:</p>
            <table class="tbl-isu">
                <tbody>
                    <tr>
                        <th style="width:20pt;">No.</th>
                        <th style="width:14%;">Kategori Isu</th>
                        <th>Topik Utama</th>
                        <th style="width:40pt;">Jumlah Aduan</th>
                        <th style="width:50pt;">Sumber</th>
                        <th style="width:22%;">Instansi Terkait</th>
                    </tr>
                    @foreach($recomendation->issues as $i => $issue)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $issue->category }}</td>
                        <td class="col-topik">{{ $issue->main_topic }}</td>
                        <td>{{ number_format($issue->number_of_complaints) }}</td>
                        <td>{{ ucfirst($issue->source) }}</td>
                        <td class="col-instansi">
                            @foreach($issue->r_instations as $instation)
                                <div class="agency-list-item">{{ $loop->iteration }}. {{ $instation->name }}</div>
                            @endforeach
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <p><em>Data terlampir.</em></p>
        </div>

        <div class="section-title"><table class="section-title-table"><tr><td class="st-point">C.</td><td>REKOMENDASI KOMUNIKASI</td></tr></table></div>
        <div class="section-body">
            <ol class="surat-list">
                @foreach($recomendation->comunications as $comm)
                    <li>{{ $comm->content }}</li>
                @endforeach
            </ol>
        </div>

        <div class="section-title"><table class="section-title-table"><tr><td class="st-point">D.</td><td>KESIMPULAN DAN PENUTUP</td></tr></table></div>
        <div class="section-body">
            <p>Kesimpulan atas hasil pemantauan isu yang memerlukan perhatian segera adalah:</p>
            <p style="white-space:pre-line;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; {{ $recomendation->conclusion }}</p>
            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Demikian laporan hasil pemantauan isu publik dan aduan masyarakat di wilayah Kabupaten Karawang ini disampaikan, sebagai bahan pertimbangan dalam penyusunan strategi komunikasi publik bagi SKPD terkait melalui kanal media sosial. Atas perhatiannya, kami ucapkan terima kasih.</p>
        </div>

        {{-- TTD --}}
        <div class="ttd-wrap">
            <table class="ttd-inner">
                <tr><td class="ttd-label-cell">KEPALA DINAS KOMUNIKASI DAN INFORMATIKA<br>KABUPATEN KARAWANG</td></tr>
                <tr>
                    <td>
                        <table class="tte-box-table">
                            <tr>
                                <td class="tte-logo-cell"><img src="{{ public_path('assets/logo-karawangkab.png') }}" alt="Logo" class="tte-logo"></td>
                                <td class="tte-text-cell">
                                    <div>Ditandatangani secara elektronik oleh:</div>
                                    <br><br>
                                    <div style="font-weight:bold;">POLTAK S.M.L TORUAN, S.S.T.P., M.M.</div>
                                    <div>Pembina Utama Muda</div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        {{-- TEMBUSAN --}}
        <div class="tembusan-wrap">
            <div>Tembusan:</div>
            <ol class="surat-list" style="margin-top:2pt;">
                <li>Bupati Karawang;</li>
                <li>Wakil Bupati Karawang;</li>
                <li>Sekretaris Daerah Kabupaten Karawang.</li>
            </ol>
        </div>
    </div>

@endif

{{-- ============================================================
     BAGIAN 2: LAMPIRAN MEDIA SOSIAL
     ============================================================ --}}
@if($bundle->socmed && !empty($medsosRows))
<div class="{{ $bundle->recomendation ? 'page-break' : '' }}">

    <div class="lamp-title">TABEL ASPIRASI MASYARAKAT DAN TRENDING TOPIK PADA MEDIA SOSIAL</div>
    <div class="lamp-subtitle">{{ mb_strtoupper($bundle->socmed->created_at->translatedFormat('l, d F Y')) }}</div>

    <table class="tbl-medsos">
        <tbody>
            <tr>
                <th style="width:20pt;">No.</th>
                <th style="width:15%;">Akun Medsos</th>
                <th style="width:80pt;">Gambar</th>
                <th>Isi Berita</th>
                <th style="width:20%;">Instansi</th>
            </tr>
            @foreach($medsosRows as $i => $row)
            <tr>
                <td class="col-no">{{ $i + 1 }}</td>
                <td class="col-account">{{ $row['socmed_account'] }}</td>
                <td class="col-img">
                    @if(!empty($row['image_paths']))
                        @foreach($row['image_paths'] as $imgPath)
                        <img src="{{ $imgPath }}" alt="Gambar" style="max-width:72pt;width:100%;height:auto;display:block;margin:0 auto 3pt;">
                        @endforeach
                    @else -
                    @endif
                </td>
                <td class="col-news">{{ $row['news'] }}</td>
                <td class="col-inst">
                    @foreach($row['instations'] as $ii => $inst)
                        <div>{{ $ii + 1 }}. {{ $inst }}</div>
                    @endforeach
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endif

{{-- ============================================================
     BAGIAN 3: LAMPIRAN KORAN
     ============================================================ --}}
@if($bundle->newspaper && !empty($koranRows))
<div class="{{ ($bundle->recomendation || $bundle->socmed) ? 'page-break' : '' }}">

    <div class="lamp-title">TABEL PEMBERITAAN REKOMENDASI KOMUNIKASI</div>
    <div class="lamp-title">PADA MEDIA CETAK LOKAL KARAWANG</div>
    <div class="lamp-subtitle">{{ mb_strtoupper($bundle->newspaper->created_at->translatedFormat('l, d F Y')) }}</div>

    <table class="tbl-koran">
        <tbody>
            <tr>
                <th style="width:20pt;">No.</th>
                <th style="width:18%;">Nama Media</th>
                <th style="width:80pt;">Gambar</th>
                <th>Inti Berita</th>
            </tr>
            @foreach($koranRows as $i => $row)
            <tr>
                <td class="col-no">{{ $i + 1 }}</td>
                <td class="col-media">{{ $row['media_name'] }}</td>
                <td class="col-img">
                    @if(!empty($row['image_paths']))
                        @foreach($row['image_paths'] as $imgPath)
                        <img src="{{ $imgPath }}" alt="Gambar" style="max-width:72pt;width:100%;height:auto;display:block;margin:0 auto 3pt;">
                        @endforeach
                    @else -
                    @endif
                </td>
                <td class="col-news">{{ $row['news'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endif

</body>
</html>
