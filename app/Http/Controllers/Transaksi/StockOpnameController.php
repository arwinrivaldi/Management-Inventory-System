<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\StockLog;
use App\Models\StockOpname;
use App\Services\StockAlertService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class StockOpnameController extends Controller
{
    /** Toleransi pembanding angka decimal(15,3). */
    private const EPS = 0.0005;

    public function index(Request $request)
    {
        $request->validate([
            'status' => 'nullable|in:PENDING,APPROVED,REJECTED',
            'q' => 'nullable|string|max:100',
        ]);

        $opnames = StockOpname::query()
            ->with(['material', 'user', 'approver'])
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->q, function ($q, $cari) {
                $q->where(function ($q) use ($cari) {
                    $q->where('nomor', 'like', "%{$cari}%")
                        ->orWhereHas('material', fn ($m) => $m
                            ->where('no_material', 'like', "%{$cari}%")
                            ->orWhere('nama_material', 'like', "%{$cari}%"));
                });
            })
            ->orderByRaw("status = 'PENDING' DESC")
            ->orderByDesc('id')
            ->get(); // paging 8 baris + cari kata kunci dilakukan di tabel (tabel-pintar.js)

        $materials = Material::query()->orderBy('nama_material')->get();

        // Material yang masih punya opname pending tidak boleh diinput lagi.
        $materialPending = StockOpname::query()
            ->where('status', StockOpname::STATUS_PENDING)
            ->pluck('material_id')
            ->all();

        $jumlahPending = StockOpname::query()->where('status', StockOpname::STATUS_PENDING)->count();

        return view('admin.stock-opname', compact('opnames', 'materials', 'materialPending', 'jumlahPending'));
    }

    public function store(Request $request)
    {
        abort_unless(StockOpname::userBisaInput(auth()->user()), 403, 'Anda tidak berhak menginput stock opname.');

        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.material_id' => 'required|distinct|exists:materials,id',
            'items.*.qty_fisik' => 'required|numeric|min:0|max:999999999999',
            'items.*.keterangan' => 'nullable|string|max:500',
        ], [
            'items.required' => 'Minimal satu material harus diisi.',
            'items.*.material_id.required' => 'Material wajib dipilih.',
            'items.*.material_id.distinct' => 'Material yang sama dipilih lebih dari sekali.',
            'items.*.qty_fisik.required' => 'Qty fisik wajib diisi.',
            'items.*.qty_fisik.numeric' => 'Qty fisik harus berupa angka.',
            'items.*.qty_fisik.min' => 'Qty fisik tidak boleh negatif.',
        ]);

        try {
            $nomor = DB::transaction(function () use ($data) {
                $nomor = $this->generateNomor();

                foreach ($data['items'] as $item) {
                    /** @var Material $material */
                    $material = Material::query()->lockForUpdate()->findOrFail($item['material_id']);

                    $adaPending = StockOpname::query()
                        ->where('material_id', $material->id)
                        ->where('status', StockOpname::STATUS_PENDING)
                        ->exists();

                    if ($adaPending) {
                        throw new RuntimeException(
                            "Material {$material->no_material} - {$material->nama_material} masih punya stock opname yang menunggu approval."
                        );
                    }

                    $qtySistem = round((float) $material->stok, 3);
                    $qtyFisik = round((float) $item['qty_fisik'], 3);

                    StockOpname::create([
                        'nomor' => $nomor,
                        'material_id' => $material->id,
                        'qty_sistem' => $qtySistem,
                        'qty_fisik' => $qtyFisik,
                        'selisih' => round($qtyFisik - $qtySistem, 3),
                        'lokasi' => $material->lokasi,
                        'keterangan' => $item['keterangan'] ?? null,
                        'status' => StockOpname::STATUS_PENDING,
                        'user_id' => auth()->id(),
                    ]);
                }

                return $nomor;
            });
        } catch (RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route(\App\Support\Rute::nama('stock-opname.index'))
            ->with('success', "Stock opname {$nomor} berhasil disimpan dan menunggu approval Manager.");
    }

    /**
     * Approve satu baris opname, atau semua baris pending dengan nomor yang sama
     * bila request membawa semua=1.
     */
    public function approve(Request $request, $id)
    {
        abort_unless(StockOpname::userBisaApprove(auth()->user()), 403, 'Hanya Manager yang dapat meng-approve stock opname.');

        $request->validate(['catatan_approval' => 'nullable|string|max:500']);

        try {
            $materialIds = DB::transaction(function () use ($request, $id) {
                /** @var StockOpname $opname */
                $opname = StockOpname::query()->lockForUpdate()->findOrFail($id);

                if ($request->boolean('semua') && $opname->nomor) {
                    $targets = StockOpname::query()
                        ->where('nomor', $opname->nomor)
                        ->where('status', StockOpname::STATUS_PENDING)
                        ->orderBy('id')
                        ->lockForUpdate()
                        ->get();
                } else {
                    $targets = $opname->isPending() ? collect([$opname]) : collect();
                }

                if ($targets->isEmpty()) {
                    throw new RuntimeException('Stock opname ini sudah diproses.');
                }

                $materialIds = [];

                foreach ($targets as $target) {
                    $this->terapkanOpname($target, $request->input('catatan_approval'));
                    $materialIds[] = $target->material_id;
                }

                return $materialIds;
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        // Cek stok minimum setelah commit agar notifikasi tidak terkirim bila transaksi gagal.
        $stockAlert = app(StockAlertService::class);
        foreach (Material::query()->whereIn('id', $materialIds)->get() as $material) {
            try {
                $stockAlert->checkMinimumStock($material);
            } catch (\Throwable $e) {
                Log::error('Stock opname minimum stock check failed', [
                    'material_id' => $material->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return back()->with('success', count($materialIds) . ' baris stock opname berhasil di-approve dan stok sudah disesuaikan.');
    }

    public function reject(Request $request, $id)
    {
        abort_unless(StockOpname::userBisaApprove(auth()->user()), 403, 'Hanya Manager yang dapat me-reject stock opname.');

        $request->validate([
            'catatan_approval' => 'required|string|max:500',
        ], [
            'catatan_approval.required' => 'Alasan reject wajib diisi.',
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                /** @var StockOpname $opname */
                $opname = StockOpname::query()->lockForUpdate()->findOrFail($id);

                if (! $opname->isPending()) {
                    throw new RuntimeException('Stock opname ini sudah diproses.');
                }

                $opname->update([
                    'status' => StockOpname::STATUS_REJECTED,
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                    'catatan_approval' => $request->input('catatan_approval'),
                ]);
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Stock opname di-reject. Stok tidak berubah.');
    }

    public function destroy($id)
    {
        /** @var StockOpname $opname */
        $opname = StockOpname::query()->findOrFail($id);

        if (! $opname->canBeDeletedBy(auth()->user())) {
            return back()->with('error', 'Hanya stock opname berstatus PENDING yang bisa dihapus oleh pembuatnya atau Admin.');
        }

        $opname->delete();

        return back()->with('success', 'Stock opname dihapus.');
    }

    /**
     * Sesuaikan stok material dengan hasil opname dan tulis log OPNAME.
     *
     * Selisih (fisik - sistem saat input) ditambahkan ke stok saat ini, sehingga
     * barang masuk/keluar yang terjadi antara hitung fisik dan approval tetap terhitung.
     */
    private function terapkanOpname(StockOpname $opname, ?string $catatan): void
    {
        /** @var Material $material */
        $material = Material::query()->lockForUpdate()->findOrFail($opname->material_id);

        $selisih = round((float) $opname->selisih, 3);
        $stokSebelum = round((float) $material->stok, 3);
        $stokSesudah = round($stokSebelum + $selisih, 3);

        if ($stokSesudah < -self::EPS) {
            throw new RuntimeException(
                "Opname {$material->no_material} membuat stok menjadi negatif ({$stokSesudah}). " .
                'Stok sudah berkurang sejak hitung fisik; reject dan lakukan hitung ulang.'
            );
        }

        $keterangan = 'Sistem ' . $this->angka($opname->qty_sistem) . ', fisik ' . $this->angka($opname->qty_fisik);
        if (abs($stokSebelum - (float) $opname->qty_sistem) > self::EPS) {
            $keterangan .= '; stok berubah sejak input (' . $this->angka($opname->qty_sistem) . ' → ' . $this->angka($stokSebelum) . ')';
        }
        if ($opname->keterangan) {
            $keterangan .= '; ' . $opname->keterangan;
        }

        $material->update(['stok' => max(0, $stokSesudah)]);

        StockLog::create([
            'material_id' => $material->id,
            'stock_opname_id' => $opname->id,
            'tipe' => StockLog::TIPE_OPNAME,
            'stok_sebelum' => $stokSebelum,
            'qty' => abs($selisih),
            'stok_sesudah' => max(0, $stokSesudah),
            'keterangan' => mb_substr($keterangan, 0, 255),
            'user_id' => auth()->id(),
        ]);

        $opname->update([
            'status' => StockOpname::STATUS_APPROVED,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'catatan_approval' => $catatan,
        ]);
    }

    /** Nomor sesi opname: SO/YYYYMMDD/001. Dipanggil di dalam transaksi. */
    private function generateNomor(): string
    {
        $prefix = 'SO/' . date('Ymd') . '/';

        $terakhir = StockOpname::query()
            ->where('nomor', 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByDesc('nomor')
            ->value('nomor');

        $urut = $terakhir ? ((int) substr($terakhir, strlen($prefix))) + 1 : 1;

        return $prefix . str_pad((string) $urut, 3, '0', STR_PAD_LEFT);
    }

    private function angka($nilai): string
    {
        $s = number_format((float) $nilai, 3, ',', '.');

        return rtrim(rtrim($s, '0'), ',');
    }
}
