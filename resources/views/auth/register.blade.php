<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - DevSpace | Catatan Proyek RPL</title>
    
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

        /* CONTAINER UTAMA */
        .register-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
            background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 50%, #c7d2fe 100%);
            position: relative;
            overflow: hidden;
        }

        .register-wrapper::before {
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

        .register-wrapper::after {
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

        /* LEFT PANEL - Form Register */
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

        .register-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 45px 45px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1),
                        0 0 0 1px rgba(255, 255, 255, 0.5);
            width: 100%;
            max-width: 520px;
        }

        /* LOGO & HEADER SECTION */
        .logo-section {
            text-align: center;
            margin-bottom: 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .logo-icon {
            width: 240px;
            height: 60px;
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
            font-size: 1.7rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .logo-section p {
            color: #64748b;
            font-size: 0.92rem;
            font-weight: 400;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            color: #334155;
            font-weight: 600;
            font-size: 0.85rem;
            margin-bottom: 7px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.05rem;
            transition: all 0.3s ease;
        }

        .input-wrapper .icon-left {
            left: 15px;
            color: #94a3b8;
        }

        .input-wrapper .icon-right {
            right: 15px;
            left: auto;
            color: #94a3b8;
            cursor: pointer;
        }

        .input-wrapper .icon-right:hover {
            color: #6366f1;
        }

        .input-wrapper:focus-within .icon-left {
            color: #6366f1;
        }

        .form-control {
            width: 100%;
            padding: 12px 42px 12px 42px;
            border: 2px solid #e2e8f0;
            border-radius: 11px;
            font-size: 0.9rem;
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

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .btn-register {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 0.93rem;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 22px 0;
            color: #94a3b8;
            font-size: 0.83rem;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background-color: #e2e8f0;
        }

        .divider span { padding: 0 14px; }

        .login-link {
            text-align: center;
            color: #64748b;
            font-size: 0.9rem;
        }

        .login-link a {
            color: #6366f1;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover { color: #4f46e5; text-decoration: underline; }

        /* Alert Styles */
        .alert {
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.86rem;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-success { background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-danger { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        /* RIGHT PANEL - Ilustrasi */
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

        .illustration-container {
            max-width: 550px;
            width: 100%;
            margin-bottom: 35px;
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
            font-size: 2.1rem;
            font-weight: 700;
            margin-bottom: 14px;
            line-height: 1.3;
        }

        .welcome-text p {
            color: #4b5563;
            font-size: 1.02rem;
            line-height: 1.7;
            font-weight: 400;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .register-wrapper { flex-direction: column-reverse; padding: 40px 0; }
            .right-panel { padding: 20px 40px 30px; }
            .illustration-container { max-width: 350px; margin-bottom: 25px; }
            .welcome-text h1 { font-size: 1.7rem; }
            .left-panel { padding: 20px 30px 40px; }
            .register-card { padding: 40px 35px; }
        }

        @media (max-width: 576px) {
            .right-panel { padding: 20px 25px 30px; }
            .illustration-container { max-width: 280px; }
            .welcome-text h1 { font-size: 1.4rem; }
            .welcome-text p { font-size: 0.93rem; }
            .left-panel { padding: 10px 20px 40px; }
            .register-card { padding: 35px 25px; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
            .logo-icon { width: 200px; height: 50px; }
        }
    </style>
</head>
<body>
    <div class="register-wrapper">
        <!-- LEFT PANEL - Form Register -->
        <div class="left-panel">
            <div class="register-card">
                <!-- Logo & Branding -->
                <div class="logo-section">
                    <div class="logo-icon">
                        <img src="{{ asset('images/logo-devspace.svg') }}" alt="DevSpace Logo">
                    </div>
                    <h2>Create Account</h2>
                    <p>Join DevSpace to get started</p>
                </div>

                <!-- Alert Messages -->
                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle-fill"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Register Form -->
                <form action="{{ route('register.process') }}" method="POST">
                    @csrf
                    
                    <!-- Name Input -->
                    <div class="form-group">
                        <label class="form-label" for="name">Nama Lengkap</label>
                        <div class="input-wrapper">
                            <input 
                                type="text" 
                                class="form-control @error('name') is-invalid @enderror" 
                                id="name" 
                                name="name" 
                                value="{{ old('name') }}" 
                                placeholder="Masukkan nama lengkap"
                                required 
                                autofocus
                            >
                            <i class="bi bi-person icon-left"></i>
                        </div>
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email Input -->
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
                            >
                            <i class="bi bi-envelope icon-left"></i>
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password Input -->
                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-wrapper">
                            <input 
                                type="password" 
                                class="form-control @error('password') is-invalid @enderror" 
                                id="password" 
                                name="password" 
                                placeholder="Minimal 6 karakter"
                                required
                            >
                            <i class="bi bi-lock icon-left"></i>
                            <i class="bi bi-eye icon-right" id="togglePassword"></i>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Confirm Password Input -->
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                        <div class="input-wrapper">
                            <input 
                                type="password" 
                                class="form-control" 
                                id="password_confirmation" 
                                name="password_confirmation" 
                                placeholder="Ulangi password"
                                required
                            >
                            <i class="bi bi-lock icon-left"></i>
                            <i class="bi bi-eye icon-right" id="toggleConfirmPassword"></i>
                        </div>
                    </div>

                    <!-- Register Button -->
                    <button type="submit" class="btn-register">
                        <i class="bi bi-person-plus-fill"></i>
                        Daftar Sekarang
                    </button>
                </form>

                <!-- Divider -->
                <div class="divider">
                    <span>Sudah punya akun?</span>
                </div>

                <!-- Login Link -->
                <div class="login-link">
                    <a href="{{ route('login') }}">Login di sini</a>
                </div>
            </div>
        </div>

        <!-- RIGHT PANEL - Ilustrasi -->
        <div class="right-panel">
            <div class="illustration-container">
                <img src="{{ asset('images/undraw_join_niai.svg') }}" alt="Register Illustration">
            </div>
            <div class="welcome-text">
                <h1>Bergabunglah dengan DevSpace</h1>
                <p>Buat akun untuk mulai mencatat dan mengelola semua proyek RPL Anda dalam satu platform yang mudah dan terorganisir.</p>
            </div>
        </div>
    </div>

    <!-- Script untuk Toggle Show/Hide Password -->
    <script>
        // Toggle Password
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function (e) {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });

        // Toggle Confirm Password
        const toggleConfirmPassword = document.querySelector('#toggleConfirmPassword');
        const confirmPassword = document.querySelector('#password_confirmation');

        toggleConfirmPassword.addEventListener('click', function (e) {
            const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPassword.setAttribute('type', type);
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });
    </script>
</body>
</html>