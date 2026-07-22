<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - SIPEGE PNP</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link href="{{ asset('css/admin/pages/auth.css') }}"
        rel="stylesheet">

    @stack('styles')

</head>

<body>

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-12 col-lg-10">

                <div class="login-card row g-0">

                    {{-- Panel Kiri --}}
                    <div class="col-md-6 left-panel">

                        <img src="{{ asset('assets/images/logo.png') }}"
                            class="login-logo"
                            alt="Logo">

                        <h2 class="fw-bold mb-4"
                            style="letter-spacing:1px;">
                            SIPEGE PNP
                        </h2>

                        <p class="mb-0 fw-medium"
                            style="font-size:1.05rem;line-height:1.6;">
                            Sistem Informasi Peminjaman Gedung
                            <br>
                            Politeknik Negeri Padang
                        </p>

                    </div>

                    {{-- Panel Kanan --}}
                    <div class="col-md-6 right-panel">

                        @yield('content')

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>

</html>