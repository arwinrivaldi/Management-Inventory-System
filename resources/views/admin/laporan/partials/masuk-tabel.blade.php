{{-- Tabel Laporan Barang Masuk untuk PDF dan Excel --}}
@php
    $num = fn ($v) => $v === null || $v === '' ? '' : rtrim(rtrim(number_format((float) $v, 3, ',', '.'), '0'), ',');
@endphp

@include('admin.laporan.partials.header', ['judul' => 'Laporan Barang Masuk'])

<table border="1" width="100%" cellspacing="0" cellpadding="3">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>No Surat Jalan</th>
            <th>Kode SAP</th>
            <th>Material</th>
            <th>No Batch</th>
            <th>Bill Of Landing</th>
            <th>Qty</th>
            <th>Input SAP</th>
            <th>Timbangan</th>
            <th>P</th>
            <th>L</th>
            <th>T</th>
            <th>Total Vol</th>
            <th>UOM</th>
            <th>Vendor</th>
            <th>PO Number</th>
            <th>GR Number</th>
            <th>Penerima</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($rows as $item)
            <tr>
                <td>{{ $item->barangMasuk->tanggal ?? '-' }}</td>
                <td>{{ $item->barangMasuk->no_surat_jalan ?? '-' }}</td>
                <td>{{ $item->kode_sap }}</td>
                <td>{{ $item->material->nama_material ?? '-' }}</td>
                <td>{{ $item->no_batch }}</td>
                <td>{{ $item->bill_of_landing }}</td>
                <td style="text-align:right;">{{ \App\Support\Qty::format($item->qty, $item->satuan, '') }}</td>
                <td style="text-align:right;">{{ $num($item->input_sap) }}</td>
                <td style="text-align:right;">{{ $num($item->timbangan) }}</td>
                <td>{{ $item->panjang }}</td>
                <td>{{ $item->lebar }}</td>
                <td>{{ $item->tinggi }}</td>
                <td>{{ $item->total_vol }}</td>
                <td>{{ $item->satuan }}</td>
                <td>{{ $item->barangMasuk->supplier->nama_supplier ?? '-' }}</td>
                <td>{{ $item->barangMasuk->no_po ?? '-' }}</td>
                <td>{{ $item->good_recipt }}</td>
                <td>{{ $item->barangMasuk->user->name ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="18" style="text-align:center;">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
    @if ($totalPerSatuan)
        <tfoot>
            @foreach ($totalPerSatuan as $satuan => $total)
                <tr>
                    <th colspan="6" style="text-align:right;">Total {{ $satuan }}</th>
                    <th style="text-align:right;">{{ \App\Support\Qty::format($total, $satuan) }}</th>
                    <th colspan="11"></th>
                </tr>
            @endforeach
        </tfoot>
    @endif
</table>
