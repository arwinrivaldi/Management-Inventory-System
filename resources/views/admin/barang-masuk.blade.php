@extends('admin.layout')

@section('content')
    {{-- <form action="{{ \App\Support\Rute::ke('barang-masuk.store') }}" method="POST">
        @csrf

        <label>Tanggal</label>
        <input type="date" name="tanggal" required>

        <br><br>

        <label>No Surat Jalan</label>
        <input type="text" name="no_surat_jalan" required>

        <br><br>

        <label>No PO</label>
        <input type="text" name="no_po">

        <br><br>

        <label>Supplier</label>
        <select name="supplier_id">
            @foreach ($barangmasuk as $s)
                <option value="{{ $s->id }}">{{ $s->nama_supplier }}</option>
            @endforeach
        </select>

        <hr>

        <h5>Detail Material</h5>

        <div id="detail">
            <div>
                <select name="material_id[]">
                    @foreach ($materials as $m)
                        <option value="{{ $m->id }}">{{ $m->nama_material }}</option>
                    @endforeach
                </select>

                <input type="number" name="qty[]" placeholder="Qty">
            </div>
        </div>

        <button type="button" onclick="addRow()">Tambah Material</button>

        <br><br>

        <button type="submit">Simpan</button>

    </form> --}}

    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Input Barang Masuk</h3>
                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ \App\Support\Rute::ke('barang-masuk.store') }}" method="POST">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" required>
                        </div>

                        <div class="col-md-3">
                            <label>No Surat Jalan</label>
                            <input type="text" name="no_surat_jalan" class="form-control" required>
                        </div>

                        <div class="col-md-3">
                            <label>No PO</label>
                            <input type="text" name="no_po" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label>Vendor</label>
                            <select name="supplier_id" class="form-select" required>
                                <option value="">-- Pilih Vendor --</option>
                                @foreach ($suppliers as $s)
                                    <option value="{{ $s->id }}">{{ $s->nama_supplier }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <h4 class="card-title">Detail Material</h4>

                    <div id="detail">
                        <div class="border rounded p-3 mb-3 material-row">

                            <div class="col-md-1">
                                <label class="invisible">Action</label>
                                <button type="button" class="btn btn-info btn-dimensi" data-bs-toggle="modal"
                                    data-bs-target="#modalDimensi">
                                    Dimensi
                                </button>
                            </div>
                            <!-- ROW 1 -->
                            <div class="row align-items-end mb-3">

                                <div class="col-md-2">
                                    <label>Material</label>
                                    <select name="material_id[]" class="form-select" required>
                                        <option value="">-- Pilih Material --</option>
                                        @foreach ($materials as $m)
                                            <option value="{{ $m->id }}"
                                                data-satuan="{{ $m->satuan }}">
                                                {{ $m->nama_material }} | {{ $m->stok }} | {{ $m->satuan ?? '-' }} 
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <label>Timbangan</label>
                                    <input type="number" name="timbangan[]" class="form-control" step="0.001">
                                </div>

                                <div class="col-md-2">
                                    <input type="text" name="satuan[]" class="form-control satuan-input" placeholder="Satuan" readonly>
                                </div>

                                <div class="col-md-2">
                                    <label>Qty</label>
                                    <input type="number" name="qty[]" class="form-control" step="0.001">
                                </div>

                                <div class="col-md-2">
                                    <label>Volume (m³)</label>
                                    <input type="number" name="volume[]" class="form-control bg-light volume-field" step="0.001" readonly>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">Input SAP</label>
                                    <input type="number" name="input_sap[]" class="form-control" step="0.001">
                                </div>
                            </div>

                            {{-- Row 2 --}}
                            <div class="row align-items-end mb-3">
                                <div class="col-md-2">
                                    <label class="form-label">Panjang</label>
                                    <input type="number" name="panjang[]" class="form-control bg-light panjang-field" readonly>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">Lebar</label>
                                    <input type="number" name="lebar[]" class="form-control bg-light lebar-field" readonly>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">Tinggi</label>
                                    <input type="number" name="tinggi[]"  class="form-control bg-light tinggi-field" readonly>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">Total Volume</label>
                                    <input type="number" name="total_vol[]" class="form-control bg-light total_vol" step="0.001"
                                        readonly>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Bill Of Landing</label>
                                    <input type="text" name="bill_of_landing[]" class="form-control">
                                </div>

                            </div>


                            <!-- ROW 3 -->
                            <div class="row">
                                <div class="col-md-2">
                                    <label class="form-label">No Batch</label>
                                    <input type="text" name="no_batch[]" class="form-control" placeholder="No Batch">
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">Kode SAP</label>
                                    <input type="text" name="kode_sap[]" class="form-control" placeholder="Kode SAP">
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">GR Number</label>
                                    <input type="text" name="good_recipt[]" class="form-control">
                                </div>

                            </div>

                            <div class="d-flex gap-2 mt-3">
                                <button type="button" class="btn btn-outline-warning btn-reset-baris" onclick="resetRow(this)"
                                    title="Kosongkan isian baris ini">
                                    <i class="mdi mdi-refresh"></i> Reset
                                </button>
                                <button type="button" class="btn btn-danger btn-hapus" onclick="removeRow(this)"
                                    title="Hapus baris ini">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </div>

                        </div>
                    </div>

                    <button type="button" onclick="addRow()" class="btn btn-success">
                        Tambah
                    </button>

                    <button type="button" onclick="resetSemuaMaterial()" class="btn btn-outline-warning"
                        title="Kosongkan semua baris Detail Material">
                        <i class="mdi mdi-refresh"></i> Reset Semua
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Dimensi --}}
    <div class="modal fade" id="modalDimensi" tabindex="-1">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">Input Dimensi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-4">
                            <label>Panjang (m)</label>
                            <input type="text" id="dim_panjang" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label>Lebar (m)</label>
                            <input type="text" id="dim_lebar" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label>Tinggi (m)</label>
                            <input type="text" id="dim_tinggi" class="form-control">
                        </div>

                        <div class="col-md-12">
                            <label>Hasil Volume</label>
                            <input type="number" id="dim_total" class="form-control bg-light" readonly>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" onclick="simpanDimensi()">
                        Gunakan Volume
                    </button>
                </div>

            </div>
        </div>
    </div>


    <div class="card-body">
        <h4 class="card-title">Data Histori Barang Masuk</h4>
        <br>
        <div class="row">
            <div class="col-12">
                <div id="order-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-sm-12 col-md-6">
                            <div class="dataTables_length" id="order-listing_length"><label>Show <select
                                        name="order-listing_length" aria-controls="order-listing"
                                        class="custom-select custom-select-sm form-control">
                                        <option value="5">5</option>
                                        <option value="10">10</option>
                                        <option value="15">15</option>
                                        <option value="-1">All</option>
                                    </select> entries</label></div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <br>
                            <div id="order-listing_filter" class="dataTables_filter float-end"><label><input
                                        type="search" class="form-control" placeholder="Search"
                                        aria-controls="order-listing"></label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 grid-margin stretch-card table-responsive">
                            <table id="order-listing" class="table table-bordered text-center table dataTable no-footer"
                                aria-describedby="order-listing_info">
                                <thead>
                                    <tr>
                                        <th class="sorting sorting_asc" tabindex="0" aria-controls="order-listing"
                                            rowspan="1" colspan="1" aria-sort="ascending"
                                            aria-label="Order #: activate to sort column descending"
                                            style="width: 51.2292px;">No</th>
                                        <th class="sorting sorting_asc" tabindex="0" aria-controls="order-listing"
                                            rowspan="1" colspan="1" aria-sort="ascending"
                                            aria-label="Order #: activate to sort column descending"
                                            style="width: 51.2292px;">Tanggal</th>
                                        <th class="sorting" tabindex="0" aria-controls="order-listing" rowspan="1"
                                            colspan="1" aria-label="Purchased On: activate to sort column ascending"
                                            style="width: 89.8958px;">No. Surat Jalan</th>
                                        <th class="sorting" tabindex="0" aria-controls="order-listing" rowspan="1"
                                            colspan="1" aria-label="Customer: activate to sort column ascending"
                                            style="width: 63.0521px;">No. PO</th>
                                        <th class="sorting" tabindex="0" aria-controls="order-listing" rowspan="1"
                                            colspan="1" aria-label="Ship to: activate to sort column ascending"
                                            style="width: 49.7917px;">Vendor</th>
                                        <th class="sorting" tabindex="0" aria-controls="order-listing" rowspan="1"
                                            colspan="1" aria-label="Ship to: activate to sort column ascending"
                                            style="width: 49.7917px;">Recepient</th>
                                        <th class="sorting" tabindex="0" aria-controls="order-listing" rowspan="1"
                                            colspan="1" aria-label="Actions: activate to sort column ascending"
                                            style="width: 55.6458px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (isset($barangmasuk))
                                        @foreach ($barangmasuk as $b)
                                            <tr class="odd">
                                                <td class="sorting_1">{{ $loop->iteration }}</td>
                                                <td>{{ $b->tanggal }}</td>
                                                <td>{{ $b->no_surat_jalan }}</td>
                                                <td>{{ $b->no_po }}</td>
                                                <td>{{ $b->supplier->nama_supplier ?? '-' }}</td>
                                                <td>{{ $b->user->name ?? '-' }}</td>
                                                <td>
                                                    <button class="btn btn-outline-primary btn-sm btn-view"
                                                        data-id="{{ $b->id }}">View</button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>

                            </table>
                        </div>
                        {{-- Modal View --}}
                        <div class="modal fade" id="modalDetail" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered modal-xl">
                                <div class="modal-content">

                                    <!-- HEADER -->
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">Detail Barang Masuk</h5>
                                        <button type="button" class="btn-close btn-close-white"
                                            data-bs-dismiss="modal"></button>
                                    </div>

                                    <!-- BODY -->
                                    <div class="modal-body">

                                        <!-- Info Transaksi -->
                                        <div>
                                            <a href="{{ \App\Support\Rute::ke('barang-masuk.print-all', $b->id) }}"
                                                id="btnPrintAll" target="_blank" class="btn btn-light btn-sm">
                                                <i class="mdi mdi-printer"></i> Print All QR
                                            </a>
                                        </div>
                                        <br>
                                        <div class="row mb-3 border-bottom pb-2">
                                            <div class="col-md-6">
                                                <p><strong>Tanggal Masuk :</strong> <span id="detailTanggal"></span>
                                                </p>
                                                <p><strong>Delivery Note :</strong> <span id="detailSurat"></span>
                                            </div>
                                            <div class="col-md-6">
                                                <p><strong>No. PO :</strong> <span id="detailPo"></span></p>
                                                <p><strong>Vendor :</strong> <span id="detailSupplier"></span></p>
                                            </div>
                                        </div>

                                        <!-- Tabel Detail -->
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped text-center align-middle">
                                                <thead class="table-primary text-center">
                                                    <!-- HEADER ROW 1 -->
                                                    <tr>
                                                        <th rowspan="2">Material</th>
                                                        <th rowspan="2">Bill Of Landing</th>

                                                        <th colspan="2">QTY</th>
                                                        <th colspan="3">DIMENSI</th>

                                                        <th rowspan="2">Total Vol</th>
                                                        <th rowspan="2">UOM</th>

                                                        <th rowspan="2">GR Number</th>
                                                        <th rowspan="2">Batch</th>
                                                        <th rowspan="2">BarCode</th>
                                                    </tr>

                                                    <!-- HEADER ROW 2 -->
                                                    <tr>
                                                        <th>Timbangan</th>
                                                        <th>Input SAP</th>

                                                        <th>P</th>
                                                        <th>L</th>
                                                        <th>T</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="detailBody"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- End Modal View --}}
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12 col-md-5">
                        <div class="dataTables_info" id="order-listing_info" role="status" aria-live="polite">
                            Showing 1 to 10 of 10 entries</div>
                    </div>
                    <div class="col-sm-12 col-md-7">
                        <div class="dataTables_paginate paging_simple_numbers" id="order-listing_paginate">
                            <ul class="pagination">
                                <li class="paginate_button page-item previous disabled" id="order-listing_previous"><a
                                        aria-controls="order-listing" aria-disabled="true" role="link"
                                        data-dt-idx="previous" tabindex="-1" class="page-link">Previous</a></li>
                                <li class="paginate_button page-item active"><a href="#"
                                        aria-controls="order-listing" role="link" aria-current="page" data-dt-idx="0"
                                        tabindex="0" class="page-link">1</a></li>
                                <li class="paginate_button page-item next disabled" id="order-listing_next"><a
                                        aria-controls="order-listing" aria-disabled="true" role="link"
                                        data-dt-idx="next" tabindex="-1" class="page-link">Next</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
            // ======================================
