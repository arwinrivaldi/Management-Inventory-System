<?php

namespace App\Http\Controllers\RAG;

use App\Http\Controllers\Controller;
use App\Models\RagDocument;
use App\Services\RAG\DocumentProcessingService;
use App\Services\RAG\EmbeddingProcessingService;
use App\Services\RAG\SimilaritySearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

/**
 * Halaman "Dokumen RAG" (khusus ADMIN, menu dokumen-rag di App\Support\Rute).
 *
 * Alur dari UI (AJAX, satu langkah per request supaya progresnya terlihat):
 *   1. store()  : unggah file           -> status pending
 *   2. chunk()  : ekstrak teks + chunk   -> DocumentProcessingService
 *   3. embed()  : buat embedding         -> EmbeddingProcessingService -> status processed
 */
class RagDocumentController extends Controller
{
    public const KATEGORI = ['SOP', 'Panduan', 'Manual'];

    public const MAKS_KB = 20480; // 20 MB

    public function index()
    {
        $documents = RagDocument::query()
            ->with('uploader:id,name')
            ->withCount([
                'chunks',
                'chunks as chunks_embedded_count' => fn ($q) => $q->whereNotNull('embedding'),
            ])
            ->latest()
            ->get()
            ->each(function (RagDocument $d) {
                $d->setAttribute('status_tampil', self::statusTampil($d));
                $d->setAttribute('ukuran', Storage::disk('local')->exists($d->file_path)
                    ? Storage::disk('local')->size($d->file_path) : null);
            });

        $statistik = [
            'total' => $documents->count(),
            'siap' => $documents->where('status_tampil', 'siap')->count(),
            'chunk' => (int) $documents->sum('chunks_embedded_count'),
            'gagal' => $documents->where('status_tampil', 'gagal')->count(),
        ];

        return view('admin.rag-documents', [
            'documents' => $documents,
            'statistik' => $statistik,
            'kategori' => self::KATEGORI,
            'maksKb' => self::MAKS_KB,
            'apiAktif' => (bool) config('services.sumopod.key'),
        ]);
    }

