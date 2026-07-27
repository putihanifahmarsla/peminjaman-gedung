$(function () {

    $("#btn-get-recommendation").on("click", function (e) {

        e.preventDefault();

        const form = $("#cspForm")[0];

        if (!form.checkValidity()) {

            form.classList.add("was-validated");

            const firstInvalid = form.querySelector(":invalid");

            if (firstInvalid) {
                firstInvalid.scrollIntoView({
                    behavior: "smooth",
                    block: "center",
                });

                firstInvalid.focus();
            }

            return;
        }

        const btn = $(this);
        const originalText = btn.html();

        btn.prop("disabled", true).html(
            '<i class="fa-solid fa-spinner fa-spin me-2"></i>Mencari...'
        );

        Swal.fire({
            title: "Mencari Rekomendasi...",
            text: "Mohon tunggu sebentar",
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            },
        });

        const formData = {
            borrowing_type: $('select[name="borrowing_type"]').val(),
            event_type: $('input[name="event_type"]').val(),
            participant_count: $('input[name="participant_count"]').val(),
            start_date: $('input[name="start_date"]').val(),
            end_date: $('input[name="end_date"]').val(),
            start_time: $("#start_time").val(),
            end_time: $("#end_time").val(),
        };

        $.ajax({

            url: window.borrowRecommendationUrl,
            type: "POST",

            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },

            data: formData,

            success: function (response) {

                Swal.close();

                console.log("========== HASIL PENGUJIAN CSP ==========");
                console.log("Execution Time :", response.execution_time_ms + " ms");
                console.log("Checked Buildings :", response.checked_buildings);
                console.log("Valid Candidates :", response.valid_candidates);
                console.log("=========================================");

                renderRecommendations(response.data);

                $("#step-2-container").removeClass("d-none");

                $("html, body").animate({
                    scrollTop: $("#step-2-container").offset().top - 100
                }, 500);

            },

            error: function (xhr) {

                Swal.close();

                console.log("========== HASIL PENGUJIAN CSP ==========");

                if (xhr.responseJSON) {

                    console.log(
                        "Execution Time :",
                        xhr.responseJSON.execution_time_ms ?? "-",
                        "ms"
                    );

                    console.log(
                        "Checked Buildings :",
                        xhr.responseJSON.checked_buildings ?? "-"
                    );

                    console.log(
                        "Valid Candidates :",
                        xhr.responseJSON.valid_candidates ?? 0
                    );
                }

                console.log("=========================================");

                $("#step-2-container").addClass("d-none");

                Swal.fire({
                    icon: "error",
                    title: "Pencarian Gagal",
                    text:
                        xhr.responseJSON?.message ??
                        "Terjadi kesalahan pada sistem.",
                    confirmButtonText: "OK",
                });

            },

            complete: function () {

                btn.prop("disabled", false).html(originalText);

            }

        });

    });

});
