@extends('layouts.main')

@section('title', 'Katalog Sparepart')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Katalog Sparepart</h2>
            <div style="width: 60px; height: 3px; background-color: var(--primary-red);" class="mb-4"></div>
        </div>
    </div>

    <div class="row">
        {{-- Sidebar Filter --}}
        <div class="col-lg-3 mb-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <h5 class="fw-bold border-bottom pb-3 mb-3">Filter Pencarian</h5>
                    
                    <form action="{{ route('katalog') }}" method="GET">
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Cari Nama/Kode</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                                <input type="text" name="search" class="form-control" placeholder="Kata kunci..." value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Kategori</label>
                            <select name="kategori_id" class="form-select">
                                <option value="">Semua Kategori</option>
                                @foreach($kategoris as $kat)
                                    <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                                        {{ $kat->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold">Merek Motor</label>
                            <select name="merek_motor_id" class="form-select">
                                <option value="">Semua Merek</option>
                                @foreach($mereks as $merek)
                                    <option value="{{ $merek->id }}" {{ request('merek_motor_id') == $merek->id ? 'selected' : '' }}>
                                        {{ $merek->nama_merek }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-2">Terapkan Filter</button>
                        @if(request()->hasAny(['search', 'kategori_id', 'merek_motor_id']))
                            <a href="{{ route('katalog') }}" class="btn btn-light w-100 border">Reset</a>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        {{-- Product Grid --}}
        <div class="col-lg-9">
            <div class="row g-4">
                @forelse($spareparts as $produk)
                    <div class="col-md-6 col-lg-4">
                        <a href="{{ route('katalog.show', $produk->id) }}" class="text-decoration-none">
                            <div class="card product-card">
                                <span class="badge-kategori">{{ $produk->kategori->nama_kategori }}</span>
                                <div class="product-img-wrapper">
                                    @if($produk->gambar)
                                        <img src="{{ asset($produk->gambar) }}" class="product-img" alt="{{ $produk->nama_part }}">
                                    @else
                                        <i class="bi bi-image text-muted" style="font-size: 60px;"></i>
                                    @endif
                                </div>
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="text-muted small"><i class="bi bi-bicycle"></i> {{ $produk->merekMotor->nama_merek }}</div>
                                        <span class="badge {{ $produk->stok > 0 ? 'bg-success' : 'bg-danger' }} rounded-pill">
                                            {{ $produk->stok > 0 ? 'Stok: '.$produk->stok : 'Habis' }}
                                        </span>
                                    </div>
                                    <h6 class="card-title fw-bold text-dark text-truncate">{{ $produk->nama_part }}</h6>
                                    <div class="text-primary fw-bold fs-5 mt-3">Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}</div>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="p-5 bg-white rounded-3 shadow-sm">
                            <i class="bi bi-search fs-1 text-muted d-block mb-3"></i>
                            <h5>Produk tidak ditemukan</h5>
                            <p class="text-muted">Coba ubah kata kunci atau filter pencarian Anda.</p>
                            <a href="{{ route('katalog') }}" class="btn btn-outline-primary mt-2">Reset Filter</a>
                        </div>
                    </div>
                @endforelse
            </div>
            
            <div class="d-flex justify-content-center mt-5">
                {{ $spareparts->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
