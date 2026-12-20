<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\BonPermintaan;
use App\Models\BonPermintaanDetail;
use App\Models\Material;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BonPermintaanController extends Controller
{
    public function index()
    {
        $bon = BonPermintaan::with(['details', 'barangKeluar', 'user'])
            ->latest()
            ->get();

        $materials = Material::query()->orderBy('nama_material')->get();
        
        // USER BERDASARKAN ROLE (pemohon = user yang login, tidak perlu daftar)
        $kepalaSeksi = User::query()->where('role', 'SUPERVISOR')->get();
        $ppic = User::query()->where('role', 'SUPERVISORPPIC')->get();
        $manager = User::query()->where('role', 'MANAGER')->get();

        return view('admin.bon-permintaan', compact(
            'bon',
            'materials',
            'kepalaSeksi',
            'ppic',
            'manager'
        ));
    }

    public function store(Request $request)
    {
        // Hanya STAFF (pemohon) yang boleh membuat BON
        abort_unless(BonPermintaan::userBisaBuat(Auth::user()), 403, 'Hanya Staff yang dapat membuat Bon Permintaan.');

        $request->validate([
            'tanggal' => 'required|date',

            // Pemohon tidak diambil dari form, tapi dari user yang login (lihat create di bawah).
            // Nama yang dipilih harus user dengan role yang sesuai
            'kepala_seksi' => ['required', Rule::exists('users', 'name')->where('role', 'SUPERVISOR')],
            'ppic' => ['required', Rule::exists('users', 'name')->where('role', 'SUPERVISORPPIC')],
            'manager' => ['required', Rule::exists('users', 'name')->where('role', 'MANAGER')],

            // Barang dipilih dari Master Material
            'material_id' => 'required|array|min:1',
            'material_id.*' => 'required|distinct|exists:materials,id',
            'volume' => 'required|array',
            'volume.*' => 'required|numeric|gt:0',
        ], [
            'material_id.*.required' => 'Material pada setiap baris wajib dipilih.',
            'material_id.*.distinct' => 'Material yang sama dipilih lebih dari sekali, gabungkan dalam satu baris.',
            'material_id.*.exists' => 'Material tidak ditemukan di Master Material.',
            'volume.*.required' => 'Volume pada setiap baris wajib diisi.',
            'volume.*.gt' => 'Volume harus lebih dari 0.',
            'kepala_seksi.exists' => 'Kepala Seksi harus user dengan role Supervisor.',
            'ppic.exists' => 'Kepala Seksi PPIC harus user dengan role Supervisor PPIC.',
            'manager.exists' => 'Manager harus user dengan role Manager.',
        ]);

        DB::beginTransaction();

        try {

            /*
            ==========================
            GENERATE NOMOR BON
            ==========================
            Nomor diambil dari nomor terakhir hari ini (bukan jumlah data),
            supaya tidak bentrok jika ada BON yang dihapus.
            */

            $prefix = 'SPT/GSG/' . date('Ymd') . '/BPMBG/';

            $lastNomor = BonPermintaan::query()->where('nomor', 'like', $prefix . '%')
                ->lockForUpdate()
                ->orderByDesc('nomor')
                ->value('nomor');

            $sequence = $lastNomor ? ((int) substr($lastNomor, strlen($prefix))) + 1 : 1;

            $nomorBon = $prefix . str_pad($sequence, 3, '0', STR_PAD_LEFT);

            /** @var \App\Models\User $user */
            $user = Auth::user();

            $bon = BonPermintaan::create([
                'nomor' => $nomorBon,
                'tanggal' => $request->tanggal,
                'pemohon' => $user->name, // selalu user yang login, bukan dari input form
                'kepala_seksi' => $request->kepala_seksi,   
                'ppic' => $request->ppic,
                'manager' => $request->manager,
                'user_id' => $user->id,
                'status' => 'pending',
            ]);

            /*
            ==========================
            DETAIL BARANG
            ==========================
            */

            // Nama & satuan diambil dari Master Material (bukan dari input form)
            $daftarMaterial = Material::query()->whereIn('id', $request->material_id)->get()->keyBy('id');

            foreach ($request->material_id as $key => $materialId) {
                $material = $daftarMaterial[$materialId];

                BonPermintaanDetail::create([
                    'bon_permintaan_id' => $bon->id,
                    'material_id' => $material->id,
                    'kode_barang_sap' => $request->kode_barang_sap[$key] ?? null,
                    'nama_barang' => $material->nama_material,
                    'satuan' => $material->satuan,
                    'volume' => $request->volume[$key] ?? null,
                    'production_order' => $request->production_order[$key] ?? null,
                    'keperluan_produk' => $request->keperluan_produk[$key] ?? null,
                    'keterangan' => $request->keterangan[$key] ?? null,
                ]);
            }

            DB::commit();

            return back()->with('success', "BON Permintaan {$nomorBon} berhasil dibuat");
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /*
    =========================================
    APPROVAL BERTINGKAT
    Pemohon -> Kasie Pemohon -> Kasie PPIC -> Manager
    =========================================
    */

    public function approve($id)
    {
        $user = Auth::user();

        try {
            $message = DB::transaction(function () use ($id, $user) {

                // Lock agar BON tidak di-approve dua kali bersamaan
                $bon = BonPermintaan::lockForUpdate()->findOrFail($id);

                $step = $bon->nextApprovalStep();

                if (! $step) {
                    throw new \RuntimeException('BON sudah disetujui seluruhnya.');
                }

                if (! $bon->canBeApprovedBy($user)) {
                    throw new \RuntimeException(
                        "BON ini sedang menunggu persetujuan {$step['label']} " .
                        "({$bon->{$step['assignee']}})."
                    );
                }

                $update = [
                    $step['flag'] => true,
                    $step['signed'] => now(),
                ];

                if ($step['flag'] === 'approve_manager') {
                    $update['status'] = 'approved';
                }

                $bon->update($update);

                return "BON {$bon->nomor} disetujui {$step['label']}";
            });

            return back()->with('success', $message);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /*
    =========================================
    DETAIL BON (VIEW MODAL)
    =========================================
    */

    public function bonDetail($id)
    {
        $bon = BonPermintaan::with('details')
            ->findOrFail($id);

        return response()->json($bon);
    }

    /*
    =========================================
    DELETE BON
    =========================================
    */

    public function destroy($id)
    {
        /** @var BonPermintaan $bon */
        $bon = BonPermintaan::with('barangKeluar')->findOrFail($id);

        $user = Auth::user();
        $isAdmin = strtoupper((string) $user->role) === 'ADMIN';

        if (! $isAdmin && (int) $bon->user_id !== (int) $user->id) {
            return back()->with('error', 'Hanya Admin atau pembuat BON yang dapat menghapus BON ini.');
        }

        if (! $bon->isDeletable()) {
            return back()->with('error', 'BON yang sudah disetujui Manager atau sudah diproses Barang Keluar tidak dapat dihapus.');
        }

        DB::transaction(function () use ($bon) {
            BonPermintaanDetail::query()->where('bon_permintaan_id', $bon->id)->delete();
            BonPermintaan::query()->whereKey($bon->id)->delete();
        });

        return back()->with('success', "BON {$bon->nomor} berhasil dihapus");
    }

    public function printBon($id)
    {
        $bon = BonPermintaan::with('details')->findOrFail($id);

        $pdf = Pdf::loadView('admin.bon-permintaan-print', compact('bon'))->setPaper('A4', 'landscape');

        $filename = str_replace(['/', '\\'], '-', $bon->nomor);

        return $pdf->stream('BON-' . $filename . '.pdf');
    }
}
