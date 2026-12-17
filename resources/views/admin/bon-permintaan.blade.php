@extends('admin.layout')

@section('content')
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Input Bon Permintaan</h4>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="forms-sample" action="{{ route('admin.bon-permintaan.store') }}" method="POST">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" required>
                        </div>

                        <div class="col-md-8">
                            <label>Pemohon</label>
                            <select name="pemohon" class="form-select" required>
                                <option value="">-- Pilih Pemohon --</option>
                                @foreach ($pemohon as $u)
                                    <option value="{{ $u->name }}">{{ $u->name }} - {{ ucfirst($u->role) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-5">
                            <label>Kepala Seksi Pemohon</label>
                            <select name="kepala_seksi" class="form-control" required>
                                <option value="">-- Pilih Kasie --</option>
                                @foreach ($kepalaSeksi as $u)
                                    <option value="{{ $u->name }}">
                                        {{ $u->name }} - {{ $u->role }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-7">
                            <label>Kepala Seksi PPIC</label>
                            <select name="ppic" class="form-select" required>
                                <option value="">-- Pilih Kasie PPIC --</option>
                                @foreach ($ppic as $u)
                                    <option value="{{ $u->name }}">{{ $u->name }} - {{ ucfirst($u->role) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label>Manager</label>
                            <select name="manager" class="form-select" required>
                                <option value="">-- Pilih Manager --</option>
                                @foreach ($manager as $u)
                                    <option value="{{ $u->name }}">{{ $u->name }} - {{ ucfirst($u->role) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <hr>

                    <h4>Detail Material</h4>

                    <div id="detail-material">

                        <div class="border rounded p-3 mb-3 material-row">

                            <div class="row g-2">

                                <div class="col-lg-2 col-md-4 col-6">
                                    <label>Kode SAP</label>
                                    <input type="text" name="kode_barang_sap[]" class="form-control">
                                </div>

                                <div class="col-lg-3 col-md-4 col-6">
                                    <label>Nama Barang</label>
                                    <input type="text" name="nama_barang[]" class="form-control" required>
                                </div>

                                <div class="col-lg-1 col-md-4 col-6">
                                    <label>Satuan</label>
                                    <select name="satuan[]" class="form-select">
                                        <option value="">Satuan</option>
                                        <option>KG</option>
                                        <option>PCS</option>
                                    </select>
                                </div>

                                <div class="col-lg-1 col-md-4 col-6">
                                    <label>Volume</label>
                                    <input type="number" name="volume[]" class="form-control">
                                </div>

                                <div class="col-lg-2 col-md-4 col-6">
                                    <label>Production Order</label>
                                    <input type="text" name="production_order[]" class="form-control">
                                </div>

                                <div class="col-lg-2 col-md-4 col-6">
                                    <label>Produk</label>
                                    <input type="text" name="keperluan_produk[]" class="form-control">
                                </div>

                                <div class="col-md-1 d-flex align-items-end">
                                    <button type="button" class="btn btn-danger btn-hapus" onclick="removeRow(this)">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>

                            </div>

                            <div class="row mt-2">

                                <div class="col-md-12">
                                    <label>Keterangan</label>
                                    <input type="text" name="keterangan[]" class="form-control">
                                </div>

                            </div>

                        </div>

                    </div>

                    <button type="button" onclick="addRow()" class="btn btn-success">
                        Tambah Material
                    </button>

                    <br><br>

                    <button type="submit" class="btn btn-primary">
                        Simpan BON Permintaan
                    </button>
                </form>

                <div class="card-body">
                    <h4 class="card-title">Histori BON Permintaan</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered text-center">

                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Nomor BON</th>
                                    <th>Pemohon</th>
                                    <th>Status Order</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($bon as $b)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $b->tanggal }}</td>
                                        <td>{{ $b->nomor }}</td>
                                        <td>{{ $b->pemohon }}</td>
                                        {{-- <td>
                                            @if ($b->status == 'pending')
                                                <span class="badge bg-warning">Pending</span>
                                            @elseif($b->status == 'approved')
                                                <span class="badge bg-success">Approved</span>
                                            @else
                                                <span class="badge bg-primary">Processed</span>
                                            @endif
                                        </td> --}}

                                        <td>
                                            {{ $b->statusApproval() }}
                                        </td>

                                        <td>
                                            <button class="btn btn-outline-primary btn-sm btn-view"
                                                data-id="{{ $b->id }}">
                                                View
                                            </button>

                                            <a href="{{ route('admin.bon-permintaan.print', $b->id) }}"
                                                class="btn btn-outline-success btn-sm" target="_blank">

                                                Print

                                            </a>

                                            {{-- Approval bertingkat: Pemohon -> Kasie Pemohon -> Kasie PPIC -> Manager --}}
                                            @if ($b->canBeApprovedBy(auth()->user()))
                                                <form action="{{ route('admin.bon-permintaan.approve', $b->id) }}"
                                                    method="POST" class="d-inline"
                                                    onsubmit="return confirm('Setujui BON {{ $b->nomor }}?')">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success btn-sm">
                                                        Approve {{ $b->nextApprovalStep()['label'] }}
                                                    </button>
                                                </form>
                                            @endif

                                            {{-- Hapus: hanya Admin / pembuat, sebelum disetujui Manager --}}
                                            @if ($b->isDeletable() && (strtoupper(auth()->user()->role) == 'ADMIN' || $b->user_id == auth()->id()))
                                                <form action="{{ route('admin.bon-permintaan.destroy', $b->id) }}"
                                                    method="POST" class="d-inline"
                                                    onsubmit="return confirm('Hapus BON {{ $b->nomor }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif

                                            @if (strtoupper(auth()->user()->role) == 'ADMIN' && $b->isFullyApproved() && !$b->barangKeluar)
                                                <a href="{{ url('/admin/barang-keluar/create/' . $b->id) }}"
                                                    class="btn btn-warning btn-sm">

                                                    Proses Barang Keluar

                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>

                        </table>
                    </div>

                </div>

                <div class="modal fade" id="modalDetailBon" tabindex="-1">
                    <div class="modal-dialog modal-lg modal-dialog-centered modal-xl">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title">Detail BON Permintaan</h5>
                                <button type="button" class="btn-close btn-close-white"
                                    data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row mb-3 border-bottom pb-2">
                                    <div class="col-md-6">
                                        <p><strong>Tanggal :</strong>
                                            <span id="detailTanggal"></span>
                                        </p>

                                        <p><strong>Nomor BON :</strong>
                                            <span id="detailNomor"></span>
                                        </p>
                                    </div>

                                    <div class="col-md-6">
                                        <p><strong>Pemohon :</strong>
                                            <span id="detailPemohon"></span>
                                        </p>
                                    </div>

                                </div>
                                <table class="table table-bordered table-striped text-center align-middle">

                                    <thead class="table-primary text-center">

                                        <tr>
                                            <th rowspan="2">Kode SAP</th>
                                            <th rowspan="2">Nama Barang</th>

                                            <th colspan="2">DetailQty</th>

                                            <th colspan="3">Keperluan</th>
                                        </tr>

                                        <tr>
                                            <th>UOM</th>
                                            <th>Volume</th>

                                            <th>No Production Order</th>
                                            <th>Produk</th>
                                            <th>Keterangan</th>
                                        </tr>

                                    </thead>

                                    <tbody id="detailBodyBon"></tbody>

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function addRow() {

            let container = document.getElementById('detail-material');
            let firstRow = container.querySelector('.material-row');
            let newRow = firstRow.cloneNode(true);

            newRow.querySelectorAll("input").forEach(el => el.value = "");

            container.appendChild(newRow);

        }

        function removeRow(button) {

            if (confirm('Yakin ingin menghapus material ini?')) {

                let rows = document.querySelectorAll('.material-row');

                if (rows.length > 1) {
                    button.closest('.material-row').remove();
                } else {
                    alert("Minimal 1 material harus ada");
                }

            }
        }

        document.addEventListener("DOMContentLoaded", function() {

            document.querySelectorAll(".btn-view").forEach(button => {

                button.addEventListener("click", function() {

                    let id = this.dataset.id;

                    fetch(`/admin/bon-permintaan/${id}/detail`)

                        .then(response => response.json())

                        .then(data => {

                            document.getElementById("detailTanggal").innerText = data.tanggal;
                            document.getElementById("detailNomor").innerText = data.nomor;
                            document.getElementById("detailPemohon").innerText = data.pemohon;

                            let tbody = document.getElementById("detailBodyBon");

                            tbody.innerHTML = "";

                            data.details.forEach(item => {

                                tbody.innerHTML += `
                                    <tr>

                                    <td>${item.kode_barang_sap ?? '-'}</td>

                                    <td>${item.nama_barang}</td>

                                    <td>${item.satuan ?? '-'}</td>

                                    <td>${item.volume ?? '-'}</td>

                                    <td>${item.production_order ?? '-'}</td>

                                    <td>${item.keperluan_produk ?? '-'}</td>

                                    <td>${item.keterangan ?? '-'}</td>

                                    </tr>
                                    `;

                            });

                            let modal = new bootstrap.Modal(
                                document.getElementById('modalDetailBon')
                            );

                            modal.show();

                        });

                });

            });

        });
    </script>
@endsection
