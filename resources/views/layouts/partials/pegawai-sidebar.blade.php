<aside class="sidebar-wrapper">
    <!-- Brand Logo -->
    <a href="{{ route('pegawai.dashboard') }}" class="sidebar-brand">
        <x-app-logo />
        <x-brand-title />
    </a>

    <!-- Main Menu Section (Disederhanakan untuk Pegawai Tim) -->
    <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Portal Tim Teknis</div>
        <ul class="sidebar-menu-list">
            <li class="sidebar-menu-item">
                <a href="{{ route('pegawai.dashboard') }}" class="sidebar-menu-link {{ request()->routeIs('pegawai.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard Tim</span>
                </a>
            </li>

            <li class="sidebar-menu-item">
                <a href="{{ route('pegawai.ajukan') }}" class="sidebar-menu-link {{ request()->routeIs('pegawai.ajukan') ? 'active' : '' }}">
                    <i class="bi bi-cart-plus-fill"></i>
                    <span>Ajukan Dana (Keranjang)</span>
                </a>
            </li>

            <li class="sidebar-menu-item">
                <a href="{{ route('pegawai.dashboard') }}#status-pengajuan" class="sidebar-menu-link">
                    <i class="bi bi-signpost-split-fill"></i>
                    <span>Status Pengajuan</span>
                </a>
            </li>

            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link" data-bs-toggle="modal" data-bs-target="#modalUploadSpj">
                    <i class="bi bi-cloud-arrow-up-fill"></i>
                    <span>Upload Bukti SPJ</span>
                    <span class="sidebar-menu-badge">1</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Navigation Back / Switch -->
    <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Navigasi</div>
        <ul class="sidebar-menu-list">
            <li class="sidebar-menu-item">
                <a href="{{ route('home') }}" class="sidebar-menu-link">
                    <i class="bi bi-house-door-fill"></i>
                    <span>Kembali ke Landing Page</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="{{ route('dashboard') }}" class="sidebar-menu-link">
                    <i class="bi bi-shield-lock"></i>
                    <span>Mode Admin Keuangan</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="{{ route('login') }}" class="sidebar-menu-link">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Keluar / Login</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Bottom User Profile Card -->
    <div class="sidebar-profile">
        <div class="sidebar-profile-img d-flex align-items-center justify-content-center text-white-50">
            <i class="bi bi-person fs-5"></i>
        </div>
        <div class="sidebar-profile-info">
            <div class="sidebar-profile-name">Lorem Ipsum</div>
            <div class="sidebar-profile-email">Lorem Ipsum Dolor</div>
        </div>
    </div>
</aside>
