@extends('layouts.murid')

@section('title', 'Detail Kursus | EDURA')

@section('content')
<div class="container py-5 mt-5">
  <h2 class="fw-bold">{{ $kursus->nama_kursus }}</h2>
  <p class="text-muted">{{ $kursus->deskripsi }}</p>

  <hr class="my-4">

  <h4 class="fw-bold">Daftar Materi</h4>

  @forelse($kursus->materi as $m)
    <div class="border rounded p-3 mb-2">
      <div class="fw-bold">{{ $m->judul }}</div>
      <div class="text-muted small">{{ $m->kategori }}</div>

      {{-- NAH TOMBOL "Buka Materi" ADA DI SINI --}}
      <a href="{{ route('murid.materi.detail', $m->id) }}"
         class="btn btn-sm btn-primary mt-2">
        Buka Materi
      </a>
    </div>
  @empty
    <p class="text-muted">Belum ada materi untuk kursus ini.</p>
  @endforelse

  <a href="{{ route('murid.kursus') }}" class="btn btn-secondary mt-4">Kembali</a>
</div>
@endsection
