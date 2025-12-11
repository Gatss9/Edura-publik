@extends('layouts.murid')

@section('title', 'Detail Kursus | EDURA')

@section('content')
    <div class="container py-5 mt-5">
        {{-- Judul --}}
        <h1 class="fw-bold mb-3">{{ $materi->judul }}</h1>

        {{-- VIDEO YOUTUBE (jika ada youtube_url) --}}
        @if($materi->youtube_url)
            @php
                $url = $materi->youtube_url;
                $videoId = null;

                // Ambil ID video dari beberapa format link YouTube
                if (preg_match('%(?:youtube\.com/(?:watch\?v=|embed/|v/)|youtu\.be/)([^\s&?/]+)%', $url, $match)) {
                    $videoId = $match[1];
                }
            @endphp

            @if($videoId)
                <div class="ratio ratio-16x9 mb-4">
                    <iframe
                        src="https://www.youtube.com/embed/{{ $videoId }}"
                        title="YouTube video player"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen>
                    </iframe>
                </div>
            @else
                <p class="text-danger">
                    Link YouTube tidak valid: {{ $materi->youtube_url }}
                </p>
            @endif
        @endif

        {{-- Gambar --}}
        <img
            src="{{ $materi->gambar
                    ? asset('materi/gambar/' . $materi->gambar)   {{-- public/materi/gambar/... (sesuaikan dengan path simpan gambar) --}}
                    : asset('assets/img/default-course.png') }}"
            class="img-fluid rounded mb-4"
            alt="{{ $materi->judul }}"
        >

        {{-- Deskripsi --}}
        <p class="text-muted">
            {{ $materi->deskripsi ?? 'Belum ada deskripsi untuk kursus ini.' }}
        </p>

        {{-- Kategori --}}
        @if($materi->kategori)
            <p class="mt-2">
                <span class="badge bg-warning text-dark">{{ $materi->kategori }}</span>
            </p>
        @endif

        {{-- Tutor yang mengupload (user_id) --}}
        <div class="mt-4 p-3 bg-light rounded border">
            <h5 class="fw-bold mb-2">Tutor Pengunggah</h5>

            <p class="mb-1">
                <i class="bi bi-person-circle"></i>
                {{ optional($materi->tutor)->name ?? 'Tidak diketahui' }}
            </p>

            @if(optional($materi->tutor)->email)
                <p class="text-muted small mb-0">
                    {{ $materi->tutor->email }}
                </p>
            @endif
        </div>

        {{-- File materi yang di-upload tutor (public/materi/...) --}}
        @if ($materi->file)
            <div class="mt-4 p-3 bg-light rounded border">
                <h5 class="fw-bold mb-2">Materi Pembelajaran</h5>

                <a href="{{ asset('materi/' . $materi->file) }}"
                   target="_blank"
                   class="btn btn-primary">
                    <i class="bi bi-file-earmark-text"></i> Buka Materi
                </a>
            </div>
        @endif

        <a href="{{ route('murid.kursus') }}" class="btn btn-secondary mt-4">
            <i class="bi bi-arrow-left"></i> Kembali ke daftar kursus
        </a>
    </div>
@endsection