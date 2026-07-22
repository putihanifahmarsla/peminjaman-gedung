@extends('layouts.admin')
@section('title', 'Kelola Data Ruangan')
@section('page_title', 'Kelola Data Ruangan')
@section('breadcrumb', 'Data Ruangan')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <form action="{{ route('admin.buildings.index') }}" method="GET">
                    <div class="input-group shadow-sm" style="max-width: 300px;">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fa-solid fa-magnifying-glass text-muted"></i>
                        </span>

                        <input type="text" name="search" value="{{ request('search') }}"
                            class="form-control border-start-0 ps-0" placeholder="Cari nama ruangan / gedung">
                    </div>
                </form>
                <button class="btn btn-green px-4 shadow-sm fw-medium" data-bs-toggle="modal"
                    data-bs-target="#createBuildingModal">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Gedung
                </button>
            </div>

            @include('admin.buildings.partials.table')
            @include('admin.buildings.partials.create')
            @include('admin.buildings.partials.edit')
        </div>
    </div>
@endsection
