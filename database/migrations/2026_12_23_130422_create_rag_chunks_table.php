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
        Schema::create('rag_chunks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('document_id')
                ->constrained('rag_documents')
                ->cascadeOnDelete();

            $table->unsignedInteger('chunk_index');
            $table->longText('content');

            // Embedding disimpan sebagai Log JSON
            $table->json('embedding')->nullable();

            // Meta adata Tambahan
            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->unique(['document_id', 'chunk_index']);
            $table->index('document_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rag_chunks');
    }
};
