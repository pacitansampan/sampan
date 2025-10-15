@extends('layouts.auth')

@section('content')
    {{-- Judul --}}
    <h4 class="fw-bold text-primary">Daftar Akun</h4>
    <p class="mb-1">di Aplikasi Keanggotaan</p>
    <p class="fw-bold text-danger">INSAN MUSIK PACITAN</p>

    {{-- Logo --}}
    <div class="mb-3">
        <img src="{{ asset('assets/img/gitar.png') }}" alt="Logo" class="img-fluid" style="max-height: 150px;">
        <br>
        <img src="{{ asset('assets/img/sampan.png') }}" alt="Logo" class="img-fluid" style="max-width: 150px;">
    </div>

    {{-- Form Register --}}
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3 text-start">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" name="name" required>
        </div>

        <div class="mb-3 text-start">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" required>
        </div>

        <div class="mb-3 text-start">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>
        </div>

        <div class="mb-3 text-start">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" class="form-control" name="password_confirmation" required>
        </div>

        <button type="submit" class="btn btn-dark w-100 btn-custom">Daftar</button>
    </form>

    {{-- Link Login --}}
    <div class="mt-3">
        <small>Sudah punya akun?
            <a href="{{ route('login') }}" class="fw-bold text-primary">Masuk</a>
        </small>
    </div>
@endsection
