@extends('backend.layouts.main')

@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')

@section('content')
<div class="card table-card mb-4">
    <div class="card-header-custom">
        <h5 class="mb-0">Filter Laporan Penjualan</h5>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('backend.report.penjualan') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tanggal Dari</label>
                <input type="date" name="dari" class="form-control" value="{{ $dari }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tanggal Sampai</label>
                <input type="date" name="sampai" class="form-control" value="{{ $sampai }}" required>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary bg-primary w-100">
                    <i class="bi bi-filter"></i> Terapkan Filter
                </button>
                <a href="{{ route('backend.report.penjualan.pdf', ['dari' => $dari, 'sampai' => $sampai]) }}" class="btn btn-danger w-100" target="_blank">
                    <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
                </a>
            </div>
        </form>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card border-primary" style="border-left-width: 4px !important;">
            <div class="text-muted small fw-semibold mb-1">Total Transaksi Selesai</div>
            <h3 class="fw-bold text-dark mb-0">{{ $totalTransaksi }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card border-success" style="border-left-width: 4px !important;">
            <div class="text-muted small fw-semibold mb-1">Total Item Terjual</div>
            <h3 class="fw-bold text-dark mb-0">{{ $totalItem }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card border-info" style="border-left-width: 4px !important;">
            <div class="text-muted small fw-semibold mb-1">Total Pendapatan</div>
            <h3 class="fw-bold text-dark mb-0 text-truncate">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
        </div>
    </div>
</div>

<div class="card table-card">
    <div class="card-header-custom">
        <h5 class="mb-0">Data Transaksi ({{ \Carbon\Carbon::parse($dari)->format('d M Y') }} - {{ \Carbon\Carbon::parse($sampai)->format('d M Y') }})</h5>
    </div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th class="ps-4">No. Transaksi</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Item</th>
                    <th class="pe-4 text-end">Grand Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $trx)
                    <tr>
                        <td class="ps-4 fw-semibold text-primary">{{ $trx->no_transaksi }}</td>
                        <td>{{ \Carbon\Carbon::parse($trx->tanggal)->format('d M Y') }}</td>
                        <td>{{ $trx->user->name }}</td>
                        <td>{{ $trx->detailTransaksis->sum('jumlah') }}</td>
                        <td class="pe-4 text-end fw-bold">Rp {{ number_format($trx->grand_total, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                            Tidak ada data penjualan pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot class="bg-light">
                <tr>
                    <td colspan="4" class="text-end fw-bold ps-4">TOTAL PENDAPATAN</td>
                    <td class="pe-4 text-end fw-bold fs-5 text-primary">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
