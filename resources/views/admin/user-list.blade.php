@extends('layouts.master-admin')

@section('title', 'Daftar Pengguna')
@section('content')
    {{-- session success --}}
    <div class="container">
        @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Yeah!</strong> {{ session('success') }}.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        <div class="card shadow-lg rounded-3">
            <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <h4 class="mb-0">👥 Add User</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.user.create') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Add User</button>
                </form>
            </div>
        </div>
        <div class="card shadow-lg rounded-3 mt-2">
            <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <h4 class="mb-0">👥 Daftar Pengguna</h4>
            </div>
            <div class="card-body">
                <div class="content-box container">
                    <table id="user-table" class="table table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Reset Password</th>
                                <th style="width: 150px">Role</th>
                                <th style="width: 150px">Status</th>
                                <th>UID</th>
                                <th>Email</th>
                                <th>Alias</th>
                                <th style="width: 150px">Point</th>
                                <th>Skill</th>
                                <th>Group</th>
                                <th>Address</th>
                                <th>Phone</th>
                                <th>Instagram</th>
                                <th>TikTok</th>
                                <th>YouTube</th>
                                <th>Facebook</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    {{-- ketika diklik usernamenya langsung keroute keRoute::get('/users/{user}/iuran', [IuranController::class, 'index'])->name('iuran.index'); --}}
                                    <td>{{ $user->name }}</td>
                                    <td>
                                        <form action="{{ route('admin.resetPassword', $user->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-sm btn-warning btn-sm">Reset
                                                Password</button>
                                        </form>
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.updateRole', $user->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <select name="role" class="form-select" onchange="this.form.submit()"
                                                {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                                @php
                                                    $currentUserRole =
                                                        auth()->user()->getRoleNames()->first() ?? 'penulis';
                                                    $roleHierarchy = ['penulis' => 1, 'admin' => 2, 'super-admin' => 3];
                                                    $currentUserLevel = $roleHierarchy[$currentUserRole] ?? 0;
                                                @endphp

                                                @foreach ($roles as $role)
                                                    @php
                                                        $roleLevel = $roleHierarchy[$role->name] ?? 0;
                                                    @endphp

                                                    @if ($roleLevel <= $currentUserLevel)
                                                        <option value="{{ $role->name }}"
                                                            {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                                            {{ ucfirst($role->name) }}
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </form>
                                    </td>

                                    {{-- buat dropdown status in active or inactive send to database --}}
                                    <td>
                                        <form action="{{ route('admin.updateStatus', $user->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <select name="status" class="form-select" onchange="this.form.submit()">
                                                <option value="active" {{ $user->status == 'active' ? 'selected' : '' }}>
                                                    Active</option>
                                                <option value="inactive"
                                                    {{ $user->status == 'inactive' ? 'selected' : '' }}>Inactive
                                                </option>
                                            </select>
                                        </form>
                                    </td>
                                    <td>{{ $user->uid }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->alias }}</td>

                                    {{-- sama poin juuga akan bertambah dan berkurang + - --}}
                                    <td>
                                        <form action="{{ route('admin.updatePoint', $user->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="number" name="points" value="{{ $user->points }}" step="10"
                                                class="form-control" onchange="this.form.submit()">
                                        </form>
                                    </td>
                                    <td>{{ $user->skill }}</td>
                                    <td>{{ $user->group }}</td>
                                    <td>{{ $user->address }}</td>
                                    <td>{{ $user->phone }}</td>
                                    <td>{{ $user->instagram }}</td>
                                    <td>{{ $user->tiktok }}</td>
                                    <td>{{ $user->youtube }}</td>
                                    <td>{{ $user->facebook }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
        <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
        <script>
            // responsive scroll  x dan y jangan terpotong kolomnya no wrap

            $(document).ready(function() {
                $('#user-table').DataTable({
                    scrollX: true,
                    scrollY: '50vh',
                    scrollCollapse: true
                });
            });
        </script>
    @endpush
@endsection
