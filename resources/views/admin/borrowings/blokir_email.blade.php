@extends('layouts.admin')

@section('title', 'Detail Email Diblokir')
@section('page_title', 'Detail Email Diblokir')
@section('breadcrumb', 'Kelola Email')

@section('content')

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white border-0 py-4">

                    <div class="d-flex align-items-center">

                        <div class="rounded-circle bg-danger bg-opacity-10 p-3 me-3">

                            <i class="fa-solid fa-ban text-danger fa-lg"></i>

                        </div>

                        <div>

                            <h4 class="fw-bold mb-1">
                                Detail Email Diblokir
                            </h4>

                            <small class="text-muted">
                                Email ini tidak dapat melakukan pengajuan peminjaman
                                hingga admin membuka blokir.
                            </small>

                        </div>

                    </div>

                </div>

                <div class="card-body">

                    <table class="table table-borderless">

                        <tr>
                            <th width="180">Alamat Email</th>
                            <td>:</td>
                            <td>
                                <span class="badge bg-light text-dark fs-6">
                                    <i class="fa-solid fa-envelope me-2 text-primary"></i>
                                    {{ $blockedEmail->email }}
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <th>Alasan Pemblokiran</th>
                            <td>:</td>
                            <td>
                                {{ $blockedEmail->reason ?? '-' }}
                            </td>
                        </tr>

                        <tr>
                            <th>Tanggal Diblokir</th>
                            <td>:</td>
                            <td>
                                {{ $blockedEmail->created_at->translatedFormat('d F Y H:i') }}
                            </td>
                        </tr>

                    </table>

                    <hr>

                    <div class="alert alert-warning">

                        <i class="fa-solid fa-circle-info me-2"></i>

                        Setelah blokir dibuka, pengguna dapat kembali mengajukan
                        peminjaman gedung menggunakan email ini.

                    </div>

                    <div class="d-flex justify-content-between">

                        <a href="{{ route('admin.blocked-emails.index') }}" class="btn btn-outline-secondary">

                            <i class="fa-solid fa-arrow-left me-2"></i>

                            Kembali

                        </a>

                        <form action="{{ route('admin.blocked-emails.destroy', $blockedEmail->id) }}" method="POST">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-success"
                                onclick="return confirm('Apakah Anda yakin ingin membuka blokir email ini?')">

                                <i class="fa-solid fa-lock-open me-2"></i>

                                Buka Blokir Email

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>
    </div>

@endsection
