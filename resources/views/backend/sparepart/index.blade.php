@extends('backend.layouts.main')

@section('title', 'Manajemen Sparepart')
@section('page-title', 'Sparepart')

@section('content')
<div class="card table-card">
    <div class="card-header-custom">
        <h5 class="mb-0">Daftar Sparepart</h5>
        <a href="{{ route('backend.sparepart.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Sparepart
        </a>
    </div>
    <div class="card-body border-bottom p-3 bg-light">
        <form action="{{ route('backend.sparepart.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama atau kode part..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="kategori_id" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-secondary w-100"><i class="bi bi-search"></i> Filter</button>
            </div>
            @if(request()->hasAny(['search', 'kategori_id']))
            <div class="col-md-2">
                <a href="{{ route('backend.sparepart.index') }}" class="btn btn-sm btn-outline-secondary w-100">Reset</a>
            </div>
            @endif
        </form>
    </div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th class="ps-4">Kode</th>
                    <th>Nama Part & Kategori</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th class="pe-4 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($spareparts as $sparepart)
                    <tr>
                        <td class="ps-4 fw-semibold text-primary">{{ $sparepart->kode_part }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                @if($sparepart->gambar)
                                    <img src="{{ asset($sparepart->gambar) }}" alt="{{ $sparepart->nama_part }}" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                @else
                                    <div class="rounded me-2 bg-light d-flex align-items-center justify-content-center text-muted" style="width: 40px; height: 40px;">
                                        <i class="bi bi-image"></i>
                                    </div>
                                @endif
                                <div>
                                    <h6 class="mb-0 fw-semibold text-truncate" style="max-width: 250px;">{{ $sparepart->nama_part }}</h6>
                                    <small class="text-muted"><i class="bi {{ $sparepart->kategori->icon ?? 'bi-tag' }}"></i> {{ $sparepart->kategori->nama_kategori }} | <i class="bi bi-bicycle"></i> {{ $sparepart->merekMotor->nama_merek }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="fw-bold">Rp {{ number_format($sparepart->harga_jual, 0, ',', '.') }}</td>
                        <td>
                            @if($sparepart->stok <= $sparepart->stok_minimum)
                                <span class="badge bg-danger rounded-pill px-2">{{ $sparepart->stok }}</span>
                            @else
                                <span class="badge bg-success rounded-pill px-2">{{ $sparepart->stok }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-{{ $sparepart->status }} rounded-pill px-3">{{ ucfirst($sparepart->status) }}</span>
                        </td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('backend.sparepart.edit', $sparepart->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('backend.sparepart.destroy', $sparepart->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus sparepart ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data sparepart</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($spareparts->hasPages())
        <div class="card-footer bg-white border-top">
            {{ $spareparts->links() }}
        </div>
    @endif
</div>
@endsection
