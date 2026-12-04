@extends('backend.layouts.main')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card table-card mb-4">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Detail Transaksi #{{ $transaksi->no_transaksi }}</h5>
                <span class="badge badge-{{ $transaksi->status }} rounded-pill px-3">{{ ucfirst($transaksi->status) }}</span>
            </div>
            <div class="card-body p-4">
                <div class="row mb-4">
                    <div class="col-sm-6">
                        <div class="text-muted small mb-1">Tanggal Transaksi</div>
                        <div class="fw-semibold">{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d M Y') }}</div>
                    </div>
                    <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                        <div class="text-muted small mb-1">Kasir</div>
                        <div class="fw-semibold"><i class="bi bi-person-circle"></i> {{ optional($transaksi->user)->name ?? 'Sistem / Terhapus' }}</div>
                    </div>
                </div>

                <div class="table-responsive mb-4">
                    <table class="table table-bordered mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>No</th>
                                <th>Item Produk</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksi->detailTransaksis as $detail)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $detail->sparepart->nama_part }}</div>
                                    <small class="text-muted">{{ $detail->sparepart->kode_part }}</small>
                                </td>
                                <td class="text-center">{{ $detail->jumlah }}</td>
                                <td class="text-end">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                <td class="text-end fw-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-light">
                            <tr>
                                <td colspan="4" class="text-end fw-semibold">Total Harga</td>
                                <td class="text-end fw-bold">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                            </tr>
                            @if($transaksi->diskon > 0)
                            <tr>
                                <td colspan="4" class="text-end fw-semibold text-danger">Diskon</td>
                                <td class="text-end fw-bold text-danger">- Rp {{ number_format($transaksi->diskon, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                            <tr>
                                <td colspan="4" class="text-end fw-bold fs-5 text-primary">GRAND TOTAL</td>
                                <td class="text-end fw-bold fs-5 text-primary">Rp {{ number_format($transaksi->grand_total, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="row bg-light rounded p-3 mb-4 g-3">
                    <div class="col-sm-6">
                        <div class="text-muted small mb-1">Metode Pembayaran</div>
                        <div class="fw-semibold text-uppercase"><i class="bi bi-wallet2 me-1"></i> {{ $transaksi->metode_bayar }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small mb-1">Catatan Tambahan</div>
                        <div>{{ $transaksi->catatan ?: '-' }}</div>
                    </div>
                </div>

                <div class="d-flex gap-2 justify-content-between border-top pt-4">
                    <a href="{{ route('backend.transaksi.index') }}" class="btn btn-light border px-4">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    
                    <div>
                        @if($transaksi->status === 'selesai')
                            <a href="{{ route('backend.report.struk', $transaksi->id) }}" class="btn btn-primary px-4" target="_blank">
                                <i class="bi bi-printer"></i> Cetak Struk (PDF)
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
