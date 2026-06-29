<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | FinansialKu</title>

    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: linear-gradient(135deg, #f0f4f8 0%, #dbeafe 50%, #e0e7ff 100%);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }
        .bg-animation {
            position: fixed; top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }
        .bg-animation .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.4;
            animation: floatOrb 20s ease-in-out infinite;
        }
        .bg-animation .orb:nth-child(1) {
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(11, 126, 75, 0.15), transparent);
            top: -10%; right: -10%;
            animation-delay: 0s;
        }
        .bg-animation .orb:nth-child(2) {
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(29, 78, 216, 0.12), transparent);
            bottom: -10%; left: -10%;
            animation-delay: -5s;
        }
        .bg-animation .orb:nth-child(3) {
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(124, 58, 237, 0.10), transparent);
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: -10s;
        }
        @keyframes floatOrb {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(30px, -50px) scale(1.1); }
            50% { transform: translate(-20px, 30px) scale(0.9); }
            75% { transform: translate(40px, 20px) scale(1.05); }
        }
        .dashboard-wrapper {
            max-width: 1400px;
            margin: 0 auto;
            padding: 1.5rem 1rem;
            position: relative;
            z-index: 1;
        }
        .header-user {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            padding: 1.5rem 2rem;
            border-radius: 28px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.04);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-bottom: 2rem;
            animation: fadeInDown 0.8s ease;
        }
        .header-user:hover {
            box-shadow: 0 12px 48px rgba(0, 0, 0, 0.08);
            transform: translateY(-3px) scale(1.002);
        }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .header-user h1 {
            font-size: 1.8rem;
            font-weight: 800;
            color: #1a2634;
            margin-bottom: 0.1rem;
            background: linear-gradient(135deg, #1a2634 0%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .header-user h1 small {
            font-size: 1.1rem;
            font-weight: 400;
            color: #6c7a8a;
            -webkit-text-fill-color: #6c7a8a;
        }
        .header-user .welcome-text {
            font-size: 1rem;
            color: #6c7a8a;
            margin-bottom: 0;
        }
        .header-user .welcome-text i {
            color: #0b7e4b;
            animation: pulseIcon 2s ease-in-out infinite;
        }
        @keyframes pulseIcon {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }

        /* ========================= */
        /* BUTTONS */
        /* ========================= */
        .btn-edit-profile {
            background: linear-gradient(135deg, #0b7e4b, #0ea85e);
            border: none;
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(11, 126, 75, 0.2);
        }
        .btn-edit-profile:hover {
            background: linear-gradient(135deg, #065f3a, #0b7e4b);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(11, 126, 75, 0.3);
        }

        .btn-logout {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(226, 232, 240, 0.5);
            color: #2c3e50;
            padding: 0.6rem 1.6rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        .btn-logout:hover {
            background: #fee2e2;
            border-color: #fca5a5;
            color: #b91c1c;
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 8px 24px rgba(185, 28, 28, 0.15);
        }

        /* ========================= */
        /* QUICK ACTION BAR */
        /* ========================= */
        .quick-action-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 2rem;
            padding: 0.5rem 0;
            animation: fadeInUp 0.8s ease 0.1s both;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .btn-action {
            padding: 0.7rem 1.8rem;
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
        .btn-action::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.25), transparent);
            transition: left 0.6s ease;
        }
        .btn-action:hover::before { left: 100%; }
        .btn-action:hover {
            transform: translateY(-4px) scale(1.04);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.2);
            color: white;
        }
        .btn-action:active { transform: scale(0.95); }
        .btn-action-primary {
            background: linear-gradient(135deg, #0b7e4b 0%, #0ea85e 50%, #34d399 100%);
            background-size: 200% 200%;
            animation: gradientMove 3s ease infinite;
            box-shadow: 0 4px 16px rgba(11, 126, 75, 0.3);
        }
        .btn-action-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 50%, #fbbf24 100%);
            background-size: 200% 200%;
            animation: gradientMove 3s ease infinite 0.5s;
            box-shadow: 0 4px 16px rgba(245, 158, 11, 0.3);
        }
        .btn-action-blue {
            background: linear-gradient(135deg, #1d4ed8 0%, #3b82f6 50%, #60a5fa 100%);
            background-size: 200% 200%;
            animation: gradientMove 3s ease infinite 1s;
            box-shadow: 0 4px 16px rgba(29, 78, 216, 0.3);
        }
        .btn-action-purple {
            background: linear-gradient(135deg, #7c3aed 0%, #8b5cf6 50%, #a78bfa 100%);
            background-size: 200% 200%;
            animation: gradientMove 3s ease infinite 1.5s;
            box-shadow: 0 4px 16px rgba(124, 58, 237, 0.3);
        }
        .btn-action-pink {
            background: linear-gradient(135deg, #ec4899 0%, #f472b6 50%, #f9a8d4 100%);
            background-size: 200% 200%;
            animation: gradientMove 3s ease infinite 2s;
            box-shadow: 0 4px 16px rgba(236, 72, 153, 0.3);
        }
        @keyframes gradientMove {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        /* ========================= */
        /* FILTER */
        /* ========================= */
        .filter-dashboard {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            padding: 1.2rem 1.5rem;
            margin-bottom: 1rem;
            animation: fadeInUp 0.8s ease 0.15s both;
        }
        .filter-dashboard label {
            font-weight: 600;
            color: #1a2634;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 0;
            white-space: nowrap;
        }
        .filter-dashboard label i { color: #0b7e4b; }
        .filter-dashboard .form-control {
            border: 2px solid rgba(233, 237, 244, 0.5);
            border-radius: 12px;
            padding: 0.5rem 0.8rem;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(5px);
            width: 170px;
        }
        .filter-dashboard .form-control:focus {
            border-color: #0b7e4b;
            box-shadow: 0 0 0 4px rgba(11, 126, 75, 0.08);
            background: rgba(255, 255, 255, 0.8);
        }
        .btn-filter-dashboard {
            background: linear-gradient(135deg, #0b7e4b 0%, #0ea85e 100%);
            border: none;
            border-radius: 12px;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 16px rgba(11, 126, 75, 0.2);
            white-space: nowrap;
        }
        .btn-filter-dashboard:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(11, 126, 75, 0.3);
            color: white;
        }
        .btn-reset-filter {
            background: rgba(238, 242, 247, 0.6);
            border: 2px solid rgba(233, 237, 244, 0.3);
            border-radius: 12px;
            padding: 0.5rem 1.2rem;
            font-weight: 600;
            color: #475569;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }
        .btn-reset-filter:hover {
            background: rgba(238, 242, 247, 0.9);
            border-color: #d0dbe8;
            color: #1a2634;
            transform: translateY(-2px);
        }

        .filter-info {
            border-radius: 14px;
            padding: 0.6rem 1.2rem;
            background: rgba(219, 234, 254, 0.5);
            border: 1px solid rgba(147, 197, 253, 0.3);
            color: #1e40af;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.5s ease;
        }
        .filter-info .badge-filter {
            background: rgba(29, 78, 216, 0.1);
            color: #1d4ed8;
            padding: 0.2rem 0.8rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.75rem;
        }

        /* ========================= */
        /* STAT GRID */
        /* ========================= */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .card-stat {
            border: none;
            border-radius: 20px;
            padding: 1.2rem 1.5rem;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.4);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            animation: fadeInUp 0.8s ease both;
        }
        .card-stat:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.06);
        }
        .card-stat .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }
        .stat-icon-teal { background: #ccfbf1; color: #0d9488; }
        .stat-icon-orange { background: #fed7aa; color: #c2410c; }
        .stat-icon-indigo { background: #e0e7ff; color: #4f46e5; }
        .stat-icon-rose { background: #fce7f3; color: #be185d; }
        .card-stat .stat-number {
            font-size: 1.5rem;
            font-weight: 800;
            color: #1a2634;
            line-height: 1.2;
        }
        .card-stat .stat-label {
            font-size: 0.75rem;
            font-weight: 500;
            color: #6c7a8a;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .card-stat-budget {
            border: none;
            border-radius: 20px;
            padding: 1.2rem 1.5rem;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.4);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            animation: fadeInUp 0.8s ease 0.3s both;
        }
        .card-stat-budget:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.06);
        }
        .card-stat-budget .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }
        .card-stat-budget .stat-number {
            font-size: 1.2rem;
            font-weight: 800;
            color: #1a2634;
            line-height: 1.2;
        }
        .card-stat-budget .stat-label {
            font-size: 0.75rem;
            font-weight: 500;
            color: #6c7a8a;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .card-stat-budget .budget-detail {
            font-size: 0.85rem;
            color: #475569;
            line-height: 1.6;
        }
        .card-stat-budget .budget-detail .label {
            font-weight: 500;
            color: #6c7a8a;
        }
        .card-stat-budget .budget-detail .value {
            font-weight: 700;
        }
        .card-stat-budget .budget-detail .value.text-success {
            color: #0b7e4b;
        }
        .card-stat-budget .budget-detail .value.text-danger {
            color: #b91c1c;
        }
        .badge-status {
            padding: 0.3rem 1rem;
            border-radius: 40px;
            font-weight: 700;
            font-size: 0.8rem;
            display: inline-block;
            margin-top: 0.5rem;
        }
        .badge-status.aman {
            background: #d1fae5;
            color: #0b7e4b;
        }
        .badge-status.over {
            background: #fee2e2;
            color: #b91c1c;
        }

        /* ========================= */
        /* SUMMARY CARDS */
        /* ========================= */
        .card-summary-premium {
            border: none;
            border-radius: 28px;
            padding: 1.8rem 1.8rem;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, 0.4);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease 0.4s both;
        }
        .card-summary-premium:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 24px 56px rgba(0, 0, 0, 0.08);
        }
        .card-summary-premium .summary-icon {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            font-size: 2rem;
            flex-shrink: 0;
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .card-summary-premium:hover .summary-icon {
            transform: scale(1.15) rotate(-8deg);
        }
        .card-summary-premium .summary-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #6c7a8a;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
            text-transform: uppercase;
        }
        .card-summary-premium .summary-value {
            font-size: 2rem;
            font-weight: 800;
            color: #1a2634;
            line-height: 1.2;
            transition: all 0.3s ease;
        }
        .card-summary-premium:hover .summary-value {
            transform: scale(1.02);
        }
        .card-summary-premium .summary-value.text-success { color: #0b7e4b; }
        .card-summary-premium .summary-value.text-danger { color: #b91c1c; }
        .card-summary-premium .summary-value.text-primary { color: #1d4ed8; }
        .icon-premium-green {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #0b7e4b;
        }
        .icon-premium-red {
            background: linear-gradient(135deg, #fee2e2 0%, #fca5a5 100%);
            color: #b91c1c;
        }
        .icon-premium-blue {
            background: linear-gradient(135deg, #dbeafe 0%, #93c5fd 100%);
            color: #1d4ed8;
        }
        .summary-trend {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.2rem 0.8rem;
            border-radius: 40px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            animation: fadeIn 1s ease 1s both;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .summary-trend.up {
            background: #d1fae5;
            color: #0b7e4b;
        }
        .summary-trend.down {
            background: #fee2e2;
            color: #b91c1c;
        }

        /* ========================= */
        /* SECTION CARD */
        /* ========================= */
        .section-card-premium {
            border: none;
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(255, 255, 255, 0.4);
            animation: fadeInUp 0.8s ease 0.6s both;
        }
        .section-card-premium:hover {
            box-shadow: 0 16px 48px rgba(0, 0, 0, 0.06);
            transform: translateY(-2px);
        }
        .section-card-premium .card-header-premium {
            background: rgba(255, 255, 255, 0.3);
            padding: 1.2rem 1.8rem;
            border-bottom: 2px solid rgba(241, 244, 250, 0.3);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .section-card-premium .card-header-premium h5 {
            font-weight: 700;
            color: #1a2634;
            margin: 0;
            font-size: 1.1rem;
        }
        .section-card-premium .card-header-premium i {
            font-size: 1.5rem;
        }
        .section-card-premium .card-body-premium {
            padding: 1.8rem;
        }
        .chart-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1.5rem;
        }
        .chart-wrapper-premium {
            position: relative;
            height: 280px;
        }
        .chart-wrapper-pie {
            position: relative;
            height: 280px;
        }

        /* ========================= */
        /* TABLE */
        /* ========================= */
        .badge-premium-income {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #0b7e4b;
            font-weight: 600;
            padding: 0.35rem 1rem;
            border-radius: 40px;
            font-size: 0.75rem;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
        }
        .badge-premium-expense {
            background: linear-gradient(135deg, #fee2e2 0%, #fca5a5 100%);
            color: #b91c1c;
            font-weight: 600;
            padding: 0.35rem 1rem;
            border-radius: 40px;
            font-size: 0.75rem;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
        }
        .badge-premium-category {
            background: rgba(238, 242, 247, 0.6);
            color: #1a2634;
            padding: 0.3rem 1rem;
            border-radius: 40px;
            font-weight: 500;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
        }
        .table-premium {
            width: 100%;
            border-collapse: collapse;
        }
        .table-premium thead th {
            padding: 0.8rem 1rem;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            color: #6c7a8a;
            border-bottom: 2px solid rgba(241, 244, 250, 0.3);
            text-align: left;
        }
        .table-premium tbody td {
            padding: 0.8rem 1rem;
            border-bottom: 1px solid rgba(241, 244, 250, 0.3);
            color: #1a2634;
            font-size: 0.9rem;
        }
        .table-premium tbody tr:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        .text-success { color: #0b7e4b; }
        .text-danger { color: #b91c1c; }

        /* ========================= */
        /* BUDGET PROGRESS */
        /* ========================= */
        .budget-item-premium {
            padding: 1rem 0;
            border-bottom: 1px solid rgba(241, 244, 250, 0.3);
            animation: fadeInUp 0.6s ease both;
        }
        .budget-item-premium:last-child {
            border-bottom: none;
        }
        .budget-item-premium .budget-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.25rem;
        }
        .budget-item-premium .budget-header strong {
            color: #1a2634;
            font-size: 0.95rem;
        }
        .budget-item-premium .budget-percent {
            font-weight: 700;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        .budget-item-premium .budget-detail {
            font-size: 0.85rem;
            color: #6c7a8a;
        }
        .progress-premium {
            height: 26px;
            border-radius: 40px;
            background: rgba(238, 242, 247, 0.4);
            overflow: hidden;
            margin-top: 0.5rem;
            position: relative;
        }
        .progress-premium .progress-bar-premium {
            height: 100%;
            border-radius: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            color: white;
            transition: width 1.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }
        .progress-premium .progress-bar-premium::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.25), transparent);
            animation: shimmer 2.5s infinite;
        }
        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        .progress-bar-success-premium {
            background: linear-gradient(90deg, #0b7e4b, #0ea85e, #34d399);
            background-size: 200% 200%;
            animation: gradientMoveProgress 2s ease infinite;
        }
        .progress-bar-danger-premium {
            background: linear-gradient(90deg, #b91c1c, #dc2626, #f87171);
            background-size: 200% 200%;
            animation: gradientMoveProgress 2s ease infinite;
        }
        @keyframes gradientMoveProgress {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        .budget-notification {
            padding: 0.8rem 1.2rem;
            border-radius: 14px;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.85rem;
            animation: slideInNotif 0.5s ease;
        }
        @keyframes slideInNotif {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .budget-notification.warning {
            background: rgba(254, 243, 199, 0.6);
            border-left: 4px solid #f59e0b;
            color: #92400e;
        }
        .budget-notification.danger {
            background: rgba(254, 226, 226, 0.6);
            border-left: 4px solid #b91c1c;
            color: #991b1b;
            animation: shakeAlert 0.5s ease;
        }
        .budget-notification i { font-size: 1.3rem; }
        .budget-notification.warning i { color: #f59e0b; }
        .budget-notification.danger i { color: #b91c1c; }
        @keyframes shakeAlert {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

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

        /* ========================= */
        /* MODAL */
        /* ========================= */
        .modal-content-custom {
            border-radius: 24px;
            border: none;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            box-shadow: 0 24px 64px rgba(0, 0, 0, 0.1);
        }
        .modal-content-custom .modal-header {
            padding: 1.5rem;
            border-bottom: 2px solid rgba(241, 244, 250, 0.3);
        }
        .modal-content-custom .modal-header h5 {
            font-weight: 700;
            color: #1a2634;
        }
        .modal-content-custom .modal-body {
            padding: 1.5rem;
        }
        .form-control-custom {
            border: 2px solid #e9edf4;
            border-radius: 12px;
            padding: 0.7rem 1.2rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        .form-control-custom:focus {
            border-color: #0b7e4b;
            box-shadow: 0 0 0 4px rgba(11, 126, 75, 0.08);
        }
        .btn-success-custom {
            background: linear-gradient(135deg, #0b7e4b, #0ea85e);
            border: none;
            border-radius: 40px;
            padding: 0.8rem;
            font-weight: 700;
            color: white;
            transition: all 0.3s ease;
            width: 100%;
        }
        .btn-success-custom:hover {
            background: linear-gradient(135deg, #065f3a, #0b7e4b);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(11, 126, 75, 0.3);
        }
        .btn-warning-custom {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            border: none;
            border-radius: 40px;
            padding: 0.8rem;
            font-weight: 700;
            color: white;
            transition: all 0.3s ease;
            width: 100%;
        }
        .btn-warning-custom:hover {
            background: linear-gradient(135deg, #d97706, #b45309);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(245, 158, 11, 0.3);
        }

        /* ========================= */
        /* RESPONSIVE */
        /* ========================= */
        @media (max-width: 992px) {
            .stat-grid { grid-template-columns: repeat(2, 1fr); }
            .chart-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .dashboard-wrapper { padding: 1rem 0.75rem; }
            .header-user { padding: 1.2rem 1.2rem; border-radius: 20px; }
            .header-user h1 { font-size: 1.4rem; }
            .btn-edit-profile { padding: 0.4rem 1.2rem; font-size: 0.8rem; }
            .btn-logout { padding: 0.4rem 1.2rem; font-size: 0.8rem; }
            .btn-action { padding: 0.5rem 1.2rem; font-size: 0.8rem; }
            .stat-grid { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; }
            .card-stat { padding: 1rem 1.2rem; border-radius: 16px; }
            .card-stat .stat-number { font-size: 1.2rem; }
            .card-stat-budget { padding: 1rem 1.2rem; border-radius: 16px; }
            .card-stat-budget .stat-number { font-size: 1rem; }
            .card-summary-premium { padding: 1.2rem 1.2rem; border-radius: 20px; }
            .card-summary-premium .summary-value { font-size: 1.5rem; }
            .card-summary-premium .summary-icon { width: 48px; height: 48px; font-size: 1.6rem; }
            .section-card-premium .card-body-premium { padding: 1rem; }
            .section-card-premium .card-header-premium { padding: 1rem 1.2rem; }
            .chart-wrapper-premium { height: 200px; }
            .chart-wrapper-pie { height: 200px; }
            .filter-dashboard .form-control { width: 100%; min-width: unset; }
            .filter-dashboard .d-flex { flex-direction: column; gap: 0.5rem; width: 100%; }
            .filter-dashboard form > .d-flex { width: 100%; }
            .filter-dashboard .btn-filter-dashboard,
            .filter-dashboard .btn-reset-filter { width: 100%; justify-content: center; }
            .filter-info { font-size: 0.75rem; padding: 0.5rem 1rem; }
            .header-user .d-flex { flex-wrap: wrap; gap: 10px; }
        }
        @media (max-width: 576px) {
            .stat-grid { grid-template-columns: 1fr 1fr; gap: 0.5rem; }
            .card-stat { padding: 0.8rem 1rem; }
            .card-stat .stat-number { font-size: 1rem; }
            .card-stat .stat-icon { width: 36px; height: 36px; font-size: 1.1rem; }
            .card-stat-budget { padding: 0.8rem 1rem; }
            .card-stat-budget .stat-number { font-size: 0.9rem; }
            .card-stat-budget .stat-icon { width: 36px; height: 36px; font-size: 1.1rem; }
            .card-stat-budget .budget-detail { font-size: 0.75rem; }
            .card-summary-premium .summary-value { font-size: 1.2rem; }
            .quick-action-bar { flex-direction: column; align-items: stretch; }
            .quick-action-bar .btn-action { justify-content: center; width: 100%; }
            .section-card-premium .card-header-premium h5 { font-size: 0.9rem; }
            .budget-item-premium .budget-header strong { font-size: 0.8rem; }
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

<div class="dashboard-wrapper">

    {{-- ========================= --}}
    {{-- HEADER WITH EDIT PROFILE --}}
    {{-- ========================= --}}
    <div class="header-user">
        <div class="d-flex align-items-center justify-content-between flex-wrap">
            <div>
                <h1>
                    Halo, {{ optional($user)->name ?? 'User' }} <small>👋</small>
                </h1>
                <p class="welcome-text">
                    <i class="bi bi-arrow-right-short"></i> Selamat Datang di FinansialKu
                </p>
                @if(optional($user)->last_login_at)
                    <small class="text-secondary" style="font-size:0.75rem;">
                        <i class="bi bi-clock-history me-1"></i>
                        Login terakhir: {{ \Carbon\Carbon::parse($user->last_login_at)->format('d M Y H:i') }}
                    </small>
                @endif
            </div>
            <div class="d-flex align-items-center gap-3 mt-2 mt-sm-0 flex-wrap">
                <span class="text-secondary" style="font-size:0.9rem; font-weight:500;">
                    <i class="bi bi-calendar3 me-1"></i>
                    {{ date('d F Y') }}
                </span>

                {{-- Tombol Edit Profil --}}
                <button class="btn-edit-profile" onclick="openEditProfile()">
                    <i class="bi bi-person-gear"></i> Edit Profil
                </button>

                {{-- Tombol Logout --}}
                <form action="/logout" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn-logout border-0">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ========================= --}}
    {{-- QUICK ACTION BAR --}}
    {{-- ========================= --}}
    <div class="quick-action-bar">
        <a href="/transaksi/tambah" class="btn-action btn-action-primary">
            <i class="bi bi-plus-lg"></i> Tambah Transaksi
        </a>
        <a href="/kategori/tambah" class="btn-action btn-action-warning">
            <i class="bi bi-plus-lg"></i> Tambah Kategori
        </a>
        <a href="/budget/tambah" class="btn-action btn-action-purple">
            <i class="bi bi-plus-lg"></i> Tambah Budget
        </a>
        <a href="/transaksi" class="btn-action btn-action-blue">
            <i class="bi bi-list-ul"></i> Lihat Semua Transaksi
        </a>
        <a href="/laporan" class="btn-action btn-action-pink">
            <i class="bi bi-file-earmark-bar-graph"></i> Laporan Keuangan
        </a>
    </div>

    {{-- ========================= --}}
    {{-- FILTER - RENTANG TANGGAL --}}
    {{-- ========================= --}}
    <div class="filter-dashboard">
        <form method="GET" action="/dashboard" class="d-flex flex-wrap align-items-center gap-3 w-100">
            <div class="d-flex align-items-center gap-2">
                <label for="tanggal_awal">
                    <i class="bi bi-calendar3"></i> Dari
                </label>
                <input type="date" name="tanggal_awal" id="tanggal_awal" class="form-control"
                       value="{{ request('tanggal_awal') }}">
            </div>

            <div class="d-flex align-items-center gap-2">
                <label for="tanggal_akhir">
                    <i class="bi bi-calendar3"></i> Sampai
                </label>
                <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control"
                       value="{{ request('tanggal_akhir') }}">
            </div>

            <button type="submit" class="btn-filter-dashboard">
                <i class="bi bi-funnel"></i> Filter
            </button>

            @if(request()->hasAny(['tanggal_awal', 'tanggal_akhir']))
                <a href="/dashboard" class="btn-reset-filter">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </a>
            @endif
        </form>
    </div>

    {{-- ========================= --}}
    {{-- INFO FILTER AKTIF --}}
    {{-- ========================= --}}
    @if(request()->hasAny(['tanggal_awal', 'tanggal_akhir']))
        <div class="filter-info">
            <i class="bi bi-info-circle"></i>
            <strong>Filter Aktif:</strong>
            @if(request('tanggal_awal') && request('tanggal_akhir'))
                <span class="badge-filter">
                    📅 {{ date('d M Y', strtotime(request('tanggal_awal'))) }} - {{ date('d M Y', strtotime(request('tanggal_akhir'))) }}
                </span>
            @elseif(request('tanggal_awal'))
                <span class="badge-filter">
                    📅 Dari {{ date('d M Y', strtotime(request('tanggal_awal'))) }}
                </span>
            @elseif(request('tanggal_akhir'))
                <span class="badge-filter">
                    📅 Sampai {{ date('d M Y', strtotime(request('tanggal_akhir'))) }}
                </span>
            @endif
            <span class="ms-auto text-muted" style="font-size:0.75rem;">
                <i class="bi bi-database"></i> Data sesuai filter
            </span>
        </div>
    @endif

    {{-- ========================= --}}
    {{-- STATISTIK DASHBOARD (4 CARD) --}}
    {{-- ========================= --}}
    <div class="stat-grid">
        <div class="card-stat">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon stat-icon-teal">
                    <i class="bi bi-list-ul"></i>
                </div>
                <div>
                    <div class="stat-number">{{ $totalTransaksi ?? 0 }}</div>
                    <div class="stat-label">Total Transaksi</div>
                </div>
            </div>
        </div>

        <div class="card-stat">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon stat-icon-orange">
                    <i class="bi bi-tags"></i>
                </div>
                <div>
                    <div class="stat-number">{{ $totalKategori ?? 0 }}</div>
                    <div class="stat-label">Kategori Aktif</div>
                </div>
            </div>
        </div>

        <div class="card-stat">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon stat-icon-indigo">
                    <i class="bi bi-piggy-bank"></i>
                </div>
                <div>
                    <div class="stat-number">Rp {{ number_format($totalBudget ?? 0,0,',','.') }}</div>
                    <div class="stat-label">Total Budget</div>
                </div>
            </div>
        </div>

        <div class="card-stat-budget">
            <div class="d-flex align-items-start gap-3">
                <div class="stat-icon stat-icon-rose">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="stat-label">💰 Budget Bulan Ini</div>
                    <div class="stat-number">Rp {{ number_format($totalBudget ?? 0,0,',','.') }}</div>

                    <div class="budget-detail mt-2">
                        <div>
                            <span class="label">💸 Terpakai:</span>
                            <span class="value">Rp {{ number_format($budgetTerpakai ?? 0,0,',','.') }}</span>
                        </div>
                        <div>
                            <span class="label">📉 Sisa:</span>
                            <span class="value {{ ($sisaBudget ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">
                                Rp {{ number_format($sisaBudget ?? 0,0,',','.') }}
                            </span>
                        </div>
                    </div>

                    @if(isset($statusBudget) && $statusBudget == 'Aman')
                        <span class="badge-status aman">🟢 Aman</span>
                    @else
                        <span class="badge-status over">🔴 Over Budget</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ========================= --}}
    {{-- RINGKASAN KEUANGAN (3 CARD) --}}
    {{-- ========================= --}}
    <div class="row g-4 mb-4">

        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card-summary-premium">
                <div class="d-flex align-items-center gap-4">
                    <div class="summary-icon icon-premium-green">
                        <i class="bi bi-arrow-up-circle"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="summary-label">Total Pemasukan</div>
                        <div class="summary-value text-success">
                            Rp {{ number_format($totalPemasukan ?? 0,0,',','.') }}
                        </div>
                        <span class="summary-trend up">
                            <i class="bi bi-arrow-up-short"></i> +{{ ($totalPemasukan ?? 0) > 0 ? number_format((($totalPemasukan ?? 0) / max(($totalPengeluaran ?? 0), 1)) * 100, 0) : 0 }}%
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card-summary-premium">
                <div class="d-flex align-items-center gap-4">
                    <div class="summary-icon icon-premium-red">
                        <i class="bi bi-arrow-down-circle"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="summary-label">Total Pengeluaran</div>
                        <div class="summary-value text-danger">
                            Rp {{ number_format($totalPengeluaran ?? 0,0,',','.') }}
                        </div>
                        <span class="summary-trend down">
                            <i class="bi bi-arrow-down-short"></i> -{{ ($totalPengeluaran ?? 0) > 0 ? number_format((($totalPengeluaran ?? 0) / max(($totalPemasukan ?? 0), 1)) * 100, 0) : 0 }}%
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card-summary-premium">
                <div class="d-flex align-items-center gap-4">
                    <div class="summary-icon icon-premium-blue">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="summary-label">Sisa Saldo</div>
                        <div class="summary-value text-primary">
                            Rp {{ number_format($saldo ?? 0,0,',','.') }}
                        </div>
                        <span class="summary-trend {{ ($saldo ?? 0) >= 0 ? 'up' : 'down' }}">
                            <i class="bi bi-{{ ($saldo ?? 0) >= 0 ? 'arrow-up-short' : 'arrow-down-short' }}"></i>
                            {{ ($saldo ?? 0) >= 0 ? 'Aman' : 'Defisit' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ========================= --}}
    {{-- GRAFIK KEUANGAN (Line Chart + Pie Chart) --}}
    {{-- ========================= --}}
    <div class="section-card-premium mb-4">
        <div class="card-header-premium">
            <i class="bi bi-graph-up-arrow" style="color:#7c3aed;"></i>
            <h5>Grafik Keuangan</h5>
            <div class="ms-auto d-flex align-items-center gap-2">
                <select class="form-control" style="width:auto;padding:0.3rem 1rem;border-radius:40px;font-size:0.8rem;border:2px solid rgba(233,237,244,0.5);" id="yearSelect">
                    @for($i = date('Y'); $i >= date('Y')-5; $i--)
                        <option value="{{ $i }}" {{ request('tahun') == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
                <span class="badge" style="background:rgba(124, 58, 237, 0.1); color:#7c3aed; padding:0.3rem 1rem; border-radius:40px; font-weight:600;">
                    <i class="bi bi-calendar3 me-1"></i>
                    {{ request('tanggal_awal') && request('tanggal_akhir') ? date('d M Y', strtotime(request('tanggal_awal'))) . ' - ' . date('d M Y', strtotime(request('tanggal_akhir'))) : 'Semua Waktu' }}
                </span>
            </div>
        </div>
        <div class="card-body-premium">
            <div class="chart-grid">
                <div>
                    <h6 class="text-secondary mb-2" style="font-size:0.8rem; font-weight:600;">
                        <i class="bi bi-line-chart"></i> Perkembangan Keuangan per Bulan
                    </h6>
                    <div class="chart-wrapper-premium">
                        <canvas id="lineChart"></canvas>
                    </div>
                </div>
                <div>
                    <h6 class="text-secondary mb-2" style="font-size:0.8rem; font-weight:600;">
                        <i class="bi bi-pie-chart"></i> Distribusi Pengeluaran
                    </h6>
                    <div class="chart-wrapper-pie">
                        <canvas id="pieChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ========================= --}}
    {{-- STATISTIK TAMBAHAN --}}
    {{-- ========================= --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="section-card-premium" style="animation-delay:0.7s;">
                <div class="card-header-premium">
                    <i class="bi bi-fire" style="color:#f59e0b;"></i>
                    <h5>Kategori Paling Boros</h5>
                </div>
                <div class="card-body-premium">
                    @if(isset($kategoriTerboros) && $kategoriTerboros)
                        <div class="d-flex align-items-center gap-3">
                            <div style="font-size:2.5rem;">🍔</div>
                            <div>
                                <div class="fw-bold" style="font-size:1.2rem;">{{ $kategoriTerboros->nama ?? 'N/A' }}</div>
                                <div class="text-danger fw-bold" style="font-size:1.1rem;">
                                    Rp {{ number_format($kategoriTerboros->total ?? 0,0,',','.') }}
                                </div>
                                <small class="text-secondary">
                                    {{ $kategoriTerboros->persentase ?? 0 }}% dari total pengeluaran
                                </small>
                            </div>
                        </div>
                    @else
                        <div class="empty-state-premium" style="padding:1.5rem;">
                            <i class="bi bi-inbox" style="font-size:2rem;"></i>
                            <p style="font-size:0.9rem;">Belum ada data pengeluaran</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="section-card-premium" style="animation-delay:0.75s;">
                <div class="card-header-premium">
                    <i class="bi bi-trophy" style="color:#0b7e4b;"></i>
                    <h5>Pengeluaran Terbesar</h5>
                </div>
                <div class="card-body-premium">
                    @if(isset($pengeluaranTerbesar) && $pengeluaranTerbesar)
                        <div class="d-flex align-items-center gap-3">
                            <div style="font-size:2.5rem;">💸</div>
                            <div>
                                <div class="fw-bold" style="font-size:1.2rem;">{{ $pengeluaranTerbesar->kategori->nama ?? 'N/A' }}</div>
                                <div class="text-danger fw-bold" style="font-size:1.1rem;">
                                    Rp {{ number_format($pengeluaranTerbesar->nominal ?? 0,0,',','.') }}
                                </div>
                                <small class="text-secondary">
                                    {{ $pengeluaranTerbesar->tanggal ?? '' }}
                                </small>
                            </div>
                        </div>
                    @else
                        <div class="empty-state-premium" style="padding:1.5rem;">
                            <i class="bi bi-inbox" style="font-size:2rem;"></i>
                            <p style="font-size:0.9rem;">Belum ada data pengeluaran</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ========================= --}}
    {{-- 5 TRANSAKSI TERBARU --}}
    {{-- ========================= --}}
    <div class="section-card-premium mb-4">
        <div class="card-header-premium">
            <i class="bi bi-clock-history" style="color:#1d4ed8;"></i>
            <h5>5 Transaksi Terbaru</h5>
            <span class="ms-auto badge" style="background:rgba(29, 78, 216, 0.1); color:#1d4ed8; padding:0.3rem 1rem; border-radius:40px; font-weight:600;">
                <i class="bi bi-list-ul me-1"></i> Terbaru
            </span>
        </div>
        <div class="card-body-premium">
            <div class="table-responsive">
                <table class="table-premium">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Jenis</th>
                            <th>Keterangan</th>
                            <th class="text-end">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksiTerbaru ?? [] as $item)
                            <tr>
                                <td>
                                    <i class="bi bi-calendar3 me-1" style="color:#6c7a8a;"></i>
                                    {{ optional($item)->tanggal ?? '-' }}
                                </td>
                                <td>
                                    <span class="badge-premium-category">
                                        <i class="bi bi-folder me-1"></i>
                                        {{ optional(optional($item)->kategori)->nama ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $jenis = optional($item)->jenis ?? '';
                                    @endphp
                                    @if($jenis == 'Pemasukan')
                                        <span class="badge-premium-income">
                                            <i class="bi bi-arrow-up-circle me-1"></i>
                                            {{ $jenis }}
                                        </span>
                                    @elseif($jenis == 'Pengeluaran')
                                        <span class="badge-premium-expense">
                                            <i class="bi bi-arrow-down-circle me-1"></i>
                                            {{ $jenis }}
                                        </span>
                                    @else
                                        <span class="badge-premium-category">
                                            <i class="bi bi-dash-circle me-1"></i>
                                            -
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $keterangan = optional($item)->keterangan ?? '';
                                    @endphp
                                    @if(!empty($keterangan))
                                        <span style="font-size:0.85rem; color:#475569;">
                                            <i class="bi bi-chat me-1" style="color:#6c7a8a;"></i>
                                            {{ $keterangan }}
                                        </span>
                                    @else
                                        <span style="color: #aab7c9; font-size: 0.8rem;">—</span>
                                    @endif
                                </td>
                                <td class="text-end fw-bold {{ $jenis == 'Pemasukan' ? 'text-success' : 'text-danger' }}">
                                    Rp {{ number_format(optional($item)->nominal ?? 0,0,',','.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state-premium">
                                        <i class="bi bi-inbox"></i>
                                        <p style="margin-bottom:0;">Belum ada transaksi.</p>
                                        <small class="text-muted">Mulai catat pemasukan dan pengeluaran Anda</small>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ========================= --}}
    {{-- PROGRESS BUDGET BULAN INI --}}
    {{-- ========================= --}}
    <div class="section-card-premium">
        <div class="card-header-premium">
            <i class="bi bi-piggy-bank" style="color:#b45309;"></i>
            <h5>Progress Budget Bulan Ini</h5>
            <span class="ms-auto badge" style="background:rgba(180, 83, 9, 0.1); color:#b45309; padding:0.3rem 1rem; border-radius:40px; font-weight:600;">
                <i class="bi bi-cash me-1"></i>
                {{ isset($budget) ? $budget->count() : 0 }} Kategori
            </span>
        </div>
        <div class="card-body-premium">
            @forelse($budget ?? [] as $item)
                <div class="budget-item-premium">
                    <div class="budget-header">
                        <strong>
                            <i class="bi bi-folder me-1" style="color:#6c7a8a;"></i>
                            {{ optional(optional($item)->kategori)->nama ?? 'N/A' }}
                        </strong>
                        <span class="budget-percent" style="color:{{ isset($item->lebih) && $item->lebih ? '#b91c1c' : '#0b7e4b' }}">
                            {{ number_format($item->persen ?? 0,0) }}%
                        </span>
                    </div>
                    <div class="budget-detail">
                        Terpakai: Rp {{ number_format($item->terpakai ?? 0,0,',','.') }}
                        dari Rp {{ number_format($item->nominal ?? 0,0,',','.') }}
                    </div>
                    <div class="progress-premium">
                        <div class="progress-bar-premium {{ isset($item->lebih) && $item->lebih ? 'progress-bar-danger-premium' : 'progress-bar-success-premium' }}"
                             role="progressbar"
                             style="width: {{ min($item->persen ?? 0, 100) }}%;">
                            @if(($item->persen ?? 0) > 15)
                                {{ number_format($item->persen ?? 0,0) }}%
                            @endif
                        </div>
                    </div>

                    @if(isset($item->persen) && $item->persen >= 80 && $item->persen < 100)
                        <div class="budget-notification warning">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <div>
                                <strong>⚠️ Peringatan!</strong> Budget kategori <strong>{{ optional(optional($item)->kategori)->nama ?? 'N/A' }}</strong>
                                telah mencapai <strong>{{ number_format($item->persen,0) }}%</strong>. Segera atur pengeluaran Anda!
                            </div>
                        </div>
                    @endif

                    @if(isset($item->lebih) && $item->lebih)
                        <div class="budget-notification danger">
                            <i class="bi bi-x-circle-fill"></i>
                            <div>
                                <strong>🚨 Melebihi Batas!</strong> Budget kategori <strong>{{ optional(optional($item)->kategori)->nama ?? 'N/A' }}</strong>
                                telah melebihi batas sebesar <strong>Rp {{ number_format(($item->terpakai ?? 0) - ($item->nominal ?? 0),0,',','.') }}</strong>!
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="empty-state-premium">
                    <i class="bi bi-piggy-bank"></i>
                    <p style="margin-bottom:0;">Belum ada budget untuk bulan ini.</p>
                    <small class="text-muted">Atur budget untuk mengontrol keuangan Anda</small>
                </div>
            @endforelse
        </div>
    </div>

</div>

{{-- ========================= --}}
{{-- MODAL EDIT PROFIL --}}
{{-- ========================= --}}
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-custom">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-person-gear me-2" style="color:#0b7e4b;"></i>
                    Edit Profil
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editProfileForm" action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="fw-bold mb-2">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control form-control-custom"
                               value="{{ optional($user)->name ?? '' }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold mb-2">Email</label>
                        <input type="email" name="email" class="form-control form-control-custom"
                               value="{{ optional($user)->email ?? '' }}" required>
                    </div>

                    <button type="submit" class="btn-success-custom">
                        <i class="bi bi-save me-2"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ========================= --}}
{{-- MODAL GANTI PASSWORD --}}
{{-- ========================= --}}
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-custom">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-key me-2" style="color:#f59e0b;"></i>
                    Ganti Password
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="changePasswordForm" action="{{ route('password.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="fw-bold mb-2">Password Baru</label>
                        <input type="password" name="password" class="form-control form-control-custom"
                               placeholder="Minimal 8 karakter" required>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold mb-2">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control form-control-custom"
                               placeholder="Ketik ulang password" required>
                    </div>

                    <button type="submit" class="btn-warning-custom">
                        <i class="bi bi-arrow-repeat me-2"></i> Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ========================= --}}
{{-- CHART.JS SCRIPT --}}
{{-- ========================= --}}
@php
    $chartLabels = $chartLabels ?? ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $chartPemasukan = $chartPemasukan ?? [0,0,0,0,0,0,0,0,0,0,0,0];
    $chartPengeluaran = $chartPengeluaran ?? [0,0,0,0,0,0,0,0,0,0,0,0];
    $pieLabels = $pieLabels ?? [];
    $pieData = $pieData ?? [];
    $pieColors = $pieColors ?? ['#0b7e4b','#34d399','#f59e0b','#f97316','#b91c1c','#dc2626','#1d4ed8','#3b82f6','#7c3aed','#8b5cf6','#ec4899','#f472b6'];
@endphp

<script>
document.addEventListener("DOMContentLoaded", function() {

    // ========================================
    // LINE CHART
    // ========================================
    var lineCanvas = document.getElementById('lineChart');
    if (lineCanvas) {
        var lineLabels = {!! json_encode($chartLabels) !!};
        var linePemasukan = {!! json_encode($chartPemasukan) !!};
        var linePengeluaran = {!! json_encode($chartPengeluaran) !!};

        new Chart(lineCanvas, {
            type: 'line',
            data: {
                labels: lineLabels,
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: linePemasukan,
                        borderColor: '#0b7e4b',
                        backgroundColor: 'rgba(11, 126, 75, 0.05)',
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#0b7e4b',
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        borderWidth: 3
                    },
                    {
                        label: 'Pengeluaran',
                        data: linePengeluaran,
                        borderColor: '#b91c1c',
                        backgroundColor: 'rgba(185, 28, 28, 0.05)',
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#b91c1c',
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        borderWidth: 3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 20,
                            font: { size: 11, weight: '600' }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(255, 255, 255, 0.95)',
                        titleColor: '#1a2634',
                        bodyColor: '#475569',
                        borderColor: 'rgba(226, 232, 240, 0.5)',
                        borderWidth: 1,
                        cornerRadius: 12,
                        padding: 12,
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': Rp ' +
                                    new Intl.NumberFormat('id-ID').format(context.parsed.y);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.04)',
                            drawBorder: false
                        },
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000000) return 'Rp ' + (value / 1000000) + 'M';
                                if (value >= 1000) return 'Rp ' + (value / 1000) + 'K';
                                return 'Rp ' + value;
                            },
                            font: { size: 10, weight: '500' },
                            color: '#6c7a8a'
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            font: { size: 10, weight: '600' },
                            color: '#1a2634'
                        }
                    }
                },
                animation: { duration: 1200, easing: 'easeOutQuart' }
            }
        });
    }

    // ========================================
    // PIE CHART
    // ========================================
    var pieCanvas = document.getElementById('pieChart');
    if (pieCanvas) {
        var pieLabels = {!! json_encode($pieLabels) !!};
        var pieData = {!! json_encode($pieData) !!};
        var pieColors = {!! json_encode($pieColors) !!};

        new Chart(pieCanvas, {
            type: 'doughnut',
            data: {
                labels: pieLabels.length ? pieLabels : ['Belum Ada Data'],
                datasets: [{
                    data: pieData.length ? pieData : [1],
                    backgroundColor: pieData.length ? pieColors : ['#e9edf4'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 12,
                            font: { size: 10, weight: '500' },
                            boxWidth: 10
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(255, 255, 255, 0.95)',
                        titleColor: '#1a2634',
                        bodyColor: '#475569',
                        borderColor: 'rgba(226, 232, 240, 0.5)',
                        borderWidth: 1,
                        cornerRadius: 12,
                        padding: 12,
                        callbacks: {
                            label: function(context) {
                                var total = 0;
                                for (var i = 0; i < context.dataset.data.length; i++) {
                                    total += context.dataset.data[i];
                                }
                                var percentage = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : 0;
                                return context.label + ': ' + percentage + '% (Rp ' +
                                    new Intl.NumberFormat('id-ID').format(context.parsed) + ')';
                            }
                        }
                    }
                },
                cutout: '60%',
                animation: {
                    duration: 1200,
                    easing: 'easeOutQuart'
                }
            }
        });
    }

    // ========================================
    // YEAR SELECT
    // ========================================
    const yearSelect = document.getElementById('yearSelect');
    if (yearSelect) {
        yearSelect.addEventListener('change', function() {
            const currentUrl = new URL(window.location.href);
            currentUrl.searchParams.set('tahun', this.value);
            window.location.href = currentUrl.toString();
        });
    }

    // ========================================
    // OPEN EDIT PROFILE MODAL
    // ========================================
    window.openEditProfile = function() {
        var modal = new bootstrap.Modal(document.getElementById('editProfileModal'));
        modal.show();
    };

    // ========================================
    // OPEN CHANGE PASSWORD MODAL
    // ========================================
    window.openChangePassword = function() {
        var modal = new bootstrap.Modal(document.getElementById('changePasswordModal'));
        modal.show();
    };
});

// ========================================
// SWEETALERT2 FOR DELETE CONFIRMATION
// ========================================
document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const form = this.closest('form');
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data yang dihapus tidak dapat dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#b91c1c',
            cancelButtonColor: '#6c7a8a',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>
