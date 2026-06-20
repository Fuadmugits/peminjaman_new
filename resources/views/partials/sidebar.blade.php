<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-brand">
            <div class="brand-icon">
                <i class="bi bi-box-seam-fill"></i>
            </div>
            <div class="brand-text">
                LendSphere
                <small>Peminjaman Barang</small>
            </div>
        </div>
    </div>

    <div class="sidebar-nav">
        <div class="sidebar-nav-label">Main Menu</div>
        <div class="sidebar-nav-item">
            <a href="{{ route('dashboard') }}" class="sidebar-nav-link {{ Route::is('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                Dashboard
            </a>
        </div>
        <div class="sidebar-nav-item">
            <a href="{{ route('barang.index') }}" class="sidebar-nav-link {{ Route::is('barang.*') ? 'active' : '' }}">
                <i class="bi bi-box-fill"></i>
                Daftar Barang
            </a>
        </div>

        <div class="sidebar-nav-label">Peminjaman</div>
        <div class="sidebar-nav-item">
            <a href="{{ route('peminjaman.create') }}" class="sidebar-nav-link {{ Route::is('peminjaman.create') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-plus-fill"></i>
                Form Pinjam
            </a>
        </div>
        <div class="sidebar-nav-item">
            <a href="{{ route('peminjaman.index') }}" class="sidebar-nav-link {{ Route::is('peminjaman.index') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i>
                Riwayat Pinjam
                <span class="badge-count">{{ auth()->check() ? auth()->user()->peminjamans()->whereIn('status', ['pending', 'disetujui'])->count() : 0 }}</span>
            </a>
        </div>

        <div class="sidebar-nav-label">User</div>
        <div class="sidebar-nav-item">
            <a href="#" class="sidebar-nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right"></i>
                Keluar
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </div>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-user-avatar">
                {{ auth()->check() ? strtoupper(substr(auth()->user()->name, 0, 2)) : 'JP' }}
            </div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name">{{ auth()->check() ? auth()->user()->name : 'Japar' }}</div>
                <div class="sidebar-user-role">Peminjam</div>
            </div>
        </div>
    </div>
</aside>
