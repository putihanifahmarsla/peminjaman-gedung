@extends('layouts.auth')

@section('title','Lupa Password')

@section('content')

<div class="text-center">

    <h3 class="fw-bold mb-2">
        Lupa Password
    </h3>

    <p class="text-muted small">
        Masukkan email admin yang terdaftar.
    </p>

</div>

@if(session('status'))

<div class="alert alert-success">

    {{ session('status') }}

</div>

@endif

@if($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0 ps-3">

        @foreach($errors->all() as $error)

        <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

<form method="POST"
    action="{{ route('password.email') }}">

    @csrf

    <div class="mb-3">

        <input
            type="email"
            name="email"
            class="form-control p-2"
            placeholder="Masukkan Email"
            required>

    </div>

    <button
        class="btn btn-orange w-100">

        Kirim Link Reset Password

    </button>

     <p class="text-muted small text-center mt-3 mb-0">

        Link reset password akan dikirim ke email administrator yang terdaftar.

    </p>
    

    <div class="text-center mt-4">

    <a href="{{ route('login') }}" class="btn btn-outline-success rounded-pill px-4">

        <i class="fa-solid fa-arrow-left me-2"></i>

        Kembali ke Login

    </a>

</div>

</form>

@endsection