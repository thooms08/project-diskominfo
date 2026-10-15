/**
 * word.js — Halaman Buat Laporan Word (comp-word)
 * Parse Excel di browser via SheetJS, render pratinjau HTML,
 * kirim ke server untuk generate .docx.
 */
(function () {
    if (!document.getElementById("btnPreview")) return;

    /* ─── SheetJS CDN load ─── */
    function loadSheetJS(cb) {
        if (window.XLSX) { cb(); return; }
        var s = document.createElement("script");
        s.src = "https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js";
        s.onload = cb;
        document.head.appendChild(s);
    }

    /* ─── State ─── */
    var state = {
        tangkarData:        null,
        laporData:          null,
        tangkarDetailData:  [],
        laporDetailData:    [],
        // Periode
        jenis:        "",   // "bulanan" | "semester1" | "semester2" | "tahunan"
        periodeLabel: "",   // teks untuk judul laporan, misal "AGUSTUS 2025" / "SEMESTER I (JANUARI - JUNI) 2025"
        periodeMeta:  {},   // { bulan?, tahun, bulanAwal, bulanAkhir, labelBulanAwal, labelBulanAkhir }
        // Info
        namaLaporan: "", namaTtd: "", nipTtd: "", pangkat: "",
    };

    /* ─── Definisi periode ─── */
    var BULAN_LABEL = ["","Januari","Februari","Maret","April","Mei","Juni",
                       "Juli","Agustus","September","Oktober","November","Desember"];

    var PERIODE_DEF = {
        bulanan:   { bulanAwal: null, bulanAkhir: null }, // dinamis dari selectBulan
        semester1: { bulanAwal: 1,    bulanAkhir: 6,
                     labelRange: "Januari \u2013 Juni",
                     label: "SEMESTER I" },
        semester2: { bulanAwal: 7,    bulanAkhir: 12,
                     labelRange: "Juli \u2013 Desember",
                     label: "SEMESTER II" },
        tahunan:   { bulanAwal: 1,    bulanAkhir: 12,
                     label: "TAHUN" },
    };

    /* ─── Multi-file lists ─── */
    var tangkarDetailFiles = [];  // File[]
    var laporDetailFiles   = [];  // File[]

    /* ─── Elements ─── */
    var selJenis     = document.getElementById("selectJenis");
    var selBulan     = document.getElementById("selectBulan");
    var inpTahunBul  = document.getElementById("inputTahunBulanan");
    var inpTahunSem  = document.getElementById("inputTahunSemester");
    var inpTahunTah  = document.getElementById("inputTahunTahunan");
    var lblSemester  = document.getElementById("labelRentangSemester");
    var periodeBulEl = document.getElementById("periodeBulanan");
    var periodeSemEl = document.getElementById("periodeSemester");
    var periodeTahEl = document.getElementById("periodeTahunan");
    var inpNama      = document.getElementById("inputNamaLaporan");
    var inpNamaTtd   = document.getElementById("inputNamaTtd");
    var inpNipTtd    = document.getElementById("inputNipTtd");
    var inpPangkat   = document.getElementById("inputPangkat");
    var fileTangkar  = document.getElementById("fileTangkar");
    var fileLapor    = document.getElementById("fileLapor");
    var btnPreview   = document.getElementById("btnPreview");
    var btnDownload  = document.getElementById("btnDownload");
    var previewContent    = document.getElementById("previewContent");
    var previewPlaceholder= document.getElementById("previewPlaceholder");
    var previewStatus     = document.getElementById("previewStatus");
    var parseError        = document.getElementById("parseError");
    var parseErrorMsg     = document.getElementById("parseErrorMsg");
    var loadingOverlay    = document.getElementById("loadingOverlay");
    var loadingMsg        = document.getElementById("loadingMsg");

    /* ─── Show/hide periode fields ─── */
    function onJenisChange() {
        var jenis = selJenis.value;
        // Sembunyikan semua
        [periodeBulEl, periodeSemEl, periodeTahEl].forEach(function (el) {
            el.classList.add("d-none");
        });
        if (jenis === "bulanan") {
            periodeBulEl.classList.remove("d-none");
        } else if (jenis === "semester1") {
            if (lblSemester) lblSemester.textContent = "Januari \u2013 Juni";
            periodeSemEl.classList.remove("d-none");
        } else if (jenis === "semester2") {
            if (lblSemester) lblSemester.textContent = "Juli \u2013 Desember";
            periodeSemEl.classList.remove("d-none");
        } else if (jenis === "tahunan") {
            periodeTahEl.classList.remove("d-none");
        }
        checkReadyState();
    }

    selJenis.addEventListener("change", onJenisChange);

    /**
     * Buat periodeLabel dan periodeMeta dari pilihan user.
     * Return false jika belum lengkap.
     */
    function buildPeriode() {
        var jenis = selJenis.value;
        if (!jenis) return false;

        if (jenis === "bulanan") {
            var bulanVal = selBulan ? selBulan.value : "";
            var tahun    = inpTahunBul ? inpTahunBul.value.trim() : "";
            if (!bulanVal || !tahun || tahun.length !== 4) return false;
            var labelBulan = BULAN_LABEL[parseInt(bulanVal, 10)];
            return {
                jenis:        "bulanan",
                periodeLabel: labelBulan.toUpperCase() + " " + tahun,
                // teks narasi: "Bulan Agustus 2025"
                narasi:       "Bulan " + labelBulan + " " + tahun,
                tahun:        tahun,
                bulanAwal:    parseInt(bulanVal, 10),
                bulanAkhir:   parseInt(bulanVal, 10),
                labelBulanAwal:  labelBulan,
                labelBulanAkhir: labelBulan,
            };
        }

        if (jenis === "semester1" || jenis === "semester2") {
            var tahun = inpTahunSem ? inpTahunSem.value.trim() : "";
            if (!tahun || tahun.length !== 4) return false;
            var def = PERIODE_DEF[jenis];
            var range = def.labelRange;
            return {
                jenis:        jenis,
                periodeLabel: def.label + " (" + range + ") " + tahun,
                narasi:       def.label + " Tahun " + tahun
                              + " (" + range + ")",
                tahun:        tahun,
                bulanAwal:    def.bulanAwal,
                bulanAkhir:   def.bulanAkhir,
                labelBulanAwal:  BULAN_LABEL[def.bulanAwal],
                labelBulanAkhir: BULAN_LABEL[def.bulanAkhir],
            };
        }

        if (jenis === "tahunan") {
            var tahun = inpTahunTah ? inpTahunTah.value.trim() : "";
            if (!tahun || tahun.length !== 4) return false;
            return {
                jenis:        "tahunan",
                periodeLabel: "TAHUN " + tahun,
                narasi:       "Tahun " + tahun,
                tahun:        tahun,
                bulanAwal:    1,
                bulanAkhir:   12,
                labelBulanAwal:  "Januari",
                labelBulanAkhir: "Desember",
            };
        }

        return false;
    }

    /* ─── Single upload zone bindings ─── */
    function bindUploadZone(zoneId, inputId, nameId) {
        var zone   = document.getElementById(zoneId);
        var input  = document.getElementById(inputId);
        var nameEl = document.getElementById(nameId);
        if (!zone || !input) return;
        zone.addEventListener("click", function (e) { if (e.target.tagName !== "INPUT") input.click(); });
        zone.addEventListener("dragover",  function (e) { e.preventDefault(); zone.classList.add("dragover"); });
        zone.addEventListener("dragleave", function ()  { zone.classList.remove("dragover"); });
        zone.addEventListener("drop", function (e) {
            e.preventDefault(); zone.classList.remove("dragover");
            var f = e.dataTransfer.files[0];
            if (f) setSingleFile(input, zone, nameEl, f);
        });
        input.addEventListener("change", function () {
            if (this.files[0]) setSingleFile(input, zone, nameEl, this.files[0]);
        });
    }

    function setSingleFile(input, zone, nameEl, file) {
        if (!file.name.match(/\.(xlsx|xls)$/i)) { showError("File harus .xlsx atau .xls"); return; }
        if (file.size > 5 * 1024 * 1024)        { showError("Ukuran file maks. 5 MB"); return; }
        hideError();
        var dt = new DataTransfer(); dt.items.add(file); input.files = dt.files;
        zone.classList.add("has-file");
        zone.querySelector(".upload-zone-icon i").className = "fa-solid fa-file-check";
        zone.querySelector(".upload-zone-text").textContent = "File dipilih";
        nameEl.innerHTML = '<i class="fa-solid fa-check-circle"></i> ' + file.name;
        nameEl.classList.remove("d-none");
        checkReadyState();
    }

    bindUploadZone("dropZoneTangkar", "fileTangkar", "nameTangkar");
    bindUploadZone("dropZoneLapor",   "fileLapor",   "nameLapor");

    /* ─── Multi-file binding ─── */
    function bindMultiFile(btnId, inputId, listArray, containerId) {
        var btn   = document.getElementById(btnId);
        var input = document.getElementById(inputId);
        var container = document.getElementById(containerId);
        if (!btn || !input || !container) return;

        // Klik pada area selain input memicu input
        btn.addEventListener("click", function (e) {
            if (e.target !== input) input.click();
        });

        input.addEventListener("change", function () {
            Array.from(this.files).forEach(function (file) {
                if (!file.name.match(/\.(xlsx|xls)$/i)) { showError("File harus .xlsx atau .xls"); return; }
                if (file.size > 5 * 1024 * 1024)        { showError("Maks. 5 MB per file"); return; }
                // Hindari duplikat nama
                if (listArray.find(function (f) { return f.name === file.name; })) return;
                listArray.push(file);
                addChip(container, file.name, listArray, container);
            });
            // Reset input biar bisa pilih file sama lagi
            input.value = "";
            checkReadyState();
        });
    }

    function addChip(container, name, listArray) {
        var chip = document.createElement("div");
        chip.className = "file-chip";
        chip.innerHTML = '<i class="fa-solid fa-file-excel" style="flex-shrink:0;font-size:.8rem;"></i>'
            + '<span title="' + name + '">' + name + '</span>'
            + '<button type="button" class="file-chip-remove" title="Hapus"><i class="fa-solid fa-xmark"></i></button>';
        chip.querySelector(".file-chip-remove").addEventListener("click", function () {
            var idx = listArray.findIndex(function (f) { return f.name === name; });
            if (idx > -1) listArray.splice(idx, 1);
            chip.remove();
            checkReadyState();
        });
        container.appendChild(chip);
    }

    bindMultiFile("btnAddTangkarDetail", "fileTangkarDetail", tangkarDetailFiles, "multiDropTangkar");
    bindMultiFile("btnAddLaporDetail",   "fileLaporDetail",   laporDetailFiles,   "multiDropLapor");

    /* ─── Ready check ─── */
    function checkReadyState() {
        var periode = buildPeriode();
        var ok = !!periode
            && inpNama.value.trim().length > 0
            && fileTangkar.files && fileTangkar.files.length > 0
            && fileLapor.files   && fileLapor.files.length   > 0;
        btnPreview.disabled = !ok;
    }

    // Semua input yang mempengaruhi ready state
    [inpNama, inpTahunBul, inpTahunSem, inpTahunTah].forEach(function (el) {
        if (el) { el.addEventListener("input", checkReadyState); }
    });
    if (selBulan) selBulan.addEventListener("change", checkReadyState);

    /* ─── Error helpers ─── */
    function showError(msg) { parseErrorMsg.textContent = msg; parseError.classList.remove("d-none"); }
    function hideError()    { parseError.classList.add("d-none"); }

    /* ─── Read file → ArrayBuffer ─── */
    function readFile(file) {
        return new Promise(function (resolve, reject) {
            var r = new FileReader();
            r.onload  = function (e) { resolve(e.target.result); };
            r.onerror = reject;
            r.readAsArrayBuffer(file);
        });
    }

    /* ─── Parse helpers ─── */
    function parseWorkbook(ab) {
        return XLSX.read(new Uint8Array(ab), { type: "array" });
    }

    /** Tangkar rekapitulasi: header baris ke-3 atau deteksi otomatis */
    function parseTangkar(wb) {
        var sheet = wb.Sheets[wb.SheetNames[0]];
        var rows  = XLSX.utils.sheet_to_json(sheet, { header: 1, defval: "" });
        var headerIdx = -1;
        for (var i = 0; i < Math.min(rows.length, 10); i++) {
            var a = String(rows[i][0] || "").toLowerCase().trim();
            var b = String(rows[i][1] || "").toLowerCase().trim();
            if ((a === "no" || a === "#") && (b.includes("opd") || b.includes("unit") || b.includes("instansi"))) {
                headerIdx = i; break;
            }
        }
        if (headerIdx === -1) {
            for (var i = 0; i < Math.min(rows.length, 10); i++) {
                var a = String(rows[i][0] || "").trim();
                if (a === "1" && !isNaN(parseFloat(rows[i][2]))) { headerIdx = i - 1; break; }
            }
        }
        var dataStart = Math.max(headerIdx + 1, 1);
        var result = []; var no = 1;
        for (var i = dataStart; i < rows.length; i++) {
            var r = rows[i];
            var b = String(r[1] || "").trim();
            if (!b || b.toLowerCase().includes("total")) continue;
            var total    = parseFloat(r[2]) || 0;
            var menunggu = parseFloat(r[3]) || 0;
            var proses   = parseFloat(r[4]) || 0;
            var selesai  = parseFloat(r[5]) || 0;
            if (total === 0) continue;
            result.push({ no: no++, opd: b, total: total, menunggu: menunggu,
                          proses: proses, selesai: selesai,
                          persen: Math.round((selesai / total) * 100) });
        }
        return result;
    }

    /** LAPOR rekapitulasi */
    function parseLapor(wb) {
        var sheet = wb.Sheets[wb.SheetNames[0]];
        var rows  = XLSX.utils.sheet_to_json(sheet, { header: 1, defval: "" });
        var headerIdx = -1;
        for (var i = 0; i < Math.min(rows.length, 5); i++) {
            var b = String(rows[i][1] || "").toLowerCase().trim();
            if (b.includes("unit") || b.includes("opd") || b.includes("instansi")) { headerIdx = i; break; }
        }
        if (headerIdx === -1) headerIdx = 0;
        var result = []; var no = 1;
        for (var i = headerIdx + 1; i < rows.length; i++) {
            var r = rows[i];
            var b = String(r[1] || "").trim();
            if (!b || b.toLowerCase().includes("total")) continue;
            var total  = parseFloat(r[2]) || 0;
            var belum  = parseFloat(r[3]) || 0;
            var proses = parseFloat(r[4]) || 0;
            var selesai= parseFloat(r[5]) || 0;
            if (total === 0) continue;
            result.push({ no: no++, unit: b, total: total, belum: belum,
                          proses: proses, selesai: selesai,
                          persen: Math.round((selesai / total) * 100) });
        }
        return result;
    }

    /**
     * Parse file detail pengaduan per instansi.
     * Format yang didukung:
     *  - Kolom A = kategori, Kolom B = jumlah (header baris pertama atau tanpa header)
     *  - Bisa ada baris judul di atas, deteksi otomatis
     * Return: { instansi: string, rows: [{kategori, jumlah}], total: number }
     */
    function parseDetail(wb, fileName) {
        var sheet    = wb.Sheets[wb.SheetNames[0]];
        var allRows  = XLSX.utils.sheet_to_json(sheet, { header: 1, defval: "" });

        // Deteksi nama instansi — cari baris sebelum data yang berisi teks panjang (judul instansi)
        var instansi = fileName.replace(/\.(xlsx|xls)$/i, "").replace(/_/g, " ");
        var dataStart = 0;

        for (var i = 0; i < Math.min(allRows.length, 8); i++) {
            var a = String(allRows[i][0] || "").trim();
            var b = String(allRows[i][1] || "").trim();
            // Baris header kolom: "kategori/jenis" + "jumlah/count"
            var aLow = a.toLowerCase(), bLow = b.toLowerCase();
            if ((aLow.includes("kategori") || aLow.includes("jenis") || aLow === "row labels") &&
                (bLow.includes("jumlah") || bLow.includes("count") || bLow.includes("total"))) {
                dataStart = i + 1;
                break;
            }
            // Baris judul instansi (teks panjang di kolom A, kolom B kosong)
            if (a.length > 8 && b === "" && isNaN(parseFloat(b)) && i < 4) {
                instansi = a;
                dataStart = i + 1;
            }
        }

        var rows = []; var totalVal = 0;
        for (var i = dataStart; i < allRows.length; i++) {
            var kat = String(allRows[i][0] || "").trim();
            var jml = parseFloat(allRows[i][1]) || 0;
            if (!kat || kat.toLowerCase().includes("total") ||
                kat.toLowerCase().includes("grand total")) {
                if (jml > 0) totalVal = jml; // tangkap baris total
                continue;
            }
            if (jml <= 0) continue;
            rows.push({ kategori: kat, jumlah: jml });
        }
        if (totalVal === 0) totalVal = rows.reduce(function (s, r) { return s + r.jumlah; }, 0);
        return { instansi: instansi, rows: rows, total: totalVal };
    }

    /* ─── Terbilang ─── */
    function terbilang(n) {
        n = Math.round(n);
        if (n === 0) return "Nol";
        var s = ["","Satu","Dua","Tiga","Empat","Lima","Enam","Tujuh","Delapan","Sembilan","Sepuluh",
                 "Sebelas","Dua Belas","Tiga Belas","Empat Belas","Lima Belas","Enam Belas",
                 "Tujuh Belas","Delapan Belas","Sembilan Belas"];
        function b(x) {
            if (x < 20) return s[x];
            if (x < 100) { var t=Math.floor(x/10), u=x%10; return ["","","Dua Puluh","Tiga Puluh","Empat Puluh","Lima Puluh","Enam Puluh","Tujuh Puluh","Delapan Puluh","Sembilan Puluh"][t]+(u?" "+s[u]:""); }
            if (x < 1000) { var h=Math.floor(x/100); return (h===1?"Seratus":s[h]+" Ratus")+(x%100?" "+b(x%100):""); }
            if (x < 1e6)  { var r=Math.floor(x/1000); return (r===1?"Seribu":b(r)+" Ribu")+(x%1000?" "+b(x%1000):""); }
            if (x < 1e9)  { var j=Math.floor(x/1e6);  return b(j)+" Juta"+(x%1e6?" "+b(x%1e6):""); }
            return x.toString();
        }
        return b(n);
    }

    /* ─── Render pratinjau HTML ─── */
    function renderPreview(tangkar, lapor, tangkarDetails, laporDetails, cfg) {
        var periodeLabel = cfg.periodeLabel;   // "AGUSTUS 2025" / "SEMESTER I (JANUARI - JUNI) 2025" / "TAHUN 2025"
        var narasi       = cfg.narasi;         // "Bulan Agustus 2025" / "Semester I Tahun 2025 (...)" / "Tahun 2025"
        var tahun        = cfg.tahun;
        var namaTtd      = cfg.namaTtd || "\u2014";
        var nipTtd       = cfg.nipTtd  || "\u2014";
        var pangkat      = cfg.pangkat || "\u2014";

        var totalT    = tangkar.reduce(function(s,r){ return s+r.total;    }, 0);
        var menungguT = tangkar.reduce(function(s,r){ return s+r.menunggu; }, 0);
        var prosesT   = tangkar.reduce(function(s,r){ return s+r.proses;   }, 0);
        var totalL    = lapor.reduce(function(s,r){ return s+r.total;   }, 0);
        var prosesL   = lapor.reduce(function(s,r){ return s+r.proses;  }, 0);
        var waitT  = tangkar.filter(function(r){ return r.menunggu > 0; });
        var prosL  = lapor.filter(function(r){ return r.proses > 0; });

        var h = "";

        // ── Cover ──
        h += '<div class="wd-cover-title">LAPORAN PENGADUAN PELAYANAN PUBLIK</div>';
        h += '<div class="wd-cover-title">DI LINGKUNGAN PEMERINTAH KABUPATEN KARAWANG</div>';
        h += '<div class="wd-cover-title">' + periodeLabel.toUpperCase() + '</div>';
        h += '<hr class="wd-divider"><hr class="wd-divider-thin">';

        // ── BAB I ──
        h += '<div class="wd-bab-title">BAB I</div><div class="wd-bab-sub">PENDAHULUAN</div>';
        h += '<p class="wd-para">Setiap warga negara berhak untuk mendapatkan pelayanan publik yang berkualitas, '
           + 'hal ini sesuai dengan amanat Undang - Undang Nomor 25 Tahun 2009 tentang Pelayanan Publik. '
           + 'Sebagai bentuk keseriusan Pemerintah Kabupaten Karawang dalam mengelola pengaduan pelayanan publik, '
           + 'yaitu dengan menyediakan Layanan Pengaduan Tanggap Karawang (Tangkar) dan SP4N Lapor.</p>';
        h += '<p class="wd-para">Laporan rekapitulasi pengaduan Tangkar dan SP4N Lapor '
           + narasi + ' sebagai berikut:</p>';

        h += '<p class="wd-para-notindent">Total pengaduan sejumlah <strong>'
           + totalT.toLocaleString("id-ID") + ' (' + terbilang(totalT)
           + ')</strong> pengaduan di Aplikasi Tangkar;</p>';
        h += '<p class="wd-para-notindent">Total pengaduan sejumlah <strong>'
           + totalL.toLocaleString("id-ID") + ' (' + terbilang(totalL)
           + ')</strong> pengaduan melalui SP4N Lapor!</p>';

        // Tabel menunggu Tangkar
        if (waitT.length > 0) {
            h += '<p class="wd-para-notindent">Total pengaduan yang menunggu tindak lanjut sejumlah <strong>'
               + menungguT + ' (' + terbilang(menungguT)
               + ')</strong> pengaduan di Aplikasi Tangkar, di mana terdapat pada:</p>';
            h += '<p class="wd-para-notindent"><em>Tabel 1. Tabel Pengaduan Yang Menunggu Tindak Lanjut '
               + narasi + '</em></p>';
            h += '<table class="wd-table"><thead><tr><th>No</th><th>OPD</th><th>Menunggu</th></tr></thead><tbody>';
            waitT.forEach(function(r,i){
                h += "<tr><td class='center'>"+(i+1)+"</td><td>"+r.opd+"</td><td class='center'>"+r.menunggu+"</td></tr>";
            });
            h += "<tr><td colspan='2'><strong>TOTAL</strong></td><td class='center'><strong>"+menungguT+"</strong></td></tr></tbody></table>";
        } else {
            h += '<p class="wd-para-notindent">Tidak ada pengaduan yang menunggu tindak lanjut di Aplikasi Tangkar;</p>';
        }

        // Tabel proses LAPOR
        if (prosL.length > 0) {
            h += '<p class="wd-para-notindent">Total pengaduan masih dalam proses sejumlah <strong>'
               + prosesL + ' (' + terbilang(prosesL)
               + ')</strong> pengaduan di SP4N Lapor!</p>';
            h += '<p class="wd-para-notindent"><em>Tabel 2. Tabel Pengaduan Dalam Proses Tindak Lanjut '
               + narasi + '</em></p>';
            h += '<table class="wd-table"><thead><tr><th>No</th><th>OPD</th><th>Proses</th></tr></thead><tbody>';
            prosL.forEach(function(r,i){
                h += "<tr><td class='center'>"+(i+1)+"</td><td>"+r.unit+"</td><td class='center'>"+r.proses+"</td></tr>";
            });
            h += "<tr><td colspan='2'><strong>TOTAL</strong></td><td class='center'><strong>"+prosesL+"</strong></td></tr></tbody></table>";
        } else {
            h += '<p class="wd-para-notindent">Tidak ada pengaduan yang masih dalam proses di SP4N Lapor!</p>';
        }

        // ── BAB II — Rekapitulasi Tangkar ──
        h += '<div class="wd-bab-title">BAB II</div>';
        h += '<div class="wd-bab-sub">REKAPITULASI PENGADUAN PELAYANAN PUBLIK<br>'
           + 'MELALUI APLIKASI TANGKAR<br>' + periodeLabel.toUpperCase() + '</div>';

        h += '<p class="wd-para">Berikut rekapitulasi 10 besar pengaduan terbanyak melalui Tangkar '
           + narasi + ':</p>';
        h += '<ol style="padding-left:1.5em;margin-bottom:10px;">';
        tangkar.slice(0,10).forEach(function(r){
            h += "<li><strong>"+r.opd+"</strong> sebanyak "+r.total.toLocaleString("id-ID")
               + " pengaduan, penyelesaian "+r.selesai.toLocaleString("id-ID")
               + " pengaduan atau "+r.persen+"%;</li>";
        });
        h += '</ol>';

        h += '<p class="wd-para-notindent"><em>Tabel Rekapitulasi Tangkar ' + narasi + '</em></p>';
        h += '<table class="wd-table"><thead><tr><th>No</th><th>OPD/Instansi</th>'
           + '<th>Total</th><th>Menunggu</th><th>Proses</th><th>Selesai</th><th>%</th>'
           + '</tr></thead><tbody>';
        var ttT=0, tmT=0, tpT=0, tsT=0;
        tangkar.forEach(function(r){
            ttT+=r.total; tmT+=r.menunggu; tpT+=r.proses; tsT+=r.selesai;
            h += "<tr><td class='center'>"+r.no+"</td><td>"+r.opd+"</td>"
               + "<td class='center'>"+r.total+"</td><td class='center'>"+r.menunggu+"</td>"
               + "<td class='center'>"+r.proses+"</td><td class='center'>"+r.selesai+"</td>"
               + "<td class='center'>"+r.persen+"%</td></tr>";
        });
        h += "<tr><td colspan='2'><strong>TOTAL</strong></td>"
           + "<td class='center'><strong>"+ttT+"</strong></td>"
           + "<td class='center'><strong>"+tmT+"</strong></td>"
           + "<td class='center'><strong>"+tpT+"</strong></td>"
           + "<td class='center'><strong>"+tsT+"</strong></td>"
           + "<td class='center'><strong>"+(ttT>0?Math.round(tsT/ttT*100):100)+"%</strong></td>"
           + "</tr></tbody></table>";

        // ── BAB II — Rekapitulasi LAPOR ──
        h += '<div class="wd-bab-sub" style="margin-top:24px;">REKAPITULASI PENGADUAN PELAYANAN PUBLIK<br>'
           + 'MELALUI SP4N LAPOR!<br>' + periodeLabel.toUpperCase() + '</div>';
        h += '<p class="wd-para">Berikut rekapitulasi 10 besar pengaduan terbanyak melalui SP4N Lapor! '
           + narasi + ':</p>';
        h += '<ol style="padding-left:1.5em;margin-bottom:10px;">';
        lapor.slice(0,10).forEach(function(r){
            h += "<li><strong>"+r.unit+"</strong> sebanyak "+r.total.toLocaleString("id-ID")
               + " pengaduan, penyelesaian "+r.selesai.toLocaleString("id-ID")
               + " pengaduan atau "+r.persen+"%;</li>";
        });
        h += '</ol>';

        h += '<p class="wd-para-notindent"><em>Tabel Rekapitulasi SP4N LAPOR! ' + narasi + '</em></p>';
        h += '<table class="wd-table"><thead><tr><th>No</th><th>Unit Kerja</th>'
           + '<th>Total</th><th>Belum</th><th>Proses</th><th>Selesai</th><th>%</th>'
           + '</tr></thead><tbody>';
        var ttL=0, tbL=0, tpL=0, tsL=0;
        lapor.forEach(function(r){
            ttL+=r.total; tbL+=r.belum; tpL+=r.proses; tsL+=r.selesai;
            h += "<tr><td class='center'>"+r.no+"</td><td>"+r.unit+"</td>"
               + "<td class='center'>"+r.total+"</td><td class='center'>"+r.belum+"</td>"
               + "<td class='center'>"+r.proses+"</td><td class='center'>"+r.selesai+"</td>"
               + "<td class='center'>"+r.persen+"%</td></tr>";
        });
        h += "<tr><td colspan='2'><strong>TOTAL</strong></td>"
           + "<td class='center'><strong>"+ttL+"</strong></td>"
           + "<td class='center'><strong>"+tbL+"</strong></td>"
           + "<td class='center'><strong>"+tpL+"</strong></td>"
           + "<td class='center'><strong>"+tsL+"</strong></td>"
           + "<td class='center'><strong>"+(ttL>0?Math.round(tsL/ttL*100):100)+"%</strong></td>"
           + "</tr></tbody></table>";

        // ── BAB III — Detail per instansi ──
        if (tangkarDetails.length > 0 || laporDetails.length > 0) {
            h += '<div class="wd-bab-title">BAB III</div>';
            h += '<div class="wd-bab-sub">RINCIAN PENGADUAN PELAYANAN PUBLIK PER INSTANSI<br>'
               + 'MELALUI APLIKASI TANGKAR DAN SP4N LAPOR!<br>'
               + periodeLabel.toUpperCase() + '</div>';

            tangkarDetails.forEach(function(d, idx) {
                h += '<div class="wd-inst-title">'+(idx+1)+'. '+d.instansi.toUpperCase()+'</div>';
                h += '<div class="wd-inst-sub">Pengaduan melalui Aplikasi Tangkar</div>';
                h += '<p class="wd-para-notindent">Dari total <strong>'+d.total.toLocaleString("id-ID")
                   + '</strong> pengaduan yang masuk ke '+d.instansi+' '+narasi
                   + ', jenis/kategori pengaduan sebagai berikut:</p>';
                if (d.rows.length > 0) {
                    h += '<table class="wd-table"><thead><tr><th>Kategori</th><th>Jumlah</th></tr></thead><tbody>';
                    d.rows.forEach(function(r){ h += "<tr><td>"+r.kategori+"</td><td class='center'>"+r.jumlah+"</td></tr>"; });
                    h += "<tr><td><strong>TOTAL PENGADUAN</strong></td><td class='center'><strong>"+d.total+"</strong></td></tr></tbody></table>";
                }
            });

            laporDetails.forEach(function(d, idx) {
                var num = tangkarDetails.length + idx + 1;
                h += '<div class="wd-inst-title">'+num+'. '+d.instansi.toUpperCase()+'</div>';
                h += '<div class="wd-inst-sub">Pengaduan melalui SP4N LAPOR!</div>';
                h += '<p class="wd-para-notindent">Dari total <strong>'+d.total.toLocaleString("id-ID")
                   + '</strong> pengaduan yang masuk ke '+d.instansi+' '+narasi
                   + ', jenis/kategori pengaduan sebagai berikut:</p>';
                if (d.rows.length > 0) {
                    h += '<table class="wd-table"><thead><tr><th>Kategori</th><th>Jumlah</th></tr></thead><tbody>';
                    d.rows.forEach(function(r){ h += "<tr><td>"+r.kategori+"</td><td class='center'>"+r.jumlah+"</td></tr>"; });
                    h += "<tr><td><strong>TOTAL PENGADUAN</strong></td><td class='center'><strong>"+d.total+"</strong></td></tr></tbody></table>";
                }
            });
        }

        // ── TTD ──
        h += '<div style="margin-top:40px;text-align:right;padding-right:40px;">';
        h += '<p class="wd-para-notindent" style="margin-bottom:4px;">Karawang, ' + tahun + '</p>';
        h += '<p class="wd-para-notindent" style="margin-bottom:60px;">KEPALA DINAS KOMUNIKASI DAN INFORMATIKA<br>KABUPATEN KARAWANG</p>';
        h += '<p class="wd-para-notindent" style="margin-bottom:2px;"><strong>'+namaTtd+'</strong></p>';
        h += '<p class="wd-para-notindent" style="margin-bottom:2px;">'+pangkat+'</p>';
        h += '<p class="wd-para-notindent">NIP. '+nipTtd+'</p>';
        h += '</div>';

        return h;
    }

    /* ─── Tombol Pratinjau ─── */
    btnPreview.addEventListener("click", function () {
        var periode  = buildPeriode();
        var namaVal  = inpNama.value.trim();

        if (!periode)  { showError("Pilih jenis laporan dan lengkapi periode."); return; }
        if (!namaVal)  { showError("Isi nama laporan."); return; }
        if (!fileTangkar.files[0]) { showError("Upload file Rekapitulasi Tangkar."); return; }
        if (!fileLapor.files[0])   { showError("Upload file Rekapitulasi LAPOR!."); return; }

        hideError();
        loadingMsg.textContent = "Memproses file Excel\u2026";
        loadingOverlay.classList.remove("d-none");

        loadSheetJS(function () {
            var mainFiles    = [fileTangkar.files[0], fileLapor.files[0]];
            var detailTFiles = tangkarDetailFiles.slice();
            var detailLFiles = laporDetailFiles.slice();

            Promise.all(mainFiles.map(readFile))
                .then(function (mainABs) {
                    var tangkar, lapor;
                    try {
                        tangkar = parseTangkar(parseWorkbook(mainABs[0]));
                        lapor   = parseLapor(parseWorkbook(mainABs[1]));
                    } catch (err) {
                        loadingOverlay.classList.add("d-none");
                        showError("Gagal membaca file utama: " + err.message);
                        return;
                    }
                    if (!tangkar.length) { loadingOverlay.classList.add("d-none"); showError("Data Tangkar kosong."); return; }
                    if (!lapor.length)   { loadingOverlay.classList.add("d-none"); showError("Data LAPOR kosong."); return; }

                    return Promise.all(detailTFiles.concat(detailLFiles).map(readFile))
                        .then(function (detailABs) {
                            var tangkarDetails = detailABs.slice(0, detailTFiles.length).map(function(ab, i){
                                return parseDetail(parseWorkbook(ab), detailTFiles[i].name);
                            });
                            var laporDetails = detailABs.slice(detailTFiles.length).map(function(ab, i){
                                return parseDetail(parseWorkbook(ab), detailLFiles[i].name);
                            });

                            // Simpan state
                            state.tangkarData       = tangkar;
                            state.laporData         = lapor;
                            state.tangkarDetailData = tangkarDetails;
                            state.laporDetailData   = laporDetails;
                            state.jenis             = periode.jenis;
                            state.periodeLabel      = periode.periodeLabel;
                            state.periodeMeta       = periode;
                            state.namaLaporan       = namaVal;
                            state.namaTtd           = inpNamaTtd.value.trim();
                            state.nipTtd            = inpNipTtd.value.trim();
                            state.pangkat           = inpPangkat.value.trim();

                            var cfg = {
                                periodeLabel: periode.periodeLabel,
                                narasi:       periode.narasi,
                                tahun:        periode.tahun,
                                namaTtd:      state.namaTtd,
                                nipTtd:       state.nipTtd,
                                pangkat:      state.pangkat,
                            };
                            var html = renderPreview(tangkar, lapor, tangkarDetails, laporDetails, cfg);

                            previewContent.innerHTML = html;
                            previewContent.classList.remove("d-none");
                            previewPlaceholder.classList.add("d-none");
                            previewStatus.textContent = periode.periodeLabel
                                + " \u2014 " + tangkar.length + " instansi Tangkar"
                                + (tangkarDetails.length ? " (" + tangkarDetails.length + " detail)" : "")
                                + ", " + lapor.length + " instansi LAPOR"
                                + (laporDetails.length ? " (" + laporDetails.length + " detail)" : "");

                            btnDownload.classList.remove("d-none");
                            loadingOverlay.classList.add("d-none");
                        });
                })
                .catch(function (err) {
                    loadingOverlay.classList.add("d-none");
                    showError("Error: " + err.message);
                });
        });
    });

    /* ─── Tombol Download ─── */
    btnDownload.addEventListener("click", function () {
        if (!state.tangkarData) { showError("Lakukan pratinjau terlebih dahulu."); return; }

        loadingMsg.textContent = "Membuat dokumen Word\u2026";
        loadingOverlay.classList.remove("d-none");

        fetch(window.__COMP_DOWNLOAD_URL__, {
            method: "POST",
            headers: {
                "Content-Type":      "application/json",
                "X-CSRF-TOKEN":      window.__COMP_CSRF__,
                "X-Requested-With":  "XMLHttpRequest",
            },
            body: JSON.stringify({
                jenis:          state.jenis,
                periodeLabel:   state.periodeLabel,
                narasi:         state.periodeMeta.narasi,
                tahun:          state.periodeMeta.tahun,
                namaLaporan:    state.namaLaporan,
                namaTtd:        state.namaTtd,
                nipTtd:         state.nipTtd,
                pangkat:        state.pangkat,
                tangkar:        state.tangkarData,
                lapor:          state.laporData,
                tangkarDetails: state.tangkarDetailData,
                laporDetails:   state.laporDetailData,
            }),
        })
        .then(function (res) {
            if (!res.ok) throw new Error("Server error " + res.status);
            return res.blob();
        })
        .then(function (blob) {
            loadingOverlay.classList.add("d-none");
            var url  = URL.createObjectURL(blob);
            var link = document.createElement("a");
            link.href     = url;
            link.download = "Laporan-Pengaduan-" + state.periodeLabel.replace(/[^a-zA-Z0-9\-]/g, "-") + ".docx";
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
        })
        .catch(function (err) {
            loadingOverlay.classList.add("d-none");
            Swal.fire({ icon: "error", title: "Gagal Mengunduh",
                        text: "Terjadi kesalahan: " + err.message,
                        confirmButtonColor: "#dc2626" });
        });
    });

})();
