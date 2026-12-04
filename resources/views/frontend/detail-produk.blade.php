@extends('layouts.main')

@section('title', $sparepart->nama_part)

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('katalog') }}" class="text-decoration-none text-muted">Katalog</a></li>
            <li class="breadcrumb-item"><a href="{{ route('katalog', ['kategori_id' => $sparepart->kategori_id]) }}" class="text-decoration-none text-muted">{{ $sparepart->kategori->nama_kategori }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $sparepart->kode_part }}</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
        <div class="row g-0">
            <div class="col-md-5 bg-light d-flex align-items-center justify-content-center p-4">
                @if($sparepart->gambar)
                    <img src="{{ asset($sparepart->gambar) }}" class="img-fluid rounded" alt="{{ $sparepart->nama_part }}">
                @else
                    <i class="bi bi-image text-muted" style="font-size: 100px;"></i>
                @endif
            </div>
            <div class="col-md-7">
                <div class="card-body p-5">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-dark rounded-pill px-3 py-2"><i class="bi bi-bicycle"></i> {{ $sparepart->merekMotor->nama_merek }}</span>
                        <span class="text-muted small">Kode: {{ $sparepart->kode_part }}</span>
                    </div>
                    
                    <h1 class="fw-bold mb-3">{{ $sparepart->nama_part }}</h1>
                    
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <h2 class="text-primary fw-bold mb-0">Rp {{ number_format($sparepart->harga_jual, 0, ',', '.') }}</h2>
                        <span class="badge {{ $sparepart->stok > 0 ? 'bg-success' : 'bg-danger' }} rounded-pill px-3 py-2">
                            {{ $sparepart->stok > 0 ? 'Stok Tersedia: '.$sparepart->stok : 'Stok Habis' }}
                        </span>
                    </div>
                    
                    <hr>
                    
                    <h5 class="fw-bold mt-4 mb-3">Deskripsi Produk</h5>
                    <p class="text-muted" style="line-height: 1.8;">
                        {{ $sparepart->deskripsi ?: 'Tidak ada deskripsi untuk produk ini.' }}
                    </p>

                    <div class="row mt-4">
                        <div class="col-sm-6 mb-3">
                            <div class="text-muted small">Kategori</div>
                            <div class="fw-bold"><i class="bi {{ $sparepart->kategori->icon ?? 'bi-tag' }} text-primary"></i> {{ $sparepart->kategori->nama_kategori }}</div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="text-muted small">Supplier Asli</div>
                            <div class="fw-bold"><i class="bi bi-shield-check text-success"></i> {{ $sparepart->supplier->nama_supplier }}</div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <a href="https://wa.me/6283182403001?text=Halo%20Tama%20Tech%20Parts,%20saya%20tertarik%20dengan%20produk%20{{ $sparepart->nama_part }}%20(Kode:%20{{ $sparepart->kode_part }})" target="_blank" class="btn btn-success btn-lg px-4 rounded-pill">
                            <i class="bi bi-whatsapp me-2"></i> Beli via WhatsApp
                        </a>
                        <a href="{{ route('katalog') }}" class="btn btn-outline-secondary btn-lg px-4 rounded-pill ms-2">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($related->count() > 0)
    <div class="mt-5 pt-4 border-top">
        <h4 class="fw-bold mb-4">Produk Terkait</h4>
        <div class="row g-4">
            @foreach($related as $produk)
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
                                <div class="text-primary fw-bold mt-2">Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