// AUTO UOM BERDASARKAN MASTER MATERIAL
// ======================================
document.addEventListener('change', function(e) {

    if (e.target.matches('select[name="material_id[]"]')) {

                const selectMaterial = e.target;
                const selectedOption = selectMaterial.options[selectMaterial.selectedIndex];

                const satuan = selectedOption.getAttribute('data-satuan') || '';

                const materialRow = selectMaterial.closest('.material-row');

                if (!materialRow) {
                    console.error('Container material-row tidak ditemukan');
                    return;
                }

                const inputSatuan = materialRow.querySelector('input[name="satuan[]"]');

                if (!inputSatuan) {
                    console.error('Input satuan tidak ditemukan');
                    return;
                }

                inputSatuan.value = satuan;

                console.log('Material:', selectedOption.text);
                console.log('UOM:', satuan);
            }

        });
        
        // Membaca angka dengan format koma maupun titik
        function parseAngka(value) {
            if (!value) return 0;

            return parseFloat(
                String(value).trim().replace(',', '.')
            ) || 0;
        }

        function addRow() {

            let container = document.getElementById("detail");
            let firstRow = container.querySelector(".border");
            let newRow = firstRow.cloneNode(true);

            // Kosongkan value input di row baru
            newRow.querySelectorAll("input, select").forEach(el => {
                el.value = "";
            });

            container.appendChild(newRow);
        }

        // Kosongkan semua input & pilihan pada satu baris material
        function kosongkanBaris(row) {
            row.querySelectorAll('input, select').forEach(el => el.value = '');
        }

        function barisTerisi(row) {
            return [...row.querySelectorAll('input, select')].some(el => el.value.trim() !== '');
        }

        async function resetRow(button) {
            const row = button.closest('.material-row');

            if (!barisTerisi(row)) {
                return; // sudah kosong, tidak perlu konfirmasi
            }

            if (await konfirmasi({
                    tipe: 'reset',
                    judul: 'Reset baris material?',
                    pesan: 'Semua isian di baris ini (material, qty, dimensi, batch, dll.) akan dikosongkan.',
                })) {
                kosongkanBaris(row);
            }
        }

        async function resetSemuaMaterial() {
            const rows = [...document.getElementById('detail').querySelectorAll('.material-row')];

            if (rows.length === 1 && !barisTerisi(rows[0])) {
                return;
            }

            if (await konfirmasi({
                    tipe: 'reset',
                    judul: 'Reset semua Detail Material?',
                    pesan: `Semua isian di ${rows.length} baris material akan dikosongkan dan disisakan 1 baris kosong.`,
                    info: 'Data dokumen (Tanggal, No Surat Jalan, No PO, Vendor) tidak ikut direset.',
                })) {
                rows.slice(1).forEach(row => row.remove());
                kosongkanBaris(rows[0]);
            }
        }

        async function removeRow(button) {

            if (document.getElementById('detail').querySelectorAll('.material-row').length <= 1) {
                Swal.fire({ icon: 'info', title: 'Tidak bisa dihapus', text: 'Minimal 1 material harus ada.', confirmButtonColor: '#1f9e8f' });
                return;
            }

            if (await konfirmasi({ tipe: 'hapus', judul: 'Hapus baris material?', pesan: 'Baris material ini akan dihapus dari form.' })) {
                button.closest('.material-row').remove();
            }
        }


        document.addEventListener("DOMContentLoaded", function() {

            // URL sesuai role & nama user yang login (lihat App\Support\Rute)
            const urlBarangMasuk = {
                detail: @json(\App\Support\Rute::ke('barang-masuk.detail', '__ID__')),
                printAll: @json(\App\Support\Rute::ke('barang-masuk.print-all', '__ID__')),
                print: @json(\App\Support\Rute::ke('barang-masuk.print', '__ID__')),
            };

            document.querySelectorAll(".btn-view").forEach(button => {

                button.addEventListener("click", function() {

                    let id = this.dataset.id;

                    fetch(urlBarangMasuk.detail.replace('__ID__', id))
                        .then(response => response.json())
                        .then(data => {

                            // Isi Header Info
                            document.getElementById("detailTanggal").innerText = data.tanggal;
                            document.getElementById("detailSurat").innerText = data
                                .no_surat_jalan;
                            document.getElementById("detailPo").innerText = data.no_po;
                            document.getElementById("detailSupplier").innerText =
                                data.supplier?.nama_supplier ?? "-";

                            // SET PRINT URL DI SINI 🔥
                            document.getElementById("btnPrintAll").href =
                                urlBarangMasuk.printAll.replace('__ID__', data.id);

                            let tbody = document.getElementById("detailBody");
                            tbody.innerHTML = "";

                            let total = 0;

                            data.details.forEach(item => {

                                total += parseInt(item.qty);

                                tbody.innerHTML += `
                            <tr>
                                <td>${item.material.nama_material}</td>
                                <td>${item.bill_of_landing}</td>

                                <td>${item.timbangan ?? '-'}</td>
                                <td>${item.input_sap ?? '-'}</td>

                                <td>${item.panjang ?? '-'}</td>
                                <td>${item.lebar ?? '-'}</td>
                                <td>${item.tinggi ?? '-'}</td>

                                <td>${item.total_vol ?? item.qty ?? '-'}</td>
                                <td>${item.satuan ?? '-'}</td>

                                <td>${item.good_recipt ?? '-'}</td>
                                <td>${item.no_batch ?? '-'}</td>

                                <td>
                                    <a href="${urlBarangMasuk.print.replace('__ID__', item.id)}"
                                        target="_blank"
                                        class="btn btn-sm btn-success">
                                        Print
                                    </a>
                                </td>
                            </tr>
                        `;
                            });


                            let modal = new bootstrap.Modal(
                                document.getElementById('modalDetail')
                            );

                            modal.show();
                        });

                });

            });
        });

        let currentRow = null;

        /* =========================
           SIMPAN ROW AKTIF
        ========================= */
        document.addEventListener("click", function(e) {
            if (e.target.classList.contains("btn-dimensi")) {
                currentRow = e.target.closest(".border");
            }
        });


        /* =========================
           HITUNG VOLUME REALTIME
        ========================= */
        document.querySelectorAll("#dim_panjang, #dim_lebar, #dim_tinggi")
        .forEach(input => {

            input.addEventListener("input", function() {

                let p = parseAngka(document.getElementById("dim_panjang").value);
                let l = parseAngka(document.getElementById("dim_lebar").value);
                let t = parseAngka(document.getElementById("dim_tinggi").value);

                let volume = p * l * t;

                document.getElementById("dim_total").value = volume.toFixed(3);

            });

        });

        /* =========================
           SIMPAN DIMENSI
        ========================= */
        function simpanDimensi() {

        let p = parseAngka(document.getElementById("dim_panjang").value);
        let l = parseAngka(document.getElementById("dim_lebar").value);
        let t = parseAngka(document.getElementById("dim_tinggi").value);

        let volume = p * l * t;

        if (p <= 0 || l <= 0 || t <= 0) {
            alert("Dimensi belum lengkap!");
            return;
        }

        if (currentRow) {

            currentRow.querySelector(".volume-field").value = volume.toFixed(3);

            currentRow.querySelector(".total_vol").value = volume.toFixed(3);

            currentRow.querySelector(".panjang-field").value = p;
            currentRow.querySelector(".lebar-field").value = l;
            currentRow.querySelector(".tinggi-field").value = t;

        }

        resetModalDimensi();
    }


        /* =========================
           UPDATE TOTAL SAAT QTY BERUBAH
        ========================= */
        document.addEventListener("input", function(e) {

            if (e.target.classList.contains("qty-input")) {

                let row = e.target.closest(".border");

                let volume = parseFloat(row.querySelector(".volume-field").value) || 0;
                let qty = parseFloat(e.target.value) || 1;

                row.querySelector(".total_vol").value =
                    (volume * qty).toFixed(3);
            }
        });


        /* =========================
           RESET & FIX BACKDROP BUG
        ========================= */
        function resetModalDimensi() {

            let modalEl = document.getElementById('modalDimensi');
            let modal = bootstrap.Modal.getInstance(modalEl);

            if (modal) {
                modal.hide();
            }

            // Reset input
            document.querySelectorAll("#modalDimensi input")
                .forEach(el => el.value = "");

            // 🔥 HARD FIX BACKDROP BUG
            document.body.classList.remove('modal-open');
            document.body.style = "";
            document.querySelectorAll('.modal-backdrop')
                .forEach(el => el.remove());
        }


        /* =========================
           AUTO CLEAN JIKA MODAL DITUTUP MANUAL
        ========================= */
        document.getElementById('modalDimensi')
            .addEventListener('hidden.bs.modal', function() {

                document.body.classList.remove('modal-open');
                document.body.style = "";
                document.querySelectorAll('.modal-backdrop')
                    .forEach(el => el.remove());
            });
    </script>
@endsection
