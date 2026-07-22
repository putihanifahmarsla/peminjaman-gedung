<div class="row g-3">

    <!-- Nama Ruangan -->
    <div class="col-6">
        <label class="form-label fw-semibold small text-dark mb-2">
            Nama Ruangan
        </label>

        <input type="text" class="form-control bg-light border b_name" name="building_name"
            placeholder="Masukkan nama ruangan" required>
    </div>

    <!-- Nama Gedung -->
    <div class="col-md-6">
        <label class="form-label fw-semibold small text-dark mb-2">
            Nama Gedung
        </label>

        <select class="form-select bg-light border" name="campus_building_id" required>

            <option value="">-- Pilih Gedung --</option>

            @foreach ($campusBuildings as $campusBuilding)
                <option value="{{ $campusBuilding->id }}">
                    {{ $campusBuilding->name }}
                </option>
            @endforeach
        </select>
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
    <!-- Upload -->
    <div class="mb-3">
        <label class="form-label d-block fw-semibold small text-dark mb-2">
            Upload Foto Gedung
            <span class="text-muted">(Maksimal 5 gambar)</span>
        </label>

        <input type="file" id="images" name="images[]" class="form-control" multiple accept="image/*">
        <small class="text-muted">
            Format: JPG, JPEG, PNG, WEBP, HEIC • Maksimal 2 MB per gambar
        </small>

        <div class="old-images d-flex flex-wrap gap-3 mt-2"></div>
    </div>
</div>
