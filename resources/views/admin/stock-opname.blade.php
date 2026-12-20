@extends('admin.layout')

@php
    use App\Models\StockOpname;

    $fmt = function ($v) {
        $s = number_format((float) $v, 3, ',', '.');
        return rtrim(rtrim($s, '0'), ',');
    };
    $user = auth()->user();
    $bisaInput = StockOpname::userBisaInput($user);
    $bisaApprove = StockOpname::userBisaApprove($user);
@endphp

@section('content')
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Stock Opname</h4>
                <p class="text-muted mb-4">
                    Admin menginput hasil hitung fisik, stok sistem diambil otomatis saat disimpan. Stok baru berubah
                    setelah di-approve Manager, dan setiap penyesuaian tercatat di Kartu Stok sebagai tipe Opname.
                </p>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($bisaApprove && $jumlahPending > 0)
                    <div class="alert alert-info">
                        Ada <strong>{{ $jumlahPending }}</strong> baris stock opname yang menunggu approval Anda.
                    </div>
                @endif

                {{-- FORM INPUT --}}
                @if ($bisaInput)
                    <form method="POST" action="{{ \App\Support\Rute::ke('stock-opname.store') }}" id="formOpname" class="mb-5"
                        data-konfirmasi="simpan" data-judul="Simpan stock opname?"
                        data-pesan="Hasil hitung fisik akan disimpan sebagai pengajuan."
                        data-info="Stok baru berubah setelah di-approve Manager.">
                        @csrf
                        <div class="table-responsive">
                            <table class="table table-bordered" id="tabelInput">
                                <thead class="table-light">
                                    <tr>
                                        <th style="min-width: 280px">Material</th>
                                        <th class="text-end" style="width: 140px">Stok Sistem</th>
                                        <th style="width: 160px">Qty Fisik</th>
                                        <th class="text-end" style="width: 140px">Selisih</th>
                                        <th>Keterangan</th>
                                        <th style="width: 60px"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $oldItems = old('items', [['material_id' => '', 'qty_fisik' => '', 'keterangan' => '']]); @endphp
                                    @foreach (array_values($oldItems) as $i => $item)
                                        <tr class="baris-opname">
                                            <td>
                                                <select name="items[{{ $i }}][material_id]" class="form-select pilih-material" required>
                                                    <option value="">-- Pilih material --</option>
                                                    @foreach ($materials as $m)
                                                        @php $pending = in_array($m->id, $materialPending); @endphp
                                                        <option value="{{ $m->id }}" data-stok="{{ (float) $m->stok }}"
                                                            data-satuan="{{ $m->satuan }}"
                                                            @selected(($item['material_id'] ?? '') == $m->id)
                                                            @disabled($pending)>
                                                            {{ $m->no_material }} - {{ $m->nama_material }}
                                                            {{ $pending ? '(opname pending)' : '' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td class="text-end align-middle stok-sistem">-</td>
                                            <td>
                                                <input type="number" step="0.001" min="0" name="items[{{ $i }}][qty_fisik]"
                                                    class="form-control qty-fisik" value="{{ $item['qty_fisik'] ?? '' }}" required>
                                            </td>
                                            <td class="text-end align-middle selisih">-</td>
                                            <td>
                                                <input type="text" name="items[{{ $i }}][keterangan]" class="form-control"
                                                    maxlength="500" value="{{ $item['keterangan'] ?? '' }}"
                                                    placeholder="Opsional, mis. barang rusak">
                                            </td>
                                            <td class="text-center align-middle">
                                                <button type="button" class="btn btn-sm btn-outline-danger hapus-baris" title="Hapus baris">
                                                    <i class="mdi mdi-close"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="button" class="btn btn-outline-primary" id="tambahBaris">
                                <i class="mdi mdi-plus"></i> Tambah Material
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="mdi mdi-content-save"></i> Simpan Stock Opname
                            </button>
                        </div>
                    </form>
                @endif

                {{-- FILTER --}}
                <form method="GET" action="{{ \App\Support\Rute::ke('stock-opname.index') }}" class="row g-2 align-items-end mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua status</option>
                            @foreach (['PENDING' => 'Pending', 'APPROVED' => 'Approved', 'REJECTED' => 'Rejected'] as $val => $label)
                                <option value="{{ $val }}" @selected(request('status') === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Cari</label>
                        <input type="text" name="q" class="form-control" value="{{ request('q') }}"
                            placeholder="Nomor opname, no / nama material">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-secondary"><i class="mdi mdi-filter"></i> Filter</button>
                    </div>
                </form>

                {{-- DAFTAR OPNAME --}}
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="table-dark">
                            <tr>
                                <th>Nomor</th>
                                <th>Tanggal</th>
                                <th>Material</th>
                                <th class="text-end">Sistem</th>
                                <th class="text-end">Fisik</th>
                                <th class="text-end">Selisih</th>
                                <th>Keterangan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($opnames as $o)
                                @php $selisih = (float) $o->selisih; @endphp
                                <tr>
                                    <td>{{ $o->nomor ?? 'SO #' . $o->id }}</td>
                                    <td>
                                        {{ $o->created_at?->format('d/m/Y H:i') }}
                                        <small class="d-block text-muted">{{ $o->user->name ?? '-' }}</small>
                                    </td>
                                    <td>
                                        {{ $o->material->no_material ?? '-' }}
                                        <small class="d-block text-muted">{{ $o->material->nama_material ?? '' }}</small>
                                    </td>
                                    <td class="text-end">{{ $fmt($o->qty_sistem) }}</td>
                                    <td class="text-end">{{ $fmt($o->qty_fisik) }}</td>
                                    <td @class([
                                        'text-end fw-bold',
                                        'text-success' => $selisih > 0,
                                        'text-danger' => $selisih < 0,
                                    ])>
                                        {{ $selisih > 0 ? '+' : '' }}{{ $fmt($selisih) }}
                                    </td>
                                    <td>
                                        {{ $o->keterangan }}
                                        @if ($o->isPending() && $o->material && abs((float) $o->material->stok - (float) $o->qty_sistem) > 0.0005)
                                            <small class="d-block text-warning">
                                                Stok sekarang {{ $fmt($o->material->stok) }} (berubah sejak input).
                                                Saat approve, selisih {{ $fmt($selisih) }} ditambahkan ke stok sekarang.
                                            </small>
                                        @endif
                                        @if ($o->catatan_approval)
                                            <small class="d-block text-muted">Catatan: {{ $o->catatan_approval }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($o->status === 'PENDING')
                                            <span class="badge bg-warning text-dark">Menunggu Manager</span>
                                        @elseif ($o->status === 'APPROVED')
                                            <span class="badge bg-success">Approved</span>
                                        @else
                                            <span class="badge bg-danger">Rejected</span>
                                        @endif
                                        @if ($o->approver)
                                            <small class="d-block text-muted">
                                                {{ $o->approver->name }}, {{ $o->approved_at?->format('d/m/Y H:i') }}
                                            </small>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        @if ($o->canBeApprovedBy($user))
                                            <form method="POST" action="{{ \App\Support\Rute::ke('stock-opname.approve', $o->id) }}" class="d-inline"
                                                data-konfirmasi="approve" data-judul="Approve stock opname?"
                                                data-pesan="Approve opname {{ $o->material->no_material ?? '' }} - {{ $o->material->nama_material ?? '' }}?"
                                                data-info="Stok akan disesuaikan {{ $selisih > 0 ? '+' : '' }}{{ $fmt($selisih) }} dan tercatat di Kartu Stok.">
                                                @csrf
                                                <button class="btn btn-sm btn-success">Approve</button>
                                            </form>
                                            @if ($o->nomor)
                                                <form method="POST" action="{{ \App\Support\Rute::ke('stock-opname.approve', $o->id) }}" class="d-inline"
                                                    data-konfirmasi="approve" data-judul="Approve semua?"
                                                    data-pesan="Approve SEMUA baris pending pada {{ $o->nomor }}?"
                                                    data-info="Stok setiap material pada dokumen ini akan disesuaikan sekaligus.">
                                                    @csrf
                                                    <input type="hidden" name="semua" value="1">
                                                    <button class="btn btn-sm btn-outline-success">Approve semua {{ $o->nomor }}</button>
                                                </form>
                                            @endif
                                            <form method="POST" action="{{ \App\Support\Rute::ke('stock-opname.reject', $o->id) }}" class="d-inline"
                                                data-konfirmasi="reject" data-judul="Reject stock opname?"
                                                data-pesan="Tolak opname {{ $o->material->no_material ?? '' }} - {{ $o->material->nama_material ?? '' }}? Stok tidak akan berubah."
                                                data-alasan="catatan_approval">
                                                @csrf
                                                <input type="hidden" name="catatan_approval">
                                                <button class="btn btn-sm btn-outline-danger">Reject</button>
                                            </form>
                                        @endif
                                        @if ($o->canBeDeletedBy($user))
                                            <form method="POST" action="{{ \App\Support\Rute::ke('stock-opname.destroy', $o->id) }}" class="d-inline"
                                                data-konfirmasi="hapus" data-judul="Hapus stock opname?"
                                                data-pesan="Data opname {{ $o->material->no_material ?? '' }} - {{ $o->material->nama_material ?? '' }} akan dihapus."
                                                data-info="Tindakan ini tidak bisa dibatalkan.">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-secondary">Hapus</button>
                                            </form>
                                        @endif
                                        @if ($o->status === 'APPROVED' && $o->material)
                                            <a class="btn btn-sm btn-outline-primary"
                                                href="{{ \App\Support\Rute::ke('kartu-stok.index', ['material_id' => $o->material_id, 'tanggal_dari' => $o->approved_at?->toDateString(), 'tanggal_sampai' => now()->toDateString()]) }}">
                                                Kartu Stok
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">Belum ada data stock opname.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $opnames->links() }}
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const fmt = (v) => Number(v).toLocaleString('id-ID', { maximumFractionDigits: 3 });

            const tbody = document.querySelector('#tabelInput tbody');
            if (!tbody) return;

            function hitung(row) {
                const opt = row.querySelector('.pilih-material').selectedOptions[0];
                const stokCell = row.querySelector('.stok-sistem');
                const selisihCell = row.querySelector('.selisih');
                const fisik = row.querySelector('.qty-fisik').value;

                if (!opt || !opt.value) {
                    stokCell.textContent = '-';
                    selisihCell.textContent = '-';
                    selisihCell.className = 'text-end align-middle selisih';
                    return;
                }

                const stok = parseFloat(opt.dataset.stok || 0);
                stokCell.textContent = fmt(stok) + ' ' + (opt.dataset.satuan || '');

                if (fisik === '') {
                    selisihCell.textContent = '-';
                    selisihCell.className = 'text-end align-middle selisih';
                    return;
                }

                const selisih = Math.round((parseFloat(fisik) - stok) * 1000) / 1000;
                selisihCell.textContent = (selisih > 0 ? '+' : '') + fmt(selisih);
                selisihCell.className = 'text-end align-middle selisih fw-bold ' +
                    (selisih > 0 ? 'text-success' : selisih < 0 ? 'text-danger' : '');
            }

            function reindex() {
                tbody.querySelectorAll('.baris-opname').forEach((row, i) => {
                    row.querySelectorAll('[name^="items["]').forEach((el) => {
                        el.name = el.name.replace(/^items\[\d+\]/, 'items[' + i + ']');
                    });
                });
            }

            tbody.addEventListener('change', (e) => hitung(e.target.closest('tr')));
            tbody.addEventListener('input', (e) => hitung(e.target.closest('tr')));

            tbody.addEventListener('click', (e) => {
                const btn = e.target.closest('.hapus-baris');
                if (!btn) return;
                if (tbody.querySelectorAll('.baris-opname').length === 1) {
                    btn.closest('tr').querySelectorAll('input, select').forEach((el) => (el.value = ''));
                    hitung(btn.closest('tr'));
                    return;
                }
                btn.closest('tr').remove();
                reindex();
            });

            document.getElementById('tambahBaris').addEventListener('click', () => {
                const baru = tbody.querySelector('.baris-opname').cloneNode(true);
                baru.querySelectorAll('input, select').forEach((el) => (el.value = ''));
                tbody.appendChild(baru);
                reindex();
                hitung(baru);
            });

            tbody.querySelectorAll('.baris-opname').forEach(hitung);
        })();
    </script>
@endsection
