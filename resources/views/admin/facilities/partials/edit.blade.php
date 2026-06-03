<!-- Edit Modal -->
<div class="modal fade" id="editFacilityModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" style="color: #1e293b;">Edit Fasilitas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editFacilityForm">
                <div class="modal-body pt-4">
                    <input type="hidden" id="edit_facility_id">
                    <div class="mb-3">
                        <label class="form-label fw-medium text-muted small mb-1">Nama Fasilitas</label>
                        <input type="text" class="form-control bg-light border-0" id="edit_facility_name"
                            name="name" required>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 pb-4 px-3">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning px-4 fw-medium text-white"
                        id="btnSaveEdit">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        function openEditModal(id, name) {
            $('#editFacilityForm')[0].reset();
            $('#edit_facility_id').val(id);
            $('#edit_facility_name').val(name);
            $('#editFacilityModal').modal('show');
        }

        $('#editFacilityForm').submit(function(e) {
            e.preventDefault();
            let id = $('#edit_facility_id').val();
            let btn = $('#btnSaveEdit');
            let originalText = btn.text();
            btn.html('<i class="fa-solid fa-spinner fa-spin"></i>').prop('disabled', true);

            $.ajax({
                url: `/admin/facilities/${id}`,
                type: "PUT",
                data: {
                    name: $('#edit_facility_name').val()
                },
                success: function(res) {
                    if (res.success) window.location.reload();
                },
                error: function(xhr) {
                    alert('Terjadi kesalahan: ' + (xhr.responseJSON?.message || 'Server error'));
                    btn.html(originalText).prop('disabled', false);
                }
            });
        });
    </script>
@endpush
