<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi | FinansialKu</title>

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
            max-width: 1200px;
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
            color: #1d4ed8;
            font-size: 1.8rem;
        }

        .btn-group-header {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .btn-tambah {
            background: #0b7e4b;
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
            box-shadow: 0 4px 10px rgba(11, 126, 75, 0.2);
            text-decoration: none;
        }

        .btn-tambah:hover {
            background: #09653b;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(11, 126, 75, 0.25);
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

        /* Badge count */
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
            color: #1d4ed8;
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

        /* Filter Card */
        .filter-card {
            border: none;
            border-radius: 20px;
            background: #f8fafc;
            padding: 1.5rem;
            margin-bottom: 1.8rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
        }

        .filter-card .form-control,
        .filter-card .form-select {
            border: 2px solid #e9edf4;
            border-radius: 14px;
            padding: 0.6rem 1rem;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            background: #ffffff;
        }

        .filter-card .form-control:focus,
        .filter-card .form-select:focus {
            border-color: #1d4ed8;
            box-shadow: 0 0 0 4px rgba(29, 78, 216, 0.08);
        }

        .filter-card .form-control::placeholder {
            color: #aab7c9;
        }

        .btn-filter {
            background: #1d4ed8;
            border: none;
            border-radius: 14px;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            color: white;
            width: 100%;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-filter:hover {
            background: #1a3fa8;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(29, 78, 216, 0.25);
            color: white;
        }

        .btn-reset {
            background: #e9edf4;
            border: none;
            border-radius: 14px;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            color: #475569;
            width: 100%;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-reset:hover {
            background: #d0dbe8;
            color: #1a2634;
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

        .badge-jenis {
            padding: 0.35rem 1rem;
            border-radius: 40px;
            font-weight: 500;
            font-size: 0.85rem;
            display: inline-block;
        }

        .badge-pemasukan {
            background: #e3f5ec;
            color: #0b7e4b;
        }

        .badge-pengeluaran {
            background: #fee9e7;
            color: #b91c1c;
        }

        .badge-kategori {
            background: #eef2f7;
            color: #1a2634;
            padding: 0.3rem 1rem;
            border-radius: 40px;
            font-weight: 500;
            font-size: 0.85rem;
            display: inline-block;
        }

        .text-nominal-in {
            color: #0b7e4b;
            font-weight: 600;
        }

        .text-nominal-out {
            color: #b91c1c;
            font-weight: 600;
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

        /* Responsif */
        @media (max-width: 992px) {
            .table-custom thead th {
                font-size: 0.75rem;
            }

            .table-custom tbody td {
                font-size: 0.85rem;
                padding: 0.7rem 0.6rem 0.7rem 0;
            }
        }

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

            .filter-card {
                padding: 1rem;
            }

            .table-custom thead th {
                font-size: 0.65rem;
                padding: 0.5rem 0.3rem 0.5rem 0;
            }

            .table-custom tbody td {
                font-size: 0.78rem;
                padding: 0.6rem 0.3rem 0.6rem 0;
            }

            .badge-jenis, .badge-kategori, .badge-no {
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

            .table-custom thead th:nth-child(5),
            .table-custom tbody td:nth-child(5),
            .table-custom thead th:nth-child(6),
            .table-custom tbody td:nth-child(6) {
                display: none;
            }

            .table-custom tbody td:last-child {
                text-align: left;
            }

            .aksi-wrapper {
                justify-content: flex-start;
            }

            .filter-card .row > div {
                margin-bottom: 0.5rem;
            }

            .filter-card .row > div:last-child {
                margin-bottom: 0;
            }

            .filter-card .row .col-4 {
                display: flex;
                gap: 8px;
            }

            .filter-card .row .col-4 .btn-filter,
            .filter-card .row .col-4 .btn-reset {
                flex: 1;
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
                    <i class="bi bi-arrow-left-right"></i>
                    Data Transaksi
                </h3>
                <span class="badge-count">
                    <i class="bi bi-list-ul"></i>
                    {{ $transaksi->count() }} Transaksi
                </span>
            </div>
            <div class="btn-group-header">
                <a href="/transaksi/tambah" class="btn-tambah">
                    <i class="bi bi-plus-lg"></i> Tambah Transaksi
                </a>
                <a href="/dashboard" class="btn-dashboard">
                    <i class="bi bi-house"></i> Dashboard
                </a>
            </div>
        </div>

        {{-- Filter --}}
        <div class="filter-card">
            <form method="GET" action="/transaksi">
                <div class="row g-2">
                    <div class="col-md-2 col-6">
                        <input
                            type="date"
                            name="tanggal_awal"
                            value="{{ request('tanggal_awal') }}"
                            class="form-control"
                            placeholder="Tanggal Awal">
                    </div>
                    <div class="col-md-2 col-6">
                        <input
                            type="date"
                            name="tanggal_akhir"
                            value="{{ request('tanggal_akhir') }}"
                            class="form-control"
                            placeholder="Tanggal Akhir">
                    </div>
                    <div class="col-md-2 col-6">
                        <select
                            name="jenis"
                            class="form-select">
                            <option value="">Semua Jenis</option>
                            <option
                                value="Pemasukan"
                                {{ request('jenis')=='Pemasukan'?'selected':'' }}>
                                Pemasukan
                            </option>
                            <option
                                value="Pengeluaran"
                                {{ request('jenis')=='Pengeluaran'?'selected':'' }}>
                                Pengeluaran
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2 col-6">
                        <select
                            name="kategori_id"
                            class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach($kategori as $item)
                                <option
                                    value="{{ $item->id }}"
                                    {{ request('kategori_id')==$item->id?'selected':'' }}>
                                    {{ $item->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 col-8">
                        <input
                            type="text"
                            name="cari"
                            value="{{ request('cari') }}"
                            class="form-control"
                            placeholder="🔍 Cari keterangan...">
                    </div>
                    <div class="col-md-1 col-4">
                        <div class="d-flex gap-2">
                            <button class="btn-filter">
                                <i class="bi bi-funnel"></i>
                                Filter
                            </button>
                            @if(request()->hasAny(['tanggal_awal', 'tanggal_akhir', 'jenis', 'kategori_id', 'cari']))
                                <a href="/transaksi" class="btn-reset">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- Tabel --}}
        <div class="table-responsive">
            <table class="table table-custom">

                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Kategori</th>
                        <th>Nominal</th>
                        <th>Keterangan</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transaksi as $item)
                        <tr>
                            <td>
                                <span class="badge-no">{{ $loop->iteration }}</span>
                            </td>
                            <td>
                                <i class="bi bi-calendar3 me-1" style="color: #6c7a8a;"></i>
                                {{ $item->tanggal }}
                            </td>
                            <td>
                                <span class="badge-jenis {{ $item->jenis == 'Pemasukan' ? 'badge-pemasukan' : 'badge-pengeluaran' }}">
                                    <i class="bi {{ $item->jenis == 'Pemasukan' ? 'bi-arrow-up-circle' : 'bi-arrow-down-circle' }} me-1"></i>
                                    {{ $item->jenis }}
                                </span>
                            </td>
                            <td>
                                <span class="badge-kategori">
                                    <i class="bi bi-folder me-1"></i>
                                    {{ $item->kategori->nama }}
                                </span>
                            </td>
                            <td class="{{ $item->jenis == 'Pemasukan' ? 'text-nominal-in' : 'text-nominal-out' }}">
                                Rp {{ number_format($item->nominal, 0, ',', '.') }}
                            </td>
                            <td>
                                @if($item->keterangan)
                                    <span style="font-size: 0.85rem; color: #475569;">
                                        <i class="bi bi-chat me-1"></i>
                                        {{ $item->keterangan }}
                                    </span>
                                @else
                                    <span style="color: #aab7c9; font-size: 0.8rem;">—</span>
                                @endif
                            </td>
                            <td>
                                <div class="aksi-wrapper">
                                    <a href="/transaksi/edit/{{ $item->id }}" class="btn-aksi btn-edit">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>

                                    <form
                                        action="/transaksi/hapus/{{ $item->id }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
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
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <p>Belum ada transaksi.</p>
                                    <small>Mulai catat pemasukan dan pengeluaran Anda</small>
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
