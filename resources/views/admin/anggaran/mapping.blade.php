@extends('layouts.app')

@section('title', 'Mapping Tim PIC')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Mapping Tim PIC Anggaran</h1>
            <p class="page-subtitle">Kelompokkan item POK berdasarkan <strong>Kegiatan &amp; RO</strong> ke 6 Tim Kerja agar otomatis tampil di keranjang pengajuan pegawai.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('anggaran.index') }}" class="btn-custom btn-custom-light">
                <i class="bi bi-table"></i> Lihat Master POK
            </a>
            <button type="button" class="btn-custom btn-custom-primary" data-bs-toggle="modal" data-bs-target="#modalMappingKegiatan">
                <i class="bi bi-diagram-3-fill"></i> Mapping 1 Kegiatan Penuh
            </button>
        </div>
    </div>

    <!-- 3 Kartu Ringkasan Mapping -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-4">
            <div class="card alert-green-card mb-0">
                <div>
                    <span class="alert-green-badge">TERPETAKAN KE TIM PIC</span>
                    <div class="small mb-1" style="color: #b7d3c6;">Item POK Sudah Di-mapping</div>
                    <div class="stat-value-money">{{ $ringkasan['mapped_item'] }} <span class="fs-6 fw-semibold" style="color: #b7d3c6;">/ {{ $ringkasan['total_item'] }} Item</span></div>
                </div>
                <div class="mt-2">
                    <span class="stat-meta-pill light">
                        <i class="bi bi-wallet2"></i> Rp {{ number_format($ringkasan['mapped_pagu'], 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4">
            <div class="card card-stat mb-0 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="stat-label mb-0">Belum Di-mapping (Menggantung)</span>
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center"
                              style="width:36px;height:36px;background:{{ $ringkasan['unmapped_item'] > 0 ? 'rgba(245,158,11,.15)' : 'rgba(34,197,94,.12)' }};color:{{ $ringkasan['unmapped_item'] > 0 ? '#b45309' : '#15803d' }};">
                            <i class="bi {{ $ringkasan['unmapped_item'] > 0 ? 'bi-exclamation-diamond-fill' : 'bi-check-all' }}"></i>
                        </span>
                    </div>
                    <div class="stat-value-money {{ $ringkasan['unmapped_item'] > 0 ? 'text-warning-emphasis' : 'text-success' }}">
                        {{ $ringkasan['unmapped_item'] }} <span class="fs-6 fw-semibold text-muted">Item</span>
                    </div>
                </div>
                <div class="mt-2 d-flex align-items-center justify-content-between gap-2 flex-wrap">
                    <span class="stat-meta-pill {{ $ringkasan['unmapped_item'] > 0 ? 'danger' : 'success' }}">
                        <i class="bi bi-cash"></i> Rp {{ number_format($ringkasan['unmapped_pagu'], 0, ',', '.') }}
                    </span>
                    @if ($ringkasan['unmapped_item'] > 0)
                        <a href="{{ route('anggaran.mapping.index', ['status_mapping' => 'unmapped']) }}" class="small fw-bold text-decoration-none" style="color: #0B3B2D;">
                            Filter Belum Di-mapping <i class="bi bi-arrow-right"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4">
            <div class="card card-stat mb-0">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="stat-label mb-0">Distribusi Per Tim Kerja</span>
                    <span class="small text-muted">{{ $timStats->count() }} Tim</span>
                </div>
                <div class="row g-2">
                    @foreach ($timStats as $ts)
                        <div class="col-6">
                            <a href="{{ route('anggaran.mapping.index', ['tim' => $ts['id']]) }}"
                               class="d-flex align-items-center justify-content-between px-2 py-1 rounded-2 text-decoration-none"
                               style="background: {{ (string) $filterTim === (string) $ts['id'] ? 'rgba(11,59,45,.12)' : '#f8faf9' }}; border: 1px solid {{ (string) $filterTim === (string) $ts['id'] ? '#0B3B2D' : 'var(--border-light)' }};">
                                <span class="small fw-bold text-dark text-truncate" title="{{ $ts['nama_tim'] }}">{{ $ts['kode_tim'] }}</span>
                                <span class="badge rounded-pill {{ $ts['item_count'] > 0 ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary' }}">
                                    {{ $ts['item_count'] }}
                                </span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="imo-filter-bar mb-4">
        <form method="GET" action="{{ route('anggaran.mapping.index') }}" class="row g-3 align-items-end">
            <div class="col-12 col-md-3">
                <label class="form-label-custom mb-1" for="filterStatusMapping">Status Mapping Grup</label>
                <select id="filterStatusMapping" name="status_mapping" class="form-select-custom" onchange="this.form.submit()">
                    <option value="">Semua Grup ({{ $filteredGroups->count() }})</option>
                    <option value="unmapped" {{ $filterStatus === 'unmapped' ? 'selected' : '' }}>Ada Item Belum Di-mapping</option>
                    <option value="partial" {{ $filterStatus === 'partial' ? 'selected' : '' }}>Sebagian Terpetakan</option>
                    <option value="complete" {{ $filterStatus === 'complete' ? 'selected' : '' }}>Sudah Lengkap 100%</option>
                </select>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label-custom mb-1" for="filterKegiatanMap">Pilih Kegiatan</label>
                <select id="filterKegiatanMap" name="kegiatan" class="form-select-custom" onchange="this.form.submit()">
                    <option value="">Semua Kegiatan ({{ $daftarKegiatan->count() }})</option>
                    @foreach ($daftarKegiatan as $keg)
                        <option value="{{ $keg['kode_kegiatan'] }}" {{ $filterKegiatan === $keg['kode_kegiatan'] ? 'selected' : '' }}>
                            {{ $keg['kode_kegiatan'] }} - {{ \Illuminate\Support\Str::limit($keg['kegiatan'], 30) }}{{ $keg['unmapped_count'] > 0 ? ' (' . $keg['unmapped_count'] . ' belum)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label-custom mb-1" for="filterTimMap">Tim PIC</label>
                <select id="filterTimMap" name="tim" class="form-select-custom" onchange="this.form.submit()">
                    <option value="">Semua Tim PIC</option>
                    <option value="unmapped" {{ $filterTim === 'unmapped' ? 'selected' : '' }}>Belum Di-mapping</option>
                    @foreach ($daftarTim as $tim)
                        <option value="{{ $tim->id }}" {{ $filterTim === (string) $tim->id ? 'selected' : '' }}>
                            {{ $tim->nama_tim }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label-custom mb-1" for="searchMapping">Pencarian Cepat</label>
                <div class="d-flex gap-2">
                    <div class="table-search-box flex-grow-1" style="max-width:none;">
                        <i class="bi bi-search table-search-icon"></i>
                        <input type="text" id="searchMapping" name="q" value="{{ $filterQ }}" class="table-search-input" placeholder="Cari RO, kegiatan, komponen...">
                    </div>
                    <button type="submit" class="btn-custom btn-custom-primary btn-custom-sm" title="Cari">
                        <i class="bi bi-search"></i>
                    </button>
                    <a href="{{ route('anggaran.mapping.index') }}" class="btn-table-action" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Daftar Grup Kegiatan / RO -->
    <div class="d-flex flex-column gap-3">
        @forelse ($filteredGroups as $group)
            @php
                $badgeStatus = match ($group['status_mapping']) {
                    'unmapped' => ['class' => 'bg-danger-subtle text-danger-emphasis border border-danger-subtle', 'icon' => 'bi-exclamation-circle-fill', 'text' => 'Belum Di-mapping'],
                    'partial' => ['class' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle', 'icon' => 'bi-pie-chart-fill', 'text' => 'Sebagian (' . $group['mapped_count'] . '/' . $group['total_item'] . ')'],
                    default => ['class' => 'bg-success-subtle text-success-emphasis border border-success-subtle', 'icon' => 'bi-check-circle-fill', 'text' => 'Lengkap (' . $group['total_item'] . ' Item)'],
                };
            @endphp

            <div class="card card-stat mb-0 p-0 overflow-hidden" data-group-card="{{ $group['group_key'] }}">
                <!-- Header Grup RO -->
                <div class="p-3 p-md-4">
                    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                                <span class="mak-code">{{ $group['kode_kegiatan'] }}</span>
                                @if ($group['kode_RO'] !== '')
                                    <span class="mak-code">RO: {{ $group['kode_RO'] }}</span>
                                @endif
                                <span class="badge rounded-pill {{ $badgeStatus['class'] }} px-3 py-1">
                                    <i class="bi {{ $badgeStatus['icon'] }} me-1"></i>{{ $badgeStatus['text'] }}
                                </span>
                            </div>

                            <h5 class="fw-bold mb-1" style="color: var(--text-main); font-size: 1.02rem;">
                                {{ $group['ro'] }}
                            </h5>
                            <div class="small text-muted mb-2">
                                {{ $group['kegiatan'] }}
                            </div>

                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                @foreach ($group['tim_breakdown'] as $tb)
                                    @if ($tb['tim_id'] === null)
                                        <span class="badge-pic unmapped">
                                            <i class="bi bi-question-circle"></i> Belum Di-mapping ({{ $tb['count'] }})
                                        </span>
                                    @else
                                        <span class="badge-pic mapped">
                                            <i class="bi bi-people-fill"></i> {{ $tb['nama_tim'] }} ({{ $tb['count'] }})
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        <div class="d-flex flex-column align-items-lg-end gap-2 flex-shrink-0">
                            <div class="text-lg-end">
                                <div class="fw-bold text-dark fs-6">Rp {{ number_format($group['total_pagu'], 0, ',', '.') }}</div>
                                <div class="small text-muted">{{ $group['total_item'] }} item detail &bull; {{ $group['unmapped_count'] }} belum di-mapping</div>
                            </div>

                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <button type="button"
                                        class="btn-custom btn-custom-primary btn-custom-sm btn-map-group"
                                        data-kode-kegiatan="{{ $group['kode_kegiatan'] }}"
                                        data-kode-ro="{{ $group['kode_RO'] }}"
                                        data-ro-label="{{ $group['ro'] }}"
                                        data-total-item="{{ $group['total_item'] }}"
                                        data-unmapped="{{ $group['unmapped_count'] }}">
                                    <i class="bi bi-diagram-3-fill"></i> Tetapkan Grup Ini
                                </button>
                                <button type="button"
                                        class="btn-custom btn-custom-light btn-custom-sm"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapse-{{ $group['group_key'] }}"
                                        aria-expanded="false"
                                        aria-controls="collapse-{{ $group['group_key'] }}">
                                    <i class="bi bi-list-ul"></i> Rincian Item ({{ $group['total_item'] }})
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rincian Item Collapsible (Untuk Pengecualian Per Item) -->
                <div class="collapse border-top" id="collapse-{{ $group['group_key'] }}" style="border-color: var(--border-light) !important; background-color: #fafcfb;">
                    <div class="p-3 bg-white border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <input type="checkbox" class="form-check-input group-check-all" data-group-target="{{ $group['group_key'] }}" id="checkAll-{{ $group['group_key'] }}">
                            <label class="small fw-semibold text-dark mb-0" for="checkAll-{{ $group['group_key'] }}">
                                Pilih semua item pada grup ini (<span class="group-selected-count" data-group-count="{{ $group['group_key'] }}">0</span> dipilih)
                            </label>
                        </div>
                        <button type="button"
                                class="btn-custom btn-custom-secondary btn-custom-sm btn-group-bulk-item"
                                data-group-target="{{ $group['group_key'] }}"
                                data-ro-label="{{ $group['ro'] }}">
                            <i class="bi bi-check2-square"></i> Tetapkan Item Terpilih...
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3" style="width: 38px;"></th>
                                    <th>Kode Komponen / Akun</th>
                                    <th>Uraian Belanja</th>
                                    <th>Tim PIC Saat Ini</th>
                                    <th class="text-end">Pagu</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-end pe-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($group['items'] as $item)
                                    <tr>
                                        <td class="ps-3">
                                            <input type="checkbox"
                                                   class="form-check-input group-item-check"
                                                   data-group="{{ $group['group_key'] }}"
                                                   value="{{ $item->id }}">
                                        </td>
                                        <td>
                                            <span class="mak-code">{{ $item->kode_mak }}</span>
                                            <div class="small text-muted mt-1">{{ $item->belanja }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $item->detail_belanja ?: $item->komponen }}</div>
                                            @if ($item->komponen)
                                                <div class="small text-muted">{{ $item->komponen }} ({{ $item->volume }} {{ $item->satuan }})</div>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->tim)
                                                <span class="badge-pic mapped">
                                                    <i class="bi bi-people-fill"></i> {{ $item->tim->nama_tim }}
                                                </span>
                                            @else
                                                <span class="badge-pic unmapped">
                                                    <i class="bi bi-question-circle"></i> Belum Di-mapping
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-end fw-semibold">
                                            Rp {{ number_format((float) $item->nominal_anggaran, 0, ',', '.') }}
                                        </td>
                                        <td class="text-center">
                                            @if ($item->is_blocked)
                                                <span class="badge rounded-pill bg-danger-subtle text-danger-emphasis">Blokir (*)</span>
                                            @else
                                                <span class="badge rounded-pill bg-success-subtle text-success-emphasis">Aktif</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-3">
                                            <button type="button"
                                                    class="table-btn-action btn-quick-item-map"
                                                    title="Ubah Tim PIC item ini"
                                                    data-id="{{ $item->id }}"
                                                    data-uraian="{{ $item->detail_belanja ?: $item->komponen }}"
                                                    data-tim-id="{{ $item->tim_id ?? '' }}">
                                                <i class="bi bi-diagram-3"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @empty
            <div class="card card-stat text-center py-5">
                <i class="bi bi-diagram-3 empty-state-icon d-block mb-2"></i>
                <h6 class="fw-bold">Tidak ada grup POK yang cocok</h6>
                <p class="small text-muted mb-0">Ubah filter status mapping, kegiatan, tim, atau kata kunci pencarian.</p>
            </div>
        @endforelse
    </div>

    <!-- MODAL 1: MAPPING 1 GRUP RO KE TIM -->
    <div class="modal fade" id="modalMappingGrup" tabindex="-1" aria-labelledby="modalMappingGrupLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-imo">
                <div class="modal-header modal-header-dark">
                    <div>
                        <h5 class="modal-title fw-bold" id="modalMappingGrupLabel">
                            <i class="bi bi-diagram-3-fill me-2 text-lime"></i>Tetapkan Grup RO ke Tim PIC
                        </h5>
                        <div class="small" style="color: #b7d3c6;">Terapkan tim penanggung jawab untuk satu kelompok RO sekaligus</div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('anggaran.mapping.group') }}">
                    @csrf
                    <input type="hidden" name="scope" value="ro">
                    <input type="hidden" name="kode_kegiatan" id="groupModalKodeKegiatan">
                    <input type="hidden" name="kode_RO" id="groupModalKodeRo">

                    <div class="modal-body">
                        <div class="p-3 rounded-3 mb-3" style="background-color:#f8faf9;border:1px solid var(--border-light);">
                            <div class="small text-muted mb-1">Grup Target:</div>
                            <div class="fw-bold text-dark" id="groupModalSummary">-</div>
                            <div class="small text-muted mt-1" id="groupModalStats">-</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label-custom" for="groupModalTim">Pilih Tim Kerja PIC</label>
                            <select id="groupModalTim" name="tim_id" class="form-select-custom" required>
                                <option value="">-- Pilih Tim Kerja --</option>
                                @foreach ($daftarTim as $tim)
                                    <option value="{{ $tim->id }}">{{ $tim->nama_tim }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="form-label-custom">Mode Penerapan</label>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="mode" id="modeUnmappedOnly" value="unmapped_only" checked>
                                <label class="form-check-label small" for="modeUnmappedOnly">
                                    <strong>Hanya item yang belum di-mapping</strong> (aman, tidak menimpa item yang sudah punya tim)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="mode" id="modeOverwriteAll" value="overwrite_all">
                                <label class="form-check-label small" for="modeOverwriteAll">
                                    <strong>Timpa semua item</strong> di dalam grup RO ini
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-custom btn-custom-primary">
                            <i class="bi bi-check2-circle"></i> Simpan Mapping Grup
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 2: MAPPING 1 KEGIATAN PENUH -->
    <div class="modal fade" id="modalMappingKegiatan" tabindex="-1" aria-labelledby="modalMappingKegiatanLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-imo">
                <div class="modal-header modal-header-dark">
                    <div>
                        <h5 class="modal-title fw-bold" id="modalMappingKegiatanLabel">
                            <i class="bi bi-layers-fill me-2 text-lime"></i>Mapping Cepat 1 Kegiatan Penuh
                        </h5>
                        <div class="small" style="color: #b7d3c6;">Cocok untuk menetapkan seluruh item pada satu kode kegiatan (mis. Dukungan Manajemen)</div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('anggaran.mapping.group') }}">
                    @csrf
                    <input type="hidden" name="scope" value="kegiatan">

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label-custom" for="kegModalKode">Pilih Kegiatan</label>
                            <select id="kegModalKode" name="kode_kegiatan" class="form-select-custom" required>
                                <option value="">-- Pilih Kegiatan --</option>
                                @foreach ($daftarKegiatan as $keg)
                                    <option value="{{ $keg['kode_kegiatan'] }}">
                                        {{ $keg['kode_kegiatan'] }} — {{ \Illuminate\Support\Str::limit($keg['kegiatan'], 45) }} ({{ $keg['total_item'] }} item, {{ $keg['unmapped_count'] }} belum di-mapping)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label-custom" for="kegModalTim">Tetapkan ke Tim Kerja PIC</label>
                            <select id="kegModalTim" name="tim_id" class="form-select-custom" required>
                                <option value="">-- Pilih Tim Kerja --</option>
                                @foreach ($daftarTim as $tim)
                                    <option value="{{ $tim->id }}">{{ $tim->nama_tim }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="form-label-custom">Mode Penerapan</label>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="mode" id="kegModeUnmapped" value="unmapped_only" checked>
                                <label class="form-check-label small" for="kegModeUnmapped">
                                    <strong>Hanya item yang belum di-mapping</strong> (Direkomendasikan)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="mode" id="kegModeOverwrite" value="overwrite_all">
                                <label class="form-check-label small" for="kegModeOverwrite">
                                    <strong>Timpa semua item</strong> pada kegiatan ini
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-custom btn-custom-primary">
                            <i class="bi bi-check2-circle"></i> Terapkan ke Kegiatan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 3: MAPPING PER ITEM / PENGECUALIAN -->
    <div class="modal fade" id="modalMappingTim" tabindex="-1" aria-labelledby="modalMappingTimLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-imo">
                <div class="modal-header modal-header-dark">
                    <div>
                        <h5 class="modal-title fw-bold" id="modalMappingTimLabel">
                            <i class="bi bi-diagram-3-fill me-2 text-lime"></i>Tetapkan Item Terpilih ke Tim PIC
                        </h5>
                        <div class="small" style="color: #b7d3c6;">Pengaturan detail per item atau pengecualian di dalam RO</div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('anggaran.mapping') }}">
                    @csrf
                    <div id="mappingItemHiddenInputs"></div>
                    <div class="modal-body">
                        <div class="p-3 rounded-3 mb-3" style="background-color:#f8faf9;border:1px solid var(--border-light);">
                            <div class="small text-muted mb-1">Target Item POK:</div>
                            <div class="fw-bold text-dark" id="mappingItemSummary">Belum ada item dipilih</div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label-custom" for="selectItemTargetTim">Pilih Tim Kerja PIC</label>
                            <select id="selectItemTargetTim" name="tim_id" class="form-select-custom" required>
                                <option value="">-- Pilih Tim Kerja --</option>
                                @foreach ($daftarTim as $tim)
                                    <option value="{{ $tim->id }}">{{ $tim->nama_tim }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="btnSubmitItemMapping" class="btn-custom btn-custom-primary">
                            <i class="bi bi-check2-circle"></i> Simpan Mapping Item
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const groupModalEl = document.getElementById('modalMappingGrup');
    const itemModalEl = document.getElementById('modalMappingTim');
    const itemHiddenWrap = document.getElementById('mappingItemHiddenInputs');
    const itemSummaryEl = document.getElementById('mappingItemSummary');
    const btnSubmitItem = document.getElementById('btnSubmitItemMapping');

    // Buka modal mapping 1 grup RO
    document.querySelectorAll('.btn-map-group').forEach(btn => {
        btn.addEventListener('click', function () {
            const kodeKeg = this.dataset.kodeKegiatan || '';
            const kodeRo = this.dataset.kodeRo || '';
            const roLabel = this.dataset.roLabel || kodeRo || kodeKeg;
            const totalItem = Number(this.dataset.totalItem || 0);
            const unmapped = Number(this.dataset.unmapped || 0);

            document.getElementById('groupModalKodeKegiatan').value = kodeKeg;
            document.getElementById('groupModalKodeRo').value = kodeRo;
            document.getElementById('groupModalSummary').textContent = `${kodeRo ? 'RO ' + kodeRo + ' — ' : ''}${roLabel}`;
            document.getElementById('groupModalStats').textContent = `Total ${totalItem} item (${unmapped} belum di-mapping)`;

            if (unmapped === 0) {
                document.getElementById('modeOverwriteAll').checked = true;
            } else {
                document.getElementById('modeUnmappedOnly').checked = true;
            }

            bootstrap.Modal.getOrCreateInstance(groupModalEl).show();
        });
    });

    function getCheckedIdsInGroup(groupKey) {
        return Array.from(document.querySelectorAll(`.group-item-check[data-group="${groupKey}"]:checked`))
            .map(cb => cb.value);
    }

    function updateGroupSelectedCount(groupKey) {
        const count = getCheckedIdsInGroup(groupKey).length;
        const label = document.querySelector(`[data-group-count="${groupKey}"]`);
        if (label) label.textContent = count;
    }

    document.querySelectorAll('.group-check-all').forEach(masterCb => {
        masterCb.addEventListener('change', function () {
            const groupKey = this.dataset.groupTarget;
            document.querySelectorAll(`.group-item-check[data-group="${groupKey}"]`).forEach(cb => {
                cb.checked = this.checked;
            });
            updateGroupSelectedCount(groupKey);
        });
    });

    document.querySelectorAll('.group-item-check').forEach(cb => {
        cb.addEventListener('change', function () {
            updateGroupSelectedCount(this.dataset.group);
        });
    });

    function openItemMappingModal(ids, summaryText, presetTimId = '') {
        itemHiddenWrap.innerHTML = '';
        ids.forEach(id => {
            const inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = 'anggaran_ids[]';
            inp.value = id;
            itemHiddenWrap.appendChild(inp);
        });
        itemSummaryEl.textContent = summaryText;
        btnSubmitItem.disabled = ids.length === 0;
        document.getElementById('selectItemTargetTim').value = presetTimId;
        bootstrap.Modal.getOrCreateInstance(itemModalEl).show();
    }

    document.querySelectorAll('.btn-group-bulk-item').forEach(btn => {
        btn.addEventListener('click', function () {
            const ids = getCheckedIdsInGroup(this.dataset.groupTarget);
            if (ids.length === 0) {
                window.showImoToast('Centang minimal 1 item di dalam grup terlebih dahulu.', 'warning');
                return;
            }
            openItemMappingModal(ids, `${ids.length} item terpilih dari "${this.dataset.roLabel}"`);
        });
    });

    document.querySelectorAll('.btn-quick-item-map').forEach(btn => {
        btn.addEventListener('click', function () {
            openItemMappingModal([this.dataset.id], this.dataset.uraian, this.dataset.timId || '');
        });
    });
});
</script>
@endpush
