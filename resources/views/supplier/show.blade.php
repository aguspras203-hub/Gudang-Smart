@extends('layouts.app')

@section('title', 'Detail Supplier')

@section('content')
    <div class="page-header">
        <h1>Detail Supplier</h1>
        <a href="{{ route('admin.suppliers.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="table-wrap">
        <table>
            <tr><th style="width: 200px;">Kode Supplier</th><td>{{ $supplier->kode_supplier }}</td></tr>
            <tr><th>Nama PT</th><td>{{ $supplier->nama_pt }}</td></tr>
            <tr><th>Email</th><td>{{ $supplier->email }}</td></tr>
            <tr><th>Telepon</th><td>{{ $supplier->telepon }}</td></tr>
            <tr><th>Alamat</th><td>{{ $supplier->alamat }}</td></tr>
        </table>
    </div>

    <h2 style="margin-top: 28px;">Barang dari Supplier Ini</h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barang as $item)
                    <tr>
                        <td>{{ $item->kode_barang }}</td>
                        <td>{{ $item->nama_barang }}</td>
                        <td>{{ $item->kategori?->nama_kategori ?? '-' }}</td>
                        <td>{{ number_format($item->stok, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty">Belum ada barang dari supplier ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection