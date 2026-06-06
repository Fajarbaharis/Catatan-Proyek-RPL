<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DevSpace | Catatan Proyek RPL</title>
    
    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }

        .login-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
            background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 50%, #c7d2fe 100%);
            position: relative;
            overflow: hidden;
        }

        .login-wrapper::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(99, 102, 241, 0.08);
            border-radius: 50%;
            top: -150px;
            left: -150px;
            z-index: 0;
        }

        .login-wrapper::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(139, 92, 246, 0.06);
            border-radius: 50%;
            bottom: -100px;
            right: -100px;
            z-index: 0;
        }

        /* LEFT PANEL */
        .left-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px 80px;
            position: relative;
            z-index: 1;
        }

        .illustration-container {
            max-width: 550px;
            width: 100%;
            margin-bottom: 40px;
        }

        .illustration-container img {
            width: 100%;
            height: auto;
            filter: drop-shadow(0 10px 30px rgba(99, 102, 241, 0.15));
        }

        .welcome-text {
            text-align: center;
            max-width: 450px;
        }

        .welcome-text h1 {
            color: #4338ca;
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 16px;
            line-height: 1.3;
        }

        .welcome-text p {
            color: #4b5563;
            font-size: 1.05rem;
            line-height: 1.7;
            font-weight: 400;
        }

        /* RIGHT PANEL */
        .right-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px 80px;
            position: relative;
            z-index: 1;
        }

        .login-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 50px 45px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1),
                        0 0 0 1px rgba(255, 255, 255, 0.5);
            width: 100%;
            max-width: 460px;
        }

        /* LOGO SECTION */
        .logo-section {
            text-align: center;
            margin-bottom: 35px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .logo-icon {
            width: 260px;
            height: 65px;
            margin: 0 auto 15px auto;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .logo-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 4px 12px rgba(99, 102, 241, 0.2));
        }

        .logo-section h2 {
            color: #1e293b;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
            text-align: center;
        }

        .logo-section p {
            color: #64748b;
            font-size: 0.95rem;
            font-weight: 400;
            text-align: center;
        }

        /* Form Styles */
        .form-group { margin-bottom: 22px; }
        .form-label { display: block; color: #334155; font-weight: 600; font-size: 0.88rem; margin-bottom: 8px; }
        .input-wrapper { position: relative; }
        .input-wrapper i { position: absolute; top: 50%; transform: translateY(-50%); font-size: 1.1rem; transition: all 0.3s ease; }
        .input-wrapper .icon-left { left: 16px; color: #94a3b8; }
        .input-wrapper .icon-right { right: 16px; left: auto; color: #94a3b8; cursor: pointer; }
        .input-wrapper .icon-right:hover { color: #6366f1; }
        .input-wrapper:focus-within .icon-left { color: #6366f1; }

        .form-control {
            width: 100%;
            padding: 13px 46px 13px 46px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.92rem;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            background-color: #f8fafc;
            color: #1e293b;
        }

        .form-control:focus {
            outline: none;
            border-color: #6366f1;
            background-color: #ffffff;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .form-options { display: flex; justify-content: space-between; align-items: center; margin-bottom: 26px; font-size: 0.88rem; }
        .form-check { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .form-check input[type="checkbox"] { width: 17px; height: 17px; border: 2px solid #cbd5e1; border-radius: 5px; cursor: pointer; accent-color: #6366f1; }
        .form-check label { color: #64748b; cursor: pointer; user-select: none; }
        .forgot-link { color: #6366f1; text-decoration: none; font-weight: 500; transition: all 0.3s ease; }
        .forgot-link:hover { color: #4f46e5; text-decoration: underline; }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 0.95rem;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4); }

        .divider { display: flex; align-items: center; margin: 26px 0; color: #94a3b8; font-size: 0.85rem; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background-color: #e2e8f0; }
        .divider span { padding: 0 16px; }

        .register-link { text-align: center; color: #64748b; font-size: 0.92rem; }
        .register-link a { color: #6366f1; text-decoration: none; font-weight: 600; }
        .register-link a:hover { color: #4f46e5; text-decoration: underline; }

        /* ============================================ */
        /* TOAST NOTIFICATION - MENGAMBANG DI KANAN ATAS */
        /* (DI LUAR CARD FORM, POSISI FIXED) */
        /* ============================================ */
        .toast-notification {
            position: fixed;
            top: 30px;
            right: 30px; /* Mengambang di kanan atas layar */
            z-index: 9999;
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            color: white;
            padding: 16px 24px;
            border-radius: 14px;
            box-shadow: 0 10px 40px rgba(16, 185, 129, 0.4);
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.92rem;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            opacity: 0;
            transform: translateX(120%); /* Mulai dari luar layar kanan */
            transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            pointer-events: none;
            max-width: 380px;
        }

        .toast-notification.show {
            transform: translateX(0);
            opacity: 1;
            pointer-events: auto;
        }

        .toast-notification i {
            font-size: 1.3rem;
            background: rgba(255, 255, 255, 0.25);
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .toast-notification span {
            flex: 1;
            line-height: 1.4;
        }

        /* Progress bar di bawah toast */
        .toast-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 4px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 0 0 14px 14px;
            width: 100%;
            animation: progressShrink 4s linear forwards;
        }

        @keyframes progressShrink {
            from { width: 100%; }
            to { width: 0%; }
        }

        /* Alert error (jika ada) tetap di dalam card */
        .alert {
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 22px;
            font-size: 0.88rem;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-danger { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .login-wrapper { flex-direction: column; padding: 40px 0; }
            .left-panel { padding: 20px 40px 40px; }
            .illustration-container { max-width: 350px; margin-bottom: 30px; }
            .welcome-text h1 { font-size: 1.8rem; }
            .right-panel { padding: 20px 30px 40px; }
            .login-card { padding: 40px 35px; }
            .toast-notification { top: 20px; right: 20px; left: 20px; max-width: none; }
        }

        @media (max-width: 576px) {
            .left-panel { padding: 20px 25px 30px; }
            .illustration-container { max-width: 280px; }
            .welcome-text h1 { font-size: 1.5rem; }
            .right-panel { padding: 10px 20px 40px; }
            .login-card { padding: 35px 25px; }
            .logo-icon { width: 220px; height: 55px; }
            .toast-notification { top: 15px; right: 15px; left: 15px; padding: 14px 18px; font-size: 0.85rem; }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <!-- LEFT PANEL -->
        <div class="left-panel">
            <div class="illustration-container">
                <img src="{{ asset('images/illustration-login.svg') }}" alt="Login Illustration">
            </div>
            <div class="welcome-text">
                <h1>Sistem Catatan Proyek RPL</h1>
                <p>Kelola dan dokumentasikan semua proyek RPL Anda dalam satu platform yang mudah dan terorganisir.</p>
            </div>
        </div>

        <!-- RIGHT PANEL -->
        <div class="right-panel">
            <div class="login-card">
                <!-- Logo & Branding -->
                <div class="logo-section">
                    <div class="logo-icon">
                        <img src="{{ asset('images/logo-devspace.svg') }}" alt="DevSpace Logo">
                    </div>
                    <h2>Welcome</h2>
                    <p>Sign in to continue to DevSpace</p>
                </div>

                <!-- Alert Error (Tetap di dalam card) -->
                @if($errors->any())
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Login Form -->
                <form action="{{ route('login.process') }}" method="POST">
                    @csrf
                    
                    <div class="form-group">
                        <label class="form-label" for="email">Email</label>
                        <div class="input-wrapper">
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
                            <i class="bi bi-envelope icon-left"></i>
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-wrapper">
                            <input 
                                type="password" 
                                class="form-control @error('password') is-invalid @enderror" 
                                id="password" 
                                name="password" 
                                placeholder="••••••••"
                                required
                            >
                            <i class="bi bi-lock icon-left"></i>
                            <i class="bi bi-eye icon-right" id="togglePassword"></i>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn-login">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Masuk
                    </button>
                </form>

                <div class="divider">
                    <span>Belum punya akun?</span>
                </div>

                <div class="register-link">
                    <a href="{{ route('register') }}">Daftar sekarang</a>
                </div>
            </div>
        </div>
    </div>

    <!-- TOAST NOTIFICATION - DI LUAR login-wrapper, POSISI FIXED DI KANAN ATAS -->
    @if(session('success'))
        <div class="toast-notification" id="successToast">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
            <div class="toast-progress"></div>
        </div>
    @endif

    <script>
        // Toggle Password Visibility
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function (e) {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });

        // Toast Notification - Auto Show & Hide
        document.addEventListener('DOMContentLoaded', function() {
            const toast = document.getElementById('successToast');
            if (toast) {
                // Munculkan toast setelah 100ms (agar animasi smooth)
                setTimeout(() => {
                    toast.classList.add('show');
                }, 100);

                // Hilangkan toast setelah 4 detik
                setTimeout(() => {
                    toast.classList.remove('show');
                }, 4000);
            }
        });
    </script>
</body>
</html>