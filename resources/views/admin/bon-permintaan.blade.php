@extends('admin.layout')

@section('content')
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                @php $bisaBuatBon = \App\Models\BonPermintaan::userBisaBuat(auth()->user()); @endphp

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form input hanya untuk STAFF (pemohon); role lain hanya melihat histori & approve --}}
                @if ($bisaBuatBon)
                <h4 class="card-title">Input Bon Permintaan</h4>

                <form class="forms-sample" action="{{ \App\Models\BonPermintaan::rute('store') }}" method="POST">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" required>
                        </div>

                        <div class="col-md-8">
                            <label>Pemohon</label>
                            {{-- Pemohon = user yang sedang login (diisi otomatis, tidak bisa diubah) --}}
                            <input type="text" class="form-control bg-light" value="{{ auth()->user()->name }}" readonly>
                            <small class="text-muted">Otomatis diisi sesuai akun yang login.</small>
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

                                {{-- Material diambil dari Master Material; satuan & stok terisi otomatis --}}
                                <div class="col-lg-3 col-md-6 col-12">
                                    <label>Material</label>
                                    <select name="material_id[]" class="form-select pilih-material" required>
                                        <option value="">-- Pilih Material --</option>
                                        @foreach ($materials as $m)
                                            <option value="{{ $m->id }}" data-satuan="{{ $m->satuan }}"
                                                data-stok="{{ \App\Support\Qty::format($m->stok, $m->satuan) }}"
                                                data-no="{{ $m->no_material }}">
                                                {{ $m->nama_material }}{{ $m->no_material ? ' (' . $m->no_material . ')' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted info-stok">&nbsp;</small>
                                </div>

                                <div class="col-lg-2 col-md-4 col-6">
                                    <label>Kode SAP</label>
                                    <input type="text" name="kode_barang_sap[]" class="form-control">
                                </div>

                                <div class="col-lg-1 col-md-4 col-6">
                                    <label>Satuan</label>
                                    <input type="text" class="form-control bg-light isi-satuan" placeholder="-" readonly>
                                </div>

                                <div class="col-lg-1 col-md-4 col-6">
                                    <label>Volume</label>
                                    <input type="number" name="volume[]" class="form-control" step="any" min="0.001" required>
                                </div>

                                <div class="col-lg-2 col-md-4 col-6">
                                    <label>Production Order</label>
                                    <input type="text" name="production_order[]" class="form-control">
                                </div>

                                <div class="col-lg-2 col-md-4 col-6">
                                    <label>Produk</label>
                                    <input type="text" name="keperluan_produk[]" class="form-control">
                                </div>

                                <div class="col-lg-1 col-md-4 col-12 d-flex align-items-end gap-1">
                                    <button type="button" class="btn btn-outline-warning btn-reset-baris" onclick="resetRow(this)"
                                        title="Kosongkan isian baris ini" aria-label="Reset baris">
                                        <i class="mdi mdi-refresh"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger btn-hapus" onclick="removeRow(this)"
                                        title="Hapus baris ini" aria-label="Hapus baris">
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

                    <button type="button" onclick="resetSemuaMaterial()" class="btn btn-outline-warning"
                        title="Kosongkan semua baris Detail Material">
                        <i class="mdi mdi-refresh"></i> Reset Semua
                    </button>

                    <br><br>

                    <button type="submit" class="btn btn-primary">
                        Simpan BON Permintaan
                    </button>
                </form>
                @else
                    <div class="alert alert-info d-flex gap-2 align-items-start">
                        <i class="mdi mdi-information-outline fs-5 lh-1"></i>
                        <span>Bon Permintaan dibuat oleh <strong>Staff (pemohon)</strong>. Di halaman ini Anda dapat
                            melihat histori dan melakukan approval sesuai tahapan.</span>
                    </div>
                @endif

                <div class="card-body">
                    <h4 class="card-title">Histori BON Permintaan</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered text-center" data-tabel
                            data-placeholder="Cari tanggal / nomor BON / pemohon / status...">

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
                                            <span class="badge {{ $b->statusBadge() }}">{{ $b->statusApproval() }}</span>
                                        </td>

                                        <td>
                                            <button class="btn btn-outline-primary btn-sm btn-view"
                                                data-id="{{ $b->id }}">
                                                View
                                            </button>

                                            <a href="{{ \App\Models\BonPermintaan::rute('print', $b->id) }}"
                                                class="btn btn-outline-success btn-sm" target="_blank">

                                                Print

                                            </a>

                                            {{-- Approval bertingkat: Pemohon -> Kasie Pemohon -> Kasie PPIC -> Manager --}}
                                            @if ($b->canBeApprovedBy(auth()->user()))
                                                <form action="{{ \App\Models\BonPermintaan::rute('approve', $b->id) }}"
                                                    method="POST" class="d-inline"
                                                    data-konfirmasi="approve"
                                                    data-judul="Approve {{ $b->nextApprovalStep()['label'] }}?"
                                                    data-pesan="Setujui BON {{ $b->nomor }} (pemohon: {{ $b->pemohon }})?"
                                                    data-info="Setelah disetujui, BON diteruskan ke tahap approval berikutnya.">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success btn-sm">
                                                        Approve {{ $b->nextApprovalStep()['label'] }}
                                                    </button>
                                                </form>
                                            @endif

                                            {{-- Hapus: hanya Admin / pembuat, sebelum disetujui Manager --}}
                                            @if ($b->isDeletable() && (strtoupper(auth()->user()->role) == 'ADMIN' || $b->user_id == auth()->id()))
                                                <form action="{{ \App\Models\BonPermintaan::rute('destroy', $b->id) }}"
                                                    method="POST" class="d-inline"
                                                    data-konfirmasi="hapus"
                                                    data-judul="Hapus BON?"
                                                    data-pesan="BON {{ $b->nomor }} beserta detail materialnya akan dihapus."
                                                    data-info="Tindakan ini tidak bisa dibatalkan.">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif

                                            @if (strtoupper(auth()->user()->role) == 'ADMIN' && $b->isFullyApproved() && !$b->barangKeluar)
                                                <a href="{{ \App\Support\Rute::ke('barang-keluar.create', $b->id) }}"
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
            newRow.querySelectorAll("select").forEach(el => el.selectedIndex = 0);
            newRow.querySelector('.info-stok').innerHTML = '&nbsp;';

            container.appendChild(newRow);

        }

        // Pilih material -> satuan & info stok terisi otomatis dari Master Material
        document.addEventListener('change', function(e) {
            if (!e.target.classList.contains('pilih-material')) return;

            const row = e.target.closest('.material-row');
            const opsi = e.target.selectedOptions[0];
            const dipilih = e.target.value !== '';

            row.querySelector('.isi-satuan').value = dipilih ? (opsi.dataset.satuan || '-') : '';
            // PCS/UNIT = bilangan bulat, KG/TON/LITER = boleh desimal
            const vol = row.querySelector('[name="volume[]"]');
            vol.step = dipilih ? window.stepQty(opsi.dataset.satuan) : 'any';
            vol.min = vol.step === '1' ? '1' : '0.001';
            row.querySelector('.info-stok').textContent = dipilih ?
                `Stok saat ini: ${opsi.dataset.stok} ${opsi.dataset.satuan || ''}` : ' ';
        });

        // Kosongkan isian satu baris material (termasuk satuan & info stok)
        function kosongkanBaris(row) {
            row.querySelectorAll('input').forEach(el => el.value = '');
            row.querySelectorAll('select').forEach(el => el.selectedIndex = 0);
            row.querySelector('.info-stok').innerHTML = '&nbsp;';
            row.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        }

        function barisTerisi(row) {
            return [...row.querySelectorAll('input:not([readonly]), select')].some(el => el.value.trim() !== '');
        }

        async function resetRow(button) {
            const row = button.closest('.material-row');

            if (!barisTerisi(row)) return; // sudah kosong

            if (await konfirmasi({
                    tipe: 'reset',
                    judul: 'Reset baris material?',
                    pesan: 'Isian di baris ini (material, kode SAP, volume, production order, produk, keterangan) akan dikosongkan.',
                })) {
                kosongkanBaris(row);
            }
        }

        async function resetSemuaMaterial() {
            const rows = [...document.getElementById('detail-material').querySelectorAll('.material-row')];

            if (rows.length === 1 && !barisTerisi(rows[0])) return;

            if (await konfirmasi({
                    tipe: 'reset',
                    judul: 'Reset semua Detail Material?',
                    pesan: `Semua isian di ${rows.length} baris material akan dikosongkan dan disisakan 1 baris kosong.`,
                    info: 'Tanggal, Pemohon, Kepala Seksi, PPIC, dan Manager tidak ikut direset.',
                })) {
                rows.slice(1).forEach(row => row.remove());
                kosongkanBaris(rows[0]);
            }
        }

        async function removeRow(button) {

            if (document.querySelectorAll('.material-row').length <= 1) {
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

                    fetch(@json(\App\Models\BonPermintaan::rute('detail', '__ID__')).replace('__ID__', id))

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

                                    <td>${window.formatQty(item.volume, item.satuan)}</td>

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
