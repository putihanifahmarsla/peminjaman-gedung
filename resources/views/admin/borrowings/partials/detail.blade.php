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

                    <div class="col-12">

                        <div class="d-flex justify-content-end">

                            <button type="button" id="btnBlockEmail" class="btn btn-outline-danger">

                                <i class="fa-solid fa-ban me-2"></i>

                                Blokir Email

                            </button>

                        </div>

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

{{-- <div class="modal fade" id="blockEmailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow-lg" style="border-radius:16px;">

            <!-- Header -->
            <div class="modal-header border-0 pb-0">

                <div class="d-flex align-items-center">

                    <div class="rounded-circle bg-danger bg-opacity-10 p-3 me-3">

                        <i class="fa-solid fa-ban text-danger fs-3"></i>

                    </div>

                    <div>

                        <h5 class="fw-bold mb-0">
                            Blokir Email
                        </h5>

                        <small class="text-muted">
                            Cegah pengguna melakukan pengajuan baru
                        </small>

                    </div>

                </div>

                <button class="btn-close" data-bs-dismiss="modal"></button>

            </div>

            <div class="modal-body pt-4">

                <!-- Informasi -->
                <div class="alert alert-warning border-0 shadow-sm">

                    <div class="d-flex">

                        <i class="fa-solid fa-triangle-exclamation fa-xl text-warning me-3 mt-1"></i>

                        <div>

                            <div class="fw-bold mb-2">
                                Email yang akan diblokir
                            </div>

                            <div class="bg-white rounded px-3 py-2 border">

                                <i class="fa-solid fa-envelope text-primary me-2"></i>

                                <strong id="blockEmailText"></strong>

                            </div>

                            <small class="text-muted d-block mt-2">
                                Setelah diblokir, email tersebut tidak dapat
                                mengajukan peminjaman gedung sampai admin
                                membuka blokir kembali.
                            </small>

                        </div>

                    </div>

                </div>

                <!-- Alasan -->
                <div class="mt-4">

                    <label class="form-label fw-semibold">

                        Alasan Pemblokiran

                    </label>

                    <textarea
                        id="blockReason"
                        class="form-control"
                        rows="4"
                        placeholder="Contoh:
• Melakukan spam pengajuan berulang kali
• Mengirim data yang tidak valid
• Penyalahgunaan sistem"></textarea>

                    <small class="text-muted">
                        Alasan ini akan disimpan sebagai riwayat pemblokiran.
                    </small>

                </div>

            </div>

            <div class="modal-footer border-0 pt-0">

                <button
                    class="btn btn-light border px-4"
                    data-bs-dismiss="modal">

                    <i class="fa-solid fa-xmark me-1"></i>

                    Batal

                </button>

                <button
                    class="btn btn-danger px-4"
                    id="confirmBlockEmail">

                    <i class="fa-solid fa-ban me-2"></i>

                    Blokir Email

                </button>

            </div>

        </div>

    </div>
</div> --}}

@push('scripts')
    <script>
        let currentEmail = '';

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
                    currentEmail = data.email;

                    $('#v-contact').text(data.phone_number);

                    $('#v-email').text(data.email);

                    if (data.is_blocked) {

                        $('#btnBlockEmail')

                            .prop('disabled', true)

                            .removeClass('btn-outline-danger')

                            .addClass('btn-secondary')

                            .html('<i class="fa-solid fa-check me-2"></i>Email Sudah Diblokir');

                    } else {

                        $('#btnBlockEmail')

                            .prop('disabled', false)

                            .removeClass('btn-secondary')

                            .addClass('btn-outline-danger')

                            .html('<i class="fa-solid fa-ban me-2"></i>Blokir Email');

                    }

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

        // $('#block_email').off('change').on('change', function() {

        //     if ($(this).is(':checked')) {

        //         $('#blockReasonArea').slideDown();

        //     } else {

        //         $('#blockReasonArea').slideUp();

        //         $('#blockReason').val('');

        //     }

        // });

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

        $(document).on('click', '#btnBlockEmail', function() {

            Swal.fire({
                title: 'Blokir Email',
                icon: 'warning',

                html: `
            <div class="text-start">

                <p class="text-muted mb-2">
                    Email berikut akan ditambahkan ke daftar blokir sehingga
                    tidak dapat melakukan pengajuan peminjaman.
                </p>

                <div class="border rounded bg-light px-3 py-2 mb-3">

                    <i class="fa-solid fa-envelope text-danger me-2"></i>

                    <strong>${currentEmail}</strong>

                </div>

                <label class="form-label fw-semibold mb-2">
                    Alasan Pemblokiran
                </label>

                <textarea
                    id="swalReason"
                    class="form-control"
                    rows="3"
                    placeholder="Contoh:
• Spam pengajuan
• Data tidak valid
• Penyalahgunaan sistem"></textarea>

            </div>
        `,

                showCancelButton: true,

                confirmButtonText: '<i class="fa-solid fa-ban me-2"></i>Blokir',

                cancelButtonText: '<i class="fa-solid fa-xmark me-2"></i>Batal',

                confirmButtonColor: '#dc3545',

                cancelButtonColor: '#6c757d',

                focusConfirm: false,

                preConfirm: () => {

                    return {
                        reason: $('#swalReason').val()
                    }

                }

            }).then((result) => {

                if (!result.isConfirmed) return;

                $.post('/admin/blocked-emails', {

                    email: currentEmail,

                    reason: result.value.reason

                }, function() {

                    Swal.fire({

                        icon: 'success',

                        title: 'Berhasil',

                        text: 'Email berhasil diblokir.',

                        timer: 1800,

                        showConfirmButton: false

                    });

                    $('#btnBlockEmail')
                        .removeClass('btn-outline-danger')
                        .addClass('btn-secondary')
                        .prop('disabled', true)
                        .html('<i class="fa-solid fa-check me-2"></i>Email Sudah Diblokir');

                });

            });

        });

        // $('#confirmBlockEmail').click(function() {

        //     let reason = $('#blockReason').val();

        //     $.ajax({

        //         url: '/admin/blocked-emails',

        //         type: 'POST',

        //         headers: {
        //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //         },

        //         data: {

        //             email: currentEmail,

        //             reason: reason

        //         },

        //         success: function(res) {

        //             $('#blockEmailModal').modal('hide');

        //             Swal.fire({

        //                 icon: 'success',

        //                 title: 'Berhasil',

        //                 text: 'Email berhasil diblokir.'

        //             });

        //         },

        //         error: function(xhr) {

        //             Swal.fire({

        //                 icon: 'error',

        //                 title: 'Gagal',

        //                 text: xhr.responseJSON.message

        //             });

        //         }

        //     });

        // });
    </script>
@endpush
