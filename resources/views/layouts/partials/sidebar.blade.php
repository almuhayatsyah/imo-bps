<aside class="sidebar-wrapper">
    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <x-app-logo />
        <x-brand-title />
    </a>

    <!-- Main Menu Section -->
    <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Menu Utama</div>
        <ul class="sidebar-menu-list">
            <li class="sidebar-menu-item">
                <a href="{{ route('dashboard') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>

 <!-- DOKUMEN ANGGARAN -->
<li class="sidebar-menu-item">
    <a href="#submenuDokumen"
       data-bs-toggle="collapse"
       role="button"
       aria-expanded="false"
       aria-controls="submenuDokumen"
       class="sidebar-menu-link">

        <i class="bi bi-folder2-open"></i>
        <span>Anggaran</span>
        <i class="bi bi-chevron-down dropdown-caret"></i>
    </a>

    <div class="collapse" id="submenuDokumen">
        <ul class="sidebar-submenu">
            <li><a href="#" class="sidebar-submenu-link">Lihat Anggaran</a></li>
            <li><a href="#" class="sidebar-submenu-link">Pengajuan Revisi</a></li>
        </ul>
    </div>
</li>


<!-- REALISASI ANGGARAN -->
<li class="sidebar-menu-item">
    <a href="#submenuRealisasi"
       data-bs-toggle="collapse"
       role="button"
       aria-expanded="false"
       aria-controls="submenuRealisasi"
       class="sidebar-menu-link">

        <i class="bi bi-folder2-open"></i>
        <span>Realisasi Anggaran</span>
        <i class="bi bi-chevron-down dropdown-caret"></i>
    </a>

    <div class="collapse" id="submenuRealisasi">
        <ul class="sidebar-submenu">
            <li><a href="#" class="sidebar-submenu-link">Input Realisasi</a></li>
            <li><a href="#" class="sidebar-submenu-link">Data Kegiatan</a></li>
            <li><a href="#" class="sidebar-submenu-link">Unit Kerja</a></li>
        </ul>
    </div>
</li>


<!-- ALOKASI ANGGARAN -->
<li class="sidebar-menu-item">
    <a href="#submenuAlokasi"
       data-bs-toggle="collapse"
       role="button"
       aria-expanded="false"
       aria-controls="submenuAlokasi"
       class="sidebar-menu-link">

        <i class="bi bi-folder2-open"></i>
        <span>SPJ</span>
        <i class="bi bi-chevron-down dropdown-caret"></i>
    </a>

    <div class="collapse" id="submenuAlokasi">
        <ul class="sidebar-submenu">
            <li><a href="#" class="sidebar-submenu-link">Pemeriksaan Revisi</a></li>
            <li><a href="#" class="sidebar-submenu-link">Ubah Status SPJ</a></li>
        </ul>
    </div>
</li>
                    </ul>
                </div>
            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link">
                    <i class="bi bi-bar-chart-line"></i>
                    <span>Alokasi Anggaran</span>
                </a>
            </li>
             <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link">
                    <i class="bi bi-bar-chart-line"></i>
                    <span>Persetujuan Alokasi</span>
                </a>
            </li>

        </ul>
    </div>

    <!-- Settings / System Section -->
    <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Pengaturan</div>
        <ul class="sidebar-menu-list">
            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link">
                    <i class="bi bi-people"></i>
                    <span>Manajemen User</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link">
                    <i class="bi bi-gear"></i>
                    <span>Pengaturan Sistem</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="{{ route('login') }}" class="sidebar-menu-link">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Halaman Login</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Bottom User Profile Card -->
    <div class="sidebar-profile">
        <img src="{{ asset('assets/images/avatar.png') }}" alt="User Avatar" class="sidebar-profile-img">
        <div class="sidebar-profile-info">
            <div class="sidebar-profile-name">{{ auth()->user()->name ?? 'Administrator' }}</div>
            <div class="sidebar-profile-email">{{ auth()->user()->email ?? 'admin@bps.go.id' }}</div>
        </div>
    </div>
</aside>

