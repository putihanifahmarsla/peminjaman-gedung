function deleteCampusBuilding(id) {
    if (
        !confirm(
            "Yakin ingin menghapus gedung ini? Data yang terhubung dengan ruangan mungkin akan terpengaruh.",
        )
    ) {
        return;
    }

    $.ajax({
        url: `/admin/campus-buildings/${id}`,

        type: "DELETE",

        success: function (res) {
            if (res.success) {
                window.location.reload();
            }
        },

        error: function () {
            alert("Gagal menghapus gedung.");
        },
    });
}
