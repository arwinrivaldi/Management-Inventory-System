@extends('admin.layout')

@php
    // Format angka: maksimal 3 desimal, tanpa nol di belakang (1.250,5)
    $fmt = function ($v) {
        $s = number_format((float) $v, 3, ',', '.');
        return rtrim(rtrim($s, '0'), ',');
    };
@endphp

@section('content')
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">
                        Kartu Stok
                        @isset($material)
                            <small class="text-muted">/ {{ $material->no_material }} - {{ $material->nama_material }}</small>
                        @endisset
                    </h4>
                    @isset($material)
                        <a href="{{ \App\Support\Rute::ke('kartu-stok.index', ['tanggal_dari' => $tanggalDari->toDateString(), 'tanggal_sampai' => $tanggalSampai->toDateString()]) }}"
                            class="btn btn-outline-secondary btn-sm d-print-none">
                            <i class="mdi mdi-arrow-left"></i> Kembali ke Ringkasan
                        </a>
                    @endisset
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FILTER --}}
                <form method="GET" action="{{ \App\Support\Rute::ke('kartu-stok.index') }}" class="row g-2 align-items-end mb-4 d-print-none">
                    <div class="col-md-4">
                        <label class="form-label">Material</label>
                        <select name="material_id" class="form-select">
                            <option value="">-- Ringkasan semua material --</option>
                            @foreach ($materials as $m)
                                <option value="{{ $m->id }}" @selected(isset($material) && $material->id == $m->id)>
                                    {{ $m->no_material }} - {{ $m->nama_material }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Dari</label>
                        <input type="date" name="tanggal_dari" class="form-control"
                            value="{{ $tanggalDari->toDateString() }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Sampai</label>
                        <input type="date" name="tanggal_sampai" class="form-control"
                            value="{{ $tanggalSampai->toDateString() }}">
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button class="btn btn-primary">
                            <i class="mdi mdi-filter"></i> Tampilkan
                        </button>
                        @isset($material)
                            <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                                <i class="mdi mdi-printer"></i>
                            </button>
                        @endisset
                    </div>
                </form>

                @isset($ringkasan)
                    {{-- RINGKASAN SEMUA MATERIAL --}}
                    <p class="text-muted">
                        Pilih material untuk melihat kartu stoknya. Tabel di bawah membandingkan stok di master material
                        dengan saldo pada log stok terakhir.
                    </p>
                    <div class="table-responsive">
                        <table class="table table-bordered" data-tabel
                            data-placeholder="Cari no / nama material / status...">
                            <thead class="table-dark">
                                <tr>
                                    <th>No Material</th>
                                    <th>Nama Material</th>
                                    <th class="text-end">Stok Master</th>
                                    <th class="text-end">Saldo Log Terakhir</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($ringkasan as $r)
                                    <tr>
                                        <td>{{ $r->material->no_material }}</td>
                                        <td>{{ $r->material->nama_material }}</td>
                                        <td class="text-end">{{ $fmt($r->stok, $r->material->satuan) }} {{ $r->material->satuan }}</td>
                                        <td class="text-end">
                                            {{ $r->saldo_log !== null ? $fmt($r->saldo_log, $r->material->satuan) : '-' }}
                                        </td>
                                        <td>
                                            @if ($r->saldo_log === null)
                                                <span class="badge bg-secondary">Belum ada transaksi</span>
                                            @elseif ($r->cocok)
                                                <span class="badge bg-success">Cocok</span>
                                            @else
                                                <span class="badge bg-danger">Tidak cocok</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ \App\Support\Rute::ke('kartu-stok.index', ['material_id' => $r->material->id, 'tanggal_dari' => $tanggalDari->toDateString(), 'tanggal_sampai' => $tanggalSampai->toDateString()]) }}"
                                                class="btn btn-sm btn-outline-primary">Kartu Stok</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endisset

                @isset($material)
                    {{-- HEADER KARTU STOK --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless mb-0">
                                <tr><th style="width: 140px">No Material</th><td>{{ $material->no_material }}</td></tr>
                                <tr><th>Nama Material</th><td>{{ $material->nama_material }}</td></tr>
                                <tr><th>Lokasi</th><td>{{ $material->lokasi ?? '-' }}</td></tr>
                                <tr><th>Periode</th><td>{{ $tanggalDari->format('d/m/Y') }} s/d {{ $tanggalSampai->format('d/m/Y') }}</td></tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless mb-0">
                                <tr><th style="width: 160px">Satuan</th><td>{{ $material->satuan ?? '-' }}</td></tr>
                                <tr><th>Minimum Stok</th><td>{{ $fmt($material->minimum_stock) }}</td></tr>
                                <tr><th>Stok Master Saat Ini</th><td><strong>{{ $fmt($material->stok) }}</strong></td></tr>
                            </table>
                        </div>
                    </div>

                    @if ($stokTidakCocok)
                        <div class="alert alert-danger">
                            <strong>Stok tidak cocok.</strong>
                            Stok di master material <strong>{{ $fmt($material->stok) }}</strong>, sedangkan saldo log stok
                            terakhir <strong>{{ $fmt($saldoLogTerakhir) }}</strong>. Lakukan Stock Opname untuk mengoreksi.
                        </div>
                    @endif

                    @if ($jumlahTidakNyambung > 0)
                        <div class="alert alert-warning">
                            Ada <strong>{{ $jumlahTidakNyambung }}</strong> baris yang stok sebelumnya tidak sama dengan saldo
                            baris sebelumnya (ditandai kuning). Biasanya karena stok pernah diubah tanpa melalui transaksi.
                        </div>
                    @endif

                    {{-- TABEL KARTU STOK --}}
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm" data-tabel
                            data-placeholder="Cari tanggal / tipe / no referensi / batch / user...">
                            <thead class="table-dark">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Tipe</th>
                                    <th>No Referensi</th>
                                    <th>No Batch</th>
                                    <th>Keterangan</th>
                                    <th class="text-end">Masuk</th>
                                    <th class="text-end">Keluar</th>
                                    <th class="text-end">Saldo</th>
                                    <th>User</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="table-light" data-tabel-tetap>
                                    <td>{{ $tanggalDari->format('d/m/Y') }}</td>
                                    <td colspan="6"><strong>Saldo Awal</strong></td>
                                    <td class="text-end"><strong>{{ $fmt($saldoAwal) }}</strong></td>
                                    <td></td>
                                </tr>

                                @forelse ($logs as $log)
                                    <tr @class(['table-warning' => $log->tidak_nyambung])>
                                        <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            @if ($log->tipe === 'MASUK')
                                                <span class="badge bg-success">Masuk</span>
                                            @elseif ($log->tipe === 'KELUAR')
                                                <span class="badge bg-danger">Keluar</span>
                                            @else
                                                <span class="badge bg-info">Opname</span>
                                            @endif
                                        </td>
                                        <td>{{ $log->nomor_referensi ?? '-' }}</td>
                                        <td>{{ $log->no_batch ?? '-' }}</td>
                                        <td>
                                            {{ $log->keterangan ?? '' }}
                                            @if ($log->tidak_nyambung)
                                                <small class="text-danger d-block">
                                                    Stok sebelum: {{ $fmt($log->stok_sebelum) }}
                                                </small>
                                            @endif
                                        </td>
                                        <td class="text-end">{{ $log->kolom_masuk ? $fmt($log->kolom_masuk) : '' }}</td>
                                        <td class="text-end">{{ $log->kolom_keluar ? $fmt($log->kolom_keluar) : '' }}</td>
                                        <td class="text-end">{{ $fmt($log->stok_sesudah) }}</td>
                                        <td>{{ $log->user->name ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">
                                            Tidak ada transaksi pada periode ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="5" class="text-end">Total Periode</th>
                                    <th class="text-end">{{ $fmt($totalMasuk) }}</th>
                                    <th class="text-end">{{ $fmt($totalKeluar) }}</th>
                                    <th class="text-end">{{ $fmt($saldoAkhir) }}</th>
                                    <th>Saldo Akhir</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endisset
            </div>
        </div>
    </div>
@endsection
