<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - GudangSmart | PT. BAJA NUSANTARA</title>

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
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"],
        .form-group select {
            width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; background: #fff;
        }
        .is-invalid { border-color: #dc2626 !important; }
        .error-text { color: #dc2626; font-size: 13px; margin-top: 4px; }
        .btn-login {
            width: 100%; padding: 11px; border: 0; border-radius: 8px;
            background: #1e3a8a; color: #fff; font-size: 15px; cursor: pointer;
        }
        .note { margin-top: 16px; font-size: 13px; color: #64748b; text-align: center; }
        .note a { color: #1e3a8a; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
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
    </div>
</body>
</html>