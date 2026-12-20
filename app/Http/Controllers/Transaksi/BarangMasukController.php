<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\BarangMasuk;
use App\Models\BarangMasukDetail;
use App\Models\Material;
use App\Models\StockLog;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Services\StockAlertService;
use Whoops\Exception\Formatter;

class BarangMasukController extends Controller
{
    public function index()
    {
        $barangmasuk = BarangMasuk::with('supplier')
            ->latest()
            ->get();
        $materials = Material::all();
        $suppliers = Supplier::all();

        // Material Masuk
        $barangMasuk = BarangMasukDetail::with(['material', 'barangMasuk'])
            ->latest()
            ->paginate(30, ['*'], 'masuk_page');

        return view('admin.barang-masuk', compact('barangmasuk', 'barangMasuk', 'materials', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'supplier_id' => 'required',
            'material_id.*' => 'required|exists:materials,id',
            'satuan.*' => 'required',
            'kode_sap.*' => 'nullable|string',
            'timbangan.*' => 'nullable|numeric',
            'total_vol.*' => 'nullable|numeric',
            'input_sap.*' => 'nullable|numeric',
            'good_recipt.*' => 'nullable|string',
            'no_batch.*' => 'nullable|string',
            'bill_of_landing.*' => 'nullable|string',
            'delivery_note.*' => 'nullable|string',
            // 'tinggi.*' => 'nullable|numeric',
            // 'panjang.*' => 'nullable|numeric',
            // 'lebar.*' => 'nullable|numeric',

        ]);

        $materialsToCheck = [];

        DB::beginTransaction();

        try {

            $barangMasuk = BarangMasuk::create([
                'tanggal' => $request->tanggal,
                'no_surat_jalan' => $request->no_surat_jalan,
                'no_po' => $request->no_po,
                'supplier_id' => $request->supplier_id,
                'user_id' => auth()->id(),
            ]);

            foreach ($request->material_id as $key => $materialId) {

                $qty = $request->qty[$key] ?? 0;
                $satuan = $request->satuan[$key] ?? null;
                $kodeSap = $request->kode_sap[$key] ?? null;
                $timbangan = $request->timbangan[$key] ?? 0;
                $tinggi = $request->tinggi[$key] ?? null;
                $panjang = $request->panjang[$key] ?? null;
                $lebar = $request->lebar[$key] ?? null;
                $totalVol = $request->total_vol[$key] ?? null;
                $inputSap = $request->input_sap[$key] ?? null;
                $goodRecipt = $request->good_recipt[$key] ?? null;
                $noBatch = $request->no_batch[$key] ?? null;
                $billOfLanding = $request->bill_of_landing[$key] ?? null;
                $deliveryNote = $request->delivery_note[$key] ?? null;

                // Kode label unik; dicek ulang agar tidak bentrok dengan label lain
                do {
                    $barcode = 'BM-' . date('Ymd') . '-' . Str::upper(Str::random(6));
                } while (BarangMasukDetail::query()->where('barcode', $barcode)->exists());

                BarangMasukDetail::create([
                    'barang_masuk_id' => $barangMasuk->id,
                    'barcode' => $barcode,
                    'material_id' => $materialId,
                    'qty' => $qty,
                    'satuan' => $satuan,
                    'kode_sap' => $kodeSap,
                    'timbangan' => $timbangan,
                    'tinggi' => $tinggi,
                    'panjang' => $panjang,
                    'lebar' => $lebar,
                    'total_vol' => $totalVol,
                    'input_sap' => $inputSap,
                    'barcode' => $barcode,
                    'good_recipt' => $goodRecipt,
                    'no_batch' => $noBatch,
                    'bill_of_landing' => $billOfLanding,
                    'delivery_note' => $deliveryNote,

                ]);

                // Lock agar stok tidak bentrok dengan transaksi lain
                $material = Material::lockForUpdate()->findOrFail($materialId);

                $stokSebelum = (float) $material->stok;
                $stokSesudah = $stokSebelum + (float) $qty;

                $material->update([
                    'stok' => $stokSesudah,
                ]);

                // Catat Material yang perlu diperiksa setelah transaksi berhasil
                $materialsToCheck[$material->id] = true;

                StockLog::create([
                    'material_id' => $materialId,
                    'barang_masuk_id' => $barangMasuk->id,
                    'tipe' => StockLog::TIPE_MASUK,
                    'stok_sebelum' => $stokSebelum,
                    'qty' => $qty,
                    'stok_sesudah' => $stokSesudah,
                    'no_batch' => $noBatch,
                    'keterangan' => $goodRecipt ? "GR {$goodRecipt}" : null,
                    'user_id' => auth()->id(),
                ]);
            }

            DB::commit();

            // Memeriksa minimum stock setelah transaksi berhasil
            $stockAlert = app(StockAlertService::class);

            foreach (array_keys($materialsToCheck) as $materialId) {
                $material = Material::query()->find($materialId);

                if ($material) {
                    $stockAlert->checkMinimumStock($material);
                }
            }

            return redirect()
                ->route(\App\Support\Rute::nama('barang-masuk.index'))
                ->with('success', 'Barang berhasil masuk');
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()
                ->route(\App\Support\Rute::nama('barang-masuk.index'))
                ->with('error', $e->getMessage());
        }
    }

    public function detail($id)
    {
        $barangMasuk = BarangMasuk::with([
            'supplier',
            'details.material',
        ])->findOrFail($id);

        return response()->json($barangMasuk);
    }

    public function printDetail($id)
    {
        $detail = BarangMasukDetail::with(['material', 'barangMasuk'])
            ->findOrFail($id);

        // config() tetap terbaca walau config di-cache (env() tidak).
        $url = rtrim(config('app.url'), '/')
            . route('scan.material', $detail->barcode, false);

        return view('admin.barang-masuk-print', compact('detail', 'url'));
    }

    public function scanMaterial($barcode)
    {
        $detail = BarangMasukDetail::with(['material', 'barangMasuk.supplier'])
            ->where('barcode', $barcode)
            ->firstOrFail();

        return view('admin.scan-material', compact('detail'));
    }

    public function printAll($id)
    {
        $barangMasuk = BarangMasuk::with('details.material')
            ->findOrFail($id);

        return view('admin.barang-masuk-print-all', compact('barangMasuk'));
    }
}
