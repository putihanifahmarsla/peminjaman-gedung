function openEditModal(data) {
    deletedImages = [];

    $("#editBuildingForm")[0].reset();

    $("#edit_b_id").val(data.id);

    let form = $("#editBuildingForm");

    form.find(".b_campusBuilding").val(data.campus_building_id);
    form.find(".b_name").val(data.building_name);
    form.find(".b_loc").val(data.location);
    form.find(".b_type").val(data.room_type);
    form.find(".b_cap").val(data.capacity);

    form.find('input[name="latitude"]').val(data.latitude);
    form.find('input[name="longitude"]').val(data.longitude);

    form.find('textarea[name="description"]').val(data.description);

    form.find('.b_status[value="' + data.status + '"]').prop("checked", true);

    form.find('input[name="facilities[]"]').prop("checked", false);

    if (data.facilities) {
        let ids = data.facilities.map((f) => f.id);

        form.find('input[name="facilities[]"]').each(function () {
            $(this).prop("checked", ids.includes(parseInt($(this).val())));
        });
    }

    let oldImages = form.find(".old-images");

    oldImages.empty();

    if (data.images) {
        data.images.forEach(function (img) {
            oldImages.append(`
                <div class="position-relative image-item">

                    <img
                        src="/storage/${img.image}"
                        class="rounded border"
                        style="width:120px;height:90px;object-fit:cover">

                    <button
                        type="button"
                        class="btn btn-danger btn-sm rounded-circle delete-image"
                        data-id="${img.id}"
                        style="
                            position:absolute;
                            top:-8px;
                            right:-8px;
                            width:24px;
                            height:24px;
                            padding:0;">

                        &times;

                    </button>

                </div>
            `);
        });
    }

    $("#editBuildingModal").modal("show");
}

$(function () {
    $("#editBuildingForm").submit(function (e) {
        e.preventDefault();

        const id = $("#edit_b_id").val();
        const formData = new FormData(this);

        deletedImages.forEach(function (imageId) {
            formData.append("delete_images[]", imageId);
        });

        formData.append("_method", "PUT");

        const btn = $("#btnSaveEdit");
        const originalHtml = btn.html();

        btn.html('<i class="fa-solid fa-spinner fa-spin"></i>').prop(
            "disabled",
            true,
        );

        $.ajax({
            url: `${window.buildingBaseUrl}/${id}`,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,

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
