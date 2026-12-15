<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kütüphane Ödünç Sistemi') - BTÖ-303</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --primary-light: #eef2ff;
            --secondary: #0f172a;
            --accent: #06b6d4;
            --success: #10b981;
            --success-bg: #ecfdf5;
            --danger: #ef4444;
            --danger-bg: #fef2f2;
            --warning: #f59e0b;
            --warning-bg: #fffbeb;
            --bg-body: #f8fafc;
            --surface: #ffffff;
            --border: #e2e8f0;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --radius-md: 10px;
            --radius-lg: 14px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.06);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.08), 0 2px 4px -2px rgba(0,0,0,0.05);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -4px rgba(0,0,0,0.05);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            line-height: 1.5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a {
            color: var(--primary);
            text-decoration: none;
            transition: color 0.15s ease;
        }

        a:hover {
            color: var(--primary-hover);
        }

        /* Header & Navigation */
        .navbar {
            background-color: var(--surface);
            border-bottom: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 4rem;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--secondary);
            text-decoration: none;
        }

        .brand-badge {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: #ffffff;
            width: 2.25rem;
            height: 2.25rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            list-style: none;
        }

        .nav-link {
            padding: 0.5rem 0.85rem;
            border-radius: var(--radius-md);
            font-size: 0.925rem;
            font-weight: 500;
            color: var(--text-muted);
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .nav-link:hover {
            color: var(--primary);
            background-color: var(--primary-light);
        }

        .nav-link.active {
            color: var(--primary);
            background-color: var(--primary-light);
            font-weight: 600;
        }

        /* Main Container */
        .main-wrapper {
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            padding: 2rem 1.25rem;
            flex: 1;
        }

        /* Flash Messages */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: var(--radius-md);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            font-size: 0.95rem;
            border: 1px solid transparent;
        }

        .alert-success {
            background-color: var(--success-bg);
            color: #065f46;
            border-color: #a7f3d0;
        }

        .alert-danger {
            background-color: var(--danger-bg);
            color: #991b1b;
            border-color: #fecaca;
        }

        .alert-warning {
            background-color: var(--warning-bg);
            color: #92400e;
            border-color: #fde68a;
        }

        /* Page Headers */
        .page-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.75rem;
        }

        .page-title {
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--secondary);
            letter-spacing: -0.02em;
        }

        .page-subtitle {
            font-size: 0.925rem;
            color: var(--text-muted);
            margin-top: 0.25rem;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.6rem 1.15rem;
            font-size: 0.925rem;
            font-weight: 600;
            border-radius: var(--radius-md);
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.15s ease;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-primary {
            background-color: var(--primary);
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            color: #ffffff;
        }

        .btn-secondary {
            background-color: #ffffff;
            color: var(--text-main);
            border-color: var(--border);
        }

        .btn-secondary:hover {
            background-color: #f1f5f9;
        }

        .btn-danger {
            background-color: var(--danger);
            color: #ffffff;
        }

        .btn-danger:hover {
            background-color: #dc2626;
            color: #ffffff;
        }

        .btn-sm {
            padding: 0.35rem 0.75rem;
            font-size: 0.825rem;
        }

        /* Cards & Containers */
        .card {
            background-color: var(--surface);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .card-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #fafbfd;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--secondary);
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Filter & Search Bar */
        .filter-bar {
            background-color: var(--surface);
            padding: 1rem 1.25rem;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            margin-bottom: 1.5rem;
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            align-items: center;
            justify-content: space-between;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            align-items: center;
            flex: 1;
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--secondary);
            margin-bottom: 0.4rem;
        }

        .form-control, .form-select {
            width: 100%;
            padding: 0.65rem 0.9rem;
            font-size: 0.95rem;
            color: var(--text-main);
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
            font-family: inherit;
        }

        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        }

        .is-invalid {
            border-color: var(--danger) !important;
        }

        .invalid-feedback {
            color: var(--danger);
            font-size: 0.825rem;
            margin-top: 0.35rem;
        }

        /* Tables */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.925rem;
        }

        .table th {
            padding: 0.85rem 1rem;
            font-weight: 600;
            color: var(--text-muted);
            background-color: #f8fafc;
            border-bottom: 1px solid var(--border);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
        }

        .table td {
            padding: 1rem;
            border-bottom: 1px solid var(--border);
            color: var(--text-main);
            vertical-align: middle;
        }

        .table tr:last-child td {
            border-bottom: none;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.6rem;
            font-size: 0.775rem;
            font-weight: 600;
            border-radius: 9999px;
            white-space: nowrap;
        }

        .badge-success {
            background-color: var(--success-bg);
            color: #065f46;
        }

        .badge-warning {
            background-color: var(--warning-bg);
            color: #92400e;
        }

        .badge-danger {
            background-color: var(--danger-bg);
            color: #991b1b;
        }

        .badge-info {
            background-color: var(--primary-light);
            color: var(--primary);
        }

        /* Empty State */
        .empty-state {
            padding: 3.5rem 1.5rem;
            text-align: center;
        }

        .empty-icon {
            font-size: 2.75rem;
            margin-bottom: 1rem;
            color: var(--text-muted);
        }

        .empty-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--secondary);
            margin-bottom: 0.5rem;
        }

        .empty-text {
            color: var(--text-muted);
            font-size: 0.925rem;
            max-width: 420px;
            margin: 0 auto 1.25rem;
        }

        /* Pagination custom wrapper */
        .pagination-wrapper {
            margin-top: 1.5rem;
            width: 100%;
        }

        .custom-pagination {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            font-size: 0.875rem;
            color: var(--text-muted);
            width: 100%;
        }

        .pagination-buttons {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            flex-wrap: wrap;
        }

        .page-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2.25rem;
            height: 2.25rem;
            padding: 0 0.75rem;
            border-radius: var(--radius-md);
            border: 1px solid var(--border);
            background-color: var(--surface);
            color: var(--text-main);
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .page-btn:hover:not(.disabled) {
            background-color: var(--primary-light);
            color: var(--primary);
            border-color: var(--primary);
        }

        .page-btn.active {
            background-color: var(--primary);
            color: #ffffff !important;
            border-color: var(--primary);
            font-weight: 600;
        }

        .page-btn.disabled {
            opacity: 0.45;
            cursor: not-allowed;
            background-color: #f8fafc;
            color: var(--text-muted);
        }

        /* Prevent any large SVGs anywhere in navigation/pagination */
        nav svg, .pagination svg {
            width: 1.25rem !important;
            height: 1.25rem !important;
            max-width: 20px !important;
            max-height: 20px !important;
            display: inline-block !important;
        }

        /* Footer */
        .footer {
            background-color: var(--surface);
            border-top: 1px solid var(--border);
            padding: 1.5rem;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.85rem;
            margin-top: auto;
        }

        /* Mobile Adjustments (375px safe) */
        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                height: auto;
                padding: 1rem;
                gap: 0.75rem;
            }

            .nav-links {
                width: 100%;
                justify-content: space-around;
                flex-wrap: wrap;
            }

            .nav-link {
                padding: 0.4rem 0.6rem;
                font-size: 0.85rem;
            }

            .main-wrapper {
                padding: 1rem 0.75rem;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .filter-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-form {
                flex-direction: column;
                align-items: stretch;
            }

            .table td, .table th {
                padding: 0.75rem 0.5rem;
                font-size: 0.85rem;
            }

            .btn {
                width: 100%;
            }

            .btn-inline {
                width: auto;
            }

            .custom-pagination {
                flex-direction: column;
                align-items: center;
                gap: 0.75rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="{{ route('dashboard') }}" class="brand">
                <div class="brand-badge">📚</div>
                <span>Kütüphane Sistemi</span>
            </a>
            <ul class="nav-links">
                @auth
                    <li>
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            🏠 Panel
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('kitaps.index') }}" class="nav-link {{ request()->routeIs('kitaps.*') ? 'active' : '' }}">
                            📖 Kitap Envanteri
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('oduncs.index') }}" class="nav-link {{ request()->routeIs('oduncs.*') ? 'active' : '' }}">
                            🔄 Ödünç İşlemleri
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('uyes.index') }}" class="nav-link {{ request()->routeIs('uyes.*') ? 'active' : '' }}">
                            👥 Üyeler
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('kategoris.index') }}" class="nav-link {{ request()->routeIs('kategoris.*') ? 'active' : '' }}">
                            🏷️ Kategoriler
                        </a>
                    </li>
                    <li style="margin-left: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span class="badge badge-info" style="font-size: 0.8rem; padding: 0.35rem 0.65rem;">
                            👤 {{ Auth::user()->name }}
                        </span>
                        <form action="{{ route('logout') }}" method="POST" style="display: inline-block;">
                            @csrf
                            <button type="submit" class="btn btn-secondary btn-sm" title="Oturumu Kapat">Çıkış</button>
                        </form>
                    </li>
                @else
                    <li>
                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                            🔑 Yönetici Girişi
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </nav>

    <main class="main-wrapper">
        {{-- Flash Mesajları --}}
        @if (session('success'))
            <div class="alert alert-success">
                <span>✅</span>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                <span>⚠️</span>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <span>❗</span>
                <div>
                    <strong>Lütfen aşağıdaki hataları düzeltiniz:</strong>
                    <ul style="margin-top: 0.4rem; padding-left: 1.25rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        <p>BTÖ-303 Ara Uygulama: Konsept Tabanlı Laravel CRUD Projesi &bull; Kütüphane Ödünç Sistemi &copy; 2026</p>
    </footer>
</body>
</html>
