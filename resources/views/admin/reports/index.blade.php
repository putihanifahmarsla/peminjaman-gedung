@extends('layouts.admin')
@section('title', 'Kelola Laporan')
@section('page_title', 'Kelola Laporan')
@section('breadcrumb', 'Data Laporan')

@section('content')
    <form method="GET">

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body">

                <div class="row g-3 align-items-end">

                    <div class="col-md-2">

                        <label class="form-label fw-medium">
                            Jenis Laporan
                        </label>

                        <select id="reportType" class="form-select" name="report_type">

                            <option value="">
                                Pilih
                            </option>

                            <option value="daily" {{ request('report_type') == 'daily' ? 'selected' : '' }}>
                                Harian
                            </option>

                            <option value="monthly" {{ request('report_type') == 'monthly' ? 'selected' : '' }}>
                                Bulanan
                            </option>

                            <option value="yearly" {{ request('report_type') == 'yearly' ? 'selected' : '' }}>
                                Tahunan
                            </option>

                            <option value="custom" {{ request('report_type') == 'custom' ? 'selected' : '' }}>
                                Custom
                            </option>

                        </select>

                    </div>

                    <div class="col-md-4" id="periodContainer">

                    </div>

                    <div class="col-md-2">

                        <label class="form-label fw-medium">
                            Gedung
                        </label>

                        <select class="form-select" name="building_id">

                            <option value="">
                                Semua Gedung
                            </option>

                            @foreach ($buildings as $building)
                                <option value="{{ $building->id }}"
                                    {{ request('building_id') == $building->id ? 'selected' : '' }}>

                                    {{ $building->building_name }}

                                </option>
                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-2">

                        <label class="form-label fw-medium">
                            Status
                        </label>

                        <select class="form-select" name="status">

                            <option value="">
                                Semua Status
                            </option>

                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                                Disetujui
                            </option>

                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>
                                Ditolak
                            </option>

                        </select>

                    </div>

                    <div class="col-md-2">
                        <div class="d-grid gap-2">

                            <button type="submit" class="btn btn-green">
                                <i class="fa-solid fa-magnifying-glass me-1"></i>
                                Tampilkan
                            </button>

                            @if ($reports->count())
                                <div class="d-flex gap-2">

                                    {{-- PDF --}}
                                    <a href="{{ route('admin.reports.print', request()->query()) }}" class="btn btn-danger"
                                        target="_blank">

                                        <i class="fa-solid fa-file-pdf me-1"></i>
                                        Export PDF
                                    </a>

                                    {{-- EXCEL --}}
                                    <a href="{{ route('admin.reports.export.excel', request()->query()) }}"
                                        class="btn btn-success">

                                        <i class="fa-solid fa-file-excel me-1"></i>
                                        Export Excel
                                    </a>

                                </div>
                            @endif

                        </div>
                    </div>

                </div>

            </div>

        </div>

    </form>

    {{-- Statistik --}}
    @if (request()->filled('report_type'))
        <div class="row mb-4">

            <div class="col-md-4">

                <div class="card border-0 shadow-sm">

                    <div class="card-body text-center">

                        <h6 class="text-warning">
                            Total Menunggu
                        </h6>

                        <h3 class="fw-bold">
                            {{ $pendingCount }}
                        </h3>

                    </div>
                </div>
            </div>
            <div class="col-md-4">

                <div class="card border-0 shadow-sm">

                    <div class="card-body text-center">

                        <h6 class="text-success">
                            Total Disetujui
                        </h6>

                        <h3 class="fw-bold">
                            {{ $approvedCount }}
                        </h3>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card border-0 shadow-sm">

                    <div class="card-body text-center">

                        <h6 class="text-danger">
                            Total Ditolak
                        </h6>

                        <h3 class="fw-bold">
                            {{ $rejectedCount }}
                        </h3>

                    </div>

                </div>

            </div>

        </div>

        {{-- Table --}}
        @if (request()->filled('report_type'))
            @include('admin.reports.table')
        @else
            <div class="card border-0 shadow-sm">

                <div class="card-body py-5 text-center">

                    <i class="fa-solid fa-filter fa-3x text-muted mb-3"></i>

                    <h6 class="fw-bold text-dark">
                        Belum Ada Data Ditampilkan
                    </h6>

                    <p class="text-muted mb-0">
                        Silakan pilih filter laporan terlebih dahulu.
                    </p>

                </div>

            </div>
        @endif

    @endif

@endsection

@push('scripts')
    <script>
        const reportType =
            document.getElementById('reportType');

        const periodContainer =
            document.getElementById('periodContainer');

        function renderPeriodField(type) {
            let html = '';

            if (type === 'daily') {

                html = `
            <label class="form-label">
                Tanggal
            </label>

            <input
                type="date"
                name="date"
                value="{{ request('date') }}"
                class="form-control">
        `;

            } else if (type === 'monthly') {

                html = `
            <label class="form-label">
                Bulan
            </label>

            <input
                type="month"
                name="month"
                value="{{ request('month') }}"
                class="form-control">
        `;

            } else if (type === 'yearly') {

                html = `
            <label class="form-label">
                Tahun
            </label>

            <input
                type="number"
                name="year"
                value="{{ request('year', date('Y')) }}"
                class="form-control">
        `;

            } else if (type === 'custom') {

                html = `
            <div class="row">

                <div class="col-6">

                    <label class="form-label">
                        Dari
                    </label>

                    <input
                        type="date"
                        name="start_date"
                        value="{{ request('start_date') }}"
                        class="form-control">

                </div>

                <div class="col-6">

                    <label class="form-label">
                        Sampai
                    </label>

                    <input
                        type="date"
                        name="end_date"
                        value="{{ request('end_date') }}"
                        class="form-control">

                </div>

            </div>
        `;
            }

            periodContainer.innerHTML = html;
        }

        renderPeriodField(reportType.value);

        reportType.addEventListener('change', function() {

            renderPeriodField(this.value);

        });
    </script>
@endpush
