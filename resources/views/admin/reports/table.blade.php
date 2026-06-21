<div class="table-responsive mt-4">

    <table class="table table-hover">

        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Peminjam</th>
                <th>Gedung</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($reports as $index => $report)
                <tr>

                    <td>
                        {{ $reports->firstItem() + $index }}
                    </td>

                    <td>
                        {{ $report->borrowing_code }}
                    </td>

                    <td>
                        {{ $report->borrowing_name }}
                    </td>

                    <td>
                        {{ $report->building->building_name ?? '-' }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($report->start_date)->translatedFormat('d M Y') }}
                    </td>

                    <td>

                        @if ($report->status == 'approved')
                            <span class="badge bg-success">
                                Disetujui
                            </span>
                        @else
                            <span class="badge bg-danger">
                                Ditolak
                            </span>
                        @endif

                    </td>

                </tr>
            @endforeach

        </tbody>

    </table>

</div>

<div class="mt-3">
    {{ $reports->links() }}
</div>
