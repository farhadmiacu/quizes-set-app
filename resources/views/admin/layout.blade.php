<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page-title', 'Admin Panel') — Quiz Set Builder</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0a0c12;
            --surface: #12151f;
            --surface2: #1a1e2e;
            --surface3: #222640;
            --border: #252a3d;
            --accent: #00d4ff;
            --accent2: #7c3aed;
            --green: #00e5a0;
            --red: #ff4d6d;
            --text: #dde4f0;
            --muted: #5a6380;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Hind Siliguri', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: 220px;
            height: 100vh;
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .sidebar-logo {
            padding: 24px 20px 20px;
            border-bottom: 1px solid var(--border);
        }

        .sidebar-logo a {
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-logo .logo-icon {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
        }

        .sidebar-logo .logo-text {
            font-size: 14px;
            font-weight: 700;
            color: var(--text);
            line-height: 1.2;
        }

        .sidebar-logo .logo-sub {
            font-size: 11px;
            color: var(--muted);
        }

        .sidebar-nav {
            padding: 16px 12px;
            flex: 1;
        }

        .nav-label {
            font-size: 10px;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 8px;
            margin-bottom: 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            text-decoration: none;
            color: var(--muted);
            font-size: 14px;
            font-weight: 500;
            transition: all .2s;
            margin-bottom: 2px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: var(--surface2);
            color: var(--text);
        }

        .nav-link.active {
            color: var(--accent);
        }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid var(--border);
            font-size: 12px;
            color: var(--muted);
        }

        /* ── Main ── */
        .main {
            margin-left: 220px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ── Top bar ── */
        .topbar {
            position: sticky;
            top: 0;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 28px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 50;
        }

        .topbar-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--text);
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 8px;
            font-family: 'Hind Siliguri', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all .2s;
            white-space: nowrap;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            color: #fff;
        }

        .btn-primary:hover { opacity: .88; }

        .btn-secondary {
            background: var(--surface3);
            color: var(--text);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover { background: var(--surface2); }

        .btn-danger {
            background: rgba(255,77,109,.15);
            color: var(--red);
            border: 1px solid rgba(255,77,109,.3);
        }

        .btn-danger:hover { background: rgba(255,77,109,.25); }

        .btn-success {
            background: rgba(0,229,160,.12);
            color: var(--green);
            border: 1px solid rgba(0,229,160,.25);
        }

        .btn-success:hover { background: rgba(0,229,160,.22); }

        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
        }

        /* ── Alerts ── */
        .alert {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            margin: 16px 28px 0;
        }

        .alert-success {
            background: rgba(0,229,160,.12);
            border: 1px solid rgba(0,229,160,.3);
            color: var(--green);
        }

        .alert-error {
            background: rgba(255,77,109,.12);
            border: 1px solid rgba(255,77,109,.3);
            color: var(--red);
        }

        .alert-close {
            margin-left: auto;
            cursor: pointer;
            opacity: .6;
            font-size: 18px;
            background: none;
            border: none;
            color: inherit;
        }

        /* ── Content area ── */
        .content {
            padding: 28px;
            flex: 1;
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <a href="{{ route('admin.sets.index') }}">
            <div class="logo-icon">📚</div>
            <div>
                <div class="logo-text">Quiz Builder</div>
                <div class="logo-sub">Admin Panel</div>
            </div>
        </a>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">মেনু</div>
        <a href="{{ route('admin.sets.index') }}"
           class="nav-link {{ request()->routeIs('admin.sets.index') ? 'active' : '' }}">
            📚 সব Sets
        </a>
        <a href="{{ route('admin.sets.create') }}"
           class="nav-link {{ request()->routeIs('admin.sets.create') ? 'active' : '' }}">
            ➕ নতুন Set
        </a>
    </nav>

    <div class="sidebar-footer">Quiz Set Builder v1.0</div>
</aside>

<!-- Main -->
<div class="main">
    <!-- Top bar -->
    <header class="topbar">
        <h1 class="topbar-title">@yield('page-title', 'Dashboard')</h1>
        <div class="topbar-actions">
            <a href="{{ route('admin.sets.create') }}" class="btn btn-primary">
                ➕ নতুন Set
            </a>
        </div>
    </header>

    <!-- Flash alerts -->
    @if(session('success'))
        <div class="alert alert-success" id="flash-alert">
            ✅ {{ session('success') }}
            <button class="alert-close" onclick="document.getElementById('flash-alert').remove()">×</button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error" id="flash-alert-err">
            ❌ {{ session('error') }}
            <button class="alert-close" onclick="document.getElementById('flash-alert-err').remove()">×</button>
        </div>
    @endif

    <!-- Page content -->
    <main class="content">
        @yield('content')
    </main>
</div>

@stack('scripts')
</body>
</html>
