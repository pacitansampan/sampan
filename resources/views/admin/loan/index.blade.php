@extends('layouts.master-admin')
@section('title', 'Approval')

@section('content')
    <div class="container my-5">
        <h2 class="mb-4">Approval Loans</h2>
        <div class="row">
            @forelse($loan as $item)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <span>Loan ID: {{ $item->id }}</span>
                            <span
                                class="badge 
                        @if ($item->status == 'pending') bg-warning text-dark
                        @elseif($item->status == 'approved_finance') bg-success
                        @elseif($item->status == 'rejected') bg-danger @endif">{{ ucfirst($item->status) }}</span>
                        </div>
                        <div class="card-body">
                            <div class="mb-2"><strong>User:</strong> {{ $item->user->name ?? 'N/A' }}</div>
                            <div class="mb-2"><strong>Amount:</strong> Rp {{ number_format($item->amount, 0, ',', '.') }}
                            </div>
                            <div class="mb-2"><strong>Tenor:</strong> {{ $item->tenor_months }} bulan</div>
                            <div class="mb-2"><strong>Description:</strong> {{ $item->description }}</div>

                            @if ($item->status == 'pending')
                                <div class="d-flex justify-content-between mt-3">
                                    <form action="{{ route('admin.loan.approve.finance', $item->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-success btn-sm">Approve</button>
                                    </form>
                                    <form action="{{ route('admin.loan.reject.finance', $item->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-danger btn-sm">Reject</button>
                                    </form>
                                </div>
                            @endif

                            @if ($item->status == 'approved_finance')
							 <div class="d-flex justify-content-between mt-3">
                                <form action="{{ route('admin.loan.approve.head', $item->id) }}" method="POST">
                                    @csrf
									{{ $item->user->name ?? 'N/A' }}
                                    <button class="btn btn-success btn-sm">Approve</button>
                                </form>
                                <form action="{{ route('admin.loan.reject.head', $item->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-danger btn-sm">Reject</button>
                                </form>
							 </div>
                            @endif

                            <button class="btn btn-outline-primary btn-sm mt-3" data-bs-toggle="collapse"
                                data-bs-target="#simulation{{ $item->id }}">
                                Simulasi Cicilan
                            </button>

                            <!-- Simulasi Cicilan -->
                            <div class="collapse mt-3" id="simulation{{ $item->id }}">
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Bulan</th>
                                            <th>Pokok</th>
                                            <th>Bunga</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody id="simulationBody{{ $item->id }}"></tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="3">Total Bayar</th>
                                            <th id="totalPayment{{ $item->id }}"></th>
                                        </tr>
                                    </tfoot>
                                </table>
                                <div id="interestInfo{{ $item->id }}"></div>
                            </div>
                        </div>
                        <div class="card-footer text-muted">
                            Created: {{ $item->created_at->format('d M Y H:i') }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">No loans to approve.</div>
                </div>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function formatRupiah(number) {
            return 'Rp ' + number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        document.addEventListener('DOMContentLoaded', function() {
            @foreach ($loan as $item)
                (function() {
                    let amount = {{ $item->amount }};
                    let tenor = {{ $item->tenor_months }};
                    let simulationBody = document.getElementById('simulationBody{{ $item->id }}');
                    let totalPaymentCell = document.getElementById('totalPayment{{ $item->id }}');
                    let interestInfo = document.getElementById('interestInfo{{ $item->id }}');

                    if (amount > 0) {
                        let monthlyRate = 0.0295;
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
                        interestInfo.innerHTML = `
                <b>Cicilan per bulan:</b> ${formatRupiah(principalPerMonth + monthlyInterest)} <br>
                <b>Total bayar:</b> ${formatRupiah(totalPayment)}
            `;
                    }
                })();
            @endforeach
        });
    </script>
@endpush
