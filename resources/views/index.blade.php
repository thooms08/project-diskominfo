<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memuat Sistem - SIPENDO</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            background: linear-gradient(135deg, #0d6efd, #0dcaf0);
            color: white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .loading-container {
            text-align: center;
            max-width: 500px;
            padding: 2rem;
            width: 100%;
        }
        
        .logo-placeholder {
            width: 110px;
            height: 110px;
            margin-bottom: 1.5rem;
            filter: drop-shadow(0px 4px 6px rgba(0,0,0,0.2));
        }
        
        .app-title {
            font-size: 3rem;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        
        .progress {
            height: 6px;
            margin-top: 30px;
            background-color: rgba(255, 255, 255, 0.2);
            overflow: hidden;
        }
        
        .progress-bar {
            background-color: white;
            /* Transisi mulus agar progress bar berjalan halus */
            transition: width 0.1s linear; 
        }

        #loading-text {
            font-size: 0.9rem;
            font-weight: 500;
            opacity: 0.9;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">

    <div class="loading-container">
        <!-- Logo Garuda (Sebagai representasi sistem pemerintahan) -->
        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c4/Garuda_Pancasila_Coat_of_Arms_of_Indonesia.svg/300px-Garuda_Pancasila_Coat_of_Arms_of_Indonesia.svg.png" alt="Logo SIPENDO" class="logo-placeholder">

        <!-- Nama Aplikasi -->
        <h1 class="app-title">SIPENDO</h1>
        <p class="lead fw-light">Sistem Informasi Dokumen Pemerintahan</p>

        <!-- Spinner -->
        <div class="spinner-border text-light mt-4 mb-3" role="status" style="width: 2.5rem; height: 2.5rem;">
            <span class="visually-hidden">Memuat...</span>
        </div>

        <!-- Teks Persentase Loading -->
        <p class="mt-2" id="loading-text">Menginisialisasi sistem... 0%</p>

        <!-- Progress Bar -->
        <div class="progress rounded-pill shadow-sm">
            <div class="progress-bar rounded-pill" id="progress-bar" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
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