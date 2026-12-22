@extends('admin.layout')

@section('title', 'Laporan Barang Masuk')

@php
    $num = fn ($v) => $v === null || $v === '' ? '-' : rtrim(rtrim(number_format((float) $v, 3, ',', '.'), '0'), ',');
    $queryExport = request()->only(['tanggal_dari', 'tanggal_sampai', 'material_id', 'supplier_id', 'q']);
@endphp

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div>
                    <h4 class="card-title mb-1">Laporan Barang Masuk</h4>
                    <small class="text-muted">Periode {{ $periode }}</small>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ \App\Support\Rute::ke('laporan.masuk.pdf', $queryExport) }}" class="btn btn-gradient-info btn-icon-text">
                        <i class="mdi mdi-file-pdf-box"></i> PDF
                    </a>
                    <a href="{{ \App\Support\Rute::ke('laporan.masuk.excel', $queryExport) }}" class="btn btn-gradient-success btn-icon-text">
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
            <form method="GET" action="{{ \App\Support\Rute::ke('laporan.masuk') }}" class="row g-2 align-items-end mb-4">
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
                    <label class="form-label">Vendor</label>
                    <select name="supplier_id" class="form-select">
                        <option value="">Semua vendor</option>
                        @foreach ($suppliers as $s)
                            <option value="{{ $s->id }}" @selected(($filter['supplier_id'] ?? null) == $s->id)>{{ $s->nama_supplier }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Cari</label>
                    <input type="search" name="q" value="{{ $filter['q'] ?? '' }}" class="form-control"
                        placeholder="No Surat Jalan, PO, GR, Batch, Kode SAP">
                </div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-primary"><i class="mdi mdi-filter"></i> Filter</button>
                    <a href="{{ \App\Support\Rute::ke('laporan.masuk') }}" class="btn btn-gradient-warning">
                        <i class="mdi mdi-reload"></i> Reset
                    </a>
                </div>
            </form>

            {{-- RINGKASAN --}}
            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="badge bg-info">{{ $jumlahDokumen }} dokumen</span>
                <span class="badge bg-secondary">{{ $rows->count() }} baris</span>
                @foreach ($totalPerSatuan as $satuan => $total)
                    <span class="badge bg-success">Total {{ \App\Support\Qty::format($total, $satuan) }} {{ $satuan }}</span>
                @endforeach
            </div>

            <div class="table-responsive">
                <table class="table-custom table" data-tabel
                    data-placeholder="Cari surat jalan / SAP / material / batch / vendor / PO...">
                    <thead class="text-center align-middle">
                        <tr class="bg-primary text-white">
                            <th rowspan="2">Tanggal</th>
                            <th rowspan="2">No Surat Jalan</th>
                            <th rowspan="2">Kode SAP</th>
                            <th rowspan="2">Material</th>
                            <th rowspan="2">No Batch</th>
                            <th rowspan="2">Bill Of Landing</th>
                            <th colspan="3">QTY</th>
                            <th colspan="4">DIMENSI</th>
                            <th rowspan="2">UOM</th>
                            <th rowspan="2">Vendor</th>
                            <th rowspan="2">PO Number</th>
                            <th rowspan="2">GR Number</th>
                            <th rowspan="2">Penerima</th>
                        </tr>
                        <tr class="bg-primary text-white">
                            <th>Qty</th>
                            <th>Input SAP</th>
                            <th>Timbangan</th>
                            <th>P</th>
                            <th>L</th>
                            <th>T</th>
                            <th>Total Vol</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $item)
                            <tr>
                                <td class="text-nowrap">{{ $item->barangMasuk->tanggal ?? '-' }}</td>
                                <td>{{ $item->barangMasuk->no_surat_jalan ?? '-' }}</td>
                                <td>{{ $item->kode_sap ?? '-' }}</td>
                                <td class="text-start">{{ $item->material->nama_material ?? '-' }}</td>
                                <td>{{ $item->no_batch ?? '-' }}</td>
                                <td>{{ $item->bill_of_landing ?? '-' }}</td>
                                <td class="text-end fw-semibold">{{ \App\Support\Qty::format($item->qty, $item->satuan) }}</td>
                                <td class="text-end">{{ $num($item->input_sap) }}</td>
                                <td class="text-end">{{ $num($item->timbangan) }}</td>
                                <td>{{ $item->panjang ?? '-' }}</td>
                                <td>{{ $item->lebar ?? '-' }}</td>
                                <td>{{ $item->tinggi ?? '-' }}</td>
                                <td>{{ $item->total_vol ?? '-' }}</td>
                                <td>{{ $item->satuan ?? '-' }}</td>
                                <td>{{ $item->barangMasuk->supplier->nama_supplier ?? '-' }}</td>
                                <td>{{ $item->barangMasuk->no_po ?? '-' }}</td>
                                <td>{{ $item->good_recipt ?? '-' }}</td>
                                <td>{{ $item->barangMasuk->user->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="18" class="text-center text-muted py-4">Tidak ada data barang masuk untuk filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
