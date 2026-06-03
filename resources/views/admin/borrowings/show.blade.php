@extends('layouts.admin')
@section('title', 'Detail Permohonan')
@section('page_title', 'Detail Permohonan')
@section('breadcrumb', 'Peminjaman / Detail')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.borrowings.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5>Detail Permohonan Lengkap</h5>
            <p class="text-muted small">Informasi detail tentang permohonan peminjaman akan tampil di sini.</p>
        </div>
    </div>
@endsection
