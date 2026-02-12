<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $bukus = Buku::all();
        return view('buku.index', compact('bukus'));
    }

    // TAMPILKAN FORM TAMBAH
    public function create()
    {
        return view('buku.create');
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kategori' => 'required',
        ]);

        Buku::create([
            'nama' => $request->nama,
            'kategori' => $request->kategori,
        ]);

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    // FORM EDIT
    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'kategori' => 'required',
        ]);

        $buku = Buku::findOrFail($id);

        $buku->update([
            'nama' => $request->nama,
            'kategori' => $request->kategori,
        ]);

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil diupdate!');
    }

    // HAPUS DATA
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil dihapus!');
    }
}
