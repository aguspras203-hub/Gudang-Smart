@extends('layouts.app')

@section('title', 'Laporan & Rekap Transaksi')

@section('content')
<style>
    @media print {
        .navbar, .sidebar, .footer, .no-print { display: none !important; }
        .layout { display: block !important; }
        .content { padding: 0 !important; }
        body, .card, .table-wrap, th, td {
            background: #ffffff !important;
            color: #000000 !important;
            box-shadow: none !important;
        }
    }
</style>

<div class="page-header">
    <div>
        <h1>Laporan &amp; Rekap Transaksi</h1>
        <p style="margin: 4px 0 0; color: var(--text-muted); font-size: 14px;">
            Ringkasan audit pergerakan stok gudang, rekap aktivitas petugas, dan riwayat transaksi lengkap.
        </p>
    </div>
    <div class="actions no-print">
        <button type="button" onclick="window.print()" class="btn btn-secondary">
            Cetak Laporan
        </button>
        <a href="{{ route('admin.mutasi.export', request()->query()) }}" class="btn btn-success">
            Export Excel
        </a>
    </div>
</div>

<!-- Filter Audit -->
<form method="GET" action="{{ route('admin.mutasi.laporan') }}" class="toolbar no-print">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama barang...">

    <select name="jenis">
        <option value="">Semua Jenis</option>
        <option value="masuk" {{ request('jenis') === 'masuk' ? 'selected' : '' }}>Barang Masuk</option>
        <option value="keluar" {{ request('jenis') === 'keluar' ? 'selected' : '' }}>Barang Keluar</option>
    </select>

    <select name="user_id">
        <option value="">Semua Petugas</option>
        @foreach ($daftarPetugas as $ptg)
            <option value="{{ $ptg->id }}" {{ (string) request('user_id') === (string) $ptg->id ? 'selected' : '' }}>
                {{ $ptg->name }} ({{ strtoupper($ptg->role) }})
            </option>
        @endforeach
    </select>

    <input type="date" name="dari_tanggal" value="{{ request('dari_tanggal') }}" title="Dari Tanggal">
    <input type="date" name="sampai_tanggal" value="{{ request('sampai_tanggal') }}" title="Sampai Tanggal">

    <button type="submit" class="btn btn-primary">Filter</button>
    @if (request()->hasAny(['search', 'jenis', 'user_id', 'dari_tanggal', 'sampai_tanggal']))
        <a href="{{ route('admin.mutasi.laporan') }}" class="btn btn-secondary">Reset</a>
    @endif
</form>

<!-- 4 Kartu Ringkasan KPI -->
<div class="cards" style="margin-top: 0; margin-bottom: 24px;">
    <div class="card">
        <h3>Total Transaksi</h3>
        <h2>{{ number_format($totalTransaksi, 0, ',', '.') }}</h2>
        <div style="font-size: 12px; color: var(--text-muted); margin-top: 6px;">Catatan mutasi terfilter</div>
    </div>

    <div class="card">
        <h3>Total Barang Masuk</h3>
        <h2 style="color: #16a34a;">+{{ number_format($totalMasuk, 0, ',', '.') }}</h2>
        <div style="font-size: 12px; color: var(--text-muted); margin-top: 6px;">Unit diterima di gudang</div>
    </div>

    <div class="card">
        <h3>Total Barang Keluar</h3>
        <h2 style="color: #dc2626;">-{{ number_format($totalKeluar, 0, ',', '.') }}</h2>
        <div style="font-size: 12px; color: var(--text-muted); margin-top: 6px;">Unit didistribusikan</div>
    </div>

    <div class="card">
        <h3>Selisih Bersih (Net)</h3>
        <h2 style="color: {{ $selisihBersih >= 0 ? '#2563eb' : '#d97706' }};">
            {{ $selisihBersih >= 0 ? '+' : '' }}{{ number_format($selisihBersih, 0, ',', '.') }}
        </h2>
        <div style="font-size: 12px; color: var(--text-muted); margin-top: 6px;">Selisih unit masuk vs keluar</div>
    </div>
</div>

<!-- Tabel 1: Rekap Per Petugas -->
<h2 style="font-size: 17px; color: var(--text-heading); margin-bottom: 10px;">Rekap Aktivitas Petugas Gudang</h2>
<div class="table-wrap" style="margin-bottom: 26px;">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Petugas</th>
                <th>Peran</th>
                <th>Jumlah Transaksi</th>
                <th>Total Unit Masuk</th>
                <th>Total Unit Keluar</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rekapPetugas as $i => $petugas)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><strong>{{ $petugas->name }}</strong></td>
                    <td><span style="text-transform: uppercase; font-size: 12px; font-weight: 600;">{{ $petugas->role }}</span></td>
                    <td>{{ number_format($petugas->total_transaksi, 0, ',', '.') }} transaksi</td>
                    <td style="color: #16a34a; font-weight: 600;">+{{ number_format($petugas->unit_masuk ?? 0, 0, ',', '.') }}</td>
                    <td style="color: #dc2626; font-weight: 600;">-{{ number_format($petugas->unit_keluar ?? 0, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">Belum ada data petugas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Tabel 2: Riwayat Transaksi Lengkap -->
<h2 style="font-size: 17px; color: var(--text-heading); margin-bottom: 10px;">Riwayat Transaksi Lengkap</h2>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kode &amp; Nama Barang</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Petugas</th>
                <th>Keterangan</th>
                <th class="no-print">Bukti</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($riwayat as $i => $item)
                <tr>
                    <td>{{ $riwayat->firstItem() + $i }}</td>
                    <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                    <td>
                        <strong>{{ $item->barang?->kode_barang ?? '-' }}</strong> &mdash;
                        {{ $item->barang?->nama_barang ?? '(Barang dihapus)' }}
                    </td>
                    <td>
                        <span class="badge {{ $item->jenis === 'masuk' ? 'badge-masuk' : 'badge-keluar' }}">
                            {{ ucfirst($item->jenis) }}
                        </span>
                    </td>
                    <td><strong>{{ number_format($item->jumlah, 0, ',', '.') }}</strong></td>
                    <td>{{ $item->user?->name ?? '-' }}</td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                    <td class="no-print">
                        <a href="{{ route('admin.mutasi.cetak', $item->id) }}" class="btn btn-secondary btn-sm">Cetak</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty">Tidak ada riwayat transaksi yang sesuai filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($riwayat->hasPages())
    <div class="pagination no-print">
        {{ $riwayat->links() }}
    </div>
@endif
@endsection