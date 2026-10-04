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
    <style>
        /* ── M3 Color Tokens (Light scheme) ── */
        :root {
            --md-primary:               #1A6EE8;
            --md-on-primary:            #FFFFFF;
            --md-primary-container:     #D8E6FF;
            --md-on-primary-container:  #001946;

            --md-secondary:             #545E71;
            --md-on-secondary:          #FFFFFF;
            --md-secondary-container:   #D8E2F8;
            --md-on-secondary-container:#111C2B;

            --md-surface:               #F7F9FC;
            --md-surface-container:     #EAEEF5;
            --md-surface-container-high:#E0E4EC;
            --md-on-surface:            #1A1C1E;
            --md-on-surface-variant:    #43474E;

            --md-outline:               #73777F;
            --md-outline-variant:       #C3C7CF;

            --md-error:                 #BA1A1A;
            --md-on-error:              #FFFFFF;
            --md-error-container:       #FFDAD6;

            /* M3 elevation tonal overlay — primary mixed into surface */
            --md-surface-tint:          rgba(26, 110, 232, 0.08);

            /* M3 Shape scale */
            --md-shape-extra-large:     28px;
            --md-shape-large:           16px;
            --md-shape-medium:          12px;
            --md-shape-small:           8px;
            --md-shape-full:            9999px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body, html {
            height: 100%;
            font-family: 'Roboto', sans-serif;
            background-color: var(--md-surface);
            color: var(--md-on-surface);
        }

        /* ── LAYOUT ── */
        .page-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* ── LEFT PANEL — M3 Primary, fixed 42% width ── */
        .panel-left {
            width: 42%;
            flex-shrink: 0;
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 3rem 2.5rem;
            /* Deep blue background agar partikel kontras */
            background-color: #0D47A1;
            color: #FFFFFF;
            position: relative;
            overflow: hidden;
        }

        @media (min-width: 992px) {
            .panel-left { display: flex; }
        }

        /* ── Animated floating particles ── */
        .particles {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 0;
        }

        .particle {
            position: absolute;
            opacity: 0;
            animation: floatUp linear infinite;
        }

        /* Diamond shape via rotate */
        .particle.diamond {
            width: 10px; height: 10px;
            background-color: rgba(255, 255, 255, 0.18);
            transform: rotate(45deg);
            border-radius: 2px;
        }

        /* Hollow ring */
        .particle.ring {
            width: 14px; height: 14px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            background: transparent;
        }

        /* Small square */
        .particle.square {
            width: 7px; height: 7px;
            background-color: rgba(255, 255, 255, 0.14);
            border-radius: 2px;
        }

        /* Cross / plus */
        .particle.cross::before,
        .particle.cross::after {
            content: '';
            position: absolute;
            background-color: rgba(255, 255, 255, 0.18);
        }
        .particle.cross { width: 12px; height: 12px; }
        .particle.cross::before { top: 50%; left: 0; right: 0; height: 2px; margin-top: -1px; }
        .particle.cross::after  { left: 50%; top: 0; bottom: 0; width: 2px; margin-left: -1px; }

        @keyframes floatUp {
            0%   { transform: translateY(110%) rotate(0deg);   opacity: 0; }
            10%  { opacity: 1; }
            90%  { opacity: 0.7; }
            100% { transform: translateY(-10%) rotate(360deg); opacity: 0; }
        }

        /* Individual particle positions & timings */
        .p1  { left:  8%; animation-duration: 9s;  animation-delay: 0s;    width:10px; height:10px; }
        .p2  { left: 18%; animation-duration: 12s; animation-delay: 1.5s;  width:14px; height:14px; }
        .p3  { left: 28%; animation-duration: 8s;  animation-delay: 0.8s;  width: 7px; height: 7px; }
        .p4  { left: 38%; animation-duration: 13s; animation-delay: 3s;    width:12px; height:12px; }
        .p5  { left: 50%; animation-duration: 10s; animation-delay: 0.4s;  width:10px; height:10px; }
        .p6  { left: 60%; animation-duration: 11s; animation-delay: 2.2s;  width:14px; height:14px; }
        .p7  { left: 70%; animation-duration: 7s;  animation-delay: 1s;    width: 7px; height: 7px; }
        .p8  { left: 80%; animation-duration: 14s; animation-delay: 4s;    width:12px; height:12px; }
        .p9  { left: 90%; animation-duration: 9s;  animation-delay: 2.5s;  width:10px; height:10px; }
        .p10 { left: 13%; animation-duration: 11s; animation-delay: 5s;    width:14px; height:14px; }
        .p11 { left: 45%; animation-duration: 8s;  animation-delay: 3.5s;  width: 7px; height: 7px; }
        .p12 { left: 73%; animation-duration: 13s; animation-delay: 0.2s;  width:10px; height:10px; }
        .p13 { left: 55%; animation-duration: 10s; animation-delay: 6s;    width:14px; height:14px; }
        .p14 { left: 22%; animation-duration: 12s; animation-delay: 4.5s;  width:12px; height:12px; }
        .p15 { left: 85%; animation-duration: 9s;  animation-delay: 1.8s;  width: 7px; height: 7px; }

        /* Subtle top-to-bottom gradient overlay for depth */
        .panel-left::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(13,71,161,0) 0%, rgba(13,71,161,0.55) 100%);
            pointer-events: none;
            z-index: 0;
        }

        .panel-left-content {
            position: relative;
            z-index: 2;
        }

        .panel-left img {
            width: 100px;
            height: 100px;
            margin-bottom: 1.75rem;
            filter: drop-shadow(0 4px 16px rgba(0,0,0,0.3)) brightness(1.05);
        }

        /* M3 Display Small */
        .panel-left h1 {
            font-size: 1.875rem;
            font-weight: 700;
            letter-spacing: 0.3px;
            margin-bottom: 1rem;
            color: #FFFFFF;
            line-height: 1.25;
        }

        /* M3 Body Large */
        .panel-left p {
            font-size: 0.9rem;
            font-weight: 400;
            line-height: 1.65;
            max-width: 280px;
            color: rgba(255,255,255,0.8);
        }

        /* ── RIGHT PANEL — M3 Surface, mengisi sisa ruang ── */
        .panel-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 2rem;
            background-color: var(--md-surface);
            min-width: 0; /* cegah overflow di flex child */
        }

        /* ── M3 Card — Surface Container + elevation level 1 (tonal) ── */
        .login-card {
            width: 100%;
            max-width: 420px;
            background-color: #FFFFFF;
            border-radius: var(--md-shape-extra-large);
            padding: 2.5rem 2.25rem;
            box-shadow:
                0 1px 2px rgba(0,0,0,0.10),
                0 2px 6px rgba(0,0,0,0.07);
        }

        /* M3 Headline Small */
        .login-card h2 {
            font-size: 1.375rem;
            font-weight: 600;
            color: var(--md-on-surface);
            letter-spacing: 0.1px;
            margin-bottom: 0.35rem;
        }

        /* M3 Body Medium subtitle */
        .login-card .card-subtitle {
            font-size: 0.875rem;
            color: var(--md-on-surface-variant);
            margin-bottom: 2rem;
        }

        /* ── M3 Outlined Text Field ── */
        .m3-field {
            position: relative;
            margin-bottom: 1.25rem;
        }

        .m3-field label {
            display: block;
            font-size: 0.8125rem;
            font-weight: 500;
            color: var(--md-on-surface-variant);
            margin-bottom: 6px;
            letter-spacing: 0.2px;
        }

        .m3-field .field-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .m3-field input {
            width: 100%;
            height: 52px;
            padding: 0 16px;
            border: 1.5px solid var(--md-outline-variant);
            border-radius: var(--md-shape-small);
            background-color: var(--md-surface-container);
            color: var(--md-on-surface);
            font-family: 'Roboto', sans-serif;
            font-size: 0.9375rem;
            font-weight: 400;
            outline: none;
            transition: border-color 0.18s ease, background-color 0.18s ease;
            -webkit-appearance: none;
        }

        .m3-field input::placeholder {
            color: var(--md-outline);
            font-weight: 400;
        }

        .m3-field input:focus {
            border-color: var(--md-primary);
            border-width: 2px;
            background-color: #FFFFFF;
        }

        /* trailing icon slot (password toggle) */
        .m3-field input.has-trailing { padding-right: 48px; }

        .m3-field .trailing-icon {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--md-on-surface-variant);
            cursor: pointer;
            font-size: 1rem;
            padding: 4px;
            border-radius: 50%;
            transition: color 0.15s ease, background-color 0.15s ease;
            line-height: 1;
            border: none;
            background: transparent;
        }

        .m3-field .trailing-icon:hover {
            color: var(--md-on-surface);
            background-color: var(--md-surface-container-high);
        }

        /* ── Captcha row ── */
        .captcha-row {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .captcha-chip {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            padding: 0 16px;
            height: 52px;
            background-color: var(--md-primary-container);
            color: var(--md-on-primary-container);
            border-radius: var(--md-shape-small);
            font-size: 1.0625rem;
            font-weight: 700;
            letter-spacing: 2px;
            white-space: nowrap;
            user-select: none;
        }

        .captcha-row input {
            flex: 1;
            min-width: 0;
        }

        /* ── M3 Checkbox ── */
        .m3-checkbox-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 1.75rem;
        }

        .m3-checkbox-row input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: var(--md-primary);
            cursor: pointer;
            flex-shrink: 0;
        }

        .m3-checkbox-row label {
            font-size: 0.875rem;
            color: var(--md-on-surface-variant);
            cursor: pointer;
            line-height: 1.4;
        }

        /* ── M3 Filled Button ── */
        .m3-btn-filled {
            display: block;
            width: 100%;
            height: 48px;
            background-color: var(--md-primary);
            color: var(--md-on-primary);
            border: none;
            border-radius: var(--md-shape-full);
            font-family: 'Roboto', sans-serif;
            font-size: 0.875rem;
            font-weight: 600;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.18s ease, box-shadow 0.18s ease;
            /* M3 state layer + elevation level 0 */
            box-shadow: none;
        }

        .m3-btn-filled:hover {
            /* elevation level 1 on hover */
            background-color: #1562D4;
            box-shadow: 0 1px 3px rgba(0,0,0,0.18), 0 2px 6px rgba(26,110,232,0.22);
        }

        .m3-btn-filled:active {
            background-color: #1258BE;
            box-shadow: none;
        }

        /* ── Divider ── */
        .m3-divider {
            height: 1px;
            background-color: var(--md-outline-variant);
            margin: 1.5rem 0 1.25rem;
        }

        /* ── Brand mark di bawah card ── */
        .brand-mark {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.75rem;
            color: var(--md-on-surface-variant);
            letter-spacing: 0.2px;
        }

        .brand-mark strong {
            color: var(--md-primary);
            font-weight: 600;
        }
    </style>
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

                <!-- Username / Email -->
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

                <!-- Password dengan Toggle -->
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

                <!-- Captcha -->
                <div class="m3-field">
                    <label for="captcha">Verifikasi Keamanan</label>
                    <div class="captcha-row">
                        <div class="captcha-chip">{{ $captcha_question }}</div>
                        <input type="number"
                               id="captcha"
                               name="captcha"
                               placeholder="Hasil?"
                               required>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="m3-checkbox-row">
                    <input type="checkbox" id="remember" name="remember" value="1">
                    <label for="remember">Tetap masuk selama 7 hari</label>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="m3-btn-filled">Masuk</button>
            </form>

            <div class="brand-mark">
                <strong>SIPENDO</strong> &mdash; Sistem Informasi Dokumen Pemerintahan
            </div>
        </div>
    </div>
</div>

<!-- Logika JS -->
<script>
    // Toggle Password Visibility (Vanilla JS)
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        
        // Ganti icon
        if (type === 'password') {
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        } else {
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        }
    });

    // SweetAlert2 Error Handler
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal Login!',
            text: '{{ session('error') }}',
            confirmButtonColor: '#1A6EE8',
            confirmButtonText: 'Coba Lagi'
        });
    @endif
</script>

</body>
</html>
