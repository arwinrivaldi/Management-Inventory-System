<?php

namespace App\Services\Assistant;

use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\BonPermintaan;
use App\Models\Material;
use App\Models\StockLog;
use App\Models\StockOpname;
use App\Models\User;
use App\Services\RAG\SimilaritySearchService;
use App\Support\Qty;
use App\Support\Rute;
use App\Support\TugasPending;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

/**
 * Tools (function calling) untuk AI Assistant IMS.
 *
 * - SEMUA tool hanya MEMBACA data; asisten tidak bisa mengubah/menghapus apa pun.
 * - Tool hanya diberikan ke model bila role user boleh membuka menu terkait
 *   (Rute::AKSES_MENU), jadi asisten tidak membocorkan data di luar hak akses.
 */
class AssistantTools
{
    private const MAKS_BARIS = 15;

    public function __construct(private User $user)
    {
    }

    /** Definisi tool (format OpenAI) yang boleh dipakai user ini. */
    public function definisi(): array
    {
        $semua = [
            'ringkasan_gudang' => [null, 'Ringkasan kondisi gudang saat ini: jumlah material, stok menipis/habis, BON & Barang Keluar yang masih proses, transaksi bulan ini.', []],
            'cari_material' => [null, 'Cari material di master material (nama, no material, kategori, atau lokasi). Mengembalikan stok, satuan, minimum stok, lokasi.', [
                'kata_kunci' => ['type' => 'string', 'description' => 'Nama / no material / kategori / lokasi. Kosongkan untuk daftar semua.'],
            ]],
            'material_menipis' => [null, 'Daftar material yang stoknya habis atau di bawah/sama dengan minimum stok.', []],
            'tugas_saya' => [null, 'Daftar pekerjaan/approval yang sedang menunggu user yang login.', []],
            'cari_dokumen_sop' => [null, 'Cari isi dokumen resmi perusahaan (SOP, instruksi kerja/IK, panduan, manual) di knowledge base. Pakai untuk pertanyaan prosedur, aturan, tanggung jawab, atau langkah kerja.', [
                'pertanyaan' => ['type' => 'string', 'description' => 'Pertanyaan / topik yang dicari, kalimat lengkap lebih baik.'],
            ]],
            'cari_bon_permintaan' => ['bon-permintaan', 'Cari BON Permintaan beserta status approval dan isi materialnya.', [
                'kata_kunci' => ['type' => 'string', 'description' => 'Nomor BON, nama pemohon, atau nama material. Kosongkan untuk BON terbaru.'],
                'status' => ['type' => 'string', 'enum' => ['semua', 'menunggu', 'approved', 'proses', 'selesai'], 'description' => 'Filter status (default semua).'],
            ]],
            'cari_barang_keluar' => ['barang-keluar', 'Cari transaksi Barang Keluar beserta tahap approval dan detail material.', [
                'kata_kunci' => ['type' => 'string', 'description' => 'No BON, pemohon, atau nama material. Kosongkan untuk terbaru.'],
                'status' => ['type' => 'string', 'enum' => ['semua', 'proses', 'selesai'], 'description' => 'Filter status (default semua).'],
            ]],
            'cari_barang_masuk' => ['barang-masuk', 'Cari transaksi Barang Masuk (surat jalan, PO, vendor, material, batch).', [
                'kata_kunci' => ['type' => 'string', 'description' => 'No surat jalan, no PO, vendor, material, atau no batch. Kosongkan untuk terbaru.'],
            ]],
            'riwayat_stok' => ['kartu-stok', 'Riwayat mutasi stok (kartu stok) sebuah material: masuk, keluar, opname.', [
                'material' => ['type' => 'string', 'description' => 'Nama atau no material.'],
                'hari' => ['type' => 'integer', 'description' => 'Rentang hari ke belakang (default 30, maks 365).'],
            ]],
            'statistik_pemakaian' => ['laporan', 'Total barang masuk & keluar per material dalam periode tertentu (untuk analisa pemakaian / material paling banyak keluar).', [
                'hari' => ['type' => 'integer', 'description' => 'Rentang hari ke belakang (default 30, maks 365).'],
            ]],
            'daftar_stock_opname' => ['stock-opname', 'Daftar stock opname (pending/approved/rejected) dan selisihnya.', [
                'status' => ['type' => 'string', 'enum' => ['semua', 'PENDING', 'APPROVED', 'REJECTED']],
            ]],
        ];

        $hasil = [];
        foreach ($semua as $nama => [$menu, $deskripsi, $param]) {
            if ($menu && ! Rute::boleh($menu, $this->user)) {
                continue;
            }
            $hasil[] = [
                'type' => 'function',
                'function' => [
                    'name' => $nama,
                    'description' => $deskripsi,
                    'parameters' => [
                        'type' => 'object',
                        'properties' => (object) $param,
                        'required' => match ($nama) { 'riwayat_stok' => ['material'], 'cari_dokumen_sop' => ['pertanyaan'], default => [] },
                    ],
                ],
            ];
        }

        return $hasil;
    }

