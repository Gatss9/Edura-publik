<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kursus Saya | EDURA</title>

    <!-- Bootstrap & Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>

<body style="font-family: 'Poppins', sans-serif;">

    {{-- Navbar Murid --}}
    <nav class="navbar navbar-expand-lg bg-white shadow-sm py-3 fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold text-orange fs-4" href="{{ route('dashboard.murid') }}">
                <img src="{{ asset('assets/img/icon.png') }}" alt="Logo EDURA" class="me-2" style="height: 40px;">
                EDURA
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link mx-2" href="{{ route('dashboard.murid') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active mx-2 text-orange fw-semibold" href="{{ route('murid.kursus') }}">Kursus</a></li>
                </ul>

                <div class="d-flex ms-lg-3 mt-3 mt-lg-0">
                    {{-- Logout --}}
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-danger px-4"><i class="bi bi-box-arrow-right"></i> Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    {{-- Header --}}
    <section class="py-5 mt-5 text-center bg-light-orange">
        <div class="container">
            <h1 class="fw-bold text-orange mb-3" data-aos="fade-up">
                Daftar Kursus untuk Kamu
            </h1>
            <p class="lead text-muted w-75 mx-auto" data-aos="fade-up" data-aos-delay="150">
                Akses semua kursus gratis dan mulai perjalanan belajarmu bersama EDURA.
            </p>

            {{-- Search --}}
            <div class="d-flex justify-content-center mt-4" data-aos="zoom-in" data-aos-delay="300">
                <form action="{{ route('murid.kursus') }}" method="GET" class="input-group w-50 shadow-sm">
                    <input type="text" name="search" class="form-control p-3" placeholder="Cari kursus..."
                           value="{{ request('search') }}">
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
            <h3 class="fw-bold text-center mb-5 text-orange">Kursus Tersedia</h3>

            <div class="row g-4">
                @forelse ($kursus as $item)
                    <div class="col-md-4 col-lg-3" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 120 }}">
                        <div class="card course-card h-100 shadow-sm">
                            <img src="{{ asset('assets/img/' . $item[1]) }}" class="card-img-top" alt="{{ $item[0] }}">
                            <div class="card-body text-center">
                                <h5 class="fw-bold">{{ $item[0] }}</h5>
                                <p class="text-muted small">{{ $item[2] }}</p>
                                <a href="#" class="btn btn-orange mt-2 px-4">Mulai Belajar</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <h5 class="text-muted">Tidak ada kursus ditemukan untuk kata kunci "<strong>{{ request('search') }}</strong>"</h5>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-center mt-5">
                {{ $kursus->links() }}
            </div>

        </div>
    </section>

    {{-- Footer --}}
    <footer class="footer-modern mt-5">
        <div class="container text-center">
            <p class="text-muted">© 2025 EDURA. Semua Hak Dilindungi.</p>
        </div>
    </footer>

    {{-- Script --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 1000, once: true, offset: 120 });</script>

</body>
</html>