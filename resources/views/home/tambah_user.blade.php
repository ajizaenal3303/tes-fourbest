@extends('layouts.app')

@section('page_title', 'Tambah Users')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-md-12">
                <h1 class="page-header">
                    <i class="fas fa-procedures"></i> Data Users
                    <small class="text-muted">Manajemen Data Users</small>
                </h1>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active">Data Users</li>
                </ol>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">Daftar Users</h3>
                            <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#tambahUsersModal">
                                <i class="fas fa-plus"></i> Tambah Users
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="usersTable" class="table table-bordered table-striped table-hover">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>Username</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th width="15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $index => $user)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $user->username }}</td>
                                            <td>{{ $user->name }}</td>
                                            <td>{{ $user->email }}</td>
                                            <td>{{ $user->role }}</td>
                                            <td>
                                                <div class="d-flex align-items-center" style="gap: 0.5rem;">
                                                    <a data-toggle="modal" data-target="#editUsersModal"
                                                        class="btn btn-warning btn-sm px-2 edit" title="Edit"
                                                        data-id="{{ $user->id }}"
                                                        data-url="{{ route('tambahuser.show', $user->id) }}"
                                                        data-update-url="{{ route('tambahuser.update', $user->id) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Tambah Users -->
        <div class="modal fade" id="tambahUsersModal" tabindex="-1" role="dialog" aria-labelledby="tambahUsersModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="tambahUsersModalLabel">
                            <i class="fas fa-user-plus"></i> Tambah Data Users Baru
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="formTambahUsers" data-url="{{ route('tambahuser.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="username">Username</label>
                                        <input type="text" class="form-control" id="username" name="username" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Nama Lengkap</label>
                                        <input type="text" class="form-control" id="name" name="name" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="role">Role</label>
                                        <select class="form-control" id="role" name="role" required>
                                            <option value="">Pilih Role</option>
                                            <option value="ADMIN">ADMIN</option>
                                            <option value="KASIR">KASIR</option>
                                            <option value="PERAWAT">PERAWAT</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="password">Password</label>
                                        <input type="password" class="form-control" id="password" name="password" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                <i class="fas fa-times"></i> Batal
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Edit Users -->
        <div class="modal fade" id="editUsersModal" tabindex="-1" role="dialog" aria-labelledby="editPasienModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="editPasienModalLabel">
                            <i class="fas fa-user-edit mr-2"></i>Edit Data Users
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class="text-white">&times;</span>
                        </button>
                    </div>
                    <form id="formEditUsers">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="edit_username" class="font-weight-bold">Username</label>
                                        <input type="text" class="form-control" id="edit_username" name="edit_username"
                                            required>
                                    </div>

                                    <div class="form-group">
                                        <label for="edit_email" class="font-weight-bold">Email</label>
                                        <input type="text" class="form-control" id="edit_email" name="edit_email" required>
                                    </div>

                                    <div class="form-group">
                                        <label class="font-weight-bold d-block">Status</label>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="status" id="status_aktif"
                                                value="1" checked>
                                            <label class="form-check-label" for="status_aktif">Aktif</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="status"
                                                id="status_tidak_aktif" value="0">
                                            <label class="form-check-label" for="status_tidak_aktif">Tidak Aktif</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="edit_name" class="font-weight-bold">Nama Lengkap</label>
                                        <input type="text" class="form-control" id="edit_name" name="edit_name" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="edit_role" class="font-weight-bold">Role</label>
                                        <select class="form-control" id="edit_role" name="edit_role" required>
                                            <option value="ADMIN" selected>ADMIN</option>
                                            <option value="KASIR">KASIR</option>
                                            <option value="PERAWAT">PERAWAT</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                <i class="fas fa-times mr-1"></i> Batal
                            </button>
                            <button type="submit" form="formEditUsers" class="btn btn-primary">
                                <i class="fas fa-save mr-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/tambah_users_script.js') }}"></script>
@endpush