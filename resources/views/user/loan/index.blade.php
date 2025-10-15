@extends('layouts.app')
@section('content')
    @include('layouts.navbar')

    <div class="container mt-4">
        <div class="content-box">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Loan Check --}}
            @if ($loan && $loan->status === 'pending')
                <div class="alert alert-warning">
                    Anda sudah melakukan pengajuan pinjaman.<br>
                    Status saat ini: <b>{{ ucfirst($loan->status) }}</b>
                </div>
            @elseif($loan && $loan->status === 'approved_finance')
                <div class="alert alert-info">
                    Pinjaman Anda sudah disetujui oleh bagian <b>Finance</b>,
                    saat ini menunggu persetujuan <b>Head Finance</b>.
                </div>
            @elseif($loan && $loan->status === 'approved_head')
                <h3 class="mb-3">Tagihan Pinjaman Anda</h3>
                <div class="table-responsive">
                    <table class="table table-bordered" id="table">
                        <thead class="table-light">
                            <tr>
                                <th>No Cicilan</th>
                                <th>Jumlah</th>
                                <th>Jatuh Tempo</th>
                                <th>Tanggal Pembayaran</th>
                                <th>Status</th>
                                <th>Upload Bukti Pembayaran</th>
                                <th>Nota Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($installments as $item)
                                <tr>
                                    <td>{{ $item->installment_number }}</td>
                                    <td>{{ number_format($item->amount, 0, ',', '.') }}</td>
                                    <td>{{ $item->due_date }}</td>
                                    <td>{{ $item->paid_date }}</td>
                                    <td>
                                        @if ($item->status === 'pending')
                                            <span class="badge bg-danger">Pending</span>
                                        @elseif($item->status === 'waiting_verification')
                                            <span class="badge bg-primary">Menunggu Verifikasi</span>
                                        @elseif($item->status === 'paid')
                                            <span class="badge bg-success">Terbayar</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($loan->status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->status == 'pending')
                                            <form action="{{ route('loan.installment.upload', $item->id) }}" method="POST"
                                                enctype="multipart/form-data">
                                                @csrf
                                                <input type="file" name="bukti_transfer"
                                                    class="form-control form-control-sm mb-1" accept="image/*" required>
                                                <button type="submit" class="btn btn-sm btn-primary">Upload</button>
                                            </form>
                                        @else
                                            <a href="{{ asset('storage/' . $item->bukti_transfer) }}" target="_blank">Lihat
                                                Bukti</a>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->status == 'paid')
                                            <a href="{{ asset($item->kwitansi_pembayaran) }}" target="_blank">Lihat
                                                nota pembayaran</a>
                                        @else
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <h3 class="mb-4">Ajukan Pinjaman</h3>
                <form action="{{ route('profile.loans.store') }}" method="POST">
                    @csrf

                    {{-- Pilih Nominal --}}
                    <div class="form-group mb-3">
                        <label for="amount" class="fw-semibold">Jumlah Pinjaman (maks Rp3.000.000)</label>
                        <div class="d-flex gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-outline-primary btn-amount"
                                data-value="500000">Rp500.000</button>
                            <button type="button" class="btn btn-outline-primary btn-amount"
                                data-value="750000">Rp750.000</button>
                            <button type="button" class="btn btn-outline-primary btn-amount"
                                data-value="1000000">Rp1.000.000</button>
                            <button type="button" class="btn btn-outline-primary btn-amount"
                                data-value="1500000">Rp1.500.000</button>
                            <button type="button" class="btn btn-outline-primary btn-amount"
                                data-value="2000000">Rp2.000.000</button>
                            <button type="button" class="btn btn-outline-primary btn-amount"
                                data-value="2500000">Rp2.500.000</button>
                            <button type="button" class="btn btn-outline-primary btn-amount"
                                data-value="3000000">Rp3.000.000</button>
                        </div>
                        <input type="number" name="amount" id="amount" class="form-control" max="3000000" required
                            placeholder="Masukkan nominal lain">
                        <small class="text-muted">Masukkan nominal sesuai kebutuhan, maksimal Rp3.000.000.</small>
                    </div>

                    {{-- Tenor dengan Slider --}}
                    <div class="form-group mb-3">
                        <label for="tenor" class="fw-semibold">Tenor Pinjaman</label>
                        <input type="range" class="form-range" min="2" max="6" step="1" id="tenor"
                            name="tenor_months" value="2">
                        <p class="mb-0">Tenor: <span id="tenorValue" class="fw-bold">2</span> bulan</p>
                    </div>

                    {{-- Estimasi Bunga --}}
                    <div class="form-group mb-3">
                        <label class="fw-semibold">Simulasi Pinjaman</label>
                        <div id="interestInfo" class="mb-2 alert alert-info">
                            Rp0
                        </div>

                        {{-- Tabel simulasi --}}
                        <table class="table table-bordered table-sm d-none" id="simulationTable">
                            <thead class="table-light">
                                <tr>
                                    <th>Bulan</th>
                                    <th>Pokok</th>
                                    <th>Bunga</th>
                                    <th>Total Cicilan</th>
                                </tr>
                            </thead>
                            <tbody id="simulationBody"></tbody>
                            <tfoot class="table-secondary">
                                <tr>
                                    <th colspan="3">Total Bayar</th>
                                    <th id="totalPayment">Rp0</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    {{-- Keterangan --}}
                    <div class="form-group mb-3">
                        <label for="description" class="fw-semibold">Keterangan (opsional)</label>
                        <textarea name="description" id="description" rows="3" class="form-control"></textarea>
                    </div>

                    <button type="submit" class="btn btn-success w-100 py-2 fw-bold">Ajukan Pinjaman</button>
                </form>


                <h3 class="mb-4">History Pinjaman</h3>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th style="width: 60px;"></th>
                                <th>Loan ID</th>
                                <th>Deskripsi</th>
                                <th>Total Pinjaman</th>
                                <th>Tenor (Bulan)</th>
                                <th>Status</th>
                                <th>Final Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($userLoans as $loan)
                                <!-- Row utama loan -->
                                <tr data-bs-toggle="collapse" data-bs-target="#loan-{{ $loan->id }}"
                                    aria-expanded="false" style="cursor:pointer;">
                                    <td class="text-center">
                                        <i class="bi bi-chevron-down"></i>
                                    </td>
                                    <td>{{ $loan->id }}</td>
                                    <td>{{ $loan->description }}</td>
                                    <td>Rp {{ number_format($loan->amount, 0, ',', '.') }}</td>
                                    <td>{{ $loan->tenor_months }}</td>
                                    <td>
                                        <span class="badge bg-{{ $loan->status == 'complete' ? 'success' : 'warning' }}">
                                            {{ ucfirst($loan->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-success">{{ $loan->final_score ?? 0 }}</span>
                                    </td>
                                </tr>

                                <!-- Row cicilan (collapse) -->
                                <tr id="loan-{{ $loan->id }}" class="collapse bg-light">
                                    <td colspan="10">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-striped mb-0 border">
                                                <thead class="table-secondary">
                                                    <tr>
                                                        <th>Installment #</th>
                                                        <th>Bukti Pembayaran</th>
                                                        <th>Nota Pembayaran</th>
                                                        <th>Jumlah Cicilan</th>
                                                        <th>Jatuh Tempo</th>
                                                        <th>Tanggal Bayar</th>
                                                        <th>Status</th>
                                                        <th>Score</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($loan->installments as $inst)
                                                        <tr>
                                                            <td>{{ $inst->installment_number }}</td>
                                                            <td><a href="{{ asset('storage/' . $inst->bukti_pembayaran) }}"
                                                                    target="_blank"><i
                                                                        class="bi bi-file-earmark-check"></i>Lihat</a>
                                                            </td>
                                                            <td><a href="{{ asset('storage/' . $inst->kwitansi_pembayaran) }}"
                                                                    target="_blank"><i
                                                                        class="bi bi-file-earmark-check-fill"></i>Lihat</a>
                                                            </td>
                                                            <td>Rp {{ number_format($inst->amount, 0, ',', '.') }}</td>
                                                            <td>{{ \Carbon\Carbon::parse($inst->due_date)->format('d M Y') }}
                                                            </td>
                                                            <td>
                                                                {{ $inst->paid_date ? \Carbon\Carbon::parse($inst->paid_date)->format('d M Y') : '-' }}
                                                            </td>
                                                            <td>
                                                                <span
                                                                    class="badge bg-{{ $inst->status == 'paid' ? 'success' : 'danger' }}">
                                                                    {{ ucfirst($inst->status) }}
                                                                </span>
                                                            </td>
                                                            <td>{{ $inst->score ?? 0 }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

    <!-- Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        const amountInput = document.getElementById('amount');
        const tenorInput = document.getElementById('tenor');
        const tenorValue = document.getElementById('tenorValue');
        const interestInfo = document.getElementById('interestInfo');
        const simulationTable = document.getElementById('simulationTable');
        const simulationBody = document.getElementById('simulationBody');
        const totalPaymentCell = document.getElementById('totalPayment');
        const btnAmounts = document.querySelectorAll('.btn-amount');

        // Format rupiah
        const formatRupiah = (number) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR'
            }).format(number);
        };

        // Pilihan cepat nominal
        btnAmounts.forEach(btn => {
            btn.addEventListener('click', function() {
                amountInput.value = this.dataset.value;
                calculateInterest();
            });
        });

        // Update tenor slider
        tenorInput.addEventListener('input', function() {
            tenorValue.textContent = this.value;
            calculateInterest();
        });

        // Hitung bunga & buat tabel simulasi
        function calculateInterest() {
            let amount = parseInt(amountInput.value) || 0;
            const tenor = parseInt(tenorInput.value);

            if (amount > 3000000) {
                amount = 3000000;
                amountInput.value = 3000000;
            }

            if (amount > 0) {
                let monthlyRate = 0.0295; // 2.95% per bulan
                let monthlyInterest = Math.round(amount * monthlyRate);
                let principalPerMonth = Math.round(amount / tenor);

                let totalPayment = 0;
                simulationBody.innerHTML = "";

                for (let i = 1; i <= tenor; i++) {
                    let monthlyPayment = principalPerMonth + monthlyInterest;
                    totalPayment += monthlyPayment;

                    simulationBody.innerHTML += `
                    <tr>
                        <td>Bulan ${i}</td>
                        <td>${formatRupiah(principalPerMonth)}</td>
                        <td>${formatRupiah(monthlyInterest)}</td>
                        <td><b>${formatRupiah(monthlyPayment)}</b></td>
                    </tr>
                `;
                }

                totalPaymentCell.textContent = formatRupiah(totalPayment);
                simulationTable.classList.remove("d-none");

                interestInfo.innerHTML = `
                <b>Cicilan per bulan:</b> ${formatRupiah(principalPerMonth + monthlyInterest)} <br>
                <b>Total bayar:</b> ${formatRupiah(totalPayment)}
            `;
            } else {
                interestInfo.textContent = "Rp0";
                simulationTable.classList.add("d-none");
            }
        }

        // Auto calculate saat load pertama
        amountInput.addEventListener('input', calculateInterest);
        window.addEventListener('DOMContentLoaded', calculateInterest);
    </script>
@endpush

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@endpush
