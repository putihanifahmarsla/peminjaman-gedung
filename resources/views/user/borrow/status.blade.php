@extends('layouts.app')

@section('title', 'Cek Status Pengajuan - SIPEGE PNP')

@section('content')
    <div class="container">
        <div class="section-heading">
            <h2 class="section-title">
                Cek Status Peminjaman
            </h2>
            <p class="section-description mx-0">
                Masukkan kode pengajuan yang telah dikirim melalui email dan whatsapp untuk
                mengetahui perkembangan proses peminjaman gedung.
            </p>
        </div>

        <div class="content-card mb-4">
            <div class="p-4 p-lg-5">
                <form id="searchStatusForm">
                    <label class="form-label mb-2">
                        Kode Pengajuan
                    </label>

                    <div class="input-group status-search-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fa-solid fa-magnifying-glass text-muted"></i>
                        </span>

                        <input type="text" class="form-control border-start-0 ps-0" id="searchKeyword"
                            placeholder="Masukkan kode pengajuan (Contoh: PMJ-2026-000123)" required>
                    </div>

                    <div class="information-box mt-4">
                        <div class="d-flex">
                            <div class="me-3">
                                <i class="fa-solid fa-circle-info"></i>
                            </div>
                            <div>

                                <h6>
                                    Informasi
                                </h6>

                                <p>
                                    Kode pengajuan dikirim secara otomatis ke email dan whatsapp setelah
                                    formulir peminjaman berhasil dikirim.
                                </p>

                            </div>
                        </div>
                    </div>

                    <button class="btn btn-primary mt-4 px-4" id="btn-search">
                        <i class="fa-solid fa-magnifying-glass me-2"></i>
                        Cari Status
                    </button>
                </form>
            </div>
        </div>

        <!-- Hasil Pencarian -->
        <div class="content-card d-none" id="status-result">
            <div class="p-4 p-lg-5">
                <div class="status-summary mb-5">

                    <div class="status-icon" id="statusIcon">
                        <i id="res-icon" class="fa-solid fa-circle-check"></i>
                    </div>

                    <div class="status-content">

                        <div class="status-header">

                            <h3 class="mb-0">
                                Status Pengajuan
                            </h3>

                            <span id="res-badge" class="status-badge">
                                DISETUJUI
                            </span>

                        </div>

                        <p id="res-status-text" class="mt-2">
                            Pengajuan telah disetujui.
                        </p>

                    </div>

                </div>

                <div class="status-timeline mb-5">

                    <div class="timeline-item active" id="step-submitted">

                        <div class="timeline-circle">
                            <i class="fa-solid fa-file-circle-check"></i>
                        </div>

                        <div class="timeline-content">
                            <h6>Pengajuan Dikirim</h6>
                            <small>
                                Formulir peminjaman berhasil diterima sistem.
                            </small>
                        </div>

                    </div>

                    <div class="timeline-line" id="line-1"></div>

                    <div class="timeline-item" id="step-review">

                        <div class="timeline-circle">
                            <i class="fa-solid fa-user-check"></i>
                        </div>

                        <div class="timeline-content">
                            <h6>Verifikasi Pengelola</h6>
                            <small>
                                Pengajuan sedang diperiksa oleh pengelola.
                            </small>
                        </div>

                    </div>
                </div>


                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="detail-card">
                                <h5 class="detail-title">
                                    Detail Pengajuan
                                </h5>

                                <div class="detail-list">
                                    <div class="detail-item">
                                        <span>Kode Pengajuan</span>
                                        <strong id="res-code"></strong>
                                    </div>

                                    <div class="detail-item">
                                        <span>Jenis Kegiatan</span>
                                        <strong id="res-event"></strong>
                                    </div>

                                    <div class="detail-item">
                                        <span>Lokasi</span>
                                        <strong id="res-location"></strong>
                                    </div>

                                    <div class="detail-item">
                                        <span>Ruangan</span>
                                        <strong id="res-room"></strong>
                                    </div>

                                    <div class="detail-item">
                                        <span>Tanggal & Waktu</span>
                                        <strong id="res-datetime"></strong>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="detail-card">
                                <h5 class="detail-title">
                                    Informasi Pemohon
                                </h5>

                                <div class="detail-list">
                                    <div class="detail-item">
                                        <span>Nama</span>
                                        <strong id="res-name"></strong>
                                    </div>

                                    <div class="detail-item">
                                        <span>Email</span>
                                        <strong id="res-email"></strong>
                                    </div>

                                    <div class="detail-item">
                                        <span>Jenis Peminjam</span>
                                        <strong id="res-type"></strong>
                                    </div>

                                    <div class="detail-item">
                                        <span>Jumlah Peserta</span>
                                        <strong id="res-participants"></strong>
                                    </div>

                                    <div class="detail-item">
                                        <span>Tanggal Pengajuan</span>
                                        <strong id="res-submit-date"></strong>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="information-box mt-4" id="res-note-box">
                        <h6 id="res-note-title">
                            Catatan Pengelola
                        </h6>
                        <p id="res-note" class="mb-0"></p>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    @push('scripts')
        <script>
            window.searchStatusUrl =
                "{{ route('user.borrow.status.search') }}";
        </script>

        <script src="{{ asset('js/user/status/search.js') }}"></script>
    @endpush
