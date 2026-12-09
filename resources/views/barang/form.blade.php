<div class="form-group">
    <label for="kode_barang">Kode Barang</label>
    <input type="text" name="kode_barang" id="kode_barang" maxlength="10"
           value="{{ old('kode_barang', $barang->kode_barang ?? '') }}"
           class="@error('kode_barang') is-invalid @enderror">
    @error('kode_barang')
        <div class="error-text">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="nama_barang">Nama Barang</label>
    <input type="text" name="nama_barang" id="nama_barang"
           value="{{ old('nama_barang', $barang->nama_barang ?? '') }}"
           class="@error('nama_barang') is-invalid @enderror">
    @error('nama_barang')
        <div class="error-text">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="kategori_id">Kategori</label>
    <select name="kategori_id" id="kategori_id" class="@error('kategori_id') is-invalid @enderror">
        <option value="">-- Pilih Kategori --</option>
        @foreach ($kategori as $k)
            <option value="{{ $k->id }}"
                {{ (string) old('kategori_id', $barang->kategori_id ?? '') === (string) $k->id ? 'selected' : '' }}>
                {{ $k->nama_kategori }}
            </option>
        @endforeach
    </select>
    @error('kategori_id')
        <div class="error-text">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="supplier_id">Supplier</label>
    <select name="supplier_id" id="supplier_id" class="@error('supplier_id') is-invalid @enderror">
        <option value="">-- Pilih Supplier --</option>
        @foreach ($supplier as $s)
            <option value="{{ $s->id }}"
                {{ (string) old('supplier_id', $barang->supplier_id ?? '') === (string) $s->id ? 'selected' : '' }}>
                {{ $s->nama_pt }}
            </option>
        @endforeach
    </select>
    @error('supplier_id')
        <div class="error-text">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="stok">Stok</label>
    <input type="number" name="stok" id="stok"
           value="{{ old('stok', $barang->stok ?? 0) }}"
           class="@error('stok') is-invalid @enderror">
    @error('stok')
        <div class="error-text">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="harga_satuan">Harga Satuan (Rp)</label>
    <input type="number" name="harga_satuan" id="harga_satuan"
           value="{{ old('harga_satuan', $barang->harga_satuan ?? '') }}"
           class="@error('harga_satuan') is-invalid @enderror">
    @error('harga_satuan')
        <div class="error-text">{{ $message }}</div>
    @enderror
</div>