    /** Langkah 1: unggah file. */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', Rule::in(self::KATEGORI)],
            'file' => ['required', 'file', 'mimes:pdf,docx,txt', 'max:' . self::MAKS_KB],
        ], [
            'title.required' => 'Judul dokumen wajib diisi.',
            'file.required' => 'Pilih file dokumen terlebih dahulu.',
            'file.mimes' => 'Format file harus PDF, DOCX, atau TXT.',
            'file.max' => 'Ukuran file maksimal 20 MB.',
            'file.uploaded' => 'File gagal diunggah. Pastikan ukurannya tidak melebihi batas server (upload_max_filesize).',
        ]);

        $file = $request->file('file');
        $path = $file->store('rag-documents', 'local');

        try {
            $document = RagDocument::create([
                'title' => trim($validated['title']),
                'file_path' => $path,
                'file_type' => strtolower($file->getClientOriginalExtension()),
                'category' => $validated['category'] ?? null,
                'status' => 'pending',
                'uploaded_by' => $request->user()->id,
            ]);
        } catch (Throwable $e) {
            Storage::disk('local')->delete($path);
            throw $e;
        }

        return response()->json([
            'ok' => true,
            'pesan' => 'Dokumen berhasil diunggah.',
            'id' => $document->id,
        ], 201);
    }

    /** Langkah 2: ekstrak teks + pecah jadi chunk. */
    public function chunk(int $id, DocumentProcessingService $service): JsonResponse
    {
        $document = RagDocument::findOrFail($id);
        @set_time_limit(300);

        try {
            $total = $service->process($document);
        } catch (Throwable $e) {
            return $this->gagal($document, 'Ekstrak teks gagal', $e);
        }

        return response()->json([
            'ok' => true,
            'pesan' => "Teks berhasil diekstrak menjadi {$total} chunk.",
            'total_chunk' => $total,
        ]);
    }

    /** Langkah 3: buat embedding setiap chunk (memanggil API SumoPod). */
    public function embed(int $id, EmbeddingProcessingService $service): JsonResponse
    {
        $document = RagDocument::findOrFail($id);
        @set_time_limit(0);

        try {
            $total = $service->process($document);
        } catch (Throwable $e) {
            return $this->gagal($document, 'Embedding gagal', $e);
        }

        return response()->json([
            'ok' => true,
            'pesan' => "{$total} chunk berhasil dibuat embedding-nya. Dokumen siap dipakai Asisten.",
            'total_embedding' => $total,
        ]);
    }

    /** Isi chunk untuk modal "Lihat isi". */
    public function chunks(int $id): JsonResponse
    {
        $document = RagDocument::findOrFail($id);

        $chunks = $document->chunks()
            ->orderBy('chunk_index')
            ->get(['id', 'chunk_index', 'content', 'embedding'])
            ->map(fn ($c) => [
                'no' => $c->chunk_index + 1,
                'isi' => $c->content,
                'karakter' => mb_strlen($c->content),
                'embedding' => is_array($c->embedding) ? count($c->embedding) : 0,
            ]);

        return response()->json([
            'ok' => true,
            'judul' => $document->title,
            'chunks' => $chunks,
        ]);
    }

    public function unduh(int $id)
    {
        $document = RagDocument::findOrFail($id);
        abort_unless(Storage::disk('local')->exists($document->file_path), 404, 'File dokumen tidak ditemukan.');

        $nama = Str::slug($document->title) . '.' . $document->file_type;

        return Storage::disk('local')->download($document->file_path, $nama);
    }

    public function destroy(int $id)
    {
        $document = RagDocument::findOrFail($id);

        Storage::disk('local')->delete($document->file_path);
        $document->delete(); // chunk ikut terhapus (cascade)

        return back()->with('success', "Dokumen \"{$document->title}\" berhasil dihapus dari basis pengetahuan.");
    }

    /** Uji pencarian: chunk mana yang paling relevan untuk sebuah pertanyaan. */
    public function uji(Request $request, SimilaritySearchService $service): JsonResponse
    {
        $validated = $request->validate([
            'query' => ['required', 'string', 'max:2000'],
        ], ['query.required' => 'Tulis pertanyaan untuk diuji.']);

        try {
            $hasil = $service->search($validated['query'], 5);
        } catch (Throwable $e) {
            Log::warning('RAG uji pencarian gagal', ['error' => $e->getMessage()]);

            return response()->json(['ok' => false, 'pesan' => $this->pesanRamah($e)], 422);
        }

        return response()->json([
            'ok' => true,
            'hasil' => array_map(fn ($r) => [
                'judul' => $r['document_title'] ?? '-',
                'skor' => round((float) $r['similarity'] * 100, 1),
                'isi' => Str::limit($r['content'], 400),
            ], $hasil),
        ]);
    }

    /** pending | chunk (belum embedding) | siap | gagal */
    public static function statusTampil(RagDocument $d): string
    {
        if ($d->status === 'failed') {
            return 'gagal';
        }
        $total = (int) ($d->chunks_count ?? 0);
        $embed = (int) ($d->chunks_embedded_count ?? 0);

        if ($total === 0) {
            return 'pending';
        }

        return $embed >= $total ? 'siap' : 'chunk';
    }

    private function gagal(RagDocument $document, string $judul, Throwable $e): JsonResponse
    {
        Log::warning("RAG: {$judul}", ['document_id' => $document->id, 'error' => $e->getMessage()]);

        $document->update(['status' => 'failed']);

        return response()->json([
            'ok' => false,
            'pesan' => $judul . ': ' . $this->pesanRamah($e),
        ], 422);
    }

    private function pesanRamah(Throwable $e): string
    {
        $pesan = $e->getMessage();

        return match (true) {
            str_contains($pesan, 'API Key belum') => 'API key SumoPod belum diisi di .env (SUMOPOD_API_KEY).',
            str_contains($pesan, 'Poppler') => 'Poppler (pdftotext.exe) tidak ditemukan di C:\\poppler\\Library\\bin. Pasang Poppler untuk membaca PDF.',
            str_contains($pesan, '401') || str_contains(strtolower($pesan), 'authentication') => 'API key SumoPod tidak valid.',
            str_contains($pesan, 'Embedding API gagal') => 'Layanan embedding menolak permintaan. ' . Str::limit(strip_tags(Str::after($pesan, 'gagal:')), 200),
            str_contains($pesan, 'cURL error') || str_contains($pesan, 'Connection') => 'Tidak bisa terhubung ke layanan AI. Periksa koneksi internet server.',
            default => Str::limit($pesan, 300),
        };
    }
}
