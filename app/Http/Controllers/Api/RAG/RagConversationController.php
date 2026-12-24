<?php

namespace App\Http\Controllers\Api\RAG;

use App\Http\Controllers\Controller;
use App\Models\RagConversation;
use Illuminate\Http\Request;

class RagConversationController extends Controller
{
    // index Conversations
    public function index(Request $request)
    {
        $conversations = RagConversation::where(
            'user_id',
            $request->user()->id
        )

        ->withCount('messages')
        ->latest('updated_at')
        ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $conversations,
        ]);
    }

    // Membuat Conversation baru
    public function store(Request $request)
{
    $validated = $request->validate([
        'title' => ['nullable', 'string', 'max:255'],
    ]);

    $conversation = RagConversation::create([
        'user_id' => $request->user()->id,
        'title' => $validated['title'] ?? 'Percakapan Baru',
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Conversation berhasil dibuat.',
        'data' => $conversation,
    ], 201);
}

    // Melihat detail conversation atau show conversation
    public function show(Request $request, $id)
    {
        $conversation = RagConversation::where(
            'user_id',
            $request->user()->id
        )
        ->with('messages')
        ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $conversation,
        ]);
    }

    // Menghapus conversation yang ada 
    public function destroy(Request $request, $id)
    {
        $conversation = RagConversation::where(
            'user_id',
            $request->user()->id,
        )->findOrfail($id);

        $conversation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Conversation berhasil dihapus.'
        ]);
    }
}
