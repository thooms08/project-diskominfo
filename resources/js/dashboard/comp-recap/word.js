/**
 * word.js — Halaman Buat Laporan Word (word.blade.php)
 *
 * Alur baru (dinamis, seluruh perhitungan di server):
 *   1. Staf memilih periode + mengunggah 4 file (.xlsx) dengan periode yang sama:
 *      pengaduan Tangkar, rekapitulasi Tangkar, pengaduan LAPOR!, rekapitulasi LAPOR!
 *   2. POST analyze  -> server membaca Excel (streaming), mengagregasi per instansi, mengembalikan token
 *   3. POST preview  -> model pratinjau (teks identik dengan isi .docx) + daftar instansi LAPOR! belum terpetakan
 *   4. Staf memeriksa pemetaan nama instansi (disimpan di database untuk bulan berikutnya)
 *   5. POST download-word -> .docx dibangun dari template resmi
 */
(function () {
    // Hanya jalan di halaman Word (bundle app.js memuat word.js & split.js sekaligus).
    if (!document.getElementById("btnPreview") || !document.getElementById("btnDownloadWord")) return;

    var $ = function (id) { return document.getElementById(id); };
    var CSRF = window.__COMP_CSRF__;
    var BULAN_LABEL = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni",
        "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

    var state = { token: null, analyzedKey: null, mapping: {}, unmatched: [], options: [] };

    var selBulan = $("selectBulan");
    var btnPreview = $("btnPreview"), btnDownload = $("btnDownloadWord");

    /* ─── util ─── */
    function esc(s) {
        return String(s == null ? "" : s).replace(/[&<>"']/g, function (c) {
            return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
        });
    }
    function showError(msg) {
        var box = $("parseError");
        $("parseErrorMsg").textContent = msg || "";
        box.classList.toggle("d-none", !msg);
        if (msg) {
            $("previewStatus").textContent = "Gagal memproses";
            if (box.scrollIntoView) box.scrollIntoView({ behavior: "smooth", block: "center" });
        }
    }
    function loading(on, msg) {
        if (msg) $("loadingMsg").textContent = msg;
        $("loadingOverlay").classList.toggle("d-none", !on);
    }
    function fmtMB(b) { return (b / 1048576).toFixed(1) + " MB"; }

    /* ─── periode: cukup nama bulan (data selalu dihitung dari Januari; tahun mengikuti data Excel) ─── */
    function periodParams() {
        return { bulan: selBulan.value || "" };
    }
    function periodError() {
        return periodParams().bulan ? "" : "Pilih bulan laporan.";
    }
    selBulan.addEventListener("change", invalidateAnalysis);

    /* ─── upload zone ─── */
    function wireZone(zoneId, inputId, nameId) {
        var zone = $(zoneId), input = $(inputId), name = $(nameId);
        zone.addEventListener("click", function () { input.click(); });
        ["dragenter", "dragover"].forEach(function (ev) {
            zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.add("is-drag"); });
        });
        ["dragleave", "drop"].forEach(function (ev) {
            zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.remove("is-drag"); });
        });
        zone.addEventListener("drop", function (e) {
            if (e.dataTransfer.files.length) { input.files = e.dataTransfer.files; input.dispatchEvent(new Event("change")); }
        });
        input.addEventListener("click", function (e) { e.stopPropagation(); });
        input.addEventListener("change", function () {
            var f = input.files[0];
            name.classList.toggle("d-none", !f);
            name.textContent = f ? f.name + " (" + fmtMB(f.size) + ")" : "";
            zone.classList.toggle("has-file", !!f);
            invalidateAnalysis();
        });
    }
    wireZone("dropZoneTangkar", "fileTangkar", "nameTangkar");
    wireZone("dropZoneRekapTangkar", "fileRekapTangkar", "nameRekapTangkar");
    wireZone("dropZoneLapor", "fileLapor", "nameLapor");
    wireZone("dropZoneRekap", "fileRekapLapor", "nameRekap");
    var FILE_IDS = ["fileTangkar", "fileRekapTangkar", "fileLapor", "fileRekapLapor"];
    function allFilesChosen() {
        return FILE_IDS.every(function (id) { return $(id).files.length > 0; });
    }

    function invalidateAnalysis() {
        state.token = null;
        btnDownload.classList.add("d-none");
        btnPreview.disabled = !allFilesChosen();
    }
    btnPreview.disabled = true;

    /* ─── Fallback: Force apply cursor styles if CSS fails to load properly ─── */
    (function ensureStyles() {
        var style = document.createElement('style');
        style.textContent = `
            /* Force input cursor and override global CSS */
            .word-panel-body .form-control,
            .word-panel-body input[type="text"],
            .word-panel-body .form-control-sm,
            input#inputNamaLaporan,
            input#inputNamaTtd,
            input#inputNipTtd,
            input#inputPangkat,
            input#inputBulanTtd {
                cursor: text !important;
                padding: 0.5rem 0.75rem !important;
                background-color: #ffffff !important;
                border: 1px solid #c3c7cf !important;
                border-radius: 8px !important;
            }
            .word-panel-body .form-control:focus,
            input#inputPangkat:focus,
            input#inputBulanTtd:focus,
            input#inputNipTtd:focus {
                background-color: #ffffff !important;
                border-color: #1a6ee8 !important;
                border-width: 1px !important;
            }
            /* Force button cursor */
            button#btnPreview,
            button#btnDownloadWord {
                cursor: pointer !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                gap: 0.5rem !important;
            }
            button#btnPreview:hover,
            button#btnDownloadWord:hover {
                cursor: pointer !important;
            }
            button#btnPreview *,
            button#btnPreview i,
            button#btnPreview span,
            button#btnDownloadWord *,
            button#btnDownloadWord i,
            button#btnDownloadWord span {
                pointer-events: none !important;
                cursor: inherit !important;
            }
        `;
        document.head.appendChild(style);
    })();

    /* ─── HTTP ─── */
    function parseJsonError(res, data) {
        if (data && data.errors) return Object.keys(data.errors).map(function (k) { return data.errors[k][0]; }).join(" ");
        return (data && data.message) || ("Terjadi kesalahan (" + res.status + ").");
    }
    function postJson(url, body) {
        return fetch(url, {
            method: "POST",
            headers: { "Content-Type": "application/json", "Accept": "application/json", "X-CSRF-TOKEN": CSRF },
            body: JSON.stringify(body)
        });
    }
    function baseBody() {
        var p = periodParams();
        return {
            token: state.token, bulan: p.bulan ? parseInt(p.bulan, 10) : null,
            mapping: state.mapping,
            namaLaporan: $("inputNamaLaporan").value.trim() || null,
            namaTtd: $("inputNamaTtd").value.trim() || null,
            nipTtd: $("inputNipTtd").value.trim() || null,
            pangkat: $("inputPangkat").value.trim() || null,
            bulanTtd: $("inputBulanTtd").value.trim() || null
        };
    }

    /* ─── 1) analisis + pratinjau ─── */
    btnPreview.addEventListener("click", async function () {
        showError("");
        var pe = periodError();
        if (pe) return showError(pe);
        if (!allFilesChosen()) return showError("Unggah keempat file: pengaduan Tangkar, rekapitulasi Tangkar, pengaduan LAPOR!, dan rekapitulasi LAPOR!.");
        try {
            if (!state.token) {
                loading(true, "Membaca & menghitung data Excel… (file besar dapat memakan waktu)");
                var fd = new FormData();
                var p = periodParams();
                FILE_IDS.forEach(function (id) { fd.append(id, $(id).files[0]); });
                fd.append("bulan", p.bulan);
                var res = await fetch(window.__COMP_ANALYZE_URL__, {
                    method: "POST", headers: { "Accept": "application/json", "X-CSRF-TOKEN": CSRF }, body: fd
                });
                var data = await res.json().catch(function () { return null; });
                if (!res.ok) throw new Error(parseJsonError(res, data));
                state.token = data.token;
                state.mapping = {};
                renderNotes(data);
            }
            loading(true, "Menyusun pratinjau…");
            await refreshPreview(true);
        } catch (e) {
            showError(e.message || "Gagal memproses file.");
        } finally {
            loading(false);
        }
    });

    async function refreshPreview(firstTime) {
        var res = await postJson(window.__COMP_PREVIEW_URL__, baseBody());
        var data = await res.json().catch(function () { return null; });
        if (!res.ok) throw new Error(parseJsonError(res, data));
        state.options = data.options;
        state.unmatched = data.unmatched;
        renderMapping();
        renderPreview(data.preview);
        $("previewPlaceholder").classList.add("d-none");
        $("wordPaperWrap").classList.remove("d-none");
        $("previewStatus").textContent = data.totals.tangkar.total + " pengaduan Tangkar · " + data.totals.lapor.total + " LAPOR!";
        btnDownload.classList.remove("d-none");
    }

    /* ─── ringkasan & peringatan ─── */
    function renderNotes(a) {
        var h = '<div class="wd-summary"><strong>Periode:</strong> ' + esc(a.periode) + '<br><strong>Data terbaca:</strong> Tangkar ' + a.meta.rowsTangkar.toLocaleString("id-ID") +
            " baris (" + a.meta.instansiTangkar + " instansi) · LAPOR! " + a.meta.rowsLapor.toLocaleString("id-ID") +
            " baris (" + a.meta.instansiLapor + " instansi)</div>";
        if (a.warnings && a.warnings.length) {
            h += '<ul class="wd-warn">' + a.warnings.map(function (w) { return "<li>" + esc(w) + "</li>"; }).join("") + "</ul>";
        }
        var box = $("analysisNotes");
        box.innerHTML = h;
        box.classList.remove("d-none");
    }

    /* ─── pemetaan nama instansi LAPOR! → Tangkar ─── */
    function renderMapping() {
        var box = $("mappingPanel");
        if (!state.unmatched.length) { box.classList.add("d-none"); box.innerHTML = ""; return; }
        var opts = '<option value="">— Tampilkan sebagai instansi tersendiri —</option>' + state.options.map(function (o) {
            return '<option value="' + esc(o.key) + '">' + esc(o.name) + "</option>";
        }).join("");
        var h = '<div class="wd-map-title"><i class="fa-solid fa-link me-2"></i>Pemetaan instansi LAPOR! yang namanya berbeda dengan Tangkar</div>' +
            '<div class="wd-map-hint">Pilih pasangannya di Tangkar agar datanya digabung. Jika tidak ada pasangannya, biarkan: instansi tetap tampil di BAB III sebagai instansi tersendiri. Pilihan disimpan otomatis saat laporan diunduh.</div>';
        state.unmatched.forEach(function (u, i) {
            h += '<div class="wd-map-row"><div class="wd-map-name">' + esc(u.name) + ' <span class="wd-map-count">(' + u.total + ' pengaduan)</span>' +
                (u.suggestion && !u.decided ? ' <span class="wd-map-sugg">mirip: ' + esc(u.suggestion.name) + " (" + u.suggestion.score + '%) <button type="button" class="wd-map-use" data-key="' + esc(u.key) + '" data-target="' + esc(u.suggestion.key) + '">pakai</button></span>' : "") + "</div>" +
                '<select class="form-select form-select-sm wd-map-select" data-key="' + esc(u.key) + '">' + opts + "</select></div>";
        });
        h += '<button type="button" class="word-btn-add mt-2" id="btnApplyMapping"><i class="fa-solid fa-rotate"></i> Terapkan pemetaan & perbarui pratinjau</button>';
        box.innerHTML = h;
        box.classList.remove("d-none");
        box.querySelectorAll(".wd-map-select").forEach(function (sel) {
            var k = sel.getAttribute("data-key");
            sel.value = state.mapping[k] != null ? state.mapping[k] : "";
            sel.addEventListener("change", function () { state.mapping[k] = sel.value; });
        });
        box.querySelectorAll(".wd-map-use").forEach(function (btn) {
            btn.addEventListener("click", function () {
                var k = btn.getAttribute("data-key"), t = btn.getAttribute("data-target");
                state.mapping[k] = t;
                var sel = box.querySelector('.wd-map-select[data-key="' + (window.CSS && CSS.escape ? CSS.escape(k) : k) + '"]');
                if (sel) sel.value = t;
            });
        });
        $("btnApplyMapping").addEventListener("click", async function () {
            try { loading(true, "Memperbarui pratinjau…"); await refreshPreview(false); }
            catch (e) { showError(e.message); } finally { loading(false); }
        });
    }

    /* ─── render pratinjau ─── */
    function table(head, rows, cls) {
        return '<table class="wd-tbl ' + (cls || "") + '"><thead><tr>' + head.map(function (x) { return "<th>" + esc(x) + "</th>"; }).join("") +
            "</tr></thead><tbody>" + rows.map(function (r) {
                return "<tr>" + r.map(function (c, i) { return '<td class="' + (i > 1 || typeof c === "number" ? "num" : "") + '">' + esc(c) + "</td>"; }).join("") + "</tr>";
            }).join("") + "</tbody></table>";
    }
    function catBlock(b) {
        if (!b.cats.length) return "<p>" + esc(b.narasi) + "</p>";
        var rows = b.cats.map(function (c) { return [c[0], c[1]]; });
        rows.push(["TOTAL PENGADUAN", b.total]);
        return "<p>" + esc(b.narasi) + "<strong>" + esc(b.bold) + "</strong>" + esc(b.akhir) + "</p>" +
            '<table class="wd-tbl wd-cat"><thead><tr><th>KATEGORI</th><th>JUMLAH</th></tr></thead><tbody>' +
            rows.map(function (r, i) { return '<tr class="' + (i === rows.length - 1 ? "tot" : "") + '"><td>' + esc(r[0]) + '</td><td class="num">' + esc(r[1]) + "</td></tr>"; }).join("") +
            "</tbody></table>";
    }
    function renderPreview(pv) {
        var per = pv.periode, h = "";
        h += '<div class="wd-page-head">PENGADUAN PELAYANAN PUBLIK PEMERINTAH KABUPATEN KARAWANG<span>' + esc(per.header) + "</span></div>";
        h += '<h3 class="wd-h">BAB I<br>PENDAHULUAN</h3><p class="wd-muted">(Narasi pendahuluan tetap sesuai template)</p>';
        h += "<p>Laporan rekapitulasi pengaduan Tangkar dan SP4N Lapor " + esc(per.narasi) + " sebagai berikut:</p><ol>";
        var ti = 0;
        pv.bab1.items.forEach(function (it) {
            h += "<li>" + esc(it) + "</li>";
            if (/menunggu tindak lanjut|dalam proses tindak lanjut/.test(it) && /sejumlah/.test(it) && pv.bab1.tables[ti]) {
                var t = pv.bab1.tables[ti++];
                h += '<p class="wd-cap">' + esc(t.title) + "</p>" +
                    table(["No", "OPD", t.col], t.rows.map(function (r, i) { return [i + 1, r[0], r[1]]; }).concat([["", "TOTAL JUMLAH PENGADUAN", t.total]]));
            }
        });
        h += "</ol>";
        h += '<h3 class="wd-h">BAB II<br>REKAPITULASI PENGADUAN<br>' + esc(per.label) + "</h3>";
        h += "<p><strong>Aplikasi Tangkar — 10 besar</strong></p><ul>" + pv.bab2.tangkar.map(function (x) { return "<li>" + esc(x) + "</li>"; }).join("") + "</ul>";
        h += "<p><strong>SP4N Lapor! — 10 besar</strong></p><ul>" + pv.bab2.lapor.map(function (x) { return "<li>" + esc(x) + "</li>"; }).join("") + "</ul>";
        h += '<h3 class="wd-h">BAB III<br>RINCIAN PENGADUAN PER INSTANSI<br>' + esc(per.label) + "</h3>";
        pv.bab3.forEach(function (b) {
            h += '<div class="wd-inst"><div class="wd-inst-title">3.' + b.no + " " + esc(b.name) + "</div>" +
                '<div class="wd-sub">3.' + b.no + ".1 PENGADUAN MELALUI APLIKASI TANGKAR</div>" + catBlock(b.tangkar) +
                '<div class="wd-sub">3.' + b.no + ".2 PENGADUAN MELALUI SP4N LAPOR!</div>" +
                (b.lapor ? catBlock(b.lapor) : "<p>Tidak ada pengaduan melalui SP4N LAPOR!</p>") + "</div>";
        });
        var L = pv.lampiran;
        h += '<h3 class="wd-h">LAMPIRAN<br>REKAPITULASI PENGADUAN TANGKAR<br>' + esc(per.lampiran) + "</h3>" +
            table(["No", "OPD", "Total", "Menunggu", "Proses", "Selesai", "%"], L.tangkar.map(function (r, i) { return [i + 1].concat(r); })
                .concat([["", "TOTAL KESELURUHAN"].concat(L.totalTangkar)]));
        h += '<h3 class="wd-h">LAMPIRAN<br>REKAPITULASI PENGADUAN SP4N LAPOR!<br>' + esc(per.lampiran) + "</h3>" +
            table(["No", "OPD", "Total", "Menunggu", "Proses", "Selesai"].concat(L.hasPctLapor ? ["%"] : []), L.lapor.map(function (r, i) { return [i + 1].concat(r); })
                .concat([["", "TOTAL KESELURUHAN"].concat(L.totalLapor)]));
        $("wordPreviewPages").innerHTML = h;
    }

    /* ─── 2) unduh .docx ─── */
    btnDownload.addEventListener("click", async function () {
        showError("");
        if (!state.token) return showError("Lakukan analisis & pratinjau terlebih dahulu.");
        if (!$("inputNamaLaporan").value.trim()) return showError("Isi Nama Laporan.");
        try {
            loading(true, "Membuat file Word…");
            var res = await postJson(window.__COMP_DOWNLOAD_WORD_URL__, baseBody());
            if (!res.ok) {
                var data = await res.json().catch(function () { return null; });
                throw new Error(parseJsonError(res, data));
            }
            var cd = res.headers.get("Content-Disposition") || "";
            var m = /filename="?([^";]+)"?/i.exec(cd);
            var blob = await res.blob();
            var a = document.createElement("a");
            a.href = URL.createObjectURL(blob);
            a.download = m ? m[1] : "Laporan-Pengaduan.docx";
            document.body.appendChild(a); a.click(); a.remove();
            setTimeout(function () { URL.revokeObjectURL(a.href); }, 5000);
            if (window.Swal) {
                Swal.fire({ icon: "success", title: "Laporan dibuat", text: "File Word berhasil diunduh.", confirmButtonText: "OK" });
            }
        } catch (e) {
            showError(e.message || "Gagal membuat laporan.");
        } finally {
            loading(false);
        }
    });

})();
