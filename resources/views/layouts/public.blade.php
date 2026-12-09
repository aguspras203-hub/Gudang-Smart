<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PT. Baja Nusantara — Sistem Manajemen Inventory Gudang')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            color: #1e293b;
            background-color: #ffffff;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        a { text-decoration: none; }
        main { flex: 1; }

        /* ========== NAVBAR (TANPA LOGIN/DAFTAR DI ATAS) ========== */
        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .nav-inner {
            max-width: 1140px;
            margin: 0 auto;
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            font-size: 1.08rem;
            color: #0f172a;
        }
        .brand-logo {
            width: 36px;
            height: 36px;
            background: #1d70d8;
            color: #ffffff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .nav-right {
            display: flex;
            align-items: center;
            gap: 32px;
        }
        .nav-link {
            color: #475569;
            font-size: 0.94rem;
            font-weight: 500;
            padding: 6px 2px;
            border-bottom: 2px solid transparent;
            transition: all 0.2s;
        }
        .nav-link:hover {
            color: #1d70d8;
        }
        .nav-link.active {
            color: #1d70d8;
            font-weight: 700;
            border-bottom-color: #1d70d8;
        }

        /* ========== BUTTONS & COMMON ========== */
        .container {
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 24px;
        }
        .btn-hero-blue {
            display: inline-block;
            background: #1d70d8;
            color: #ffffff;
            padding: 13px 28px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            box-shadow: 0 4px 12px rgba(29, 112, 216, 0.22);
            transition: all 0.2s;
        }
        .btn-hero-blue:hover { background: #165bb5; transform: translateY(-1px); }
        .btn-hero-white {
            display: inline-block;
            background: #ffffff;
            color: #1e293b;
            padding: 13px 28px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            border: 1px solid #e2e8f0;
            transition: all 0.2s;
        }
        .btn-hero-white:hover { border-color: #cbd5e1; background: #f8fafc; }

        .section-eyebrow {
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            color: #1d70d8;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .section-heading {
            font-size: 2.1rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 14px;
        }
        .section-sub {
            max-width: 650px;
            margin: 0 auto;
            color: #64748b;
            font-size: 1rem;
        }
        .icon-box {
            width: 46px;
            height: 46px;
            background: #eff6ff;
            color: #1d70d8;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
        }

        /* ========== FOOTER ========== */
        .footer {
            background: #ffffff;
            border-top: 1px solid #f1f5f9;
            padding: 36px 24px;
            text-align: center;
            margin-top: auto;
        }
        .footer-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 0.95rem;
            color: #334155;
            margin-bottom: 8px;
        }
        .footer-brand .brand-logo {
            width: 28px;
            height: 28px;
            border-radius: 8px;
        }
        .footer p {
            font-size: 0.82rem;
            color: #94a3b8;
        }

        @media (max-width: 640px) {
            .nav-right { gap: 18px; }
            .nav-link { font-size: 0.86rem; }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="nav-inner">
            <a href="{{ route('home') }}" class="brand">
                <div class="brand-logo">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                        <line x1="12" y1="22.08" x2="12" y2="12"></line>
                    </svg>
                </div>
                <span>PT. Baja Nusantara</span>
            </a>

            <nav class="nav-right">
                <a href="{{ route('tentang') }}" class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}">Tentang</a>
                <a href="{{ route('modul') }}" class="nav-link {{ request()->routeIs('modul') ? 'active' : '' }}">Modul</a>
                <a href="{{ route('keunggulan') }}" class="nav-link {{ request()->routeIs('keunggulan') ? 'active' : '' }}">Keunggulan</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-brand">
            <div class="brand-logo">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                </svg>
            </div>
            <span>PT. Baja Nusantara</span>
        </div>
        <p>&copy; {{ date('Y') }} PT. Baja Nusantara. All rights reserved.</p>
    </footer>

</body>
</html>