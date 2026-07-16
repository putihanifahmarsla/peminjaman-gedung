<!-- Modal Pengajuan Berhasil -->
<div class="modal fade" id="successModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 12px; background-color: #f8f8fc;">
            <div class="modal-header border-0 pb-0 justify-content-end">
                <button type="button" class="btn-close"
                    onclick="window.location.href='{{ route('user.borrow.status') }}'" aria-label="Close"></button>
            </div>
            <div class="modal-body px-5 pb-5 pt-0 text-center">

                <h4 class="fw-bold mb-4" style="color: #1e293b;">
                    Pengajuan Berhasil Dikirim!
                </h4>

                <div class="text-start mb-4">

                    <p class="fw-bold small mb-2" style="color: #334155;">
                        Kode Pengajuan Anda
                    </p>

                    <div class="d-flex align-items-center gap-2 mb-3">

                        <h3 class="fw-bold text-success mb-0" id="success-code">
                            PMJ-2026-000123
                        </h3>

                        <button type="button" class="btn-copy" onclick="copyCode(this)" title="Salin kode">
                            <i class="fa-regular fa-copy"></i>
                        </button>

                    </div>

                    <p class="small text-muted mb-0">
                        Simpan kode pengajuan ini. Anda dapat menggunakan kode ini
                        untuk mengecek status pengajuan kapan saja.
                    </p>

                </div>

                <div class="p-3 text-start rounded" style="background-color:#d1fae5;border:1px solid #a7f3d0;">
                    <i class="fa-solid fa-circle-info me-2 text-success"></i>
                    <span class="small" style="color:#065f46;">
                        Status saat ini:
                        <span class="fw-bold">
                            Menunggu Verifikasi
                        </span>
                    </span>
                </div>

            </div>
        </div>
    </div>
</div>
