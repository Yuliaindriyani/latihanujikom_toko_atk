<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil semua data barang dari database
        $barang = Barang::all();
        return view('home.barang.index', compact('barang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.barang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data terlebih dahulu
        $request->validate([
            'nama_barang' => 'required|max:45',
            'harga' => 'required',
            'satuan' => 'required',
            'stok' => 'required',
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:4096', // Validasi file gambar
        ]);

        // Proses upload foto jika ada
        if ($request->hasFile('photo')) {
            // Menyimpan foto dengan nama unik
            $fileName = 'photo-' . uniqid() . '.' . $request->photo->extension();
            $request->photo->move(public_path('image'), $fileName); // Pindahkan foto ke folder 'image'
        } else {
            // Jika tidak ada foto yang di-upload, set default photo
            $fileName = 'nophoto.jpg';
        }

        // Simpan data barang ke database
        Barang::create([
            'photo' => $fileName,
            'nama_barang' => $request->nama_barang,
            'harga' => $request->harga,
            'satuan' => $request->satuan,
            'stok' => $request->stok
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Cari data barang berdasarkan ID
        $barang = Barang::findOrFail($id);
        return view('home.barang.edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validasi data yang di-submit
        $validated = $request->validate([
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'nama_barang' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:50',
            'stok' => 'required|integer|min:0',
        ]);

        // Cari data barang berdasarkan ID
        $barang = Barang::findOrFail($id);

        // Cek jika ada file photo baru yang di-upload
        if ($request->hasFile('photo')) {
            // Hapus foto lama kecuali 'nophoto.jpg' yang menjadi default
            if ($barang->photo && $barang->photo != 'nophoto.jpg' && file_exists(public_path('image/' . $barang->photo))) {
                unlink(public_path('image/' . $barang->photo));  // Hapus foto lama
            }

            // Simpan foto baru
            $fileName = 'photo-' . uniqid() . '.' . $request->photo->extension();
            $request->photo->move(public_path('image'), $fileName); // Pindahkan file ke folder 'image'
        } else {
            // Jika tidak ada foto baru, gunakan foto lama
            $fileName = $barang->photo;
        }

        // Update data barang di database
        $barang->update([
            'photo' => $fileName,  // Update foto baru atau gunakan foto lama
            'nama_barang' => $validated['nama_barang'],
            'harga' => $validated['harga'],
            'satuan' => $validated['satuan'],
            'stok' => $validated['stok'],
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Cari barang berdasarkan ID
        $barang = Barang::findOrFail($id);

        // Hapus foto jika bukan 'nophoto.jpg'
        if ($barang->photo && $barang->photo != 'nophoto.jpg' && file_exists(public_path('image/' . $barang->photo))) {
            unlink(public_path('image/' . $barang->photo));  // Hapus foto
        }

        // Hapus data barang
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
    }

    public function getBarang($id)
{
    $barang = \App\Models\Barang::find($id);
    return response()->json($barang);
}
}
