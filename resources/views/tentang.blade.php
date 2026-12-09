@extends('layouts.public')

@section('title', 'Tentang Sistem — PT. Baja Nusantara')

@push('styles')
<style>
    .page-header {
        background: #f8fafc;
        padding: 64px 24px 56px;
        text-align: center;
        border-bottom: 1px solid #f1f5f9;
    }
    .about-grid {
        max-width: 1140px;
        margin: 56px auto 80px;
        padding: 0 24px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 32px;
    }
    .about-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 32px;
    }
    .about-card h3 {
        font-size: 1.2rem;
        color: #0f172a;
        margin-bottom: 12px;
    }
    .about-card p {
        color: #475569;
        font-size: 0.95rem;
        margin-bottom: 14px;
    }
    .role-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 12px;
        font-size: 0.9rem;
    }
    .role-table th, .role-table td {
        text-align: left;
        padding: 10px 12px;
        border-bottom: 1px solid #f1f5f9;
    }
    .role-table th {
        background: #f8fafc;
        color: #0f172a;
        font-weight: 700;
    }
    .badge-yes {
        background: #dcfce7;
        color: #15803d;
        padding: 2px 10px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
    }
    .badge-no {
        background: #f1f5f9;
        color: #64748b;
        padding: 2px 10px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 600;
    }
    @media (max-width: 860px) {
        .about-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<section class="page-header">
    <div class="container">
        <div class="section-eyebrow">TENTANG SISTEM</div>
        <h1 class="section-heading">Mengelola aset material baja secara presisi</h1>
        <p class="section-sub">
            Sistem Manajemen Inventory PT. Baja Nusantara dibangun untuk memastikan setiap pergerakan material masuk dan keluar tercatat otomatis, bebas selisih stok, serta mudah diaudit.
        </p>
    </div>
</section>

<div class="about-grid">
    <div class="about-card">
        <div class="icon-box">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
            </svg>
        </div>
        <h3>Latar Belakang &amp; Tujuan</h3>
        <p>
            Pengelolaan material manufaktur dan baja membutuhkan pencatatan stok yang konsisten agar proses distribusi tidak terhambat oleh kekosongan barang maupun kesalahan pencatatan manual.
        </p>
        <p>
            Aplikasi ini mengintegrasikan katalog barang, data supplier, transaksi mutasi masuk/keluar, hingga pelaporan Excel dalam satu alur kerja terpusat.
        </p>
    </div>

    <div class="about-card">
        <div class="icon-box">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
            </svg>
        </div>
        <h3>Pembagian Hak Akses (Manager &amp; Staff)</h3>
        <p>Sistem menerapkan pemisahan kewenangan pengguna demi menjaga keamanan data:</p>
        <table class="role-table">
            <thead>
                <tr>
                    <th>Fitur / Hak Akses</th>
                    <th>Manager</th>
                    <th>Staff</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Input Mutasi Masuk &amp; Keluar</td>
                    <td><span class="badge-yes">Akses Penuh</span></td>
                    <td><span class="badge-yes">Akses Penuh</span></td>
                </tr>
                <tr>
                    <td>Kelola Master Barang &amp; Supplier</td>
                    <td><span class="badge-yes">Akses Penuh</span></td>
                    <td><span class="badge-no">Lihat Katalog</span></td>
                </tr>
                <tr>
                    <td>Informasi Nilai Aset &amp; Harga</td>
                    <td><span class="badge-yes">Tampil</span></td>
                    <td><span class="badge-no">Disembunyikan</span></td>
                </tr>
                <tr>
                    <td>Pemulihan Data (Trash / Restore)</td>
                    <td><span class="badge-yes">Akses Penuh</span></td>
                    <td><span class="badge-no">Tidak Ada</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection