<?php

use App\Http\Controllers\AdminController;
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
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Redirect Dashboard Based On Role
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->get('/dashboard', function () {

    return match (Auth::user()->role) {
        'ADMIN' => redirect()->route('admin.dashboard'),
        'STAFF' => redirect()->route('staff.dashboard'),
        'SUPERVISOR' => redirect()->route('supervisor.dashboard'),
        'SUPERVISORPPIC' => redirect()->route('supervisorppic.dashboard'),
        'MANAGER' => redirect()->route('manager.dashboard'),
        default => abort(403),
    };

})->name('dashboard');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:ADMIN,SUPERVISOR,SUPERVISORPPIC,MANAGER,STAFF'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        Route::resource('materials', MaterialController::class);
        Route::resource('suppliers', SupplierController::class);
        Route::resource('users', UserController::class);

        Route::resource('barang-masuk', BarangMasukController::class);
        Route::get('barang-masuk/{id}/detail', [BarangMasukController::class, 'detail'])->name('barang-masuk.detail');
        Route::get('barang-masuk/detail/{id}/print', [BarangMasukController::class, 'printDetail'])->name('barang-masuk.print');
        Route::get('/barang-masuk/{id}/print-all', [BarangMasukController::class, 'printAll'])->name('barang-masuk.print-all');
        Route::get('/scan/material/{barcode}', [BarangMasukController::class, 'scanMaterial'])->name('barang-masuk.scan-material');
        Route::get('/barang-keluar-scan', [BarangKeluarController::class, 'scanLabel'])->name('barang-keluar.scan-label');
        Route::resource('barang-keluar', BarangKeluarController::class)
            ->except(['create', 'edit', 'update', 'destroy']);
        Route::get('barang-keluar/{id}/detail', [BarangKeluarController::class, 'detail'])->name('barang-keluar.detail');
        Route::get('barang-keluar/{id}/print', [BarangKeluarController::class, 'print'])->name('barang-keluar.print');
        Route::get('barang-keluar/create/{id}', [BarangKeluarController::class, 'create'])->name('barang-keluar.create');
        Route::post('barang-keluar/{id}/approve', [BarangKeluarController::class, 'approveBarangKeluar'])->name('barang-keluar.approve');
        // Laporan: URL lama /laporan diarahkan ke laporan barang masuk
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/barang-masuk', [LaporanController::class, 'masuk'])->name('laporan.masuk');
        Route::get('/laporan/barang-masuk/pdf', [LaporanController::class, 'masukPdf'])->name('laporan.masuk.pdf');
        Route::get('/laporan/barang-masuk/excel', [LaporanController::class, 'masukExcel'])->name('laporan.masuk.excel');
        Route::get('/laporan/barang-keluar', [LaporanController::class, 'keluar'])->name('laporan.keluar');
        Route::get('/laporan/barang-keluar/pdf', [LaporanController::class, 'keluarPdf'])->name('laporan.keluar.pdf');
        Route::get('/laporan/barang-keluar/excel', [LaporanController::class, 'keluarExcel'])->name('laporan.keluar.excel');

        Route::get('/kartu-stok', [KartuStokController::class, 'index'])
            ->name('kartu-stok.index');

        Route::get('/stock-opname', [StockOpnameController::class, 'index'])->name('stock-opname.index');
        Route::post('/stock-opname', [StockOpnameController::class, 'store'])->name('stock-opname.store');
        Route::post('/stock-opname/{id}/approve', [StockOpnameController::class, 'approve'])->name('stock-opname.approve');
        Route::post('/stock-opname/{id}/reject', [StockOpnameController::class, 'reject'])->name('stock-opname.reject');
        Route::delete('/stock-opname/{id}', [StockOpnameController::class, 'destroy'])->name('stock-opname.destroy');

        Route::resource('bon-permintaan', BonPermintaanController::class)
            ->only(['index', 'store', 'destroy']);
        Route::get('bon-permintaan/{id}/detail', [BonPermintaanController::class, 'bonDetail'])->name('bon-permintaan.detail');
        Route::get('bon-permintaan/{id}/print', [BonPermintaanController::class, 'printBon'])->name('bon-permintaan.print');
        Route::post('bon-permintaan/{id}/approve', [BonPermintaanController::class, 'approve'])->name('bon-permintaan.approve');

    });

    /*
|--------------------------------------------------------------------------
| TELEGRAM BOT TEST ROUTE
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:ADMIN'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/test-telegram', function (TelegramService $telegram) {

            $result = $telegram->sendMessage(
                "🚀 <b>Management System Inventory</b>\n\n" .
                "Koneksi Telegram Bot berhasil!\n\n" .
                "Status: Connected"
            );

            return response()->json([
                'success' => $result['ok'] ?? false,
                'message' => 'Telegram notification test',
                'response' => $result,
            ]);

        })->name('telegram.test');

    });

/*
|--------------------------------------------------------------------------
| STAFF (PEMOHON) ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:STAFF'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function () {

        Route::get('/dashboard', [StaffController::class, 'dashboard'])->name('dashboard');

        // Bon Permintaan & approval memakai route admin.bon-permintaan.*

    });

/*
|--------------------------------------------------------------------------
| SUPERVISOR ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:SUPERVISOR'])
    ->prefix('supervisor')
    ->name('supervisor.')
    ->group(function () {

        Route::get('/dashboard', [SupervisorController::class, 'dashboard'])->name('dashboard');

    });

/*
|--------------------------------------------------------------------------
| SUPERVISOR ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:SUPERVISORPPIC'])
    ->prefix('supervisorppic')
    ->name('supervisorppic.')
    ->group(function () {

        Route::get('/dashboard', [SupervisorPPICController::class, 'dashboard'])->name('dashboard');

    });

/*
|--------------------------------------------------------------------------
| MANAGER ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:MANAGER'])
    ->prefix('manager')
    ->name('manager.')
    ->group(function () {

        Route::get('/dashboard', [ManagerController::class, 'dashboard'])->name('dashboard');

    });
/*
|--------------------------------------------------------------------------
| PROFILE (SEMUA ROLE BOLEH)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
