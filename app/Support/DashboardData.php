<?php

namespace App\Support;

use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\BonPermintaan;
use App\Models\Material;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

/**
 * Data untuk halaman dashboard (semua role memakai dashboard yang sama).
 */
class DashboardData
{
    public static function untuk(?User $user): array
    {
        $materials = Material::query()->orderBy('nama_material')->get();
        $totalMaterial = $materials->count();

        $menipis = $materials
            ->filter(fn (Material $m) => (float) $m->stok <= (float) $m->minimum_stock)
            ->sortBy(fn (Material $m) => (float) $m->minimum_stock > 0
                ? (float) $m->stok / (float) $m->minimum_stock
                : (float) $m->stok)
            ->values();

        $jumlahAman = $totalMaterial - $menipis->count();
        $persenAman = $totalMaterial > 0 ? (int) round($jumlahAman / $totalMaterial * 100) : 0;

        $awalBulan = now()->startOfMonth();
        $awalBulanLalu = now()->subMonthNoOverflow()->startOfMonth();
        $akhirBulanLalu = now()->subMonthNoOverflow()->endOfMonth();

        $masukBulanIni = BarangMasuk::query()->whereDate('tanggal', '>=', $awalBulan)->count();
        $masukBulanLalu = BarangMasuk::query()->whereBetween('tanggal', [$awalBulanLalu->toDateString(), $akhirBulanLalu->toDateString()])->count();

        $keluarQuery = fn () => BarangKeluar::query()->where('approve_manager', true);
        $keluarBulanIni = $keluarQuery()->whereDate('tanggal', '>=', $awalBulan)->count();
        $keluarBulanLalu = $keluarQuery()->whereBetween('tanggal', [$awalBulanLalu->toDateString(), $akhirBulanLalu->toDateString()])->count();

        return [
            'totalMaterial' => $totalMaterial,
            'jumlahAman' => $jumlahAman,
            'persenAman' => $persenAman,
            'menipis' => $menipis,
            'masukBulanIni' => $masukBulanIni,
            'masukBulanLalu' => $masukBulanLalu,
            'keluarBulanIni' => $keluarBulanIni,
            'keluarBulanLalu' => $keluarBulanLalu,
            'grafik' => self::grafikTujuhHari(),
            'tugas' => TugasPending::untuk($user),
        ];
    }

    /** Jumlah dokumen per hari selama 7 hari terakhir. */
    private static function grafikTujuhHari(): array
    {
        $mulai = now()->subDays(6)->startOfDay();
        $hitung = fn ($query) => $query
            ->whereDate('tanggal', '>=', $mulai)
            ->selectRaw('DATE(tanggal) as tgl, COUNT(*) as jml')
            ->groupBy('tgl')
            ->pluck('jml', 'tgl');

        $masuk = $hitung(BarangMasuk::query());
        $keluar = $hitung(BarangKeluar::query());
        $bon = $hitung(BonPermintaan::query());

        $hasil = ['label' => [], 'masuk' => [], 'keluar' => [], 'bon' => []];

        foreach (CarbonPeriod::create($mulai, now()->startOfDay()) as $hari) {
            /** @var Carbon $hari */
            $key = $hari->toDateString();
            $hasil['label'][] = $hari->locale('id')->isoFormat('ddd D');
            $hasil['masuk'][] = (int) ($masuk[$key] ?? 0);
            $hasil['keluar'][] = (int) ($keluar[$key] ?? 0);
            $hasil['bon'][] = (int) ($bon[$key] ?? 0);
        }

        return $hasil;
    }
}
