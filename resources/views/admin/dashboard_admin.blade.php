@extends('admin.layout')

@section('content')

<h2 class="fw-bold mb-4">
    <i class="bi bi-speedometer2 me-2"></i> Statistik Web
</h2>

<div class="row g-4 mb-4">

    <div class="col-md-4">
        <div class="card shadow p-4 border-0 rounded-3">
            <h6 class="text-muted mb-1">Total Pengguna</h6>
            <h2 class="fw-bold text-primary mb-0">{{ $totalUsers }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow p-4 border-0 rounded-3">
            <h6 class="text-muted mb-1">Total Tutor</h6>
            <h2 class="fw-bold text-success mb-0">{{ $totalTutor }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow p-4 border-0 rounded-3">
            <h6 class="text-muted mb-1">Total Siswa</h6>
            <h2 class="fw-bold text-warning mb-0">{{ $totalSiswa }}</h2>
        </div>
    </div>

</div>

<div class="row g-4 mb-4">

    <div class="col-md-6">
        <div class="card shadow p-4 border-0 rounded-3">
            <h6 class="text-muted mb-1">Total Komentar</h6>
            <h2 class="fw-bold text-success mb-0">{{ $totalKomentar }}</h2>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow p-4 border-0 rounded-3">
            <h6 class="text-muted mb-1">Materi Dipublikasikan</h6>
            <h2 class="fw-bold text-info mb-0">{{ $totalMateriPublish }}</h2>
        </div>
    </div>

</div>

<div class="card shadow p-4 border-0 rounded-3" style="min-height: 320px;">
    <h5 class="fw-bold mb-3">Statistik Materi (6 Bulan)</h5>
    <div style="height: 260px;">
        <canvas id="chartMateri"></canvas>
    </div>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('chartMateri');
        if (!ctx) return;

        const labels = @json($chartLabels);
        const dataValues = @json($chartData);

        // Kalau semua nilai 0, kita tetap tampilkan chart kosong, tapi tidak error
        new Chart(ctx, {
            type: 'bar', // diganti bar supaya lebih jelas
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Materi Dipublikasikan',
                    data: dataValues,
                    borderWidth: 1,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                },
                plugins: {
                    legend: {
                        display: true
                    }
                }
            }
        });
    });
</script>

@endsection