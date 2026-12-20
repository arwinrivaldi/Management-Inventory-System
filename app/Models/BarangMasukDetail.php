<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class BarangMasukDetail extends Model
{
    public static function rute(string $aksi, mixed $parameter = []): string
    {
        return \App\Support\Rute::ke('barang-masuk.' . $aksi, $parameter);
    }

    protected $fillable = [
        'barang_masuk_id',
        'material_id',
        'qty',
        'barcode',
        'satuan',
        'expired_at',
        'good_recipt',
        'no_batch',
        'timbangan',
        'total_vol',
        'input_sap',
        'bill_of_landing',
        'delivery_note',
        'tinggi',
        'lebar',
        'panjang',
        'kode_sap',
    ];

    public function material()
    {
        return $this->belongsTo(Material::class, 'material_id');
    }

    public function barangMasuk()
    {
        return $this->belongsTo(BarangMasuk::class, 'barang_masuk_id');
    }

    public function barangKeluar()
    {
        return $this->belongsTo(BarangKeluar::class, 'barang_keluar_id');
    }

    public function stockLogs()
    {
        return $this->hasMany(StockLog::class, 'barang_masuk_id');
    }
}
