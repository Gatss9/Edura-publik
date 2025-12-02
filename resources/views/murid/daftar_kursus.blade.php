@extends('layouts.murid') 

@section('title', 'Kursus Saya')

@section('content')

    {{-- Header --}}
    <section class="py-5 text-center bg-light-orange">
        <div class="container">
            <h1 class="fw-bold text-orange mb-3" data-aos="fade-up">
                Daftar Kursus untuk Kamu
            </h1>

            <p class="lead text-muted w-75 mx-auto" data-aos="fade-up" data-aos-delay="150">
                Akses semua kursus gratis dan mulai perjalanan belajarmu bersama EDURA.
            </p>

            {{-- Search --}}
            <div class="d-flex justify-content-center mt-4" data-aos="zoom-in" data-aos-delay="300">
                <form action="{{ route('murid.kursus') }}" method="GET" class="input-group w-50 shadow-sm">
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
            <h3 class="fw-bold text-center mb-5 text-orange">Kursus Tersedia</h3>

            <div class="row g-4">
                @forelse ($kursus as $item)
                    <div class="col-md-4 col-lg-3" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 120 }}">
                        <div class="card course-card h-100 shadow-sm">
                            <img src="{{ asset('assets/img/' . $item[1]) }}" class="card-img-top" alt="{{ $item[0] }}">
                            <div class="card-body text-center">
                                <h5 class="fw-bold">{{ $item[0] }}</h5>
                                <p class="text-muted small">{{ $item[2] }}</p>

                                <a href="#" class="btn btn-orange mt-2 px-4">Mulai Belajar</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <h5 class="text-muted">
                            Tidak ada kursus ditemukan untuk kata kunci 
                            "<strong>{{ request('search') }}</strong>"
                        </h5>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-center mt-5">
                {{ $kursus->links() }}
            </div>

        </div>
    </section>

@endsection