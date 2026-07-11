document.addEventListener('DOMContentLoaded', function () {

    $('#phone_number').on('input', function () {

        let phoneValue = $(this).val();

        phoneValue = phoneValue.replace(/[^0-9]/g, '');

        if (phoneValue.length > 13) {
            phoneValue = phoneValue.substring(0, 13);
        }

        $(this).val(phoneValue);
    });

    $('#phone_number').on('blur', function () {

        let phone = $(this).val();

        if (!/^08[0-9]{8,11}$/.test(phone)) {

            this.setCustomValidity(
                'Nomor HP harus diawali 08 dan memiliki panjang 10-13 digit'
            );

        } else {

            this.setCustomValidity('');

        }
    });

    $('#borrowing_type').change(function () {

        let type = $(this).val();

        let identityInput = $('#identity_number');
        let identityLabel = $('#identity_label');

        identityInput.val('');

        switch (type) {

            case 'Mahasiswa':

                identityLabel.html(
                    'NIM <span class="text-danger">*</span>'
                );

                identityInput.attr({
                    placeholder: 'Masukkan NIM',
                    maxlength: 10,
                    pattern: '[0-9]{10}'
                });

                break;

            case 'Dosen':

                identityLabel.html(
                    'NIP <span class="text-danger">*</span>'
                );

                identityInput.attr({
                    placeholder: 'Masukkan NIP',
                    maxlength: 18,
                    pattern: '[0-9]{18}'
                });

                break;

            case 'Umum':

                identityLabel.html(
                    'NIK <span class="text-danger">*</span>'
                );

                identityInput.attr({
                    placeholder: 'Masukkan NIK',
                    maxlength: 16,
                    pattern: '[0-9]{16}'
                });

                break;
        }
    });

    $('#documentFile').change(function () {

        let fileName =
            $(this).val().split('\\').pop();

        $('#fileName').text(
            fileName
                ? 'File terpilih: ' + fileName
                : ''
        );
    });

    $('#btn-back-form').click(function () {

        $('#step-2-container')
            .addClass('d-none');

        $('html, body').animate({
            scrollTop: 0
        }, 500);
    });

    $('#start_date').on('change', function () {

        let startDate = $(this).val();

        $('#end_date').attr(
            'min',
            startDate
        );

        if ($('#end_date').val() < startDate) {
            $('#end_date').val('');
        }
    });

});
