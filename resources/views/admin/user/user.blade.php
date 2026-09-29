@extends('layouts.layout')
@section('title', 'User')
@section('content')
<div class="content-wrapper">

    <!-- HEADER -->
    <section class="content-header">
        <div class="container-fluid">
            <h4 class="mb-1 font-weight-bold">Data User</h4>
            <p class="text-muted">Kelola data pengguna sistem</p>
        </div>
    </section>

    <!-- CONTENT -->
    <section class="content">
        <div class="container-fluid">

            <!-- INFO BOX -->
            <div class="row mb-3">

                <!-- Total User -->
                <div class="col-md-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body d-flex align-items-center">
                            <div class="mr-3 text-primary">
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 text-muted">Total User</h6>
                                <h3 class="mb-0">{{ $users->count() }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Admin -->
                <div class="col-md-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body d-flex align-items-center">
                            <div class="mr-3 text-danger">
                                <i class="fas fa-user-shield fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 text-muted">Total Admin</h6>
                                <h3 class="mb-0">
                                    {{ $users->filter(fn($u) => $u->roles->contains('name','admin'))->count() }}
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Owner -->
                <div class="col-md-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body d-flex align-items-center">
                            <div class="mr-3 text-success">
                                <i class="fas fa-user-tie fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 text-muted">Total Owner</h6>
                                <h3 class="mb-0">
                                    {{ $users->filter(fn($u) => $u->roles->contains('name','owner'))->count() }}
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- TABLE -->
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h6 class="mb-0 font-weight-bold">Daftar User</h6>

                    @role('admin')
                    <button class="btn btn-primary btn-sm ml-auto" data-toggle="modal" data-target="#modalTambah">
                        <i class="fas fa-plus"></i> Tambah User
                    </button>
                    @endrole
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead class="text-center">
                                <tr>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th width="12%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>

                                    <td>
                                        @foreach ($user->roles as $role)
                                            <span class="badge badge-info">{{ ucfirst($role->name) }}</span>
                                        @endforeach
                                    </td>

                                    <td class="text-center">
                                        @if ($user->status == 'active')
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-secondary">Non-Aktif</span>
                                        @endif
                                    </td>

                                    <td class="text-center">

                                        <!-- BUTTON EDIT -->
                                        <button class="btn btn-sm btn-warning"
                                            data-toggle="modal"
                                            data-target="#modalEdit{{ $user->id }}">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>

                                        @role('admin')
                                        <form action="{{ route('user.destroy', $user->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Hapus user ini?')" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                        @endrole

                                    </td>
                                </tr>

                                <!-- MODAL EDIT -->
                                <div class="modal fade" id="modalEdit{{ $user->id }}">
                                    <div class="modal-dialog">
                                        <div class="modal-content">

                                            <form action="{{ route('user.update', $user->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')

                                                <div class="modal-header">
                                                    <h5>Edit User</h5>
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>

                                                <div class="modal-body">

                                                    <div class="form-group">
                                                        <label>Nama</label>
                                                        <input type="text" name="username"
                                                            class="form-control"
                                                            value="{{ $user->name }}" required>
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Email</label>
                                                        <input type="email" name="email"
                                                            class="form-control"
                                                            value="{{ $user->email }}" required>
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Password (Kosongkan jika tidak diubah)</label>
                                                        <input type="password" name="password" class="form-control">
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Role</label>
                                                        <select name="roles" class="form-control">
                                                            @foreach($roles as $r)
                                                            <option value="{{ $r }}"
                                                                {{ $user->roles->contains('name',$r) ? 'selected' : '' }}>
                                                                {{ ucfirst($r) }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Status</label>
                                                        <select name="status" class="form-control">
                                                            <option value="active" {{ $user->status=='active'?'selected':'' }}>Active</option>
                                                            <option value="inactive" {{ $user->status=='inactive'?'selected':'' }}>Inactive</option>
                                                        </select>
                                                    </div>

                                                </div>

                                                <div class="modal-footer">
                                                    <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                    <button class="btn btn-success">Update</button>
                                                </div>

                                            </form>

                                        </div>
                                    </div>
                                </div>

                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        Data user tidak tersedia
                                    </td>
                                </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('user.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5>Tambah User</h5>
                    <button class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Role</label>
                        <select name="roles" class="form-control" required>
                            <option value="">-- Pilih Role --</option>
                            @foreach($roles as $r)
                                <option value="{{ $r }}">{{ ucfirst($r) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button class="btn btn-primary">Simpan</button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
