<div class="modal fade" id="editBuildingModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" style="color: #1e293b;">Edit Gedung</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editBuildingForm" enctype="multipart/form-data">
                <div class="modal-body pt-4">
                    <input type="hidden" id="edit_b_id">
                    @include('admin.buildings.partials.form')
                </div>
                <div class="modal-footer border-top-0 pt-0 pb-4 px-3">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning px-4 fw-medium text-white" id="btnSaveEdit">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openEditModal(id, dataStr) {
        $('#editBuildingForm')[0].reset();
        let data = JSON.parse(dataStr);
        $('#edit_b_id').val(id);

        let form = $('#editBuildingForm');
        form.find('.b_name').val(data.building_name);
        form.find('.b_loc').val(data.location);
        form.find('.b_type').val(data.room_type);
        form.find('.b_cap').val(data.capacity);
        form.find('textarea[name="description"]').val(data.description);
        form.find('.b_status[value="'+data.status+'"]').prop('checked', true);

        if (data.facilities) {
            let facilityIds = data.facilities.map(f => f.id);
            form.find('input[name="facilities[]"]').each(function() {
                $(this).prop('checked', facilityIds.includes(parseInt($(this).val())));
            });
        }

        $('#editBuildingModal').modal('show');
    }

    $('#editBuildingForm').submit(function(e) {
        e.preventDefault();
        let id = $('#edit_b_id').val();
        let formData = new FormData(this);
        formData.append('_method', 'PUT');

        let btn = $('#btnSaveEdit');
        let originalText = btn.text();
        btn.html('<i class="fa-solid fa-spinner fa-spin"></i>').prop('disabled', true);

        $.ajax({
            url: `/admin/buildings/${id}`,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if(res.success) window.location.reload();
            },
            error: function(xhr) {
                alert('Terjadi kesalahan: ' + (xhr.responseJSON?.message || 'Server error'));
                btn.html(originalText).prop('disabled', false);
            }
        });
    });
</script>
@endpush
