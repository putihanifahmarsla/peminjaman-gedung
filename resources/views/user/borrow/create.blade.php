@extends('layouts.app')

@section('title', 'Ajukan Peminjaman - SIPEGE PNP')

@section('content')
    <div class="container">
        <div class="section-heading">
            <h2 class="section-title">
                Ajukan Peminjaman Gedung
            </h2>
            <p class="section-description mx-0">
                Lengkapi seluruh informasi pada formulir berikut untuk mengajukan
                peminjaman gedung. Pastikan data yang diisi sudah benar agar proses
                verifikasi dapat dilakukan dengan lebih cepat.
            </p>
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

                                <input type="text" class="form-control" id="phone_number" name="phone_number"
                                    placeholder="08xxxxxxxxxx" maxlength="13" pattern="[0-9]{10,13}" required>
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
        window.borrowRecommendationUrl =
            "{{ route('user.borrow.recommendation') }}";

        window.borrowStoreUrl =
            "{{ route('user.borrow.store') }}";
    </script>

    <script src="{{ asset('js/user/borrow/time.js') }}"></script>
    <script src="{{ asset('js/user/borrow/form.js') }}"></script>

    <script src="{{ asset('js/user/borrow/recommendation-render.js') }}"></script>
    <script src="{{ asset('js/user/borrow/recommendation.js') }}"></script>

    <script src="{{ asset('js/user/borrow/submission.js') }}"></script>
    <script src="{{ asset('js/user/borrow/success.js') }}"></script>
@endpush
