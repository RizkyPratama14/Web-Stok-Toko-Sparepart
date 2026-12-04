@extends('backend.layouts.main')

@section('title', 'Data Transaksi')
@section('page-title', 'Transaksi Penjualan')

@section('content')
<div class="card table-card">
    <div class="card-header-custom">
        <h5 class="mb-0">Daftar Transaksi</h5>
        <a href="{{ route('backend.transaksi.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-cart-plus"></i> Buat Transaksi Baru
        </a>
    </div>
    <div class="card-body border-bottom p-3 bg-light">
        <form action="{{ route('backend.transaksi.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari No. Transaksi..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="tanggal_dari" class="form-control form-control-sm" value="{{ request('tanggal_dari') }}" title="Tanggal Dari">
            </div>
            <div class="col-md-2">
                <input type="date" name="tanggal_sampai" class="form-control form-control-sm" value="{{ request('tanggal_sampai') }}" title="Tanggal Sampai">
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-sm btn-secondary w-100"><i class="bi bi-search"></i></button>
            </div>
            @if(request()->hasAny(['search', 'status', 'tanggal_dari']))
            <div class="col-md-2">
                <a href="{{ route('backend.transaksi.index') }}" class="btn btn-sm btn-outline-secondary w-100">Reset</a>
            </div>
            @endif
        </form>
    </div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th class="ps-4">No. Transaksi</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Total Item</th>
                    <th>Grand Total</th>
                    <th>Status</th>
                    <th class="pe-4 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $trx)
                    <tr>
                        <td class="ps-4 fw-semibold text-primary">{{ $trx->no_transaksi }}</td>
                        <td>{{ \Carbon\Carbon::parse($trx->tanggal)->format('d M Y') }}</td>
                        <td>{{ optional($trx->user)->name ?? 'Sistem / Terhapus' }}</td>
                        <td>{{ $trx->detailTransaksis()->count() }} Item</td>
                        <td class="fw-bold">Rp {{ number_format($trx->grand_total, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge badge-{{ $trx->status }} rounded-pill px-3">{{ ucfirst($trx->status) }}</span>
                        </td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('backend.transaksi.show', $trx->id) }}" class="btn btn-sm btn-outline-primary" title="Detail">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                            @if($trx->status === 'selesai')
                                <form action="{{ route('backend.transaksi.destroy', $trx->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin membatalkan transaksi ini? Stok akan dikembalikan otomatis.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Batalkan">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data transaksi</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transaksis->hasPages())
        <div class="card-footer bg-white border-top">
            {{ $transaksis->links() }}
        </div>
    @endif
</div>
@endsection
