<!-- =========================================================
     MODAL UPLOAD BUKTI SPJ (PORTAL PEGAWAI)
     Otomatis menghitung sisa kembalian dari nominal realisasi riil
========================================================== -->
<div class="modal fade" id="modalUploadSpj" tabindex="-1" aria-labelledby="modalUploadSpjLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content modal-imo">
            <div class="modal-header modal-header-dark">
                <div>
                    <h5 class="modal-title fw-bold" id="modalUploadSpjLabel">
                        <i class="bi bi-cloud-arrow-up-fill me-2 text-lime"></i>Upload Bukti Pertanggungjawaban (SPJ)
                    </h5>
                    <div class="small" style="color: #b7d3c6;">Lengkapi nominal realisasi riil dan unggah dokumen bukti kegiatan</div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formUploadSpjPegawai">
                <div class="modal-body">
                    <!-- Pilih Kegiatan yang Di-SPJ-kan -->
                    <div class="mb-3">
                        <label class="form-label-custom" for="spjSelectPengajuan">Pilih Kegiatan yang Sudah Dicairkan</label>
                        <select id="spjSelectPengajuan" class="form-select-custom">
                            <option value="2692000" selected>PGJ-2026-041 — Pelatihan Petugas SKTNP Triwulan IV (Dicairkan: Rp 2.692.000)</option>
                            <option value="1268000">PGJ-2026-043 — Rapat Rekonsiliasi Data PDRB Triwulan III (Dicairkan: Rp 1.268.000)</option>
                        </select>
                    </div>

                    <!-- Kalkulasi Realisasi Riil & Sisa Kembalian Otomatis -->
                    <div class="row g-3 mb-4 p-3 rounded-3" style="background-color:#f8faf9;border:1px solid var(--border-light);">
                        <div class="col-md-4">
                            <label class="form-label-custom mb-1">Dana Dicairkan</label>
                            <div class="fs-5 fw-bold text-dark" id="spjDisplayDicairkan">Rp 2.692.000</div>
                            <div class="small text-muted">Sesuai transfer Bendahara</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-custom mb-1" for="spjInputRealisasi">Nominal Realisasi Riil (Rp)</label>
                            <input type="number" id="spjInputRealisasi" class="form-control-custom fw-bold" value="2542000" min="0" step="1000" required>
                            <div class="small text-danger d-none mt-1" id="spjOverWarning">Melebihi dana yang dicairkan!</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-custom mb-1">Sisa Kembalian Otomatis</label>
                            <div class="fs-5 fw-bold" style="color:#0B3B2D;" id="spjDisplaySisa">Rp 150.000</div>
                            <div class="small text-muted" id="spjSisaStatusText">Wajib setor kembali &amp; unggah bukti transfer</div>
                        </div>
                    </div>

                    <!-- Upload 4 Dokumen SPJ -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-custom" for="fileKuitansi">
                                <i class="bi bi-receipt me-1 text-success"></i> 1. Kuitansi / Nota Belanja <span class="text-danger">*</span>
                            </label>
                            <input type="file" id="fileKuitansi" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png">
                            <div class="form-text small">Format PDF / JPG / PNG (gabungan kuitansi kegiatan).</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom" for="fileDaftarHadir">
                                <i class="bi bi-card-checklist me-1 text-success"></i> 2. Daftar Hadir Peserta <span class="text-danger">*</span>
                            </label>
                            <input type="file" id="fileDaftarHadir" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png">
                            <div class="form-text small">Scan absensi yang telah ditandatangani peserta.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom" for="fileFotoKegiatan">
                                <i class="bi bi-camera me-1 text-success"></i> 3. Foto Dokumentasi Kegiatan <span class="text-danger">*</span>
                            </label>
                            <input type="file" id="fileFotoKegiatan" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf">
                            <div class="form-text small">Foto pelaksanaan kegiatan / pelatihan di lapangan.</div>
                        </div>

                        <div class="col-md-6" id="wrapBuktiTransferSisa">
                            <label class="form-label-custom" for="fileBuktiTransfer">
                                <i class="bi bi-bank me-1 text-warning"></i> 4. Bukti Transfer Sisa Dana <span class="text-danger" id="reqTransferMark">*</span>
                            </label>
                            <input type="file" id="fileBuktiTransfer" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png">
                            <div class="form-text small">Bukti pengembalian sisa dana ke rekening Bendahara.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btnSubmitSpj" class="btn-custom btn-custom-primary">
                        <i class="bi bi-send-check"></i> Kirim Bukti SPJ ke Bendahara
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectPengajuan = document.getElementById('spjSelectPengajuan');
    const inputRealisasi = document.getElementById('spjInputRealisasi');
    const displayDicairkan = document.getElementById('spjDisplayDicairkan');
    const displaySisa = document.getElementById('spjDisplaySisa');
    const overWarning = document.getElementById('spjOverWarning');
    const sisaStatusText = document.getElementById('spjSisaStatusText');
    const reqTransferMark = document.getElementById('reqTransferMark');
    const btnSubmitSpj = document.getElementById('btnSubmitSpj');
    const formSpj = document.getElementById('formUploadSpjPegawai');

    if (!selectPengajuan || !inputRealisasi) return;

    const fmtRp = (v) => 'Rp ' + Number(v).toLocaleString('id-ID');

    function recalcSpj() {
        const dicairkan = parseInt(selectPengajuan.value, 10) || 0;
        const realisasi = parseInt(inputRealisasi.value, 10) || 0;
        const sisa = dicairkan - realisasi;

        displayDicairkan.textContent = fmtRp(dicairkan);

        if (sisa < 0) {
            displaySisa.textContent = '- ' + fmtRp(Math.abs(sisa));
            displaySisa.style.color = '#dc2626';
            overWarning.classList.remove('d-none');
            sisaStatusText.textContent = 'Realisasi tidak boleh melebihi dana dicairkan.';
            btnSubmitSpj.disabled = true;
        } else {
            displaySisa.textContent = fmtRp(sisa);
            displaySisa.style.color = sisa > 0 ? '#0B3B2D' : '#15803d';
            overWarning.classList.add('d-none');
            btnSubmitSpj.disabled = false;

            if (sisa === 0) {
                sisaStatusText.textContent = 'Realisasi penuh (nihil sisa kembalian).';
                reqTransferMark.classList.add('d-none');
            } else {
                sisaStatusText.textContent = 'Wajib setor kembali & unggah bukti transfer.';
                reqTransferMark.classList.remove('d-none');
            }
        }
    }

    selectPengajuan.addEventListener('change', function () {
        inputRealisasi.value = this.value;
        recalcSpj();
    });
    inputRealisasi.addEventListener('input', recalcSpj);
    recalcSpj();

    formSpj.addEventListener('submit', function (e) {
        e.preventDefault();
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalUploadSpj'));
        if (modal) modal.hide();

        const warningBanner = document.getElementById('spjWarningBanner');
        if (warningBanner) {
            warningBanner.style.background = 'linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%)';
            warningBanner.style.borderColor = '#bbf7d0';
            warningBanner.style.borderLeftColor = '#16a34a';
            warningBanner.innerHTML = `
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-check-circle-fill text-success fs-3"></i>
                    <div>
                        <div class="fw-bold text-success">Bukti SPJ Berhasil Diunggah!</div>
                        <div class="small text-muted">Berkas SPJ Pelatihan Petugas SKTNP sedang menunggu verifikasi Bendahara Pengeluaran.</div>
                    </div>
                </div>
            `;
        }
        window.showImoToast('Bukti SPJ berhasil dikirim! Sisa kembalian tercatat untuk verifikasi Bendahara.', 'success');
    });
});
</script>
@endpush