    /** Jalankan tool; selalu mengembalikan array yang aman di-json-kan. */
    public function jalankan(string $nama, array $arg): array
    {
        $boleh = collect($this->definisi())->pluck('function.name')->all();
        if (! in_array($nama, $boleh, true)) {
            return ['error' => "Tool {$nama} tidak tersedia untuk role Anda."];
        }

        try {
            return match ($nama) {
                'ringkasan_gudang' => $this->ringkasanGudang(),
                'cari_material' => $this->cariMaterial((string) ($arg['kata_kunci'] ?? '')),
                'material_menipis' => $this->materialMenipis(),
                'tugas_saya' => $this->tugasSaya(),
                'cari_dokumen_sop' => ['hasil' => self::cariDokumen((string) ($arg['pertanyaan'] ?? ''))],
                'cari_bon_permintaan' => $this->cariBon((string) ($arg['kata_kunci'] ?? ''), (string) ($arg['status'] ?? 'semua')),
                'cari_barang_keluar' => $this->cariBarangKeluar((string) ($arg['kata_kunci'] ?? ''), (string) ($arg['status'] ?? 'semua')),
                'cari_barang_masuk' => $this->cariBarangMasuk((string) ($arg['kata_kunci'] ?? '')),
                'riwayat_stok' => $this->riwayatStok((string) ($arg['material'] ?? ''), (int) ($arg['hari'] ?? 30)),
                'statistik_pemakaian' => $this->statistikPemakaian((int) ($arg['hari'] ?? 30)),
                'daftar_stock_opname' => $this->daftarOpname((string) ($arg['status'] ?? 'semua')),
            };
        } catch (\Throwable $e) {
            report($e);

            return ['error' => 'Gagal mengambil data: ' . class_basename($e)];
        }
    }

    /**
     * Cari potongan dokumen RAG (SOP/IK/panduan) yang relevan.
     * Hanya hasil dengan skor >= services.sumopod.rag_min_score yang dikembalikan.
     *
     * @return array<int, array{sumber: string, document_id: int, skor: float, isi: string}>
     */
    public static function cariDokumen(string $pertanyaan, ?int $limit = null): array
    {
        $pertanyaan = trim($pertanyaan);
        if ($pertanyaan === '' || ! config('services.sumopod.rag', true)) {
            return [];
        }

        $min = (float) config('services.sumopod.rag_min_score', 0.30);
        $limit ??= (int) config('services.sumopod.rag_limit', 4);

        return collect(app(SimilaritySearchService::class)->search($pertanyaan, $limit))
            ->filter(fn ($r) => (float) $r['similarity'] >= $min)
            ->map(fn ($r) => [
                'sumber' => (string) ($r['document_title'] ?? 'Dokumen'),
                'document_id' => (int) $r['document_id'],
                'skor' => round((float) $r['similarity'], 3),
                'isi' => trim(preg_replace("/[ \t]+/", ' ', (string) $r['content'])),
            ])
            ->values()
            ->all();
    }

    // ------------------------------------------------------------------ tools

