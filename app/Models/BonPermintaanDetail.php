<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BonPermintaanDetail extends Model
{
    protected $fillable = [

        'bon_permintaan_id',
        'material_id',
        'kode_barang_sap',
        'nama_barang',
        'satuan',
        'volume',
        'production_order',
        'keperluan_produk',
        'keterangan',
    ];

    public function bon()
    {
        return $this->belongsTo(BonPermintaan::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}
