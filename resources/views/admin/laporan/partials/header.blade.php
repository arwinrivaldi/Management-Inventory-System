{{-- Judul + keterangan filter untuk PDF / Excel --}}
<h2 style="text-align:center; margin:0 0 4px;">{{ $judul }}</h2>
<p style="text-align:center; margin:0 0 10px;">
    Periode: {{ $periode }}
    @foreach ($filterLain as $nama => $nilai)
        <br>{{ $nama }}: {{ $nilai }}
    @endforeach
    <br>Dicetak: {{ now()->format('d/m/Y H:i') }} &middot; {{ $rows->count() }} baris
</p>
