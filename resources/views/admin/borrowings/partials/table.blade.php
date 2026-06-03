<div class="table-responsive">
    <table class="table align-middle mb-0">

        <thead style="background-color: #f8fafc;">
            <tr>
                <th class="text-center py-3" width="50">No</th>
                <th class="py-3">Tanggal</th>
                <th class="py-3">Nama Peminjam</th>
                <th class="py-3">Ruangan</th>
                <th class="py-3">Waktu</th>
                <th class="py-3">Kegiatan</th>
                <th class="text-center py-3">Status</th>
                <th class="text-center py-3" width="80">Aksi</th>
            </tr>
        </thead>

        <tbody>

            @forelse($borrowings as $index => $b)
                <tr>

                    <!-- Nomor -->
                    <td class="text-center">
                        {{ $borrowings->firstItem() + $index }}
                    </td>

                    <!-- Tanggal -->
                    <td>
                        {{ \Carbon\Carbon::parse($b->start_date)->format('d-m-Y') }}
                    </td>

                    <!-- Nama -->
                    <td>
                        {{ $b->borrowing_name }}
                    </td>

                    <!-- Gedung -->
                    <td>
                        {{ $b->building->building_name ?? '-' }}
                    </td>

                    <!-- Waktu -->
                    <td>
                        {{ \Carbon\Carbon::parse($b->start_time)->format('H.i') }}
                        -
                        {{ \Carbon\Carbon::parse($b->end_time)->format('H.i') }}
                    </td>

                    <!-- Keperluan -->
                    <td>
                        {{ $b->event_type }}
                    </td>

                    <!-- Status -->
                    <td class="text-center">
                        @include('admin.borrowings.partials.status-badge', [
                            'status' => $b->status,
                        ])
                    </td>

                    <!-- Aksi -->
                    <td>
                        <div class="d-flex justify-content-center">
                            <button class="btn btn-sm text-primary" onclick="viewDetails({{ $b->id }})">

                                <i class="fa-solid fa-eye"></i>

                            </button>
                        </div>
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">
                        Belum ada data permohonan peminjaman
                    </td>
                </tr>
            @endforelse

        </tbody>

    </table>
</div>

<div class="d-flex justify-content-between align-items-center mt-3">

    <div class="small text-muted">
        Menampilkan {{ $borrowings->firstItem() ?? 0 }}
        sampai {{ $borrowings->lastItem() ?? 0 }}
        dari {{ $borrowings->total() }} data
    </div>

    <div>
        {{ $borrowings->links('pagination::bootstrap-4') }}
    </div>

</div>
