<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori | FinansialKu</title>

    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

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
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            padding: 1.5rem 2rem;
            border-bottom: none;
        }

        .card-header-custom h4 {
            color: white;
            font-weight: 700;
            font-size: 1.5rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card-header-custom h4 i {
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
            margin-bottom: 1.8rem;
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
            color: #f59e0b;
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
            border-color: #f59e0b;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
            background: #ffffff;
        }

        .form-control-custom::placeholder {
            color: #aab7c9;
        }

        /* Info ID */
        .info-id {
            background: #f1f4fa;
            border-radius: 12px;
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
            color: #475569;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 1.5rem;
        }

        .info-id i {
            color: #6c7a8a;
        }

        .info-id strong {
            color: #1a2634;
        }

        /* Tombol */
        .btn-group-custom {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 0.5rem;
        }

        .btn-simpan {
            background: #f59e0b;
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
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
            flex: 1;
            justify-content: center;
            min-width: 140px;
        }

        .btn-simpan:hover {
            background: #d97706;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3);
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

            .card-header-custom h4 {
                font-size: 1.2rem;
            }

            .card-header-custom h4 i {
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

            .info-id {
                font-size: 0.8rem;
                padding: 0.4rem 0.8rem;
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

            .card-header-custom h4 {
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
            <h4>
                <i class="bi bi-pencil-square"></i>
                Edit Kategori
            </h4>
        </div>

        {{-- Body --}}
        <div class="card-body-custom">

            {{-- Info ID --}}
            <div class="info-id">
                <i class="bi bi-hash"></i>
                ID Kategori: <strong>#{{ $kategori->id }}</strong>
            </div>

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
            <form action="/kategori/update/{{ $kategori->id }}" method="POST">
                @csrf

                <div class="form-group-custom">
                    <label for="namaKategori">
                        <i class="bi bi-tag"></i> Nama Kategori
                    </label>
                    <input
                        type="text"
                        name="nama"
                        id="namaKategori"
                        class="form-control form-control-custom"
                        value="{{ old('nama', $kategori->nama) }}"
                        placeholder="Contoh: Makanan, Transportasi, Gaji"
                        required
                        autofocus>
                </div>

                <div class="btn-group-custom">
                    <button type="submit" class="btn-simpan">
                        <i class="bi bi-check-lg"></i> Update
                    </button>
                    <a href="/kategori" class="btn-batal">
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
