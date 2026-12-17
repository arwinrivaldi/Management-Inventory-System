@extends('admin.layout')

@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Data Pegawai Plant </h4>
                <button type="button" class="btn btn-primary btn-sm float-end" data-bs-toggle="modal"
                    data-bs-target="#exampleModal">Tambah Pegawai</button>
                {{-- Modal Tambah Pegawai --}}
                <div class="modal fade" id="exampleModal" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered  ">
                        <div class="modal-content">

                            <form action="{{ route('admin.users.store') }}" method="POST">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title">Tambah Pegawai(User) </h5>
                                    <button type="button" class="close" data-bs-dismiss="modal">X</button>
                                </div>
                                <div class="modal-body">
                                    <label>Nama</label>
                                    <input type="text" name="name" class="form-control" required>
                                    <br>
                                    <label>Email</label>
                                    <input type="text" name="email" class="form-control" required>
                                    <br>
                                    <label>Password</label>
                                    <input type="text" name="password" class="form-control">
                                    <br>
                                    <label>Role</label>
                                    <select name="role" class="form-select">

                                        <option value="STAFF">Staff</option>
                                        <option value="SUPERVISOR">Kasie</option>
                                        <option value="SUPERVISORPPIC">KasiePPIC</option>
                                        <option value="MANAGER">Manager</option>
                                        <option value="ADMIN">Admin</option>

                                    </select>
                                    <br>
                                    <label>Jabatan</label>
                                    <input type="text" name="jabatan" class="form-control" required>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-gradient-success btn-fw">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Role</th>
                            <th>Jabatan</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $u)
                            <tr>
                                <td>{{ $u->name }}</td>
                                <td>{{ $u->email }}</td>
                                <td> ******* </td>
                                <td>
                                    <span class="badge bg-success">{{ $u->role }}</span>
                                </td>
                                <td> {{ $u->jabatan }} </td>

                                <td>
                                    <button type="button" class="btn btn-gradient-primary btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#exampleEditPegawai{{ $u->id }}">
                                        <i class="bi bi-clipboard-minus"></i>
                                    </button>
                                    <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST"
                                        class="delete-form" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-gradient-danger btn-sm btn-delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            {{-- Modal Edit Pegawai --}}
                            <div class="modal fade" id="exampleEditPegawai{{ $u->id }}" tabindex="-1"
                                aria-labelledby="editPegawailModalLabel{{ $u->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.users.update', $u->id) }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Pegawai</h5>
                                                <button type="button" class="close" data-bs-dismiss="modal">X</button>
                                            </div>

                                            <div class="modal-body">

                                                <label>Nama</label>
                                                <input type="text" name="name" value="{{ $u->name }}"
                                                    class="form-control" required>

                                                <br>

                                                <label>Email</label>
                                                <input type="text" name="email" value="{{ $u->email }}"
                                                    class="form-control" required>


                                                <label>Password</label>
                                                <input type="text" name="password" class="form-control">

                                                <br>

                                                <label>Role</label>
                                                <select name="role" class="form-select" value="{{ $u->role }}">

                                                    <option value="STAFF" {{ $u->role == 'STAFF' ? 'selected' : '' }}>
                                                        Staff
                                                    </option>
                                                    <option value="SUPERVISOR"
                                                        {{ $u->role == 'SUPERVISOR' ? 'selected' : '' }}>
                                                        Kasie
                                                    </option>
                                                    <option value="SUPERVISORPPIC"
                                                        {{ $u->role == 'SUPERVISORPPIC' ? 'selected' : '' }}>
                                                        Kasie PPIC
                                                    </option>
                                                    <option value="MANAGER" {{ $u->role == 'MANAGER' ? 'selected' : '' }}>
                                                        Manager
                                                    </option>
                                                    <option value="ADMIN" {{ $u->role == 'ADMIN' ? 'selected' : '' }}>
                                                        Admin
                                                    </option>

                                                </select>

                                                <br>

                                                <label>Jabatan</label>
                                                <input type="text" name="jabatan"
                                                    value="{{ $u->jabatan }}"class="form-control" required>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="submit"
                                                    class="btn btn-gradient-success btn-fw">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection


<script>
    document.addEventListener("DOMContentLoaded", function() {

        document.querySelectorAll(".btn-delete").forEach(button => {

            button.addEventListener("click", function() {

                let form = this.closest("form");

                Swal.fire({
                    title: "Yakin ingin menghapus?",
                    text: "Data Pegawai akan dihapus permanen!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Ya, hapus!",
                    cancelButtonText: "Batal"
                }).then((result) => {

                    if (result.isConfirmed) {
                        form.submit();
                    }

                });

            });

        });

    });
</script>
