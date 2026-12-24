<?php

namespace App\Http\Controllers\Api\RAG;

use App\Http\Controllers\Controller;
use App\Services\RAG\RagChatService;
use Illuminate\Http\Request;

class RagChatController extends Controller
{
    public function chat(Request $request, RagChatService $service)
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:2000'],
            'conversation_id' => ['nullable', 'integer'],
        ]);

        $userId = (int) config('services.imsagent.user_id');

        if (!$userId || !\App\Models\User::whereKey($userId)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'IMSAgent user configuration is invalid.',
            ], 500);
        }

        $result = $service->chat(
            $validated['question'],
            $userId,
            $validated['conversation_id'] ?? null
        );

        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }
}
