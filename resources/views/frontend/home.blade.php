@extends('layouts.main')

@section('title', 'Beranda')

@push('styles')
<style>
    .hero-section {
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1558981806-ec527fa84c39?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;
        color: white;
        padding: 120px 0;
        text-align: center;
        margin-top: -76px;
        padding-top: 150px;
    }
    
    .category-card {
        background: white;
        border-radius: 12px;
        padding: 30px 20px;
        text-align: center;
        text-decoration: none;
        color: var(--dark-gray);
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        display: block;
        transition: all 0.3s;
    }
    
    .category-card:hover {
        transform: translateY(-5px);
        background: var(--primary-red);
        color: white;
    }
    
    .category-icon {
        font-size: 40px;
        margin-bottom: 15px;
        color: var(--primary-red);
    }
    
    .category-card:hover .category-icon {
        color: white;
    }
</style>
@endpush

@section('content')

{{-- Hero Section --}}
<section class="hero-section mb-5">
    <div class="container">
        <h1 class="display-4 fw-bold mb-4">Suku Cadang Asli & Terpercaya</h1>
        <p class="lead mb-5 mx-auto" style="max-width: 700px;">Temukan berbagai macam sparepart motor berkualitas untuk semua merek. Harga bersaing, kualitas terjamin.</p>
        <a href="{{ route('katalog') }}" class="btn btn-primary btn-lg px-5 py-3 rounded-pill fw-bold">Lihat Katalog</a>
    </div>
</section>

{{-- Kategori Section --}}
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Kategori Sparepart</h2>
            <div class="mx-auto mt-2" style="width: 60px; height: 3px; background-color: var(--primary-red);"></div>
        </div>
        
        <div class="row g-4 justify-content-center">
            @forelse($kategoris as $kategori)
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('katalog', ['kategori_id' => $kategori->id]) }}" class="category-card">
                        <i class="bi {{ $kategori->icon ?? 'bi-gear' }} category-icon"></i>
                        <h6 class="fw-bold mb-0">{{ $kategori->nama_kategori }}</h6>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center text-muted">Belum ada kategori tersedia.</div>
            @endforelse
        </div>
    </div>
</section>

{{-- Produk Terbaru --}}
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold mb-1">Produk Terbaru</h2>
                <div style="width: 60px; height: 3px; background-color: var(--primary-red);"></div>
            </div>
            <a href="{{ route('katalog') }}" class="btn btn-outline-primary">Lihat Semua</a>
        </div>
        
        <div class="row g-4">
            @forelse($produkTerbaru as $produk)
                <div class="col-sm-6 col-md-4 col-lg-3">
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
                                <div class="text-muted small mb-2"><i class="bi bi-bicycle"></i> {{ $produk->merekMotor->nama_merek }}</div>
                                <h6 class="card-title fw-bold text-dark text-truncate">{{ $produk->nama_part }}</h6>
                                <div class="text-primary fw-bold fs-5 mt-3">Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center py-5 text-muted">
                    <i class="bi bi-box fs-1 d-block mb-3"></i>
                    Belum ada produk.
                </div>
            @endforelse
        </div>
    </div>
</section>

@endsection
