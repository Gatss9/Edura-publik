@extends('tutor.layout')

@section('content')

<div class="container-fluid mt-2">

    <!-- Title -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-orange">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard Tutor
        </h2>
    </div>

    <!-- ===== Statistik Utama ===== -->
    <div class="row g-4">

        <div class="col-md-3">
            <div class="card shadow-sm p-3 border-0 rounded-4">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted small">Total Materi</h6>
                        <h2 class="fw-bold text-orange">{{ $totalMateri }}</h2>
                    </div>
                    <div class="icon bg-orange-light p-3 rounded-3">
                        <i class="bi bi-journal-text fs-3 text-orange"></i>
                    </div>
                </div>
                <p class="text-muted small mb-0">Materi yang telah di-upload</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-3 border-0 rounded-4">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted small">Siswa Aktif</h6>
                        <h2 class="fw-bold text-primary">{{ $totalSiswa }}</h2>
                    </div>
                    <div class="icon bg-primary-light p-3 rounded-3">
                        <i class="bi bi-people fs-3 text-primary"></i>
                    </div>
                </div>
                <p class="text-muted small mb-0">Siswa yang mengikuti materi Anda</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-3 border-0 rounded-4">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted small">Komentar Baru</h6>
                        <h2 class="fw-bold text-success">{{ $totalKomentar }}</h2>
                    </div>
                    <div class="icon bg-success-light p-3 rounded-3">
                        <i class="bi bi-chat-left-text fs-3 text-success"></i>
                    </div>
                </div>
                <p class="text-muted small mb-0">Feedback terbaru siswa</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-3 border-0 rounded-4">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted small">Materi Pending</h6>
                        <h2 class="fw-bold text-danger">{{ $materiPending }}</h2>
                    </div>
                    <div class="icon bg-danger-light p-3 rounded-3">
                        <i class="bi bi-hourglass-split fs-3 text-danger"></i>
                    </div>
                </div>
                <p class="text-muted small mb-0">Menunggu publikasi admin</p>
            </div>
        </div>

    </div>


    <!-- ===== Row Grafik & Materi Populer ===== -->
    <div class="row mt-5">

        <!-- Grafik Aktivitas -->
        <div class="col-md-8">
            <div class="card shadow-sm p-4 border-0 rounded-4">
                <div class="d-flex justify-content-between">
                    <h5 class="fw-bold">Aktivitas 7 Hari Terakhir</h5>
                    <i class="bi bi-graph-up-arrow fs-4 text-orange"></i>
                </div>
                <canvas id="chartActivity" height="120"></canvas>
            </div>
        </div>

        <!-- Materi Terpopuler -->
        <div class="col-md-4">
            <div class="card shadow-sm p-4 border-0 rounded-4">
                <h5 class="fw-bold mb-3">Materi Terpopuler</h5>

                <ul class="list-group">
                    @foreach($popularMateri as $m)
                    <li class="list-group-item d-flex justify-content-between">
                        {{ $m->judul }}
                        <span class="badge bg-primary">{{ $m->views }} views</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>


    <!-- ===== Performa Tutor ===== -->
    <div class="row mt-5">
        <div class="col-md-12">
            <div class="card shadow-sm p-4 border-0 rounded-4">

                <h5 class="fw-bold mb-4">Performa Tutor</h5>

                <div class="row text-center">

                    <div class="col-md-4 mb-3">
                        <h2 class="fw-bold text-warning">{{ $ratingTutor }}/5</h2>
                        <p class="text-muted small">Rating dari siswa</p>
                    </div>

                    <div class="col-md-4 mb-3">
                        <h2 class="fw-bold text-success">{{ $materiDisetujui }}</h2>
                        <p class="text-muted small">Materi Disetujui Admin</p>
                    </div>

                    <div class="col-md-4 mb-3">
                        <h2 class="fw-bold text-primary">{{ $followers }}</h2>
                        <p class="text-muted small">Pengikut Tutor</p>
                    </div>

                </div>

            </div>
        </div>
    </div>


    <!-- ===== Aktivitas Terbaru ===== -->
    <div class="row mt-5">
        <div class="col-md-8">
            <div class="card shadow-sm p-4 border-0 rounded-4">
                <h5 class="fw-bold mb-4">Aktivitas Terbaru</h5>

                @foreach($komentarTerbaru as $kom)
                <div class="mb-3 pb-3 border-bottom">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $kom->nama_siswa }}</strong>
                        <span class="text-muted small">{{ $kom->waktu }}</span>
                    </div>
                    <p class="text-muted small mb-1">Materi: <strong>{{ $kom->materi }}</strong></p>
                    <p>{{ $kom->komentar }}</p>
                </div>
                @endforeach

            </div>
        </div>

        <!-- Notifikasi -->
        <div class="col-md-4">
            <div class="card shadow-sm p-4 border-0 rounded-4">
                <h5 class="fw-bold mb-3">Notifikasi</h5>

                <ul class="list-group small">
                    @foreach($notifikasi as $n)
                    <li class="list-group-item">
                        <i class="bi bi-bell-fill text-orange me-2"></i>
                        {{ $n->pesan }}
                    </li>
                    @endforeach
                </ul>

            </div>
        </div>
    </div>

</div>


<!-- ChartJS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('chartActivity');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                label: 'Materi Di-upload',
                data: {!! json_encode($chartData) !!},
                borderColor: "#ff7a00",
                backgroundColor: "rgba(255,122,0,0.2)",
                borderWidth: 3,
                tension: 0.4
            }]
        }
    });
</script>

@endsection