    private function ringkasanGudang(): array
    {
        $awalBulan = now()->startOfMonth();

        $data = [
            'tanggal' => now()->locale('id')->translatedFormat('d F Y H:i'),
            'jumlah_material' => Material::count(),
            'stok_habis' => Material::where('stok', '<=', 0)->count(),
            'stok_menipis' => Material::where('stok', '>', 0)->whereColumn('stok', '<=', 'minimum_stock')->count(),
            'tugas_menunggu_anda' => collect(TugasPending::untuk($this->user))->sum('jumlah'),
        ];

        if (Rute::boleh('bon-permintaan', $this->user)) {
            $bon = $this->queryBon();
            $data['bon_menunggu_approval'] = (clone $bon)->where('approve_manager', false)->count();
            $data['bon_bulan_ini'] = (clone $bon)->where('created_at', '>=', $awalBulan)->count();
        }
        if (Rute::boleh('barang-keluar', $this->user)) {
            $data['barang_keluar_proses'] = BarangKeluar::where('approve_manager', false)->count();
            $data['barang_keluar_selesai_bulan_ini'] = BarangKeluar::where('approve_manager', true)->where('approved_at', '>=', $awalBulan)->count();
        }
        if (Rute::boleh('barang-masuk', $this->user)) {
            $data['barang_masuk_bulan_ini'] = BarangMasuk::where('created_at', '>=', $awalBulan)->count();
        }
        if (Rute::boleh('stock-opname', $this->user)) {
            $data['stock_opname_pending'] = StockOpname::where('status', StockOpname::STATUS_PENDING)->count();
        }

        return $data;
    }

    private function cariMaterial(string $kata): array
    {
        $q = Material::query()->orderBy('nama_material');
        $this->filterKata($q, $kata, ['nama_material', 'no_material', 'kategori', 'lokasi']);
        $total = (clone $q)->count();

        return [
            'total_ditemukan' => $total,
            'ditampilkan' => min($total, self::MAKS_BARIS),
            'material' => $q->limit(self::MAKS_BARIS)->get()->map(fn (Material $m) => $this->formatMaterial($m))->all(),
        ];
    }

    private function materialMenipis(): array
    {
        $list = Material::query()
            ->whereColumn('stok', '<=', 'minimum_stock')
            ->orWhere('stok', '<=', 0)
            ->orderByRaw('stok - minimum_stock')
            ->limit(30)
            ->get();

        return [
            'jumlah' => $list->count(),
            'material' => $list->map(fn (Material $m) => $this->formatMaterial($m))->all(),
        ];
    }

    private function tugasSaya(): array
    {
        $tugas = collect(TugasPending::untuk($this->user))
            ->map(fn ($t) => ['tugas' => $t['label'], 'keterangan' => $t['keterangan'], 'jumlah' => $t['jumlah'], 'url' => $t['url']])
            ->values();

        return ['jumlah_tugas' => $tugas->sum('jumlah'), 'tugas' => $tugas->all()];
    }

    private function cariBon(string $kata, string $status): array
    {
        $q = $this->queryBon()->with(['details', 'barangKeluar'])->latest('id');

        if ($kata !== '') {
            $q->where(function (Builder $w) use ($kata) {
                $w->where('nomor', 'like', "%{$kata}%")
                    ->orWhere('pemohon', 'like', "%{$kata}%")
                    ->orWhereHas('details', fn ($d) => $d->where('nama_barang', 'like', "%{$kata}%"));
            });
        }

        match ($status) {
            'menunggu' => $q->where('approve_manager', false),
            'approved' => $q->where('approve_manager', true)->whereDoesntHave('barangKeluar'),
            'proses' => $q->whereHas('barangKeluar', fn ($b) => $b->where('approve_manager', false)),
            'selesai' => $q->whereHas('barangKeluar', fn ($b) => $b->where('approve_manager', true)),
            default => null,
        };

        $total = (clone $q)->count();

        return [
            'total_ditemukan' => $total,
            'ditampilkan' => min($total, self::MAKS_BARIS),
            'bon' => $q->limit(self::MAKS_BARIS)->get()->map(fn (BonPermintaan $b) => [
                'nomor' => $b->nomor,
                'tanggal' => $b->tanggal,
                'pemohon' => $b->pemohon,
                'status' => $b->statusApproval(),
                'bisa_anda_approve' => $b->canBeApprovedBy($this->user),
                'material' => $b->details->map(fn ($d) => trim($d->nama_barang . ' ' . Qty::format($d->volume, $d->satuan) . " {$d->satuan}"))->all(),
                'url_detail' => BonPermintaan::rute('detail', $b->id),
            ])->all(),
        ];
    }

