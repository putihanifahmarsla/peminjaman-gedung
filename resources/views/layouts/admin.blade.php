<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - SIPEGE PNP</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="{{ asset('css/admin/admin.css') }}" rel="stylesheet">

    @stack('styles')
</head>

<body>

    <!-- Sidebar -->
    <div id="sidebar">
        <div class="sidebar-brand">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" style="width:70px; margin-right:10px;">
            <h5 class="mb-0 fw-bold">SIPEGE PNP</h5>
        </div>

        <ul class="sidebar-menu">
            <li class="menu-item">
                <a href="{{ route('admin.dashboard') }}"
                    class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge-high"></i> Dashboard
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('admin.facilities.index') }}"
                    class="menu-link {{ request()->routeIs('admin.facilities.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-list-check"></i> Fasilitas
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('admin.campus-buildings.index') }}"
                    class="menu-link {{ request()->routeIs('admin.campus-buildings.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-building"></i> Gedung
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('admin.buildings.index') }}"
                    class="menu-link {{ request()->routeIs('admin.buildings.*') ? 'active' : '' }}">
                    <i class="fa-regular fa-building"></i> Ruangan
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('admin.borrowings.index') }}"
                    class="menu-link {{ request()->routeIs('admin.borrowings.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-clipboard-list"></i> Peminjaman
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('admin.reports.index') }}"
                    class="menu-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-lines"></i>
                    Laporan
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('admin.blocked-emails.index') }}"
                    class="menu-link {{ request()->routeIs('admin.blocked-emails.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-ban"></i>
                    Manajemen Email
                </a>
            </li>
        </ul>
    </div>

    <div id="sidebar-overlay"></div>

    <!-- Main Content -->
    <div id="content-wrapper" class="d-flex flex-column">
        <div class="top-navbar">
            <div class="d-flex align-items-center">
                <button class="btn d-lg-none me-3" id="sidebarToggle">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div>
                    <h5 class="fw-bold mb-1 text-dark">
                        @yield('page_title', 'Dashboard Admin')
                    </h5>

                    <small class="text-muted">
                        <a href="{{ route('admin.dashboard') }}"
                            class="fw-medium text-decoration-none breadcrumb-link">
                            Home
                        </a>
                        /
                        @yield('breadcrumb', 'Dashboard')
                    </small>
                </div>
            </div>

            <div class="d-flex align-items-center">
                <div class="dropdown">
                    <a href="#" class="d-block link-dark text-decoration-none" data-bs-toggle="dropdown">
                        <i class="fa-regular fa-circle-user fa-2x" style="color: #276241;"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        @auth
                            <li class="dropdown-item-text small">
                                <strong>{{ Auth::user()->name }}</strong><br>
                                <span class="text-muted">{{ Auth::user()->email }}</span>
                            </li>

                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                    data-bs-target="#changePasswordModal">

                                    <i class="fa-solid fa-key me-2"></i>
                                    Ganti Password
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        @else
                            <li class="dropdown-item-text small">
                                <strong>Guest</strong><br>
                                <span class="text-muted">Belum login</span>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </div>

        <div class="page-content flex-grow-1">
            @yield('content')
        </div>

        <footer class="bg-white text-center py-3 mt-auto w-100 border-top">
            <small class="text-muted fw-medium">&copy; 2026 Sistem Peminjaman Gedung - Politeknik Negeri Padang</small>
        </footer>
    </div>
    @include('admin.password.change-password-modal')


    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/admin.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.changePasswordUrl = "{{ route('admin.password.update') }}";
    </script>

    <script src="{{ asset('js/admin/passwords/change-password.js') }}"></script>
    <script src="{{ asset('js/admin/helpers/alert.js') }}"></script>

    @stack('scripts')

</body>

</html>
