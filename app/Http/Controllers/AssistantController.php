<?php

namespace App\Http\Controllers;

use App\Models\RagConversation;
use App\Services\Assistant\AssistantService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Endpoint chat AI Assistant IMS / IMSAgent (dipanggil widget chat di layout).
 * Semua role yang login boleh memakai; data yang bisa dibaca asisten
 * mengikuti hak akses menu role masing-masing (lihat AssistantTools).
 *
 * Percakapan disimpan ke rag_conversations + rag_messages (sama dengan RagChatService),
 * per user. Widget mengirim conversation_id; kosong = percakapan baru.
 */
class AssistantController extends Controller
{
    /** Jumlah pesan terakhir yang dikirim ke model sebagai konteks. */
    private const MAKS_RIWAYAT = 10;

    public function chat(Request $request): JsonResponse
    {
        $data = $request->validate([
            'pesan' => 'required|string|max:1000',
            'conversation_id' => 'nullable|integer',
            // Dipakai hanya bila percakapan belum tersimpan di database (kompatibilitas widget lama)
            'riwayat' => 'nullable|array|max:12',
            'riwayat.*.role' => 'required|in:user,assistant',
            'riwayat.*.content' => 'required|string|max:4000',
        ], [
            'pesan.required' => 'Pesan tidak boleh kosong.',
            'pesan.max' => 'Pesan maksimal 1000 karakter.',
        ]);

        $user = $request->user();
        $pesan = trim($data['pesan']);

        // Hanya percakapan milik user ini; id milik orang lain / sudah dihapus -> percakapan baru
        $percakapan = ! empty($data['conversation_id'])
            ? RagConversation::where('user_id', $user->id)->find($data['conversation_id'])
            : null;

        $riwayat = $percakapan
            ? $percakapan->messages()->latest('id')->limit(self::MAKS_RIWAYAT)->get(['role', 'content'])
                ->reverse()->map(fn ($m) => ['role' => $m->role, 'content' => $m->content])->values()->all()
            : ($data['riwayat'] ?? []);

        try {
            $hasil = (new AssistantService($user))->tanya($pesan, $riwayat);
        } catch (RuntimeException $e) {
            return response()->json(['ok' => false, 'pesan' => $e->getMessage()], 503);
        } catch (\Throwable $e) {
            report($e);

            return response()->json(['ok' => false, 'pesan' => 'Terjadi kesalahan pada asisten. Coba lagi.'], 500);
        }

        $percakapan = $this->simpan($user->id, $percakapan, $pesan, $hasil);

        return response()->json([
            'ok' => true,
            'balasan' => $hasil['balasan'],
            'tools' => $hasil['tools'],
            'sumber' => $hasil['sumber'] ?? [], // judul dokumen RAG yang dipakai
            'conversation_id' => $percakapan?->id,
        ]);
    }

    /**
     * Simpan pertanyaan + jawaban. Gagal menyimpan tidak membatalkan jawaban ke user.
     */
    private function simpan(int $userId, ?RagConversation $percakapan, string $pesan, array $hasil): ?RagConversation
    {
        try {
            return DB::transaction(function () use ($userId, $percakapan, $pesan, $hasil) {
                $percakapan ??= RagConversation::create([
                    'user_id' => $userId,
                    'title' => Str::limit($pesan, 60, '…'),
                ]);

                $percakapan->messages()->create([
                    'role' => 'user',
                    'content' => $pesan,
                ]);

                $percakapan->messages()->create([
                    'role' => 'assistant',
                    'content' => $hasil['balasan'],
                    'sources' => $hasil['sumber_detail'] ?? [],
                    'model' => $hasil['model'] ?? null,
                    'usage' => ($hasil['usage'] ?? []) + ['tools' => $hasil['tools'] ?? []],
                ]);

                $percakapan->touch();

                return $percakapan;
            });
        } catch (\Throwable $e) {
            Log::warning('IMSAgent: gagal menyimpan percakapan', ['user_id' => $userId, 'error' => $e->getMessage()]);

            return $percakapan;
        }
    }
}
