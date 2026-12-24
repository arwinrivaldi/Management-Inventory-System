<?php

namespace App\Services\RAG;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class EmbeddingService
{
    public function generate(string $text): array
    {
        $apiKey = config('services.sumopod.key');
        $baseUrl = rtrim(
            config('services.sumopod.base_url'),
            '/'
        );

        $model = config('services.sumopod.embedding_model');

        if (!$apiKey) {
            throw new RuntimeException(
                'Sumopod API Key belum dikonfigurasi.'
            );
        }

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(60)
            ->post($baseUrl . '/embeddings', [
                'model' => $model,
                'input' => $text,
            ]);

        if ($response->failed()) {
            throw new RuntimeException(
                'Embedding API gagal: ' .
                $response->body()
            );
        }

        $embedding = $response->json('data.0.embedding');

        if (!is_array($embedding) || empty($embedding)) {
            throw new RuntimeException(
                'Response embedding tidak valid.'
            );
        }

        return $embedding;
    }
}
