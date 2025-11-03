<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak | EDURA</title>

    {{-- Bootstrap & Fonts --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>

<body style="font-family: 'Poppins', sans-serif;">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg bg-white shadow-sm py-3 fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold text-orange fs-4" href="/">
                <img src="{{ asset('assets/img/icon.png') }}" alt="Logo EDURA" class="me-2" style="height: 40px;">
                EDURA
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link mx-2" href="/">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link mx-2" href="/katalog">Kursus</a></li>
                    <li class="nav-item"><a class="nav-link mx-2" href="/tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link active mx-2 text-orange fw-semibold" href="/kontak">Kontak</a></li>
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
            <h1 class="fw-bold text-orange mb-3" data-aos="fade-up">Hubungi Kami</h1>
            <p class="lead text-muted w-75 mx-auto" data-aos="fade-up" data-aos-delay="100">
                Punya pertanyaan, kritik, atau saran? Kami siap mendengarkan!  
                Jangan ragu untuk menghubungi tim <strong>EDURA</strong> melalui form atau kontak di bawah.
            </p>
        </div>
    </section>

    {{-- Kontak & Form --}}
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-5 align-items-center">
                
                {{-- Info Kontak --}}
                <div class="col-md-5" data-aos="fade-right">
                    <h3 class="fw-bold text-orange mb-4">Informasi Kontak</h3>
                    <p><i class="bi bi-geo-alt-fill text-orange me-2"></i>Jl. Dr. Wahidin Sudirohusodo No.5-25, Yogyakarta</p>
                    <p><i class="bi bi-telephone-fill text-orange me-2"></i>+62 812 3456 7890</p>
                    <p><i class="bi bi-envelope-fill text-orange me-2"></i>info@edura.com</p>
                    <p><i class="bi bi-clock-fill text-orange me-2"></i>Senin - Jumat: 08.00 - 17.00</p>

                    <h5 class="mt-4 fw-bold text-orange">Ikuti Kami</h5>
                    <div class="d-flex gap-3 mt-2">
                        <a href="#" class="text-orange fs-4"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-orange fs-4"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-orange fs-4"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="text-orange fs-4"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

                {{-- Formulir Kontak --}}
                <div class="col-md-7" data-aos="fade-left">
                    <div class="card border-0 shadow-sm p-4 rounded-4">
                        <h4 class="fw-bold text-orange mb-4">Kirim Pesan</h4>
                        <form>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" class="form-control p-3" placeholder="Masukkan nama Anda" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" class="form-control p-3" placeholder="Masukkan email Anda" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Pesan</label>
                                <textarea class="form-control p-3" rows="4" placeholder="Tulis pesan Anda di sini..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-orange px-4 py-2 fw-semibold">Kirim Pesan</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Peta Lokasi --}}
            <div class="mt-5" data-aos="zoom-in">
                <h3 class="fw-bold text-orange text-center mb-3">Lokasi Kami</h3>
                <div class="ratio ratio-16x9 rounded shadow">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3953.138148941345!2d110.3769497748147!3d-7.773720277259611!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a578bb59b03c1%3A0xd471ce65cce9d848!2sUniversitas%20Kristen%20Duta%20Wacana!5e0!3m2!1sid!2sid!4v1709222222222" 
                        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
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
                    <a href="/kontak" class="footer-link">Kontak</a><br>
                    <a href="#" class="footer-link">Pusat Bantuan</a>
                </div>

                <div class="col-md-3">
                    <h5>Layanan</h5>
                    <a href="#" class="footer-link">Jadi Tutor</a><br>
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
            <div class="text-center">
                © 2025 EDURA. All rights reserved.
            </div>
        </div>
    </footer>

    {{-- Script --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 1000, once: true });</script>
</body>
</html>