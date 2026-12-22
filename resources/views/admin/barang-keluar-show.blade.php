<h3>Detail Barang Keluar</h3>

<p>No Bon : {{ $barangKeluar->no_bon }}</p>
<p>Tanggal : {{ $barangKeluar->tanggal }}</p>
<p>Pemohon : {{ $barangKeluar->pemohon }}</p>

<table border="1" width="100%">
    <tr>
        <th>Material</th>
        <th>Qty</th>
        <th>Satuan</th>
    </tr>

    @foreach ($barangKeluar->details as $d)
        <tr>
            <td>{{ $d->material->nama_material ?? '-' }}</td>
            <td>{{ \App\Support\Qty::format($d->qty, $d->satuan) }}</td>
            <td>{{ $d->satuan }}</td>
        </tr>
    @endforeach

</table>
