@extends('admin.layout')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Barang Keluar dari BON</h4>
        </div>

        <div class="card-body">

            <p><strong>No BON :</strong> {{ $bon->nomor }}</p>
            <p><strong>Pemohon :</strong> {{ $bon->pemohon }}</p>

            <form action="{{ \App\Support\Rute::ke('barang-keluar.store') }}" method="POST">

                @csrf

                <input type="hidden" name="bon_permintaan_id" value="{{ $bon->id }}">

                <table class="table">

                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th>Qty</th>
                            <th>Satuan</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($bon->details as $d)
                            <tr>

                                <td>{{ $d->nama_barang }}</td>

                                <td>
                                    <input type="number" name="qty[]" value="{{ $d->volume }}" class="form-control">
                                    <input type="hidden" name="material_id[]" value="{{ $d->material_id }}">
                                </td>

                                <td>
                                    <input type="text" name="satuan[]" value="{{ $d->satuan }}" class="form-control">
                                </td>

                            </tr>
                        @endforeach

                    </tbody>

                </table>

                <button class="btn btn-success">
                    Proses Barang Keluar
                </button>

            </form>

        </div>
    </div>
@endsection
