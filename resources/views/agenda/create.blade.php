@extends('layouts.master-admin')
@section('title', 'Tambah Agenda')
@section('content')
<div class="container">
    <h2>Tambah Agenda</h2>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.agenda.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Judul</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="form-group">
            <label>Lokasi</label>
            <input type="text" name="location" id="location" class="form-control" readonly>
        </div>

        <!-- Hidden fields untuk Latitude & Longitude -->
        <input type="hidden" name="latitude" id="latitude">
        <input type="hidden" name="longitude" id="longitude">

        <div class="form-group">
            <label>Peta Lokasi</label>
            <div id="map" style="height: 400px;"></div>
        </div>

        <div class="form-group">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Waktu Mulai</label>
            <input type="time" name="waktu_mulai" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Waktu Selesai</label>
            <input type="time" name="waktu_selesai" class="form-control">
        </div>

        <button type="submit" class="btn btn-success mt-2">Simpan</button>
    </form>
</div>

<!-- Leaflet JS & Geocoder -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

<script>
    var map = L.map('map').setView([-7.25, 112.75], 13); // default fallback lokasi
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    var marker = L.marker([-7.25, 112.75], {draggable: true}).addTo(map);

    // Update field location & koordinat
    function updateFields(lat, lon) {
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lon;

        // Reverse geocoding via Nominatim
        fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lon}`)
            .then(res => res.json())
            .then(data => {
                document.getElementById('location').value = data.display_name || '';
            });
    }

    updateFields(-7.25, 112.75);

    // Marker draggable
    marker.on('dragend', function() {
        var pos = marker.getLatLng();
        updateFields(pos.lat, pos.lng);
    });

    // Klik map untuk pindah marker
    map.on('click', function(e) {
        marker.setLatLng(e.latlng);
        updateFields(e.latlng.lat, e.latlng.lng);
    });

    // Search box
    L.Control.geocoder({ defaultMarkGeocode: false })
        .on('markgeocode', function(e) {
            var center = e.geocode.center;
            marker.setLatLng(center);
            map.setView(center, 15);
            updateFields(center.lat, center.lng);
        })
        .addTo(map);

    // Optional: gunakan geolocation browser untuk default lokasi
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            var lat = position.coords.latitude;
            var lon = position.coords.longitude;
            marker.setLatLng([lat, lon]);
            map.setView([lat, lon], 15);
            updateFields(lat, lon);
        });
    }
</script>
@endsection
