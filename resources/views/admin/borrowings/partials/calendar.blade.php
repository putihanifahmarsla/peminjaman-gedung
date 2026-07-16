<div class="modal fade" id="calendarModal" tabindex="-1" aria-labelledby="calendarModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" id="calendarModalLabel" style="color: #1e293b;"><i
                        class="fa-regular fa-calendar text-success me-2"></i>Jadwal Penggunaan Gedung</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-3">
                <div
                    class="d-flex justify-content-between align-items-center mb-3 p-2 bg-light border rounded flex-wrap gap-2">
                    <div class="small text-muted">
                        <i class="fa-solid fa-circle-info text-primary me-1"></i> Kalender menampilkan jadwal peminjaman
                        gedung yang telah disetujui.
                    </div>

                    <div class="d-flex gap-3">
                        <div class="d-flex align-items-center small fw-semibold text-muted">
                            <span class="d-inline-block rounded-circle me-1"
                                style="width: 12px; height: 12px; background-color: #459b86;"></span> Aktif / Akan
                            Datang
                        </div>

                        <div class="d-flex align-items-center small fw-semibold text-muted">
                            <span class="d-inline-block rounded-circle me-1"
                                style="width: 12px; height: 12px; background-color: #94a3b8;"></span> Sudah Terpakai
                            (Selesai)
                        </div>

                    </div>
                </div>

                <div id="calendar" style="min-height: 550px;"></div>

            </div>
        </div>
    </div>
</div>

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.19/index.global.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin/pages/calendar.css') }}">
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.19/index.global.min.js"></script>
    <script src="{{ asset('js/admin/borrowings/calendar.js') }}"></script>
@endpush
