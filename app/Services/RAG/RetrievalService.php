<?php

namespace App\Services\RAG;

class RetrievalService
{
    public function __construct(
        protected SimilaritySearchService $searchService,
        protected ContextBuilderService $contextBuilder
    ) {}

    public function retrieve(
        string $query,
        int $limit = 5
    ): array {
        // 1. Cari chunks paling relevan
        $results = $this->searchService->search(
            $query,
            $limit
        );

        // 2. Susun konteks dari hasil pencarian
        $context = $this->contextBuilder->build($results);

        return [
            'query' => $query,
            'total_results' => count($results),
            'results' => $results,
            'context' => $context,
        ];
    }
}