    private function cariBarangKeluar(string $kata, string $status): array
    {
        $q = BarangKeluar::query()->with('details.material')->latest('id');

        if ($kata !== '') {
            $q->where(function (Builder $w) use ($kata) {
                $w->where('no_bon', 'like', "%{$kata}%")
                    ->orWhere('pemohon', 'like', "%{$kata}%")
                    ->orWhereHas('details.material', fn ($m) => $m->where('nama_material', 'like', "%{$kata}%"));
            });
        }
        if ($status === 'proses') {
            $q->where('approve_manager', false);
        } elseif ($status === 'selesai') {
            $q->where('approve_manager', true);
        }

        $total = (clone $q)->count();

        return [
            'total_ditemukan' => $total,
            'ditampilkan' => min($total, self::MAKS_BARIS),
            'barang_keluar' => $q->limit(self::MAKS_BARIS)->get()->map(fn (BarangKeluar $bk) => [
                'no_bon' => $bk->no_bon,
                'tanggal' => $bk->tanggal,
                'pemohon' => $bk->pemohon,
                'tahap' => match (true) {
                    (bool) $bk->approve_manager => 'Selesai (stok sudah dikurangi)',
                    (bool) $bk->approve_kasie_pemohon => 'Menunggu Manager',
                    (bool) $bk->approve_kasie_ppic => 'Menunggu Kasie Pemohon',
                    (bool) $bk->approve_admin => 'Menunggu Kasie PPIC',
                    default => 'Menunggu Admin Gudang',
                },
                'material' => $bk->details->map(fn ($d) => trim(($d->material->nama_material ?? '-') . ' ' . Qty::format($d->qty, $d->satuan) . " {$d->satuan}" . ($d->no_batch ? " (batch {$d->no_batch})" : '')))->all(),
            ])->all(),
        ];
    }

    private function cariBarangMasuk(string $kata): array
    {
        $q = BarangMasuk::query()->with(['supplier', 'details.material'])->latest('id');

        if ($kata !== '') {
            $q->where(function (Builder $w) use ($kata) {
                $w->where('no_surat_jalan', 'like', "%{$kata}%")
                    ->orWhere('no_po', 'like', "%{$kata}%")
                    ->orWhereHas('supplier', fn ($s) => $s->where('nama_supplier', 'like', "%{$kata}%"))
                    ->orWhereHas('details', fn ($d) => $d->where('no_batch', 'like', "%{$kata}%"))
                    ->orWhereHas('details.material', fn ($m) => $m->where('nama_material', 'like', "%{$kata}%"));
            });
        }

        $total = (clone $q)->count();

        return [
            'total_ditemukan' => $total,
            'ditampilkan' => min($total, self::MAKS_BARIS),
            'barang_masuk' => $q->limit(self::MAKS_BARIS)->get()->map(fn (BarangMasuk $bm) => [
                'tanggal' => $bm->tanggal,
                'no_surat_jalan' => $bm->no_surat_jalan,
                'no_po' => $bm->no_po,
                'vendor' => $bm->supplier->nama_supplier ?? '-',
                'material' => $bm->details->map(fn ($d) => trim(($d->material->nama_material ?? '-') . ' ' . Qty::format($d->qty, $d->satuan) . " {$d->satuan}" . ($d->no_batch ? " (batch {$d->no_batch})" : '')))->all(),
            ])->all(),
        ];
    }

    private function riwayatStok(string $kata, int $hari): array
    {
        $hari = max(1, min(365, $hari ?: 30));
        $q = Material::query();
        $this->filterKata($q, $kata, ['nama_material', 'no_material']);
        $kandidat = $q->limit(5)->get();

        if ($kandidat->isEmpty()) {
            return ['error' => "Material \"{$kata}\" tidak ditemukan."];
        }
        if ($kandidat->count() > 1 && ! $kandidat->contains(fn ($m) => strcasecmp($m->nama_material, $kata) === 0 || strcasecmp($m->no_material, $kata) === 0)) {
            return ['perlu_dipilih' => 'Lebih dari satu material cocok, tanyakan user mana yang dimaksud.', 'kandidat' => $kandidat->map(fn ($m) => $this->formatMaterial($m))->all()];
        }

        $m = $kandidat->first(fn ($m) => strcasecmp($m->nama_material, $kata) === 0 || strcasecmp($m->no_material, $kata) === 0) ?? $kandidat->first();
        $dari = now()->subDays($hari)->startOfDay();

        $logs = StockLog::query()->with('user')->where('material_id', $m->id)
            ->where('created_at', '>=', $dari)->orderByDesc('id')->limit(25)->get();

        return [
            'material' => $this->formatMaterial($m),
            'periode' => $dari->format('d/m/Y') . ' s/d ' . now()->format('d/m/Y'),
            'total_masuk' => (float) StockLog::where('material_id', $m->id)->where('created_at', '>=', $dari)->where('tipe', StockLog::TIPE_MASUK)->sum('qty'),
            'total_keluar' => (float) StockLog::where('material_id', $m->id)->where('created_at', '>=', $dari)->where('tipe', StockLog::TIPE_KELUAR)->sum('qty'),
            'mutasi_terakhir' => $logs->map(fn (StockLog $l) => [
                'waktu' => $l->created_at?->format('d/m/Y H:i'),
                'tipe' => $l->tipe,
                'qty' => (float) $l->qty,
                'stok_sesudah' => (float) $l->stok_sesudah,
                'referensi' => $l->nomor_referensi,
                'user' => $l->user->name ?? '-',
            ])->all(),
            'url_kartu_stok' => Rute::ke('kartu-stok.index', ['material_id' => $m->id, 'tanggal_dari' => $dari->toDateString(), 'tanggal_sampai' => now()->toDateString()]),
        ];
    }

