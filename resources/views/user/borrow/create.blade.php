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

                                <div class="invalid-feedback">
                                    Nama lengkap wajib diisi.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Email <span class="text-danger">*</span>
                                </label>

                                <input type="email" class="form-control" name="email" placeholder="nama@gmail.com"
                                    required>

                                <div class="invalid-feedback">
                                    Masukkan alamat email yang valid.
                                </div>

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

                                <div class="invalid-feedback">
                                    Nomor HP harus diawali 08 dan terdiri dari 10-13 digit.
                                </div>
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

                                <div class="invalid-feedback">
                                    Silakan pilih jenis peminjam.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" id="identity_label">
                                    Identitas <span class="text-danger">*</span>
                                </label>

                                <input type="text" class="form-control" id="identity_number" name="identity_number"
                                    placeholder="Masukkan identitas" required>

                                <div class="invalid-feedback">
                                    Nomor identitas tidak sesuai.
                                </div>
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

                                <div class="invalid-feedback">
                                    Jenis kegiatan wajib diisi.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Jumlah Peserta <span class="text-danger">*</span>
                                </label>

                                <input type="number" class="form-control" name="participant_count"
                                    placeholder="Masukkan jumlah peserta" required>

                                <div class="invalid-feedback">
                                    Jumlah peserta minimal 1 orang.
                                </div>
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

                                        <div class="invalid-feedback">
                                            Pilih tanggal mulai.
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <label class="form-label">
                                            Tanggal Selesai<span class="text-danger">*</span>
                                        </label>

                                        <input type="date" id="end_date" name="end_date" min="{{ $minDate }}"
                                            class="form-control" required>

                                        <div class="invalid-feedback">
                                            Pilih tanggal selesai.
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="mb-3">

                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <label class="form-label">
                                            Waktu Mulai<span class="text-danger">*</span>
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

                                        <div class="invalid-feedback">
                                            Pilih jam mulai.
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">
                                            Waktu Selesai<span class="text-danger">*</span>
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

                                        <div class="invalid-feedback">
                                            Pilih jam selesai.
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Surat Permohonan (PDF)
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="file" id="documentFile" name="document" class="d-none" accept=".pdf"
                                    required>

                                {{-- Upload Box --}}
                                <div id="uploadBox" class="file-upload-wrapper"
                                    onclick="document.getElementById('documentFile').click()">

                                    <i class="fa-solid fa-cloud-arrow-up fs-1 text-primary mb-3"></i>

                                    <h6 class="fw-semibold mb-1">
                                        Seret file ke sini atau klik untuk memilih
                                    </h6>

                                    <small class="text-muted">
                                        Format PDF • Maksimal 2 MB
                                    </small>

                                </div>

                                {{-- Card File Terpilih --}}
                                <div id="selectedFile" class="d-none mt-3"></div>

                                <div class="invalid-feedback d-block" id="documentError"></div>

                            </div>

                        </div>

                    </div>

                    <!-- Tombol -->
                    <div class="d-flex justify-content-center mt-5">
                        <button type="submit" id="btn-get-recommendation" class="btn btn-primary px-4 py-2">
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

    @include('user.borrow.partials.success-modal')
    @include('user.borrow.partials.confirm-modal')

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
