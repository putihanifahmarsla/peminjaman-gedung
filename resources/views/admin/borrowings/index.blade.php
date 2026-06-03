@extends('layouts.admin')
@section('title', 'Kelola Permohonan Peminjaman')
@section('page_title', 'Kelola Permohonan Peminjaman')
@section('breadcrumb', 'Peminjaman')

@section('content')

    @include('admin.borrowings.partials.filters')
    @include('admin.borrowings.partials.table')
    @include('admin.borrowings.partials.detail')
    @include('admin.borrowings.partials.calendar')

@endsection
