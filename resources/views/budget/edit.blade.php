<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Budget | FinansialKu</title>

    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css','resources/js/app.js'])

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f0f4f8 0%, #dbeafe 50%, #e0e7ff 100%);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated Background */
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
            animation: floatOrb 20s ease-in-out infinite;
        }

        .bg-animation .orb:nth-child(1) {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(11, 126, 75, 0.12), transparent);
            top: -10%;
            right: -10%;
            animation-delay: 0s;
        }

        .bg-animation .orb:nth-child(2) {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.10), transparent);
            bottom: -10%;
            left: -10%;
            animation-delay: -5s;
        }

        .bg-animation .orb:nth-child(3) {
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(124, 58, 237, 0.08), transparent);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: -10s;
        }

        @keyframes floatOrb {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(30px, -40px) scale(1.1); }
            50% { transform: translate(-20px, 30px) scale(0.9); }
            75% { transform: translate(40px, 20px) scale(1.05); }
        }

        .page-wrapper {
            max-width: 700px;
            margin: 0 auto;
            padding: 2rem 1rem;
            width: 100%;
            position: relative;
            z-index: 1;
        }

        /* Card Utama */
        .main-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 28px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.06);
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            animation: fadeInUp 0.8s ease;
        }

        .main-card:hover {
            box-shadow: 0 16px 48px rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Header Card - Warna Kuning/Orange untuk Edit */
        .card-header-custom {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 50%, #fbbf24 100%);
            background-size: 200% 200%;
            animation: gradientMove 4s ease infinite;
            padding: 1.5rem 2rem;
            border-bottom: none;
            position: relative;
            overflow: hidden;
        }

        .card-header-custom::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }

        @keyframes gradientMove {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .card-header-custom h5 {
            color: white;
            font-weight: 800;
            font-size: 1.5rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 1;
        }

        .card-header-custom h5 i {
            font-size: 1.8rem;
            animation: pulseIcon 2s ease-in-out infinite;
        }

        @keyframes pulseIcon {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* ID Badge */
        .id-badge {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            padding: 0.3rem 1rem;
            border-radius: 40px;
            font-size: 0.75rem;
            font-weight: 600;
            color: white;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-left: auto;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Body Card */
        .card-body-custom {
            padding: 2rem 2rem 2.2rem;
        }

        /* ========================= */
        /* ALERT ERROR */
        /* ========================= */
        .alert-error {
            border: none;
            border-radius: 16px;
            padding: 1rem 1.4rem;
            background: rgba(254, 233, 231, 0.8);
            backdrop-filter: blur(5px);
            color: #991b1b;
            font-weight: 500;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            margin-bottom: 1.8rem;
            border-left: 4px solid #b91c1c;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-error i {
            font-size: 1.4rem;
            margin-top: 2px;
        }

        .alert-error ul {
            margin: 0;
            padding-left: 1.2rem;
        }

        .alert-error ul li {
            margin-bottom: 2px;
        }

        /* ========================= */
        /* FORM GROUP */
        /* ========================= */
        .form-group-custom {
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.6s ease both;
        }

        .form-group-custom:nth-child(1) { animation-delay: 0.1s; }
        .form-group-custom:nth-child(2) { animation-delay: 0.15s; }
        .form-group-custom:nth-child(3) { animation-delay: 0.2s; }
        .form-group-custom:nth-child(4) { animation-delay: 0.25s; }

        .form-group-custom label {
            font-weight: 600;
            color: #1a2634;
            font-size: 0.95rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-group-custom label i {
            color: #f59e0b;
        }

        .form-control-custom {
            border: 2px solid rgba(233, 237, 244, 0.5);
            border-radius: 16px;
            padding: 0.8rem 1.2rem;
            font-size: 1rem;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(5px);
            color: #1a2634;
            width: 100%;
        }

        .form-control-custom:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
            background: rgba(255, 255, 255, 0.8);
            transform: scale(1.01);
        }

        .form-control-custom::placeholder {
            color: #aab7c9;
        }

        select.form-control-custom {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236c7a8a' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1.2rem center;
            padding-right: 2.5rem;
            cursor: pointer;
        }

        input[type="number"].form-control-custom {
            -moz-appearance: textfield;
        }

        input[type="number"].form-control-custom::-webkit-outer-spin-button,
        input[type="number"].form-control-custom::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* ========================= */
        /* BUTTON */
        /* ========================= */
        .btn-group-custom {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 0.5rem;
            animation: fadeInUp 0.6s ease 0.3s both;
        }

        .btn-update {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 50%, #fbbf24 100%);
            background-size: 200% 200%;
            animation: gradientMove 4s ease infinite;
            border: none;
            padding: 0.8rem 2.5rem;
            border-radius: 40px;
            font-weight: 700;
            font-size: 1rem;
            color: white;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 4px 16px rgba(245, 158, 11, 0.3);
            flex: 1;
            justify-content: center;
            min-width: 140px;
            position: relative;
            overflow: hidden;
        }

        .btn-update::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .btn-update:hover::before {
            left: 100%;
        }

        .btn-update:hover {
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 8px 28px rgba(245, 158, 11, 0.4);
            color: white;
        }

        .btn-update:active {
            transform: scale(0.95);
        }

        .btn-batal {
            background: rgba(241, 244, 250, 0.6);
            backdrop-filter: blur(5px);
            border: 2px solid rgba(233, 237, 244, 0.3);
            padding: 0.8rem 2.5rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 1rem;
            color: #475569;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            flex: 1;
            justify-content: center;
            min-width: 140px;
            text-decoration: none;
        }

        .btn-batal:hover {
            background: rgba(238, 242, 247, 0.9);
            border-color: #d0dbe8;
            color: #1a2634;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        }

        /* ========================= */
        /* RESPONSIVE */
        /* ========================= */
        @media (max-width: 768px) {
            .page-wrapper {
                padding: 1rem 0.75rem;
            }

            .card-header-custom {
                padding: 1.2rem 1.2rem;
            }

            .card-header-custom h5 {
                font-size: 1.2rem;
            }

            .card-header-custom h5 i {
                font-size: 1.4rem;
            }

            .id-badge {
                font-size: 0.65rem;
                padding: 0.2rem 0.8rem;
            }

            .card-body-custom {
                padding: 1.5rem 1.2rem 1.8rem;
            }

            .form-group-custom label {
                font-size: 0.85rem;
            }

            .form-control-custom {
                padding: 0.7rem 1rem;
                font-size: 0.95rem;
                border-radius: 14px;
            }

            .btn-update, .btn-batal {
                padding: 0.6rem 1.5rem;
                font-size: 0.9rem;
                min-width: 100px;
            }
        }

        @media (max-width: 576px) {
            .btn-group-custom {
                flex-direction: column;
            }

            .btn-update, .btn-batal {
                width: 100%;
                flex: none;
            }

            .card-header-custom h5 {
                font-size: 1.1rem;
            }

            .alert-error {
                font-size: 0.9rem;
                padding: 0.8rem 1rem;
            }

            .id-badge {
                font-size: 0.6rem;
                padding: 0.15rem 0.6rem;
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
</div>

<div class="page-wrapper">

    <div class="main-card">

        {{-- Header --}}
        <div class="card-header-custom">
            <h5>
                <i class="bi bi-pencil-square"></i>
                Edit Budget
                <span class="id-badge">
                    <i class="bi bi-hash"></i>
                    ID: {{ $budget->id }}
                </span>
            </h5>
        </div>

        {{-- Body --}}
        <div class="card-body-custom">

            {{-- Error Validation --}}
            @if ($errors->any())
                <div class="alert-error">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>
                        <strong>Perhatikan:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- Form --}}
            <form action="/budget/update/{{ $budget->id }}" method="POST">
                @csrf

                {{-- Kategori --}}
                <div class="form-group-custom">
                    <label for="kategori">
                        <i class="bi bi-folder"></i> Kategori
                    </label>
                    <select
                        name="kategori_id"
                        id="kategori"
                        class="form-control form-control-custom"
                        required>
                        @foreach($kategori as $item)
                            <option
                                value="{{ $item->id }}"
                                {{ $item->id == $budget->kategori_id ? 'selected' : '' }}>
                                {{ $item->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Bulan --}}
                <div class="form-group-custom">
                    <label for="bulan">
                        <i class="bi bi-calendar-month"></i> Bulan
                    </label>
                    @php
                        $bulan = [
                            1=>'Januari', 2=>'Februari', 3=>'Maret',
                            4=>'April', 5=>'Mei', 6=>'Juni',
                            7=>'Juli', 8=>'Agustus', 9=>'September',
                            10=>'Oktober', 11=>'November', 12=>'Desember'
                        ];
                    @endphp
                    <select
                        name="bulan"
                        id="bulan"
                        class="form-control form-control-custom"
                        required>
                        @foreach($bulan as $angka => $nama)
                            <option
                                value="{{ $angka }}"
                                {{ $budget->bulan == $angka ? 'selected' : '' }}>
                                {{ $nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tahun --}}
                <div class="form-group-custom">
                    <label for="tahun">
                        <i class="bi bi-calendar-year"></i> Tahun
                    </label>
                    <input
                        type="number"
                        name="tahun"
                        id="tahun"
                        class="form-control form-control-custom"
                        value="{{ $budget->tahun }}"
                        placeholder="Contoh: 2024"
                        min="2000"
                        max="2100"
                        required>
                </div>

                {{-- Nominal --}}
                <div class="form-group-custom">
                    <label for="nominal">
                        <i class="bi bi-currency-dollar"></i> Nominal Budget
                    </label>
                    <input
                        type="number"
                        name="nominal"
                        id="nominal"
                        class="form-control form-control-custom"
                        value="{{ $budget->nominal }}"
                        placeholder="Contoh: 500000"
                        min="1"
                        step="1"
                        required>
                </div>

                {{-- Tombol --}}
                <div class="btn-group-custom">
                    <button type="submit" class="btn-update">
                        <i class="bi bi-check-lg"></i> Update
                    </button>
                    <a href="/budget" class="btn-batal">
                        <i class="bi bi-x-lg"></i> Batal
                    </a>
                </div>

            </form>

        </div>

    </div>

</div>

{{-- Bootstrap JS (optional) --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>


