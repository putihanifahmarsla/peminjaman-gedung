@extends('layouts.app')

@section('title', 'SIPEGE PNP - Sistem Informasi Peminjaman Gedung')

@section('content')

    {{-- HERO SECTION --}}
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-start g-5">
                <div class="col-lg-6">
                    <h1 class="hero-title mt-0">
                        Sistem Informasi
                        <span class="text-gradient">
                            Peminjaman Gedung
                        </span>
                        Politeknik Negeri Padang
                    </h1>
                    <p class="hero-description">
                        SIPEGE merupakan sistem informasi peminjaman gedung yang
                        membantu civitas akademika Politeknik Negeri Padang dalam
                        melakukan pengajuan peminjaman secara online dengan
                        rekomendasi gedung menggunakan metode
                        <strong>Constraint Satisfaction Problem (CSP)</strong>
                        dan
                        <strong>Backtracking</strong>.
                    </p>

                    <div class="hero-action">
                        <a href="{{ route('user.borrow.create') }}" class="btn btn-primary btn-lg">
                            Ajukan Peminjaman
                            <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                        <a href="{{ route('buildings.index') }}" class="btn btn-outline-dark btn-lg">
                            Informasi Gedung
                        </a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-image-card">
                        <img src="{{ asset('assets/images/Gedung SBSN.jpeg') }}" alt="Politeknik Negeri Padang"
                            class="hero-image">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FEATURE SECTION --}}
    <section class="section">
        <div class="container">
            <div class="section-heading">
                <h2 class="section-title">
                    Mengapa Menggunakan SIPEGE PNP?
                </h2>
                <p class="section-description">
                    SIPEGE dirancang untuk memberikan proses peminjaman gedung
                    yang lebih cepat, transparan, dan efisien melalui sistem
                    berbasis web serta rekomendasi otomatis menggunakan
                    Constraint Satisfaction Problem (CSP) dan Backtracking.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-xl-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fa-solid fa-bolt"></i>
                        </div>
                        <h4>
                            Praktis & Cepat
                        </h4>
                        <p>
                            Pengajuan dilakukan secara online tanpa harus datang
                            ke pengelola gedung sehingga proses menjadi lebih
                            efisien.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fa-solid fa-building"></i>
                        </div>
                        <h4>
                            Data Gedung Terintegrasi
                        </h4>
                        <p>
                            Informasi kapasitas, fasilitas, dan jadwal gedung
                            tersedia dalam satu sistem yang mudah diakses.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <h4>
                            Transparan
                        </h4>
                        <p>
                            Seluruh proses pengajuan dapat dipantau melalui fitur
                            cek status sehingga pengguna mengetahui perkembangan
                            permohonannya.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fa-solid fa-brain"></i>
                        </div>
                        <h4>
                            Rekomendasi Otomatis
                        </h4>
                        <p>
                            Sistem memberikan rekomendasi gedung yang memenuhi
                            seluruh constraint menggunakan algoritma CSP dan
                            Backtracking.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CARA KERJA --}}
    <section class="section section-light">
        <div class="container">
            <div class="section-heading">
                <h2 class="section-title">
                    Cara Kerja SIPEGE
                </h2>
                <p class="section-description">
                    Proses peminjaman dilakukan secara bertahap mulai dari
                    pengajuan hingga keputusan akhir oleh pengelola.
                </p>
            </div>

            <div class="row g-4">
                {{-- Pengguna --}}
                <div class="col-lg-6">
                    <div class="process-card">
                        <div class="process-header">
                            <i class="fa-solid fa-user"></i>
                            <h4>Alur Pengguna</h4>
                        </div>

                        <div class="timeline">
                            <div class="timeline-item">
                                <span class="timeline-number">1</span>
                                <div>
                                    <h6>Isi Formulir</h6>
                                    <p>
                                        Lengkapi data pemohon, kegiatan,
                                        jadwal pelaksanaan, jumlah peserta,
                                        serta unggah surat permohonan.
                                    </p>
                                </div>
                            </div>

                            <div class="timeline-item">
                                <span class="timeline-number">2</span>
                                <div>
                                    <h6>Validasi oleh Sistem</h6>
                                    <p>
                                        Sistem melakukan pemeriksaan terhadap
                                        kapasitas gedung, jadwal penggunaan,
                                        dan constraint lainnya.
                                    </p>
                                </div>
                            </div>

                            <div class="timeline-item">
                                <span class="timeline-number">3</span>
                                <div>
                                    <h6>Rekomendasi Gedung</h6>
                                    <p>
                                        SIPEGE menampilkan gedung yang memenuhi
                                        seluruh constraint menggunakan CSP
                                        dan Backtracking.
                                    </p>
                                </div>
                            </div>

                            <div class="timeline-item">
                                <span class="timeline-number">4</span>
                                <div>
                                    <h6>Dapatkan Kode Pengajuan</h6>
                                    <p>
                                        Setelah pengajuan berhasil,
                                        pengguna memperoleh kode melalui Email dan WhatsApp yang dapat digunakan
                                        untuk memantau status.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Admin --}}
                <div class="col-lg-6">
                    <div class="process-card">
                        <div class="process-header">
                            <i class="fa-solid fa-user-shield"></i>
                            <h4>Verifikasi Pengelola</h4>
                        </div>

                        <div class="timeline">
                            <div class="timeline-item">
                                <span class="timeline-number dark">
                                    1
                                </span>
                                <div>
                                    <h6>Pemeriksaan Dokumen</h6>
                                    <p>
                                        Pengelola memeriksa surat
                                        permohonan yang telah
                                        diunggah oleh pemohon.
                                    </p>
                                </div>
                            </div>

                            <div class="timeline-item">
                                <span class="timeline-number dark">
                                    2
                                </span>
                                <div>
                                    <h6>Validasi Ketersediaan</h6>
                                    <p>
                                        Pengelola memastikan tidak
                                        terdapat agenda internal
                                        yang berbenturan.
                                    </p>
                                </div>
                            </div>

                            <div class="timeline-item">
                                <span class="timeline-number dark">
                                    3
                                </span>
                                <div>
                                    <h6>Keputusan Akhir</h6>
                                    <p>
                                        Pengajuan disetujui atau
                                        ditolak beserta catatan
                                        apabila diperlukan.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CSP FLOW --}}
    <section class="section">
        <div class="container">
            <div class="section-heading">
                <h2 class="section-title">
                    Bagaimana SIPEGE Menentukan Gedung?
                </h2>
                <p class="section-description">
                    Sistem menggunakan Constraint Satisfaction Problem (CSP)
                    sebagai metode pencarian solusi dan Backtracking untuk
                    menemukan gedung yang memenuhi seluruh constraint.
                </p>
            </div>

            <div class="algorithm-wrapper">
                <div class="algorithm-item">
                    <div class="algorithm-icon">
                        <i class="fa-solid fa-file-circle-plus"></i>
                    </div>
                    <h5>Input Pengajuan</h5>
                    <p>
                        Data pemohon, jadwal, kegiatan,
                        kapasitas peserta dan unggahan surat permohonan.
                    </p>
                </div>

                <div class="algorithm-arrow">
                    <i class="fa-solid fa-arrow-right"></i>
                </div>

                <div class="algorithm-item">
                    <div class="algorithm-icon">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <h5>Validasi Constraint</h5>
                    <p>
                        Pemeriksaan jadwal,
                        kapasitas, status gedung,
                        dan aturan penggunaan gedung.
                    </p>
                </div>
                <div class="algorithm-arrow">
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
                <div class="algorithm-item highlight">
                    <div class="algorithm-icon">
                        <i class="fa-solid fa-brain"></i>
                    </div>
                    <h5>
                        CSP & Backtracking
                    </h5>
                    <p>
                        Sistem mencari kombinasi
                        gedung yang memenuhi
                        seluruh constraint.
                    </p>
                </div>

                <div class="algorithm-arrow">
                    <i class="fa-solid fa-arrow-right"></i>
                </div>

                <div class="algorithm-item success">
                    <div class="algorithm-icon">
                        <i class="fa-solid fa-building"></i>
                    </div>
                    <h5>
                        Rekomendasi Gedung
                    </h5>
                    <p>
                        Gedung yang valid
                        ditampilkan kepada
                        pengguna.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="cta-section">
        <div class="container">
            <div class="cta-card">
                <h2>
                    Siap Mengajukan Peminjaman Gedung?
                </h2>
                <p>
                    Ajukan peminjaman secara online melalui
                    SIPEGE PNP dan dapatkan rekomendasi gedung
                    yang sesuai dengan kebutuhan kegiatan Anda.
                </p>
                <a href="{{ route('user.borrow.create') }}" class="btn btn-primary btn-lg">
                    Ajukan Peminjaman
                    <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>
@endsection
