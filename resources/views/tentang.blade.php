<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang EDURA</title>

    {{-- Bootstrap & Fonts --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>

<body style="font-family: 'Poppins', sans-serif;">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg fixed-top bg-white shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold text-orange fs-4" href="/">
                <img src="{{ asset('assets/img/icon.png') }}" alt="Logo EDURA" class="me-2" style="height: 40px; width: 40px;">
                EDURA
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link mx-2" href="/">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link mx-2" href="/katalog">Kursus</a></li>
                    <li class="nav-item"><a class="nav-link active mx-2 text-orange fw-semibold" href="/tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link mx-2" href="/kontak">Kontak</a></li>
                </ul>
                <div class="d-flex ms-lg-3 mt-3 mt-lg-0">
                    <a href="/login" class="btn btn-outline-orange me-2 px-4">Login</a>
                    <a href="/register" class="btn btn-orange px-4">Register</a>
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="py-5 mt-5 text-center bg-light-orange">
        <div class="container">
            <h1 class="fw-bold text-orange mb-3" data-aos="fade-up">Tentang <span class="text-dark">EDURA</span></h1>
            <p class="lead text-muted w-75 mx-auto" data-aos="fade-up" data-aos-delay="100">
                EDURA adalah platform bimbel inklusif non-formal gratis untuk semua kalangan. 
                Dikembangkan oleh mahasiswa Sistem Informasi UKDW dengan semangat menyediakan pendidikan 
                digital yang mudah diakses, interaktif, dan berkualitas.
            </p>
        </div>
    </section>

    {{-- Sejarah --}}
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-md-6" data-aos="fade-right">
                    <img src="{{ asset('assets/img/history.png') }}" class="img-fluid rounded shadow-lg" alt="Sejarah EDURA">
                </div>
                <div class="col-md-6" data-aos="fade-left">
                    <h2 class="fw-bold text-orange mb-3">Sejarah EDURA</h2>
                    <p class="text-muted">
                        EDURA lahir pada tahun <strong>2025</strong> sebagai hasil kolaborasi mahasiswa <strong>Program Studi Sistem Informasi UKDW</strong>.
                        Ide awalnya muncul dari kebutuhan masyarakat akan platform belajar daring gratis yang mudah diakses tanpa batasan biaya.
                        Melalui berbagai riset dan proses iteratif, EDURA dikembangkan menggunakan framework <strong>Laravel</strong> 
                        dengan fokus pada kemudahan penggunaan dan desain antarmuka yang ramah pengguna.
                    </p>
                    <p class="text-muted">
                        Hingga kini, EDURA terus berkembang sebagai wadah pembelajaran interaktif yang menghubungkan tutor, siswa, 
                        dan masyarakat umum dalam semangat berbagi ilmu untuk semua.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Nilai & Filosofi --}}
    <section class="py-5 bg-light-orange">
        <div class="container text-center">
            <h2 class="fw-bold text-orange mb-5" data-aos="fade-up">Nilai & Filosofi EDURA</h2>
            <div class="row g-4 justify-content-center">
                @foreach([
                    ['bi-lightbulb-fill', 'Inovasi', 'Selalu berinovasi dalam memberikan solusi belajar digital yang kreatif.'],
                    ['bi-people-fill', 'Kolaborasi', 'Mengutamakan kerja sama antara tutor, pelajar, dan masyarakat.'],
                    ['bi-heart-fill', 'Empati', 'Membangun semangat berbagi dan membantu sesama tanpa pamrih.'],
                    ['bi-globe', 'Akses Universal', 'Menyediakan pendidikan gratis untuk siapa pun, di mana pun.']
                ] as $value)
                <div class="col-md-3" data-aos="zoom-in">
                    <div class="card border-0 shadow-sm p-4 h-100 hover-shadow transition bg-white">
                        <div class="icon-circle mx-auto mb-3" style="background: #fff3e0; width: 70px; height: 70px; border-radius: 50%; display:flex; align-items:center; justify-content:center;">
                            <i class="bi {{ $value[0] }} fs-2 text-orange"></i>
                        </div>
                        <h5 class="fw-bold">{{ $value[1] }}</h5>
                        <p class="text-muted small">{{ $value[2] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Arsitektur --}}
    <section class="py-5 text-center">
        <div class="container">
            <h2 class="fw-bold text-orange mb-4" data-aos="fade-up">Arsitektur & Metode Pengembangan</h2>
            <p class="text-muted w-75 mx-auto" data-aos="fade-up" data-aos-delay="100">
                EDURA dikembangkan menggunakan arsitektur <strong>Three-Tier Architecture</strong> yang terdiri dari 
                <em>Frontend</em>, <em>Backend</em>, dan <em>Database Layer</em>. 
                Dengan pendekatan <strong>Scrum + Iterative Model</strong>, tim mampu menjaga fleksibilitas 
                dan ketepatan waktu dalam setiap tahap pengembangan.
            </p>
            <img src="{{ asset('assets/img/architecture.png') }}" class="img-fluid rounded shadow mt-4" alt="Arsitektur EDURA" data-aos="zoom-in">
        </div>
    </section>

    {{-- Tim Pengembang --}}
    <section class="py-5 bg-light-orange">
        <div class="container text-center">
            <h2 class="fw-bold text-orange mb-5" data-aos="fade-up">Tim Pengembang EDURA</h2>
            <div class="row g-4 justify-content-center">
                @foreach ([ 
                    ['Gatot Subroto Simbolon', 'Project Manager'],
                    ['Yesha Victoria Atmaja', 'Frontend Developer'],
                    ['Narendra Andaru Prabaswara', 'Backend Developer'],
                    ['Martinus Surya Dwi Paskahimawan', 'Dokumentasi & QA']
                ] as $member)
                <div class="col-md-3" data-aos="zoom-in">
                    <div class="card border-0 shadow p-4 h-100 hover-shadow transition">
                        <img src="{{ asset('assets/img/user.png') }}" class="rounded-circle mx-auto mb-3 border border-3 border-orange" style="width: 160px; height: 160px; object-fit: cover;">
                        <h5 class="fw-bold">{{ $member[0] }}</h5>
                        <p class="text-muted mb-0">{{ $member[1] }}</p>
                    </div>
                </div>
                @endforeach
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
                    <a href="/tentang" class="footer-link">Tentang Kami</a><br>
                    <a href="#" class="footer-link">Blog Edukasi</a><br>
                    <a href="#" class="footer-link">Pusat Bantuan</a>
                </div>

                <div class="col-md-3">
                    <h5>Layanan</h5>
                    <a href="#" class="footer-link">Jadi Tutor</a><br>
                    <a href="#" class="footer-link">Kebijakan Privasi</a><br>
                    <a href="#" class="footer-link">Syarat & Ketentuan</a><br>
                    <a href="#" class="footer-link">Kontak Admin</a>
                </div>

                <div class="col-md-3">
                    <h5>Kontak</h5>
                    <p><i class="bi bi-geo-alt me-2"></i>Jl. Dr. Wahidin Sudirohusodo No.5-25, Yogyakarta</p>
                    <p><i class="bi bi-telephone me-2"></i>+62 812 3456 7890</p>
                    <p><i class="bi bi-envelope me-2"></i>info@edura.com</p>
                </div>
            </div>
            <hr class="border-orange">
            <div class="text-center">
                © 2025 EDURA. All rights reserved.
            </div>
        </div>
    </footer>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });
    </script>
</body>
</html>