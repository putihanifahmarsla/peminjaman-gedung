<div class="modal fade" id="confirmBorrowingModal" tabindex="-1" aria-labelledby="confirmBorrowingModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content border-0 shadow">

            <div class="modal-header">

                <div>

                    <h4 class="fw-bold mb-1">
                        Konfirmasi Pengajuan Peminjaman
                    </h4>

                    <small class="text-muted">
                        Pastikan seluruh informasi berikut sudah benar sebelum melanjutkan.
                    </small>

                </div>

                <button type="button" class="btn-close" data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                {{-- Informasi Gedung --}}
                <div class="card info-card mb-3">
                    <div class="card-body">

                        <h6>
                            <i class="fa-solid fa-building text-primary me-2"></i>
                            Informasi Gedung
                        </h6>

                        <table class="modal-info-table">

                            <tr>
                                <td class="label">Nama Gedung</td>
                                <td class="separator">:</td>
                                <td class="value" id="modalBuildingName"></td>
                            </tr>

                            <tr>
                                <td class="label">Lokasi</td>
                                <td class="separator">:</td>
                                <td class="value" id="modalBuildingLocation"></td>
                            </tr>

                            <tr>
                                <td class="label">Kapasitas</td>
                                <td class="separator">:</td>
                                <td class="value" id="modalBuildingCapacity"></td>
                            </tr>

                        </table>

                    </div>

                </div>

                {{-- Detail Pengajuan --}}
                <div class="card info-card mb-3">

                    <div class="card-body">

                        <h6>
                            <i class="fa-solid fa-file-lines text-success me-2"></i>
                            Detail Pengajuan
                        </h6>

                        <table class="modal-info-table">

                            <tr>
                                <td class="label">Jenis Peminjam</td>
                                <td class="separator">:</td>
                                <td class="value" id="modalBorrowingType"></td>
                            </tr>

                            <tr>
                                <td class="label">Jenis Kegiatan</td>
                                <td class="separator">:</td>
                                <td class="value" id="modalEventType"></td>
                            </tr>

                            <tr>
                                <td class="label">Jumlah Peserta</td>
                                <td class="separator">:</td>
                                <td class="value" id="modalParticipant"></td>
                            </tr>

                            <tr>
                                <td class="label">Tanggal</td>
                                <td class="separator">:</td>
                                <td class="value" id="modalDate"></td>
                            </tr>

                            <tr>
                                <td class="label">Waktu</td>
                                <td class="separator">:</td>
                                <td class="value" id="modalTime"></td>
                            </tr>

                            <tr>
                                <td class="label">Dokumen</td>
                                <td class="separator">:</td>
                                <td class="value" id="modalDocument"></td>
                            </tr>

                        </table>

                    </div>

                </div>

                {{-- reCAPTCHA --}}
                <div class="d-flex justify-content-center my-4">

                    <div class="g-recaptcha" data-sitekey="{{ config('recaptcha.site_key') }}">
                    </div>

                </div>

                {{-- Informasi Verifikasi --}}
                <div class="alert alert-warning border-0 mb-0">

                    <i class="fa-solid fa-triangle-exclamation me-2"></i>

                    Setelah pengajuan dikirim, permohonan akan diteruskan kepada
                    <strong>Pengelola Gedung</strong> untuk proses verifikasi.
                    Pengajuan belum dapat digunakan sebelum memperoleh persetujuan.

                </div>

            </div>

            <div class="modal-footer border-top pt-3 justify-content-between">

                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">

                    Batal

                </button>

                <button type="button" id="btnSubmitBorrowing" class="btn btn-primary px-4">

                    Ajukan Peminjaman

                </button>

            </div>

        </div>

    </div>

</div>
