@extends('layouts.app')

@section('title', 'SIPEGE PNP - Sistem Peminjaman Gedung')

@section('content')

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-7 mb-5 mb-lg-0 pe-lg-5">
                    <h1 class="display-4 fw-bold mb-4" style="color: #1e293b; line-height: 1.2;">
                        Sistem Informasi <br> <span class="text-gradient">Peminjaman Gedung</span> <br>Politeknik Negeri
                        Padang
                    </h1>
                    <p class="lead text-muted mb-4" style="font-size: 1.15rem; line-height: 1.7;">
                        SIPEGE adalah platform digital yang dirancang menggunakan teknologi AI (metode CSP & Backtracking)
                        untuk mempermudah proses pengelolaan dan peminjaman ruangan dilingkungan Politeknik Negeri Padang.
                    </p>
                    <div class="d-flex gap-3 mt-5">
                        <a href="{{ route('user.borrow.create') }}"
                            class="btn btn-primary px-4 py-3 rounded-pill fw-semibold" style="font-size: 1.1rem;">
                            Mulai Pinjam Gedung <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                        <a href="{{ route('buildings.index') }}"
                            class="btn btn-outline-secondary px-4 py-3 rounded-pill fw-semibold" style="font-size: 1.1rem;">
                            Lihat Daftar Gedung
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block position-relative">
                    <div class="bg-white p-2 rounded-4 shadow-lg position-relative"
                        style="z-index: 2; transform: rotate(2deg);">
                        <img src="{{ asset('assets/images/pkm.jpg') }}" alt="Kampus" class="img-fluid rounded-3">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mengapa Memilih Section -->
    <section class="py-5 my-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold" style="color: #1e293b;">Mengapa Memilih SIPEGE PNP?</h2>
                <p class="text-muted">Keunggulan sistem kami dibandingkan cara peminjaman konvensional.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper">
                            <i class="fa-solid fa-bolt fa-2x"></i>
                        </div>
                        <h5 class="fw-bold mb-3" style="color: #334155;">Praktis dan Cepat</h5>
                        <p class="text-muted small mb-0">Proses pengajuan dilakukan secara online tanpa perlu datang
                            langsung. Akses kapan saja dan di mana saja.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper">
                            <i class="fa-solid fa-database fa-2x"></i>
                        </div>
                        <h5 class="fw-bold mb-3" style="color: #334155;">Terintegrasi Data</h5>
                        <p class="text-muted small mb-0">Data gedung, fasilitas, dan kapasitas tersimpan secara terpusat.
                            Mencegah terjadinya bentrok jadwal.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper">
                            <i class="fa-solid fa-shield-halved fa-2x"></i>
                        </div>
                        <h5 class="fw-bold mb-3" style="color: #334155;">Transparan</h5>
                        <p class="text-muted small mb-0">Setiap pengajuan memiliki status yang jelas. Pengguna dapat melacak
                            dokumen melalui fitur Cek Status.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper">
                            <i class="fa-solid fa-chart-line fa-2x"></i>
                        </div>
                        <h5 class="fw-bold mb-3" style="color: #334155;">Manajemen Kampus</h5>
                        <p class="text-muted small mb-0">Membantu pihak kampus dan pimpinan dalam mengelola serta mengawasi
                            aset ruangan secara efisien.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cara Kerja Section -->
    <section class="py-5 bg-white border-top border-bottom">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="fw-bold" style="color: #1e293b;">Cara Kerja SIPEGE PNP</h2>
                <p class="text-muted">Proses yang terstruktur mulai dari pengisian form hingga verifikasi akhir.</p>
            </div>

            <div class="row g-5 justify-content-center">
                <div class="col-md-5">
                    <div class="card border-0 shadow-sm rounded-4 h-100" style="background-color: #f8f8fc;">
                        <div class="card-body p-4 p-lg-5">
                            <h4 class="fw-bold mb-4" style="color: #d97706;">Alur Pengajuan</h4>

                            <div class="timeline-container mt-4">
                                <div class="timeline-item">
                                    <div class="timeline-icon">1</div>
                                    <h6 class="fw-bold text-dark mb-1">Isi Formulir</h6>
                                    <p class="small text-muted mb-0">Lengkapi data pemohon, jenis kegiatan, dan jumlah
                                        peserta.</p>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-icon">2</div>
                                    <h6 class="fw-bold text-dark mb-1">Proses Rekomendasi (CSP)</h6>
                                    <p class="small text-muted mb-0">Sistem AI akan memfilter gedung yang bentrok dan tidak
                                        sesuai kapasitas.</p>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-icon">3</div>
                                    <h6 class="fw-bold text-dark mb-1">Pilih Gedung</h6>
                                    <p class="small text-muted mb-0">Sistem menampilkan rekomendasi gedung terbaik
                                        berdasarkan skor prioritas.</p>
                                </div>
                                <div class="timeline-item mb-0">
                                    <div class="timeline-icon">4</div>
                                    <h6 class="fw-bold text-dark mb-1">Dapatkan Kode</h6>
                                    <p class="small text-muted mb-0">Pengajuan selesai, Anda mendapatkan Kode PMJ untuk
                                        mengecek status.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="card border-0 shadow-sm rounded-4 h-100 bg-white"
                        style="border: 1px solid #e2e8f0 !important;">
                        <div class="card-body p-4 p-lg-5">
                            <h4 class="fw-bold mb-4" style="color: #334155;">Tahap Verifikasi Admin</h4>

                            <div class="timeline-container mt-4">
                                <div class="timeline-item">
                                    <div class="timeline-icon" style="background-color: #475569;">1</div>
                                    <h6 class="fw-bold text-dark mb-1">Pemeriksaan Berkas</h6>
                                    <p class="small text-muted mb-0">Admin akan mengunduh dan memeriksa Surat Permohonan
                                        (PDF).</p>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-icon" style="background-color: #475569;">2</div>
                                    <h6 class="fw-bold text-dark mb-1">Cek Ketersediaan Aktual</h6>
                                    <p class="small text-muted mb-0">Admin memastikan kembali tidak ada kegiatan pimpinan
                                        yang mendadak.</p>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-icon" style="background-color: #475569;">3</div>
                                    <h6 class="fw-bold text-dark mb-1">Keputusan Akhir</h6>
                                    <p class="small text-muted mb-0">Admin menyetujui (Disetujui) atau menolak (Ditolak)
                                        pengajuan beserta catatan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
