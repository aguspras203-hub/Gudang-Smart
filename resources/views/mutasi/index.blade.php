@extends('layouts.app')

@section('title', 'Mutasi Stok')

@section('content')
    <div class="page-header">
        <h1>Mutasi Stok</h1>
        <div style="display: flex; gap: 8px;">
            <a href="{{ route('admin.mutasi.export', request()->query()) }}" class="btn" style="background: #15803d; color: #fff; text-decoration: none;">Export Excel</a>
            <a href="{{ route('admin.mutasi.create') }}" class="btn btn-primary">Catat Barang Masuk/Keluar</a>
        </div>
    </div>

    <!-- Form Pencarian & Filter -->
    <form method="GET" action="{{ route('admin.mutasi.index') }}" style="background: #fff; padding: 16px; border-radius: 10px; border: 1px solid #e2e8f0; margin-bottom: 18px; display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end;">
        <div style="flex: 1; min-width: 200px;">
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 4px; color: #334155;">Cari Barang</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Kode atau nama barang..."
                   style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px;">
        </div>

        <div style="min-width: 140px;">
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 4px; color: #334155;">Jenis</label>
            <select name="jenis" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; background: #fff;">
                <option value="">Semua Jenis</option>
                <option value="masuk" {{ request('jenis') === 'masuk' ? 'selected' : '' }}>Masuk</option>
                <option value="keluar" {{ request('jenis') === 'keluar' ? 'selected' : '' }}>Keluar</option>
            </select>
        </div>

        <div>
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 4px; color: #334155;">Dari Tanggal</label>
            <input type="date" name="dari_tanggal" value="{{ request('dari_tanggal') }}"
                   style="padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px;">
        </div>

        <div>
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 4px; color: #334155;">Sampai Tanggal</label>
            <input type="date" name="sampai_tanggal" value="{{ request('sampai_tanggal') }}"
                   style="padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px;">
        </div>

        <div style="display: flex; gap: 8px;">
            <button type="submit" class="btn btn-primary" style="padding: 8px 16px;">Filter</button>
            @if(request()->hasAny(['search', 'jenis', 'dari_tanggal', 'sampai_tanggal']))
                <a href="{{ route('admin.mutasi.index') }}" class="btn" style="padding: 8px 14px; background: #e2e8f0; color: #334155; text-decoration: none; border-radius: 6px;">Reset</a>
            @endif
        </div>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Barang</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Petugas</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mutasi as $item)
                    <tr>
                        <td>{{ $mutasi->firstItem() + $loop->index }}</td>
                        <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                        <td>{{ $item->barang?->kode_barang }} - {{ $item->barang?->nama_barang ?? '(dihapus)' }}</td>
                        <td>
                            @if ($item->jenis === 'masuk')
                                <span class="badge badge-masuk">Masuk</span>
                            @else
                                <span class="badge badge-keluar">Keluar</span>
                            @endif
                        </td>
                        <td>{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                        <td>{{ $item->user?->name ?? '-' }}</td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.mutasi.cetak', $item->id) }}" target="_blank"
                               style="display: inline-block; padding: 5px 10px; background: #0f172a; color: #fff; border-radius: 6px; font-size: 12px; text-decoration: none;">
                                Cetak Bukti
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty">Belum ada transaksi mutasi stok yang sesuai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $mutasi->links('pagination.gudang') }}
@endsection