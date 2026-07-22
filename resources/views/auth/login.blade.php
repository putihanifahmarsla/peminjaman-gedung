@extends('layouts.auth')

@section('title','Login')

@section('content')

<div class="text-center">

    <h3 class="fw-bold text-dark mb-2">
        Login Pengelola
    </h3>

    <p class="text-muted small">
        Masuk untuk mengelola pengajuan peminjaman
        dan jadwal penggunaan gedung.
    </p>

</div>

@if($errors->any())

<div class="alert alert-danger p-2 small rounded-3">

    <ul class="mb-0 ps-3">

        @foreach($errors->all() as $error)

        <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

<form method="POST"
    action="{{ route('login') }}">

    @csrf

    <div class="mb-3">

        <input
            type="email"
            name="email"
            class="form-control p-2"
            placeholder="Email"
            required
            autofocus>

    </div>

    <div class="mb-3">

        <input
            type="password"
            name="password"
            class="form-control p-2"
            placeholder="Password"
            required>

    </div>

    <div class="text-center mb-2">

        <a href="{{ route('password.request') }}"
            class="small text-decoration-none">

            Lupa Password?

        </a>

    </div>

    <button
        class="btn btn-orange w-100 p-2">

        Login

    </button>

</form>

@endsection