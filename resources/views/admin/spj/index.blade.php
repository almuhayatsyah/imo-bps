@extends('layouts.app')

@section('title', 'Verifikasi SPJ')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Verifikasi Pertanggungjawaban (SPJ)</h1>
            <p class="page-subtitle">Periksa kesesuaian realisasi riil, sisa kembalian dana, serta kelengkapan nota &amp; dokumentasi kegiatan.</p>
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
                    <div class="stat-value-money mt-1">Rp 15.892.000</div>
                </div>
                <div class="small" style="color:var(--brand-lime);">4 Kegiatan Tercatat</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-stat mb-0">
                <span class="stat-label">Realisasi Riil Dilaporkan</span>
                <div class="stat-value-money">Rp 11.327.000</div>
                <span class="small text-success fw-semibold"><i class="bi bi-receipt"></i> 3 SPJ sudah diunggah</span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-stat mb-0">
                <span class="stat-label">Total Sisa Kembalian</span>
                <div class="stat-value-money" style="color:#0B3B2D;">Rp 365.000</div>
                <span class="small text-muted">Disetor kembali ke kas Bendahara</span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-stat mb-0">
                <span class="stat-label">Menunggu Verifikasi</span>
                <div class="stat-value-money text-warning" id="spjPendingCount">2 Berkas</div>
                <span class="small text-danger fw-semibold">1 kegiatan belum upload SPJ</span>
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
                    @foreach ($daftarSpj as $spj)
                        @php
                            $badgeClass = match($spj['status']) {
                                'Selesai' => 'success',
                                'Menunggu Verifikasi' => 'pending',
                                default => 'failed',
                            };
                        @endphp
                        <tr data-id="{{ $spj['id'] }}"
                            data-status="{{ $spj['status'] }}"
                            data-search="{{ strtolower($spj['id'] . ' ' . $spj['tim'] . ' ' . $spj['kegiatan'] . ' ' . $spj['penanggung_jawab']) }}"
                            data-json='@json($spj)'>
                            <td>
                                <div class="table-user-cell">
                                    <div class="table-user-avatar d-flex align-items-center justify-content-center" style="background-color:#e9efef;color:#94a3b8;">
                                        <i class="bi bi-person fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="table-user-name">{{ $spj['id'] }}</div>
                                        <div class="table-user-sub">{{ $spj['tim'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="white-space: normal; min-width: 220px;">
                                <div class="fw-bold small text-dark">{{ $spj['kegiatan'] }}</div>
                                <div class="text-muted" style="font-size: 0.74rem;">
                                    Cair: {{ $spj['tgl_cair'] }}
                                    @if ($spj['tgl_upload_spj'])
                                        &bull; Upload SPJ: {{ $spj['tgl_upload_spj'] }}
                                    @endif
                                </div>
                            </td>
                            <td class="table-amount">Rp {{ number_format($spj['nominal_pengajuan'], 0, ',', '.') }}</td>
                            <td>
                                @if ($spj['realisasi_riil'] > 0)
                                    <span class="fw-bold text-dark">Rp {{ number_format($spj['realisasi_riil'], 0, ',', '.') }}</span>
                                @else
                                    <span class="text-muted small fst-italic">Belum dilaporkan</span>
                                @endif
                            </td>
                            <td>
                                @if ($spj['sisa_kembalian'] > 0)
                                    <span class="badge rounded-pill px-2 py-1" style="background:rgba(11,59,45,.1);color:#0B3B2D;font-weight:700;">
                                        Rp {{ number_format($spj['sisa_kembalian'], 0, ',', '.') }}
                                    </span>
                                @elseif ($spj['realisasi_riil'] > 0)
                                    <span class="text-muted small">Rp 0 (Nihil)</span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td>
                                @if (count($spj['lampiran']) > 0)
                                    <button type="button" class="btn-custom btn-custom-light btn-custom-sm btn-preview-lampiran">
                                        <i class="bi bi-images"></i> Preview ({{ count($spj['lampiran']) }} File)
                                    </button>
                                @else
                                    <span class="text-danger small fw-semibold"><i class="bi bi-clock-history me-1"></i>Belum Ada</span>
                                @endif
                            </td>
                            <td class="cell-spj-status">
                                <span class="badge-table {{ $badgeClass }}">{{ $spj['status'] }}</span>
                            </td>
                            <td class="text-end">
                                @if ($spj['status'] === 'Menunggu Verifikasi')
                                    <button type="button" class="btn-custom btn-custom-primary btn-custom-sm btn-verif-selesai">
                                        <i class="bi bi-check-circle-fill"></i> Verifikasi &amp; Selesai
                                    </button>
                                @elseif ($spj['status'] === 'Belum Upload SPJ')
                                    <button type="button" class="btn-custom btn-custom-outline-danger btn-custom-sm btn-ingatkan-tim">
                                        <i class="bi bi-bell"></i> Ingatkan Tim
                                    </button>
                                @else
                                    <span class="small fw-bold text-success"><i class="bi bi-patch-check-fill me-1"></i>Terarsip</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- =========================================================
         MODAL PREVIEW LAMPIRAN NOTA / FOTO SPJ (DUMMY)
    ========================================================== -->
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
                            <div class="small fw-bold text-uppercase text-muted mb-2">Pratinjau Dokumen (Dummy)</div>
                            <div class="bukti-preview-box text-center" id="lampiranPreviewStage">
                                <!-- Filled dynamically -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" id="btnVerifFromModal" class="btn-custom btn-custom-primary">
                        <i class="bi bi-check-circle-fill"></i> Verifikasi &amp; Selesai
                    </button>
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
    const btnVerifFromModal = document.getElementById('btnVerifFromModal');
    let activeSpjRow = null;

    const formatRupiah = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');

    function updatePendingCount() {
        const count = Array.from(tbody.querySelectorAll('tr')).filter(r => r.dataset.status === 'Menunggu Verifikasi').length;
        document.getElementById('spjPendingCount').textContent = `${count} Berkas`;
    }

    function markRowVerified(row) {
        const data = JSON.parse(row.dataset.json);
        row.dataset.status = 'Selesai';
        row.querySelector('.cell-spj-status').innerHTML = '<span class="badge-table success">Selesai</span>';
        row.children[7].innerHTML = '<span class="small fw-bold text-success"><i class="bi bi-patch-check-fill me-1"></i>Terarsip</span>';
        updatePendingCount();
        showImoToast(`SPJ ${data.id} (${data.tim}) telah diverifikasi dan dinyatakan Selesai!`, 'success');
    }

    function renderPreviewFile(file, spjData) {
        const stage = document.getElementById('lampiranPreviewStage');
        const isPhoto = file.nama.endsWith('.jpg') || file.nama.endsWith('.png');
        if (isPhoto) {
            stage.innerHTML = `
                <img src="{{ asset('assets/images/POTO.jpeg') }}" alt="Preview" class="img-fluid rounded-3 mb-2" style="max-height:200px;object-fit:cover;width:100%;">
                <div class="fw-bold small text-dark">${file.nama}</div>
                <div class="small text-muted">${file.jenis} &bull; ${file.ukuran}</div>
            `;
        } else {
            stage.innerHTML = `
                <div class="p-3 bg-white rounded-3 border text-start mb-2">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                        <strong class="small" style="color:#0B3B2D;">KUITANSI / DOKUMEN SPJ (SIMULASI)</strong>
                        <span class="badge bg-success-subtle text-success">Valid</span>
                    </div>
                    <div class="small text-muted">Kegiatan: <strong class="text-dark">${spjData.kegiatan}</strong></div>
                    <div class="small text-muted">Tim PIC: <strong class="text-dark">${spjData.tim}</strong></div>
                    <div class="small text-muted">Realisasi Riil: <strong class="text-dark">${formatRupiah(spjData.realisasi_riil)}</strong></div>
                    <div class="small text-muted mt-2"><i class="bi bi-file-earmark-pdf text-danger me-1"></i>${file.nama} (${file.ukuran})</div>
                </div>
                <div class="small text-muted">Pratinjau dokumen PDF/nota bersifat simulasi frontend.</div>
            `;
        }
    }

    searchSpj.addEventListener('input', function () {
        const q = this.value.trim().toLowerCase();
        tbody.querySelectorAll('tr').forEach(r => {
            r.classList.toggle('d-none', q && !r.dataset.search.includes(q));
        });
    });

    tbody.addEventListener('click', function (e) {
        const row = e.target.closest('tr');
        if (!row) return;
        const data = JSON.parse(row.dataset.json);

        if (e.target.closest('.btn-preview-lampiran')) {
            activeSpjRow = row;
            document.getElementById('lampiranModalSubtitle').textContent = `${data.id} — ${data.kegiatan} (${data.tim})`;
            document.getElementById('lampiranDicairkan').textContent = formatRupiah(data.nominal_pengajuan);
            document.getElementById('lampiranRealisasi').textContent = formatRupiah(data.realisasi_riil);
            document.getElementById('lampiranSisa').textContent = formatRupiah(data.sisa_kembalian);

            const listEl = document.getElementById('lampiranFileList');
            listEl.innerHTML = '';
            data.lampiran.forEach((file, idx) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = `list-group-item list-group-item-action py-2 px-3 small ${idx === 0 ? 'active' : ''}`;
                if (idx === 0) btn.style.backgroundColor = '#0B3B2D';
                btn.innerHTML = `
                    <div class="fw-bold">${file.jenis}</div>
                    <div class="opacity-75 text-truncate" style="font-size:0.74rem;">${file.nama} (${file.ukuran})</div>
                `;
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
            btnVerifFromModal.classList.toggle('d-none', row.dataset.status === 'Selesai');

            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPreviewLampiran')).show();
            return;
        }

        if (e.target.closest('.btn-verif-selesai')) {
            markRowVerified(row);
            return;
        }

        if (e.target.closest('.btn-ingatkan-tim')) {
            showImoToast(`Pengingat unggah SPJ telah dikirim ke ${data.penanggung_jawab} (${data.tim}).`, 'info');
        }
    });

    btnVerifFromModal.addEventListener('click', function () {
        if (activeSpjRow) {
            markRowVerified(activeSpjRow);
            bootstrap.Modal.getInstance(document.getElementById('modalPreviewLampiran')).hide();
        }
    });
});
</script>
@endpush
