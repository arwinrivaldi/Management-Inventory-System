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
        // Di database lokal tabel ini sempat terbuat sebagian (index gagal karena typo 'crated_at'),
        // jadi lewati bila sudah ada. FK & index dilengkapi oleh migration ..._fix_rag_messages_table.
        if (Schema::hasTable('rag_messages')) {
            return;
        }

        Schema::create('rag_messages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('conversation_id')
                ->constrained('rag_conversations')
                ->cascadeOnDelete();

            $table->string('role', 20);
            $table->longtext('content');

            $table->json('sources')->nullable();
            $table->string('model')->nullable();
            $table->json('usage')->nullable();

            $table->timestamps();

            $table->index(['conversation_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rag_messages');
    }
};
