@extends('layouts.admin')

@section('title', 'Kelola Email')
@section('page_title', 'Kelola Email')
@section('breadcrumb', 'Kelola Email')

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">

            <i class="fa-solid fa-circle-check me-2"></i>

            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert">
            </button>

        </div>
    @endif

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-4">

            <div class="d-flex align-items-center">

                <div class="rounded-circle bg-danger bg-opacity-10 p-3 me-3">

                    <i class="fa-solid fa-ban text-danger fa-lg"></i>

                </div>

                <div>

                    <h5 class="fw-bold mb-1">
                        Daftar Email Diblokir
                    </h5>

                    <small class="text-muted">

                        Email pada daftar ini tidak dapat mengajukan peminjaman gedung
                        sampai admin membuka blokir.

                    </small>

                </div>

            </div>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>

                            <th width="60">No</th>

                            <th>Email</th>

                            <th>Alasan</th>

                            <th width="180">Tanggal Blokir</th>

                            <th width="160" class="text-center">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($blockedEmails as $blockedEmail)
                            <tr>

                                <td>

                                    {{ $blockedEmails->firstItem() + $loop->index }}

                                </td>

                                <td>

                                    {{ $blockedEmail->email }}

                                </td>

                                <td>

                                    @if ($blockedEmail->reason)
                                        <span class="badge bg-warning-subtle text-dark border">

                                            {{ $blockedEmail->reason }}

                                        </span>
                                    @else
                                        <span class="text-muted">

                                            -

                                        </span>
                                    @endif

                                </td>

                                <td>

                                    {{ $blockedEmail->created_at->translatedFormat('d F Y') }}

                                    <br>

                                    <small class="text-muted">

                                        {{ $blockedEmail->created_at->format('H:i') }} WIB

                                    </small>

                                </td>

                                <td class="text-center">

                                    <form action="{{ route('admin.blocked-emails.destroy', $blockedEmail->id) }}"
                                        method="POST" class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-success btn-sm"
                                            onclick="return confirm('Apakah Anda yakin ingin membuka blokir email ini?')">

                                            <i class="fa-solid fa-lock-open me-1"></i>

                                            Buka Blokir

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5">

                                    <div class="text-center py-5">

                                        <h5 class="fw-bold">

                                            Tidak Ada Email yang Diblokir

                                        </h5>

                                        <p class="text-muted mb-0">

                                            Saat ini seluruh pengguna dapat melakukan
                                            pengajuan peminjaman gedung.

                                        </p>

                                    </div>

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="d-flex justify-content-end mt-3">

                {{ $blockedEmails->links() }}

            </div>

        </div>

    </div>

@endsection
