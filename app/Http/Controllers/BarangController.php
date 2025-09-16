<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // Dashboard menampilkan semua barang
    public function index(Request $request)
    {
        $query = Barang::query();

        if ($request->filled('search')) {
            $query->where('nama_barang', 'like', "%{$request->search}%");
        }

        $barang = $query->latest()->paginate(5)->withQueryString();
        return view('dashboard', compact('barang'));
    }

    // Halaman welcome, barang rusak tidak ditampilkan
    public function welcome()
    {
        $barang = Barang::where('status', '!=', 'rusak')->latest()->paginate(6);
        return view('welcome', compact('barang'));
    }

    // Form tambah barang
    public function create()
    {
        return view('barang.create');
    }

    // Simpan barang baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stok'        => 'required|integer|min:0',
            'kategori'    => 'nullable|string|max:255',
            'status'      => 'nullable|string|max:50',
            'lab'         => 'nullable|array',
            'gambar'      => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('barang', 'public');
        }

        // Encode lab sebagai JSON untuk menyimpan multi-lab
        if(isset($validated['lab'])){
            $validated['lab'] = json_encode($validated['lab']);
        }

        Barang::create($validated);

        return redirect()->route('dashboard')->with('success', 'Barang berhasil ditambahkan!');
    }

    // Edit barang
    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    // Update barang
    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stok'        => 'required|integer|min:0',
            'kategori'    => 'nullable|string|max:255',
            'status'      => 'nullable|string|max:50',
            'lab'         => 'nullable|array',
            'gambar'      => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('barang', 'public');
        }

        if(isset($validated['lab'])){
            $validated['lab'] = json_encode($validated['lab']);
        }

        $barang->update($validated);

        return redirect()->route('dashboard')->with('success', 'Barang berhasil diperbarui!');
    }

    // Hapus barang
    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('dashboard')->with('success', 'Barang berhasil dihapus!');
    }

    // Tampilkan detail barang
    public function show(Barang $barang)
    {
        return view('barang.show', compact('barang'));
    }
}
