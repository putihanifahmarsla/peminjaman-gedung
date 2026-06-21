@extends('layouts.admin')
@section('title', 'Kelola Permohonan Peminjaman')
@section('page_title', 'Kelola Permohonan Peminjaman')
@section('breadcrumb', 'Peminjaman')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-4">
            @include('admin.borrowings.partials.filters')
            @include('admin.borrowings.partials.table')
            @include('admin.borrowings.partials.detail')
            @include('admin.borrowings.partials.calendar')
        </div>
    </div>
@endsection
