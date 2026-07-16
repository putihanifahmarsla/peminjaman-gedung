function deleteFacility(id) {
    if (
        !confirm(
            "Yakin ingin menghapus fasilitas ini? Data yang terhubung dengan gedung mungkin akan terpengaruh.",
        )
    ) {
        return;
    }

    $.ajax({
        url: `/admin/facilities/${id}`,

        type: "DELETE",

        success: function (res) {
            if (res.success) {
                window.location.reload();
            }
        },

        error: function () {
            alert("Gagal menghapus fasilitas.");
        },
    });
}
