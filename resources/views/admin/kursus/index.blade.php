@extends('admin.layout')

@section('content')
<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h3 class="fw-bold mb-0">Kelola Kursus</h3>
    <a href="{{ route('admin.kursus.create') }}" class="btn btn-primary btn-sm">
      + Tambah Kursus
    </a>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="card p-3">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Nama Kursus</th>
            <th>Kategori</th>
            <th>Tingkatan</th>
            <th>Tgl Dibuat</th>
          </tr>
        </thead>
        <tbody>
          @forelse($kursus as $k)
            <tr>
              <td>{{ $k->nama_kursus }}</td>
              <td>{{ $k->kategori }}</td>
              <td>{{ $k->tingkatan }}</td>
              <td>{{ $k->tgl_dibuat }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-muted">Belum ada kursus.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{ $kursus->links() }}
  </div>
</div>
@endsection