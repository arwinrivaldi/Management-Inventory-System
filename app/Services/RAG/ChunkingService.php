<?php

namespace App\Services\RAG;

class ChunkingService
{
    protected int $chunkSize = 1000;

    protected int $overlap = 150;

    /**
     * Memecah teks menjadi beberapa chunks.
     */
    public function split(string $text): array
    {
        $text = trim($text);

        if ($text === '') {
            return [];
        }

        $chunks = [];

        $length = mb_strlen($text, 'UTF-8');

        $start = 0;

        while ($start < $length) {
            $chunk = mb_substr(
                $text,
                $start,
                $this->chunkSize,
                'UTF-8'
            );

            $chunk = trim($chunk);

            if ($chunk !== '') {
                $chunks[] = $chunk;
            }

            $start += ($this->chunkSize - $this->overlap);
        }

        return $chunks;
    }
}
