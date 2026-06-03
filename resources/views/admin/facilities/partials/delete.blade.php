@push('scripts')
    <script>
        function deleteFacility(id) {
            if (confirm(
                'Yakin ingin menghapus fasilitas ini? Data yang terhubung dengan gedung mungkin akan terpengaruh.')) {
                $.ajax({
                    url: `/admin/facilities/${id}`,
                    type: 'DELETE',
                    success: function(res) {
                        if (res.success) window.location.reload();
                    },
                    error: function(xhr) {
                        alert('Gagal menghapus fasilitas.');
                    }
                });
            }
        }
    </script>
@endpush
