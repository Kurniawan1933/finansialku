<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Budget | FinansialKu</title>

    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css','resources/js/app.js'])

    <style>
        body {
            background: #f4f7fc;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .page-wrapper {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        /* Card Utama */
        .main-card {
            background: #ffffff;
            border: none;
            border-radius: 28px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            padding: 1.8rem 1.8rem 2.2rem;
            transition: box-shadow 0.2s ease;
        }

        .main-card:hover {
            box-shadow: 0 8px 28px rgba(0, 0, 0, 0.06);
        }

        /* Header */
        .page-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.8rem;
            gap: 1rem;
        }

        .page-header h3 {
            font-weight: 700;
            font-size: 1.7rem;
            color: #1a2634;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .page-header h3 i {
            color: #b45309;
            font-size: 1.8rem;
        }

        .btn-group-header {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .btn-tambah {
            background: #b45309;
            border: none;
            padding: 0.6rem 1.6rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.95rem;
            color: white;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            box-shadow: 0 4px 10px rgba(180, 83, 9, 0.2);
            text-decoration: none;
        }

        .btn-tambah:hover {
            background: #92400e;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(180, 83, 9, 0.25);
            color: white;
        }

        .btn-dashboard {
            background: #1d4ed8;
            border: none;
            padding: 0.6rem 1.6rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.95rem;
            color: white;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            box-shadow: 0 4px 10px rgba(29, 78, 216, 0.2);
            text-decoration: none;
        }

        .btn-dashboard:hover {
            background: #1a3fa8;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(29, 78, 216, 0.25);
            color: white;
        }

        /* Alert */
        .alert-custom {
            border: none;
            border-radius: 16px;
            padding: 1rem 1.4rem;
            background: #e3f5ec;
            color: #0b5e3b;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
            margin-bottom: 1.8rem;
        }

        .alert-custom i {
            font-size: 1.4rem;
        }

        /* Tabel */
        .table-custom {
            border-collapse: separate;
            border-spacing: 0 6px;
            margin-bottom: 0;
        }

        .table-custom thead th {
            background: transparent;
            color: #475569;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-bottom: 2px solid #e9edf4;
            padding: 0.8rem 0.8rem 0.8rem 0;
            text-align: left;
        }

        .table-custom thead th:last-child {
            text-align: center;
        }

        .table-custom tbody tr {
            background: #ffffff;
            border-radius: 16px;
            transition: all 0.15s ease;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.01);
        }

        .table-custom tbody tr:hover {
            background: #fafcff;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
            transform: scale(1.002);
        }

        .table-custom tbody td {
            padding: 0.9rem 0.8rem 0.9rem 0;
            border: none;
            vertical-align: middle;
            border-bottom: 1px solid #f1f4fa;
        }

        .table-custom tbody td:last-child {
            text-align: center;
        }

        .table-custom tbody tr:last-child td {
            border-bottom: none;
        }

        .badge-no {
            background: #eef2f7;
            color: #1a2634;
            padding: 0.3rem 0.9rem;
            border-radius: 40px;
            font-weight: 500;
            font-size: 0.85rem;
            display: inline-block;
        }

        .badge-kategori {
            background: #fef3c7;
            color: #92400e;
            padding: 0.3rem 1rem;
            border-radius: 40px;
            font-weight: 500;
            font-size: 0.85rem;
            display: inline-block;
        }

        .badge-budget {
            background: #e3edfc;
            color: #1d4ed8;
            padding: 0.3rem 1rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.9rem;
            display: inline-block;
        }

        /* Tombol aksi */
        .btn-aksi {
            padding: 0.35rem 0.9rem;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border: none;
            transition: all 0.15s ease;
            text-decoration: none;
        }

        .btn-edit {
            background: #fef3c7;
            color: #92400e;
        }

        .btn-edit:hover {
            background: #fde68a;
            color: #78350f;
            transform: translateY(-2px);
        }

        .btn-hapus {
            background: #fee2e2;
            color: #991b1b;
        }

        .btn-hapus:hover {
            background: #fca5a5;
            color: #7f1d1d;
            transform: translateY(-2px);
        }

        .aksi-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .aksi-wrapper form {
            margin: 0;
            display: inline;
        }

        /* Empty state */
        .empty-state {
            padding: 3rem 1rem;
            color: #7a8a9e;
            text-align: center;
        }

        .empty-state i {
            font-size: 3.5rem;
            color: #d0dbe8;
            display: block;
            margin-bottom: 0.8rem;
        }

        .empty-state p {
            font-weight: 500;
            margin-bottom: 0.2rem;
            font-size: 1.1rem;
        }

        .empty-state small {
            color: #9aabbf;
        }

        /* Badge info jumlah */
        .badge-count {
            background: #eef2f7;
            color: #1a2634;
            padding: 0.3rem 1rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-count i {
            color: #b45309;
        }

        /* Responsif */
        @media (max-width: 768px) {
            .page-wrapper {
                padding: 1rem 0.75rem;
            }

            .main-card {
                padding: 1.2rem 1rem 1.6rem;
                border-radius: 22px;
            }

            .page-header h3 {
                font-size: 1.3rem;
            }

            .page-header h3 i {
                font-size: 1.4rem;
            }

            .btn-tambah, .btn-dashboard {
                font-size: 0.85rem;
                padding: 0.5rem 1.2rem;
            }

            .btn-group-header {
                width: 100%;
            }

            .btn-group-header .btn-tambah,
            .btn-group-header .btn-dashboard {
                flex: 1;
                justify-content: center;
                min-width: 120px;
            }

            .table-custom thead th {
                font-size: 0.65rem;
                padding: 0.5rem 0.3rem 0.5rem 0;
            }

            .table-custom tbody td {
                font-size: 0.78rem;
                padding: 0.6rem 0.3rem 0.6rem 0;
            }

            .badge-no, .badge-kategori, .badge-budget {
                font-size: 0.7rem;
                padding: 0.2rem 0.6rem;
            }

            .btn-aksi {
                font-size: 0.65rem;
                padding: 0.2rem 0.6rem;
            }

            .aksi-wrapper {
                gap: 4px;
            }
        }

        @media (max-width: 576px) {
            .page-header {
                flex-direction: column;
                align-items: stretch;
                gap: 0.8rem;
            }

            .page-header h3 {
                justify-content: center;
            }

            .btn-group-header {
                flex-direction: column;
                width: 100%;
            }

            .btn-group-header .btn-tambah,
            .btn-group-header .btn-dashboard {
                width: 100%;
                flex: none;
                justify-content: center;
            }

            .table-custom tbody td:last-child {
                text-align: left;
            }

            .aksi-wrapper {
                justify-content: flex-start;
            }

            .badge-count {
                font-size: 0.75rem;
                padding: 0.2rem 0.8rem;
            }
        }
    </style>
</head>
<body>

<div class="page-wrapper">

    <div class="main-card">

        {{-- Alert Success --}}
        @if(session('success'))
            <div class="alert-custom">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- Header --}}
        <div class="page-header">
            <div class="d-flex align-items-center gap-3">
                <h3>
                    <i class="bi bi-piggy-bank"></i>
                    Data Budget
                </h3>
                <span class="badge-count">
                    <i class="bi bi-cash"></i>
                    {{ $budget->count() }} Budget
                </span>
            </div>
            <div class="btn-group-header">
                <a href="/budget/tambah" class="btn-tambah">
                    <i class="bi bi-plus-lg"></i> Tambah Budget
                </a>
                <a href="/dashboard" class="btn-dashboard">
                    <i class="bi bi-house"></i> Dashboard
                </a>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="table-responsive">
            <table class="table table-custom">

                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Kategori</th>
                        <th>Budget</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($budget as $item)
                        <tr>
                            <td>
                                <span class="badge-no">{{ $loop->iteration }}</span>
                            </td>
                            <td>
                                <span class="badge-kategori">
                                    <i class="bi bi-folder me-1"></i>
                                    {{ $item->kategori->nama }}
                                </span>
                            </td>
                            <td>
                                <span class="badge-budget">
                                    <i class="bi bi-cash me-1"></i>
                                    Rp {{ number_format($item->nominal,0,',','.') }}
                                </span>
                            </td>
                            <td>
                                <div class="aksi-wrapper">
                                    <a href="/budget/edit/{{ $item->id }}" class="btn-aksi btn-edit">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>

                                    <form
                                        action="/budget/hapus/{{ $item->id }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus budget ini?')">
                                        @csrf
                                        <button type="submit" class="btn-aksi btn-hapus">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <i class="bi bi-piggy-bank"></i>
                                    <p>Belum ada budget.</p>
                                    <small>Atur budget untuk mengontrol keuangan Anda</small>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

</div>

{{-- Bootstrap JS (optional) --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>
