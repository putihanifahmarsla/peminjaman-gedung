<form action="{{ route('admin.borrowings.index') }}" method="GET" class="mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex gap-2 flex-grow-1">
            <div class="input-group shadow-sm" style="max-width: 300px;">
                <span class="input-group-text bg-white border-end-0"><i
                        class="fa-solid fa-magnifying-glass text-muted"></i></span>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="form-control border-start-0 ps-0" placeholder="Cari peminjam / kegiatan">
            </div>

            <select name="status" class="form-select shadow-sm" style="max-width: 150px;"
                onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>

            @if (request()->hasAny(['search', 'status']) && (request('search') != '' || request('status') != ''))
                <a href="{{ route('admin.borrowings.index') }}" class="btn btn-light shadow-sm border"><i
                        class="fa-solid fa-rotate-left"></i> Reset</a>
            @endif

            <!-- Tombol submit tersembunyi agar enter di input text tetap jalan -->
            <button type="submit" class="d-none"></button>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-green px-4 shadow-sm fw-medium" data-bs-toggle="modal"
                data-bs-target="#calendarModal">
                <i class="fa-regular fa-calendar me-1"></i> Kalender
            </button>
            <a href="{{ route('admin.borrowings.print', request()->query()) }}" target="_blank"
                class="btn btn-outline-danger px-4 shadow-sm fw-medium" style="color:#dc3545;">
                <i class="fa-solid fa-file-pdf me-1"></i> Export PDF
            </a>
        </div>
    </div>
</form>
