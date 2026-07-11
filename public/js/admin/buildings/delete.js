function deleteBuilding(id) {

    if (!confirm('Yakin ingin menghapus gedung ini?')) {

        return;

    }

    $.ajax({

        url: `${window.buildingBaseUrl}/${id}`,

        type: 'DELETE',

        success: function (res) {

            if (res.success) {

                location.reload();

            }

        },

        error: function () {

            alert('Gagal menghapus gedung.');

        }

    });

}
