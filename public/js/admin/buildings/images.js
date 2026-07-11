let deletedImages = [];

$(document).on('click', '.delete-image', function () {

    let id = $(this).data('id');

    deletedImages.push(id);

    $(this).closest('.image-item').remove();

});
