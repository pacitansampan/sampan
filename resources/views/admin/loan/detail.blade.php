@extends('layouts.master-admin')
@section('title', 'Approval')

@section('content')
    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold">📑 Detail Loan</h3>
                    <a href="{{ route('admin.loan.dashboard.index') }}" class="btn btn-sm btn-outline-secondary">
                        ⬅ Kembali
                    </a>
                </div>

                <!-- Loan Info Card -->
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-body">
                        <div class="row">
                            <!-- Kiri -->
                            <div class="col-md-6 mb-3">
                                <p><strong>User:</strong> {{ $loan->user->name ?? 'N/A' }}</p>
                                <p><strong>Jumlah Pinjaman:</strong> Rp {{ number_format($loan->amount, 0, ',', '.') }}</p>
                                <p><strong>Total Pengembalian:</strong> Rp
                                    {{ number_format($totalPengembalian, 0, ',', '.') }}</p>
                                <p><strong>Sudah Dibayar:</strong> Rp {{ number_format($totalTerbayar, 0, ',', '.') }}</p>
                                <p><strong>Sisa:</strong> Rp {{ number_format($sisa, 0, ',', '.') }}</p>
                                @if ($sisa == 0)
                                    <form action="{{ route('admin.loan.installment.complete', $loan->id) }}"
                                        method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Selesaikan Angsuran ini</button>
                                    </form>
                                @endif

                            </div>

                            <!-- Kanan -->
                            <div class="col-md-6 mb-3">
                                <p><strong>Tenor:</strong> {{ $loan->tenor_months }} bulan</p>
                                <p><strong>Periode:</strong>
                                    {{ $loan->start_date ? \Carbon\Carbon::parse($loan->start_date)->format('d-m-Y') : '-' }}
                                    s/d
                                    {{ $loan->due_date ? \Carbon\Carbon::parse($loan->due_date)->format('d-m-Y') : '-' }}
                                </p>
                                <p><strong>Status:</strong>
                                    @if ($loan->status === 'approved_head')
                                        <span class="badge bg-success">Pinjaman Disetujui</span>
                                    @elseif($loan->status === 'approved_finance')
                                        <span class="badge bg-primary">Approved Finance</span>
                                    @elseif($loan->status === 'Rejected')
                                        <span class="badge bg-danger">Rejected</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($loan->status) }}</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Installments Table -->
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-light fw-bold">
                        Detail Cicilan
                    </div>
                    <div class="card-body p-2">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Cicilan Ke</th>
                                        <th>Jumlah</th>
                                        <th>Jatuh Tempo</th>
                                        <th>Tanggal Bayar</th>
                                        <th>Status</th>
                                        <th>Bukti Pembayaran</th>
                                        <th>Nota Pembayaran</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($loan->installments as $installment)
                                        <tr>
                                            <td>{{ $installment->installment_number }}</td>
                                            <td>Rp {{ number_format($installment->amount, 0, ',', '.') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($installment->due_date)->format('d-m-Y') }}</td>
                                            <td>{{ $installment->paid_date ? \Carbon\Carbon::parse($installment->paid_date)->format('d-m-Y') : '-' }}
                                            </td>
                                            <td>
                                                @if ($installment->status === 'paid')
                                                    <span class="badge bg-success">Lunas</span>
                                                @elseif($installment->status === 'pending')
                                                    <span class="badge bg-danger text-dark">Belum Dibayar</span>
                                                @elseif ($installment->status === 'waiting_verification')
                                                    <span class="badge bg-warning text-dark">Menunggu Persetujuan</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($installment->bukti_transfer)
                                                    <a href="{{ asset('storage/' . $installment->bukti_transfer) }}"
                                                        target="_blank" class="btn btn-sm btn-outline-primary">
                                                        Lihat Bukti
                                                    </a>
                                                    {{-- optional: tampilkan thumbnail kecil --}}
                                                    <br>
                                                    <img src="{{ asset('storage/' . $installment->bukti_transfer) }}"
                                                        alt="Bukti Transfer" width="80" class="mt-2 rounded shadow-sm">
                                                @else
                                                    <span class="text-muted">Belum terbayar</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($installment->kwitansi_pembayaran)
                                                    <a href="{{ asset($installment->kwitansi_pembayaran) }}"
                                                        target="_blank" class="btn btn-sm btn-outline-primary">
                                                        Lihat Bukti
                                                    </a>
                                                @else
                                                    <span class="text-muted">Belum terbayar</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($installment->status === 'waiting_verification')
                                                    <form
                                                        action="{{ route('admin.loan.installment.approve', $installment->id) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit"
                                                            class="btn btn-sm btn-success">Approve</button>
                                                    </form>
                                                    <form
                                                        action="{{ route('admin.loan.installment.reject', $installment->id) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-danger">Reject</button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">Belum ada cicilan</td>
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
