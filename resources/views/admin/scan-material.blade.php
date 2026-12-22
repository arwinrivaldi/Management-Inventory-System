@extends('admin.layout')

@section('content')
    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                Hasil Scan QR
            </div>

            <div class="card-body">
                <div>
                    <img src="/images/logo-primary.png" alt="logo" style="max-width: 80px;" />
                </div>
                <br>
                <h4>{{ $detail->material->nama_material }}</h4>

                <div class="alert alert-info py-2 d-inline-block">
                    <i class="mdi mdi-map-marker"></i>
                    <strong>Lokasi :</strong> {{ $detail->material->lokasi ?: 'Belum diatur' }}
                </div>

                <p><strong>Vendor :</strong> {{ $detail->barangMasuk->supplier->nama_supplier ?? '-' }}</p>
                <p><strong>No PO :</strong> {{ $detail->barangMasuk->no_po }}</p>
                <p><strong>GR Number :</strong> {{ $detail->good_recipt }}</p>
                <p><strong>Batch :</strong> {{ $detail->no_batch }}</p>
                <p><strong>Total Stock :</strong> {{ \App\Support\Qty::format($detail->material->stok, $detail->material->satuan ?? $detail->satuan) }}
                    {{ $detail->satuan ?? '-' }} </p>
                <p><strong>Barcode :</strong> {{ $detail->barcode }}</p>
            </div>
        </div>

    </div>
@endsection
