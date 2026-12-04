<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Sparepart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function penjualan(Request $request)
    {
        $dari = $request->dari ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $sampai = $request->sampai ?? Carbon::now()->format('Y-m-d');

        $transaksis = Transaksi::with(['user', 'detailTransaksis.sparepart'])
            ->where('status', 'selesai')
            ->whereBetween('tanggal', [$dari, $sampai])
            ->latest('tanggal')
            ->get();

        $totalPendapatan = $transaksis->sum('grand_total');
        $totalTransaksi = $transaksis->count();
        $totalItem = $transaksis->sum(function ($trx) {
            return $trx->detailTransaksis->sum('jumlah');
        });

        return view('backend.report.penjualan', compact('transaksis', 'totalPendapatan', 'totalTransaksi', 'totalItem', 'dari', 'sampai'));
    }

    public function penjualanPdf(Request $request)
    {
        $dari = $request->dari ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $sampai = $request->sampai ?? Carbon::now()->format('Y-m-d');

        $transaksis = Transaksi::with(['user', 'detailTransaksis.sparepart'])
            ->where('status', 'selesai')
            ->whereBetween('tanggal', [$dari, $sampai])
            ->latest('tanggal')
            ->get();

        $totalPendapatan = $transaksis->sum('grand_total');
        $totalTransaksi = $transaksis->count();
        $totalItem = $transaksis->sum(function ($trx) {
            return $trx->detailTransaksis->sum('jumlah');
        });

        $pdf = Pdf::loadView('pdf.penjualan', compact('transaksis', 'totalPendapatan', 'totalTransaksi', 'totalItem', 'dari', 'sampai'));

        return $pdf->download('laporan-penjualan-' . $dari . '-sd-' . $sampai . '.pdf');
    }

    public function strukPdf(string $id)
    {
        $transaksi = Transaksi::with(['user', 'detailTransaksis.sparepart'])->findOrFail($id);
        $pdf = Pdf::loadView('pdf.struk', compact('transaksi'));
        return $pdf->download('struk-' . $transaksi->no_transaksi . '.pdf');
    }
}
