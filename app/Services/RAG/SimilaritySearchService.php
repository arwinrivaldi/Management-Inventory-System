<?php

namespace App\Services\RAG;

use App\Models\RagChunk;
use RuntimeException;

class SimilaritySearchService
{
    public function __construct(
        protected EmbeddingService $embeddingService
    ) {}

    public function search(string $query, int $limit = 5): array
    {
        // 1. Generate embedding dari pertanyaan user
        $queryEmbedding = $this->embeddingService->generate($query);

        // 2. Ambil chunks yang sudah memiliki embedding
        $chunks = RagChunk::with('document')
            ->whereNotNull('embedding')
            ->get();

        $results = [];

        // 3. Hitung cosine similarity
        foreach ($chunks as $chunk) {
            $chunkEmbedding = $chunk->embedding;

            if (!is_array($chunkEmbedding) || empty($chunkEmbedding)) {
                continue;
            }

            $score = $this->cosineSimilarity(
                $queryEmbedding,
                $chunkEmbedding
            );

            if ($score === null) {
                continue;
            }

            $results[] = [
                'chunk_id' => $chunk->id,
                'document_id' => $chunk->document_id,
                'document_title' => $chunk->document?->title,
                'content' => $chunk->content,
                'similarity' => $score,
            ];
        }

        // 4. Urutkan dari skor tertinggi
        usort($results, function ($a, $b) {
            return $b['similarity'] <=> $a['similarity'];
        });

        // 5. Ambil hasil paling relevan
        return array_slice($results, 0, $limit);
    }

    private function cosineSimilarity(array $a, array $b): ?float
    {
        if (count($a) !== count($b) || empty($a)) {
            return null;
        }

        $dotProduct = 0;
        $magnitudeA = 0;
        $magnitudeB = 0;

        foreach ($a as $i => $value) {
            $dotProduct += $value * $b[$i];
            $magnitudeA += $value * $value;
            $magnitudeB += $b[$i] * $b[$i];
        }

        $denominator = sqrt($magnitudeA) * sqrt($magnitudeB);

        if ($denominator == 0) {
            return null;
        }

        return $dotProduct / $denominator;
    }
}
