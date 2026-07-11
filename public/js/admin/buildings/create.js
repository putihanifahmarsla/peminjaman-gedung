$(function () {

    $('#createBuildingForm').submit(function (e) {

        e.preventDefault();

        let formData = new FormData(this);

        let btn = $('#btnSaveCreate');
        let originalText = btn.text();

        btn.html('<i class="fa-solid fa-spinner fa-spin"></i>')
            .prop('disabled', true);

        $.ajax({

            url: window.storeBuildingUrl,

            type: 'POST',

            data: formData,

            processData: false,

            contentType: false,

            success: function (res) {

                if (res.success) {
                    location.reload();
                }

            },

            error: function (xhr) {

                alert(
                    'Terjadi kesalahan : ' +
                    (xhr.responseJSON?.message || 'Server Error')
                );

                btn.html(originalText)
                    .prop('disabled', false);

            }

        });

    });

});
