@extends('layouts.public')

@section('title', 'Modul Sistem — PT. Baja Nusantara')

@push('styles')
<style>
    .page-header {
        background: #f8fafc;
        padding: 64px 24px 56px;
        text-align: center;
        border-bottom: 1px solid #f1f5f9;
    }
    .modules-wrapper {
        max-width: 1140px;
        margin: 56px auto 80px;
        padding: 0 24px;
    }
    .grid-4 {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 22px;
    }
    .module-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px 22px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .module-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.06);
    }
    .module-card h4 {
        font-size: 1.05rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 8px;
    }
    .module-card p {
        font-size: 0.88rem;
        color: #64748b;
        line-height: 1.55;
        margin-bottom: 20px;
    }
    .tag-blue {
        font-size: 0.85rem;
        font-weight: 700;
        color: #1d70d8;
    }
    .tag-green {
        font-size: 0.85rem;
        font-weight: 700;
        color: #16a34a;
    }
    @media (max-width: 960px) {
        .grid-4 { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 560px) {
        .grid-4 { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<section class="page-header">
    <div class="container">
        <div class="section-eyebrow">MODUL UTAMA</div>
        <h1 class="section-heading">Solusi inventory lengkap untuk operasional gudang</h1>
        <p class="section-sub">Kelola seluruh alur logistik material baja dari satu sistem terpusat</p>
    </div>
</section>

<div class="modules-wrapper">
    <div class="grid-4">
        <div class="module-card">
            <div>
                <div class="icon-box">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                    </svg>
                </div>
                <h4>Katalog Material Baja</h4>
                <p>Manajemen data barang, kategori produk, satuan, harga beli, dan batas stok minimum secara terstruktur.</p>
            </div>
            <span class="tag-blue">Master Data Barang</span>
        </div>

        <div class="module-card">
            <div>
                <div class="icon-box">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="17 1 21 5 17 9"></polyline>
                        <path d="M3 11V9a4 4 0 0 1 4-4h14"></path>
                        <polyline points="7 23 3 19 7 15"></polyline>
                        <path d="M21 13v2a4 4 0 0 1-4 4H3"></path>
                    </svg>
                </div>
                <h4>Mutasi Masuk &amp; Keluar</h4>
                <p>Pencatatan transaksi stok masuk dari supplier dan pengiriman barang keluar dengan penguncian baris otomatis.</p>
            </div>
            <span class="tag-blue">Transaksi Atomik</span>
        </div>

        <div class="module-card">
            <div>
                <div class="icon-box">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="20" x2="18" y2="10"></line>
                        <line x1="12" y1="20" x2="12" y2="4"></line>
                        <line x1="6" y1="20" x2="6" y2="14"></line>
                    </svg>
                </div>
                <h4>Analitik &amp; Laporan</h4>
                <p>Grafik pergerakan stok 7 hari terakhir, cetak bukti surat jalan, serta ekspor rekap laporan ke format Excel.</p>
            </div>
            <span class="tag-blue">Ekspor Excel &amp; Cetak</span>
        </div>

        <div class="module-card">
            <div>
                <div class="icon-box">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </div>
                <h4>Hak Akses Manager &amp; Staff</h4>
                <p>Pemisahan hak akses antara Manager Gudang dan Staff Operasional untuk menjaga kerahasiaan nilai finansial.</p>
            </div>
            <span class="tag-green">2 Peran Terproteksi</span>
        </div>
    </div>
</div>
@endsection