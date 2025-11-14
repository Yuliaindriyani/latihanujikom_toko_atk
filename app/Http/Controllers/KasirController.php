<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kasir;

class KasirController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kasir = Kasir::all();
        return view('home.kasir.index', compact('kasir'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.kasir.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'nama' => 'required|max:45',
                'username' => 'required',
                'email' => 'required',
                'password' => 'required',
            ]
        );

        $request = Kasir::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'email' => $request->email,
            'password' => bcrypt ($request->password),
        ]);

        return redirect()->route('kasir.index')->with('succes', 'Data Berhasil ditambahkan.');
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
        $kasir = Kasir::findOrFail($id);
        return view('home.kasir.edit', compact('kasir'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $request->validate([
            'nama' => 'required|max:45',
            'email' => 'required',
            'password' => 'required',
         ]);

         $kasir = Kasir::find($id);
         $kasir->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => $request->password,
         ]);

         return redirect()->route('kasir.index')->with('success', 'Kasir berhasil diupdate!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kasir = kasir::find($id);
        $kasir->delete();

        return redirect()->route('kasir.index')->with('success', 'Kasir berhasil dihapus!');
    }
}
