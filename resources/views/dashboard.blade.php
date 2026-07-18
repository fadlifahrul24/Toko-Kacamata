@php
    $activeFilters = collect([
        'Tahun' => request('year'),
        'Merek' => request('brand'),
        'Jenis' => request('type'),
        'Gender Customer' => request('gender'),
    ])->filter();

    $topBranches = $charts['top_branch_trans'] ?? collect();
    $bestBranchTransactions = $topBranches->max() ?: 1;
    $bestCategory = $charts['category']->sortDesc()->keys()->first() ?? '-';
    $bestPayment = $charts['payment']->sortDesc()->keys()->first() ?? '-';
    $monthlyTotal = $charts['monthly']->sum();
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Penjualan Kacamata | fadli Optik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* =========================================
           TEMA MEFFA SUITE - VARIABLES
           ========================================= */
        :root {
            --bg: #f3f4f6;
            --panel: #ffffff;
            --panel-soft: #f9fafb;
            --ink: #111827;
            --muted: #6b7280;
            --line: #e5e7eb;
            
            /* Meffa Brand Colors */
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --sidebar-bg: #111827;
            --sidebar-hover: #1f2937;
            
            /* Chart & Accent Colors */
            --blue: #3b82f6;
            --cyan: #06b6d4;
            --green: #10b981;
            --orange: #f59e0b;
            --red: #ef4444;
            --violet: #8b5cf6;
            
            /* Modern SaaS Shadows & Radius */
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --radius: 12px;
            --radius-sm: 8px;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--ink);
            background: var(--bg);
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; }

        .app-shell {
            display: grid;
            grid-template-columns: 280px minmax(0, 1fr);
            min-height: 100vh;
        }

        /* =========================================
           SIDEBAR (DARK MODE ALA SUITE)
           ========================================= */
        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            gap: 24px;
            padding: 24px 20px;
            color: #d1d5db;
            background: var(--sidebar-bg);
            border-right: 1px solid #1f2937;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            min-height: 44px;
            padding-bottom: 12px;
            border-bottom: 1px solid #1f2937;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: var(--radius-sm);
            background: var(--primary);
            color: #ffffff;
            font-weight: 800;
            font-size: 16px;
            box-shadow: var(--shadow-sm);
        }

        .brand-title strong,
        .brand-title span { display: block; }

        .brand-title strong { font-size: 15px; color: #ffffff; letter-spacing: -0.01em; }
        .brand-title span { margin-top: 4px; font-size: 12px; color: #9ca3af; }

        .nav-list {
            display: grid;
            gap: 6px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: var(--radius-sm);
            color: #9ca3af;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .nav-item i { width: 20px; text-align: center; }

        .nav-item.active,
        .nav-item:hover {
            color: #ffffff;
            background: var(--sidebar-hover);
        }
        
        .nav-item.active {
            border-left: 4px solid var(--primary);
            padding-left: 10px; /* Kompensasi border */
            border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
        }

        /* =========================================
           FILTER CARD
           ========================================= */
        .filter-card {
            margin-top: auto;
            padding: 20px;
            border-radius: var(--radius);
            background: #1f2937;
            border: 1px solid #374151;
        }

        .filter-card h2 {
            margin: 0 0 16px;
            font-size: 12px;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: #9ca3af;
            font-weight: 700;
        }

        .field { margin-bottom: 12px; }

        .field label {
            display: block;
            margin-bottom: 6px;
            color: #d1d5db;
            font-size: 12px;
            font-weight: 600;
        }

        .field select {
            width: 100%;
            min-height: 40px;
            padding: 0 12px;
            border: 1px solid #4b5563;
            border-radius: var(--radius-sm);
            outline: none;
            color: #ffffff;
            background: #374151;
            font: inherit;
            font-size: 13px;
            transition: border-color 0.2s;
        }
        
        .field select:focus {
            border-color: var(--primary);
        }

        .filter-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 18px;
        }

        .btn {
            min-height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 0;
            border-radius: var(--radius-sm);
            cursor: pointer;
            font: inherit;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-primary { color: #fff; background: var(--primary); }
        .btn-primary:hover { background: var(--primary-hover); }
        
        .btn-ghost { color: #d1d5db; background: rgba(255, 255, 255, 0.05); border: 1px solid #4b5563; }
        .btn-ghost:hover { background: rgba(255, 255, 255, 0.1); color: #fff; }

        /* =========================================
           MAIN LAYOUT & TOPBAR
           ========================================= */
        .main {
            min-width: 0;
            padding: 32px 40px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 32px;
        }

        .search {
            flex: 1;
            max-width: 480px;
            height: 44px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 16px;
            border: 1px solid var(--line);
            border-radius: var(--radius-sm);
            color: var(--muted);
            background: var(--panel);
            box-shadow: var(--shadow-sm);
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        
        .search:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .search input {
            width: 100%;
            border: 0;
            outline: 0;
            color: var(--ink);
            background: transparent;
            font: inherit;
            font-size: 14px;
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .icon-btn,
        .avatar {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border: 1px solid var(--line);
            border-radius: var(--radius-sm);
            background: var(--panel);
            color: var(--muted);
            box-shadow: var(--shadow-sm);
        }

        button.icon-btn {
            cursor: pointer;
            font: inherit;
            transition: all 0.2s;
        }

        .icon-btn:hover {
            color: var(--primary);
            border-color: var(--primary);
            background: #f5f3ff;
        }

        .avatar {
            color: #fff;
            background: var(--primary);
            border-color: var(--primary);
            font-weight: 700;
            font-size: 14px;
        }

        /* =========================================
           HERO SECTION (MEFFA SUITE STYLE)
           ========================================= */
        .hero {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(320px, 0.6fr);
            gap: 24px;
            margin-bottom: 24px;
        }

        .welcome {
            position: relative;
            overflow: hidden;
            min-height: 240px;
            padding: 32px;
            border-radius: var(--radius);
            color: #fff;
            background: linear-gradient(135deg, #1e1b4b, var(--primary));
            box-shadow: var(--shadow-lg);
        }

        .welcome:after {
            content: "";
            position: absolute;
            right: -80px;
            top: -40px;
            width: 320px;
            height: 320px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            border-radius: 50%;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
            padding: 6px 12px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.15);
            font-size: 12px;
            font-weight: 600;
            backdrop-filter: blur(4px);
        }

        .welcome h1 {
            position: relative;
            z-index: 1;
            max-width: 640px;
            margin: 0;
            font-size: clamp(26px, 3.5vw, 36px);
            line-height: 1.15;
            letter-spacing: -0.02em;
        }

        .welcome p {
            position: relative;
            z-index: 1;
            max-width: 640px;
            margin: 16px 0 24px;
            color: rgba(255, 255, 255, 0.85);
            line-height: 1.6;
            font-size: 14px;
        }

        .active-filters {
            position: relative;
            z-index: 1;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 32px;
            padding: 0 12px;
            border-radius: 20px;
            color: #fff;
            background: rgba(255, 255, 255, 0.2);
            font-size: 12px;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(4px);
        }

        /* =========================================
           SUMMARY PANELS & CARDS
           ========================================= */
        .summary-panel {
            display: grid;
            gap: 24px;
        }

        .mini-card,
        .card,
        .table-card,
        .kpi {
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: var(--panel);
            box-shadow: var(--shadow);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .mini-card:hover, .kpi:hover, .card:hover {
            box-shadow: var(--shadow-lg);
        }

        .mini-card {
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .mini-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
        }

        .mini-label i {
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            border-radius: var(--radius-sm);
            color: #fff;
            box-shadow: var(--shadow-sm);
        }

        .mini-card strong {
            display: block;
            margin-top: 16px;
            font-size: clamp(24px, 2vw, 32px);
            letter-spacing: -0.02em;
            color: var(--ink);
        }

        .mini-card span {
            display: block;
            margin-top: 6px;
            color: var(--muted);
            font-size: 13px;
        }

        /* =========================================
           KPI GRID
           ========================================= */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 24px;
            margin-bottom: 24px;
        }

        .kpi {
            position: relative;
            overflow: hidden;
            padding: 24px;
        }

        .kpi:before {
            content: "";
            position: absolute;
            inset: 0 auto 0 0;
            width: 4px;
            background: var(--accent);
        }

        .kpi-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .05em;
            text-transform: uppercase;
        }

        .kpi-icon {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: var(--radius-sm);
            color: var(--accent);
            background: color-mix(in srgb, var(--accent) 10%, transparent);
            font-size: 16px;
        }

        .kpi strong {
            display: block;
            margin-top: 20px;
            font-size: clamp(22px, 2.1vw, 28px);
            line-height: 1.15;
            letter-spacing: -0.01em;
            color: var(--ink);
        }

        .kpi small {
            display: block;
            margin-top: 8px;
            color: var(--muted);
            font-size: 13px;
        }

        /* =========================================
           DASHBOARD GRID & CHARTS
           ========================================= */
        .dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(320px, 0.6fr);
            gap: 24px;
        }

        .stack {
            display: grid;
            gap: 24px;
        }

        .chart-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
        }

        .card {
            min-width: 0;
            padding: 24px;
        }

        .card.large { min-height: 400px; }

        .card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
        }

        .card-title {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.25;
            color: var(--ink);
        }

        .card-subtitle {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 13px;
        }

        .chart-box {
            position: relative;
            height: 300px;
            width: 100%;
        }

        .card.large .chart-box { height: 320px; }

        /* =========================================
           SIDE LIST (RANKING)
           ========================================= */
        .side-list {
            display: grid;
            gap: 12px;
        }

        .rank-item {
            display: grid;
            grid-template-columns: 36px minmax(0, 1fr) auto;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            background: var(--panel-soft);
            border: 1px solid var(--line);
        }

        .rank-no {
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            color: var(--primary);
            background: color-mix(in srgb, var(--primary) 12%, transparent);
            font-size: 12px;
            font-weight: 700;
        }

        .rank-name {
            min-width: 0;
            font-weight: 600;
            font-size: 14px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .rank-bar {
            grid-column: 2 / 4;
            height: 6px;
            overflow: hidden;
            border-radius: 999px;
            background: var(--line);
            margin-top: 4px;
        }

        .rank-bar span {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: var(--primary);
        }

        .rank-value {
            color: var(--ink);
            font-size: 13px;
            font-weight: 700;
        }

        /* =========================================
           INSIGHT GRID
           ========================================= */
        .insight-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .insight {
            padding: 16px;
            border-radius: var(--radius-sm);
            background: var(--panel-soft);
            border: 1px solid var(--line);
        }

        .insight span {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        .insight strong {
            display: block;
            margin-top: 8px;
            font-size: 15px;
            color: var(--ink);
            line-height: 1.25;
        }

        /* =========================================
           TABLES
           ========================================= */
        .table-card {
            margin-top: 24px;
            overflow: hidden;
        }

        .table-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 20px 24px;
            border-bottom: 1px solid var(--line);
            background: #fff;
        }

        .table-head h2 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
        }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            min-width: 720px;
            border-collapse: collapse;
        }

        th, td {
            padding: 16px 24px;
            border-bottom: 1px solid var(--line);
            text-align: left;
            font-size: 14px;
        }

        th {
            color: var(--muted);
            background: var(--panel-soft);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .05em;
            text-transform: uppercase;
        }
        
        td { color: var(--ink); }

        td:last-child,
        th:last-child { text-align: right; }

        .empty {
            padding: 32px;
            color: var(--muted);
            text-align: center;
        }

        /* =========================================
           TOAST NOTIFICATION
           ========================================= */
        .toast {
            position: fixed;
            right: 24px;
            bottom: 24px;
            z-index: 50;
            max-width: min(360px, calc(100vw - 48px));
            padding: 16px 20px;
            border-radius: var(--radius-sm);
            color: #fff;
            background: var(--ink);
            box-shadow: var(--shadow-lg);
            font-size: 13px;
            font-weight: 500;
            transform: translateY(20px);
            opacity: 0;
            pointer-events: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        /* =========================================
           RESPONSIVE DESIGN
           ========================================= */
        @media (max-width: 1180px) {
            .app-shell { grid-template-columns: 240px minmax(0, 1fr); }
            .hero,
            .dashboard-grid { grid-template-columns: 1fr; }
            .summary-panel { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 820px) {
            .app-shell { display: block; }
            .sidebar {
                position: relative;
                height: auto;
                min-height: 0;
                gap: 16px;
                padding: 16px;
                border-radius: 0;
                overflow: visible;
            }
            .brand { padding: 4px 4px 12px; }
            .brand-mark { width: 36px; height: 36px; font-size: 14px; }
            .brand-title strong { font-size: 14px; }
            .brand-title span { font-size: 11px; }
            .nav-list {
                display: flex;
                gap: 8px;
                margin: 0 -16px;
                padding: 0 16px 8px;
                overflow-x: auto;
                scrollbar-width: none;
            }
            .nav-list::-webkit-scrollbar { display: none; }
            .nav-list li { flex: 0 0 auto; }
            .nav-item {
                min-width: max-content;
                padding: 10px 14px;
                font-size: 13px;
                border-radius: var(--radius-sm);
            }
            .nav-item.active { border-left: none; border-bottom: 3px solid var(--primary); padding-left: 14px; }
            .filter-card {
                margin-top: 0;
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
                padding: 16px;
            }
            .filter-card h2 { grid-column: 1 / -1; margin-bottom: 0; }
            .field { margin-bottom: 0; }
            .filter-actions { grid-column: 1 / -1; margin-top: 0; }
            .main { padding: 24px; }
            .topbar { align-items: stretch; flex-direction: column; gap: 16px; }
            .search { max-width: none; }
            .chart-row,
            .insight-grid,
            .summary-panel,
            .kpi-grid { grid-template-columns: 1fr; }
            .welcome { padding: 24px; }
        }

        @media (max-width: 520px) {
            .nav-item { font-size: 12px; }
            .filter-card { grid-template-columns: 1fr; }
            .filter-actions { grid-template-columns: 1fr; }
            .top-actions { justify-content: space-between; }
            .chart-box,
            .card.large .chart-box { height: 260px; }
            .main { padding: 16px; }
        }
    </style>
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-mark">AO</div>
                <div class="brand-title">
                    <strong>Agus Optik</strong>
                    <span>Dashboard Penjualan Kacamata</span>
                </div>
            </div>

            <ul class="nav-list" aria-label="Navigasi dashboard">
                <li><a class="nav-item active" href="#dashboard"><i class="fas fa-chart-pie"></i> Dashboard</a></li>
                <li><a class="nav-item" href="#merek"><i class="fas fa-tags"></i> Merek</a></li>
                <li><a class="nav-item" href="#kacamata"><i class="fas fa-glasses"></i> Kacamata</a></li>
                <li><a class="nav-item" href="#customer"><i class="fas fa-users"></i> Customer</a></li>
                <li><a class="nav-item" href="#transaksi"><i class="fas fa-receipt"></i> Transaksi</a></li>
                <li><a class="nav-item" href="#filter"><i class="fas fa-cog"></i> Pengaturan</a></li>
            </ul>

            <form action="/" method="GET" class="filter-card" id="filter">
                <h2>Filter Data</h2>
                <div class="field">
                    <label for="year">Tahun</label>
                    <select id="year" name="year">
                        <option value="">Semua tahun</option>
                        @foreach($filters['years'] as $y)
                            <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="brand">Merek</label>
                    <select id="brand" name="brand">
                        <option value="">Semua merek</option>
                        @foreach($filters['branches'] as $b)
                            <option value="{{ $b }}" {{ request('brand') == $b ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="type">Jenis kacamata</label>
                    <select id="type" name="type">
                        <option value="">Semua jenis</option>
                        @foreach($filters['categories'] as $c)
                            <option value="{{ $c }}" {{ request('type') == $c ? 'selected' : '' }}>{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="gender">Gender customer</label>
                    <select id="gender" name="gender">
                        <option value="">Semua gender</option>
                        @foreach($filters['methods'] as $m)
                            <option value="{{ $m }}" {{ request('gender') == $m ? 'selected' : '' }}>{{ $m == 'L' ? 'Laki-laki' : 'Perempuan' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Terapkan</button>
                    <a href="/" class="btn btn-ghost"><i class="fas fa-undo"></i> Reset</a>
                </div>
            </form>
        </aside>

        <main class="main">
            <header class="topbar">
                <label class="search" for="dashboardSearch">
                    <i class="fas fa-search"></i>
                    <input id="dashboardSearch" type="search" placeholder="Cari merek, jenis kacamata, gender, atau customer...">
                </label>
                <div class="top-actions">
                    <button class="icon-btn" type="button" id="notifyButton" title="Notifikasi"><i class="fas fa-bell"></i></button>
                    <button class="icon-btn" type="button" id="downloadButton" title="Unduh laporan"><i class="fas fa-download"></i></button>
                    <div class="avatar" title="Administrator">AD</div>
                </div>
            </header>

            <section class="hero" id="dashboard">
                <div class="welcome">
                    <div class="eyebrow"><i class="fas fa-glasses"></i> Dashboard Optik</div>
                    <h1> Dashboard penjualan kacamata Agus Optik</h1>
                    <p>Pantau omzet, transaksi, customer, merek terlaris, dan jenis kacamata yang paling laku berdasarkan filter yang sedang aktif.</p>
                    <div class="active-filters">
                        @forelse($activeFilters as $label => $value)
                            <span class="chip"><i class="fas fa-check-circle"></i> {{ $label }}: {{ $value }}</span>
                        @empty
                            <span class="chip"><i class="fas fa-layer-group"></i> Semua data ditampilkan</span>
                        @endforelse
                    </div>
                </div>

                <div class="summary-panel">
                    <div class="mini-card">
                        <div class="mini-label">Omzet Kacamata <i style="background: var(--primary)" class="fas fa-wallet"></i></div>
                        <strong>Rp {{ number_format($summary['total_sales'], 0, ',', '.') }}</strong>
                        <span>Akumulasi dari data terfilter</span>
                    </div>
                    <div class="mini-card">
                        <div class="mini-label">Merek Terlaris <i style="background: var(--cyan)" class="fas fa-trophy"></i></div>
                        <strong>{{ $summary['cabang_terbaik'] }}</strong>
                        <span>Berdasarkan omzet penjualan</span>
                    </div>
                </div>
            </section>

            <section class="kpi-grid" aria-label="Ringkasan performa">
                <article class="kpi" style="--accent: var(--primary)">
                    <div class="kpi-head">Omzet Kacamata <span class="kpi-icon"><i class="fas fa-dollar-sign"></i></span></div>
                    <strong>Rp {{ number_format($summary['total_sales'], 0, ',', '.') }}</strong>
                    <small>Total omzet keseluruhan</small>
                </article>
                <article class="kpi" style="--accent: var(--cyan)">
                    <div class="kpi-head">Customer <span class="kpi-icon"><i class="fas fa-users"></i></span></div>
                    <strong>{{ number_format($summary['total_customer'], 0, ',', '.') }}</strong>
                    <small>Total customer tercatat</small>
                </article>
                <article class="kpi" style="--accent: var(--orange)">
                    <div class="kpi-head">Transaksi <span class="kpi-icon"><i class="fas fa-shopping-bag"></i></span></div>
                    <strong>{{ number_format($summary['total_transaksi'], 0, ',', '.') }}</strong>
                    <small>Jumlah transaksi masuk</small>
                </article>
                <article class="kpi" style="--accent: var(--violet)">
                    <div class="kpi-head">Jenis Terlaris <span class="kpi-icon"><i class="fas fa-glasses"></i></span></div>
                    <strong>{{ $bestCategory }}</strong>
                    <small>Jenis kacamata dengan omzet tertinggi</small>
                </article>
            </section>

            <section class="dashboard-grid">
                <div class="stack">
                    <article class="card large" id="transaksi">
                        <div class="card-header">
                            <div>
                                <h2 class="card-title">Tren Omzet Bulanan</h2>
                                <p class="card-subtitle">Omzet penjualan kacamata Januari sampai Desember</p>
                            </div>
                            <span class="chip" style="color: var(--primary); background: #eef2ff; border: 1px solid #c7d2fe;">Rp {{ number_format($monthlyTotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="chart-box"><canvas id="monthlyChart"></canvas></div>
                    </article>

                    <div class="chart-row">
                        <article class="card" id="merek">
                            <div class="card-header">
                                <div>
                                    <h2 class="card-title">Omzet per Merek</h2>
                                    <p class="card-subtitle">Perbandingan omzet berdasarkan merek kacamata</p>
                                </div>
                            </div>
                            <div class="chart-box"><canvas id="branchChart"></canvas></div>
                        </article>
                        <article class="card" id="kacamata">
                            <div class="card-header">
                                <div>
                                    <h2 class="card-title">Jenis Kacamata</h2>
                                    <p class="card-subtitle">Distribusi omzet per jenis kacamata</p>
                                </div>
                            </div>
                            <div class="chart-box"><canvas id="categoryChart"></canvas></div>
                        </article>
                    </div>
                </div>

                <aside class="stack">
                    <article class="card">
                        <div class="card-header">
                            <div>
                                <h2 class="card-title">Gender Customer</h2>
                                <p class="card-subtitle">Segmen customer paling sering membeli: {{ $bestPayment == 'L' ? 'Laki-laki' : ($bestPayment == 'P' ? 'Perempuan' : $bestPayment) }}</p>
                            </div>
                        </div>
                        <div class="chart-box"><canvas id="paymentChart"></canvas></div>
                    </article>

                    <article class="card">
                        <div class="card-header">
                            <div>
                                <h2 class="card-title">Top Merek Transaksi</h2>
                                <p class="card-subtitle">Ranking berdasarkan jumlah transaksi</p>
                            </div>
                        </div>
                        <div class="side-list">
                            @forelse($topBranches as $branch => $total)
                                <div class="rank-item">
                                    <div class="rank-no">{{ $loop->iteration }}</div>
                                    <div class="rank-name">{{ $branch }}</div>
                                    <div class="rank-value">{{ number_format($total, 0, ',', '.') }}</div>
                                    <div class="rank-bar"><span style="width: {{ max(8, ($total / $bestBranchTransactions) * 100) }}%"></span></div>
                                </div>
                            @empty
                                <div class="empty">Belum ada data transaksi.</div>
                            @endforelse
                        </div>
                    </article>
                </aside>
            </section>

            <section class="chart-row" style="margin-top: 24px;">
                <article class="card" id="customer">
                    <div class="card-header">
                        <div>
                            <h2 class="card-title">Top 5 Customer</h2>
                            <p class="card-subtitle">Jumlah pembelian kacamata berdasarkan customer</p>
                        </div>
                    </div>
                    <div class="chart-box"><canvas id="employeeChart"></canvas></div>
                </article>

                <article class="card">
                    <div class="card-header">
                        <div>
                            <h2 class="card-title">Insight Cepat</h2>
                            <p class="card-subtitle">Ringkasan yang paling perlu dilihat</p>
                        </div>
                    </div>
                    <div class="insight-grid">
                        <div class="insight">
                            <span>Merek terlaris</span>
                            <strong>{{ $summary['cabang_terbaik'] }}</strong>
                        </div>
                        <div class="insight">
                            <span>Jenis dominan</span>
                            <strong>{{ $bestCategory }}</strong>
                        </div>
                        <div class="insight">
                            <span>Gender dominan</span>
                            <strong>{{ $bestPayment == 'L' ? 'Laki-laki' : ($bestPayment == 'P' ? 'Perempuan' : $bestPayment) }}</strong>
                        </div>
                    </div>
                    <div class="chart-box" style="height: 220px; margin-top: 24px;"><canvas id="branchTransactionChart"></canvas></div>
                </article>
            </section>

            <section class="table-card" id="ringkasan">
                <div class="table-head">
                    <h2>Ringkasan Merek</h2>
                    <span class="chip" style="color: var(--primary); background: #eef2ff; border: 1px solid #c7d2fe;">{{ $charts['branch']->count() }} merek</span>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Merek</th>
                                <th>Omzet</th>
                                <th>Transaksi</th>
                                <th>Kontribusi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($charts['branch']->sortDesc() as $branch => $sales)
                                @php
                                    $transactions = $charts['top_branch_trans'][$branch] ?? 0;
                                    $contribution = $summary['total_sales'] > 0 ? ($sales / $summary['total_sales']) * 100 : 0;
                                @endphp
                                <tr>
                                    <td><strong>{{ $branch }}</strong></td>
                                    <td>Rp {{ number_format($sales, 0, ',', '.') }}</td>
                                    <td>{{ number_format($transactions, 0, ',', '.') }}</td>
                                    <td>{{ number_format($contribution, 1, ',', '.') }}%</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="empty">Belum ada data untuk filter ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Mengambil warna dari CSS Variables Tema Meffa
        const css = getComputedStyle(document.documentElement);
        const colors = {
            primary: css.getPropertyValue('--primary').trim(),
            blue: css.getPropertyValue('--blue').trim(),
            cyan: css.getPropertyValue('--cyan').trim(),
            green: css.getPropertyValue('--green').trim(),
            orange: css.getPropertyValue('--orange').trim(),
            red: css.getPropertyValue('--red').trim(),
            violet: css.getPropertyValue('--violet').trim(),
            muted: css.getPropertyValue('--muted').trim(),
            line: css.getPropertyValue('--line').trim(),
            ink: css.getPropertyValue('--ink').trim()
        };

        const rupiah = value => new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(value || 0);

        if (window.Chart) {
            Chart.defaults.font.family = 'Inter, system-ui, sans-serif';
            Chart.defaults.color = colors.muted;

            const baseOptions = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { usePointStyle: true, boxWidth: 8, boxHeight: 8 } },
                    tooltip: {
                        padding: 12,
                        backgroundColor: '#111827',
                        titleColor: '#ffffff',
                        bodyColor: '#d1d5db',
                        displayColors: true,
                        cornerRadius: 8
                    }
                }
            };

            const moneyAxis = {
                ticks: { callback: value => new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(value) },
                grid: { color: colors.line, drawBorder: false }
            };

            new Chart(document.getElementById('monthlyChart'), {
                type: 'line',
                data: {
                    labels: {!! json_encode($charts['monthly']->keys()) !!},
                    datasets: [{
                        label: 'Omzet',
                        data: {!! json_encode($charts['monthly']->values()) !!},
                        borderColor: colors.primary,
                        backgroundColor: 'rgba(79, 70, 229, 0.1)',
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: colors.primary,
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    ...baseOptions,
                    plugins: {
                        ...baseOptions.plugins,
                        tooltip: { ...baseOptions.plugins.tooltip, callbacks: { label: context => rupiah(context.raw) } }
                    },
                    scales: { x: { grid: { display: false } }, y: moneyAxis }
                },
            });

            new Chart(document.getElementById('paymentChart'), {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($charts['payment']->keys()) !!},
                    datasets: [{
                        data: {!! json_encode($charts['payment']->values()) !!},
                        backgroundColor: [colors.primary, colors.cyan, colors.orange, colors.red, colors.violet],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: { ...baseOptions, cutout: '75%' }
            });

            new Chart(document.getElementById('branchChart'), {
                type: 'bar',
                data: {
                    labels: {!! json_encode($charts['branch']->keys()) !!},
                    datasets: [{
                        label: 'Omzet',
                        data: {!! json_encode($charts['branch']->values()) !!},
                        backgroundColor: colors.primary,
                        borderRadius: 6,
                        maxBarThickness: 40
                    }]
                },
                options: {
                    ...baseOptions,
                    plugins: {
                        ...baseOptions.plugins,
                        tooltip: { ...baseOptions.plugins.tooltip, callbacks: { label: context => rupiah(context.raw) } }
                    },
                    scales: { x: { grid: { display: false } }, y: moneyAxis }
                }
            });

            new Chart(document.getElementById('categoryChart'), {
                type: 'polarArea',
                data: {
                    labels: {!! json_encode($charts['category']->keys()) !!},
                    datasets: [{
                        data: {!! json_encode($charts['category']->values()) !!},
                        backgroundColor: [
                            'rgba(79,70,229,0.85)', 
                            'rgba(6,182,212,0.85)', 
                            'rgba(245,158,11,0.85)', 
                            'rgba(239,68,68,0.85)', 
                            'rgba(139,92,246,0.85)'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    ...baseOptions,
                    plugins: {
                        ...baseOptions.plugins,
                        tooltip: { ...baseOptions.plugins.tooltip, callbacks: { label: context => `${context.label}: ${rupiah(context.raw)}` } }
                    },
                    scales: { r: { grid: { color: colors.line }, ticks: { display: false } } }
                }
            });

            new Chart(document.getElementById('employeeChart'), {
                type: 'bar',
                data: {
                    labels: {!! json_encode($charts['employee']->keys()) !!},
                    datasets: [{
                        label: 'Transaksi',
                        data: {!! json_encode($charts['employee']->values()) !!},
                        backgroundColor: colors.cyan,
                        borderRadius: 6,
                        maxBarThickness: 32
                    }]
                },
                options: {
                    ...baseOptions,
                    indexAxis: 'y',
                    scales: { x: { grid: { color: colors.line } }, y: { grid: { display: false } } }
                }
            });

            new Chart(document.getElementById('branchTransactionChart'), {
                type: 'bar',
                data: {
                    labels: {!! json_encode($topBranches->keys()) !!},
                    datasets: [{
                        label: 'Transaksi',
                        data: {!! json_encode($topBranches->values()) !!},
                        backgroundColor: colors.violet,
                        borderRadius: 6,
                        maxBarThickness: 32
                    }]
                },
                options: {
                    ...baseOptions,
                    scales: { x: { grid: { display: false } }, y: { grid: { color: colors.line } } }
                }
            });
        }

        const searchInput = document.getElementById('dashboardSearch');
        const rows = [...document.querySelectorAll('tbody tr')];
        searchInput.addEventListener('input', event => {
            const keyword = event.target.value.toLowerCase().trim();
            rows.forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
            });
        });

        const toast = document.createElement('div');
        toast.className = 'toast';
        document.body.appendChild(toast);

        const showToast = message => {
            toast.textContent = message;
            toast.classList.add('show');
            window.clearTimeout(showToast.timer);
            showToast.timer = window.setTimeout(() => toast.classList.remove('show'), 2600);
        };

        document.querySelectorAll('.nav-item[href^="#"]').forEach(link => {
            link.addEventListener('click', event => {
                event.preventDefault();
                const target = document.querySelector(link.getAttribute('href'));
                if (!target) return;

                document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));
                link.classList.add('active');
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });

        document.getElementById('notifyButton').addEventListener('click', () => {
            showToast('Dashboard aktif: data omzet, merek, kacamata, customer, dan transaksi sudah tersambung.');
        });

        document.getElementById('downloadButton').addEventListener('click', () => {
            const tableRows = [...document.querySelectorAll('#ringkasan tr')];
            const csv = tableRows.map(row => {
                return [...row.children].map(cell => `"${cell.textContent.trim().replaceAll('"', '""')}"`).join(',');
            }).join('\n');
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const anchor = document.createElement('a');
            anchor.href = url;
            anchor.download = 'ringkasan-penjualan-kacamata.csv';
            anchor.click();
            URL.revokeObjectURL(url);
            showToast('Laporan ringkasan merek berhasil diunduh.');
        });
    </script>
</body>
</html>