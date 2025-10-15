@extends('layouts.auth')

@section('content')
    {{-- Judul --}}
    <h1 class="fw-bold text-primary">Selamat Datang</h1>
    <p class="mb-1">di Aplikasi Keanggotaan</p>
    <h5 class="fw-bold text-danger">INSAN <span class="text-dark">MUSIK</span> PACITAN</h5>

    {{-- Logo --}}
    <div class="mb-3">
        <img src="https://res.cloudinary.com/drmepd16z/image/upload/v1760556848/gitar_ufbvyy.png" alt="Logo" class="img-fluid" style="max-height: 150px;">
        <br>
        <img src="https://res.cloudinary.com/drmepd16z/image/upload/v1760556845/sampan_e8juhw.png" alt="Logo" class="img-fluid" style="max-width: 150px;">
    </div>


    @if (session('status'))
        <div class="alert alert-danger">
            {{ session('status') }}
        </div>
    @endif

    {{-- Form login --}}
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3 text-start">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" required autofocus>

            @error('email')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            
        </div>

        <div class="mb-3 text-start">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>

            @error('password')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-dark w-100 btn-custom">Masuk</button>
    </form>

    or



    <button id="startScan" class="btn btn-success">Login dengan Barcode/QR</button>
    <!-- Tempat scan QR -->
    <div id="reader" style="width:300px; margin:auto; display:none;"></div>

    {{-- Link daftar --}}
    <div class="mt-3">
        <small>Belum punya akun?
            <a href="{{ route('register') }}" class="fw-bold text-primary">Daftar</a>
        </small>
    </div>

    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        document.getElementById("startScan").addEventListener("click", function() {
            // Tampilkan reader
            const readerDiv = document.getElementById("reader");
            readerDiv.style.display = "block";

            // Buat instance Html5Qrcode
            const html5QrCode = new Html5Qrcode("reader");

            html5QrCode.start({
                    facingMode: "environment"
                }, // kamera belakang
                {
                    fps: 10, // frame per second scan
                    qrbox: 250 // ukuran kotak scan
                },
                async (uid) => {
                        // UID berhasil discan
                        console.log("Scanned UID:", uid);

                        try {
                            const token = document.querySelector('meta[name="csrf-token"]').getAttribute(
                                'content');

                            const response = await fetch("{{ route('login.uid') }}", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json",
                                    "Accept": "application/json",
                                    "X-CSRF-TOKEN": token
                                },
                                body: JSON.stringify({
                                    uid: uid
                                }),
                                credentials: "include"
                            });

                            const data = await response.json();

                            if (data.success) {
                                window.location.href = data.redirect ?? "/"; // redirect ke dashboard atau home
                            } else {
                                alert(data.message ?? "UID tidak valid!");
                            }

                        } catch (err) {
                            console.error("Error fetch:", err);
                            alert("Terjadi kesalahan saat login. Coba lagi.");
                        }

                        // Stop kamera setelah scan
                        html5QrCode.stop().then(() => {
                            readerDiv.style.display = "none"; // sembunyikan reader
                        }).catch(err => console.error("Stop kamera error:", err));

                    },
                    (errorMessage) => {
                        // optional: log error kecil saat scan
                        // console.log("Scanning error:", errorMessage);
                    }
            );
        });
    </script>
@endsection
