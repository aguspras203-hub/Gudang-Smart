<aside class="sidebar">
    <div class="sidebar-top">
        <div class="sidebar-section-label">Menu Operasional</div>

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span>📊</span> Dashboard
        </a>

        {{-- Data master: hanya untuk Manager Gudang --}}
        @if (auth()->user()?->isManager())
            <a href="{{ route('admin.suppliers.index') }}"
               class="{{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }}">
                <span>🏭</span> Supplier
            </a>
            <a href="{{ route('admin.kategori.index') }}"
               class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                <span>🏷️</span> Kategori Barang
            </a>
        @endif

        <a href="{{ route('admin.barang.index') }}"
           class="{{ request()->routeIs('admin.barang.*') ? 'active' : '' }}">
            <span>📦</span> Katalog Barang
        </a>
        <a href="{{ route('admin.mutasi.index') }}"
           class="{{ request()->routeIs('admin.mutasi.*') ? 'active' : '' }}">
            <span>🔄</span> Mutasi Stok
        </a>
    </div>

    <div class="sidebar-bottom">
        <div class="sidebar-section-label">Akun &amp; Dukungan</div>

        <button type="button" class="sidebar-btn" onclick="openModal('modalAkun')">
            <span>👤</span> Akun Saya
        </button>

        <button type="button" class="sidebar-btn" onclick="openModal('modalHelp')">
            <span>❓</span> Pusat Bantuan
        </button>
    </div>
</aside>