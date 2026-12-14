@extends('layouts.app')

@section('title', 'Dashboard Admin Keuangan')

@section('content')
    <!-- Page Header & Date Picker -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Anggaran Seluruh Kegiatan</h1>
            <p class="page-subtitle">Ringkasan DIPA/POK dan realisasi anggaran BPS Kabupaten Nagan Raya TA 2026 (Data Live Database `imobps`).</p>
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
                    <div class="alert-green-date">{{ $ringkasan['total_kegiatan'] }} Kegiatan &bull; {{ $ringkasan['total_item'] }} Item Detail</div>
                    <div class="stat-value-money mb-2">Rp {{ number_format($ringkasan['total_pagu'], 0, ',', '.') }}</div>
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
                    <div class="stat-value-money">Rp {{ number_format($ringkasan['pagu_aktif'], 0, ',', '.') }}</div>
                    <span class="trend-badge trend-up">
                        <i class="bi bi-check-circle"></i> {{ $ringkasan['item_aktif'] }} Item Aktif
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
                        <a href="{{ route('anggaran.index', ['status' => 'blokir']) }}" class="card-more-btn" title="Lihat"><i class="bi bi-lock"></i></a>
                    </div>
                    <div class="stat-value-money text-danger">Rp {{ number_format($ringkasan['pagu_blokir'], 0, ',', '.') }}</div>
                    <span class="trend-badge trend-down">
                        <i class="bi bi-lock-fill"></i> {{ $ringkasan['item_blokir'] }} Item Terkunci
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
                        <span class="legend-dot bg-lime-accent"></span> Selesai ({{ $chartData['status_percentages']['selesai'] ?? 0 }}%)
                    </div>
                    <div class="chart-legend-item">
                        <span class="legend-dot bg-forest-light"></span> Proses ({{ $chartData['status_percentages']['proses'] ?? 0 }}%)
                    </div>
                    <div class="chart-legend-item">
                        <span class="legend-dot bg-brand-orange"></span> Revisi ({{ $chartData['status_percentages']['revisi'] ?? 0 }}%)
                    </div>
                </div>
                <script>
                    window.imoDashboardChart = @json($chartData ?? []);
                </script>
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
                    @forelse ($pengajuanTerbaru as $row)
                        @php
                            $bClass = match ($row->status) {
                                'Selesai', 'Dicairkan', 'Disetujui' => 'success',
                                'Revisi' => 'failed',
                                default => 'pending',
                            };
                        @endphp
                        <tr>
                            <td class="table-order-id">{{ $row->kode_pengajuan ?: ('PGJ-' . $row->id) }}</td>
                            <td>
                                <div class="table-user-cell">
                                    <div class="table-user-avatar d-flex align-items-center justify-content-center" style="background-color:#e9efef;color:#94a3b8;">
                                        <i class="bi bi-person fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="table-user-name">{{ $row->pegawai?->nama ?? 'Penanggung Jawab' }}</div>
                                        <div class="table-user-sub">{{ $row->tim?->nama_tim ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="table-product-name" style="white-space:normal;">{{ $row->nama_kegiatan }}</td>
                            <td class="table-amount">Rp {{ number_format($row->nominal, 0, ',', '.') }}</td>
                            <td><span class="badge-table {{ $bClass }}">{{ $row->status }}</span></td>
                            <td class="text-end">
                                <a href="{{ in_array($row->status, ['Dicairkan', 'Selesai']) ? route('spj.index') : route('realisasi.index') }}" class="table-btn-action" title="Buka">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted small">Belum ada pengajuan tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
