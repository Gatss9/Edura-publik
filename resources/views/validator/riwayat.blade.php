@extends('validator.layout')

@section('content')

<h2 class="fw-bold mb-4">
    <i class="bi bi-clock-history me-2"></i> Riwayat Validasi Materi
</h2>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <table class="table table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th>ID</th>
                    <th>Judul</th>
                    <th>Tutor</th>
                    <th>Status</th>
                    <th>Alasan Penolakan</th>
                    <th>Tanggal Validasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($riwayat as $r)
                <tr>
                    <td>{{ $r->id }}</td>
                    <td class="fw-semibold">{{ $r->judul }}</td>
                    <td>{{ $r->tutor->name }}</td>

                    {{-- STATUS COLOR MATCH TUTOR VERSION --}}
                    <td>
                        @php $st = strtolower($r->status); @endphp

                        @if ($st === 'published')
                            <span class="badge bg-success">Published</span>

                        @elseif ($st === 'rejected')
                            <span class="badge bg-danger">Rejected</span>

                        @elseif ($st === 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>

                        @else
                            <span class="badge bg-secondary">{{ $r->status }}</span>
                        @endif
                    </td>

                    {{-- ALASAN PENOLAKAN --}}
                    <td>
                        @if ($r->status === 'Rejected' && $r->alasan_tolak)
                            <span class="text-danger">{{ $r->alasan_tolak }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>

                    <td>{{ $r->updated_at->format('d M Y • H:i') }}</td>

                    <td>
                        <a href="{{ route('validator.preview', $r->id) }}"
                           class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        Tidak ada riwayat validasi.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection