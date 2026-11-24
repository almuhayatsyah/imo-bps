@extends('layouts.app')

@section('title', 'Dashboard Admin Keuangan')

@section('content')
    <!-- Page Header & Date Picker -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Anggaran Seluruh Kegiatan</h1>
            <p class="page-subtitle">Ringkasan DIPA/POK dan realisasi anggaran BPS Kabupaten Nagan Raya TA 2026.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" id="date-picker-trigger" class="btn-date-picker">
                <i class="bi bi-calendar3"></i>
                <span id="selected-date-range">{{ date('F j, Y') }}</span>
                <i class="bi bi-chevron-down fs-xs"></i>
            </button>
            <a href="{{ route('anggaran.index') }}" class="btn-custom btn-custom-primary">
                <i class="bi bi-wallet2"></i> Lihat Master POK
            </a>
        </div>
    </div>

    <!-- Top Stat Cards Row -->
    <div class="row g-4 mb-2">
        <!-- Alert / Highlight Card -->
        <div class="col-12 col-md-4">
            <div class="card alert-green-card">
                <div>
                    <span class="alert-green-badge">Total Pagu POK TA 2026</span>
                    <div class="alert-green-date">18 Kegiatan &bull; 589 Item Detail</div>
                    <div class="stat-value-money mb-2">Rp 7.686.700.000</div>
                </div>
                <a href="{{ route('anggaran.index') }}" class="alert-green-link">
                    Lihat Detail Anggaran <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Net Income / Sparkline Card 1 -->
        <div class="col-12 col-sm-6 col-md-4">
            <div class="card card-stat d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="stat-label">Pagu Aktif Siap Cair</span>
                        <a href="{{ route('anggaran.index') }}" class="card-more-btn" title="Lihat"><i class="bi bi-arrow-up-right"></i></a>
                    </div>
                    <div class="stat-value-money">Rp 7.421.001.000</div>
                    <span class="trend-badge trend-up">
                        <i class="bi bi-check-circle"></i> 542 Item Aktif (96,5%)
                    </span>
                </div>
                <div class="sparkline-card-footer">
                    <div id="income-sparkline"></div>
                </div>
            </div>
        </div>

        <!-- Total Return / Sparkline Card 2 -->
        <div class="col-12 col-sm-6 col-md-4">
            <div class="card card-stat d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="stat-label">Pagu Terblokir (*)</span>
                        <a href="{{ route('anggaran.index') }}" class="card-more-btn" title="Lihat"><i class="bi bi-lock"></i></a>
                    </div>
                    <div class="stat-value-money text-danger">Rp 265.697.000</div>
                    <span class="trend-badge trend-down">
                        <i class="bi bi-lock-fill"></i> 47 Item Terkunci Sementara
                    </span>
                </div>
                <div class="sparkline-card-footer">
                    <div id="return-sparkline"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-2">
        <!-- Main Bar Chart -->
        <div class="col-12 col-lg-8">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title">Statistik Realisasi Bulanan</h5>
                    <div class="d-flex align-items-center gap-3">
                        <span class="chart-legend-item">
                            <span class="legend-dot bg-forest-medium"></span> Target RPD
                        </span>
                        <span class="chart-legend-item">
                            <span class="legend-dot bg-lime-accent"></span> Realisasi
                        </span>
                    </div>
                </div>
                <div id="revenue-chart"></div>
            </div>
        </div>

        <!-- Donut Chart -->
        <div class="col-12 col-lg-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title">Distribusi Status Pengajuan</h5>
                    <a href="{{ route('realisasi.index') }}" class="card-more-btn"><i class="bi bi-three-dots"></i></a>
                </div>
                <div id="views-chart"></div>
                <div class="chart-legends-container">
                    <div class="chart-legend-item">
                        <span class="legend-dot bg-lime-accent"></span> Selesai (68%)
                    </div>
                    <div class="chart-legend-item">
                        <span class="legend-dot bg-forest-light"></span> Proses (23%)
                    </div>
                    <div class="chart-legend-item">
                        <span class="legend-dot bg-brand-orange"></span> Revisi (16%)
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reusable Premium Table Component -->
    <div class="table-card-custom">
        <div class="table-header-control">
            <h5 class="card-title mb-0">Antrean Pengajuan &amp; SPJ Terbaru</h5>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="{{ route('realisasi.index') }}" class="btn-table-action">
                    <i class="bi bi-cash-coin"></i> Kelola Realisasi
                </a>
                <a href="{{ route('spj.index') }}" class="btn-custom btn-custom-primary btn-custom-sm">
                    <i class="bi bi-file-earmark-check"></i> Verifikasi SPJ
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tim &amp; Penanggung Jawab</th>
                        <th>Nama Kegiatan</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="table-order-id">PGJ-2026-041</td>
                        <td>
                            <div class="table-user-cell">
                                <div class="table-user-avatar d-flex align-items-center justify-content-center" style="background-color:#e9efef;color:#94a3b8;">
                                    <i class="bi bi-person fs-5"></i>
                                </div>
                                <div>
                                    <div class="table-user-name">Lorem Ipsum</div>
                                    <div class="table-user-sub">Tim Neraca Produksi</div>
                                </div>
                            </div>
                        </td>
                        <td class="table-product-name">Pelatihan Petugas SKTNP Triwulan IV</td>
                        <td class="table-amount">Rp 2.692.000</td>
                        <td><span class="badge-table pending">Menunggu Verifikasi</span></td>
                        <td class="text-end">
                            <a href="{{ route('realisasi.index') }}" class="table-btn-action" title="Buka Verifikasi"><i class="bi bi-eye"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td class="table-order-id">SPJ-2026-028</td>
                        <td>
                            <div class="table-user-cell">
                                <div class="table-user-avatar d-flex align-items-center justify-content-center" style="background-color:#e9efef;color:#94a3b8;">
                                    <i class="bi bi-person fs-5"></i>
                                </div>
                                <div>
                                    <div class="table-user-name">Lorem Ipsum</div>
                                    <div class="table-user-sub">Tim Statistik Sosial</div>
                                </div>
                            </div>
                        </td>
                        <td class="table-product-name">Briefing Petugas Pendataan Potensi Desa (Podes)</td>
                        <td class="table-amount">Rp 5.400.000</td>
                        <td><span class="badge-table success">SPJ Siap Periksa</span></td>
                        <td class="text-end">
                            <a href="{{ route('spj.index') }}" class="table-btn-action" title="Periksa SPJ"><i class="bi bi-file-earmark-check"></i></a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
