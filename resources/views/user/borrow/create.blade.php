@extends('layouts.app')

@section('title', 'Ajukan Peminjaman - SIPEGE PNP')

@section('content')
    <div class="container py-4 mb-5">

        <div class="mb-4">
            <h3 class="fw-bold text-dark mb-3" style="color: #1e293b !important;">Ajukan Peminjaman</h3>
            <div class="p-3 text-dark" style="background-color: #e2e8f0; font-weight: 500;">
                Silahkan isi formulir berikut untuk mengajukan peminjaman gedung.
            </div>
        </div>

        <div class="card border-0 rounded-3 shadow-sm" style="border: 1px solid #e2e8f0 !important;">

            <div class="card-body p-4 p-md-5">
                <form id="cspForm" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-5">

                        <!-- ========================= -->
                        <!-- KOLOM KIRI : DATA PEMOHON -->
                        <!-- ========================= -->
                        <div class="col-lg-6">

                            <h6 class="fw-bold mb-4" style="color:#475569;font-size:1.1rem;">
                                Data Pemohon
                            </h6>

                            <div class="mb-3">
                                <label class="form-label">
                                    Nama Lengkap <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" name="borrowing_name"
                                    placeholder="Tuliskan nama lengkap anda" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Email <span class="text-danger">*</span>
                                </label>

                                <input type="email" class="form-control" name="email" placeholder="nama@gmail.com"
                                    required>
                                <div class="small fw-medium mt-1.5" style="color: #1e293b;">
                                    Catatan:
                                    <span class="text-muted fw-normal">
                                        Pastikan email yang dimasukkan benar dan masih aktif. Setelah pengajuan berhasil
                                        dikirim, sistem akan mengirimkan kode pengajuan melalui email tersebut.</span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Nomor Handphone <span class="text-danger">*</span>
                                </label>

                                <input type="text" class="form-control" name="phone_number" placeholder="08xxxxxxxxxx"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Jenis Peminjam <span class="text-danger">*</span>
                                </label>

                                <select class="form-select" name="borrowing_type" id="borrowing_type" required>
                                    <option value="" disabled selected>
                                        Pilih jenis peminjam
                                    </option>
                                    <option value="Mahasiswa">Mahasiswa</option>
                                    <option value="Dosen">Dosen</option>
                                    <option value="Umum">Umum</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" id="identity_label">
                                    Identitas <span class="text-danger">*</span>
                                </label>

                                <input type="text" class="form-control" id="identity_number" name="identity_number"
                                    placeholder="Masukkan identitas" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Instansi (Opsional Umum)
                                </label>

                                <input type="text" class="form-control" name="institution"
                                    placeholder="Tuliskan nama instansi / organisasi">
                            </div>

                        </div>

                        <!-- ========================= -->
                        <!-- KOLOM KANAN : DATA KEGIATAN -->
                        <!-- ========================= -->
                        <div class="col-lg-6">

                            <h6 class="fw-bold mb-4" style="color:#475569;font-size:1.1rem;">
                                Data Kegiatan
                            </h6>

                            <div class="mb-3">
                                <label class="form-label">
                                    Jenis Kegiatan <span class="text-danger">*</span>
                                </label>

                                <input type="text" class="form-control" name="event_type"
                                    placeholder="Tuliskan jenis kegiatan" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Jumlah Peserta <span class="text-danger">*</span>
                                </label>

                                <input type="number" class="form-control" name="participant_count"
                                    placeholder="Masukkan jumlah peserta" required>
                            </div>

                            <div class="mb-3">

                                <div class="row g-3">
                                    @php
                                        $minDate = now()->addDays(3)->format('Y-m-d');
                                    @endphp
                                    <div class="col-6">
                                        <label class="form-label">
                                            Tanggal Mulai<span class="text-danger">*</span>
                                        </label>

                                        <input type="date" id="start_date" name="start_date" min="{{ $minDate }}"
                                            class="form-control" required>
                                    </div>

                                    <div class="col-6">
                                        <label class="form-label">
                                            Tanggal Selesai<span class="text-danger">*</span>
                                        </label>

                                        <input type="date" id="end_date" name="end_date" min="{{ $minDate }}"
                                            class="form-control" required>
                                    </div>

                                </div>
                            </div>

                            <div class="mb-3">

                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <label class="form-label">
                                            Waktu Mulai
                                        </label>

                                        <select name="start_time" id="start_time" class="form-select" required>

                                            <option value="">
                                                Pilih Jam Mulai
                                            </option>

                                            @for ($hour = 7; $hour <= 17; $hour++)
                                                <option value="{{ sprintf('%02d:00', $hour) }}"
                                                    {{ old('start_time') == sprintf('%02d:00', $hour) ? 'selected' : '' }}>

                                                    {{ sprintf('%02d.00', $hour) }}

                                                </option>
                                            @endfor

                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">
                                            Waktu Selesai
                                        </label>

                                        <select name="end_time" id="end_time" class="form-select" required>

                                            <option value="">
                                                Pilih Jam Selesai
                                            </option>

                                            @for ($hour = 8; $hour <= 18; $hour++)
                                                <option value="{{ sprintf('%02d:00', $hour) }}"
                                                    {{ old('end_time') == sprintf('%02d:00', $hour) ? 'selected' : '' }}>

                                                    {{ sprintf('%02d.00', $hour) }}

                                                </option>
                                            @endfor

                                        </select>
                                    </div>

                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Surat Permohonan (PDF)
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="file-upload-wrapper"
                                    onclick="document.getElementById('documentFile').click()">

                                    <i class="fa-solid fa-cloud-arrow-up"></i>

                                    <p class="mb-1 fw-medium">
                                        Seret file ke sini atau pilih file
                                    </p>

                                    <small>
                                        Hanya file PDF berukuran maksimal 2MB
                                    </small>

                                    <input type="file" id="documentFile" name="document" class="d-none"
                                        accept=".pdf" required>
                                </div>

                                <div id="fileName" class="mt-2 small"></div>
                            </div>

                        </div>

                    </div>

                    <!-- reCAPTCHA -->
                    <div class="d-flex justify-content-center mt-5">
                        <div class="g-recaptcha" data-sitekey="{{ config('recaptcha.site_key') }}">
                        </div>
                    </div>

                    <!-- Tombol -->
                    <div class="d-flex justify-content-center mt-5">
                        <button type="button" id="btn-get-recommendation" class="btn btn-primary px-4 py-2">
                            Cari Gedung
                            <i class="fa-solid fa-arrow-right ms-2"></i>
                        </button>
                    </div>
                    {{-- <div class="text-end mt-5">
                        <button type="button" id="btn-get-recommendation" class="btn btn-primary px-4 py-2">
                            Cari Gedung
                            <i class="fa-solid fa-arrow-right ms-2"></i>
                        </button>
                    </div> --}}
                </form>

                <!-- Hasil Rekomendasi CSP -->
                <div class="d-none mt-5 pt-4" id="step-2-container">
                    <h4 class="fw-bold mb-3" style="color: #1e293b;">Hasil Rekomendasi Gedung</h4>

                    <div class="p-3 mb-4 rounded d-flex align-items-center"
                        style="background-color: #d1fae5; color: #065f46;">
                        <span>Ditemukan <strong id="rec-count">0</strong> gedung yang sesuai dengan kebutuhan Anda.</span>
                    </div>

                    <div class="card border-0 shadow-sm"
                        style="border-radius: 8px; border: 1px solid #e2e8f0 !important;">
                        <div class="card-header bg-white p-4 border-bottom">
                            <h6 class="fw-bold mb-1" style="color: #475569;">Rekomendasi Gedung untuk Anda</h6>
                            <small class="text-muted">Sistem telah memproses data menggunakan metode CSP &
                                Backtracking.</small>
                        </div>
                        <div class="card-body p-0" id="recommendation-results">
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="button" class="btn btn-light px-4 py-2"
                            style="background-color: #e2e8f0; font-weight: 500; color: #475569;" id="btn-back-form">
                            <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Formulir
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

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

                            {{-- <button type="button" class="btn-copy" onclick="copyCode()" title="Salin kode">

                                <i class="fa-regular fa-copy"></i>

                            </button> --}}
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

