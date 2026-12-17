<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = [
        'no_material',
        'nama_material',
        'kategori',
        'lokasi',
        'minimum_stock',
        'stok',
        'satuan',
        'minimum_stock_notified',
    ];

    public function masukDetails()
    {

        return $this->hasMany(BarangMasukDetail::class, 'material_id');
    }
}
