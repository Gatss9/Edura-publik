@extends('admin.layout')

@section('content')
<div class="container py-4">
  <h3 class="fw-bold mb-3">Kelola Tutor</h3>

  <div class="card p-3">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Status</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($tutors as $t)
            <tr>
              <td>{{ $t->name }}</td>
              <td>{{ $t->email }}</td>
              <td>{{ $t->status }}</td>
              <td class="text-end">
                <a href="{{ route('admin.tutor.kursus.form', $t->id) }}" class="btn btn-sm btn-primary">
                  Atur Kursus
                </a>
              </td>
            </tr>
          @empty
            <tr><td colspan="4" class="text-muted">Belum ada tutor.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{ $tutors->links() }}
  </div>
</div>
@endsection
