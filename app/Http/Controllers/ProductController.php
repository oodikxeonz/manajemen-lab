<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $product = \App\Models\Product::all();
    return view('product.index', compact('product'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {// Validasi input
        
        return view('product.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori'    => 'required|string|max:255',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|file|mimes:jpeg,png,jpg,gif,svg|max:2048', // max 2MB
        ]);

        // Upload gambar (kalau ada)
        if ($request->hasFile('gambar')) {
            $validatedData['gambar'] = $request->file('gambar')->store('post-images', 'public');
        }

        // Simpan ke database
        Product::create($validatedData);

        // Redirect setelah simpan
        return redirect()->route('product.index')->with('success', 'Produk berhasil ditambahkan!');
    }
    

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
