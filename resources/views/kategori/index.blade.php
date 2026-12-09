@extends('layouts.app')

@section('title', 'Kategori Barang')

@section('content')
    <div class="page-header">
        <h1>Kategori Barang</h1>
    </div>

    <!-- Form Tambah Kategori Cepat -->
    <form action="{{ route('admin.kategori.store') }}" method="POST"
          style="background: #fff; padding: 16px; border-radius: 10px; border: 1px solid #e2e8f0; margin-bottom: 18px; display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end;">
        @csrf

        <div style="width: 180px;">
            <label for="kode_kategori" style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 4px; color: #334155;">Kode Kategori</label>
            <input type="text" name="kode_kategori" id="kode_kategori" value="{{ old('kode_kategori', $kodeSaran) }}"
                   style="width: 100%; padding: 8px 10px; border: 1px solid {{ $errors->has('kode_kategori') ? '#dc2626' : '#cbd5e1' }}; border-radius: 6px; font-size: 14px;">
            @error('kode_kategori')
                <div style="color: #dc2626; font-size: 12px; margin-top: 3px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="flex: 1; min-width: 240px;">
            <label for="nama_kategori" style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 4px; color: #334155;">Nama Kategori Baru</label>
            <input type="text" name="nama_kategori" id="nama_kategori" value="{{ old('nama_kategori') }}" placeholder="Contoh: Elektronik & Kelistrikan"
                   style="width: 100%; padding: 8px 10px; border: 1px solid {{ $errors->has('nama_kategori') ? '#dc2626' : '#cbd5e1' }}; border-radius: 6px; font-size: 14px;">
            @error('nama_kategori')
                <div style="color: #dc2626; font-size: 12px; margin-top: 3px;">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <button type="submit" class="btn btn-primary" style="padding: 9px 18px;">+ Tambah Kategori</button>
        </div>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th width="60">No</th>
                    <th width="160">Kode Kategori</th>
                    <th>Nama Kategori</th>
                    <th width="140">Jumlah Barang</th>
                    <th width="110">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategori as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $item->kode_kategori }}</strong></td>
                        <td>{{ $item->nama_kategori }}</td>
                        <td>{{ $item->barang_count }} item</td>
                        <td>
                            @if ($item->barang_count === 0)
                                <form action="{{ route('admin.kategori.destroy', $item) }}" method="POST"
                                      onsubmit="return confirm('Hapus kategori {{ $item->nama_kategori }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            @else
                                <span style="font-size: 12px; color: #94a3b8;">Digunakan</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">Belum ada kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection