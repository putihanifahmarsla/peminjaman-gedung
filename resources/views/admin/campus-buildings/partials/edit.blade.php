<!-- Edit Modal -->
<div class="modal fade" id="editCampusBuildingModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" style="color: #1e293b;">Edit Gedung</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editCampusBuildingForm">
                <div class="modal-body pt-4">
                    <input type="hidden" id="edit_campus_building_id">
                    <div class="mb-3">
                        <label class="form-label fw-medium text-muted small mb-1">Nama Gedung</label>
                        <input type="text" class="form-control bg-light border-0" id="edit_campus_building_name"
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
    <script src="{{ asset('js/admin/campus-building/edit.js') }}"></script>
@endpush
