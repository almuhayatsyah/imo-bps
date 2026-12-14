@extends('layouts.app')

@section('title', 'Lihat Anggaran (Master POK)')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Master Data Anggaran (POK)</h1>
            <p class="page-subtitle">Data langsung dari tabel <code>anggaran</code> (592 item POK BPS Kabupaten Nagan Raya). Atur mapping Tim PIC &amp; status blokir (*).</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" class="btn-custom btn-custom-primary" data-bs-toggle="modal" data-bs-target="#modalImportPok">
                <i class="bi bi-file-earmark-arrow-up"></i> + Import POK (Excel/CSV)
            </button>
        </div>
    </div>

    <!-- 3 Kartu Ringkasan Atas -->
    <div class="row g-4 mb-4">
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
                        <i class="bi bi-unlock-fill"></i> {{ $ringkasan['item_aktif'] }} Item Aktif
                    </span>
                </div>
            </div>
        </div>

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
        <form method="GET" action="{{ route('anggaran.index') }}" class="row g-3 align-items-end">
            <div class="col-12 col-md-3">
                <label class="form-label-custom mb-1" for="filterKegiatan">Pilih Kegiatan</label>
                <select id="filterKegiatan" name="kegiatan" class="form-select-custom" onchange="this.form.submit()">
                    <option value="">Semua Kegiatan ({{ $ringkasan['total_kegiatan'] }})</option>
                    @foreach ($daftarKegiatan as $keg)
                        <option value="{{ $keg->kode_kegiatan }}" {{ request('kegiatan') === $keg->kode_kegiatan ? 'selected' : '' }}>
                            {{ $keg->kode_kegiatan }} - {{ \Illuminate\Support\Str::limit($keg->kegiatan, 40) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label-custom mb-1" for="filterTim">Pilih Tim PIC</label>
                <select id="filterTim" name="tim" class="form-select-custom" onchange="this.form.submit()">
                    <option value="">Semua Tim PIC</option>
                    <option value="unmapped" {{ request('tim') === 'unmapped' ? 'selected' : '' }}>Belum Di-mapping</option>
                    @foreach ($daftarTim as $tim)
                        <option value="{{ $tim->id }}" {{ (string) request('tim') === (string) $tim->id ? 'selected' : '' }}>
                            {{ $tim->nama_tim }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-2">
                <label class="form-label-custom mb-1" for="filterStatus">Status</label>
                <select id="filterStatus" name="status" class="form-select-custom" onchange="this.form.submit()">
                    <option value="">Semua</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="blokir" {{ request('status') === 'blokir' ? 'selected' : '' }}>Blokir (*)</option>
                </select>
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label-custom mb-1" for="searchPok">Pencarian Cepat</label>
                <div class="d-flex gap-2">
                    <div class="table-search-box flex-grow-1" style="max-width:none;">
                        <i class="bi bi-search table-search-icon"></i>
                        <input type="text" id="searchPok" name="q" value="{{ request('q') }}" class="table-search-input" placeholder="Cari kode RO/belanja atau uraian...">
                    </div>
                    <button type="submit" class="btn-custom btn-custom-primary btn-custom-sm" title="Cari">
                        <i class="bi bi-search"></i>
                    </button>
                    <a href="{{ route('anggaran.index') }}" class="btn-table-action" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </div>
        </form>

        <hr class="my-3" style="border-color: var(--border-light);">

        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="small text-muted">
                Menampilkan <strong class="text-dark">{{ $itemsPok->firstItem() ?? 0 }}–{{ $itemsPok->lastItem() ?? 0 }}</strong> dari
                <strong class="text-dark">{{ $itemsPok->total() }}</strong> item POK &bull;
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
                    @forelse ($itemsPok as $item)
                        @php
                            $sisa = $item->sisa;
                            $pagu = (float) $item->nominal_anggaran;
                            $persenSisa = $pagu > 0 ? round(($sisa / $pagu) * 100) : 0;
                            $persenTerpakai = 100 - $persenSisa;
                            $isBlocked = (bool) $item->is_blocked;
                        @endphp
                        <tr class="{{ $isBlocked ? 'row-blocked' : '' }}" data-id="{{ $item->id }}">
                            <td>
                                <input type="checkbox" class="form-check-input-custom pok-row-check" value="{{ $item->id }}">
                            </td>
                            <td>
                                <span class="mak-code">{{ $item->kode_mak }}</span>
                            </td>
                            <td style="white-space: normal; min-width: 220px;">
                                <div class="fw-bold text-dark small">{{ $item->kode_kegiatan }} - {{ \Illuminate\Support\Str::limit($item->kegiatan, 45) }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">{{ $item->kode_belanja }} {{ \Illuminate\Support\Str::limit($item->belanja, 42) }}</div>
                            </td>
                            <td style="white-space: normal; min-width: 240px;">
                                <div class="fw-semibold text-dark small">{{ $item->detail_belanja ?: $item->komponen }}</div>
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
                            <td>
                                <div class="fw-bold small text-dark">{{ $item->volume }} {{ $item->satuan }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">@ Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</div>
                            </td>
                            <td>
                                <div class="pagu-progress-wrap">
                                    <div class="d-flex justify-content-between small">
                                        <span class="fw-bold text-dark">Rp {{ number_format($sisa, 0, ',', '.') }}</span>
                                        <span class="text-muted" style="font-size: 0.72rem;">{{ $persenSisa }}% sisa</span>
                                    </div>
                                    <div class="text-muted" style="font-size: 0.72rem;">
                                        Pagu: Rp {{ number_format($pagu, 0, ',', '.') }}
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
                                <div class="d-inline-flex gap-1">
                                    <button type="button"
                                            class="table-btn-action btn-quick-map"
                                            title="Mapping ke Tim"
                                            data-id="{{ $item->id }}"
                                            data-uraian="{{ $item->detail_belanja ?: $item->komponen }}"
                                            data-tim-id="{{ $item->tim_id ?? '' }}">
                                        <i class="bi bi-diagram-3"></i>
                                    </button>
                                    <form method="POST" action="{{ route('anggaran.toggle-blokir', $item->id) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="table-btn-action"
                                                title="{{ $isBlocked ? 'Buka Blokir (*)' : 'Tandai Blokir (*)' }}">
                                            <i class="bi {{ $isBlocked ? 'bi-unlock' : 'bi-lock' }}"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="bi bi-search empty-state-icon d-block mb-2"></i>
                                <h6 class="fw-bold">Tidak ada item POK yang cocok</h6>
                                <p class="small text-muted mb-0">Coba ubah filter kegiatan, tim PIC, status, atau kata kunci pencarian.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer-control">
            <span class="table-pagination-info">
                Menampilkan {{ $itemsPok->firstItem() ?? 0 }} sampai {{ $itemsPok->lastItem() ?? 0 }} dari {{ $itemsPok->total() }} entri POK
            </span>
            <div>
                {{ $itemsPok->links() }}
            </div>
        </div>
    </div>

    <!-- MODAL 1: IMPORT POK (EXCEL / CSV) -->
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
                                Saat ini <strong>{{ $ringkasan['total_item'] }} item POK</strong> sudah terpasang di tabel <code>anggaran</code> database <code>imobps</code>.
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

    <!-- MODAL 2: MAPPING TIM KERJA PIC -->
    <div class="modal fade" id="modalMappingTim" tabindex="-1" aria-labelledby="modalMappingTimLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-imo">
                <div class="modal-header modal-header-dark">
                    <div>
                        <h5 class="modal-title fw-bold" id="modalMappingTimLabel">
                            <i class="bi bi-diagram-3-fill me-2 text-lime"></i>Tetapkan Item POK ke Tim Kerja PIC
                        </h5>
                        <div class="small" style="color: #b7d3c6;">Item yang di-mapping langsung tersimpan ke database dan muncul di keranjang tim</div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('anggaran.mapping') }}" id="formMappingTim">
                    @csrf
                    <div id="mappingHiddenInputs"></div>
                    <div class="modal-body">
                        <div class="p-3 rounded-3 mb-3" style="background-color:#f8faf9;border:1px solid var(--border-light);">
                            <div class="small text-muted mb-1">Target Item POK:</div>
                            <div class="fw-bold text-dark" id="mappingTargetSummary">Belum ada item dipilih</div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label-custom" for="selectTargetTim">Pilih Tim Kerja Penanggung Jawab (PIC)</label>
                            <select id="selectTargetTim" name="tim_id" class="form-select-custom" required>
                                <option value="">-- Pilih Tim Kerja --</option>
                                @foreach ($daftarTim as $tim)
                                    <option value="{{ $tim->id }}">{{ $tim->nama_tim }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="btnSubmitMapping" class="btn-custom btn-custom-primary">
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
    const checkAllPok = document.getElementById('checkAllPok');
    const selectedInfoEl = document.getElementById('selectedInfo');
    const bulkCountBadge = document.getElementById('bulkCountBadge');
    const tableBody = document.querySelector('#tableMasterPok tbody');
    const hiddenInputsWrap = document.getElementById('mappingHiddenInputs');
    const summaryEl = document.getElementById('mappingTargetSummary');
    const btnSubmitMapping = document.getElementById('btnSubmitMapping');

    function getRows() {
        return Array.from(tableBody.querySelectorAll('tr[data-id]'));
    }

    function getCheckedIds() {
        return getRows()
            .filter(r => r.querySelector('.pok-row-check')?.checked)
            .map(r => r.dataset.id);
    }

    function populateHiddenIds(ids) {
        hiddenInputsWrap.innerHTML = '';
        ids.forEach(id => {
            const inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = 'anggaran_ids[]';
            inp.value = id;
            hiddenInputsWrap.appendChild(inp);
        });
        btnSubmitMapping.disabled = ids.length === 0;
    }

    function updateSelectionUI() {
        const ids = getCheckedIds();
        selectedInfoEl.textContent = `${ids.length} item dipilih`;
        bulkCountBadge.textContent = ids.length;
        getRows().forEach(r => {
            const cb = r.querySelector('.pok-row-check');
            if (cb) r.classList.toggle('row-checked', cb.checked);
        });
    }

    if (checkAllPok) {
        checkAllPok.addEventListener('change', function () {
            const checked = this.checked;
            getRows().forEach(row => {
                const cb = row.querySelector('.pok-row-check');
                if (cb) cb.checked = checked;
            });
            updateSelectionUI();
        });
    }

    tableBody.addEventListener('change', function (e) {
        if (e.target.classList.contains('pok-row-check')) {
            updateSelectionUI();
        }
    });

    document.getElementById('btnBulkMapping').addEventListener('click', function () {
        const ids = getCheckedIds();
        populateHiddenIds(ids);
        if (ids.length === 0) {
            summaryEl.innerHTML = '<span class="text-danger">Belum ada baris dicentang. Silakan centang checkbox di tabel atau klik tombol mapping di kolom Aksi.</span>';
        } else {
            summaryEl.textContent = `${ids.length} item POK terpilih akan ditetapkan ke Tim Kerja PIC.`;
        }
    });

    tableBody.addEventListener('click', function (e) {
        const mapBtn = e.target.closest('.btn-quick-map');
        if (!mapBtn) return;

        populateHiddenIds([mapBtn.dataset.id]);
        summaryEl.textContent = mapBtn.dataset.uraian;
        document.getElementById('selectTargetTim').value = mapBtn.dataset.timId || '';
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalMappingTim')).show();
    });

    document.getElementById('filePokInput').addEventListener('change', function () {
        const nameEl = document.getElementById('filePokName');
        nameEl.textContent = this.files.length ? `File terpilih: ${this.files[0].name}` : 'Klik untuk memilih file Excel / CSV POK';
    });

    document.getElementById('formImportPok').addEventListener('submit', function (e) {
        e.preventDefault();
        bootstrap.Modal.getInstance(document.getElementById('modalImportPok')).hide();
        window.showImoToast('Simulasi import POK selesai. Gunakan PHPExcel/Csv importer jika ingin menambah file baru.', 'info');
    });
});
</script>
@endpush
