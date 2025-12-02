@extends('validator.layout')

@section('content')

<h2 class="fw-bold mb-4">
    <i class="bi bi-info-circle me-2"></i> Detail Materi
</h2>

<div class="row">

    <!-- =======================
         PREVIEW AREA
    ======================== -->
    <div class="col-md-8">

        <div class="card shadow-sm border-0 mb-4 p-4">
            <h4 class="fw-bold text-orange">{{ $materi->judul }}</h4>
            <p class="text-muted">Tutor: {{ $materi->tutor->name }}</p>

            {{-- STATUS --}}
            <p>
                <strong>Status:</strong><br>

                @php $st = strtolower($materi->status); @endphp

                @if ($st === 'published')
                    <span class="badge bg-success">Published</span>
                @elseif ($st === 'rejected')
                    <span class="badge bg-danger">Rejected</span>
                @elseif ($st === 'pending')
                    <span class="badge bg-warning text-dark">Pending</span>
                @else
                    <span class="badge bg-secondary">{{ $materi->status }}</span>
                @endif
            </p>

            {{-- ALASAN PENOLAKAN --}}
            @if ($materi->status === 'Rejected' && $materi->alasan_tolak)
                <div class="alert alert-danger">
                    <strong>Alasan Penolakan:</strong><br>
                    {{ $materi->alasan_tolak }}
                </div>
            @endif

            <hr>

            {{-- PREVIEW FILE --}}
            <h5 class="fw-bold mb-3">Preview Materi</h5>

            @php
                $ext = strtolower(pathinfo($materi->file, PATHINFO_EXTENSION));
            @endphp

            {{-- PDF --}}
            @if ($ext === 'pdf')
                <iframe 
                    src="{{ asset('materi/' . $materi->file) }}" 
                    width="100%" 
                    height="500px" 
                    class="border rounded">
                </iframe>

            {{-- VIDEO --}}
            @elseif (in_array($ext, ['mp4','mkv','webm']))
                <video width="100%" height="400" controls class="rounded">
                    <source src="{{ asset('materi/' . $materi->file) }}">
                </video>

            {{-- FILE LAIN --}}
            @else
                <div class="alert alert-info">
                    <i class="bi bi-file-earmark fs-3 me-2"></i>
                    Tidak dapat mempreview file ini.<br>
                    <small>Namun Anda masih bisa mendownloadnya.</small>
                </div>
            @endif

            {{-- DOWNLOAD --}}
            <a href="{{ asset('materi/' . $materi->file) }}" 
               download 
               class="btn btn-secondary mt-3">
               <i class="bi bi-download"></i> Download Materi
            </a>

        </div>
    </div>

    <!-- =======================
         PANEL INFORMASI
    ======================== -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 p-4">

            <h5 class="fw-bold">Informasi Materi</h5>

            <p class="mt-3">
                <strong>Kategori:</strong><br>
                {{ $materi->kategori }}
            </p>

            <p>
                <strong>Deskripsi:</strong><br>
                {{ $materi->deskripsi ?? '-' }}
            </p>

            <p>
                <strong>Tanggal Upload:</strong><br>
                {{ $materi->created_at->format('d M Y • H:i') }}
            </p>

            <p>
                <strong>Terakhir Validasi:</strong><br>
                {{ $materi->updated_at->format('d M Y • H:i') }}
            </p>

            <a href="{{ route('validator.riwayat') }}" 
               class="btn btn-outline-dark mt-3 w-100">
               <i class="bi bi-arrow-left"></i> Kembali ke Riwayat
            </a>

        </div>
    </div>

</div>

@endsection