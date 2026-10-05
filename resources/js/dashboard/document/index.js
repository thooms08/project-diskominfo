(function () {

    /* ---- Flash: simpan berhasil ---- */
    @if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Berhasil Disimpan',
        text: '{{ session('success') }}',
        confirmButtonColor: '#2563eb',
        confirmButtonText: 'Oke',
        timer: 4000,
        timerProgressBar: true,
    });
    @endif

    /* ---- Flash: hapus berhasil ---- */
    @if(session('success_delete'))
    Swal.fire({
        icon: 'success',
        title: 'Berhasil Dihapus',
        text: '{{ session('success_delete') }}',
        confirmButtonColor: '#2563eb',
        confirmButtonText: 'Oke',
        timer: 3000,
        timerProgressBar: true,
    });
    @endif

    /* ---- Animasi baris slide dari kanan (setelah flash, delay sedikit) ---- */
    function animateRows() {
        var rows = document.querySelectorAll('.history-row');
        rows.forEach(function (row, i) {
            row.style.animationDelay = (i * 0.06) + 's';
            row.classList.add('row-animate');
        });
    }

    @if(session('success') || session('success_delete'))
    /* Beri waktu SweetAlert muncul dulu, baru animasi baris */
    setTimeout(animateRows, 400);
    @else
    animateRows();
    @endif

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
