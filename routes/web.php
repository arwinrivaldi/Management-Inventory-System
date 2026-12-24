<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\Laporan\KartuStokController;
use App\Http\Controllers\Laporan\LaporanController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\Master\MaterialController;
use App\Http\Controllers\Master\SupplierController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SupervisorController;
use App\Http\Controllers\SupervisorPPICController;
use App\Http\Controllers\Transaksi\BarangKeluarController;
use App\Http\Controllers\Transaksi\BarangMasukController;
use App\Http\Controllers\Transaksi\BonPermintaanController;
use App\Http\Controllers\Transaksi\StockOpnameController;
use App\Http\Controllers\Api\RAG\RagDocumentController;
use App\Http\Controllers\RAG\RagDocumentController as DokumenRagController;
use App\Http\Controllers\Api\RAG\RagConversationController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\VerifyImsAgentToken;
use App\Services\TelegramService;
use App\Services\RAG\EmbeddingProcessingService;
use App\Models\RagDocument;
use App\Services\RAG\SimilaritySearchService;
use App\Services\RAG\RagChatService;
use App\Http\Controllers\Api\RAG\RagChatController;
use App\Support\Rute;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Pola URL: /{role}/{nama-user}/{menu}
|--------------------------------------------------------------------------
| Contoh: /manager/budi-santoso/bon-permintaan
|         /staff/andi/bon-permintaan/12/print
|
| Hak akses menu per role diatur di App\Support\Rute::AKSES_MENU.
| Route sebuah menu HANYA didaftarkan untuk role yang boleh, jadi role lain
| otomatis mendapat 404/403 walaupun mengetik URL-nya langsung.
| Nama route: {role}.{menu}.{aksi}, mis. manager.barang-keluar.detail
| Di view/controller cukup pakai Rute::ke('barang-keluar.detail', $id).
*/

