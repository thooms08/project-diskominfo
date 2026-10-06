document.addEventListener("DOMContentLoaded", function () {
    // URL Tujuan setelah loading selesai
    const redirectUrl = window.__SIPENDO_INDEX_URL__ || "/";

    // Total waktu loading: 10.000 milidetik = 10 Detik
    const duration = 5000;

    // Update tampilan setiap 50 milidetik agar pergerakan bar halus
    const intervalTime = 50;
    const totalSteps = duration / intervalTime;
    let currentStep = 0;

    const progressBar = document.getElementById("progress-bar");
    const loadingText = document.getElementById("loading-text");

    // Kata-kata dinamis saat loading
    const statusMessages = [
        "Menginisialisasi sistem...",
        "Memuat komponen keamanan...",
        "Menghubungkan ke basis data...",
        "Memverifikasi modul layanan...",
        "Sistem siap digunakan.",
    ];

    const interval = setInterval(function () {
        currentStep++;

        // Kalkulasi persentase (Maksimal 100)
        const percentage = Math.min((currentStep / totalSteps) * 100, 100);

        // Update lebar progress bar
        progressBar.style.width = percentage + "%";
        progressBar.setAttribute("aria-valuenow", percentage);

        // Ganti teks status berdasarkan persentase
        let statusIndex = Math.floor(
            (percentage / 100) * statusMessages.length,
        );
        if (statusIndex >= statusMessages.length)
            statusIndex = statusMessages.length - 1;

        // Tampilkan Teks + Persentase
        loadingText.innerText =
            statusMessages[statusIndex] + " " + Math.floor(percentage) + "%";

        // Jika sudah 10 detik (100%)
        if (currentStep >= totalSteps) {
            clearInterval(interval); // Hentikan timer
            window.location.href = redirectUrl; // Pindah ke halaman Login
        }
    }, intervalTime);
});
