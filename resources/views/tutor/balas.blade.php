@extends('tutor.layout')

@section('content')

<h2 class="fw-bold mb-4">
    <i class="bi bi-chat-dots me-2"></i> Balas Komentar
</h2>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">

        {{-- Informasi Materi --}}
        <h4 class="fw-bold text-orange mb-2">{{ $materi->judul }}</h4>
        <p class="text-muted">{{ $materi->deskripsi }}</p>
        <hr>

        {{-- KOMENTAR UTAMA --}}
        <div class="mb-4">
            <h5 class="fw-bold">Komentar dari Siswa</h5>

            <div class="border rounded p-3 mt-3 bg-light">
                <div class="d-flex justify-content-between">
                    <strong>{{ $komentar->user->name }}</strong>
                    <span class="small text-muted">{{ $komentar->created_at->diffForHumans() }}</span>
                </div>

                <p class="mt-2">{{ $komentar->komentar }}</p>
            </div>
        </div>

        <hr>

        {{-- FORM BALAS --}}
        <h5 class="fw-bold mb-3">Balas Komentar</h5>

        <form action="{{ route('tutor.kirimBalasan', $komentar->id) }}" method="POST" class="mb-4">
            @csrf

            <textarea name="komentar" class="form-control p-3 mb-3"
                      rows="3" placeholder="Tulis balasan Anda..." required></textarea>

            <button class="btn btn-orange fw-semibold px-4">
                <i class="bi bi-reply-fill me-1"></i> Kirim Balasan
            </button>
        </form>

        <hr>

        {{-- DAFTAR BALASAN --}}
        <h5 class="fw-bold mb-3">Balasan Anda</h5>

        @forelse ($komentar->replies as $reply)
            <div class="border rounded p-3 mb-3 bg-white">

                <div class="d-flex justify-content-between">
                    <div>
                        <strong>{{ $reply->user->name }}</strong>
                        <small class="text-muted">(Tutor)</small>
                    </div>

                    <span class="small text-muted">
                        {{ $reply->created_at->format('d M Y • H:i') }}
                    </span>
                </div>

                <p class="mt-2 mb-0">{{ $reply->komentar }}</p>
            </div>
        @empty
            <p class="text-muted">Belum ada balasan dari Anda.</p>
        @endforelse

    </div>
</div>

@endsection