function submitSelection(id, btn)
{
    const recaptchaToken =
        grecaptcha.getResponse();

    if (recaptchaToken === '') {

        alert(
            'Silakan selesaikan verifikasi reCAPTCHA.'
        );

        return;
    }

    let originalText =
        $(btn).html();

    $(btn)
        .html(
            '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...'
        );

    $(btn).prop('disabled', true);

    let form =
        $('#cspForm')[0];

    let finalData =
        new FormData(form);

    finalData.append(
        'building_id',
        id
    );

    finalData.append(
        'g-recaptcha-response',
        recaptchaToken
    );

    $.ajax({

        url:
            window.borrowStoreUrl,

        type: 'POST',

        data: finalData,

        processData: false,

        contentType: false,

        success: function (response) {

            $(btn).html(
                'Berhasil <i class="fa-solid fa-check ms-1"></i>'
            );

            $('#success-code')
                .text(response.code);

            $('#borrowingCode')
                .val(response.code);

            let modal =
                new bootstrap.Modal(
                    document.getElementById(
                        'successModal'
                    )
                );

            modal.show();

            grecaptcha.reset();
        },

        error: function (xhr) {

            let message =
                xhr.responseJSON?.message ??
                'Terjadi kesalahan';

            alert(message);

            grecaptcha.reset();

            $(btn)
                .html(originalText);

            $(btn)
                .prop(
                    'disabled',
                    false
                );
        }
    });
}
