@extends('layouts.main')

@section('title', 'Dashboard Akun Saya')

@section('content')
<div class="bg-light py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h3 class="fw-bold">Dashboard Akun Saya</h3>
                <div style="width: 60px; height: 3px; background-color: var(--primary-red);" class="mb-4"></div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Sidebar Profil -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 text-center overflow-hidden h-100">
                    <div class="bg-dark p-4 position-relative">
                        <div class="position-absolute" style="top: -50px; right: -50px; width: 150px; height: 150px; background: rgba(220, 38, 38, 0.2); border-radius: 50%;"></div>
                        <i class="bi bi-person-circle text-white mb-3" style="font-size: 80px; position: relative; z-index: 1;"></i>
                    </div>
                    <div class="card-body p-4 pt-4 mt-n3">
                        <h4 class="fw-bold mb-1">{{ auth()->user()->name }}</h4>
                        <p class="text-muted mb-4">{{ auth()->user()->email }}</p>
                        
                        <div class="d-flex justify-content-center gap-2 mb-4">
                            <span class="badge bg-primary rounded-pill px-3 py-2"><i class="bi bi-star-fill text-warning me-1"></i> Member Setia</span>
                        </div>

                        <ul class="list-group list-group-flush text-start mb-4">
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <span class="text-muted">Status Akun</span>
                                <span class="fw-semibold text-success"><i class="bi bi-check-circle-fill me-1"></i> Aktif</span>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <span class="text-muted">Bergabung Sejak</span>
                                <span class="fw-semibold">{{ \Carbon\Carbon::parse(auth()->user()->created_at)->format('d M Y') }}</span>
                            </li>
                        </ul>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger w-100 rounded-pill fw-semibold">
                                <i class="bi bi-box-arrow-right me-2"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Area Konten -->
            <div class="col-lg-8">
                <!-- Banner Promo -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-primary text-white position-relative">
                    <div class="position-absolute" style="right: -20px; top: -20px; opacity: 0.1; font-size: 150px;">
                        <i class="bi bi-percent"></i>
                    </div>
                    <div class="card-body p-4 p-md-5 position-relative z-index-1">
                        <h4 class="fw-bold mb-2">Halo, {{ auth()->user()->name }}!</h4>
                        <p class="mb-4 text-white-50">Selamat datang di dashboard pelanggan TAMA TECH PARTS. Dapatkan penawaran menarik khusus untuk Anda hari ini.</p>
                        <a href="{{ route('katalog') }}" class="btn btn-light text-primary rounded-pill px-4 fw-bold shadow-sm">
                            Mulai Belanja <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Menu Cepat -->
                <h5 class="fw-bold mb-3">Menu Cepat</h5>
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <a href="{{ route('katalog') }}" class="text-decoration-none">
                            <div class="card border-0 shadow-sm rounded-4 h-100 p-4 custom-hover-card transition-all">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary me-3">
                                        <i class="bi bi-cart3 fs-3"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1 text-dark">Katalog Produk</h6>
                                        <small class="text-muted">Jelajahi sparepart terbaru</small>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="#" class="text-decoration-none" onclick="alert('Fitur riwayat transaksi pelanggan sedang dalam pengembangan.'); return false;">
                            <div class="card border-0 shadow-sm rounded-4 h-100 p-4 custom-hover-card transition-all">
                                <div class="d-flex align-items-center">
                                    <div class="bg-success bg-opacity-10 p-3 rounded-circle text-success me-3">
                                        <i class="bi bi-clock-history fs-3"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1 text-dark">Riwayat Belanja</h6>
                                        <small class="text-muted">Cek transaksi sebelumnya</small>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Info Pelanggan -->
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Informasi Penting</h5>
                        
                        <div class="d-flex mb-3 align-items-start">
                            <i class="bi bi-info-circle-fill text-primary fs-4 me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Pusat Bantuan</h6>
                                <p class="text-muted small mb-0">Jika Anda mengalami kendala atau pertanyaan seputar produk, silakan hubungi layanan pelanggan kami melalui WhatsApp di <a href="#" class="text-decoration-none fw-semibold">0812-7088-3651</a>.</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <i class="bi bi-shield-check text-success fs-4 me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Jaminan Keaslian</h6>
                                <p class="text-muted small mb-0">TAMA TECH PARTS menjamin semua produk yang dijual adalah 100% original dan berkualitas tinggi langsung dari distributor resmi.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
        border-color: var(--primary-red) !important;
    }
    .transition-all {
        transition: all 0.3s ease;
    }
</style>
@endsection
