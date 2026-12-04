<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Sparepart;
use App\Models\Kategori;
use App\Models\MerekMotor;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Sparepart::where('status', 'aktif')->with(['kategori', 'merekMotor']);

        if ($request->filled('search')) {
            $query->where('nama_part', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('merek_motor_id')) {
            $query->where('merek_motor_id', $request->merek_motor_id);
        }

        $spareparts = $query->latest()->paginate(12)->withQueryString();
        $kategoris = Kategori::all();
        $mereks = MerekMotor::all();

        return view('frontend.katalog', compact('spareparts', 'kategoris', 'mereks'));
    }

    public function show(string $id)
    {
        $sparepart = Sparepart::with(['kategori', 'merekMotor', 'supplier'])->where('status', 'aktif')->findOrFail($id);
        $related = Sparepart::where('kategori_id', $sparepart->kategori_id)
            ->where('id', '!=', $id)
            ->where('status', 'aktif')
            ->limit(4)
            ->get();

        return view('frontend.detail-produk', compact('sparepart', 'related'));
    }
}
