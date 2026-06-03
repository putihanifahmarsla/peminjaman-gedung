@extends('layouts.app')

@section('title', 'Cek Status Pengajuan - SIPEGE PNP')

@section('content')
    <div class="container py-4 mb-5">

        <div class="mb-4">
            <h3 class="fw-bold text-dark mb-3" style="color: #1e293b !important;">Cek Status Pengajuan</h3>
        </div>

        <div class="card border-0 shadow-sm rounded-3 mb-4">
            
            <div class="card-body p-4 p-md-5">
                <form id="searchStatusForm">

                    <label class="form-label fw-bold mb-2" style="color: #475569;">
                        Masukkan Kode Pengajuan
                    </label>

                    <div class="input-group" style="max-width: 500px;">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fa-solid fa-magnifying-glass text-muted"></i>
                        </span>

                        <input type="text" id="searchKeyword" class="form-control border-start-0 ps-0"
                            placeholder="Contoh: PMJ-2026-000123 atau user@email.com" required>
                    </div>

                    <div class="small fw-medium mt-3" style="color: #1e293b;">
                        Catatan:
                        <span class="text-muted fw-normal">
                            Gunakan kode pengajuan atau email yang digunakan saat mengajukan peminjaman untuk memeriksa
                            status pengajuan. </span>
                    </div>

                    <button type="submit" class="btn btn-primary mt-4 px-4" id="btn-search">
                        Cari Status
                    </button>
                </form>
            </div>
        </div>

        <!-- Hasil Pencarian -->
        <div class="card border-0 shadow-sm rounded-3 d-none" id="status-result"
            style="border: 1px solid #e2e8f0 !important;">
            <div class="row g-0">
                <div class="col-md-6 p-4 p-md-5 border-end">
                    <h5 class="fw-bold mb-4" style="color: #475569;">Hasil Pencarian</h5>

                    <div class="mb-4">
                        <span class="text-muted small">Kode Pengajuan:</span>
                        <h4 class="fw-bold text-dark mb-0" id="res-code">PMJ-2026-000123</h4>
                    </div>

                    <table class="table table-borderless table-sm small text-muted">
                        <tr>
                            <td width="150" class="py-1">Jenis Kegiatan</td>
                            <td width="10" class="py-1">:</td>
                            <td class="py-1 text-dark fw-medium" id="res-event"></td>
                        </tr>

                        <tr>
                            <td class="py-1">Lokasi</td>
                            <td class="py-1">:</td>
                            <td class="py-1 text-dark fw-medium" id="res-location"></td>
                        </tr>

                        <tr>
                            <td class="py-1">Ruangan</td>
                            <td class="py-1">:</td>
                            <td class="py-1 text-dark fw-medium" id="res-room"></td>
                        </tr>

                        <tr>
                            <td class="py-1">Tanggal & Waktu</td>
                            <td class="py-1">:</td>
                            <td class="py-1 text-dark fw-medium" id="res-datetime"></td>
                        </tr>

                        <tr>
                            <td class="py-1">Jumlah Peserta</td>
                            <td class="py-1">:</td>
                            <td class="py-1 text-dark fw-medium" id="res-participants"></td>
                        </tr>

                        <tr>
                            <td class="py-1">Tanggal Pengajuan</td>
                            <td class="py-1">:</td>
                            <td class="py-1 text-dark fw-medium" id="res-submit-date"></td>
                        </tr>

                        <tr>
                            <td class="py-1">Jenis Peminjam</td>
                            <td class="py-1">:</td>
                            <td class="py-1 text-dark fw-medium" id="res-type"></td>
                        </tr>

                        <tr>
                            <td class="py-1">Nama Peminjam</td>
                            <td class="py-1">:</td>
                            <td class="py-1 text-dark fw-medium" id="res-name"></td>
                        </tr>

                        <tr>
                            <td class="py-1">Email</td>
                            <td class="py-1">:</td>
                            <td class="py-1 text-dark fw-medium" id="res-email"></td>
                        </tr>
                    </table>
                </div>

                <div class="col-md-6 p-4 p-md-5">
                    <div class="mb-4">
                        <span class="text-dark fw-medium me-2">Status :</span>
                        <span class="badge" id="res-badge"
                            style="background-color: #d1fae5; color: #065f46; padding: 6px 12px; font-size: 0.85rem;">DISETUJUI</span>
                    </div>

                    <div class="d-flex align-items-center mb-4">
                        <i class="fa-solid fa-circle-check text-success fa-2x me-3" id="res-icon"></i>
                        <span class="text-dark small" id="res-status-text">Pengajuan disetujui oleh admin.</span>
                    </div>

                    <div class="p-3 rounded-3" id="res-note-box" style="background-color:#d1fae5;border:1px solid #a7f3d0;">

                        <div class="mb-2">
                            <span id="res-note-title" class="fw-bold" style="color:#065f46;font-size:0.9rem;">
                                Catatan Admin
                            </span>
                        </div>

                        <p class="mb-0 small" id="res-note" style="color:#065f46;">
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });

            $('#searchStatusForm').submit(function(e) {

                e.preventDefault();

                let keyword = $('#searchKeyword').val().trim();

                let $btn = $('#btn-search');
                let originalText = $btn.html();

                $btn.html(
                    '<i class="fa-solid fa-spinner fa-spin me-1"></i> Memuat...'
                );
                $btn.prop('disabled', true);

                $.ajax({
                    url: "{{ route('user.borrow.status.search') }}",
                    type: "POST",
                    data: {
                        keyword: keyword
                    },

                    success: function(response) {

                        $btn.html(originalText);
                        $btn.prop('disabled', false);

                        if (!response.success) {

                            $('#status-result').addClass('d-none');

                            alert(response.message);

                            return;
                        }

                        let data = response.data;

                        $('#res-code').text(data.code);
                        $('#res-event').text(data.event_type);
                        $('#res-location').text(data.location);
                        $('#res-room').text(data.room ?? '-');
                        $('#res-datetime').text(data.date_time);
                        $('#res-participants').text(data.participant_count);
                        $('#res-submit-date').text(data.submit_date);
                        $('#res-type').text(data.borrower_type);
                        $('#res-name').text(data.borrower_name);
                        $('#res-email').text(data.email);

                        let status = data.status.toLowerCase();

                        let badgeColor;
                        let textColor;
                        let iconClass;
                        let statusDesc;

                        if (status === 'approved') {

                            badgeColor = '#d1fae5';
                            textColor = '#065f46';

                            iconClass =
                                'fa-solid fa-circle-check text-success';

                            statusDesc =
                                'Pengajuan telah disetujui dan dapat menggunakan gedung sesuai jadwal.';

                            $('#res-badge').text('DISETUJUI');

                        } else if (status === 'rejected') {

                            badgeColor = '#fee2e2';
                            textColor = '#b91c1c';

                            iconClass =
                                'fa-solid fa-circle-xmark text-danger';

                            statusDesc =
                                'Pengajuan ditolak oleh pengelola gedung.';

                            $('#res-badge').text('DITOLAK');

                        } else {

                            badgeColor = '#fef3c7';
                            textColor = '#92400e';

                            iconClass =
                                'fa-solid fa-clock text-warning';

                            statusDesc =
                                'Pengajuan sedang menunggu proses verifikasi.';

                            $('#res-badge').text('MENUNGGU');
                        }

                        $('#res-badge').css({
                            'background-color': badgeColor,
                            'color': textColor
                        });

                        $('#res-icon').attr(
                            'class',
                            iconClass + ' fa-2x me-3'
                        );

                        $('#res-status-text').text(statusDesc);

                        $('#res-note-box').css({
                            'background-color': badgeColor,
                            'border-color': badgeColor
                        });

                        $('#res-note-title').css({
                            'color': textColor
                        });

                        $('#res-note').css({
                            'color': textColor
                        });

                        $('#res-note').text(
                            data.information ??
                            'Menunggu proses verifikasi pengelola.'
                        );

                        $('#status-result').removeClass('d-none');
                    },

                    error: function(xhr) {

                        $btn.html(originalText);
                        $btn.prop('disabled', false);

                        $('#status-result').addClass('d-none');

                        alert('Terjadi kesalahan sistem saat mengambil data.');

                        console.log(xhr.responseText);
                    }
                });
            });
        });
    </script>
@endpush
