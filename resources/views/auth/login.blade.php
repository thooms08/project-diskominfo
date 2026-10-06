<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Pemerintahan</title>
    <!-- Roboto — Material Design 3 typeface -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- FontAwesome untuk Icon Mata -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>window.__SIPENDO_LOGIN_ERROR__ = @json(session('error'));</script>
    @vite(['resources/css/auth/login.css', 'resources/js/auth/login.js'])
</head>
<body>

<div class="page-wrapper">
    <!-- ── Kiri: Panel ilustrasi M3 Primary Container ── -->
    <div class="panel-left">
        <!-- Animated particles -->
        <div class="particles" aria-hidden="true">
            <div class="particle diamond p1"></div>
            <div class="particle ring   p2"></div>
            <div class="particle square p3"></div>
            <div class="particle cross  p4"></div>
            <div class="particle diamond p5"></div>
            <div class="particle ring   p6"></div>
            <div class="particle square p7"></div>
            <div class="particle cross  p8"></div>
            <div class="particle diamond p9"></div>
            <div class="particle ring   p10"></div>
            <div class="particle square p11"></div>
            <div class="particle diamond p12"></div>
            <div class="particle ring   p13"></div>
            <div class="particle cross  p14"></div>
            <div class="particle square p15"></div>
        </div>

        <!-- Konten -->
        <div class="panel-left-content">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c4/Garuda_Pancasila_Coat_of_Arms_of_Indonesia.svg/300px-Garuda_Pancasila_Coat_of_Arms_of_Indonesia.svg.png" alt="Logo">
            <h1>Portal e-Government</h1>
            <p>Sistem Informasi Terpadu Administrasi Pemerintahan Daerah. Silakan masuk untuk mengakses layanan internal.</p>
        </div>
    </div>

    <!-- ── Kanan: Form Login ── -->
    <div class="panel-right">
        <div class="login-card">
            <h2>Masuk ke Sistem</h2>
            <p class="card-subtitle">Gunakan akun yang telah terdaftar</p>

            <form action="{{ url('/login') }}" method="POST" novalidate>
                @csrf
                <div class="m3-field">
                    <label for="login">Email atau Username</label>
                    <div class="field-wrap">
                        <input type="text"
                               id="login"
                               name="login"
                               value="{{ old('login') }}"
                               placeholder="Masukkan email / username"
                               autocomplete="username"
                               required>
                    </div>
                </div>
                <div class="m3-field">
                    <label for="password">Password</label>
                    <div class="field-wrap">
                        <input type="password"
                               class="has-trailing"
                               id="password"
                               name="password"
                               placeholder="Masukkan password"
                               autocomplete="current-password"
                               required>
                        <button type="button" class="trailing-icon" id="togglePassword" aria-label="Tampilkan password">
                            <i class="fa-regular fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="m3-divider"></div>
                <div class="m3-field">
                    <label for="captcha">Verifikasi Captcha</label>
                    <div class="captcha-row">
                        <div class="captcha-chip">{{ $captcha_question }}</div>
                        <input type="number"
                               id="captcha"
                               name="captcha"
                               placeholder="Hasil?"
                               required>
                    </div>
                </div>
                <div class="m3-checkbox-row">
                    <input type="checkbox" id="remember" name="remember" value="1">
                    <label for="remember">Ingat Saya</label>
                </div>
                <button type="submit" class="m3-btn-filled">Masuk</button>
            </form>

            <div class="brand-mark">
                <strong>SIPENDO</strong> &mdash; Sistem Informasi Dokumen Pemerintahan
            </div>
        </div>
    </div>
</div>

</body>
</html>
