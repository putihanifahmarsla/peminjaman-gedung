<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SIPEGE PNP')</title>

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- Custom CSS --}}
    <link href="{{ asset('css/app/app.css') }}" rel="stylesheet">

    @stack('styles')
</head>

<body class="d-flex flex-column min-vh-100">

    {{-- ===========================
        NAVBAR
    ============================ --}}
    <nav class="navbar navbar-expand-lg sticky-top">

        <div class="container">

            {{-- Logo --}}
            <a class="navbar-brand" href="{{ route('home') }}">

                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Politeknik Negeri Padang"
                    class="navbar-logo">

                <div class="brand-text">

                    <span class="brand-title">
                        SIPEGE PNP
                    </span>

                    <small class="brand-subtitle">
                        Sistem Informasi Peminjaman Gedung
                    </small>

                </div>

            </a>

            {{-- Mobile Toggle --}}
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                {{-- Menu --}}
                <ul class="navbar-nav mx-auto">

                    <li class="nav-item">

                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            Beranda
                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link {{ request()->routeIs('buildings.index') ? 'active' : '' }}"
                            href="{{ route('buildings.index') }}">
                            Informasi Gedung
                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link {{ request()->routeIs('user.borrow.create') ? 'active' : '' }}"
                            href="{{ route('user.borrow.create') }}">
                            Ajukan Peminjaman
                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link {{ request()->routeIs('user.borrow.status') ? 'active' : '' }}"
                            href="{{ route('user.borrow.status') }}">
                            Cek Status
                        </a>

                    </li>

                </ul>

                {{-- Login --}}
                <div class="d-flex align-items-center">

                    <a href="{{ route('login') }}" class="btn btn-outline-dark">
                        Login Pengelola
                        <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>

                </div>

            </div>

        </div>

    </nav>

    {{-- ===========================
        CONTENT
    ============================ --}}
    <main class="flex-grow-1 overflow-hidden">

        @yield('content')

    </main>

    {{-- ===========================
        FOOTER
    ============================ --}}
    <footer class="footer">
        <div class="container">
            <div class="row gy-4 align-items-center">
                <div class="col-lg-6">
                    <h5 class="footer-title">
                        SIPEGE PNP
                    </h5>
                    <p class="footer-description">
                        Sistem Informasi Peminjaman Gedung berbasis web
                        yang membantu proses pengajuan, pengelolaan,
                        dan rekomendasi gedung di
                        Politeknik Negeri Padang menggunakan
                        Constraint Satisfaction Problem (CSP)
                        dan algoritma Backtracking.
                    </p>
                </div>

                <div class="col-lg-3">
                    <h6 class="footer-heading">
                        Menu
                    </h6>
                    <ul class="footer-links">
                        <li>
                            <a href="{{ route('home') }}">
                                Beranda
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('buildings.index') }}">
                                Informasi Gedung
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('user.borrow.create') }}">
                                Ajukan Peminjaman
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('user.borrow.status') }}">
                                Cek Status
                            </a>
                        </li>

                    </ul>

                </div>

                <div class="col-lg-3 text-lg-end">
                    <h6 class="footer-heading">
                        SIPEGE PNP
                    </h6>
                    <p class="mb-2">
                        Politeknik Negeri Padang
                    </p>

                    <small>
                        © {{ date('Y') }}
                        SIPEGE PNP
                        <br>
                        Seluruh hak cipta dilindungi.
                    </small>
                </div>

            </div>
        </div>
    </footer>

    {{-- Bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- JQuery --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    {{-- SweetAlert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Google Recaptcha --}}
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    @stack('scripts')

</body>

</html>
