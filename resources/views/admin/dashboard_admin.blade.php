@extends('admin.layout')

@section('content')

<h2 class="fw-bold mb-4"><i class="bi bi-speedometer2 me-2"></i> Statistik Web</h2>

<div class="row g-4 mb-4">

    <div class="col-md-4">
        <div class="card shadow p-4 border-0 rounded-3">
            <h6 class="text-muted">Total Pengguna</h6>
            <h2 class="fw-bold text-primary">{{ $totalUsers }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow p-4 border-0 rounded-3">
            <h6 class="text-muted">Total Tutor</h6>
            <h2 class="fw-bold text-success">{{ $totalTutor }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow p-4 border-0 rounded-3">
            <h6 class="text-muted">Total Siswa</h6>
            <h2 class="fw-bold text-orange">{{ $totalSiswa }}</h2>
        </div>
    </div>

</div>

<div class="row g-4 mb-4">

    <div class="col-md-6">
        <div class="card shadow p-4 border-0 rounded-3">
            <h6 class="text-muted">Total Komentar</h6>
            <h2 class="fw-bold text-success">{{ $totalKomentar }}</h2>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow p-4 border-0 rounded-3">
            <h6 class="text-muted">Materi Dipublikasikan</h6>
            <h2 class="fw-bold text-info">{{ $totalMateriPublish }}</h2>
        </div>
    </div>

</div>

<div class="card shadow p-4 border-0 rounded-3">
    <h5 class="fw-bold mb-3">Statistik Materi (6 Bulan)</h5>
    <canvas id="chartMateri" height="120"></canvas>
</div>

@endsection