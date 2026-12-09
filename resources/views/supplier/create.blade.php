@extends('layouts.app')

@section('title', 'Tambah Supplier')

@section('content')
    <div class="page-header">
        <h1>Tambah Supplier</h1>
    </div>

    @if ($errors->any())
        <x-alert type="danger">Terdapat kesalahan pada isian form. Periksa kembali.</x-alert>
    @endif

    <div class="form-card">
        <form action="{{ route('admin.suppliers.store') }}" method="POST">
            @csrf
            @include('supplier.form')

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.suppliers.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection