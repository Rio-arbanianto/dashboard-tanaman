<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login - Sekar Garden</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-sekar-garden.jpg') }}">

    <style>
        :root {
            --brand-primary: #10b981;
            --brand-primary-dark: #059669;
            --brand-accent: #3b82f6;
            --text-main: #0f172a;
            --text-muted: #64748b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: 
                radial-gradient(at 0% 0%, rgba(16, 185, 129, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(59, 130, 246, 0.12) 0px, transparent 45%),
                radial-gradient(at 100% 100%, rgba(52, 211, 153, 0.12) 0px, transparent 50%),
                radial-gradient(at 0% 100%, rgba(245, 158, 11, 0.08) 0px, transparent 45%),
                #f8faf8;
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            margin: 0;
            position: relative;
            overflow-x: hidden;
        }

        /* Ambient glow blobs */
        .ambient-blob-1 {
            position: absolute;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.25) 0%, rgba(16, 185, 129, 0) 70%);
            top: -100px;
            left: -100px;
            filter: blur(40px);
            z-index: 0;
            pointer-events: none;
        }

        .ambient-blob-2 {
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.2) 0%, rgba(59, 130, 246, 0) 70%);
            bottom: -80px;
            right: -80px;
            filter: blur(40px);
            z-index: 0;
            pointer-events: none;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.95);
            border-radius: 28px;
            box-shadow: 
                0 20px 45px -10px rgba(15, 23, 42, 0.08),
                0 4px 12px rgba(15, 23, 42, 0.03);
            padding: 2.5rem 2.25rem;
            position: relative;
            z-index: 1;
            animation: fadeIn 0.45s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(12px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.45rem 1rem 0.45rem 0.5rem;
            background: rgba(16, 185, 129, 0.08);
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 9999px;
            margin-bottom: 1.5rem;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: none;
            border: none;
            overflow: hidden;
            padding: 0;
            flex-shrink: 0;
        }

        .brand-icon .brand-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
            border-radius: 50%;
        }

        .brand-badge-text {
            font-size: 0.9rem;
            font-weight: 700;
            color: #065f46;
            letter-spacing: -0.01em;
        }

        .login-title {
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: #0f172a;
            margin-bottom: 0.4rem;
        }

        .login-subtitle {
            font-size: 0.92rem;
            color: var(--text-muted);
            margin-bottom: 1.75rem;
        }

        .form-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 0.45rem;
        }

        .input-group-custom {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-group-custom .input-icon {
            position: absolute;
            left: 1rem;
            color: #94a3b8;
            font-size: 1.05rem;
            pointer-events: none;
            transition: color 0.2s ease;
            z-index: 4;
        }

        .input-group-custom .form-control {
            padding: 0.8rem 1rem 0.8rem 2.85rem;
            border-radius: 14px;
            border: 1.5px solid #e2e8f0;
            background: #ffffff;
            font-size: 0.93rem;
            font-weight: 500;
            color: #0f172a;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .input-group-custom .form-control:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
            background: #ffffff;
            outline: none;
        }

        .input-group-custom .form-control:focus + .input-icon,
        .input-group-custom:focus-within .input-icon {
            color: #10b981;
        }

        .input-group-custom .toggle-password {
            position: absolute;
            right: 0.85rem;
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            padding: 0.25rem 0.5rem;
            font-size: 1.05rem;
            transition: color 0.2s;
            z-index: 4;
        }

        .input-group-custom .toggle-password:hover {
            color: #475569;
        }

        .form-check-input {
            width: 1.15rem;
            height: 1.15rem;
            border-radius: 6px;
            border: 1.5px solid #cbd5e1;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: #10b981;
            border-color: #10b981;
        }

        .form-check-input:focus {
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
            border-color: #10b981;
        }

        .form-check-label {
            font-size: 0.86rem;
            font-weight: 500;
            color: #475569;
            cursor: pointer;
            user-select: none;
        }

        .btn-login {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.95rem;
            padding: 0.85rem 1.25rem;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            box-shadow: 0 10px 22px rgba(16, 185, 129, 0.32);
            transition: all 0.22s ease;
            width: 100%;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            box-shadow: 0 12px 26px rgba(16, 185, 129, 0.42);
            transform: translateY(-1.5px);
            color: #ffffff;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .custom-alert {
            border-radius: 14px;
            font-size: 0.88rem;
            font-weight: 500;
            padding: 0.85rem 1rem;
            display: flex;
            align-items: flex-start;
            gap: 0.65rem;
            margin-bottom: 1.25rem;
            border: 1px solid transparent;
        }

        .custom-alert-danger {
            background-color: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        .custom-alert-success {
            background-color: #ecfdf5;
            border-color: #a7f3d0;
            color: #065f46;
        }
    </style>
</head>
<body>
    <div class="ambient-blob-1"></div>
    <div class="ambient-blob-2"></div>

    <div class="login-card">
        <div class="text-center">
            <div class="brand-badge">
                <div class="brand-icon">
                    <img src="{{ asset('images/logo-sekar-garden.jpg') }}" alt="Logo Sekar Garden" class="brand-img">
                </div>
                <span class="brand-badge-text">Sekar Garden</span>
            </div>
            <h1 class="login-title">Masuk ke Dashboard</h1>
            <p class="login-subtitle">Silakan login menggunakan akun terdaftar</p>
        </div>

        {{-- Flash Success Message --}}
        @if (session('success'))
            <div class="custom-alert custom-alert-success" role="alert">
                <i class="bi bi-check-circle-fill fs-5 flex-shrink-0 text-success"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        {{-- Error Message --}}
        @if ($errors->any())
            <div class="custom-alert custom-alert-danger" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0 text-danger"></i>
                <div>
                    @if ($errors->has('email'))
                        {{ $errors->first('email') }}
                    @elseif ($errors->has('password'))
                        {{ $errors->first('password') }}
                    @else
                        Terjadi kesalahan saat masuk. Silakan periksa kembali input Anda.
                    @endif
                </div>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" autocomplete="on">
            @csrf

            <!-- Email Input -->
            <div class="mb-3">
                <label for="email" class="form-label">Alamat Email</label>
                <div class="input-group-custom">
                    <span class="input-icon"><i class="bi bi-envelope"></i></span>
                    <input 
                        type="email" 
                        class="form-control @error('email') is-invalid @enderror" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        placeholder="nama@email.com" 
                        required 
                        autofocus
                    >
                </div>
            </div>

            <!-- Password Input -->
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center">
                    <label for="password" class="form-label">Kata Sandi</label>
                </div>
                <div class="input-group-custom">
                    <span class="input-icon"><i class="bi bi-lock"></i></span>
                    <input 
                        type="password" 
                        class="form-control @error('password') is-invalid @enderror" 
                        id="password" 
                        name="password" 
                        placeholder="••••••••" 
                        required
                    >
                    <button type="button" class="toggle-password" id="togglePasswordBtn" title="Tampilkan sandi">
                        <i class="bi bi-eye" id="togglePasswordIcon"></i>
                    </button>
                </div>
            </div>

            <!-- Remember Me -->
            <div class="d-flex align-items-center justify-content-between mb-4 mt-2">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">
                        Ingat Saya
                    </label>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-login">
                <span>Masuk Sekarang</span>
                <i class="bi bi-arrow-right-short fs-4"></i>
            </button>
        </form>

        <div class="text-center mt-4">
            <p class="text-muted small mb-0">&copy; {{ date('Y') }} Sekar Garden. Hak Cipta Dilindungi.</p>
        </div>
    </div>

    <script>
        // Toggle Password Visibility
        const togglePasswordBtn = document.getElementById('togglePasswordBtn');
        const passwordInput = document.getElementById('password');
        const togglePasswordIcon = document.getElementById('togglePasswordIcon');

        if (togglePasswordBtn && passwordInput && togglePasswordIcon) {
            togglePasswordBtn.addEventListener('click', function () {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                if (type === 'text') {
                    togglePasswordIcon.classList.remove('bi-eye');
                    togglePasswordIcon.classList.add('bi-eye-slash');
                    togglePasswordBtn.setAttribute('title', 'Sembunyikan sandi');
                } else {
                    togglePasswordIcon.classList.remove('bi-eye-slash');
                    togglePasswordIcon.classList.add('bi-eye');
                    togglePasswordBtn.setAttribute('title', 'Tampilkan sandi');
                }
            });
        }
    </script>
</body>
</html>

