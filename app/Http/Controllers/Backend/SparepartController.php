<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Sparepart;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\MerekMotor;
use App\Models\StokLog;
use Illuminate\Http\Request;

class SparepartController extends Controller
{
    public function index(Request $request)
    {
        $query = Sparepart::with(['kategori', 'supplier', 'merekMotor']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_part', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_part', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $spareparts = $query->latest()->paginate(10)->withQueryString();
        $kategoris = Kategori::all();
        return view('backend.sparepart.index', compact('spareparts', 'kategoris'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        $suppliers = Supplier::all();
        $mereks = MerekMotor::all();
        return view('backend.sparepart.create', compact('kategoris', 'suppliers', 'mereks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_part' => 'required|max:10|unique:spareparts',
            'nama_part' => 'required|max:200',
            'kategori_id' => 'required|exists:kategoris,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'merek_motor_id' => 'required|exists:merek_motors,id',
            'deskripsi' => 'nullable',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg,gif|max:2048',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/spareparts'), $filename);
            $data['gambar'] = 'uploads/spareparts/' . $filename;
        }

        $sparepart = Sparepart::create($data);

        // Log stok awal
        if ($sparepart->stok > 0) {
            StokLog::create([
                'sparepart_id' => $sparepart->id,
                'tipe' => 'masuk',
                'jumlah' => $sparepart->stok,
                'stok_sebelum' => 0,
                'stok_sesudah' => $sparepart->stok,
                'keterangan' => 'Stok awal saat input produk',
                'user_id' => auth()->id(),
            ]);
        }

        return redirect()->route('backend.sparepart.index')->with('success', 'Sparepart berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $sparepart = Sparepart::findOrFail($id);
        $kategoris = Kategori::all();
        $suppliers = Supplier::all();
        $mereks = MerekMotor::all();
        return view('backend.sparepart.edit', compact('sparepart', 'kategoris', 'suppliers', 'mereks'));
    }

    public function update(Request $request, string $id)
    {
        $sparepart = Sparepart::findOrFail($id);
        $request->validate([
            'kode_part' => 'required|max:10|unique:spareparts,kode_part,' . $id,
            'nama_part' => 'required|max:200',
            'kategori_id' => 'required|exists:kategoris,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'merek_motor_id' => 'required|exists:merek_motors,id',
            'deskripsi' => 'nullable',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg,gif|max:2048',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $data = $request->except('gambar');
        $stokLama = $sparepart->stok;

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama
            if ($sparepart->gambar && file_exists(public_path($sparepart->gambar))) {
                unlink(public_path($sparepart->gambar));
            }
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/spareparts'), $filename);
            $data['gambar'] = 'uploads/spareparts/' . $filename;
        }

        $sparepart->update($data);

        // Log perubahan stok jika berubah
        if ($stokLama != $request->stok) {
            StokLog::create([
                'sparepart_id' => $sparepart->id,
                'tipe' => 'penyesuaian',
                'jumlah' => abs($request->stok - $stokLama),
                'stok_sebelum' => $stokLama,
                'stok_sesudah' => $request->stok,
                'keterangan' => 'Penyesuaian stok via edit sparepart',
                'user_id' => auth()->id(),
            ]);
        }

        return redirect()->route('backend.sparepart.index')->with('success', 'Sparepart berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $sparepart = Sparepart::findOrFail($id);
        if ($sparepart->gambar && file_exists(public_path($sparepart->gambar))) {
            unlink(public_path($sparepart->gambar));
        }
        $sparepart->delete();
        return redirect()->route('backend.sparepart.index')->with('success', 'Sparepart berhasil dihapus!');
    }
}
