@extends('layouts.master-admin')
@section('title', 'Daftar Agenda')
@section('content')

    @push('style')
        {{-- //dataTable cdn --}}
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
    @endpush

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="container mt-4">
        <div class="card shadow-lg rounded-3">
            <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <h4 class="mb-0">📅 Daftar Agenda</h4>
                <div>
                    <a href="{{ route('admin.agenda.create') }}" class="btn btn-light btn-sm">
                        ➕ Tambah Agenda
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table id="agendaTable" class="table table-bordered table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr class="text-center">
                                <th>Judul</th>
                                <th>QR Absensi</th>
                                <th>Status</th>
                                <th>Lokasi</th>
                                <th>Tanggal</th>
                                <th>Mulai</th>
                                <th>Selesai</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                use Carbon\Carbon;
                                $now = Carbon::now();
                            @endphp

                            @foreach ($agendas as $agenda)
                                @php
                                    $start = Carbon::parse($agenda->tanggal . ' ' . $agenda->waktu_mulai);
                                    $end = Carbon::parse($agenda->tanggal . ' ' . $agenda->waktu_selesai);
                                    $isActive = $now->between($start, $end);
                                @endphp

                                <tr>
                                    <td><a href="{{ route('admin.agenda.show',  $agenda->uid) }}"><strong>{{ $agenda->title }}</strong></a></td>
                                    <td class="text-center">
                                        @if ($isActive)
                                            <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#qrModal{{ $agenda->id }}">
                                                Lihat QR
                                            </button>
                                        @elseif (!$isActive && $agenda->tanggal <= Carbon::today()->toDateString())
                                            <button type="button" class="btn btn-secondary btn-sm" disabled>
                                                QR Kadaluarsa
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-secondary btn-sm" disabled>
                                                QR Belum Terbit
                                            </button>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($agenda->isOngoing)
                                            <a href="{{ route('admin.absensi.update', $agenda->id) }}"
                                                class="btn btn-warning btn-sm">Selesaikan Event</a>
                                        @elseif ($agenda->isUpcoming)
                                            <span class="badge bg-secondary">Belum Dimulai</span>
                                        @elseif ($agenda->isExpired)
                                            <span class="badge bg-danger">Kadaluarsa</span>
                                        @elseif ($agenda->isFinished)
                                            <span class="badge bg-success">Event Selesai</span>
                                        @endif
                                    </td>
                                    <td>{{ $agenda->location }}</td>
                                    <td>{{ $agenda->tanggal }}</td>
                                    <td>{{ $agenda->waktu_mulai }}</td>
                                    <td>{{ $agenda->waktu_selesai }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.agenda.edit', $agenda->id) }}"
                                            class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('admin.agenda.destroy', $agenda->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin mau hapus?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    @foreach ($agendas as $agenda)
        <div class="modal fade" id="qrModal{{ $agenda->id }}" tabindex="-1"
            aria-labelledby="qrModalLabel{{ $agenda->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-3 shadow-lg border-0">

                    {{-- Header --}}
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title fw-bold" id="qrModalLabel{{ $agenda->id }}">
                            📅 {{ $agenda->title }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    {{-- Body --}}
                    <div class="modal-body text-center">
                        <p class="mb-3 text-muted">QR Code Agenda</p>
                        <div id="qrcode{{ $agenda->id }}" class="d-flex justify-content-center"></div>
                        <small class="text-muted d-block mt-3">UID: {{ $agenda->uid }}</small>
                        <small class="text-muted d-block">ID Agenda: {{ $agenda->id }}</small>
                        <small class="text-muted d-block">Absen Dimulai: tanggal {{ $agenda->tanggal }}
                            {{ $agenda->waktu_mulai }} - {{ $agenda->waktu_selesai }}</small>
                    </div>

                    {{-- Footer --}}
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            ✖ Tutup
                        </button>
                        <button type="button" class="btn btn-success" onclick="downloadModal('{{ $agenda->id }}')">
                            ⬇️ Download Modal + QR
                        </button>
                    </div>

                </div>
            </div>
        </div>
    @endforeach


    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
        </script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
            integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous">
        </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
            integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous">
        </script>
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
        <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
        <script>
            // Generate QR Code
            @foreach ($agendas as $agenda)
                var qrcode{{ $agenda->id }} = new QRCode(document.getElementById("qrcode{{ $agenda->id }}"), {
                    text: "{{ $agenda->uid }}",
                    width: 128,
                    height: 128
                });
            @endforeach
        </script>
        <script>
            // responsive scroll  x dan y jangan terpotong kolomnya no wrap

            $(document).ready(function() {
                $('#agendaTable').DataTable({
                    scrollX: true,
                    scrollY: '50vh',
                    scrollCollapse: true,
                    autoWidth: false,
                    columnDefs: [{
                            targets: 0,
                            width: "15%",
                        }, // Judul
                        {
                            targets: 1,
                            width: "15%"
                        }, // Lokasi
                        {
                            targets: 2,
                            width: "15%"
                        }, // Tanggal
                        {
                            targets: 3,
                            width: "10%"
                        }, // Mulai
                        {
                            targets: 4,
                            width: "10%"
                        }, // Selesai
                        {
                            targets: 5,
                            width: "10%",
                        }, // Aksi
                        {
                            targets: 6,
                            width: "10%",
                        }, // Aksi
                        {
                            targets: 7,
                            width: "10%",
                        } // Aksi
                    ],
                    order: [
                        [4, 'asc'], // urutkan tanggal ASC
                        [5, 'asc'] // lalu waktu mulai ASC
                    ],
                    language: {
                        url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                    }
                });
            });
        </script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>


        <script>
            function downloadModal(agendaId) {
                // ambil modal content
                let modalContent = document.querySelector('#qrModal' + agendaId + ' .modal-content');

                if (!modalContent) {
                    alert("Modal tidak ditemukan!");
                    return;
                }

                // generate canvas dari modal
                html2canvas(modalContent).then(canvas => {
                    // buat link untuk download
                    let link = document.createElement('a');
                    link.download = 'modal-qr-agenda-' + agendaId + '.png';
                    link.href = canvas.toDataURL("image/png");
                    link.click();
                }).catch(err => {
                    console.error(err);
                    alert("Gagal mendownload modal.");
                });
            }
        </script>
    @endpush
@endsection
