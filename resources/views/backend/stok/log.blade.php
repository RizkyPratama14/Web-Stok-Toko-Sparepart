@extends('backend.layouts.main')

@section('title', 'Log Stok')
@section('page-title', 'Riwayat Pergerakan Stok')

@section('content')
<div class="card table-card">
    <div class="card-header-custom d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Log Stok</h5>
        <a href="{{ route('backend.stok.index') }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-arrow-left"></i> Kembali ke Manajemen Stok
        </a>
    </div>
    
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th class="ps-4">Waktu</th>
                    <th>Sparepart</th>
                    <th>Tipe Log</th>
                    <th class="text-center">Perubahan</th>
                    <th class="text-center">Stok Sesudah</th>
                    <th>Pengguna</th>
                    <th class="pe-4">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td class="ps-4">{{ \Carbon\Carbon::parse($log->created_at)->format('d M Y H:i') }}</td>
                        <td>
                            <div class="fw-semibold">{{ $log->sparepart->nama_part }}</div>
                            <small class="text-muted">{{ $log->sparepart->kode_part }}</small>
                        </td>
                        <td>
                            @if($log->tipe === 'masuk')
                                <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3">Masuk</span>
                            @elseif($log->tipe === 'keluar')
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill px-3">Keluar</span>
                            @else
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning rounded-pill px-3">Penyesuaian</span>
                            @endif
                        </td>
                        <td class="text-center fw-bold fs-6">
                            @if($log->tipe === 'masuk')
                                <span class="text-success">+{{ $log->jumlah }}</span>
                            @elseif($log->tipe === 'keluar')
                                <span class="text-danger">-{{ $log->jumlah }}</span>
                            @else
                                <span class="text-warning">{{ $log->jumlah }}</span>
                            @endif
                        </td>
                        <td class="text-center">{{ $log->stok_sesudah }}</td>
                        <td>{{ $log->user->name ?? 'Sistem' }}</td>
                        <td class="pe-4 text-muted small">{{ $log->keterangan }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada catatan log stok</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
        <div class="card-footer bg-white border-top">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
