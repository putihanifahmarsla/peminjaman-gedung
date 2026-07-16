let selectedBuildingId = null;
let confirmModal = null;
let isSubmitting = false;

$(function () {
    $(document).on("click", ".btn-open-confirmation", function () {
        const building = {
            id: $(this).data("id"),

            building_name: $(this).data("name"),

            location: $(this).data("location"),

            capacity: $(this).data("capacity"),

            status: $(this).data("status"),

            image: $(this).data("image"),
        };

        openConfirmation(building);
    });

    confirmModal = new bootstrap.Modal(
        document.getElementById("confirmBorrowingModal"),
    );

    $("#btnSubmitBorrowing").on("click", submitSelection);

    $("#confirmBorrowingModal").on("hidden.bs.modal", resetConfirmationModal);
});

/* ==========================================================
 *  OPEN CONFIRMATION MODAL
 * ========================================================== */

function openConfirmation(building) {
    selectedBuildingId = building.id;

    // Informasi Gedung
    $("#modalBuildingName").text(building.building_name);

    $("#modalBuildingLocation").text(building.location);

    $("#modalBuildingCapacity").text(building.capacity + " Orang");

    // Informasi Pengajuan
    $("#modalBorrowingType").text($("#borrowing_type option:selected").text());

    $("#modalEventType").text($('[name="event_type"]').val());

    $("#modalParticipant").text(
        $('[name="participant_count"]').val() + " Orang",
    );

    const startDate = $("#start_date").val();
    const endDate = $("#end_date").val();

    let dateText = "";

    if (startDate === endDate) {
        dateText = formatDate(startDate);
    } else {
        dateText = formatDate(startDate) + " s/d " + formatDate(endDate);
    }

    $("#modalDate").text(dateText);

    $("#modalTime").text(
        formatTime($("#start_time").val()) +
            " - " +
            formatTime($("#end_time").val()) +
            " WIB",
    );

    const file = $("#documentFile")[0]?.files[0];

    $("#modalDocument").text(file ? file.name : "-");

    confirmModal.show();
}

/* ==========================================================
 *  SUBMIT
 * ========================================================== */

function submitSelection() {
    if (isSubmitting) return;

    if (!selectedBuildingId) {
        showWarning("Gedung belum dipilih.");

        return;
    }

    const recaptchaToken = grecaptcha.getResponse();

    if (!recaptchaToken) {
        showWarning("Silakan selesaikan verifikasi reCAPTCHA.");

        return;
    }

    isSubmitting = true;

    const btn = $("#btnSubmitBorrowing");

    const originalText = btn.html();

    btn.prop("disabled", true).html(
        '<i class="fa-solid fa-spinner fa-spin me-2"></i>Menyimpan...',
    );

    const form = $("#cspForm")[0];

    const finalData = new FormData(form);

    finalData.append("building_id", selectedBuildingId);

    finalData.append("g-recaptcha-response", recaptchaToken);

    $.ajax({
        url: window.borrowStoreUrl,

        type: "POST",

        data: finalData,

        processData: false,

        contentType: false,

        success: function (response) {
            confirmModal.hide();

            $("#success-code").text(response.code);

            $("#borrowingCode").val(response.code);

            new bootstrap.Modal(document.getElementById("successModal")).show();

            btn.html(originalText).prop("disabled", false);

            isSubmitting = false;
        },

        error: function (xhr) {
            let message =
                xhr.responseJSON?.message ?? "Terjadi kesalahan pada sistem.";

            showWarning(message);

            btn.html(originalText).prop("disabled", false);

            isSubmitting = false;
        },
    });
}

/* ==========================================================
 *  RESET MODAL
 * ========================================================== */

function resetConfirmationModal() {
    selectedBuildingId = null;

    if (typeof grecaptcha !== "undefined") {
        grecaptcha.reset();
    }

    $("#btnSubmitBorrowing")
        .prop("disabled", false)
        .html('Ajukan Peminjaman <i class="fa-solid fa-paper-plane ms-2"></i>');

    isSubmitting = false;
}

/* ==========================================================
 *  HELPER
 * ========================================================== */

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

    return time.replace(":", ".");
}

function showWarning(message) {
    if (window.Swal) {
        Swal.fire({
            icon: "warning",

            title: "Perhatian",

            text: message,
        });
    } else {
        alert(message);
    }
}
