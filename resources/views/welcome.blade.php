<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT. Baja Nusantara — Sistem Manajemen Gudang & Inventaris Baja</title>

    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        html {
            scroll-behavior: smooth;
            scroll-snap-type: y mandatory;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 24px 24px;
            transition: background-color 0.25s ease, color 0.25s ease;
        }
        html.dark body {
            background-color: #0f172a;
            background-image: radial-gradient(#1e293b 1px, transparent 1px);
            background-size: 24px 24px;
        }

        /* Setiap section memenuhi 1 layar penuh dan otomatis mengunci saat di-scroll */
        section[id] {
            min-height: 100vh;
            scroll-margin-top: 80px;
            scroll-snap-align: start;
            scroll-snap-stop: always;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        /* Animasi muncul halus saat di-scroll */
        .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: all 0.7s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
        /* Indikator menu header aktif */
        .nav-link {
            position: relative;
            transition: color 0.25s ease;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 0;
            width: 0%;
            height: 2.5px;
            background-color: #1d4ed8;
            border-radius: 999px;
            transition: width 0.3s ease;
        }
        html.dark .nav-link::after {
            background-color: #60a5fa;
        }
        .nav-link.active-nav {
            color: #1d4ed8;
            font-weight: 700;
        }
        html.dark .nav-link.active-nav {
            color: #60a5fa;
        }
        .nav-link.active-nav::after {
            width: 100%;
        }

        /* Pill Toggle Switch Geser Dark/Light Mode */
        .theme-switch {
            position: relative;
            width: 56px;
            height: 28px;
            border-radius: 999px;
            background: #cbd5e1;
            border: 1px solid #94a3b8;
            cursor: pointer;
            padding: 0;
            transition: background-color 0.3s ease, border-color 0.3s ease;
            display: inline-flex;
            align-items: center;
            flex-shrink: 0;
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
    </style>
</head>
<body class="text-slate-800 dark:text-slate-100 antialiased selection:bg-blue-600 selection:text-white">

    <!-- STICKY NAVBAR -->
    <header id="navbar" class="fixed top-0 left-0 right-0 z-50 bg-white/85 dark:bg-slate-900/85 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <!-- Logo Brand -->
            <a href="#beranda" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-md shadow-blue-600/20 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                    </svg>
                </div>
                <span class="font-bold text-lg tracking-tight text-slate-900 dark:text-white">PT. Baja Nusantara</span>
            </a>

            <!-- Menu Navigasi -->
            <nav class="hidden md:flex items-center gap-9 text-sm font-medium text-slate-600 dark:text-slate-300">
                <a href="#tentang" data-target="tentang" class="nav-link hover:text-blue-600 dark:hover:text-blue-400">Tentang</a>
                <a href="#modul" data-target="modul" class="nav-link hover:text-blue-600 dark:hover:text-blue-400">Modul</a>
                <a href="#keunggulan" data-target="keunggulan" class="nav-link hover:text-blue-600 dark:hover:text-blue-400">Keunggulan</a>
            </nav>

            <!-- Tombol Aksi Cepat & Toggle Switch di Header -->
            <div class="flex items-center gap-3 sm:gap-4">
                <button type="button" class="theme-switch" onclick="toggleTheme()" title="Ganti Mode Gelap / Terang" aria-label="Ganti Tema">
                    <span class="theme-knob">
                        <span id="themeIcon">☀️</span>
                    </span>
                </button>

                @auth
                    <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition shadow-sm">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-block px-3 py-2 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:text-blue-600 dark:hover:text-blue-400 transition">
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition shadow-md shadow-blue-600/20">
                            Daftar Sekarang
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <!-- HERO SECTION (#beranda) -->
    <section id="beranda" class="pt-24 pb-12 px-6">
        <div class="max-w-7xl mx-auto w-full grid lg:grid-cols-12 gap-12 items-center">
            <!-- Kolom Kiri -->
            <div class="lg:col-span-6 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-50 dark:bg-blue-950/70 border border-blue-200 dark:border-blue-800 text-blue-700 dark:text-blue-300 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400 animate-pulse"></span>
                    Sistem Manajemen Inventaris & Gudang Baja Terintegrasi
                </div>

                <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-900 dark:text-white leading-[1.15] tracking-tight">
                    Kendali Penuh Stok Material Baja dalam <span class="text-blue-600 dark:text-blue-400">Satu Platform.</span>
                </h1>

                <p class="text-slate-600 dark:text-slate-300 text-base sm:text-lg leading-relaxed">
                    Platform manajemen pergudangan untuk memantau ketersediaan material baja, mencatat keluar-masuk barang secara presisi dengan transaksi atomik, dan menyusun laporan operasional instan.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-1">
                    <a href="{{ Route::has('register') ? route('register') : '#modul' }}" class="px-7 py-3.5 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition shadow-lg shadow-blue-600/25">
                        Daftar Sekarang
                    </a>
                    <a href="{{ Route::has('login') ? route('login') : '#tentang' }}" class="px-7 py-3.5 rounded-xl bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 font-semibold border border-slate-200 dark:border-slate-700 hover:border-blue-300 dark:hover:border-blue-500 hover:bg-blue-50/40 dark:hover:bg-slate-700/70 transition shadow-sm">
                        Login ke Sistem
                    </a>
                </div>

                <!-- Statistik Ringkas -->
                <div class="grid grid-cols-3 gap-6 pt-6 border-t border-slate-200/80 dark:border-slate-800">
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">100%</div>
                        <div class="text-xs font-bold tracking-wider text-slate-500 dark:text-slate-400 uppercase mt-1">Akurasi Stok</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">&lt; 1 Detik</div>
                        <div class="text-xs font-bold tracking-wider text-slate-500 dark:text-slate-400 uppercase mt-1">Sinkronisasi Data</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">24/7</div>
                        <div class="text-xs font-bold tracking-wider text-slate-500 dark:text-slate-400 uppercase mt-1">Monitoring Gudang</div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Kartu Analitik Visual -->
            <div class="lg:col-span-6">
                <div class="bg-white dark:bg-slate-800/95 rounded-3xl p-7 sm:p-8 shadow-xl shadow-slate-200/70 dark:shadow-slate-950/60 border border-slate-100 dark:border-slate-700/80 transition-colors">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="font-bold text-slate-900 dark:text-white text-base">Analitik Pergerakan Stok (7 Hari)</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Pembaruan langsung mutasi gudang utama</p>
                        </div>
                        <div class="flex items-center gap-4 text-xs font-semibold">
                            <span class="flex items-center gap-1.5 text-slate-700 dark:text-slate-200">
                                <span class="w-2.5 h-2.5 rounded-sm bg-blue-600 dark:bg-blue-500"></span> Masuk
                            </span>
                            <span class="flex items-center gap-1.5 text-slate-500 dark:text-slate-400">
                                <span class="w-2.5 h-2.5 rounded-sm bg-slate-400 dark:bg-slate-500"></span> Keluar
                            </span>
                        </div>
                    </div>

                    <!-- Grafik Batang -->
                    <div class="grid grid-cols-7 gap-3 items-end h-40 pt-4 pb-2 px-2 bg-slate-50/70 dark:bg-slate-900/80 rounded-2xl border border-slate-100 dark:border-slate-700/60">
                        @php
                            $days = [
                                ['d' => 'Sen', 'in' => 'h-24', 'out' => 'h-14'],
                                ['d' => 'Sel', 'in' => 'h-28', 'out' => 'h-16'],
                                ['d' => 'Rab', 'in' => 'h-20', 'out' => 'h-24'],
                                ['d' => 'Kam', 'in' => 'h-32', 'out' => 'h-20'],
                                ['d' => 'Jum', 'in' => 'h-24', 'out' => 'h-16'],
                                ['d' => 'Sab', 'in' => 'h-28', 'out' => 'h-12'],
                                ['d' => 'Min', 'in' => 'h-20', 'out' => 'h-10'],
                            ];
                        @endphp
                        @foreach($days as $item)
                            <div class="flex flex-col items-center gap-2">
                                <div class="flex items-end gap-1.5 h-28">
                                    <div class="w-2.5 {{ $item['in'] }} bg-blue-600 dark:bg-blue-500 rounded-t-md"></div>
                                    <div class="w-2.5 {{ $item['out'] }} bg-slate-400 dark:bg-slate-600 rounded-t-md"></div>
                                </div>
                                <span class="text-xs font-medium text-slate-500 dark:text-slate-400">{{ $item['d'] }}</span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Progress Kapasitas Material -->
                    <div class="space-y-4 mt-6">
                        <div>
                            <div class="flex justify-between text-xs font-semibold mb-1.5">
                                <span class="text-slate-700 dark:text-slate-200">Besi Beton Ulir SNI (16mm)</span>
                                <span class="text-blue-600 dark:text-blue-400">84% Kapasitas</span>
                            </div>
                            <div class="w-full h-2.5 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                                <div class="h-full bg-blue-600 dark:bg-blue-500 rounded-full" style="width: 84%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-xs font-semibold mb-1.5">
                                <span class="text-slate-700 dark:text-slate-200">Plat Baja Hitam (4.0mm)</span>
                                <span class="text-slate-700 dark:text-slate-300">68% Kapasitas</span>
                            </div>
                            <div class="w-full h-2.5 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                                <div class="h-full bg-slate-900 dark:bg-slate-400 rounded-full" style="width: 68%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 1: TENTANG (#tentang) -->
    <section id="tentang" class="py-20 px-6 bg-white dark:bg-slate-900/90 border-t border-slate-200/80 dark:border-slate-800 transition-colors">
        <div class="max-w-7xl mx-auto w-full reveal">
            <div class="grid lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-6 space-y-5">
                    <span class="text-xs font-bold uppercase tracking-widest text-blue-600 dark:text-blue-400">Tentang Sistem</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white leading-tight">
                        Dirancang Khusus untuk Efisiensi Distribusi & Pergudangan Baja
                    </h2>
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed">
                        <strong class="text-slate-900 dark:text-white">PT. Baja Nusantara Warehouse System</strong> menggantikan pencatatan manual berbasis kertas dan spreadsheet yang rentan selisih. Setiap batang besi beton, plat baja, hingga profil WF tercatat otomatis sejak barang tiba dari pabrik hingga dikirim ke proyek pelanggan.
                    </p>
                    <div class="grid sm:grid-cols-2 gap-4 pt-3">
                        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700">
                            <h4 class="font-bold text-slate-900 dark:text-white text-sm">Transparansi Lintas Divisi</h4>
                            <p class="text-xs text-slate-600 dark:text-slate-300 mt-1 leading-relaxed">Kepala gudang, admin operasional, dan manajemen memantau angka stok yang sama secara real-time.</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700">
                            <h4 class="font-bold text-slate-900 dark:text-white text-sm">Jejak Audit Lengkap</h4>
                            <p class="text-xs text-slate-600 dark:text-slate-300 mt-1 leading-relaxed">Setiap perubahan stok menyimpan waktu transaksi, nomor surat jalan, dan identitas operator.</p>
                        </div>
                    </div>
                </div>

                <!-- Visual Alur Kerja -->
                <div class="lg:col-span-6 bg-slate-900 dark:bg-slate-800 text-white rounded-3xl p-8 shadow-xl border border-slate-800 dark:border-slate-700">
                    <h3 class="font-bold text-lg mb-6 text-blue-400">Alur Operasional Terintegrasi</h3>
                    <div class="space-y-5">
                        <div class="flex gap-4">
                            <div class="w-8 h-8 rounded-lg bg-blue-600/20 border border-blue-500/40 text-blue-400 font-bold flex items-center justify-center shrink-0">1</div>
                            <div>
                                <h4 class="font-semibold text-sm">Penerimaan Material (Inbound)</h4>
                                <p class="text-xs text-slate-400 mt-1">Verifikasi tonase dan spesifikasi ukuran material baja masuk langsung menambah saldo gudang.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-8 h-8 rounded-lg bg-blue-600/20 border border-blue-500/40 text-blue-400 font-bold flex items-center justify-center shrink-0">2</div>
                            <div>
                                <h4 class="font-semibold text-sm">Validasi & Pengeluaran (Outbound)</h4>
                                <p class="text-xs text-slate-400 mt-1">Sistem otomatis menolak pengeluaran jika stok fisik tidak mencukupi untuk mencegah stok minus.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-8 h-8 rounded-lg bg-blue-600/20 border border-blue-500/40 text-blue-400 font-bold flex items-center justify-center shrink-0">3</div>
                            <div>
                                <h4 class="font-semibold text-sm">Rekap Laporan Otomatis</h4>
                                <p class="text-xs text-slate-400 mt-1">Export laporan mutasi harian maupun bulanan siap cetak dalam hitungan detik.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 2: MODUL (#modul) -->
    <section id="modul" class="py-20 px-6 border-t border-slate-200/80 dark:border-slate-800">
        <div class="max-w-7xl mx-auto w-full reveal">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-blue-600 dark:text-blue-400">Modul Utama</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white mt-2">
                    Fitur Lengkap untuk Operasional Harian
                </h2>
                <p class="text-slate-600 dark:text-slate-300 mt-3 text-sm sm:text-base">
                    Seluruh modul saling terhubung untuk mempercepat proses administrasi dan meminimalkan kesalahan pencatatan.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Modul 1 -->
                <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-700 shadow-sm hover:shadow-md hover:border-blue-300 dark:hover:border-blue-500 transition">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold mb-4">01</div>
                    <h3 class="font-bold text-base text-slate-900 dark:text-white">Master Data Material Baja</h3>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 mt-2 leading-relaxed">
                        Pengelolaan katalog SKU lengkap berdasarkan jenis baja, diameter/ketebalan, satuan batang/lembar, serta batas stok minimum.
                    </p>
                </div>

                <!-- Modul 2 -->
                <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-700 shadow-sm hover:shadow-md hover:border-blue-300 dark:hover:border-blue-500 transition">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold mb-4">02</div>
                    <h3 class="font-bold text-base text-slate-900 dark:text-white">Mutasi Barang Masuk & Keluar</h3>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 mt-2 leading-relaxed">
                        Pencatatan transaksi inbound dari supplier dan outbound ke proyek dengan pembaruan saldo stok otomatis secara real-time.
                    </p>
                </div>

                <!-- Modul 3 -->
                <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-700 shadow-sm hover:shadow-md hover:border-blue-300 dark:hover:border-blue-500 transition">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold mb-4">03</div>
                    <h3 class="font-bold text-base text-slate-900 dark:text-white">Analitik & Peringatan Stok</h3>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 mt-2 leading-relaxed">
                        Dashboard visual pergerakan barang 7 hari terakhir disertai indikator peringatan dini saat kapasitas material menipis.
                    </p>
                </div>

                <!-- Modul 4 -->
                <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-700 shadow-sm hover:shadow-md hover:border-blue-300 dark:hover:border-blue-500 transition">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold mb-4">04</div>
                    <h3 class="font-bold text-base text-slate-900 dark:text-white">Manajemen Hak Akses (RBAC)</h3>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 mt-2 leading-relaxed">
                        Pembagian wewenang terstruktur antara Admin, Staf Gudang, dan Manajer untuk menjaga keamanan serta integritas data.
                    </p>
                </div>

                <!-- Modul 5 -->
                <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-700 shadow-sm hover:shadow-md hover:border-blue-300 dark:hover:border-blue-500 transition">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold mb-4">05</div>
                    <h3 class="font-bold text-base text-slate-900 dark:text-white">Stock Opname & Penyesuaian</h3>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 mt-2 leading-relaxed">
                        Fasilitas pencocokan stok fisik berkala dengan catatan sistem lengkap dengan catatan alasan penyesuaian.
                    </p>
                </div>

                <!-- Modul 6 -->
                <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-700 shadow-sm hover:shadow-md hover:border-blue-300 dark:hover:border-blue-500 transition">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold mb-4">06</div>
                    <h3 class="font-bold text-base text-slate-900 dark:text-white">Laporan & Rekapitulasi Instan</h3>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 mt-2 leading-relaxed">
                        Filter riwayat transaksi berdasarkan rentang tanggal, kategori material, maupun supplier untuk kebutuhan evaluasi.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 3: KEUNGGULAN (#keunggulan) -->
    <section id="keunggulan" class="py-20 px-6 bg-white dark:bg-slate-900/90 border-t border-slate-200/80 dark:border-slate-800 transition-colors">
        <div class="max-w-7xl mx-auto w-full reveal">
            <div class="bg-gradient-to-br from-blue-600 to-blue-800 dark:from-blue-700 dark:to-slate-900 rounded-3xl p-8 sm:p-12 text-white shadow-xl border border-blue-500/20">
                <div class="max-w-2xl">
                    <span class="text-xs font-bold uppercase tracking-widest text-blue-200">Keunggulan Teknologi</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold mt-2 leading-tight">
                        Keandalan Sistem Skala Industri
                    </h2>
                    <p class="text-blue-100 mt-3 text-sm sm:text-base">
                        Dibangun dengan arsitektur database relasional yang menjaga konsistensi data bahkan saat banyak operator menginput transaksi bersamaan.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-6 mt-9">
                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-6">
                        <h3 class="font-bold text-lg">Atomic Stock Mutations</h3>
                        <p class="text-sm text-blue-100 mt-2 leading-relaxed">
                            Menggunakan database transaction penuh sehingga pencatatan mutasi dan pembaruan saldo stok selalu sinkron tanpa selisih.
                        </p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-6">
                        <h3 class="font-bold text-lg">Akses Responsif Multi-Perangkat</h3>
                        <p class="text-sm text-blue-100 mt-2 leading-relaxed">
                            Dapat diakses lancar melalui komputer kantor maupun smartphone langsung di area lapangan gudang.
                        </p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-6">
                        <h3 class="font-bold text-lg">Keamanan Sesi & Enkripsi</h3>
                        <p class="text-sm text-blue-100 mt-2 leading-relaxed">
                            Dilengkapi proteksi CSRF, enkripsi password, dan validasi ketat di sisi server untuk mencegah manipulasi data.
                        </p>
                    </div>
                </div>
            </div>

            <!-- FOOTER INTEGRATED -->
            <footer class="pt-10 mt-10 border-t border-slate-200 dark:border-slate-800 text-center">
                <div class="flex flex-col items-center gap-2">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-md bg-blue-600 flex items-center justify-center text-white">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                            </svg>
                        </div>
                        <span class="font-bold text-sm text-slate-900 dark:text-white">PT. Baja Nusantara</span>
                    </div>
                    <p class="text-xs text-slate-400">&copy; {{ date('Y') }} PT. Baja Nusantara. All rights reserved.</p>
                </div>
            </footer>
        </div>
    </section>

    <!-- SCRIPT SCROLL SPY, REVEAL ANIMATION & DARK MODE -->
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

        document.addEventListener('DOMContentLoaded', () => {
            updateThemeIcon();

            const sections = document.querySelectorAll('section[id]');
            const navLinks = document.querySelectorAll('.nav-link');
            const reveals = document.querySelectorAll('.reveal');
            const navbar = document.getElementById('navbar');

            // 1. Highlight otomatis menu header saat halaman di-scroll
            function updateActiveNav() {
                let currentId = '';
                const scrollPos = window.scrollY + (window.innerHeight * 0.35);

                sections.forEach(section => {
                    const top = section.offsetTop;
                    const height = section.offsetHeight;
                    if (scrollPos >= top && scrollPos < top + height) {
                        currentId = section.getAttribute('id');
                    }
                });

                navLinks.forEach(link => {
                    link.classList.remove('active-nav');
                    if (link.dataset.target === currentId) {
                        link.classList.add('active-nav');
                    }
                });

                if (window.scrollY > 20) {
                    navbar.classList.add('shadow-md');
                } else {
                    navbar.classList.remove('shadow-md');
                }
            }

            // 2. Animasi muncul halus (Scroll Reveal)
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                    }
                });
            }, { threshold: 0.15 });

            reveals.forEach(el => observer.observe(el));

            window.addEventListener('scroll', updateActiveNav);
            updateActiveNav();
        });
    </script>
</body>
</html>