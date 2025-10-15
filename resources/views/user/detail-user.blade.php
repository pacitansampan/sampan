@extends('layouts.app')
@section('content')
    <div class="header text-center py-4">
        <h1>INSAN MUSIC PACITAN</h1>
    </div>
    <!-- Header -->

    <!-- Stats Cards -->
    <div class="content-box container p-4">
        <!-- Form Section -->
        <div class="row">
            <div class="d-flex justify-content-center align-items-center mb-4">
                <div class="position-relative d-inline-block" style="width: 250px; height: 250px;">
                    <!-- Avatar -->
                    {{-- jika tidak ada tampilkan api avatar dari nama user --}}
                    <img id="avatar-preview"
                        src="{{ asset(Auth::user()->avatar ? Auth::user()->avatar : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name)) }}"
                        alt="Avatar"
                        class="rounded-circle border shadow"
                        style="width: 250px; height: 250px; object-fit: cover;">

        
                    <!-- Overlay upload -->
                    <label for="avatar-upload"
                        class="position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50 rounded-circle opacity-0 hover-overlay">
                        <i class="bi bi-camera text-white fs-4"></i>
                    </label>
        
                    <!-- Hidden file input -->
                    <input type="file" id="avatar-upload" class="d-none" accept="image/*">
                </div>
            </div>
        </div>

        <style>
            .hover-overlay:hover {
                opacity: 1 !important;
                cursor: pointer;
                transition: opacity 0.3s ease;
            }
        </style>


        <form action="{{ route('user.store') }}" method="POST">
            @csrf
            <div class="form-section">
                <h2>Detail Profile</h2>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="name" class="form-label">{{ __('Name') }}</label>
                        <input type="text" class="form-control" id="name" name="name"
                            value="{{ auth()->user()->name }}" disabled>
                    </div>
                    {{-- tampikan datanya jika adaa --}}
                    <div class="col-md-3">
                        <label for="alias" class="form-label">Enter Your Alias</label>
                        <input type="text" class="form-control" id="alias" name="alias" placeholder="Nama panggung"
                            value="{{ auth()->user()->alias }}">
                    </div>
                    
                    <div class="col-md-3">
                        <label for="alias" class="form-label">Price</label>
                        <input type="number" class="form-control" id="price" name="price" placeholder="Harga"
                            value="{{ auth()->user()->price }}">
                    </div>
                    {{-- price --}}
                    <div class="col-md-3">
                        <label for="skill" class="form-label">Enter Your Skill</label>
                        <input type="text" class="form-control" id="skill" name="skill"
                            placeholder="Keahlian musik" value="{{ auth()->user()->skill }}">
                    </div>
                    <div class="col-md-3">
                        <label for="group" class="form-label">Enter Your Music Group</label>
                        <input type="text" class="form-control" id="group" name="group" placeholder="Grup musik"
                            value="{{ auth()->user()->group }}">
                    </div>
                    <div class="col-md-3">
                        <label for="address" class="form-label">Enter Your Address</label>
                        <input type="text" class="form-control" id="address" name="address" placeholder="Alamat"
                            value="{{ auth()->user()->address }}">
                    </div>
                    <div class="col-md-3">
                        <label for="phone" class="form-label">Enter Your Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone" placeholder="Nomor telepon"
                            value="{{ auth()->user()->phone }}">
                    </div>
                    <div class="col-md-3">
                        <label for="instagram" class="form-label">Enter Your Instagram</label>
                        <input type="text" class="form-control" id="instagram" name="instagram" placeholder="@username"
                            value="{{ auth()->user()->instagram }}">
                    </div>
                    <div class="col-md-3">
                        <label for="tiktok" class="form-label">Enter Your Tiktok</label>
                        <input type="text" class="form-control" id="tiktok" name="tiktok" placeholder="@username"
                            value="{{ auth()->user()->tiktok }}">
                    </div>
                    <div class="col-md-3">
                        <label for="youtube" class="form-label">Enter Your Youtube</label>
                        <input type="text" class="form-control" id="youtube" name="youtube" placeholder="Channel URL"
                            value="{{ auth()->user()->youtube }}">
                    </div>
                    <div class="col-md-3">
                        <label for="facebook" class="form-label">Enter Your Facebook</label>
                        <input type="text" class="form-control" id="facebook" name="facebook"
                            placeholder="Profil URL" value="{{ auth()->user()->facebook }}">
                    </div>
                </div>
                <div class="text-center mt-4">
                    <button class="btn btn-primary me-2" type="submit">SAVE</button>
                    <a class="btn btn-primary me-2" href="{{ route('info.profile') }}">Back</a>
                </div>
            </div>
        </form>
        


        <!-- Spacer for bottom nav -->
        <div class="pb-5 mb-4"></div>
    </div>

    @include('layouts.navbar')

    <script>
        document.getElementById('avatar-upload').addEventListener('change', function() {
            let formData = new FormData();
            formData.append('avatar', this.files[0]);

            fetch("{{ route('profile.avatar') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // update preview tanpa reload
                        document.getElementById('avatar-preview').src = data.avatar;
                    } else {
                        alert("Upload gagal!");
                    }
                })
                .catch(err => console.error(err));
        });
    </script>
@endsection
