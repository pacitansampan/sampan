@extends('layouts.app')

@section('content')
    <div class="header text-center py-4">
        @if (app()->environment('local'))
            <h1 class="fw-bold">ASTRA FINANCE</h1>
        @elseif (app()->environment('production'))
            <h1 class="fw-bold">INSAN MUSIC PACITAN</h1>
        @else
            {{ config('app.title', 'Laravel') }}
        @endif
    </div>

    <!-- Jadwal Siaran -->
    <div class="content-box container">
        <div class="card mt-2 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center"
                style="background: linear-gradient(135deg, #2c3e50, #3498db); color: white;">
                <h3 class="fw-semibold mb-0">📅 Agenda & Absensi <Strong>{{ Auth::user()->name }}</Strong></h3>
                <div>
                    <a href="/" class="btn btn-light btn-sm"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
                </div>
            </div>
            <div class="card-body p-4">
                <h3 class="text-center mb-4">Agenda Keanggotaan</h3>
                <hr>

                <div class="d-flex overflow-auto gap-3 p-2">
                    @foreach ($agendas as $agenda)
                        <div class="card flex-shrink-0 h-100 shadow-sm agenda-card" style="width: 320px;">
                            <div class="card-header bg-white">
                                <h5 class="card-title mb-0 text-primary">{{ $agenda->title }}</h5>
                            </div>
                            <div class="card-body">
                                <p class="card-text text-muted">{{ Str::limit($agenda->description, 120) }}</p>

                                <div class="agenda-details mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                        <span>{{ $agenda->location ?? 'Lokasi tidak tersedia' }}</span>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-calendar text-primary me-2"></i>
                                        <span>{{ \Carbon\Carbon::parse($agenda->tanggal)->format('d M Y') }}</span>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-clock text-success me-2"></i>
                                        <span>{{ \Carbon\Carbon::parse($agenda->waktu_mulai)->format('H:i') }} -
                                            {{ \Carbon\Carbon::parse($agenda->waktu_selesai)->format('H:i') }}</span>
                                    </div>

                                    {{-- Hanya tampilkan jika latitude & longitude ada --}}
                                    @if ($agenda->latitude && $agenda->longitude)
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-eye text-info me-2"></i>
                                            <a href="https://www.google.com/maps?q={{ $agenda->latitude }},{{ $agenda->longitude }}"
                                                target="_blank">
                                                Lihat Location
                                            </a>
                                        </div>
                                    @endif
                                </div>

                            </div>
                            <div class="card-footer bg-white">
                                @php
                                    $now = now();
                                    $absen = $agenda->absensis->first(); // absensi user login
                                @endphp

                                @if ($now->lt($agenda->waktu_mulai))
                                    <div class="d-grid">
                                        <button class="btn btn-outline-secondary" disabled>
                                            <i class="far fa-clock me-1"></i> Belum Waktunya
                                        </button>
                                    </div>
                                @elseif ($now->between($agenda->waktu_mulai, $agenda->waktu_selesai))
                                    @if (!$absen || $absen->waktu_absen == null)
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-primary startScan flex-grow-1"
                                                data-agenda="{{ $agenda->id }}">
                                                <i class="fas fa-qrcode me-1"></i> Absen
                                            </button>

                                            <div class="dropdown">
                                                <button class="btn btn-outline-primary dropdown-toggle" type="button"
                                                    id="dropdownMenuButton{{ $agenda->id }}" data-bs-toggle="dropdown"
                                                    aria-expanded="false">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end"
                                                    aria-labelledby="dropdownMenuButton{{ $agenda->id }}">
                                                    <li><a class="dropdown-item izinOption" href="javascript:void(0);"
                                                            data-agenda="{{ $agenda->id }}">
                                                            <i class="fas fa-envelope me-2"></i> Izin
                                                        </a></li>
                                                    <li><a class="dropdown-item sakitOption" href="javascript:void(0);"
                                                            data-agenda="{{ $agenda->id }}">
                                                            <i class="fas fa-plus-circle me-2"></i> Sakit
                                                        </a></li>
                                                </ul>
                                            </div>
                                        </div>

                                        <!-- Modal Konfirmasi Izin -->
                                        <div class="modal fade" id="izinModal{{ $agenda->id }}" tabindex="-1"
                                            aria-hidden="true" data-bs-backdrop="false">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Konfirmasi Izin</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Apakah Anda yakin ingin mengajukan izin untuk agenda ini?</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Batal</button>
                                                        <button type="button" class="btn btn-primary confirmIzin"
                                                            data-agenda="{{ $agenda->id }}">Ya, Ajukan Izin</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Modal Konfirmasi Sakit -->
                                        <div class="modal fade" id="sakitModal{{ $agenda->id }}" tabindex="-1"
                                            aria-hidden="true" data-bs-backdrop="false">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Konfirmasi Sakit</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Apakah Anda yakin ingin melaporkan sakit untuk agenda ini?
                                                        </p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Batal</button>
                                                        <button type="button" class="btn btn-primary confirmSakit"
                                                            data-agenda="{{ $agenda->id }}">Ya, Laporkan
                                                            Sakit</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="d-grid">
                                            <button class="btn btn-success" disabled>
                                                <i class="fas fa-check-circle me-1"></i> Sudah Absen
                                            </button>
                                        </div>
                                    @endif
                                @else
                                    <div class="d-grid">
                                        <button class="btn btn-outline-danger" disabled>
                                            <i class="fas fa-exclamation-circle me-1"></i> Waktu Habis
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>



                <h3 class="text-center mt-5 mb-4">Absensi</h3>
                <hr>

                <div class="row">
                    <div class="col-lg-6 col-md-12">
                        <div id="absensi" style="width:100%; max-width:400px; height:400px; margin:auto"></div>
                    </div>

                    <div class="col-lg-6 col-md-12">
                        <div class="card shadow-sm border-primary">
                            <div class="card-body rounded text-center">
                                <h3 class="fw-bold">{{ $CountAgendaToday + $CountAgendaPrevious + $CountAgendaNext }}</h3>
                                <p class="badge rounded-pill bg-success">Total Agenda</p>
                                <hr>
                                <div class="row text-center">
                                    <div class="col-4">
                                        <p class="mb-1 text-muted">Sebelumnya</p>
                                        <span class="fw-bold text-danger">{{ $CountAgendaPrevious }}</span>
                                    </div>
                                    <div class="col-4">
                                        <p class="mb-1 text-muted">Hari Ini</p>
                                        <span class="fw-bold text-primary">{{ $CountAgendaToday }}</span>
                                    </div>
                                    <div class="col-4">
                                        <p class="mb-1 text-muted">Berikutnya</p>
                                        <span class="fw-bold text-success">{{ $CountAgendaNext }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sisanya tetap sama -->
                <h3 class="text-center mt-5 mb-4">Table Absensi</h3>
                <hr>

                <div class="row mb-2">
                    <div class="table-responsive">
                        <table id="absensiTable" class="table table-striped table-bordered align-middle w-100">
                            <thead class="table-light">
                                <tr>
                                    <th>Agenda</th>
                                    <th>Tanggal</th>
                                    <th>Waktu Absen</th>
                                    <th>Keterangan</th>
                                    <th>Lokasi Absen</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($absensis as $row)
                                    <tr>
                                        <td class="fw-bold">{{ $row->agenda->title }}</td>
                                        <td>{{ \Carbon\Carbon::parse($row->agenda->tanggal)->format('d/m/y') }}</td>
                                        <td>
                                            @if (
                                                $row->keterangan == 'hadir' ||
                                                    $row->keterangan == 'izin' ||
                                                    $row->keterangan == 'sakit' ||
                                                    $row->keterangan == 'izin-need-approval' ||
                                                    $row->keterangan == 'sakit-need-approval')
                                                {{ $row->waktu_absen }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            <span
                                                class="badge 
                                                    @if ($row->keterangan == 'hadir') bg-success
                                                    @elseif($row->keterangan == 'izin') bg-warning
                                                    @else bg-danger @endif">
                                                {{ ucfirst($row->keterangan) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($row->latitude && $row->longitude)
                                                <button class="btn btn-sm btn-info showMapBtn"
                                                    data-lat="{{ $row->latitude }}" data-lng="{{ $row->longitude }}"
                                                    data-address="{{ $row->address ?? 'Alamat tidak tersedia' }}">
                                                    <i class="fas fa-map-marker-alt me-1"></i> Lihat Lokasi
                                                </button>
                                            @else
                                                <span class="text-muted">Tidak ada lokasi</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>


                <!-- Modal Map -->
                <div class="modal fade" id="mapModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Lokasi Absensi</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div id="map" style="height:400px;"></div>
                                <p class="mt-2"><strong>Alamat:</strong> <span id="mapAddress"></span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal QR -->
                <div class="modal fade" id="qrModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Scan QR Code</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center">
                                <div id="reader" style="width:100%; height:400px; margin:auto; z-index: 9999;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.navbar')
@endsection


@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.19/main.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.19/main.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Biar badge dan button tetap rapih */
        #absensiTable td {
            vertical-align: middle;
            white-space: nowrap;
            /* cegah pecah di kolom sempit */
        }

        .agenda-card {
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            overflow: hidden;
        }

        .agenda-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
        }

        .agenda-details {
            font-size: 0.9rem;
        }

        .btn-group .dropdown-toggle {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
            width: 45px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .agenda-card {
                margin-bottom: 1rem;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn-group .dropdown-toggle {
                width: 100%;
                border-radius: 0.375rem;
                margin-top: 0.5rem;
            }
        }

        /* Status badges */
        .badge {
            font-size: 0.75em;
            padding: 0.5em 0.75em;
        }
    </style>
@endpush


@push('scripts')
    <!-- jQuery (wajib sebelum plugin lain) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>

    <!-- Popper.js & Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

    <!-- QR Code Scanner -->
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

    <!-- Highcharts -->
    <script src="https://code.highcharts.com/highcharts.js"></script>

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script>
        // ================================
        // Fungsi utilitas
        // ================================
        async function getAddress(lat, lon) {
            try {
                const res = await fetch(
                    `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json`
                );
                const data = await res.json();
                return data.display_name || "Alamat tidak ditemukan";
            } catch (err) {
                console.error("Gagal ambil alamat:", err);
                return "Alamat tidak ditemukan";
            }
        }

        async function sendAbsensi(payload) {
            try {
                const response = await fetch("/admin/agenda/absensi", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(payload)
                });
                return response.json();
            } catch (error) {
                console.error("Error:", error);
                return {
                    success: false,
                    message: "Terjadi kesalahan jaringan"
                };
            }
        }

        // ================================
        // Inisialisasi setelah DOM siap
        // ================================
        document.addEventListener('DOMContentLoaded', function() {
            // Inisialisasi semua dropdown Bootstrap
            var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
            var dropdownList = dropdownElementList.map(function(dropdownToggleEl) {
                return new bootstrap.Dropdown(dropdownToggleEl);
            });

            // Handler untuk dropdown item izin
            document.querySelectorAll('.izinOption').forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    const agendaId = this.getAttribute("data-agenda");

                    // Tutup dropdown
                    const dropdownElement = this.closest('.dropdown').querySelector(
                        '.dropdown-toggle');
                    const dropdown = bootstrap.Dropdown.getInstance(dropdownElement);
                    if (dropdown) {
                        dropdown.hide();
                    }

                    // Tampilkan modal konfirmasi
                    const modal = new bootstrap.Modal(document.getElementById('izinModal' +
                        agendaId));
                    modal.show();
                });
            });

            // Handler untuk dropdown item sakit
            document.querySelectorAll('.sakitOption').forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    const agendaId = this.getAttribute("data-agenda");

                    // Tutup dropdown
                    const dropdownElement = this.closest('.dropdown').querySelector(
                        '.dropdown-toggle');
                    const dropdown = bootstrap.Dropdown.getInstance(dropdownElement);
                    if (dropdown) {
                        dropdown.hide();
                    }

                    // Tampilkan modal konfirmasi
                    const modal = new bootstrap.Modal(document.getElementById('sakitModal' +
                        agendaId));
                    modal.show();
                });
            });

            // Handler untuk konfirmasi izin
            document.querySelectorAll('.confirmIzin').forEach(button => {
                button.addEventListener('click', function() {
                    const agendaId = this.getAttribute("data-agenda");
                    processAbsensi(agendaId, 'izin-need-approval');

                    // Tutup modal
                    const modalElement = document.getElementById('izinModal' + agendaId);
                    const modal = bootstrap.Modal.getInstance(modalElement);
                    if (modal) {
                        modal.hide();
                    }
                });
            });

            // Handler untuk konfirmasi sakit
            document.querySelectorAll('.confirmSakit').forEach(button => {
                button.addEventListener('click', function() {
                    const agendaId = this.getAttribute("data-agenda");
                    processAbsensi(agendaId, 'sakit-need-approval');

                    // Tutup modal
                    const modalElement = document.getElementById('sakitModal' + agendaId);
                    const modal = bootstrap.Modal.getInstance(modalElement);
                    if (modal) {
                        modal.hide();
                    }
                });
            });

            // Handler untuk tombol absensi QR
            document.querySelectorAll('.startScan').forEach(btn => {
                btn.addEventListener('click', function() {
                    const agendaId = this.getAttribute("data-agenda");
                    processQRScan(agendaId);
                });
            });
        });

        // ================================
        // Fungsi proses absensi
        // ================================
        async function processAbsensi(agendaId, keterangan) {
            if (!navigator.geolocation) {
                alert("Geolocation tidak didukung oleh browser Anda");
                return;
            }

            // Tampilkan indikator loading
            const button = document.querySelector(`[data-agenda="${agendaId}"]`);
            const originalText = button.innerHTML;
            button.innerHTML =
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memproses...';
            button.disabled = true;

            navigator.geolocation.getCurrentPosition(async pos => {
                const lat = pos.coords.latitude;
                const lon = pos.coords.longitude;

                try {
                    const address = await getAddress(lat, lon);

                    const data = await sendAbsensi({
                        agenda_id: agendaId,
                        user_id: {{ auth()->user()->id }},
                        user_name: "{{ auth()->user()->name }}",
                        current_time: "{{ now() }}",
                        keterangan: keterangan,
                        latitude: lat,
                        longitude: lon,
                        address: address
                    });

                    alert(data.message);
                    if (data.success) {
                        // Reload halaman setelah 1 detik
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        // Reset button state jika gagal
                        button.innerHTML = originalText;
                        button.disabled = false;
                    }
                } catch (error) {
                    console.error("Error:", error);
                    alert("Terjadi kesalahan saat mengirim data absensi");
                    button.innerHTML = originalText;
                    button.disabled = false;
                }
            }, err => {
                console.error("Error getting location:", err);
                alert("Gagal mengambil lokasi: " + err.message);
                button.innerHTML = originalText;
                button.disabled = false;
            }, {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            });
        }

        // ================================
        // Absensi via QR Code
        // ================================
        async function processQRScan(agendaId) {
            const qrModal = new bootstrap.Modal(document.getElementById("qrModal"));
            qrModal.show();

            // Handler untuk modal yang ditampilkan
            const modalShownHandler = function() {
                if (!window.html5QrCode) {
                    window.html5QrCode = new Html5Qrcode("reader");
                }

                window.html5QrCode.start({
                        facingMode: "environment"
                    }, {
                        fps: 10,
                        qrbox: 250
                    },
                    async (decodedText) => {
                            const userId = {{ auth()->user()->id }};
                            const userName = "{{ auth()->user()->name }}";
                            const currentTime = "{{ now() }}";
                            const keterangan = 'hadir';

                            navigator.geolocation.getCurrentPosition(
                                async pos => {
                                        const lat = pos.coords.latitude;
                                        const lon = pos.coords.longitude;
                                        const address = await getAddress(lat, lon);

                                        try {
                                            const result = await sendAbsensi({
                                                agenda_id: agendaId,
                                                user_id: userId,
                                                user_name: userName,
                                                current_time: currentTime,
                                                keterangan,
                                                latitude: lat,
                                                longitude: lon,
                                                address
                                            });

                                            window.html5QrCode.stop();
                                            qrModal.hide();

                                            alert(result.message);
                                            if (result.success) {
                                                location.reload();
                                            }
                                        } catch (error) {
                                            location.reload();
                                        }
                                    },
                                    err => {
                                        alert("Gagal ambil lokasi: " + err.message);
                                        window.html5QrCode.stop();
                                    }
                            );
                        },
                        (errorMessage) => {
                            // Ignore scanning errors
                        }
                ).catch(err => {
                    console.error("QR Code scanning error:", err);
                });
            };

            // Tambahkan event listener untuk modal shown
            document.getElementById("qrModal").addEventListener("shown.bs.modal", modalShownHandler, {
                once: true
            });

            // Handler untuk modal tersembunyi
            document.getElementById("qrModal").addEventListener("hidden.bs.modal", function() {
                if (window.html5QrCode && window.html5QrCode.isScanning) {
                    window.html5QrCode.stop();
                }
            });
        }

        
        // ================================
        // Highcharts Pie Chart
        // ================================
        const data = @json($absensiCounts);

        Object.keys(data).forEach(key => {
            data[key] = Number(data[key]);
        });
        Highcharts.chart('absensi', {
            chart: {
                type: 'pie'
            },
            title: false,
            plotOptions: {
                pie: {
                    showInLegend: true,
                    dataLabels: {
                        enabled: true,
                        format: '{point.name}: {point.y}',
                        distance: 15
                    }
                }
            },
            series: [{
                name: 'Jumlah',
                data: [{
                        name: 'Hadir',
                        y: data.hadir,
                        color: '#28a745'
                    },
                    {
                        name: 'Sakit',
                        y: data.sakit,
                        color: '#ffc107'
                    },
                    {
                        name: 'Izin',
                        y: data.izin,
                        color: '#6c757d'
                    },
                    {
                        name: 'Tidak Hadir',
                        y: data.tidak_hadir, // pakai dari DB
                        color: '#dc3545'
                    },
                    {
                        name: 'Belum Absen',
                        y: data.belum_absen, // pakai dari DB
                        color: '#17a2b8'
                    }
                ]
            }]

        });

        // ================================
        // DataTables & Modal
        // ================================
        $(document).ready(function() {
            $('#absensiTable').DataTable({
                responsive: true,
                scrollX: true,
                ordering: false,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
                }
            });
        });

        // ================================
        // Leaflet Map Modal
        // ================================
        let map;
        $('.showMapBtn').on('click', function() {
            const lat = $(this).data('lat');
            const lng = $(this).data('lng');
            const address = $(this).data('address');

            $('#mapAddress').text(address);
            $('#mapModal').modal('show');

            setTimeout(() => {
                if (!map) {
                    map = L.map('map').setView([lat, lng], 16);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                    }).addTo(map);
                }
                // Hapus marker lama
                map.eachLayer(layer => {
                    if (layer instanceof L.Marker) map.removeLayer(layer);
                });
                // Tambah marker baru
                L.marker([lat, lng]).addTo(map).bindPopup(address).openPopup();

                map.setView([lat, lng], 16);
                map.invalidateSize();
            }, 500);
        });
    </script>
@endpush
