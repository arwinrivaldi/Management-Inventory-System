<?php
\SimpleSoftwareIO\QrCode\Facades\QrCode::format('png');
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <style>
        body {
            font-family: DejaVu Sans;
            font-size: 11px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 4px;
        }

        .header-table td {
            border: none;
        }

        .title {
            text-align: center;
            font-weight: bold;
            margin: 5px 0;
        }

        .small {
            font-size: 10px;
        }

        .no-border td {
            border: none;
        }

        .approval-table td {
            border: none;
            text-align: center;
        }
    </style>

</head>

<body>

    {{-- HEADER PERUSAHAAN --}}
    <table class="header-table">
        <tr>
            <td width="120">
                <img src="{{ public_path('/images/logo-primary.png') }}" width="90">
            </td>
            <td>
                <b>PT WASKITA BETON PRECAST TBK</b><br>
                Operational Unit Precast & Post Tension<br>
                Plant Gasing
            </td>
            <td width="160" align="right" class="small">

                FPWP-DAN-02-06<br>
                Rev : 06, November 2024
            </td>
        </tr>
    </table>


    <div class="title">
        BON PERMINTAAN BARANG GUDANG
    </div>


    <table class="no-border">

        <tr>

            <td width="50%">
                Nomor : {{ $bon->nomor }}
            </td>

            <td>
                Tanggal : {{ $bon->tanggal }}
            </td>

        </tr>

    </table>

    <br>


    {{-- TABEL BARANG --}}
    <table>

        <thead class="table-primary text-center">

            <tr>
                <th rowspan="2">No</th>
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
        <tbody>
            @foreach ($bon->details as $i => $d)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $d->kode_barang_sap }}</td>
                    <td>{{ $d->nama_barang }}</td>
                    <td>{{ $d->satuan }}</td>
                    <td>{{ $d->volume }}</td>
                    <td>{{ $d->production_order }}</td>
                    <td>{{ $d->keperluan_produk }}</td>
                    <td>{{ $d->keterangan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>


    <br><br>


    {{-- APPROVAL SECTION --}}
    <table class="approval-table">

        <tr>
            <td width="25%">Mengetahui</td>
            <td width="25%">Menyetujui</td>
            <td width="25%">Memverifikasi</td>
            <td width="25%">Yang Meminta</td>
        </tr>

        <tr>
            <td align="center">
                @if ($bon->approve_manager)
                    @php
                        $result = \Endroid\QrCode\Builder\Builder::create()
                            ->writer(new \Endroid\QrCode\Writer\PngWriter())
                            ->data('Approved Manager - ' . $bon->manager)
                            ->size(80)
                            ->build();
                    @endphp
                    <img src="data:image/png;base64,{{ base64_encode($result->getString()) }}">
                @endif
            </td>
            <td align="center">
                @if ($bon->approve_kasie_ppic)
                    @php
                        $result = \Endroid\QrCode\Builder\Builder::create()
                            ->writer(new \Endroid\QrCode\Writer\PngWriter())
                            ->data('Approved Kasie PPIC - ' . $bon->ppic)
                            ->size(80)
                            ->build();
                    @endphp
                    <img src="data:image/png;base64,{{ base64_encode($result->getString()) }}">
                @endif
            </td>
            <td align="center">
                @if ($bon->approve_kasie_pemohon)
                    @php
                        $result = \Endroid\QrCode\Builder\Builder::create()
                            ->writer(new \Endroid\QrCode\Writer\PngWriter())
                            ->data('Approved Kasie Pemohon - ' . $bon->kepala_seksi)
                            ->size(80)
                            ->build();
                    @endphp
                    <img src="data:image/png;base64,{{ base64_encode($result->getString()) }}">
                @endif
            </td>
            <td align="center">
                @if ($bon->approve_pemohon)
                    @php
                        $result = \Endroid\QrCode\Builder\Builder::create()
                            ->writer(new \Endroid\QrCode\Writer\PngWriter())
                            ->data('Approved Pemohon - ' . $bon->pemohon)
                            ->size(80)
                            ->build();
                    @endphp
                    <img src="data:image/png;base64,{{ base64_encode($result->getString()) }}">
                @endif
            </td>
        </tr>

        <tr>

            <td>
                ( {{ $bon->manager ?? '....................' }} )<br>
                Manajer Unit Operasional
            </td>

            <td>
                ( {{ $bon->ppic ?? '....................' }} )<br>
                Kepala Seksi PPIC/Pengadaan
            </td>

            <td>
                ( {{ $bon->kepala_seksi ?? '....................' }} )<br>
                Kepala Seksi Pemohon
            </td>

            <td>
                ( {{ $bon->pemohon ?? '....................' }} )<br>
                Pemohon
            </td>

        </tr>

    </table>


    <br>


    {{-- KETERANGAN --}}
    <div class="small">

        <b>Keterangan :</b>

        <ol>
            <li>Wajib melampirkan SSP jika material utama produksi</li>
            <li>Permintaan barang non produksi kolom bagian keperluan ditulis "Non Produksi"</li>
        </ol>

    </div>

</body>

</html>
