@extends('layouts.public')

@section('title', 'Keunggulan Sistem — PT. Baja Nusantara')

@push('styles')
<style>
    .page-header {
        background: #f8fafc;
        padding: 64px 24px 56px;
        text-align: center;
        border-bottom: 1px solid #f1f5f9;
    }
    .adv-wrapper {
        max-width: 1140px;
        margin: 56px auto 80px;
        padding: 0 24px;
    }
    .grid-4 {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 22px;
    }
    .adv-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 34px 22px;
        text-align: center;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
        border: 1px solid #e2e8f0;
    }
    .adv-card .icon-box {
        margin: 0 auto 18px;
    }
    .adv-card h4 {
        font-size: 0.98rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 8px;
        line-height: 1.45;
    }
    .adv-card p {
        font-size: 0.85rem;
        color: #64748b;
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
        <div class="section-eyebrow">KEUNGGULAN</div>
        <h1 class="section-heading">Lebih dari sekadar pencatatan stok biasa</h1>
        <p class="section-sub">Setiap transaksi tervalidasi otomatis untuk menjaga keakuratan inventaris perusahaan</p>
    </div>
</section>

<div class="adv-wrapper">
    <div class="grid-4">
        <div class="adv-card">
            <div class="icon-box">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>
            <h4>Validasi anti stok minus otomatis</h4>
            <p>Sistem menolak mutasi keluar jika jumlah permintaan melebihi saldo stok yang tersedia di gudang.</p>
        </div>

        <div class="adv-card">
            <div class="icon-box">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                    <line x1="12" y1="9" x2="12" y2="13"></line>
                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                </svg>
            </div>
            <h4>Peringatan dini saat stok menipis</h4>
            <p>Notifikasi otomatis muncul di dashboard begitu jumlah stok menyentuh batas minimum material.</p>
        </div>

        <div class="adv-card">
            <div class="icon-box">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="3 6 5 6 21 6"></polyline>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                </svg>
            </div>
            <h4>Pemulihan data terhapus (Soft Delete)</h4>
            <p>Data master barang yang dihapus tidak langsung hilang permanen dan dapat dipulihkan kembali oleh Manager.</p>
        </div>

        <div class="adv-card">
            <div class="icon-box">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                </svg>
            </div>
            <h4>Monitoring mutasi stok real-time</h4>
            <p>Riwayat transaksi masuk dan keluar langsung memperbarui saldo stok dan grafik analitik tanpa jeda.</p>
        </div>
    </div>
</div>
@endsection