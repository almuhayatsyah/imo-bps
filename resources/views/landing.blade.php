<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>IMO — Integrated Management Organization | BPS Kabupaten Nagan Raya</title>

    @include('layouts.partials.favicon')

    <!-- Core Stylesheets -->
    <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/imo-modules.css') }}">

    <style>
        .landing-hero {
            background: linear-gradient(135deg, #0B3B2D 0%, #06251C 100%) !important;
        }
        .landing-navbar.scrolled {
            background-color: rgba(11, 59, 45, 0.96) !important;
        }
        .hero-photo-frame {
            position: relative;
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.35);
            background-color: rgba(255, 255, 255, 0.05);
        }
        .hero-photo-frame img {
            width: 100%;
            height: 360px;
            object-fit: cover;
            display: block;
        }
        .hero-photo-caption {
            background: rgba(11, 59, 45, 0.92);
            backdrop-filter: blur(8px);
            padding: 1rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .team-finance-card {
            background-color: #ffffff;
            border-radius: 22px;
            padding: 1.75rem 1.5rem;
            height: 100%;
            border: 1px solid rgba(11, 59, 45, 0.08);
            box-shadow: 0 10px 30px rgba(11, 19, 15, 0.04);
            transition: all 0.25s ease;
            text-align: center;
        }
        .team-finance-card:hover {
            transform: translateY(-6px);
            border-color: #0B3B2D;
            box-shadow: 0 20px 45px rgba(11, 59, 45, 0.1);
        }
        .team-avatar-ring {
            width: 86px;
            height: 86px;
            border-radius: 50%;
            padding: 4px;
            background: linear-gradient(135deg, #0B3B2D, #B4F105);
            margin: 0 auto 1rem;
            position: relative;
        }
        .team-avatar-ring img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #ffffff;
            display: block;
        }
        .team-avatar-placeholder {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 3px solid #ffffff;
            background-color: #e9efef;
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
        }
        .dev-card {
            background-color: #ffffff;
            border-radius: 22px;
            padding: 2rem 1.65rem;
            height: 100%;
            border: 1.5px solid rgba(11, 59, 45, 0.1);
            box-shadow: 0 12px 32px rgba(11, 19, 15, 0.05);
            transition: all 0.28s ease;
            text-align: center;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .dev-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #0B3B2D 0%, #B4F105 100%);
        }
        .dev-card:hover {
            transform: translateY(-6px);
            border-color: #0B3B2D;
            box-shadow: 0 22px 48px rgba(11, 59, 45, 0.12);
        }
        .dev-role-icon-badge {
            position: absolute;
            bottom: -2px;
            right: -2px;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #0B3B2D;
            color: #B4F105;
            border: 2px solid #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.82rem;
        }
        .dev-role-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.32rem 0.9rem;
            border-radius: 50rem;
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            background-color: #0B3B2D;
            color: #B4F105;
            margin: 0 auto 0.85rem;
        }
        .dev-skill-tag {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 700;
            color: #0B3B2D;
            background-color: rgba(11, 59, 45, 0.07);
            border: 1px solid rgba(11, 59, 45, 0.12);
            padding: 0.22rem 0.65rem;
            border-radius: 50rem;
        }
        .team-role-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 50rem;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            background-color: rgba(11, 59, 45, 0.1);
            color: #0B3B2D;
            margin-bottom: 0.75rem;
        }
        .feature-icon {
            background-color: #0B3B2D !important;
        }
    </style>
