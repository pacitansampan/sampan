@extends('layouts.master-admin')
@section('title', 'Rekap Absensi')

@section('content')
    <div class="card shadow-lg rounded-3">
        <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
            <h4 class="mb-0">📅 Rekap Absensi Agenda Anggota</h4>
            <a href="{{ route('admin.agenda.index') }}" class="btn btn-light btn-sm">
                ← Kembali ke Daftar Agenda
            </a>
        </div>

        <div class="card-body ">
            <form action="{{ route('admin.agendas.rekap') }}" method="GET" class="b-3">
                <div class="d-flex justify-content-between me-2">
                    <input type="date" name="start_date" class="form-control" style="margin-right : 20px" required>
                    <input type="date" name="end_date" class="form-control" required>
                </div>
                <div class="d-flex justify-content-between mt-2">
                    {{-- Tombol Search biasa --}}
                    <button type="submit" name="action" value="search" class="btn btn-primary mr-2">
                        Search
                    </button>

                    {{-- Tombol Export Excel --}}
                    <button type="submit" name="action" value="export" class="btn btn-success">
                        Export Excel
                    </button>
                </div>
            </form>
            <div class="table-responsive mt-2" id="rekapWrapper">
                <table class="table table-bordered table-striped">
                    <thead class="thead-dark border shadow-sm">
                        <tr>
                            <th style="position: sticky; left: 0; background: #ffffff; z-index: 2;">User</th>
                            @foreach ($agendas as $agenda)
                                <th>
                                    {{ $agenda->title }}<br>
                                    {{ \Carbon\Carbon::parse($agenda->tanggal)->format('d M Y') }}<br>
                                    <small>
                                        {{ \Carbon\Carbon::parse($agenda->waktu_mulai)->format('h:i A') }} -
                                        {{ \Carbon\Carbon::parse($agenda->waktu_selesai)->format('h:i A') }}
                                    </small>
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($rekap as $row)
                            <tr>
                                {{-- Kolom user --}}
                                <td style="position: sticky; left: 0; background: #fff; z-index: 1;">
                                    {{ $row['user']->name }}
                                </td>

                                {{-- Kolom absensi --}}
                                @foreach ($agendas as $agenda)
                                    <td class="text-center">
                                        @if ($row[$agenda->id]->keterangan == 'hadir')
                                            <button type="button" class="btn btn-primary btn-sm mt-1"
                                                data-bs-toggle="modal"
                                                data-bs-target="#izinModal{{ $agenda->id }}-{{ $row['user']->id }}">
                                                <i class="fas fa-check text-light"></i>
                                                Check Location
                                            </button>

                                            <!-- Modal -->
                                            <div class="modal fade"
                                                id="izinModal{{ $agenda->id }}-{{ $row['user']->id }}" tabindex="-1"
                                                aria-labelledby="izinModalLabel{{ $agenda->id }}-{{ $row['user']->id }}"
                                                aria-hidden="true">
                                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-primary text-white">
                                                            <h5 class="modal-title"
                                                                id="izinModalLabel{{ $agenda->id }}-{{ $row['user']->id }}">
                                                                Detail Hadir</h5>
                                                            <button type="button" class="btn-close btn-close-white"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p><strong>Nama:</strong> {{ $row['user']->name }}</p>
                                                            <p><strong>Agenda:</strong> {{ $agenda->title ?? '-' }}</p>
                                                            <p><strong>Keterangan:</strong>
                                                                {{ $row[$agenda->id]->keterangan }}</p>
                                                            <p><strong>Address:</strong>
                                                                {{ $row[$agenda->id]->address ?? '-' }}</p>
                                                            <p><strong>Longitude / Latitude :</strong>
                                                                {{ $row[$agenda->id]->longitude ?? '-' }} ,
                                                                {{ $row[$agenda->id]->latitude ?? '-' }}</p>

                                                            @if ($row[$agenda->id]->latitude && $row[$agenda->id]->longitude)
                                                                <div id="map-{{ $agenda->id }}-{{ $row['user']->id }}"
                                                                    class="leaflet-map"
                                                                    data-lat="{{ $row[$agenda->id]->latitude }}"
                                                                    data-lng="{{ $row[$agenda->id]->longitude }}"
                                                                    data-username="{{ $row['user']->name }}"
                                                                    data-agenda="{{ $agenda->title }}"
                                                                    style="height:250px; border-radius:10px;">
                                                                </div>

                                                                <script>
                                                                    document.addEventListener("DOMContentLoaded", function() {
                                                                        // setiap kali modal ditampilkan
                                                                        $(document).on('shown.bs.modal', function(e) {
                                                                            let modal = $(e.target); // modal yg terbuka

                                                                            modal.find('.leaflet-map').each(function() {
                                                                                let el = this;
                                                                                let lat = el.getAttribute('data-lat');
                                                                                let lng = el.getAttribute('data-lng');
                                                                                let username = el.getAttribute('data-username');
                                                                                let agenda = el.getAttribute('data-agenda');

                                                                                if (lat && lng) {
                                                                                    // buat map baru kalau belum ada
                                                                                    if (!el._leaflet_map) {
                                                                                        let map = L.map(el).setView([lat, lng], 18);
                                                                                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                                                                            attribution: '© OpenStreetMap'
                                                                                        }).addTo(map);

                                                                                        L.marker([lat, lng])
                                                                                            .addTo(map)
                                                                                            .bindPopup(username + " - " + agenda);

                                                                                        el._leaflet_map = map; // simpan agar tidak duplikat
                                                                                    }

                                                                                    // perbaiki ukuran saat modal terbuka
                                                                                    setTimeout(() => {
                                                                                        el._leaflet_map.invalidateSize();
                                                                                    }, 200);
                                                                                }
                                                                            });
                                                                        });
                                                                    });
                                                                </script>
                                                            @endif

                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary btn-sm"
                                                                data-bs-dismiss="modal">Tutup</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif ($row[$agenda->id]->keterangan == 'izin')
                                            <i class="fa-solid fa-square-envelope"></i>
                                        @elseif ($row[$agenda->id]->keterangan == 'izin-need-approval')
                                            <i class="fa-solid fa-square-envelope"></i>
                                            <form action="{{ route('admin.agenda.approval') }}" method="POST"
                                                class="mt-1">
                                                @csrf
                                                <select name="status" class="form-select">
                                                    <option value="approve">Approve</option>
                                                    <option value="reject">Reject</option>
                                                </select>
                                                <input type="hidden" name="keterangan" value="izin">
                                                <input type="hidden" name="user_id" value="{{ $row['user']->id }}">
                                                <input type="hidden" name="agenda_id" value="{{ $agenda->id }}">
                                                <button class="btn btn-warning btn-sm">Butuh Persetujuan</button>
                                            </form>
                                        @elseif ($row[$agenda->id]->keterangan == 'sakit')
                                            <i class="fa-solid fa-suitcase-medical text-danger"></i>
                                        @elseif ($row[$agenda->id]->keterangan == 'sakit-need-approval')
                                            <i class="fa-solid fa-suitcase-medical text-danger"></i>
                                            <form action="{{ route('admin.agenda.approval') }}" method="POST">
                                                @csrf
                                                <select name="status" class="form-select">
                                                    <option value="approve">Approve</option>
                                                    <option value="reject">Reject</option>
                                                </select>
                                                <input type="hidden" name="keterangan" value="sakit">
                                                <input type="hidden" name="user_id" value="{{ $row['user']->id }}">
                                                <input type="hidden" name="agenda_id" value="{{ $agenda->id }}">
                                                <button class="btn btn-warning btn-sm">Butuh Persetujuan</button>
                                            </form>
                                        @elseif ($row[$agenda->id]->keterangan == 'tidak hadir')
                                            <i class="fa-regular fa-circle-xmark text-danger"></i>
                                        @else
                                            <i class="fa-solid fa-minus"></i>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>


    <div class="card mt-4">
        <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
            <h5 class="mb-0"> 📅 Ringkasan Rekap</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="ringkasanTable">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Hadir</th>
                            <th>Tidak Hadir</th>
                            <th>Izin (Sakit)</th>
                            <th>Belum Absen</th>
                            <th>Butuh Persetujuan</th>
                            <th>Total Agenda</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rekapRingkasan as $row)
                            <tr>
                                <td>{{ $row['user']->name }}</td>
                                <td>{{ $row['hadir'] }}</td>
                                <td>{{ $row['tidak_hadir'] }}</td>
                                <td>{{ $row['izin'] }}</td>
                                <td>{{ $row['belum_absen'] }}</td>
                                <td>{{ $row['need_approval'] }}</td>
                                <td>{{ $row['total_agenda'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <style>
        .table-responsive {
            overflow-x: auto;
        }

        th,
        td {
            white-space: nowrap;
        }
    </style>

    {{-- cdn DataTables boostrap and button donwload excel  --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.3/css/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.1.1/css/buttons.bootstrap5.css">

    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.bootstrap5.js"></script>

    <!-- DataTables Buttons -->
    <script src="https://cdn.datatables.net/buttons/3.1.1/js/dataTables.buttons.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.1.1/js/buttons.bootstrap5.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.1.1/js/buttons.html5.js"></script>


    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>




    <script>
        $(document).ready(function() {
            $('#ringkasanTable').DataTable({
                dom: 'Bfrtip',
                buttons: [{
                        extend: 'excelHtml5',
                        className: 'btn btn-success',
                        text: 'Export Excel'
                    },
                    {
                        extend: 'pdfHtml5',
                        className: 'btn btn-danger',
                        text: 'Export PDF'
                    }
                ]
            });
        });

        // document.addEventListener('DOMContentLoaded', function() {
        //     const wrapper = document.getElementById('rekapWrapper');
        //     // scroll ke paling kanan
        //     wrapper.scrollLeft = wrapper.scrollWidth;
        // });
        //ketika diklik langsung 
    </script>
@endsection
