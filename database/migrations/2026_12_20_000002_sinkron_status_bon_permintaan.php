<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Sinkronkan kolom status BON dengan approval & Barang Keluar:
     * pending -> approved (Manager approve) -> processed (dibuat Barang Keluar)
     * -> completed (Barang Keluar di-approve Manager).
     */
    public function up(): void
    {
        DB::table('bon_permintaan')
            ->where('approve_manager', 1)
            ->where('status', 'pending')
            ->update(['status' => 'approved']);

        $adaBarangKeluar = DB::table('barang_keluar')->select('bon_permintaan_id')->whereNotNull('bon_permintaan_id');
        $barangKeluarSelesai = DB::table('barang_keluar')->select('bon_permintaan_id')->whereNotNull('bon_permintaan_id')->where('approve_manager', 1);

        DB::table('bon_permintaan')->whereIn('id', $adaBarangKeluar)->update(['status' => 'processed']);
        DB::table('bon_permintaan')->whereIn('id', $barangKeluarSelesai)->update(['status' => 'completed']);
    }

    public function down(): void
    {
        // Tidak dikembalikan: status hasil sinkron sesuai data approval.
    }
};
