<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Pusat URL per role.
 *
 * Pola URL : /{role}/{nama-user}/{menu}...
 * Contoh   : /manager/budi-santoso/bon-permintaan
 *            /staff/andi/bon-permintaan/12/print
 *
 * Hak akses menu ditentukan di AKSES_MENU. Daftar ini dipakai oleh routes/web.php
 * (route hanya didaftarkan untuk role yang boleh) dan oleh sidebar (menu yang tampil),
 * jadi cukup ubah di satu tempat.
 */
class Rute
{
    /** Role => prefix URL */
    public const PREFIX = [
        'ADMIN' => 'admin',
        'STAFF' => 'staff',
        'SUPERVISOR' => 'supervisor',
        'SUPERVISORPPIC' => 'supervisorppic',
        'MANAGER' => 'manager',
    ];

    /** Menu => role yang boleh membuka menu tsb (termasuk detail, print, approve, dst.) */
    public const AKSES_MENU = [
        'material' => ['ADMIN', 'SUPERVISORPPIC', 'MANAGER'],
        'barang-masuk' => ['ADMIN', 'SUPERVISOR', 'SUPERVISORPPIC', 'MANAGER'],
        'barang-keluar' => ['ADMIN', 'SUPERVISOR', 'SUPERVISORPPIC', 'MANAGER'],
        'bon-permintaan' => ['ADMIN', 'STAFF', 'SUPERVISOR', 'SUPERVISORPPIC', 'MANAGER'],
        'stock-opname' => ['ADMIN', 'SUPERVISORPPIC', 'MANAGER'],
        'laporan' => ['ADMIN', 'SUPERVISORPPIC', 'MANAGER'],
        'kartu-stok' => ['ADMIN', 'SUPERVISORPPIC', 'MANAGER'],
        'vendor' => ['ADMIN', 'SUPERVISORPPIC', 'MANAGER'],
        'pegawai' => ['ADMIN'],
        'dokumen-rag' => ['ADMIN'], // basis pengetahuan RAG untuk Asisten AI
    ];

    public static function role(?User $user = null): string
    {
        $user ??= Auth::user();

        return strtoupper((string) $user?->role);
    }

    /** Prefix URL untuk user, mis. "manager". */
    public static function prefix(?User $user = null): string
    {
        return self::PREFIX[self::role($user)] ?? 'admin';
    }

    /** Potongan nama user di URL, mis. "Budi Santoso" -> "budi-santoso". */
    public static function slug(?User $user = null): string
    {
        $user ??= Auth::user();

        if (! $user) {
            return 'tamu';
        }

        return Str::slug((string) $user->name) ?: 'user-' . $user->id;
    }

    /** Apakah user boleh membuka menu tertentu. */
    public static function boleh(string $menu, ?User $user = null): bool
    {
        return in_array(self::role($user), self::AKSES_MENU[$menu] ?? [], true);
    }

    /** Daftar menu yang boleh dibuka sebuah role (dipakai routes/web.php). */
    public static function menuUntukRole(string $role): array
    {
        return array_keys(array_filter(self::AKSES_MENU, fn ($roles) => in_array($role, $roles, true)));
    }

    /** Nama route lengkap untuk role user, mis. 'materials.index' -> 'manager.materials.index'. */
    public static function nama(string $nama): string
    {
        return self::prefix() . '.' . $nama;
    }

    /**
     * URL ke route milik role user yang login.
     *
     * Rute::ke('bon-permintaan.index')           -> /staff/andi/bon-permintaan
     * Rute::ke('barang-keluar.detail', $id)      -> /manager/budi/barang-keluar/5/detail
     * Rute::ke('laporan.masuk', ['q' => 'besi']) -> /admin/arwin/laporan/barang-masuk?q=besi
     */
    public static function ke(string $nama, mixed $parameter = [], bool $absolute = true): string
    {
        $parameter = is_array($parameter) ? $parameter : [$parameter];

        return route(self::prefix() . '.' . $nama, ['pengguna' => self::slug()] + $parameter, $absolute);
    }
}
