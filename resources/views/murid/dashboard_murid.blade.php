<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa | EDURA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>

<body class="bg-light-orange">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg bg-white shadow-sm py-3 fixed-top">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center fw-bold text-orange fs-4"
               href="{{ route('dashboard.murid') }}">
                <img src="{{ asset('assets/img/icon.png') }}"
                     class="me-2" style="height: 40px;">
                EDURA
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link active mx-2 text-orange fw-semibold"
                           href="{{ route('dashboard.murid') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link mx-2" href="{{ route('murid.kursus') }}">Kursus</a>
                    </li>
                </ul>

                <div class="d-flex ms-lg-3 mt-3 mt-lg-0">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-danger px-4">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </nav>

    {{-- Content --}}
    <div class="container py-5" style="margin-top: 95px;">

        {{-- Header --}}
        <div class="d-flex align-items-center mb-4">
            <img src="{{ asset('assets/img/user.png') }}"
                 class="rounded-circle me-3 border border-3 border-orange"
                 style="width: 90px; height: 90px; object-fit: cover;">

            <div>
                <h3 class="fw-bold text-dark mb-1">Halo, {{ Auth::user()->name }} 👋</h3>
                <p class="text-muted mb-0">Selamat datang kembali! Lanjutkan perjalanan belajarmu hari ini.</p>
            </div>
        </div>

        {{-- Statistik Ringkas --}}
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card shadow-sm p-4 rounded-4 h-100">
                    <h6 class="text-uppercase text-muted small">Kursus Aktif</h6>
                    <h3 class="fw-bold">2</h3>
                    <p class="text-muted small mb-0">Kursus yang sedang kamu ikuti</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm p-4 rounded-4 h-100">
                    <h6 class="text-uppercase text-muted small">Kursus Selesai</h6>
                    <h3 class="fw-bold">1</h3>
                    <p class="text-muted small mb-0">Kursus yang sudah kamu selesaikan</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm p-4 rounded-4 h-100">
                    <h6 class="text-uppercase text-muted small">Komentar</h6>
                    <h3 class="fw-bold">12</h3>
                    <p class="text-muted small mb-0">Diskusi pada materi yang kamu ikuti</p>
                </div>
            </div>
        </div>

        {{-- Kursus Saya --}}
        <section class="mb-5">
            <h3 class="fw-bold mb-3 text-orange">Kursus Saya</h3>

            <div class="row g-4">

                {{-- Kursus 1 --}}
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm p-4 h-100 rounded-4">
                        <h5 class="fw-bold">Dasar Pemrograman Python</h5>
                        <p class="small text-muted">Tutor: Budi Santoso</p>

                        <div class="progress mb-3" style="height: 10px;">
                            <div class="progress-bar bg-orange" role="progressbar"
                                style="width: 60%"> </div>
                        </div>

                        <p class="small text-muted mb-3">Progress: 60%</p>

                        <a href="#" class="btn btn-orange w-100">Lanjutkan Belajar</a>
                    </div>
                </div>

                {{-- Kursus 2 --}}
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm p-4 h-100 rounded-4">
                        <h5 class="fw-bold">Desain UI/UX dengan Figma</h5>
                        <p class="small text-muted">Tutor: Maya Sari</p>

                        <div class="progress mb-3" style="height: 10px;">
                            <div class="progress-bar" role="progressbar" style="width: 10%"></div>
                        </div>

                        <p class="small text-muted mb-3">Progress: 10%</p>

                        <a href="#" class="btn btn-outline-orange w-100">Mulai Belajar</a>
                    </div>
                </div>

                {{-- Komentar Saya --}}
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm p-4 h-100 rounded-4">
                        <h5 class="fw-bold">Komentar Saya</h5>
                        <p class="small text-muted">Lihat riwayat pertanyaan dan diskusi kamu.</p>

                        <a href="#" class="btn btn-info w-100 text-white">Lihat Komentar</a>
                    </div>
                </div>

            </div>
        </section>

        {{-- Rekomendasi Kursus --}}
        <section class="mb-5">
            <h3 class="fw-bold mb-3 text-orange">Rekomendasi untuk Kamu</h3>

            <div class="row g-4">

                <div class="col-md-4 col-lg-3">
                    <div class="card shadow-sm h-100">
                        <img src="{{ asset('assets/img/digital.png') }}" class="card-img-top">
                        <div class="card-body text-center">
                            <h6 class="fw-bold">Digital Marketing</h6>
                            <p class="small text-muted">Strategi pemasaran digital modern.</p>
                            <a href="#" class="btn btn-orange px-4">Lihat</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-lg-3">
                    <div class="card shadow-sm h-100">
                        <img src="{{ asset('assets/img/uiux.png') }}" class="card-img-top">
                        <div class="card-body text-center">
                            <h6 class="fw-bold">UI/UX Design</h6>
                            <p class="small text-muted">Belajar desain antarmuka modern.</p>
                            <a href="#" class="btn btn-orange px-4">Lihat</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-lg-3">
                    <div class="card shadow-sm h-100">
                        <img src="{{ asset('assets/img/data.png') }}" class="card-img-top">
                        <div class="card-body text-center">
                            <h6 class="fw-bold">Data Analysis</h6>
                            <p class="small text-muted">Analisis data dasar hingga lanjutan.</p>
                            <a href="#" class="btn btn-orange px-4">Lihat</a>
                        </div>
                    </div>
                </div>

            </div>
        </section>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>