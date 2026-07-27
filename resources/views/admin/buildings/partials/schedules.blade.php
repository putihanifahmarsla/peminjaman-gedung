<div class="card border-0 shadow-sm rounded-0">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
        <h6 class="fw-bold text-dark mb-0"><i class="fa-regular fa-calendar-days text-success me-2"></i>Jadwal Penggunaan
            Gedung</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="py-3 border-bottom-0 text-center">Tanggal</th>
                        <th class="py-3 border-bottom-0 text-center">Waktu</th>
                        <th class="py-3 border-bottom-0 text-center">Peminjam/Kegiatan</th>
                        <th class="py-3 border-bottom-0 text-center">Peserta</th>
                    </tr>
                </thead>
                <tbody class="small text-muted">
                    @forelse($schedules as $s)
                        <tr>
                            <td>
                                {{ \Carbon\Carbon::parse($s->schedule_date)->translatedFormat('d F Y') }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($s->start_time)->format('H.i') }} -
                                {{ \Carbon\Carbon::parse($s->end_time)->format('H.i') }}</td>
                            <td>
                                <small class="text-muted">
                                    {{ $s->borrowing->borrowing_name ?? '-' }}
                                </small>
                                <br>
                                {{ $s->borrowing->event_type ?? '-' }}
                            </td>
                            <td class="text-center">
                                {{ $s->borrowing->participant_count ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Belum ada jadwal untuk ruangan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
