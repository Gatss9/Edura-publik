@extends('layouts.public')

@section('title', 'Katalog Kursus')

@section('content')

{{-- Header Section --}}
<section class="py-5 text-center mt-5" data-aos="fade-up">
    <div class="container">
        <h1 class="fw-bold display-5 text-dark mb-3" data-aos="fade-down">
            Mulai Perjalanan Belajarmu
        </h1>

        <p class="lead text-muted mb-4" data-aos="fade-up" data-aos-delay="150">
            Temukan ribuan kursus gratis dari para ahli di bidangnya. Belajar kapan saja, di mana saja.
        </p>

        <div class="d-flex justify-content-center" data-aos="zoom-in" data-aos-delay="300">
            <form action="{{ route('katalog') }}" method="GET" class="input-group w-50 shadow-sm">
                <input type="text" name="search" class="form-control p-3"
                       placeholder="Cari kursus..." value="{{ request('search') }}">

                <button class="btn btn-orange px-4" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
    </div>
</section>

{{-- Katalog Kursus --}}
<section class="py-5">
    <div class="container">
        <h2 class="fw-bold text-center mb-5 text-orange">Daftar Kursus Tersedia</h2>

        <div class="row g-4">
            @foreach ($kursus as $item)
            <div class="col-md-4 col-lg-3" data-aos="zoom-in" 
                 data-aos-delay="{{ $loop->index * 100 }}">
                <div class="card course-card h-100">
                    <img src="{{ asset('assets/img/' . $item[1]) }}" 
                         class="card-img-top" alt="{{ $item[0] }}">

                    <div class="card-body text-center">
                        <h5 class="fw-bold">{{ $item[0] }}</h5>
                        <p class="text-muted small">{{ $item[2] }}</p>

                        <a href="{{ route('katalog.detail', Str::slug($item[0])) }}" class="btn btn-orange mt-2 px-4">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach

            @if ($kursus->isEmpty())
            <div class="text-center py-5">
                <h5 class="text-muted">
                    Kursus tidak ditemukan untuk kata kunci "{{ request('search') }}"
                </h5>
            </div>
            @endif
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center mt-5">
            {{ $kursus->links() }}
        </div>
    </div>
</section>

@endsection