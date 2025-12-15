@extends('layouts.admin')

@section('content')
<div class="container py-4">
  <h3 class="fw-bold">Atur Kursus Tutor: {{ $tutor->name }}</h3>
  <p class="text-muted mb-3">Centang kursus yang boleh diajar tutor ini.</p>

  <form method="POST" action="{{ route('admin.tutor.kursus.save', $tutor->id) }}">
    @csrf

    <div class="card p-3">
      @forelse($kursus as $k)
        <div class="form-check">
          <input class="form-check-input"
                 type="checkbox"
                 name="id_kursus[]"
                 value="{{ $k->id_kursus }}"
                 id="k{{ $k->id_kursus }}"
                 {{ in_array($k->id_kursus, $assigned) ? 'checked' : '' }}>
          <label class="form-check-label" for="k{{ $k->id_kursus }}">
            {{ $k->nama_kursus }}
            <span class="text-muted">({{ $k->kategori ?? '-' }})</span>
          </label>
        </div>
      @empty
        <div class="text-muted">Belum ada kursus. Tambahkan kursus dulu.</div>
      @endforelse
    </div>

    <button class="btn btn-primary mt-3">Simpan</button>
    <a href="{{ route('admin.tutor.index') }}" class="btn btn-secondary mt-3">Kembali</a>
  </form>
</div>
@endsection
