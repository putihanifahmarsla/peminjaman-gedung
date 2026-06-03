<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIPEGE PNP</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/auth.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <div class="login-card row g-0">
                    <div class="col-md-6 left-panel d-none d-md-flex">
                        <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" style="width:150px;">
                        <h2 class="fw-bold mb-4" style="letter-spacing: 1px;">SIPEGE PNP</h2>
                        <p class="mb-0 fw-medium" style="font-size: 1.05rem; line-height: 1.6;">Sistem Informasi
                            Peminjaman Gedung<br>Politeknik Negeri Padang</p>
                    </div>
                    <div class="col-md-6 right-panel">
                        <div class="text-center mb-5">
                            <h3 class="fw-bold text-dark mb-2">Login Pengelola</h3>
                            <p class="text-muted small">
                                Masuk untuk mengelola pengajuan peminjaman dan jadwal penggunaan gedung.
                            </p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger p-2 small rounded-3">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <input type="email" name="email" class="form-control p-2" placeholder="Email"
                                    required autofocus style="border: 1px solid #cbd5e1; border-radius: 6px;">
                            </div>
                            <div class="mb-4">
                                <input type="password" name="password" class="form-control p-2" placeholder="Password"
                                    required style="border: 1px solid #cbd5e1; border-radius: 6px;">
                            </div>
                            <button type="submit" class="btn btn-orange w-100 p-2 py-2 mb-4 rounded-3">Login</button>

                            <div class="text-center">
                                <a href="#" class="text-muted small text-decoration-none d-block mb-3">Lupa
                                    password?</a>
                                {{-- <span class="small text-muted">Belum punya akun? <a href="#" class="text-primary text-decoration-none">Daftar</a></span> --}}
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>

</html>
