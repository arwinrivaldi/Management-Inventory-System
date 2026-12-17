<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bon_permintaan', function (Blueprint $table) {

            // approval status
            $table->boolean('approve_pemohon')->default(false);
            $table->boolean('approve_kasie_pemohon')->default(false);
            $table->boolean('approve_kasie_ppic')->default(false);
            $table->boolean('approve_manager')->default(false);

            // waktu approval
            $table->timestamp('signed_pemohon_at')->nullable();
            $table->timestamp('signed_kasie_pemohon_at')->nullable();
            $table->timestamp('signed_kasie_ppic_at')->nullable();
            $table->timestamp('signed_manager_at')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('bon_permintaan', function (Blueprint $table) {

            $table->dropColumn([
                'approve_pemohon',
                'approve_kasie_pemohon',
                'approve_kasie_ppic',
                'approve_manager',

                'signed_pemohon_at',
                'signed_kasie_pemohon_at',
                'signed_kasie_ppic_at',
                'signed_manager_at',
            ]);

        });
    }
};
