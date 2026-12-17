<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOpname extends Model
{
    public const STATUS_PENDING = 'PENDING';
    public const STATUS_APPROVED = 'APPROVED';
    public const STATUS_REJECTED = 'REJECTED';

    /** Role yang boleh input hasil hitung fisik. */
    public const ROLE_INPUT = ['ADMIN'];

    /** Role yang boleh approve / reject. */
    public const ROLE_APPROVAL = ['MANAGER'];

    protected $fillable = [
        'nomor',
        'material_id',
        'qty_sistem',
        'qty_fisik',
        'selisih',
        'lokasi',
        'keterangan',
        'status',
        'approved_by',
        'approved_at',
        'catatan_approval',
        'user_id',
    ];

    protected $casts = [
        'qty_sistem' => 'decimal:3',
        'qty_fisik' => 'decimal:3',
        'selisih' => 'decimal:3',
        'approved_at' => 'datetime',
    ];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function stockLog()
    {
        return $this->hasOne(StockLog::class, 'stock_opname_id');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public static function userBisaInput(?User $user): bool
    {
        return $user && in_array(strtoupper((string) $user->role), self::ROLE_INPUT, true);
    }

    public static function userBisaApprove(?User $user): bool
    {
        return $user && in_array(strtoupper((string) $user->role), self::ROLE_APPROVAL, true);
    }

    public function canBeApprovedBy(?User $user): bool
    {
        return $this->isPending() && self::userBisaApprove($user);
    }

    public function canBeDeletedBy(?User $user): bool
    {
        if (! $this->isPending() || ! $user) {
            return false;
        }

        return strtoupper((string) $user->role) === 'ADMIN' || $this->user_id === $user->id;
    }
}
