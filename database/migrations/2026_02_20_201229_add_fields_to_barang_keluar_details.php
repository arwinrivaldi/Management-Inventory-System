<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('barang_keluar_details', function (Blueprint $table) {

            $table->string('requirement')->nullable();
            $table->string('modul')->nullable();
            $table->string('order_rsv')->nullable();
            $table->string('cc')->nullable();
            $table->string('gl')->nullable();
            $table->string('material_sap')->nullable();
            $table->string('sloc')->nullable();
            $table->string('nkp')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barang_keluar_details', function (Blueprint $table) {
            //
        });
    }
};
