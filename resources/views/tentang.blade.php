@extends('layouts.public')

@section('title', 'Tentang EDURA')

@section('content')

{{-- Hero Section --}}
<section class="py-5 mt-5 text-center bg-light-orange">
    <div class="container">
        <h1 class="fw-bold text-orange mb-3" data-aos="fade-up">
            Tentang <span class="text-dark">EDURA</span>
        </h1>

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
                <img src="{{ asset('assets/img/history.png') }}"
                     class="img-fluid rounded shadow-lg"
                     alt="Sejarah EDURA">
            </div>

            <div class="col-md-6" data-aos="fade-left">
                <h2 class="fw-bold text-orange mb-3">Sejarah EDURA</h2>

                <p class="text-muted">
                    EDURA lahir pada tahun <strong>2025</strong> sebagai hasil kolaborasi mahasiswa
                    <strong>Program Studi Sistem Informasi UKDW</strong>.
                    Ide awalnya muncul dari kebutuhan masyarakat akan platform belajar daring gratis
                    yang mudah diakses tanpa batasan biaya.
                </p>

                <p class="text-muted">
                    Melalui berbagai riset dan proses iteratif, EDURA dikembangkan menggunakan
                    framework <strong>Laravel</strong> dengan fokus pada kemudahan penggunaan
                    dan desain antarmuka yang ramah pengguna.
                </p>

                <p class="text-muted">
                    Hingga kini, EDURA terus berkembang sebagai wadah pembelajaran interaktif
                    yang menghubungkan tutor, siswa, dan masyarakat umum dalam semangat berbagi ilmu untuk semua.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Nilai & Filosofi --}}
<section class="py-5 bg-light-orange">
    <div class="container text-center">
        <h2 class="fw-bold text-orange mb-5" data-aos="fade-up">
            Nilai & Filosofi EDURA
        </h2>

        <div class="row g-4 justify-content-center">
            @foreach([
                ['bi-lightbulb-fill', 'Inovasi', 'Solusi belajar digital yang kreatif.'],
                ['bi-people-fill', 'Kolaborasi', 'Kerja sama antara tutor, pelajar, dan masyarakat.'],
                ['bi-heart-fill', 'Empati', 'Semangat berbagi dan membantu sesama.'],
                ['bi-globe', 'Akses Universal', 'Pendidikan gratis untuk semua.']
            ] as $value)
            <div class="col-md-3" data-aos="zoom-in">
                <div class="card border-0 shadow-sm p-4 h-100 bg-white">
                    <div class="icon-circle mx-auto mb-3"
                         style="background:#fff3e0;width:70px;height:70px;border-radius:50%;
                                display:flex;align-items:center;justify-content:center;">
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
        <h2 class="fw-bold text-orange mb-4" data-aos="fade-up">
            Arsitektur & Metode Pengembangan
        </h2>

        <p class="text-muted w-75 mx-auto" data-aos="fade-up" data-aos-delay="100">
            EDURA dikembangkan menggunakan arsitektur
            <strong>Three-Tier Architecture</strong> (Frontend, Backend, Database Layer).
            Pendekatan <strong>Scrum + Iterative Model</strong> digunakan untuk mendukung
            fleksibilitas dan ketepatan waktu pengembangan.
        </p>

        <img src="{{ asset('assets/img/architecture.png') }}"
             class="img-fluid rounded shadow mt-4"
             alt="Arsitektur EDURA"
             data-aos="zoom-in">
    </div>
</section>

{{-- Tim Pengembang --}}
<section class="py-5 bg-light-orange">
    <div class="container text-center">
        <h2 class="fw-bold text-orange mb-5" data-aos="fade-up">
            Tim Pengembang EDURA
        </h2>

        <div class="row g-4 justify-content-center">
            @foreach([
                ['Gatot Subroto Simbolon', 'Project Manager'],
                ['Yesha Victoria Atmaja', 'Frontend Developer'],
                ['Narendra Andaru Prabaswara', 'Backend Developer'],
                ['Martinus Surya Dwi Paskahimawan', 'Dokumentasi & QA']
            ] as $member)
            <div class="col-md-3" data-aos="zoom-in">
                <div class="card border-0 shadow p-4 h-100">
                    <img src="{{ asset('assets/img/user.png') }}"
                         class="rounded-circle mx-auto mb-3 border border-3 border-orange"
                         style="width:160px;height:160px;object-fit:cover;">

                    <h5 class="fw-bold">{{ $member[0] }}</h5>
                    <p class="text-muted mb-0">{{ $member[1] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection