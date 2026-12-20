<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class BarangKeluar extends Model
{
    protected $table = 'barang_keluar';

    public static function rute(string $aksi, mixed $parameter = []): string
    {
        return \App\Support\Rute::ke('barang-keluar.' . $aksi, $parameter);
    }

    protected $fillable = [
        'id',
        'no_bon',
        'tanggal',
        'pemohon',
        'status',
        'good_issue',
        'no_batch',
        'user_id',
        'bon_permintaan_id',
        'admin_gudang',

        'approve_admin',
        'approve_kasie_ppic',
        'approve_kasie_pemohon',
        'approve_manager',

        'signed_admin_at',
        'signed_kasie_ppic_at',
        'signed_kasie_pemohon_at',
        'signed_manager_at',

        'approved_by',
        'approved_at',
    ];

    public const STATUS_PENDING = 'PENDING';
    public const STATUS_APPROVED = 'APPROVED';
    public const STATUS_REJECTED = 'REJECTED';

    public function details()
    {
        return $this->hasMany(\App\Models\BarangKeluarDetail::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function masukDetails()
    {
        return $this->hasMany(BarangMasukDetail::class, 'material_id');
    }

    public function bonPermintaan()
    {
        return $this->belongsTo(BonPermintaan::class, 'bon_permintaan_id');
    }
}
