@extends('backend.layouts.main')

@section('title', 'Manajemen Stok')
@section('page-title', 'Manajemen Stok Produk')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card table-card">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Update Stok Cepat</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('backend.stok.tambah') }}" method="POST">
                    @csrf
                    <div class="row align-items-end g-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Pilih Sparepart</label>
                            <select name="sparepart_id" class="form-select select2" required>
                                <option value="">-- Cari dan Pilih Sparepart --</option>
                                @foreach($spareparts as $part)
                                    <option value="{{ $part->id }}">{{ $part->kode_part }} - {{ $part->nama_part }} (Sisa Stok: {{ $part->stok }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Jenis</label>
                            <select name="jenis" class="form-select" required>
                                <option value="masuk">Masuk (Tambah)</option>
                                <option value="keluar">Keluar (Kurangi)</option>
                                <option value="penyesuaian">Penyesuaian (Ganti)</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Jumlah</label>
                            <input type="number" name="jumlah" class="form-control" min="1" required placeholder="Jmlh">
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-save me-1"></i> Update Stok</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card table-card">
    <div class="card-header-custom d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Peringatan Stok (Stok Kritis)</h5>
        <a href="{{ route('backend.stok.log') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-journal-text"></i> Lihat Riwayat/Log Stok
        </a>
    </div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th class="ps-4">Kode Part</th>
                    <th>Nama Sparepart</th>
                    <th>Sisa Stok Saat Ini</th>
                    <th>Minimal Stok</th>
                    <th class="pe-4">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stokKritis as $item)
                    <tr>
                        <td class="ps-4 fw-semibold text-primary">{{ $item->kode_part }}</td>
                        <td>{{ $item->nama_part }}</td>
                        <td>
                            <span class="badge bg-danger rounded-pill fs-6 px-3 py-2">{{ $item->stok }}</span>
                        </td>
                        <td>{{ $item->stok_minimum }}</td>
                        <td class="pe-4">
                            @if($item->stok == 0)
                                <span class="text-danger fw-bold"><i class="bi bi-exclamation-triangle-fill"></i> Habis Total</span>
                            @else
                                <span class="text-warning fw-bold"><i class="bi bi-exclamation-triangle-fill"></i> Hampir Habis</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="bi bi-check-circle text-success fs-1 d-block mb-3"></i>
                            Stok aman. Tidak ada peringatan stok kritis.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
