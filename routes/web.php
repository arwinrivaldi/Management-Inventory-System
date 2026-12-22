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
use App\Http\Controllers\UserController;
use App\Services\TelegramService;
use App\Support\Rute;
use Illuminate\Support\Facades\Route;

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

    // AI Assistant IMS (widget chat). Maks 20 pesan/menit per user.
    Route::post('/assistant/chat', [AssistantController::class, 'chat'])
        ->middleware('throttle:20,1')
        ->name('assistant.chat');
});

require __DIR__.'/auth.php';
