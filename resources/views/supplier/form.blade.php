<div class="form-group">
    <label for="kode_supplier">Kode Supplier</label>
    <input type="text" name="kode_supplier" id="kode_supplier" maxlength="10"
           value="{{ old('kode_supplier', $supplier->kode_supplier ?? '') }}"
           class="@error('kode_supplier') is-invalid @enderror">
    @error('kode_supplier')
        <div class="error-text">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="nama_pt">Nama PT</label>
    <input type="text" name="nama_pt" id="nama_pt"
           value="{{ old('nama_pt', $supplier->nama_pt ?? '') }}"
           class="@error('nama_pt') is-invalid @enderror">
    @error('nama_pt')
        <div class="error-text">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="email">Email</label>
    <input type="email" name="email" id="email"
           value="{{ old('email', $supplier->email ?? '') }}"
           class="@error('email') is-invalid @enderror">
    @error('email')
        <div class="error-text">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="telepon">Telepon</label>
    <input type="text" name="telepon" id="telepon"
           value="{{ old('telepon', $supplier->telepon ?? '') }}"
           class="@error('telepon') is-invalid @enderror">
    @error('telepon')
        <div class="error-text">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="alamat">Alamat</label>
    <textarea name="alamat" id="alamat"
              class="@error('alamat') is-invalid @enderror">{{ old('alamat', $supplier->alamat ?? '') }}</textarea>
    @error('alamat')
        <div class="error-text">{{ $message }}</div>
    @enderror
</div>