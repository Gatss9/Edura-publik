<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | EDURA</title>

    {{-- Bootstrap & Fonts --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    @stack('styles')
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg fixed-top bg-white shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold text-orange fs-4" href="{{ route('beranda') }}">
                <img src="{{ asset('assets/img/icon.png') }}" alt="Logo EDURA" class="me-2" style="height:40px;width:40px;">
                EDURA
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link mx-2 {{ request()->routeIs('beranda') ? 'active-orange' : '' }}" 
                        href="{{ route('beranda') }}">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link mx-2 {{ request()->routeIs('katalog') ? 'active-orange' : '' }}" 
                        href="{{ route('katalog') }}">Kursus</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link mx-2 {{ request()->routeIs('tentang') ? 'active-orange' : '' }}" 
                        href="{{ route('tentang') }}">Tentang</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link mx-2 {{ request()->routeIs('kontak') ? 'active-orange' : '' }}" 
                        href="{{ route('kontak') }}">Kontak</a>
                    </li>
                </ul>

                {{-- AUTH BUTTONS --}}
                <div class="d-flex ms-lg-3 mt-3 mt-lg-0">

                    @guest
                        <a href="{{ route('login.form') }}" 
                           class="btn btn-outline-orange me-2 px-4">Login</a>

                        <a href="{{ route('register.form') }}" 
                           class="btn btn-orange px-4">Register</a>
                    @endguest

                    @auth
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="btn btn-danger px-4">Logout</button>
                        </form>
                    @endauth

                </div>
            </div>
        </div>
    </nav>

    {{-- PAGE CONTENT --}}
    <div class="pt-5 mt-4">
        @yield('content')
    </div>

    {{-- FOOTER GLOBAL --}}
    <footer class="footer-modern mt-5">
        <div class="container">
            <div class="row gy-4">
                <div class="col-md-3">
                    <h4>EDURA</h4>
                    <p>Platform belajar online interaktif dengan berbagai kursus menarik dan mentor berpengalaman.</p>
                    <div class="d-flex gap-3 mt-3">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

                <div class="col-md-3">
                    <h5>Eksplor</h5>
                    <a href="{{ route('katalog') }}" class="footer-link">Katalog Kursus</a><br>
                    <a href="#testimoni" class="footer-link">Testimoni</a><br>
                    <a href="#blog" class="footer-link">Blog Edukasi</a><br>
                    <a href="#bantuan" class="footer-link">Pusat Bantuan</a>
                </div>

                <div class="col-md-3">
                    <h5>Layanan</h5>
                    <a href="#" class="footer-link">Jadi Tutor</a><br>
                    <a href="#" class="footer-link">Bantuan Teknis</a><br>
                    <a href="#" class="footer-link">Kebijakan Privasi</a><br>
                    <a href="#" class="footer-link">Syarat & Ketentuan</a>
                </div>

                <div class="col-md-3">
                    <h5>Kontak</h5>
                    <p><i class="bi bi-geo-alt me-2"></i>Jl. Dr. Wahidin Sudirohusodo No.5-25, Yogyakarta</p>
                    <p><i class="bi bi-telephone me-2"></i>+62 812 3456 7890</p>
                    <p><i class="bi bi-envelope me-2"></i>info@edura.com</p>
                </div>
            </div>

            <hr class="border-orange">
            <div class="text-center copyright">
                © 2025 EDURA. All rights reserved.
            </div>
        </div>
    </footer>

    {{-- Script --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 1000, once: true, offset: 120 });</script>

    @stack('scripts')
</body>
</html>