@extends('layouts.public')

@section('title', 'Beranda')

@section('content')

{{-- Hero Section --}}
<section class="hero d-flex align-items-center">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-md-6 text-center text-md-start" data-aos="fade-right">
                <h1 class="fw-bold mb-3">
                    Belajar Lebih Mudah, Kapanpun dan Dimanapun Bersama 
                    <span class="text-orange">EDURA</span>
                </h1>

                <p class="lead mb-4">
                    Platform pembelajaran online gratis untuk semua kalangan. 
                    Temukan kursus favoritmu dan mulai belajar hari ini.
                </p>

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
            EDURA hadir sebagai solusi pembelajaran digital gratis yang menjembatani siswa dan tutor 
            di seluruh Indonesia. Dengan semangat kolaborasi dan kemudahan akses, kami berkomitmen 
            memberikan pendidikan untuk semua.
        </p>
    </div>
</section>

{{-- Kenapa Harus EDURA --}}
<section class="py-5 bg-light-orange" id="kenapa">
    <div class="container">
        <h2 class="fw-bold text-center mb-5 text-orange" data-aos="fade-up">
            Kenapa Harus EDURA?
        </h2>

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
                    <p class="text-muted">Belajar sesuai ritme kamu sendiri tanpa batas waktu.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Kursus Populer --}}
<section class="py-5" id="kursus">
    <div class="container">
        <h2 class="fw-bold text-center mb-5 text-orange" data-aos="fade-up">
            Kursus Populer
        </h2>

        <div class="row g-4">
            @foreach ([['Dasar Pemrograman', 'code.png'], ['Desain Grafis', 'desain-grafis.png'], ['Bahasa Inggris', 'english.png']] as $course)
            <div class="col-md-4" data-aos="zoom-in">
                <div class="card course-card border-0 shadow-sm h-100">
                    <img src="{{ asset('assets/img/' . $course[1]) }}" class="card-img-top" alt="{{ $course[0] }}">

                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold">{{ $course[0] }}</h5>
                        <p class="card-text text-muted">
                            Pelajari {{ strtolower($course[0]) }} dengan tutor berpengalaman.
                        </p>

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
                    <p class="fst-italic">“EDURA membuat belajar jadi menyenangkan dan fleksibel.”</p>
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

@endsection