@extends('layouts.master-admin')
@section('title', 'Approval')

@section('content')
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center rounded-top-4">
                        <h4 class="mb-0">📊 Dashboard Loan</h4>
                        <span class="small">Total Loans: {{ $listLoan->count() }}</span>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="loanTable" class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>User</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Tenor (Months)</th>
                                        <th>Cicilan</th>
                                        <th>Start Date</th>
                                        <th>Due Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($listLoan as $loan)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $loan->user->name ?? 'N/A' }}</td>
                                            <td>Rp {{ number_format($loan->amount, 0, ',', '.') }}</td>

                                            {{-- Status dengan badge --}}
                                            <td>
                                                @if ($loan->status === 'approved_head')
                                                    <span class="badge bg-success">Pinjaman Disetujui</span>
                                                @elseif($loan->status === 'approved_finance')
                                                    <span class="badge bg-primary">Approved Finance</span>
                                                @elseif($loan->status === 'rejected')
                                                    <span class="badge bg-danger">Rejected</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ ucfirst($loan->status) }}</span>
                                                @endif
                                            </td>

                                            <td>{{ $loan->tenor_months }}</td>
                                            <td>
                                                @php
                                                    $totalTenor = $loan->tenor_months;
                                                    $currentInstallment = $loan->installments()->whereNotNull('paid_date')->count();
                                                @endphp
                                                {{ $currentInstallment }} / {{ $totalTenor }}
                                            </td>

                                            <td>{{ $loan->start_date ? \Carbon\Carbon::parse($loan->start_date)->format('d-m-Y') : '-' }}</td>
                                            <td>{{ $loan->due_date ? \Carbon\Carbon::parse($loan->due_date)->format('d-m-Y') : '-' }}</td>

                                            <td>
                                                @if ($loan->status === 'approved_head')
                                                    <a href="{{ route('admin.loan.dashboard.detail', $loan->id) }}" class="btn btn-sm btn-outline-primary">
                                                        Detail
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-muted">No loans found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer text-muted small text-end">
                        Updated: {{ now()->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- DataTables JS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#loanTable').DataTable({
                "order": [[0, "asc"]],
                "pageLength": 5,
            });
        });
    </script>
@endpush