/** Route per menu (tanpa prefix). */
$menuRute = [

    'material' => function () {
        Route::resource('materials', MaterialController::class);
    },

    'barang-masuk' => function () {
        Route::resource('barang-masuk', BarangMasukController::class);
        Route::get('barang-masuk/{id}/detail', [BarangMasukController::class, 'detail'])->name('barang-masuk.detail');
        Route::get('barang-masuk/detail/{id}/print', [BarangMasukController::class, 'printDetail'])->name('barang-masuk.print');
        Route::get('barang-masuk/{id}/print-all', [BarangMasukController::class, 'printAll'])->name('barang-masuk.print-all');
        Route::get('scan/material/{barcode}', [BarangMasukController::class, 'scanMaterial'])->name('barang-masuk.scan-material');
    },

    'barang-keluar' => function () {
        Route::get('barang-keluar-scan', [BarangKeluarController::class, 'scanLabel'])->name('barang-keluar.scan-label');
        Route::resource('barang-keluar', BarangKeluarController::class)
            ->except(['create', 'edit', 'update', 'destroy']);
        Route::get('barang-keluar/{id}/detail', [BarangKeluarController::class, 'detail'])->name('barang-keluar.detail');
        Route::get('barang-keluar/{id}/print', [BarangKeluarController::class, 'print'])->name('barang-keluar.print');
        Route::get('barang-keluar/create/{id}', [BarangKeluarController::class, 'create'])->name('barang-keluar.create');
        Route::post('barang-keluar/{id}/approve', [BarangKeluarController::class, 'approveBarangKeluar'])->name('barang-keluar.approve');
    },

    'bon-permintaan' => function () {
        Route::resource('bon-permintaan', BonPermintaanController::class)
            ->only(['index', 'store', 'destroy']);
        Route::get('bon-permintaan/{id}/detail', [BonPermintaanController::class, 'bonDetail'])->name('bon-permintaan.detail');
        Route::get('bon-permintaan/{id}/print', [BonPermintaanController::class, 'printBon'])->name('bon-permintaan.print');
        Route::post('bon-permintaan/{id}/approve', [BonPermintaanController::class, 'approve'])->name('bon-permintaan.approve');
    },

    'stock-opname' => function () {
        Route::get('stock-opname', [StockOpnameController::class, 'index'])->name('stock-opname.index');
        Route::post('stock-opname', [StockOpnameController::class, 'store'])->name('stock-opname.store');
        Route::post('stock-opname/{id}/approve', [StockOpnameController::class, 'approve'])->name('stock-opname.approve');
        Route::post('stock-opname/{id}/reject', [StockOpnameController::class, 'reject'])->name('stock-opname.reject');
        Route::delete('stock-opname/{id}', [StockOpnameController::class, 'destroy'])->name('stock-opname.destroy');
    },

    'laporan' => function () {
        // URL /laporan diarahkan ke laporan barang masuk
        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/barang-masuk', [LaporanController::class, 'masuk'])->name('laporan.masuk');
        Route::get('laporan/barang-masuk/pdf', [LaporanController::class, 'masukPdf'])->name('laporan.masuk.pdf');
        Route::get('laporan/barang-masuk/excel', [LaporanController::class, 'masukExcel'])->name('laporan.masuk.excel');
        Route::get('laporan/barang-keluar', [LaporanController::class, 'keluar'])->name('laporan.keluar');
        Route::get('laporan/barang-keluar/pdf', [LaporanController::class, 'keluarPdf'])->name('laporan.keluar.pdf');
        Route::get('laporan/barang-keluar/excel', [LaporanController::class, 'keluarExcel'])->name('laporan.keluar.excel');
    },

    'kartu-stok' => function () {
        Route::get('kartu-stok', [KartuStokController::class, 'index'])->name('kartu-stok.index');
    },

    'vendor' => function () {
        Route::resource('suppliers', SupplierController::class);
    },

    'pegawai' => function () {
        Route::resource('users', UserController::class);

        Route::get('test-telegram', function (TelegramService $telegram) {
            $result = $telegram->sendMessage(
                "🚀 <b>Management System Inventory</b>\n\n" .
                "Koneksi Telegram Bot berhasil!\n\n" .
                'Status: Connected'
            );
  
            return response()->json([
                'success' => $result['ok'] ?? false,
                'message' => 'Telegram notification test',
                'response' => $result,
            ]);
        })->name('telegram.test');
    },

    // Basis pengetahuan RAG (khusus ADMIN): unggah -> chunk -> embedding
    'dokumen-rag' => function () {
        Route::get('dokumen-rag', [DokumenRagController::class, 'index'])->name('dokumen-rag.index');
        Route::post('dokumen-rag', [DokumenRagController::class, 'store'])->name('dokumen-rag.store');
        Route::post('dokumen-rag/uji', [DokumenRagController::class, 'uji'])->middleware('throttle:20,1')->name('dokumen-rag.uji');
        Route::post('dokumen-rag/{id}/chunk', [DokumenRagController::class, 'chunk'])->name('dokumen-rag.chunk');
        Route::post('dokumen-rag/{id}/embed', [DokumenRagController::class, 'embed'])->name('dokumen-rag.embed');
        Route::get('dokumen-rag/{id}/chunks', [DokumenRagController::class, 'chunks'])->name('dokumen-rag.chunks');
        Route::get('dokumen-rag/{id}/unduh', [DokumenRagController::class, 'unduh'])->name('dokumen-rag.unduh');
        Route::delete('dokumen-rag/{id}', [DokumenRagController::class, 'destroy'])->name('dokumen-rag.destroy');
    },
];

/** Controller dashboard per role. */
$dashboardRole = [
    'ADMIN' => AdminController::class,
    'STAFF' => StaffController::class,
    'SUPERVISOR' => SupervisorController::class,
    'SUPERVISORPPIC' => SupervisorPPICController::class,
    'MANAGER' => ManagerController::class,
];

/*
|--------------------------------------------------------------------------
| /dashboard -> dashboard sesuai role
|--------------------------------------------------------------------------
*/

// Halaman utama: belum login -> /login, sudah login -> dashboard role-nya
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware('auth')->get('/dashboard', function () {
    abort_unless(isset(Rute::PREFIX[Rute::role()]), 403);

    return redirect()->to(Rute::ke('dashboard'));
})->name('dashboard');

/*
|--------------------------------------------------------------------------
| QR label barang masuk (netral, tanpa role)
|--------------------------------------------------------------------------
| Label yang dicetak berisi URL ini sehingga bisa discan oleh role mana pun
| yang punya akses Barang Masuk. /admin/scan/material/... untuk label lama.
*/

$bukaScan = function (string $barcode) {
    abort_unless(Rute::boleh('barang-masuk'), 403, 'Anda tidak punya akses ke data Barang Masuk.');

    return redirect()->to(Rute::ke('barang-masuk.scan-material', $barcode));
};

Route::middleware('auth')->group(function () use ($bukaScan) {
    Route::get('/scan/{barcode}', $bukaScan)->name('scan.material');
    Route::get('/admin/scan/material/{barcode}', $bukaScan); // label lama
});


