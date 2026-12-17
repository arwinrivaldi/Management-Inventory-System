<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Stok material memakai decimal(15,3), jadi kolom opname disamakan
     * supaya hasil hitung fisik pecahan (kg, liter, meter) tidak terpotong.
     */
    public function up(): void
    {
        Schema::table('stock_opnames', function (Blueprint $table) {
            $table->decimal('qty_sistem', 15, 3)->default(0)->change();
            $table->decimal('qty_fisik', 15, 3)->default(0)->change();
            $table->decimal('selisih', 15, 3)->default(0)->change();

            $table->string('nomor')->nullable()->after('id')->index();
            $table->text('keterangan')->nullable()->after('lokasi');
            $table->text('catatan_approval')->nullable()->after('approved_at');
            $table->index(['material_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('stock_opnames', function (Blueprint $table) {
            $table->dropIndex(['material_id', 'status']);
            $table->dropIndex(['nomor']);
            $table->dropColumn(['nomor', 'keterangan', 'catatan_approval']);

            $table->integer('qty_sistem')->change();
            $table->integer('qty_fisik')->change();
            $table->integer('selisih')->change();
        });
    }
};
