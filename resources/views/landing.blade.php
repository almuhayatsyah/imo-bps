<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>IMO — Integrated Money Organization | BPS Kabupaten Nagan Raya</title>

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
        /* Card khusus Project Manager (posisi atas) */
        .dev-card-pm {
            border: 2px solid #0B3B2D;
            background: linear-gradient(180deg, #f8fcf9 0%, #ffffff 45%);
            box-shadow: 0 18px 42px rgba(11, 59, 45, 0.1);
        }
        .dev-card-pm::before {
            height: 6px;
            background: linear-gradient(90deg, #0B3B2D 0%, #B4F105 50%, #0B3B2D 100%);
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
        .queue-tabs { display:flex; gap:.5rem; flex-wrap:wrap; }
        .queue-tab {
            border:1.5px solid rgba(11,59,45,.15); background:#fff; color:#0B3B2D;
            font-weight:700; font-size:.85rem; padding:.55rem 1.1rem; border-radius:50rem;
            display:inline-flex; align-items:center; gap:.5rem; cursor:pointer; transition:all .2s ease;
        }
        .queue-tab:hover { border-color:#0B3B2D; }
        .queue-tab.active { background:#0B3B2D; color:#fff; border-color:#0B3B2D; }
        .queue-tab .qt-count {
            min-width:24px; height:24px; padding:0 .45rem; border-radius:50rem; font-size:.75rem; font-weight:800;
            display:inline-flex; align-items:center; justify-content:center;
            background:rgba(11,59,45,.1); color:#0B3B2D;
        }
        .queue-tab.active .qt-count { background:#B4F105; color:#0B3B2D; }
        .queue-tab.tab-pending .qt-count { background:#ffedd5; color:#c2410c; }
        .queue-tab.tab-pending.active { background:#c2410c; border-color:#c2410c; }
        .queue-tab.tab-pending.active .qt-count { background:#fff; color:#c2410c; }

        .queue-number {
            width:46px; height:46px; border-radius:14px; background:#0B3B2D; color:#B4F105;
            font-weight:800; font-size:1rem; display:inline-flex; align-items:center; justify-content:center;
            letter-spacing:-.02em;
        }
        .queue-number.is-first { background:#B4F105; color:#0B3B2D; box-shadow:0 0 0 4px rgba(180,241,5,.28); }
        .queue-number.is-muted { background:#f1f5f9; color:#94a3b8; }
        .queue-rev-tag {
            display:inline-block; font-size:.68rem; font-weight:800; padding:.12rem .45rem; border-radius:6px;
            background:#fff7ed; color:#c2410c; border:1px solid #fed7aa; margin-left:.35rem; vertical-align:middle;
        }
        .mini-steps { display:flex; align-items:center; gap:.3rem; }
        .mini-step { width:26px; height:26px; border-radius:50%; background:#f1f5f9; border:2px solid #cbd5e1;
            color:#94a3b8; font-size:.68rem; font-weight:800; display:inline-flex; align-items:center; justify-content:center; }
        .mini-step.done { background:#0B3B2D; border-color:#0B3B2D; color:#B4F105; }
        .mini-step.current { background:#B4F105; border-color:#0B3B2D; color:#0B3B2D; box-shadow:0 0 0 3px rgba(180,241,5,.3); }
        .mini-step.stuck { background:#fff7ed; border-color:#ea580c; color:#ea580c; }
        .mini-step-line { width:12px; height:2px; background:#cbd5e1; }
        .mini-step-line.done { background:#0B3B2D; }
        .queue-legend { display:flex; gap:1rem; flex-wrap:wrap; font-size:.78rem; color:#64748b; font-weight:600; }
        .queue-legend span { display:inline-flex; align-items:center; gap:.4rem; }
        .action-owner-badge { display:inline-flex; align-items:center; gap:.4rem; padding:.3rem .75rem; border-radius:50rem;
            font-size:.75rem; font-weight:800; }
        .action-owner-badge.owner-tim { background:#fee2e2; color:#b91c1c; }
        .action-owner-badge.owner-admin { background:#e0f2fe; color:#0369a1; }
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
                    <li class="nav-item"><a class="nav-link landing-nav-link" href="#daftar-disetujui">Antrian Pengajuan</a></li>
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
                        <span class="text-money">Money  </span>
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
                            <i class="bi bi-list-ol"></i> Cek Antrian Pengajuan
                        </a>
                    </div>

                    <div class="hero-stats">
                        <div>
                            <div class="hero-stat-value">Rp {{ number_format(($heroStats['total_pagu'] ?? 0) / 1000000000, 2, ',', '.') }} M</div>
                            <div class="hero-stat-label">Total Pagu POK TA 2026</div>
                        </div>
                        <div>
                            <div class="hero-stat-value">{{ $heroStats['total_kegiatan'] ?? 0 }}</div>
                            <div class="hero-stat-label">Kegiatan Satuan Kerja</div>
                        </div>
                        <div>
                            <div class="hero-stat-value">{{ $heroStats['total_item'] ?? 0 }}</div>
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
         PAPAN ANTRIAN PENGAJUAN DANA (PUBLIK - TANPA LOGIN)
         Tab: Antrian Aktif | Pending (Perlu Aksi) | Sudah Cair
    ========================================================== -->
    <section class="landing-section" id="daftar-disetujui" style="padding: 4.5rem 0;">
        <div class="container">
            <div class="d-flex flex-column flex-lg-row align-items-lg-end justify-content-between gap-3 mb-4">
                <div>
                    <span class="section-eyebrow">
                        <i class="bi bi-list-ol"></i> Antrian Pengajuan Dana
                    </span>
                    <h2 class="section-title mb-2">Pantau Antrian Pengajuan Tim Anda</h2>
                    <p class="section-desc mb-0">
                        Setiap pengajuan mendapat <strong>nomor antrian</strong> berdasarkan waktu masuk. Berkas yang perlu perbaikan
                        <strong>keluar sementara</strong> dari antrian agar tidak menghambat tim lain &mdash; semua bisa dipantau
                        <strong>tanpa login</strong>.
                    </p>
                </div>
                <a href="{{ route('login') }}" class="btn-custom btn-custom-primary btn-custom-sm align-self-lg-end">
                    <i class="bi bi-box-arrow-in-right"></i> Login untuk Ajukan / Upload SPJ
                </a>
            </div>

            <!-- Ringkasan Cepat -->
            @php $sedangDiproses = collect($antrianAktif)->first(); @endphp
            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-3">
                    <div class="card card-stat mb-0 p-3">
                        <div class="stat-label mb-1">Sedang Dilayani</div>
                        <div class="fw-bold fs-5" style="color:#0B3B2D;">
                            {{ $sedangDiproses ? '#' . str_pad($sedangDiproses['no'], 2, '0', STR_PAD_LEFT) : '-' }}
                        </div>
                        <div class="small text-muted text-truncate">{{ $sedangDiproses['tim'] ?? 'Tidak ada antrian' }}</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card card-stat mb-0 p-3">
                        <div class="stat-label mb-1">Antrian Aktif</div>
                        <div class="fw-bold fs-5" style="color:#0B3B2D;">{{ count($antrianAktif) }} Berkas</div>
                        <div class="small text-muted">Menunggu giliran verifikasi</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card card-stat mb-0 p-3">
                        <div class="stat-label mb-1">Pending (Perlu Aksi)</div>
                        <div class="fw-bold fs-5" style="color:#c2410c;">{{ count($antrianPending) }} Berkas</div>
                        <div class="small text-muted">Keluar dari antrian sementara</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card card-stat mb-0 p-3">
                        <div class="stat-label mb-1">Sudah Cair Bulan Ini</div>
                        <div class="fw-bold fs-5 text-success">{{ count($antrianSelesai) }} Berkas</div>
                        <div class="small text-muted">Dana telah ditransfer</div>
                    </div>
                </div>
            </div>

            <div class="table-card-custom">
                <!-- Tab + Filter -->
                <div class="table-header-control">
                    <div class="queue-tabs" role="tablist">
                        <button type="button" class="queue-tab active" data-tab="aktif">
                            <i class="bi bi-hourglass-split"></i> Antrian Aktif <span class="qt-count">{{ count($antrianAktif) }}</span>
                        </button>
                        <button type="button" class="queue-tab tab-pending" data-tab="pending">
                            <i class="bi bi-exclamation-circle"></i> Pending / Perlu Aksi <span class="qt-count">{{ count($antrianPending) }}</span>
                        </button>
                        <button type="button" class="queue-tab" data-tab="selesai">
                            <i class="bi bi-check-circle"></i> Sudah Cair <span class="qt-count">{{ count($antrianSelesai) }}</span>
                        </button>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <select id="pubFilterTim" class="form-select-custom form-control-custom-sm" style="width:auto;min-width:190px;">
                            <option value="">Semua Tim Kerja</option>
                            @foreach ($timFilterPublik as $t)
                                <option value="{{ $t }}">{{ $t }}</option>
                            @endforeach
                        </select>
                        <div class="table-search-box" style="min-width:220px;">
                            <i class="bi bi-search table-search-icon"></i>
                            <input type="text" id="pubSearchVerif" class="table-search-input" placeholder="Cari kode, tim, atau kegiatan...">
                        </div>
                    </div>
                </div>

                <!-- ================= TAB 1: ANTRIAN AKTIF ================= -->
                <div class="queue-pane" data-pane="aktif">
                    <div class="px-3 pt-3 pb-1 queue-legend">
                        <span><span class="mini-step done" style="width:18px;height:18px;"></span> Tahap selesai</span>
                        <span><span class="mini-step current" style="width:18px;height:18px;"></span> Sedang diproses</span>
                        <span><span class="queue-rev-tag" style="margin:0;">-R1</span> Berkas hasil perbaikan (lanjut dari tahap terakhir)</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>No. Antrian</th>
                                    <th>Tim &amp; Kegiatan</th>
                                    <th>Nominal</th>
                                    <th>Posisi Tahap</th>
                                    <th>Status Saat Ini</th>
                                    <th class="text-end">Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($antrianAktif as $q)
                                    <tr data-tim="{{ $q['tim'] }}"
                                        data-search="{{ strtolower($q['kode'] . ' ' . $q['tim'] . ' ' . $q['kegiatan'] . ' ' . $q['tahap_label']) }}"
                                        data-json="{{ json_encode($q + ['jenis' => 'aktif']) }}">
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="queue-number {{ $loop->first ? 'is-first' : '' }}">{{ str_pad($q['no'], 2, '0', STR_PAD_LEFT) }}</span>
                                                @if ($q['revisi'] > 0)
                                                    <span class="queue-rev-tag">-R{{ $q['revisi'] }}</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td style="white-space:normal;min-width:260px;">
                                            <div class="fw-bold small text-dark">{{ $q['kegiatan'] }}</div>
                                            <div class="text-muted" style="font-size:.75rem;">
                                                <span class="mak-code" style="font-size:.7rem;">{{ $q['kode'] }}</span> &bull; {{ $q['tim'] }}
                                            </div>
                                        </td>
                                        <td class="table-amount">Rp {{ number_format($q['nominal'], 0, ',', '.') }}</td>
                                        <td>
                                            <div class="mini-steps" title="{{ $q['tahap_label'] }}">
                                                @for ($s = 1; $s <= 4; $s++)
                                                    <span class="mini-step {{ $s < $q['tahap'] ? 'done' : ($s === $q['tahap'] ? 'current' : '') }}">{{ $s }}</span>
                                                    @if ($s < 4)<span class="mini-step-line {{ $s < $q['tahap'] ? 'done' : '' }}"></span>@endif
                                                @endfor
                                            </div>
                                            <div class="small fw-semibold mt-1" style="color:#0B3B2D;">{{ $q['tahap_label'] }}</div>
                                        </td>
                                        <td>
                                            @if ($loop->first)
                                                <span class="badge-table success">Sedang Dilayani</span>
                                            @else
                                                <span class="badge-table pending">Menunggu Giliran</span>
                                            @endif
                                            <div class="text-muted mt-1" style="font-size:.72rem;"><i class="bi bi-clock me-1"></i>Masuk {{ $q['tgl_masuk'] }}</div>
                                        </td>
                                        <td class="text-end">
                                            <button type="button" class="btn-custom btn-custom-light btn-custom-sm btn-pub-detail">
                                                <i class="bi bi-eye"></i> Lihat
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ================= TAB 2: PENDING / PERLU AKSI ================= -->
                <div class="queue-pane d-none" data-pane="pending">
                    <div class="px-3 pt-3 pb-1">
                        <div class="alert-custom alert-custom-warning mb-0">
                            <i class="bi bi-info-circle-fill alert-custom-icon"></i>
                            <div class="alert-custom-content small">
                                Berkas di sini <strong>sudah keluar dari antrian</strong> sementara. Setelah diperbaiki dan dikonfirmasi admin,
                                berkas <strong>kembali ke tahap terakhirnya</strong> dengan tanda <span class="queue-rev-tag" style="margin:0;">-R</span>
                                tanpa antri dari belakang.
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>Asal Antrian</th>
                                    <th>Tim &amp; Kegiatan</th>
                                    <th>Tertahan di Tahap</th>
                                    <th>Alasan / Catatan</th>
                                    <th>Menunggu Aksi Dari</th>
                                    <th class="text-end">Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($antrianPending as $p)
                                    <tr data-tim="{{ $p['tim'] }}"
                                        data-search="{{ strtolower($p['kode'] . ' ' . $p['tim'] . ' ' . $p['kegiatan'] . ' ' . $p['alasan']) }}"
                                        data-json="{{ json_encode($p + ['jenis' => 'pending']) }}">
                                        <td>
                                            <span class="queue-number is-muted">{{ str_pad($p['no_asal'], 2, '0', STR_PAD_LEFT) }}</span>
                                        </td>
                                        <td style="white-space:normal;min-width:240px;">
                                            <div class="fw-bold small text-dark">{{ $p['kegiatan'] }}</div>
                                            <div class="text-muted" style="font-size:.75rem;">
                                                <span class="mak-code" style="font-size:.7rem;">{{ $p['kode'] }}</span> &bull; {{ $p['tim'] }}
                                            </div>
                                            <div class="table-amount small mt-1">Rp {{ number_format($p['nominal'], 0, ',', '.') }}</div>
                                        </td>
                                        <td>
                                            <div class="mini-steps">
                                                @for ($s = 1; $s <= 4; $s++)
                                                    <span class="mini-step {{ $s < $p['tahap'] ? 'done' : ($s === $p['tahap'] ? 'stuck' : '') }}">{{ $s }}</span>
                                                    @if ($s < 4)<span class="mini-step-line {{ $s < $p['tahap'] ? 'done' : '' }}"></span>@endif
                                                @endfor
                                            </div>
                                            <div class="small fw-semibold mt-1 text-danger">{{ $p['tahap_label'] }}</div>
                                        </td>
                                        <td style="white-space:normal;min-width:220px;">
                                            <div class="small text-dark">{{ $p['alasan'] }}</div>
                                            <div class="text-muted" style="font-size:.72rem;">Ditahan: {{ $p['tgl_ditahan'] }}</div>
                                        </td>
                                        <td>
                                            @if ($p['pemilik_aksi'] === 'tim')
                                                <span class="action-owner-badge owner-tim"><i class="bi bi-person-gear"></i> Menunggu Perbaikan Tim</span>
                                            @else
                                                <span class="action-owner-badge owner-admin"><i class="bi bi-shield-check"></i> Menunggu Konfirmasi Admin</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <button type="button" class="btn-custom btn-custom-light btn-custom-sm btn-pub-detail">
                                                <i class="bi bi-eye"></i> Lihat
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ================= TAB 3: SUDAH CAIR ================= -->
                <div class="queue-pane d-none" data-pane="selesai">
                    <div class="table-responsive">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Tim &amp; Kegiatan</th>
                                    <th>Nominal Cair</th>
                                    <th>Tanggal Cair</th>
                                    <th>Status</th>
                                    <th class="text-end">Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($antrianSelesai as $d)
                                    <tr data-tim="{{ $d['tim'] }}"
                                        data-search="{{ strtolower($d['kode'] . ' ' . $d['tim'] . ' ' . $d['kegiatan'] . ' ' . $d['status']) }}"
                                        data-json="{{ json_encode($d + ['jenis' => 'selesai']) }}">
                                        <td><span class="table-order-id">{{ $d['kode'] }}</span></td>
                                        <td style="white-space:normal;min-width:260px;">
                                            <div class="fw-bold small text-dark">{{ $d['kegiatan'] }}</div>
                                            <div class="text-muted" style="font-size:.75rem;">{{ $d['tim'] }}</div>
                                        </td>
                                        <td class="table-amount">Rp {{ number_format($d['nominal'], 0, ',', '.') }}</td>
                                        <td>{{ $d['tgl_cair'] }}</td>
                                        <td><span class="badge-table success">{{ $d['status'] }}</span></td>
                                        <td class="text-end">
                                            <button type="button" class="btn-custom btn-custom-light btn-custom-sm btn-pub-detail">
                                                <i class="bi bi-eye"></i> Lihat
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="pubEmptyState" class="text-center py-5 d-none">
                    <i class="bi bi-search empty-state-icon d-block mb-2"></i>
                    <h6 class="fw-bold">Data tidak ditemukan</h6>
                    <p class="small text-muted mb-0">Coba ubah filter tim kerja atau kata kunci pencarian.</p>
                </div>

                <div class="table-footer-control">
                    <span class="table-pagination-info">
                        Menampilkan <strong id="pubVisibleCount">{{ count($antrianAktif) }}</strong> berkas pada tab ini
                    </span>
                    <span class="small text-muted">
                        <i class="bi bi-lock me-1"></i> Kode MAK &amp; dokumen internal hanya dapat diakses setelah login
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Detail Antrian Publik -->
    <div class="modal fade" id="modalPublikDetail" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-imo">
                <div class="modal-header modal-header-dark">
                    <div>
                        <h5 class="modal-title fw-bold" id="pubModalTitle">Detail Pengajuan</h5>
                        <div class="small" style="color:#b7d3c6;" id="pubModalKode">-</div>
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
                            <div class="small text-muted">Tim Kerja</div>
                            <div class="fw-bold small text-dark" id="pubModalTim">-</div>
                        </div>
                        <div class="col-6">
                            <div class="small text-muted">Nominal</div>
                            <div class="fw-bold small" style="color:#0B3B2D;" id="pubModalNominal">-</div>
                        </div>
                        <div class="col-12">
                            <div class="small text-muted mb-1">Posisi Saat Ini</div>
                            <div id="pubModalPosisi">-</div>
                        </div>
                    </div>
                    <div class="alert-custom alert-custom-primary mb-0" id="pubModalNoteBox">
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

            @php
                $projectManager = collect($timDeveloper)->firstWhere('peran', 'Project Manager');
                $anggotaDeveloper = collect($timDeveloper)->reject(fn ($d) => ($d['peran'] ?? '') === 'Project Manager')->values();
            @endphp

            {{-- Tingkat 1 (Atas): Project Manager --}}
            @if ($projectManager)
                <div class="row g-4 justify-content-center mb-4">
                    <div class="col-md-6 col-lg-4">
                        <div class="dev-card dev-card-pm">
                            <div class="team-avatar-ring">
                                @if (!empty($projectManager['foto']))
                                    <img src="{{ asset($projectManager['foto']) }}" alt="{{ $projectManager['nama'] }}">
                                @else
                                    <div class="team-avatar-placeholder" aria-label="Foto belum tersedia">
                                        <i class="bi bi-person"></i>
                                    </div>
                                @endif
                                <span class="dev-role-icon-badge" title="{{ $projectManager['peran'] }}">
                                    <i class="bi bi-diagram-3-fill"></i>
                                </span>
                            </div>

                            <span class="dev-role-pill">
                                <span>{{ $projectManager['urutan'] }}</span> &bull; <span>{{ $projectManager['peran'] }}</span>
                            </span>

                            <h5 class="fw-bold mb-1" style="font-size: 1.08rem; color: var(--text-main);">{{ $projectManager['nama'] }}</h5>
                            <div class="small fw-semibold mb-3" style="color: #0B3B2D;">{{ $projectManager['divisi'] }}</div>

                            <p class="small text-muted mb-4" style="line-height: 1.65;">{{ $projectManager['deskripsi'] }}</p>

                            <div class="d-flex flex-wrap justify-content-center gap-2 mt-auto">
                                @foreach ($projectManager['keahlian'] as $skill)
                                    <span class="dev-skill-tag">{{ $skill }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Tingkat 2 (Bawah, Sejajar): Tim Developer --}}
            <div class="row g-4 justify-content-center">
                @foreach ($anggotaDeveloper as $dev)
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
                <h3 style="color: #0B3B2D;">IMO — INTEGRATED MONEY ORGANIZATION</h3>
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

            // Papan Antrian Publik: tab, filter, dan detail
            const pubTabs = document.querySelectorAll('.queue-tab');
            const pubPanes = document.querySelectorAll('.queue-pane');
            const pubFilterTim = document.getElementById('pubFilterTim');
            const pubSearch = document.getElementById('pubSearchVerif');
            const pubVisibleCount = document.getElementById('pubVisibleCount');
            const pubEmptyState = document.getElementById('pubEmptyState');
            let pubActiveTab = 'aktif';

            function applyPubFilter() {
                const timVal = pubFilterTim.value;
                const qVal = pubSearch.value.trim().toLowerCase();
                let visible = 0;

                pubPanes.forEach(pane => {
                    const isActive = pane.dataset.pane === pubActiveTab;
                    pane.classList.toggle('d-none', !isActive);
                    if (!isActive) return;
                    pane.querySelectorAll('tbody tr').forEach(row => {
                        const show = (!timVal || row.dataset.tim === timVal) && (!qVal || row.dataset.search.includes(qVal));
                        row.classList.toggle('d-none', !show);
                        if (show) visible++;
                    });
                });

                pubVisibleCount.textContent = visible;
                pubEmptyState.classList.toggle('d-none', visible > 0);
            }

            pubTabs.forEach(tab => {
                tab.addEventListener('click', function () {
                    pubTabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    pubActiveTab = this.dataset.tab;
                    applyPubFilter();
                });
            });

            if (pubFilterTim) pubFilterTim.addEventListener('change', applyPubFilter);
            if (pubSearch) pubSearch.addEventListener('input', applyPubFilter);

            document.addEventListener('click', function (e) {
                const btn = e.target.closest('.btn-pub-detail');
                if (!btn) return;
                const d = JSON.parse(btn.closest('tr').dataset.json);
                const rp = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');
                const miniSteps = (current, stuck) => {
                    let html = '<div class="mini-steps">';
                    for (let s = 1; s <= 4; s++) {
                        const cls = s < current ? 'done' : (s === current ? (stuck ? 'stuck' : 'current') : '');
                        html += `<span class="mini-step ${cls}">${s}</span>`;
                        if (s < 4) html += `<span class="mini-step-line ${s < current ? 'done' : ''}"></span>`;
                    }
                    return html + '</div>';
                };

                document.getElementById('pubModalKegiatan').textContent = d.kegiatan;
                document.getElementById('pubModalTim').textContent = d.tim;
                document.getElementById('pubModalNominal').textContent = rp(d.nominal);

                const noteBox = document.getElementById('pubModalNoteBox');
                noteBox.classList.remove('alert-custom-primary', 'alert-custom-warning', 'alert-custom-success');

                if (d.jenis === 'aktif') {
                    const rev = d.revisi > 0 ? ` (Revisi -R${d.revisi})` : '';
                    document.getElementById('pubModalTitle').textContent = `Antrian #${String(d.no).padStart(2, '0')}${rev}`;
                    document.getElementById('pubModalKode').textContent = `${d.kode} • Masuk ${d.tgl_masuk}`;
                    document.getElementById('pubModalPosisi').innerHTML = miniSteps(d.tahap, false) +
                        `<div class="small fw-bold mt-1" style="color:#0B3B2D;">Tahap ${d.tahap}/4: ${d.tahap_label}</div>`;
                    noteBox.classList.add('alert-custom-primary');
                    document.getElementById('pubModalKeterangan').textContent = d.keterangan;
                } else if (d.jenis === 'pending') {
                    const ownerBadge = d.pemilik_aksi === 'tim'
                        ? '<span class="action-owner-badge owner-tim mt-2"><i class="bi bi-person-gear"></i> Menunggu Perbaikan Tim</span>'
                        : '<span class="action-owner-badge owner-admin mt-2"><i class="bi bi-shield-check"></i> Menunggu Konfirmasi Admin</span>';
                    document.getElementById('pubModalTitle').textContent = `Pending — Asal Antrian #${String(d.no_asal).padStart(2, '0')}`;
                    document.getElementById('pubModalKode').textContent = `${d.kode} • Ditahan ${d.tgl_ditahan}`;
                    document.getElementById('pubModalPosisi').innerHTML = miniSteps(d.tahap, true) +
                        `<div class="small fw-bold mt-1 text-danger">Tertahan di tahap ${d.tahap}/4: ${d.tahap_label}</div>` +
                        ownerBadge;
                    noteBox.classList.add('alert-custom-warning');
                    document.getElementById('pubModalKeterangan').innerHTML = `<strong>Catatan:</strong> ${d.alasan}<br><span class="text-muted">${d.keterangan}</span>`;
                } else {
                    document.getElementById('pubModalTitle').textContent = 'Dana Sudah Cair';
                    document.getElementById('pubModalKode').textContent = `${d.kode} • Cair ${d.tgl_cair}`;
                    document.getElementById('pubModalPosisi').innerHTML = miniSteps(5, false) +
                        '<div class="small fw-bold mt-1 text-success">Seluruh tahap selesai</div>';
                    noteBox.classList.add('alert-custom-success');
                    document.getElementById('pubModalKeterangan').textContent = d.keterangan;
                }

                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPublikDetail')).show();
            });
        });
    </script>
</body>
</html>