@endsection

@push('scripts')
    <script>
        document
            .getElementById('start_time')
            .addEventListener('change', function() {

                const startHour =
                    parseInt(this.value.split(':')[0]);

                const endSelect =
                    document.getElementById('end_time');

                Array.from(endSelect.options).forEach(option => {

                    if (!option.value) return;

                    const endHour =
                        parseInt(option.value.split(':')[0]);

                    option.hidden =
                        endHour <= startHour;
                });

                endSelect.value = '';
            });

        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#borrowing_type').change(function() {

                let type = $(this).val();
                let identityInput = $('#identity_number');
                let identityLabel = $('#identity_label');

                identityInput.val('');

                switch (type) {

                    case 'Mahasiswa':
                        identityLabel.html('NIM <span class="text-danger">*</span>');
                        identityInput.attr('placeholder', 'Masukkan NIM');
                        identityInput.attr('maxlength', 10);
                        identityInput.attr('pattern', '[0-9]{10}');
                        break;

                    case 'Dosen':
                        identityLabel.html('NIP <span class="text-danger">*</span>');
                        identityInput.attr('placeholder', 'Masukkan NIP');
                        identityInput.attr('maxlength', 18);
                        identityInput.attr('pattern', '[0-9]{18}');
                        break;

                    case 'Umum':
                        identityLabel.html('NIK <span class="text-danger">*</span>');
                        identityInput.attr('placeholder', 'Masukkan NIK');
                        identityInput.attr('maxlength', 16);
                        identityInput.attr('pattern', '[0-9]{16}');
                        break;
                }
            });

            $('#documentFile').change(function() {
                var fileName = $(this).val().split('\\').pop();
                $('#fileName').text(fileName ? 'File terpilih: ' + fileName : '');
            });

            $('#btn-back-form').click(function() {
                $('#step-2-container').addClass('d-none');
                $('html, body').animate({
                    scrollTop: 0
                }, 500);
            });

            $('#btn-get-recommendation').click(function() {
                if (!$('#cspForm')[0].checkValidity()) {
                    $('#cspForm')[0].reportValidity();
                    return;
                }

                // Cek reCAPTCHA
                const recaptchaToken = grecaptcha.getResponse();

                if (recaptchaToken === '') {
                    alert('Silakan centang reCAPTCHA terlebih dahulu.');
                    return;
                }

                let $btn = $(this);
                let originalText = $btn.html();
                $btn.html('<i class="fa-solid fa-spinner fa-spin me-2"></i> Mencari...');
                $btn.prop('disabled', true);

                let formData = {
                    borrowing_type: $('select[name="borrowing_type"]').val(),
                    event_type: $('input[name="event_type"]').val(),
                    participant_count: $('input[name="participant_count"]').val(),
                    start_date: $('input[name="start_date"]').val(),
                    end_date: $('input[name="end_date"]').val(),
                    start_time: $('#start_time').val(),
                    end_time: $('#end_time').val(),
                    'g-recaptcha-response': recaptchaToken
                };

                $.ajax({
                    url: "{{ route('user.borrow.recommendation') }}",
                    type: "POST",
                    data: formData,

                    success: function(response) {
                        renderRecommendations(response.data);

                        $('#step-2-container').removeClass('d-none');

                        $('html, body').animate({
                            scrollTop: $("#step-2-container").offset().top - 100
                        }, 500);
                    },

                    error: function(xhr) {

                        let message = xhr.responseJSON?.message ??
                            'Terjadi kesalahan pada sistem.';

                        alert(message);

                        $('#step-2-container').addClass('d-none');
                    },

                    complete: function() {
                        $btn.html(originalText);
                        $btn.prop('disabled', false);
                    }
                });
            });

            function renderRecommendations(buildings) {
                let container = $('#recommendation-results');
                container.empty();

                if (buildings.length === 0) {
                    $('#step-2-container').addClass('d-none');
                    alert(
                        'Mohon Maaf, Tidak ada gedung yang memenuhi syarat (Jadwal bentrok atau kapasitas kurang).'
                    );
                    return;
                }

                $('#rec-count').text(buildings.length);

                buildings.forEach(function(b, index) {
                    let borderBottom = index !== buildings.length - 1 ? 'border-bottom' : '';

                    let imgHtml = b.image ?
                        `<img src="/storage/${b.image}" class="img-fluid rounded" style="width: 100%; height: 140px; object-fit: cover;">` :
                        `<div class="bg-light rounded d-flex align-items-center justify-content-center text-muted" style="width: 100%; height: 140px; border: 1px solid #cbd5e1;"><i class="fa-solid fa-building fa-3x"></i></div>`;

                    let cardHtml = `
                    <div class="row g-0 p-4 ${borderBottom} align-items-center">
                        <div class="col-md-2 text-center">
                            ${imgHtml}
                        </div>
                        <div class="col-md-7 ps-md-4 mt-3 mt-md-0">
                            <h5 class="fw-bold mb-2" style="color: #334155;">${b.building_name}</h5>
                            <div class="text-muted small mb-1"><i class="fa-solid fa-location-dot me-2" style="color: #94a3b8;"></i>${b.location}</div>
                            <div class="text-muted small mb-1"><i class="fa-solid fa-users me-2" style="color: #94a3b8;"></i>Kapasitas: ${b.capacity} orang</div>
                            <div class="text-muted small mb-2"><i class="fa-solid fa-list-ul me-2" style="color: #94a3b8;"></i>Fasilitas: AC, Kursi, Proyektor, dan Sound System</div>
                            <div class="small text-muted mt-2">
                                Status: <span class="badge bg-success bg-opacity-25 text-success px-2 py-1 ms-1">Tersedia</span>
                            </div>
                        </div>
                        <div class="col-md-3 text-md-end mt-4 mt-md-0">
                            <button type="button" class="btn btn-primary px-4 py-2 submit-btn" onclick="submitSelection(${b.id}, this)">
                                Ajukan Peminjaman <i class="fa-solid fa-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                `;
                    container.append(cardHtml);
                });
            }
        });

        function submitSelection(id, btn) {
            // Pastikan reCAPTCHA masih valid
            const recaptchaToken = grecaptcha.getResponse();

            if (recaptchaToken === '') {
                alert('Silakan selesaikan verifikasi reCAPTCHA terlebih dahulu.');
                return;
            }
            let originalText = $(btn).html();
            $(btn).html('<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...');
            $(btn).prop('disabled', true);

            let formElement = $('#cspForm')[0];
            let finalData = new FormData(formElement);
            finalData.append('building_id', id);

            // Tambahkan token reCAPTCHA
            finalData.append(
                'g-recaptcha-response',
                recaptchaToken
            );

            $.ajax({
                url: "{{ route('user.borrow.store') }}",
                type: "POST",
                data: finalData,
                contentType: false,
                processData: false,
                success: function(response) {
                    if (response.success) {

                        $(btn).html('Berhasil <i class="fa-solid fa-check ms-1"></i>');

                        $('#success-code').text(response.code);

                        $('#borrowingCode').val(response.code);

                        let successModal =
                            new bootstrap.Modal(
                                document.getElementById('successModal')
                            );

                        successModal.show();

                        // Reset reCAPTCHA setelah berhasil
                        grecaptcha.reset();
                    }
                },
                error: function(xhr) {

                    let message = xhr.responseJSON?.message ??
                        'Terjadi kesalahan pada sistem.';

                    alert(message);

                    // Reset reCAPTCHA jika gagal
                    grecaptcha.reset();

                    $(btn).html(originalText);
                    $(btn).prop('disabled', false);
                }
            });
        }

        function copyCode(button) {

            const code = document.getElementById('success-code').innerText;

            navigator.clipboard.writeText(code);

            button.innerHTML = '<i class="fa-solid fa-check"></i>';
            button.classList.add('text-success');

            setTimeout(() => {
                button.innerHTML = '<i class="fa-regular fa-copy"></i>';
                button.classList.remove('text-success');
            }, 2000);
        }
    </script>
@endpush
