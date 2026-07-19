@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Pengelola Gedung')
@section('breadcrumb', 'Dashboard')

@section('content')
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-4">
            <div class="mb-4 pb-2">
                <h5 style="color: #475569; font-weight: 400;">Selamat Datang, <strong style="color: #1e293b;">Pengelola
                        Gedung!</strong>
                </h5>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h6 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-chart-simple text-primary me-2"></i>
                    Statistik Peminjaman Gedung Tahun {{ now()->year }}
                </h6>
            </div>

            <div class="row g-4 mb-5">

                <div class="col-6 col-lg-3">
                    <div class="card dashboard-stat-card text-white border-0 shadow-sm h-100"
                        style="background-color: #2563eb; border-radius: 12px;">
                        <div class="card-body p-4 d-flex flex-column align-items-center justify-content-center text-center">
                            <i class="fa-solid fa-file-signature fa-2x mb-3 opacity-75"></i>
                            <h6 class="fw-medium mb-2">Total Permohonan</h6>
                            <h1 class="fw-bold mb-0 display-10">{{ $total }}</h1>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card dashboard-stat-card text-white border-0 shadow-sm h-100"
                        style="background-color: #f59e0b; border-radius: 12px;">
                        <div class="card-body p-4 d-flex flex-column align-items-center justify-content-center text-center">
                            <i class="fa-solid fa-clock-rotate-left fa-2x mb-3 opacity-75"></i>
                            <h6 class="fw-medium mb-2">Pending</h6>
                            <h1 class="fw-bold mb-0 display-10">{{ $pending }}</h1>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="card dashboard-stat-card border-0 shadow-sm overflow-hidden rounded-3">
                        <div class="row g-0 text-white text-center h-100">

                            <!-- Disetujui -->
                            <div class="col-6 d-flex align-items-stretch" style="background-color:#459b86;">
                                <div class="card-body w-100 d-flex flex-column justify-content-center align-items-center">
                                    <i class="fa-regular fa-circle-check mb-3 opacity-75"></i>
                                    <h6 class="fw-medium mb-2">Disetujui</h6>
                                    <h1 class="fw-bold mb-0">{{ $approved }}</h1>
                                </div>
                            </div>

                            <!-- Ditolak -->
                            <div class="col-6 d-flex align-items-stretch" style="background-color:#ef4444;">
                                <div class="card-body w-100 d-flex flex-column justify-content-center align-items-center">
                                    <i class="fa-regular fa-circle-xmark mb-3 opacity-75"></i>
                                    <h6 class="fw-medium mb-2">Ditolak</h6>
                                    <h1 class="fw-bold mb-0">{{ $rejected }}</h1>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart Section -->
            <div class="card border-0 shadow-sm rounded-0 mb-5">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-4">
                        <i class="fa-solid fa-chart-line text-success me-2"></i>Grafik Tren Peminjaman Gedung Tahun
                        {{ now()->year }}
                    </h6>
                    <div class="dashboard-chart">
                        <canvas id="monthlyBorrowingsChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                @php
                    $months = [
                        1 => 'Januari',
                        2 => 'Februari',
                        3 => 'Maret',
                        4 => 'April',
                        5 => 'Mei',
                        6 => 'Juni',
                        7 => 'Juli',
                        8 => 'Agustus',
                        9 => 'September',
                        10 => 'Oktober',
                        11 => 'November',
                        12 => 'Desember',
                    ];
                @endphp
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        window.chartData = @json($chartData);
    </script>

    <script src="{{ asset('js/admin/dashboard/chart.js') }}"></script>
@endpush
