<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | EDURA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>

<body class="bg-light-orange" style="font-family: 'Poppins', sans-serif;">

    <nav class="navbar navbar-expand-lg bg-white shadow-sm py-3">
        {{-- PERBAIKAN: Menggunakan container-fluid agar header full-width, namun logo tetap di tengah (container-fluid padding 0) --}}
        <div class="container-fluid d-flex justify-content-center">
            <a class="navbar-brand d-flex align-items-center fw-bold text-orange fs-4" href="{{ url('/') }}">
                <img src="{{ asset('assets/img/icon.png') }}" alt="Logo EDURA" class="me-2" style="height: 40px; width: 40px; object-fit: contain;">
                EDURA
            </a>
        </div>
    </nav>

    {{-- Perbaikan: Menambahkan class mt-4 pada section agar tidak menempel terlalu atas --}}
    <div class="d-flex flex-column flex-grow-1"> 
        {{-- Section: Menambahkan class mt-4 untuk jarak dari navbar dan menggunakan py-5 untuk padding atas/bawah --}}
        <section class="d-flex align-items-center justify-content-center py-5 mt-4">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-7 col-lg-5">
                        
                        {{-- Form Registrasi Siswa (Card) --}}
                        <div class="card shadow border-0 rounded-4">
                            <div class="card-body p-4 p-md-5">

                                <h3 class="fw-bold text-center text-orange mb-4">Buat Akun Siswa Baru</h3>

                                @if (session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                @endif

                                <form action="{{ route('register.exec') }}" method="POST" novalidate>
                                    @csrf

                                    <div class="mb-3">
                                        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                                        <input type="text" id="name" name="name"
                                            class="form-control rounded-3 @error('name') is-invalid @enderror"
                                            placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required>

                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="email" class="form-label fw-semibold">Email</label>
                                        <input type="email" id="email" name="email"
                                            class="form-control rounded-3 @error('email') is-invalid @enderror"
                                            placeholder="Masukkan email kamu" value="{{ old('email') }}" required>

                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                                        <div class="input-group">
                                            <input type="password" id="password" name="password"
                                                class="form-control rounded-start-3 @error('password') is-invalid @enderror"
                                                placeholder="Buat kata sandi" required>

                                            <span class="input-group-text bg-white rounded-end-3" id="togglePassword"
                                                role="button">
                                                <i class="bi bi-eye-slash"></i>
                                            </span>

                                            @error('password')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Kata Sandi</label>
                                        <input type="password" id="password_confirmation" name="password_confirmation"
                                            class="form-control rounded-3" placeholder="Ulangi kata sandi" required>
                                    </div>

                                    <input type="hidden" name="role" value="murid">

                                    <button type="submit" class="btn btn-orange w-100 py-2 rounded-3 fw-semibold">Daftar Sekarang</button>

                                    <p class="text-center mt-4 mb-0">
                                        Sudah punya akun?
                                        <a href="{{ route('login.form') }}" class="text-orange fw-semibold text-decoration-none">Masuk di sini</a>
                                    </p>
                                </form>
                            </div>
                        </div>

                        {{-- Banner Info Tutor (Poin 2) --}}
                        <div class="alert alert-info border-0 shadow-sm p-4 rounded-4 mt-3" role="alert">
                            <h5 class="alert-heading fw-bold"><i class="bi bi-person-badge me-2"></i> Mau Jadi Tutor?</h5>
                            <p class="mb-3 small">Pendaftaran Tutor dilakukan secara manual melalui verifikasi tim Admin. Silakan hubungi kami via WhatsApp.</p>
                            <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-success btn-sm"><i class="bi bi-whatsapp me-2"></i>Daftar Tutor via WhatsApp</a>
                        </div>
                        {{-- End Banner Info Tutor --}}

                        <p class="text-center text-muted small mt-4">
                            © 2025 EDURA. All rights reserved.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const togglePassword = document.querySelector("#togglePassword");
        const pwd = document.querySelector("#password");
        const pwd2 = document.querySelector("#password_confirmation");

        togglePassword.addEventListener("click", function() {
            [pwd, pwd2].forEach(el => el.type = el.type === "password" ? "text" : "password");

            const icon = this.querySelector('i');
            icon.classList.toggle("bi-eye");
            icon.classList.toggle("bi-eye-slash");
        });
    </script>

</body>
</html>