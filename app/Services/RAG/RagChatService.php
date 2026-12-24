<?php

namespace App\Services\RAG;

use App\Models\RagConversation;
use App\Models\RagMessage;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RagChatService
{
    public function __construct(
        protected RetrievalService $retrievalService,
        protected ChatCompletionService $chatService
    ) {}

    public function chat(
        string $question,
        int $userId,
        ?int $conversationId = null
    ): array {
        // 1. Ambil atau buat conversation
        if ($conversationId) {
            $conversation = RagConversation::where('user_id', $userId)
                ->findOrFail($conversationId);
        } else {
            $conversation = RagConversation::create([
                'user_id' => $userId,
                'title' => mb_substr($question, 0, 60),
            ]);
        }
        
        // Ambil riwayat percakapan sebelumnya
        $history = $conversation->messages()
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get()
            ->reverse()
            ->map(fn ($message) => [
                'role' => $message->role,
                'content' => $message->content,
            ])
            ->values()
            ->all();

        // 2. Proses retrieval
        $retrieval = $this->retrievalService->retrieve($question, 5);

        if (empty($retrieval['results'])) {
            throw new RuntimeException(
                'Informasi tidak ditemukan dalam knowledge base.'
            );
        }

        // 3. Proses LLM
        $completion = $this->chatService->generate(
            $question,
            $retrieval['context'],
            $history
        );

        // 4. Simpan pertanyaan dan jawaban
        $sources = collect($retrieval['results'])
            ->map(fn ($item) => [
                'document_id' => $item['document_id'],
                'document_title' => $item['document_title'],
                'chunk_id' => $item['chunk_id'],
                'similarity' => $item['similarity'],
            ])
            ->values()
            ->all();

        DB::transaction(function () use (
            $conversation,
            $question,
            $completion,
            $sources
        ) {
            $conversation->messages()->create([
                'role' => 'user',
                'content' => $question,
            ]);

            $conversation->messages()->create([
                'role' => 'assistant',
                'content' => $completion['answer'],
                'sources' => $sources,
                'model' => $completion['model'] ?? null,
                'usage' => $completion['usage'] ?? null,
            ]);

            $conversation->touch();
        });

        return [
            'conversation_id' => $conversation->id,
            'question' => $question,
            'answer' => $completion['answer'],
            'model' => $completion['model'],
            'sources' => $sources,
            'usage' => $completion['usage'],
        ];
    }
}
