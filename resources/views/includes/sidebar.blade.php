<aside class="sidebar">

    <!-- Brand -->
    <div class="brand">
        <i class="bx bx-library"></i>
        Perpustakaan
    </div>

    <ul class="menu-list">

        <!-- Dashboard -->
        <div class="menu-header">Dashboard</div>
        <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="bx bx-home-circle"></i>
                Dashboard
            </a>
        </li>

        <!-- Kategori Buku -->
        <div class="menu-header">Kategori Buku</div>
        <li class="menu-item {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
            <a href="{{ route('kategori.index') }}" class="menu-link">
                <i class="bx bx-category"></i>
                Kategori Buku
            </a>
        </li>

        <!-- Pengarang Buku -->
        <div class="menu-header">Pengarang Buku</div>
        <li class="menu-item {{ request()->routeIs('pengarang.*') ? 'active' : '' }}">
            <a href="{{ route('pengarang.index') }}" class="menu-link">
                <i class="bx bx-user"></i>
                Pengarang Buku
            </a>
        </li>

        <!-- Buku -->
        <div class="menu-header">Buku</div>
        <li class="menu-item {{ request()->routeIs('buku.*') ? 'active' : '' }}">
            <a href="{{ route('buku.index') }}" class="menu-link">
                <i class="bx bx-book"></i>
                Buku
            </a>
        </li>

        <!-- Peminjaman -->
        <div class="menu-header">Peminjaman</div>
        <li class="menu-item {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
            <a href="{{ route('peminjaman.index') }}" class="menu-link">
                <i class="bx bx-book-reader"></i>
                Peminjaman
            </a>
        </li>
        <!-- Laporan -->
        <div class="menu-header">Laporan</div>
        <li class="menu-item {{ request()->routeIs('report.*') ? 'active' : '' }}">
            <a href="{{ route('report.index') }}" class="menu-link">
                <i class="bx bx-file"></i>
                Laporan
            </a>
        </li>
    </ul>

<style>
body {
    margin: 0;
    font-family: 'Inter', sans-serif;
    background: #f3f4f8;
}

/* === SIDEBAR === */
.sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: rgba(255, 255, 255, 0.75);
    backdrop-filter: blur(15px) saturate(180%);
    border-right: 1px solid rgba(200, 200, 255, 0.25);
    padding: 30px 20px;
    box-shadow: 0 12px 28px rgba(0,0,0,0.08);
    border-radius: 0 25px 25px 0;
    animation: slideFadeIn .6s ease forwards;
}

@keyframes slideFadeIn {
    from { opacity: 0; transform: translateX(-30px); }
    to { opacity: 1; transform: translateX(0); }
}

/* BRAND */
.brand {
    display: flex;
    align-items: center;
    gap: 14px;
    font-size: 22px;
    font-weight: 800;
    color: #4f46e5;
    margin-bottom: 30px;
    letter-spacing: 0.5px;
}

.brand i {
    font-size: 28px;
    padding: 12px;
    border-radius: 14px;
    background: linear-gradient(145deg, #e0e7ff, #ffffff);
    box-shadow: 4px 4px 8px #cdd4f7, -4px -4px 8px #ffffff;
    transition: all 0.3s ease;
}

.brand i:hover {
    transform: scale(1.1);
    box-shadow: 6px 6px 12px #cdd4f7, -6px -6px 12px #ffffff;
}

/* MENU HEADER */
.menu-header {
    font-size: 12px;
    font-weight: 700;
    opacity: 0.7;
    margin: 20px 0 10px;
    padding-left: 5px;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    color: #6b7280;
}

/* MENU ITEM */
.menu-item {
    list-style: none;
    margin: 4px 0;
}

.menu-link {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 12px 16px;
    border-radius: 16px;
    text-decoration: none;
    color: #374151;
    font-size: 15px;
    font-weight: 500;
    transition: all 0.3s ease;
    background: transparent;
}

.menu-link i {
    font-size: 20px;
    opacity: 0.85;
    transition: all 0.3s ease;
}

/* HOVER EFFECT */
.menu-link:hover {
    background: rgba(99,102,241,0.1);
    transform: translateX(6px);
    box-shadow: 4px 4px 12px rgba(99,102,241,0.15);
    color: #4f46e5;
}

.menu-link:hover i {
    color: #4f46e5;
}

/* ACTIVE ITEM */
.menu-item.active .menu-link {
    background: linear-gradient(135deg, #6366f1, #818cf8);
    color: white;
    box-shadow: 0 8px 20px rgba(99,102,241,0.4);
}

.menu-item.active .menu-link i {
    color: white;
}

/* SCROLLBAR (opsional) */
.sidebar::-webkit-scrollbar {
    width: 6px;
}
.sidebar::-webkit-scrollbar-thumb {
    background: rgba(99,102,241,0.3);
    border-radius: 3px;
}
.sidebar::-webkit-scrollbar-track {
    background: transparent;
}
</style>

</aside>
