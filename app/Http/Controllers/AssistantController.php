<?php

namespace App\Http\Controllers;

use App\Services\Assistant\AssistantService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

/**
 * Endpoint chat AI Assistant IMS (dipanggil widget chat di layout).
 * Semua role yang login boleh memakai; data yang bisa dibaca asisten
 * mengikuti hak akses menu role masing-masing (lihat AssistantTools).
 */
class AssistantController extends Controller
{
    public function chat(Request $request): JsonResponse
    {
        $data = $request->validate([
            'pesan' => 'required|string|max:1000',
            'riwayat' => 'nullable|array|max:12',
            'riwayat.*.role' => 'required|in:user,assistant',
            'riwayat.*.content' => 'required|string|max:4000',
        ], [
            'pesan.required' => 'Pesan tidak boleh kosong.',
            'pesan.max' => 'Pesan maksimal 1000 karakter.',
        ]);

        try {
            $hasil = (new AssistantService($request->user()))->tanya(trim($data['pesan']), $data['riwayat'] ?? []);
        } catch (RuntimeException $e) {
            return response()->json(['ok' => false, 'pesan' => $e->getMessage()], 503);
        } catch (\Throwable $e) {
            report($e);

            return response()->json(['ok' => false, 'pesan' => 'Terjadi kesalahan pada asisten. Coba lagi.'], 500);
        }

        return response()->json([
            'ok' => true,
            'balasan' => $hasil['balasan'],
            'tools' => $hasil['tools'],
            'sumber' => $hasil['sumber'] ?? [], // judul dokumen RAG yang dipakai
        ]);
    }
}
