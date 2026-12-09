<aside class="sidebar">
    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        Dashboard
    </a>

    {{-- Data master: hanya untuk Manager Gudang --}}
    @if (auth()->user()?->isManager())
        <a href="{{ route('admin.suppliers.index') }}"
           class="{{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }}">
            Supplier
        </a>
        <a href="{{ route('admin.kategori.index') }}"
           class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
            Kategori Barang
        </a>
    @endif

    <a href="{{ route('admin.barang.index') }}"
       class="{{ request()->routeIs('admin.barang.*') ? 'active' : '' }}">
        Katalog Barang
    </a>
    <a href="{{ route('admin.mutasi.index') }}"
       class="{{ request()->routeIs('admin.mutasi.*') ? 'active' : '' }}">
        Mutasi Stok
    </a>
</aside>