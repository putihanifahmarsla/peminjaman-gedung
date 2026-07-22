$(document).on("submit", "#passwordForm", function (e) {

    e.preventDefault();

    $.ajax({
    url: window.changePasswordUrl,
    method: "PUT",
    data: $(this).serialize(),

        success: function (response) {

            Swal.fire({
                icon: "success",
                title: "Berhasil",
                text: response.message,
                confirmButtonColor: "#198754"
            }).then(() => {

                bootstrap.Modal.getInstance(
                    document.getElementById("changePasswordModal")
                ).hide();

                $("#passwordForm")[0].reset();

            });

        },

        error: function (xhr) {

            let message = "Terjadi kesalahan.";

            if (xhr.responseJSON?.errors) {
                message = Object.values(xhr.responseJSON.errors)[0][0];
            }

            Swal.fire({
                icon: "error",
                title: "Gagal",
                text: message,
                confirmButtonColor: "#dc3545"
            });

        }

    });

});

$(document).on("change", "#showPassword", function () {

    const type = this.checked ? "text" : "password";

    $("#passwordForm input[type='password'], #passwordForm input[type='text']")
        .not("#showPassword")
        .each(function () {
            this.type = type;
        });

});
