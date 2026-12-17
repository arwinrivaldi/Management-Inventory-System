<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Merapikan stock_logs agar bisa dipakai sebagai Kartu Stok:
 * - barang_masuk_id / barang_keluar_id: varchar -> bigint (semua nilai saat ini NULL)
 * - tambah stock_opname_id, no_batch, keterangan
 * - index untuk query kartu stok per material & tanggal
 */
return new class extends Migration
{
    public function up(): void
    {
        // Pastikan tidak ada nilai non-angka sebelum mengubah tipe kolom
        $invalid = DB::table('stock_logs')
            ->where(function ($q) {
                $q->where(function ($q) {
                    $q->whereNotNull('barang_masuk_id')->whereRaw("barang_masuk_id NOT REGEXP '^[0-9]+$'");
                })->orWhere(function ($q) {
                    $q->whereNotNull('barang_keluar_id')->whereRaw("barang_keluar_id NOT REGEXP '^[0-9]+$'");
                });
            })
            ->count();

        if ($invalid > 0) {
            throw new RuntimeException("Ada {$invalid} stock_logs dengan barang_masuk_id/barang_keluar_id bukan angka.");
        }

        Schema::table('stock_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('barang_masuk_id')->nullable()->change();
            $table->unsignedBigInteger('barang_keluar_id')->nullable()->change();
        });

        Schema::table('stock_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('stock_opname_id')->nullable()->after('barang_masuk_id');
            $table->string('no_batch')->nullable()->after('stok_sesudah');
            $table->string('keterangan')->nullable()->after('no_batch');

            $table->index('barang_masuk_id');
            $table->index('barang_keluar_id');
            $table->index('stock_opname_id');
            $table->index(['material_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::table('stock_logs', function (Blueprint $table) {
            $table->dropIndex(['material_id', 'created_at']);
            $table->dropIndex(['stock_opname_id']);
            $table->dropIndex(['barang_keluar_id']);
            $table->dropIndex(['barang_masuk_id']);

            $table->dropColumn(['stock_opname_id', 'no_batch', 'keterangan']);
        });

        Schema::table('stock_logs', function (Blueprint $table) {
            $table->string('barang_masuk_id')->nullable()->change();
            $table->string('barang_keluar_id')->nullable()->change();
        });
    }
};
