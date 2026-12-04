<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Sparepart;
use App\Models\StokLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with('user');

        if ($request->filled('search')) {
            $query->where('no_transaksi', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
            $query->whereBetween('tanggal', [$request->tanggal_dari, $request->tanggal_sampai]);
        }

        $transaksis = $query->latest('tanggal')->paginate(10)->withQueryString();
        return view('backend.transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $spareparts = Sparepart::where('status', 'aktif')->where('stok', '>', 0)->get();

        // Generate nomor transaksi
        $today = Carbon::today()->format('Ymd');
        $lastTrx = Transaksi::where('no_transaksi', 'like', "TRX-{$today}-%")->latest()->first();
        $nextNum = $lastTrx ? (int)substr($lastTrx->no_transaksi, -3) + 1 : 1;
        $noTransaksi = "TRX-{$today}-" . str_pad($nextNum, 3, '0', STR_PAD_LEFT);

        return view('backend.transaksi.create', compact('spareparts', 'noTransaksi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_transaksi' => 'required|unique:transaksis',
            'metode_bayar' => 'required|in:tunai,transfer,qris',
            'diskon' => 'nullable|numeric|min:0',
            'catatan' => 'nullable|max:500',
            'items' => 'required|array|min:1',
            'items.*.sparepart_id' => 'required|exists:spareparts,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $totalHarga = 0;
            $items = [];

            foreach ($request->items as $item) {
                $sparepart = Sparepart::findOrFail($item['sparepart_id']);

                if ($sparepart->stok < $item['jumlah']) {
                    throw new \Exception("Stok {$sparepart->nama_part} tidak mencukupi! Tersedia: {$sparepart->stok}");
                }

                $subtotal = $sparepart->harga_jual * $item['jumlah'];
                $totalHarga += $subtotal;

                $items[] = [
                    'sparepart_id' => $sparepart->id,
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $sparepart->harga_jual,
                    'subtotal' => $subtotal,
                ];
            }

            $diskon = $request->diskon ?? 0;
            $grandTotal = $totalHarga - $diskon;

            $transaksi = Transaksi::create([
                'no_transaksi' => $request->no_transaksi,
                'user_id' => auth()->id(),
                'tanggal' => Carbon::today(),
                'total_harga' => $totalHarga,
                'diskon' => $diskon,
                'grand_total' => $grandTotal,
                'metode_bayar' => $request->metode_bayar,
                'status' => 'selesai',
                'catatan' => $request->catatan,
            ]);

            foreach ($items as $item) {
                $transaksi->detailTransaksis()->create($item);

                // Kurangi stok
                $sparepart = Sparepart::find($item['sparepart_id']);
                $stokSebelum = $sparepart->stok;
                $sparepart->decrement('stok', $item['jumlah']);

                // Log stok
                StokLog::create([
                    'sparepart_id' => $sparepart->id,
                    'tipe' => 'keluar',
                    'jumlah' => $item['jumlah'],
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSebelum - $item['jumlah'],
                    'keterangan' => 'Penjualan: ' . $request->no_transaksi,
                    'user_id' => auth()->id(),
                ]);
            }

            DB::commit();
            return redirect()->route('backend.transaksi.show', $transaksi->id)->with('success', 'Transaksi berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(string $id)
    {
        $transaksi = Transaksi::with(['user', 'detailTransaksis.sparepart'])->findOrFail($id);
        return view('backend.transaksi.show', compact('transaksi'));
    }

    public function destroy(string $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        if ($transaksi->status === 'selesai') {
            try {
                DB::beginTransaction();
                $transaksi->update(['status' => 'dibatalkan']);

                // Kembalikan stok
                foreach ($transaksi->detailTransaksis as $detail) {
                    $sparepart = Sparepart::find($detail->sparepart_id);
                    $stokSebelum = $sparepart->stok;
                    $sparepart->increment('stok', $detail->jumlah);

                    StokLog::create([
                        'sparepart_id' => $sparepart->id,
                        'tipe' => 'masuk',
                        'jumlah' => $detail->jumlah,
                        'stok_sebelum' => $stokSebelum,
                        'stok_sesudah' => $stokSebelum + $detail->jumlah,
                        'keterangan' => 'Pembatalan transaksi: ' . $transaksi->no_transaksi,
                        'user_id' => auth()->id(),
                    ]);
                }
                
                DB::commit();
                return redirect()->route('backend.transaksi.index')->with('success', 'Transaksi berhasil dibatalkan dan stok dikembalikan.');
            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->route('backend.transaksi.index')->with('error', 'Gagal membatalkan transaksi: ' . $e->getMessage());
            }
        }

        return redirect()->route('backend.transaksi.index')->with('error', 'Transaksi ini sudah dibatalkan sebelumnya.');
    }
}
