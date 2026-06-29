<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Budget | FinansialKu</title>

    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css','resources/js/app.js'])

    <style>
        body {
            background: #f4f7fc;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .page-wrapper {
            max-width: 700px;
            margin: 0 auto;
            padding: 2rem 1rem;
            width: 100%;
        }

        /* Card Utama */
        .main-card {
            background: #ffffff;
            border: none;
            border-radius: 28px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.06);
            overflow: hidden;
            transition: box-shadow 0.2s ease;
        }

        .main-card:hover {
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.08);
        }

        /* Header Card */
        .card-header-custom {
            background: linear-gradient(135deg, #b45309 0%, #92400e 100%);
            padding: 1.5rem 2rem;
            border-bottom: none;
        }

        .card-header-custom h5 {
            color: white;
            font-weight: 700;
            font-size: 1.5rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card-header-custom h5 i {
            font-size: 1.8rem;
        }

        /* Body Card */
        .card-body-custom {
            padding: 2rem 2rem 2.2rem;
        }

        /* Alert Error */
        .alert-error {
            border: none;
            border-radius: 16px;
            padding: 1rem 1.4rem;
            background: #fee9e7;
            color: #991b1b;
            font-weight: 500;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
            margin-bottom: 1.8rem;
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

        /* Form Group */
        .form-group-custom {
            margin-bottom: 1.5rem;
        }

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
            color: #b45309;
        }

        .form-control-custom {
            border: 2px solid #e9edf4;
            border-radius: 16px;
            padding: 0.8rem 1.2rem;
            font-size: 1rem;
            transition: all 0.2s ease;
            background: #fafcff;
            color: #1a2634;
        }

        .form-control-custom:focus {
            border-color: #b45309;
            box-shadow: 0 0 0 4px rgba(180, 83, 9, 0.1);
            background: #ffffff;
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

        /* Tombol */
        .btn-group-custom {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 0.5rem;
        }

        .btn-simpan {
            background: #b45309;
            border: none;
            padding: 0.7rem 2.5rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 1rem;
            color: white;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(180, 83, 9, 0.25);
            flex: 1;
            justify-content: center;
            min-width: 140px;
        }

        .btn-simpan:hover {
            background: #92400e;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(180, 83, 9, 0.3);
            color: white;
        }

        .btn-simpan:active {
            transform: translateY(0);
        }

        .btn-batal {
            background: #f1f4fa;
            border: 2px solid #e9edf4;
            padding: 0.7rem 2.5rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 1rem;
            color: #475569;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            flex: 1;
            justify-content: center;
            min-width: 140px;
            text-decoration: none;
        }

        .btn-batal:hover {
            background: #e9edf4;
            border-color: #d0dbe8;
            color: #1a2634;
            transform: translateY(-2px);
        }

        /* Responsif */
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

            .btn-simpan, .btn-batal {
                padding: 0.6rem 1.5rem;
                font-size: 0.9rem;
                min-width: 100px;
            }
        }

        @media (max-width: 576px) {
            .btn-group-custom {
                flex-direction: column;
            }

            .btn-simpan, .btn-batal {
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
        }
    </style>
</head>
<body>

<div class="page-wrapper">

    <div class="main-card">

        {{-- Header --}}
        <div class="card-header-custom">
            <h5>
                <i class="bi bi-plus-circle"></i>
                Tambah Budget
            </h5>
        </div>

        {{-- Body --}}
        <div class="card-body-custom">

            {{-- Error Validation --}}
            @if($errors->any())
                <div class="alert-error">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>
                        <strong>Perhatikan:</strong>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- Form --}}
            <form action="/budget/simpan" method="POST">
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
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $item)
                            <option
                                value="{{ $item->id }}"
                                {{ old('kategori_id') == $item->id ? 'selected' : '' }}>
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
                    <select
                        name="bulan"
                        id="bulan"
                        class="form-control form-control-custom"
                        required>
                        @for($i = 1; $i <= 12; $i++)
                            <option
                                value="{{ $i }}"
                                {{ old('bulan', date('n')) == $i ? 'selected' : '' }}>
                                {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                            </option>
                        @endfor
                    </select>
                </div>

                {{-- Tahun --}}
                <div class="form-group-custom">
                    <label for="tahun">
                        <i class="bi bi-calendar"></i> Tahun
                    </label>
                    <input
                        type="number"
                        name="tahun"
                        id="tahun"
                        class="form-control form-control-custom"
                        value="{{ old('tahun', date('Y')) }}"
                        placeholder="Contoh: 2024"
                        required
                        min="2000"
                        max="2100">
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
                        value="{{ old('nominal') }}"
                        placeholder="Contoh: 500000"
                        required
                        min="1"
                        step="1">
                </div>

                {{-- Tombol --}}
                <div class="btn-group-custom">
                    <button type="submit" class="btn-simpan">
                        <i class="bi bi-check-lg"></i> Simpan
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
