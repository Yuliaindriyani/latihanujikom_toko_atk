<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Pelanggan;
use App\Models\Kasir;
use App\Models\Barang;

class PenjualanController extends Controller
{
    /**
     * Tampilkan daftar penjualan.
     */
    public function index()
    {
        // Ambil data penjualan beserta relasi pelanggan, kasir, dan detail barang
        $penjualan = Penjualan::with(['pelanggan', 'kasir', 'detailPenjualan'])->paginate(10);
        return view('home.penjualan.index', compact('penjualan'));
    }

    /**
     * Tampilkan form tambah penjualan.
     */
    public function create()
    {
        $pelanggan = Pelanggan::all();
        $kasir = Kasir::all();
        $barang = Barang::all();

        return view('home.penjualan.create', compact('pelanggan', 'kasir', 'barang'));
    }

    /**
     * Simpan data penjualan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_nota' => 'required|string|unique:penjualans,no_nota',
            'id_pelanggan' => 'nullable|integer|exists:pelanggans,id',
            'tgl' => 'required|date',
            'id_barang' => 'required|integer|exists:barangs,id',
            'bayar' => 'required|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0',
            'id_kasir' => 'required|integer|exists:kasirs,id',
        ]);

        // Ambil harga barang dari database
        $barang = Barang::findOrFail($validated['id_barang']);
        $hargaBarang = $barang->harga;

        // Hitung total setelah diskon
        $total = $hargaBarang - ($hargaBarang * ($validated['diskon'] ?? 0) / 100);
        $kembalian = $validated['bayar'] - $total;
        $status = $validated['bayar'] >= $total ? 'Lunas' : 'Belum Lunas';

        // Simpan data penjualan
        Penjualan::create([
            'no_nota' => $validated['no_nota'],
            'id_pelanggan' => $validated['id_pelanggan'],
            'tgl' => $validated['tgl'],
            'id_barang' => $validated['id_barang'],
            'total' => $total,
            'bayar' => $validated['bayar'],
            'diskon' => $validated['diskon'] ?? 0,
            'kembalian' => $kembalian,
            'id_kasir' => $validated['id_kasir'],
            'status' => $status,
        ]);

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil ditambahkan!');
    }

    /**
     * Tampilkan form edit penjualan.
     */
    public function edit($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $pelanggan = Pelanggan::all();
        $kasir = Kasir::all();
        $barang = Barang::all();

        return view('home.penjualan.edit', compact('penjualan', 'pelanggan', 'kasir', 'barang'));
    }

    /**
     * Update data penjualan.
     */
    public function update(Request $request, $id)
    {
        $penjualan = Penjualan::findOrFail($id);

        $validated = $request->validate([
            'id_pelanggan' => 'nullable|integer|exists:pelanggans,id',
            'tgl' => 'required|date',
            'id_barang' => 'required|integer|exists:barangs,id',
            'bayar' => 'required|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0',
            'id_kasir' => 'required|integer|exists:kasirs,id',
        ]);

        // Ambil harga barang dari database
        $barang = Barang::findOrFail($validated['id_barang']);
        $hargaBarang = $barang->harga;

        // Hitung total & kembalian
        $total = $hargaBarang - ($hargaBarang * ($validated['diskon'] ?? 0) / 100);
        $kembalian = $validated['bayar'] - $total;
        $status = $validated['bayar'] >= $total ? 'Lunas' : 'Belum Lunas';

        // Update data penjualan
        $penjualan->update([
            'id_pelanggan' => $validated['id_pelanggan'],
            'tgl' => $validated['tgl'],
            'id_barang' => $validated['id_barang'],
            'total' => $total,
            'bayar' => $validated['bayar'],
            'diskon' => $validated['diskon'] ?? 0,
            'kembalian' => $kembalian,
            'id_kasir' => $validated['id_kasir'],
            'status' => $status,
        ]);

        return redirect()->route('penjualan.index')->with('success', 'Data penjualan berhasil diperbarui!');
    }

    /**
     * Hapus data penjualan.
     */
    public function destroy($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $penjualan->delete();

        return redirect()->route('penjualan.index')->with('success', 'Data penjualan berhasil dihapus!');
    }

    /**
     * Cetak struk penjualan.
     */
    public function cetak($id)
    {
        $penjualan = Penjualan::with(['pelanggan', 'kasir', 'detailPenjualan'])->findOrFail($id);
        return view('home.penjualan.cetak', compact('penjualan'));
    }
}
