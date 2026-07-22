function openEditModal(id, name) {
    $("#editCampusBuildingForm")[0].reset();

    $("#edit_campus_building_id").val(id);

    $("#edit_campus_building_name").val(name);

    $("#editCampusBuildingModal").modal("show");
}

$(function () {
    $("#editCampusBuildingForm").submit(function (e) {
        e.preventDefault();

        const id = $("#edit_campus_building_id").val();

        const btn = $("#btnSaveEdit");

        const originalText = btn.html();

        btn.html('<i class="fa-solid fa-spinner fa-spin"></i>').prop(
            "disabled",
            true,
        );

        $.ajax({
            url: `/admin/campus-buildings/${id}`,

            type: "PUT",

            data: {
                name: $("#edit_campus_building_name").val(),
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
