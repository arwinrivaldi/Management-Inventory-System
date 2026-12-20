<?php

namespace App\Http\Controllers\Master;

// use App\Helpers\WhatsappHelper;
use App\Rules\ValidasiQtyMaterial;
use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index()
    {
        // WhatsappHelper::kirim('TEST WA DARI LARAVEL');
        // dd('OK');

        $materials = Material::query()->latest()->get();

        // Saran isian lokasi agar penulisannya seragam
        $daftarLokasi = Material::query()
            ->whereNotNull('lokasi')
            ->where('lokasi', '!=', '')
            ->distinct()
            ->orderBy('lokasi')
            ->pluck('lokasi');

        return view('admin.materials', compact('materials', 'daftarLokasi'));
    }

    public function create()
    {
        return view('admin.materials.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_material' => 'required|unique:materials',
            'nama_material' => 'required',
            'kategori' => 'nullable|string|max:255',
            'lokasi' => 'nullable|string|max:255',
             'satuan' => [
                'required',
                'string',
            ],
            'minimum_stock' => [ 
            'required',
            'numeric',
            'min:0',
            new ValidasiQtyMaterial($request->input('satuan')),
            
            ],

        ]);

        Material::create([
            'no_material' => $request->no_material,
            'nama_material' => $request->nama_material,
            'kategori' => $request->kategori,
            'lokasi' => $this->rapikanLokasi($request->lokasi),
            'satuan' => $request->satuan,
            'minimum_stock' => $request->minimum_stock,
            'stok' => 0,
        ]);

        return redirect()->route(\App\Support\Rute::nama('materials.index'))
            ->with('success', 'Material berhasil ditambahkan');
    }

    public function edit(Material $material)
    {
        return view('admin.materials.edit', compact('material'));
    }

    public function update(Request $request, Material $material)
    {
        $request->validate([
            'no_material' => 'required|unique:materials,no_material,' . $material->id,
            'nama_material' => 'required|string',
            'kategori' => 'nullable|string|max:255',
            'lokasi' => 'nullable|string|max:255',
            'stok' => [
                'required',
                'numeric',
                'min:0',
                new ValidasiQtyMaterial($request->input('satuan')),
            ],

            'satuan' => [
                'required',
                'string',
            ],

            'minimum_stock' => [
            'required',
            'numeric',
            'min:0',
            new ValidasiQtyMaterial($request->input('satuan')),
            ],
        ]);

        // $material->update($request->all());
        $material->update([
            'no_material' => $request->no_material,
            'nama_material' => $request->nama_material,
            'kategori' => $request->kategori,
            'lokasi' => $this->rapikanLokasi($request->lokasi),
            'satuan' => $request->satuan,
            'stok' => $request->stok,
            'minimum_stock' => $request->minimum_stock,
        ]);

        return redirect()->route(\App\Support\Rute::nama('materials.index'))
            ->with('success', 'Material berhasil diupdate');
    }

    public function destroy(Material $material)
    {
        Material::query()->whereKey($material->id)->delete();

        return redirect()->route(\App\Support\Rute::nama('materials.index'))
            ->with('success', 'Material berhasil dihapus');
    }

    /**
     * Samakan penulisan lokasi dengan yang sudah ada (tanpa beda huruf besar/kecil),
     * supaya "gudang a" dan "Gudang A" tidak tercatat sebagai dua lokasi berbeda.
     */
    private function rapikanLokasi(?string $lokasi): ?string
    {
        $lokasi = trim(preg_replace('/\s+/', ' ', (string) $lokasi));

        if ($lokasi === '') {
            return null;
        }

        $sudahAda = Material::query()
            ->whereRaw('LOWER(lokasi) = ?', [mb_strtolower($lokasi)])
            ->value('lokasi');

        return $sudahAda ?: $lokasi;
    }
}
