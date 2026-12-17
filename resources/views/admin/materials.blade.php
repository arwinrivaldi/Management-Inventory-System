
@extends('admin.layout')

@section('content')

    {{-- NOTIFIKASI SUKSES --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- NOTIFIKASI VALIDASI --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body position-relative">

                <button type="button"
                    class="btn btn-gradient-info btn-fw float-end"
                    data-bs-toggle="modal"
                    data-bs-target="#modalMaterial">
                    <b>(+)</b> Tambah Material
                </button>

                <h4 class="card-title">Data Material Table</h4>
                <p class="card-description">
                    Tambahkan Material dengan sesuai
                </p>

                {{-- ================================================= --}}
                {{-- MODAL TAMBAH MATERIAL --}}
                {{-- ================================================= --}}

                <div class="modal fade" id="modalMaterial" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">

                            <form action="{{ route('admin.materials.store') }}" method="POST">
                                @csrf

                                <div class="modal-header">
                                    <h5 class="modal-title">Tambah Material</h5>
                                    <button type="button" class="close" data-bs-dismiss="modal">X</button>
                                </div>

                                <div class="modal-body">

                                    <label>No Material</label>
                                    <input type="text" name="no_material"
                                        class="form-control" required>

                                    <br>

                                    <label>Nama Material</label>
                                    <input type="text" name="nama_material"
                                        class="form-control" required>

                                    <br>

                                    <label>Kategori</label>
                                    <input type="text" name="kategori"
                                        class="form-control">

                                    <br>

                                    <label>Lokasi</label>
                                    <input type="text" name="lokasi" list="daftarLokasi" maxlength="255"
                                        value="{{ old('lokasi') }}"
                                        placeholder="Pilih lokasi yang ada atau ketik lokasi baru"
                                        class="form-control">

                                    <br>

                                    {{-- UOM TAMBAH MATERIAL --}}
                                    <label>UOM / Satuan</label>
                                    <select name="satuan" class="form-control" required>
                                        <option value="">-- Pilih Satuan --</option>

                                        @foreach (['KG', 'LITER', 'M3', 'TON', 'PCS', 'UNIT', 'BATANG', 'SAK', 'METER', 'BOX'] as $satuan)
                                            <option value="{{ $satuan }}">
                                                {{ $satuan }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <br>

                                    <label>Minimum Stock</label>
                                    <input type="number" name="minimum_stock"
                                        class="form-control"
                                        step="0.001" min="0" required>

                                </div>

                                <div class="modal-footer">
                                    <button type="submit"
                                        class="btn btn-gradient-success btn-fw">
                                        Simpan
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>

                {{-- Saran lokasi untuk form tambah & edit --}}
                <datalist id="daftarLokasi">
                    @foreach ($daftarLokasi as $lok)
                        <option value="{{ $lok }}"></option>
                    @endforeach
                </datalist>

                @if ($errors->any())
                    <div class="alert alert-danger mt-3">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                {{-- ================================================= --}}
                {{-- TABEL MATERIAL --}}
                {{-- ================================================= --}}

                <div class="table-responsive mt-3">
                    <table class="table table-bordered table-hover align-middle text-nowrap">

                        <thead class="table-light">
                            <tr>
                                <th width="10px">No</th>
                                <th>No Material</th>
                                <th>Nama Material</th>
                                <th>Kategori</th>
                                <th>Lokasi/Tempat</th>
                                <th>Minimum Stock</th>
                                <th>Stock</th>
                                <th>UOM</th>
                                <th width="50px">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($materials as $m)

                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $m->no_material }}</td>
                                    <td>{{ $m->nama_material }}</td>
                                    <td>{{ $m->kategori }}</td>
                                    <td>{{ $m->lokasi }}</td>
                                    <td>{{ $m->minimum_stock }}</td>
                                    <td>{{ $m->stok }}</td>

                                    {{-- UOM DARI MASTER MATERIAL --}}
                                    <td>{{ $m->satuan ?? '-' }}</td>

                                    <td>
                                        <button type="button"
                                            class="btn btn-gradient-warning btn-rounded btn-icon-text"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modaleditMaterial{{ $m->id }}">
                                            <i class="bi bi-clipboard-minus"></i>
                                        </button>

                                        <form action="{{ route('admin.materials.destroy', $m->id) }}"
                                            method="POST"
                                            class="delete-form"
                                            style="display:inline-block;">

                                            @csrf
                                            @method('DELETE')

                                            <button type="button"
                                                class="btn btn-gradient-danger btn-rounded btn-icon-text btn-delete">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">
                                        Belum ada data material.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- ================================================= --}}
                {{-- MODAL EDIT MATERIAL --}}
                {{-- Diletakkan di luar tbody --}}
                {{-- ================================================= --}}

                @foreach ($materials as $m)

                    <div class="modal fade"
                        id="modaleditMaterial{{ $m->id }}"
                        tabindex="-1"
                        aria-labelledby="editMaterialModalLabel{{ $m->id }}"
                        aria-hidden="true">

                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">

                                <form action="{{ route('admin.materials.update', $m->id) }}"
                                    method="POST">

                                    @csrf
                                    @method('PUT')

                                    <div class="modal-header">
                                        <h5 class="modal-title">
                                            Edit Material
                                        </h5>

                                        <button type="button"
                                            class="close"
                                            data-bs-dismiss="modal">
                                            X
                                        </button>
                                    </div>

                                    <div class="modal-body">

                                        <label>No Material</label>
                                        <input type="text"
                                            name="no_material"
                                            value="{{ $m->no_material }}"
                                            class="form-control"
                                            required>

                                        <br>

                                        <label>Nama Material</label>
                                        <input type="text"
                                            name="nama_material"
                                            value="{{ $m->nama_material }}"
                                            class="form-control"
                                            required>

                                        <br>

                                        <label>Kategori</label>
                                        <input type="text"
                                            name="kategori"
                                            value="{{ $m->kategori }}"
                                            class="form-control">

                                        <br>

                                        {{-- UOM EDIT MATERIAL --}}
                                        <label>UOM / Satuan</label>

                                        <select name="satuan"
                                            class="form-control"
                                            required>

                                            <option value="">
                                                -- Pilih Satuan --
                                            </option>

                                            @foreach (['KG', 'LITER', 'M3', 'TON', 'PCS', 'UNIT', 'BATANG', 'SAK', 'METER', 'BOX'] as $satuan)

                                                <option value="{{ $satuan }}"
                                                    {{ old('satuan', $m->satuan) == $satuan ? 'selected' : '' }}>
                                                    {{ $satuan }}
                                                </option>

                                            @endforeach

                                        </select>

                                        <br>

                                        <label>Lokasi</label>
                                        <input type="text"
                                            name="lokasi"
                                            list="daftarLokasi"
                                            maxlength="255"
                                            value="{{ $m->lokasi }}"
                                            placeholder="Pilih lokasi yang ada atau ketik lokasi baru"
                                            class="form-control">

                                        <br>

                                        <label>Stock</label>
                                        <input type="number"
                                            name="stok"
                                            value="{{ $m->stok }}"
                                            class="form-control"
                                            step="0.001"
                                            min="0"
                                            required>

                                        <br>

                                        <label>Minimum Stock</label>
                                        <input type="number"
                                            name="minimum_stock"
                                            value="{{ $m->minimum_stock }}"
                                            class="form-control"
                                            step="0.001"
                                            min="0"
                                            required>

                                    </div>

                                    <div class="modal-footer">
                                        <button type="submit"
                                            class="btn btn-gradient-success btn-fw">
                                            Simpan
                                        </button>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>

                @endforeach

            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {

        document.querySelectorAll(".btn-delete").forEach(button => {

            button.addEventListener("click", function() {

                let form = this.closest("form");

                Swal.fire({
                    title: "Yakin ingin menghapus?",
                    text: "Data material akan dihapus permanen!",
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
@endsection
