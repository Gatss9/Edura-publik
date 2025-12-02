@extends('layouts.public')

@section('title', $judul . ' | EDURA')

@section('content')

<section class="py-5 mt-5">
    <div class="container">

        {{-- HEADER --}}
        <div class="row align-items-center mb-5">
            <div class="col-md-6">
                <img src="{{ asset('assets/img/' . $gambar) }}" 
                     class="img-fluid rounded shadow-lg" alt="{{ $judul }}">
            </div>

            <div class="col-md-6">
                <h1 class="fw-bold text-orange">{{ $judul }}</h1>

                <p class="lead text-muted">{{ $deskripsi }}</p>

                {{-- Tombol Mulai Belajar --}}
                <a href="{{ route('login.form', ['next' => Str::slug($judul)]) }}"
                class="btn btn-orange btn-lg px-4 mt-3">
                    <i class="bi bi-play-circle me-2"></i> Mulai Belajar
                </a>


                <p class="text-muted small mt-2">
                    *Login diperlukan untuk mengakses video & materi belajar.
                </p>
            </div>
        </div>

        <hr class="my-5">

        {{-- Apa yang dipelajari --}}
        <div>
            <h3 class="fw-bold mb-3">Apa yang Akan Kamu Pelajari?</h3>

            <ul class="list-group shadow-sm">
                <li class="list-group-item py-3">
                    <i class="bi bi-check-circle-fill text-orange me-2"></i>
                    Konsep dasar dan teori penting
                </li>
                <li class="list-group-item py-3">
                    <i class="bi bi-check-circle-fill text-orange me-2"></i>
                    Latihan, studi kasus, dan praktik langsung
                </li>
                <li class="list-group-item py-3">
                    <i class="bi bi-check-circle-fill text-orange me-2"></i>
                    Akses video & materi download gratis
                </li>
            </ul>
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('katalog') }}" class="btn btn-outline-orange px-4">
                <i class="bi bi-arrow-left me-2"></i> Kembali ke Katalog
            </a>
        </div>

    </div>
</section>

@endsection