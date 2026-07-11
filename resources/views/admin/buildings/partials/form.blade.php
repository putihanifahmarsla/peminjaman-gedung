<div class="row g-3">

    <!-- Nama Ruangan -->
    <div class="col-12">
        <label class="form-label fw-semibold small text-dark mb-2">
            Nama Ruangan
        </label>

        <input type="text" class="form-control bg-light border b_name" name="building_name"
            placeholder="Masukkan nama ruangan" required>
    </div>

    <!-- Lokasi Gedung -->
    <div class="col-12">
        <label class="form-label fw-semibold small text-dark mb-2">
            Lokasi Gedung
        </label>

        <select class="form-select bg-light border b_loc" name="location" required>

            <option value="">Pilih lokasi gedung</option>
            <option value="Gedung AC">Gedung AC</option>
            <option value="Gedung C">Gedung C</option>
            <option value="Gedung E">Gedung E</option>
            <option value="Gedung F">Gedung F</option>
            <option value="Gedung N">Gedung N</option>
            <option value="Gedung X">Gedung X</option>
            <option value="Gedung PKM">Gedung PKM</option>
            <option value="Gedung SBSN">Gedung SBSN</option>

        </select>
    </div>

    <div class="row">

        <!-- Latitude -->
        <div class="col-md-6">

            <label class="form-label">
                Latitude
            </label>

            <input type="text" name="latitude" class="form-control" value="{{ old('latitude') }}"
                placeholder="-0.914852">

        </div>

        <!-- Longitude -->
        <div class="col-md-6">

            <label class="form-label">
                Longitude
            </label>

            <input type="text" name="longitude" class="form-control" value="{{ old('longitude') }}"
                placeholder="100.466242">

        </div>

    </div>

    <!-- Kapasitas -->
    <div class="col-md-6">
        <label class="form-label fw-semibold small text-dark mb-2">
            Kapasitas (Orang)
        </label>

        <input type="number" class="form-control bg-light border b_cap" name="capacity"
            placeholder="Masukkan kapasitas" required>
    </div>

    <!-- Jenis Ruangan -->
    <div class="col-md-6">
        <label class="form-label fw-semibold small text-dark mb-2">
            Jenis Ruangan
        </label>

        <select class="form-select bg-light border b_type" name="room_type" required>

            <option value="">Pilih jenis ruangan</option>

            <option value="Kelas">Kelas</option>
            <option value="Aula">Aula</option>

        </select>
    </div>

    <!-- Status -->
    <div class="col-12">
        <label class="form-label fw-semibold small text-dark mb-2 d-block">
            Status
        </label>

        <div class="d-flex gap-4">

            <div class="form-check">
                <input class="form-check-input b_status" type="radio" name="status" value="active" checked>

                <label class="form-check-label small">
                    aktif
                </label>
            </div>

            <div class="form-check">
                <input class="form-check-input b_status" type="radio" name="status" value="inactive">

                <label class="form-check-label small">
                    tidak aktif
                </label>
            </div>

        </div>
    </div>

    <!-- Fasilitas -->
    <div class="col-12">
        <label class="form-label fw-semibold small text-dark mb-2 d-block">
            Fasilitas Gedung
        </label>

        <div class="row">

            @foreach ($facilities as $facility)
                <div class="col-md-6 mb-2">

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="facilities[]" value="{{ $facility->id }}">

                        <label class="form-check-label small">
                            {{ $facility->name }}
                        </label>
                    </div>

                </div>
            @endforeach

        </div>
    </div>

    <!-- Keterangan -->
    <div class="col-12">
        <label class="form-label fw-semibold small text-dark mb-2">
            Keterangan
        </label>

        <textarea class="form-control bg-light border" name="description" rows="3"
            placeholder="Opsional : Tambahkan Keterangan Gedung"></textarea>
    </div>

    <!-- Upload -->
    <div class="mb-3">
        <label class="form-label d-block fw-semibold small text-dark mb-2">
            Upload Foto Gedung
        </label>

        <input id="images" type="file" name="images[]" class="form-control" multiple accept="image/*">
        <div class="old-images d-flex flex-wrap gap-3 mt-2"></div>
    </div>
</div>
