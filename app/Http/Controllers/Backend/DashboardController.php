<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Sparepart;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\User;
use App\Models\StokLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Sparepart::where('status', 'aktif')->count();
        $transaksiHariIni = Transaksi::whereDate('tanggal', Carbon::today())->where('status', 'selesai')->count();
        $pendapatanBulanIni = Transaksi::whereMonth('tanggal', Carbon::now()->month)
            ->whereYear('tanggal', Carbon::now()->year)
            ->where('status', 'selesai')
            ->sum('grand_total');
        $stokKritis = Sparepart::whereColumn('stok', '<=', 'stok_minimum')->where('status', 'aktif')->count();

        // Grafik penjualan 6 bulan terakhir
        $penjualanBulanan = Transaksi::where('status', 'selesai')
            ->where('tanggal', '>=', Carbon::now()->subMonths(6)->startOfMonth())
            ->select(
                DB::raw('MONTH(tanggal) as bulan'),
                DB::raw('YEAR(tanggal) as tahun'),
                DB::raw('SUM(grand_total) as total')
            )
            ->groupBy('tahun', 'bulan')
            ->orderBy('tahun')
            ->orderBy('bulan')
            ->get();

        // Top 5 produk terlaris
        $produkTerlaris = DetailTransaksi::join('spareparts', 'detail_transaksis.sparepart_id', '=', 'spareparts.id')
            ->join('transaksis', 'detail_transaksis.transaksi_id', '=', 'transaksis.id')
            ->where('transaksis.status', 'selesai')
            ->select('spareparts.nama_part', DB::raw('SUM(detail_transaksis.jumlah) as total_terjual'))
            ->groupBy('spareparts.nama_part')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        // Transaksi terbaru
        $transaksiTerbaru = Transaksi::with('user')->latest('tanggal')->limit(5)->get();

        // Stok kritis list
        $stokKritisList = Sparepart::whereColumn('stok', '<=', 'stok_minimum')
            ->where('status', 'aktif')
            ->with('kategori')
            ->get();

        return view('backend.dashboard', compact(
            'totalProduk',
            'transaksiHariIni',
            'pendapatanBulanIni',
            'stokKritis',
            'penjualanBulanan',
            'produkTerlaris',
            'transaksiTerbaru',
            'stokKritisList'
        ));
    }
}
