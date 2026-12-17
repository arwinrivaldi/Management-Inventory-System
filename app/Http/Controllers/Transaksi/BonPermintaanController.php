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
        $bon = BonPermintaan::with(['details', 'barangKeluar'])
            ->latest()
            ->get();

        $materials = Material::all();

        // USER BERDASARKAN ROLE
        $pemohon = User::query()->where('role', 'STAFF')->get();
        $kepalaSeksi = User::query()->where('role', 'SUPERVISOR')->get();
        $ppic = User::query()->where('role', 'SUPERVISORPPIC')->get();
        $manager = User::query()->where('role', 'MANAGER')->get();

        return view('admin.bon-permintaan', compact(
            'bon',
            'materials',
            'pemohon',
            'kepalaSeksi',
            'ppic',
            'manager'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',

            // Nama yang dipilih harus user dengan role yang sesuai
            'pemohon' => ['required', Rule::exists('users', 'name')->where('role', 'STAFF')],
            'kepala_seksi' => ['required', Rule::exists('users', 'name')->where('role', 'SUPERVISOR')],
            'ppic' => ['required', Rule::exists('users', 'name')->where('role', 'SUPERVISORPPIC')],
            'manager' => ['required', Rule::exists('users', 'name')->where('role', 'MANAGER')],

            'nama_barang' => 'required|array|min:1',
            'nama_barang.*' => 'required|string|max:255',
            'volume.*' => 'nullable|numeric|min:0',
        ], [
            'pemohon.exists' => 'Pemohon harus user dengan role Staff.',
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

            $bon = BonPermintaan::create([
                'nomor' => $nomorBon,
                'tanggal' => $request->tanggal,
                'pemohon' => $request->pemohon,
                'kepala_seksi' => $request->kepala_seksi,
                'ppic' => $request->ppic,
                'manager' => $request->manager,
                'user_id' => Auth::id(),
                'status' => 'pending',
            ]);

            /*
            ==========================
            DETAIL BARANG
            ==========================
            */

            foreach ($request->nama_barang as $key => $barang) {

                BonPermintaanDetail::create([
                    'bon_permintaan_id' => $bon->id,
                    'kode_barang_sap' => $request->kode_barang_sap[$key] ?? null,
                    'nama_barang' => $barang,
                    'satuan' => $request->satuan[$key] ?? null,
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
