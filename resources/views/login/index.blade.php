<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | FinansialKu</title>

    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f0f4f8 0%, #dbeafe 50%, #e0e7ff 100%);
            position: relative;
            overflow: hidden;
        }

        /* ========================= */
        /* ANIMATED BACKGROUND */
        /* ========================= */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .bg-animation .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.3;
            animation: floatOrb 25s ease-in-out infinite;
        }

        .bg-animation .orb:nth-child(1) {
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(11, 126, 75, 0.15), rgba(11, 126, 75, 0.02));
            top: -15%;
            right: -10%;
            animation-delay: 0s;
        }

        .bg-animation .orb:nth-child(2) {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(29, 78, 216, 0.12), rgba(29, 78, 216, 0.02));
            bottom: -15%;
            left: -10%;
            animation-delay: -5s;
        }

        .bg-animation .orb:nth-child(3) {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(124, 58, 237, 0.10), rgba(124, 58, 237, 0.02));
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: -10s;
        }

        .bg-animation .orb:nth-child(4) {
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.08), rgba(245, 158, 11, 0.02));
            top: 20%;
            right: 20%;
            animation-delay: -7s;
        }

        @keyframes floatOrb {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(40px, -60px) scale(1.15); }
            50% { transform: translate(-30px, 40px) scale(0.85); }
            75% { transform: translate(50px, 30px) scale(1.1); }
        }

        /* ========================= */
        /* LOGIN WRAPPER */
        /* ========================= */
        .login-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            padding: 1.5rem;
            animation: fadeInUp 0.8s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* ========================= */
        /* LOGIN CARD */
        /* ========================= */
        .login-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 32px;
            padding: 2.5rem 2.5rem 2.8rem;
            box-shadow: 0 16px 48px rgba(0, 0, 0, 0.06);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.3) 0%, transparent 70%);
            pointer-events: none;
        }

        .login-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 24px 64px rgba(0, 0, 0, 0.08);
        }

        /* ========================= */
        /* LOGIN HEADER */
        /* ========================= */
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
            z-index: 1;
        }

        .login-header .icon-wrapper {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #0b7e4b, #0ea85e);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            box-shadow: 0 8px 32px rgba(11, 126, 75, 0.2);
            position: relative;
            animation: pulseGlow 3s ease-in-out infinite;
        }

        @keyframes pulseGlow {
            0%, 100% { box-shadow: 0 8px 32px rgba(11, 126, 75, 0.2); }
            50% { box-shadow: 0 8px 48px rgba(11, 126, 75, 0.35); }
        }

        .login-header .icon-wrapper i {
            font-size: 2.6rem;
            color: white;
        }

        .login-header h3 {
            font-weight: 800;
            color: #1a2634;
            font-size: 2rem;
            margin-bottom: 0.25rem;
            letter-spacing: -0.5px;
        }

        .login-header h3 span {
            color: #0b7e4b;
        }

        .login-header p {
            color: #6c7a8a;
            font-size: 0.95rem;
            margin-bottom: 0;
        }

        /* ========================= */
        /* ALERT */
        /* ========================= */
        .alert-custom {
            border: none;
            border-radius: 16px;
            padding: 0.9rem 1.2rem;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 1.5rem;
            background: #fee9e7;
            border-left: 4px solid #b91c1c;
            color: #991b1b;
            animation: shakeAlert 0.5s ease;
        }

        @keyframes shakeAlert {
            0%, 100% { transform: translateX(0); }
            20% { transform: translateX(-6px); }
            40% { transform: translateX(6px); }
            60% { transform: translateX(-3px); }
            80% { transform: translateX(3px); }
        }

        .alert-custom i {
            font-size: 1.3rem;
            margin-top: 2px;
            color: #b91c1c;
        }

        .alert-custom ul {
            margin: 0;
            padding-left: 1.2rem;
        }

        .alert-custom ul li {
            margin-bottom: 2px;
        }

        /* Alert Success */
        .alert-success-custom {
            border: none;
            border-radius: 16px;
            padding: 0.9rem 1.2rem;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 1.5rem;
            background: #d1fae5;
            border-left: 4px solid #0b7e4b;
            color: #065f46;
        }

        .alert-success-custom i {
            font-size: 1.3rem;
            margin-top: 2px;
            color: #0b7e4b;
        }

        /* ========================= */
        /* FORM */
        /* ========================= */
        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 1;
        }

        .form-group label {
            font-weight: 600;
            color: #1a2634;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-group label i {
            color: #0b7e4b;
        }

        .form-control-custom {
            border: 2px solid #e9edf4;
            border-radius: 16px;
            padding: 0.85rem 1.2rem;
            font-size: 1rem;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            background: #fafcff;
            color: #1a2634;
            width: 100%;
        }

        .form-control-custom::placeholder {
            color: #aab7c9;
        }

        .form-control-custom:focus {
            border-color: #0b7e4b;
            box-shadow: 0 0 0 4px rgba(11, 126, 75, 0.08);
            background: #ffffff;
            outline: none;
        }

        .form-control-custom.is-invalid {
            border-color: #dc2626;
        }

        .form-control-custom.is-invalid:focus {
            box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.08);
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon .form-control-custom {
            padding-left: 3rem;
        }

        .input-with-icon .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #aab7c9;
            font-size: 1.2rem;
            pointer-events: none;
            transition: color 0.3s ease;
        }

        .input-with-icon .form-control-custom:focus ~ .input-icon {
            color: #0b7e4b;
        }

        /* ========================= */
        /* BUTTON LOGIN */
        /* ========================= */
        .btn-login {
            background: linear-gradient(135deg, #0b7e4b, #0ea85e);
            border: none;
            padding: 0.85rem;
            border-radius: 40px;
            font-weight: 700;
            font-size: 1.05rem;
            color: white;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 4px 20px rgba(11, 126, 75, 0.25);
            margin-top: 0.5rem;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.15), transparent);
            transition: left 0.6s ease;
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 32px rgba(11, 126, 75, 0.35);
            color: white;
        }

        .btn-login:active {
            transform: scale(0.96);
        }

        .btn-login:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none !important;
        }

        .btn-login .spinner {
            display: none;
            animation: spin 1s linear infinite;
        }

        .btn-login.loading .spinner {
            display: inline-block;
        }

        .btn-login.loading .btn-text {
            display: none;
        }

        .btn-login.loading .btn-loading-text {
            display: inline-block;
        }

        .btn-login .btn-loading-text {
            display: none;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* ========================= */
        /* FOOTER */
        /* ========================= */
        .login-footer {
            text-align: center;
            margin-top: 1.5rem;
            color: #94a3b8;
            font-size: 0.85rem;
            position: relative;
            z-index: 1;
        }

        .login-footer i {
            color: #0b7e4b;
        }

        .login-footer .divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .login-footer .divider::before,
        .login-footer .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e9edf4;
        }

        .login-footer .version {
            font-size: 0.7rem;
            opacity: 0.5;
            margin-top: 0.3rem;
        }

        /* Link Register */
        .register-link {
            text-align: center;
            margin-top: 1.2rem;
            padding-top: 1.2rem;
            border-top: 1px solid #e9edf4;
            position: relative;
            z-index: 1;
        }

        .register-link a {
            color: #0b7e4b;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .register-link a:hover {
            color: #065f46;
            text-decoration: underline;
            transform: translateX(4px);
        }

        .register-link .text-muted {
            color: #94a3b8;
        }

        /* ========================= */
        /* RESPONSIVE */
        /* ========================= */
        @media (max-width: 576px) {
            .login-wrapper {
                padding: 1rem;
            }

            .login-card {
                padding: 1.8rem 1.5rem 2rem;
                border-radius: 24px;
            }

            .login-header .icon-wrapper {
                width: 64px;
                height: 64px;
                border-radius: 20px;
            }

            .login-header .icon-wrapper i {
                font-size: 2rem;
            }

            .login-header h3 {
                font-size: 1.5rem;
            }

            .login-header p {
                font-size: 0.85rem;
            }

            .form-control-custom {
                padding: 0.7rem 1rem;
                font-size: 0.95rem;
                border-radius: 14px;
            }

            .btn-login {
                padding: 0.7rem;
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body>

{{-- Animated Background --}}
<div class="bg-animation">
    <div class="orb"></div>
    <div class="orb"></div>
    <div class="orb"></div>
    <div class="orb"></div>
</div>

<div class="login-wrapper">

    <div class="login-card">

        {{-- Header --}}
        <div class="login-header">
            <div class="icon-wrapper">
                <i class="bi bi-wallet2"></i>
            </div>
            <h3>Finansial<span>Ku</span></h3>
            <p>Kelola keuangan Anda dengan mudah</p>
        </div>

        {{-- Alert Success dari Register --}}
        @if(session('success'))
            <div class="alert-success-custom">
                <i class="bi bi-check-circle-fill"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        {{-- Alert Error --}}
        @if(session('error'))
            <div class="alert-custom">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        {{-- Validation Error --}}
        @if($errors->any())
            <div class="alert-custom">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Form Login --}}
        <form action="{{ route('login') }}" method="POST" id="loginForm">
            @csrf

            <div class="form-group">
                <label for="email">
                    <i class="bi bi-envelope"></i> Email
                </label>
                <div class="input-with-icon">
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control form-control-custom @error('email') is-invalid @enderror"
                        placeholder="Masukkan Email"
                        value="{{ old('email') }}"
                        required
                        autofocus>
                    <i class="bi bi-envelope input-icon"></i>
                </div>
                @error('email')
                    <div class="text-danger mt-1" style="font-size: 0.85rem;">
                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">
                    <i class="bi bi-lock"></i> Password
                </label>
                <div class="input-with-icon">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control form-control-custom @error('password') is-invalid @enderror"
                        placeholder="Masukkan Password"
                        required>
                    <i class="bi bi-lock input-icon"></i>
                </div>
                @error('password')
                    <div class="text-danger mt-1" style="font-size: 0.85rem;">
                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn-login" id="loginBtn">
                <span class="spinner"><i class="bi bi-arrow-repeat"></i></span>
                <span class="btn-text"><i class="bi bi-box-arrow-in-right"></i> Login</span>
                <span class="btn-loading-text"><i class="bi bi-arrow-repeat spinner"></i> Memproses...</span>
            </button>

        </form>

        {{-- Link ke Register --}}
        <div class="register-link">
            <span class="text-muted">Belum punya akun?</span>
            <a href="{{ route('register') }}">
                <i class="bi bi-person-plus"></i> Daftar Sekarang
            </a>
        </div>

        {{-- Footer --}}
        <div class="login-footer">
            <div class="divider"></div>
            <div>
                <i class="bi bi-shield-check"></i> Aman & Terpercaya
            </div>
            <div class="version">FinansialKu v1.0</div>
        </div>

    </div>

</div>

{{-- ========================= --}}
{{-- JAVASCRIPT - LOADING STATE --}}
{{-- ========================= --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('loginForm');
        const btn = document.getElementById('loginBtn');

        form.addEventListener('submit', function(e) {
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value.trim();

            if (!email || !password) {
                e.preventDefault();
                return;
            }

            btn.classList.add('loading');
            btn.disabled = true;
        });
    });
</script>

{{-- Bootstrap JS (optional) --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>
