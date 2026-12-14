<header class="navbar-custom">
    <!-- Left Navbar -->
    <div class="navbar-left">
        <button type="button" class="sidebar-toggle-btn" aria-label="Toggle Sidebar">
            <i class="bi bi-list"></i>
        </button>

        <button type="button" id="desktop-sidebar-toggle" class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center" title="Minimize Sidebar">
            <i class="bi bi-chevron-bar-left"></i>
        </button>

        <a href="{{ route('pegawai.ajukan') }}" class="btn-quick-action text-decoration-none">
            <i class="bi bi-cart-plus"></i>
            <span>Ajukan Dana</span>
        </a>
    </div>

    <!-- Center Navbar -->
    <div class="navbar-search-wrapper d-none d-lg-block">
        <div class="d-flex align-items-center justify-content-center gap-2 py-2 px-3 rounded-pill bg-white border" style="border-color: var(--border-light) !important;">
            <span class="badge rounded-pill" style="background-color:#0B3B2D;">Tim Kerja</span>
            <span class="fw-bold small text-dark">Tim Neraca Produksi &mdash; BPS Kab. Nagan Raya</span>
        </div>
    </div>

    <!-- Right Navbar -->
    <div class="navbar-actions">
        <button type="button" class="btn-custom btn-custom-outline-danger btn-custom-sm d-none d-md-inline-flex" data-bs-toggle="modal" data-bs-target="#modalUploadSpj">
            <i class="bi bi-cloud-upload"></i> Upload SPJ{{ ($pegawaiTagihanSpjCount ?? 0) > 0 ? ' (' . $pegawaiTagihanSpjCount . ')' : '' }}
        </button>

        <div class="dropdown">
            <button type="button" class="navbar-profile-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="navbar-profile-img d-flex align-items-center justify-content-center" style="background-color:#e9efef;color:#94a3b8;">
                    <i class="bi bi-person fs-5"></i>
                </div>
                <span class="navbar-profile-name d-none d-sm-inline">{{ $navTimAktifNama ?? 'Tim Kerja BPS' }}</span>
                <i class="bi bi-chevron-down navbar-profile-caret d-none d-sm-inline"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile">
                <li><h6 class="dropdown-header">{{ $navTimAktifNama ?? 'Tim Kerja BPS' }}</h6></li>
                <li>
                    <a class="dropdown-item" href="{{ route('dashboard') }}">
                        <i class="bi bi-arrow-left-right"></i> Mode Admin Keuangan
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('home') }}">
                        <i class="bi bi-house"></i> Landing Page
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item text-danger" href="{{ route('login') }}">
                        <i class="bi bi-box-arrow-right text-danger"></i> Keluar
                    </a>
                </li>
            </ul>
        </div>
    </div>
</header>
