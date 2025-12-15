@extends('layouts.murid')

@section('title', 'Komentar Saya | EDURA')

@section('content')
<div class="container py-5 mt-5">
  <h2 class="fw-bold mb-4">Komentar Saya</h2>

  @forelse ($komentarSaya as $k)
    <div class="border rounded p-3 mb-3 bg-white">
      <div class="d-flex justify-content-between">
        <div>
          <div class="fw-bold">
            {{ $k->materi->judul ?? 'Materi tidak ditemukan' }}
          </div>

          <div class="text-muted small">
            {{ optional($k->created_at)->diffForHumans() }}
            @if($k->parent_id)
              · Balasan untuk: <strong>{{ optional(optional($k->parent)->user)->name ?? 'User' }}</strong>
            @else
              · Komentar utama
            @endif
          </div>
        </div>

        @if($k->materi)
          <a href="{{ route('murid.kursus.detail', $k->materi->id) }}"  class="btn btn-sm btn-outline-primary d-inline-flex justify-content-center align-items-center"
            style="min-width: 120px;"> Lihat Materi
          </a>
        @endif
      </div>

      <div class="mt-2">
        {{ $k->komentar }}
      </div>
    </div>
  @empty
    <p class="text-muted">Kamu belum pernah menulis komentar.</p>
  @endforelse

  {{ $komentarSaya->links() }}
</div>
@endsection
