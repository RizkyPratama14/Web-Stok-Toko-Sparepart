<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::withCount('spareparts')->latest()->paginate(10);
        return view('backend.supplier.index', compact('suppliers'));
    }

    public function create()
    {
        return view('backend.supplier.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required|max:150',
            'kontak_person' => 'required|max:100',
            'no_telp' => 'required|max:15',
            'email' => 'required|email|unique:suppliers|max:100',
            'alamat' => 'required|max:255',
            'kota' => 'required|max:100',
        ]);

        Supplier::create($request->all());
        return redirect()->route('backend.supplier.index')->with('success', 'Supplier berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('backend.supplier.edit', compact('supplier'));
    }

    public function update(Request $request, string $id)
    {
        $supplier = Supplier::findOrFail($id);
        $request->validate([
            'nama_supplier' => 'required|max:150',
            'kontak_person' => 'required|max:100',
            'no_telp' => 'required|max:15',
            'email' => 'required|email|max:100|unique:suppliers,email,' . $id,
            'alamat' => 'required|max:255',
            'kota' => 'required|max:100',
        ]);

        $supplier->update($request->all());
        return redirect()->route('backend.supplier.index')->with('success', 'Supplier berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $supplier = Supplier::findOrFail($id);
        if ($supplier->spareparts()->count() > 0) {
            return redirect()->route('backend.supplier.index')->with('error', 'Supplier masih digunakan oleh sparepart!');
        }
        $supplier->delete();
        return redirect()->route('backend.supplier.index')->with('success', 'Supplier berhasil dihapus!');
    }
}
