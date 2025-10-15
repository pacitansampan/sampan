@extends('layouts.app')

@section('content')
    <div class="header text-center py-4">
        <h1 class="fw-bold">INSAN MUSIC PACITAN</h1>
    </div>

    <!-- Jadwal Siaran -->
    <div class="content-box container p-4">
        <div class="card mt-2" style="border: none">
            <div class="card-header d-flex justify-content-between" style="border: none; background-color: none">
				<div>
					<a href="/" class="btn btn-outline-secondary">-> Back </a>
                </div>
				<h4 class="mb-0"><i class="fa-solid fa-sack-dollar"></i> Tagihan Iuran</h4>
            </div>
            <div class="card-body p-4 ">
                <div class="table-responsive shadow-sm rounded-3">
                    <table class="table table-hover table-bordered mb-0" id="ringkasanTable">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">Bulan</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Tanggal Jatuh Tempo</th>
                                <th class="text-center">Tanggal Pembayaran</th>
                                <th class="text-center">Status Keterlambatan</th>
                                <th class="text-center">File Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($iurans as $iuran)
                                <tr>
                                    <td class="text-center">{{ $iuran->bulan }} {{ $iuran->tahun }}</td>
                                    <td class="text-center">
                                        @if ($iuran->status_pembayaran == 'belum bayar')
                                            <span class="badge bg-warning"><i class="bi bi-clock me-1"></i> Belum
                                                Bayar</span>
                                        @else
                                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Sudah
                                                Bayar</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        {{ $iuran->jatuh_tempo ? \Carbon\Carbon::parse($iuran->jatuh_tempo)->format('d-m-Y H:i') : '-' }}
                                    </td>
                                    <td class="text-center">
                                        {{ $iuran->approve_payment ? \Carbon\Carbon::parse($iuran->approve_payment)->format('d-m-Y H:i') : '-' }}
                                    </td>
                                    <td class="text-center">
                                        @if ($iuran->approve_payment && $iuran->approve_payment > $iuran->jatuh_tempo)
                                            <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>
                                                Terlambat</span>
                                        @elseif ($iuran->status_pembayaran == 'belum bayar')
                                            <span class="badge bg-warning"><i class="bi bi-clock me-1"></i> Belum
                                                Bayar</span>
                                        @else
                                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Tepat
                                                Waktu</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($iuran->bukti_pembayaran)
                                            <a href="{{ asset('storage/' . $iuran->bukti_pembayaran) }}"
                                                class="btn btn-sm btn-success" download>Download bukti pembayaran</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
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
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.3/css/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.1.1/css/buttons.bootstrap5.css">
@endpush

@push('scripts')
    <!-- jQuery (wajib sebelum plugin lain) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>

    <!-- Popper.js & Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>

    <!-- QR Code Scanner -->
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

    <!-- Highcharts -->
    <script src="https://code.highcharts.com/highcharts.js"></script>

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <!-- DataTables Buttons -->
    <script src="https://cdn.datatables.net/buttons/3.1.1/js/dataTables.buttons.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.1.1/js/buttons.bootstrap5.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.1.1/js/buttons.html5.js"></script>


    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script>
        $(document).ready(function() {
            $('#ringkasanTable').DataTable({
                dom: 'Bfrtip',
                search: false,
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
    </script>
@endpush
