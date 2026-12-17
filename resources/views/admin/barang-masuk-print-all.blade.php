<!DOCTYPE html>
<html>

<head>
    <title>Print All QR Material</title>
    <style>
        body {
            font-family: Arial;
        }

        .label-container {
            display: flex;
            flex-wrap: wrap;
        }

        .label {
            width: 250px;
            border: 1px solid #000;
            padding: 10px;
            margin: 10px;
            text-align: center;
        }
    </style>
</head>

<body onload="window.print()">

    <h3>Print QR NO PO- {{ $barangMasuk->no_po }}</h3>

    <div class="label-container">
        @foreach ($barangMasuk->details as $detail)
            <div class="label">

                {!! QrCode::size(120)->generate(rtrim(config('app.url'), '/') . route('admin.barang-masuk.scan-material', $detail->barcode, false)) !!}
                <p><strong>{{ $detail->material->nama_material }}</strong></p>
                <p>{{ $detail->barcode }}</p>
                <p>Batch: {{ $detail->no_batch }}</p>
                <p>
                    {{ $detail->total_vol ?? '-' }}
                    {{ $detail->satuan ?? '' }}
                </p>
                <img src="/images/logo-primary.png" alt="logo" style="max-width: 80px;" />

            </div>
        @endforeach

    </div>

</body>

</html>
