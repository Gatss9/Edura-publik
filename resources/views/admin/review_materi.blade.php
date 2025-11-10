@extends('admin.layout')

@section('content')
<h2 class="fw-bold mb-4"><i class="bi bi-check2-square me-2"></i> Review Materi Pending ({{ count($pendingMateri) }})</h2>

@forelse ($pendingMateri as $materi)
<div class="card shadow-sm border-0 rounded-3 mb-4">
    <div class="card-header bg-warning-subtle fw-bold">
        Materi dari: {{ $materi->tutor }}
    </div>
    <div class="card-body p-4">
        <div class="row">
            {{-- Preview Area (Poin 7) --}}
            <div class="col-md-8">
                <h4 class="fw-bold text-orange">{{ $materi->judul }}</h4>
                <p class="small text-muted">Tanggal Upload: {{ $materi->tanggal_upload }}</p>
                
                <div class="preview-area border rounded p-3 mb-3 bg-light text-center" style="height: 350px;">
                    <p class="text-muted mt-5">
                        <i class="bi bi-file-earmark-{{ $materi->file_type == 'video' ? 'play' : 'pdf' }} fs-1"></i><br>
                        Area Preview {{ strtoupper($materi->file_type) }} / Video Player
                    </p>
                </div>
            </div>

            {{-- Informasi & Aksi (Poin 7) --}}
            <div class="col-md-4">
                <h5 class="fw-bold mb-3">Aksi Admin</h5>
                <div class="card border-0 shadow-sm p-3">
                    <p><strong>Deskripsi:</strong> Materi ini adalah {{ $materi->judul }}. (Deskripsi lengkap dari form upload)</p>
                    <p class="small mb-4 text-danger">Materi ID: {{ $materi->id }}</p>

                    <button class="btn btn-success fw-bold mb-2" onclick="showToast('Materi Disetujui')"><i class="bi bi-check-circle me-2"></i> Setujui Publikasi</button>
                    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalTolak"><i class="bi bi-x-circle me-2"></i> Tolak & Beri Alasan</button>
                </div>
            </div>
        </div>
    </div>
</div>
@empty
<div class="alert alert-success text-center py-5">
    <h4 class="alert-heading">Semua materi telah di-review!</h4>
    <p>Tidak ada materi yang menunggu tindakan saat ini.</p>
</div>
@endforelse


{{-- Modal Tolak (Poin 7) --}}
<div class="modal fade" id="modalTolak" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Tolak Materi</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form>
            <div class="mb-3">
                <label class="form-label">Berikan Alasan Penolakan:</label>
                <textarea class="form-control" rows="4" placeholder="Contoh: Kualitas video buruk atau konten tidak relevan."></textarea>
            </div>
            <button type="submit" class="btn btn-danger w-100">Kirim Penolakan</button>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="liveToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                Aksi berhasil!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<script>
    function showToast(message) {
        const toastEl = document.getElementById('liveToast');
        const toastBody = toastEl.querySelector('.toast-body');
        toastBody.textContent = message;
        const toast = new bootstrap.Toast(toastEl);
        toast.show();
    }
</script>

@endsection