@extends('layouts.pegawai')

@section('title', 'Ajukan Dana (Keranjang)')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Ajukan Dana Kegiatan</h1>
            <p class="page-subtitle">Pilih kebutuhan kegiatan seperti keranjang belanja &mdash; tanpa perlu menghafal kode anggaran teknis.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" class="btn-custom btn-custom-outline-danger" data-bs-toggle="modal" data-bs-target="#modalUploadSpj">
                <i class="bi bi-cloud-arrow-up-fill"></i> Upload Bukti SPJ
            </button>
            <a href="{{ route('pegawai.dashboard') }}" class="btn-custom btn-custom-light">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard Tim
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- KOLOM KIRI: DAFTAR KEBUTUHAN KEGIATAN -->
        <div class="col-12 col-lg-8">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                <div>
                    <h5 class="fw-bold mb-0">Daftar Kebutuhan {{ $tim['nama_tim'] }}</h5>
                    <span class="small text-muted">Atur jumlah volume dengan tombol <strong>+</strong> / <strong>-</strong> untuk menambahkan ke keranjang pengajuan.</span>
                </div>
                <div class="table-search-box" style="max-width: 260px;">
                    <i class="bi bi-search table-search-icon"></i>
                    <input type="text" id="searchKebutuhan" class="table-search-input" placeholder="Cari kebutuhan kegiatan...">
                </div>
            </div>

            <div id="kebutuhanList">
                @foreach ($daftarKebutuhan as $item)
                    <div class="cart-item-card {{ $item['diblokir'] ? 'is-locked' : '' }}"
                         data-id="{{ $item['id'] }}"
                         data-nama="{{ $item['nama'] }}"
                         data-satuan="{{ $item['satuan'] }}"
                         data-harga="{{ $item['harga'] }}"
                         data-max="{{ $item['tersedia'] }}"
                         data-locked="{{ $item['diblokir'] ? '1' : '0' }}"
                         data-search="{{ strtolower($item['nama'] . ' ' . $item['kategori'] . ' ' . $item['deskripsi']) }}">
                        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                            <!-- Info Item -->
                            <div class="d-flex align-items-start gap-3 flex-grow-1">
                                <div class="cart-item-icon">
                                    <i class="bi {{ $item['icon'] }}"></i>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                        <span class="badge rounded-pill fw-semibold" style="background:rgba(11,59,45,.08);color:#0B3B2D;font-size:0.72rem;">
                                            {{ $item['kategori'] }}
                                        </span>
                                        @if ($item['diblokir'])
                                            <span class="badge-table failed">Terkunci / Diblokir (*)</span>
                                        @else
                                            <span class="badge-table success">Tersedia: {{ $item['tersedia'] }} {{ $item['satuan'] }}</span>
                                        @endif
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1">{{ $item['nama'] }}</h6>
                                    <p class="small text-muted mb-2">{{ $item['deskripsi'] }}</p>

                                    <div class="d-flex align-items-center gap-3 flex-wrap">
                                        <span class="fw-bold small" style="color: {{ $item['diblokir'] ? '#dc2626' : '#0B3B2D' }};">
                                            {{ $item['diblokir'] ? $item['tersedia'] . ' ' . $item['satuan'] : 'Harga Satuan' }}
                                            @ Rp {{ number_format($item['harga'], 0, ',', '.') }} / {{ $item['satuan'] }}
                                        </span>
                                    </div>

                                    @if ($item['diblokir'])
                                        <div class="mt-2 p-2 px-3 rounded-3 d-inline-flex align-items-center gap-2 small fw-bold text-danger" style="background:#fee2e2;border:1px solid #fecaca;">
                                            <i class="bi bi-lock-fill"></i>
                                            <span>{{ $item['alasan_blokir'] }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Input Volume & Subtotal Live -->
                            <div class="d-flex flex-row flex-md-column align-items-center align-items-md-end justify-content-between gap-2 flex-shrink-0">
                                @if ($item['diblokir'])
                                    <div class="qty-stepper opacity-50">
                                        <button type="button" class="qty-stepper-btn" disabled>&minus;</button>
                                        <input type="number" class="qty-stepper-input" value="0" disabled>
                                        <button type="button" class="qty-stepper-btn" disabled>+</button>
                                    </div>
                                    <div class="small fw-bold text-danger">Tidak tersedia</div>
                                @else
                                    <div class="qty-stepper">
                                        <button type="button" class="qty-stepper-btn btn-qty-minus" aria-label="Kurangi">&minus;</button>
                                        <input type="number"
                                               class="qty-stepper-input item-qty-input"
                                               value="0"
                                               min="0"
                                               max="{{ $item['tersedia'] }}"
                                               aria-label="Volume {{ $item['nama'] }}">
                                        <button type="button" class="qty-stepper-btn btn-qty-plus" aria-label="Tambah">+</button>
                                    </div>
                                    <div class="text-md-end">
                                        <div class="text-muted" style="font-size: 0.72rem;">Subtotal</div>
                                        <div class="fw-bold item-subtotal-display" style="color:#0B3B2D;">Rp 0</div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- KOLOM KANAN: RINGKASAN KERANJANG PENGAJUAN (STICKY) -->
        <div class="col-12 col-lg-4">
            <div class="card cart-summary-sticky mb-0">
                <div class="card-header pb-3 mb-3" style="border-bottom: 1px solid var(--border-light) !important;">
                    <div>
                        <h5 class="card-title mb-0"><i class="bi bi-cart3 me-2" style="color:#0B3B2D;"></i>Keranjang Pengajuan</h5>
                        <div class="small text-muted">{{ $tim['nama_tim'] }}</div>
                    </div>
                    <span class="badge rounded-pill px-2 py-1 fw-bold" style="background-color: var(--brand-lime); color: #0B3B2D;" id="cartItemCountBadge">
                        0 Item
                    </span>
                </div>

                <!-- Daftar Item Terpilih -->
                <div id="cartSelectedList" class="mb-3">
                    <div class="text-center py-4 rounded-3" style="background:#f8faf9;border:1px dashed #cbd5e1;" id="cartEmptyPlaceholder">
                        <i class="bi bi-cart-x fs-2 text-muted d-block mb-1"></i>
                        <div class="small fw-semibold text-muted">Keranjang masih kosong</div>
                        <div class="text-muted" style="font-size:0.75rem;">Tambahkan volume kebutuhan di samping.</div>
                    </div>
                </div>

                <!-- Rincian Total & Sisa Pagu Tim -->
                <div class="p-3 rounded-3 mb-3" style="background-color: #0B3B2D; color: #ffffff;">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small" style="color:#b7d3c6;">Total Pengajuan Dana</span>
                        <span class="fs-5 fw-bold" style="color:var(--brand-lime);" id="cartTotalDisplay">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center small pt-2 mt-2" style="border-top:1px solid rgba(255,255,255,0.14);color:#e2f5ec;">
                        <span>Sisa Pagu Aktif Setelah Ini</span>
                        <strong id="remainingPaguDisplay">Rp {{ number_format($tim['pagu_aktif'], 0, ',', '.') }}</strong>
                    </div>
                </div>

                <!-- Detail Kegiatan Singkat -->
                <form id="formAjukanKeranjang">
                    <div class="mb-3">
                        <label class="form-label-custom" for="namaKegiatanInput">Nama Kegiatan / Peruntukan</label>
                        <input type="text" id="namaKegiatanInput" class="form-control-custom" value="Pelatihan Petugas SKTNP Gelombang II" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom" for="tglPelaksanaanInput">Rencana Tanggal Pelaksanaan</label>
                        <input type="date" id="tglPelaksanaanInput" class="form-control-custom" value="2026-11-28" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom" for="catatanPengajuanInput">Catatan Singkat (Opsional)</label>
                        <textarea id="catatanPengajuanInput" rows="2" class="form-control-custom" placeholder="Contoh: Mohon pencairan sebelum hari pelaksanaan..."></textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" id="btnKirimPengajuan" class="btn-custom btn-custom-primary w-100" disabled>
                            <i class="bi bi-send-fill"></i> Ajukan Dana ke Bendahara
                        </button>
                        <button type="button" id="btnResetKeranjang" class="btn-custom btn-custom-light btn-custom-sm w-100">
                            <i class="bi bi-trash3"></i> Kosongkan Keranjang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Sukses Pengajuan (Simulasi) -->
    <div class="modal fade" id="modalSuksesAjukan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-imo text-center">
                <div class="modal-body p-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:68px;height:68px;background:rgba(34,197,94,.12);color:#16a34a;font-size:2rem;">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Pengajuan Dana Berhasil Dikirim!</h5>
                    <p class="small text-muted mb-3">
                        Pengajuan Anda dengan nomor <strong class="text-dark">PGJ-2026-044</strong> telah masuk ke antrean verifikasi Admin Keuangan BPS Kabupaten Nagan Raya.
                    </p>
                    <div class="p-3 rounded-3 mb-4 text-start" style="background:#f8faf9;border:1px solid var(--border-light);">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Kegiatan</span>
                            <strong class="text-dark" id="suksesNamaKegiatan">-</strong>
                        </div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Jumlah Item</span>
                            <strong class="text-dark" id="suksesJumlahItem">-</strong>
                        </div>
                        <div class="d-flex justify-content-between small">
                            <span class="text-muted">Total Diajukan</span>
                            <strong style="color:#0B3B2D;" id="suksesTotalNominal">-</strong>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Tutup</button>
                        <a href="{{ route('pegawai.dashboard') }}#status-pengajuan" class="btn-custom btn-custom-primary">
                            <i class="bi bi-signpost-split"></i> Lacak Status Pengajuan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const paguAktifAwal = {{ $tim['pagu_aktif'] }};
    const cards = Array.from(document.querySelectorAll('#kebutuhanList .cart-item-card'));
    const cartSelectedList = document.getElementById('cartSelectedList');
    const cartEmptyPlaceholder = document.getElementById('cartEmptyPlaceholder');
    const cartItemCountBadge = document.getElementById('cartItemCountBadge');
    const cartTotalDisplay = document.getElementById('cartTotalDisplay');
    const remainingPaguDisplay = document.getElementById('remainingPaguDisplay');
    const btnKirimPengajuan = document.getElementById('btnKirimPengajuan');
    const btnResetKeranjang = document.getElementById('btnResetKeranjang');
    const searchKebutuhan = document.getElementById('searchKebutuhan');

    const fmtRp = (v) => 'Rp ' + Number(v).toLocaleString('id-ID');

    function recalculateCart() {
        let totalNominal = 0;
        let selectedItems = [];

        cards.forEach(card => {
            if (card.dataset.locked === '1') return;

            const input = card.querySelector('.item-qty-input');
            const max = parseInt(card.dataset.max, 10);
            const harga = parseInt(card.dataset.harga, 10);
            let qty = parseInt(input.value, 10) || 0;

            if (qty < 0) qty = 0;
            if (qty > max) {
                qty = max;
                window.showImoToast(`Maksimal volume tersedia untuk "${card.dataset.nama}" adalah ${max} ${card.dataset.satuan}.`, 'warning');
            }
            input.value = qty;

            const subtotal = qty * harga;
            card.querySelector('.item-subtotal-display').textContent = fmtRp(subtotal);
            card.classList.toggle('is-selected', qty > 0);

            if (qty > 0) {
                totalNominal += subtotal;
                selectedItems.push({
                    nama: card.dataset.nama,
                    qty: qty,
                    satuan: card.dataset.satuan,
                    subtotal: subtotal
                });
            }
        });

        cartItemCountBadge.textContent = `${selectedItems.length} Item`;
        cartTotalDisplay.textContent = fmtRp(totalNominal);
        const sisaPagu = Math.max(0, paguAktifAwal - totalNominal);
        remainingPaguDisplay.textContent = fmtRp(sisaPagu);
        btnKirimPengajuan.disabled = selectedItems.length === 0;

        if (selectedItems.length === 0) {
            cartSelectedList.innerHTML = '';
            cartSelectedList.appendChild(cartEmptyPlaceholder);
            cartEmptyPlaceholder.classList.remove('d-none');
        } else {
            cartSelectedList.innerHTML = selectedItems.map(item => `
                <div class="d-flex justify-content-between align-items-start py-2 border-bottom small">
                    <div class="pe-2">
                        <div class="fw-bold text-dark">${item.nama}</div>
                        <div class="text-muted" style="font-size:0.75rem;">${item.qty} ${item.satuan}</div>
                    </div>
                    <div class="fw-bold text-nowrap" style="color:#0B3B2D;">${fmtRp(item.subtotal)}</div>
                </div>
            `).join('');
        }
    }

    cards.forEach(card => {
        if (card.dataset.locked === '1') return;
        const input = card.querySelector('.item-qty-input');
        const btnMinus = card.querySelector('.btn-qty-minus');
        const btnPlus = card.querySelector('.btn-qty-plus');

        btnMinus.addEventListener('click', () => {
            input.value = Math.max(0, (parseInt(input.value, 10) || 0) - 1);
            recalculateCart();
        });

        btnPlus.addEventListener('click', () => {
            const max = parseInt(card.dataset.max, 10);
            const curr = parseInt(input.value, 10) || 0;
            if (curr < max) {
                input.value = curr + 1;
                recalculateCart();
            } else {
                window.showImoToast(`Volume sudah mencapai batas maksimal (${max} ${card.dataset.satuan}).`, 'warning');
            }
        });

        input.addEventListener('input', recalculateCart);
    });

    btnResetKeranjang.addEventListener('click', () => {
        cards.forEach(card => {
            if (card.dataset.locked === '1') return;
            card.querySelector('.item-qty-input').value = 0;
        });
        recalculateCart();
        window.showImoToast('Keranjang pengajuan dikosongkan.', 'info');
    });

    searchKebutuhan.addEventListener('input', function () {
        const q = this.value.trim().toLowerCase();
        cards.forEach(card => {
            card.classList.toggle('d-none', q && !card.dataset.search.includes(q));
        });
    });

    document.getElementById('formAjukanKeranjang').addEventListener('submit', function (e) {
        e.preventDefault();
        document.getElementById('suksesNamaKegiatan').textContent = document.getElementById('namaKegiatanInput').value;
        document.getElementById('suksesJumlahItem').textContent = cartItemCountBadge.textContent;
        document.getElementById('suksesTotalNominal').textContent = cartTotalDisplay.textContent;

        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalSuksesAjukan')).show();
    });

    // Set contoh awal 2 OK konsumsi agar terlihat langsung interaktif, atau mulai dari 0?
    // Mulai dari 0 tapi bersih, user tinggal klik +.
    recalculateCart();
});
</script>
@endpush
