@extends('layouts.murid')

@section('title', 'Dashboard Murid | EDURA')

@section('content')

<style>
    .stat-card {
        border-radius: 18px;
        transition: .3s;
    }
    .stat-card:hover {
        transform: translateY(-5px);
    }
    .course-card:hover {
        transform: translateY(-6px);
        box-shadow: 0px 10px 20px rgba(0,0,0,0.15);
    }
    .bg-soft-orange {
        background: rgba(250,129,47,0.12);
    }
</style>

{{-- HERO SECTION --}}
<section class="pt-5 pb-4 mt-5">
    <div class="container">

        <div class="d-flex align-items-center mb-4">
            <img src="{{ asset('assets/img/user.png') }}"
                 class="rounded-circle me-3 border border-3 border-orange shadow"
                 style="width: 90px; height: 90px; object-fit: cover;">

            <div>
                <h2 class="fw-bold text-dark mb-1">Halo, {{ Auth::user()->name }} 👋</h2>
                <p class="text-muted mb-0">Selamat datang kembali! Siap belajar hari ini?</p>
            </div>
        </div>

        {{-- Statistik --}}
        <div class="row g-4 mb-5">

            <div class="col-md-4">
                <div class="card shadow stat-card bg-white p-4 h-100">
                    <div class="d-flex align-items-center">
                        <div class="bg-soft-orange p-3 rounded-circle me-3">
                            <i class="bi bi-journal-text fs-3 text-orange"></i>
                        </div>
                        <div>
                            <small class="text-muted text-uppercase">Kursus Aktif</small>
                            <h3 class="fw-bold">2</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow stat-card bg-white p-4 h-100">
                    <div class="d-flex align-items-center">
                        <div class="bg-soft-orange p-3 rounded-circle me-3">
                            <i class="bi bi-check-circle fs-3 text-success"></i>
                        </div>
                        <div>
                            <small class="text-muted text-uppercase">Kursus Selesai</small>
                            <h3 class="fw-bold">1</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow stat-card bg-white p-4 h-100">
                    <div class="d-flex align-items-center">
                        <div class="bg-soft-orange p-3 rounded-circle me-3">
                            <i class="bi bi-chat-dots fs-3 text-info"></i>
                        </div>
                        <div>
                            <small class="text-muted text-uppercase">Komentar</small>
                            <h3 class="fw-bold">12</h3>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Kursus Saya --}}
        <section class="mb-5">
            <h3 class="fw-bold mb-3 text-orange">📚 Kursus Saya</h3>

            <div class="row g-4">

                {{-- Kursus 1 --}}
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow course-card p-4 rounded-4 h-100">
                        <h5 class="fw-bold">Dasar Pemrograman Python</h5>
                        <p class="small text-muted">Tutor: Budi Santoso</p>

                        <div class="progress mb-3" style="height: 10px;">
                            <div class="progress-bar bg-orange" role="progressbar" style="width: 60%"></div>
                        </div>

                        <p class="small text-muted mb-3">Progress: 60%</p>

                        <a href="#" class="btn btn-orange w-100">Lanjutkan Belajar</a>
                    </div>
                </div>

                {{-- Kursus 2 --}}
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow course-card p-4 rounded-4 h-100">
                        <h5 class="fw-bold">Desain UI/UX dengan Figma</h5>
                        <p class="small text-muted">Tutor: Maya Sari</p>

                        <div class="progress mb-3" style="height: 10px;">
                            <div class="progress-bar bg-orange" role="progressbar" style="width: 10%"></div>
                        </div>

                        <p class="small text-muted mb-3">Progress: 10%</p>

                        <a href="#" class="btn btn-outline-orange w-100">Mulai Belajar</a>
                    </div>
                </div>

                {{-- Komentar Saya --}}
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow course-card p-4 rounded-4 h-100">
                        <h5 class="fw-bold">Komentar Saya</h5>
                        <p class="small text-muted">Lihat seluruh aktivitas diskusi dan pertanyaanmu.</p>

                        <a href="#" class="btn btn-info w-100 text-white">
                            <i class="bi bi-chat-left-text"></i> Lihat Komentar
                        </a>
                    </div>
                </div>

            </div>
        </section>

        {{-- Rekomendasi --}}
        <section class="mb-5">
            <h3 class="fw-bold mb-3 text-orange">✨ Rekomendasi Untuk Kamu</h3>

            <div class="row g-4">

                <div class="col-md-4 col-lg-3">
                    <div class="card shadow course-card h-100">
                        <img src="{{ asset('assets/img/digital.png') }}" class="card-img-top">
                        <div class="card-body text-center">
                            <h6 class="fw-bold">Digital Marketing</h6>
                            <p class="small text-muted">Strategi pemasaran digital terkini.</p>
                            <a href="#" class="btn btn-orange px-4">Lihat</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-lg-3">
                    <div class="card shadow course-card h-100">
                        <img src="{{ asset('assets/img/uiux.png') }}" class="card-img-top">
                        <div class="card-body text-center">
                            <h6 class="fw-bold">UI/UX Design</h6>
                            <p class="small text-muted">Belajar desain antarmuka modern.</p>
                            <a href="#" class="btn btn-orange px-4">Lihat</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-lg-3">
                    <div class="card shadow course-card h-100">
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
</section>

@endsection