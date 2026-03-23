<?php

namespace App\Http\Controllers;
use App\Models\Shoe;
use Illuminate\Http\Request;

class ShoeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         // Mulai query dari model Shoe
    $query = Shoe::query();
    
    // 1. FITUR SEARCH (berdasarkan keyword)
    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('nama_sepatu', 'like', "%{$search}%")
              ->orWhere('nama_brand', 'like', "%{$search}%")
              ->orWhere('warna', 'like', "%{$search}%")
              ->orWhere('nama_pembeli', 'like', "%{$search}%");
        });
    }
    
    // 2. FILTER BERDASARKAN BRAND
    if ($request->has('brand') && $request->brand != '') {
        $query->where('nama_brand', $request->brand);
    }
    
    // 3. FILTER HARGA MINIMUM
    if ($request->has('harga_min') && $request->harga_min != '') {
        $query->where('harga', '>=', $request->harga_min);
    }
    
    // 4. FILTER HARGA MAKSIMUM
    if ($request->has('harga_max') && $request->harga_max != '') {
        $query->where('harga', '<=', $request->harga_max);
    }
    
    // Ambil data dengan query yang sudah difilter
    $shoes = $query->get();
    
    // Ambil daftar brand UNIK buat dropdown filter
    $brands = Shoe::distinct()->pluck('nama_brand');
    
    // Kirim data ke view
    return view('shoes.index', compact('shoes', 'brands'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    { 
        return view('shoes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // VALIDASI: pastikan data yang masuk sesuai aturan 
        $validated = $request->validate([
            'nama_sepatu' => 'required|max:255',
            'nama_brand' => 'required|max:255',
            'warna' => 'required|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|numeric|min:0',
            'nama_pembeli' => 'required|max:255',
            'pesan_pembeli' => 'nullable|string|max:500',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('sepatu', 'public');
            $validated['gambar'] = $gambarPath;
        }

        Shoe::create($validated);
        return redirect()->route('shoes.index')->with('success', 'Data berhasil di simpan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // cari data sepatu berdasarkan ID secara detail
        $shoe = Shoe::find($id);

        // kalau data tidak di temukan tampilkan error
        if (!$shoe) {
            abort(404, 'Data tidak di temukan');
        };

        return view('shoes.view', compact('shoe'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $shoe = Shoe::find($id);

        if (!$shoe) {
            abort(404, 'Sepatu tidak ditemukan');
        };

        return view('shoes.edit', compact('shoe'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_sepatu' => 'required|max:255',
            'nama_brand' => 'required|max:255',
            'warna' => 'required|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|numeric|min:0',
            'nama_pembeli' => 'required|max:255',
            'pesan_pembeli' => 'nullable|string|max:500',
        ]);

        $shoe = Shoe::find($id);

        if(!$shoe) {
            abort(404, 'Data tidak ditemukan');
        };

        $shoe->update($validated);

        return redirect()->route('shoes.show', $shoe->id)->with('success', 'Data sepatu berhasil diupdate !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $shoe = Shoe::find($id);

        if (!$shoe) {
            abort(404, 'Data tidak ditemukan');
        };

        $shoe->delete();

        return redirect()->route('shoes.index')->with('success', 'Data sepatu berhasil dihapus !');
    }
}
