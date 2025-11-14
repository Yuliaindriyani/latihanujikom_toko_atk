<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetailPenjualan;
use App\Models\Barang;
use App\Models\Penjualan;

class DetailPenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil semua detail penjualan beserta relasi barang dan penjualan
        $detail_penjualan = DetailPenjualan::with(['barang', 'penjualan'])->get();

        // Menampilkan data ke view
        return view('home.detail_penjualan.index', compact('detail_penjualan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ambil semua data barang dan penjualan untuk keperluan form
        $barang = Barang::all();
        $penjualan = Penjualan::all();

        // Menampilkan form pembuatan detail penjualan
        return view('home.detail_penjualan.create', compact('barang', 'penjualan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'no_nota' => 'required',  // No nota harus diisi
            'id_barang' => 'required|exists:barangs,id',  // Pastikan id_barang valid
            'harga' => 'required|numeric|min:0',  // Harga harus numeric dan lebih besar dari 0
            'jumlah' => 'required|integer|min:1',  // Jumlah harus integer dan lebih besar dari 0
            'id_penjualan' => 'required|exists:penjualans,id',  // Pastikan id_penjualan valid
        ]);

        // Menyimpan data ke tabel detail_penjualans
        DetailPenjualan::create($validated);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('detail_penjualan.index')
            ->with('success', 'Detail penjualan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Menampilkan detail penjualan berdasarkan id
        $detail_penjualan = DetailPenjualan::with(['barang', 'penjualan'])->findOrFail($id);

        // Menampilkan detail ke view
        return view('home.detail_penjualan.show', compact('detail_penjualan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Ambil data detail penjualan berdasarkan id
        $detail_penjualan = DetailPenjualan::findOrFail($id);

        // Ambil semua barang dan penjualan untuk keperluan form edit
        $barang = Barang::all();
        $penjualan = Penjualan::all();

        // Menampilkan form edit detail penjualan
        return view('home.detail_penjualan.edit', compact('detail_penjualan', 'barang', 'penjualan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Cari data detail penjualan berdasarkan id
        $detail_penjualan = DetailPenjualan::findOrFail($id);

        // Validasi input
        $validated = $request->validate([
            'no_nota' => 'required',
            'id_barang' => 'required|exists:barangs,id',
            'harga' => 'required|numeric|min:0',
            'jumlah' => 'required|integer|min:1',
            'id_penjualan' => 'required|exists:penjualans,id',
        ]);

        // Update data detail penjualan
        $detail_penjualan->update($validated);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('detail_penjualan.index')
            ->with('success', 'Detail penjualan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Cari data detail penjualan berdasarkan id
        $detail_penjualan = DetailPenjualan::findOrFail($id);

        // Hapus data detail penjualan
        $detail_penjualan->delete();

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('detail_penjualan.index')
            ->with('success', 'Detail penjualan berhasil dihapus!');
    }
}
