<div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Peminjam</th>
                <th>Gedung</th>
                <th>Tanggal</th>
                <th class="text-center" width="80">Aksi</th>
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

                        @if ($report->status == 'pending')
                            <span class="badge w-100 py-1"
                                style="background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a;">Pending</span>
                        @elseif ($report->status == 'approved')
                            <span class="badge w-100 py-1"
                                style="background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0;">Disetujui</span>
                        @else
                            <span class="badge w-100 py-1"
                                style="background-color: #fee2e2; color: #b91c1c; border: 1px solid #fecaca;">Ditolak</span>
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
