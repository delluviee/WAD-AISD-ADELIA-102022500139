<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->input('cari');
        $kategori = $request->input('kategori');

        $artikels = Artikel::query()
            ->when($cari, function ($query, $cari) {
                return $query->where('judul', 'like', "%$cari%")
                            ->orWhere('deskripsi', 'like', "%$cari%");
            })
            ->when($kategori && $kategori !== 'SEMUA', function ($query, $kategori) {
                return $query->where('kategori', $kategori);
            })
            ->orderBy('id', 'desc')
            ->get();

        return view('artikel.index', compact('artikels', 'cari', 'kategori'));
    }

    public function create()
    {
        return view('artikel.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori' => 'required|in:NETWORK,HARDWARE,SOFTWARE,ACCOUNT',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'langkah' => 'required|string',
        ]);

        Artikel::create($request->all());
        return redirect()->route('artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $artikel = Artikel::findOrFail($id);
        return view('artikel.show', compact('artikel'));
    }

    public function edit(string $id)
    {
        $artikel = Artikel::findOrFail($id);
        return view('artikel.edit', compact('artikel'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'kategori' => 'required|in:NETWORK,HARDWARE,SOFTWARE,ACCOUNT',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'langkah' => 'required|string',
        ]);

        $artikel = Artikel::findOrFail($id);
        $artikel->update($request->all());

        return redirect()->route('artikel.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $artikel = Artikel::findOrFail($id);
        $artikel->delete();
        return redirect()->route('artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }
}