<div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead style="background-color: #f8fafc;">
            <tr>
                <th class="text-center py-3" width="50">No</th>
                <th class="py-3">Nama Ruangan</th>
                <th class="py-3">Gedung</th>
                <th class="py-3">Kategori</th>
                <th class="py-3">Kapasitas</th>
                <th class="py-3">Status</th>
                <th class="text-center py-3" width="120">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($buildings as $index => $b)
                <tr>
                    <td class="text-center">
                        {{ $buildings->firstItem() + $index }}
                    </td>

                    <td>
                        {{ $b->building_name }}
                    </td>

                    <td>
                        {{ $b->location }}
                    </td>

                    <td>
                        {{ $b->room_type }}
                    </td>

                    <td>
                        {{ $b->capacity }}
                    </td>

                    <td>
                        <span class="badge {{ $b->status === 'active' ? 'bg-success' : 'bg-danger' }}">
                            {{ $b->status === 'active' ? 'Aktif' : 'Maintenance' }}
                        </span>
                    </td>

                    <td>
                        <div class="d-flex justify-content-center align-items-center gap-2">
                            <a href="{{ route('admin.buildings.show', $b->id) }}" class="btn btn-sm text-primary">
                                <i class="fa-regular fa-eye"></i>
                            </a>

                            <button class="btn btn-sm text-warning"
                                onclick="openEditModal({{ $b->id }}, `{{ json_encode($b) }}`)">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </button>

                            <button class="btn btn-sm text-danger" onclick="deleteBuilding({{ $b->id }})">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        Belum ada data gedung
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-between align-items-center mt-3">
    <div class="small text-muted">
        Menampilkan {{ $buildings->firstItem() ?? 0 }}
        sampai {{ $buildings->lastItem() ?? 0 }}
        dari {{ $buildings->total() }} data
    </div>

    <div>
        {{ $buildings->links('pagination::bootstrap-4') }}
    </div>
</div>

@push('scripts')
    <script>
        function deleteBuilding(id) {
            if (confirm('Yakin ingin menghapus gedung ini?')) {
                $.ajax({
                    url: `/admin/buildings/${id}`,
                    type: 'DELETE',
                    success: function(res) {
                        if (res.success) {
                            window.location.reload();
                        }
                    },
                    error: function(xhr) {
                        alert('Gagal menghapus gedung.');
                    }
                });
            }
        }
    </script>
@endpush
