@extends('validator.layout')

@section('content')

<h2 class="fw-bold mb-4">
    <i class="bi bi-file-earmark-text me-2"></i> Review Materi
</h2>

<div class="row">

    {{-- AREA PREVIEW --}}
    <div class="col-md-8">
        <div class="card shadow-sm border-0 p-4 mb-4">

            <h4 class="fw-bold text-orange">{{ $materi->judul }}</h4>
            <p class="text-muted">Upload oleh: {{ $materi->tutor->name }}</p>

            {{-- Jika materi pernah ditolak --}}
            @if ($materi->status === 'Rejected' && $materi->alasan_tolak)
                <div class="alert alert-danger">
                    <strong>Alasan Penolakan Sebelumnya:</strong><br>
                    {{ $materi->alasan_tolak }}
                </div>
            @endif

            {{-- PREVIEW FILE --}}
            <div class="border rounded bg-light p-3 text-center">
            {{-- DIUBAH --}}
                @php
                    $ext = strtolower(pathinfo($materi->file, PATHINFO_EXTENSION));
                    $filePath = asset('storage/' . $materi->file);
                @endphp

                {{-- PDF --}}
                @if ($ext === 'pdf')
                    
                    <embed src="{{ $filePath }}" type="application/pdf"
                           width="100%" height="500px" class="rounded">

                {{-- VIDEO --}}
                @elseif (in_array($ext, ['mp4','mkv']))
                    
                    <video controls width="100%" height="500px" class="rounded">
                        <source src="{{ $filePath }}">
                        Browser Anda tidak mendukung video.
                    </video>

                {{-- FILE TIDAK DAPAT DI-PREVIEW --}}
                @else
                    <div class="p-4">
                        <i class="bi bi-file-earmark-text fs-1"></i>
                        <p class="mt-3 text-muted">
                            Preview tidak tersedia untuk file jenis: <strong>{{ strtoupper($ext) }}</strong>
                        </p>
                        <p class="text-muted">Gunakan tombol download di bawah.</p>
                    </div>
                @endif

            </div>

            {{-- Tombol Download --}}
            <a href="{{ $filePath }}" download class="btn btn-secondary mt-3">
                <i class="bi bi-download"></i> Download Materi
            </a>

        </div>
    </div>

    {{-- PANEL VALIDASI --}}
    <div class="col-md-4">
        <div class="card shadow-sm border-0 p-4">

            <h5 class="fw-bold mb-3">Validasi Materi</h5>

            <p><strong>Deskripsi:</strong><br>{{ $materi->deskripsi }}</p>

            {{-- SETUJUI --}}
            <form method="POST" action="{{ route('validator.setujui', $materi->id) }}">
                @csrf
                <button class="btn btn-success w-100 mb-2 fw-bold">
                    <i class="bi bi-check-circle"></i> Setujui Publikasi
                </button>
            </form>

            {{-- TOLAK --}}
            <button class="btn btn-danger w-100 fw-bold" 
                data-bs-toggle="modal"
                data-bs-target="#modalTolak">
                <i class="bi bi-x-circle"></i> Tolak Materi
            </button>

        </div>
    </div>

</div>

{{-- MODAL TOLAK --}}
<div class="modal fade" id="modalTolak">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('validator.tolak', $materi->id) }}" class="modal-content">
            @csrf

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Alasan Penolakan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <textarea name="alasan" rows="4" class="form-control"
                    placeholder="Contoh: kualitas video kurang baik" required></textarea>
            </div>

            <div class="modal-footer">
                <button class="btn btn-danger w-100">Kirim Penolakan</button>
            </div>

        </form>
    </div>
</div>

@endsection