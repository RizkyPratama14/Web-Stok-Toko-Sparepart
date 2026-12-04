<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TAMA TECH PARTS - Toko Sparepart Motor Terbaik')</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary-red: #E63946;
            --dark-red: #D62828;
            --black: #111111;
            --dark-gray: #333333;
            --light-bg: #F8F9FA;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-bg);
            color: var(--dark-gray);
            padding-top: 76px; /* Space for fixed navbar */
        }

        /* ── Navbar ── */
        .navbar {
            background-color: var(--black);
            padding: 15px 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            color: #fff !important;
            font-weight: 800;
            letter-spacing: 1px;
            font-size: 24px;
        }

        .navbar-brand span {
            color: var(--primary-red);
        }

        .nav-link {
            color: rgba(255,255,255,0.8) !important;
            font-weight: 500;
            padding: 8px 16px !important;
            transition: all 0.3s;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--primary-red) !important;
        }

        .btn-login {
            background-color: var(--primary-red);
            color: white !important;
            border-radius: 4px;
            padding: 8px 24px !important;
            font-weight: 600;
        }

        .btn-login:hover {
            background-color: var(--dark-red);
        }

        /* ── Footer ── */
        footer {
            background-color: var(--black);
            color: rgba(255,255,255,0.7);
            padding: 60px 0 30px;
            margin-top: 80px;
        }

        footer h5 {
            color: #fff;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .footer-link {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
            transition: color 0.3s;
        }

        .footer-link:hover {
            color: var(--primary-red);
        }

        .btn-primary { background-color: var(--primary-red); border-color: var(--primary-red); }
        .btn-primary:hover { background-color: var(--dark-red); border-color: var(--dark-red); }
        .btn-outline-primary { color: var(--primary-red); border-color: var(--primary-red); }
        .btn-outline-primary:hover { background-color: var(--primary-red); border-color: var(--primary-red); color: #fff; }
        
        .text-primary { color: var(--primary-red) !important; }
        
        /* ── Cards ── */
        .product-card {
            background: #fff;
            border-radius: 8px;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
            overflow: hidden;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .product-img-wrapper {
            height: 200px;
            background: #f1f1f1;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .product-img {
            max-height: 100%;
            max-width: 100%;
            object-fit: cover;
        }

        .badge-kategori {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--primary-red);
            color: white;
            padding: 5px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
    </style>
    @stack('styles')
</head>
<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                TAMA<span>TECH</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list text-white fs-2"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('katalog.*') ? 'active' : '' }}" href="{{ route('katalog') }}">Katalog Produk</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'staf')
                                    <li><a class="dropdown-item" href="{{ route('backend.dashboard') }}">Dashboard Admin</a></li>
                                @else
                                    <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard Akun</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link btn-login" href="{{ route('login') }}">LOGIN</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer>
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4">
                    <h3 class="text-white fw-bold mb-3">TAMA<span class="text-primary">TECH</span></h3>
                    <p>Distributor sparepart motor terpercaya dengan kualitas original dan pelayanan terbaik. Kami menyediakan berbagai kebutuhan suku cadang untuk berbagai merek motor.</p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="text-white fs-4"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white fs-4"><i class="bi bi-instagram"></i></a>
                        <a href="https://wa.me/6283182403001" target="_blank" class="text-white fs-4"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 offset-lg-2">
                    <h5>Menu</h5>
                    <a href="{{ route('home') }}" class="footer-link">Home</a>
                    <a href="{{ route('katalog') }}" class="footer-link">Katalog</a>
                    <a href="#" class="footer-link">Tentang Kami</a>
                    <a href="#" class="footer-link">Kontak</a>
                </div>
                <div class="col-lg-4">
                    <h5>Kontak Kami</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex gap-3">
                            <i class="bi bi-geo-alt-fill text-primary fs-5"></i>
                            <span>Jl. By Pass KM 21, Kota Padang</span>
                        </li>
                        <li class="mb-3 d-flex gap-3">
                            <i class="bi bi-telephone-fill text-primary fs-5"></i>
                            <span>+62 831 8240 3001</span>
                        </li>
                        <li class="mb-3 d-flex gap-3">
                            <i class="bi bi-envelope-fill text-primary fs-5"></i>
                            <span>info@tamatech.com</span>
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary mt-5 mb-4">
            <div class="text-center">
                <small>&copy; {{ date('Y') }} TAMA TECH PARTS. All Rights Reserved.</small>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
