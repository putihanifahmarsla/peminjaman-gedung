<div class="card-body">

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th class="text-center py-3" width="80">No</th>
                    <th class="py-3">Nama Gedung</th>
                    <th class="text-center py-3" width="120">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($campusBuildings as $index => $campusBuilding)
                    <tr>
                        <td class="text-center">
                            {{ $campusBuildings->firstItem() + $index }}
                        </td>

                        <td>
                            {{ $campusBuilding->name }}
                        </td>

                        <td class="text-center">
                            <button class="btn btn-sm text-warning"
                                onclick="openEditModal({{ $campusBuilding->id }}, '{{ $campusBuilding->name }}')">
                                <i class="fa-regular fa-pen-to-square" title="Edit"></i>
                            </button>

                            {{-- <button class="btn btn-sm text-danger" onclick="deleteFacility({{ $campusBuilding->id }})">
                                <i class="fa-regular fa-trash-can" title="Hapus"></i>
                            </button> --}}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-4 text-muted">
                            Belum ada data gedung
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-end mt-3">
    {{ $campusBuildings->links() }}
</div>

@push('scripts')
    <script src="{{ asset('js/admin/campus-building/delete.js') }}"></script>
@endpush
