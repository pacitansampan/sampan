@extends('layouts.app')
@section('content')
    <div class="header text-center py-4">
        <h1>INSAN MUSIC PACITAN</h1>
    </div>
    <!-- Header -->

    <!-- Stats Cards -->
    <div class="content-box container p-4">
        <div class="card">
            <div class="card-body">
                <h3>Ganti Password</h3>
                <form action="/change-password" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Password Lama</label>
                        <input type="password" class="form-control @error('current_password') is-invalid @enderror"
                            name="current_password" required>
                        @error('current_password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="new_password" class="form-label">Password Baru</label>
                        <input type="password" class="form-control @error('new_password') is-invalid @enderror"
                            name="new_password" required>
                        @error('new_password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control" name="new_password_confirmation" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Password</button>
                </form>


                <!-- Spacer for bottom nav -->
                <div class="pb-5 mb-4"></div>
            </div>
		</div>

            @include('layouts.navbar')
        @endsection
