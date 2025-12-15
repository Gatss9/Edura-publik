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

                <a href="{{ asset( 'storage/'. $materi->file) }}"
                   target="_blank"
                   class="btn btn-primary">
                    <i class="bi bi-file-earmark-text"></i> Buka Materi
                </a>
            </div>
        @endif

        <a href="{{ route('murid.kursus') }}" class="btn btn-secondary mt-4">
            <i class="bi bi-arrow-left"></i> Kembali ke daftar kursus
        </a>

        {{-- ========================= KOMENTAR (YouTube-style) ========================= --}}
<div class="mt-5">
    <h4 class="fw-bold mb-3">
        Komentar
        @isset($komentars)
            <span class="text-muted">({{ $komentars->total() }})</span>
        @endisset
    </h4>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Form komentar utama --}}
    <form method="POST" action="{{ route('murid.materi.komentar.store', $materi->id) }}">
        @csrf
        <div class="mb-2">
            <textarea name="komentar"
                      class="form-control @error('komentar') is-invalid @enderror"
                      rows="3"
                      placeholder="Tulis komentar...">{{ old('komentar') }}</textarea>
            @error('komentar')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button class="btn btn-primary" type="submit">
            <i class="bi bi-send"></i> Kirim
        </button>
    </form>

    {{-- List komentar utama --}}
    <div class="mt-4">
        @forelse ($komentars as $k)
            <div class="border rounded p-3 mb-3 bg-white">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <strong>{{ $k->user->name ?? 'User' }}</strong>
                        <div class="text-muted small">
                            {{ optional($k->created_at)->diffForHumans() }}
                        </div>
                    </div>
                </div>

                <div class="mt-2">
                    {{ $k->komentar }}
                </div>

                {{-- Form balas (toggle) --}}
                <details class="mt-2">
                    <summary class="text-primary" style="cursor:pointer;">
                        Balas
                    </summary>

                    <form method="POST" action="{{ route('murid.komentar.reply', $k->id) }}" class="mt-2">
                        @csrf
                        <textarea name="komentar" class="form-control" rows="2" placeholder="Tulis balasan..."></textarea>
                        <button class="btn btn-sm btn-outline-primary mt-2" type="submit">
                            Kirim Balasan
                        </button>
                    </form>
                </details>

                {{-- Replies --}}
                @if ($k->replies && $k->replies->count())
                    <div class="mt-3 ms-4">
                        @foreach ($k->replies as $r)
                            <div class="border rounded p-2 mb-2 bg-light">
                                <div class="d-flex justify-content-between">
                                    <strong>{{ $r->user->name ?? 'User' }}</strong>
                                    <small class="text-muted">{{ optional($r->created_at)->diffForHumans() }}</small>
                                </div>
                                <div class="mt-1">
                                    {{ $r->komentar }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @empty
            <p class="text-muted">Belum ada komentar. Jadilah yang pertama!</p>
        @endforelse

        {{ $komentars->links() }}
    </div>
</div>

    </div>
@endsection