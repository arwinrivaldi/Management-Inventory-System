<!DOCTYPE html>
<html>

<head>
    <title>Print QR</title>
    <style>
        body {
            text-align: center;
            font-family: Arial;
        }

        .box {
            border: 1px solid #000;
            padding: 15px;
            width: 300px;
            margin: auto;
        }
    </style>
</head>

<body onload="window.print()">

    <div class="box">
        <h4>{{ $detail->material->nama_material }}</h4>

        {!! QrCode::size(200)->generate($url) !!}

        <p>{{ $detail->barcode }}</p>
        <p>Batch: {{ $detail->no_batch }}</p>
        <p>UOM: {{ $detail->satuan }}</p>
    </div>

</body>

</html>
