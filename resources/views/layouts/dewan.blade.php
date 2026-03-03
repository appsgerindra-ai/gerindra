<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Portal Dewan Gerindra</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        :root {
            --primary: #DC2626;
            --primary-light: #FEE2E2;
            --primary-dark: #B91C1C;
            --primary-gradient: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%);
            
            --accent: #F59E0B;
            --accent-light: #FEF3C7;
            
            --success: #10B981;
            --success-light: #D1FAE5;
            --warning: #F59E0B;
            --warning-light: #FEF3C7;
            --danger: #EF4444;
            --danger-light: #FEE2E2;
            --info: #3B82F6;
            --info-light: #DBEAFE;
            
            --bg-body: transparent;
            --bg-card: rgba(255, 255, 255, 0.1);
            --bg-sidebar: linear-gradient(135deg, rgba(220, 38, 38, 0.85) 0%, rgba(153, 27, 27, 0.95) 100%);
            --bg-input: rgba(0, 0, 0, 0.2);
            --bg-hover: rgba(255, 255, 255, 0.1);
            --bg-secondary: rgba(255, 255, 255, 0.05);
            
            --text-primary: #FFFFFF;
            --text-secondary: rgba(255, 255, 255, 0.8);
            --text-muted: rgba(255, 255, 255, 0.6);
            
            --border-color: rgba(255, 255, 255, 0.15);
            --border-light: rgba(255, 255, 255, 0.1);
            
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
            
            --radius: 12px;
            --radius-lg: 20px;
            --radius-xl: 28px;
            --radius-full: 9999px;
            
            --sidebar-width: 260px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;
            background: #1a1a2e;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            background-attachment: fixed;
            color: var(--text-primary);
            min-height: 100vh;
        }

        .app-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--bg-sidebar);
            backdrop-filter: blur(20px);
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 50;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .sidebar-brand img {
            width: 36px;
            height: 36px;
            border-radius: 8px;
        }

        .sidebar-brand-text h3 {
            font-size: 14px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.3px;
        }

        .sidebar-brand-text span {
            font-size: 10px;
            color: rgba(255,255,255,0.6);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* User Card */
        .dewan-card {
            margin: 16px 16px 0;
            padding: 16px;
            background: rgba(255,255,255,0.1);
            border-radius: var(--radius);
            border: 1px solid rgba(255,255,255,0.1);
        }

        .dewan-card-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .dewan-card-avatar {
            width: 48px;
            height: 48px;
            border-radius: var(--radius);
            object-fit: cover;
            border: 2px solid rgba(255,255,255,0.3);
        }

        .dewan-card-name {
            font-size: 14px;
            font-weight: 700;
            color: #fff;
        }

        .dewan-card-role {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,0.5);
            font-weight: 600;
        }

        /* Nav */
        .nav-section {
            padding: 16px;
        }

        .nav-section-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: rgba(255,255,255,0.4);
            font-weight: 700;
            padding: 0 12px;
            margin-bottom: 8px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 16px;
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            border-radius: var(--radius);
            font-weight: 500;
            font-size: 13px;
            transition: all 0.2s ease;
            margin-bottom: 2px;
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.12);
            color: white;
        }

        .nav-item.active {
            background: rgba(255,255,255,0.2);
            color: white;
            font-weight: 600;
        }

        .nav-item i { width: 18px; height: 18px; }

        .sidebar-footer {
            margin-top: auto;
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            padding: 28px;
            min-height: 100vh;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .page-header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .page-subtitle {
            font-size: 13px;
            color: var(--text-muted);
        }

        /* Glass Card */
        .glass-card {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 24px;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 18px;
            border-radius: var(--radius);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.2s ease;
            text-decoration: none;
            font-family: inherit;
        }

        .btn-primary {
            background: var(--primary-gradient);
            color: white;
            box-shadow: 0 4px 12px rgba(220,38,38,0.4);
        }

        .btn-primary:hover {
            box-shadow: 0 6px 16px rgba(220,38,38,0.6);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: rgba(255,255,255,0.1);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
        }

        .btn-secondary:hover {
            background: rgba(255,255,255,0.15);
        }

        .btn-ghost {
            background: none;
            color: var(--text-secondary);
            border: none;
        }

        .btn-ghost:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        /* Forms */
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .form-label .required { color: var(--primary); }

        .form-input {
            width: 100%;
            padding: 11px 16px;
            font-size: 14px;
            color: var(--text-primary);
            background: var(--bg-input);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            font-family: inherit;
            transition: border-color 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(220,38,38,0.2);
        }

        .form-input::placeholder { color: var(--text-muted); }

        .form-error {
            font-size: 12px;
            color: var(--danger);
            margin-top: 4px;
        }

        .form-hint {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        /* Alert */
        .alert { padding: 14px 20px; border-radius: var(--radius-lg); margin-bottom: 20px; font-weight: 500; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: var(--success-light); border: 1px solid var(--success); color: #065f46; }
        .alert-error { background: var(--danger-light); border: 1px solid var(--danger); color: #991b1b; }

        @yield('styles')
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="{{ route('dewan.dashboard') }}" class="sidebar-brand">
                    <img src="{{ asset('images/gerindra-logo.png') }}" alt="Gerindra" onerror="this.style.display='none'">
                    <div class="sidebar-brand-text">
                        <h3>Gerindra DIY</h3>
                        <span>Portal Dewan</span>
                    </div>
                </a>
            </div>

            @php $member = Auth::user()->councilMember; @endphp

            @if($member)
            <div class="dewan-card">
                <div class="dewan-card-info">
                    <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="dewan-card-avatar">
                    <div>
                        <div class="dewan-card-name">{{ $member->name }}</div>
                        <div class="dewan-card-role">{{ $member->position }}</div>
                    </div>
                </div>
            </div>
            @endif

            <div class="nav-section">
                <div class="nav-section-label">Menu</div>
                <a href="{{ route('dewan.dashboard') }}" class="nav-item {{ request()->routeIs('dewan.dashboard') ? 'active' : '' }}">
                    <i data-lucide="layout-dashboard"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('dewan.profile') }}" class="nav-item {{ request()->routeIs('dewan.profile') ? 'active' : '' }}">
                    <i data-lucide="user-circle"></i>
                    <span>Profil Saya</span>
                </a>
                <a href="{{ route('dewan.activities') }}" class="nav-item {{ request()->routeIs('dewan.activities*') ? 'active' : '' }}">
                    <i data-lucide="clipboard-list"></i>
                    <span>Kegiatan Saya</span>
                </a>
                <a href="{{ route('dewan.activities.create') }}" class="nav-item {{ request()->routeIs('dewan.activities.create') ? 'active' : '' }}">
                    <i data-lucide="plus-circle"></i>
                    <span>Input Kegiatan</span>
                </a>
                <a href="{{ route('dewan.password') }}" class="nav-item {{ request()->routeIs('dewan.password') ? 'active' : '' }}">
                    <i data-lucide="key-round"></i>
                    <span>Ubah Password</span>
                </a>
            </div>

            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-item" style="width:100%;border:none;background:none;cursor:pointer;font-family:inherit;font-size:13px;">
                        <i data-lucide="log-out"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            @yield('content')
        </main>
    </div>

    <script>
        lucide.createIcons();
    </script>
    @yield('scripts')
</body>
</html>
