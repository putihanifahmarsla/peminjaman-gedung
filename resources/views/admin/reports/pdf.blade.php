<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Gedung</title>

    <style>
        {!! file_get_contents(public_path('css/admin/pages/report.css')) !!}
    </style>
    @stack('styles')
</head>

<body>
    {{-- ===================== JUDUL ===================== --}}

    <div class="report-header">

        <h2>LAPORAN DATA PEMINJAMAN GEDUNG
            <br>POLITEKNIK NEGERI PADANG
        </h2>

    </div>

    <div class="divider"></div>

    {{-- ===================== FILTER ===================== --}}

    <div class="filter-title">
        Filter Laporan
    </div>

    <table class="filter-table">

        <tr>
            <td>Jenis Laporan</td>
            <td>:</td>
            <td>{{ $reportType }}</td>
        </tr>

        <tr>
            <td>Gedung</td>
            <td>:</td>
            <td>{{ $buildingName ?: 'Semua Gedung' }}</td>
        </tr>

        <tr>
            <td>Status</td>
            <td>:</td>
            <td>{{ $statusText ?: 'Semua Status' }}</td>
        </tr>

    </table>

    {{-- ===================== TABEL ===================== --}}

    <table class="report-table">

        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Kode</th>
                <th width="18%">Nama Peminjam</th>
                <th width="18%">Gedung</th>
                <th width="15%">Tanggal</th>
                <th width="12%">Waktu</th>
                <th width="8%">Jenis</th>
                <th width="9%">Status</th>
            </tr>
        </thead>

        <tbody>

            @forelse($borrowings as $index => $b)
                <tr>

                    <td class="text-center">
                        {{ $index + 1 }}
                    </td>

                    <td>
                        {{ $b->borrowing_code }}
                    </td>

                    <td>
                        {{ $b->borrowing_name }}
                    </td>

                    <td>
                        {{ $b->building->building_name ?? '-' }}
                    </td>

                    <td class="text-center">

                        @if ($b->start_date == $b->end_date)
                            {{ \Carbon\Carbon::parse($b->start_date)->translatedFormat('d F Y') ?? \Carbon\Carbon::parse($b->start_date)->format('d/m/Y') }}
                        @else
                            {{ \Carbon\Carbon::parse($b->start_date)->translatedFormat('d F Y') ?? \Carbon\Carbon::parse($b->start_date)->format('d/m/Y') }}
                            -
                            {{ \Carbon\Carbon::parse($b->end_date)->translatedFormat('d F Y') ?? \Carbon\Carbon::parse($b->end_date)->format('d/m/Y') }}
                        @endif

                    </td>

                    <td class="text-center">

                        {{ \Carbon\Carbon::parse($b->start_time)->format('H:i') }}
                        -
                        {{ \Carbon\Carbon::parse($b->end_time)->format('H:i') }}

                    </td>

                    <td class="text-center">
                        {{ $b->borrowing_type }}
                    </td>

                    <td class="text-center">

                        @if ($b->status == 'approved')
                            Disetujui
                        @elseif ($b->status == 'rejected')
                            Ditolak
                        @else
                            Pending
                        @endif

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="8" class="text-center">
                        Tidak ada data laporan.
                    </td>
                </tr>
            @endforelse

        </tbody>

    </table>

    {{-- ===================== INFO CETAK ===================== --}}

    <div class="print-info">

        <strong>Dicetak oleh</strong>
        : {{ $printedBy }}

        <br>

        <strong>Waktu cetak</strong>
        : {{ $printedAt->translatedFormat('d F Y, H:i') }} WIB

    </div>

</body>

</html>
