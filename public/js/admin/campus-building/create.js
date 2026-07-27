$(function () {
    $("#createCampusBuildingForm").submit(function (e) {
        e.preventDefault();

        const btn = $("#btnSaveCreate");
        const originalText = btn.html();

        btn.html('<i class="fa-solid fa-spinner fa-spin"></i>').prop(
            "disabled",
            true,
        );

        $.ajax({
            url: window.campusBuildingStoreUrl,

            type: "POST",

            data: {
                name: $("#create_campus_building_name").val(),
            },

            success: function (res) {
                if (res.success) {
                    reloadWithToast("success", res.message);
                }
            },

            error: function (xhr) {
                btn.html(originalText).prop("disabled", false);

                let message = "Terjadi kesalahan pada sistem.";

                if (xhr.status === 422 && xhr.responseJSON.errors) {
                    message = Object.values(xhr.responseJSON.errors)[0][0];
                } else if (xhr.responseJSON?.message) {
                    message = xhr.responseJSON.message;
                }

                showToast("error", message);
            },
        });
    });
});
