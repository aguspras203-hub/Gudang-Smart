@extends('layouts.app')

@section('title', 'Catat Mutasi Stok')

@section('content')
    <div class="page-header">
        <h1>Catat Barang Masuk / Keluar</h1>
    </div>

    @if ($errors->any())
        <x-alert type="danger">Terdapat kesalahan pada isian form. Periksa kembali.</x-alert>
    @endif

    <div class="form-card">
        <form action="{{ route('admin.mutasi.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="barang_id">Barang</label>
                <select name="barang_id" id="barang_id" class="@error('barang_id') is-invalid @enderror">
                    <option value="">-- Pilih Barang --</option>
                    @foreach ($barang as $b)
                        <option value="{{ $b->id }}" {{ (string) old('barang_id') === (string) $b->id ? 'selected' : '' }}>
                            {{ $b->kode_barang }} - {{ $b->nama_barang }} (stok: {{ $b->stok }})
                        </option>
                    @endforeach
                </select>
                @error('barang_id')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="jenis">Jenis Mutasi</label>
                <select name="jenis" id="jenis" class="@error('jenis') is-invalid @enderror">
                    <option value="">-- Pilih Jenis --</option>
                    <option value="masuk" {{ old('jenis') === 'masuk' ? 'selected' : '' }}>Barang Masuk</option>
                    <option value="keluar" {{ old('jenis') === 'keluar' ? 'selected' : '' }}>Barang Keluar</option>
                </select>
                @error('jenis')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="jumlah">Jumlah</label>
                <input type="number" name="jumlah" id="jumlah" min="1" value="{{ old('jumlah') }}"
                       class="@error('jumlah') is-invalid @enderror">
                @error('jumlah')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="tanggal">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}"
                       class="@error('tanggal') is-invalid @enderror">
                @error('tanggal')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan (opsional)</label>
                <input type="text" name="keterangan" id="keterangan" maxlength="255" value="{{ old('keterangan') }}"
                       class="@error('keterangan') is-invalid @enderror">
                @error('keterangan')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.mutasi.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection