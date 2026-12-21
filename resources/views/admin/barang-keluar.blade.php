@extends('admin.layout')

@section('content')
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Input Barang Keluar</h3>
                <br>
                <form class="forms-sample" action="{{ \App\Support\Rute::ke('barang-keluar.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Pemohon / Project</label>
                        <input type="text" name="pemohon" value="{{ old('pemohon', $bon->pemohon ?? '') }}"
                            class="form-control" readonly>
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
                    <input type="hidden" name="bon_permintaan_id" value="{{ $bon->id ?? '' }}">

                    <br>

                    <h5 class="mb-3">Detail Material</h5>

                    {{-- SCAN LABEL BARCODE --}}
                    <div class="border rounded p-3 mb-3 bg-light">
                        <label class="form-label fw-bold">
                            <i class="mdi mdi-barcode-scan"></i> Scan Label Barang Masuk / QR Material
                        </label>
                        <div class="d-flex gap-2 flex-wrap">
                            <input type="text" id="scanInput" class="form-control" style="max-width: 420px"
                                placeholder="Scan label, atau ketik kode BM-... / MAT-... lalu Enter" autocomplete="off">
                            <button type="button" class="btn btn-primary" id="btnScan">Cari</button>
                            <button type="button" class="btn btn-outline-primary" id="btnKamera">
                                <i class="mdi mdi-camera"></i> Scan pakai Kamera
                            </button>
                        </div>
                        <div id="scanPesan" class="small mt-2"></div>
                        <div id="kameraBox" class="mt-2" style="max-width: 420px; display: none;">
                            <div id="kameraReader"></div>
                            <button type="button" class="btn btn-sm btn-secondary mt-2" id="btnTutupKamera">Tutup Kamera</button>
                        </div>
                        <small class="text-muted d-block mt-1">
                            Label Barang Masuk (BM-...) mengisi Material, Satuan, No Batch, dan Kode SAP.
                            QR Material (MAT-...) mengisi Material dan Satuan; No Batch dipilih manual. Qty tetap diisi manual.
                        </small>
                    </div>

                    <div id="detail">

                        <div class="border rounded p-3 mb-3 material-row">
                            <input type="hidden" name="barang_masuk_detail_id[]" class="input-label-id" value="">
                            <div class="label-scan small text-success mb-2"></div>

                            <!-- ROW 1 -->
                            <div class="row mb-3">

                                <div class="col-md-4">
                                    <label class="form-label">Material</label>
                                    <select name="material_id[]" class="form-select">
                                        <option value="">Pilih Material</option>
                                        @foreach ($materials as $m)
                                            <option value="{{ $m->id }}">
                                                {{ $m->nama_material }} (Stok: {{ $m->stok }}
                                                {{ $m->masukDetails->last()?->satuan ?? '-' }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">Qty OUTPUT</label>
                                    <input type="number" name="qty[]" class="form-control">
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">Satuan</label>
                                    <select name="satuan[]" class="form-select">
                                        <option value="">Pilih</option>
                                        <option value="KG">Kg</option>
                                        <option value="M3">M3</option>
                                        <option value="LITER">Liter</option>
                                        <option value="TON">Ton</option>
                                        <option value="PCS">Pcs</option>
                                        <option value="METER">Meter</option>
                                        <option value="BOX">Box</option>
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">No Batch</label>
                                    <select name="no_batch[]" class="form-select">
                                        <option value="">No Batch</option>

                                        @forelse ($barangMasuk as $bkm)
                                            <option value="{{ $bkm->no_batch }}">
                                                {{ $bkm->no_batch }}
                                            </option>

                                        @empty

                                            <option value="">Batch tidak tersedia</option>
                                        @endforelse

                                    </select>
                                </div>

                                <div class="col-md-1 d-flex align-items-end">
                                    <button type="button" class="btn btn-danger btn-hapus" onclick="removeRow(this)">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </div>

                            </div>

                            <!-- ROW 2 -->
                            <div class="row">

                                <div class="col-md-3">
                                    <label class="form-label">Requirement</label>
                                    <input type="text" name="requirement[]" class="form-control">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Modul</label>
                                    <input type="text" name="modul[]" class="form-control">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Order RSV</label>
                                    <input type="text" name="order_rsv[]" class="form-control">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Good Issue</label>
                                    <select name="good_issue[]" class="form-select">
                                        <option value="">Pilih</option>
                                        <option value="Reservation">Reservation</option>
                                        <option value="Not Reservation">Not Reservation</option>
                                    </select>
                                </div>

                                <div class="col-md-3 mt-3">
                                    <label class="form-label">CC (COA)</label>
                                    <input type="text" name="cc[]" class="form-control">
                                </div>

                                <div class="col-md-3 mt-3">
                                    <label class="form-label">G/L (COA)</label>
                                    <input type="text" name="gl[]" class="form-control">
                                </div>

                                <div class="col-md-3 mt-3">
                                    <label class="form-label">Material SAP</label>
                                    <input type="text" name="material_sap[]" class="form-control">
                                </div>

                                <div class="col-md-3 mt-3">
                                    <label class="form-label">SLOC</label>
                                    <input type="text" name="sloc[]" class="form-control">
                                </div>

                                <div class="col-md-6 mt-3">
                                    <label class="form-label">NKP</label>
                                    <input type="text" name="nkp[]" class="form-control">
                                </div>

                                <div class="col-md-6 mt-3">
                                    <label class="form-label">Kode SAP</label>
                                    <input type="text" name="kode_sap[]" class="form-control">
                                </div>

                            </div>
                        </div>
                    </div>

                    <br>

                    <div>
                        <button type="button" onclick="addRow()" class="btn btn-success">
                            Tambah
                        </button>

                        <button type="submit" class="btn btn-primary">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card-body">
        <h4 class="card-title">Data Histori Barang Keluar</h4>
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
                                        <th style="width:5%">No</th>
                                        <th style="width:10%">Tanggal</th>
                                        <th style="width:20%">No. BON</th>
                                        <th style="width:15%">Project/Pemohon</th>
                                        <th style="width:10%">Status</th>
                                        <th style="width:15%">Tanggal-Jam Keluar</th>
                                        <th style="width:20%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($barangKeluar as $bk)
                                        <tr class="odd">
                                            <td class="sorting_1">{{ $loop->iteration }}</td>
                                            <td>{{ $bk->tanggal }}</td>
                                            <td>{{ $bk->no_bon }}</td>
                                            <td>{{ $bk->pemohon }}</td>
                                            <td>
                                                @if (!$bk->approve_admin)
                                                    <span class="badge bg-secondary">Proses</span>
                                                @elseif($bk->approve_admin && !$bk->approve_kasie_ppic)
                                                    <span class="badge bg-info">Approved Admin</span>
                                                @elseif($bk->approve_kasie_ppic && !$bk->approve_kasie_pemohon)
                                                    <span class="badge bg-primary">PPIC Approved</span>
                                                @elseif($bk->approve_kasie_pemohon && !$bk->approve_manager)
                                                    <span class="badge bg-warning">Kasie Pemohon Approved</span>
                                                @elseif($bk->approve_manager)
                                                    <span class="badge bg-success">Completed</span>
                                                @endif
                                            </td>
                                            <td>{{ $bk->created_at }}</td>
                                            <td class="text-center">

                                                <div
                                                    class="d-flex justify-content-center align-items-center gap-1 flex-wrap">

                                                    <button class="btn btn-outline-primary btn-sm btn-view"
                                                        data-id="{{ $bk->id }}">
                                                        View
                                                    </button>

                                                    <a href="{{ \App\Support\Rute::ke('barang-keluar.print', $bk->id) }}"
                                                        class="btn btn-success btn-sm" target="_blank">
                                                        Print
                                                    </a>

                                                    {{-- ADMIN --}}
                                                    @if (auth()->user()->role == 'ADMIN' && !$bk->approve_admin)
                                                        <form action="{{ \App\Support\Rute::ke('barang-keluar.approve', $bk->id) }}"
                                                            method="POST" class="d-inline"
                                                            data-konfirmasi="approve" data-judul="Approve Admin Gudang?"
                                                            data-pesan="Setujui Barang Keluar {{ $bk->no_bon }}?"
                                                            data-info="Selanjutnya diteruskan ke Kasie PPIC.">
                                                            @csrf
                                                            <button class="btn btn-success btn-sm">Approve Admin</button>
                                                        </form>
                                                    @endif

                                                    {{-- PPIC --}}
                                                    @if (auth()->user()->role == 'SUPERVISORPPIC' && $bk->approve_admin && !$bk->approve_kasie_ppic)
                                                        <form action="{{ \App\Support\Rute::ke('barang-keluar.approve', $bk->id) }}"
                                                            method="POST" class="d-inline"
                                                            data-konfirmasi="approve" data-judul="Approve Kasie PPIC?"
                                                            data-pesan="Setujui Barang Keluar {{ $bk->no_bon }}?"
                                                            data-info="Selanjutnya diteruskan ke Kasie Pemohon.">
                                                            @csrf
                                                            <button class="btn btn-warning btn-sm">Approve PPIC</button>
                                                        </form>
                                                    @endif

                                                    {{-- KASIE PEMOHON --}}
                                                    @if (auth()->user()->role == 'SUPERVISOR' && $bk->approve_kasie_ppic && !$bk->approve_kasie_pemohon)
                                                        <form action="{{ \App\Support\Rute::ke('barang-keluar.approve', $bk->id) }}"
                                                            method="POST" class="d-inline"
                                                            data-konfirmasi="approve" data-judul="Approve Kasie Pemohon?"
                                                            data-pesan="Setujui Barang Keluar {{ $bk->no_bon }}?"
                                                            data-info="Selanjutnya diteruskan ke Manager.">
                                                            @csrf
                                                            <button class="btn btn-primary btn-sm">Approve Kasie
                                                                Pemohon</button>
                                                        </form>
                                                    @endif

                                                    {{-- MANAGER --}}
                                                    @if (auth()->user()->role == 'MANAGER' && $bk->approve_kasie_pemohon && !$bk->approve_manager)
                                                        <form action="{{ \App\Support\Rute::ke('barang-keluar.approve', $bk->id) }}"
                                                            method="POST" class="d-inline"
                                                            data-konfirmasi="approve" data-judul="Approve Manager?"
                                                            data-pesan="Setujui Barang Keluar {{ $bk->no_bon }}?"
                                                            data-info="Ini approval terakhir: stok material langsung dikurangi dan BON ditandai Selesai.">
                                                            @csrf
                                                            <button class="btn btn-dark btn-sm">Approve Manager</button>
                                                        </form>
                                                    @endif

                                                </div>

                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        {{-- Modal View --}}
                        <div class="modal fade" id="modalDetailKeluar" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered modal-xl">
                                <div class="modal-content">

                                    <!-- HEADER -->
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">Detail Barang Keluar</h5>
                                        <button type="button" class="btn-close btn-close-white"
                                            data-bs-dismiss="modal"></button>
                                    </div>

                                    <!-- BODY -->
                                    <div class="modal-body">

                                        <!-- Info Transaksi -->
                                        <div class="row mb-3 border-bottom pb-2">
                                            <div class="col-md-5">
                                                <p><strong>Tanggal :</strong> <span id="detailTanggal"></span></p>
                                                <p><strong>No. BON :</strong> <span id="detailBON"></span>
                                                </p>
                                            </div>
                                            <div class="col-md-5">
                                                <p><strong>Project/Pemohon :</strong> <span id="detailPemohon"></span>
                                                </p>
                                                <p><strong>Tanggal-Jam Keluar : {{ $bk->created_at }}</strong> <span
                                                        id="detailTanggalJamKeluar"></span></p>
                                            </div>
                                            <div class="col-md-5">
                                                <p><strong>No. Bon Permintaan :
                                                        {{ $bon->nomor ?? '-' }}</strong> <span id="detailPemohon"></span>
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Tabel Detail -->
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped text-center">
                                                <thead class="table-warning align-middle">
                                                    <!-- HEADER ROW 1 -->
                                                    <tr>
                                                        <th rowspan="2">Material</th>
                                                        <th rowspan="2">Qty</th>
                                                        <th rowspan="2">Satuan</th>

                                                        <th rowspan="2">MODUL</th>

                                                        <th colspan="2">DOC NUMBER</th>
                                                        <th colspan="2">COA</th>
                                                        <th colspan="3">MATERIAL SAP</th>
                                                    </tr>

                                                    <!-- HEADER ROW 2 -->
                                                    <tr>
                                                        <th>ORDER / RSV</th>
                                                        <th>GI</th>

                                                        <th>CC</th>
                                                        <th>G/L</th>

                                                        <th>NUMBER</th>
                                                        <th>SLOC</th>
                                                        <th>BATCH</th>
                                                    </tr>
                                                </thead>

                                                <tbody id="detailBodyKeluar"></tbody>
                                            </table>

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
                                            aria-controls="order-listing" role="link" aria-current="page"
                                            data-dt-idx="0" tabindex="0" class="page-link">1</a></li>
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
    </div>
@endsection


@section('scripts')
    <script>
        function addRow() {

            let container = document.getElementById("detail");
            let firstRow = container.querySelector(".material-row");
            let newRow = firstRow.cloneNode(true);

            newRow.querySelectorAll("input, select").forEach(el => {
                el.value = "";
            });
            newRow.querySelectorAll(".label-scan").forEach(el => el.innerHTML = "");

            container.appendChild(newRow);
            return newRow;
        }

        /*
        |--------------------------------------------------------------------------
        | ISI OTOMATIS DARI BON (material, qty, satuan dari detail BON)
        |--------------------------------------------------------------------------
        */
        @php
            $itemBon = $bon
                ? $bon->details->whereNotNull('material_id')->map(fn ($d) => [
                    'material_id' => $d->material_id,
                    'qty' => $d->volume,
                    'satuan' => $d->satuan,
                    'nama' => $d->nama_barang,
                ])->values()
                : [];
        @endphp
        document.addEventListener('DOMContentLoaded', function() {
            const itemBon = @json($itemBon);
            if (!itemBon.length) return;

            const pilih = (select, value) => {
                if (!select || value === null || value === undefined || value === '') return;
                const v = String(value);
                let opt = Array.from(select.options).find(o => o.value.toLowerCase() === v.toLowerCase());
                if (!opt) {
                    opt = new Option(v, v);
                    select.add(opt);
                }
                select.value = opt.value;
            };

            const firstRow = document.querySelector('#detail .material-row');
            itemBon.forEach((item, i) => {
                const row = i === 0 ? firstRow : addRow();
                pilih(row.querySelector('[name="material_id[]"]'), item.material_id);
                pilih(row.querySelector('[name="satuan[]"]'), item.satuan);
                row.querySelector('[name="qty[]"]').value = item.qty ?? '';
                row.dataset.dariBon = '1';
                row.querySelector('.label-scan').innerHTML =
                    '<span class="text-primary"><i class="mdi mdi-file-document-outline"></i> Dari BON: ' +
                    item.nama + ' &mdash; ' + (item.qty ?? '-') + ' ' + (item.satuan ?? '') +
                    '. Scan label untuk mengisi No Batch.</span>';
            });
        });

        /*
        |--------------------------------------------------------------------------
        | SCAN LABEL BARANG MASUK
        |--------------------------------------------------------------------------
        */
        (function() {
            const scanUrl = @json(\App\Support\Rute::ke('barang-keluar.scan-label'));
            const input = document.getElementById('scanInput');
            const pesan = document.getElementById('scanPesan');
            if (!input) return;

            const tampilPesan = (teks, tipe) => {
                pesan.className = 'small mt-2 text-' + tipe;
                pesan.textContent = teks;
            };

            // Pilih option berdasarkan value (tanpa beda huruf besar/kecil); tambahkan bila belum ada.
            function setSelect(select, value) {
                if (!select || value === null || value === undefined || value === '') return;
                const v = String(value);
                let opt = Array.from(select.options).find(o => o.value.toLowerCase() === v.toLowerCase());
                if (!opt) {
                    opt = new Option(v, v);
                    select.add(opt);
                }
                select.value = opt.value;
            }

            const esc = (s) => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

            function isiBaris(row, data) {
                const qrMaterial = data.tipe === 'material';
                row.querySelector('.input-label-id').value = data.barang_masuk_detail_id || '';
                setSelect(row.querySelector('[name="material_id[]"]'), data.material_id);
                setSelect(row.querySelector('[name="satuan[]"]'), data.satuan);
                setSelect(row.querySelector('[name="no_batch[]"]'), data.no_batch);
                const kodeSap = row.querySelector('[name="kode_sap[]"]');
                if (kodeSap && data.kode_sap) kodeSap.value = data.kode_sap;
                row.querySelector('.label-scan').innerHTML =
                    '<i class="mdi mdi-check-circle"></i> ' + (qrMaterial ? 'QR Material ' : 'Label ') + esc(data.barcode) +
                    ' &mdash; ' + esc(data.nama_material) + ' (stok ' + esc(data.stok) + ')' +
                    ' &mdash; <i class="mdi mdi-map-marker"></i> Lokasi: ' + esc(data.lokasi || 'belum diatur') +
                    (qrMaterial ? ' <span class="text-warning">&mdash; pilih No Batch.</span>' : '');
                const fokus = qrMaterial && !row.querySelector('[name="no_batch[]"]').value
                    ? row.querySelector('[name="no_batch[]"]')
                    : row.querySelector('[name="qty[]"]');
                fokus.focus();
            }

            async function prosesScan(kode) {
                kode = (kode || '').trim();
                if (!kode) return;
                tampilPesan('Mencari label...', 'muted');

                try {
                    const res = await fetch(scanUrl + '?kode=' + encodeURIComponent(kode), {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        tampilPesan(data.message || 'Label tidak ditemukan.', 'danger');
                        return;
                    }

                    const rows = Array.from(document.querySelectorAll('#detail .material-row'));

                    // Label yang sama sudah di-scan: arahkan ke barisnya saja.
                    // QR material: baris dengan material sama yang sudah ber-label BM tidak ditimpa.
                    const sudahAda = data.tipe === 'material'
                        ? rows.find(r => r.querySelector('[name="material_id[]"]').value == data.material_id &&
                            (r.querySelector('.input-label-id').value || r.querySelector('.label-scan').textContent.includes(data.barcode)))
                        : rows.find(r => r.querySelector('.input-label-id').value == data.barang_masuk_detail_id);
                    if (sudahAda) {
                        sudahAda.querySelector('[name="qty[]"]').focus();
                        tampilPesan((data.tipe === 'material' ? 'Material ' + data.nama_material : 'Label ' + data.barcode) +
                            ' sudah ada di form.', 'warning');
                        return;
                    }

                    // Utamakan baris (mis. dari BON) dengan material yang sama & belum ada label,
                    // lalu baris yang materialnya masih kosong, kalau tidak ada buat baris baru.
                    let row = rows.find(r => r.querySelector('[name="material_id[]"]').value == data.material_id &&
                            !r.querySelector('.input-label-id').value) ||
                        rows.find(r => !r.querySelector('[name="material_id[]"]').value);
                    if (!row) row = addRow();

                    isiBaris(row, data);
                    tampilPesan(data.tipe === 'material'
                        ? 'Ditambahkan: ' + data.nama_material + '. Pilih No Batch lalu isi qty-nya.'
                        : 'Ditambahkan: ' + data.nama_material + ' (batch ' + (data.no_batch || '-') + '). Isi qty-nya.', 'success');
                } catch (e) {
                    console.error(e);
                    tampilPesan('Gagal menghubungi server.', 'danger');
                } finally {
                    input.value = '';
                }
            }

            // Scanner USB mengetik kode lalu menekan Enter; jangan sampai form ter-submit.
            input.addEventListener('keydown', e => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    prosesScan(input.value);
                }
            });
            document.getElementById('btnScan').addEventListener('click', () => prosesScan(input.value));

            // Ganti material manual berarti label hasil scan tidak berlaku lagi.
            document.getElementById('detail').addEventListener('change', e => {
                if (e.target.name === 'material_id[]') {
                    const row = e.target.closest('.material-row');
                    row.querySelector('.input-label-id').value = '';
                    row.querySelector('.label-scan').innerHTML = '';
                }
            });

            // Kamera (HP / laptop). Butuh HTTPS atau localhost dan koneksi internet untuk memuat library.
            let scanner = null;
            const box = document.getElementById('kameraBox');

            function muatLibrary() {
                return new Promise((resolve, reject) => {
                    if (window.Html5Qrcode) return resolve();
                    const s = document.createElement('script');
                    s.src = 'https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js';
                    s.onload = resolve;
                    s.onerror = () => reject(new Error('Library kamera gagal dimuat (cek koneksi internet).'));
                    document.head.appendChild(s);
                });
            }

            async function tutupKamera() {
                if (scanner) {
                    try { await scanner.stop(); } catch (e) {}
                    scanner = null;
                }
                box.style.display = 'none';
            }

            document.getElementById('btnKamera').addEventListener('click', async () => {
                try {
                    await muatLibrary();
                    box.style.display = 'block';
                    if (scanner) return;
                    scanner = new Html5Qrcode('kameraReader');
                    await scanner.start(
                        { facingMode: 'environment' },
                        { fps: 10, qrbox: 220 },
                        async (teks) => {
                            await tutupKamera();
                            prosesScan(teks);
                        }
                    );
                } catch (e) {
                    await tutupKamera();
                    tampilPesan(e.message || 'Kamera tidak bisa dibuka. Pastikan izin kamera diberikan dan halaman dibuka lewat HTTPS.', 'danger');
                }
            });
            document.getElementById('btnTutupKamera').addEventListener('click', tutupKamera);
        })();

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

            document.querySelectorAll(".btn-view").forEach(button => {

                button.addEventListener("click", function() {

                    let id = this.dataset.id;

                    fetch(@json(\App\Support\Rute::ke('barang-keluar.detail', '__ID__')).replace('__ID__', id))
                        .then(response => response.json())
                        .then(data => {

                            // HEADER
                            document.getElementById("detailTanggal").innerText = data.tanggal;
                            document.getElementById("detailBON").innerText = data.no_bon;
                            document.getElementById("detailPemohon").innerText = data.pemohon;
                            // document.getElementById("detailTanggalJamKeluar").innerText = data.created_at ?? "-";

                            // GOOD ISSUE (ambil dari detail pertama)
                            let goodIssue = data.details.length > 0 ?
                                data.details[0].good_issue :
                                '-';

                            // document.getElementById("detailGoodIssue").innerText = goodIssue ??
                            //     '-';

                            // TABLE DETAIL
                            let tbody = document.getElementById("detailBodyKeluar");
                            tbody.innerHTML = "";

                            data.details.forEach(item => {
                                tbody.innerHTML += `
                                <tr>
                                    <td>${item.material.nama_material}</td>
                                    <td>${item.qty}</td>
                                    <td>${item.satuan ?? '-'}</td>

                                    <td>${item.modul ?? '-'}</td>

                                    <td>${item.order_rsv ?? '-'}</td>
                                    <td>${item.good_issue ?? '-'}</td>

                                    <td>${item.cc ?? '-'}</td>
                                    <td>${item.gl ?? '-'}</td>

                                    <td>${item.material_sap ?? '-'}</td>
                                    <td>${item.sloc ?? '-'}</td>
                                    <td>${item.no_batch ?? '-'}</td>
                                </tr>`;
                            });


                            let modal = new bootstrap.Modal(
                                document.getElementById('modalDetailKeluar')
                            );

                            modal.show();
                        })
                        .catch(error => {
                            console.error("Error:", error);
                            alert("Gagal mengambil data detail.");
                        });

                });

            });
        });
    </script>
@endsection
