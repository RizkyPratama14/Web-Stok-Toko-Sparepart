<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Sparepart;
use App\Models\StokLog;
use Illuminate\Http\Request;

class StokController extends Controller
{
    public function index()
    {
        $spareparts = Sparepart::with('kategori')->where('status', 'aktif')->get();
        $stokKritis = Sparepart::whereColumn('stok', '<=', 'stok_minimum')->where('status', 'aktif')->get();
        return view('backend.stok.index', compact('spareparts', 'stokKritis'));
    }

    public function log(Request $request)
    {
        $query = StokLog::with(['sparepart', 'user'])->latest();

        if ($request->filled('sparepart_id')) {
            $query->where('sparepart_id', $request->sparepart_id);
        }

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        $logs = $query->paginate(15)->withQueryString();
        $spareparts = Sparepart::where('status', 'aktif')->get();
        return view('backend.stok.log', compact('logs', 'spareparts'));
    }

    public function tambahStok(Request $request)
    {
        $request->validate([
            'sparepart_id' => 'required|exists:spareparts,id',
            'jenis' => 'required|in:masuk,keluar,penyesuaian',
            'jumlah' => 'required|integer|min:1',
        ]);

        $sparepart = Sparepart::findOrFail($request->sparepart_id);
        $stokSebelum = $sparepart->stok;
        $jenis = $request->jenis;

        if ($jenis === 'masuk') {
            $sparepart->increment('stok', $request->jumlah);
            $stokSesudah = $stokSebelum + $request->jumlah;
        } elseif ($jenis === 'keluar') {
            if ($request->jumlah > $sparepart->stok) {
                return redirect()->route('backend.stok.index')->with('error', 'Jumlah keluar melebihi stok tersedia!');
            }
            $sparepart->decrement('stok', $request->jumlah);
            $stokSesudah = $stokSebelum - $request->jumlah;
        } else {
            // Penyesuaian: set stok langsung ke jumlah yang diinput
            $sparepart->update(['stok' => $request->jumlah]);
            $stokSesudah = $request->jumlah;
        }

        $jumlahLog = ($jenis === 'penyesuaian') ? abs($request->jumlah - $stokSebelum) : $request->jumlah;

        StokLog::create([
            'sparepart_id' => $sparepart->id,
            'tipe' => $jenis,
            'jumlah' => $jumlahLog,
            'stok_sebelum' => $stokSebelum,
            'stok_sesudah' => $stokSesudah,
            'keterangan' => 'Stok ' . $jenis . ' manual via manajemen stok',
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('backend.stok.index')->with('success', 'Stok berhasil diperbarui!');
    }
}
