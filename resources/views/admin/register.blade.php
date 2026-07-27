<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Admin Baru - Admin Console</title>

    <!-- Google Fonts & Bootstrap 5 CSS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #0f172a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .auth-card {
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .auth-banner {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: #ffffff;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 3rem;
        }

        .auth-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.18) 0%, transparent 60%);
            pointer-events: none;
        }

        .form-control {
            border-radius: 12px;
            padding: 0.75rem 1rem 0.75rem 2.8rem;
            border-color: #cbd5e1;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.15);
            border-color: #6366f1;
        }

        .input-icon-wrapper {
            position: relative;
        }

        .input-icon-wrapper i.input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1.1rem;
            z-index: 4;
        }

        .btn-toggle-password {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            z-index: 4;
        }

        .btn-auth-submit {
            border-radius: 12px;
            padding: 0.85rem;
            font-weight: 700;
            background: #4f46e5;
            border: none;
            transition: all 0.2s ease;
        }

        .btn-auth-submit:hover {
            background: #4338ca;
            transform: translateY(-1px);
            box-shadow: 0 10px 20px -5px rgba(79, 70, 229, 0.4);
        }

        .link-login {
            color: #4f46e5;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .link-login:hover {
            color: #3730a3;
            text-decoration: underline !important;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                
                <div class="card auth-card border-0">
                    <div class="row g-0">
                        
                        <!-- PANEL KIRI (BRANDING & INFO REGISTRASI) -->
                        <div class="col-lg-5 auth-banner d-none d-lg-flex">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-4">
                                    <span class="badge bg-primary p-2 rounded-3 shadow-sm">
                                        <i class="bi bi-shield-lock-fill fs-5"></i>
                                    </span>
                                    <span class="fw-bold fs-5 tracking-tight">ADMIN CONSOLE</span>
                                </div>
                                <h3 class="fw-extrabold mb-3">Registrasi Akun Pengelola</h3>
                                <p class="text-white-50 small leading-relaxed">Dapatkan akses penuh untuk mengelola pendaftaran GID Google Sheets, pengguna, dan konfigurasi sistem secara aman.</p>
                            </div>

                            <div class="pt-4 border-top border-secondary">
                                <div class="d-flex align-items-center gap-2 text-warning small fw-bold mb-1">
                                    <i class="bi bi-patch-check-fill"></i>
                                    <span>Otorisasi Terproteksi</span>
                                </div>
                                <small class="text-white-50" style="font-size: 0.75rem;">Pastikan data yang Anda daftarkan sudah sesuai dengan prosedur keamanan internal.</small>
                            </div>
                        </div>

                        <!-- PANEL KANAN (FORM REGISTRASI) -->
                        <div class="col-lg-7 p-4 p-sm-5 bg-white">
                            
                            <div class="mb-4">
                                <h4 class="fw-extrabold text-dark mb-1">Daftar Admin Baru</h4>
                                <p class="text-muted small">Lengkapi formulir berikut untuk mendaftarkan akun pengelola.</p>
                            </div>

                            <!-- ALERT PESAN SUKSES -->
                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show rounded-3 small py-2.5 mb-4 border-0 bg-success-subtle text-success" role="alert">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-check-circle-fill fs-5"></i>
                                        <div>{{ session('success') }}</div>
                                    </div>
                                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <!-- ALERT ERROR VALIDASI -->
                            @if($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show rounded-3 small p-3 mb-4 border-0 bg-danger-subtle text-danger" role="alert">
                                    <div class="d-flex align-items-start gap-2">
                                        <i class="bi bi-exclamation-triangle-fill fs-5 mt-0.5"></i>
                                        <ul class="mb-0 ps-2">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <!-- FORM REGISTER (Rutenya tetap sama) -->
                            <form action="{{ route('admin.register.process') }}" method="POST">
                                @csrf

                                <!-- Nama Lengkap -->
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-muted">Nama Lengkap</label>
                                    <div class="input-icon-wrapper">
                                        <i class="bi bi-person input-icon"></i>
                                        <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required autofocus>
                                    </div>
                                </div>

                                <!-- Email Admin -->
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-muted">Email Admin</label>
                                    <div class="input-icon-wrapper">
                                        <i class="bi bi-envelope input-icon"></i>
                                        <input type="email" name="email" class="form-control" placeholder="admin@example.com" value="{{ old('email') }}" required>
                                    </div>
                                </div>

                                <!-- Password -->
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-muted">Password</label>
                                    <div class="input-icon-wrapper">
                                        <i class="bi bi-lock input-icon"></i>
                                        <input type="password" name="password" id="regPassword" class="form-control" placeholder="Minimal 6 karakter" required>
                                        <button type="button" class="btn-toggle-password" onclick="togglePassword('regPassword', this)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Konfirmasi Password -->
                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-muted">Konfirmasi Password</label>
                                    <div class="input-icon-wrapper">
                                        <i class="bi bi-shield-lock input-icon"></i>
                                        <input type="password" name="password_confirmation" id="regPasswordConfirm" class="form-control" placeholder="Ulangi password" required>
                                        <button type="button" class="btn-toggle-password" onclick="togglePassword('regPasswordConfirm', this)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary btn-auth-submit w-100 text-white shadow-sm mb-3">
                                    <i class="bi bi-person-check-fill me-1"></i> Daftarkan Admin
                                </button>
                            </form>

                            <div class="pt-3 border-top text-center">
                                <span class="small text-muted">Sudah memiliki akun admin?</span>
                                <a href="{{ route('admin.login') }}" class="text-decoration-none small link-login ms-1">
                                    Login di sini <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>

                        </div>

                    </div>
                </div>

                <div class="text-center mt-4 text-white-50 small">
                    &copy; {{ date('Y') }} Admin Console. Hak Cipta Dilindungi.
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS & Script Toggle Password -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
</body>
</html>