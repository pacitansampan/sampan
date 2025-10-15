@extends('layouts.master-admin')
@section('title', 'Role Management')

@section('content')

    @push('styles')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @endpush
    <div class="container mt-4">
        {{-- Alert Success & Error --}}
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>Holy guacamole!</strong> You should check in on some of those fields below.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Yeah!</strong> {{ session('success') }}.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Oops!</strong> {{ session('error') }}.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- ================= ROLE MANAGEMENT ================= --}}
        <div class="card shadow-lg rounded-3">
            <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <h4 class="mb-0">Role Management</h4>
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addRoleModal">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Role
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="text-start">Nama Role</th>
                                <th>Permission</th>
                                <th>User</th>
                                <th width="250" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($roles as $role)
                                <tr>
                                    <td class="fw-semibold text-start">{{ ucfirst($role->name) }}</td>
                                    <td>
                                        @if ($role->permissions->count())
                                            @foreach ($role->permissions as $permission)
                                                <span class="badge bg-info text-dark me-1 mb-1">
                                                    {{ ucfirst($permission->name) }}
                                                </span>
                                            @endforeach
                                        @else
                                            <span class="text-muted fst-italic">Tidak ada permission</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($role->users->count())
                                            @foreach ($role->users as $user)
                                                <div class="d-flex align-items-center mb-1">
                                                    <span class="badge bg-success text-white">
                                                        {{ ucfirst($user->name) }}
                                                        <form
                                                            action="{{ route('admin.role.removeUser', ['role' => $role->id, 'user' => $user->id]) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger"
                                                                onclick="return confirm('Yakin ingin menghapus user {{ $user->name }} dari role ini?')"
                                                                title="Hapus user dari role">
                                                                <i class="bi bi-x-circle"></i>
                                                            </button>
                                                        </form>
                                                    </span>
                                                </div>
                                            @endforeach
                                        @else
                                            <span class="text-muted fst-italic">Tidak ada user</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        {{-- Edit Role --}}
                                        <button class="btn btn-sm btn-primary me-1" data-bs-toggle="modal"
                                            data-bs-target="#editRoleModal{{ $role->id }}">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </button>

                                        {{-- Delete Role --}}
                                        <form action="{{ route('admin.role.destroy', $role) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Yakin ingin menghapus role ini?')">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>

                                        {{-- Edit Permission for Role --}}
                                        <button class="btn btn-sm btn-warning me-1" data-bs-toggle="modal"
                                            data-bs-target="#editRolePermissionModal{{ $role->id }}">
                                            <i class="bi bi-shield-lock"></i> Permission
                                        </button>

                                        {{-- Assign Role to User --}}
                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal"
                                            data-bs-target="#AssignRole{{ $role->id }}">
                                            <i class="bi bi-person-plus"></i> Assign User
                                        </button>
                                    </td>
                                </tr>

                                {{-- MODAL EDIT ROLE --}}
                                <div class="modal fade" id="editRoleModal{{ $role->id }}" tabindex="-1"
                                    aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">
                                            <form action="{{ route('admin.role.update', $role) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header bg-primary text-white">
                                                    <h5 class="modal-title">Edit Role & Users</h5>
                                                    <button type="button" class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    {{-- Input Nama Role --}}
                                                    <div class="mb-3">
                                                        <label class="form-label">Nama Role</label>
                                                        <input type="text" name="name" value="{{ $role->name }}"
                                                            class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-success">Edit</button>
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Batal</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Assign Role Modal -->
                                <div class="modal fade" id="AssignRole{{ $role->id }}" tabindex="-1"
                                    aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">
                                            <form action="{{ route('admin.role.addUser', $role->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-header bg-info text-white">
                                                    <h5 class="modal-title">Assign Role: {{ ucfirst($role->name) }}</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Select Users</label>
                                                        <select name="users[]" class="form-select" multiple required>
                                                            @foreach ($users as $user)
                                                                <option value="{{ $user->id }}"
                                                                    @if ($role->users->contains($user->id)) disabled @endif>
                                                                    {{ $user->name }} ({{ $user->email }})
                                                                </option>
                                                            @endforeach

                                                        </select>

                                                        </select>

                                                        <div class="form-text">Gunakan Ctrl/Cmd untuk memilih multiple
                                                            users
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary">Assign Role</button>
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                {{-- MODAL EDIT PERMISSIONS (ASSIGN PERMISSIONS TO ROLE) --}}
                                <div class="modal fade" id="editRolePermissionModal{{ $role->id }}" tabindex="-1"
                                    aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content">
                                            <form action="{{ route('admin.role.updatePermission', $role) }}"
                                                method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header bg-warning text-white">
                                                    <h5 class="modal-title">Edit Permission - {{ ucfirst($role->name) }}
                                                    </h5>
                                                    <button type="button" class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        @foreach ($permissions as $permission)
                                                            <div class="col-md-6 mb-2">
                                                                <div class="form-check form-switch">
                                                                    <input type="checkbox" class="form-check-input"
                                                                        id="perm{{ $role->id }}-{{ $permission->id }}"
                                                                        name="permissions[]"
                                                                        value="{{ $permission->name }}"
                                                                        {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                                                    <label class="form-check-label fw-semibold"
                                                                        for="perm{{ $role->id }}-{{ $permission->id }}">
                                                                        {{ ucfirst($permission->name) }}
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-warning">Simpan
                                                        Perubahan</button>
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Batal</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Belum ada role.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- MODAL ADD ROLE --}}
        <div class="modal fade" id="addRoleModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="{{ route('admin.role.store') }}" method="POST">
                        @csrf
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title">Tambah Role Baru</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <label for="roleName" class="form-label fw-semibold">Nama Role</label>
                            <input type="text" id="roleName" name="name" class="form-control"
                                placeholder="Masukkan nama role" required>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success">Simpan</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ================= PERMISSION MANAGEMENT ================= --}}
        <div class="card shadow-lg rounded-3 mt-4">
            <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <h4 class="mb-0">Permission Management</h4>
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addPermissionModal">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Permission
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="PermissionTable">
                        <thead class="table-light">
                            <tr>
                                <th class="text-start">Nama Permission</th>
                                <th class="text-center">List Roles</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($permissions as $permission)
                                <tr>
                                    <td class="fw-semibold text-start">{{ ucfirst($permission->name) }}</td>
                                    <td class="text-center">
                                        @if ($permission->roles->count())
                                            @foreach ($permission->roles as $role)
                                                <span class="badge bg-info text-dark me-1 mb-1">
                                                    {{ ucfirst($role->name) }}
                                                </span>
                                            @endforeach
                                        @else
                                            <span class="text-muted fst-italic">Tidak ada role</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-1">
                                            {{-- Edit Permission --}}
                                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#editPermissionNameModal{{ $permission->id }}">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </button>

                                            {{-- Delete Permission --}}
                                            <form action="{{ route('admin.role.permission.destroy', $permission) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Yakin ingin menghapus permission ini?')">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>

                                            {{-- assign role to permission --}}
                                            <button class="btn btn-sm btn-success" data-bs-toggle="modal"
                                                data-bs-target="#assignRoleModal{{ $permission->id }}">
                                                <i class="bi bi-person-plus"></i> Assign to Role
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                {{-- MODAL EDIT PERMISSION NAME --}}
                                <div class="modal fade" id="editPermissionNameModal{{ $permission->id }}" tabindex="-1"
                                    aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <form action="{{ route('admin.role.permission.update', $permission) }}"
                                                method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header bg-primary text-white">
                                                    <h5 class="modal-title">Edit Permission</h5>
                                                    <button type="button" class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <label for="permissionName{{ $permission->id }}"
                                                        class="form-label fw-semibold">Nama Permission</label>
                                                    <input type="text" id="permissionName{{ $permission->id }}"
                                                        name="name" value="{{ $permission->name }}"
                                                        class="form-control" required>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary">Simpan
                                                        Perubahan</button>
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Batal</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Assign Role -->
                                <div class="modal fade" id="assignRoleModal{{ $permission->id }}" tabindex="-1"
                                    aria-labelledby="assignRoleModalLabel{{ $permission->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <form
                                                action="{{ route('admin.role.permission.assignRole', $permission->id) }}"
                                                method="POST">
                                                @csrf
                                                <div class="modal-header bg-primary text-white">
                                                    <h5 class="modal-title"
                                                        id="assignRoleModalLabel{{ $permission->id }}">
                                                        Assign Roles to "{{ ucfirst($permission->name) }}"
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="list-group">
                                                        @foreach ($roles as $role)
                                                            <label
                                                                class="list-group-item d-flex justify-content-between align-items-center">
                                                                <span>{{ ucfirst($role->name) }}</span>
                                                                <div class="form-check form-switch m-0">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        name="roles[]" value="{{ $role->id }}"
                                                                        {{ $permission->roles->contains($role->id) ? 'checked' : '' }}>
                                                                </div>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">Belum ada permission</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- MODAL ADD PERMISSION --}}
        <div class="modal fade" id="addPermissionModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="{{ route('admin.role.permission.store') }}" method="POST">
                        @csrf
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title">Tambah Permission Baru</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <label for="permissionName" class="form-label fw-semibold">Nama Permission</label>
                            <input type="text" id="permissionName" name="name" class="form-control"
                                placeholder="Masukkan nama permission" required>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success">Simpan</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
        {{-- LIBRARY datatables CDN BOOSTRAP --}}
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
        <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap5.min.js"></script>
        <script>
            $(document).ready(function() {
                // untuk setiap modal assign role
                $('[id^=AssignRole]').each(function() {
                    let modal = $(this);
                    modal.find('.select2').select2({
                        dropdownParent: modal, // penting biar dropdown tampil di dalam modal
                        placeholder: "Pilih user...",
                        allowClear: true,
                        width: '100%'
                    });
                });
            });


            // dataTables
            $('#PermissionTable').DataTable({
                responsive: true,
                autoWidth: false,
                columnDefs: [{
                        targets: [0],
                        className: 'text-center'
                    },
                    {
                        targets: [1],
                        className: 'text-center'
                    },
                    {
                        targets: [2],
                        className: 'text-center'
                    }
                ]
            });
        </script>
    @endpush
@endsection
