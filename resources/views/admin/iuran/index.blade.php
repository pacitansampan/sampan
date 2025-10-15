@extends('layouts.master-admin')
@section('title', 'Halaman Iuran')
@section('content')




    <div class="card shadow-lg rounded-3">
        <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
            <h4 class="mb-0">📅 Matrix Iuran Anggota</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.iuran.updateMultiple') }}" method="POST">
                @csrf
                @method('PUT')
    
                <div class="table-responsive" style="overflow-x: auto;">
                    <table class="table table-bordered text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th class="sticky-left text-dark bg-light">User</th>
                                @foreach ($months as $month)
                                    <th>{{ $month->bulan }} {{ $month->tahun }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td class="sticky-left fw-bold">{{ $user->name }}</td>
                                    @foreach ($months as $month)
                                        @php
                                            $iuran = $user->iurans
                                                ->where('bulan', $month->bulan)
                                                ->where('tahun', $month->tahun)
                                                ->first();
                                        @endphp
                                        <td>
                                            @if ($iuran)
                                                @if ($iuran->status_pembayaran == 'sudah bayar')
                                                    <div class="justify-content-center">
                                                        <span class="badge bg-primary">
                                                            <i class="bi bi-check-circle me-1"></i> Sudah Bayar
                                                            <a href="{{ asset($iuran->bukti_pembayaran) }}"
                                                                class="btn btn-sm btn-success" target="_blank">
                                                                <i class="fas fa-download me-1"></i>
                                                            </a>
                                                        </span>
                                                    </div>
                                                    </span>
                                                    {{-- // download file  --}}
                                                @else
                                                    <input type="checkbox" name="status_pembayaran[{{ $iuran->id }}]"
                                                        value="sudah bayar">
                                                @endif
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
    
                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-primary px-4">💾 Simpan Semua</button>
                </div>
            </form>
        </div>
    </div>


@endsection

@push('styles')
    <style>
        /* Sticky User column */
        th.sticky-left,
        td.sticky-left {
            position: sticky;
            left: 0;
            background: #ffffff;
            z-index: 2;
        }

        /* Pastikan header tetap di atas */
        thead th {
            z-index: 3;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.querySelector("form");
            const checkboxes = form.querySelectorAll("input[type='checkbox']");

            form.addEventListener("submit", function(e) {
                const checked = Array.from(checkboxes).filter(cb => cb.checked && !cb.disabled);

                if (checked.length > 5) {
                    e.preventDefault();
                    alert("Maksimal hanya bisa memilih 5 iuran sekaligus.");
                }
            });
        });
    </script>
@endpush
