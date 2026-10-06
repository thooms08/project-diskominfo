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
    <script>window.__SIPENDO_INDEX_URL__ = "{{ route('login') }}";</script>
    @vite(['resources/css/index.css', 'resources/js/index.js'])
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
</body>
</html>