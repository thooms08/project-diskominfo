(function () {
    "use strict";

    /* ══════════════════════════════════════
       FAB NAVIGATION
    ══════════════════════════════════════ */
    const fabMain = document.getElementById("fabMainBtn");
    const fabNav = document.getElementById("fabNav");
    const fabBackdrop = document.getElementById("fabBackdrop");

    function openFab() {
        fabNav.classList.add("open");
        fabMain.classList.add("open");
        fabBackdrop.classList.add("show");
        fabMain.setAttribute("aria-expanded", "true");
    }

    function closeFab() {
        fabNav.classList.remove("open");
        fabMain.classList.remove("open");
        fabBackdrop.classList.remove("show");
        fabMain.setAttribute("aria-expanded", "false");
    }

    fabMain.addEventListener("click", function () {
        fabNav.classList.contains("open") ? closeFab() : openFab();
    });

    fabBackdrop.addEventListener("click", closeFab);

    // Tutup FAB saat item menu diklik
    document.querySelectorAll("#fabMenu .fab-mini").forEach(function (el) {
        el.addEventListener("click", closeFab);
    });

    /* ══════════════════════════════════════
       AVATAR DROPDOWN
    ══════════════════════════════════════ */
    const avatarBtn = document.getElementById("avatarBtn");
    const avatarDropdown = document.getElementById("avatarDropdown");

    function openDropdown() {
        avatarDropdown.classList.add("show");
        avatarBtn.classList.add("open");
        avatarBtn.setAttribute("aria-expanded", "true");
    }

    function closeDropdown() {
        avatarDropdown.classList.remove("show");
        avatarBtn.classList.remove("open");
        avatarBtn.setAttribute("aria-expanded", "false");
    }

    avatarBtn.addEventListener("click", function (e) {
        e.stopPropagation();
        avatarDropdown.classList.contains("show")
            ? closeDropdown()
            : openDropdown();
    });

    // Klik di luar tutup dropdown
    document.addEventListener("click", function (e) {
        if (
            !avatarBtn.contains(e.target) &&
            !avatarDropdown.contains(e.target)
        ) {
            closeDropdown();
        }
    });

    // Tutup dengan Escape
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") {
            closeDropdown();
            closeFab();
        }
    });

    /* ══════════════════════════════════════
       KONFIRMASI LOGOUT
    ══════════════════════════════════════ */
    const btnLogout = document.getElementById("btnLogout");
    const formLogout = document.getElementById("formLogout");

    if (btnLogout && formLogout) {
        btnLogout.addEventListener("click", function () {
            closeDropdown();
            Swal.fire({
                title: "Keluar dari sistem?",
                text: "Anda akan keluar dari sesi ini.",
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#BA1A1A",
                cancelButtonColor: "#73777F",
                confirmButtonText: "Ya, Keluar",
                cancelButtonText: "Batal",
                reverseButtons: true,
            }).then(function (result) {
                if (result.isConfirmed) {
                    formLogout.submit();
                }
            });
        });
    }
})();
