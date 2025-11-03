<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Kursus | EDURA</title>

    {{-- Bootstrap & Fonts --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>

<body>
    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg bg-white shadow-sm py-3 fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold text-orange fs-4" href="/">
                <img src="{{ asset('assets/img/icon.png') }}" alt="Logo EDURA" class="me-2">
                EDURA
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link mx-2" href="/">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link active mx-2" href="/katalog">Kursus</a></li>
                    <li class="nav-item"><a class="nav-link mx-2" href="/tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link mx-2" href="/kontak">Kontak</a></li>
                </ul>
                <div class="d-flex ms-lg-3 mt-3 mt-lg-0">
                    <a href="/login" class="btn btn-outline-orange me-2 px-4">Login</a>
                    <a href="/register" class="btn btn-orange px-4">Register</a>
                </div>
            </div>
        </div>
    </nav>

    {{-- Header Section --}}
    <section class="py-5 text-center mt-5" data-aos="fade-up">
        <div class="container">
            <h1 class="fw-bold display-5 text-dark mb-3" data-aos="fade-down">Mulai Perjalanan Belajarmu</h1>
            <p class="lead text-muted mb-4" data-aos="fade-up" data-aos-delay="150">
                Temukan ribuan kursus gratis dari para ahli di bidangnya. Belajar kapan saja, di mana saja.
            </p>

            <div class="d-flex justify-content-center" data-aos="zoom-in" data-aos-delay="300">
                <form action="{{ route('katalog') }}" method="GET" class="input-group w-50 shadow-sm">
                    <input type="text" name="search" class="form-control p-3" placeholder="Cari kursus..." value="{{ request('search') }}">
                    <button class="btn btn-orange px-4" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- Katalog Kursus --}}
    <section class="py-5">
        <div class="container">
            <h2 class="fw-bold text-center mb-5 text-orange">Daftar Kursus Tersedia</h2>
            <div class="row g-4">
                @foreach ($kursus as $item)
                <div class="col-md-4 col-lg-3" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="card course-card h-100">
                        <img src="{{ asset('assets/img/' . $item[1]) }}" class="card-img-top" alt="{{ $item[0] }}">
                        <div class="card-body text-center">
                            <h5 class="fw-bold">{{ $item[0] }}</h5>
                            <p class="text-muted small">{{ $item[2] }}</p>
                            <a href="#" class="btn btn-orange mt-2 px-4">Lihat Detail</a>
                        </div>
                    </div>
                </div>
                @endforeach

                @if ($kursus->isEmpty())
                    <div class="text-center py-5">
                        <h5 class="text-muted">Kursus tidak ditemukan untuk kata kunci "{{ request('search') }}"</h5>
                    </div>
                @endif
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-center mt-5">
                {{ $kursus->links() }}
            </div>
        </div>
    </section>

    {{-- Footer --}}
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
                    <a href="/katalog" class="footer-link">Katalog Kursus</a><br>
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
    <script>
        AOS.init({ duration: 1000, once: true, offset: 120 });
    </script>
</body>
</html>