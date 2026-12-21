<?php

namespace App\Http\Controllers\Transaksi;

// use App\Helpers\WhatsappHelper;
use App\Rules\ValidasiQtyMaterial;
use App\Services\TelegramService;
use App\Http\Controllers\Controller;
use App\Models\BarangKeluar;
use App\Models\BarangKeluarDetail;
use App\Models\BarangMasukDetail;
use App\Models\BonPermintaan;
use App\Models\Material;
use App\Models\StockLog;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\StockAlertService;

class BarangKeluarController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LIST BARANG KELUAR
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $materials = Material::all();

        // USER BERDASARKAN ROLE
        $admin = User::where('role', 'admin')->get();
        $kepalaSeksi = User::where('role', 'supervisor')->get();
        $ppic = User::where('role', 'supervisorppic')->get();
        $manager = User::where('role', 'manager')->get();

        $barangMasuk = BarangMasukDetail::select('no_batch')
            ->whereNotNull('no_batch')
            ->where('no_batch', '!=', '')
            ->distinct()
            ->get();

        $barangKeluar = BarangKeluar::latest()->get();

        $bon = null;

        if ($request->bon) {
            $bon = BonPermintaan::with(['details', 'barangKeluar'])->find($request->bon);

            // Form hanya diisi dari BON yang siap diproses
            if ($bon && $this->alasanBonTidakBisaDiproses($bon)) {
                $bon = null;
            }
        }

        // // Material Keluar
        // $barangKeluar = BarangKeluarDetail::with(['material', 'barangKeluar', 'user'])
        //     ->latest()
        //     ->paginate(30, ['*'], 'keluar_page');

        return view('admin.barang-keluar', compact(
            'materials',
            'barangMasuk',
            'barangKeluar',
            'bon',
            'admin',
            'kepalaSeksi',
            'ppic',
            'manager',
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | FORM BARANG KELUAR DARI BON
    |--------------------------------------------------------------------------
    */

    public function create($id)
    {
        $bon = BonPermintaan::with(['details', 'barangKeluar'])->findOrFail($id);

        if ($alasan = $this->alasanBonTidakBisaDiproses($bon)) {
            return redirect()
                ->route(\App\Support\Rute::nama('bon-permintaan.index'))
                ->with('error', $alasan);
        }

        $materials = Material::all();

        $barangMasuk = BarangMasukDetail::select('no_batch')
            ->whereNotNull('no_batch')
            ->where('no_batch', '!=', '')
            ->distinct()
            ->get();

        // USER BERDASARKAN ROLE
        $admin = User::where('role', 'admin')->get();
        $kepalaSeksi = User::where('role', 'supervisor')->get();
        $ppic = User::where('role', 'supervisorppic')->get();
        $manager = User::where('role', 'manager')->get();

        $barangKeluar = BarangKeluar::latest()->get();

        return view('admin.barang-keluar', compact(
            'bon',
            'materials',
            'barangMasuk',
            'barangKeluar',
            'admin',
            'kepalaSeksi',
            'ppic',
            'manager',
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | SCAN LABEL BARANG MASUK (untuk mengisi form Barang Keluar)
    |--------------------------------------------------------------------------
    | Menerima kode barcode (BM-...) atau URL lengkap hasil scan QR label.
    */

    public function scanLabel(Request $request)
    {
        $kode = trim((string) $request->query('kode', ''));

        // QR label berisi URL .../scan/material/{barcode}; ambil segmen terakhir.
        if (str_contains($kode, '/')) {
            $kode = basename(parse_url($kode, PHP_URL_PATH) ?: $kode);
        }

        if ($kode === '') {
            return response()->json(['message' => 'Kode barcode kosong.'], 422);
        }

        // QR per material dari menu Material ("MAT-{no_material}"): isi material & satuan saja,
        // No Batch dipilih manual karena satu material bisa punya banyak batch.
        if (stripos($kode, Material::PREFIX_QR) === 0) {
            $material = Material::dariKodeQr($kode);

            if (! $material) {
                return response()->json(['message' => "QR material {$kode} tidak ditemukan."], 404);
            }

            return response()->json([
                'tipe' => 'material',
                'barang_masuk_detail_id' => null,
                'barcode' => $material->kodeQr(),
                'material_id' => $material->id,
                'no_material' => $material->no_material,
                'nama_material' => $material->nama_material,
                'satuan' => $material->satuan,
                'no_batch' => null,
                'kode_sap' => null,
                'lokasi' => $material->lokasi,
                'stok' => (float) $material->stok,
            ]);
        }

        /** @var BarangMasukDetail|null $detail */
        $detail = BarangMasukDetail::query()
            ->with('material')
            ->where('barcode', $kode)
            ->first();

        if (! $detail || ! $detail->material) {
            return response()->json(['message' => "Label {$kode} tidak ditemukan."], 404);
        }

        return response()->json([
            'tipe' => 'label',
            'barang_masuk_detail_id' => $detail->id,
            'barcode' => $detail->barcode,
            'material_id' => $detail->material_id,
            'no_material' => $detail->material->no_material,
            'nama_material' => $detail->material->nama_material,
            'satuan' => $detail->satuan ?: $detail->material->satuan,
            'no_batch' => $detail->no_batch,
            'kode_sap' => $detail->kode_sap,
            'lokasi' => $detail->material->lokasi,
            'stok' => (float) $detail->material->stok,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | STORE BARANG KELUAR
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'bon_permintaan_id' => 'required|exists:bon_permintaan,id',
            'tanggal' => 'required|date',
            'qty' => 'required|array',
            'material_id' => 'required|array',
            'material_id.*' => 'required|exists:materials,id',
            'qty.*' => 'required|numeric|gt:0',
            'satuan.*' => 'required',
            'good_issue.*' => 'required|string',
            'barang_masuk_detail_id' => 'nullable|array',
            'barang_masuk_detail_id.*' => 'nullable|exists:barang_masuk_details,id',
        ]);

        $telegramMessages = [];

        DB::beginTransaction();

        try {

            // Lock BON agar tidak diproses dua kali bersamaan
            $bon = BonPermintaan::with('barangKeluar')
                ->lockForUpdate()
                ->findOrFail($request->bon_permintaan_id);

            if ($alasan = $this->alasanBonTidakBisaDiproses($bon)) {
                throw new \Exception($alasan);
            }

            /*
            |--------------------------------------------------
            | GENERATE NOMOR BON KELUAR
            |--------------------------------------------------
            | Diturunkan dari nomor BON Permintaan (BPMBG -> BPLBG),
            | sehingga selalu unik dan mudah ditelusuri ke BON asalnya.
            */

            $noBarangKeluar = str_replace('/BPMBG/', '/BPLBG/', $bon->nomor);

            // Antisipasi bentrok dengan nomor format lama
            if (BarangKeluar::where('no_bon', $noBarangKeluar)->exists()) {
                $noBarangKeluar .= '-' . $bon->id;
            }

            /*
            |--------------------------------------------------
            | HEADER BARANG KELUAR
            |--------------------------------------------------
            */

            $barangKeluar = BarangKeluar::create([
                'bon_permintaan_id' => $bon->id,
                'no_bon' => $noBarangKeluar,
                'tanggal' => $request->tanggal,
                'pemohon' => $bon->pemohon,

                'kasie_pemohon' => $bon->kepala_seksi,
                'kasie_ppic' => $bon->ppic,
                'manager' => $bon->manager,
                'admin_gudang' => auth()->user()->name,
                'user_id' => auth()->id(),
            ]);

            $bon->update(['status' => 'processed']);

            /*
            |--------------------------------------------------
            | DETAIL BARANG KELUAR
            |--------------------------------------------------
            */

            foreach ($request->material_id as $key => $materialId) {

                // $qty = (int) $request->qty[$key];

                $material = Material::lockForUpdate()->findOrFail($materialId);

                // Validasi qty berdasarkan Satuan MATERIAL
                validator(
                    ['qty' => $request->qty[$key]],
                    [
                        'qty' => [
                            'required',
                            'numeric',
                            'gt:0',
                            new ValidasiQtyMaterial($material->satuan),
                        ],
                    ]
                )->validate();

                // Gunakan float agar angka desimal tidak terpotong
                $qty = (float) $request->qty[$key];

                if ($qty > $material->stok) {
                    throw new \Exception(
                        "Stok {$material->nama_material} tidak cukup! Sisa stok: {$material->stok}"
                    );
                }

                // Label hasil scan harus milik material yang sama dengan baris ini
                $barangMasukDetailId = $request->barang_masuk_detail_id[$key] ?? null;
                if ($barangMasukDetailId) {
                    $labelMaterialId = BarangMasukDetail::query()
                        ->whereKey($barangMasukDetailId)
                        ->value('material_id');

                    if ((int) $labelMaterialId !== (int) $materialId) {
                        throw new \Exception(
                            "Label barcode pada baris " . ($key + 1) . " bukan milik material {$material->nama_material}. Scan ulang atau kosongkan barisnya."
                        );
                    }
                }

                BarangKeluarDetail::create([
                    'barang_keluar_id' => $barangKeluar->id,
                    'barang_masuk_detail_id' => $barangMasukDetailId,
                    'material_id' => $materialId,
                    'qty' => $qty,
                    'satuan' => $request->satuan[$key],
                    'good_issue' => $request->good_issue[$key] ?? null,
                    'no_batch' => $request->no_batch[$key] ?? null,
                    'requirement' => $request->requirement[$key] ?? null,
                    'modul' => $request->modul[$key] ?? null,
                    'order_rsv' => $request->order_rsv[$key] ?? null,
                    'cc' => $request->cc[$key] ?? null,
                    'gl' => $request->gl[$key] ?? null,
                    'kode_sap' => $request->kode_sap[$key] ?? null,
                    'material_sap' => $request->material_sap[$key] ?? null,
                    'sloc' => $request->sloc[$key] ?? null,
                    'nkp' => $request->nkp[$key] ?? null,
                ]);

                /*
                |--------------------------------------------------
                | UPDATE STOK
                |--------------------------------------------------
                */

                // $stokSebelum = $material->stok;
                // $stokSesudah = $stokSebelum - $qty;

                // $material->update([
                //     'stok' => $stokSesudah,
                // ]);

                // $materialsToCheck[$material->id] = true;


                /*
|--------------------------------------------------
| NOTIF STOCK MINIMUM
|--------------------------------------------------
*/

                // if (
                //     (float) $stokSesudah <= (float) $material->minimum_stock
                //     && (float) $stokSebelum > (float) $material->minimum_stock
                // ) {

                //     $pesan =
                //         "⚠️ <b>STOCK MINIMUM ALERT</b>\n\n" .
                //         "📦 Material: {$material->nama_material}\n" .
                //         "🔖 Kode Material: {$material->no_material}\n" .
                //         "📉 Stok Saat Ini: {$stokSesudah}\n" .
                //         "📌 Minimum Stock: {$material->minimum_stock}\n\n" .
                //         "Mohon segera dilakukan restock.";

                //     // WhatsappHelper::kirim($pesan);

                //     $telegramMessages[] = $pesan;
                // }

                /*
                |--------------------------------------------------
                | LOG STOK
                |--------------------------------------------------
                */

                // StockLog::create([
                //     'material_id' => $materialId,
                //     'barang_keluar_id' => $barangKeluar->id,
                //     'tipe' => 'KELUAR',
                //     'stok_sebelum' => $stokSebelum,
                //     'qty' => $qty,
                //     'stok_sesudah' => $stokSesudah,
                //     'user_id' => auth()->id(),
                //     'good_issue' => $request->good_issue[$key] ?? null,
                //     'no_batch' => $request->no_batch[$key] ?? null,
                // ]);
            }

            DB::commit();

            $telegram = app(TelegramService::class);

            foreach ($telegramMessages as $message) {
                $telegram->sendMessage($message);
            }

            return redirect()
                ->route(\App\Support\Rute::nama('barang-keluar.index'))
                ->with('success', 'Barang berhasil dikeluarkan');
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
    }

    // public function approveBarangKeluar($id)
    // // {
    // //     $keluar = BarangKeluar::findOrFail($id);
    // //     $user = auth()->user();
    // //     $role = strtolower($user->role);

    // //     if ($role == 'admin' && ! $keluar->approve_admin) {

    // //         $keluar->approve_admin = 1;
    // //         $keluar->signed_admin_at = now();
    // //         $keluar->save();

    // //         return back()->with('success', 'Disetujui Admin Gudang');
    // //     }

    // //     if ($role == 'supervisorppic' && $keluar->approve_admin && ! $keluar->approve_kasie_ppic) {

    // //         $keluar->approve_kasie_ppic = 1;
    // //         $keluar->signed_kasie_ppic_at = now();
    // //         $keluar->save();

    // //         return back()->with('success', 'Disetujui Kasie PPIC');
    // //     }

    // //     if ($role == 'supervisor' && $keluar->approve_kasie_ppic && ! $keluar->approve_kasie_pemohon) {

    // //         $keluar->approve_kasie_pemohon = 1;
    // //         $keluar->signed_kasie_pemohon_at = now();
    // //         $keluar->save();

    // //         return back()->with('success', 'Disetujui Kasie Pemohon');
    // //     }

    // //     if ($role == 'manager' && $keluar->approve_kasie_pemohon && ! $keluar->approve_manager) {

    // //         $keluar->approve_manager = 1;
    // //         $keluar->signed_manager_at = now();
    // //         $keluar->save();

    // //         return back()->with('success', 'Disetujui Manager');
    // //     }

    // //     $stockAlert = app(StockAlertService::class);

    // //     foreach (array_keys($materialsToCheck) as $materialId) {
    // //         $material = Material::query()->find($materialId);

    // //         if ($material) {
    // //             $stockAlert->checkMinimumStock($material);
    // //         }
    // //     }

    // //     return back()->with('error', 'Tidak dapat melakukan approval');
    // // }
    // {

    //     {
    //         $user = auth()->user();
    //         $role = strtolower($user->role);

    //         $keluar = BarangKeluar::with('details')
    //             ->findOrFail($id);

    //         // APPROVAL ADMIN GUDANG
    //         if ($role === 'admin') {
    //             if ($keluar->approve_admin) {
    //                 return back()->with('error', 'Sudah disetujui Admin Gudang');
    //             }

    //             $keluar->update([
    //                 'approve_admin' => 1,
    //                 'signed_admin_at' => now(),
    //             ]);

    //             return back()->with('success', 'Disetujui Admin Gudang');
    //         }

    //         // APPROVAL SUPERVISOR PPIC
    //         if ($role === 'supervisorppic') {
    //             if (!$keluar->approve_admin || $keluar->approve_kasie_ppic) {
    //                 return back()->with('error', 'Approval PPIC belum dapat dilakukan');
    //             }

    //             $keluar->update([
    //                 'approve_kasie_ppic' => 1,
    //                 'signed_kasie_ppic_at' => now(),
    //             ]);

    //             return back()->with('success', 'Disetujui Kasie PPIC');
    //         }

    //         // APPROVAL SUPERVISOR PEMOHON
    //         if ($role === 'supervisor') {
    //             if (!$keluar->approve_kasie_ppic || $keluar->approve_kasie_pemohon) {
    //                 return back()->with('error', 'Approval Supervisor belum dapat dilakukan');
    //             }

    //             $keluar->update([
    //                 'approve_kasie_pemohon' => 1,
    //                 'signed_kasie_pemohon_at' => now(),
    //             ]);

    //             return back()->with('success', 'Disetujui Kasie Pemohon');
    //         }

    //         // APPROVAL MANAGER + UPDATE STOK
    //         if ($role === 'manager') {
    //             if (
    //                 !$keluar->approve_admin ||
    //                 !$keluar->approve_kasie_ppic ||
    //                 !$keluar->approve_kasie_pemohon ||
    //                 $keluar->approve_manager
    //             ) {
    //                 return back()->with('error', 'Approval Manager belum dapat dilakukan');
    //             }

    //             $materialIds = [];

    //             try {
    //                 DB::transaction(function () use ($keluar, &$materialIds) {

    //                     // Lock transaksi agar tidak diproses dua kali
    //                     $transaksi = BarangKeluar::with('details')
    //                         ->lockForUpdate()
    //                         ->findOrFail($keluar->id);

    //                     if ($transaksi->approve_manager) {
    //                         throw new \RuntimeException(
    //                             'Transaksi sudah disetujui Manager.'
    //                         );
    //                     }

    //                     foreach ($transaksi->details as $detail) {

    //                         $material = Material::lockForUpdate()
    //                             ->findOrFail($detail->material_id);

    //                         $qty = (float) $detail->qty;
    //                         $stokSebelum = (float) $material->stok;

    //                         if ($qty <= 0) {
    //                             throw new \RuntimeException(
    //                                 "Quantity material {$material->nama_material} tidak valid."
    //                             );
    //                         }

    //                         if ($qty > $stokSebelum) {
    //                             throw new \RuntimeException(
    //                                 "Stok {$material->nama_material} tidak cukup. " .
    //                                 "Stok tersedia: {$stokSebelum}"
    //                             );
    //                         }

    //                         $stokSesudah = $stokSebelum - $qty;

    //                         $material->update([
    //                             'stok' => $stokSesudah,
    //                         ]);

    //                         StockLog::create([
    //                             'material_id' => $material->id,
    //                             'barang_keluar_id' => $transaksi->id,
    //                             'tipe' => 'KELUAR',
    //                             'stok_sebelum' => $stokSebelum,
    //                             'qty' => $qty,
    //                             'stok_sesudah' => $stokSesudah,
    //                             'user_id' => auth()->id(),
    //                             'good_issue' => $detail->good_issue,
    //                             'no_batch' => $detail->no_batch,
    //                         ]);

    //                         $materialIds[] = $material->id;
    //                     }

    //                     // Approval final dilakukan dalam transaksi yang sama
    //                     $transaksi->update([
    //                         'approve_manager' => 1,
    //                         'signed_manager_at' => now(),
    //                     ]);
    //                 });

    //                 // Kirim/check Telegram hanya setelah transaksi DB berhasil
    //                 // $stockAlert = app(StockAlertService::class);

    //                 // foreach (array_unique($materialIds) as $materialId) {
    //                 //     $material = Material::find($materialId);

    //                 //     if ($material) {
    //                 //         $stockAlert->checkMinimumStock($material);
    //                 //     }
    //                 // }

    //                 // return back()->with(
    //                 //     'success',
    //                 //     'Disetujui Manager. Stok berhasil diperbarui.'
    //                 // );
    //                 try {
    //                         $stockAlert = app(StockAlertService::class);

    //                         foreach (array_unique($materialIds) as $materialId) {
    //                             $material = Material::find($materialId);

    //                             if ($material) {
    //                                 $stockAlert->checkMinimumStock($material);
    //                             }
    //                         }
    //                     } catch (\Throwable $telegramError) {
    //                         Log::error('Telegram minimum stock alert gagal', [
    //                             'barang_keluar_id' => $keluar->id,
    //                             'error' => $telegramError->getMessage(),
    //                         ]);
    //                     }

    //                     return back()->with(
    //                         'success',
    //                         'Disetujui Manager. Stok berhasil diperbarui.'
    //                     );

    //             } catch (\Throwable $e) {
    //                 Log::error('Approval Manager Barang Keluar gagal', [
    //                     'barang_keluar_id' => $keluar->id,
    //                     'error' => $e->getMessage(),
    //                 ]);

    //                 return back()->with('error', $e->getMessage());
    //             }
    //         }

    //         return back()->with('error', 'Role tidak memiliki akses approval.');
    //     }


public function approveBarangKeluar($id)
{
    $user = auth()->user();
    $role = strtolower($user->role);

    // Ambil transaksi
    $keluar = BarangKeluar::with('details')
        ->findOrFail($id);

    // 1. APPROVAL ADMIN GUDANG
    if ($role === 'admin') {
        if ($keluar->approve_admin) {
            return back()->with('error', 'Sudah disetujui Admin Gudang');
        }

        $keluar->update([
            'approve_admin' => 1,
            'signed_admin_at' => now(),
        ]);

        return back()->with('success', 'Disetujui Admin Gudang');
    }

    // 2. APPROVAL SUPERVISOR PPIC
    if ($role === 'supervisorppic') {
        if (!$keluar->approve_admin || $keluar->approve_kasie_ppic) {
            return back()->with('error', 'Approval PPIC belum dapat dilakukan');
        }

        $keluar->update([
            'approve_kasie_ppic' => 1,
            'signed_kasie_ppic_at' => now(),
        ]);

        return back()->with('success', 'Disetujui Kasie PPIC');
    }

    // 3. APPROVAL SUPERVISOR PEMOHON
    if ($role === 'supervisor') {
        if (!$keluar->approve_kasie_ppic || $keluar->approve_kasie_pemohon) {
            return back()->with('error', 'Approval Supervisor belum dapat dilakukan');
        }

        $keluar->update([
            'approve_kasie_pemohon' => 1,
            'signed_kasie_pemohon_at' => now(),
        ]);

        return back()->with('success', 'Disetujui Kasie Pemohon');
    }

    // 4. APPROVAL MANAGER + PENGURANGAN STOK
    if ($role === 'manager') {

        $materialIds = [];

        try {
            DB::transaction(function () use ($id, &$materialIds) {

                // Lock transaksi
                $transaksi = BarangKeluar::lockForUpdate()
                    ->findOrFail($id);

                // Periksa ulang seluruh approval di dalam transaksi
                if (
                    !$transaksi->approve_admin ||
                    !$transaksi->approve_kasie_ppic ||
                    !$transaksi->approve_kasie_pemohon ||
                    $transaksi->approve_manager
                ) {
                    throw new \RuntimeException(
                        'Approval Manager belum dapat dilakukan atau sudah diproses.'
                    );
                }

                $details = BarangKeluarDetail::where(
                    'barang_keluar_id',
                    $transaksi->id
                )->get();

                if ($details->isEmpty()) {
                    throw new \RuntimeException(
                        'Detail Barang Keluar tidak ditemukan.'
                    );
                }

                foreach ($details as $detail) {

                    $material = Material::lockForUpdate()
                        ->findOrFail($detail->material_id);

                    $qty = (float) $detail->qty;
                    $stokSebelum = (float) $material->stok;

                    if ($qty <= 0) {
                        throw new \RuntimeException(
                            "Quantity {$material->nama_material} tidak valid."
                        );
                    }

                    if ($qty > $stokSebelum) {
                        throw new \RuntimeException(
                            "Stok {$material->nama_material} tidak cukup. " .
                            "Stok tersedia: {$stokSebelum}"
                        );
                    }

                    $stokSesudah = $stokSebelum - $qty;

                    $material->update([
                        'stok' => $stokSesudah,
                    ]);

                    // Catat histori stok
                    StockLog::create([
                        'material_id' => $material->id,
                        'barang_keluar_id' => $transaksi->id,
                        'tipe' => StockLog::TIPE_KELUAR,
                        'stok_sebelum' => $stokSebelum,
                        'qty' => $qty,
                        'stok_sesudah' => $stokSesudah,
                        'no_batch' => $detail->no_batch,
                        'keterangan' => $detail->good_issue ? "GI {$detail->good_issue}" : null,
                        'user_id' => auth()->id(),
                    ]);

                    $materialIds[] = $material->id;
                }

                // Tandai approval Manager setelah seluruh stok berhasil diproses
                $transaksi->update([
                    'approve_manager' => 1,
                    'signed_manager_at' => now(),
                    'status' => BarangKeluar::STATUS_APPROVED,
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                ]);

                // BON asal ikut ditandai selesai
                if ($transaksi->bon_permintaan_id) {
                    BonPermintaan::whereKey($transaksi->bon_permintaan_id)
                        ->update(['status' => 'completed']);
                }
            });

        } catch (\Throwable $e) {

            Log::error('Approval Manager Barang Keluar gagal', [
                'barang_keluar_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', $e->getMessage());
        }

        // Cek minimum stock setelah transaksi database berhasil
        try {
            $stockAlert = app(StockAlertService::class);

            foreach (array_unique($materialIds) as $materialId) {
                /** @var Material|null $material */
                $material = Material::query()->find($materialId);

                if ($material) {
                    $stockAlert->checkMinimumStock($material);
                }
            }

        } catch (\Throwable $e) {

            Log::error('Telegram minimum stock alert gagal', [
                'barang_keluar_id' => $id,
                'error' => $e->getMessage(),
            ]);
        }

        return back()->with(
            'success',
            'Disetujui Manager. Stok berhasil diperbarui.'
        );
    }

    return back()->with(
        'error',
        'Role tidak memiliki akses approval.'
    );
}

    /*
    |--------------------------------------------------------------------------
    | DETAIL AJAX
    |--------------------------------------------------------------------------
    */

    public function detail($id)
    {
        $barangKeluar = BarangKeluar::with('details.material')
            ->findOrFail($id);

        return response()->json($barangKeluar);
    }

    /*
    |--------------------------------------------------------------------------
    | PRINT BON KELUAR
    |--------------------------------------------------------------------------
    */

    public function print($id)
    {
        $keluar = BarangKeluar::with(['details.material', 'bonPermintaan'])
            ->findOrFail($id);

        $pdf = Pdf::loadView('admin.barang-keluar-print', compact('keluar'))
            ->setPaper('A4', 'landscape');

        $filename = str_replace(['/', '\\'], '-', $keluar->no_bon);

        return $pdf->stream('BON-KELUAR-' . $filename . '.pdf');
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW DETAIL
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $barangKeluar = BarangKeluar::with('details.material')
            ->findOrFail($id);

        return view('admin.barang-keluar-show', compact('barangKeluar'));
    }

    /**
     * Mengembalikan alasan jika BON belum bisa diproses menjadi Barang Keluar,
     * atau null jika BON siap diproses.
     */
    private function alasanBonTidakBisaDiproses(BonPermintaan $bon): ?string
    {
        if (! $bon->isFullyApproved()) {
            return "BON {$bon->nomor} belum disetujui Manager ({$bon->statusApproval()}).";
        }

        if ($bon->barangKeluar) {
            return "BON {$bon->nomor} sudah diproses menjadi Barang Keluar {$bon->barangKeluar->no_bon}.";
        }

        return null;
    }
}
