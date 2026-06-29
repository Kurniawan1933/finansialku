<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan | FinansialKu</title>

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
            max-width: 1300px;
            margin: 0 auto;
            padding: 1.5rem 1rem;
            position: relative;
            z-index: 1;
        }

        /* ----- Header ----- */
        .page-header {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            padding: 1.5rem 2rem;
            border-radius: 28px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.04);
            margin-bottom: 2rem;
            animation: fadeInDown 0.8s ease;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-header h4 {
            font-weight: 800;
            font-size: 1.8rem;
            color: #1a2634;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, #1a2634 0%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .page-header h4 i {
            -webkit-text-fill-color: #7c3aed;
            font-size: 2rem;
        }

        .btn-group-header {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        .btn-export {
            padding: 0.6rem 1.6rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.9rem;
            color: white;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-decoration: none;
            border: none;
            position: relative;
            overflow: hidden;
        }

        .btn-export::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.25), transparent);
            transition: left 0.6s ease;
        }

        .btn-export:hover::before {
            left: 100%;
        }

        .btn-export:hover {
            transform: translateY(-3px) scale(1.04);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            color: white;
        }

        .btn-export-pdf {
            background: linear-gradient(135deg, #dc2626 0%, #ef4444 50%, #f87171 100%);
            background-size: 200% 200%;
            animation: gradientMove 3s ease infinite;
            box-shadow: 0 4px 16px rgba(220, 38, 38, 0.3);
        }

        .btn-export-excel {
            background: linear-gradient(135deg, #0b7e4b 0%, #0ea85e 50%, #34d399 100%);
            background-size: 200% 200%;
            animation: gradientMove 3s ease infinite 0.5s;
            box-shadow: 0 4px 16px rgba(11, 126, 75, 0.3);
        }

        .btn-dashboard-header {
            background: linear-gradient(135deg, #1d4ed8 0%, #3b82f6 50%, #60a5fa 100%);
            background-size: 200% 200%;
            animation: gradientMove 3s ease infinite 1.5s;
            padding: 0.6rem 1.6rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.9rem;
            color: white;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-decoration: none;
            border: none;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(29, 78, 216, 0.3);
        }

        .btn-dashboard-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.25), transparent);
            transition: left 0.6s ease;
        }

        .btn-dashboard-header:hover::before {
            left: 100%;
        }

        .btn-dashboard-header:hover {
            transform: translateY(-3px) scale(1.04);
            box-shadow: 0 8px 24px rgba(29, 78, 216, 0.4);
            color: white;
        }

        @keyframes gradientMove {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        /* ----- Filter Card ----- */
        .filter-card {
            border: none;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.4);
            padding: 1.8rem;
            margin-bottom: 2rem;
            animation: fadeInUp 0.8s ease 0.1s both;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .filter-card label {
            font-weight: 600;
            color: #1a2634;
            font-size: 0.85rem;
            margin-bottom: 0.4rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .filter-card label i {
            color: #6c7a8a;
        }

        .filter-card .form-control,
        .filter-card .form-select {
            border: 2px solid rgba(233, 237, 244, 0.5);
            border-radius: 14px;
            padding: 0.7rem 1rem;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(5px);
        }

        .filter-card .form-control:focus,
        .filter-card .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
            background: rgba(255, 255, 255, 0.8);
        }

        .btn-filter {
            background: linear-gradient(135deg, #1d4ed8 0%, #3b82f6 50%, #60a5fa 100%);
            background-size: 200% 200%;
            animation: gradientMove 3s ease infinite 1s;
            border: none;
            border-radius: 14px;
            padding: 0.7rem 1.5rem;
            font-weight: 600;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 16px rgba(29, 78, 216, 0.25);
        }

        .btn-filter:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 24px rgba(29, 78, 216, 0.35);
            color: white;
        }

        .btn-filter:active {
            transform: scale(0.95);
        }

        .btn-reset-filter {
            background: rgba(238, 242, 247, 0.6);
            border: 2px solid rgba(233, 237, 244, 0.3);
            border-radius: 14px;
            padding: 0.7rem 1.5rem;
            font-weight: 600;
            color: #475569;
            width: 100%;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-reset-filter:hover {
            background: rgba(238, 242, 247, 0.9);
            border-color: #d0dbe8;
            color: #1a2634;
            transform: translateY(-2px);
        }

        /* ----- Kartu Statistik ----- */
        .stat-card {
            border: none;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.4);
            padding: 1.5rem;
            height: 100%;
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            animation: fadeInUp 0.8s ease 0.2s both;
            position: relative;
            overflow: hidden;
        }

        .stat-card:nth-child(2) {
            animation-delay: 0.3s;
        }
        .stat-card:nth-child(3) {
            animation-delay: 0.4s;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 0%, transparent 70%);
            pointer-events: none;
            transition: all 0.6s ease;
        }

        .stat-card:hover::before {
            top: -30%;
            right: -30%;
        }

        .stat-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 48px rgba(0, 0, 0, 0.08);
        }

        .stat-card .stat-icon {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            font-size: 1.6rem;
            flex-shrink: 0;
            transition: all 0.5s ease;
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.15) rotate(-5deg);
        }

        .stat-icon-green {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #0b7e4b;
        }

        .stat-icon-red {
            background: linear-gradient(135deg, #fee2e2 0%, #fca5a5 100%);
            color: #b91c1c;
        }

        .stat-icon-blue {
            background: linear-gradient(135deg, #dbeafe 0%, #93c5fd 100%);
            color: #1d4ed8;
        }

        .stat-card .stat-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #6c7a8a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .stat-card .stat-value {
            font-size: 1.8rem;
            font-weight: 800;
            color: #1a2634;
            line-height: 1.2;
        }

        .stat-card .stat-value.text-success {
            color: #0b7e4b;
        }
        .stat-card .stat-value.text-danger {
            color: #b91c1c;
        }
        .stat-card .stat-value.text-primary {
            color: #1d4ed8;
        }

        .stat-badge {
            font-size: 0.7rem;
            font-weight: 600;
            padding: 0.2rem 0.8rem;
            border-radius: 40px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .stat-badge.up {
            background: #d1fae5;
            color: #0b7e4b;
        }

        .stat-badge.down {
            background: #fee2e2;
            color: #b91c1c;
        }

        /* ----- Table Card ----- */
        .table-card {
            border: none;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.4);
            overflow: hidden;
            animation: fadeInUp 0.8s ease 0.5s both;
            transition: all 0.3s ease;
        }

        .table-card:hover {
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.06);
        }

        .table-card .table-header {
            background: rgba(255, 255, 255, 0.3);
            padding: 1.2rem 1.8rem;
            border-bottom: 2px solid rgba(241, 244, 250, 0.3);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .table-card .table-header h5 {
            font-weight: 700;
            color: #1a2634;
            margin: 0;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table-card .table-header h5 i {
            color: #1d4ed8;
        }

        .table-card .table-header .count-badge {
            background: rgba(29, 78, 216, 0.08);
            color: #1d4ed8;
            padding: 0.3rem 1rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .table-card .table-body {
            padding: 1.5rem;
        }

        /* Table Premium */
        .table-premium {
            margin-bottom: 0;
        }

        .table-premium thead th {
            background: rgba(248, 250, 252, 0.3);
            color: #475569;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid rgba(233, 237, 244, 0.3);
            padding: 0.8rem 0.8rem;
        }

        .table-premium tbody td {
            padding: 0.8rem;
            vertical-align: middle;
            border-bottom: 1px solid rgba(241, 244, 250, 0.3);
        }

        .table-premium tbody tr {
            transition: all 0.3s ease;
        }

        .table-premium tbody tr:hover {
            background: rgba(248, 250, 252, 0.4);
            transform: scale(1.002);
        }

        .table-premium tbody tr:last-child td {
            border-bottom: none;
        }

        .badge-status-income {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #0b7e4b;
            font-weight: 600;
            padding: 0.3rem 1rem;
            border-radius: 40px;
            font-size: 0.75rem;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-status-expense {
            background: linear-gradient(135deg, #fee2e2 0%, #fca5a5 100%);
            color: #b91c1c;
            font-weight: 600;
            padding: 0.3rem 1rem;
            border-radius: 40px;
            font-size: 0.75rem;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-category {
            background: rgba(238, 242, 247, 0.6);
            color: #1a2634;
            padding: 0.25rem 0.8rem;
            border-radius: 40px;
            font-weight: 500;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .text-keterangan {
            font-size: 0.85rem;
            color: #475569;
            max-width: 200px;
            display: inline-block;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .text-nominal-income {
            color: #0b7e4b;
            font-weight: 700;
        }

        .text-nominal-expense {
            color: #b91c1c;
            font-weight: 700;
        }

        /* Empty State */
        .empty-state-premium {
            padding: 3rem 1rem;
            color: #7a8a9e;
            text-align: center;
        }

        .empty-state-premium i {
            font-size: 4rem;
            color: #d0dbe8;
            display: block;
            margin-bottom: 0.8rem;
            animation: floatIcon 3s ease-in-out infinite;
        }

        @keyframes floatIcon {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .empty-state-premium p {
            font-weight: 500;
            margin-bottom: 0.2rem;
            font-size: 1.1rem;
        }

        /* Responsif */
        @media (max-width: 992px) {
            .stat-card .stat-value {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 768px) {
            .page-wrapper {
                padding: 1rem 0.75rem;
            }

            .page-header {
                padding: 1.2rem 1.2rem;
                border-radius: 20px;
            }

            .page-header h4 {
                font-size: 1.4rem;
            }

            .btn-export,
            .btn-dashboard-header {
                padding: 0.4rem 1.2rem;
                font-size: 0.8rem;
            }

            .btn-group-header {
                width: 100%;
            }

            .btn-group-header .btn-export,
            .btn-group-header .btn-dashboard-header {
                flex: 1;
                justify-content: center;
                min-width: 100px;
            }

            .filter-card {
                padding: 1.2rem;
            }

            .stat-card {
                padding: 1.2rem;
            }

            .stat-card .stat-value {
                font-size: 1.3rem;
            }

            .table-card .table-header {
                padding: 1rem 1.2rem;
            }

            .table-card .table-body {
                padding: 1rem;
            }

            .table-premium thead th {
                font-size: 0.65rem;
                padding: 0.5rem 0.5rem;
            }

            .table-premium tbody td {
                font-size: 0.75rem;
                padding: 0.5rem;
            }

            .text-keterangan {
                max-width: 100px;
                font-size: 0.7rem;
            }
        }

        @media (max-width: 576px) {
            .page-header .d-flex {
                flex-wrap: wrap;
                gap: 10px;
            }

            .btn-group-header {
                flex-direction: column;
                width: 100%;
            }

            .btn-group-header .btn-export,
            .btn-group-header .btn-dashboard-header {
                width: 100%;
                flex: none;
                justify-content: center;
            }

            .filter-card .row > div {
                margin-bottom: 0.8rem;
            }

            .filter-card .row > div:last-child {
                margin-bottom: 0;
            }

            .stat-card .stat-value {
                font-size: 1.1rem;
            }

            .stat-card .stat-icon {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
            }

            .table-premium thead th:nth-child(5),
            .table-premium tbody td:nth-child(5) {
                display: none;
            }

            .text-keterangan {
                max-width: 60px;
                font-size: 0.65rem;
            }

            .badge-category {
                font-size: 0.65rem;
                padding: 0.15rem 0.5rem;
            }

            .badge-status-income,
            .badge-status-expense {
                font-size: 0.65rem;
                padding: 0.2rem 0.6rem;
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

    {{-- ========================= --}}
    {{-- HEADER --}}
    {{-- ========================= --}}
    <div class="page-header">
        <div class="d-flex align-items-center justify-content-between flex-wrap w-100">
            <h4>
                <i class="bi bi-file-earmark-bar-graph"></i>
                Laporan Keuangan
            </h4>
            <div class="btn-group-header">
                <a href="/dashboard" class="btn-dashboard-header">
                    <i class="bi bi-house"></i> Dashboard
                </a>
                <a href="/laporan/pdf" class="btn-export btn-export-pdf">
                    <i class="bi bi-file-pdf"></i> Export PDF
                </a>
                <a href="/laporan/excel" class="btn-export btn-export-excel">
                    <i class="bi bi-file-excel"></i> Export Excel
                </a>
            </div>
        </div>
    </div>

    {{-- ========================= --}}
    {{-- FILTER --}}
    {{-- ========================= --}}
    <div class="filter-card">
        <form method="GET" action="/laporan">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label>
                        <i class="bi bi-calendar3"></i> Tanggal
                    </label>
                    <input
                        type="date"
                        name="tanggal"
                        class="form-control"
                        value="{{ request('tanggal') }}"
                        placeholder="Pilih tanggal">
                </div>
                <div class="col-md-3">
                    <label>
                        <i class="bi bi-calendar-month"></i> Bulan
                    </label>
                    <select name="bulan" class="form-select">
                        <option value="">Semua Bulan</option>
                        @php
                            $bulan = [
                                1=>'Januari', 2=>'Februari', 3=>'Maret',
                                4=>'April', 5=>'Mei', 6=>'Juni',
                                7=>'Juli', 8=>'Agustus', 9=>'September',
                                10=>'Oktober', 11=>'November', 12=>'Desember'
                            ];
                        @endphp
                        @foreach($bulan as $key => $value)
                            <option value="{{ $key }}" {{ request('bulan')==$key ? 'selected' : '' }}>
                                {{ $value }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label>
                        <i class="bi bi-calendar-year"></i> Tahun
                    </label>
                    <input
                        type="number"
                        name="tahun"
                        class="form-control"
                        value="{{ request('tahun') }}"
                        placeholder="Contoh: 2024"
                        min="2000"
                        max="2100">
                </div>
                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-filter">
                            <i class="bi bi-funnel"></i> Tampilkan
                        </button>
                        @if(request()->hasAny(['tanggal', 'bulan', 'tahun']))
                            <a href="/laporan" class="btn-reset-filter">
                                <i class="bi bi-arrow-counterclockwise"></i> Reset
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- ========================= --}}
    {{-- STATISTIK --}}
    {{-- ========================= --}}
    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon stat-icon-green">
                        <i class="bi bi-arrow-up-circle"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="stat-label">Total Pemasukan</div>
                        <div class="stat-value text-success">
                            Rp {{ number_format($totalPemasukan,0,',','.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon stat-icon-red">
                        <i class="bi bi-arrow-down-circle"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="stat-label">Total Pengeluaran</div>
                        <div class="stat-value text-danger">
                            Rp {{ number_format($totalPengeluaran,0,',','.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon stat-icon-blue">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="stat-label">Saldo</div>
                        <div class="stat-value text-primary">
                            Rp {{ number_format($saldo,0,',','.') }}
                        </div>
                        <span class="stat-badge {{ $saldo >= 0 ? 'up' : 'down' }}">
                            <i class="bi bi-{{ $saldo >= 0 ? 'arrow-up-short' : 'arrow-down-short' }}"></i>
                            {{ $saldo >= 0 ? 'Aman' : 'Defisit' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ========================= --}}
    {{-- DAFTAR TRANSAKSI --}}
    {{-- ========================= --}}
    <div class="table-card">
        <div class="table-header">
            <h5>
                <i class="bi bi-list-ul"></i>
                Daftar Transaksi
            </h5>
            <span class="count-badge">
                <i class="bi bi-database"></i>
                {{ $transaksi->count() }} Data
            </span>
        </div>
        <div class="table-body">
            <div class="table-responsive">
                <table class="table table-premium">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Kategori</th>
                            <th>Nominal</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksi as $item)
                            <tr>
                                <td>
                                    <i class="bi bi-calendar3 me-1" style="color:#6c7a8a;"></i>
                                    {{ $item->tanggal }}
                                </td>
                                <td>
                                    @if($item->jenis == 'Pemasukan')
                                        <span class="badge-status-income">
                                            <i class="bi bi-arrow-up-circle me-1"></i>
                                            Pemasukan
                                        </span>
                                    @else
                                        <span class="badge-status-expense">
                                            <i class="bi bi-arrow-down-circle me-1"></i>
                                            Pengeluaran
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge-category">
                                        <i class="bi bi-folder me-1"></i>
                                        {{ $item->kategori->nama }}
                                    </span>
                                </td>
                                <td class="{{ $item->jenis == 'Pemasukan' ? 'text-nominal-income' : 'text-nominal-expense' }}">
                                    Rp {{ number_format($item->nominal,0,',','.') }}
                                </td>
                                <td>
                                    @if($item->keterangan)
                                        <span class="text-keterangan" title="{{ $item->keterangan }}">
                                            <i class="bi bi-chat me-1" style="color:#6c7a8a;"></i>
                                            {{ $item->keterangan }}
                                        </span>
                                    @else
                                        <span style="color: #aab7c9; font-size: 0.8rem;">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state-premium">
                                        <i class="bi bi-inbox"></i>
                                        <p style="margin-bottom:0;">Tidak ada data transaksi.</p>
                                        <small class="text-muted">Coba ubah filter atau tambahkan transaksi baru</small>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- Bootstrap JS (optional) --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>
