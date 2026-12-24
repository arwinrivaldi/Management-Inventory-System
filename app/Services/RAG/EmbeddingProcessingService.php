<?php

namespace App\Services\RAG;

use App\Models\RagDocument;
use Illuminate\Support\Facades\DB;
use Throwable;

class EmbeddingProcessingService
{
    public function __construct(
        protected EmbeddingService $embeddingService
    ) {}

    public function process(RagDocument $document): int
    {
        $chunks = $document->chunks()
            ->orderBy('chunk_index')
            ->get();

        if ($chunks->isEmpty()) {
            throw new \RuntimeException('Dokumen belum memiliki chunk.');
        }

        $processed = 0;

        try {
            foreach ($chunks as $chunk) {
                $embedding = $this->embeddingService->generate(
                    $chunk->content
                );

                $chunk->update([
                    'embedding' => $embedding,
                ]);

                $processed++;
            }

            $document->update([
                'status' => 'processed',
            ]);

            return $processed;

        } catch (Throwable $e) {
            $document->update([
                'status' => 'failed',
            ]);

            throw $e;
        }
    }
}
