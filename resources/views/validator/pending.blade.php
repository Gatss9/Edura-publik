@extends('validator.layout')

@section('content')

<h2 class="fw-bold mb-4">
    <i class="bi bi-hourglass-split me-2"></i> Materi Pending
</h2>

<div class="card shadow border-0">
    <div class="card-body">

        <table class="table table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th>ID</th>
                    <th>Judul</th>
                    <th>Tutor</th>
                    <th>Status</th>
                    <th>Tanggal Upload</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($pendingMateri as $m)
                <tr>
                    <td>{{ $m->id }}</td>
                    <td class="fw-semibold">{{ $m->judul }}</td>
                    <td>{{ $m->tutor->name }}</td>

                    {{-- STATUS (format tutor) --}}
                    <td>
                        <span class="badge bg-warning text-dark px-3 py-2">
                            Pending
                        </span>
                    </td>

                    <td>{{ $m->created_at->format('d M Y') }}</td>

                    <td>
                        <a href="{{ route('validator.preview', $m->id) }}"
                            class="btn btn-sm btn-primary">
                            <i class="bi bi-eye"></i> Review
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>

    </div>
</div>

@endsection