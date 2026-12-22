@extends('admin.layout')

@section('title', 'Laporan Barang Keluar')

@php
    $num = fn ($v) => $v === null || $v === '' ? '-' : rtrim(rtrim(number_format((float) $v, 3, ',', '.'), '0'), ',');
    $queryExport = request()->only(['tanggal_dari', 'tanggal_sampai', 'material_id', 'status', 'q']);
@endphp

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div>
                    <h4 class="card-title mb-1">Laporan Barang Keluar</h4>
                    <small class="text-muted">Periode {{ $periode }}</small>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ \App\Support\Rute::ke('laporan.keluar.pdf', $queryExport) }}" class="btn btn-gradient-info btn-icon-text">
                        <i class="mdi mdi-file-pdf-box"></i> PDF
                    </a>
                    <a href="{{ \App\Support\Rute::ke('laporan.keluar.excel', $queryExport) }}" class="btn btn-gradient-success btn-icon-text">
                        <i class="mdi mdi-file-excel-outline"></i> Excel
                    </a>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            {{-- FILTER --}}
            <form method="GET" action="{{ \App\Support\Rute::ke('laporan.keluar') }}" class="row g-2 align-items-end mb-4">
                <div class="col-md-2">
                    <label class="form-label">Tanggal Dari</label>
                    <input type="date" name="tanggal_dari" value="{{ $filter['tanggal_dari'] ?? '' }}" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tanggal Sampai</label>
                    <input type="date" name="tanggal_sampai" value="{{ $filter['tanggal_sampai'] ?? '' }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Material</label>
                    <select name="material_id" class="form-select">
                        <option value="">Semua material</option>
                        @foreach ($materials as $m)
                            <option value="{{ $m->id }}" @selected(($filter['material_id'] ?? null) == $m->id)>
                                {{ $m->no_material }} - {{ $m->nama_material }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="selesai" @selected($filter['status'] === 'selesai')>Sudah di-approve Manager</option>
                        <option value="proses" @selected($filter['status'] === 'proses')>Masih proses approval</option>
                        <option value="semua" @selected($filter['status'] === 'semua')>Semua status</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Cari</label>
                    <input type="search" name="q" value="{{ $filter['q'] ?? '' }}" class="form-control"
                        placeholder="No BON, pemohon, Batch, Good Issue">
                </div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-primary"><i class="mdi mdi-filter"></i> Filter</button>
                    <a href="{{ \App\Support\Rute::ke('laporan.keluar') }}" class="btn btn-gradient-warning">
                        <i class="mdi mdi-reload"></i> Reset
                    </a>
                </div>
            </form>

            {{-- RINGKASAN --}}
            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="badge bg-info">{{ $jumlahDokumen }} dokumen</span>
                <span class="badge bg-secondary">{{ $rows->count() }} baris</span>
                @foreach ($totalPerSatuan as $satuan => $total)
                    <span class="badge bg-danger">Total {{ \App\Support\Qty::format($total, $satuan) }} {{ $satuan }}</span>
                @endforeach
            </div>

            <div class="table-responsive">
                <table class="table-custom table" data-tabel
                    data-placeholder="Cari no BON / material / batch / pemohon / admin...">
                    <thead class="text-center align-middle">
                        <tr class="bg-primary text-white">
                            <th>Tanggal</th>
                            <th>No. BON</th>
                            <th>Material</th>
                            <th>No Batch</th>
                            <th>Qty</th>
                            <th>UOM</th>
                            <th>Good Issue</th>
                            <th>Order / RSV</th>
                            <th>Project / Pemohon</th>
                            <th>Admin</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $item)
                            <tr>
                                <td class="text-nowrap">{{ $item->barangKeluar->tanggal ?? '-' }}</td>
                                <td class="text-nowrap">{{ $item->barangKeluar->no_bon ?? '-' }}</td>
                                <td class="text-start">{{ $item->material->nama_material ?? '-' }}</td>
                                <td>{{ $item->no_batch ?? '-' }}</td>
                                <td class="text-end fw-semibold">{{ \App\Support\Qty::format($item->qty, $item->satuan) }}</td>
                                <td>{{ $item->satuan ?? '-' }}</td>
                                <td>{{ $item->good_issue ?? '-' }}</td>
                                <td>{{ $item->order_rsv ?? '-' }}</td>
                                <td>{{ $item->barangKeluar->pemohon ?? '-' }}</td>
                                <td>{{ $item->barangKeluar->user->name ?? '-' }}</td>
                                <td>
                                    @if ($item->barangKeluar?->approve_manager)
                                        <span class="badge bg-success">Selesai</span>
                                    @else
                                        <span class="badge bg-warning">Menunggu approval</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center text-muted py-4">Tidak ada data barang keluar untuk filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
