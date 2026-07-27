@extends('layouts.admin')
@section('title', 'Detail Ruangan - ' . $building->building_name)
@section('page_title', 'Detail Ruangan')
@section('breadcrumb')
    <a href="{{ route('admin.buildings.index') }}" class="fw-medium text-decoration-none breadcrumb-link">
        Data Ruangan
    </a> / Detail
@endsection

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.buildings.index') }}" class="btn btn-outline-secondary btn-sm shadow-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <!-- Card Detail Gambar & Info Utama -->
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden mb-4">

                @if ($building->images->count())

                    <div class="p-3 pb-0">

                        <div id="buildingCarousel" class="carousel slide carousel-fade rounded-3 overflow-hidden shadow-sm"
                            data-bs-ride="carousel" data-bs-interval="3000">

                            @if ($building->images->count() > 1)
                                <div class="carousel-indicators">
                                    @foreach ($building->images as $index => $image)
                                        <button type="button" data-bs-target="#buildingCarousel"
                                            data-bs-slide-to="{{ $index }}"
                                            class="{{ $index == 0 ? 'active' : '' }}">
                                        </button>
                                    @endforeach
                                </div>
                            @endif

                            <div class="carousel-inner">

                                @foreach ($building->images as $index => $image)
                                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">

                                        <div
                                            style="
                        aspect-ratio:16/9;
                        overflow:hidden;
                        background:#f8f9fa;
                    ">

                                            <img src="{{ asset('storage/' . $image->image) }}"
                                                alt="{{ $building->building_name }}" class="w-100 h-100"
                                                style="
                            object-fit:cover;
                            object-position:center;
                        ">

                                        </div>

                                    </div>
                                @endforeach

                            </div>

                            @if ($building->images->count() > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#buildingCarousel"
                                    data-bs-slide="prev">

                                    <span class="carousel-control-prev-icon"></span>

                                </button>

                                <button class="carousel-control-next" type="button" data-bs-target="#buildingCarousel"
                                    data-bs-slide="next">

                                    <span class="carousel-control-next-icon"></span>

                                </button>
                            @endif

                        </div>

                    </div>
                @else
                    <div class="p-3 pb-0">

                        <div class="bg-light rounded-3 d-flex flex-column justify-content-center align-items-center"
                            style="height:250px;">

                            <i class="fa-regular fa-image fa-3x text-secondary mb-2"></i>

                            <span class="text-muted small">
                                Tidak ada foto
                            </span>

                        </div>

                    </div>

                @endif

                <div class="card-body px-4 pb-4">

                    <h6 class="fw-bold mb-1">
                        {{ $building->building_name }}
                    </h6>

                    <div class="mb-4 small">
                        <i class="fa-solid fa-location-dot text-danger me-1"></i>

                        <a href="https://www.google.com/maps?q={{ $building->latitude }},{{ $building->longitude }}"
                            target="_blank" class="text-decoration-none text-muted">

                            {{ $building->building_name }}

                        </a>
                    </div>

                    <div class="border-top pt-4">

                        <div class="row text-center">

                            <div class="col-4">

                                <small class="text-muted d-block mb-1">
                                    Kategori
                                </small>

                                <div class="fw-semibold">
                                    {{ $building->room_type }}
                                </div>

                            </div>

                            <div class="col-4">

                                <small class="text-muted d-block mb-1">
                                    Kapasitas
                                </small>

                                <div class="fw-semibold">
                                    {{ $building->capacity }} Orang
                                </div>

                            </div>

                            <div class="col-4">

                                <small class="text-muted d-block mb-1">
                                    Status
                                </small>

                                <span class="badge {{ $building->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                                    {{ $building->status == 'active' ? 'Aktif' : 'Maintenance' }}
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Card Fasilitas -->
            <div class="card border-0 shadow-sm rounded-0">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-list text-success me-2"></i>Fasilitas Ruangan
                    </h6>
                    <div class="d-flex flex-wrap gap-2">
                        @forelse($building->facilities as $f)
                            <span class="badge bg-light text-dark border px-3 py-2 small fw-medium">
                                <i class="fa-solid fa-circle-check text-success me-1"></i> {{ $f->name }}
                            </span>
                        @empty
                            <span class="text-muted small">Tidak ada fasilitas terdaftar.</span>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Card Keterangan -->
            <div class="card border-0 shadow-sm rounded-0 mt-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-2"><i class="fa-solid fa-align-left text-success me-2"></i>Keterangan
                    </h6>
                    <p class="text-muted small mb-0 lh-base">
                        {{ $building->description ?? 'Tidak ada keterangan tambahan.' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            @include('admin.buildings.partials.schedules')
        </div>
    </div>
@endsection
