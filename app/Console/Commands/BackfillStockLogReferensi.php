<?php

namespace App\Console\Commands;

use App\Models\StockLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Mengisi barang_masuk_id / barang_keluar_id pada stock_logs lama
 * yang dulu tidak tersimpan (kolom tidak ada di $fillable).
 *
 * Log hanya diisi jika tepat SATU transaksi cocok:
 * material sama, qty sama, dan waktu berdekatan (<= --toleransi detik).
 */
class BackfillStockLogReferensi extends Command
{
    protected $signature = 'stok:backfill-referensi
                            {--dry-run : Tampilkan hasil pencocokan tanpa menyimpan}
                            {--toleransi=10 : Selisih waktu maksimal (detik)}';

    protected $description = 'Isi referensi transaksi (Barang Masuk/Keluar) pada stock_logs lama';

    public function handle(): int
    {
        $toleransi = (int) $this->option('toleransi');
        $dryRun = (bool) $this->option('dry-run');

        $logs = StockLog::with('material')
            ->whereNull('barang_masuk_id')
            ->whereNull('barang_keluar_id')
            ->whereIn('tipe', [StockLog::TIPE_MASUK, StockLog::TIPE_KELUAR])
            ->orderBy('id')
            ->get();

        $rows = [];
        $terisi = 0;

        foreach ($logs as $log) {
            $kandidat = $log->tipe === StockLog::TIPE_MASUK
                ? $this->cariBarangMasuk($log, $toleransi)
                : $this->cariBarangKeluar($log, $toleransi);

            $status = match (count($kandidat)) {
                0 => 'tidak ada yang cocok',
                1 => 'cocok',
                default => 'ambigu (' . count($kandidat) . ' kandidat)',
            };

            if (count($kandidat) === 1) {
                $k = $kandidat[0];
                $terisi++;

                if (! $dryRun) {
                    $kolom = $log->tipe === StockLog::TIPE_MASUK ? 'barang_masuk_id' : 'barang_keluar_id';

                    DB::table('stock_logs')->where('id', $log->id)->update([
                        $kolom => $k->transaksi_id,
                        'no_batch' => $log->no_batch ?? $k->no_batch,
                    ]);
                }
            }

            $rows[] = [
                $log->id,
                $log->tipe,
                $log->material->nama_material ?? $log->material_id,
                (float) $log->qty,
                $log->created_at,
                $status,
                count($kandidat) === 1 ? $kandidat[0]->nomor : '-',
            ];
        }

        $this->table(['Log', 'Tipe', 'Material', 'Qty', 'Waktu', 'Hasil', 'Referensi'], $rows);

        $this->info(($dryRun ? '[DRY RUN] Akan diisi: ' : 'Terisi: ') . "{$terisi} dari {$logs->count()} log.");

        return self::SUCCESS;
    }

    private function cariBarangMasuk(StockLog $log, int $toleransi): array
    {
        return DB::table('barang_masuk_details as d')
            ->join('barang_masuk as h', 'h.id', '=', 'd.barang_masuk_id')
            ->where('d.material_id', $log->material_id)
            ->where('d.qty', $log->qty)
            ->whereRaw('ABS(TIMESTAMPDIFF(SECOND, d.created_at, ?)) <= ?', [$log->created_at, $toleransi])
            ->select('h.id as transaksi_id', 'd.no_batch', DB::raw("COALESCE(NULLIF(h.no_surat_jalan, ''), CONCAT('BM #', h.id)) as nomor"))
            ->distinct()
            ->get()
            ->all();
    }

    private function cariBarangKeluar(StockLog $log, int $toleransi): array
    {
        // Log KELUAR dibuat saat approval Manager (alur baru)
        // atau saat input Barang Keluar (alur lama).
        return DB::table('barang_keluar_details as d')
            ->join('barang_keluar as h', 'h.id', '=', 'd.barang_keluar_id')
            ->where('d.material_id', $log->material_id)
            ->where('d.qty', $log->qty)
            ->where(function ($q) use ($log, $toleransi) {
                $q->whereRaw('ABS(TIMESTAMPDIFF(SECOND, h.signed_manager_at, ?)) <= ?', [$log->created_at, $toleransi])
                    ->orWhereRaw('ABS(TIMESTAMPDIFF(SECOND, d.created_at, ?)) <= ?', [$log->created_at, $toleransi]);
            })
            ->select('h.id as transaksi_id', 'd.no_batch', 'h.no_bon as nomor')
            ->distinct()
            ->get()
            ->all();
    }
}
