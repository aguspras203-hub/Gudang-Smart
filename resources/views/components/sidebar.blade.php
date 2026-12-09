<aside class="sidebar">
    <div class="sidebar-top">
        <div class="sidebar-section-label">Menu Operasional</div>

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
           class="{{ request()->routeIs('admin.mutasi.index') || request()->routeIs('admin.mutasi.create') ? 'active' : '' }}">
            Mutasi Stok
        </a>

        {{-- Menu Audit & Rekap: khusus Manager Gudang --}}
        @if (auth()->user()?->isManager())
            <div class="sidebar-section-label" style="margin-top: 10px;">Manajemen &amp; Audit</div>
            <a href="{{ route('admin.mutasi.laporan') }}"
               class="{{ request()->routeIs('admin.mutasi.laporan') ? 'active' : '' }}">
                Laporan &amp; Rekap
            </a>
        @endif
    </div>

    <div class="sidebar-bottom">
        <div class="sidebar-section-label">Akun &amp; Dukungan</div>

        <button type="button" class="sidebar-btn" onclick="openModal('modalAkun')">
            Akun Saya
        </button>

        <button type="button" class="sidebar-btn" onclick="openModal('modalHelp')">
            Pusat Bantuan
        </button>
    </div>
</aside>