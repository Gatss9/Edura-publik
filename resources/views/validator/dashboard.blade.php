@extends('validator.layout')

@section('content')

{{-- HEADER --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">
        <i class="bi bi-speedometer2 me-2"></i> Dashboard Validator
    </h2>

    <span class="badge bg-orange text-white px-3 py-2 fs-6">
        Selamat datang, {{ Auth::user()->name }}
    </span>
</div>

{{-- STATISTIK KOTAK --}}
<div class="row g-4 mb-4">

    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3 rounded-4"
             style="background:#FEF3E2;">
            <h6 class="text-muted">Materi Pending</h6>
            <h2 class="fw-bold text-orange">{{ $pending }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3 rounded-4"
             style="background:#E9F7EF;">
            <h6 class="text-muted">Disetujui</h6>
            <h2 class="fw-bold text-success">{{ $disetujui }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3 rounded-4"
             style="background:#fdecea;">
            <h6 class="text-muted">Ditolak</h6>
            <h2 class="fw-bold text-danger">{{ $ditolak }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3 rounded-4"
             style="background:#e8f4fd;">
            <h6 class="text-muted">Total Materi</h6>
            <h2 class="fw-bold text-primary">{{ $pending + $disetujui + $ditolak }}</h2>
        </div>
    </div>

</div>

{{-- GRAFIK 6 BULAN (OPSIONAL) --}}
<div class="card shadow-sm border-0 mb-4 p-4">
    <h5 class="fw-bold mb-3">Aktivitas Validasi 6 Bulan Terakhir</h5>
    <canvas id="chartValidasi" height="120"></canvas>
</div>

{{-- TABEL PENDING TERBARU --}}
<h4 class="fw-bold mb-3">
    <i class="bi bi-hourglass-split me-2"></i> Materi Pending Terbaru
</h4>

<div class="card shadow-sm border-0 mb-3">
    <div class="card-body">

        <table class="table table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th>ID</th>
                    <th>Judul</th>
                    <th>Tutor</th>
                    <th>Tanggal Upload</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pendingMateri as $m)
                <tr>
                    <td>{{ $m->id }}</td>
                    <td>{{ $m->judul }}</td>
                    <td>{{ $m->tutor->name }}</td>
                    <td>{{ $m->created_at->format('d M Y') }}</td>
                    <td>
                        <a class="btn btn-sm btn-primary"
                           href="{{ route('validator.preview', $m->id) }}">
                            <i class="bi bi-eye"></i> Review
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        Tidak ada materi pending saat ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="text-end">
            <a href="{{ route('validator.pending') }}"
               class="btn btn-outline-orange px-4">
                Lihat Semua Pending →
            </a>
        </div>

    </div>
</div>

@endsection

{{-- SCRIPT GRAFIK --}}
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('chartValidasi');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($chartLabels ?? ['Jan','Feb','Mar','Apr','Mei','Jun']) !!},
        datasets: [{
            label: 'Materi Disetujui',
            data: {!! json_encode($chartData ?? [3, 5, 4, 7, 6, 9]) !!},
            borderWidth: 2,
            tension: 0.4
        }]
    }
});
</script>
@endsection