@extends('layouts.app')

@section('title', 'Verifikasi SPJ')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Verifikasi Pertanggungjawaban (SPJ)</h1>
            <p class="page-subtitle">Periksa realisasi riil, sisa kembalian dana, serta kelengkapan lampiran SPJ dari database <code>imobps</code>.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('realisasi.index') }}" class="btn-custom btn-custom-outline-primary">
                <i class="bi bi-arrow-left"></i> Kembali ke Realisasi
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card alert-green-card mb-0">
                <div>
                    <span class="alert-green-badge">Monitoring SPJ</span>
                    <div class="small" style="color:#b7d3c6;">Total Dana Dicairkan</div>
                    <div class="stat-value-money mt-1">Rp {{ number_format($ringkasan['total_dicairkan'], 0, ',', '.') }}</div>
                </div>
                <div class="small" style="color:var(--brand-lime);">{{ $ringkasan['jumlah_kegiatan'] }} Kegiatan Tercatat</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-stat mb-0">
                <span class="stat-label">Realisasi Riil Dilaporkan</span>
                <div class="stat-value-money">Rp {{ number_format($ringkasan['realisasi_riil'], 0, ',', '.') }}</div>
                <span class="small text-success fw-semibold"><i class="bi bi-receipt"></i> {{ $ringkasan['sudah_upload'] }} SPJ sudah diunggah</span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-stat mb-0">
                <span class="stat-label">Total Sisa Kembalian</span>
                <div class="stat-value-money" style="color:#0B3B2D;">Rp {{ number_format($ringkasan['sisa_kembalian'], 0, ',', '.') }}</div>
                <span class="small text-muted">Disetor kembali ke kas Bendahara</span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-stat mb-0">
                <span class="stat-label">Menunggu Verifikasi</span>
                <div class="stat-value-money text-warning">{{ $ringkasan['menunggu_verif'] }} Berkas</div>
                <span class="small text-danger fw-semibold">{{ $ringkasan['belum_upload'] }} kegiatan belum upload SPJ</span>
            </div>
        </div>
    </div>

    <!-- Tabel Verifikasi SPJ -->
    <div class="table-card-custom">
        <div class="table-header-control">
            <h5 class="card-title mb-0">Daftar Kegiatan Dicairkan &amp; Status SPJ</h5>
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input type="text" id="searchSpj" class="table-search-input" placeholder="Cari kegiatan atau tim...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-custom" id="tableSpj">
                <thead>
                    <tr>
                        <th>Kode &amp; Tim</th>
                        <th>Kegiatan</th>
                        <th>Nominal Dicairkan</th>
                        <th>Realisasi Riil</th>
                        <th>Sisa Kembalian</th>
                        <th>Lampiran Bukti</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarSpj as $row)
                        @php
                            $spj = $row->spj;
                            $statusLabel = $row->status === 'Selesai'
                                ? 'Selesai'
                                : ($spj ? $spj->status_spj : 'Belum Upload SPJ');
                            $badgeClass = match ($statusLabel) {
                                'Selesai' => 'success',
                                'Menunggu Verifikasi' => 'pending',
                                default => 'failed',
                            };
                            $lampiran = [];
                            if ($spj) {
                                if ($spj->file_kuitansi) $lampiran[] = ['nama' => $spj->file_kuitansi, 'jenis' => 'Kuitansi / Nota'];
                                if ($spj->file_daftar_hadir) $lampiran[] = ['nama' => $spj->file_daftar_hadir, 'jenis' => 'Daftar Hadir'];
                                if ($spj->file_foto) $lampiran[] = ['nama' => $spj->file_foto, 'jenis' => 'Foto Kegiatan'];
                                if ($spj->file_bukti_transfer_sisa) $lampiran[] = ['nama' => $spj->file_bukti_transfer_sisa, 'jenis' => 'Bukti Transfer Sisa'];
                            }
                            $payload = [
                                'kode' => $row->kode_pengajuan ?: ('PGJ-' . $row->id),
                                'tim' => $row->tim?->nama_tim ?? '-',
                                'penanggung_jawab' => $row->pegawai?->nama ?? '-',
                                'kegiatan' => $row->nama_kegiatan,
                                'nominal_pengajuan' => (float) $row->nominal,
                                'realisasi_riil' => (float) ($spj?->realisasi_riil ?? 0),
                                'sisa_kembalian' => (float) ($spj?->sisa_kembalian ?? 0),
                                'status' => $statusLabel,
                                'verifikator_action' => route('spj.verifikasi', $row->id),
                                'lampiran' => $lampiran,
                            ];
                        @endphp
                        <tr data-search="{{ strtolower(($payload['kode']) . ' ' . $payload['tim'] . ' ' . $payload['kegiatan']) }}"
                            data-json="{{ json_encode($payload) }}">
                            <td>
                                <div class="table-user-cell">
                                    <div class="table-user-avatar d-flex align-items-center justify-content-center" style="background-color:#e9efef;color:#94a3b8;">
                                        <i class="bi bi-person fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="table-user-name">{{ $payload['kode'] }}</div>
                                        <div class="table-user-sub">{{ $payload['tim'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="white-space: normal; min-width: 220px;">
                                <div class="fw-bold small text-dark">{{ $row->nama_kegiatan }}</div>
                                <div class="text-muted" style="font-size: 0.74rem;">
                                    Cair: {{ $row->pembayaran?->tgl_pembayaran?->format('d M Y') ?? '-' }}
                                    @if ($spj)
                                        &bull; Upload SPJ: {{ $spj->created_at?->format('d M Y') }}
                                    @endif
                                </div>
                            </td>
                            <td class="table-amount">Rp {{ number_format($row->nominal, 0, ',', '.') }}</td>
                            <td>
                                @if ($spj)
                                    <span class="fw-bold text-dark">Rp {{ number_format($spj->realisasi_riil, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-muted small fst-italic">Belum dilaporkan</span>
                                @endif
                            </td>
                            <td>
                                @if ($spj && $spj->sisa_kembalian > 0)
                                    <span class="badge rounded-pill px-2 py-1" style="background:rgba(11,59,45,.1);color:#0B3B2D;font-weight:700;">
                                        Rp {{ number_format($spj->sisa_kembalian, 0, ',', '.') }}
                                    </span>
                                @elseif ($spj)
                                    <span class="text-muted small">Rp 0 (Nihil)</span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td>
                                @if (count($lampiran) > 0)
                                    <button type="button" class="btn-custom btn-custom-light btn-custom-sm btn-preview-lampiran">
                                        <i class="bi bi-images"></i> Preview ({{ count($lampiran) }} File)
                                    </button>
                                @else
                                    <span class="text-danger small fw-semibold"><i class="bi bi-clock-history me-1"></i>Belum Ada</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge-table {{ $badgeClass }}">{{ $statusLabel }}</span>
                            </td>
                            <td class="text-end">
                                @if ($statusLabel === 'Menunggu Verifikasi')
                                    <form method="POST" action="{{ route('spj.verifikasi', $row->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn-custom btn-custom-primary btn-custom-sm">
                                            <i class="bi bi-check-circle-fill"></i> Verifikasi &amp; Selesai
                                        </button>
                                    </form>
                                @elseif ($statusLabel === 'Belum Upload SPJ')
                                    <button type="button" class="btn-custom btn-custom-outline-danger btn-custom-sm btn-ingatkan-tim">
                                        <i class="bi bi-bell"></i> Ingatkan Tim
                                    </button>
                                @else
                                    <span class="small fw-bold text-success"><i class="bi bi-patch-check-fill me-1"></i>Terarsip</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted small">Belum ada kegiatan yang dicairkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL PREVIEW LAMPIRAN NOTA / FOTO SPJ -->
    <div class="modal fade" id="modalPreviewLampiran" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content modal-imo">
                <div class="modal-header modal-header-dark">
                    <div>
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-file-earmark-image me-2 text-lime"></i>Preview Lampiran Bukti SPJ
                        </h5>
                        <div class="small" style="color: #b7d3c6;" id="lampiranModalSubtitle">-</div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 h-100" style="background:#f8faf9;border:1px solid var(--border-light);">
                                <div class="small text-muted">Nominal Dicairkan</div>
                                <div class="fw-bold text-dark" id="lampiranDicairkan">-</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 h-100" style="background:#f8faf9;border:1px solid var(--border-light);">
                                <div class="small text-muted">Realisasi Riil</div>
                                <div class="fw-bold text-success" id="lampiranRealisasi">-</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 h-100" style="background:#f8faf9;border:1px solid var(--border-light);">
                                <div class="small text-muted">Sisa Kembalian</div>
                                <div class="fw-bold" style="color:#0B3B2D;" id="lampiranSisa">-</div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-5">
                            <div class="small fw-bold text-uppercase text-muted mb-2">Daftar Berkas Terunggah</div>
                            <div class="list-group" id="lampiranFileList"></div>
                        </div>
                        <div class="col-md-7">
                            <div class="small fw-bold text-uppercase text-muted mb-2">Pratinjau Dokumen</div>
                            <div class="bukti-preview-box text-center" id="lampiranPreviewStage"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Tutup</button>
                    <form method="POST" id="formVerifFromModal" class="d-inline">
                        @csrf
                        <button type="submit" id="btnVerifFromModal" class="btn-custom btn-custom-primary">
                            <i class="bi bi-check-circle-fill"></i> Verifikasi &amp; Selesai
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tbody = document.querySelector('#tableSpj tbody');
    const searchSpj = document.getElementById('searchSpj');
    const formVerifFromModal = document.getElementById('formVerifFromModal');
    const formatRupiah = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');

    function renderPreviewFile(file, spjData) {
        const stage = document.getElementById('lampiranPreviewStage');
        const isPhoto = file.nama.endsWith('.jpg') || file.nama.endsWith('.png') || file.nama.endsWith('.jpeg');
        if (isPhoto) {
            stage.innerHTML = `
                <img src="{{ asset('assets/images/POTO.jpeg') }}" alt="Preview" class="img-fluid rounded-3 mb-2" style="max-height:200px;object-fit:cover;width:100%;">
                <div class="fw-bold small text-dark">${file.nama}</div>
                <div class="small text-muted">${file.jenis}</div>
            `;
        } else {
            stage.innerHTML = `
                <div class="p-3 bg-white rounded-3 border text-start mb-2">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                        <strong class="small" style="color:#0B3B2D;">DOKUMEN SPJ TERLAMPIR</strong>
                        <span class="badge bg-success-subtle text-success">Tercatat di DB</span>
                    </div>
                    <div class="small text-muted">Kegiatan: <strong class="text-dark">${spjData.kegiatan}</strong></div>
                    <div class="small text-muted">Tim PIC: <strong class="text-dark">${spjData.tim}</strong></div>
                    <div class="small text-muted">Realisasi Riil: <strong class="text-dark">${formatRupiah(spjData.realisasi_riil)}</strong></div>
                    <div class="small text-muted mt-2"><i class="bi bi-file-earmark-pdf text-danger me-1"></i>${file.nama}</div>
                </div>
            `;
        }
    }

    searchSpj.addEventListener('input', function () {
        const q = this.value.trim().toLowerCase();
        tbody.querySelectorAll('tr[data-search]').forEach(r => {
            r.classList.toggle('d-none', q && !r.dataset.search.includes(q));
        });
    });

    tbody.addEventListener('click', function (e) {
        const row = e.target.closest('tr[data-json]');
        if (!row) return;
        const data = JSON.parse(row.dataset.json);

        if (e.target.closest('.btn-preview-lampiran')) {
            document.getElementById('lampiranModalSubtitle').textContent = `${data.kode} — ${data.kegiatan} (${data.tim})`;
            document.getElementById('lampiranDicairkan').textContent = formatRupiah(data.nominal_pengajuan);
            document.getElementById('lampiranRealisasi').textContent = formatRupiah(data.realisasi_riil);
            document.getElementById('lampiranSisa').textContent = formatRupiah(data.sisa_kembalian);
            formVerifFromModal.action = data.verifikator_action;
            formVerifFromModal.classList.toggle('d-none', data.status === 'Selesai');

            const listEl = document.getElementById('lampiranFileList');
            listEl.innerHTML = '';
            data.lampiran.forEach((file, idx) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = `list-group-item list-group-item-action py-2 px-3 small ${idx === 0 ? 'active' : ''}`;
                if (idx === 0) btn.style.backgroundColor = '#0B3B2D';
                btn.innerHTML = `<div class="fw-bold">${file.jenis}</div><div class="opacity-75 text-truncate" style="font-size:0.74rem;">${file.nama}</div>`;
                btn.addEventListener('click', () => {
                    listEl.querySelectorAll('button').forEach(b => {
                        b.classList.remove('active');
                        b.style.backgroundColor = '';
                    });
                    btn.classList.add('active');
                    btn.style.backgroundColor = '#0B3B2D';
                    renderPreviewFile(file, data);
                });
                listEl.appendChild(btn);
            });

            if (data.lampiran.length) renderPreviewFile(data.lampiran[0], data);
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPreviewLampiran')).show();
            return;
        }

        if (e.target.closest('.btn-ingatkan-tim')) {
            window.showImoToast(`Pengingat unggah SPJ dikirim ke ${data.penanggung_jawab} (${data.tim}).`, 'info');
        }
    });
});
</script>
@endpush
