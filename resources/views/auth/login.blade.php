<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Pemerintahan</title>
    <link rel="icon" type="image/webp" href="{{ asset('logo.webp') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.__KOBIK_LOGIN_ERROR__ = @json(session('error'));
    </script>
    @vite(['resources/js/auth/login.js'])
    <style>
        :root {
            --md-primary: #1a6ee8;
            --md-on-primary: #ffffff;
            --md-primary-container: #d8e6ff;
            --md-on-primary-container: #001946;
            --md-secondary: #545e71;
            --md-on-secondary: #ffffff;
            --md-secondary-container: #d8e2f8;
            --md-on-secondary-container: #111c2b;
            --md-surface: #f7f9fc;
            --md-surface-container: #eaeef5;
            --md-surface-container-high: #e0e4ec;
            --md-on-surface: #1a1c1e;
            --md-on-surface-variant: #43474e;
            --md-outline: #73777f;
            --md-outline-variant: #c3c7cf;
            --md-error: #ba1a1a;
            --md-on-error: #ffffff;
            --md-error-container: #ffdad6;
            --md-surface-tint: rgba(26, 110, 232, 0.08);
            --md-shape-extra-large: 28px;
            --md-shape-large: 16px;
            --md-shape-medium: 12px;
            --md-shape-small: 8px;
            --md-shape-full: 9999px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body, html {
            height: 100%;
            font-family: "Roboto", sans-serif;
            background-color: var(--md-surface);
            color: var(--md-on-surface);
        }

        .page-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .panel-left {
            width: 42%;
            flex-shrink: 0;
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 3rem 2.5rem;
            background-color: #0d47a1;
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }

        @media (min-width: 992px) {
            .panel-left {
                display: flex;
            }
        }

        .particles {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 1;
        }

        .particle {
            position: absolute;
            top: 0;
            opacity: 0;
            animation: floatUp linear infinite;
            will-change: transform, opacity;
        }

        .particle.diamond {
            --base-rot: 45deg;
            width: 10px;
            height: 10px;
            background-color: rgba(255, 255, 255, 0.34);
            border-radius: 2px;
        }

        .particle.ring {
            width: 14px;
            height: 14px;
            border: 2px solid rgba(255, 255, 255, 0.42);
            border-radius: 50%;
            background: transparent;
        }

        .particle.square {
            width: 7px;
            height: 7px;
            background-color: rgba(255, 255, 255, 0.28);
            border-radius: 2px;
        }

        .particle.cross::before, .particle.cross::after {
            content: "";
            position: absolute;
            background-color: rgba(255, 255, 255, 0.36);
        }

        .particle.cross {
            width: 12px;
            height: 12px;
        }

        .particle.cross::before {
            top: 50%;
            left: 0;
            right: 0;
            height: 2px;
            margin-top: -1px;
        }

        .particle.cross::after {
            left: 50%;
            top: 0;
            bottom: 0;
            width: 2px;
            margin-left: -1px;
        }

        @keyframes floatUp {
            0% {
                transform: translateY(calc(var(--panel-h, 100vh) + 20px)) rotate(var(--base-rot, 0deg)) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            85% {
                opacity: 0.85;
            }
            100% {
                transform: translateY(calc(var(--panel-h, 100vh) * -1 - 20px)) rotate(var(--base-rot, 0deg)) rotate(360deg);
                opacity: 0;
            }
        }

        .panel-left::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(13, 71, 161, 0) 0%, rgba(13, 71, 161, 0.4) 100%);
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
            filter: drop-shadow(0 4px 16px rgba(0, 0, 0, 0.45)) drop-shadow(0 2px 6px rgba(0, 0, 0, 0.3));
        }

        .panel-left h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .panel-left p {
            font-size: 1.05rem;
            font-weight: 300;
            line-height: 1.6;
            opacity: 0.92;
            max-width: 420px;
        }

        .panel-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background-color: var(--md-surface);
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background-color: #ffffff;
            border-radius: var(--md-shape-extra-large);
            padding: 2.5rem 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08), 0 4px 12px rgba(0, 0, 0, 0.06);
        }

        .login-card h2 {
            font-size: 1.75rem;
            font-weight: 500;
            color: var(--md-on-surface);
            margin-bottom: 0.5rem;
        }

        .card-subtitle {
            font-size: 0.95rem;
            color: var(--md-on-surface-variant);
            margin-bottom: 2rem;
        }

        .m3-field {
            margin-bottom: 1.5rem;
        }

        .m3-field label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--md-on-surface);
            margin-bottom: 0.5rem;
        }

        .field-wrap {
            position: relative;
        }

        .m3-field input[type="text"],
        .m3-field input[type="password"],
        .m3-field input[type="number"] {
            width: 100%;
            padding: 0.875rem 1rem;
            font-size: 1rem;
            font-family: "Roboto", sans-serif;
            color: var(--md-on-surface);
            background-color: var(--md-surface-container);
            border: 1px solid var(--md-outline-variant);
            border-radius: var(--md-shape-medium);
            outline: none;
            transition: all 0.2s ease;
        }

        .m3-field input.has-trailing {
            padding-right: 3rem;
        }

        .m3-field input:focus {
            border-color: var(--md-primary);
            background-color: var(--md-surface-tint);
        }

        .m3-field input::placeholder {
            color: var(--md-on-surface-variant);
            opacity: 0.6;
        }

        .trailing-icon {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--md-on-surface-variant);
            cursor: pointer;
            padding: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: background-color 0.2s ease;
        }

        .trailing-icon:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }

        .trailing-icon i {
            font-size: 1.1rem;
        }

        .m3-divider {
            height: 1px;
            background-color: var(--md-outline-variant);
            margin: 1.5rem 0;
        }

        .captcha-row {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .captcha-chip {
            padding: 0.75rem 1.25rem;
            background-color: var(--md-primary-container);
            color: var(--md-on-primary-container);
            border-radius: var(--md-shape-full);
            font-weight: 500;
            font-size: 1rem;
            white-space: nowrap;
        }

        .captcha-row input {
            flex: 1;
        }

        .m3-checkbox-row {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            margin-bottom: 1.5rem;
            margin-top: 1rem;
        }

        .m3-checkbox-row input[type="checkbox"] {
            width: 1.125rem;
            height: 1.125rem;
            cursor: pointer;
            accent-color: var(--md-primary);
        }

        .m3-checkbox-row label {
            font-size: 0.9375rem;
            color: var(--md-on-surface);
            cursor: pointer;
            user-select: none;
        }

        .m3-btn-filled {
            width: 100%;
            padding: 0.875rem 1.5rem;
            font-size: 1rem;
            font-weight: 500;
            font-family: "Roboto", sans-serif;
            color: var(--md-on-primary);
            background-color: var(--md-primary);
            border: none;
            border-radius: var(--md-shape-full);
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(26, 110, 232, 0.3);
        }

        .m3-btn-filled:hover {
            background-color: #1557c0;
            box-shadow: 0 2px 6px rgba(26, 110, 232, 0.4);
        }

        .m3-btn-filled:active {
            transform: scale(0.98);
        }

        .brand-mark {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--md-outline-variant);
            text-align: center;
            font-size: 0.8125rem;
            color: var(--md-on-surface-variant);
        }

        .brand-mark strong {
            color: var(--md-primary);
            font-weight: 600;
        }

        @media (max-width: 991px) {
            .panel-right {
                padding: 1.5rem 1rem;
            }
            
            .login-card {
                padding: 2rem 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 1.75rem 1.25rem;
            }

            .login-card h2 {
                font-size: 1.5rem;
            }

            .captcha-row {
                flex-direction: column;
                align-items: stretch;
            }

            .captcha-chip {
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <div class="page-wrapper">
        <div class="panel-left">
            <div class="particles" id="particles" aria-hidden="true"></div>
            <div class="panel-left-content">
                <img src="{{ asset('logo.webp') }}"
                    alt="Logo">
                <h1>Portal KOBIK</h1>
                <p>Platform Otomatisasi Pembuatan Dokumen Komunikasi Publik. Silakan masuk untuk mengakses layanan
                    internal.</p>
            </div>
        </div>
        <div class="panel-right">
            <div class="login-card">
                <h2>Masuk ke Sistem</h2>
                <p class="card-subtitle">Gunakan akun yang telah terdaftar</p>
                <form action="{{ url('/login') }}" method="POST" novalidate>
                    @csrf
                    <div class="m3-field">
                        <label for="login">Email atau Username</label>
                        <div class="field-wrap">
                            <input type="text" id="login" name="login" value="{{ old('login') }}"
                                placeholder="Masukkan email / username" autocomplete="username" required>
                        </div>
                    </div>
                    <div class="m3-field">
                        <label for="password">Password</label>
                        <div class="field-wrap">
                            <input type="password" class="has-trailing" id="password" name="password"
                                placeholder="Masukkan password" autocomplete="current-password" required>
                            <button type="button" class="trailing-icon" id="togglePassword"
                                aria-label="Tampilkan password">
                                <i class="fa-regular fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>
                    <div class="m3-divider"></div>
                    <div class="m3-field">
                        <label for="captcha">Verifikasi Captcha</label>
                        <div class="captcha-row">
                            <div class="captcha-chip">{{ $captcha_question }}</div>
                            <input type="number" id="captcha" name="captcha" placeholder="Hasil?" required>
                        </div>
                    </div>
                    <div class="m3-checkbox-row">
                        <input type="checkbox" id="remember" name="remember" value="1">
                        <label for="remember">Ingat Saya</label>
                    </div>
                    <button type="submit" class="m3-btn-filled">Masuk</button>
                </form>
                <div class="brand-mark">
                    <strong>KOBIK</strong> &mdash; Sistem Informasi Dokumen Pemerintahan
                </div>
            </div>
        </div>
    </div>
</body>

</html>
