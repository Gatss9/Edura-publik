@extends('layouts.public')

@section('title', 'Kontak')

@section('content')

{{-- Hero Section --}}
<section class="py-5 mt-5 text-center bg-light-orange">
    <div class="container">
        <h1 class="fw-bold text-orange mb-3" data-aos="fade-up">
            Hubungi Kami
        </h1>

        <p class="lead text-muted w-75 mx-auto" data-aos="fade-up" data-aos-delay="100">
            Punya pertanyaan, kritik, atau saran? Kami siap mendengarkan!
            Hubungi tim <strong>EDURA</strong> melalui formulir atau kontak di bawah.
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
                            <textarea class="form-control p-3" rows="4" placeholder="Tulis pesan Anda..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-orange px-4 py-2 fw-semibold">
                            Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Peta --}}
        <div class="mt-5" data-aos="zoom-in">
            <h3 class="fw-bold text-orange text-center mb-3">Lokasi Kami</h3>

            <div class="ratio ratio-16x9 rounded shadow">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3953.138148941345!2d110.3769497748147!3d-7.773720277259611!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a578bb59b03c1%3A0xd471ce65cce9d848!2sUniversitas%20Kristen%20Duta%20Wacana!5e0!3m2!1sid!2sid!4v1709222222222"
                    style="border:0;" allowfullscreen loading="lazy">
                </iframe>
            </div>
        </div>
    </div>
</section>

@endsection