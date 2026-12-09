<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GudangSmart | PT. BAJA NUSANTARA</title>

    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
        }
        .company-tag { font-size: 12px; font-weight: bold; color: #1e3a8a; letter-spacing: 0.5px; margin-bottom: 4px; text-transform: uppercase; }
        .login-card h1 { margin: 0 0 4px; color: #172554; font-size: 24px; }
        .login-card p.sub { margin: 0 0 20px; color: #64748b; font-size: 14px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: bold; font-size: 14px; }
        .form-group input[type="email"], .form-group input[type="password"] {
            width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px;
        }
        .is-invalid { border-color: #dc2626 !important; }
        .error-text { color: #dc2626; font-size: 13px; margin-top: 4px; }
        .remember { display: flex; align-items: center; gap: 8px; font-size: 14px; margin-bottom: 16px; }
        .btn-login {
            width: 100%; padding: 11px; border: 0; border-radius: 8px;
            background: #1e3a8a; color: #fff; font-size: 15px; cursor: pointer;
        }
        .alert { padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; border: 1px solid transparent; font-size: 14px; }
        .alert-success { background: #dcfce7; border-color: #86efac; color: #166534; }
        .alert-danger  { background: #fee2e2; border-color: #fca5a5; color: #991b1b; }
        .note { margin-top: 16px; font-size: 13px; color: #64748b; text-align: center; }
        .note a { color: #1e3a8a; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="company-tag">PT. BAJA NUSANTARA</div>
        <h1>PT. BAJA NUSANTARA</h1>
        <p class="sub">Sistem Manajemen Inventory Gudang. Silakan login.</p>

        @if (session('success'))
            <x-alert type="success">{{ session('success') }}</x-alert>
        @endif

        @if (session('error'))
            <x-alert type="danger">{{ session('error') }}</x-alert>
        @endif

        @auth
            <div class="note" style="margin: 0 0 16px;">
                Saat ini Anda masuk sebagai <strong>{{ auth()->user()->name }}</strong>
                ({{ auth()->user()->role }}).
                <a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>
            </div>
        @endauth

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                       class="@error('email') is-invalid @enderror" autofocus>
                @error('email')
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

            <label class="remember">
                <input type="checkbox" name="remember" value="1"> Ingat saya
            </label>

            <button type="submit" class="btn-login">Login</button>
        </form>

        <div class="note">
            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
        </div>
    </div>
</body>
</html>