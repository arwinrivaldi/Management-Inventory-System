<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barang_keluar_details', function (Blueprint $table) {
            $table->string('good_issue')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('barang_keluar_details', function (Blueprint $table) {
            $table->string('good_issue')->nullable(false)->change();
        });
    }
};
