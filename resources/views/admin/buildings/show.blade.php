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
            <div class="card border-0 shadow-sm rounded-0 overflow-hidden mb-4">
                @if ($building->images->count())

<div id="carousel{{ $building->id }}"
    class="carousel slide carousel-fade h-100"
    data-bs-ride="carousel"
    data-bs-interval="3000"
    data-bs-pause="false">
                        @if ($building->images->count() > 1)

                            <div class="carousel-indicators">

                                @foreach ($building->images as $index => $image)
                                    <button type="button" data-bs-target="#buildingCarousel"
                                        data-bs-slide-to="{{ $index }}" class="{{ $index == 0 ? 'active' : '' }}">
                                    </button>
                                @endforeach

                            </div>

                        @endif

                        <div class="carousel-inner">

                            @foreach ($building->images as $index => $image)
                                <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">

                                    <img src="{{ asset('storage/' . $image->image) }}" class="d-block w-100"
                                        alt="{{ $building->building_name }}" style="height: 300px; object-fit: cover;">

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
                @else
                    <div class="bg-light d-flex flex-column align-items-center justify-content-center text-muted"
                        style="height: 300px;">

                        <i class="fa-regular fa-image fa-3x mb-2 opacity-50"></i>

                        <span class="small">
                            Tidak ada foto
                        </span>

                    </div>

                @endif

                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-1">{{ $building->building_name }}</h5>
                    <p class="text-muted small mb-4"><i class="fa-solid fa-location-dot me-1 text-danger"></i>
                        {{ $building->location }}</p>

                    <div class="border-top pt-3">
                        <div class="row g-3">
                            <div class="col-6">
                                <small class="text-muted d-block">Kategori Ruangan</small>
                                <span class="fw-semibold text-dark small">{{ $building->room_type }}</span>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Kapasitas</small>
                                <span class="fw-semibold text-dark small">{{ $building->capacity }} Orang</span>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Status</small>
                                <span
                                    class="badge {{ $building->status === 'active' ? 'bg-success' : 'bg-danger' }} px-2 py-1 mt-1 small">
                                    {{ $building->status === 'active' ? 'Aktif' : 'Maintenance' }}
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
