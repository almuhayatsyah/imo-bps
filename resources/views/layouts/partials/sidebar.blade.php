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

            <!-- ANGGARAN -->
            @php $anggaranActive = request()->routeIs('anggaran.*'); @endphp
            <li class="sidebar-menu-item">
                <a href="#submenuDokumen"
                   data-bs-toggle="collapse"
                   role="button"
                   aria-expanded="{{ $anggaranActive ? 'true' : 'false' }}"
                   aria-controls="submenuDokumen"
                   class="sidebar-menu-link {{ $anggaranActive ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i>
                    <span>Anggaran</span>
                    <i class="bi bi-chevron-down dropdown-caret"></i>
                </a>

                <div class="collapse {{ $anggaranActive ? 'show' : '' }}" id="submenuDokumen">
                    <ul class="sidebar-submenu">
                        <li>
                            <a href="{{ route('anggaran.index') }}" class="sidebar-submenu-link {{ request()->routeIs('anggaran.index') ? 'text-white fw-bold' : '' }}">
                                Lihat Anggaran (POK)
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('anggaran.mapping.index') }}" class="sidebar-submenu-link {{ request()->routeIs('anggaran.mapping.*') ? 'text-white fw-bold' : '' }}">
                                Mapping Tim PIC
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- REALISASI ANGGARAN -->
            @php $realisasiActive = request()->routeIs('realisasi.*'); @endphp
            <li class="sidebar-menu-item">
                <a href="#submenuRealisasi"
                   data-bs-toggle="collapse"
                   role="button"
                   aria-expanded="{{ $realisasiActive ? 'true' : 'false' }}"
                   aria-controls="submenuRealisasi"
                   class="sidebar-menu-link {{ $realisasiActive ? 'active' : '' }}">
                    <i class="bi bi-cash-coin"></i>
                    <span>Realisasi Anggaran</span>
                    @if (($navAntreanCount ?? 0) > 0)
                        <span class="sidebar-menu-badge">{{ $navAntreanCount }}</span>
                    @endif
                </a>

                <div class="collapse {{ $realisasiActive ? 'show' : '' }}" id="submenuRealisasi">
                    <ul class="sidebar-submenu">
                        <li>
                            <a href="{{ route('realisasi.index') }}" class="sidebar-submenu-link {{ request()->routeIs('realisasi.index') ? 'text-white fw-bold' : '' }}">
                                Verifikasi &amp; Pencairan
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- SPJ -->
            @php $spjActive = request()->routeIs('spj.*'); @endphp
            <li class="sidebar-menu-item">
                <a href="#submenuAlokasi"
                   data-bs-toggle="collapse"
                   role="button"
                   aria-expanded="{{ $spjActive ? 'true' : 'false' }}"
                   aria-controls="submenuAlokasi"
                   class="sidebar-menu-link {{ $spjActive ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-check"></i>
                    <span>SPJ</span>
                    <i class="bi bi-chevron-down dropdown-caret"></i>
                </a>

                <div class="collapse {{ $spjActive ? 'show' : '' }}" id="submenuAlokasi">
                    <ul class="sidebar-submenu">
                        <li>
                            <a href="{{ route('spj.index') }}" class="sidebar-submenu-link {{ request()->routeIs('spj.index') ? 'text-white fw-bold' : '' }}">
                                Verifikasi SPJ
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
        </ul>
    </div>

    <!-- Navigation & Switch Role Section -->
    <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Akses &amp; Portal</div>
        <ul class="sidebar-menu-list">
            <li class="sidebar-menu-item">
                <a href="{{ route('pegawai.dashboard') }}" class="sidebar-menu-link">
                    <i class="bi bi-person-badge"></i>
                    <span>Portal Pegawai Tim</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="{{ route('home') }}" class="sidebar-menu-link">
                    <i class="bi bi-house-door"></i>
                    <span>Landing Page</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="{{ route('login') }}" class="sidebar-menu-link">
                    <i class="bi bi-box-arrow-in-right"></i>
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
            <div class="sidebar-profile-name">Admin Keuangan</div>
            <div class="sidebar-profile-email">BPS Kab. Nagan Raya</div>
        </div>
    </div>
</aside>
