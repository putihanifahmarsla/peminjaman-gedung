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
                    window.location.reload();
                }
            },

            error: function (xhr) {
                alert(
                    "Terjadi kesalahan: " +
                        (xhr.responseJSON?.message || "Server error"),
                );

                btn.html(originalText).prop("disabled", false);
            },
        });
    });
});
