/**
 * loading.js — Page Transition Loader (Material Design 3)
 *
 * Cara kerja:
 * - Overlay muncul saat user klik link/submit form (navigasi dimulai)
 * - Progress bar bergerak secara dinamis: fase awal cepat, lalu melambat
 *   sambil menunggu respons server, lalu sprint 100% saat DOM selesai
 * - Durasi estimasi diambil dari Navigation Timing API (berdasarkan
 *   waktu load halaman sebelumnya), sehingga bersifat adaptif
 * - Tidak muncul untuk link eksternal, anchor (#), download, atau target _blank
 */
(function () {
    "use strict";

    /* ══════════════════════════════════════
       KONFIGURASI
    ══════════════════════════════════════ */
    var CONFIG = {
        // Estimasi durasi default jika belum ada data Navigation Timing (ms)
        defaultDuration: 800,
        // Minimum durasi agar bar tidak langsung sprint (ms)
        minDuration: 400,
        // Maximum estimasi durasi (ms) — mencegah bar terlalu lambat
        maxDuration: 4000,
        // Fase 1: bar jalan sampai 70% selama estimasi * ratioFast
        ratioFast: 0.6,
        // Fase 2: bar "nunggu" di ~85% sampai halaman benar-benar selesai
        stallAt: 85,
        // Delay sebelum hide agar transisi fade out terlihat (ms)
        hideDelay: 220,
        // Tidak tampilkan loader untuk navigasi < threshold ini (ms)
        // 0 = selalu tampil
        skipThreshold: 0,
    };

    /* ══════════════════════════════════════
       BUAT ELEMEN OVERLAY
    ══════════════════════════════════════ */
    var overlay, bar, spinnerEl, labelEl;

    function buildOverlay() {
        if (document.getElementById("sipendo-loader")) return;

        /* ── Style ── */
        var style = document.createElement("style");
        style.id = "sipendo-loader-style";
        style.textContent = [
            /* Overlay */
            "#sipendo-loader{",
            "  position:fixed;inset:0;",
            "  background:rgba(247,249,252,0.88);",
            "  backdrop-filter:blur(3px);-webkit-backdrop-filter:blur(3px);",
            "  z-index:99999;",
            "  display:flex;flex-direction:column;",
            "  align-items:center;justify-content:center;gap:18px;",
            "  opacity:0;pointer-events:none;",
            "  transition:opacity 0.18s ease;",
            "}",
            "#sipendo-loader.visible{opacity:1;pointer-events:auto;}",
            "#sipendo-loader.hiding{opacity:0;}",

            /* Progress bar track (top edge halaman) */
            "#sipendo-loader-track{",
            "  position:fixed;top:0;left:0;right:0;height:3px;",
            "  background:rgba(26,110,232,0.15);",
            "  z-index:100000;overflow:hidden;",
            "}",
            "#sipendo-loader-bar{",
            "  height:100%;",
            "  background:linear-gradient(90deg,#1a6ee8 0%,#5b9bff 100%);",
            "  width:0%;",
            "  transition:width 0.3s cubic-bezier(0.4,0,0.2,1);",
            "  border-radius:0 3px 3px 0;",
            "  box-shadow:0 0 8px rgba(26,110,232,0.6);",
            "}",

            /* M3 Circular spinner */
            "#sipendo-loader-spinner{",
            "  width:44px;height:44px;",
            "  border-radius:50%;",
            "  border:3.5px solid rgba(26,110,232,0.18);",
            "  border-top-color:#1a6ee8;",
            "  animation:sipendo-spin 0.75s linear infinite;",
            "}",
            "@keyframes sipendo-spin{to{transform:rotate(360deg)}}",

            /* Label */
            "#sipendo-loader-label{",
            "  font-family:'Roboto',sans-serif;",
            "  font-size:0.82rem;font-weight:500;",
            "  color:#43474e;letter-spacing:0.2px;",
            "}",
        ].join("");
        document.head.appendChild(style);

        /* ── Track + bar ── */
        var track = document.createElement("div");
        track.id = "sipendo-loader-track";
        bar = document.createElement("div");
        bar.id = "sipendo-loader-bar";
        track.appendChild(bar);
        document.body.appendChild(track);

        /* ── Overlay ── */
        overlay = document.createElement("div");
        overlay.id = "sipendo-loader";

        spinnerEl = document.createElement("div");
        spinnerEl.id = "sipendo-loader-spinner";

        labelEl = document.createElement("p");
        labelEl.id = "sipendo-loader-label";
        labelEl.textContent = "Memuat halaman...";

        overlay.appendChild(spinnerEl);
        overlay.appendChild(labelEl);
        document.body.appendChild(overlay);
    }

    /* ══════════════════════════════════════
       ESTIMASI DURASI (Navigation Timing)
    ══════════════════════════════════════ */
    function estimateDuration() {
        try {
            var perf = performance.getEntriesByType
                ? performance.getEntriesByType("navigation")[0]
                : performance.timing
                  ? {
                        loadEventEnd: performance.timing.loadEventEnd,
                        navigationStart: performance.timing.navigationStart,
                    }
                  : null;

            if (!perf) return CONFIG.defaultDuration;

            var loadEnd =
                perf.loadEventEnd ||
                (perf.navigationStart
                    ? performance.timing.loadEventEnd -
                      performance.timing.navigationStart
                    : 0);

            if (loadEnd <= 0) return CONFIG.defaultDuration;

            // Gunakan 110% dari durasi sebelumnya sebagai estimasi
            var est = Math.round(loadEnd * 1.1);
            return Math.max(
                CONFIG.minDuration,
                Math.min(CONFIG.maxDuration, est),
            );
        } catch (e) {
            return CONFIG.defaultDuration;
        }
    }

    /* ══════════════════════════════════════
       STATE
    ══════════════════════════════════════ */
    var isVisible = false;
    var rafId = null;
    var startTime = null;
    var duration = CONFIG.defaultDuration;
    var currentWidth = 0;
    var stalled = false; // true saat bar sudah di stallAt, menunggu load

    /* ══════════════════════════════════════
       SHOW / HIDE
    ══════════════════════════════════════ */
    function show(msg) {
        if (isVisible) return;
        isVisible = true;
        stalled = false;
        currentWidth = 0;
        duration = estimateDuration();
        startTime = performance.now();

        buildOverlay();

        if (labelEl) labelEl.textContent = msg || "Memuat halaman...";
        setBar(0);

        // Trigger reflow sebelum tambah class visible
        overlay.offsetHeight; // eslint-disable-line no-unused-expressions
        overlay.classList.remove("hiding");
        overlay.classList.add("visible");

        animateProgress();
    }

    function hide() {
        if (!isVisible) return;
        isVisible = false;
        stalled = false;

        cancelAnimationFrame(rafId);

        // Sprint bar ke 100%
        setBar(100);

        setTimeout(function () {
            if (overlay) {
                overlay.classList.remove("visible");
                overlay.classList.add("hiding");
            }
            // Reset bar setelah fade selesai
            setTimeout(function () {
                if (overlay) overlay.classList.remove("hiding");
                setBar(0);
                currentWidth = 0;
            }, CONFIG.hideDelay + 50);
        }, CONFIG.hideDelay);
    }

    function setBar(pct) {
        if (bar) bar.style.width = Math.min(100, pct) + "%";
        currentWidth = pct;
    }

    /* ══════════════════════════════════════
       ANIMASI PROGRESS ADAPTIF
       Fase 1: 0% → 70%  selama (duration * ratioFast)
       Fase 2: 70% → stallAt%  melambat
       Fase 3: stall di stallAt sampai hide() dipanggil
    ══════════════════════════════════════ */
    function animateProgress() {
        rafId = requestAnimationFrame(function tick() {
            if (!isVisible) return;

            var elapsed = performance.now() - startTime;

            // Fase 1 — linear cepat sampai 70%
            var phase1Duration = duration * CONFIG.ratioFast;
            var targetPct;

            if (elapsed <= phase1Duration) {
                targetPct = (elapsed / phase1Duration) * 70;
            } else {
                // Fase 2 — easing melambat sampai stallAt
                var phase2Elapsed = elapsed - phase1Duration;
                var phase2Duration = duration * (1 - CONFIG.ratioFast);
                var t = Math.min(phase2Elapsed / phase2Duration, 1);
                // easeOutQuart
                var ease = 1 - Math.pow(1 - t, 4);
                targetPct = 70 + ease * (CONFIG.stallAt - 70);
            }

            if (targetPct >= CONFIG.stallAt) {
                // Stall — tahan di stallAt sampai halaman selesai
                setBar(CONFIG.stallAt);
                stalled = true;
                return; // stop RAF, hide() akan sprint ke 100%
            }

            setBar(targetPct);
            rafId = requestAnimationFrame(tick);
        });
    }

    /* ══════════════════════════════════════
       DETEKSI NAVIGASI — klik link
    ══════════════════════════════════════ */
    function shouldIntercept(anchor) {
        if (!anchor) return false;
        var href = anchor.getAttribute("href") || "";

        // Lewati anchor, javascript:, mailto:, tel:, kosong
        if (
            !href ||
            href.startsWith("#") ||
            href.startsWith("javascript:") ||
            href.startsWith("mailto:") ||
            href.startsWith("tel:")
        )
            return false;

        // Lewati eksternal (beda origin)
        try {
            var url = new URL(href, window.location.href);
            if (url.origin !== window.location.origin) return false;
        } catch (e) {
            return false;
        }

        // Lewati download dan _blank
        if (anchor.hasAttribute("download")) return false;
        if (anchor.target === "_blank") return false;

        return true;
    }

    document.addEventListener(
        "click",
        function (e) {
            var anchor = e.target.closest("a");
            if (!shouldIntercept(anchor)) return;
            if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
            show("Memuat halaman...");
        },
        true,
    );

    /* ══════════════════════════════════════
       DETEKSI NAVIGASI — submit form
    ══════════════════════════════════════ */
    document.addEventListener(
        "submit",
        function (e) {
            var form = e.target;
            if (!form || form.id === "formLogout") {
                // Logout punya Swal confirm dulu, tapi tetap tampilkan setelah confirm
                // Kita handle via btnLogout click di bawah
                return;
            }
            // Hanya form yang benar-benar navigasi (bukan AJAX)
            // Cek apakah form punya fetch/AJAX handler — skip jika ada X-Requested-With
            // Karena kita tidak bisa tahu pasti, tampilkan tapi cepat dimana JS akan hide
            if (form.dataset.noLoader) return;
            show("Menyimpan data...");
        },
        true,
    );

    /* Logout via Swal confirm — show loader setelah user konfirmasi */
    document.addEventListener("DOMContentLoaded", function () {
        var btnLogout = document.getElementById("btnLogout");
        var formLogout = document.getElementById("formLogout");
        if (btnLogout && formLogout) {
            // Override submit form logout agar loader muncul
            var origSubmit = formLogout.submit.bind(formLogout);
            formLogout.submit = function () {
                show("Keluar dari sistem...");
                setTimeout(origSubmit, 80);
            };
        }
    });

    /* ══════════════════════════════════════
       HIDE SAAT HALAMAN SELESAI LOAD
    ══════════════════════════════════════ */
    window.addEventListener("load", function () {
        // Halaman benar-benar selesai (semua resource)
        hide();
    });

    // Fallback: jika load sudah complete saat script ini jalan
    // (misalnya Vite inject di akhir body dan halaman sudah ready)
    if (document.readyState === "complete") {
        hide();
    }

    /* ══════════════════════════════════════
       TAMPILKAN LOADER SAAT RELOAD / BACK-FORWARD
    ══════════════════════════════════════ */
    window.addEventListener("pageshow", function (e) {
        // pageshow dengan persisted = true berarti dari BF cache
        if (e.persisted) {
            hide();
        }
    });

    /* ══════════════════════════════════════
       GUARD: sembunyikan loader jika halaman
       kembali via tombol back (popstate)
    ══════════════════════════════════════ */
    window.addEventListener("popstate", function () {
        hide();
    });
})();
