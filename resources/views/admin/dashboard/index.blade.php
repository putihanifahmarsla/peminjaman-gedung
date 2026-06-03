@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Admin')
@section('breadcrumb', 'Dashboard')

@section('content')
    <div class="mb-4 pb-2">
        <h5 style="color: #475569; font-weight: 400;">Selamat Datang, <strong style="color: #1e293b;">Pengelola
                Gedung!</strong>
        </h5>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card text-white border-0 shadow-sm h-100" style="background-color: #2563eb; border-radius: 12px;">
                <div class="card-body p-4 d-flex flex-column align-items-center justify-content-center text-center">
                    <i class="fa-regular fa-clipboard fa-2x mb-3 opacity-75"></i>
                    <h6 class="fw-medium mb-2">Total Permohonan</h6>
                    <h1 class="fw-bold mb-0 display-10">{{ $total }}</h1>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white border-0 shadow-sm h-100" style="background-color: #f59e0b; border-radius: 12px;">
                <div class="card-body p-4 d-flex flex-column align-items-center justify-content-center text-center">
                    <i class="fa-solid fa-clock-rotate-left fa-2x mb-3 opacity-75"></i>
                    <h6 class="fw-medium mb-2">Pending</h6>
                    <h1 class="fw-bold mb-0 display-10">{{ $pending }}</h1>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 0;">
                <div class="row g-0 text-white text-center">

                    <!-- Disetujui -->
                    <div class="col-6" style="background-color: #459b86;">
                        <div class="p-4">
                            <i class="fa-solid fa-certificate fa-2x mb-3 opacity-75"></i>
                            <h6 class="fw-medium mb-2">Disetujui</h6>
                            <h1 class="fw-bold mb-0 display-10">{{ $approved }}</h1>
                        </div>
                    </div>

                    <!-- Ditolak -->
                    <div class="col-6" style="background-color: #ef4444;">
                        <div class="p-4">
                            <i class="fa-regular fa-circle-xmark fa-2x mb-3 opacity-75"></i>
                            <h6 class="fw-medium mb-2">Ditolak</h6>
                            <h1 class="fw-bold mb-0 display-10">{{ $rejected }}</h1>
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
                <i class="fa-solid fa-chart-line text-success me-2"></i>Grafik Tren Peminjaman Gedung (Tahun
                {{ now()->year }})
            </h6>
            <div style="height: 300px;">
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
        <h6 class="fw-bold text-dark mb-3">Laporan Peminjaman</h6>
        <div class="d-flex gap-2 mb-3 align-items-center">
            <span class="small text-muted fw-medium">Bulan :</span>

            <!-- Select Bulan -->
            <select class="form-select form-select-sm w-auto bg-light border-0 shadow-sm">
                @foreach ($months as $key => $month)
                    <option value="{{ $key }}" {{ now()->month == $key ? 'selected' : '' }}>
                        {{ $month }}
                    </option>
                @endforeach
            </select>

            <!-- Select Tahun -->
            <select class="form-select form-select-sm w-auto bg-light border-0 shadow-sm">
                @for ($year = now()->year; $year <= now()->year + 5; $year++)
                    <option value="{{ $year }}" {{ now()->year == $year ? 'selected' : '' }}>
                        {{ $year }}
                    </option>
                @endfor
            </select>
        </div>

        <p class="small text-muted mb-3 fw-medium">
            Rekapitulasi Peminjaman Gedung Bulan {{ $months[now()->month] }} {{ now()->year }}
        </p>
        <div class="table-responsive bg-white shadow-sm border rounded-0">
            <table class="table table-bordered mb-0">
                <thead style="background-color: #f1f5f9; color: #475569;" class="small">
                    <tr>
                        <th width="50" class="fw-semibold border-bottom-0 py-3 text-center">No</th>
                        <th class="fw-semibold border-bottom-0 py-3">Gedung</th>
                        <th class="fw-semibold border-bottom-0 py-3 text-center">Total Peminjaman</th>
                        <th class="fw-semibold border-bottom-0 py-3 text-center">Disetujui</th>
                        <th class="fw-semibold border-bottom-0 py-3 text-center">Ditolak</th>
                        <th class="fw-semibold border-bottom-0 py-3 text-center">Persentase Disetujui</th>
                    </tr>
                </thead>
                <tbody class="text-muted small">
                    @forelse($reports as $index => $r)
                        @php
                            $percentage = $r->total > 0 ? round(($r->approved / $r->total) * 100, 1) : 0;
                        @endphp
                        <tr>
                            <td class="text-center align-middle">{{ $index + 1 }}</td>
                            <td class="align-middle fw-medium text-dark">{{ $r->building_name }}</td>
                            <td class="text-center align-middle">{{ $r->total }}</td>
                            <td class="text-center align-middle text-success fw-bold">{{ $r->approved }}</td>
                            <td class="text-center align-middle text-danger fw-bold">{{ $r->rejected }}</td>
                            <td class="text-center align-middle">{{ $percentage }}%</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">Data kosong.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const ctx = document.getElementById('monthlyBorrowingsChart').getContext('2d');

            // Premium gradient color for the chart
            const gradient = ctx.createLinearGradient(0, 0, 0, 300);
            gradient.addColorStop(0, 'rgba(69, 155, 134, 0.4)');
            gradient.addColorStop(1, 'rgba(69, 155, 134, 0.0)');

            const chartData = @json($chartData);

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov',
                        'Des'
                    ],
                    datasets: [{
                        label: 'Total Peminjaman',
                        data: chartData,
                        borderColor: '#459b86',
                        borderWidth: 3,
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#459b86',
                        pointHoverRadius: 7,
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: '#459b86',
                        pointHoverBorderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            padding: 12,
                            backgroundColor: '#1e293b',
                            titleColor: '#fff',
                            bodyColor: '#cbd5e1',
                            borderColor: '#334155',
                            borderWidth: 1,
                            usePointStyle: true
                        }
                    },
                    scales: {
                        y: {
                            grid: {
                                color: '#f1f5f9'
                            },
                            ticks: {
                                color: '#64748b',
                                font: {
                                    family: 'Inter'
                                },
                                stepSize: 1
                            },
                            beginAtZero: true
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#64748b',
                                font: {
                                    family: 'Inter'
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush
