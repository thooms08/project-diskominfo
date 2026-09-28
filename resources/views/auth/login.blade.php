<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Pemerintahan</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome untuk Icon Mata -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .split-left {
            background: linear-gradient(135deg, #0d6efd, #0dcaf0);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 3rem;
        }
        .password-toggle {
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="container-fluid vh-100">
    <div class="row h-100">
        <!-- Kiri: Container Konten (Sistem Pemerintahan) -->
        <div class="col-lg-6 d-none d-lg-flex split-left">
            <div>
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c4/Garuda_Pancasila_Coat_of_Arms_of_Indonesia.svg/300px-Garuda_Pancasila_Coat_of_Arms_of_Indonesia.svg.png" alt="Logo" width="120" class="mb-4">
                <h1 class="fw-bold">Portal e-Government</h1>
                <p class="lead mt-3">Sistem Informasi Terpadu Administrasi Pemerintahan Daerah. Silakan masuk untuk mengakses layanan internal.</p>
            </div>
        </div>

        <!-- Kanan: Form Login -->
        <div class="col-lg-6 d-flex align-items-center justify-content-center bg-light">
            <div class="card shadow border-0 p-4 w-100" style="max-width: 450px; border-radius: 15px;">
                <h3 class="fw-bold text-center mb-4">Masuk ke Sistem</h3>
                
                <form action="{{ url('/login') }}" method="POST">
                    @csrf
                    
                    <!-- Username / Email -->
                    <div class="mb-3">
                        <label for="login" class="form-label fw-semibold">Email atau Username</label>
                        <input type="text" class="form-control form-control-lg" id="login" name="login" value="{{ old('login') }}" placeholder="Masukkan email / username" required>
                    </div>

                    <!-- Password dengan Toggle -->
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control form-control-lg" id="password" name="password" placeholder="Masukkan password" required>
                            <span class="input-group-text bg-white password-toggle" id="togglePassword">
                                <i class="fa-regular fa-eye" id="eyeIcon"></i>
                            </span>
                        </div>
                    </div>

                    <!-- Captcha -->
                    <div class="mb-3">
                        <label for="captcha" class="form-label fw-semibold">Verifikasi Keamanan</label>
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-secondary text-white fw-bold px-4 py-2 rounded shadow-sm" style="font-size: 1.2rem; letter-spacing: 2px;">
                                {{ $captcha_question }}
                            </div>
                            <input type="number" class="form-control form-control-lg" id="captcha" name="captcha" placeholder="Hasil?" required>
                        </div>
                    </div>

                    <!-- Remember Me (7 Hari) -->
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1">
                        <label class="form-check-label" for="remember">Tetap masuk selama 7 hari</label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm">MASUK</button>
                </form>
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
            confirmButtonColor: '#0d6efd',
            confirmButtonText: 'Coba Lagi'
        });
    @endif
</script>

</body>
</html>