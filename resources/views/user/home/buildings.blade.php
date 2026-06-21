@extends('layouts.app')

@section('title', 'Informasi Gedung - SIPEGE PNP')

@section('content')
    <div class="container py-4 mb-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color: #1e293b;">Daftar Gedung & Ruangan</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">Berikut adalah informasi lengkap mengenai kapasitas,
                fasilitas, serta aturan pemakaian seluruh gedung di Politeknik Negeri Padang yang dapat dipinjam.</p>
        </div>

        @if ($buildings->isEmpty())
            <div class="alert alert-warning text-center">
                Belum ada data gedung yang terdaftar di sistem.
            </div>
        @else
            <div class="row g-4">
                @foreach ($buildings as $building)
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm h-100"
                            style="border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0 !important;">

                            <!--  Gambar & Status -->
                            <div class="position-relative bg-light" style="height: 350px;">
                                {{-- @if ($building->image)
                                    <img src="{{ asset('storage/' . $building->image) }}"
                                        alt="{{ $building->building_name }}" class="w-100 h-100" style="object-fit: cover;">
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted"
                                        style="background-color: #cbd5e1;">
                                        <i class="fa-solid fa-building fa-4x text-white opacity-50"></i>
                                    </div>
                                @endif --}}

                                @if ($building->images->count())
                                    <div id="carousel{{ $building->id }}" class="carousel slide h-100">

                                        {{-- Indicator --}}
                                        @if ($building->images->count() > 1)
                                            <div class="carousel-indicators">
                                                @foreach ($building->images as $index => $image)
                                                    <button type="button" data-bs-target="#carousel{{ $building->id }}"
                                                        data-bs-slide-to="{{ $index }}"
                                                        class="{{ $index == 0 ? 'active' : '' }}"
                                                        {{ $index == 0 ? 'aria-current=true' : '' }}>
                                                    </button>
                                                @endforeach
                                            </div>
                                        @endif

                                        {{-- Gambar --}}
                                        <div class="carousel-inner h-100">

                                            @foreach ($building->images as $index => $image)
                                                <div class="carousel-item h-100 {{ $index == 0 ? 'active' : '' }}">

                                                    <img src="{{ asset('storage/' . $image->image) }}"
                                                        alt="{{ $building->building_name }}" class="d-block w-100 h-100"
                                                        style="object-fit: cover;">

                                                </div>
                                            @endforeach

                                        </div>

                                        {{-- Tombol Prev Next --}}
                                        @if ($building->images->count() > 1)
                                            <button class="carousel-control-prev" type="button"
                                                data-bs-target="#carousel{{ $building->id }}" data-bs-slide="prev">

                                                <span class="carousel-control-prev-icon"></span>

                                            </button>

                                            <button class="carousel-control-next" type="button"
                                                data-bs-target="#carousel{{ $building->id }}" data-bs-slide="next">

                                                <span class="carousel-control-next-icon"></span>

                                            </button>
                                        @endif

                                    </div>
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted"
                                        style="background-color: #cbd5e1;">

                                        <i class="fa-solid fa-building fa-4x text-white opacity-50"></i>

                                    </div>
                                @endif

                                <div class="position-absolute top-0 end-0 m-3">
                                    @if ($building->status === 'active')
                                        <span class="badge bg-success px-3 py-2 shadow-sm rounded-pill"><i
                                                class="fa-solid fa-check-circle me-1"></i> Aktif</span>
                                    @else
                                        <span class="badge bg-danger px-3 py-2 shadow-sm rounded-pill"><i
                                                class="fa-solid fa-xmark-circle me-1"></i> Tidak Aktif</span>
                                    @endif
                                </div>
                            </div>

                            <div class="card-body p-4">
                                <h4 class="fw-bold text-dark mb-1">{{ $building->building_name }}</h4>
                                <i class="fa-solid fa-location-dot text-danger"></i>

                                <a href="https://www.google.com/maps?q={{ $building->latitude }},{{ $building->longitude }}"
                                    target="_blank" class="text-decoration-none">

                                    {{ $building->location }}

                                </a>

                                <p class="small text-muted mb-4">
                                    {{ $building->description ?? 'Tidak ada deskripsi gedung.' }}</p>

                                <!-- Ruangan dan Kapasitas -->
                                <div class="row g-2 mb-4">
                                    <div class="col-6">
                                        <div class="p-2 rounded bg-light border">
                                            <div class="small text-muted mb-1">Tipe Ruangan</div>
                                            <div class="fw-bold text-dark">{{ $building->room_type }}</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-2 rounded bg-light border">
                                            <div class="small text-muted mb-1">Kapasitas Maksimal</div>
                                            <div class="fw-bold text-dark"><i
                                                    class="fa-solid fa-users text-primary me-1"></i>
                                                {{ $building->capacity }} Orang</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Nav Tabs -->
                                <ul class="nav nav-pills nav-fill bg-light p-1 rounded-3 mb-3"
                                    id="pills-tab-{{ $building->id }}" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active rounded-3 small fw-medium"
                                            id="pills-fasilitas-tab-{{ $building->id }}" data-bs-toggle="pill"
                                            data-bs-target="#pills-fasilitas-{{ $building->id }}" type="button"
                                            role="tab">Fasilitas</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link rounded-3 small fw-medium"
                                            id="pills-jadwal-tab-{{ $building->id }}" data-bs-toggle="pill"
                                            data-bs-target="#pills-jadwal-{{ $building->id }}" type="button"
                                            role="tab">Jadwal Terdekat</button>
                                    </li>
                                </ul>

                                <div class="tab-content mt-3" id="pills-tabContent-{{ $building->id }}"
                                    style="min-height: 120px;">
                                    <!-- Tab Fasilitas -->
                                    <div class="tab-pane fade show active" id="pills-fasilitas-{{ $building->id }}"
                                        role="tabpanel">
                                        @if ($building->facilities->isEmpty())
                                            <p class="small text-muted italic">Data fasilitas belum tersedia.</p>
                                        @else
                                            <div class="d-flex flex-wrap gap-2">
                                                @foreach ($building->facilities as $facility)
                                                    <span
                                                        class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-2 py-1"
                                                        style="font-weight: 500;">
                                                        {{ $facility->name }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Tab Jadwal Terdekat -->
                                    <div class="tab-pane fade" id="pills-jadwal-{{ $building->id }}" role="tabpanel">
                                        @if ($building->schedules->isEmpty())
                                            <div class="alert alert-success py-2 px-3 small mb-0 text-center">
                                                <i class="fa-regular fa-calendar-check me-1"></i> Tidak ada jadwal terdekat.
                                                Gedung kosong!
                                            </div>
                                        @else
                                            <ul class="list-group list-group-flush small">
                                                @foreach ($building->schedules as $schedule)
                                                    <li class="list-group-item px-0 py-2 bg-transparent border-bottom">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <span class="fw-bold" style="color: #475569;">
                                                                {{ \Carbon\Carbon::parse($schedule->schedule_date)->translatedformat('d F Y') }}
                                                            </span>
                                                            <span class="fw-bold" style="color: #475569;">

                                                                {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}
                                                                -
                                                                {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                                                            </span>
                                                            <td class="text-center">
                                                                <span class="badge bg-success px-2 py-1">Terjadwal</span>
                                                            </td>
                                                        </div>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
