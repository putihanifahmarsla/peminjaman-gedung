<div class="modal fade" id="borrowModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" id="modalTitle" style="color: #1e293b;">Detail Permohonan Peminjaman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-4">
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <p class="small text-muted mb-1 fw-medium">Kode Peminjaman</p>
                        <h5 class="fw-bold text-dark mb-0" id="v-code">PMJ-...</h5>
                    </div>

                    <div class="col-md-6 text-md-end">
                        <p class="small text-muted mb-1 fw-medium">Status Saat Ini</p>
                        <h5 class="fw-bold mb-0" id="v-status">Pending</h5>
                    </div>

                    <div class="col-12">
                        <hr class="my-0">
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">

                            <p class="small text-muted mb-1 fw-bold">
                                Data Peminjam
                            </p>

                            <div class="fw-bold text-dark" style="font-size:1.1rem;">
                                <span id="v-name"></span>
                            </div>

                            <div class="small text-dark fw-medium mb-2" id="v-inst"></div>

                            <div class="small text-muted mb-3">
                                <i class="fa-solid fa-phone me-1"></i>
                                <span id="v-contact"></span>
                            </div>

                            <div class="small text-muted">
                                <i class="fa-solid fa-envelope me-1"></i>
                                <span id="v-email"></span>
                            </div>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border h-100">
                            <p class="small text-muted mb-1 fw-bold">Jadwal & Lokasi</p>
                            <div class="fw-bold text-dark" style="font-size: 1.1rem;" id="v-building"></div>
                            <div class="small text-dark fw-medium mb-1 mt-1" id="v-schedule"></div>
                            <div class="small text-muted"><i class="fa-solid fa-users me-1"></i> <span
                                    id="v-event"></span></div>
                        </div>
                    </div>

                    <div class="col-12 mt-3">
                        <p class="small text-muted mb-2 fw-bold">Dokumen Pendukung</p>
                        <a href="#" id="v-doc" target="_blank"
                            class="btn btn-outline-danger btn-sm shadow-sm">
                            <i class="fa-solid fa-file-pdf me-1"></i> Unduh / Lihat Surat Permohonan
                        </a>
                    </div>
                </div>

                <form id="approvalForm" class="p-4 rounded-3"
                    style="background-color: #f8f8fc; border: 1px solid #e2e8f0;">
                    <input type="hidden" id="borrow_id">
                    <h6 class="fw-bold mb-3" style="color: #475569;">Formulir Verifikasi Admin</h6>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Keputusan / Tindakan</label>
                        <select class="form-select bg-white" id="action_status" name="status" required>
                            <option value="">-- Pilih Tindakan --</option>
                            <option value="approved">Setujui Peminjaman</option>
                            <option value="rejected">Tolak Peminjaman</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-dark">
                            Keterangan Keputusan
                            <span class="text-danger">*</span>
                        </label>

                        <textarea class="form-control bg-white" id="information" name="information" rows="3"
                            placeholder="Masukkan alasan persetujuan atau penolakan..." required></textarea>

                        <small class="text-muted">
                            Keterangan wajib diisi untuk setiap keputusan pengelola.
                        </small>
                    </div>
                    <div class="border-top pt-4 mt-4">
                        <div class="d-flex justify-content-between align-items-center">

                            <button type="button" id="btnBlockEmail" class="btn btn-outline-danger px-4">
                                <i class="fa-solid fa-ban me-2"></i>
                                Blokir Email
                            </button>

                            <button type="submit" id="btnSaveStatus" class="btn btn-green px-5 py-2 shadow-sm">
                                Simpan Keputusan
                            </button>

                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script src="{{ asset('js/admin/borrowings/borrowing-detail.js') }}"></script>
    <script src="{{ asset('js/admin/borrowings/borrowing-status.js') }}"></script>
    <script src="{{ asset('js/admin/borrowings/borrowing-email.js') }}"></script>
@endpush
