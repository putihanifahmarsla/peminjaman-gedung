<!-- Calendar Modal -->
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
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
    <style>
        .fc {
            font-family: 'Inter', sans-serif !important;
        }

        .fc-header-toolbar {
            margin-bottom: 1.5rem !important;
        }

        .fc-button-primary {
            background-color: #459b86 !important;
            border-color: #459b86 !important;
        }

        .fc-button-primary:hover {
            background-color: #377d6c !important;
            border-color: #377d6c !important;
        }

        .fc-col-header-cell {
            background-color: #f8fafc !important;
            padding: 10px 0 !important;
            font-weight: 600 !important;
            color: #475569 !important;
        }

        .fc-event {
            cursor: pointer;
            border: none !important;
        }

        .fc-daygrid-event {
            border-radius: 6px !important;
            padding: 4px 8px !important;
            font-size: 12px !important;
            font-weight: 600 !important;
        }

        .fc-event-title {
            white-space: normal !important;
            word-break: break-word;
        }

        .fc-daygrid-day-number {
            color: #334155 !important;
            font-weight: 600;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const calendarEl = document.getElementById('calendar');
            const modalEl = document.getElementById('calendarModal');

            let calendarInitialized = false;

            const calendar = new FullCalendar.Calendar(calendarEl, {
                locale: 'id',

                initialView: 'dayGridMonth',

                height: 'auto',

                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },

                buttonText: {
                    today: 'Hari Ini',
                    month: 'Bulan',
                    week: 'Minggu',
                    day: 'Hari'
                },

                events: "{{ route('admin.borrowings.calendarEvents') }}",

                displayEventTime: true,

                eventTimeFormat: {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                },

                eventDidMount: function(info) {

                    let start = info.event.start ?
                        info.event.start.toLocaleString('id-ID') :
                        '-';

                    let end = info.event.end ?
                        info.event.end.toLocaleString('id-ID') :
                        '-';

                    info.el.setAttribute(
                        'title',
                        info.event.title +
                        '\nMulai: ' + start +
                        '\nSelesai: ' + end
                    );
                },

                loading: function(isLoading) {
                    if (isLoading) {
                        console.log('Memuat data kalender...');
                    }
                },

                eventClick: function(info) {
                    alert(
                        'Jadwal Gedung\n\n' +
                        info.event.title +
                        '\n\nMulai: ' +
                        info.event.start.toLocaleString('id-ID')
                    );
                }
            });

            modalEl.addEventListener('shown.bs.modal', function() {

                if (!calendarInitialized) {
                    calendar.render();
                    calendarInitialized = true;
                }

                calendar.refetchEvents();
                calendar.updateSize();
            });

        });
    </script>
@endpush
