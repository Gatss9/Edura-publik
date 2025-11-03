<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password | EDURA</title>

    {{-- Bootstrap & Fonts --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>

<body class="bg-light-orange" style="font-family: 'Poppins', sans-serif;">
    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg bg-white shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold text-orange fs-4" href="/">
                <img src="{{ asset('assets/img/icon.png') }}" alt="Logo EDURA" class="me-2" style="height: 40px; width: 40px; object-fit: contain;">
                EDURA
            </a>
        </div>
    </nav>

    {{-- Lupa Password Section --}}
    <section class="min-vh-100 d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="card shadow border-0 rounded-4" data-aos="fade-up">
                        <div class="card-body p-4 p-md-5">
                            <h3 class="fw-bold text-center text-orange mb-3">Lupa Password?</h3>
                            <p class="text-center text-muted mb-4">Masukkan email yang terdaftar. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi Anda.</p>

                            <form action="#" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold">Alamat Email</label>
                                    <input type="email" id="email" name="email" class="form-control rounded-3" placeholder="Masukkan email kamu" required>
                                </div>

                                <button type="submit" class="btn btn-orange w-100 py-2 rounded-3 fw-semibold mt-3">Kirim Tautan Reset</button>

                                <p class="text-center mt-4 mb-0">
                                    <a href="/login" class="text-orange fw-semibold text-decoration-none">
                                        <i class="bi bi-arrow-left"></i> Kembali ke Login
                                    </a>
                                </p>
                            </form>
                        </div>
                    </div>

                    <p class="text-center text-muted small mt-4">
                        © 2025 EDURA. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Script --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 1000, once: true });</script>
</body>
</html>