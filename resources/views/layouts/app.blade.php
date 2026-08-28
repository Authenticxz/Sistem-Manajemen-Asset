<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Asset Management')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --bg: #0b1437;
            --panel: #111c44;
            --panel-soft: #1b2559;
            --border: #262f5c;
            --accent: #7551FF;
            --accent-2: #4318FF;
            --cyan: #39B8FF;
            --text: #ffffff;
            --muted: #a3aed0;
            --success: #05CD99;
            --warning: #FFB547;
            --danger: #EE5D50;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            flex-shrink: 0;
            background: linear-gradient(180deg, #0b1437 0%, #0f1a42 100%);
            border-right: 1px solid var(--border);
            padding: 28px 20px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: .5px;
            margin-bottom: 40px;
            padding-left: 8px;
        }

        .brand span {
            color: var(--accent);
        }

        .nav-group {
            margin-bottom: 8px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 12px;
            color: var(--muted);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 4px;
            transition: background .15s ease, color .15s ease;
        }

        .nav-item:hover {
            background: var(--panel-soft);
            color: var(--text);
        }

        .nav-item.active {
            background: linear-gradient(90deg, var(--accent-2), var(--accent));
            color: #fff;
        }

        .nav-item svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .promo-card {
            margin-top: auto;
            background: linear-gradient(160deg, var(--accent-2), var(--accent) 70%);
            border-radius: 18px;
            padding: 22px 18px;
            text-align: center;
        }

        .promo-card .icon-wrap {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .15);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px;
        }

        .promo-card h4 {
            font-size: 14px;
            margin: 0 0 6px;
        }

        .promo-card p {
            font-size: 12px;
            color: rgba(255, 255, 255, .8);
            margin: 0 0 16px;
            line-height: 1.5;
        }

        .promo-card .btn-white {
            display: inline-block;
            background: #fff;
            color: var(--accent-2);
            font-weight: 700;
            font-size: 12.5px;
            padding: 9px 18px;
            border-radius: 10px;
        }

        /* Main content */
        .main {
            flex: 1;
            padding: 28px 32px 60px;
            max-width: 100%;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 4px;
        }

        .page-title {
            font-size: 26px;
            font-weight: 800;
            margin: 0;
        }

        .topbar-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 10px 16px;
            min-width: 240px;
        }

        .search-box input,
        .search-box select {
            background: transparent;
            border: none;
            outline: none;
            color: var(--text);
            font-size: 13px;
            width: 100%;
        }

        .search-box select option {
            background: var(--panel);
        }

        .search-box svg {
            width: 16px;
            height: 16px;
            color: var(--muted);
            flex-shrink: 0;
        }

        .grid {
            display: grid;
            gap: 20px;
        }

        .grid-6 {
            grid-template-columns: repeat(6, 1fr);
        }

        .grid-3 {
            grid-template-columns: 2fr 1fr;
        }

        .grid-2 {
            grid-template-columns: 1fr 1fr;
        }

        @media (max-width: 1100px) {
            .grid-6 {
                grid-template-columns: repeat(2, 1fr);
            }

            .grid-3,
            .grid-2 {
                grid-template-columns: 1fr;
            }

            .sidebar {
                display: none;
            }
        }

        .card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 22px;
        }

        .stat-card {
            grid-column: span 2;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon svg {
            width: 20px;
            height: 20px;
        }

        .stat-label {
            color: var(--muted);
            font-size: 12.5px;
            margin-bottom: 4px;
        }

        .stat-value {
            font-size: 19px;
            font-weight: 700;
        }

        .bg-purple {
            background: rgba(117, 81, 255, .18);
            color: #a78bff;
        }

        .bg-green {
            background: rgba(5, 205, 153, .18);
            color: var(--success);
        }

        .bg-orange {
            background: rgba(255, 181, 71, .18);
            color: var(--warning);
        }

        .bg-red {
            background: rgba(238, 93, 80, .18);
            color: var(--danger);
        }

        .bg-cyan {
            background: rgba(57, 184, 255, .18);
            color: var(--cyan);
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            margin: 0 0 4px;
        }

        .section-sub {
            font-size: 12.5px;
            color: var(--muted);
            margin: 0 0 18px;
        }

        .legend-row {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 10px;
        }

        .legend-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .legend-row b {
            color: var(--text);
            margin-left: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            text-align: left;
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: var(--muted);
            padding: 0 10px 14px;
            border-bottom: 1px solid var(--border);
        }

        tbody td {
            padding: 14px 10px;
            font-size: 13.5px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: var(--panel-soft);
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .badge-good {
            background: rgba(5, 205, 153, .15);
            color: var(--success);
        }

        .badge-upgrade {
            background: rgba(255, 181, 71, .15);
            color: var(--warning);
        }

        .badge-break {
            background: rgba(238, 93, 80, .15);
            color: var(--danger);
        }

        .table-link {
            color: var(--cyan);
            font-weight: 600;
        }

        .empty-row {
            text-align: center;
            color: var(--muted);
            padding: 32px 0;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 18px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            border: 1px solid transparent;
            cursor: pointer;
            font-family: inherit;
        }

        .btn-primary {
            background: linear-gradient(90deg, var(--accent-2), var(--accent));
            color: #fff;
        }

        .btn-outline {
            background: transparent;
            border-color: var(--border);
            color: var(--text);
        }

        .btn-outline:hover {
            background: var(--panel-soft);
        }

        .btn-danger {
            background: transparent;
            border-color: rgba(238, 93, 80, .4);
            color: var(--danger);
        }

        .btn-danger:hover {
            background: rgba(238, 93, 80, .12);
        }

        .btn-success {
            background: rgba(5, 205, 153, .15);
            border-color: rgba(5, 205, 153, .3);
            color: var(--success);
        }

        .btn-sm {
            padding: 7px 13px;
            font-size: 12px;
        }

        /* Forms */
        .form-label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            width: 100%;
            background: var(--panel-soft);
            border: 1px solid var(--border);
            color: var(--text);
            padding: 11px 14px;
            border-radius: 10px;
            font-size: 13.5px;
            font-family: inherit;
            outline: none;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--accent);
        }

        .form-select option {
            background: var(--panel-soft);
        }

        .form-control::placeholder {
            color: #5c6690;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-bottom: 18px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-hint {
            font-size: 11.5px;
            color: var(--muted);
            margin-top: 6px;
        }

        .form-hint a {
            color: var(--cyan);
            font-weight: 600;
        }

        @media (max-width: 700px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        /* Alerts */
        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 13.5px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .alert-success {
            background: rgba(5, 205, 153, .12);
            border: 1px solid rgba(5, 205, 153, .3);
            color: var(--success);
        }

        .alert-error {
            background: rgba(238, 93, 80, .12);
            border: 1px solid rgba(238, 93, 80, .3);
            color: var(--danger);
        }

        .alert ul {
            margin: 0;
            padding-left: 18px;
        }

        /* Avatar */
        .avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-2), var(--cyan));
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        .row-flex {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Pagination */
        .pagination {
            display: flex;
            gap: 6px;
            list-style: none;
            padding: 0;
            margin: 22px 0 0;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--muted);
            border: 1px solid var(--border);
            background: var(--panel-soft);
        }

        .pagination .active span {
            background: linear-gradient(90deg, var(--accent-2), var(--accent));
            color: #fff;
            border-color: transparent;
        }

        .pagination .disabled span {
            opacity: .4;
        }

        .pagination a:hover {
            color: var(--text);
        }

        .dl {
            margin: 0;
        }

        .dl-row {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid var(--border);
            font-size: 13.5px;
        }

        .dl-row:last-child {
            border-bottom: none;
        }

        .dl-row dt {
            width: 190px;
            flex-shrink: 0;
            color: var(--muted);
            font-weight: 600;
        }

        .dl-row dd {
            margin: 0;
        }
    </style>
    @yield('head')
