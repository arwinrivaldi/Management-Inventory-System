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

    /** Awalan isi QR material, mis. "MAT-091823122". */
    public const PREFIX_QR = 'MAT-';

    public function masukDetails()
    {

        return $this->hasMany(BarangMasukDetail::class, 'material_id');
    }

    /** Isi QR Code material (dibaca oleh scan di Barang Keluar). */
    public function kodeQr(): string
    {
        return self::PREFIX_QR . $this->no_material;
    }

    /** Cari material dari hasil scan QR "MAT-..."; null bila bukan QR material. */
    public static function dariKodeQr(string $kode): ?self
    {
        if (stripos($kode, self::PREFIX_QR) !== 0) {
            return null;
        }

        $noMaterial = trim(substr($kode, strlen(self::PREFIX_QR)));

        return $noMaterial === '' ? null : self::query()->where('no_material', $noMaterial)->first();
    }
}
