$(function () {
    $("#btn-get-recommendation").click(function () {
        if (!$("#cspForm")[0].checkValidity()) {
            $("#cspForm")[0].reportValidity();

            return;
        }

        // const recaptchaToken =
        //     grecaptcha.getResponse();

        // if (recaptchaToken === '') {

        //     alert(
        //         'Silakan centang reCAPTCHA terlebih dahulu.'
        //     );

        //     return;
        // }

        let btn = $(this);

        let originalText = btn.html();

        btn.html('<i class="fa-solid fa-spinner fa-spin me-2"></i> Mencari...');

        btn.prop("disabled", true);

        let formData = {
            borrowing_type: $('select[name="borrowing_type"]').val(),

            event_type: $('input[name="event_type"]').val(),

            participant_count: $('input[name="participant_count"]').val(),

            start_date: $('input[name="start_date"]').val(),

            end_date: $('input[name="end_date"]').val(),

            start_time: $("#start_time").val(),

            end_time: $("#end_time").val(),

            // "g-recaptcha-response": recaptchaToken,
        };

        $.ajax({
            url: window.borrowRecommendationUrl,

            type: "POST",

            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },

            data: formData,

            success: function (response) {
                renderRecommendations(response.data);

                $("#step-2-container").removeClass("d-none");

                $("html, body").animate(
                    {
                        scrollTop: $("#step-2-container").offset().top - 100,
                    },
                    500,
                );
            },

            error: function (xhr) {
                let message = xhr.responseJSON?.message ?? "Terjadi kesalahan";

                alert(message);

                $("#step-2-container").addClass("d-none");
            },

            complete: function () {
                btn.html(originalText);

                btn.prop("disabled", false);
            },
        });
    });
});
