@extends('layouts.app')

@section('title', 'Realisasi Anggaran - Verifikasi & Pencairan')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Verifikasi &amp; Pencairan Anggaran</h1>
            <p class="page-subtitle">Antrean pengajuan dana dari seluruh Tim Kerja teknis BPS Kabupaten Nagan Raya.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('spj.index') }}" class="btn-custom btn-custom-outline-primary">
                <i class="bi bi-file-earmark-check"></i> Ke Verifikasi SPJ
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card alert-green-card mb-0">
                <div>
                    <span class="alert-green-badge">Antrean Aktif</span>
                    <div class="small" style="color:#b7d3c6;">Total Pengajuan Masuk</div>
                    <div class="stat-value-money mt-1">Rp 18.342.000</div>
                </div>
                <div class="small" style="color:var(--brand-lime);">5 Pengajuan Bulan Ini</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-stat mb-0">
                <span class="stat-label">Menunggu Verifikasi</span>
                <div class="stat-value-money text-warning" id="countMenunggu">2 Pengajuan</div>
                <span class="small text-muted">Perlu pengecekan PPK / Bendahara</span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-stat mb-0">
                <span class="stat-label">Disetujui Siap Cair</span>
                <div class="stat-value-money" style="color:#0B3B2D;" id="countDisetujui">1 Pengajuan</div>
                <span class="small text-muted">Siap ditransfer Bendahara</span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-stat mb-0">
                <span class="stat-label">Sudah Dicairkan</span>
                <div class="stat-value-money text-success" id="countDicairkan">1 Pengajuan</div>
                <span class="small text-muted">Menunggu pertanggungjawaban SPJ</span>
            </div>
        </div>
    </div>

    <!-- Filter & Table -->
    <div class="table-card-custom">
        <div class="table-header-control">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button type="button" class="btn-custom btn-custom-primary btn-custom-sm filter-status-btn" data-status="">Semua</button>
                <button type="button" class="btn-custom btn-custom-light btn-custom-sm filter-status-btn" data-status="Menunggu Verifikasi">Menunggu Verifikasi</button>
                <button type="button" class="btn-custom btn-custom-light btn-custom-sm filter-status-btn" data-status="Disetujui">Disetujui</button>
                <button type="button" class="btn-custom btn-custom-light btn-custom-sm filter-status-btn" data-status="Revisi">Revisi</button>
                <button type="button" class="btn-custom btn-custom-light btn-custom-sm filter-status-btn" data-status="Dicairkan">Dicairkan</button>
            </div>
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input type="text" id="searchRealisasi" class="table-search-input" placeholder="Cari kode, tim, atau kegiatan...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-custom" id="tableRealisasi">
                <thead>
                    <tr>
                        <th>Kode &amp; Tanggal</th>
                        <th>Tim Kerja &amp; Pengaju</th>
                        <th>Kegiatan</th>
                        <th>Total Pengajuan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($antreanPengajuan as $row)
                        @php
                            $badgeClass = match($row['status']) {
                                'Menunggu Verifikasi' => 'pending',
                                'Disetujui', 'Dicairkan' => 'success',
                                'Revisi' => 'failed',
                                default => 'pending'
                            };
                        @endphp
                        <tr data-id="{{ $row['id'] }}"
                            data-status="{{ $row['status'] }}"
                            data-search="{{ strtolower($row['id'] . ' ' . $row['tim'] . ' ' . $row['pengaju'] . ' ' . $row['kegiatan']) }}"
                            data-json='@json($row)'>
                            <td>
                                <div class="table-order-id">{{ $row['id'] }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">{{ $row['tanggal'] }}</div>
                            </td>
                            <td>
                                <div class="table-user-cell">
                                    <div class="table-user-avatar d-flex align-items-center justify-content-center" style="background-color:#e9efef;color:#94a3b8;">
                                        <i class="bi bi-person fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="table-user-name">{{ $row['tim'] }}</div>
                                        <div class="table-user-sub">{{ $row['pengaju'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="white-space: normal; min-width: 240px;">
                                <div class="fw-bold text-dark small">{{ $row['kegiatan'] }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">{{ $row['jumlah_item'] }} item kebutuhan</div>
                                <div class="row-catatan-box mt-1 {{ $row['catatan'] ? '' : 'd-none' }}">
                                    <span class="badge bg-light text-dark border fw-normal text-wrap text-start" style="font-size:0.72rem;">
                                        <i class="bi bi-chat-left-text me-1"></i><span class="row-catatan-text">{{ $row['catatan'] }}</span>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="table-amount">Rp {{ number_format($row['total_nominal'], 0, ',', '.') }}</div>
                            </td>
                            <td class="cell-status">
                                <span class="badge-table {{ $badgeClass }}">{{ $row['status'] }}</span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex align-items-center gap-1 flex-wrap justify-content-end">
                                    <button type="button" class="btn-custom btn-custom-light btn-custom-sm btn-detail-mak">
                                        <i class="bi bi-code-square"></i> Detail MAK
                                    </button>
                                    <button type="button" class="btn-custom btn-custom-primary btn-custom-sm btn-setujui {{ in_array($row['status'], ['Disetujui', 'Dicairkan']) ? 'd-none' : '' }}">
                                        <i class="bi bi-check-lg"></i> Setujui
                                    </button>
                                    <button type="button" class="btn-custom btn-custom-outline-danger btn-custom-sm btn-revisi {{ $row['status'] === 'Dicairkan' ? 'd-none' : '' }}">
                                        <i class="bi bi-arrow-return-left"></i> Revisi
                                    </button>
                                    <button type="button" class="btn-custom btn-custom-secondary btn-custom-sm btn-cairkan {{ $row['status'] === 'Disetujui' ? '' : 'd-none' }}">
                                        <i class="bi bi-cash-stack"></i> Cairkan Dana
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- =========================================================
         MODAL DETAIL RINCIAN KODE MAK
    ========================================================== -->
    <div class="modal fade" id="modalDetailMak" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content modal-imo">
                <div class="modal-header modal-header-dark">
                    <div>
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-code-square me-2 text-lime"></i>Rincian Kode MAK Pengajuan
                        </h5>
                        <div class="small" style="color: #b7d3c6;" id="makModalSubtitle">-</div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3 p-3 rounded-3" style="background:#f8faf9;border:1px solid var(--border-light);">
                        <div class="col-md-4">
                            <div class="small text-muted">Kode Pengajuan</div>
                            <div class="fw-bold text-dark" id="makModalKode">-</div>
                        </div>
                        <div class="col-md-4">
                            <div class="small text-muted">Tim Kerja / Pengaju</div>
                            <div class="fw-bold text-dark" id="makModalTim">-</div>
                        </div>
                        <div class="col-md-4">
                            <div class="small text-muted">Total Diajukan</div>
                            <div class="fw-bold" style="color:#0B3B2D;" id="makModalTotal">-</div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode MAK</th>
                                    <th>Akun &amp; Uraian</th>
                                    <th>Volume</th>
                                    <th class="text-end">Harga Satuan</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="makModalTableBody"></tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- =========================================================
         MODAL CATATAN REVISI
    ========================================================== -->
    <div class="modal fade" id="modalRevisi" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-imo">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-danger">
                        <i class="bi bi-exclamation-octagon-fill me-2"></i>Kembalikan Pengajuan untuk Revisi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formRevisi">
                    <div class="modal-body">
                        <div class="small text-muted mb-2">Pengajuan: <strong class="text-dark" id="revisiTargetLabel">-</strong></div>
                        <label class="form-label-custom" for="inputCatatanRevisi">Catatan Revisi untuk Tim Teknis</label>
                        <textarea id="inputCatatanRevisi" class="form-control-custom" rows="3" placeholder="Tuliskan bagian yang perlu diperbaiki (misal: volume konsumsi melebihi jadwal pelatihan)..." required></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-custom btn-custom-danger">
                            <i class="bi bi-send"></i> Kirim Catatan Revisi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- =========================================================
         MODAL KONFIRMASI PENCAIRAN DANA
    ========================================================== -->
    <div class="modal fade" id="modalCairkan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-imo">
                <div class="modal-header modal-header-dark">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-cash-stack me-2 text-lime"></i>Konfirmasi Pencairan Dana
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formCairkan">
                    <div class="modal-body">
                        <div class="p-3 rounded-3 mb-3" style="background:#f8faf9;border:1px solid var(--border-light);">
                            <div class="small text-muted">Kegiatan &amp; Tim</div>
                            <div class="fw-bold text-dark" id="cairTargetLabel">-</div>
                            <div class="fs-5 fw-bold mt-1" style="color:#0B3B2D;" id="cairTargetNominal">-</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Metode Pencairan</label>
                            <select class="form-select-custom">
                                <option>Transfer Rekening Bendahara (UP / TUP)</option>
                                <option>Pembayaran Langsung (LS Bendahara)</option>
                                <option>Tunai Kas Bendahara</option>
                            </select>
                        </div>
                        <div class="mb-0">
                            <label class="form-label-custom">Nomor Bukti / Referensi Transfer</label>
                            <input type="text" id="inputRefCair" class="form-control-custom" value="TRF-BPS1115-2026-089" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-custom btn-custom-primary">
                            <i class="bi bi-check2-all"></i> Konfirmasi Cairkan Dana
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
    const tbody = document.querySelector('#tableRealisasi tbody');
    const searchInput = document.getElementById('searchRealisasi');
    const filterBtns = document.querySelectorAll('.filter-status-btn');
    let currentFilterStatus = '';
    let activeRow = null;

    const formatRupiah = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');

    function updateSummaryCounts() {
        const rows = Array.from(tbody.querySelectorAll('tr'));
        const menunggu = rows.filter(r => r.dataset.status === 'Menunggu Verifikasi').length;
        const disetujui = rows.filter(r => r.dataset.status === 'Disetujui').length;
        const dicairkan = rows.filter(r => r.dataset.status === 'Dicairkan').length;
        document.getElementById('countMenunggu').textContent = `${menunggu} Pengajuan`;
        document.getElementById('countDisetujui').textContent = `${disetujui} Pengajuan`;
        document.getElementById('countDicairkan').textContent = `${dicairkan} Pengajuan`;
    }

    function applyFilter() {
        const q = searchInput.value.trim().toLowerCase();
        tbody.querySelectorAll('tr').forEach(row => {
            const matchStatus = !currentFilterStatus || row.dataset.status === currentFilterStatus;
            const matchQ = !q || row.dataset.search.includes(q);
            row.classList.toggle('d-none', !(matchStatus && matchQ));
        });
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            filterBtns.forEach(b => {
                b.classList.remove('btn-custom-primary');
                b.classList.add('btn-custom-light');
            });
            this.classList.remove('btn-custom-light');
            this.classList.add('btn-custom-primary');
            currentFilterStatus = this.dataset.status;
            applyFilter();
        });
    });

    searchInput.addEventListener('input', applyFilter);

    tbody.addEventListener('click', function (e) {
        const row = e.target.closest('tr');
        if (!row) return;
        const data = JSON.parse(row.dataset.json);

        // Detail MAK
        if (e.target.closest('.btn-detail-mak')) {
            document.getElementById('makModalSubtitle').textContent = data.kegiatan;
            document.getElementById('makModalKode').textContent = data.id;
            document.getElementById('makModalTim').textContent = `${data.tim} (${data.pengaju})`;
            document.getElementById('makModalTotal').textContent = formatRupiah(data.total_nominal);

            const bodyEl = document.getElementById('makModalTableBody');
            bodyEl.innerHTML = data.rincian_mak.map(item => `
                <tr>
                    <td><span class="mak-code">${item.kode_mak}</span></td>
                    <td>
                        <div class="fw-bold small text-dark">${item.uraian}</div>
                        <div class="text-muted" style="font-size:0.75rem;">${item.akun}</div>
                    </td>
                    <td class="small fw-semibold">${item.volume}</td>
                    <td class="text-end small">${formatRupiah(item.harga)}</td>
                    <td class="text-end fw-bold small">${formatRupiah(item.subtotal)}</td>
                </tr>
            `).join('');

            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalDetailMak')).show();
            return;
        }

        // Setujui
        if (e.target.closest('.btn-setujui')) {
            row.dataset.status = 'Disetujui';
            row.querySelector('.cell-status').innerHTML = '<span class="badge-table success">Disetujui</span>';
            row.querySelector('.btn-setujui').classList.add('d-none');
            row.querySelector('.btn-cairkan').classList.remove('d-none');
            const catatanBox = row.querySelector('.row-catatan-box');
            catatanBox.classList.remove('d-none');
            row.querySelector('.row-catatan-text').textContent = 'Disetujui Bendahara & PPK, siap dicairkan.';
            updateSummaryCounts();
            applyFilter();
            showImoToast(`Pengajuan ${data.id} (${data.tim}) disetujui. Silakan lanjutkan pencairan dana.`, 'success');
            return;
        }

        // Revisi
        if (e.target.closest('.btn-revisi')) {
            activeRow = row;
            document.getElementById('revisiTargetLabel').textContent = `${data.id} — ${data.kegiatan} (${data.tim})`;
            document.getElementById('inputCatatanRevisi').value = '';
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalRevisi')).show();
            return;
        }

        // Cairkan Dana
        if (e.target.closest('.btn-cairkan')) {
            activeRow = row;
            document.getElementById('cairTargetLabel').textContent = `${data.kegiatan} (${data.tim})`;
            document.getElementById('cairTargetNominal').textContent = formatRupiah(data.total_nominal);
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalCairkan')).show();
        }
    });

    document.getElementById('formRevisi').addEventListener('submit', function (e) {
        e.preventDefault();
        if (!activeRow) return;
        const note = document.getElementById('inputCatatanRevisi').value.trim();
        activeRow.dataset.status = 'Revisi';
        activeRow.querySelector('.cell-status').innerHTML = '<span class="badge-table failed">Revisi</span>';
        activeRow.querySelector('.btn-setujui').classList.remove('d-none');
        activeRow.querySelector('.btn-cairkan').classList.add('d-none');
        activeRow.querySelector('.row-catatan-box').classList.remove('d-none');
        activeRow.querySelector('.row-catatan-text').textContent = `Revisi: ${note}`;

        bootstrap.Modal.getInstance(document.getElementById('modalRevisi')).hide();
        updateSummaryCounts();
        applyFilter();
        showImoToast(`Catatan revisi telah dikirim ke tim pengaju (${activeRow.dataset.id}).`, 'warning');
    });

    document.getElementById('formCairkan').addEventListener('submit', function (e) {
        e.preventDefault();
        if (!activeRow) return;
        const ref = document.getElementById('inputRefCair').value.trim();
        activeRow.dataset.status = 'Dicairkan';
        activeRow.querySelector('.cell-status').innerHTML = '<span class="badge-table success">Dicairkan</span>';
        activeRow.querySelector('.btn-setujui').classList.add('d-none');
        activeRow.querySelector('.btn-revisi').classList.add('d-none');
        activeRow.querySelector('.btn-cairkan').classList.add('d-none');
        activeRow.querySelector('.row-catatan-box').classList.remove('d-none');
        activeRow.querySelector('.row-catatan-text').textContent = `Dana dicairkan (Ref: ${ref}). Menunggu SPJ tim.`;

        bootstrap.Modal.getInstance(document.getElementById('modalCairkan')).hide();
        updateSummaryCounts();
        applyFilter();
        showImoToast(`Dana untuk ${activeRow.dataset.id} berhasil dicairkan! Status berpindah ke Menunggu SPJ.`, 'success');
    });
});
</script>
@endpush
