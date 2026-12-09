<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - PT. BAJA NUSANTARA</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        /* Header / Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            background: #1e3a8a;
            color: #fff;
            padding: 16px 28px;
        }
        .navbar-brand { font-size: 20px; font-weight: bold; }
        .navbar-info { display: flex; gap: 18px; font-size: 14px; }
        .status-ok { color: #86efac; }
        .status-off { color: #fca5a5; }

        /* Sidebar + Content */
        .layout { display: flex; flex: 1; }

        .sidebar {
            width: 230px;
            background: #fff;
            padding: 18px;
            border-right: 1px solid #e2e8f0;
        }
        .sidebar a {
            display: block;
            padding: 12px 14px;
            margin-bottom: 4px;
            color: #334155;
            text-decoration: none;
            border-radius: 8px;
        }
        .sidebar a:hover { background: #eef2ff; }
        .sidebar a.active { background: #1e3a8a; color: #fff; }

        .content { flex: 1; padding: 28px; min-width: 0; }
        .content h1 { margin-top: 0; color: #172554; }

        /* Cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .card {
            background: #fff;
            padding: 22px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
        }
        .card h3 { margin: 0 0 8px; font-size: 14px; color: #64748b; }
        .card h2 { margin: 0; font-size: 34px; color: #1e3a8a; }

        /* Alert */
        .alert {
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            border: 1px solid transparent;
        }
        .alert-success { background: #dcfce7; border-color: #86efac; color: #166534; }
        .alert-danger  { background: #fee2e2; border-color: #fca5a5; color: #991b1b; }

        /* Footer */
        .footer {
            text-align: center;
            padding: 16px;
            font-size: 13px;
            color: #64748b;
            background: #fff;
            border-top: 1px solid #e2e8f0;
        }
        /* Header halaman, toolbar, tabel */
        .page-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
        .page-header h1 { margin: 0; }
        .toolbar { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 18px; }
        .toolbar input { flex: 1; min-width: 200px; }
        .toolbar input, .toolbar select, .form-group input, .form-group select {
            padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; background: #fff;
        }
        .table-wrap { overflow-x: auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        th { background: #f8fafc; color: #475569; white-space: nowrap; }
        .empty { padding: 28px; text-align: center; color: #64748b; }

        /* Tombol */
        .btn { display: inline-block; padding: 10px 16px; border: none; border-radius: 8px; font-size: 14px; cursor: pointer; text-decoration: none; color: #fff; }
        .btn-primary { background: #1e3a8a; }
        .btn-warning { background: #d97706; }
        .btn-danger { background: #dc2626; }
        .btn-success { background: #16a34a; }
        .btn-secondary { background: #64748b; }
        .btn-sm { padding: 6px 12px; font-size: 13px; }
        .actions { display: flex; gap: 6px; flex-wrap: wrap; }
        .actions form { margin: 0; }

        /* Form */
        .form-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; max-width: 620px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: bold; font-size: 14px; }
        .form-group input, .form-group select { width: 100%; }
        .is-invalid { border-color: #dc2626 !important; }
        .error-text { color: #dc2626; font-size: 13px; margin-top: 4px; }

        /* Pagination */
        .pagination { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 18px; }
        .pagination a, .pagination span { padding: 8px 14px; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff; color: #334155; text-decoration: none; font-size: 14px; }
        .pagination a:hover { background: #eef2ff; }
        .pagination .active { background: #1e3a8a; color: #fff; border-color: #1e3a8a; }
        .pagination .disabled { color: #94a3b8; background: #f8fafc; }

        /* Navbar: info pengguna & logout */
        .navbar-info { align-items: center; }
        .role-badge { margin-left: 6px; padding: 2px 8px; border-radius: 10px; background: rgba(255,255,255,0.2); font-size: 12px; text-transform: uppercase; }
        .logout-form { margin: 0; }
        .btn-logout { background: #dc2626; color: #fff; border: 0; padding: 6px 14px; border-radius: 6px; cursor: pointer; font-size: 13px; }
        
        .form-group textarea { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; font-family: inherit; min-height: 90px; }

        .badge { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .badge-masuk  { background: #dcfce7; color: #166534; }
        .badge-keluar { background: #fee2e2; color: #991b1b; }
        
        /* Responsif */
        @media (max-width: 768px) {
            .layout { flex-direction: column; }
            .sidebar { width: 100%; border-right: none; border-bottom: 1px solid #e2e8f0; }
            .content { padding: 18px; }
        }
    </style>
</head>
<body>

    <x-navbar />

    <div class="layout">
        <x-sidebar />

        <main class="content">
            @if (session('success'))
                <x-alert type="success">{{ session('success') }}</x-alert>
            @endif

            @if (session('error'))
                <x-alert type="danger">{{ session('error') }}</x-alert>
            @endif

            @yield('content')
        </main>
    </div>

    <footer class="footer">
        &copy; {{ date('Y') }} PT. BAJA NUSANTARA &mdash; Sistem Manufaktur &amp; Inventory Gudang
    </footer>

</body>
</html>