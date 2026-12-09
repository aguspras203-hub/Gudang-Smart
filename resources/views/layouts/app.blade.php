<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - PT. BAJA NUSANTARA</title>

    <script>
        // Terapkan tema sebelum halaman dirender agar tidak berkedip
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>

    <style>
        :root {
            --bg-body: #f1f5f9;
            --bg-surface: #ffffff;
            --bg-subtle: #f8fafc;
            --bg-hover: #eef2ff;
            --text-main: #1e293b;
            --text-heading: #172554;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --border-input: #cbd5e1;
            --primary: #1e3a8a;
            --primary-hover: #1d4ed8;
            --card-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
        }

        html.dark {
            --bg-body: #0f172a;
            --bg-surface: #1e293b;
            --bg-subtle: #0f172a;
            --bg-hover: #334155;
            --text-main: #f1f5f9;
            --text-heading: #93c5fd;
            --text-muted: #94a3b8;
            --border-color: #334155;
            --border-input: #475569;
            --primary: #2563eb;
            --primary-hover: #3b82f6;
            --card-shadow: 0 4px 14px rgba(0, 0, 0, 0.35);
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

        /* Header / Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            background: #1e3a8a;
            color: #fff;
            padding: 14px 28px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        html.dark .navbar {
            background: #0b132b;
            border-bottom: 1px solid #1e293b;
        }
        .navbar-brand { font-size: 20px; font-weight: bold; letter-spacing: 0.3px; }
        .navbar-info { display: flex; align-items: center; gap: 14px; font-size: 14px; flex-wrap: wrap; }
        .status-ok { color: #86efac; }
        .status-off { color: #fca5a5; }

        /* Tombol Switch Geser Dark/Light Mode */
        .theme-switch {
            position: relative;
            width: 58px;
            height: 30px;
            border-radius: 999px;
            background: #cbd5e1;
            border: 2px solid rgba(255, 255, 255, 0.35);
            cursor: pointer;
            padding: 0;
            transition: background-color 0.3s ease, border-color 0.3s ease;
            display: inline-flex;
            align-items: center;
        }
        html.dark .theme-switch {
            background: #1e293b;
            border-color: #64748b;
        }
        .theme-knob {
            position: absolute;
            left: 3px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #ffffff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), background-color 0.3s ease;
        }
        html.dark .theme-knob {
            transform: translateX(26px);
            background: #0f172a;
        }

        /* Sidebar + Content */
        .layout { display: flex; flex: 1; }

        .sidebar {
            width: 245px;
            background: var(--bg-surface);
            padding: 18px;
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }
        .sidebar-section-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--text-muted);
            padding: 8px 14px 6px;
        }
        .sidebar a, .sidebar-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 11px 14px;
            margin-bottom: 4px;
            color: var(--text-main);
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            background: transparent;
            border: none;
            cursor: pointer;
            text-align: left;
            font-family: inherit;
            transition: background-color 0.2s, color 0.2s;
        }
        .sidebar a:hover, .sidebar-btn:hover { background: var(--bg-hover); }
        .sidebar a.active { background: var(--primary); color: #fff; font-weight: 600; }
        .sidebar-bottom {
            margin-top: 24px;
            padding-top: 14px;
            border-top: 1px solid var(--border-color);
        }

        .content { flex: 1; padding: 28px; min-width: 0; }
        .content h1 { margin-top: 0; color: var(--text-heading); }

        /* Cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .card {
            background: var(--bg-surface);
            padding: 22px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            box-shadow: var(--card-shadow);
        }
        .card h3 { margin: 0 0 8px; font-size: 14px; color: var(--text-muted); }
        .card h2 { margin: 0; font-size: 34px; color: var(--text-heading); }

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
            color: var(--text-muted);
            background: var(--bg-surface);
            border-top: 1px solid var(--border-color);
        }

        /* Header halaman, toolbar, tabel */
        .page-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
        .page-header h1 { margin: 0; }
        .toolbar {
            display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 18px;
            background: var(--bg-surface); padding: 16px; border-radius: 12px; border: 1px solid var(--border-color);
        }
        .toolbar input { flex: 1; min-width: 200px; }
        .toolbar input, .toolbar select, .form-group input, .form-group select, .form-group textarea {
            padding: 10px 12px;
            border: 1px solid var(--border-input);
            border-radius: 8px;
            font-size: 14px;
            background: var(--bg-surface);
            color: var(--text-main);
        }
        .table-wrap { overflow-x: auto; background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid var(--border-color); font-size: 14px; }
        th { background: var(--bg-subtle); color: var(--text-muted); white-space: nowrap; }
        .empty { padding: 28px; text-align: center; color: var(--text-muted); }

        /* Tombol */
        .btn { display: inline-block; padding: 10px 16px; border: none; border-radius: 8px; font-size: 14px; cursor: pointer; text-decoration: none; color: #fff; font-weight: 500; }
        .btn-primary { background: var(--primary); }
        .btn-primary:hover { background: var(--primary-hover); }
        .btn-warning { background: #d97706; }
        .btn-danger { background: #dc2626; }
        .btn-success { background: #16a34a; }
        .btn-secondary { background: #64748b; }
        .btn-sm { padding: 6px 12px; font-size: 13px; }
        .actions { display: flex; gap: 6px; flex-wrap: wrap; }
        .actions form { margin: 0; }

        /* Form */
        .form-card { background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; max-width: 620px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: bold; font-size: 14px; }
        .form-group input, .form-group select { width: 100%; }
        .is-invalid { border-color: #dc2626 !important; }
        .error-text { color: #dc2626; font-size: 13px; margin-top: 4px; }

        /* Pagination */
        .pagination { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 18px; }
        .pagination a, .pagination span { padding: 8px 14px; border: 1px solid var(--border-input); border-radius: 6px; background: var(--bg-surface); color: var(--text-main); text-decoration: none; font-size: 14px; }
        .pagination a:hover { background: var(--bg-hover); }
        .pagination .active { background: var(--primary); color: #fff; border-color: var(--primary); }
        .pagination .disabled { color: var(--text-muted); background: var(--bg-subtle); }

        /* Navbar: info pengguna & logout */
        .role-badge { margin-left: 6px; padding: 2px 8px; border-radius: 10px; background: rgba(255,255,255,0.2); font-size: 12px; text-transform: uppercase; font-weight: 600; }
        .logout-form { margin: 0; }
        .btn-logout { background: #dc2626; color: #fff; border: 0; padding: 6px 14px; border-radius: 6px; cursor: pointer; font-size: 13px; font-weight: 600; }
        .btn-logout:hover { background: #b91c1c; }

        .form-group textarea { width: 100%; font-family: inherit; min-height: 90px; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .badge-masuk  { background: #dcfce7; color: #166534; }
        .badge-keluar { background: #fee2e2; color: #991b1b; }

        /* Modal Profesional untuk Akun & Help */
        .modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
            z-index: 999;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .modal-backdrop.open { display: flex; }
        .modal-box {
            background: var(--bg-surface);
            color: var(--text-main);
            width: 100%;
            max-width: 560px;
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            overflow: hidden;
            animation: modalPop 0.2s ease-out;
        }
        @keyframes modalPop {
            from { opacity: 0; transform: scale(0.96) translateY(8px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        .modal-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .modal-header h3 { margin: 0; font-size: 18px; color: var(--text-heading); }
        .modal-close {
            background: transparent; border: none; font-size: 22px; color: var(--text-muted);
            cursor: pointer; line-height: 1; padding: 4px 8px; border-radius: 6px;
        }
        .modal-close:hover { background: var(--bg-hover); color: var(--text-main); }
        .modal-body { padding: 22px 24px; max-height: 75vh; overflow-y: auto; }
        .modal-footer {
            padding: 14px 24px;
            border-top: 1px solid var(--border-color);
            background: var(--bg-subtle);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 16px;
        }
        .info-item {
            background: var(--bg-subtle);
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
        }
        .info-item span { display: block; font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; margin-bottom: 4px; }
        .info-item strong { font-size: 14px; color: var(--text-main); }

        .help-step {
            display: flex;
            gap: 12px;
            padding: 12px;
            border-radius: 10px;
            background: var(--bg-subtle);
            border: 1px solid var(--border-color);
            margin-bottom: 10px;
        }
        .help-num {
            width: 26px; height: 26px; border-radius: 8px;
            background: var(--primary); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: bold; font-size: 13px; flex-shrink: 0;
        }

        /* Responsif */
        @media (max-width: 768px) {
            .layout { flex-direction: column; }
            .sidebar { width: 100%; border-right: none; border-bottom: 1px solid var(--border-color); }
            .content { padding: 18px; }
            .info-grid { grid-template-columns: 1fr; }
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

    <!-- MODAL AKUN SAYA -->
    <div id="modalAkun" class="modal-backdrop" onclick="if(event.target===this) closeModal('modalAkun')">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Profil & Keamanan Akun</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalAkun')">&times;</button>
            </div>
            <div class="modal-body">
                <div style="display:flex; align-items:center; gap:14px; padding-bottom:16px; border-bottom:1px solid var(--border-color);">
                    <div style="width:52px; height:52px; border-radius:14px; background:var(--primary); color:#fff; display:flex; align-items:center; justify-content:center; font-size:20px; font-weight:bold;">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <div>
                        <div style="font-size:17px; font-weight:bold;">{{ auth()->user()->name ?? 'Pengguna Sistem' }}</div>
                        <div style="font-size:13px; color:var(--text-muted);">{{ auth()->user()->email ?? '-' }}</div>
                    </div>
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <span>Peran / Hak Akses</span>
                        <strong>{{ strtoupper(auth()->user()->role ?? 'STAFF') }}</strong>
                    </div>
                    <div class="info-item">
                        <span>Status Sesi</span>
                        <strong style="color:#16a34a;">● Aktif & Terenkripsi</strong>
                    </div>
                    <div class="info-item">
                        <span>Divisi Operasional</span>
                        <strong>{{ auth()->user()?->isManager() ? 'Manajemen & Pengawasan' : 'Operasional Gudang Utama' }}</strong>
                    </div>
                    <div class="info-item">
                        <span>Bergabung Sejak</span>
                        <strong>{{ optional(auth()->user()->created_at)->format('d M Y') ?? date('d M Y') }}</strong>
                    </div>
                </div>

                <div style="margin-top:16px; padding:12px 14px; border-radius:10px; background:var(--bg-subtle); border:1px solid var(--border-color); font-size:13px; color:var(--text-muted);">
                    <strong style="color:var(--text-main);">Hak Akses Anda:</strong>
                    @if(auth()->user()?->isManager())
                        Akses penuh Manager Gudang: manajemen Master Supplier, Kategori Barang, Katalog Barang, pengawasan Mutasi Stok, serta Export Laporan.
                    @else
                        Akses Staff Operasional: pencatatan Mutasi Barang Masuk/Keluar, pengecekan stok Katalog Barang, serta Cetak Bukti Transaksi Gudang.
                    @endif
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" onclick="closeModal('modalAkun')">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL PUSAT BANTUAN (HELP) -->
    <div id="modalHelp" class="modal-backdrop" onclick="if(event.target===this) closeModal('modalHelp')">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Pusat Bantuan & Panduan Operasional</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalHelp')">&times;</button>
            </div>
            <div class="modal-body">
                <p style="margin-top:0; font-size:13.5px; color:var(--text-muted);">
                    Panduan standar operasional penggunaan <strong>Sistem Inventory PT. Baja Nusantara</strong>
                    ({{ auth()->user()?->isManager() ? 'Mode Manager Gudang' : 'Mode Staff Operasional' }}):
                </p>

                <div class="help-step">
                    <div class="help-num">1</div>
                    <div>
                        <strong style="font-size:14px;">Pencatatan Barang Masuk (Inbound)</strong>
                        <p style="margin:4px 0 0; font-size:13px; color:var(--text-muted);">
                            Buka menu <em>Mutasi Stok</em> &rarr; klik <strong>Catat Barang Masuk/Keluar</strong> &rarr; pilih jenis <strong>Masuk</strong>, masukkan jumlah sesuai surat jalan supplier.
                        </p>
                    </div>
                </div>

                <div class="help-step">
                    <div class="help-num">2</div>
                    <div>
                        <strong style="font-size:14px;">Validasi Barang Keluar (Outbound)</strong>
                        <p style="margin:4px 0 0; font-size:13px; color:var(--text-muted);">
                            Sistem menerapkan <em>Atomic Stock Mutation</em>—pengeluaran barang otomatis ditolak jika melebihi sisa stok fisik di gudang.
                        </p>
                    </div>
                </div>

                <div class="help-step">
                    <div class="help-num">3</div>
                    <div>
                        <strong style="font-size:14px;">
                            {{ auth()->user()?->isManager() ? 'Pengawasan Master Data & Rekap Laporan' : 'Cetak Bukti & Rekap Laporan' }}
                        </strong>
                        <p style="margin:4px 0 0; font-size:13px; color:var(--text-muted);">
                            @if(auth()->user()?->isManager())
                                Kelola data master melalui menu <em>Supplier</em> dan <em>Kategori Barang</em>, lalu gunakan <strong>Export Excel</strong> pada menu <em>Mutasi Stok</em> untuk audit berkala.
                            @else
                                Gunakan tombol <strong>Cetak Bukti</strong> di setiap baris transaksi untuk dokumen serah terima, atau <strong>Export Excel</strong> untuk rekap periodik.
                            @endif
                        </p>
                    </div>
                </div>

                <div style="margin-top:14px; padding:12px 14px; border-radius:10px; border:1px dashed var(--border-input); font-size:13px;">
                    <strong>Kendala Teknis / Reset Akun?</strong><br>
                    <span style="color:var(--text-muted);">Hubungi Administrator IT Gudang atau email ke <strong>aguspras203@gmail.com</strong> dengan menyertakan kode transaksi.</span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary btn-sm" onclick="closeModal('modalHelp')">Mengerti</button>
            </div>
        </div>
    </div>

    <script>
        function toggleTheme() {
            const html = document.documentElement;
            const isDark = html.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            updateThemeLabel();
        }

        function updateThemeLabel() {
            const icon = document.getElementById('themeIcon');
            if (!icon) return;
            const isDark = document.documentElement.classList.contains('dark');
            icon.textContent = isDark ? '🌙' : '☀️';
        }

        function openModal(id) {
            document.getElementById(id)?.classList.add('open');
        }

        function closeModal(id) {
            document.getElementById(id)?.classList.remove('open');
        }

        document.addEventListener('DOMContentLoaded', updateThemeLabel);
    </script>

</body>
</html><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - PT. BAJA NUSANTARA</title>

    <script>
        // Terapkan tema sebelum halaman dirender agar tidak berkedip
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>

    <style>
        :root {
            --bg-body: #f1f5f9;
            --bg-surface: #ffffff;
            --bg-subtle: #f8fafc;
            --bg-hover: #eef2ff;
            --text-main: #1e293b;
            --text-heading: #172554;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --border-input: #cbd5e1;
            --primary: #1e3a8a;
            --primary-hover: #1d4ed8;
            --card-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
        }

        html.dark {
            --bg-body: #0f172a;
            --bg-surface: #1e293b;
            --bg-subtle: #0f172a;
            --bg-hover: #334155;
            --text-main: #f1f5f9;
            --text-heading: #93c5fd;
            --text-muted: #94a3b8;
            --border-color: #334155;
            --border-input: #475569;
            --primary: #2563eb;
            --primary-hover: #3b82f6;
            --card-shadow: 0 4px 14px rgba(0, 0, 0, 0.35);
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

        /* Header / Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            background: #1e3a8a;
            color: #fff;
            padding: 14px 28px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        html.dark .navbar {
            background: #0b132b;
            border-bottom: 1px solid #1e293b;
        }
        .navbar-brand { font-size: 20px; font-weight: bold; letter-spacing: 0.3px; }
        .navbar-info { display: flex; align-items: center; gap: 14px; font-size: 14px; flex-wrap: wrap; }
        .status-ok { color: #86efac; }
        .status-off { color: #fca5a5; }

        /* Tombol Switch Geser Dark/Light Mode */
        .theme-switch {
            position: relative;
            width: 58px;
            height: 30px;
            border-radius: 999px;
            background: #cbd5e1;
            border: 2px solid rgba(255, 255, 255, 0.35);
            cursor: pointer;
            padding: 0;
            transition: background-color 0.3s ease, border-color 0.3s ease;
            display: inline-flex;
            align-items: center;
        }
        html.dark .theme-switch {
            background: #1e293b;
            border-color: #64748b;
        }
        .theme-knob {
            position: absolute;
            left: 3px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #ffffff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), background-color 0.3s ease;
        }
        html.dark .theme-knob {
            transform: translateX(26px);
            background: #0f172a;
        }

        /* Sidebar + Content */
        .layout { display: flex; flex: 1; }

        .sidebar {
            width: 245px;
            background: var(--bg-surface);
            padding: 18px;
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }
        .sidebar-section-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--text-muted);
            padding: 8px 14px 6px;
        }
        .sidebar a, .sidebar-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 11px 14px;
            margin-bottom: 4px;
            color: var(--text-main);
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            background: transparent;
            border: none;
            cursor: pointer;
            text-align: left;
            font-family: inherit;
            transition: background-color 0.2s, color 0.2s;
        }
        .sidebar a:hover, .sidebar-btn:hover { background: var(--bg-hover); }
        .sidebar a.active { background: var(--primary); color: #fff; font-weight: 600; }
        .sidebar-bottom {
            margin-top: 24px;
            padding-top: 14px;
            border-top: 1px solid var(--border-color);
        }

        .content { flex: 1; padding: 28px; min-width: 0; }
        .content h1 { margin-top: 0; color: var(--text-heading); }

        /* Cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .card {
            background: var(--bg-surface);
            padding: 22px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            box-shadow: var(--card-shadow);
        }
        .card h3 { margin: 0 0 8px; font-size: 14px; color: var(--text-muted); }
        .card h2 { margin: 0; font-size: 34px; color: var(--text-heading); }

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
            color: var(--text-muted);
            background: var(--bg-surface);
            border-top: 1px solid var(--border-color);
        }

        /* Header halaman, toolbar, tabel */
        .page-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
        .page-header h1 { margin: 0; }
        .toolbar {
            display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 18px;
            background: var(--bg-surface); padding: 16px; border-radius: 12px; border: 1px solid var(--border-color);
        }
        .toolbar input { flex: 1; min-width: 200px; }
        .toolbar input, .toolbar select, .form-group input, .form-group select, .form-group textarea {
            padding: 10px 12px;
            border: 1px solid var(--border-input);
            border-radius: 8px;
            font-size: 14px;
            background: var(--bg-surface);
            color: var(--text-main);
        }
        .table-wrap { overflow-x: auto; background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid var(--border-color); font-size: 14px; }
        th { background: var(--bg-subtle); color: var(--text-muted); white-space: nowrap; }
        .empty { padding: 28px; text-align: center; color: var(--text-muted); }

        /* Tombol */
        .btn { display: inline-block; padding: 10px 16px; border: none; border-radius: 8px; font-size: 14px; cursor: pointer; text-decoration: none; color: #fff; font-weight: 500; }
        .btn-primary { background: var(--primary); }
        .btn-primary:hover { background: var(--primary-hover); }
        .btn-warning { background: #d97706; }
        .btn-danger { background: #dc2626; }
        .btn-success { background: #16a34a; }
        .btn-secondary { background: #64748b; }
        .btn-sm { padding: 6px 12px; font-size: 13px; }
        .actions { display: flex; gap: 6px; flex-wrap: wrap; }
        .actions form { margin: 0; }

        /* Form */
        .form-card { background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; max-width: 620px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: bold; font-size: 14px; }
        .form-group input, .form-group select { width: 100%; }
        .is-invalid { border-color: #dc2626 !important; }
        .error-text { color: #dc2626; font-size: 13px; margin-top: 4px; }

        /* Pagination */
        .pagination { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 18px; }
        .pagination a, .pagination span { padding: 8px 14px; border: 1px solid var(--border-input); border-radius: 6px; background: var(--bg-surface); color: var(--text-main); text-decoration: none; font-size: 14px; }
        .pagination a:hover { background: var(--bg-hover); }
        .pagination .active { background: var(--primary); color: #fff; border-color: var(--primary); }
        .pagination .disabled { color: var(--text-muted); background: var(--bg-subtle); }

        /* Navbar: info pengguna & logout */
        .role-badge { margin-left: 6px; padding: 2px 8px; border-radius: 10px; background: rgba(255,255,255,0.2); font-size: 12px; text-transform: uppercase; font-weight: 600; }
        .logout-form { margin: 0; }
        .btn-logout { background: #dc2626; color: #fff; border: 0; padding: 6px 14px; border-radius: 6px; cursor: pointer; font-size: 13px; font-weight: 600; }
        .btn-logout:hover { background: #b91c1c; }

        .form-group textarea { width: 100%; font-family: inherit; min-height: 90px; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .badge-masuk  { background: #dcfce7; color: #166534; }
        .badge-keluar { background: #fee2e2; color: #991b1b; }

        /* Modal Profesional untuk Akun & Help */
        .modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
            z-index: 999;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .modal-backdrop.open { display: flex; }
        .modal-box {
            background: var(--bg-surface);
            color: var(--text-main);
            width: 100%;
            max-width: 560px;
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            overflow: hidden;
            animation: modalPop 0.2s ease-out;
        }
        @keyframes modalPop {
            from { opacity: 0; transform: scale(0.96) translateY(8px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        .modal-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .modal-header h3 { margin: 0; font-size: 18px; color: var(--text-heading); }
        .modal-close {
            background: transparent; border: none; font-size: 22px; color: var(--text-muted);
            cursor: pointer; line-height: 1; padding: 4px 8px; border-radius: 6px;
        }
        .modal-close:hover { background: var(--bg-hover); color: var(--text-main); }
        .modal-body { padding: 22px 24px; max-height: 75vh; overflow-y: auto; }
        .modal-footer {
            padding: 14px 24px;
            border-top: 1px solid var(--border-color);
            background: var(--bg-subtle);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 16px;
        }
        .info-item {
            background: var(--bg-subtle);
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
        }
        .info-item span { display: block; font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; margin-bottom: 4px; }
        .info-item strong { font-size: 14px; color: var(--text-main); }

        .help-step {
            display: flex;
            gap: 12px;
            padding: 12px;
            border-radius: 10px;
            background: var(--bg-subtle);
            border: 1px solid var(--border-color);
            margin-bottom: 10px;
        }
        .help-num {
            width: 26px; height: 26px; border-radius: 8px;
            background: var(--primary); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: bold; font-size: 13px; flex-shrink: 0;
        }

        /* Responsif */
        @media (max-width: 768px) {
            .layout { flex-direction: column; }
            .sidebar { width: 100%; border-right: none; border-bottom: 1px solid var(--border-color); }
            .content { padding: 18px; }
            .info-grid { grid-template-columns: 1fr; }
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

    <!-- MODAL AKUN SAYA -->
    <div id="modalAkun" class="modal-backdrop" onclick="if(event.target===this) closeModal('modalAkun')">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Profil & Keamanan Akun</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalAkun')">&times;</button>
            </div>
            <div class="modal-body">
                <div style="display:flex; align-items:center; gap:14px; padding-bottom:16px; border-bottom:1px solid var(--border-color);">
                    <div style="width:52px; height:52px; border-radius:14px; background:var(--primary); color:#fff; display:flex; align-items:center; justify-content:center; font-size:20px; font-weight:bold;">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <div>
                        <div style="font-size:17px; font-weight:bold;">{{ auth()->user()->name ?? 'Pengguna Sistem' }}</div>
                        <div style="font-size:13px; color:var(--text-muted);">{{ auth()->user()->email ?? '-' }}</div>
                    </div>
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <span>Peran / Hak Akses</span>
                        <strong>{{ strtoupper(auth()->user()->role ?? 'STAFF') }}</strong>
                    </div>
                    <div class="info-item">
                        <span>Status Sesi</span>
                        <strong style="color:#16a34a;">● Aktif & Terenkripsi</strong>
                    </div>
                    <div class="info-item">
                        <span>Divisi Operasional</span>
                        <strong>{{ auth()->user()?->isManager() ? 'Manajemen & Pengawasan' : 'Operasional Gudang Utama' }}</strong>
                    </div>
                    <div class="info-item">
                        <span>Bergabung Sejak</span>
                        <strong>{{ optional(auth()->user()->created_at)->format('d M Y') ?? date('d M Y') }}</strong>
                    </div>
                </div>

                <div style="margin-top:16px; padding:12px 14px; border-radius:10px; background:var(--bg-subtle); border:1px solid var(--border-color); font-size:13px; color:var(--text-muted);">
                    <strong style="color:var(--text-main);">Hak Akses Anda:</strong>
                    @if(auth()->user()?->isManager())
                        Akses penuh Manager Gudang: manajemen Master Supplier, Kategori Barang, Katalog Barang, pengawasan Mutasi Stok, serta Export Laporan.
                    @else
                        Akses Staff Operasional: pencatatan Mutasi Barang Masuk/Keluar, pengecekan stok Katalog Barang, serta Cetak Bukti Transaksi Gudang.
                    @endif
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" onclick="closeModal('modalAkun')">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL PUSAT BANTUAN (HELP) -->
    <div id="modalHelp" class="modal-backdrop" onclick="if(event.target===this) closeModal('modalHelp')">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Pusat Bantuan & Panduan Operasional</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalHelp')">&times;</button>
            </div>
            <div class="modal-body">
                <p style="margin-top:0; font-size:13.5px; color:var(--text-muted);">
                    Panduan standar operasional penggunaan <strong>Sistem Inventory PT. Baja Nusantara</strong>
                    ({{ auth()->user()?->isManager() ? 'Mode Manager Gudang' : 'Mode Staff Operasional' }}):
                </p>

                <div class="help-step">
                    <div class="help-num">1</div>
                    <div>
                        <strong style="font-size:14px;">Pencatatan Barang Masuk (Inbound)</strong>
                        <p style="margin:4px 0 0; font-size:13px; color:var(--text-muted);">
                            Buka menu <em>Mutasi Stok</em> &rarr; klik <strong>Catat Barang Masuk/Keluar</strong> &rarr; pilih jenis <strong>Masuk</strong>, masukkan jumlah sesuai surat jalan supplier.
                        </p>
                    </div>
                </div>

                <div class="help-step">
                    <div class="help-num">2</div>
                    <div>
                        <strong style="font-size:14px;">Validasi Barang Keluar (Outbound)</strong>
                        <p style="margin:4px 0 0; font-size:13px; color:var(--text-muted);">
                            Sistem menerapkan <em>Atomic Stock Mutation</em>—pengeluaran barang otomatis ditolak jika melebihi sisa stok fisik di gudang.
                        </p>
                    </div>
                </div>

                <div class="help-step">
                    <div class="help-num">3</div>
                    <div>
                        <strong style="font-size:14px;">
                            {{ auth()->user()?->isManager() ? 'Pengawasan Master Data & Rekap Laporan' : 'Cetak Bukti & Rekap Laporan' }}
                        </strong>
                        <p style="margin:4px 0 0; font-size:13px; color:var(--text-muted);">
                            @if(auth()->user()?->isManager())
                                Kelola data master melalui menu <em>Supplier</em> dan <em>Kategori Barang</em>, lalu gunakan <strong>Export Excel</strong> pada menu <em>Mutasi Stok</em> untuk audit berkala.
                            @else
                                Gunakan tombol <strong>Cetak Bukti</strong> di setiap baris transaksi untuk dokumen serah terima, atau <strong>Export Excel</strong> untuk rekap periodik.
                            @endif
                        </p>
                    </div>
                </div>

                <div style="margin-top:14px; padding:12px 14px; border-radius:10px; border:1px dashed var(--border-input); font-size:13px;">
                    <strong>Kendala Teknis / Reset Akun?</strong><br>
                    <span style="color:var(--text-muted);">Hubungi Administrator IT Gudang atau email ke <strong>aguspras203@gmail.com</strong> dengan menyertakan kode transaksi.</span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary btn-sm" onclick="closeModal('modalHelp')">Mengerti</button>
            </div>
        </div>
    </div>

    <script>
        function toggleTheme() {
            const html = document.documentElement;
            const isDark = html.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            updateThemeLabel();
        }

        function updateThemeLabel() {
            const icon = document.getElementById('themeIcon');
            if (!icon) return;
            const isDark = document.documentElement.classList.contains('dark');
            icon.textContent = isDark ? '🌙' : '☀️';
        }

        function openModal(id) {
            document.getElementById(id)?.classList.add('open');
        }

        function closeModal(id) {
            document.getElementById(id)?.classList.remove('open');
        }

        document.addEventListener('DOMContentLoaded', updateThemeLabel);
    </script>

</body>
</html>