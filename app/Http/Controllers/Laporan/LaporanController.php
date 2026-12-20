<?php

namespace App\Http\Controllers\Laporan;

use App\Exports\LaporanExport;
use App\Http\Controllers\Controller;
use App\Models\BarangKeluarDetail;
use App\Models\BarangMasukDetail;
use App\Models\Material;
use App\Models\Supplier;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Laporan Barang Masuk dan Barang Keluar, masing-masing dengan filter sendiri.
 * Halaman, PDF, dan Excel memakai data yang sama sehingga export selalu
 * mengikuti filter di layar.
 */
class LaporanController extends Controller
{
    /** URL lama /admin/laporan diarahkan ke laporan barang masuk. */
    public function index(Request $request)
    {
        return redirect()->route(\App\Support\Rute::nama('laporan.masuk'), $request->query());
    }

    /* ------------------------------------------------------------------ */
    /* BARANG MASUK                                                        */
    /* ------------------------------------------------------------------ */

    public function masuk(Request $request)
    {
        return view('admin.laporan.masuk', $this->dataMasuk($request) + [
            'materials' => Material::query()->orderBy('nama_material')->get(['id', 'no_material', 'nama_material']),
            'suppliers' => Supplier::query()->orderBy('nama_supplier')->get(['id', 'nama_supplier']),
        ]);
    }

    public function masukPdf(Request $request)
    {
        $data = $this->dataMasuk($request) + ['tabel' => 'admin.laporan.partials.masuk-tabel'];

        return Pdf::loadView('admin.laporan.pdf', $data)
            ->setPaper('a4', 'landscape')
            ->download($this->namaFile('laporan-barang-masuk', $request, 'pdf'));
    }

    public function masukExcel(Request $request)
    {
        return Excel::download(
            new LaporanExport('admin.laporan.partials.masuk-tabel', $this->dataMasuk($request)),
            $this->namaFile('laporan-barang-masuk', $request, 'xlsx')
        );
    }

    private function dataMasuk(Request $request): array
    {
        $filter = $request->validate([
            'tanggal_dari' => 'nullable|date',
            'tanggal_sampai' => 'nullable|date|after_or_equal:tanggal_dari',
            'material_id' => 'nullable|integer|exists:materials,id',
            'supplier_id' => 'nullable|integer|exists:suppliers,id',
            'q' => 'nullable|string|max:100',
        ], $this->pesanValidasi());

        $rows = BarangMasukDetail::query()
            ->with(['barangMasuk.supplier', 'barangMasuk.user', 'material'])
            ->whereHas('barangMasuk', function ($q) use ($filter) {
                $q->when($filter['tanggal_dari'] ?? null, fn ($q, $v) => $q->whereDate('tanggal', '>=', $v))
                    ->when($filter['tanggal_sampai'] ?? null, fn ($q, $v) => $q->whereDate('tanggal', '<=', $v))
                    ->when($filter['supplier_id'] ?? null, fn ($q, $v) => $q->where('supplier_id', $v));
            })
            ->when($filter['material_id'] ?? null, fn ($q, $v) => $q->where('material_id', $v))
            ->when($filter['q'] ?? null, function ($q, $cari) {
                $q->where(function ($q) use ($cari) {
                    $q->where('no_batch', 'like', "%{$cari}%")
                        ->orWhere('good_recipt', 'like', "%{$cari}%")
                        ->orWhere('kode_sap', 'like', "%{$cari}%")
                        ->orWhere('barcode', 'like', "%{$cari}%")
                        ->orWhereHas('barangMasuk', fn ($b) => $b
                            ->where('no_surat_jalan', 'like', "%{$cari}%")
                            ->orWhere('no_po', 'like', "%{$cari}%"));
                });
            })
            ->get()
            ->sortByDesc(fn ($d) => ($d->barangMasuk->tanggal ?? '') . str_pad((string) $d->id, 10, '0', STR_PAD_LEFT))
            ->values();

        return [
            'rows' => $rows,
            'totalPerSatuan' => $this->totalPerSatuan($rows),
            'jumlahDokumen' => $rows->pluck('barang_masuk_id')->unique()->count(),
            'filter' => $filter,
            'periode' => $this->teksPeriode($filter),
            'filterLain' => array_filter([
                'Material' => isset($filter['material_id']) ? Material::query()->whereKey($filter['material_id'])->value('nama_material') : null,
                'Vendor' => isset($filter['supplier_id']) ? Supplier::query()->whereKey($filter['supplier_id'])->value('nama_supplier') : null,
                'Pencarian' => $filter['q'] ?? null,
            ]),
        ];
    }

    /* ------------------------------------------------------------------ */
    /* BARANG KELUAR                                                       */
    /* ------------------------------------------------------------------ */

    public function keluar(Request $request)
    {
        return view('admin.laporan.keluar', $this->dataKeluar($request) + [
            'materials' => Material::query()->orderBy('nama_material')->get(['id', 'no_material', 'nama_material']),
        ]);
    }