    private function statistikPemakaian(int $hari): array
    {
        $hari = max(1, min(365, $hari ?: 30));
        $dari = now()->subDays($hari)->startOfDay();

        $rekap = StockLog::query()
            ->selectRaw('material_id, tipe, SUM(qty) as total, COUNT(*) as transaksi')
            ->where('created_at', '>=', $dari)
            ->whereIn('tipe', [StockLog::TIPE_MASUK, StockLog::TIPE_KELUAR])
            ->groupBy('material_id', 'tipe')
            ->get()
            ->groupBy('material_id');

        $material = Material::whereIn('id', $rekap->keys())->get()->keyBy('id');

        $baris = $rekap->map(function ($rows, $id) use ($material) {
            $m = $material[$id] ?? null;
            $masuk = $rows->firstWhere('tipe', StockLog::TIPE_MASUK);
            $keluar = $rows->firstWhere('tipe', StockLog::TIPE_KELUAR);

            return [
                'material' => $m ? "{$m->nama_material} ({$m->no_material})" : "ID {$id}",
                'satuan' => $m->satuan ?? '',
                'total_masuk' => (float) ($masuk->total ?? 0),
                'total_keluar' => (float) ($keluar->total ?? 0),
                'stok_sekarang' => (float) ($m->stok ?? 0),
            ];
        })->sortByDesc('total_keluar')->values()->take(20);

        return ['periode' => $dari->format('d/m/Y') . ' s/d ' . now()->format('d/m/Y'), 'per_material' => $baris->all()];
    }

    private function daftarOpname(string $status): array
    {
        $q = StockOpname::query()->with('material')->latest('id');
        if (in_array($status, ['PENDING', 'APPROVED', 'REJECTED'], true)) {
            $q->where('status', $status);
        }

        return [
            'opname' => $q->limit(self::MAKS_BARIS)->get()->map(fn (StockOpname $o) => [
                'nomor' => $o->nomor,
                'tanggal' => $o->created_at?->format('d/m/Y'),
                'material' => $o->material->nama_material ?? '-',
                'qty_sistem' => (float) $o->qty_sistem,
                'qty_fisik' => (float) $o->qty_fisik,
                'selisih' => (float) $o->selisih,
                'status' => $o->status,
            ])->all(),
        ];
    }

    // ---------------------------------------------------------------- helpers

    /** STAFF hanya melihat BON miliknya sendiri. */
    private function queryBon(): Builder
    {
        $q = BonPermintaan::query();

        if (Rute::role($this->user) === 'STAFF') {
            $q->where(fn ($w) => $w->where('user_id', $this->user->id)->orWhere('pemohon', $this->user->name));
        }

        return $q;
    }

    private function filterKata(Builder $q, string $kata, array $kolom): void
    {
        $kata = trim($kata);
        if ($kata === '') {
            return;
        }
        $q->where(function (Builder $w) use ($kata, $kolom) {
            foreach ($kolom as $k) {
                $w->orWhere($k, 'like', "%{$kata}%");
            }
        });
    }

    private function formatMaterial(Material $m): array
    {
        $stok = (float) $m->stok;
        $min = (float) $m->minimum_stock;

        return [
            'no_material' => $m->no_material,
            'nama' => $m->nama_material,
            'kategori' => $m->kategori,
            'lokasi' => $m->lokasi ?: '-',
            'stok' => $stok,
            'satuan' => $m->satuan,
            'minimum_stok' => $min,
            'status_stok' => $stok <= 0 ? 'HABIS' : ($stok <= $min ? 'MENIPIS' : 'AMAN'),
        ];
    }
}
