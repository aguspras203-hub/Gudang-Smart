@extends('layouts.app')

@section('title', 'Supplier')

@section('content')
    <div class="page-header">
        <h1>Data Supplier</h1>
        <a href="{{ route('admin.suppliers.create') }}" class="btn btn-primary">Tambah Supplier</a>
    </div>

    <form method="GET" action="{{ route('admin.suppliers.index') }}" class="toolbar">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama PT atau kode supplier...">
        <button type="submit" class="btn btn-primary">Cari</button>
        <a href="{{ route('admin.suppliers.index') }}" class="btn btn-secondary">Reset</a>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama PT</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Jumlah Barang</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($suppliers as $item)
                    <tr>
                        <td>{{ $suppliers->firstItem() + $loop->index }}</td>
                        <td>{{ $item->kode_supplier }}</td>
                        <td>{{ $item->nama_pt }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->telepon }}</td>
                        <td>{{ $item->barang_count }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.suppliers.show', $item) }}" class="btn btn-secondary btn-sm">Detail</a>
                                <a href="{{ route('admin.suppliers.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.suppliers.destroy', $item) }}" method="POST"
                                      onsubmit="return confirm('Hapus supplier ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">Data supplier tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $suppliers->links('pagination.gudang') }}
@endsection