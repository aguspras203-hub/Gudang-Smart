@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
    <div class="page-header">
        <h1>Edit Barang</h1>
    </div>

    @if ($errors->any())
        <x-alert type="danger">Terdapat kesalahan pada isian form. Periksa kembali.</x-alert>
    @endif

    <div class="form-card">
        <form action="{{ route('admin.barang.update', $barang) }}" method="POST">
            @csrf
            @method('PUT')
            @include('barang._form')

            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection