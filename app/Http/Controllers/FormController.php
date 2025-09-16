<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Barang;
use Illuminate\Http\Request;

class FormController extends Controller
{
    public function index()
    {
        $form = Form::all();
        return view('form.index', compact('form'));
    }

    public function create($id)
    {
        $barang = Barang::findOrFail($id);
        return view('form.create', compact('barang'));
    }

    public function approve($id)
{
    $form = Form::findOrFail($id);
    $barang = $form->barang;

    if ($form->status !== 'approved') {
        if ($form->jumlah <= $barang->stok) {
            $barang->stok -= $form->jumlah;
            $barang->save();
            $form->status = 'approved';
            $form->save();
        } else {
            return back()->withErrors(['stok' => 'Stok tidak mencukupi.']);
        }
    }

    return back()->with('success', 'Peminjaman disetujui!');
}

public function decline($id)
{
    $form = Form::findOrFail($id);

    // Kalau sebelumnya sempat approved, kembalikan stok
    if ($form->status === 'approved') {
        $barang = $form->barang;
        $barang->stok += $form->jumlah;
        $barang->save();
    }

    $form->status = 'declined';
    $form->save();

    return back()->with('success', 'Peminjaman ditolak!');
}

   public function store(Request $request)
{
    $request->validate([
        'barang_id'       => 'required|exists:barangs,id',
        'nama_peminjam'   => 'required|string|max:255',
        'jumlah'          => 'required|integer|min:1',
        'lab'             => 'required|array',          // menampung pilihan lab
        'lab.*'           => 'integer|in:1,2,3,4,5,6', // setiap item harus 1–6
        'tanggal_pinjam'  => 'required|date',
        'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
    ]);

    $barang = Barang::findOrFail($request->barang_id);

    if ($request->jumlah > $barang->stok) {
        return back()->withErrors(['jumlah' => 'Jumlah melebihi stok yang tersedia.'])->withInput();
    }

    Form::create([
        'barang_id'       => $request->barang_id,
        'nama_peminjam'   => $request->nama_peminjam,
        'jumlah'          => $request->jumlah,
        'lab'             => json_encode($request->lab),
        'tanggal_pinjam'  => $request->tanggal_pinjam,
        'tanggal_kembali' => $request->tanggal_kembali,
        'status'          => 'pending', // otomatis pending
    ]);

    // stok belum dikurangi, tunggu approve admin
    return redirect()->route('welcome')->with('success', 'Barang berhasil diajukan untuk dipinjam! Tunggu persetujuan admin.');
}

}
