<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Melengkapi foreign key & index rag_messages yang tidak terbuat di database lama
 * (migration create gagal di tengah karena typo kolom index 'crated_at').
 * Aman dijalankan di database baru: hanya menambah yang belum ada.
 */
return new class extends Migration
{
    public function up(): void
    {
        $adaFk = collect(Schema::getForeignKeys('rag_messages'))
            ->contains(fn ($fk) => $fk['columns'] === ['conversation_id']);
        $adaIndex = collect(Schema::getIndexes('rag_messages'))
            ->contains(fn ($i) => $i['columns'] === ['conversation_id', 'created_at']);

        Schema::table('rag_messages', function (Blueprint $table) use ($adaFk, $adaIndex) {
            if (! $adaFk) {
                $table->foreign('conversation_id')
                    ->references('id')->on('rag_conversations')
                    ->cascadeOnDelete();
            }
            if (! $adaIndex) {
                $table->index(['conversation_id', 'created_at']);
            }
        });
    }

    public function down(): void
    {
        // Tidak dibalik: FK & index ini bagian dari skema yang benar.
    }
};
