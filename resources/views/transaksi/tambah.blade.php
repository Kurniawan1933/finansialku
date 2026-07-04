<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi | FinansialKu</title>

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
            position: relative;
            overflow-x: hidden;
            padding: 2rem 0;
        }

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
            background: radial-gradient(circle, rgba(29, 78, 216, 0.10), transparent);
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
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
            width: 100%;
            position: relative;
            z-index: 1;
        }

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
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card-header-custom {
            background: linear-gradient(135deg, #0b7e4b 0%, #0ea85e 50%, #34d399 100%);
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

        .card-header-custom h4 {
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

        .card-header-custom h4 i {
            font-size: 1.8rem;
            animation: pulseIcon 2s ease-in-out infinite;
        }

        .card-header-custom .badge-entry {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            padding: 0.3rem 1rem;
            border-radius: 40px;
            font-size: 0.75rem;
            font-weight: 600;
            color: white;
            margin-left: auto;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        @keyframes pulseIcon {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .card-body-custom {
            padding: 2rem 2rem 2.2rem;
        }

        /* Notification */
        .notification-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 420px;
            width: 100%;
            animation: slideInRight 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes slideOutRight {
            from { opacity: 1; transform: translateX(0); }
            to { opacity: 0; transform: translateX(50px); }
        }

        .notification {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 16px;
            padding: 1.2rem 1.5rem;
            box-shadow: 0 16px 48px rgba(0, 0, 0, 0.12);
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 12px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .notification:hover { transform: scale(1.02); }
        .notification::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }
        .notification.success::before { background: linear-gradient(180deg, #0b7e4b, #34d399); }
        .notification.error::before { background: linear-gradient(180deg, #b91c1c, #f87171); }

        .notification .icon-wrapper {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }
        .notification.success .icon-wrapper { background: #d1fae5; color: #0b7e4b; }
        .notification.error .icon-wrapper { background: #fee2e2; color: #b91c1c; }

        .notification .content { flex: 1; }
        .notification .content .title { font-weight: 700; font-size: 0.95rem; color: #1a2634; margin-bottom: 2px; }
        .notification .content .message { font-size: 0.85rem; color: #6c7a8a; line-height: 1.4; }

        .notification .close-btn {
            background: none;
            border: none;
            color: #94a3b8;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 4px;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }
        .notification .close-btn:hover { color: #1a2634; transform: rotate(90deg); }

        .notification .progress-bar {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg, #0b7e4b, #34d399);
            animation: progressShrink 4s linear forwards;
        }
        .notification.error .progress-bar { background: linear-gradient(90deg, #b91c1c, #f87171); }

        @keyframes progressShrink {
            from { width: 100%; }
            to { width: 0%; }
        }

        /* Alert Error */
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
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-error i { font-size: 1.4rem; margin-top: 2px; }
        .alert-error ul { margin: 0; padding-left: 1.2rem; }
        .alert-error ul li { margin-bottom: 2px; }

        /* Form Input */
        .form-input-area {
            background: rgba(248, 250, 252, 0.5);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(233, 237, 244, 0.3);
        }

        .form-input-area .row {
            align-items: flex-end;
        }

        .form-group-custom {
            margin-bottom: 0.5rem;
        }

        .form-group-custom label {
            font-weight: 600;
            color: #1a2634;
            font-size: 0.75rem;
            margin-bottom: 0.3rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-group-custom label i {
            color: #0b7e4b;
        }

        .form-control-custom {
            border: 2px solid rgba(233, 237, 244, 0.5);
            border-radius: 12px;
            padding: 0.6rem 0.8rem;
            font-size: 0.9rem;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(5px);
            color: #1a2634;
            width: 100%;
        }

        .form-control-custom:focus {
            border-color: #0b7e4b;
            box-shadow: 0 0 0 4px rgba(11, 126, 75, 0.1);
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
            background-position: right 0.8rem center;
            padding-right: 2rem;
            cursor: pointer;
        }

        /* Input Nominal dengan Format Rupiah */
        .input-nominal-wrapper {
            position: relative;
        }

        .input-nominal-wrapper .rupiah-prefix {
            position: absolute;
            left: 0.8rem;
            top: 50%;
            transform: translateY(-50%);
            font-weight: 700;
            color: #0b7e4b;
            font-size: 0.9rem;
            pointer-events: none;
        }

        .btn-tambah-entry {
            background: linear-gradient(135deg, #0b7e4b 0%, #0ea85e 100%);
            border: none;
            border-radius: 12px;
            padding: 0.6rem 1.5rem;
            font-weight: 700;
            font-size: 0.9rem;
            color: white;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 16px rgba(11, 126, 75, 0.2);
            cursor: pointer;
            width: 100%;
            justify-content: center;
        }

        .btn-tambah-entry:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(11, 126, 75, 0.3);
            color: white;
        }

        /* Tabel */
        .table-wrapper {
            border-radius: 14px;
            border: 1px solid rgba(233, 237, 244, 0.3);
            overflow: hidden;
            margin-bottom: 1.5rem;
            min-height: 100px;
        }

        .table-custom {
            margin-bottom: 0;
            font-size: 0.85rem;
        }

        .table-custom thead {
            background: rgba(248, 250, 252, 0.5);
        }

        .table-custom thead th {
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #475569;
            border-bottom: 2px solid rgba(233, 237, 244, 0.3);
            padding: 0.7rem 0.8rem;
            white-space: nowrap;
        }

        .table-custom tbody td {
            padding: 0.6rem 0.8rem;
            vertical-align: middle;
            border-bottom: 1px solid rgba(241, 244, 250, 0.3);
        }

        .table-custom tbody tr:last-child td {
            border-bottom: none;
        }

        .table-custom tbody tr:hover {
            background: rgba(248, 250, 252, 0.3);
        }

        .table-custom .badge-jenis {
            font-size: 0.7rem;
            padding: 0.2rem 0.7rem;
            border-radius: 40px;
            font-weight: 600;
        }

        .badge-pemasukan {
            background: #d1fae5;
            color: #0b7e4b;
        }

        .badge-pengeluaran {
            background: #fee2e2;
            color: #b91c1c;
        }

        .btn-hapus-item {
            background: rgba(185, 28, 28, 0.08);
            border: none;
            border-radius: 40px;
            padding: 0.2rem 0.7rem;
            color: #b91c1c;
            font-size: 0.75rem;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-hapus-item:hover {
            background: rgba(185, 28, 28, 0.2);
            transform: scale(1.05);
        }

        .empty-table {
            padding: 2.5rem 1rem;
            text-align: center;
            color: #94a3b8;
        }

        .empty-table i {
            font-size: 3rem;
            color: #d0dbe8;
            display: block;
            margin-bottom: 0.5rem;
        }

        /* Tombol Aksi */
        .btn-group-custom {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-simpan-semua {
            background: linear-gradient(135deg, #0b7e4b 0%, #0ea85e 50%, #34d399 100%);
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
            box-shadow: 0 4px 16px rgba(11, 126, 75, 0.3);
            flex: 1;
            justify-content: center;
            min-width: 140px;
            position: relative;
            overflow: hidden;
        }

        .btn-simpan-semua::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .btn-simpan-semua:hover::before { left: 100%; }
        .btn-simpan-semua:hover {
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 8px 28px rgba(11, 126, 75, 0.4);
            color: white;
        }
        .btn-simpan-semua:active { transform: scale(0.95); }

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

        .btn-simpan-semua.loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .btn-simpan-semua.loading .spinner {
            display: inline-block;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Total */
        .total-row {
            background: rgba(248, 250, 252, 0.5);
            font-weight: 700;
            font-size: 1rem;
        }

        .total-row td {
            padding: 0.8rem;
        }

        /* Responsif */
        @media (max-width: 992px) {
            .form-input-area .row > div {
                margin-bottom: 0.5rem;
            }
            .form-input-area .row > div:last-child {
                margin-bottom: 0;
            }
        }

        @media (max-width: 768px) {
            body { padding: 1rem 0; }
            .page-wrapper { padding: 1rem 0.75rem; }
            .card-header-custom { padding: 1.2rem 1.2rem; }
            .card-header-custom h4 { font-size: 1.2rem; }
            .card-body-custom { padding: 1.5rem 1.2rem 1.8rem; }
            .form-input-area { padding: 1rem; }
            .table-custom { font-size: 0.75rem; }
            .table-custom thead th { font-size: 0.65rem; padding: 0.4rem 0.5rem; }
            .table-custom tbody td { padding: 0.4rem 0.5rem; }
            .btn-simpan-semua, .btn-batal { padding: 0.6rem 1.5rem; font-size: 0.9rem; }
            .card-header-custom .badge-entry { font-size: 0.65rem; padding: 0.2rem 0.8rem; }
            .notification-container { top: 10px; right: 10px; max-width: calc(100% - 20px); }
        }

        @media (max-width: 576px) {
            .btn-group-custom { flex-direction: column; }
            .btn-simpan-semua, .btn-batal { width: 100%; flex: none; }
            .card-header-custom h4 { font-size: 1.1rem; }
            .form-group-custom label { font-size: 0.7rem; }
            .form-control-custom { font-size: 0.8rem; padding: 0.5rem 0.6rem; }
            .btn-tambah-entry { font-size: 0.8rem; padding: 0.5rem; }
            .table-custom { font-size: 0.65rem; }
            .table-custom thead th { font-size: 0.55rem; padding: 0.3rem 0.3rem; }
            .table-custom tbody td { padding: 0.3rem 0.3rem; }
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

{{-- Notification Container --}}
<div class="notification-container" id="notificationContainer">
    @if(session('success'))
        <div class="notification success">
            <div class="icon-wrapper"><i class="bi bi-check-circle-fill"></i></div>
            <div class="content">
                <div class="title">Berhasil! 🎉</div>
                <div class="message">{{ session('success') }}</div>
            </div>
            <button class="close-btn" onclick="closeNotification(this)"><i class="bi bi-x"></i></button>
            <div class="progress-bar"></div>
        </div>
    @endif
    @if(session('error'))
        <div class="notification error">
            <div class="icon-wrapper"><i class="bi bi-x-circle-fill"></i></div>
            <div class="content">
                <div class="title">Gagal! 😢</div>
                <div class="message">{{ session('error') }}</div>
            </div>
            <button class="close-btn" onclick="closeNotification(this)"><i class="bi bi-x"></i></button>
            <div class="progress-bar"></div>
        </div>
    @endif
</div>

<div class="page-wrapper">

    <div class="main-card">

        {{-- Header --}}
        <div class="card-header-custom">
            <h4>
                <i class="bi bi-plus-circle"></i>
                Tambah Transaksi
                <span class="badge-entry" id="entryCount">0 Entri</span>
            </h4>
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

            {{-- Form Input Area --}}
            <div class="form-input-area">
                <form id="formTambah" onsubmit="return false;">
                    <div class="row g-2">
                        <div class="col-md-3 col-6">
                            <div class="form-group-custom">
                                <label><i class="bi bi-tag"></i> Jenis</label>
                                <select id="inputJenis" class="form-control form-control-custom">
                                    <option value="Pemasukan">Pemasukan</option>
                                    <option value="Pengeluaran" selected>Pengeluaran</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="form-group-custom">
                                <label><i class="bi bi-folder"></i> Kategori</label>
                                <select id="inputKategori" class="form-control form-control-custom">
                                    <option value="">-- Pilih --</option>
                                    @foreach($kategori as $item)
                                        <option value="{{ $item->id }}">{{ $item->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 col-6">
                            <div class="form-group-custom">
                                <label><i class="bi bi-calendar3"></i> Tanggal</label>
                                <input type="date" id="inputTanggal" class="form-control form-control-custom" value="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                        <div class="col-md-2 col-6">
                            <div class="form-group-custom">
                                <label><i class="bi bi-currency-dollar"></i> Nominal</label>
                                <div class="input-nominal-wrapper">
                                    <span class="rupiah-prefix">Rp</span>
                                    <input type="text" id="inputNominal" class="form-control form-control-custom" placeholder="0"
                                           oninput="formatRupiahInput(this)" onfocus="this.select()">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-custom">
                                <label><i class="bi bi-chat"></i> Keterangan</label>
                                <input type="text" id="inputKeterangan" class="form-control form-control-custom" placeholder="Opsional">
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-12">
                            <button type="button" class="btn-tambah-entry" onclick="tambahKeTabel()">
                                <i class="bi bi-plus-lg"></i> Tambahkan ke Daftar
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Tabel --}}
            <div class="table-wrapper">
                <div class="table-responsive">
                    <table class="table table-custom" id="tabelTransaksi">
                        <thead>
                            <tr>
                                <th style="width:5%;">#</th>
                                <th style="width:12%;">Tanggal</th>
                                <th style="width:10%;">Jenis</th>
                                <th style="width:18%;">Kategori</th>
                                <th style="width:15%;">Nominal</th>
                                <th style="width:25%;">Keterangan</th>
                                <th style="width:15%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tabelBody">
                            <tr id="emptyRow">
                                <td colspan="7">
                                    <div class="empty-table">
                                        <i class="bi bi-inbox"></i>
                                        <p>Belum ada transaksi ditambahkan</p>
                                        <small class="text-muted">Isi form di atas dan klik "Tambahkan ke Daftar"</small>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot id="tabelFooter" style="display:none;">
                            <tr class="total-row">
                                <td colspan="3" class="text-end"><strong>Total Semua</strong></td>
                                <td colspan="4"><strong id="totalSemua">Rp 0</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Form Submit --}}
            <form action="{{ route('transaksi.simpan') }}" method="POST" id="transactionForm">
                @csrf
                <input type="hidden" name="entries" id="entriesData" value="[]">

                <div class="btn-group-custom">
                    <button type="submit" class="btn-simpan-semua" id="submitBtn">
                        <i class="bi bi-check-lg"></i>
                        <span>Simpan Semua</span>
                    </button>
                    <a href="/transaksi" class="btn-batal">
                        <i class="bi bi-x-lg"></i> Batal
                    </a>
                </div>
            </form>

        </div>

    </div>

</div>

{{-- ========================= --}}
{{-- JAVASCRIPT --}}
{{-- ========================= --}}
<script>
    let dataEntries = [];

    // Close notification
    function closeNotification(btn) {
        const notification = btn.closest('.notification');
        notification.style.animation = 'slideOutRight 0.4s ease forwards';
        setTimeout(() => { notification.remove(); }, 500);
    }

    // ========================================
    // FORMAT RUPIAH OTOMATIS
    // ========================================
    function formatRupiahInput(input) {
        // Hapus semua karakter non-digit
        let value = input.value.replace(/\D/g, '');

        // Jika kosong, set placeholder
        if (value === '') {
            input.value = '';
            return;
        }

        // Konversi ke integer
        let number = parseInt(value);

        // Format dengan titik sebagai pemisah ribuan
        let formatted = new Intl.NumberFormat('id-ID').format(number);

        input.value = formatted;
    }

    // Fungsi untuk mendapatkan nilai bersih (tanpa format)
    function getRawNominal() {
        const input = document.getElementById('inputNominal');
        return parseInt(input.value.replace(/\D/g, '')) || 0;
    }

    // ========================================
    // TAMBAH KE TABEL
    // ========================================
    function tambahKeTabel() {
        const jenis = document.getElementById('inputJenis').value;
        const kategoriId = document.getElementById('inputKategori').value;
        const kategoriNama = document.getElementById('inputKategori');
        const tanggal = document.getElementById('inputTanggal').value;
        const nominalRaw = getRawNominal();
        const keterangan = document.getElementById('inputKeterangan').value.trim();

        // Validasi
        if (!kategoriId) {
            alert('Silakan pilih kategori terlebih dahulu!');
            document.getElementById('inputKategori').focus();
            return;
        }
        if (!nominalRaw || nominalRaw <= 0) {
            alert('Silakan isi nominal dengan benar!');
            document.getElementById('inputNominal').focus();
            document.getElementById('inputNominal').select();
            return;
        }
        if (!tanggal) {
            alert('Silakan pilih tanggal!');
            document.getElementById('inputTanggal').focus();
            return;
        }

        const selectedText = kategoriNama.options[kategoriNama.selectedIndex].text;

        // Simpan ke array
        dataEntries.push({
            jenis: jenis,
            kategori_id: parseInt(kategoriId),
            kategori_nama: selectedText,
            tanggal: tanggal,
            nominal: nominalRaw,
            keterangan: keterangan || ''
        });

        // Reset hanya nominal dan keterangan (Jenis, Kategori, Tanggal tetap)
        document.getElementById('inputNominal').value = '';
        document.getElementById('inputKeterangan').value = '';

        // Fokus ke input nominal untuk input berikutnya
        document.getElementById('inputNominal').focus();

        // Update tabel
        renderTabel();
    }

    // ========================================
    // RENDER TABEL
    // ========================================
    function renderTabel() {
        const tbody = document.getElementById('tabelBody');
        const footer = document.getElementById('tabelFooter');
        const emptyRow = document.getElementById('emptyRow');

        // Hapus semua baris kecuali empty row
        while (tbody.children.length > 0) {
            tbody.removeChild(tbody.lastChild);
        }

        if (dataEntries.length === 0) {
            tbody.appendChild(emptyRow);
            footer.style.display = 'none';
            document.getElementById('entryCount').textContent = '0 Entri';
            return;
        }

        let total = 0;
        dataEntries.forEach((item, index) => {
            const tr = document.createElement('tr');
            const badgeClass = item.jenis === 'Pemasukan' ? 'badge-pemasukan' : 'badge-pengeluaran';

            tr.innerHTML = `
                <td>${index + 1}</td>
                <td>${item.tanggal}</td>
                <td><span class="badge-jenis ${badgeClass}">${item.jenis}</span></td>
                <td>${item.kategori_nama}</td>
                <td class="fw-bold ${item.jenis === 'Pemasukan' ? 'text-success' : 'text-danger'}">
                    Rp ${new Intl.NumberFormat('id-ID').format(item.nominal)}
                </td>
                <td>${item.keterangan || '-'}</td>
                <td>
                    <button type="button" class="btn-hapus-item" onclick="hapusItem(${index})">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
            total += item.nominal;
        });

        // Update footer
        footer.style.display = 'table-footer-group';
        document.getElementById('totalSemua').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);

        // Update counter
        document.getElementById('entryCount').textContent = dataEntries.length + ' Entri';
    }

    // ========================================
    // HAPUS ITEM
    // ========================================
    function hapusItem(index) {
        if (confirm('Hapus transaksi ini dari daftar?')) {
            dataEntries.splice(index, 1);
            renderTabel();
        }
    }

    // ========================================
    // SUBMIT FORM
    // ========================================
    document.getElementById('transactionForm').addEventListener('submit', function(e) {
        if (dataEntries.length === 0) {
            e.preventDefault();
            alert('Silakan tambahkan minimal 1 transaksi terlebih dahulu!');
            return;
        }

        // Konversi dataEntries ke format yang sesuai
        const entries = dataEntries.map(item => ({
            jenis: item.jenis,
            kategori_id: item.kategori_id,
            tanggal: item.tanggal,
            nominal: item.nominal,
            keterangan: item.keterangan
        }));

        document.getElementById('entriesData').value = JSON.stringify(entries);

        const submitBtn = document.getElementById('submitBtn');
        submitBtn.classList.add('loading');
        submitBtn.innerHTML = `
            <span class="spinner"><i class="bi bi-arrow-repeat"></i></span>
            <span>Menyimpan...</span>
        `;
    });

    // ========================================
    // ENTER KEY UNTUK TAMBAH
    // ========================================
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            // Jika fokus di input nominal atau keterangan, trigger tambah
            const target = e.target;
            if (target.id === 'inputNominal' || target.id === 'inputKeterangan') {
                e.preventDefault();
                tambahKeTabel();
            }
        }
    });

    // ========================================
    // AUTO CLOSE NOTIFICATION
    // ========================================
    document.addEventListener('DOMContentLoaded', function() {
        const notifications = document.querySelectorAll('.notification');
        notifications.forEach(notif => {
            setTimeout(() => {
                if (notif.parentNode) {
                    notif.style.animation = 'slideOutRight 0.4s ease forwards';
                    setTimeout(() => { if (notif.parentNode) notif.remove(); }, 500);
                }
            }, 4000);
        });
    });

    // Escape key to close notification
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const notif = document.querySelector('.notification');
            if (notif) closeNotification(notif.querySelector('.close-btn'));
        }
    });
</script>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>
