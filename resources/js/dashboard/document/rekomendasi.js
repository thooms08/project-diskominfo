(function () {
    "use strict";
    if (!document.getElementById("formRekomendasi")) return;
    var SHEET_H = 791;
    var PAD_TOP = 13;
    var PAD_BOT = 56;
    var CONTENT_H = SHEET_H - PAD_TOP - PAD_BOT;

    function esc(s) {
        return String(s)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;");
    }

    var BULAN_ID = [
        "Januari","Februari","Maret","April","Mei","Juni",
        "Juli","Agustus","September","Oktober","November","Desember"
    ];
    var HARI_ID = [
        "Minggu","Senin","Selasa","Rabu","Kamis","Jumat","Sabtu"
    ];

    function formatTanggalSurat(val) {
        if (!val) return "Belum diisi";
        var parts = val.split("-");
        if (parts.length !== 3) return "Belum diisi";
        var d = parseInt(parts[2], 10);
        var m = parseInt(parts[1], 10) - 1;
        var y = parseInt(parts[0], 10);
        return d + " " + BULAN_ID[m] + " " + y;
    }

    function formatPeriodeSurat(val) {
        if (!val) return "...";
        var parts = val.split("-");
        if (parts.length !== 3) return "...";
        var d = parseInt(parts[2], 10);
        var m = parseInt(parts[1], 10) - 1;
        var y = parseInt(parts[0], 10);
        var date = new Date(y, m, d);
        var hari = HARI_ID[date.getDay()];
        return hari + ", " + d + " " + BULAN_ID[m] + " " + y;
    }

    function updateMeasure() {
        var nomor = document.getElementById("reference_number");
        var elNomor = document.getElementById("prevNomor");
        if (elNomor) {
            var v = nomor ? nomor.value.trim() : "";
            elNomor.textContent = v || "Belum diisi";
            elNomor.className = v ? "" : "ph";
        }
        var dateEl = document.getElementById("letter_date");
        var elTanggal = document.getElementById("prevTanggal");
        var elPeriode = document.getElementById("prevPeriode");
        if (dateEl) {
            var dv = dateEl.value.trim();
            if (elTanggal) elTanggal.textContent = formatTanggalSurat(dv);
            if (elPeriode) elPeriode.textContent = formatPeriodeSurat(dv);
        }
        var prevDears = document.getElementById("prevDears");
        if (prevDears) {
            var dearInputs = document.querySelectorAll(".dear-input");
            var rows = Array.from(dearInputs).map(function (el, i) {
                var name = el.value.trim();
                return (
                    "<tr>" +
                    '<td class="td-yth">' +
                    (i === 0 ? "Yth." : "") +
                    "</td>" +
                    '<td class="td-no">' +
                    (i + 1) +
                    ".</td>" +
                    "<td>" +
                    (name ? esc(name) : '<span class="ph">-</span>') +
                    "</td>" +
                    "</tr>"
                );
            });
            prevDears.innerHTML = rows.join("");
        }
        var domEl = document.getElementById("domination");
        var prevDom = document.getElementById("prevDominasi");
        if (prevDom) {
            var dv = domEl ? domEl.value.trim() : "";
            prevDom.textContent = dv || "...";
            prevDom.className = dv ? "" : "ph";
        }
        var tbody = document.getElementById("prevIsuTable");
        if (tbody) {
            tbody.innerHTML = "";
            document.querySelectorAll(".isu-item").forEach(function (card, i) {
                var cat = (
                    card.querySelector(".isu-category")?.value || ""
                ).trim();
                var topic = (
                    card.querySelector(".isu-topic")?.value || ""
                ).trim();
                var compl = (
                    card.querySelector(".isu-complaints")?.value || ""
                ).trim();
                var source = (
                    card.querySelector(".isu-source")?.value || ""
                ).trim();
                var agencyInputs = Array.from(
                    card.querySelectorAll(".instansi-input"),
                );
                var agencies = agencyInputs
                    .map(function (e) {
                        return e.value.trim();
                    })
                    .filter(Boolean);
                var agencyHtml = agencies.length
                    ? agencies
                          .map(function (a, ai) {
                              return (
                                  '<div class="agency-list-item">' +
                                  (ai + 1) +
                                  ". " +
                                  esc(a) +
                                  "</div>"
                              );
                          })
                          .join("")
                    : '<span class="ph">-</span>';
                var tr = document.createElement("tr");
                tr.innerHTML =
                    "<td>" +
                    (i + 1) +
                    "</td>" +
                    "<td>" +
                    (cat ? esc(cat) : '<span class="ph">-</span>') +
                    "</td>" +
                    '<td class="col-topik">' +
                    (topic ? esc(topic) : '<span class="ph">-</span>') +
                    "</td>" +
                    "<td>" +
                    (compl ? esc(compl) : '<span class="ph">-</span>') +
                    "</td>" +
                    "<td>" +
                    (source ? esc(source) : '<span class="ph">-</span>') +
                    "</td>" +
                    '<td class="col-instansi">' +
                    agencyHtml +
                    "</td>";
                tbody.appendChild(tr);
            });
        }
        var rekkomList = document.getElementById("prevRekkom");
        if (rekkomList) {
            var rekkomInputs = document.querySelectorAll(".rekkom-input");
            var items = Array.from(rekkomInputs).map(function (el) {
                var v = el.value.trim();
                return (
                    '<li class="' +
                    (v ? "" : "ph") +
                    '">' +
                    (v ? esc(v) : "Belum diisi...") +
                    "</li>"
                );
            });
            rekkomList.innerHTML = items.length
                ? items.join("")
                : '<li class="ph">Belum diisi...</li>';
        }
        var concEl = document.getElementById("conclusion");
        var prevConc = document.getElementById("prevConclusion");
        if (prevConc) {
            var cv = concEl ? concEl.value.trim() : "";
            prevConc.textContent = cv || "Belum diisi...";
            prevConc.className = cv ? "text-conclusion" : "ph text-conclusion";
        }
    }

    function getPageOffsets() {
        var measure = document.getElementById("paperMeasure");
        if (!measure) return [0];
        var totalH = measure.scrollHeight;
        if (totalH <= CONTENT_H) return [0];
        var selectors = "tr, p, li, .surat-title, .ttd-wrap, .footer-qr";
        var breakElems = measure.querySelectorAll(selectors);
        var measureRect = measure.getBoundingClientRect();
        var offsets = [0],
            currentY = 0;
        while (currentY + CONTENT_H < totalH - 5) {
            var targetY = currentY + CONTENT_H,
                breakY = targetY;
            for (var i = 0; i < breakElems.length; i++) {
                var el = breakElems[i];
                var rect = el.getBoundingClientRect();
                var elTop = rect.top - measureRect.top;
                var elBot = rect.bottom - measureRect.top;
                if (
                    elTop > currentY + 10 &&
                    elTop < targetY &&
                    elBot > targetY
                ) {
                    if (el.tagName === "TR") {
                        var isFirst =
                            el.parentElement &&
                            el.parentElement.tagName === "TBODY" &&
                            !el.previousElementSibling;
                        if (isFirst) {
                            var tbl = el.closest("table");
                            if (tbl)
                                elTop =
                                    tbl.getBoundingClientRect().top -
                                    measureRect.top;
                        }
                    }
                    breakY = elTop;
                    break;
                }
            }
            if (breakY <= currentY) breakY = targetY;
            offsets.push(breakY);
            currentY = breakY;
        }
        return offsets;
    }

    function renderPages() {
        updateMeasure();
        var measure = document.getElementById("paperMeasure");
        var container = document.getElementById("previewPages");
        if (!measure || !container) return;
        void measure.offsetHeight;
        var offsets = getPageOffsets();
        var numPages = offsets.length;
        container.innerHTML = "";
        for (var p = 0; p < numPages; p++) {
            var label = document.createElement("div");
            label.className = "preview-page-label";
            label.textContent = "Halaman " + (p + 1) + " dari " + numPages;
            container.appendChild(label);
            var sheet = document.createElement("div");
            sheet.className = "preview-sheet";
            sheet.style.height = SHEET_H + "px";
            var viewport = document.createElement("div");
            viewport.className = "preview-sheet-viewport";
            var pageH =
                p < numPages - 1 ? offsets[p + 1] - offsets[p] : CONTENT_H;
            viewport.style.height = pageH + "px";
            var inner = measure.cloneNode(true);
            inner.removeAttribute("id");
            inner.querySelectorAll("[id]").forEach(function (e) {
                e.removeAttribute("id");
            });
            inner.className = "preview-sheet-content";
            inner.style.cssText =
                "position:absolute;top:" +
                -offsets[p] +
                "px;left:0;width:100%;pointer-events:none;";
            viewport.appendChild(inner);
            sheet.appendChild(viewport);
            container.appendChild(sheet);
        }
    }
    var renderTimer;
    function scheduleRender() {
        clearTimeout(renderTimer);
        renderTimer = setTimeout(renderPages, 150);
    }

    function renumberDears() {
        document.querySelectorAll(".dear-item").forEach(function (card, i) {
            card.querySelector(".form-label").textContent =
                "Penerima ke-" + (i + 1);
            var btnRemove = card.querySelector(".btn-remove-item");
            if (btnRemove)
                btnRemove.classList.toggle(
                    "d-none",
                    document.querySelectorAll(".dear-item").length <= 1,
                );
        });
    }

    document.querySelectorAll(".dear-input").forEach(function (el) {
        el.addEventListener("input", scheduleRender);
    });

    document
        .getElementById("btnTambahDear")
        .addEventListener("click", function () {
            var c = document.getElementById("dearContainer");
            var div = document.createElement("div");
            div.className = "item-card dear-item";
            div.innerHTML =
                '<label class="form-label fw-semibold text-dark" style="font-size:.88rem;">Penerima ke-' +
                (c.querySelectorAll(".dear-item").length + 1) +
                "</label>" +
                '<input type="text" class="form-control dear-input" name="dears[]" placeholder="Contoh: Kepala Dinas Kominfo Karawang">' +
                '<button type="button" class="btn btn-sm btn-outline-danger border-0 btn-remove-item"><i class="fa-solid fa-xmark fs-6"></i></button>';
            c.appendChild(div);
            div.querySelector(".dear-input").addEventListener(
                "input",
                scheduleRender,
            );
            div.querySelector(".btn-remove-item").addEventListener(
                "click",
                function () {
                    div.remove();
                    renumberDears();
                    scheduleRender();
                },
            );
            renumberDears();
            scheduleRender();
        });

    document
        .querySelectorAll(".dear-item .btn-remove-item")
        .forEach(function (btn) {
            btn.addEventListener("click", function () {
                btn.closest(".dear-item").remove();
                renumberDears();
                scheduleRender();
            });
        });

    var sources = [
        "instagram",
        "facebook",
        "tiktok",
        "youtube",
        "X",
        "linkind",
        "threads",
    ];
    var slabels = [
        "Instagram",
        "Facebook",
        "TikTok",
        "YouTube",
        "X (Twitter)",
        "LinkedIn",
        "Threads",
    ];

    function renumberIsus() {
        document.querySelectorAll(".isu-item").forEach(function (card, i) {
            card.querySelector(".fw-bold.text-dark").textContent =
                "Isu ke-" + (i + 1);
            var btnRemove = card.querySelector(".btn-remove-isu");
            if (btnRemove)
                btnRemove.classList.toggle(
                    "d-none",
                    document.querySelectorAll(".isu-item").length <= 1,
                );
            card.querySelector(".isu-category").name =
                "issues[" + i + "][category]";
            card.querySelector(".isu-topic").name =
                "issues[" + i + "][main_topic]";
            card.querySelector(".isu-complaints").name =
                "issues[" + i + "][number_of_complaints]";
            card.querySelector(".isu-source").name =
                "issues[" + i + "][source]";
            card.querySelectorAll(".instansi-input").forEach(function (inp) {
                inp.name = "issues[" + i + "][r_instations][]";
            });
        });
    }

    function bindIsuEvents(card) {
        card.querySelector(".btn-remove-isu").addEventListener(
            "click",
            function () {
                card.remove();
                renumberIsus();
                scheduleRender();
            },
        );
        card.querySelectorAll(
            ".isu-category,.isu-topic,.isu-complaints,.isu-source,.instansi-input",
        ).forEach(function (el) {
            el.addEventListener("input", scheduleRender);
            el.addEventListener("change", scheduleRender);
        });
        card.querySelector(".btn-tambah-instansi").addEventListener(
            "click",
            function () {
                var cont = card.querySelector(".instansi-container");
                var idx = Array.from(
                    document.querySelectorAll(".isu-item"),
                ).indexOf(card);
                var item = document.createElement("div");
                item.className = "d-flex gap-2 mb-2 instansi-item";
                item.innerHTML =
                    '<input type="text" class="form-control instansi-input" name="issues[' +
                    idx +
                    '][r_instations][]" placeholder="Nama instansi terkait">' +
                    '<button type="button" class="btn btn-outline-danger btn-remove-instansi" style="flex-shrink:0;"><i class="fa-solid fa-xmark"></i></button>';
                cont.appendChild(item);
                item.querySelector(".instansi-input").addEventListener(
                    "input",
                    scheduleRender,
                );
                item.querySelector(".btn-remove-instansi").addEventListener(
                    "click",
                    function () {
                        item.remove();
                        renumberIsus();
                        scheduleRender();
                    },
                );
                renumberIsus();
            },
        );
        card.querySelectorAll(".btn-remove-instansi").forEach(function (btn) {
            btn.addEventListener("click", function () {
                btn.closest(".instansi-item").remove();
                renumberIsus();
                scheduleRender();
            });
        });
    }

    document.querySelectorAll(".isu-item").forEach(bindIsuEvents);

    document
        .getElementById("btnTambahIsu")
        .addEventListener("click", function () {
            var c = document.getElementById("isuContainer");
            var idx = c.querySelectorAll(".isu-item").length;
            var sourceOptions = sources
                .map(function (sv, si) {
                    return (
                        '<option value="' +
                        sv +
                        '">' +
                        slabels[si] +
                        "</option>"
                    );
                })
                .join("");
            var div = document.createElement("div");
            div.className = "item-card isu-item";
            div.innerHTML =
                '<div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">' +
                '<span class="fw-bold text-dark" style="font-size:.95rem;">Isu ke-' +
                (idx + 1) +
                "</span>" +
                '<button type="button" class="btn btn-sm btn-outline-danger border-0 btn-remove-isu"><i class="fa-solid fa-xmark fs-6"></i></button>' +
                "</div>" +
                '<div class="row g-3 mb-3">' +
                '<div class="col-12"><label class="form-label fw-semibold text-dark" style="font-size:.85rem;">Kategori Isu <span class="text-danger">*</span></label>' +
                '<input type="text" class="form-control isu-category" name="issues[' +
                idx +
                '][category]" placeholder="Contoh: Infrastruktur"></div>' +
                '<div class="col-12"><label class="form-label fw-semibold text-dark" style="font-size:.85rem;">Topik Utama <span class="text-danger">*</span></label>' +
                '<textarea class="form-control isu-topic" name="issues[' +
                idx +
                '][main_topic]" rows="4" placeholder="Deskripsikan topik utama isu..."></textarea></div>' +
                '<div class="col-sm-6"><label class="form-label fw-semibold text-dark" style="font-size:.85rem;">Jumlah Aduan <span class="text-danger">*</span></label>' +
                '<input type="number" class="form-control isu-complaints" name="issues[' +
                idx +
                '][number_of_complaints]" value="1" min="1"></div>' +
                '<div class="col-sm-6"><label class="form-label fw-semibold text-dark" style="font-size:.85rem;">Sumber <span class="text-danger">*</span></label>' +
                '<select class="form-select isu-source" name="issues[' +
                idx +
                '][source]">' +
                sourceOptions +
                "</select></div>" +
                "</div>" +
                '<div class="mt-2 p-3 bg-white rounded-3 border">' +
                '<div class="d-flex align-items-center justify-content-between mb-2">' +
                '<label class="form-label fw-semibold text-dark mb-0" style="font-size:.85rem;">Instansi Terkait <span class="text-danger">*</span></label>' +
                '<button type="button" class="btn btn-outline-secondary btn-sm btn-tambah-instansi"><i class="fa-solid fa-plus"></i> Instansi</button>' +
                "</div>" +
                '<div class="instansi-container">' +
                '<div class="d-flex gap-2 mb-2 instansi-item">' +
                '<input type="text" class="form-control instansi-input" name="issues[' +
                idx +
                '][r_instations][]" placeholder="Nama instansi terkait">' +
                '<button type="button" class="btn btn-outline-danger btn-remove-instansi d-none" style="flex-shrink:0;"><i class="fa-solid fa-xmark"></i></button>' +
                "</div>" +
                "</div>" +
                "</div>";
            c.appendChild(div);
            bindIsuEvents(div);
            renumberIsus();
            scheduleRender();
        });

    function renumberRekkoms() {
        document.querySelectorAll(".rekkom-item").forEach(function (card, i) {
            card.querySelector(".form-label").textContent =
                "Butir ke-" + (i + 1);
            var btn = card.querySelector(".btn-remove-item");
            if (btn)
                btn.classList.toggle(
                    "d-none",
                    document.querySelectorAll(".rekkom-item").length <= 1,
                );
        });
    }

    document.querySelectorAll(".rekkom-input").forEach(function (el) {
        el.addEventListener("input", scheduleRender);
    });

    document
        .getElementById("btnTambahRekkom")
        .addEventListener("click", function () {
            var c = document.getElementById("rekkomContainer");
            var div = document.createElement("div");
            div.className = "item-card rekkom-item";
            div.innerHTML =
                '<label class="form-label fw-semibold text-dark" style="font-size:.88rem;">Butir ke-' +
                (c.querySelectorAll(".rekkom-item").length + 1) +
                "</label>" +
                '<textarea class="form-control rekkom-input" name="comunications[]" rows="4" placeholder="Isi rekomendasi komunikasi..."></textarea>' +
                '<button type="button" class="btn btn-sm btn-outline-danger border-0 btn-remove-item"><i class="fa-solid fa-xmark fs-6"></i></button>';
            c.appendChild(div);
            div.querySelector(".rekkom-input").addEventListener(
                "input",
                scheduleRender,
            );
            div.querySelector(".btn-remove-item").addEventListener(
                "click",
                function () {
                    div.remove();
                    renumberRekkoms();
                    scheduleRender();
                },
            );
            renumberRekkoms();
            scheduleRender();
        });

    document
        .querySelectorAll(".rekkom-item .btn-remove-item")
        .forEach(function (btn) {
            btn.addEventListener("click", function () {
                btn.closest(".rekkom-item").remove();
                renumberRekkoms();
                scheduleRender();
            });
        });
    var fieldIds = ["reference_number", "domination", "conclusion"];
    fieldIds.forEach(function (id) {
        var el = document.getElementById(id);
        if (el) el.addEventListener("input", scheduleRender);
    });
    var dateInput = document.getElementById("letter_date");
    if (dateInput) dateInput.addEventListener("change", scheduleRender);
    var modalEl = document.getElementById("modalSimpan");
    var bsModal = new bootstrap.Modal(modalEl);
    var form = document.getElementById("formRekomendasi");
    var indexUrl = window.__KOBIK_INDEX_URL__ || "/";

    document
        .getElementById("btnOpenModal")
        .addEventListener("click", function () {
            bsModal.show();
        });

    function submitViaAjax(action) {
        document.getElementById("formAction").value = action;
        bsModal.hide();
        var formData = new FormData(form);
        var btnSimpan = document.getElementById("btnSimpanSaja");
        var btnCetak = document.getElementById("btnCetakSurat");
        var btnOpen = document.getElementById("btnOpenModal");
        btnSimpan.disabled = true;
        btnCetak.disabled = true;
        btnOpen.disabled = true;
        fetch(form.action, {
            method: "POST",
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                Accept: "application/json",
            },
            body: formData,
        })
            .then(function (res) {
                return res.json();
            })
            .then(function (data) {
                if (!data.success) {
                    var msg = data.message || "Terjadi kesalahan.";
                    if (data.errors)
                        msg = Object.values(data.errors).flat().join("\n");
                    Swal.fire({ icon: "error", title: "Gagal", text: msg });
                    btnSimpan.disabled = false;
                    btnCetak.disabled = false;
                    btnOpen.disabled = false;
                    return;
                }
                window.__formSubmitting = true;
                Swal.fire({
                    icon: "success",
                    title: "Berhasil!",
                    text: data.message,
                    timer: 1800,
                    timerProgressBar: true,
                    showConfirmButton: false,
                }).then(function () {
                    if (action === "print" && data.download_url)
                        window.open(data.download_url, "_blank");
                    window.location.href = data.edit_url || indexUrl;
                });
            })
            .catch(function () {
                Swal.fire({
                    icon: "error",
                    title: "Gagal",
                    text: "Terjadi kesalahan jaringan.",
                });
                btnSimpan.disabled = false;
                btnCetak.disabled = false;
                btnOpen.disabled = false;
            });
    }

    document
        .getElementById("btnSimpanSaja")
        .addEventListener("click", function () {
            submitViaAjax("save");
        });
    document
        .getElementById("btnCetakSurat")
        .addEventListener("click", function () {
            submitViaAjax("print");
        });
    if (document.readyState === "complete") {
        renderPages();
    } else {
        window.addEventListener("load", renderPages);
    }
    window.addEventListener("resize", function () {
        clearTimeout(renderTimer);
        renderTimer = setTimeout(renderPages, 300);
    });

    (function () {
        var formSubmitting = false;

        function getFormSnapshot() {
            var data = [];
            form.querySelectorAll("input, textarea, select").forEach(
                function (el) {
                    if (el.type === "hidden") return;
                    data.push(el.value);
                },
            );
            return data.join("||");
        }
        var snapshotAwal = "";
        window.addEventListener("load", function () {
            setTimeout(function () {
                snapshotAwal = getFormSnapshot();
            }, 500);
        });

        function formDirty() {
            return snapshotAwal !== "" && getFormSnapshot() !== snapshotAwal;
        }
        form.addEventListener("submit", function () {
            formSubmitting = true;
        });
        window.addEventListener("beforeunload", function (e) {
            if (formDirty() && !formSubmitting && !window.__formSubmitting) {
                e.preventDefault();
                e.returnValue = "";
            }
        });
        var backLink = document.querySelector(".back-link");
        if (backLink) {
            // Pasang data-no-loader saat form kotor agar loading.js tidak intercept
            function syncBackLinkLoader() {
                if (formDirty()) {
                    backLink.setAttribute("data-no-loader", "");
                } else {
                    backLink.removeAttribute("data-no-loader");
                }
            }
            document.addEventListener("input", syncBackLinkLoader);
            document.addEventListener("change", syncBackLinkLoader);

            backLink.addEventListener("click", function (e) {
                if (!formDirty()) return;
                e.preventDefault();
                var tujuan = backLink.getAttribute("href");
                if (typeof Swal !== "undefined") {
                    Swal.fire({
                        title: "Tinggalkan halaman?",
                        html: "Data yang sudah diinput <strong>akan hilang</strong> karena belum disimpan.",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#dc2626",
                        cancelButtonColor: "#64748b",
                        confirmButtonText: "Ya, Tinggalkan",
                        cancelButtonText: "Tetap di Sini",
                        reverseButtons: true,
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            window.__formSubmitting = true;
                            backLink.removeAttribute("data-no-loader");
                            window.location.href = tujuan;
                        }
                    });
                } else {
                    if (
                        confirm(
                            "Data belum disimpan. Yakin meninggalkan halaman?",
                        )
                    ) {
                        window.__formSubmitting = true;
                        backLink.removeAttribute("data-no-loader");
                        window.location.href = tujuan;
                    }
                }
            });
        }
    })();
})();