</head>
<body class="landing-body">

    <!-- =========================================================
         NAVBAR
    ========================================================== -->
    <nav class="navbar navbar-expand-lg landing-navbar" id="landingNavbar">
        <div class="container">
            <a href="{{ route('home') }}" class="landing-brand">
                <x-app-logo />
                <x-brand-title />
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#landingNav" aria-controls="landingNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list"></i>
            </button>

            <div class="collapse navbar-collapse" id="landingNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link landing-nav-link" href="#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link landing-nav-link" href="#daftar-disetujui">Pengajuan Disetujui</a></li>
                    <li class="nav-item"><a class="nav-link landing-nav-link" href="#tentang-sistem">Tentang Sistem</a></li>
                    <li class="nav-item"><a class="nav-link landing-nav-link" href="#tim-keuangan">Tim Keuangan</a></li>
                    <li class="nav-item"><a class="nav-link landing-nav-link" href="#tim-developer">Tim Developer</a></li>
                    <li class="nav-item"><a class="nav-link landing-nav-link" href="#lokasi">Lokasi</a></li>
                </ul>
                <div class="d-flex gap-2 mt-3 mt-lg-0">
                    <a href="{{ route('login') }}" class="btn-lime">
                        <i class="bi bi-box-arrow-in-right"></i> Masuk ke Sistem (Login)
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- =========================================================
         HERO SECTION
    ========================================================== -->
    <section class="landing-hero" id="beranda">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="hero-badge">
                        <span>TA 2026</span> Portal Pengelolaan Anggaran Digital BPS
                    </div>
                    <h1 class="hero-title">
                        IMO — <span class="text-integrated">Integrated</span>
                        <span class="text-money">Management</span>
                        <span class="text-organization">Organization</span>
                        <span class="d-block text-white hero-title-sub">BPS Kabupaten Nagan Raya</span>
                    </h1>
                    <p class="hero-desc">
                        Sistem terpadu yang menyederhanakan pengelolaan anggaran POK menjadi alur pengajuan digital yang
                        <strong class="text-white">transparan, cepat, dan akuntabel</strong> — mulai dari pemetaan pagu tim kerja,
                        pengajuan dana tanpa kode rumit, verifikasi pencairan, hingga pelacakan SPJ secara real-time.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="{{ route('login') }}" class="btn-lime">
                            Masuk ke Sistem (Login) <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="#daftar-disetujui" class="btn-ghost-light">
                            <i class="bi bi-patch-check"></i> Cek Pengajuan Disetujui
                        </a>
                    </div>

                    <div class="hero-stats">
                        <div>
                            <div class="hero-stat-value">Rp 7,68 M</div>
                            <div class="hero-stat-label">Total Pagu POK TA 2026</div>
                        </div>
                        <div>
                            <div class="hero-stat-value">18</div>
                            <div class="hero-stat-label">Kegiatan Satuan Kerja</div>
                        </div>
                        <div>
                            <div class="hero-stat-value">589</div>
                            <div class="hero-stat-label">Item Detail Anggaran</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-photo-frame">
                        <img src="{{ asset('assets/images/POTO.jpeg') }}" alt="BPS Kabupaten Nagan Raya">
                        <div class="hero-photo-caption">
                            <div>
                                <div class="text-white fw-bold small">BPS Kabupaten Nagan Raya</div>
                                <div class="small" style="color: #b7d3c6;">Pengelolaan POK & Realisasi Terintegrasi</div>
                            </div>
                            <span class="badge rounded-pill px-3 py-2 fw-bold" style="background-color: var(--brand-lime); color: #0B3B2D;">
                                <i class="bi bi-shield-check me-1"></i> Akuntabel
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         TABEL PUBLIK: PENGAJUAN TERVERIFIKASI & DISETUJUI
         Pegawai dapat memantau status persetujuan tanpa perlu login
    ========================================================== -->
    <section class="landing-section" id="daftar-disetujui" style="padding: 4.5rem 0;">
        <div class="container">
            <div class="d-flex flex-column flex-lg-row align-items-lg-end justify-content-between gap-3 mb-4">
                <div>
                    <span class="section-eyebrow">
                        <i class="bi bi-patch-check-fill"></i> Papan Transparansi Publik
                    </span>
                    <h2 class="section-title mb-2">Daftar Pengajuan Terverifikasi &amp; Disetujui</h2>
                    <p class="section-desc mb-0">
                        Pegawai dan tim kerja dapat langsung memantau daftar pengajuan anggaran yang telah diverifikasi dan disetujui
                        oleh Tim Keuangan <strong>tanpa harus login terlebih dahulu</strong>.
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background-color: rgba(11,59,45,0.1); color: #0B3B2D;">
                        <i class="bi bi-check-circle-fill me-1 text-success"></i> {{ count($daftarTerverifikasi) }} Pengajuan Disetujui
                    </span>
                    <a href="{{ route('login') }}" class="btn-custom btn-custom-primary btn-custom-sm">
                        <i class="bi bi-box-arrow-in-right"></i> Login untuk Ajukan / Upload SPJ
                    </a>
                </div>
            </div>

            <div class="table-card-custom">
                <!-- Filter Toolbar Publik -->
                <div class="table-header-control">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <button type="button" class="btn-custom btn-custom-primary btn-custom-sm pub-status-btn" data-status="">Semua</button>
                        <button type="button" class="btn-custom btn-custom-light btn-custom-sm pub-status-btn" data-status="Disetujui — Siap Cair">Disetujui (Siap Cair)</button>
                        <button type="button" class="btn-custom btn-custom-light btn-custom-sm pub-status-btn" data-status="Dana Dicairkan">Dana Dicairkan</button>
                        <button type="button" class="btn-custom btn-custom-light btn-custom-sm pub-status-btn" data-status="Selesai">Selesai (SPJ)</button>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <select id="pubFilterTim" class="form-select-custom form-control-custom-sm" style="width: auto; min-width: 190px;">
                            <option value="">Semua Tim Kerja</option>
                            @foreach ($timFilterPublik as $t)
                                <option value="{{ $t }}">{{ $t }}</option>
                            @endforeach
                        </select>
                        <div class="table-search-box" style="min-width: 220px;">
                            <i class="bi bi-search table-search-icon"></i>
                            <input type="text" id="pubSearchVerif" class="table-search-input" placeholder="Cari kegiatan, kode, atau tim...">
                        </div>
                    </div>
                </div>

                <!-- Tabel Pengajuan Disetujui -->
                <div class="table-responsive">
                    <table class="table-custom" id="tablePublikVerifikasi">
                        <thead>
                            <tr>
                                <th>Kode &amp; Tanggal</th>
                                <th>Tim Kerja &amp; PIC</th>
                                <th>Nama Kegiatan</th>
                                <th>Nominal Disetujui</th>
                                <th>Verifikator</th>
                                <th>Status Verifikasi</th>
                                <th class="text-end">Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($daftarTerverifikasi as $item)
                                <tr data-tim="{{ $item['tim'] }}"
                                    data-status="{{ $item['status'] }}"
                                    data-search="{{ strtolower($item['kode'] . ' ' . $item['tim'] . ' ' . $item['pengaju'] . ' ' . $item['kegiatan'] . ' ' . $item['status']) }}"
                                    data-json='@json($item)'>
                                    <td>
                                        <div class="table-order-id">{{ $item['kode'] }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">
                                            <i class="bi bi-calendar-check me-1"></i>{{ $item['tgl_disetujui'] }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="table-user-cell">
                                            <div class="table-user-avatar d-flex align-items-center justify-content-center" style="background-color:#e9efef;color:#94a3b8;">
                                                <i class="bi bi-person fs-5"></i>
                                            </div>
                                            <div>
                                                <div class="table-user-name">{{ $item['tim'] }}</div>
                                                <div class="table-user-sub">{{ $item['pengaju'] }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="white-space: normal; min-width: 240px;">
                                        <div class="fw-bold small text-dark">{{ $item['kegiatan'] }}</div>
                                    </td>
                                    <td class="table-amount">Rp {{ number_format($item['nominal'], 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge-pic mapped">
                                            <i class="bi bi-shield-check"></i> {{ $item['verifikator'] }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge-table {{ $item['badge'] }}">{{ $item['status'] }}</span>
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="btn-custom btn-custom-light btn-custom-sm btn-pub-detail">
                                            <i class="bi bi-eye"></i> Lihat Status
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div id="pubEmptyState" class="text-center py-5 d-none">
                    <i class="bi bi-search empty-state-icon d-block mb-2"></i>
                    <h6 class="fw-bold">Data tidak ditemukan</h6>
                    <p class="small text-muted mb-0">Coba ubah filter tim kerja, status, atau kata kunci pencarian.</p>
                </div>

                <div class="table-footer-control">
                    <span class="table-pagination-info">
                        Menampilkan <strong id="pubVisibleCount">{{ count($daftarTerverifikasi) }}</strong> dari {{ count($daftarTerverifikasi) }} pengajuan terverifikasi
                    </span>
                    <span class="small text-muted">
                        <i class="bi bi-lock me-1"></i> Kode MAK &amp; dokumen internal hanya dapat diakses setelah login
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Detail Status Pengajuan Publik -->
    <div class="modal fade" id="modalPublikDetail" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-imo">
                <div class="modal-header modal-header-dark">
                    <div>
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-patch-check-fill me-2 text-lime"></i>Detail Verifikasi Pengajuan
                        </h5>
                        <div class="small" style="color: #b7d3c6;" id="pubModalKode">-</div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <div class="small text-muted">Nama Kegiatan</div>
                        <div class="fw-bold fs-6 text-dark" id="pubModalKegiatan">-</div>
                    </div>
                    <div class="row g-3 mb-3 p-3 rounded-3" style="background:#f8faf9;border:1px solid var(--border-light);">
                        <div class="col-6">
                            <div class="small text-muted">Tim Kerja / PIC</div>
                            <div class="fw-bold small text-dark" id="pubModalTim">-</div>
                        </div>
                        <div class="col-6">
                            <div class="small text-muted">Nominal Disetujui</div>
                            <div class="fw-bold small" style="color:#0B3B2D;" id="pubModalNominal">-</div>
                        </div>
                        <div class="col-6">
                            <div class="small text-muted">Tanggal Disetujui</div>
                            <div class="fw-semibold small text-dark" id="pubModalTanggal">-</div>
                        </div>
                        <div class="col-6">
                            <div class="small text-muted">Status Terkini</div>
                            <div id="pubModalStatus">-</div>
                        </div>
                    </div>
                    <div class="alert-custom alert-custom-primary mb-0">
                        <i class="bi bi-info-circle-fill alert-custom-icon"></i>
                        <div class="alert-custom-content small" id="pubModalKeterangan">-</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Tutup</button>
                    <a href="{{ route('login') }}" class="btn-custom btn-custom-primary">
                        <i class="bi bi-box-arrow-in-right"></i> Masuk ke Portal Tim
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- =========================================================
         TENTANG SISTEM & TUJUAN (4 KARTU KEUNGGULAN)
    ========================================================== -->
    <section class="landing-section bg-white" id="tentang-sistem">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-eyebrow"><i class="bi bi-stars"></i> Tentang Sistem & Tujuan</span>
                <h2 class="section-title">Satu Platform untuk Seluruh Siklus Anggaran POK</h2>
                <p class="section-desc mx-auto">
                    Dirancang khusus untuk menjembatani kebutuhan tim teknis lapangan dan ketelitian tata kelola
                    tim keuangan BPS Kabupaten Nagan Raya.
                </p>
            </div>

            <div class="row g-4">
                @foreach ($keunggulan as $item)
                    <div class="col-md-6 col-lg-3">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi {{ $item['icon'] }}"></i>
                            </div>
                            <h3 class="feature-title">{{ $item['title'] }}</h3>
                            <p class="feature-desc">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- =========================================================
         PROFIL TIM KEUANGAN BPS KABUPATEN NAGAN RAYA
    ========================================================== -->
    <section class="landing-section" id="tim-keuangan">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-eyebrow"><i class="bi bi-people-fill"></i> Struktur Pengelola</span>
                <h2 class="section-title">Profil Tim Keuangan BPS Kabupaten Nagan Raya</h2>
                <p class="section-desc mx-auto">
                    Didukung oleh pengelola keuangan profesional yang memastikan setiap tahapan pencairan dan
                    pertanggungjawaban anggaran berjalan tepat waktu dan sesuai regulasi APBN.
                </p>
            </div>

            <div class="row g-4 justify-content-center">
                @foreach ($timKeuangan as $person)
                    <div class="col-sm-6 col-md-5 col-lg-4">
                        <div class="team-finance-card">
                            <div class="team-avatar-ring">
                                @if (!empty($person['foto']))
                                    <img src="{{ asset($person['foto']) }}" alt="{{ $person['nama'] }}">
                                @else
                                    <div class="team-avatar-placeholder" aria-label="Foto belum tersedia">
                                        <i class="bi bi-person"></i>
                                    </div>
                                @endif
                            </div>
                            <span class="team-role-badge">{{ $person['peran'] }}</span>
                            <h5 class="fw-bold mb-1" style="font-size: 1.02rem; color: var(--text-main);">{{ $person['nama'] }}</h5>
                            <div class="small fw-semibold mb-2" style="color: #0B3B2D;">{{ $person['jabatan'] }}</div>
                            <p class="small text-muted mb-0" style="line-height: 1.6;">{{ $person['deskripsi'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- =========================================================
         PROFIL TIM DEVELOPER MAGANG HUB (3 CARD)
    ========================================================== -->
    <section class="landing-section bg-white" id="tim-developer">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-eyebrow"><i class="bi bi-code-square"></i> Tim Pengembang Sistem</span>
                <h2 class="section-title">Profil Tim Developer MagangHub</h2>
                <p class="section-desc mx-auto">
                    Dikembangkan oleh Tim Pranata Komputer MagangHub BPS Kabupaten Nagan Raya untuk menghadirkan
                    transformasi digital tata kelola anggaran yang modern, cepat, dan terintegrasi.
                </p>
            </div>

            <div class="row g-4 justify-content-center">
                @foreach ($timDeveloper as $dev)
                    <div class="col-md-6 col-lg-4">
                        <div class="dev-card">
                            <div class="team-avatar-ring">
                                @if (!empty($dev['foto']))
                                    <img src="{{ asset($dev['foto']) }}" alt="{{ $dev['nama'] }}">
                                @else
                                    <div class="team-avatar-placeholder" aria-label="Foto belum tersedia">
                                        <i class="bi bi-person"></i>
                                    </div>
                                @endif
                                <span class="dev-role-icon-badge" title="{{ $dev['peran'] }}">
                                    <i class="bi {{ $dev['icon'] }}"></i>
                                </span>
                            </div>

                            <span class="dev-role-pill">
                                <span>{{ $dev['urutan'] }}</span> &bull; <span>{{ $dev['peran'] }}</span>
                            </span>

                            <h5 class="fw-bold mb-1" style="font-size: 1.08rem; color: var(--text-main);">{{ $dev['nama'] }}</h5>
                            <div class="small fw-semibold mb-3" style="color: #0B3B2D;">{{ $dev['divisi'] }}</div>

                            <p class="small text-muted mb-4" style="line-height: 1.65;">{{ $dev['deskripsi'] }}</p>

                            <div class="d-flex flex-wrap justify-content-center gap-2 mt-auto">
                                @foreach ($dev['keahlian'] as $skill)
                                    <span class="dev-skill-tag">{{ $skill }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- =========================================================
         CTA BAND
    ========================================================== -->
    <section class="landing-section pt-0">
        <div class="container">
            <div class="landing-cta" style="background: linear-gradient(135deg, #0B3B2D 0%, #072A20 100%);">
                <h2>Siap Mengelola Anggaran Lebih Cepat & Tertib?</h2>
                <p>
                    Masuk menggunakan akun Admin Keuangan maupun Pegawai Tim Teknis untuk mengakses dashboard
                    monitoring POK, pengajuan dana, serta verifikasi SPJ.
                </p>
                <div class="d-flex justify-content-center gap-3 flex-wrap position-relative">
                    <a href="{{ route('login') }}" class="btn-lime">
                        Masuk ke Sistem (Login) <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         LOKASI & KONTAK BPS NAGAN RAYA
    ========================================================== -->
    <section class="about-section" id="lokasi">
        <div class="about-container">
            <div class="about-map-column">
                <div class="about-label" style="color: #0B3B2D;">
                    <i class="bi bi-geo-alt-fill me-1"></i> LOKASI KANTOR
                </div>
                <div class="map-container">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3979.441501442072!2d96.3198743739639!3d4.1332089463178745!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x303ecf003d3d4bb5%3A0xa2bcc4046d75f29a!2sBPS%20Nagan%20Raya!5e0!3m2!1sid!2sid!4v1794296062472!5m2!1sid!2sid"
                        loading="lazy"
                        allowfullscreen=""
                        referrerpolicy="strict-origin-when-cross-origin">
                    </iframe>
                </div>
            </div>

            <div class="about-text-column">
                <span class="section-eyebrow"><i class="bi bi-building"></i> Satuan Kerja</span>
                <h2 style="color: #0B3B2D;">BADAN PUSAT STATISTIK KABUPATEN NAGAN RAYA</h2>
                <p class="mb-3">
                    Jl. Paduka yang Mulia Presiden Soekarno - Suka Makmue,
                    Gampong Alue Ie Mameh, Kecamatan Kuala,
                    Kabupaten Nagan Raya, Provinsi Aceh. Kode Pos 23661.
                </p>
                <div class="d-flex flex-column gap-2 small text-muted">
                    <div><i class="bi bi-globe me-2" style="color: #0B3B2D;"></i> naganrayakab.bps.go.id</div>
                    <div><i class="bi bi-envelope me-2" style="color: #0B3B2D;"></i> bps1115@bps.go.id</div>
                    <div><i class="bi bi-clock me-2" style="color: #0B3B2D;"></i> Senin – Jumat, 08.00 – 16.00 WIB</div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         FOOTER
    ========================================================== -->
    <footer class="landing-footer">
        <div class="footer-top">
            <div class="footer-about">
                <h3 style="color: #0B3B2D;">IMO — INTEGRATED MANAGEMENT ORGANIZATION</h3>
                <p>
                    Sistem informasi pengelolaan anggaran POK, pengajuan kegiatan, realisasi pencairan, dan
                    pertanggungjawaban SPJ di lingkungan Badan Pusat Statistik Kabupaten Nagan Raya.
                </p>
            </div>

            <div class="footer-social">
                <h4 style="color: #0B3B2D;">Ikuti Kami</h4>
                <div class="social-list">
                    <a href="https://www.instagram.com/bpskabnaganraya" target="_blank" rel="noopener noreferrer" class="sosial-icon instagram" aria-label="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="https://naganrayakab.bps.go.id/" target="_blank" rel="noopener noreferrer" class="sosial-icon website" aria-label="Website BPS Nagan Raya">
                        <i class="bi bi-globe"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="footer-logo">
                <img src="{{ asset('assets/images/logo-sm.png') }}" alt="Logo IMO BPS">
                <span>IMO BPS Nagan Raya</span>
            </div>

            <span class="footer-copyright">
                &copy; {{ date('Y') }} BPS Kabupaten Nagan Raya. All rights reserved.
                <br>              
                <a href="https://www.instagram.com/maganghub.bpsnaganraya" style="color: #0B3B2D;" target="_blank">Developer By Pranata Komputer Maganghub</a>
            </span>

            <div class="footer-links">
                <a href="#beranda">Beranda</a>
                <a href="#tentang-sistem">Tentang</a>
                <a href="{{ route('login') }}">Login</a>
            </div>
        </div>
    </footer>

    <!-- Core Scripts -->
    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const navbar = document.getElementById('landingNavbar');
            const toggleScrolled = () => navbar.classList.toggle('scrolled', window.scrollY > 20);
            toggleScrolled();
            window.addEventListener('scroll', toggleScrolled);

            document.querySelectorAll('#landingNav .nav-link').forEach(function (link) {
                link.addEventListener('click', function () {
                    const collapse = bootstrap.Collapse.getInstance(document.getElementById('landingNav'));
                    if (collapse) collapse.hide();
                });
            });

            // Filter & Detail Tabel Publik Pengajuan Disetujui
            const pubTbody = document.querySelector('#tablePublikVerifikasi tbody');
            const pubFilterTim = document.getElementById('pubFilterTim');
            const pubSearch = document.getElementById('pubSearchVerif');
            const pubStatusBtns = document.querySelectorAll('.pub-status-btn');
            const pubVisibleCount = document.getElementById('pubVisibleCount');
            const pubEmptyState = document.getElementById('pubEmptyState');
            let pubActiveStatus = '';

            function applyPubFilter() {
                if (!pubTbody) return;
                const timVal = pubFilterTim.value;
                const qVal = pubSearch.value.trim().toLowerCase();
                let visible = 0;

                pubTbody.querySelectorAll('tr').forEach(row => {
                    const matchStatus = !pubActiveStatus || row.dataset.status === pubActiveStatus;
                    const matchTim = !timVal || row.dataset.tim === timVal;
                    const matchQ = !qVal || row.dataset.search.includes(qVal);
                    const show = matchStatus && matchTim && matchQ;
                    row.classList.toggle('d-none', !show);
                    if (show) visible++;
                });

                pubVisibleCount.textContent = visible;
                pubEmptyState.classList.toggle('d-none', visible > 0);
            }

            pubStatusBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    pubStatusBtns.forEach(b => {
                        b.classList.remove('btn-custom-primary');
                        b.classList.add('btn-custom-light');
                    });
                    this.classList.remove('btn-custom-light');
                    this.classList.add('btn-custom-primary');
                    pubActiveStatus = this.dataset.status;
                    applyPubFilter();
                });
            });

            if (pubFilterTim) pubFilterTim.addEventListener('change', applyPubFilter);
            if (pubSearch) pubSearch.addEventListener('input', applyPubFilter);

            if (pubTbody) {
                pubTbody.addEventListener('click', function (e) {
                    const btn = e.target.closest('.btn-pub-detail');
                    if (!btn) return;
                    const data = JSON.parse(btn.closest('tr').dataset.json);
                    document.getElementById('pubModalKode').textContent = `${data.kode} • Diverifikasi oleh ${data.verifikator}`;
                    document.getElementById('pubModalKegiatan').textContent = data.kegiatan;
                    document.getElementById('pubModalTim').textContent = `${data.tim} (${data.pengaju})`;
                    document.getElementById('pubModalNominal').textContent = 'Rp ' + Number(data.nominal).toLocaleString('id-ID');
                    document.getElementById('pubModalTanggal').textContent = data.tgl_disetujui;
                    document.getElementById('pubModalStatus').innerHTML = `<span class="badge-table ${data.badge}">${data.status}</span>`;
                    document.getElementById('pubModalKeterangan').textContent = data.keterangan;

                    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPublikDetail')).show();
                });
            }
        });
    </script>
</body>
</html>
