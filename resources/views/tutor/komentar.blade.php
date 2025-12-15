@extends('tutor.layout')

@section('content')

<h2 class="fw-bold mb-4">
    <i class="bi bi-chat-dots me-2"></i> Komentar Siswa
</h2>

{{-- =============================
        FILTER & SEARCH
============================= --}}
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">

        <div class="row g-3">

            {{-- Search --}}
            <div class="col-md-4">
                <input id="searchInput" type="text" class="form-control p-3"
                       placeholder="Cari komentar, nama siswa, atau materi...">
            </div>

            {{-- Filter Materi --}}
            <div class="col-md-4">
                <select id="filterMateri" class="form-select p-3">
                    <option value="">Semua Materi</option>
                    @foreach($komentar->pluck('materi')->unique() as $m)
                        <option value="{{ strtolower($m) }}">{{ $m }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Waktu --}}
            <div class="col-md-4">
                <select id="filterWaktu" class="form-select p-3">
                    <option value="">Semua Waktu</option>
                    <option value="1">Hari Ini</option>
                    <option value="7">7 Hari Terakhir</option>
                    <option value="30">30 Hari Terakhir</option>
                </select>
            </div>

        </div>

    </div>
</div>

{{-- =============================
        LIST KOMENTAR
============================= --}}
<div id="komentarList">

    @forelse($komentar as $k)

    <div class="card shadow-sm border-0 mb-4 komentar-item"
         data-nama="{{ strtolower($k->users->name ??'') }}"
         data-materi="{{ strtolower($k->materi->judul ??'') }}"
         data-waktu="{{ $k->created_at->diffInDays(now()) }}"
    >

        <div class="card-body p-4">

            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h5 class="fw-bold mb-1">{{ $k->nama_siswa }}</h5>
                    <p class="text-muted mb-1 small">
                        <i class="bi bi-journal-text"></i> Materi: <strong>{{ $k->materi }}</strong>
                    </p>
                </div>

                {{-- Badge Waktu --}}
                <span class="badge bg-secondary">
                    {{ $k->created_at->diffForHumans() }}
                </span>
            </div>

            {{-- Komentar --}}
            <p class="mt-3">{{ $k->komentar }}</p>

            <div class="mt-3 d-flex gap-2">

                {{-- Tombol Balas (UI saja) --}}
                <button class="btn btn-sm border-1 btn-outline-warning px-3"
                        data-bs-toggle="modal" data-bs-target="#balasModal{{ $loop->index }}">
                    <i class="bi bi-reply"></i> Balas
                </button>

                {{-- Lihat Detail --}}
                <button class="btn btn-sm btn-outline-secondary px-3"
                        data-bs-toggle="modal" data-bs-target="#detailModal{{ $loop->index }}">
                    <i class="bi bi-eye"></i> Detail
                </button>

            </div>

        </div>

    </div>

    {{-- =============================
            MODAL DETAIL
    ============================== --}}
    <div class="modal fade" id="detailModal{{ $loop->index }}">
        <div class="modal-dialog modal-lg">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Detail Komentar</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4">
                    <h5 class="fw-bold">{{ $k->nama_siswa }}</h5>
                    <p class="text-muted">{{ $k->materi }}</p>
                    <hr>
                    <p>{{ $k->komentar }}</p>
                    <p class="text-muted small">{{ $k->created_at->format('d M Y H:i') }}</p>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>


    {{-- =============================
            MODAL BALAS KOMENTAR
    ============================== --}}
    <div class="modal fade" id="balasModal{{ $loop->index }}">
        <div class="modal-dialog">
            <div class="modal-content rounded-4">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Balas Komentar</h5>
                    <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form>
                    <div class="modal-body">
                        <label class="fw-bold">Balasan untuk {{ $k->nama_siswa }}</label>
                        <textarea class="form-control mt-2" rows="4"
                                  placeholder="Tulis balasan Anda..."></textarea>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-primary">Kirim Balasan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @empty

    <p class="text-center text-muted mt-5">Belum ada komentar dari siswa.</p>

    @endforelse

</div>

{{-- =============================
        SCRIPT FILTER
============================= --}}
<script>
    const rows = document.querySelectorAll('.komentar-item');

    document.getElementById('searchInput').addEventListener('keyup', filterKomentar);
    document.getElementById('filterMateri').addEventListener('change', filterKomentar);
    document.getElementById('filterWaktu').addEventListener('change', filterKomentar);

    function filterKomentar() {
        const search = document.getElementById('searchInput').value.toLowerCase();
        const materi = document.getElementById('filterMateri').value;
        const waktu = document.getElementById('filterWaktu').value;

        rows.forEach(row => {
            const namaSiswa = row.dataset.nama;
            const materiRow = row.dataset.materi;
            const usiaKomentar = parseInt(row.dataset.waktu);

            const cocokSearch =
                namaSiswa.includes(search) || materiRow.includes(search);

            const cocokMateri =
                materi === "" || materiRow === materi;

            const cocokWaktu =
                waktu === "" || usiaKomentar <= parseInt(waktu);

            row.style.display =
                cocokSearch && cocokMateri && cocokWaktu
                ? "" : "none";
        });
    }
</script>

@endsection