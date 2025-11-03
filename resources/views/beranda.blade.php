<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDURA</title>

    {{-- Bootstrap & Fonts --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>

<body>
    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg fixed-top bg-white shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold text-orange fs-4" href="/">
                <img src="{{ asset('assets/img/icon.png') }}" alt="Logo EDURA" class="me-2" style="height: 40px; width: 40px; object-fit: contain;">
                EDURA
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link active mx-2" href="/">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link mx-2" href="/katalog">Kursus</a></li>
                    <li class="nav-item"><a class="nav-link mx-2" href="#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link mx-2" href="#kontak">Kontak</a></li>
                </ul>
                <div class="d-flex ms-lg-3 mt-3 mt-lg-0">
                    <a href="/login" class="btn btn-outline-orange me-2 px-4">Login</a>
                    <a href="/register" class="btn btn-orange px-4">Register</a>
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="hero d-flex align-items-center">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-md-6 text-center text-md-start" data-aos="fade-right">
                    <h1 class="fw-bold mb-3">Belajar Lebih Mudah, Kapanpun dan Dimanapun Bersama <span class="text-orange">EDURA</span></h1>
                    <p class="lead mb-4">Platform pembelajaran online gratis untuk semua kalangan. Temukan kursus favoritmu dan mulai belajar hari ini.</p>
                    <a href="/register" class="btn btn-orange btn-lg px-4 me-2">Daftar Sekarang</a>
                    <a href="/katalog" class="btn btn-outline-orange btn-lg px-4">Lihat Kursus</a>
                </div>
                <div class="col-md-6 text-center" data-aos="fade-left">
                    <img src="{{ asset('assets/img/study.png') }}" class="img-fluid hero-img" alt="Belajar Online">
                </div>
            </div>
        </div>
    </section>

    {{-- Tentang EDURA --}}
    <section class="py-5 bg-light text-center" id="tentang" data-aos="fade-up">
        <div class="container">
            <h2 class="fw-bold mb-4 text-orange">Tentang EDURA</h2>
            <p class="w-75 mx-auto text-muted">
                EDURA hadir sebagai solusi pembelajaran digital gratis yang menjembatani siswa dan tutor di seluruh Indonesia. 
                Dengan semangat kolaborasi dan kemudahan akses, kami berkomitmen memberikan pendidikan untuk semua.
            </p>
        </div>
    </section>

    {{-- Kenapa Harus EDURA --}}
    <section class="py-5 bg-light-orange" id="kenapa">
        <div class="container">
            <h2 class="fw-bold text-center mb-5 text-orange" data-aos="fade-up">Kenapa Harus EDURA?</h2>

            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-right">
                    <div class="card reason-card border-0 shadow-sm h-100 text-center p-4">
                        <div class="icon-circle mx-auto mb-3">
                            <i class="bi bi-mortarboard-fill fs-1 text-orange"></i>
                        </div>
                        <h5 class="fw-bold">Belajar Gratis untuk Semua</h5>
                        <p class="text-muted">Akses ratusan materi pembelajaran tanpa biaya, kapan saja dan di mana saja.</p>
                    </div>
                </div>

                <div class="col-md-4" data-aos="fade-up">
                    <div class="card reason-card border-0 shadow-sm h-100 text-center p-4">
                        <div class="icon-circle mx-auto mb-3">
                            <i class="bi bi-people-fill fs-1 text-orange"></i>
                        </div>
                        <h5 class="fw-bold">Tutor Profesional</h5>
                        <p class="text-muted">Materi diajarkan langsung oleh tutor berpengalaman dan kompeten di bidangnya.</p>
                    </div>
                </div>

                <div class="col-md-4" data-aos="fade-left">
                    <div class="card reason-card border-0 shadow-sm h-100 text-center p-4">
                        <div class="icon-circle mx-auto mb-3">
                            <i class="bi bi-laptop-fill fs-1 text-orange"></i>
                        </div>
                        <h5 class="fw-bold">Belajar Fleksibel</h5>
                        <p class="text-muted">Tonton video, unduh materi, dan belajar sesuai ritme kamu sendiri, tanpa batas waktu.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Kursus Populer --}}
    <section class="py-5" id="kursus">
        <div class="container">
            <h2 class="fw-bold text-center mb-5 text-orange" data-aos="fade-up">Kursus Populer</h2>
            <div class="row g-4">
                @foreach ([['Dasar Pemrograman', 'code.png'], ['Desain Grafis', 'desain-grafis.png'], ['Bahasa Inggris', 'english.png']] as $course)
                <div class="col-md-4" data-aos="zoom-in">
                    <div class="card course-card border-0 shadow-sm h-100">
                        <img src="{{ asset('assets/img/' . $course[1]) }}" class="card-img-top" alt="{{ $course[0] }}">
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold">{{ $course[0] }}</h5>
                            <p class="card-text text-muted">Pelajari {{ strtolower($course[0]) }} dengan tutor berpengalaman.</p>
                            <a href="/katalog" class="btn btn-orange mt-2">Lihat Detail</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-center mt-5">
                <a href="/katalog" class="btn btn-outline-orange btn-lg px-4">Lihat Semua Kursus</a>
            </div>
        </div>
    </section>

    {{-- Testimoni --}}
    <section class="py-5 bg-light" id="testimoni">
        <div class="container text-center">
            <h2 class="fw-bold text-orange mb-5" data-aos="fade-up">Apa Kata Mereka?</h2>
            <div class="row g-4 justify-content-center">
                <div class="col-md-4" data-aos="fade-right">
                    <div class="testimonial p-4 shadow-sm bg-white rounded-4">
                        <p class="fst-italic">“EDURA membuat belajar jadi menyenangkan dan fleksibel. Saya bisa belajar di mana pun.”</p>
                        <h6 class="fw-bold mt-3 text-orange">– Maya, Pelajar</h6>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-left">
                    <div class="testimonial p-4 shadow-sm bg-white rounded-4">
                        <p class="fst-italic">“Materinya berkualitas dan mudah dipahami. Sangat membantu!”</p>
                        <h6 class="fw-bold mt-3 text-orange">– Arif, Mahasiswa</h6>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="footer-modern">
        <div class="container">
            <div class="row gy-4">
                <div class="col-md-3">
                    <h4>EDURA</h4>
                    <p>Platform belajar online interaktif dengan berbagai kursus menarik dan mentor berpengalaman.
                        Belajar jadi mudah, fleksibel, dan menyenangkan!</p>
                    <div class="d-flex gap-3 mt-3">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

                <div class="col-md-3">
                    <h5>Eksplor</h5>
                    <a href="/katalog" class="footer-link">Program Kursus</a><br>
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
        AOS.init({ duration: 1000, once: true });
    </script>
</body>
</html>