@extends('admin.layout')

@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body position-relative">
                <button type="button" class="btn btn-gradient-info btn-fw float-end" data-bs-toggle="modal"
                    data-bs-target="#modalSupllier"><b>(+)</b> Tambah Supplier</button>
                <h4>Data Vendor</h4>
                <div class="modal fade" id="modalSupllier" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">

                            <form action="{{ route('admin.suppliers.store') }}" method="POST">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title">Tambah Supplier </h5>
                                    <button type="button" class="close" data-bs-dismiss="modal">X</button>
                                </div>

                                <div class="modal-body">

                                    <label>Nama Supplier</label>
                                    <input type="text" name="nama_supplier" class="form-control" required>

                                    <br>

                                    <label>Alamat Perusahaan</label>
                                    <input type="text" name="alamat" class="form-control" required>

                                    <br>

                                    <label>No. Telpon</label>
                                    <input type="number" name="telp" class="form-control">

                                </div>

                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-gradient-success btn-fw">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <br>
                {{-- 
                @if (session('success'))
                    <div class="alert alert-success mt-2">
                        {{ session('success') }}
                    </div>
                @endif --}}

                {{-- @if (session('success'))
                    <script>
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: "{{ session('success') }}",
                            timer: 2000,
                            showConfirmButton: false
                        });
                    </script>
                @endif --}}

                <table class="table table-bordered mt-3">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Telp</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    @foreach ($suppliers as $s)
                        <tbody>
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $s->nama_supplier }}</td>
                                <td>{{ $s->alamat }}</td>
                                <td>{{ $s->telp }}</td>
                                <td>
                                    <button type="button" class="btn btn-gradient-warning btn-rounded  btn-icon-text"
                                        data-bs-toggle="modal" data-bs-target="#modaleditSupplier{{ $s->id }}">
                                        <i class="bi bi-clipboard-minus"></i>
                                        </i>
                                    </button>
                                    <form action="{{ route('admin.suppliers.destroy', $s->id) }}" method="POST"
                                        class="delete-form" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                            class="btn btn-gradient-danger btn-rounded btn-icon-text btn-delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Modal Edit Material -->
                            <div class="modal fade" id="modaleditSupplier{{ $s->id }}" tabindex="-1"
                                aria-labelledby="editSupplierModalLabel{{ $s->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.suppliers.update', $s->id) }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Material</h5>
                                                <button type="button" class="close" data-bs-dismiss="modal">X</button>
                                            </div>

                                            <div class="modal-body">

                                                <label>Nama Supplier</label>
                                                <input type="text" name="nama_supplier" value="{{ $s->nama_supplier }}"
                                                    class="form-control" required>

                                                <br>

                                                <label>Alamat</label>
                                                <input type="text" name="alamat" value="{{ $s->alamat }}"
                                                    class="form-control" required>

                                                <br>

                                                <label>No. Telp</label>
                                                <input type="text" name="telp" value="{{ $s->telp }}"
                                                    class="form-control">

                                                <br>

                                            </div>

                                            <div class="modal-footer">
                                                <button type="submit"
                                                    class="btn btn-gradient-success btn-fw">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </tbody>
                    @endforeach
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
                    text: "Data supplier akan dihapus permanen!",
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
