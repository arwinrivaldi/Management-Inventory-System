<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Data lama: approve_manager sudah 1 tetapi kolom status masih PENDING
     * karena approval Manager dulu tidak meng-update kolom status.
     */
    public function up(): void
    {
        DB::table('barang_keluar')
            ->where('approve_manager', 1)
            ->where('status', 'PENDING')
            ->update([
                'status' => 'APPROVED',
                'approved_at' => DB::raw('COALESCE(approved_at, signed_manager_at)'),
            ]);
    }

    public function down(): void
    {
        // Tidak dikembalikan: status APPROVED sesuai dengan approve_manager = 1.
    }
};
