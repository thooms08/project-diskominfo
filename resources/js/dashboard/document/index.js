(function () {

    // Guard: hanya jalan di halaman document index
    if (!document.querySelector('.history-row, #searchInput')) return;

    /* ---- Flash: simpan berhasil ---- */
    if (window.__SIPENDO_DOC_FLASH_SUCCESS__) {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil Disimpan',
            text: window.__SIPENDO_DOC_FLASH_SUCCESS__,
            confirmButtonColor: '#2563eb',
            confirmButtonText: 'Oke',
            timer: 4000,
            timerProgressBar: true,
        });
    }

    /* ---- Flash: hapus berhasil ---- */
    if (window.__SIPENDO_DOC_FLASH_DELETE__) {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil Dihapus',
            text: window.__SIPENDO_DOC_FLASH_DELETE__,
            confirmButtonColor: '#2563eb',
            confirmButtonText: 'Oke',
            timer: 3000,
            timerProgressBar: true,
        });
    }

    /* ---- Animasi baris slide dari kanan (setelah flash, delay sedikit) ---- */
    function animateRows() {
        var rows = document.querySelectorAll('.history-row');
        rows.forEach(function (row, i) {
            row.style.animationDelay = (i * 0.06) + 's';
            row.classList.add('row-animate');
        });
    }

    if (window.__SIPENDO_DOC_FLASH_SUCCESS__ || window.__SIPENDO_DOC_FLASH_DELETE__) {
        /* Beri waktu SweetAlert muncul dulu, baru animasi baris */
        setTimeout(animateRows, 400);
    } else {
        animateRows();
    }

    /* ---- Pencarian live di tabel ---- */
    var searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            var q = this.value.toLowerCase();
            document.querySelectorAll('.history-row').forEach(function (row) {
                var text = row.textContent.toLowerCase();
                row.style.display = text.includes(q) ? '' : 'none';
            });
        });
    }

})();
