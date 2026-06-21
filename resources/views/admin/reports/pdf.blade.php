<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Gedung</title>

    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt;
            color: #000;
            margin: 20px;
        }

        /* ===========================
           KOP SURAT
        =========================== */

        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }

        .header-table td {
            border: none;
            vertical-align: middle;
            /* Tetap middle */
            padding: 0;
        }

        .logo-cell {
            width: 20%;
            text-align: center;
        }

        .logo {
            width: 110px;
            height: auto;
        }

        .header-text {
            width: 80%;
            text-align: center;
        }

        .header-text .kementerian {
            font-size: 14pt;
            line-height: 1.2;
            text-transform: uppercase;
        }

        .header-text .kampus {
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 4px 0;
        }

        .header-text .alamat {
            font-size: 9pt;
            line-height: 1.3;
        }

        .header-line {
            border-top: 2px solid #000;
            margin: 5px 0 20px 0;
        }

        /* ===========================
           JUDUL
        =========================== */

        .title {
            text-align: center;
            margin-bottom: 15px;
        }

        .title h4 {
            margin: 0;
            font-size: 15pt;
            text-transform: uppercase;
        }

        .title p {
            margin-top: 5px;
            font-size: 10pt;
        }

        /* ===========================
           FILTER
        =========================== */

        .filter-box {
            margin-bottom: 15px;
            font-size: 10pt;
        }

        /* ===========================
           TABEL
        =========================== */

        .report-table {
            width: 100%;
            border-collapse: collapse;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #000;
            padding: 6px;
            font-size: 10pt;
        }

        .report-table th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        /* ===========================
           TANDA TANGAN
        =========================== */

        .signature {
            width: 260px;
            margin-left: auto;
            margin-top: 50px;
            text-align: center;
            line-height: 1.6;
        }

        .signature-space {
            height: 70px;
        }
    </style>
</head>

<body>

    {{-- ===================== KOP SURAT ===================== --}}

    <table class="header-table">
        <tr>

            <td class="logo-cell">
                <img src="{{ public_path('assets/images/logo.png') }}" class="logo">
            </td>

            <td class="header-text">

                <div class="kementerian">
                    KEMENTERIAN PENDIDIKAN TINGGI, SAINS,<br>
                    DAN TEKNOLOGI
                </div>

                <div class="kampus">
                    POLITEKNIK NEGERI PADANG
                </div>

                <div class="alamat">
                    Kampus Politeknik Negeri Padang, Limau Manis,
                    Padang, Sumatera Barat
                    <br>
                    Telepon (0751) 72590, Faks. (0751) 72576
                </div>

            </td>

        </tr>
    </table>

    <div class="header-line"></div>

    {{-- ===================== JUDUL ===================== --}}

    <div class="title">
        <h4>LAPORAN DATA PEMINJAMAN GEDUNG</h4>

        <p>
            Tanggal Cetak :
            {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
        </p>
    </div>

    {{-- ===================== FILTER ===================== --}}

    <div class="filter-box">

        <strong>Filter :</strong>

        @if (!empty($reportType))
            Jenis Laporan: {{ $reportType }}
        @endif

        @if (!empty($buildingName))
            | Gedung: {{ $buildingName }}
        @endif

        @if (!empty($statusText))
            | Status: {{ $statusText }}
        @endif

    </div>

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

    {{-- ===================== TANDA TANGAN ===================== --}}

    <div class="signature">

        Padang,
        {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}

        <br><br>

        Mengetahui,

        <br>

        Kepala Sub Bagian Umum

        <div class="signature-space"></div>

        <strong style="font-weight: bold; text-decoration: underline;">
            Fajri Arianto, SST., MM
        </strong>

        <br>

        NIP. 1980100520003121002

    </div>

</body>

</html>
