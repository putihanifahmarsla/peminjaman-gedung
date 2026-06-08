<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman Gedung - SIPEGE PNP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/print.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body>
    <div class="container-fluid">
        <!-- Kop Surat -->
        <div class="kop-surat d-flex align-items-center">
            <div class="me-3">
                <img src="{{ asset('assets/images/logo.png') }}" class="logo-pnp" alt="Logo PNP">
            </div>
            <div class="kop-text flex-grow-1">
                <h5>Kementerian Pendidikan Tinggi, Sains, dan Teknologi</h5>
                <h4>Politeknik Negeri Padang</h4>
                <p>Kampus Limau Manis, Padang, Sumatera Barat - 25164</p>
                <p>Telepon: (0751) 72590, Fax: (0751) 72576 | Website: www.pnp.ac.id</p>
            </div>
        </div>

        <!-- Judul Dokumen -->
        <div class="doc-title">
            <h4>Laporan Data Peminjaman Gedung</h4>
            <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            @if (request('status') || request('search'))
                <p class="small text-muted">
                    Filter Aktif:
                    @if (request('status'))
                        Status ({{ ucfirst(request('status')) }})
                    @endif
                    @if (request('search'))
                        Pencarian ("{{ request('search') }}")
                    @endif
                </p>
            @endif
        </div>

        <!-- Tabel Laporan -->
        <table class="table table-report">
            <thead>
                <tr>
                    <th width="40">No</th>
                    <th>Kode</th>
                    <th>Nama Peminjam</th>
                    <th>Gedung</th>
                    <th>Tanggal Pinjam</th>
                    <th>Waktu</th>
                    <th>Jenis</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($borrowings as $index => $b)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $b->borrowing_code }}</td>
                        <td>{{ $b->borrowing_name }}</td>
                        <td>{{ $b->building->building_name ?? '-' }}</td>
                        <td>
                            @if ($b->start_date == $b->end_date)
                                {{ \Carbon\Carbon::parse($b->start_date)->translatedFormat('d F Y') }}
                            @else
                                {{ \Carbon\Carbon::parse($b->start_date)->translatedFormat('d F Y') }}
                                -
                                {{ \Carbon\Carbon::parse($b->end_date)->translatedFormat('d F Y') }}
                            @endif
                        </td>
                        <td class="text-center">
                            {{ \Carbon\Carbon::parse($b->start_time)->format('H.i') }} -
                            {{ \Carbon\Carbon::parse($b->end_time)->format('H.i') }}
                        </td>
                        <td>{{ $b->borrowing_type }}</td>
                        <td class="text-center">
                            @if ($b->status === 'approved')
                                Disetujui
                            @elseif($b->status === 'rejected')
                                Ditolak
                            @else
                                Pending
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Tidak ada data peminjaman yang cocok
                            dengan filter cetak.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Bagian Tanda Tangan -->
        <div class="ttd-container clearfix">
            <div class="ttd-block">
                <p>Padang, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                <p>Mengetahui,</p>
                <p class="fw-bold" style="margin-top: -10px;">Kepala Sub Bagian Umum</p>
                <div class="ttd-space"></div>
                <p class="fw-bold text-decoration-underline" style="margin-bottom: 2px;">( Fajri Arianto, SST., MM )</p>
                <p style="margin-top: 0;">NIP. 1980100520003121002</p>
            </div>
        </div>
    </div>

    <!-- FontAwesome for printable page buttons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        // Auto trigger print modal on page load
        window.onload = function() {
            window.print();
        };
    </script>
</body>

</html>
