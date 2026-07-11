document.addEventListener("DOMContentLoaded", function () {

    const calendarEl = document.getElementById("calendar");

    if (!calendarEl) return;

    const calendar = new FullCalendar.Calendar(calendarEl, {

        locale: "id",

        initialView: "dayGridMonth",

        height: 650,

        events: "/admin/borrowings-events",

        headerToolbar: {
            left: "prev,next today",
            center: "title",
            right: "dayGridMonth,timeGridWeek,timeGridDay"
        },

        buttonText: {
            today: "Hari Ini",
            month: "Bulan",
            week: "Minggu",
            day: "Hari"
        }

    });

    const modal = document.getElementById("calendarModal");

    modal.addEventListener("shown.bs.modal", function () {
        calendar.render();
        calendar.updateSize();
    });

});
