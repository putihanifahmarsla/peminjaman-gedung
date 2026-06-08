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
                            <p class="small text-muted mb-1 fw-bold">Data Peminjam</p>
                            <div class="fw-bold text-dark" style="font-size: 1.1rem;"><span id="v-name"></span></div>
                            <div class="small text-dark fw-medium mb-2" id="v-inst"></div>
                            <div class="small text-muted"><i class="fa-solid fa-phone me-1"></i> <span
                                    id="v-contact"></span></div>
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
                    <div class="text-end">
                        <button type="submit" class="btn btn-green px-5 py-2 fw-medium shadow-sm"
                            id="btnSaveStatus">Simpan Keputusan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        function viewDetails(id) {
            $.get(`/admin/borrowings/${id}`, function(res) {
                if (res.success) {
                    let data = res.data;
                    $('#borrow_id').val(data.id);
                    $('#v-code').text(data.borrowing_code);

                    let s = data.status;
                    let statText = s === 'approved' ? '<span class="text-success">Disetujui</span>' : (s ===
                        'rejected' ? '<span class="text-danger">Ditolak</span>' :
                        '<span class="text-warning">Pending</span>');
                    $('#v-status').html(statText);

                    $('#v-name').text(data.borrowing_name);
                    $('#v-inst').text(data.institution ? `${data.borrowing_type} - ${data.institution}` : data
                        .borrowing_type);
                    $('#v-contact').text(`${data.phone_number} | ${data.email}`);

                    $('#v-building').text(data.building ? data.building.building_name : '-');
                    $('#v-event').text(`${data.event_type} (${data.participant_count} Peserta)`);
                    let scheduleText = '';

                    if (data.start_date === data.end_date) {

                        scheduleText =
                            `${data.start_date} | ${data.start_time.substring(0,5)} - ${data.end_time.substring(0,5)}`;

                    } else {

                        scheduleText =
                            `${data.start_date} s/d ${data.end_date} | ${data.start_time.substring(0,5)} - ${data.end_time.substring(0,5)}`;
                    }

                    $('#v-schedule').text(scheduleText);

                    if (data.document) {
                        $('#v-doc').attr('href', `/storage/${data.document}`).show();
                    } else {
                        $('#v-doc').hide();
                    }

                    $('#action_status').val(data.status === 'pending' ? '' : data.status);
                    $('#information').val(data.information || '');

                    if (data.status !== 'pending') {

                        $('#action_status').prop('disabled', true);

                        $('#information').prop('readonly', true);

                        $('#btnSaveStatus').hide();

                    } else {

                        $('#action_status').prop('disabled', false);

                        $('#information').prop('readonly', false);

                        $('#btnSaveStatus').show();
                    }

                    $('#borrowModal').modal('show');
                }
            });
        }

        $('#approvalForm').submit(function(e) {
            e.preventDefault();

            let id = $('#borrow_id').val();
            let status = $('#action_status').val();
            let note = $('#information').val();

            if (note.trim() === '') {
                alert('Keterangan keputusan wajib diisi.');
                $('#information').focus();
                return;
            }

            let btn = $('#btnSaveStatus');
            let originalText = btn.text();

            btn.html('<i class="fa-solid fa-spinner fa-spin"></i> Memproses...')
                .prop('disabled', true);

            $.ajax({
                url: `/admin/borrowings/${id}/status`,
                type: 'POST',
                data: {
                    _method: 'PUT',
                    status: status,
                    information: note
                },
                success: function(res) {
                    if (res.success) {
                        $('#borrowModal').modal('hide');
                        window.location.reload();
                    }
                },
                error: function(xhr) {
                    alert(
                        'Terjadi kesalahan: ' +
                        (xhr.responseJSON?.message || 'Server error')
                    );

                    btn.html(originalText)
                        .prop('disabled', false);
                }
            });
        });
    </script>
@endpush
