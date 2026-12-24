<?php

namespace App\Http\Controllers\Api\RAG;

use App\Http\Controllers\Controller;
use App\Models\RagDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
// use Sabberworm\CSS\Rule\Rule;

class RagDocumentController extends Controller
{
    //Menampilkan Seluruh dokumen RAG

    public function index(){
        $documents = RagDocument::withCount('chunks')
            ->latest()
            ->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Data dokumen berhasil diambil.',
            'data' => $documents,
        ]);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => [
                'nullable',
                Rule::in(['SOP', 'Panduan', 'Manual']),
            ],
            'file' => [
                'required',
                'file',
                'mimes:pdf,docx,txt',
                'max:20480',
            ],
        ]);

        $file = $request->file('file');

        $path = $file->store('rag-documents', 'local');

        try {
            $document = RagDocument::create([
                'title' => $validated['title'],
                'file_path' => $path,
                'file_type' => strtolower(
                    $file->getClientOriginalExtension()
            ),
            'category' => $validated['category'] ?? null,
            'status' => 'pending',
            'uploaded_by' => $request->user()?->id,
        ]);
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($path);
            throw $e;
        }

        return response()->json([
            'success' => true,
            'message' => 'Dokumen berhasil Diunggah.',
            'data' => $document,
        ], 201);
    }

    //  Menampilkan detail dokumen

    public function show($id)
    {
        $document = RagDocument::withCount('chunks')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $document,
        ]);
    }

    // Menghapus dokumen beserta file

    public function destroy($id)
    {
        $document = RagDocument::findOrFail($id);

        Storage::disk('local')->delete($document->file_path);

        // Chunks akan terhapus melalui cascade foreign key.
        $document->delete();

        return response()->json([
            'success' => true,
            'message' => 'Dokumen berhasil dihapus.',
        ]);
    }

}
