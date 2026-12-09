@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
    <div class="page-header">
        <h1>Tambah Barang</h1>
    </div>

    @if ($errors->any())
        <x-alert type="danger">Terdapat kesalahan pada isian form. Periksa kembali.</x-alert>
    @endif

    <div class="form-card">
        <form action="{{ route('admin.barang.store') }}" method="POST">
            @csrf
            @include('barang.form')

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection