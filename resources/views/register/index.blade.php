<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | FinansialKu</title>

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
        /* REGISTER WRAPPER */
        /* ========================= */
        .register-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 480px;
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
        /* REGISTER CARD */
        /* ========================= */
        .register-card {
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

        .register-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.3) 0%, transparent 70%);
            pointer-events: none;
        }

        .register-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 24px 64px rgba(0, 0, 0, 0.08);
        }

        /* ========================= */
        /* REGISTER HEADER */
        /* ========================= */
        .register-header {
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
            z-index: 1;
        }

        .register-header .icon-wrapper {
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

        .register-header .icon-wrapper i {
            font-size: 2.6rem;
            color: white;
        }

        .register-header h3 {
            font-weight: 800;
            color: #1a2634;
            font-size: 2rem;
            margin-bottom: 0.25rem;
            letter-spacing: -0.5px;
        }

        .register-header h3 span {
            color: #0b7e4b;
        }

        .register-header p {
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
        }

        .alert-custom ul {
            margin: 0;
            padding-left: 1.2rem;
        }

        .alert-custom ul li {
            margin-bottom: 2px;
        }

        .alert-danger-custom {
            background: #fee9e7;
            border-left: 4px solid #b91c1c;
            color: #991b1b;
        }

        .alert-danger-custom i {
            color: #b91c1c;
        }

        .alert-success-custom {
            background: #d1fae5;
            border-left: 4px solid #0b7e4b;
            color: #065f46;
        }

        .alert-success-custom i {
            color: #0b7e4b;
        }

        /* ========================= */
        /* FORM */
        /* ========================= */
        .form-group {
            margin-bottom: 1.25rem;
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

        .form-group label .required-star {
            color: #dc2626;
            font-weight: 700;
            margin-left: 2px;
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

        .invalid-feedback-custom {
            color: #dc2626;
            font-size: 0.85rem;
            margin-top: 0.4rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .invalid-feedback-custom i {
            font-size: 0.9rem;
        }

        .form-text-custom {
            color: #94a3b8;
            font-size: 0.8rem;
            margin-top: 0.4rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-text-custom i {
            color: #0b7e4b;
            font-size: 0.9rem;
        }

        /* Password Strength Indicator */
        .password-strength {
            margin-top: 0.5rem;
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .password-strength .bar {
            flex: 1;
            height: 4px;
            border-radius: 4px;
            background: #e9edf4;
            transition: all 0.3s ease;
        }

        .password-strength .bar.active.weak {
            background: #dc2626;
        }

        .password-strength .bar.active.medium {
            background: #f59e0b;
        }

        .password-strength .bar.active.strong {
            background: #0b7e4b;
        }

        .password-strength .text {
            font-size: 0.75rem;
            font-weight: 600;
            min-width: 50px;
            text-align: right;
        }

        .password-strength .text.weak { color: #dc2626; }
        .password-strength .text.medium { color: #f59e0b; }
        .password-strength .text.strong { color: #0b7e4b; }

        /* ========================= */
        /* BUTTON REGISTER */
        /* ========================= */
        .btn-register {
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

        .btn-register::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.15), transparent);
            transition: left 0.6s ease;
        }

        .btn-register:hover::before {
            left: 100%;
        }

        .btn-register:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 32px rgba(11, 126, 75, 0.35);
            color: white;
        }

        .btn-register:active {
            transform: scale(0.96);
        }

        .btn-register:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none !important;
        }

        .btn-register .spinner {
            display: none;
            animation: spin 1s linear infinite;
        }

        .btn-register.loading .spinner {
            display: inline-block;
        }

        .btn-register.loading .btn-text {
            display: none;
        }

        .btn-register.loading .btn-loading-text {
            display: inline-block;
        }

        .btn-register .btn-loading-text {
            display: none;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* ========================= */
        /* FOOTER */
        /* ========================= */
        .register-footer {
            text-align: center;
            margin-top: 1.5rem;
            color: #94a3b8;
            font-size: 0.85rem;
            position: relative;
            z-index: 1;
        }

        .register-footer i {
            color: #0b7e4b;
        }

        .register-footer .divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .register-footer .divider::before,
        .register-footer .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e9edf4;
        }

        .register-footer .version {
            font-size: 0.7rem;
            opacity: 0.5;
            margin-top: 0.3rem;
        }

        /* ========================= */
        /* LOGIN LINK */
        /* ========================= */
        .login-link {
            text-align: center;
            margin-top: 1.2rem;
            padding-top: 1.2rem;
            border-top: 1px solid #e9edf4;
            position: relative;
            z-index: 1;
        }

        .login-link a {
            color: #0b7e4b;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .login-link a:hover {
            color: #065f46;
            text-decoration: underline;
            transform: translateX(4px);
        }

        .login-link .text-muted {
            color: #94a3b8;
        }

        /* ========================= */
        /* RESPONSIVE */
        /* ========================= */
        @media (max-width: 576px) {
            .register-wrapper {
                padding: 1rem;
            }

            .register-card {
                padding: 1.8rem 1.5rem 2rem;
                border-radius: 24px;
            }

            .register-header .icon-wrapper {
                width: 64px;
                height: 64px;
                border-radius: 20px;
            }

            .register-header .icon-wrapper i {
                font-size: 2rem;
            }

            .register-header h3 {
                font-size: 1.5rem;
            }

            .register-header p {
                font-size: 0.85rem;
            }

            .form-control-custom {
                padding: 0.7rem 1rem;
                font-size: 0.95rem;
                border-radius: 14px;
            }

            .btn-register {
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

<div class="register-wrapper">

    <div class="register-card">

        {{-- Header --}}
        <div class="register-header">
            <div class="icon-wrapper">
                <i class="bi bi-person-plus"></i>
            </div>
            <h3>Finansial<span>Ku</span></h3>
            <p>Buat akun baru untuk mulai mengelola keuangan</p>
        </div>

        {{-- Alert Error --}}
        @if($errors->any())
            <div class="alert-custom alert-danger-custom">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <strong>Terjadi kesalahan!</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Alert Success --}}
        @if(session('success'))
            <div class="alert-custom alert-success-custom">
                <i class="bi bi-check-circle-fill"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        {{-- Form Register --}}
        <form action="{{ route('register.simpan') }}" method="POST" id="registerForm">
            @csrf

            <div class="form-group">
                <label for="name">
                    <i class="bi bi-person"></i> Nama Lengkap
                    <span class="required-star">*</span>
                </label>
                <div class="input-with-icon">
                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control form-control-custom @error('name') is-invalid @enderror"
                        placeholder="Masukkan nama lengkap"
                        value="{{ old('name') }}"
                        required
                        autofocus>
                    <i class="bi bi-person input-icon"></i>
                </div>
                @error('name')
                    <div class="invalid-feedback-custom">
                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">
                    <i class="bi bi-envelope"></i> Email
                    <span class="required-star">*</span>
                </label>
                <div class="input-with-icon">
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control form-control-custom @error('email') is-invalid @enderror"
                        placeholder="Masukkan email aktif"
                        value="{{ old('email') }}"
                        required>
                    <i class="bi bi-envelope input-icon"></i>
                </div>
                @error('email')
                    <div class="invalid-feedback-custom">
                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror
                <div class="form-text-custom">
                    <i class="bi bi-info-circle"></i> Email akan digunakan untuk login
                </div>
            </div>

            <div class="form-group">
                <label for="password">
                    <i class="bi bi-lock"></i> Password
                    <span class="required-star">*</span>
                </label>
                <div class="input-with-icon">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control form-control-custom @error('password') is-invalid @enderror"
                        placeholder="Minimal 8 karakter"
                        required>
                    <i class="bi bi-lock input-icon"></i>
                </div>
                @error('password')
                    <div class="invalid-feedback-custom">
                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror

                {{-- Password Strength Indicator --}}
                <div class="password-strength" id="passwordStrength">
                    <div class="bar" data-index="0"></div>
                    <div class="bar" data-index="1"></div>
                    <div class="bar" data-index="2"></div>
                    <div class="bar" data-index="3"></div>
                    <span class="text" id="strengthText">Lemah</span>
                </div>

                <div class="form-text-custom">
                    <i class="bi bi-shield-check"></i> Minimal 8 karakter dengan kombinasi huruf dan angka
                </div>
            </div>

            <div class="form-group">
                <label for="password_confirmation">
                    <i class="bi bi-check-circle"></i> Konfirmasi Password
                    <span class="required-star">*</span>
                </label>
                <div class="input-with-icon">
                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        class="form-control form-control-custom"
                        placeholder="Ketik ulang password"
                        required>
                    <i class="bi bi-check-circle input-icon"></i>
                </div>
            </div>

            <button type="submit" class="btn-register" id="registerBtn">
                <span class="spinner"><i class="bi bi-arrow-repeat"></i></span>
                <span class="btn-text"><i class="bi bi-person-plus"></i> Daftar Sekarang</span>
                <span class="btn-loading-text"><i class="bi bi-arrow-repeat spinner"></i> Memproses...</span>
            </button>

        </form>

        {{-- Link ke Login --}}
        <div class="login-link">
            <span class="text-muted">Sudah punya akun?</span>
            <a href="{{ route('login') }}">
                <i class="bi bi-box-arrow-in-right"></i> Login di sini
            </a>
        </div>

        {{-- Footer --}}
        <div class="register-footer">
            <div class="divider"></div>
            <div>
                <i class="bi bi-shield-check"></i> Data Anda aman & terpercaya
            </div>
            <div class="version">FinansialKu v1.0</div>
        </div>

    </div>

</div>

{{-- ========================= --}}
{{-- JAVASCRIPT - PASSWORD STRENGTH & LOADING --}}
{{-- ========================= --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('registerForm');
        const btn = document.getElementById('registerBtn');
        const password = document.getElementById('password');
        const passwordConfirm = document.getElementById('password_confirmation');
        const strengthBars = document.querySelectorAll('#passwordStrength .bar');
        const strengthText = document.getElementById('strengthText');

        // =========================
        // PASSWORD STRENGTH CHECKER
        // =========================
        function checkPasswordStrength(pass) {
            let score = 0;

            if (pass.length >= 8) score++;
            if (pass.length >= 12) score++;
            if (/[a-z]/.test(pass) && /[A-Z]/.test(pass)) score++;
            if (/\d/.test(pass)) score++;
            if (/[!@#$%^&*(),.?":{}|<>]/.test(pass)) score++;

            // Normalize score to 0-4
            return Math.min(4, score);
        }

        function updateStrengthIndicator(pass) {
            const strength = checkPasswordStrength(pass);

            // Reset semua bar
            strengthBars.forEach(bar => {
                bar.classList.remove('active', 'weak', 'medium', 'strong');
            });

            // Aktifkan bar sesuai strength
            let level = 'weak';
            let text = 'Lemah';

            if (strength >= 4) {
                level = 'strong';
                text = 'Kuat';
            } else if (strength >= 3) {
                level = 'medium';
                text = 'Sedang';
            } else if (strength >= 1) {
                level = 'weak';
                text = 'Lemah';
            }

            for (let i = 0; i < strength; i++) {
                strengthBars[i].classList.add('active', level);
            }

            strengthText.textContent = text;
            strengthText.className = 'text ' + level;
        }

        password.addEventListener('input', function() {
            const pass = this.value;
            if (pass.length > 0) {
                updateStrengthIndicator(pass);
            } else {
                strengthBars.forEach(bar => {
                    bar.classList.remove('active', 'weak', 'medium', 'strong');
                });
                strengthText.textContent = 'Lemah';
                strengthText.className = 'text weak';
            }
        });

        // =========================
        // FORM SUBMIT - LOADING STATE
        // =========================
        form.addEventListener('submit', function(e) {
            // Validasi sederhana
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const pass = password.value.trim();
            const passConfirm = passwordConfirm.value.trim();

            if (!name || !email || !pass || !passConfirm) {
                e.preventDefault();
                return;
            }

            if (pass !== passConfirm) {
                e.preventDefault();
                alert('Password dan konfirmasi password tidak sesuai!');
                return;
            }

            if (pass.length < 8) {
                e.preventDefault();
                alert('Password minimal 8 karakter!');
                return;
            }

            btn.classList.add('loading');
            btn.disabled = true;
        });

        // =========================
        // PASSWORD CONFIRMATION VALIDATION
        // =========================
        passwordConfirm.addEventListener('input', function() {
            if (this.value.length > 0 && this.value !== password.value) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });

        password.addEventListener('input', function() {
            if (passwordConfirm.value.length > 0 && passwordConfirm.value !== this.value) {
                passwordConfirm.classList.add('is-invalid');
            } else {
                passwordConfirm.classList.remove('is-invalid');
            }
        });
    });
</script>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>