</head>

<body>
    <div class="layout">
        <aside class="sidebar">
            <div class="brand">IT
                <span> Karunia Group</span>
            </div>


            <div class="nav-group">
                <a href="{{ route('dashboard') }}"
                    class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9.5 12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V9.5Z" />
                    </svg>
                    Dashboard
                </a>
                <a href="{{ route('assets.index') }}"
                    class="nav-item {{ request()->routeIs('assets.*') && !request()->routeIs('assets.print-qr*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="7" width="18" height="14" rx="2" />
                        <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                    </svg>
                    Daftar Aset
                </a>
                <a href="{{ route('employees.index') }}"
                    class="nav-item {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="8" r="3.5" />
                        <path d="M2.5 19c1-3.5 3.7-5.5 6.5-5.5s5.5 2 6.5 5.5" />
                        <circle cx="17.5" cy="8.5" r="2.5" />
                        <path d="M15.5 13.2c2 .3 3.7 1.9 4.5 4.8" />
                    </svg>
                    Karyawan
                </a>
                <a href="{{ route('assets.print-qr-bulk') }}"
                    class="nav-item {{ request()->routeIs('assets.print-qr*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7" rx="1" />
                        <rect x="14" y="3" width="7" height="7" rx="1" />
                        <rect x="3" y="14" width="7" height="7" rx="1" />
                        <path d="M14 14h3m4 0h-1m-6 4h1m3 0h3m-3-3v6" />
                    </svg>
                    Cetak QR
                </a>
            </div>

            <div class="promo-card">
                <div class="icon-wrap">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#fff"
                        stroke-width="2">
                        <rect x="3" y="3" width="7" height="7" rx="1" />
                        <rect x="14" y="3" width="7" height="7" rx="1" />
                        <rect x="3" y="14" width="7" height="7" rx="1" />
                    </svg>
                </div>
                <h4>Label QR Aset</h4>
                <p>Cetak label QR untuk semua aset yang belum ditempeli, siap tempel ke barang fisik.</p>
                <a href="{{ route('assets.print-qr-bulk') }}" class="btn-white">Cetak Sekarang</a>
            </div>
        </aside>

        <main class="main">
            <div class="topbar">
                <div>
                    <div class="breadcrumb">@yield('breadcrumb', 'Halaman')</div>
                    <h1 class="page-title">@yield('title', 'Asset Management')</h1>
                </div>
                <div class="topbar-actions">
                    @yield('topbar-actions')
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @yield('scripts')
</body>

</html>
