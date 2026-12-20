<?php

namespace App\Support;

use App\Models\BarangKeluar;
use App\Models\BonPermintaan;
use App\Models\StockOpname;
use App\Models\User;

/**
 * Daftar pekerjaan yang sedang menunggu user tertentu (sesuai role-nya).
 * Dipakai di lonceng notifikasi layout dan kartu "Perlu Tindakan" di dashboard.
 */
class TugasPending
{
    /** Hasil per user dalam satu request (layout & dashboard memanggil dua kali). */
    private static array $cache = [];

    /**
     * @return array<int, array{kunci: string, label: string, keterangan: string, jumlah: int, url: string, warna: string, icon: string}>
     */
    public static function untuk(?User $user): array
    {
        if (! $user) {
            return [];
        }

        if (isset(self::$cache[$user->id])) {
            return self::$cache[$user->id];
        }

        $role = strtoupper((string) $user->role);
        $tugas = [];

        // BON yang menunggu persetujuan user ini
        $bonMenunggu = BonPermintaan::query()
            ->where('approve_manager', false)
            ->get()
            ->filter(fn (BonPermintaan $b) => $b->canBeApprovedBy($user))
            ->count();

        if ($bonMenunggu > 0) {
            $tugas[] = [
                'kunci' => 'bon',
                'label' => 'Approval Bon Permintaan',
                'keterangan' => 'menunggu persetujuan Anda',
                'jumlah' => $bonMenunggu,
                'url' => BonPermintaan::rute('index'),
                'warna' => 'coral',
                'icon' => 'mdi-file-document-edit-outline',
            ];
        }

        // BON yang sudah disetujui Manager tapi belum diproses jadi Barang Keluar
        if ($role === 'ADMIN') {
            $bonSiap = BonPermintaan::query()
                ->where('approve_manager', true)
                ->whereDoesntHave('barangKeluar')
                ->count();

            if ($bonSiap > 0) {
                $tugas[] = [
                    'kunci' => 'bon',
                    'label' => 'Bon Siap Diproses',
                    'keterangan' => 'buat Barang Keluar',
                    'jumlah' => $bonSiap,
                    'url' => BonPermintaan::rute('index'),
                    'warna' => 'yellow',
                    'icon' => 'mdi-truck-delivery-outline',
                ];
            }
        }

        // Barang Keluar: admin -> kasie PPIC -> kasie pemohon -> manager
        $bkQuery = match ($role) {
            'ADMIN' => BarangKeluar::query()->where('approve_admin', false),
            'SUPERVISORPPIC' => BarangKeluar::query()->where('approve_admin', true)->where('approve_kasie_ppic', false),
            'SUPERVISOR' => BarangKeluar::query()->where('approve_kasie_ppic', true)->where('approve_kasie_pemohon', false),
            'MANAGER' => BarangKeluar::query()->where('approve_kasie_pemohon', true)->where('approve_manager', false),
            default => null,
        };

        if ($bkQuery && ($jumlah = $bkQuery->count()) > 0) {
            $tugas[] = [
                'kunci' => 'barang_keluar',
                'label' => 'Approval Barang Keluar',
                'keterangan' => 'menunggu persetujuan Anda',
                'jumlah' => $jumlah,
                'url' => \App\Support\Rute::ke('barang-keluar.index'),
                'warna' => 'purple',
                'icon' => 'mdi-package-variant',
            ];
        }

        // Stock Opname
        if (StockOpname::userBisaApprove($user)) {
            $jumlah = StockOpname::query()->where('status', StockOpname::STATUS_PENDING)->count();

            if ($jumlah > 0) {
                $tugas[] = [
                    'kunci' => 'opname',
                    'label' => 'Approval Stock Opname',
                    'keterangan' => 'baris menunggu persetujuan',
                    'jumlah' => $jumlah,
                    'url' => \App\Support\Rute::ke('stock-opname.index', ['status' => 'PENDING']),
                    'warna' => 'teal',
                    'icon' => 'mdi-clipboard-check-outline',
                ];
            }
        }

        return self::$cache[$user->id] = $tugas;
    }

    public static function total(?User $user): int
    {
        return array_sum(array_column(self::untuk($user), 'jumlah'));
    }
}
