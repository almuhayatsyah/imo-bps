@extends('layouts.app')

@section('title', 'Lihat Anggaran (Master POK)')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Master Data Anggaran (POK)</h1>
            <p class="page-subtitle">Kelola pagu DIPA/POK BPS Kabupaten Nagan Raya, status blokir (*), dan pemetaan ke Tim Kerja PIC.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" class="btn-custom btn-custom-primary" data-bs-toggle="modal" data-bs-target="#modalImportPok">
                <i class="bi bi-file-earmark-arrow-up"></i> + Import POK (Excel/CSV)
            </button>
        </div>
    </div>

    <!-- 3 Kartu Ringkasan Atas -->
    <div class="row g-4 mb-4">
        <!-- Kartu 1: Hijau Gelap -->
        <div class="col-12 col-md-4">
            <div class="card alert-green-card mb-0">
                <div>
                    <span class="alert-green-badge">DIPA / POK TA 2026</span>
                    <div class="small mb-1" style="color: #b7d3c6;">Total Pagu POK</div>
                    <div class="stat-value-money">Rp {{ number_format($ringkasan['total_pagu'], 0, ',', '.') }}</div>
                </div>
                <div class="mt-2">
                    <span class="stat-meta-pill light">
                        <i class="bi bi-layers"></i> {{ $ringkasan['total_kegiatan'] }} Kegiatan &bull; {{ $ringkasan['total_item'] }} Item Detail
                    </span>
                </div>
            </div>
        </div>

        <!-- Kartu 2: Putih 1 -->
        <div class="col-12 col-sm-6 col-md-4">
            <div class="card card-stat mb-0 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="stat-label mb-0">Pagu Aktif Siap Cair</span>
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width:36px;height:36px;background:rgba(34,197,94,.12);color:#15803d;">
                            <i class="bi bi-check-circle-fill"></i>
                        </span>
                    </div>
                    <div class="stat-value-money">Rp {{ number_format($ringkasan['pagu_aktif'], 0, ',', '.') }}</div>
                </div>
                <div class="mt-2">
                    <span class="stat-meta-pill success">
                        <i class="bi bi-unlock-fill"></i> {{ $ringkasan['item_aktif'] }} Item Aktif (96,5%)
                    </span>
                </div>
            </div>
        </div>

        <!-- Kartu 3: Putih 2 -->
        <div class="col-12 col-sm-6 col-md-4">
            <div class="card card-stat mb-0 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="stat-label mb-0">Pagu Terblokir (*)</span>
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width:36px;height:36px;background:rgba(239,68,68,.12);color:#dc2626;">
                            <i class="bi bi-lock-fill"></i>
                        </span>
                    </div>
                    <div class="stat-value-money text-danger">Rp {{ number_format($ringkasan['pagu_blokir'], 0, ',', '.') }}</div>
                </div>
                <div class="mt-2">
                    <span class="stat-meta-pill danger">
                        <i class="bi bi-shield-exclamation"></i> {{ $ringkasan['item_blokir'] }} Item Terkunci
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Toolbar Filter & Aksi Massal -->
    <div class="imo-filter-bar">
        <div class="row g-3 align-items-end">
            <div class="col-12 col-md-3">
                <label class="form-label-custom mb-1" for="filterKegiatan">Pilih Kegiatan</label>
                <select id="filterKegiatan" class="form-select-custom">
                    <option value="">Semua Kegiatan</option>
                    @foreach ($daftarKegiatan as $keg)
                        <option value="{{ $keg }}">{{ $keg }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label-custom mb-1" for="filterTim">Pilih Tim PIC</label>
                <select id="filterTim" class="form-select-custom">
                    <option value="">Semua Tim PIC</option>
                    <option value="Belum Di-mapping">Belum Di-mapping</option>
                    @foreach ($daftarTim as $tim)
                        <option value="{{ $tim }}">{{ $tim }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-2">
                <label class="form-label-custom mb-1" for="filterStatus">Status</label>
                <select id="filterStatus" class="form-select-custom">
                    <option value="">Semua</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Blokir (*)">Blokir (*)</option>
                </select>
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label-custom mb-1" for="searchPok">Pencarian Cepat</label>
                <div class="d-flex gap-2">
                    <div class="table-search-box flex-grow-1" style="max-width:none;">
                        <i class="bi bi-search table-search-icon"></i>
                        <input type="text" id="searchPok" class="table-search-input" placeholder="Cari kode MAK, akun, atau uraian...">
                    </div>
                    <button type="button" id="btnResetFilter" class="btn-table-action" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </button>
                </div>
            </div>
        </div>

        <hr class="my-3" style="border-color: var(--border-light);">

        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="small text-muted">
                Menampilkan <strong id="visibleCount" class="text-dark">{{ count($itemsPok) }}</strong> dari <strong>{{ count($itemsPok) }}</strong> baris sampel POK &bull;
                <span id="selectedInfo" class="fw-semibold" style="color: #0B3B2D;">0 item dipilih</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" id="btnBulkMapping" class="btn-custom btn-custom-secondary btn-custom-sm" data-bs-toggle="modal" data-bs-target="#modalMappingTim">
                    <i class="bi bi-diagram-3-fill"></i> Tetapkan ke Tim...
                    <span id="bulkCountBadge" class="badge rounded-pill bg-dark text-white ms-1">0</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Tabel Master Data POK -->
    <div class="table-card-custom">
        <div class="table-responsive">
            <table class="table-custom" id="tableMasterPok">
                <thead>
                    <tr>
                        <th style="width: 42px;">
                            <input type="checkbox" class="form-check-input-custom" id="checkAllPok" title="Pilih Semua">
                        </th>
                        <th>Kode MAK</th>
                        <th>Kegiatan &amp; Akun</th>
                        <th>Uraian Komponen</th>
                        <th>Tim Kerja PIC</th>
                        <th>Volume &amp; Harga</th>
                        <th>Pagu Awal &amp; Sisa</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($itemsPok as $item)
                        @php
                            $persenSisa = $item['pagu_awal'] > 0 ? round(($item['sisa'] / $item['pagu_awal']) * 100) : 0;
                            $persenTerpakai = 100 - $persenSisa;
                            $timLabel = $item['tim_pic'] ?? 'Belum Di-mapping';
                            $isBlocked = $item['status'] === 'Blokir (*)';
                        @endphp
                        <tr class="{{ $isBlocked ? 'row-blocked' : '' }}"
                            data-id="{{ $item['id'] }}"
                            data-kegiatan="{{ $item['kegiatan'] }}"
                            data-tim="{{ $timLabel }}"
                            data-status="{{ $item['status'] }}"
                            data-search="{{ strtolower($item['kode_mak'] . ' ' . $item['kegiatan'] . ' ' . $item['akun'] . ' ' . $item['uraian'] . ' ' . $timLabel) }}">
                            <td>
                                <input type="checkbox" class="form-check-input-custom pok-row-check" value="{{ $item['id'] }}">
                            </td>
                            <td>
                                <span class="mak-code">{{ $item['kode_mak'] }}</span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark small">{{ $item['kegiatan'] }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">{{ $item['akun'] }}</div>
                            </td>
                            <td style="white-space: normal; min-width: 240px;">
                                <div class="fw-semibold text-dark small">{{ $item['uraian'] }}</div>
                            </td>
                            <td class="cell-tim-pic">
                                @if ($item['tim_pic'])
                                    <span class="badge-pic mapped">
                                        <i class="bi bi-people-fill"></i> {{ $item['tim_pic'] }}
                                    </span>
                                @else
                                    <span class="badge-pic unmapped">
                                        <i class="bi bi-question-circle"></i> Belum Di-mapping
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold small text-dark">{{ $item['volume'] }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">@ Rp {{ number_format($item['harga_satuan'], 0, ',', '.') }}</div>
                            </td>
                            <td>
                                <div class="pagu-progress-wrap">
                                    <div class="d-flex justify-content-between small">
                                        <span class="fw-bold text-dark">Rp {{ number_format($item['sisa'], 0, ',', '.') }}</span>
                                        <span class="text-muted" style="font-size: 0.72rem;">{{ $persenSisa }}% sisa</span>
                                    </div>
                                    <div class="text-muted" style="font-size: 0.72rem;">
                                        Pagu: Rp {{ number_format($item['pagu_awal'], 0, ',', '.') }}
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar {{ $isBlocked ? 'bg-danger' : 'bg-forest-medium' }}"
                                             role="progressbar"
                                             style="width: {{ $isBlocked ? 100 : max(6, $persenTerpakai) }}%">
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if ($isBlocked)
                                    <span class="badge-table failed"><i class="bi bi-lock-fill me-1"></i> Blokir (*)</span>
                                @else
                                    <span class="badge-table success">Aktif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <button type="button"
                                        class="table-btn-action btn-quick-map"
                                        title="Mapping ke Tim"
                                        data-id="{{ $item['id'] }}"
                                        data-uraian="{{ $item['uraian'] }}"
                                        data-tim="{{ $item['tim_pic'] ?? '' }}">
                                    <i class="bi bi-diagram-3"></i>
                                </button>
                                <button type="button"
                                        class="table-btn-action btn-toggle-blokir"
                                        title="{{ $isBlocked ? 'Buka Blokir (*)' : 'Tandai Blokir (*)' }}"
                                        data-id="{{ $item['id'] }}">
                                    <i class="bi {{ $isBlocked ? 'bi-unlock' : 'bi-lock' }}"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div id="emptyPokState" class="text-center py-5 d-none">
            <i class="bi bi-search empty-state-icon d-block mb-2"></i>
            <h6 class="fw-bold">Tidak ada item POK yang cocok</h6>
            <p class="small text-muted mb-0">Coba ubah filter kegiatan, tim PIC, status, atau kata kunci pencarian.</p>
        </div>

        <div class="table-footer-control">
            <span class="table-pagination-info">Data dummy contoh 8 dari 589 item detail POK BPS Kabupaten Nagan Raya TA 2026</span>
            <nav aria-label="POK pagination">
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item disabled"><a class="page-link" href="#">Sebelumnya</a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link" href="#">Selanjutnya</a></li>
                </ul>
            </nav>
        </div>
    </div>

    <!-- =========================================================
         MODAL 1: IMPORT POK (EXCEL / CSV)
    ========================================================== -->
    <div class="modal fade" id="modalImportPok" tabindex="-1" aria-labelledby="modalImportPokLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-imo">
                <div class="modal-header modal-header-dark">
                    <div>
                        <h5 class="modal-title fw-bold" id="modalImportPokLabel">
                            <i class="bi bi-file-earmark-spreadsheet me-2 text-lime"></i>Import File POK (Excel / CSV)
                        </h5>
                        <div class="small" style="color: #b7d3c6;">Unggah dokumen POK dari SAKTI / SPAN untuk sinkronisasi pagu</div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formImportPok">
                    <div class="modal-body">
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label-custom">Tahun Anggaran</label>
                                <select class="form-select-custom">
                                    <option value="2026" selected>TA 2026 (Aktif)</option>
                                    <option value="2025">TA 2025</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label-custom">Revisi DIPA Ke-</label>
                                <input type="text" class="form-control-custom" value="Revisi ke-2 (POK Awal)">
                            </div>
                        </div>

                        <label class="imo-dropzone w-100 mb-3" for="filePokInput">
                            <input type="file" id="filePokInput" class="d-none" accept=".xlsx,.xls,.csv">
                            <div class="imo-dropzone-icon">
                                <i class="bi bi-cloud-arrow-up"></i>
                            </div>
                            <div class="fw-bold text-dark mb-1" id="filePokName">Klik untuk memilih file Excel / CSV POK</div>
                            <div class="small text-muted">Mendukung format <code>.xlsx</code>, <code>.xls</code>, atau <code>.csv</code> (maks. 10 MB)</div>
                        </label>

                        <div class="alert-custom alert-custom-primary mb-0">
                            <i class="bi bi-info-circle-fill alert-custom-icon"></i>
                            <div class="alert-custom-content small">
                                Baris dengan tanda bintang <strong>(*)</strong> pada file POK akan otomatis terdeteksi sebagai <strong>Pagu Terblokir</strong> sehingga tidak bisa diajukan oleh tim teknis.
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-custom btn-custom-primary">
                            <i class="bi bi-upload"></i> Proses Import (Simulasi)
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- =========================================================
         MODAL 2: MAPPING TIM KERJA PIC
    ========================================================== -->
    <div class="modal fade" id="modalMappingTim" tabindex="-1" aria-labelledby="modalMappingTimLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-imo">
                <div class="modal-header modal-header-dark">
                    <div>
                        <h5 class="modal-title fw-bold" id="modalMappingTimLabel">
                            <i class="bi bi-diagram-3-fill me-2 text-lime"></i>Tetapkan Item POK ke Tim Kerja PIC
                        </h5>
                        <div class="small" style="color: #b7d3c6;">Item yang di-mapping akan otomatis muncul di keranjang pengajuan tim</div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formMappingTim">
                    <div class="modal-body">
                        <div class="p-3 rounded-3 mb-3" style="background-color:#f8faf9;border:1px solid var(--border-light);">
                            <div class="small text-muted mb-1">Target Item POK:</div>
                            <div class="fw-bold text-dark" id="mappingTargetSummary">Belum ada item dipilih</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label-custom" for="selectTargetTim">Pilih Tim Kerja Penanggung Jawab (PIC)</label>
                            <select id="selectTargetTim" class="form-select-custom" required>
                                <option value="">-- Pilih Tim Kerja --</option>
                                @foreach ($daftarTim as $tim)
                                    <option value="{{ $tim }}">{{ $tim }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-0">
                            <label class="form-label-custom" for="catatanMapping">Catatan untuk Tim (Opsional)</label>
                            <textarea id="catatanMapping" rows="2" class="form-control-custom" placeholder="Contoh: Silakan gunakan untuk kegiatan triwulan IV..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-custom btn-custom-primary">
                            <i class="bi bi-check2-circle"></i> Simpan Mapping Tim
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
    const filterKegiatan = document.getElementById('filterKegiatan');
    const filterTim = document.getElementById('filterTim');
    const filterStatus = document.getElementById('filterStatus');
    const searchPok = document.getElementById('searchPok');
    const btnResetFilter = document.getElementById('btnResetFilter');
    const checkAllPok = document.getElementById('checkAllPok');
    const visibleCountEl = document.getElementById('visibleCount');
    const selectedInfoEl = document.getElementById('selectedInfo');
    const bulkCountBadge = document.getElementById('bulkCountBadge');
    const emptyState = document.getElementById('emptyPokState');
    const tableBody = document.querySelector('#tableMasterPok tbody');

    let activeSingleRowId = null;

    function getRows() {
        return Array.from(tableBody.querySelectorAll('tr'));
    }

    function applyFilters() {
        const kegVal = filterKegiatan.value;
        const timVal = filterTim.value;
        const statusVal = filterStatus.value;
        const qVal = searchPok.value.trim().toLowerCase();

        let visible = 0;
        getRows().forEach(row => {
            const matchKeg = !kegVal || row.dataset.kegiatan === kegVal;
            const matchTim = !timVal || row.dataset.tim === timVal;
            const matchStatus = !statusVal || row.dataset.status === statusVal;
            const matchSearch = !qVal || row.dataset.search.includes(qVal);

            const show = matchKeg && matchTim && matchStatus && matchSearch;
            row.classList.toggle('d-none', !show);
            if (show) visible++;
        });

        visibleCountEl.textContent = visible;
        emptyState.classList.toggle('d-none', visible > 0);
        updateSelectionUI();
    }

    function getCheckedRowIds() {
        return getRows()
            .filter(r => !r.classList.contains('d-none') && r.querySelector('.pok-row-check').checked)
            .map(r => r.dataset.id);
    }

    function updateSelectionUI() {
        const ids = getCheckedRowIds();
        selectedInfoEl.textContent = `${ids.length} item dipilih`;
        bulkCountBadge.textContent = ids.length;
        getRows().forEach(r => {
            const cb = r.querySelector('.pok-row-check');
            r.classList.toggle('row-checked', cb.checked);
        });
    }

    [filterKegiatan, filterTim, filterStatus].forEach(el => el.addEventListener('change', applyFilters));
    searchPok.addEventListener('input', applyFilters);

    btnResetFilter.addEventListener('click', function () {
        filterKegiatan.value = '';
        filterTim.value = '';
        filterStatus.value = '';
        searchPok.value = '';
        applyFilters();
    });

    checkAllPok.addEventListener('change', function () {
        const checked = this.checked;
        getRows().forEach(row => {
            if (!row.classList.contains('d-none')) {
                row.querySelector('.pok-row-check').checked = checked;
            }
        });
        updateSelectionUI();
    });

    tableBody.addEventListener('change', function (e) {
        if (e.target.classList.contains('pok-row-check')) {
            updateSelectionUI();
        }
    });

    // Bulk mapping button
    document.getElementById('btnBulkMapping').addEventListener('click', function () {
        activeSingleRowId = null;
        const ids = getCheckedRowIds();
        const summaryEl = document.getElementById('mappingTargetSummary');
        if (ids.length === 0) {
            summaryEl.innerHTML = '<span class="text-danger">Belum ada baris dicentang. Silakan centang checkbox di tabel atau pilih item secara satuan.</span>';
        } else {
            summaryEl.textContent = `${ids.length} item POK terpilih akan ditetapkan ke Tim Kerja PIC baru.`;
        }
    });

    // Single row quick mapping
    tableBody.addEventListener('click', function (e) {
        const mapBtn = e.target.closest('.btn-quick-map');
        if (mapBtn) {
            activeSingleRowId = mapBtn.dataset.id;
            document.getElementById('mappingTargetSummary').textContent = mapBtn.dataset.uraian;
            document.getElementById('selectTargetTim').value = mapBtn.dataset.tim || '';
            const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalMappingTim'));
            modal.show();
            return;
        }

        const lockBtn = e.target.closest('.btn-toggle-blokir');
        if (lockBtn) {
            const row = lockBtn.closest('tr');
            const currentlyBlocked = row.dataset.status === 'Blokir (*)';
            const newStatus = currentlyBlocked ? 'Aktif' : 'Blokir (*)';
            row.dataset.status = newStatus;
            row.classList.toggle('row-blocked', !currentlyBlocked);

            const statusTd = row.children[7];
            statusTd.innerHTML = currentlyBlocked
                ? '<span class="badge-table success">Aktif</span>'
                : '<span class="badge-table failed"><i class="bi bi-lock-fill me-1"></i> Blokir (*)</span>';

            lockBtn.title = currentlyBlocked ? 'Tandai Blokir (*)' : 'Buka Blokir (*)';
            lockBtn.innerHTML = currentlyBlocked ? '<i class="bi bi-lock"></i>' : '<i class="bi bi-unlock"></i>';

            showImoToast(`Status item diperbarui menjadi "${newStatus}".`, currentlyBlocked ? 'success' : 'warning');
            applyFilters();
        }
    });

    // Submit Mapping Tim
    document.getElementById('formMappingTim').addEventListener('submit', function (e) {
        e.preventDefault();
        const selectedTim = document.getElementById('selectTargetTim').value;
        if (!selectedTim) return;

        const targetIds = activeSingleRowId ? [activeSingleRowId] : getCheckedRowIds();
        if (targetIds.length === 0) {
            showImoToast('Pilih minimal 1 baris POK pada tabel terlebih dahulu.', 'warning');
            return;
        }

        targetIds.forEach(id => {
            const row = tableBody.querySelector(`tr[data-id="${id}"]`);
            if (!row) return;
            row.dataset.tim = selectedTim;
            const timCell = row.querySelector('.cell-tim-pic');
            timCell.innerHTML = `<span class="badge-pic mapped"><i class="bi bi-people-fill"></i> ${selectedTim}</span>`;
            const mapBtn = row.querySelector('.btn-quick-map');
            if (mapBtn) mapBtn.dataset.tim = selectedTim;
            row.querySelector('.pok-row-check').checked = false;
        });

        checkAllPok.checked = false;
        activeSingleRowId = null;
        updateSelectionUI();
        applyFilters();

        bootstrap.Modal.getInstance(document.getElementById('modalMappingTim')).hide();
        showImoToast(`${targetIds.length} item POK berhasil di-mapping ke ${selectedTim}.`, 'success');
    });

    // File POK input preview & submit simulation
    document.getElementById('filePokInput').addEventListener('change', function () {
        const nameEl = document.getElementById('filePokName');
        nameEl.textContent = this.files.length ? `File terpilih: ${this.files[0].name}` : 'Klik untuk memilih file Excel / CSV POK';
    });

    document.getElementById('formImportPok').addEventListener('submit', function (e) {
        e.preventDefault();
        bootstrap.Modal.getInstance(document.getElementById('modalImportPok')).hide();
        showImoToast('Simulasi import POK berhasil! 589 item detail terdeteksi (47 item blokir *).', 'success');
    });
});
</script>
@endpush
