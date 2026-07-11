
function openEditModal(id, name) {

    $('#editFacilityForm')[0].reset();

    $('#edit_facility_id').val(id);

    $('#edit_facility_name').val(name);

    $('#editFacilityModal').modal('show');

}

$(function () {

    $('#editFacilityForm').submit(function (e) {

        e.preventDefault();

        const id = $('#edit_facility_id').val();

        const btn = $('#btnSaveEdit');

        const originalText = btn.html();

        btn.html('<i class="fa-solid fa-spinner fa-spin"></i>')
            .prop('disabled', true);

        $.ajax({

            url: `/admin/facilities/${id}`,

            type: 'PUT',

            data: {

                name: $('#edit_facility_name').val()

            },

            success: function (res) {

                if (res.success) {

                    window.location.reload();

                }

            },

            error: function (xhr) {

                alert(
                    'Terjadi kesalahan: ' +
                    (xhr.responseJSON?.message || 'Server error')
                );

                btn.html(originalText)
                    .prop('disabled', false);

            }

        });

    });

});