/*
|--------------------------------------------------------------------------
| Route per role: /{role}/{pengguna}/...
|--------------------------------------------------------------------------
*/

foreach (Rute::PREFIX as $role => $prefix) {
    Route::middleware(['auth', 'role:' . $role])
        ->prefix($prefix . '/{pengguna}')
        ->name($prefix . '.')
        ->group(function () use ($role, $menuRute, $dashboardRole) {

            Route::get('dashboard', [$dashboardRole[$role], 'dashboard'])->name('dashboard');

            foreach (Rute::menuUntukRole($role) as $menu) {
                $menuRute[$menu]();
            }
        });
}

/*
|--------------------------------------------------------------------------
| PROFILE (SEMUA ROLE BOLEH)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Hapus akun sendiri dinonaktifkan: akun hanya dihapus Admin lewat menu Pegawai.

    // Perpanjang sesi (tombol "Tetap Login" pada popup auto-logout / aktivitas di halaman).
    // Waktu aktif terakhir diperbarui oleh middleware CekSesiIdle.
    Route::post('/sesi/perpanjang', fn () => response()->json([
        'ok' => true,
        'sisa_detik' => (int) config('session.idle_timeout') * 60,
    ]))->middleware('throttle:30,1')->name('sesi.perpanjang');

    // AI Assistant IMS (widget chat). Maks 20 pesan/menit per user.
    Route::post('/assistant/chat', [AssistantController::class, 'chat'])
        ->middleware('throttle:20,1')
        ->name('assistant.chat');
});

// RAG (kelola dokumen hanya ADMIN; UI-nya di menu Dokumen RAG)
Route::middleware(['auth'])->prefix('rag')->group(function () {
    Route::get('/documents', [RagDocumentController::class, 'index'])
        ->middleware('role:ADMIN')->name('rag.documents.index');

    Route::post('/documents', [RagDocumentController::class, 'store'])
        ->middleware('role:ADMIN')->name('rag.documents.store');

    Route::get('/documents/{id}', [RagDocumentController::class, 'show'])
        ->middleware('role:ADMIN')->name('rag.documents.show');

    Route::delete('/documents/{id}', [RagDocumentController::class, 'destroy'])
        ->middleware('role:ADMIN')->name('rag.documents.destroy');

    Route::post('/documents/{document}/embed', function (
        RagDocument $document,
        EmbeddingProcessingService $service
    ) {
        $total = $service->process($document);

        return response()->json([
            'message' => 'Embedding berhasil diproses.',
            'document_id' => $document->id,
            'total_chunks_embedded' => $total,
        ]);
    })->middleware('role:ADMIN')->name('rag.documents.embed');

    Route::post('/search', function(
        Illuminate\Http\Request $request,
        SimilaritySearchService $service
    ) {
        $validated = $request->validate([
            'query' => ['required', 'string', 'max:2000'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $results = $service->search(
            $validated['query'],
            $validated['limit'] ?? 5
        );

        return response()->json([
            'message' => 'Similarity search progress berhasil.',
            'query' => $validated['query'],
            'total_results' => count($results),
            'results' => $results,

        ]);
    })->name('rag.search');

    Route::post('retrieve', function (
        Illuminate\Http\Request $request,
        \App\Services\RAG\RetrievalService $service
        ) {
            $validated = $request->validate([
            'query' => ['required', 'string', 'max:2000'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $result = $service->retrieve(
            $validated['query'],
            $validated['limit'] ?? 5
        );

        return response()->json($result);
        })->name('rag.retrieve');

        // RAG Chat Service
        Route::post('/chat', function (
            Request $request,
            RagChatService $service
        ) {
            $validated = $request->validate([
                'question' => ['required', 'string', 'max:2000'],
                'conversation_id' => ['nullable', 'integer', 'exists:rag_conversations,id'],
            ]);

            $result = $service->chat(
                $validated['question'],
                $request->user()->id,
                $validated['conversation_id'] ?? null
            );

            return response()->json([
                'success' => true,
                'data' => $result,
            ]);
        })->name('rag.chat');


        Route::get('/conversations', [RagConversationController::class, 'index'])->name('rag.conversations.index');
        Route::post('/conversations', [RagConversationController::class, 'store'])->name('rag.conversations.store');
        Route::get('/conversations/{id}', [RagConversationController::class, 'show'])->name('rag.conversations.show');
        Route::delete('/conversations/{id}', [RagConversationController::class, 'destroy'])->name('rag.conversations.destroy');

});
require __DIR__.'/auth.php';