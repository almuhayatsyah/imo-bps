@extends('layouts.pegawai')

@section('title', 'Dashboard Tim')

@section('content')
    <!-- Page Header + Switcher Tim (Karena SSO BPS belum diaktifkan) -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard {{ $tim['nama_tim'] }}</h1>
            <p class="page-subtitle">Pantau pagu tim dari database <code>imobps</code>, status pengajuan dana, dan kewajiban SPJ.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <form method="GET" action="{{ route('pegawai.dashboard') }}" class="d-inline">
                <select name="tim_id" class="form-select-custom form-control-custom-sm" onchange="this.form.submit()" title="Ganti Tim (Mode Preview Tanpa SSO)">
                    @foreach ($semuaTim as $t)
                        <option value="{{ $t->id }}" {{ (string) $tim['id'] === (string) $t->id ? 'selected' : '' }}>
                            {{ $t->nama_tim }}
                        </option>
                    @endforeach
                </select>
            </form>
            <button type="button" class="btn-custom btn-custom-outline-danger" data-bs-toggle="modal" data-bs-target="#modalUploadSpj">
                <i class="bi bi-cloud-arrow-up-fill"></i> Upload Bukti SPJ
            </button>
            <a href="{{ route('pegawai.ajukan', ['tim_id' => $tim['id']]) }}" class="btn-custom btn-custom-primary">
                <i class="bi bi-cart-plus-fill"></i> Ajukan Dana Baru
            </a>
        </div>
    </div>

    <!-- Peringatan Merah Tagihan SPJ Belum Diunggah -->
    @if ($tim['tagihan_spj_count'] > 0)
        @php $firstTagihan = $tagihanSpj->first(); @endphp
        <div class="spj-warning-banner" id="spjWarningBanner">
            <div class="d-flex align-items-start gap-3">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:46px;height:46px;background:#ef4444;color:#fff;font-size:1.25rem;">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <div>
                    <div class="fw-bold text-danger mb-1">
                        Peringatan Tagihan SPJ Belum Diunggah ({{ $tim['tagihan_spj_count'] }} Kegiatan)
                    </div>
                    <div class="small text-dark">
                        Kegiatan <strong>{{ $firstTagihan->nama_kegiatan }}</strong> (Dana Dicairkan <strong>Rp {{ number_format($firstTagihan->nominal, 0, ',', '.') }}</strong>) belum melampirkan bukti SPJ.
                    </div>
                </div>
            </div>
            <button type="button" class="btn-custom btn-custom-danger btn-custom-sm" data-bs-toggle="modal" data-bs-target="#modalUploadSpj">
                <i class="bi bi-cloud-upload"></i> Upload Bukti SPJ Sekarang
            </button>
        </div>
    @endif

    <!-- 3 Kartu Ringkasan Tim -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-5">
            <div class="card alert-green-card mb-0">
                <div>
                    <span class="alert-green-badge">{{ $tim['nama_tim'] }}</span>
                    <div class="small mb-1" style="color:#b7d3c6;">Saldo Pagu Aktif Tim Siap Diajukan</div>
                    <div class="stat-value-money">Rp {{ number_format($tim['pagu_aktif'], 0, ',', '.') }}</div>
                </div>
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-3 pt-3" style="border-top:1px solid rgba(255,255,255,0.12);">
                    <div class="small" style="color:#fca5a5;">
                        <i class="bi bi-lock-fill me-1"></i> Diblokir (*): <strong>Rp {{ number_format($tim['pagu_blokir'], 0, ',', '.') }}</strong>
                    </div>
                    <a href="{{ route('pegawai.ajukan', ['tim_id' => $tim['id']]) }}" class="alert-green-link mt-0">
                        Buka Keranjang <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card card-stat mb-0 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="stat-label mb-0">Pengajuan Aktif Tim</span>
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width:36px;height:36px;background:rgba(11,59,45,.1);color:#0B3B2D;">
                            <i class="bi bi-send-check-fill"></i>
                        </span>
                    </div>
                    <div class="stat-value-money">{{ $tim['pengajuan_aktif_count'] }} Pengajuan</div>
                    <div class="small text-muted">Total dalam proses: <strong class="text-dark">Rp {{ number_format($tim['pengajuan_aktif_nominal'], 0, ',', '.') }}</strong></div>
                </div>
                <div class="mt-3">
                    <span class="stat-meta-pill success">
                        <i class="bi bi-clock-history"></i> Terpantau langsung di antrian
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card card-stat mb-0 d-flex flex-column justify-content-between" style="border: 1.5px solid #fecaca !important;">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="stat-label mb-0 text-danger fw-bold">Tagihan SPJ</span>
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#fee2e2;color:#dc2626;">
                            <i class="bi bi-file-earmark-exclamation-fill"></i>
                        </span>
                    </div>
                    <div class="stat-value-money text-danger">{{ $tim['tagihan_spj_count'] }} Belum Unggah</div>
                    <div class="small text-muted">Segera lengkapi nota &amp; foto.</div>
                </div>
                <div class="mt-3">
                    <button type="button" class="btn-custom btn-custom-danger btn-custom-sm w-100" data-bs-toggle="modal" data-bs-target="#modalUploadSpj">
                        <i class="bi bi-upload"></i> Unggah SPJ
                    </button>
                </div>
            </div>
        </div>
    </div>

    @php
        $mapStep = function ($p) {
            if ($p->status === 'Selesai') return 5;
            if ($p->status === 'Dicairkan') return $p->spj ? 4 : 4;
            if ($p->status === 'Disetujui') return 2;
            if ($p->status === 'Revisi') return 1;
            return $p->tahap >= 3 ? 2 : 1;
        };
        $firstItem = $pengajuanTim->first();
        $firstStep = $firstItem ? $mapStep($firstItem) : 0;
    @endphp

    <!-- STEPPER PELACAK STATUS HORIZONTAL -->
    <div class="card" id="status-pengajuan">
        <div class="card-header flex-wrap gap-2">
            <div>
                <h5 class="card-title mb-1">Pelacak Status Pengajuan Dana</h5>
                <div class="small text-muted">Klik salah satu pengajuan di bawah untuk melihat posisi tahapannya secara real-time.</div>
            </div>
            <span class="badge rounded-pill px-3 py-2 fw-bold" style="background-color:rgba(11,59,45,.1);color:#0B3B2D;" id="trackerActiveCode">
                {{ $firstItem ? (($firstItem->kode_pengajuan ?: 'PGJ-' . $firstItem->id) . ' • ' . $firstItem->status) : 'Belum ada pengajuan' }}
            </span>
        </div>

        <div class="p-3 rounded-3 mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2" style="background:#f8faf9;border:1px solid var(--border-light);">
            <div>
                <div class="fw-bold text-dark" id="trackerActiveTitle">{{ $firstItem?->nama_kegiatan ?? 'Belum ada pengajuan untuk tim ini' }}</div>
                <div class="small text-muted" id="trackerActiveNote">{{ $firstItem?->catatan_revisi ?: ($firstItem ? "Tahap {$firstItem->tahap}/4: {$firstItem->tahap_label}" : 'Silakan ajukan dana melalui keranjang.') }}</div>
            </div>
            <div class="text-end">
                <div class="small text-muted">Nominal Pengajuan</div>
                <div class="fw-bold fs-6" style="color:#0B3B2D;" id="trackerActiveNominal">Rp {{ number_format($firstItem?->nominal ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="imo-stepper" id="horizontalStepper">
            @foreach ($steps as $idx => $step)
                @php $stepClass = $idx < $firstStep ? 'completed' : ($idx === $firstStep && $firstItem ? 'active' : ''); @endphp
                <div class="imo-step {{ $stepClass }}" data-step-index="{{ $idx }}">
                    <div class="imo-step-circle">
                        <i class="bi {{ $step['icon'] }}"></i>
                    </div>
                    <div class="imo-step-label">{{ $step['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Daftar Pengajuan Tim -->
    <div class="table-card-custom">
        <div class="table-header-control">
            <h5 class="card-title mb-0">Riwayat &amp; Antrean Pengajuan {{ $tim['nama_tim'] }}</h5>
            <a href="{{ route('pegawai.ajukan', ['tim_id' => $tim['id']]) }}" class="btn-custom btn-custom-primary btn-custom-sm">
                <i class="bi bi-plus-lg"></i> Buat Pengajuan Baru
            </a>
        </div>

        <div class="table-responsive">
            <table class="table-custom" id="tablePengajuanTim">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Nominal</th>
                        <th>Status Saat Ini</th>
                        <th>Keterangan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuanTim as $idx => $p)
                        @php
                            $bClass = match ($p->status) {
                                'Selesai', 'Disetujui' => 'success',
                                'Revisi', 'Dicairkan' => $p->status === 'Dicairkan' && $p->spj ? 'pending' : 'failed',
                                default => 'pending',
                            };
                            $stepIdx = $mapStep($p);
                            $payload = [
                                'id' => $p->kode_pengajuan ?: ('PGJ-' . $p->id),
                                'nama_kegiatan' => $p->nama_kegiatan,
                                'nominal' => (float) $p->nominal,
                                'step_index' => $stepIdx,
                                'status_label' => $p->status,
                                'catatan' => $p->catatan_revisi ?: "Posisi saat ini: Tahap {$p->tahap}/4 ({$p->tahap_label}).",
                            ];
                        @endphp
                        <tr class="tracker-row {{ $idx === 0 ? 'row-checked' : '' }}"
                            style="cursor: pointer;"
                            data-json="{{ json_encode($payload) }}">
                            <td class="table-order-id">
                                {{ $payload['id'] }}
                                @if ($p->antrian && !$p->is_pending && in_array($p->status, ['Menunggu Verifikasi', 'Disetujui']))
                                    <div class="text-muted" style="font-size:0.72rem;">Antrian #{{ str_pad((string) $p->antrian, 2, '0', STR_PAD_LEFT) }}</div>
                                @endif
                            </td>
                            <td class="table-product-name" style="white-space:normal;">{{ $p->nama_kegiatan }}</td>
                            <td>{{ $p->created_at?->format('d M Y') ?? '-' }}</td>
                            <td class="table-amount">Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge-table {{ $bClass }}">{{ $p->status }}</span>
                            </td>
                            <td style="white-space:normal;max-width:220px;">
                                <span class="small text-muted">{{ $p->catatan_revisi ?: $p->tahap_label }}</span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn-custom btn-custom-light btn-custom-sm btn-lacak-row">
                                        <i class="bi bi-eye"></i> Lacak
                                    </button>
                                    @if ($p->is_pending && $p->pemilik_aksi === 'tim')
                                        <form method="POST" action="{{ route('pegawai.pengajuan.perbaiki', $p->id) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn-custom btn-custom-primary btn-custom-sm">
                                                <i class="bi bi-send"></i> Kirim Perbaikan
                                            </button>
                                        </form>
                                    @elseif ($p->status === 'Dicairkan' && !$p->spj)
                                        <button type="button" class="btn-custom btn-custom-danger btn-custom-sm" data-bs-toggle="modal" data-bs-target="#modalUploadSpj">
                                            <i class="bi bi-upload"></i> SPJ
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted small">Tim ini belum memiliki riwayat pengajuan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const rows = document.querySelectorAll('#tablePengajuanTim .tracker-row');
    const stepEls = document.querySelectorAll('#horizontalStepper .imo-step');
    const fmtRp = (v) => 'Rp ' + Number(v).toLocaleString('id-ID');

    function selectSubmission(row) {
        rows.forEach(r => r.classList.remove('row-checked'));
        row.classList.add('row-checked');

        const data = JSON.parse(row.dataset.json);
        document.getElementById('trackerActiveCode').textContent = `${data.id} • ${data.status_label}`;
        document.getElementById('trackerActiveTitle').textContent = data.nama_kegiatan;
        document.getElementById('trackerActiveNote').textContent = data.catatan;
        document.getElementById('trackerActiveNominal').textContent = fmtRp(data.nominal);

        stepEls.forEach(stepEl => {
            const idx = parseInt(stepEl.dataset.stepIndex, 10);
            stepEl.classList.remove('completed', 'active');
            if (idx < data.step_index) {
                stepEl.classList.add('completed');
            } else if (idx === data.step_index) {
                stepEl.classList.add('active');
            }
        });
    }

    rows.forEach(row => {
        row.addEventListener('click', function (e) {
            if (e.target.closest('[data-bs-toggle="modal"]') || e.target.closest('form')) return;
            selectSubmission(this);
        });
    });
});
</script>
@endpush
