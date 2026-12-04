<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::withCount('spareparts')->latest()->paginate(10);
        return view('backend.kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('backend.kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|max:100|unique:kategoris',
            'deskripsi' => 'nullable|max:255',
            'icon' => 'nullable|max:50',
        ]);

        Kategori::create($request->all());
        return redirect()->route('backend.kategori.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('backend.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, string $id)
    {
        $kategori = Kategori::findOrFail($id);
        $request->validate([
            'nama_kategori' => 'required|max:100|unique:kategoris,nama_kategori,' . $id,
            'deskripsi' => 'nullable|max:255',
            'icon' => 'nullable|max:50',
        ]);

        $kategori->update($request->all());
        return redirect()->route('backend.kategori.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $kategori = Kategori::findOrFail($id);
        if ($kategori->spareparts()->count() > 0) {
            return redirect()->route('backend.kategori.index')->with('error', 'Kategori masih digunakan oleh sparepart!');
        }
        $kategori->delete();
        return redirect()->route('backend.kategori.index')->with('success', 'Kategori berhasil dihapus!');
    }
}
