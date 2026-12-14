<header class="navbar-custom">
    <!-- Left Navbar: Sidebar Toggle & Quick Actions -->
    <div class="navbar-left">
        <!-- Mobile Sidebar Toggle -->
        <button type="button" class="sidebar-toggle-btn" aria-label="Toggle Sidebar">
            <i class="bi bi-list"></i>
        </button>

        <!-- Desktop Sidebar Minimize Toggle -->
        <button type="button" id="desktop-sidebar-toggle" class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center" title="Minimize Sidebar">
            <i class="bi bi-chevron-bar-left"></i>
        </button>

        <!-- Quick Actions Dropdown -->
        <div class="dropdown">
            <button class="btn-quick-action dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-plus-lg"></i>
                <span>Aksi Cepat</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-quick-action">
                <li><h6 class="dropdown-header">Pintasan Admin Keuangan</h6></li>
                <li>
                    <a class="dropdown-item" href="{{ route('anggaran.index') }}">
                        <i class="bi bi-file-earmark-spreadsheet"></i> Lihat &amp; Import POK
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('realisasi.index') }}">
                        <i class="bi bi-cash-coin"></i> Antrean Pencairan Dana
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('spj.index') }}">
                        <i class="bi bi-file-earmark-check"></i> Verifikasi Bukti SPJ
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="{{ route('pegawai.dashboard') }}">
                        <i class="bi bi-person-badge"></i> Beralih ke Portal Pegawai
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Center Navbar: Search Bar -->
    <div class="navbar-search-wrapper">
        <form action="{{ route('anggaran.index') }}" method="GET">
            <input type="text" name="q" class="navbar-search-input" placeholder="Cari kode MAK, kegiatan, atau tim kerja...">
            <button type="submit" class="navbar-search-btn" aria-label="Search">
                <i class="bi bi-search"></i>
            </button>
        </form>
    </div>

    <!-- Right Navbar: Fullscreen, Notifications & User Profile -->
    <div class="navbar-actions">
        <!-- Fullscreen Toggle -->
        <button type="button" id="btn-fullscreen" class="navbar-action-btn d-none d-md-flex" title="Layar Penuh">
            <i class="bi bi-arrows-fullscreen"></i>
        </button>

        <!-- Notification Dropdown -->
        <div class="dropdown">
            <button type="button" class="navbar-action-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                <i class="bi bi-bell"></i>
                @if (!empty($navNotifikasi))
                    <span class="navbar-action-badge"></span>
                @endif
            </button>
            <div class="dropdown-menu dropdown-menu-end dropdown-menu-notification p-0">
                <div class="notification-header">
                    <h6 class="notification-title">Notifikasi Keuangan</h6>
                    <button type="button" class="btn-clear-all" onclick="showImoToast('Semua notifikasi ditandai telah dibaca.', 'info')">Tandai Dibaca</button>
                </div>
                <div class="notification-list">
                    @forelse (($navNotifikasi ?? []) as $notif)
                        <a href="{{ $notif['route'] }}" class="notification-item">
                            <div class="notification-icon bg-light text-dark">
                                <i class="bi {{ $notif['icon'] }}"></i>
                            </div>
                            <div class="notification-content">
                                <p class="notification-text mb-0"><strong>{{ $notif['title'] }}</strong> &mdash; {{ $notif['subtitle'] }}</p>
                                <span class="notification-time">{{ $notif['time'] }}</span>
                            </div>
                        </a>
                    @empty
                        <div class="p-4 text-center text-muted small">
                            <i class="bi bi-bell-slash d-block fs-4 mb-1 opacity-50"></i>
                            Belum ada aktivitas pengajuan terbaru.
                        </div>
                    @endforelse
                </div>
                <a href="{{ route('realisasi.index') }}" class="notification-footer">Lihat Semua Antrean</a>
            </div>
        </div>

        <!-- User Profile Dropdown -->
        <div class="dropdown">
            <button type="button" class="navbar-profile-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="navbar-profile-img d-flex align-items-center justify-content-center" style="background-color:#e9efef;color:#94a3b8;">
                    <i class="bi bi-person fs-5"></i>
                </div>
                <span class="navbar-profile-name d-none d-sm-inline">Admin Keuangan</span>
                <i class="bi bi-chevron-down navbar-profile-caret d-none d-sm-inline"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile">
                <li><h6 class="dropdown-header">Pengelola Keuangan BPS</h6></li>
                <li>
                    <a class="dropdown-item" href="{{ route('pegawai.dashboard') }}">
                        <i class="bi bi-arrow-left-right"></i> Mode Pegawai Tim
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
