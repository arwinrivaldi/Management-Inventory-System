<?php

namespace App\Services\RAG;

use App\Models\RagChunk;
use App\Models\RagDocument;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class DocumentProcessingService
{
    public function __construct(
        protected DocumentParserService $parser,
        protected ChunkingService $chunker
    ) {}

    public function process(RagDocument $document): int
    {
        $path = Storage::disk('local')->path(
            $document->file_path
        );

        try {
            $text = $this->parser->extract(
                $path,
                $document->file_type
            );

            $chunks = $this->chunker->split($text);

            if (empty($chunks)) {
                throw new \RuntimeException(
                    'Tidak ada teks yang dapat diproses.'
                );
            }

            return DB::transaction(function () use (
                $document,
                $chunks
            ) {
                $document->chunks()->delete();

                foreach ($chunks as $index => $content) {
                    RagChunk::create([
                        'document_id' => $document->id,
                        'chunk_index' => $index,
                        'content' => $content,
                        'embedding' => null,
                        'metadata' => [
                            'source' => $document->title,
                            'category' => $document->category,
                        ],
                    ]);
                }

                $document->update([
                    'status' => 'processed',
                ]);

                return count($chunks);
            });

        } catch (Throwable $e) {
            $document->update([
                'status' => 'failed',
            ]);

            throw $e;
        }
    }
}
