<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - GudangSmart | PT. BAJA NUSANTARA</title>

    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>

    <style>
        :root {
            --bg-body: #f1f5f9;
            --bg-nav: #ffffff;
            --bg-card: #ffffff;
            --bg-input: #ffffff;
            --text-main: #1e293b;
            --text-heading: #172554;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --border-input: #cbd5e1;
            --primary: #1e3a8a;
            --primary-hover: #1d4ed8;
            --accent: #1d70d8;
            --card-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
        }

        html.dark {
            --bg-body: #0f172a;
            --bg-nav: #1e293b;
            --bg-card: #1e293b;
            --bg-input: #0f172a;
            --text-main: #f1f5f9;
            --text-heading: #93c5fd;
            --text-muted: #94a3b8;
            --border-color: #334155;
            --border-input: #475569;
            --primary: #2563eb;
            --primary-hover: #3b82f6;
            --accent: #60a5fa;
            --card-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
            background: var(--bg-body);
            color: var(--text-main);
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        /* Top Navbar ke Landing Page */
        .auth-navbar {
            background: var(--bg-nav);
            border-bottom: 1px solid var(--border-color);
            padding: 14px 24px;
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }
        .auth-nav-inner {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--text-heading);
        }
        .brand-logo {
            width: 34px;
            height: 34px;
            background: #1d70d8;
            color: #ffffff;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .nav-links a {
            text-decoration: none;
            color: var(--text-muted);
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s;
        }
        .nav-links a:hover {
            color: var(--accent);
        }

        /* Toggle Switch Geser Dark/Light Mode */
        .theme-switch {
            position: relative;
            width: 56px;
            height: 28px;
            border-radius: 999px;
            background: #cbd5e1;
            border: 1px solid var(--border-input);
            cursor: pointer;
            padding: 0;
            transition: background-color 0.3s ease;
            display: inline-flex;
            align-items: center;
        }
        html.dark .theme-switch {
            background: #0f172a;
            border-color: #475569;
        }
        .theme-knob {
            position: absolute;
            left: 3px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #ffffff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), background-color 0.3s ease;
        }
        html.dark .theme-knob {
            transform: translateX(26px);
            background: #1e293b;
        }

        /* Main Center Container */
        .auth-main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 16px;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 30px;
            box-shadow: var(--card-shadow);
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }
        .company-tag { font-size: 12px; font-weight: bold; color: var(--accent); letter-spacing: 0.6px; margin-bottom: 4px; text-transform: uppercase; }
        .login-card h1 { margin: 0 0 6px; color: var(--text-heading); font-size: 24px; }
        .login-card p.sub { margin: 0 0 22px; color: var(--text-muted); font-size: 14px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; }
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"],
        .form-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border-input);
            border-radius: 8px;
            font-size: 14px;
            background: var(--bg-input);
            color: var(--text-main);
        }
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--accent);
        }
        .is-invalid { border-color: #dc2626 !important; }
        .error-text { color: #dc2626; font-size: 13px; margin-top: 4px; }
        .btn-login {
            width: 100%; padding: 11px; border: 0; border-radius: 8px;
            background: var(--primary); color: #fff; font-size: 15px; font-weight: 600; cursor: pointer;
            transition: background-color 0.2s;
        }
        .btn-login:hover { background: var(--primary-hover); }
        .note { margin-top: 16px; font-size: 13.5px; color: var(--text-muted); text-align: center; }
        .note a { color: var(--accent); text-decoration: none; font-weight: 600; }
        .note a:hover { text-decoration: underline; }
        .back-home {
            display: block;
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid var(--border-color);
            text-align: center;
            font-size: 13px;
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
        }
        .back-home:hover { color: var(--accent); }
    </style>
</head>
<body>

    <header class="auth-navbar">
        <div class="auth-nav-inner">
            <a href="{{ route('home') }}" class="brand">
                <div class="brand-logo">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                        <line x1="12" y1="22.08" x2="12" y2="12"></line>
                    </svg>
                </div>
                <span>PT. Baja Nusantara</span>
            </a>

            <nav class="nav-links">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('tentang') }}">Tentang</a>
                <a href="{{ route('modul') }}">Modul</a>
                <a href="{{ route('keunggulan') }}">Keunggulan</a>

                <button type="button" class="theme-switch" onclick="toggleTheme()" title="Ganti Mode Gelap / Terang" aria-label="Ganti Tema">
                    <span class="theme-knob">
                        <span id="themeIcon">☀️</span>
                    </span>
                </button>
            </nav>
        </div>
    </header>

    <main class="auth-main">
        <div class="login-card">
            <div class="company-tag">PT. BAJA NUSANTARA</div>
            <h1>GudangSmart</h1>
            <p class="sub">Daftar akun petugas gudang baru.</p>

            @auth
                <div class="note" style="margin: 0 0 16px;">
                    Saat ini Anda masuk sebagai <strong>{{ auth()->user()->name }}</strong>
                    ({{ auth()->user()->role }}).
                    <a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>
                </div>
            @endauth

            <form action="{{ route('register.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                           class="@error('name') is-invalid @enderror" autofocus>
                    @error('name')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                           class="@error('email') is-invalid @enderror">
                    @error('email')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="role">Peran (Role)</label>
                    <select name="role" id="role" class="@error('role') is-invalid @enderror">
                        <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>Staff Gudang</option>
                        <option value="manager" {{ old('role') === 'manager' ? 'selected' : '' }}>Manager Gudang</option>
                    </select>
                    @error('role')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password"
                           class="@error('password') is-invalid @enderror">
                    @error('password')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation">
                </div>

                <button type="submit" class="btn-login">Daftar</button>
            </form>

            <div class="note">
                Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
            </div>

            <a href="{{ route('home') }}" class="back-home">&larr; Kembali ke Halaman Utama</a>
        </div>
    </main>

    <script>
        function toggleTheme() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            updateThemeIcon();
        }
        function updateThemeIcon() {
            const icon = document.getElementById('themeIcon');
            if (!icon) return;
            icon.textContent = document.documentElement.classList.contains('dark') ? '🌙' : '☀️';
        }
        document.addEventListener('DOMContentLoaded', updateThemeIcon);
    </script>
</body>
</html>