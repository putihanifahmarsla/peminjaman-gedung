@extends('layouts.auth')

@section('title','Reset Password')

@section('content')

<div class="text-center">

    <h3 class="fw-bold mb-2">
        Reset Password
    </h3>

    <p class="text-muted small">
        Masukkan password baru Anda.
    </p>

</div>

@if($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0 ps-3">

        @foreach($errors->all() as $error)

        <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

<form
    method="POST"
    action="{{ route('password.store') }}">

    @csrf

    <input
        type="hidden"
        name="token"
        value="{{ $token }}">

    <div class="mb-3">

        <input
            type="email"
            name="email"
            class="form-control p-2"
            value="{{ request('email') }}"
            placeholder="Email"
            required>

    </div>

    <div class="mb-3">

        <input
            type="password"
            name="password"
            class="form-control p-2"
            placeholder="Password Baru"
            required>

    </div>

    <div class="mb-4">

        <input
            type="password"
            name="password_confirmation"
            class="form-control p-2"
            placeholder="Konfirmasi Password"
            required>

    </div>

    <button
        class="btn btn-orange w-100">

        Reset Password

    </button>

</form>

@endsection