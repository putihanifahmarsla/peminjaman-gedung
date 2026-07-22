let deletedImages = [];

$(document).on("click", ".delete-image", function () {
    let id = $(this).data("id");

    deletedImages.push(id);

    $(this).closest(".image-item").remove();
});

const MAX_IMAGES = 5;

$(document).on("change", "#images", function () {

    const currentImages = $(this)
        .closest("form")
        .find(".existing-image")
        .length;

    const deletedImages = $(this)
        .closest("form")
        .find("input[name='delete_images[]']:checked")
        .length;

    const newImages = this.files.length;

    const totalImages = currentImages - deletedImages + newImages;

    if (totalImages > MAX_IMAGES) {

        Swal.fire({
            icon: "warning",
            title: "Jumlah Gambar Melebihi Batas",
            text: "Maksimal 5 gambar dapat diupload.",
            confirmButtonColor: "#d97706"
        });

        this.value = "";
    }
});
