@extends('layouts.app')

@section('title', 'Realisasi Anggaran - Verifikasi & Pencairan')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Verifikasi &amp; Pencairan Anggaran</h1>
            <p class="page-subtitle">Antrean pengajuan dana dari tabel <code>pengajuan_honor</code> database <code>imobps</code>.</p>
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
                    <div class="stat-value-money mt-1">Rp {{ number_format($ringkasan['total_masuk'], 0, ',', '.') }}</div>
                </div>
                <div class="small" style="color:var(--brand-lime);">{{ $ringkasan['jumlah_masuk'] }} Pengajuan Tercatat</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-stat mb-0">
                <span class="stat-label">Antrean Berjalan</span>
                <div class="stat-value-money text-warning">{{ $ringkasan['menunggu'] }} Pengajuan</div>
                <span class="small text-muted">Menunggu proses tahap 1–3 ({{ $ringkasan['pending'] }} pending)</span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-stat mb-0">
                <span class="stat-label">Disetujui Siap Cair</span>
                <div class="stat-value-money" style="color:#0B3B2D;">{{ $ringkasan['disetujui'] }} Pengajuan</div>
                <span class="small text-muted">Siap ditransfer Bendahara</span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-stat mb-0">
                <span class="stat-label">Sudah Dicairkan</span>
                <div class="stat-value-money text-success">{{ $ringkasan['dicairkan'] }} Pengajuan</div>
                <span class="small text-muted">Menunggu / Selesai SPJ</span>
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
                <button type="button" class="btn-custom btn-custom-light btn-custom-sm filter-status-btn" data-status="Revisi">Pending / Revisi</button>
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
                        <th>Antrian &amp; Kode</th>
                        <th>Tim Kerja &amp; Pengaju</th>
                        <th>Kegiatan &amp; Tahap</th>
                        <th>Total Pengajuan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($antreanPengajuan as $row)
                        @php
                            $badgeClass = match ($row->status) {
                                'Menunggu Verifikasi' => 'pending',
                                'Disetujui', 'Dicairkan', 'Selesai' => 'success',
                                'Revisi' => 'failed',
                                default => 'pending'
                            };
                            $rincianMak = $row->details->map(function ($d) {
                                $a = $d->anggaran;
                                return [
                                    'kode_mak' => $a?->kode_mak ?? '-',
                                    'akun' => $a ? "{$a->kode_belanja} {$a->belanja}" : '-',
                                    'uraian' => $a?->detail_belanja ?? '-',
                                    'volume' => "{$d->volume_diajukan} " . ($a?->satuan ?? 'Unit'),
                                    'harga' => (float) $d->harga_satuan,
                                    'subtotal' => (float) $d->subtotal,
                                ];
                            })->values();
                            $payload = [
                                'id' => $row->id,
                                'kode' => $row->kode_pengajuan ?: ('PGJ-' . $row->id),
                                'tim' => $row->tim?->nama_tim ?? '-',
                                'pengaju' => $row->pegawai?->nama ?? '-',
                                'kegiatan' => $row->nama_kegiatan,
                                'total_nominal' => (float) $row->nominal,
                                'rincian_mak' => $rincianMak,
                            ];
                        @endphp
                        <tr data-status="{{ $row->status }}"
                            data-search="{{ strtolower(($row->kode_pengajuan ?? '') . ' ' . ($row->tim?->nama_tim ?? '') . ' ' . ($row->pegawai?->nama ?? '') . ' ' . $row->nama_kegiatan) }}"
                            data-json="{{ json_encode($payload) }}">
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if ($row->antrian && !$row->is_pending && in_array($row->status, ['Menunggu Verifikasi', 'Disetujui']))
                                        <span class="badge rounded-3 px-2 py-1 fw-bold" style="background:#0B3B2D;color:#B4F105;">#{{ str_pad((string) $row->antrian, 2, '0', STR_PAD_LEFT) }}</span>
                                    @elseif ($row->is_pending)
                                        <span class="badge rounded-3 px-2 py-1 fw-bold bg-warning-subtle text-warning-emphasis">PENDING</span>
                                    @endif
                                    <div>
                                        <div class="table-order-id">
                                            {{ $row->kode_pengajuan ?: ('PGJ-' . $row->id) }}
                                            @if ($row->revisi_ke > 0)
                                                <span class="badge bg-warning-subtle text-warning-emphasis">-R{{ $row->revisi_ke }}</span>
                                            @endif
                                        </div>
                                        <div class="text-muted" style="font-size: 0.74rem;">{{ $row->created_at?->format('d M Y') ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="table-user-cell">
                                    <div class="table-user-avatar d-flex align-items-center justify-content-center" style="background-color:#e9efef;color:#94a3b8;">
                                        <i class="bi bi-person fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="table-user-name">{{ $row->tim?->nama_tim ?? '-' }}</div>
                                        <div class="table-user-sub">{{ $row->pegawai?->nama ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="white-space: normal; min-width: 240px;">
                                <div class="fw-bold text-dark small">{{ $row->nama_kegiatan }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    Tahap {{ $row->tahap }}/4: <strong style="color:#0B3B2D;">{{ $row->tahap_label }}</strong> &bull; {{ $row->details->count() }} item
                                </div>
                                @if ($row->catatan_revisi)
                                    <div class="mt-1">
                                        <span class="badge bg-light text-dark border fw-normal text-wrap text-start" style="font-size:0.72rem;">
                                            <i class="bi bi-chat-left-text me-1"></i>{{ $row->catatan_revisi }}
                                        </span>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="table-amount">Rp {{ number_format($row->nominal, 0, ',', '.') }}</div>
                            </td>
                            <td>
                                <span class="badge-table {{ $badgeClass }}">{{ $row->status }}</span>
                                @if ($row->is_pending)
                                    <div class="small mt-1 fw-bold {{ $row->pemilik_aksi === 'admin' ? 'text-primary' : 'text-danger' }}" style="font-size:0.72rem;">
                                        {{ $row->pemilik_aksi === 'admin' ? 'Menunggu Konfirmasi Admin' : 'Menunggu Perbaikan Tim' }}
                                    </div>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex align-items-center gap-1 flex-wrap justify-content-end">
                                    <button type="button" class="btn-custom btn-custom-light btn-custom-sm btn-detail-mak">
                                        <i class="bi bi-code-square"></i> Detail MAK
                                    </button>

                                    @if ($row->is_pending)
                                        <form method="POST" action="{{ route('realisasi.kembalikan', $row->id) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn-custom btn-custom-primary btn-custom-sm">
                                                <i class="bi bi-arrow-repeat"></i> Kembalikan ke Antrian (-R{{ $row->revisi_ke + 1 }})
                                            </button>
                                        </form>
                                    @elseif ($row->status === 'Menunggu Verifikasi')
                                        <form method="POST" action="{{ route('realisasi.setujui', $row->id) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn-custom btn-custom-primary btn-custom-sm">
                                                <i class="bi bi-check-lg"></i> {{ $row->tahap < 3 ? 'Lanjut Tahap' : 'Setujui' }}
                                            </button>
                                        </form>
                                        <button type="button" class="btn-custom btn-custom-outline-danger btn-custom-sm btn-revisi" data-action="{{ route('realisasi.revisi', $row->id) }}">
                                            <i class="bi bi-arrow-return-left"></i> Revisi
                                        </button>
                                    @elseif ($row->status === 'Disetujui')
                                        <button type="button" class="btn-custom btn-custom-secondary btn-custom-sm btn-cairkan" data-action="{{ route('realisasi.cairkan', $row->id) }}">
                                            <i class="bi bi-cash-stack"></i> Cairkan Dana
                                        </button>
                                        <button type="button" class="btn-custom btn-custom-outline-danger btn-custom-sm btn-revisi" data-action="{{ route('realisasi.revisi', $row->id) }}">
                                            <i class="bi bi-arrow-return-left"></i> Revisi
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted small">Belum ada pengajuan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL DETAIL RINCIAN KODE MAK -->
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

    <!-- MODAL CATATAN REVISI -->
    <div class="modal fade" id="modalRevisi" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-imo">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-danger">
                        <i class="bi bi-exclamation-octagon-fill me-2"></i>Keluarkan dari Antrian untuk Revisi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" id="formRevisi">
                    @csrf
                    <div class="modal-body">
                        <div class="small text-muted mb-2">Pengajuan: <strong class="text-dark" id="revisiTargetLabel">-</strong></div>
                        <label class="form-label-custom" for="inputCatatanRevisi">Catatan Revisi untuk Tim Teknis</label>
                        <textarea id="inputCatatanRevisi" name="catatan_revisi" class="form-control-custom" rows="3" placeholder="Tuliskan bagian yang perlu diperbaiki..." required></textarea>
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

    <!-- MODAL KONFIRMASI PENCAIRAN DANA -->
    <div class="modal fade" id="modalCairkan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-imo">
                <div class="modal-header modal-header-dark">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-cash-stack me-2 text-lime"></i>Konfirmasi Pencairan Dana
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" id="formCairkan">
                    @csrf
                    <div class="modal-body">
                        <div class="p-3 rounded-3 mb-3" style="background:#f8faf9;border:1px solid var(--border-light);">
                            <div class="small text-muted">Kegiatan &amp; Tim</div>
                            <div class="fw-bold text-dark" id="cairTargetLabel">-</div>
                            <div class="fs-5 fw-bold mt-1" style="color:#0B3B2D;" id="cairTargetNominal">-</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Metode Pencairan</label>
                            <select name="metode" class="form-select-custom">
                                <option>Transfer Rekening Bendahara (UP / TUP)</option>
                                <option>Pembayaran Langsung (LS Bendahara)</option>
                                <option>Tunai Kas Bendahara</option>
                            </select>
                        </div>
                        <div class="mb-0">
                            <label class="form-label-custom">Nomor Bukti / Referensi Transfer</label>
                            <input type="text" id="inputRefCair" name="no_referensi" class="form-control-custom" value="TRF-BPS1115-{{ date('Y-His') }}" required>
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

    const formatRupiah = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');

    function applyFilter() {
        const q = searchInput.value.trim().toLowerCase();
        tbody.querySelectorAll('tr[data-status]').forEach(row => {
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
        const row = e.target.closest('tr[data-json]');
        if (!row) return;
        const data = JSON.parse(row.dataset.json);

        if (e.target.closest('.btn-detail-mak')) {
            document.getElementById('makModalSubtitle').textContent = data.kegiatan;
            document.getElementById('makModalKode').textContent = data.kode;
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

        const revBtn = e.target.closest('.btn-revisi');
        if (revBtn) {
            document.getElementById('formRevisi').action = revBtn.dataset.action;
            document.getElementById('revisiTargetLabel').textContent = `${data.kode} — ${data.kegiatan} (${data.tim})`;
            document.getElementById('inputCatatanRevisi').value = '';
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalRevisi')).show();
            return;
        }

        const cairBtn = e.target.closest('.btn-cairkan');
        if (cairBtn) {
            document.getElementById('formCairkan').action = cairBtn.dataset.action;
            document.getElementById('cairTargetLabel').textContent = `${data.kegiatan} (${data.tim})`;
            document.getElementById('cairTargetNominal').textContent = formatRupiah(data.total_nominal);
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalCairkan')).show();
        }
    });
});
</script>
@endpush
