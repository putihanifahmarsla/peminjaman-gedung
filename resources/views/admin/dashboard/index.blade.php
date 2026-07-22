@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Pengelola Gedung')
@section('breadcrumb', 'Dashboard')

@section('content')
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-4">
            <div class="pb-2">
                <h5 style="color: #475569; font-weight: 400;">Selamat Datang, <strong style="color: #1e293b;">Pengelola
                        Gedung!</strong>
                </h5>
            </div>

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-body p-4">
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
                                <div
                                    class="card-body p-4 d-flex flex-column align-items-center justify-content-center text-center">
                                    <i class="fa-solid fa-file-signature fa-2x mb-3 opacity-75"></i>
                                    <h6 class="fw-medium mb-2">Total Permohonan</h6>
                                    <h1 class="fw-bold mb-0 display-10">{{ $total }}</h1>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3">
                            <div class="card dashboard-stat-card text-white border-0 shadow-sm h-100"
                                style="background-color: #f59e0b; border-radius: 12px;">
                                <div
                                    class="card-body p-4 d-flex flex-column align-items-center justify-content-center text-center">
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
                                        <div
                                            class="card-body w-100 d-flex flex-column justify-content-center align-items-center">
                                            <i class="fa-regular fa-circle-check mb-3 opacity-75"></i>
                                            <h6 class="fw-medium mb-2">Disetujui</h6>
                                            <h1 class="fw-bold mb-0">{{ $approved }}</h1>
                                        </div>
                                    </div>

                                    <!-- Ditolak -->
                                    <div class="col-6 d-flex align-items-stretch" style="background-color:#ef4444;">
                                        <div
                                            class="card-body w-100 d-flex flex-column justify-content-center align-items-center">
                                            <i class="fa-regular fa-circle-xmark mb-3 opacity-75"></i>
                                            <h6 class="fw-medium mb-2">Ditolak</h6>
                                            <h1 class="fw-bold mb-0">{{ $rejected }}</h1>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Grafik Frekuensi Penggunaan Gedung -->
                    <div class="card border-0 shadow-sm mb-4">

                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between align-items-center mb-4">

                                <h6 class="fw-bold mb-0">
                                    <i class="fa-solid fa-chart-bar text-success me-2"></i>
                                    Top 10 Gedung yang Paling Sering Digunakan Tahun {{ $currentYear }}
                                </h6>

                                <span class="badge bg-success">
                                    {{ $chartData->sum('total') }} Peminjaman
                                </span>

                            </div>

                            <div class="dashboard-chart">

                                <canvas id="buildingBorrowingChart"></canvas>

                            </div>

                        </div>

                    </div>

                    <div class="row g-3">

                        <div class="col-md-4">

                            <div class="card border-0 shadow-sm text-center">

                                <div class="card-body">

                                    <i class="fa-regular fa-building text-primary fa-2x mb-3"></i>

                                    <h5>{{ $totalBuildings }}</h5>

                                    <small>Total Gedung</small>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-4">

                            <div class="card border-0 shadow-sm text-center">

                                <div class="card-body">

                                    <i class="fa-solid fa-circle-check text-success fa-2x mb-3"></i>

                                    <h5>{{ $usedBuildings }}</h5>

                                    <small>Gedung Pernah Digunakan</small>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-4">

                            <div class="card border-0 shadow-sm text-center">

                                <div class="card-body">

                                    <i class="fa-solid fa-circle-minus text-danger fa-2x mb-3"></i>

                                    <h5>{{ $unusedBuildings }}</h5>

                                    <small>Belum Digunakan</small>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>
            </div>
        @endsection

        @push('scripts')
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

            <script>
                window.chartLabels = @json($chartData->pluck('building_name'));
                window.chartValues = @json($chartData->pluck('total'));
            </script>

            <script src="{{ asset('js/admin/dashboard/chart.js') }}"></script>
        @endpush