    public function keluarPdf(Request $request)
    {
        $data = $this->dataKeluar($request) + ['tabel' => 'admin.laporan.partials.keluar-tabel'];

        return Pdf::loadView('admin.laporan.pdf', $data)
            ->setPaper('a4', 'landscape')
            ->download($this->namaFile('laporan-barang-keluar', $request, 'pdf'));
    }

    public function keluarExcel(Request $request)
    {
        return Excel::download(
            new LaporanExport('admin.laporan.partials.keluar-tabel', $this->dataKeluar($request)),
            $this->namaFile('laporan-barang-keluar', $request, 'xlsx')
        );
    }

    private function dataKeluar(Request $request): array
    {
        $filter = $request->validate([
            'tanggal_dari' => 'nullable|date',
            'tanggal_sampai' => 'nullable|date|after_or_equal:tanggal_dari',
            'material_id' => 'nullable|integer|exists:materials,id',
            'status' => 'nullable|in:selesai,proses,semua',
            'q' => 'nullable|string|max:100',
        ], $this->pesanValidasi());

        // Default: hanya yang sudah di-approve Manager (stok sudah benar-benar berkurang).
        $filter['status'] = $filter['status'] ?? 'selesai';

        $rows = BarangKeluarDetail::query()
            ->with(['barangKeluar.user', 'material'])
            ->whereHas('barangKeluar', function ($q) use ($filter) {
                $q->when($filter['tanggal_dari'] ?? null, fn ($q, $v) => $q->whereDate('tanggal', '>=', $v))
                    ->when($filter['tanggal_sampai'] ?? null, fn ($q, $v) => $q->whereDate('tanggal', '<=', $v))
                    ->when($filter['status'] === 'selesai', fn ($q) => $q->where('approve_manager', true))
                    ->when($filter['status'] === 'proses', fn ($q) => $q->where('approve_manager', false));
            })
            ->when($filter['material_id'] ?? null, fn ($q, $v) => $q->where('material_id', $v))
            ->when($filter['q'] ?? null, function ($q, $cari) {
                $q->where(function ($q) use ($cari) {
                    $q->where('no_batch', 'like', "%{$cari}%")
                        ->orWhere('good_issue', 'like', "%{$cari}%")
                        ->orWhere('order_rsv', 'like', "%{$cari}%")
                        ->orWhereHas('barangKeluar', fn ($b) => $b
                            ->where('no_bon', 'like', "%{$cari}%")
                            ->orWhere('pemohon', 'like', "%{$cari}%"));
                });
            })
            ->get()
            ->sortByDesc(fn ($d) => ($d->barangKeluar->tanggal ?? '') . str_pad((string) $d->id, 10, '0', STR_PAD_LEFT))
            ->values();

        return [
            'rows' => $rows,
            'totalPerSatuan' => $this->totalPerSatuan($rows),
            'jumlahDokumen' => $rows->pluck('barang_keluar_id')->unique()->count(),
            'filter' => $filter,
            'periode' => $this->teksPeriode($filter),
            'filterLain' => array_filter([
                'Status' => ['selesai' => 'Sudah di-approve Manager', 'proses' => 'Masih proses approval', 'semua' => 'Semua status'][$filter['status']],
                'Material' => isset($filter['material_id']) ? Material::query()->whereKey($filter['material_id'])->value('nama_material') : null,
                'Pencarian' => $filter['q'] ?? null,
            ]),
        ];
    }

    /* ------------------------------------------------------------------ */
    /* HELPER                                                              */
    /* ------------------------------------------------------------------ */

    /** Total qty dikelompokkan per satuan (KG, PCS, ... tidak bisa dijumlah jadi satu). */
    private function totalPerSatuan(Collection $rows): array
    {
        return $rows
            ->groupBy(fn ($d) => strtoupper((string) ($d->satuan ?: $d->material?->satuan ?: '-')))
            ->map(fn ($grup) => $grup->sum(fn ($d) => (float) $d->qty))
            ->sortKeys()
            ->all();
    }

    private function teksPeriode(array $filter): string
    {
        $tgl = fn ($v) => $v ? \Carbon\Carbon::parse($v)->format('d/m/Y') : null;

        return ($tgl($filter['tanggal_dari'] ?? null) ?? 'Awal') . ' s/d ' . ($tgl($filter['tanggal_sampai'] ?? null) ?? 'Sekarang');
    }

    private function pesanValidasi(): array
    {
        return [
            'tanggal_sampai.after_or_equal' => 'Tanggal sampai tidak boleh sebelum tanggal dari.',
        ];
    }

    private function namaFile(string $awalan, Request $request, string $ext): string
    {
        $periode = $request->tanggal_dari || $request->tanggal_sampai
            ? '-' . ($request->tanggal_dari ?: 'awal') . '_sd_' . ($request->tanggal_sampai ?: 'sekarang')
            : '';

        return "{$awalan}{$periode}.{$ext}";
    }
}
