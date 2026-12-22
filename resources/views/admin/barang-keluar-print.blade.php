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
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid black;
            padding: 4px;
            text-align: center;
        }

        .header td {
            border: none;
        }

        .no-border td {
            border: none;
        }

        .approval td {
            border: none;
            text-align: center;
        }

        .title {
            text-align: center;
            font-weight: bold;
            margin-top: 5px;
            margin-bottom: 10px;
        }

        .small {
            font-size: 10px;
        }

        .small table {
            font-size: 8px;
        }

        .small th {
            background: #eee;
        }
    </style>

</head>

<body>


    {{-- HEADER PERUSAHAAN --}}
    <table class="header">

        <tr>

            <td width="120">
                <img src="{{ public_path('/images/logo-primary.png') }}" width="90">
            </td>

            <td>

                <p><b>PT WASKITA BETON PRECAST TBK</b><br>
                    Operational Unit Precast & Post Tension<br>
                    Plant Gasing
                </p>
            </td>

            <td align="right" width="160">
                FPWP-DAN-02-07<br>
                Rev : 06, November 2024
            </td>

        </tr>

    </table>


    <div class="title">
        BON PENGELUARAN BARANG GUDANG
    </div>



    <table class="no-border">

        <tr>

            <td width="50%">
                Nomor : {{ $keluar->no_bon }}
            </td>

            <td>
                Nomor Bon Permintaan Barang Gudang : {{ $keluar->bonPermintaan->nomor ?? '-' }}
            </td>

        </tr>

        <tr>

            <td>
                Tanggal : {{ $keluar->tanggal }}
            </td>

            <td>
                Tanggal Bon Permintaan Barang Gudang : {{ $keluar->bonPermintaan->tanggal ?? '-' }}
            </td>

        </tr>

    </table>


    <br>


    {{-- TABEL MATERIAL --}}
    <table>

        <thead>

            <tr>

                <th rowspan="2">No</th>
                <th rowspan="2">Kode Barang SAP</th>
                <th rowspan="2">Nama Barang</th>
                <th rowspan="2">Satuan</th>

                <th colspan="2">Volume</th>

                <th rowspan="2">No. Production Order</th>

                <th colspan="2">Keperluan</th>

            </tr>

            <tr>

                <th>Permintaan</th>
                <th>Pengeluaran</th>

                <th>Produk</th>
                <th>Pemohon</th>

            </tr>

        </thead>

        <tbody>

            @foreach ($keluar->details as $i => $d)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $d->kode_sap ?? '-' }}</td>
                    <td>{{ $d->material->nama_material ?? '-' }}</td>
                    <td>{{ $d->satuan }}</td>
                    <td>{{ $d->permintaan ?? '-' }}</td>
                    <td>{{ \App\Support\Qty::format($d->qty, $d->satuan) }}</td>
                    <td>{{ $d->order_rsv ?? '-' }}</td>
                    <td>{{ $d->requirement ?? '-' }}</td>
                    <td>{{ $keluar->pemohon ?? '-' }}</td>
                </tr>
            @endforeach

        </tbody>

    </table>


    <br><br>


    {{-- APPROVAL --}}
    <table class="approval">

        <tr>

            <td width="25%">Menyetujui,</td>
            <td width="25%">Yang Menerima,</td>
            <td width="25%">Menyetujui,</td>
            <td width="25%">Yang Mengeluarkan,</td>

        </tr>

        <tr>
            <td align="center">
                @if ($keluar->approve_manager)
                    @php
                        $result = \Endroid\QrCode\Builder\Builder::create()
                            ->writer(new \Endroid\QrCode\Writer\PngWriter())
                            ->data('Approved Manager - ' . $keluar->manager)
                            ->size(80)
                            ->build();
                    @endphp
                    <img src="data:image/png;base64,{{ base64_encode($result->getString()) }}">
                @endif
            </td>
            <td align="center">
                @if ($keluar->approve_kasie_pemohon)
                    @php
                        $result = \Endroid\QrCode\Builder\Builder::create()
                            ->writer(new \Endroid\QrCode\Writer\PngWriter())
                            ->data('Approved Kasie Pemohon - ' . $keluar->kepala_seksi)
                            ->size(80)
                            ->build();
                    @endphp
                    <img src="data:image/png;base64,{{ base64_encode($result->getString()) }}">
                @endif
            </td>
            <td align="center">
                @if ($keluar->approve_kasie_ppic)
                    @php
                        $result = \Endroid\QrCode\Builder\Builder::create()
                            ->writer(new \Endroid\QrCode\Writer\PngWriter())
                            ->data('Approved Kasie PPIC - ' . $keluar->ppic)
                            ->size(80)
                            ->build();
                    @endphp
                    <img src="data:image/png;base64,{{ base64_encode($result->getString()) }}">
                @endif
            </td>
            <td align="center">
                @if ($keluar->approve_admin)
                    @php
                        $result = \Endroid\QrCode\Builder\Builder::create()
                            ->writer(new \Endroid\QrCode\Writer\PngWriter())
                            ->data('Approved Admin Gudang - ' . $keluar->admin)
                            ->size(80)
                            ->build();
                    @endphp
                    <img src="data:image/png;base64,{{ base64_encode($result->getString()) }}">
                @endif
            </td>
        </tr>

        <tr>
            <td align="center">
                ( {{ $keluar->bonPermintaan->manager ?? '-' }} )<br>
                Manager Unit Operasional
            </td>

            <td align="center">
                ( {{ $keluar->bonPermintaan->kepala_seksi ?? '-' }} )<br>
                Kepala Seksi Pemohon
            </td>

            <td align="center">
                ( {{ $keluar->bonPermintaan->ppic ?? '-' }} )<br>
                Kepala Seksi PPIC/Pengadaan
            </td>

            <td align="center">
                ( {{ $keluar->admin_gudang }} )<br>
                Pemohon
            </td>
        </tr>

    </table>


    <br>


    {{-- KETERANGAN --}}
    <div class="small">

        <b>Keterangan :</b>

        <table>
            <tr>
                <th width="5px">No</th>
                <th width="5px">Nama Jabatan</th>
                <th width="5px">Yang Mengeluarkan</th>
                <th width="5px">Menyetujui</th>
            </tr>

            {{-- PPIC --}}
            <tr>
                <td rowspan="2">1</td>
                <td rowspan="2">PPIC</td>
                <td>1. Unit Precast Plant</td>
                <td>1. Unit Precast Plant</td>
            </tr>
            <tr>
                <td>2. Unit Post Tension</td>
                <td>2. Unit Post Tension</td>
            </tr>


            {{-- Pengadaan --}}
            <tr>
                <td rowspan="6">2</td>
                <td rowspan="6">Pengadaan</td>
                <td>1. Unit Batching Plant</td>
                <td>1. Unit Batching Plant</td>
            </tr>

            <tr>
                <td>2. Unit Quarry</td>
                <td>2. Unit Quarry</td>
            </tr>

            <tr>
                <td>3. Unit Proyek</td>
                <td>3. Unit Proyek</td>
            </tr>

            <tr>
                <td>4. Unit Area Peralatan</td>
                <td>4. Unit Area Peralatan</td>
            </tr>

            <tr>
                <td>5. Workshop Peralatan</td>
                <td>5. Workshop Peralatan</td>
            </tr>

            <tr>
                <td>6. Laboratory & Admixture Plant</td>
                <td>6. Laboratory & Admixture Plant</td>
            </tr>

        </table>

        (*) Diambil dari volume dokumen Bon Permintaan Barang Gudang

    </div>
</body>

</html>
