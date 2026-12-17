<?php

namespace App\Http\Controllers\Laporan;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class KartuStokController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'material_id' => 'nullable|exists:materials,id',
            'tanggal_dari' => 'nullable|date',
            'tanggal_sampai' => 'nullable|date|after_or_equal:tanggal_dari',
        ]);

        $materials = Material::query()->orderBy('nama_material')->get();

        $tanggalDari = $request->filled('tanggal_dari')
            ? Carbon::parse($request->tanggal_dari)->startOfDay()
            : now()->startOfMonth();

        $tanggalSampai = $request->filled('tanggal_sampai')
            ? Carbon::parse($request->tanggal_sampai)->endOfDay()
            : now()->endOfDay();

        // Tanpa material dipilih: ringkasan kecocokan stok semua material
        if (! $request->filled('material_id')) {
            $ringkasan = $this->ringkasanSemuaMaterial($materials);

            return view('admin.kartu-stok', compact('materials', 'ringkasan', 'tanggalDari', 'tanggalSampai'));
        }

        $material = $materials->firstWhere('id', (int) $request->material_id);

        // Saldo awal = saldo log terakhir sebelum periode
        $saldoAwal = (float) (StockLog::query()->where('material_id', $material->id)
            ->where('created_at', '<', $tanggalDari)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->value('stok_sesudah') ?? 0);

        $logs = StockLog::query()->with(['barangMasuk', 'barangKeluar', 'stockOpname', 'user'])
            ->where('material_id', $material->id)
            ->whereBetween('created_at', [$tanggalDari, $tanggalSampai])
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        // Hitung kolom masuk/keluar & tandai saldo yang tidak nyambung
        $saldoBerjalan = $saldoAwal;
        $totalMasuk = 0.0;
        $totalKeluar = 0.0;
        $jumlahTidakNyambung = 0;

        foreach ($logs as $log) {
            $perubahan = (float) $log->stok_sesudah - (float) $log->stok_sebelum;

            $log->kolom_masuk = $perubahan > 0 ? $perubahan : 0;
            $log->kolom_keluar = $perubahan < 0 ? abs($perubahan) : 0;

            $log->tidak_nyambung = abs((float) $log->stok_sebelum - $saldoBerjalan) > 0.0005;
            if ($log->tidak_nyambung) {
                $jumlahTidakNyambung++;
            }

            $totalMasuk += $log->kolom_masuk;
            $totalKeluar += $log->kolom_keluar;
            $saldoBerjalan = (float) $log->stok_sesudah;
        }

        $saldoAkhir = $saldoBerjalan;

        // Saldo log terakhir (semua waktu) dibandingkan stok di master material
        $saldoLogTerakhir = StockLog::query()->where('material_id', $material->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->value('stok_sesudah');

        $stokTidakCocok = $saldoLogTerakhir !== null
            && abs((float) $saldoLogTerakhir - (float) $material->stok) > 0.0005;

        return view('admin.kartu-stok', compact(
            'materials',
            'material',
            'tanggalDari',
            'tanggalSampai',
            'saldoAwal',
            'saldoAkhir',
            'logs',
            'totalMasuk',
            'totalKeluar',
            'jumlahTidakNyambung',
            'saldoLogTerakhir',
            'stokTidakCocok'
        ));
    }

    private function ringkasanSemuaMaterial($materials)
    {
        $saldoTerakhir = StockLog::query()
            ->whereIn('id', function ($q) {
                $q->selectRaw('MAX(id)')->from('stock_logs')->groupBy('material_id');
            })
            ->pluck('stok_sesudah', 'material_id');

        return $materials->map(function ($m) use ($saldoTerakhir) {
            $saldoLog = $saldoTerakhir[$m->id] ?? null;

            return (object) [
                'material' => $m,
                'stok' => (float) $m->stok,
                'saldo_log' => $saldoLog !== null ? (float) $saldoLog : null,
                'cocok' => $saldoLog === null || abs((float) $saldoLog - (float) $m->stok) <= 0.0005,
            ];
        });
    }
}
