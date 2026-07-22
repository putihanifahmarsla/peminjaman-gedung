@extends('layouts.app')

@section('title', 'Informasi Gedung - SIPEGE PNP')

@section('content')

    <div class="container">
        {{-- Header --}}
        <div class="section-heading">
            <h2 class="section-title">
                Daftar Gedung & Ruangan
            </h2>
            <p class="section-description">
                Temukan informasi mengenai kapasitas, jenis ruangan,
                fasilitas, lokasi, dan jadwal penggunaan seluruh gedung
                yang tersedia di Politeknik Negeri Padang.
            </p>
        </div>

        @if ($buildings->isEmpty())

            <div class="alert alert-warning rounded-4 text-center py-5">
                <i class="fa-solid fa-building-circle-xmark fa-3x mb-3"></i>
                <h5 class="fw-bold">
                    Belum Ada Data Gedung
                </h5>
                <p class="mb-0">
                    Data gedung belum tersedia di sistem.
                </p>
            </div>
        @else
            <div class="row g-4">
                @foreach ($buildings as $building)
                    <div class="col-lg-6">
                        <div class="building-card h-100">
                            <!--  Gambar & Status -->
                            <div class="building-image">
                                @if ($building->images->count())
<div id="carousel{{ $building->id }}"
    class="carousel slide carousel-fade h-100"
    data-bs-ride="carousel"
    data-bs-interval="3000"
    data-bs-pause="false">                                        {{-- Indicator --}}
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
                                                        alt="{{ $building->building_name }}"
                                                        class="d-block w-100 h-100 building-photo">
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
                                    <div class="building-empty">

                                        <i class="fa-solid fa-building fa-4x text-white opacity-50"></i>

                                    </div>
                                @endif

                                <div class="building-status">
                                    @if ($building->status === 'active')
                                        <span class="status-active">

                                            <i class="fa-solid fa-circle-check me-1"></i>

                                            Aktif

                                        </span>
                                    @else
                                        <span class="status-inactive">

                                            <i class="fa-solid fa-circle-xmark me-1"></i>

                                            Tidak Aktif

                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="building-body">
                                <h4 class="building-title">

                                    {{ $building->building_name }}

                                </h4>
                                <div class="building-location">

                                    <i class="fa-solid fa-location-dot"></i>

                                    <a href="https://www.google.com/maps?q={{ $building->latitude }},{{ $building->longitude }}"
                                        target="_blank">

                                        {{ $building->location }}

                                    </a>

                                </div>
                                {{-- <i class="fa-solid fa-location-dot text-danger"></i>

                                    <a href="https://www.google.com/maps?q={{ $building->latitude }},{{ $building->longitude }}"
                                        target="_blank" class="text-decoration-none">

                                        {{ $building->location }}

                                    </a> --}}

                                <p class="building-description">
                                    {{ $building->description ?? 'Tidak ada deskripsi gedung.' }}</p>

                                <!-- Ruangan dan Kapasitas -->
                                <div class="row g-3 mb-4">

                                    <div class="col-6">

                                        <div class="building-info-card">

                                            <div class="info-icon">

                                                <i class="fa-solid fa-users"></i>

                                            </div>

                                            <div>

                                                <small>

                                                    Kapasitas

                                                </small>

                                                <h6>

                                                    {{ $building->capacity }}

                                                    Orang

                                                </h6>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="col-6">

                                        <div class="building-info-card">

                                            <div class="info-icon">

                                                <i class="fa-solid fa-door-open"></i>

                                            </div>

                                            <div>

                                                <small>

                                                    Jenis Ruangan

                                                </small>

                                                <h6>

                                                    {{ $building->room_type }}

                                                </h6>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <!-- Nav Tabs -->
                                <ul class="nav nav-pills building-tabs" role="tablist">

                                    <li class="nav-item flex-fill">

                                        <button class="nav-link active w-100" data-bs-toggle="pill"
                                            data-bs-target="#facility-{{ $building->id }}" type="button">

                                            <i class="fa-solid fa-list-check me-2"></i>
                                            Fasilitas

                                        </button>

                                    </li>

                                    <li class="nav-item flex-fill">

                                        <button class="nav-link w-100" data-bs-toggle="pill"
                                            data-bs-target="#schedule-{{ $building->id }}" type="button">

                                            <i class="fa-solid fa-calendar-days me-2"></i>
                                            Jadwal

                                        </button>

                                    </li>

                                </ul>

                                <div class="tab-content building-tab-content">
                                    <!-- Tab Fasilitas -->
                                    <div class="tab-pane fade show active" id="facility-{{ $building->id }}">

                                        @if ($building->facilities->isEmpty())
                                            <div class="empty-content">

                                                <i class="fa-regular fa-circle-xmark"></i>

                                                <p>

                                                    Belum ada data fasilitas.

                                                </p>

                                            </div>
                                        @else
                                            <div class="facility-list">

                                                @foreach ($building->facilities as $facility)
                                                    <span class="facility-item">

                                                        <i class="fa-solid fa-check"></i>

                                                        {{ $facility->name }}

                                                    </span>
                                                @endforeach

                                            </div>
                                        @endif

                                    </div>

                                    <!-- Tab Jadwal Terdekat -->
                                    <div class="tab-pane fade" id="schedule-{{ $building->id }}">

                                        @if ($building->schedules->isEmpty())
                                            <div class="schedule-empty">

                                                <i class="fa-regular fa-calendar-check"></i>

                                                <h6>

                                                    Gedung Masih Tersedia

                                                </h6>

                                                <p>

                                                    Belum terdapat jadwal penggunaan
                                                    dalam waktu dekat.

                                                </p>

                                            </div>
                                        @else
                                            <div class="schedule-list">

                                                @foreach ($building->schedules as $schedule)
                                                    <div class="schedule-item">

                                                        <div class="schedule-date">

                                                            <i class="fa-regular fa-calendar"></i>

                                                            {{ \Carbon\Carbon::parse($schedule->schedule_date)->translatedFormat('d F Y') }}

                                                        </div>

                                                        <div class="schedule-time">

                                                            <i class="fa-regular fa-clock"></i>

                                                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}

                                                            -

                                                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}

                                                        </div>

                                                        <span class="schedule-status">

                                                            Terjadwal

                                                        </span>

                                                    </div>
                                                @endforeach

                                            </div>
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
