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
                <h2 class="fw-bold text-dark mb-1">
                    Halo, {{ $user->name ?? Auth::user()->name }} 👋
                </h2>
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
                            <h3 class="fw-bold">{{ $kursusAktif ?? 0 }}</h3>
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
                            <h3 class="fw-bold">{{ $kursusSelesai ?? 0 }}</h3>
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
                            <h3 class="fw-bold">{{ $totalKomentar ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Kursus Saya --}}
        <section class="mb-5">
            <h3 class="fw-bold mb-3 text-orange">📚 Kursus Saya</h3>

            <div class="row g-4">

                @forelse($kursusSaya as $enroll)
                    @php
                        $kursus   = $enroll->kursus;          // relasi ke tabel kursus
                        $progress = $enroll->progress ?? 0;   // 0–100, kalau belum dipakai boleh diabaikan dulu
                    @endphp

                    @if($kursus)
                        <div class="col-md-6 col-lg-4">
                            <div class="card shadow course-card p-4 rounded-4 h-100">
                                <h5 class="fw-bold">{{ $kursus->nama_kursus ?? 'Tanpa Judul' }}</h5>

                                <p class="small text-muted">
                                    Tutor: {{ $kursus->tutor ?? '-' }}
                                </p>

                                <p class="small text-muted mb-2">
                                    Kategori:
                                    <span class="fw-semibold">
                                        {{ $kursus->kategori ?? '-' }}
                                    </span>
                                </p>

                                {{-- Progress (kalau mau dipakai) --}}
                                <div class="progress mb-2" style="height: 8px;">
                                    <div class="progress-bar bg-orange"
                                         role="progressbar"
                                         style="width: {{ $progress }}%;"
                                         aria-valuenow="{{ $progress }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100">
                                    </div>
                                </div>
                                <p class="small text-muted mb-3">Progress: {{ $progress }}%</p>

                                {{-- TODO: ganti "#" ke route detail belajar kalau sudah ada --}}
                                <a href="#"
                                   class="btn btn-orange w-100">
                                    Lanjutkan Belajar
                                </a>
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="col-12">
                        <div class="alert alert-info mb-0">
                            Kamu belum memiliki kursus. Yuk mulai eksplor di katalog kursus! 😊
                        </div>
                    </div>
                @endforelse

                {{-- Komentar Saya --}}
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow course-card p-4 rounded-4 h-100">
                        <h5 class="fw-bold">Komentar Saya</h5>
                        <p class="small text-muted">Lihat seluruh aktivitas diskusi dan pertanyaanmu.</p>

                        {{-- sesuaikan route ini dengan halaman komentar murid kalau sudah ada --}}
                        <a href="{{ route('murid.kursus') }}" class="btn btn-info w-100 text-white">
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

                @forelse($rekomendasi as $materi)
                    <div class="col-md-4 col-lg-3">
                        <div class="card shadow course-card h-100">
                            @php
                                $gambar = $materi->gambar ?? null;
                            @endphp

                            @if($gambar)
                                <img src="{{ asset('storage/'.$gambar) }}" class="card-img-top" alt="{{ $materi->judul }}">
                            @else
                                <img src="{{ asset('assets/img/digital.png') }}" class="card-img-top" alt="Course">
                            @endif

                            <div class="card-body text-center">
                                <h6 class="fw-bold">{{ $materi->judul ?? $materi->nama_kursus }}</h6>
                                <p class="small text-muted">
                                    {{ \Illuminate\Support\Str::limit($materi->deskripsi ?? '-', 60) }}
                                </p>

                                @if(!empty($materi->slug))
                                    <a href="{{ route('katalog.detail', $materi->slug) }}"
                                       class="btn btn-orange px-4">
                                        Lihat
                                    </a>
                                @else
                                    <a href="#" class="btn btn-orange px-4 disabled">
                                        Detail belum tersedia
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted mb-0">Belum ada rekomendasi kursus saat ini.</p>
                    </div>
                @endforelse

            </div>

        </section>

    </div>
</section>

@endsection