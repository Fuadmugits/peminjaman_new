<header class="topbar">
    <div class="topbar-left">
        <button class="topbar-toggle" id="sidebarToggle">
            <i class="bi bi-list"></i>
        </button>
        <div>
            <h1 class="page-title">@yield('page_title', 'Dashboard')</h1>
        </div>
    </div>

    <div class="topbar-right">
        <div class="topbar-search">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Cari sesuatu...">
        </div>

        <button class="topbar-icon-btn">
            <i class="bi bi-bell"></i>
            <span class="notif-dot"></span>
        </button>

        <button class="topbar-icon-btn ms-2">
            <i class="bi bi-gear"></i>
        </button>
    </div>
</header>
