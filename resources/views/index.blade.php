<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memuat Sistem - SIPENDO</title>
    <!-- Roboto — Material Design 3 typeface -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        /* ── M3 Color Tokens (Light scheme, blue primary) ── */
        :root {
            --md-sys-color-primary:            #1A6EE8;
            --md-sys-color-on-primary:         #FFFFFF;
            --md-sys-color-primary-container:  #D8E6FF;
            --md-sys-color-on-primary-container: #001946;
            --md-sys-color-surface:            #F7F9FC;
            --md-sys-color-on-surface:         #1A1C1E;
            --md-sys-color-on-surface-variant: #43474E;
            --md-sys-color-surface-container:  #EAEEF5;
            --md-sys-color-outline-variant:    #C3C7CF;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body, html {
            height: 100%;
            /* M3 surface background */
            background-color: var(--md-sys-color-surface);
            color: var(--md-sys-color-on-surface);
            font-family: 'Roboto', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .loading-container {
            text-align: center;
            max-width: 420px;
            padding: 2.5rem 2rem;
            width: 100%;
        }

        .logo-placeholder {
            width: 96px;
            height: 96px;
            margin-bottom: 1.75rem;
            /* Subtle M3 elevation — tonal shadow */
            filter: drop-shadow(0 2px 8px rgba(26, 110, 232, 0.18));
        }

        /* M3 Display Small */
        .app-title {
            font-size: 2.25rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 0.4rem;
            color: var(--md-sys-color-primary);
            line-height: 1.2;
        }

        /* M3 Body Large */
        .app-subtitle {
            font-size: 1rem;
            font-weight: 400;
            color: var(--md-sys-color-on-surface-variant);
            letter-spacing: 0.1px;
            margin-bottom: 0;
        }

        /* M3 Divider */
        .divider {
            width: 40px;
            height: 2px;
            background-color: var(--md-sys-color-primary-container);
            border-radius: 2px;
            margin: 1.5rem auto;
        }

        /* M3 Circular progress indicator */
        .m3-spinner {
            width: 40px;
            height: 40px;
            margin: 0 auto 1.25rem;
            border-radius: 50%;
            border: 3.5px solid var(--md-sys-color-surface-container);
            border-top-color: var(--md-sys-color-primary);
            animation: m3-spin 0.9s cubic-bezier(0.4, 0, 0.2, 1) infinite;
        }

        @keyframes m3-spin {
            to { transform: rotate(360deg); }
        }

        /* M3 Label Small */
        #loading-text {
            font-size: 0.8125rem;
            font-weight: 500;
            letter-spacing: 0.4px;
            color: var(--md-sys-color-on-surface-variant);
            margin-bottom: 1rem;
        }

        /* M3 Linear progress indicator */
        .m3-progress-track {
            height: 4px;
            width: 100%;
            border-radius: 2px;
            background-color: var(--md-sys-color-surface-container);
            overflow: hidden;
        }

        .m3-progress-bar {
            height: 100%;
            border-radius: 2px;
            background-color: var(--md-sys-color-primary);
            transition: width 0.1s linear;
            width: 0%;
        }
    </style>
</head>
<body>

    <div class="loading-container">
        <!-- Logo Garuda -->
        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c4/Garuda_Pancasila_Coat_of_Arms_of_Indonesia.svg/300px-Garuda_Pancasila_Coat_of_Arms_of_Indonesia.svg.png" alt="Logo SIPENDO" class="logo-placeholder">

        <!-- Nama Aplikasi -->
        <h1 class="app-title">SIPENDO</h1>
        <p class="app-subtitle">Sistem Informasi Dokumen Pemerintahan</p>

        <div class="divider"></div>

        <!-- M3 Circular spinner -->
        <div class="m3-spinner" role="status" aria-label="Memuat"></div>

        <!-- Teks Persentase Loading -->
        <p id="loading-text">Menginisialisasi sistem... 0%</p>

        <!-- M3 Linear progress -->
        <div class="m3-progress-track">
            <div class="m3-progress-bar" id="progress-bar" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
    </div>

    <!-- Script Logika 10 Detik Loading -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // URL Tujuan setelah loading selesai
            const redirectUrl = "{{ route('login') }}";
            
            // Total waktu loading: 10.000 milidetik = 10 Detik
            const duration = 5000; 
            
            // Update tampilan setiap 50 milidetik agar pergerakan bar halus
            const intervalTime = 50; 
            const totalSteps = duration / intervalTime;
            let currentStep = 0;
            
            const progressBar = document.getElementById('progress-bar');
            const loadingText = document.getElementById('loading-text');
            
            // Kata-kata dinamis saat loading
            const statusMessages = [
                "Menginisialisasi sistem...",
                "Memuat komponen keamanan...",
                "Menghubungkan ke basis data...",
                "Memverifikasi modul layanan...",
                "Sistem siap digunakan."
            ];

            const interval = setInterval(function() {
                currentStep++;
                
                // Kalkulasi persentase (Maksimal 100)
                const percentage = Math.min((currentStep / totalSteps) * 100, 100);
                
                // Update lebar progress bar
                progressBar.style.width = percentage + '%';
                progressBar.setAttribute('aria-valuenow', percentage);
                
                // Ganti teks status berdasarkan persentase
                let statusIndex = Math.floor((percentage / 100) * statusMessages.length);
                if(statusIndex >= statusMessages.length) statusIndex = statusMessages.length - 1;
                
                // Tampilkan Teks + Persentase
                loadingText.innerText = statusMessages[statusIndex] + ' ' + Math.floor(percentage) + '%';

                // Jika sudah 10 detik (100%)
                if (currentStep >= totalSteps) {
                    clearInterval(interval); // Hentikan timer
                    window.location.href = redirectUrl; // Pindah ke halaman Login
                }
            }, intervalTime);
        });
    </script>
</body>
</html>