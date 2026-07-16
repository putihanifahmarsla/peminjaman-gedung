$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    $("#searchStatusForm").submit(function (e) {
        e.preventDefault();

        let keyword = $("#searchKeyword").val().trim();

        let btn = $("#btn-search");

        let originalText = btn.html();

        btn.html('<i class="fa-solid fa-spinner fa-spin me-2"></i> Mencari...');

        btn.prop("disabled", true);

        $.ajax({
            url: window.searchStatusUrl,

            type: "POST",

            data: {
                keyword: keyword,
            },

            success: function (response) {
                btn.html(originalText);

                btn.prop("disabled", false);

                if (!response.success) {
                    $("#status-result").addClass("d-none");

                    Swal.fire({
                        icon: "warning",
                        title: "Data Tidak Ditemukan",
                        text: response.message,
                        confirmButtonColor: "#d97706",
                    });

                    return;
                }

                let data = response.data;

                $("#res-code").text(data.code);

                $("#res-event").text(data.event_type);

                $("#res-location").text(data.location);

                $("#res-room").text(data.room ?? "-");

                $("#res-datetime").text(data.date_time);

                $("#res-participants").text(data.participant_count);

                $("#res-submit-date").text(data.submit_date);

                $("#res-type").text(data.borrower_type);

                $("#res-name").text(data.borrower_name);

                $("#res-email").text(data.email);

                let status = data.status.toLowerCase();
                let badgeClass = "";
                let iconClass = "";
                let title = "";
                let description = "";

                // Reset Timeline
                $("#step-submitted").removeClass("active");
                $("#step-review").removeClass(
                    "active approved rejected pending",
                );
                $("#line-1").removeClass("active");

                // Step pertama selalu aktif
                $("#step-submitted").addClass("active");

                if (status === "pending") {
                    badgeClass = "status-pending";
                    iconClass = "fa-solid fa-clock";
                    title = "MENUNGGU";

                    description =
                        "Pengajuan Anda sedang diproses oleh pengelola. Silakan menunggu hingga proses verifikasi selesai.";

                    $("#step-review").addClass("active pending");

                    $("#step-review i")
                        .removeClass()
                        .addClass("fa-solid fa-hourglass-half");

                    $("#step-review h6").text("Verifikasi Pengelola");

                    $("#step-review small").text(
                        "Pengajuan sedang diperiksa oleh pengelola.",
                    );
                } else if (status === "approved") {
                    badgeClass = "status-approved";
                    iconClass = "fa-solid fa-circle-check";
                    title = "DISETUJUI";

                    description =
                        "Pengajuan telah disetujui. Silakan menggunakan gedung sesuai jadwal yang telah ditetapkan.";

                    $("#line-1").addClass("active");

                    $("#step-review").addClass("active approved");

                    $("#step-review i")
                        .removeClass()
                        .addClass("fa-solid fa-circle-check");

                    $("#step-review h6").text("Disetujui");

                    $("#step-review small").text(
                        "Pengajuan telah disetujui oleh pengelola.",
                    );
                } else {
                    badgeClass = "status-rejected";
                    iconClass = "fa-solid fa-circle-xmark";
                    title = "DITOLAK";

                    description =
                        "Pengajuan tidak dapat diproses. Silakan membaca catatan dari pengelola.";

                    $("#line-1").addClass("active");

                    $("#step-review").addClass("active rejected");

                    $("#step-review i")
                        .removeClass()
                        .addClass("fa-solid fa-circle-xmark");

                    $("#step-review h6").text("Ditolak");

                    $("#step-review small").text(
                        "Pengajuan ditolak oleh pengelola.",
                    );
                }

                $("#res-badge")
                    .removeClass(
                        "status-approved status-rejected status-pending",
                    )
                    .addClass(badgeClass)
                    .text(title);

                $("#res-icon").attr("class", iconClass);

                $("#statusIcon")
                    .removeClass("approved rejected pending")
                    .addClass(status);

                $("#res-status-text").text(description);

                $("#res-note").text(
                    data.information ??
                        "Belum terdapat catatan dari pengelola.",
                );

                $("#status-result")
                    .hide()
                    .removeClass("d-none")
                    .fadeIn(300, function () {
                        $("html, body").animate(
                            {
                                scrollTop:
                                    $("#status-result").offset().top - 120,
                            },
                            600,
                        );

                        $(this).addClass("shadow-lg").css("transition", "0.5s");
                    });
            },

            error: function (xhr) {
                btn.html(originalText);

                btn.prop("disabled", false);

                $("#status-result").addClass("d-none");

                Swal.fire({
                    icon: "error",
                    title: "Terjadi Kesalahan",
                    text: "Gagal mengambil data pengajuan.",
                    confirmButtonColor: "#d97706",
                });

                console.log(xhr.responseText);
            },
        });
    });
});
