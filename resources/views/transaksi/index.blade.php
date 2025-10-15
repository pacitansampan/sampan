@extends('layouts.master-admin')
@section('title', 'Dashboard Keuangan')
@section('content')
    <div class="container-fluid">
        <!-- Header -->
        <div class="row">
            <div class="col-12 text-center text-light">
                <h1 class="h3 mb-0">Dashboard Keuangan</h1>
                <p class="text-muted">Ringkasan keuangan dan laporan transaksi</p>
            </div>
        </div>

        <!-- Card Stats -->
        <div class="row ">
            <!-- Pendapatan Hari Ini -->
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="card bg-success bg-light border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-success mb-1">Pendapatan Hari Ini</h6>
                                <h3 class="fw-bold mb-0" id="pendapatan-hari-ini">Rp
                                    {{ number_format($pendapatanHariIni, 0, ',', '.') }}</h3>
                            </div>
                            <div class="bg-success rounded-circle p-3">
                                <i class="fas fa-arrow-down text-white"></i>
                            </div>
                        </div>
                        <p class="text-muted small mb-0">Tanggal: {{ date('d M Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Pengeluaran Hari Ini -->
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="card bg-danger bg-light border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-danger mb-1">Pengeluaran Hari Ini</h6>
                                <h3 class="fw-bold mb-0" id="pengeluaran-hari-ini">Rp
                                    {{ number_format($pengeluaranHariIni, 0, ',', '.') }}</h3>
                            </div>
                            <div class="bg-danger rounded-circle p-3">
                                <i class="fas fa-arrow-up text-white"></i>
                            </div>
                        </div>
                        <p class="text-muted small mb-0">Tanggal: {{ date('d M Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Pendapatan Bulan Ini -->
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="card bg-primary bg-light border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-primary mb-1">Pendapatan Bulan Ini</h6>
                                <h3 class="fw-bold mb-0" id="pendapatan-bulan-ini">Rp
                                    {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</h3>
                                {{-- tampilkan persentase --}}
                                @if ($persentasePendapatan > 0)
                                    <p class="text-success small mb-0">
                                        Naik {{ number_format($persentasePendapatan, 2) }}%
                                    </p>
                                @elseif($persentasePendapatan < 0)
                                    <p class="text-danger small mb-0">
                                        Turun {{ number_format(abs($persentasePendapatan), 2) }}%
                                    </p>
                                @else
                                    <p class="text-muted small mb-0">
                                        Tetap (0%)
                                    </p>
                                @endif
                            </div>
                            <div class="bg-primary rounded-circle p-3">
                                <i class="fas fa-calendar text-white"></i>
                            </div>
                        </div>
                        <p class="text-muted small mb-0">Bulan: {{ date('M Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Pengeluaran Bulan Ini -->
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="card bg-warning bg-light border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-warning mb-1">Pengeluaran Bulan Ini</h6>
                                <h3 class="fw-bold mb-0" id="pengeluaran-bulan-ini">Rp
                                    {{ number_format($pengeluaranBulanIni, 0, ',', '.') }}</h3>
                                {{-- tampilkan persentase --}}
                                @if ($persentasePengeluaran > 0)
                                    <p class="text-success small mb-0">
                                        Naik {{ number_format($persentasePengeluaran, 2) }}%
                                    </p>
                                @elseif($persentasePengeluaran < 0)
                                    <p class="text-danger small mb-0">
                                        Turun {{ number_format(abs($persentasePengeluaran), 2) }}%
                                    </p>
                                @else
                                    <p class="text-muted small mb-0">
                                        Tetap (0%)
                                    </p>
                                @endif
                            </div>
                            <div class="bg-warning rounded-circle p-3">
                                <i class="fas fa-calendar text-white"></i>
                            </div>
                        </div>
                        <p class="text-muted small mb-0">Bulan: {{ date('M Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="card bg-primary bg-light border-0 shadow-sm h-100">
                <div class="card-body">
                    <canvas id="bulananChart" height="400"></canvas>
                </div>
            </div>
        </div>
        <!-- Charts Row -->
        <div class="row">

            <!-- Grafik Bulanan -->
            <div class="col-lg-8 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <div class="d-flex justify-content-between">
                            <h6 class="mb-0">Grafik Transaksi Bulan {{ date('M Y') }} </h6>
                            <form method="GET" action="{{ route('admin.keuangan.index') }}" class="row g-2 mb-3">
                                <div class="col-auto">
                                    <input type="month" name="periode" class="form-control"
                                        value="{{ request('periode', date('Y-m')) }}">
                                </div>
                                <div class="col-auto">
                                    <button type="submit" class="btn btn-primary">Filter</button>
                                    <a href="{{ route('admin.keuangan.index') }}" class="btn btn-secondary">Reset</a>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card-body">
                        <canvas id="monthlyChart" height="300"></canvas>
                    </div>
                </div>
            </div>

            <!-- Ringkasan -->
            <div class="col-lg-4 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h6 class="mb-0">Ringkasan Keuangan</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="summaryChart" height="300"></canvas>
                        <div class="mt-3" id="saldo-container">
                            <h5 class="text-center">Saldo: <span id="saldo-amount">Rp 0</span></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Transaksi -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Daftar Transaksi</h6>
                        <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                            data-bs-target="#createKeuanganModal">
                            Tambah Transaksi
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="transaksiTable">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Keterangan</th>
                                        <th>Jenis</th>
                                        <th class="text-end">Jumlah</th>
                                        <th>User</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($transaksi as $item)
                                        <tr>
                                            <td>{{ date('d M Y', strtotime($item->tanggal)) }}</td>
                                            <td>{{ $item->keterangan }}</td>
                                            <td>
                                                @if ($item->jenis == 'pendapatan')
                                                    <span class="badge bg-success">Pendapatan</span>
                                                @else
                                                    <span class="badge bg-danger">Pengeluaran</span>
                                                @endif
                                            </td>
                                            <td
                                                class="text-end fw-bold {{ $item->jenis == 'pendapatan' ? 'text-success' : 'text-danger' }}">
                                                {{ $item->jenis == 'pendapatan' ? '+' : '-' }} Rp
                                                {{ number_format($item->jumlah, 0, ',', '.') }}
                                            </td>
                                            <td>{{ $item->user->name ?? 'System' }}</td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-light border dropdown-toggle"
                                                        type="button" data-bs-toggle="dropdown">
                                                        Aksi
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a href="#" class="dropdown-item"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editTransaksiModal{{ $item->id }}">
                                                                Edit
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <form
                                                                action="{{ route('admin.keuangan.destroy', $item->id) }}"
                                                                method="POST"
                                                                onsubmit="return confirm('Yakin mau hapus transaksi ini?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="dropdown-item text-danger">
                                                                    Hapus
                                                                </button>
                                                            </form>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>

                                        {{-- Modal Edit --}}
                                        <div class="modal fade" id="editTransaksiModal{{ $item->id }}"
                                            tabindex="-1" aria-labelledby="editTransaksiModalLabel{{ $item->id }}"
                                            aria-hidden="true">
                                            <div class="modal-dialog">
                                                <form action="{{ route('admin.keuangan.update', $item->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Edit Transaksi</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="mb-2">
                                                                <label>Tanggal</label>
                                                                <input type="date" name="tanggal" class="form-control"
                                                                    value="{{ $item->tanggal }}">
                                                            </div>
                                                            <div class="mb-2">
                                                                <label>Keterangan</label>
                                                                <input type="text" name="keterangan"
                                                                    class="form-control" value="{{ $item->keterangan }}">
                                                            </div>
                                                            <div class="mb-2">
                                                                <label>Jenis</label>
                                                                <select name="jenis" class="form-control">
                                                                    <option value="pendapatan"
                                                                        {{ $item->jenis == 'pendapatan' ? 'selected' : '' }}>
                                                                        Pendapatan</option>
                                                                    <option value="pengeluaran"
                                                                        {{ $item->jenis == 'pengeluaran' ? 'selected' : '' }}>
                                                                        Pengeluaran</option>
                                                                </select>
                                                            </div>
                                                            <div class="mb-2">
                                                                <label>Jumlah</label>
                                                                <input type="number" name="jumlah" class="form-control"
                                                                    value="{{ $item->jumlah }}">
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Create Keuangan -->
        <div class="modal fade" id="createKeuanganModal" tabindex="-1" aria-labelledby="createKeuanganLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form action="{{ route('admin.keuangan.store') }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="createKeuanganLabel">Tambah Transaksi Keuangan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <input type="text" name="keterangan" class="form-control" id="keterangan" required>
                            </div>

                            <div class="mb-3">
                                <label for="jenis" class="form-label">Jenis Transaksi</label>
                                <select name="jenis" id="jenis" class="form-select" required>
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="pendapatan">Pendapatan</option>
                                    <option value="pengeluaran">Pengeluaran</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="jumlah" class="form-label">Jumlah (Rp)</label>
                                <input type="number" step="0.01" name="jumlah" class="form-control" id="jumlah"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="tanggal" class="form-label">Tanggal</label>
                                <input type="date" name="tanggal" class="form-control" id="tanggal" required>
                            </div>

                            <!-- user_id otomatis dari Auth::id(), jadi tidak perlu input manual -->
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.3/css/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.tables.net/buttons/3.1.1/css/buttons.bootstrap5.css">



    <style>
        #monthlyChart {
            max-height: 350px;
        }

        #bulananChart {
            max-height: 350px;
        }

        .card {
            border-radius: 10px;
        }

        .card-body {
            padding: 1.25rem;
        }

        .badge {
            font-size: 0.8em;
        }

        #saldo-container {
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 8px;
        }

        #saldo-amount {
            color: #198754;
            font-weight: bold;
        }

        .table th {
            border-top: none;
            font-weight: 600;
            color: #6c757d;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.bootstrap5.js"></script>

    <!-- DataTables Buttons -->
    <script src="https://cdn.datatables.net/buttons/3.1.1/js/dataTables.buttons.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.1.1/js/buttons.bootstrap5.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.1.1/js/buttons.html5.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        $(document).ready(function() {
            $('#transaksiTable').DataTable({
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

        document.addEventListener('DOMContentLoaded', function() {
            // Data dari controller (contoh data statis, dalam prakteknya data ini dari API/controller)
            const transaksi = @json($transaksi);

            // Hitung statistik
            const today = new Date().toISOString().split('T')[0];
            const currentMonth = new Date().getMonth();
            const currentYear = new Date().getFullYear();

            let pendapatanHariIni = 0;
            let pengeluaranHariIni = 0;
            let pendapatanBulanIni = 0;
            let pengeluaranBulanIni = 0;

            transaksi.forEach(item => {
                const itemDate = new Date(item.tanggal);
                const itemDay = item.tanggal;
                const itemMonth = itemDate.getMonth();
                const itemYear = itemDate.getFullYear();

                // Hitung untuk hari ini
                if (itemDay === today) {
                    if (item.jenis === 'pendapatan') {
                        pendapatanHariIni += parseFloat(item.jumlah);
                    } else {
                        pengeluaranHariIni += parseFloat(item.jumlah);
                    }
                }

                // Hitung untuk bulan ini
                if (itemMonth === currentMonth && itemYear === currentYear) {
                    if (item.jenis === 'pendapatan') {
                        pendapatanBulanIni += parseFloat(item.jumlah);
                    } else {
                        pengeluaranBulanIni += parseFloat(item.jumlah);
                    }
                }
            });

            // Update card values
            document.getElementById('saldo-amount').textContent = 'Rp ' + formatNumber(pendapatanBulanIni -
                pengeluaranBulanIni);

            // Siapkan data untuk grafik bulanan (contoh data)
            // Data dari controller
            const weeklyPendapatan = @json(array_values($weeklyPendapatan));
            const weeklyPengeluaran = @json(array_values($weeklyPengeluaran));
            const labels = weeklyPendapatan.map((_, i) => 'Minggu ' + (i + 1));

            // Chart.js
            const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
            const monthlyChart = new Chart(monthlyCtx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                            label: 'Pendapatan',
                            data: weeklyPendapatan,
                            backgroundColor: 'rgba(40, 167, 69, 0.7)',
                            borderColor: 'rgba(40, 167, 69, 1)',
                            borderWidth: 1
                        },
                        {
                            label: 'Pengeluaran',
                            data: weeklyPengeluaran,
                            backgroundColor: 'rgba(220, 53, 69, 0.7)',
                            borderColor: 'rgba(220, 53, 69, 1)',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false, // biar tinggi bisa diatur manual
                    plugins: {
                        legend: {
                            position: 'top'
                        },
                        title: {
                            display: true,
                            text: 'Transaksi Per Minggu Bulan {{ date('M Y') }}'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                                }
                            }
                        }
                    }
                }
            });

            // Grafik ringkasan (pie chart)
            const summaryCtx = document.getElementById('summaryChart').getContext('2d');
            const summaryChart = new Chart(summaryCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Pendapatan', 'Pengeluaran'],
                    datasets: [{
                        data: [pendapatanBulanIni, pengeluaranBulanIni],
                        backgroundColor: [
                            'rgba(40, 167, 69, 0.7)',
                            'rgba(220, 53, 69, 0.7)'
                        ],
                        borderColor: [
                            'rgba(40, 167, 69, 1)',
                            'rgba(220, 53, 69, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': Rp ' + formatNumber(context.raw);
                                }
                            }
                        }
                    }
                }
            });

            // Format number function
            function formatNumber(num) {
                return new Intl.NumberFormat('id-ID').format(num);
            }
        });
    </script>

    <script>
        const bulananCtx = document.getElementById('bulananChart').getContext('2d');
        const bulananChart = new Chart(bulananCtx, {
            type: 'bar',
            data: {
                labels: [
                    'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
                    'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
                ],
                datasets: [{
                        label: 'Pendapatan',
                        data: @json(array_values($monthlyPendapatan)),
                        backgroundColor: 'rgba(40, 167, 69, 0.7)',
                        borderColor: 'rgba(40, 167, 69, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Pengeluaran',
                        data: @json(array_values($monthlyPengeluaran)),
                        backgroundColor: 'rgba(220, 53, 69, 0.7)',
                        borderColor: 'rgba(220, 53, 69, 1)',
                        borderWidth: 1
                    },
                    // Garis Tren Pendapatan
                    {
                        label: 'Trend Pendapatan',
                        data: @json(array_values($monthlyPendapatan)),
                        type: 'line',
                        borderColor: 'rgba(40, 167, 69, 1)',
                        borderWidth: 2,
                        fill: false,
                        tension: 0.3, // bikin garis agak melengkung
                        pointRadius: 4
                    },
                    // Garis Tren Pengeluaran
                    {
                        label: 'Trend Pengeluaran',
                        data: @json(array_values($monthlyPengeluaran)),
                        type: 'line',
                        borderColor: 'rgba(220, 53, 69, 1)',
                        borderWidth: 2,
                        fill: false,
                        tension: 0.3,
                        pointRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    },
                    title: {
                        display: true,
                        text: 'Rekap Transaksi Per Bulan Tahun {{ $tahun ?? date('Y') }}'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                            }
                        }
                    }
                }
            }
        });
    </script>
@endpush
