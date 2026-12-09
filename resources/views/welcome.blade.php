@extends('layouts.public')

@section('title', 'PT. Baja Nusantara — Sistem Manajemen Inventory Gudang')

@push('styles')
<style>
    /* ========== HERO SECTION MODERN INDUSTRIAL ========== */
    .hero-wrapper {
        position: relative;
        overflow: hidden;
        background-color: #f8fafc;
        background-image:
            radial-gradient(#cbd5e1 1px, transparent 1px),
            radial-gradient(circle at 85% 20%, rgba(29, 112, 216, 0.08), transparent 45%);
        background-size: 26px 26px, 100% 100%;
        padding: 76px 24px 92px;
    }
    .hero-inner {
        max-width: 1140px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.02fr 0.98fr;
        gap: 56px;
        align-items: center;
    }

    /* KIRI */
    .hero-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        color: #1e293b;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        padding: 7px 15px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 22px;
    }
    .pulse-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #1d70d8;
        box-shadow: 0 0 0 3px rgba(29, 112, 216, 0.2);
    }
    .hero-title {
        font-size: 3.2rem;
        font-weight: 800;
        line-height: 1.12;
        letter-spacing: -0.8px;
        margin-bottom: 14px;
        color: #0f172a;
    }
    .hero-subtitle-accent {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1d70d8;
        margin-bottom: 16px;
    }
    .hero-desc {
        font-size: 1.03rem;
        color: #475569;
        max-width: 495px;
        margin-bottom: 32px;
        line-height: 1.65;
    }
    .hero-cta {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 44px;
    }
    .hero-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        padding-top: 24px;
        border-top: 1px solid #e2e8f0;
        max-width: 480px;
    }
    .stat-box strong {
        display: block;
        font-size: 1.5rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
        margin-bottom: 4px;
    }
    .stat-box span {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.7px;
        color: #64748b;
        text-transform: uppercase;
    }

    /* KANAN: MINI DASHBOARD ANALITIK GUDANG */
    .dashboard-showcase {
        position: relative;
    }
    .dash-window {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 25px 55px -12px rgba(15, 23, 42, 0.14);
        overflow: hidden;
    }
    .dash-topbar {
        background: #0f172a;
        color: #f8fafc;
        padding: 14px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .window-dots {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .window-dots span {
        width: 9px;
        height: 9px;
        border-radius: 50%;
    }
    .dot-r { background: #ef4444; }
    .dot-y { background: #f59e0b; }
    .dot-g { background: #22c55e; }
    .dash-topbar-title {
        font-size: 0.8rem;
        font-weight: 600;
        color: #cbd5e1;
        letter-spacing: 0.3px;
    }
    .live-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(34, 197, 94, 0.16);
        color: #4ade80;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 999px;
    }

    .dash-body {
        padding: 24px;
    }
    .kpi-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin-bottom: 22px;
    }
    .kpi-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 15px 16px;
    }
    .kpi-card small {
        display: block;
        font-size: 0.75rem;
        color: #64748b;
        font-weight: 600;
        margin-bottom: 4px;
    }
    .kpi-value-row {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
    }
    .kpi-value-row strong {
        font-size: 1.45rem;
        font-weight: 800;
        color: #0f172a;
    }
    .kpi-trend-up {
        font-size: 0.75rem;
        font-weight: 700;
        color: #16a34a;
        background: #dcfce7;
        padding: 2px 8px;
        border-radius: 6px;
    }
    .kpi-trend-blue {
        font-size: 0.75rem;
        font-weight: 700;
        color: #1d70d8;
        background: #dbeafe;
        padding: 2px 8px;
        border-radius: 6px;
    }

    /* MINI CHART 7 HARI */
    .chart-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 18px;
        margin-bottom: 20px;
    }
    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
    }
    .chart-header span {
        font-size: 0.82rem;
        font-weight: 700;
        color: #1e293b;
    }
    .chart-legend {
        display: flex;
        gap: 12px;
        font-size: 0.72rem;
        color: #64748b;
        font-weight: 600;
    }
    .legend-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 2px;
        margin-right: 4px;
    }
    .bars-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 10px;
        align-items: end;
        height: 92px;
        padding-top: 8px;
    }
    .bar-col {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        height: 100%;
        justify-content: flex-end;
    }
    .bar-pair {
        display: flex;
        align-items: flex-end;
        gap: 3px;
        height: 70px;
        width: 100%;
        justify-content: center;
    }
    .bar-in {
        width: 8px;
        background: #1d70d8;
        border-radius: 4px 4px 0 0;
        transition: height 0.3s;
    }
    .bar-out {
        width: 8px;
        background: #94a3b8;
        border-radius: 4px 4px 0 0;
        transition: height 0.3s;
    }
    .bar-col small {
        font-size: 0.68rem;
        color: #64748b;
        font-weight: 600;
    }

    /* KAPASITAS MATERIAL */
    .stock-bars {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .stock-item-top {
        display: flex;
        justify-content: space-between;
        font-size: 0.8rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 5px;
    }
    .progress-track {
        width: 100%;
        height: 7px;
        background: #e2e8f0;
        border-radius: 999px;
        overflow: hidden;
    }
    .progress-fill-blue {
        height: 100%;
        background: #1d70d8;
        border-radius: 999px;
    }
    .progress-fill-slate {
        height: 100%;
        background: #0f172a;
        border-radius: 999px;
    }

    @media (max-width: 960px) {
        .hero-inner { grid-template-columns: 1fr; gap: 44px; }
        .hero-title { font-size: 2.4rem; }
    }
</style>
@endpush

@section('content')
<section class="hero-wrapper">
    <div class="hero-inner">
        <!-- KOLOM KIRI -->
        <div>
            <div class="hero-pill">
                <span class="pulse-dot"></span>
                <span>Enterprise Warehouse &amp; Steel Inventory System</span>
            </div>

            <h1 class="hero-title">PT. Baja Nusantara</h1>
            <div class="hero-subtitle-accent">Kendali Stok &amp; Logistik Material Terintegrasi</div>

            <p class="hero-desc">
                Platform manajemen pergudangan untuk memantau ketersediaan material baja, mencatat keluar-masuk barang secara presisi, dan menyusun laporan operasional instan.
            </p>

            <!-- TOMBOL LOGIN & DAFTAR FOKUS DI TENGAH -->
            <div class="hero-cta">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn-hero-blue">Buka Dashboard Gudang</a>
                @else
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-hero-blue">Daftar Sekarang</a>
                    @endif
                    <a href="{{ route('login') }}" class="btn-hero-white">Login ke Sistem</a>
                @endauth
            </div>

            <!-- STATISTIK OPERASIONAL -->
            <div class="hero-stats">
                <div class="stat-box">
                    <strong>100%</strong>
                    <span>AKURASI STOK</span>
                </div>
                <div class="stat-box">
                    <strong>&lt; 1 Detik</strong>
                    <span>SINKRONISASI DATA</span>
                </div>
                <div class="stat-box">
                    <strong>24/7</strong>
                    <span>MONITORING GUDANG</span>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: MINI DASHBOARD ANALITIK GUDANG -->
        <div class="dashboard-showcase">
            <div class="dash-window">
                <div class="dash-topbar">
                    <div class="window-dots">
                        <span class="dot-r"></span>
                        <span class="dot-y"></span>
                        <span class="dot-g"></span>
                    </div>
                    <span class="dash-topbar-title">Warehouse Command Center</span>
                    <span class="live-badge">&#9679; Terhubung</span>
                </div>

                <div class="dash-body">
                    <!-- KPI ATAS -->
                    <div class="kpi-row">
                        <div class="kpi-card">
                            <small>Total SKU Material Baja</small>
                            <div class="kpi-value-row">
                                <strong>148 Item</strong>
                                <span class="kpi-trend-blue">Aktif</span>
                            </div>
                        </div>
                        <div class="kpi-card">
                            <small>Volume Arus Stok</small>
                            <div class="kpi-value-row">
                                <strong>1,240 Ton</strong>
                                <span class="kpi-trend-up">+12.4%</span>
                            </div>
                        </div>
                    </div>

                    <!-- GRAFIK BATANG 7 HARI -->
                    <div class="chart-box">
                        <div class="chart-header">
                            <span>Analitik Pergerakan Stok (7 Hari)</span>
                            <div class="chart-legend">
                                <span><i class="legend-dot" style="background:#1d70d8;"></i>Masuk</span>
                                <span><i class="legend-dot" style="background:#94a3b8;"></i>Keluar</span>
                            </div>
                        </div>
                        <div class="bars-grid">
                            <div class="bar-col">
                                <div class="bar-pair">
                                    <div class="bar-in" style="height: 44px;"></div>
                                    <div class="bar-out" style="height: 28px;"></div>
                                </div>
                                <small>Sen</small>
                            </div>
                            <div class="bar-col">
                                <div class="bar-pair">
                                    <div class="bar-in" style="height: 58px;"></div>
                                    <div class="bar-out" style="height: 36px;"></div>
                                </div>
                                <small>Sel</small>
                            </div>
                            <div class="bar-col">
                                <div class="bar-pair">
                                    <div class="bar-in" style="height: 40px;"></div>
                                    <div class="bar-out" style="height: 48px;"></div>
                                </div>
                                <small>Rab</small>
                            </div>
                            <div class="bar-col">
                                <div class="bar-pair">
                                    <div class="bar-in" style="height: 66px;"></div>
                                    <div class="bar-out" style="height: 42px;"></div>
                                </div>
                                <small>Kam</small>
                            </div>
                            <div class="bar-col">
                                <div class="bar-pair">
                                    <div class="bar-in" style="height: 52px;"></div>
                                    <div class="bar-out" style="height: 34px;"></div>
                                </div>
                                <small>Jum</small>
                            </div>
                            <div class="bar-col">
                                <div class="bar-pair">
                                    <div class="bar-in" style="height: 62px;"></div>
                                    <div class="bar-out" style="height: 26px;"></div>
                                </div>
                                <small>Sab</small>
                            </div>
                            <div class="bar-col">
                                <div class="bar-pair">
                                    <div class="bar-in" style="height: 48px;"></div>
                                    <div class="bar-out" style="height: 20px;"></div>
                                </div>
                                <small>Min</small>
                            </div>
                        </div>
                    </div>

                    <!-- PROGRESS STOK MATERIAL -->
                    <div class="stock-bars">
                        <div>
                            <div class="stock-item-top">
                                <span>Besi Beton Ulir SNI (16mm)</span>
                                <span>84% Kapasitas</span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill-blue" style="width: 84%;"></div>
                            </div>
                        </div>
                        <div>
                            <div class="stock-item-top">
                                <span>Plat Baja Hitam (4.0mm)</span>
                                <span>68% Kapasitas</span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill-slate" style="width: 68%;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection