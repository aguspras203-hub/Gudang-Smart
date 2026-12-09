@extends('layouts.app')

@section('title', 'Katalog Barang')

@section('content')
    <div class="page-header">
        <h1>Katalog Barang</h1>
        @if (auth()->user()?->isManager())
            <div class="actions">
                <a href="{{ route('admin.barang.trash') }}" class="btn btn-secondary">Tempat Sampah</a>
                <a href="{{ route('admin.barang.create') }}" class="btn btn-primary">Tambah Barang</a>
            </div>
        @endif
    </div>

    @if ($jumlahStokMinim > 0)
        <div style="background: #fef3c7; border: 1px solid #f59e0b; color: #92400e; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; font-size: 14px;">
            <div>
                <strong>Perhatian Stok Menipis:</strong> Terdapat <strong>{{ $jumlahStokMinim }} item</strong> dengan stok &le; {{ $batasMinim }} unit yang perlu segera di-restock.
            </div>
            @if ($statusStok !== 'menipis')
                <a href="{{ route('admin.barang.index', ['status_stok' => 'menipis']) }}"
                   style="background: #d97706; color: #fff; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold;">
                    Lihat Barang Menipis
                </a>
            @endif
        </div>
    @endif

    <form method="GET" action="{{ route('admin.barang.index') }}" class="toolbar">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau kode barang...">

        <select name="kategori_id">
            <option value="">Semua Kategori</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}" {{ (string) $kategoriId === (string) $k->id ? 'selected' : '' }}>
                    {{ $k->nama_kategori }}
                </option>
            @endforeach
        </select>

        <select name="status_stok">
            <option value="">Semua Status Stok</option>
            <option value="menipis" {{ $statusStok === 'menipis' ? 'selected' : '' }}>Stok Menipis (&le; {{ $batasMinim }})</option>
        </select>

        <button type="submit" class="btn btn-primary">Cari</button>
        <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary">Reset</a>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Supplier</th>
                    <th>Stok</th>
                    <th>Harga Satuan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barang as $item)
                    <tr>
                        <td>{{ $barang->firstItem() + $loop->index }}</td>
                        <td>{{ $item->kode_barang }}</td>
                        <td>{{ $item->nama_barang }}</td>
                        <td>{{ $item->kategori?->nama_kategori ?? '-' }}</td>
                        <td>{{ $item->supplier?->nama_pt ?? '-' }}</td>
                        <td>
                            <strong>{{ number_format($item->stok, 0, ',', '.') }}</strong>
                            @if ($item->stok === 0)
                                <span style="display: inline-block; margin-left: 6px; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: bold; background: #fee2e2; color: #991b1b;">Habis</span>
                            @elseif ($item->stok <= $batasMinim)
                                <span style="display: inline-block; margin-left: 6px; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: bold; background: #fef3c7; color: #92400e;">Menipis</span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.barang.show', $item) }}" class="btn btn-secondary btn-sm">Detail</a>
                                @if (auth()->user()?->isManager())
                                    <a href="{{ route('admin.barang.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('admin.barang.destroy', $item) }}" method="POST"
                                          onsubmit="return confirm('Pindahkan barang ini ke tempat sampah?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty">Data barang tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $barang->links('pagination.gudang') }}
@endsection