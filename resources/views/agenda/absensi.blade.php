@extends('layouts.master-admin')
@section('title', 'Scan QR PESERTA')
@section('content')

    <div class="container my-5">

        <div class="text-center mb-4">
            <h2>Scan QR PESERTA</h2>
            <p>Arahkan kamera ke QR code untuk membaca hasil secara otomatis</p>
        </div>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('info'))
            <div class="alert alert-info">{{ session('info') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <!-- Scanner -->
        <div id="reader" style="width: 100%; max-width: 500px; margin:auto; border-radius:12px; overflow:hidden;"></div>

        <!-- Info Agenda -->
        <div class="card bg-dark text-white mb-4 shadow-lg mt-4" style="border-radius:16px;">
            <div class="card-body">
                <h3 class="card-title fw-bold">{{ $dataAgenda->title }}</h3>
                <p class="card-text">{{ $dataAgenda->description }}</p>

                <p class="mb-1">
                    <i class="fas fa-map-marker-alt me-2"></i>
                    {{ $dataAgenda->location ?? 'Lokasi tidak tersedia' }}
                    @if ($dataAgenda->latitude && $dataAgenda->longitude)
                        <a href="https://www.google.com/maps?q={{ $dataAgenda->latitude }},{{ $dataAgenda->longitude }}"
                            target="_blank" class="btn btn-sm btn-outline-light ms-2">
                            Lihat Maps
                        </a>
                    @endif
                </p>

                <p class="mb-1">
                    <i class="fas fa-calendar me-2"></i>
                    {{ \Carbon\Carbon::parse($dataAgenda->tanggal)->format('d M Y') }}
                </p>

                <p class="mb-0">
                    <i class="fas fa-clock me-2"></i>
                    {{ $dataAgenda->waktu_mulai }} - {{ $dataAgenda->waktu_selesai }}
                </p>
            </div>
        </div>
        {{-- @dd($dataAgenda) --}}
        <!-- Form POST tersembunyi untuk absensi -->
        <!-- Form POST tersembunyi untuk absensi -->
        <form id="absensiForm" action="{{ url('/admin/agenda/absensi/qr-admin/' . $dataAgenda->uid) }}" method="POST"
            style="display:none;">
            @csrf
            <input type="hidden" name="user_id" id="user_id">
            <input type="hidden" name="latitude" id="latitude">
            <input type="hidden" name="longitude" id="longitude">
            <input type="hidden" name="location" id="location">
        </form>


    </div>

    <!-- Library QR -->
    <script src="https://unpkg.com/html5-qrcode"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const html5QrCode = new Html5Qrcode("reader");

            function onScanSuccess(decodedText, decodedResult) {
                const userId = decodedText;

                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(async position => {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;

                        document.getElementById('latitude').value = lat;
                        document.getElementById('longitude').value = lng;

                        // Reverse geocoding gratis pakai Nominatim
                        try {
                            const response = await fetch(
                                `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`
                            );
                            const data = await response.json();

                            if (data && data.display_name) {
                                document.getElementById('location').value = data.display_name;
                            } else {
                                document.getElementById('location').value = `Lat: ${lat}, Lng: ${lng}`;
                            }
                        } catch (err) {
                            console.error(err);
                            document.getElementById('location').value = `Lat: ${lat}, Lng: ${lng}`;
                        }

                        // Submit form
                        document.getElementById('user_id').value = userId;
                        document.getElementById('absensiForm').submit();
                        html5QrCode.stop().catch(err => console.error(err));

                    }, error => {
                        console.error(error);
                        alert("Tidak bisa mendapatkan lokasi. Pastikan izin lokasi diaktifkan.");
                    });
                } else {
                    alert("Browser tidak mendukung Geolocation.");
                }
            }



            function startScanner() {
                Html5Qrcode.getCameras().then(cameras => {
                    if (cameras && cameras.length) {
                        html5QrCode.start(
                            cameras[0].id, {
                                fps: 10,
                                qrbox: 250
                            },
                            onScanSuccess
                        ).catch(err => console.error(err));
                    } else {
                        alert("Kamera tidak ditemukan!");
                    }
                }).catch(err => console.error(err));
            }

            // Mulai scanner saat halaman dimuat
            startScanner();
        });
    </script>

@endsection
