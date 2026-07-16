function viewDetails(id) {
    fetch(`/admin/borrowings/${id}`)
        .then((res) => res.json())
        .then((result) => {
            if (!result.success) {
                alert("Data tidak ditemukan");
                return;
            }

            const data = result.data;

            document.getElementById("v-code").textContent = data.borrowing_code;
            document.getElementById("v-status").textContent = data.status;
            document.getElementById("v-name").textContent = data.borrowing_name;
            document.getElementById("v-inst").textContent = data.borrowing_type;
            document.getElementById("v-contact").textContent =
                data.phone_number;
            document.getElementById("v-email").textContent = data.email;

            document.getElementById("v-building").textContent =
                data.building.building_name;

            const startDate = formatDate(data.start_date);
            const endDate = formatDate(data.end_date);

            const schedule =
                data.start_date === data.end_date
                    ? `${startDate} • ${formatTime(data.start_time)} - ${formatTime(data.end_time)} WIB`
                    : `${startDate} s/d ${endDate} • ${formatTime(data.start_time)} - ${formatTime(data.end_time)} WIB`;

            document.getElementById("v-schedule").textContent = schedule;
            document.getElementById("v-event").textContent =
                `${data.event_type} (${data.participant_count} peserta)`;

            document.getElementById("v-doc").href = `/storage/${data.document}`;

            document.getElementById("borrow_id").value = data.id;

            document.getElementById("information").value =
                data.information ?? "";

            //------------------------------------
            // tombol blokir email
            //------------------------------------

            const blockBtn = document.getElementById("btnBlockEmail");

            if (data.is_blocked) {
                blockBtn.disabled = true;

                blockBtn.className = "btn btn-secondary px-4";

                blockBtn.innerHTML =
                    '<i class="fa-solid fa-check me-2"></i>Email Sudah Diblokir';
            } else {
                blockBtn.disabled = false;

                blockBtn.className = "btn btn-outline-danger px-4";

                blockBtn.innerHTML =
                    '<i class="fa-solid fa-ban me-2"></i>Blokir Email';
            }

            //------------------------------------
            // tombol simpan keputusan
            //------------------------------------

            const saveBtn = document.getElementById("btnSaveStatus");

            const status = document.getElementById("action_status");

            const info = document.getElementById("information");

            if (data.status === "pending") {
                saveBtn.disabled = false;

                saveBtn.className = "btn btn-green px-5 py-2 shadow-sm";

                saveBtn.innerHTML = "Simpan Keputusan";

                status.disabled = false;

                info.readOnly = false;
            } else {
                status.disabled = true;

                info.readOnly = true;

                saveBtn.disabled = true;

                if (data.status === "approved") {
                    saveBtn.className = "btn btn-success px-5 py-2";

                    saveBtn.innerHTML =
                        '<i class="fa-solid fa-check me-2"></i>Sudah Disetujui';
                } else {
                    saveBtn.className = "btn btn-danger px-5 py-2";

                    saveBtn.innerHTML =
                        '<i class="fa-solid fa-xmark me-2"></i>Sudah Ditolak';
                }
            }

            new bootstrap.Modal(document.getElementById("borrowModal")).show();
        });
}

window.viewDetails = viewDetails;

function formatDate(date) {
    if (!date) return "-";

    return new Date(date).toLocaleDateString("id-ID", {
        day: "numeric",
        month: "long",
        year: "numeric",
    });
}

function formatTime(time) {
    if (!time) return "-";

    return time.substring(0, 5).replace(":", ".");
}
