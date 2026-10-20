/**
 * word.js — Halaman Buat Laporan Word (word.blade.php)
 * Parse Excel di browser via SheetJS, render pratinjau HTML,
 * kirim ke server untuk generate .docx via PhpWord.
 */
(function () {
    if (!document.getElementById("btnPreview")) return;

    /* ─── SheetJS CDN ─── */
    function loadSheetJS(cb) {
        if (window.XLSX) { cb(); return; }
        var s = document.createElement("script");
        s.src = "https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js";
        s.onload = cb;
        document.head.appendChild(s);
    }

    /* ─── State ─── */
    var state = {
        tangkarData:       null,
        laporData:         null,
        tangkarDetailData: [],
        laporDetailData:   [],
        jenis:        "",
        periodeLabel: "",
        narasi:       "",
        tahun:        "",
        bulanLabel:   "",
        namaLaporan:  "",
        namaTtd:      "",
        nipTtd:       "",
        pangkat:      "",
    };

    var tangkarDetailFiles = [];
    var laporDetailFiles   = [];

    /* ─── Definisi periode ─── */
    var BULAN_LABEL = ["","Januari","Februari","Maret","April","Mei","Juni",
                       "Juli","Agustus","September","Oktober","November","Desember"];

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
    var btnPreview      = document.getElementById("btnPreview");
    var btnDownloadWord = document.getElementById("btnDownloadWord");
    var previewContent     = document.getElementById("previewContent");
    var previewPlaceholder = document.getElementById("previewPlaceholder");
    var previewStatus      = document.getElementById("previewStatus");
    var parseError         = document.getElementById("parseError");
    var parseErrorMsg      = document.getElementById("parseErrorMsg");
    var loadingOverlay     = document.getElementById("loadingOverlay");
    var loadingMsg         = document.getElementById("loadingMsg");

    /* ─── Show/hide periode ─── */
    function onJenisChange() {
        [periodeBulEl, periodeSemEl, periodeTahEl].forEach(function(el){ el.classList.add("d-none"); });
        var j = selJenis.value;
        if      (j === "bulanan")  { periodeBulEl.classList.remove("d-none"); }
        else if (j === "semester1"){ if(lblSemester) lblSemester.textContent="Januari \u2013 Juni";  periodeSemEl.classList.remove("d-none"); }
        else if (j === "semester2"){ if(lblSemester) lblSemester.textContent="Juli \u2013 Desember"; periodeSemEl.classList.remove("d-none"); }
        else if (j === "tahunan")  { periodeTahEl.classList.remove("d-none"); }
        checkReady();
    }
    selJenis.addEventListener("change", onJenisChange);

    function buildPeriode() {
        var j = selJenis.value;
        if (!j) return null;
        if (j === "bulanan") {
            var bv = selBulan ? selBulan.value : "";
            var th = inpTahunBul ? inpTahunBul.value.trim() : "";
            if (!bv || th.length !== 4) return null;
            var bl = BULAN_LABEL[parseInt(bv, 10)];
            return { jenis:"bulanan", periodeLabel:"BULAN "+bl.toUpperCase()+" "+th,
                     narasi:"Bulan "+bl+" "+th, tahun:th, bulanLabel:bl };
        }
        if (j === "semester1" || j === "semester2") {
            var th = inpTahunSem ? inpTahunSem.value.trim() : "";
            if (th.length !== 4) return null;
            var s1 = (j === "semester1");
            return { jenis:j,
                     periodeLabel:(s1?"SEMESTER I (JANUARI - JUNI)":"SEMESTER II (JULI - DESEMBER)")+" "+th,
                     narasi:(s1?"Semester I":"Semester II")+" Tahun "+th+" ("+(s1?"Januari - Juni":"Juli - Desember")+")",
                     tahun:th, bulanLabel:(s1?"Semester I":"Semester II") };
        }
        if (j === "tahunan") {
            var th = inpTahunTah ? inpTahunTah.value.trim() : "";
            if (th.length !== 4) return null;
            return { jenis:"tahunan", periodeLabel:"TAHUN "+th, narasi:"Tahun "+th, tahun:th, bulanLabel:th };
        }
        return null;
    }

    /* ─── Upload zone single ─── */
    function bindSingle(zoneId, inputId, nameId) {
        var zone  = document.getElementById(zoneId);
        var inp   = document.getElementById(inputId);
        var nameEl= document.getElementById(nameId);
        if (!zone || !inp) return;
        zone.addEventListener("click",    function(e){ if(e.target.tagName!=="INPUT") inp.click(); });
        zone.addEventListener("dragover", function(e){ e.preventDefault(); zone.classList.add("dragover"); });
        zone.addEventListener("dragleave",function(){ zone.classList.remove("dragover"); });
        zone.addEventListener("drop",     function(e){
            e.preventDefault(); zone.classList.remove("dragover");
            var f=e.dataTransfer.files[0]; if(f) setSingle(inp,zone,nameEl,f);
        });
        inp.addEventListener("change",    function(){ if(this.files[0]) setSingle(inp,zone,nameEl,this.files[0]); });
    }
    function setSingle(inp, zone, nameEl, file) {
        if (!file.name.match(/\.(xlsx|xls)$/i)) { showErr("File harus .xlsx atau .xls"); return; }
        if (file.size > 5*1024*1024) { showErr("Ukuran file maks. 5 MB"); return; }
        hideErr();
        var dt = new DataTransfer(); dt.items.add(file); inp.files = dt.files;
        zone.classList.add("has-file");
        zone.querySelector(".word-upload-icon i").className = "fa-solid fa-file-check";
        zone.querySelector(".word-upload-text").textContent = "File dipilih";
        nameEl.innerHTML = '<i class="fa-solid fa-check-circle"></i> ' + file.name;
        nameEl.classList.remove("d-none");
        checkReady();
    }
    bindSingle("dropZoneTangkar", "fileTangkar", "nameTangkar");
    bindSingle("dropZoneLapor",   "fileLapor",   "nameLapor");

    /* ─── Multi file ─── */
    function bindMulti(btnId, inputId, list, containerId) {
        var btn  = document.getElementById(btnId);
        var inp  = document.getElementById(inputId);
        var cont = document.getElementById(containerId);
        if (!btn || !inp || !cont) return;
        btn.addEventListener("click", function(e){ if(e.target!==inp) inp.click(); });
        inp.addEventListener("change", function(){
            Array.from(this.files).forEach(function(f){
                if(!f.name.match(/\.(xlsx|xls)$/i)){ showErr("File harus .xlsx atau .xls"); return; }
                if(f.size>5*1024*1024){ showErr("Maks. 5 MB per file"); return; }
                if(list.find(function(x){ return x.name===f.name; })) return;
                list.push(f);
                addChip(cont, f.name, list);
            });
            inp.value = ""; checkReady();
        });
    }
    function addChip(cont, name, list) {
        var chip = document.createElement("div"); chip.className = "word-chip";
        chip.innerHTML = '<i class="fa-solid fa-file-excel" style="flex-shrink:0;font-size:.8rem;"></i>'
                       + '<span title="'+name+'">'+name+'</span>'
                       + '<button type="button" class="word-chip-remove"><i class="fa-solid fa-xmark"></i></button>';
        chip.querySelector(".word-chip-remove").addEventListener("click", function(){
            var idx = list.findIndex(function(f){ return f.name===name; });
            if(idx>-1) list.splice(idx,1);
            chip.remove(); checkReady();
        });
        cont.appendChild(chip);
    }
    bindMulti("btnAddTangkarDetail","fileTangkarDetail",tangkarDetailFiles,"multiDropTangkar");
    bindMulti("btnAddLaporDetail",  "fileLaporDetail",  laporDetailFiles,  "multiDropLapor");

    /* ─── Ready check ─── */
    function checkReady() {
        var ok = !!buildPeriode()
            && inpNama && inpNama.value.trim().length > 0
            && fileTangkar.files && fileTangkar.files.length > 0
            && fileLapor.files   && fileLapor.files.length   > 0;
        btnPreview.disabled = !ok;
    }
    [inpNama, inpTahunBul, inpTahunSem, inpTahunTah].forEach(function(el){
        if (el) el.addEventListener("input", checkReady);
    });
    if (selBulan) selBulan.addEventListener("change", checkReady);

    /* ─── Error helpers ─── */
    function showErr(msg){ parseErrorMsg.textContent=msg; parseError.classList.remove("d-none"); }
    function hideErr()   { parseError.classList.add("d-none"); }

    /* ─── File reader ─── */
    function readFile(file) {
        return new Promise(function(res,rej){
            var r = new FileReader();
            r.onload = function(e){ res(e.target.result); };
            r.onerror = rej;
            r.readAsArrayBuffer(file);
        });
    }
    function parseWb(ab){ return XLSX.read(new Uint8Array(ab),{type:"array"}); }

    /* ─── Parse Tangkar rekapitulasi ─── */
    function parseTangkar(wb) {
        var sheet = wb.Sheets[wb.SheetNames[0]];
        var rows  = XLSX.utils.sheet_to_json(sheet,{header:1,defval:""});
        var hi = -1;
        for (var i=0;i<Math.min(rows.length,10);i++) {
            var a=String(rows[i][0]||"").toLowerCase().trim();
            var b=String(rows[i][1]||"").toLowerCase().trim();
            if ((a==="no"||a==="#")&&(b.includes("opd")||b.includes("unit")||b.includes("instansi"))){ hi=i; break; }
        }
        if (hi===-1) {
            for (var i=0;i<Math.min(rows.length,10);i++) {
                if (String(rows[i][0]||"").trim()==="1"&&!isNaN(parseFloat(rows[i][2]))){ hi=i-1; break; }
            }
        }
        var ds=Math.max(hi+1,1), res=[], no=1;
        for (var i=ds;i<rows.length;i++) {
            var b=String(rows[i][1]||"").trim();
            if (!b||b.toLowerCase().includes("total")) continue;
            var total=parseFloat(rows[i][2])||0; if(total===0) continue;
            var menunggu=parseFloat(rows[i][3])||0, proses=parseFloat(rows[i][4])||0, selesai=parseFloat(rows[i][5])||0;
            res.push({no:no++,opd:b,total:total,menunggu:menunggu,proses:proses,selesai:selesai,
                      persen:total>0?Math.round((selesai/total)*100):100});
        }
        return res;
    }

    /* ─── Parse LAPOR rekapitulasi ─── */
    function parseLapor(wb) {
        var sheet = wb.Sheets[wb.SheetNames[0]];
        var rows  = XLSX.utils.sheet_to_json(sheet,{header:1,defval:""});
        var hi = -1;
        for (var i=0;i<Math.min(rows.length,5);i++) {
            var b=String(rows[i][1]||"").toLowerCase().trim();
            if (b.includes("unit")||b.includes("opd")||b.includes("instansi")){ hi=i; break; }
        }
        if (hi===-1) hi=0;
        var res=[], no=1;
        for (var i=hi+1;i<rows.length;i++) {
            var b=String(rows[i][1]||"").trim();
            if (!b||b.toLowerCase().includes("total")) continue;
            var total=parseFloat(rows[i][2])||0; if(total===0) continue;
            var belum=parseFloat(rows[i][3])||0, proses=parseFloat(rows[i][4])||0, selesai=parseFloat(rows[i][5])||0;
            res.push({no:no++,unit:b,total:total,belum:belum,proses:proses,selesai:selesai,
                      persen:total>0?Math.round((selesai/total)*100):100});
        }
        return res;
    }

    /* ─── Parse detail per instansi ─── */
    function parseDetail(wb, fileName) {
        var sheet  = wb.Sheets[wb.SheetNames[0]];
        var allRows= XLSX.utils.sheet_to_json(sheet,{header:1,defval:""});
        var instansi = fileName.replace(/\.(xlsx|xls)$/i,"").replace(/_/g," ");
        var dataStart = 0;
        for (var i=0;i<Math.min(allRows.length,8);i++) {
            var a=String(allRows[i][0]||"").trim();
            var b=String(allRows[i][1]||"").trim();
            var al=a.toLowerCase(), bl=b.toLowerCase();
            if ((al.includes("kategori")||al.includes("jenis")||al==="row labels")&&
                (bl.includes("jumlah")||bl.includes("count")||bl.includes("total"))){ dataStart=i+1; break; }
            if (a.length>8&&b===""&&isNaN(parseFloat(b))&&i<4){ instansi=a; dataStart=i+1; }
        }
        var rows=[], totalVal=0;
        for (var i=dataStart;i<allRows.length;i++) {
            var kat=String(allRows[i][0]||"").trim();
            var jml=parseFloat(allRows[i][1])||0;
            if (!kat||kat.toLowerCase().includes("total")||kat.toLowerCase().includes("grand total")){
                if(jml>0) totalVal=jml; continue;
            }
            if (jml<=0) continue;
            rows.push({kategori:kat,jumlah:jml});
        }
        if (totalVal===0) totalVal=rows.reduce(function(s,r){ return s+r.jumlah; },0);
        return {instansi:instansi,rows:rows,total:totalVal};
    }

    /* ─── Terbilang ─── */
    function terbilang(n) {
        n=Math.round(n); if(n===0) return "Nol";
        var s=["","Satu","Dua","Tiga","Empat","Lima","Enam","Tujuh","Delapan","Sembilan","Sepuluh",
               "Sebelas","Dua Belas","Tiga Belas","Empat Belas","Lima Belas","Enam Belas",
               "Tujuh Belas","Delapan Belas","Sembilan Belas"];
        function b(x){
            if(x<20)return s[x];
            if(x<100){var t=Math.floor(x/10),u=x%10;return["","","Dua Puluh","Tiga Puluh","Empat Puluh","Lima Puluh","Enam Puluh","Tujuh Puluh","Delapan Puluh","Sembilan Puluh"][t]+(u?" "+s[u]:"");}
            if(x<1000){var h=Math.floor(x/100);return(h===1?"Seratus":s[h]+" Ratus")+(x%100?" "+b(x%100):"");}
            if(x<1e6){var r=Math.floor(x/1000);return(r===1?"Seribu":b(r)+" Ribu")+(x%1000?" "+b(x%1000):"");}
            if(x<1e9){var j=Math.floor(x/1e6);return b(j)+" Juta"+(x%1e6?" "+b(x%1e6):"");}
            return x.toString();
        }
        return b(n);
    }

    /* ─── Render pratinjau HTML (mencerminkan format Word/mPDF) ─── */
    function renderPreview(tangkar, lapor, tDetails, lDetails, cfg) {
        var pl=cfg.periodeLabel, nr=cfg.narasi, th=cfg.tahun, bl=cfg.bulanLabel||th;
        var namaTtd=cfg.namaTtd||"\u2014", nip=cfg.nipTtd||"\u2014", pangkat=cfg.pangkat||"\u2014";

        var totT=tangkar.reduce(function(s,r){return s+r.total;},0);
        var mngT=tangkar.reduce(function(s,r){return s+r.menunggu;},0);
        var totL=lapor.reduce(function(s,r){return s+r.total;},0);
        var prsL=lapor.reduce(function(s,r){return s+(r.proses||0);},0);
        var waitT=tangkar.filter(function(r){return r.menunggu>0;});
        var prosL=lapor.filter(function(r){return (r.proses||0)>0;});

        /* Warna sesuai dokumen asli */
        var BLUE_HEADER = "#00B0F0";   /* header bar baris-1 */
        var BLUE_SEP    = "#4472C4";   /* separator baris-2 header */
        var TBL_BLUE    = "#0070C0";   /* header tabel kategori BAB III */
        var TBL_GREEN   = "#92D050";   /* header tabel lampiran */
        var FOOTER_BLUE = "#1565C0";   /* teks footer */

        /* ── helper: tabel BAB I — header plain (putih, bold, border hitam) ── */
        function tblBab1Header(cols) {
            var s = '<table style="width:100%;border-collapse:collapse;font-size:12pt;margin:3px 0 5px;"><thead><tr>';
            cols.forEach(function(c){
                s += '<th style="border:1px solid #000;padding:3pt 5pt;font-weight:bold;text-align:center;background:#fff;'+(c.w?'width:'+c.w+';':'')+'">'+c.label+'</th>';
            });
            s += '</tr></thead><tbody>';
            return s;
        }

        /* ── helper: tabel BAB III kategori — header biru #0070C0 ── */
        function tblBab3(extraStyle) {
            return '<table style="border-collapse:collapse;font-size:12pt;margin:3px 0 5px;'+(extraStyle||'')+'">'
                 + '<thead><tr>'
                 + '<th style="border:1px solid #000;padding:3pt 5pt;font-weight:bold;text-align:center;background:'+TBL_BLUE+';color:#fff;">KATEGORI</th>'
                 + '<th style="border:1px solid #000;padding:3pt 5pt;font-weight:bold;text-align:center;background:'+TBL_BLUE+';color:#fff;width:22%;">JUMLAH</th>'
                 + '</tr></thead><tbody>';
        }

        /* ── helper: tabel lampiran — header hijau #92D050 teks hitam ── */
        function tblLamp(cols) {
            var s = '<table style="width:100%;border-collapse:collapse;font-size:12pt;margin:3px 0 5px;"><thead><tr>';
            cols.forEach(function(c){
                s += '<th style="border:1px solid #000;padding:3pt 5pt;font-weight:bold;text-align:center;background:'+TBL_GREEN+';color:#000;'+(c.w?'width:'+c.w+';':'')+'">'+c.label+'</th>';
            });
            s += '</tr></thead><tbody>';
            return s;
        }

        var h = "";

        /* ── Header bar pratinjau — 2 baris ── */
        h += '<table style="width:100%;border-collapse:collapse;margin-bottom:8px;">';
        h += '<tr>';
        h += '<td style="background:'+BLUE_HEADER+';color:#fff;font-size:7pt;padding:3px 8px;text-transform:uppercase;">'
           + 'PENGADUAN PELAYANAN PUBLIK PEMERINTAH KABUPATEN KARAWANG</td>';
        h += '<td style="background:'+BLUE_HEADER+';color:#fff;font-weight:bold;font-size:7pt;padding:3px 8px;text-align:right;text-transform:uppercase;">'+pl+'</td>';
        h += '</tr>';
        h += '<tr><td colspan="2" style="background:'+BLUE_SEP+';height:4px;padding:0;line-height:0;font-size:0;">&nbsp;</td></tr>';
        h += '</table>';

        /* ── KATA PENGANTAR ── */
        h += '<p class="wp-h-center" style="font-size:14pt;">KATA PENGANTAR</p>';
        h += '<span class="wp-br"></span>';
        h += '<p class="wp-para">Puji syukur kepada Allah SWT atas rahmat-Nya, buku Laporan Pengaduan Pelayanan Publik di Lingkungan Pemerintah Kabupaten Karawang '+nr+' dapat diselesaikan. Buku laporan ini dibuat sebagai bahan monitoring, evaluasi, maupun perencanaan pembangunan serta pelayanan publik di Lingkungan Pemerintah Kabupaten Karawang.</p>';
        h += '<span class="wp-br-sm"></span>';
        h += '<p class="wp-para">Sesuai dengan amanat UU 25 tahun 2009 tentang Pelayanan Publik, bahwa pengelolaan pengaduan masyarakat memiliki arti yang sangat penting bagi peningkatan kualitas pelayanan publik. Pengawasan yang dilakukan oleh masyarakat terhadap penyelenggaraan pembangunan merupakan kontrol sosial yang sangat penting untuk mewujudkan pemerintah yang bersih dan bebas dari korupsi, kolusi, dan nepotisme. Oleh karena itu pengaduan masyarakat perlu ditangani secara cepat, tepat, efektif, efisien dan dapat dipertanggungjawabkan.</p>';
        h += '<span class="wp-br-sm"></span>';
        h += '<p class="wp-para">Buku laporan pengaduan ini memuat laporan pengaduan dari Aplikasi Tanggap Karawang (TANGKAR) dan Sistem Pengelolaan Pengaduan Pelayanan Publik Nasional Layanan Aspirasi dan Pengaduan Online Rakyat (SP4N LAPOR!) dari Android, website, lapor.go.id, facebook, instagram, twitter, whatsapp, sms gateway, email, dalam '+nr+'.</p>';
        h += '<span class="wp-br-sm"></span>';
        h += '<p class="wp-para">Atas nama pimpinan, diucapkan terima kasih dan penghargaan setinggi-tingginya kepada Tim Pengelolaan Pengaduan Pelayanan Publik Pemerintah Kabupaten Karawang, khususnya kepada Pejabat Penghubung dan Admin Unit Penyelenggara Pelayanan (UPP) pada Perangkat Daerah Kabupaten Karawang serta Instansi Vertikal / BUMN / BUMD di Kabupaten Karawang; dan semua pihak yang terlibat langsung maupun secara tidak langsung dalam pengelolaan pengaduan.</p>';
        h += '<span class="wp-br"></span>';

        /* TTD — kanan tengah, line-height 1.8 */
        h += '<table style="width:100%;border:none;border-collapse:collapse;"><tr>';
        h += '<td style="width:50%;border:none;"></td>';
        h += '<td style="width:50%;border:none;text-align:center;line-height:1.8;">';
        h += 'Karawang, &nbsp; '+th+'<br>';
        h += 'KEPALA DINAS KOMUNIKASI DAN INFORMATIKA KABUPATEN KARAWANG';
        h += '<br/><br/><br/>';
        h += '<strong><u>'+namaTtd+'</u></strong><br>'+pangkat+'<br>NIP. '+nip;
        h += '</td></tr></table>';

        /* ── Pemisah halaman ── */
        h += '<div class="wp-page-sep"></div>';

        /* ── BAB I ── */
        h += '<p class="wp-bab" style="font-size:14pt;">BAB I</p>';
        h += '<p class="wp-bab" style="font-size:14pt;margin-bottom:10px;">PENDAHULUAN</p>';
        h += '<p class="wp-para">Setiap warga negara berhak untuk mendapatkan pelayanan publik yang berkualitas, hal ini sesuai dengan amanat Undang - Undang Nomor 25 Tahun 2009 tentang Pelayanan Publik. Dimana tingkat kepuasan masyarakat terhadap pelayanan publik, menjadi salah satu tolak ukur capaian keberhasilan kinerja pemerintah. Salah satu upaya dalam meningkatkan kualitas pelayanan publik adalah memperkuat partisipasi masyarakat melalui pengelolaan pengaduan pelayanan publik yang cepat, tepat, efektif, efisien dan dapat dipertanggungjawabkan.</p>';
        h += '<span class="wp-br-sm"></span>';
        h += '<p class="wp-para">Hal tersebut telah diatur dalam Peraturan Presiden Nomor 76 Tahun 2013 tentang Pengelolaan Pengaduan Pelayanan Publik, dan di tingkat daerah melalui Peraturan Bupati Karawang Nomor 88 Tahun '+th+' tentang Pengelolaan Pengaduan Pelayanan Publik di Lingkungan Pemerintah Daerah. Peraturan ini telah memberikan kepastian dan jaminan hukum bagi setiap masyarakat untuk dapat berpartisipasi aktif dalam penyelenggaraan pelayanan publik.</p>';
        h += '<span class="wp-br-sm"></span>';
        h += '<p class="wp-para">Sebagai bentuk keseriusan Pemerintah Kabupaten Karawang dalam mengelola pengaduan pelayanan publik, yaitu dengan menyediakan Layanan Pengaduan Tanggap Karawang (Tangkar) dan SP4N Lapor. Tangkar dan SP4N Lapor dibentuk untuk merealisasikan kebijakan "No Wrong Door Policy", yang menjamin hak masyarakat agar pengaduan dari manapun dan jenis apapun, akan disalurkan kepada penyelenggara pelayanan publik yang berwenang menanganinya.</p>';
        h += '<span class="wp-br-sm"></span>';
        h += '<p class="wp-para">Bentuk keseriusan tersebut di tuangkan dalam Aplikasi Tangkar dan SP4N Lapor yang merupakan jembatan komunikasi antara masyarakat dengan Pemerintah Daerah, sehingga terjalin komunikasi dua arah, interaktif dan dialogis, yang cepat merespon bila ada keluhan dan permasalahan di tengah masyarakat. Dengan adanya Tangkar dan SP4N Lapor, diharapkan pengaduan masyarakat mengenai pelayanan publik di Kabupaten Karawang dapat ditangani dengan cepat, transparan, dan akuntabel.</p>';
        h += '<span class="wp-br-sm"></span>';
        h += '<p class="wp-para">Laporan rekapitulasi pengaduan Tangkar dan SP4N Lapor '+nr+' sebagai berikut:</p>';

        /* Poin statistik — justify TANPA indent, nomor di awal teks */
        h += '<p style="text-align:justify;margin:0 0 2px 0;line-height:1.5;">1. &nbsp;&nbsp;Total pengaduan sejumlah <strong>'+totT.toLocaleString("id-ID")+' ('+terbilang(totT)+')</strong> pengaduan di Aplikasi Tangkar;</p>';
        h += '<p style="text-align:justify;margin:0 0 2px 0;line-height:1.5;">2. &nbsp;&nbsp;Total pengaduan sejumlah <strong>'+totL.toLocaleString("id-ID")+' ('+terbilang(totL)+')</strong> pengaduan melalui SP4N Lapor!</p>';

        /* Tabel menunggu Tangkar — header plain (tanpa warna) */
        if (waitT.length > 0) {
            h += '<p style="text-align:justify;margin:0 0 2px 0;line-height:1.5;">3. &nbsp;&nbsp;Total pengaduan yang menunggu tindak lanjut sejumlah <strong>'+mngT+' ('+terbilang(mngT)+')</strong> pengaduan di Aplikasi Tangkar, di mana terdapat pada:</p>';
            h += '<span class="wp-br-sm"></span>';
            h += '<p class="wp-caption">Tabel 1. Tabel Pengaduan Masyarakat Yang Menunggu Tindak Lanjut di '+nr+'</p>';
            h += tblBab1Header([{label:'No',w:'8%'},{label:'OPD'},{label:'Menunggu',w:'18%'}]);
            waitT.forEach(function(r,i){
                h += '<tr><td style="border:1px solid #000;padding:3pt 5pt;text-align:center;">'+(i+1)+'</td>'
                   + '<td style="border:1px solid #000;padding:3pt 5pt;">'+r.opd+'</td>'
                   + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;">'+r.menunggu+'</td></tr>';
            });
            h += '<tr><td colspan="2" style="border:1px solid #000;padding:3pt 5pt;text-align:center;font-weight:bold;">TOTAL JUMLAH PENGADUAN</td>'
               + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;font-weight:bold;">'+mngT+'</td></tr>';
            h += '</tbody></table>';
            h += '<span class="wp-br-sm"></span>';
        } else {
            h += '<p style="text-align:justify;margin:0 0 2px 0;line-height:1.5;">3. &nbsp;&nbsp;Tidak ada pengaduan yang menunggu pada Aplikasi Tangkar.</p>';
        }

        h += '<p style="text-align:justify;margin:0 0 2px 0;line-height:1.5;">4. &nbsp;&nbsp;Tidak ada pengaduan yang masih dalam proses di Aplikasi Tangkar.</p>';

        /* Tabel proses LAPOR — header plain (tanpa warna) */
        if (prosL.length > 0) {
            h += '<p style="text-align:justify;margin:0 0 2px 0;line-height:1.5;">5. &nbsp;&nbsp;Total pengaduan yang masih dalam proses tindak lanjut sejumlah <strong>'+prsL+' ('+terbilang(prsL)+')</strong> pengaduan di SP4N Lapor!</p>';
            h += '<span class="wp-br-sm"></span>';
            h += '<p class="wp-caption">Tabel 2. Tabel Pengaduan Masyarakat Yang Dalam Proses Tindak Lanjut di '+nr+'</p>';
            h += tblBab1Header([{label:'No',w:'8%'},{label:'OPD'},{label:'Proses',w:'18%'}]);
            prosL.forEach(function(r,i){
                h += '<tr><td style="border:1px solid #000;padding:3pt 5pt;text-align:center;">'+(i+1)+'</td>'
                   + '<td style="border:1px solid #000;padding:3pt 5pt;">'+(r.unit||r.opd||'')+'</td>'
                   + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;">'+(r.proses||0)+'</td></tr>';
            });
            h += '<tr><td colspan="2" style="border:1px solid #000;padding:3pt 5pt;text-align:center;font-weight:bold;">TOTAL JUMLAH PENGADUAN</td>'
               + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;font-weight:bold;">'+prsL+'</td></tr>';
            h += '</tbody></table>';
        } else {
            h += '<p style="text-align:justify;margin:0 0 2px 0;line-height:1.5;">5. &nbsp;&nbsp;Tidak ada pengaduan yang masih dalam proses di SP4N Lapor!</p>';
        }

        h += '<div class="wp-page-sep"></div>';

        /* ── BAB II ── */
        h += '<p class="wp-bab" style="font-size:14pt;">BAB II</p>';
        h += '<p class="wp-bab" style="font-size:14pt;">REKAPITULASI PENGADUAN PELAYANAN PUBLIK</p>';
        h += '<p class="wp-bab" style="font-size:14pt;">MELALUI APLIKASI TANGKAR</p>';
        h += '<p class="wp-bab" style="font-size:14pt;margin-bottom:10px;">'+pl+'</p>';
        h += '<p class="wp-para">Berikut ini rekapitulasi 10 besar jumlah pengaduan pelayanan publik terbanyak melalui aplikasi Tangkar selama '+nr+' per unit organisasi, yaitu sebagai berikut:</p>';

        /* 10 besar Tangkar — paragraf justify TANPA indent */
        tangkar.slice(0,10).forEach(function(r){
            h += '<p style="text-align:justify;margin:0 0 2px 0;line-height:1.5;"><strong>'+r.opd+'</strong> sebanyak '+r.total.toLocaleString("id-ID")+' pengaduan, dengan capaian penyelesaian sebanyak '+r.selesai.toLocaleString("id-ID")+' pengaduan atau '+r.persen+'%;</p>';
        });

        h += '<span class="wp-br"></span>';
        h += '<p class="wp-bab" style="font-size:14pt;">REKAPITULASI PENGADUAN PELAYANAN PUBLIK</p>';
        h += '<p class="wp-bab" style="font-size:14pt;">MELALUI SP4N LAPOR!</p>';
        h += '<p class="wp-bab" style="font-size:14pt;margin-bottom:10px;">'+pl+'</p>';
        h += '<p class="wp-para">Berikut ini rekapitulasi 10 besar jumlah pengaduan pelayanan publik terbanyak melalui SP4N Lapor! selama '+nr+' per unit organisasi, yaitu sebagai berikut:</p>';

        lapor.slice(0,10).forEach(function(r){
            h += '<p style="text-align:justify;margin:0 0 2px 0;line-height:1.5;"><strong>'+r.unit+'</strong> sebanyak '+r.total.toLocaleString("id-ID")+' pengaduan, dengan capaian penyelesaian sebanyak '+r.selesai.toLocaleString("id-ID")+' pengaduan atau '+r.persen+'%;</p>';
        });

        h += '<span class="wp-br-sm"></span>';
        h += '<p class="wp-para">Rincian lengkap rekapitulasi pengaduan pelayanan publik terbanyak melalui Tangkar dan SP4N Lapor selama '+nr+' dapat dilihat pada Lampiran;</p>';

        /* ── BAB III (conditional) ── */
        if (tDetails.length > 0 || lDetails.length > 0) {
            h += '<div class="wp-page-sep"></div>';
            h += '<p class="wp-bab" style="font-size:14pt;">BAB III</p>';
            h += '<p class="wp-bab" style="font-size:14pt;">RINCIAN PENGADUAN PELAYANAN PUBLIK</p>';
            h += '<p class="wp-bab" style="font-size:14pt;">PER INSTANSI MELALUI APLIKASI TANGKAR DAN SP4N LAPOR!</p>';
            h += '<p class="wp-bab" style="font-size:14pt;margin-bottom:10px;">'+pl+'</p>';

            var instNum = 1;
            tDetails.forEach(function(d){
                h += '<p style="font-weight:bold;font-size:12pt;line-height:1.5;margin-top:10pt;">'+instNum+'. '+d.instansi.toUpperCase()+'</p>';
                h += '<p style="font-weight:bold;font-size:12pt;line-height:1.5;">'+instNum+'.1 PENGADUAN MELALUI APLIKASI TANGKAR</p>';
                if (d.total > 0 && d.rows.length > 0) {
                    var dom=d.rows[0];
                    h += '<p class="wp-para">Dari total <strong>'+d.total.toLocaleString("id-ID")+'</strong> pengaduan yang masuk ke '+d.instansi+' di '+nr+', didominasi tentang <strong>'+dom.kategori.toUpperCase()+'</strong> sebanyak '+dom.jumlah.toLocaleString("id-ID")+' pengaduan. Jenis/Katagori pengaduan yang ditujukan '+d.instansi+' sebagai berikut:</p>';
                    h += tblBab3('width:60%;');
                    d.rows.forEach(function(r,ri){
                        var bold = ri===0 ? 'font-weight:bold;' : '';
                        h += '<tr><td style="border:1px solid #000;padding:3pt 5pt;'+bold+'">'+r.kategori+'</td>'
                           + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:right;'+bold+'">'+r.jumlah+'</td></tr>';
                    });
                    h += '<tr><td style="border:1px solid #000;padding:3pt 5pt;font-weight:bold;text-align:center;">TOTAL PENGADUAN</td>'
                       + '<td style="border:1px solid #000;padding:3pt 5pt;font-weight:bold;text-align:right;">'+d.total+'</td></tr>';
                    h += '</tbody></table>';
                    h += '<span class="wp-br-sm"></span>';
                }
                instNum++;
            });
            lDetails.forEach(function(d){
                h += '<p style="font-weight:bold;font-size:12pt;line-height:1.5;margin-top:10pt;">'+instNum+'. '+d.instansi.toUpperCase()+'</p>';
                h += '<p style="font-weight:bold;font-size:12pt;line-height:1.5;">'+instNum+'.1 PENGADUAN MELALUI SP4N LAPOR!</p>';
                if (d.total > 0 && d.rows.length > 0) {
                    var dom=d.rows[0];
                    h += '<p class="wp-para">Dari total <strong>'+d.total.toLocaleString("id-ID")+'</strong> pengaduan yang masuk ke '+d.instansi+' di '+nr+', didominasi tentang <strong>'+dom.kategori.toUpperCase()+'</strong> sebanyak '+dom.jumlah.toLocaleString("id-ID")+' pengaduan. Jenis/Katagori pengaduan yang ditujukan '+d.instansi+' sebagai berikut:</p>';
                    h += tblBab3('width:60%;font-size:10pt;');
                    d.rows.forEach(function(r,ri){
                        var bold = ri===0 ? 'font-weight:bold;' : '';
                        h += '<tr><td style="border:1px solid #000;padding:3pt 5pt;'+bold+'">'+r.kategori+'</td>'
                           + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:right;'+bold+'">'+r.jumlah+'</td></tr>';
                    });
                    h += '<tr><td style="border:1px solid #000;padding:3pt 5pt;font-weight:bold;text-align:center;">TOTAL PENGADUAN</td>'
                       + '<td style="border:1px solid #000;padding:3pt 5pt;font-weight:bold;text-align:right;">'+d.total+'</td></tr>';
                    h += '</tbody></table>';
                    h += '<span class="wp-br-sm"></span>';
                }
                instNum++;
            });
        }

        /* ── Lampiran Tangkar ── */
        h += '<div class="wp-page-sep"></div>';
        h += '<p class="wp-bab" style="font-size:14pt;">LAPORAN</p>';
        h += '<p class="wp-bab" style="font-size:14pt;">REKAPITULASI PENGADUAN TANGKAR</p>';
        h += '<p class="wp-bab" style="font-size:14pt;margin-bottom:10px;">'+pl+'</p>';

        var totTT=tangkar.reduce(function(s,r){return s+r.total;},0);
        var totTM=tangkar.reduce(function(s,r){return s+(r.menunggu||0);},0);
        var totTP=tangkar.reduce(function(s,r){return s+(r.proses||0);},0);
        var totTS=tangkar.reduce(function(s,r){return s+(r.selesai||0);},0);
        var totTPct=totTT>0?Math.round((totTS/totTT)*100):0;

        h += tblLamp([{label:'No',w:'5%'},{label:'OPD',w:'45%'},{label:'Total',w:'10%'},{label:'Menunggu',w:'10%'},{label:'Proses',w:'10%'},{label:'Selesai',w:'10%'},{label:'%',w:'10%'}]);
        tangkar.forEach(function(r,i){
            h += '<tr>'
               + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;">'+(i+1)+'</td>'
               + '<td style="border:1px solid #000;padding:3pt 5pt;">'+(r.opd||'')+'</td>'
               + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;">'+(r.total||0)+'</td>'
               + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;">'+(r.menunggu||0)+'</td>'
               + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;">'+(r.proses||0)+'</td>'
               + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;">'+(r.selesai||0)+'</td>'
               + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;">'+(r.persen||0)+'%</td>'
               + '</tr>';
        });
        h += '<tr>'
           + '<td colspan="2" style="border:1px solid #000;padding:3pt 5pt;text-align:center;font-weight:bold;">TOTAL KESELURUHAN</td>'
           + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;font-weight:bold;">'+totTT+'</td>'
           + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;font-weight:bold;">'+totTM+'</td>'
           + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;font-weight:bold;">'+totTP+'</td>'
           + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;font-weight:bold;">'+totTS+'</td>'
           + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;font-weight:bold;">'+totTPct+'%</td>'
           + '</tr>';
        h += '</tbody></table>';

        /* ── Lampiran SP4N LAPOR! ── */
        h += '<div class="wp-page-sep"></div>';
        h += '<p class="wp-bab" style="font-size:14pt;">LAPORAN</p>';
        h += '<p class="wp-bab" style="font-size:14pt;">REKAPITULASI PENGADUAN SP4N LAPOR!</p>';
        h += '<p class="wp-bab" style="font-size:14pt;margin-bottom:10px;">'+pl+'</p>';

        var totLT=lapor.reduce(function(s,r){return s+r.total;},0);
        var totLM=lapor.reduce(function(s,r){return s+(r.menunggu||r.belum||0);},0);
        var totLP=lapor.reduce(function(s,r){return s+(r.proses||0);},0);
        var totLS=lapor.reduce(function(s,r){return s+(r.selesai||0);},0);
        var totLPct=totLT>0?Math.round((totLS/totLT)*100):0;

        h += tblLamp([{label:'No',w:'5%'},{label:'Unit',w:'45%'},{label:'Total',w:'10%'},{label:'Menunggu',w:'10%'},{label:'Proses',w:'10%'},{label:'Selesai',w:'10%'},{label:'%',w:'10%'}]);
        lapor.forEach(function(r,i){
            h += '<tr>'
               + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;">'+(i+1)+'</td>'
               + '<td style="border:1px solid #000;padding:3pt 5pt;">'+(r.unit||r.opd||'')+'</td>'
               + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;">'+(r.total||0)+'</td>'
               + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;">'+(r.menunggu||r.belum||0)+'</td>'
               + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;">'+(r.proses||0)+'</td>'
               + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;">'+(r.selesai||0)+'</td>'
               + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;">'+(r.persen||0)+'%</td>'
               + '</tr>';
        });
        h += '<tr>'
           + '<td colspan="2" style="border:1px solid #000;padding:3pt 5pt;text-align:center;font-weight:bold;">TOTAL KESELURUHAN</td>'
           + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;font-weight:bold;">'+totLT+'</td>'
           + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;font-weight:bold;">'+totLM+'</td>'
           + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;font-weight:bold;">'+totLP+'</td>'
           + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;font-weight:bold;">'+totLS+'</td>'
           + '<td style="border:1px solid #000;padding:3pt 5pt;text-align:center;font-weight:bold;">'+totLPct+'%</td>'
           + '</tr>';
        h += '</tbody></table>';

        /* ── Footer bar pratinjau ── */
        h += '<table style="width:100%;border-collapse:collapse;margin-top:12px;">';
        h += '<tr><td style="font-size:8pt;color:'+FOOTER_BLUE+';font-style:italic;text-transform:uppercase;font-weight:600;">DINAS KOMUNIKASI DAN INFORMATIKA KABUPATEN KARAWANG</td>';
        h += '<td style="text-align:right;"><span class="wp-footer-pgno">i</span></td></tr>';
        h += '</table>';

        return h;
    }

    /* ─── Tombol Pratinjau ─── */
    btnPreview.addEventListener("click", function(){
        var periode = buildPeriode();
        if (!periode) { showErr("Pilih jenis laporan dan lengkapi periode."); return; }
        if (!inpNama || !inpNama.value.trim()) { showErr("Isi nama laporan."); return; }
        if (!fileTangkar.files[0]) { showErr("Upload file Rekapitulasi Tangkar."); return; }
        if (!fileLapor.files[0])   { showErr("Upload file Rekapitulasi LAPOR!."); return; }

        hideErr();
        loadingMsg.textContent = "Memproses file Excel\u2026";
        loadingOverlay.classList.remove("d-none");

        loadSheetJS(function(){
            Promise.all([readFile(fileTangkar.files[0]), readFile(fileLapor.files[0])])
            .then(function(mains){
                var tangkar, lapor;
                try { tangkar=parseTangkar(parseWb(mains[0])); lapor=parseLapor(parseWb(mains[1])); }
                catch(err){ loadingOverlay.classList.add("d-none"); showErr("Gagal baca file utama: "+err.message); return; }
                if (!tangkar.length){ loadingOverlay.classList.add("d-none"); showErr("Data Tangkar kosong."); return; }
                if (!lapor.length)  { loadingOverlay.classList.add("d-none"); showErr("Data LAPOR kosong."); return; }

                var allDetail = tangkarDetailFiles.concat(laporDetailFiles);
                return Promise.all(allDetail.map(readFile)).then(function(dABs){
                    var tDet = dABs.slice(0,tangkarDetailFiles.length).map(function(ab,i){ return parseDetail(parseWb(ab),tangkarDetailFiles[i].name); });
                    var lDet = dABs.slice(tangkarDetailFiles.length).map(function(ab,i){ return parseDetail(parseWb(ab),laporDetailFiles[i].name); });

                    state.tangkarData=tangkar; state.laporData=lapor;
                    state.tangkarDetailData=tDet; state.laporDetailData=lDet;
                    state.jenis=periode.jenis; state.periodeLabel=periode.periodeLabel;
                    state.narasi=periode.narasi; state.tahun=periode.tahun; state.bulanLabel=periode.bulanLabel;
                    state.namaLaporan=inpNama.value.trim();
                    state.namaTtd=inpNamaTtd?inpNamaTtd.value.trim():"";
                    state.nipTtd=inpNipTtd?inpNipTtd.value.trim():"";
                    state.pangkat=inpPangkat?inpPangkat.value.trim():"";

                    var html = renderPreview(tangkar, lapor, tDet, lDet, {
                        periodeLabel:state.periodeLabel, narasi:state.narasi,
                        tahun:state.tahun, bulanLabel:state.bulanLabel,
                        namaTtd:state.namaTtd, nipTtd:state.nipTtd, pangkat:state.pangkat
                    });
                    previewContent.innerHTML = html;
                    previewContent.classList.remove("d-none");
                    previewPlaceholder.classList.add("d-none");
                    previewStatus.textContent = state.periodeLabel
                        + " \u2014 " + tangkar.length + " instansi Tangkar"
                        + (tDet.length ? " (" + tDet.length + " detail)" : "")
                        + ", " + lapor.length + " instansi LAPOR"
                        + (lDet.length ? " (" + lDet.length + " detail)" : "");

                    if (btnDownloadWord) btnDownloadWord.classList.remove("d-none");
                    loadingOverlay.classList.add("d-none");
                });
            })
            .catch(function(err){
                loadingOverlay.classList.add("d-none");
                showErr("Error: "+err.message);
            });
        });
    });

    /* ─── Tombol Download Word (.docx) ─── */
    if (btnDownloadWord) {
        btnDownloadWord.addEventListener("click", function(){
            if (!state.tangkarData){ showErr("Lakukan pratinjau terlebih dahulu."); return; }
            loadingMsg.textContent = "Membuat dokumen Word\u2026";
            loadingOverlay.classList.remove("d-none");

            fetch(window.__COMP_DOWNLOAD_WORD_URL__, {
                method: "POST",
                headers: {
                    "Content-Type":     "application/json",
                    "X-CSRF-TOKEN":     window.__COMP_CSRF__,
                    "X-Requested-With": "XMLHttpRequest",
                },
                body: JSON.stringify({
                    jenis:          state.jenis,
                    periodeLabel:   state.periodeLabel,
                    narasi:         state.narasi,
                    tahun:          state.tahun,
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
            .then(function(res){ if(!res.ok) throw new Error("Server error "+res.status); return res.blob(); })
            .then(function(blob){
                loadingOverlay.classList.add("d-none");
                var url = URL.createObjectURL(blob);
                var a   = document.createElement("a");
                a.href  = url;
                a.download = "Laporan-Pengaduan-" + state.periodeLabel.replace(/[^a-zA-Z0-9\-]/g,"-") + ".docx";
                document.body.appendChild(a); a.click(); document.body.removeChild(a);
                URL.revokeObjectURL(url);
            })
            .catch(function(err){
                loadingOverlay.classList.add("d-none");
                Swal.fire({ icon:"error", title:"Gagal Mengunduh",
                            text:"Terjadi kesalahan: "+err.message, confirmButtonColor:"#1565C0" });
            });
        });
    }

})();
