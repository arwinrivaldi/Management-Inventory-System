<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BonPermintaan extends Model
{
    protected $table = 'bon_permintaan';

    /**
     * Urutan approval BON Permintaan.
     *
     * role           : role user yang boleh approve tahap ini
     * assignee       : kolom BON yang berisi nama user yang ditunjuk
     * match_assignee : true = hanya user yang namanya tercantum yang boleh approve;
     *                  false = semua user dengan role tsb boleh approve
     * flag           : kolom status approval
     * signed         : kolom waktu approval
     */
    public const APPROVAL_STEPS = [
        [
            'role' => 'STAFF',
            'assignee' => 'pemohon',
            'match_assignee' => true,
            'flag' => 'approve_pemohon',
            'signed' => 'signed_pemohon_at',
            'label' => 'Pemohon',
        ],
        [
            'role' => 'SUPERVISOR',
            'assignee' => 'kepala_seksi',
            'match_assignee' => false,
            'flag' => 'approve_kasie_pemohon',
            'signed' => 'signed_kasie_pemohon_at',
            'label' => 'Kepala Seksi Pemohon',
        ],
        [
            'role' => 'SUPERVISORPPIC',
            'assignee' => 'ppic',
            'match_assignee' => false,
            'flag' => 'approve_kasie_ppic',
            'signed' => 'signed_kasie_ppic_at',
            'label' => 'Kepala Seksi PPIC',
        ],
        [
            'role' => 'MANAGER',
            'assignee' => 'manager',
            'match_assignee' => false,
            'flag' => 'approve_manager',
            'signed' => 'signed_manager_at',
            'label' => 'Manager',
        ],
    ];

    protected $fillable = [
        'nomor',
        'tanggal',
        'pemohon',
        'kepala_seksi',
        'ppic',
        'manager',
        'user_id',
        'status',

        'approve_pemohon',
        'approve_kasie_pemohon',
        'approve_kasie_ppic',
        'approve_manager',

        'signed_pemohon_at',
        'signed_kasie_pemohon_at',
        'signed_kasie_ppic_at',
        'signed_manager_at',
    ];

    protected $casts = [
        'approve_pemohon' => 'boolean',
        'approve_kasie_pemohon' => 'boolean',
        'approve_kasie_ppic' => 'boolean',
        'approve_manager' => 'boolean',

        'signed_pemohon_at' => 'datetime',
        'signed_kasie_pemohon_at' => 'datetime',
        'signed_kasie_ppic_at' => 'datetime',
        'signed_manager_at' => 'datetime',
    ];

    public function details()
    {
        return $this->hasMany(BonPermintaanDetail::class);
    }

    public function barangKeluar()
    {
        return $this->hasOne(BarangKeluar::class);
    }

    /**
     * Tahap approval berikutnya, atau null jika semua tahap sudah disetujui.
     */
    public function nextApprovalStep(): ?array
    {
        foreach (self::APPROVAL_STEPS as $step) {
            if (! $this->{$step['flag']}) {
                return $step;
            }
        }

        return null;
    }

    /**
     * User boleh approve jika role-nya sesuai tahap berikutnya.
     * Khusus tahap Pemohon, nama user juga harus sama dengan pemohon pada BON.
     */
    public function canBeApprovedBy(?User $user): bool
    {
        $step = $this->nextApprovalStep();

        if (! $step || ! $user) {
            return false;
        }

        if (strtoupper((string) $user->role) !== $step['role']) {
            return false;
        }

        if ($step['match_assignee']) {
            return strcasecmp(trim((string) $this->{$step['assignee']}), trim((string) $user->name)) === 0;
        }

        return true;
    }

    public function isFullyApproved(): bool
    {
        return (bool) $this->approve_manager;
    }

    /**
     * BON hanya boleh dihapus sebelum disetujui Manager
     * dan belum diproses menjadi Barang Keluar.
     */
    public function isDeletable(): bool
    {
        return ! $this->isFullyApproved() && ! $this->barangKeluar;
    }

    public function statusApproval(): string
    {
        $step = $this->nextApprovalStep();

        if ($step) {
            return 'Menunggu ' . $step['label'];
        }

        return $this->barangKeluar ? 'Diproses Barang Keluar' : 'Approved';
    }
}
