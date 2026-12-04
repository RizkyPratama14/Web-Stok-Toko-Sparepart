<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Sparepart;
use App\Models\Kategori;
use App\Models\MerekMotor;

class HomeController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::withCount('spareparts')->get();
        $produkTerbaru = Sparepart::where('status', 'aktif')
            ->with(['kategori', 'merekMotor'])
            ->latest()
            ->limit(8)
            ->get();
        $mereks = MerekMotor::all();

        return view('frontend.home', compact('kategoris', 'produkTerbaru', 'mereks'));
    }
}
