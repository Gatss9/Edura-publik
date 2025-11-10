@extends('admin.layout')

@section('content')

<div class="container-fluid mt-4">

    {{-- ============================
           NAVBAR ADMIN
    ============================= --}}
    <nav class="navbar navbar-expand-lg bg-white shadow-sm rounded-3 mb-4 px-3">
        <a class="navbar-brand fw-bold text-orange">Admin Panel</a>

        <div class="ms-auto d-flex gap-2">
            <a href="{{ route('admin.pengguna') }}" class="btn btn-outline-primary">
                <i class="bi bi-people-fill me-1"></i> Pantau Pengguna
            </a>

            <a href="{{ route('admin.review') }}" class="btn btn-outline-warning">
                <i class="bi bi-journal-text me-1"></i> Review Materi
            </a>

            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </nav>


    {{-- ============================
            STATISTIK ADMIN
    ============================= --}}
    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm p-3 border-0 rounded-3">
                <h6>Total Pengguna</h6>
                <h2 class="fw-bold text-primary">{{ $totalUsers }}</h2>
                <p class="text-muted small mb-0">Semua akun terdaftar</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3 border-0 rounded-3">
                <h6>Total Tutor</h6>
                <h2 class="fw-bold text-success">{{ $totalTutor }}</h2>
                <p class="text-muted small mb-0">Tutor terverifikasi</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3 border-0 rounded-3">
                <h6>Total Siswa</h6>
                <h2 class="fw-bold text-orange">{{ $totalSiswa }}</h2>
                <p class="text-muted small mb-0">Siswa aktif di platform</p>
            </div>
        </div>

    </div>


    <div class="row g-4 mb-4">

        <div class="col-md-6">
            <div class="card shadow-sm p-3 border-0 rounded-3">
                <h6>Total Materi Dipublikasikan</h6>
                <h2 class="fw-bold text-info">{{ $totalMateri }}</h2>
                <p class="text-muted small mb-0">Materi aktif & tersedia</p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm p-3 border-0 rounded-3">
                <h6>Materi Pending Review</h6>
                <h2 class="fw-bold text-warning">{{ $materiReview }}</h2>
                <p class="text-muted small mb-0">Menunggu persetujuan admin</p>
            </div>
        </div>

    </div>


    {{-- ============================
            GRAFIK STATISTIK
    ============================= --}}
    <div class="row g-4">

        {{-- Grafik Materi Upload --}}
        <div class="col-md-8">
            <div class="card shadow-sm p-4 border-0 rounded-3">
                <h5 class="fw-bold mb-3">Statistik Materi 6 Bulan Terakhir</h5>
                <canvas id="chartMateri" height="120"></canvas>
            </div>
        </div>

        {{-- Keterangan Komentar --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-4 rounded-3">
                <h5 class="fw-bold mb-3">Total Komentar Masuk</h5>
                <h1 class="fw-bold text-success">{{ $totalKomentar }}</h1>
                <p class="text-muted">Komentar siswa pada materi.</p>
            </div>
        </div>

    </div>


    {{-- ============================
            AKTIVITAS ADMIN
    ============================= --}}
    <div class="card shadow-sm border-0 rounded-3 mt-5 mb-5 p-4">
        <h5 class="fw-bold mb-3">Aktivitas Admin</h5>

        <ul class="list-group">
            <li class="list-group-item d-flex justify-content-between align-items-start">
                <div>
                    <strong>Admin melakukan review materi</strong>
                    <p class="text-muted small mb-1">2 jam lalu</p>
                </div>
                <span class="badge bg-secondary">Aktivitas Sistem</span>
            </li>

            <li class="list-group-item d-flex justify-content-between align-items-start">
                <div>
                    <strong>Pembaruan data pengguna</strong>
                    <p class="text-muted small mb-1">5 jam lalu</p>
                </div>
                <span class="badge bg-secondary">Admin</span>
            </li>

            <li class="list-group-item d-flex justify-content-between align-items-start">
                <div>
                    <strong>Peninjauan materi pending</strong>
                    <p class="text-muted small mb-1">1 hari lalu</p>
                </div>
                <span class="badge bg-secondary">Admin</span>
            </li>
        </ul>

    </div>

</div>

{{-- ============================
           SCRIPT CHART
============================= --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const chartMateri = new Chart(document.getElementById('chartMateri'), {
        type: 'line',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                label: 'Materi Di-upload',
                data: {!! json_encode($chartData) !!},
                borderWidth: 2,
                tension: 0.4
            }]
        }
    });
</script>

@endsection