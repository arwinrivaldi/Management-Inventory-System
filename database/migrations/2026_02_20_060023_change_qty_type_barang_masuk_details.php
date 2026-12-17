<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('barang_masuk_details', function (Blueprint $table) {

            $table->decimal('qty', 20, 3)->nullable()->change();
            $table->decimal('total_vol', 20, 3)->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('barang_masuk_details', function (Blueprint $table) {
            $table->decimal('qty', 8, 2)->change();
            $table->decimal('total_vol', 8, 2)->change();
        });
    }
};
