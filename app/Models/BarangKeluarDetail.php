<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class BarangKeluarDetail extends Model
{
    protected $table = 'barang_keluar_details';

    public static function rute(string $aksi, mixed $parameter = []): string
    {
        return \App\Support\Rute::ke('barang-keluar.' . $aksi, $parameter);
    }

    protected $fillable = [
        'barang_keluar_id',
        'barang_masuk_detail_id',
        'material_id',
        'qty',
        'satuan',
        'good_issue',
        'no_batch',
        'requirement',
        'modul',
        'order_rsv',
        'cc',
        'gl',
        'kode_sap',
        'material_sap',
        'sloc',
        'nkp',
    ];

    public function material()
    {
        return $this->belongsTo(Material::class, 'material_id');
    }

    public function barangKeluar()
    {
        return $this->belongsTo(BarangKeluar::class, 'barang_keluar_id');
    }

    /** Label / baris Barang Masuk yang di-scan saat barang dikeluarkan. */
    public function barangMasukDetail()
    {
        return $this->belongsTo(BarangMasukDetail::class, 'barang_masuk_detail_id');
    }

    public function details()
    {
        return $this->belongsTo(BarangMasuk::class, 'barang_masuk_id');
    }

    public function bon()
    {
        return $this->belongsTo(BonPermintaan::class, 'bon_permintaan_id');
    }
}
