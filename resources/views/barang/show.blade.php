@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')
    <div class="page-header">
        <h1>Detail Barang</h1>
        <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="table-wrap">
        <table>
            <tr><th style="width: 200px;">Kode Barang</th><td>{{ $barang->kode_barang }}</td></tr>
            <tr><th>Nama Barang</th><td>{{ $barang->nama_barang }}</td></tr>
            <tr><th>Kategori</th><td>{{ $barang->kategori?->nama_kategori ?? '-' }}</td></tr>
            <tr><th>Supplier</th><td>{{ $barang->supplier?->nama_pt ?? '-' }}</td></tr>
            <tr><th>Stok</th><td>{{ number_format($barang->stok, 0, ',', '.') }}</td></tr>
            <tr><th>Harga Satuan</th><td>Rp {{ number_format($barang->harga_satuan, 0, ',', '.') }}</td></tr>
        </table>
    </div>
@endsection