@extends('layouts.app')

@section('title', 'Tempat Sampah Barang')

@section('content')
    <div class="page-header">
        <h1>Tempat Sampah Barang</h1>
        <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary">Kembali ke Katalog</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Dihapus Pada</th>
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
                        <td>{{ $item->deleted_at->format('d-m-Y H:i') }}</td>
                        <td>
                            <div class="actions">
                                <form action="{{ route('admin.barang.restore', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm">Pulihkan</button>
                                </form>
                                <form action="{{ route('admin.barang.force-delete', $item->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus permanen? Data tidak bisa dikembalikan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus Permanen</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">Tempat sampah kosong.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $barang->links('pagination.gudang') }}
@endsection