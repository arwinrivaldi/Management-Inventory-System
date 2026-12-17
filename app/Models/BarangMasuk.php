<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    protected $table = 'barang_masuk';

    protected $fillable = [
        'tanggal',
        'no_surat_jalan',
        'no_po',
        'supplier_id',
        'user_id',
        'nama_supplier',
    ];

    public function details()
    {
        return $this->hasMany(BarangMasukDetail::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
