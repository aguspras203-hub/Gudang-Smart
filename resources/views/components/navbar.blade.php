<header class="navbar">
    <div class="navbar-brand">PT. BAJA NUSANTARA</div>

    <div class="navbar-info">
        <!-- Toggle Switch Geser Dark/Light Mode -->
        <button type="button" class="theme-switch" onclick="toggleTheme()" title="Ganti Mode Gelap / Terang" aria-label="Ganti Tema">
            <span class="theme-knob">
                <span id="themeIcon">☀️</span>
            </span>
        </button>

        <span class="status {{ $terhubung ? 'status-ok' : 'status-off' }}">
            ● Sistem {{ $terhubung ? 'Terhubung' : 'Terputus' }}
        </span>

        <span class="user">
            {{ auth()->user()?->name ?? 'Tamu' }}
            @auth
                <small class="role-badge">{{ auth()->user()->role }}</small>
            @endauth
        </span>

        @auth
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        @endauth
    </div>
</header>