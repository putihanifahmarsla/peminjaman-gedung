<div class="card-body">

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">

                <tr>
                    <th class="text-center" width="60">No</th>
                    <th>Tanggal</th>
                    <th>Nama Peminjam</th>
                    <th>Ruangan</th>
                    <th>Waktu</th>
                    <th class="text-center">Status</th>
                    <th class="text-center" width="80">Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse ($borrowings as $index => $b)
                    <tr>

                        <td class="text-center">
                            {{ $borrowings->firstItem() + $index }}
                        </td>

                        <td>
                            <div>
                                {{ \Carbon\Carbon::parse($b->start_date)->translatedFormat('d M Y') }}
                            </div>
                        </td>

                        <td>
                            <div class="text-dark">
                                {{ $b->borrowing_name }}
                            </div>
                        </td>

                        <td>

                            <div>
                                {{ $b->building->building_name ?? '-' }}
                            </div>

                        </td>

                        <td>

                            <span class="badge bg-light text-dark border">

                                <i class="fa-regular fa-clock me-1"></i>

                                {{ \Carbon\Carbon::parse($b->start_time)->format('H.i') }}
                                -
                                {{ \Carbon\Carbon::parse($b->end_time)->format('H.i') }}

                            </span>

                        </td>

                        <td class="text-center">

                            @include('admin.borrowings.partials.status-badge', [
                                'status' => $b->status,
                            ])

                        </td>

                        <td class="text-center">

                            <a href="#" onclick="event.preventDefault(); viewDetails({{ $b->id }})"
                                class="btn btn-sm text-primary" title="Lihat Detail">

                                <i class="fa-regular fa-eye"></i>

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7" class="text-center py-5">

                            <i class="fa-regular fa-folder-open fa-2x text-muted mb-3"></i>

                            <div class="text-muted">

                                Belum ada data permohonan peminjaman.

                            </div>

                        </td>

                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

    <div class="d-flex justify-content-end mt-3">

        {{ $borrowings->links() }}

    </div>

</div>
