<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockLog extends Model
{
    public const TIPE_MASUK = 'MASUK';
    public const TIPE_KELUAR = 'KELUAR';
    public const TIPE_OPNAME = 'OPNAME';

    protected $fillable = [
        'material_id',
        'tipe',
        'reference_id',
        'barang_masuk_id',
        'barang_keluar_id',
        'stock_opname_id',
        'stok_sebelum',
        'qty',
        'stok_sesudah',
        'no_batch',
        'keterangan',
        'user_id',
    ];

    protected $casts = [
        'stok_sebelum' => 'decimal:3',
        'qty' => 'decimal:3',
        'stok_sesudah' => 'decimal:3',
    ];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function barangMasuk()
    {
        return $this->belongsTo(BarangMasuk::class, 'barang_masuk_id');
    }

    public function barangKeluar()
    {
        return $this->belongsTo(BarangKeluar::class, 'barang_keluar_id');
    }

    public function stockOpname()
    {
        return $this->belongsTo(StockOpname::class, 'stock_opname_id');
    }

    /**
     * Nomor dokumen transaksi asal log ini (untuk Kartu Stok).
     */
    public function getNomorReferensiAttribute(): ?string
    {
        return match ($this->tipe) {
            self::TIPE_MASUK => $this->barangMasuk
                ? ($this->barangMasuk->no_surat_jalan ?: 'BM #' . $this->barangMasuk->id)
                : null,
            self::TIPE_KELUAR => $this->barangKeluar?->no_bon,
            self::TIPE_OPNAME => $this->stock_opname_id
                ? ($this->stockOpname?->nomor ?: 'SO #' . $this->stock_opname_id)
                : null,
            default => null,
        };
    }
}
