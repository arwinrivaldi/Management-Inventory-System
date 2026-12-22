{{-- Tabel Laporan Barang Keluar untuk PDF dan Excel --}}
@php
    $num = fn ($v) => $v === null || $v === '' ? '' : rtrim(rtrim(number_format((float) $v, 3, ',', '.'), '0'), ',');
@endphp

@include('admin.laporan.partials.header', ['judul' => 'Laporan Barang Keluar'])

<table border="1" width="100%" cellspacing="0" cellpadding="4">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>No BON</th>
            <th>Material</th>
            <th>No Batch</th>
            <th>Qty</th>
            <th>UOM</th>
            <th>Good Issue</th>
            <th>Order / RSV</th>
            <th>Pemohon</th>
            <th>Admin</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($rows as $item)
            <tr>
                <td>{{ $item->barangKeluar->tanggal ?? '-' }}</td>
                <td>{{ $item->barangKeluar->no_bon ?? '-' }}</td>
                <td>{{ $item->material->nama_material ?? '-' }}</td>
                <td>{{ $item->no_batch }}</td>
                <td style="text-align:right;">{{ \App\Support\Qty::format($item->qty, $item->satuan, '') }}</td>
                <td>{{ $item->satuan }}</td>
                <td>{{ $item->good_issue }}</td>
                <td>{{ $item->order_rsv }}</td>
                <td>{{ $item->barangKeluar->pemohon ?? '-' }}</td>
                <td>{{ $item->barangKeluar->user->name ?? '-' }}</td>
                <td>{{ $item->barangKeluar?->approve_manager ? 'Selesai' : 'Menunggu approval' }}</td>
            </tr>
        @empty
            <tr><td colspan="11" style="text-align:center;">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
    @if ($totalPerSatuan)
        <tfoot>
            @foreach ($totalPerSatuan as $satuan => $total)
                <tr>
                    <th colspan="4" style="text-align:right;">Total {{ $satuan }}</th>
                    <th style="text-align:right;">{{ \App\Support\Qty::format($total, $satuan) }}</th>
                    <th colspan="6"></th>
                </tr>
            @endforeach
        </tfoot>
    @endif
</table>
