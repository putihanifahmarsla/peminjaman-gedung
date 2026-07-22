@extends('layouts.admin')
@section('title', 'Kelola Gedung')
@section('page_title', 'Kelola Gedung')
@section('breadcrumb', 'Data Gedung')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <form action="{{ route('admin.campus-buildings.index') }}" method="GET">
                    <div class="input-group shadow-sm" style="max-width: 300px;">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fa-solid fa-magnifying-glass text-muted"></i>
                        </span>

                        <input type="text" name="search" value="{{ request('search') }}"
                            class="form-control border-start-0 ps-0" placeholder="Cari nama Gedung">
                    </div>
                </form>
                <button class="btn btn-green px-4 shadow-sm fw-medium" data-bs-toggle="modal"
                    data-bs-target="#createCampusBuildingModal">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Gedung
                </button>
            </div>

            @include('admin.campus-buildings.partials.table')
            @include('admin.campus-buildings.partials.create')
            @include('admin.campus-buildings.partials.edit')
        </div>
    </div>
@endsection
