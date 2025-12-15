@extends('tutor.layout')

@section('content')

<h2 class="fw-bold mb-4">
    <i class="bi bi-journal-text me-2"></i> Daftar Materi Saya
</h2>

{{-- =============================
     Statistik Ringkas
============================= --}}
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3">
            <h6 class="text-muted mb-1">Total Materi</h6>
            <h3 class="fw-bold text-orange">{{ $total }}</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3">
            <h6 class="text-muted mb-1">Published</h6>
            <h3 class="fw-bold text-success">{{ $published }}</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3">
            <h6 class="text-muted mb-1">Pending Review</h6>
            <h3 class="fw-bold text-warning">{{ $pending }}</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3">
            <h6 class="text-muted mb-1">Rejected</h6>
            <h3 class="fw-bold text-danger">{{ $rejected }}</h3>
        </div>
    </div>
</div>

{{-- =============================
        Card Container
============================= --}}
<div class="card shadow-sm border-0">
    <div class="card-body p-4">

        {{-- Alert --}}
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        {{-- ===========================
                 FILTER
        ============================ --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <input type="text" id="searchInput" class="form-control p-3" placeholder="Cari nama materi…">
            </div>

            <div class="col-md-3">
                <select id="filterKategori" class="form-select p-3">
                    <option value="">Semua Kategori</option>
                    <option>Pemrograman</option>
                    <option>Matematika</option>
                    <option>Desain Grafis</option>
                    <option>Bahasa Inggris</option>
                </select>
            </div>

            <div class="col-md-3">
                <select id="filterStatus" class="form-select p-3">
                    <option value="">Semua Status</option>
                    <option>Published</option>
                    <option>Pending</option>
                    <option>Rejected</option>
                </select>
            </div>

            <div class="col-md-2 text-end">
                <a href="{{ route('tutor.upload') }}" class="btn btn-orange w-100">
                    <i class="bi bi-plus-circle me-2"></i> Upload Baru
                </a>
            </div>
        </div>

        {{-- ===========================
                 TABLE
        ============================ --}}
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="materiTable">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Materi</th>
                        <th>Kategori</th>
                        <th>Tanggal Upload</th>
                        <th>Status</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($materiList as $materi)
                    <tr>
                        {{-- nomor urut lintas halaman --}}
                        <td>{{ $materiList->firstItem() + $loop->index }}</td>

                        {{-- judul (kolom di DB) --}}
                        <td class="fw-semibold">{{ $materi->judul }}</td>

                        <td>{{ $materi->kategori }}</td>

                        {{-- gunakan created_at (bukan tanggal_upload) --}}
                        <td>{{ optional($materi->created_at)->format('Y-m-d') }}</td>

                        <td>
                            @php $stat = strtolower($materi->status ?? 'pending'); @endphp
                            @if ($stat === 'published')
                                <span class="badge bg-success px-3 py-2">Published</span>
                            @elseif ($stat === 'rejected')
                                <span class="badge bg-danger px-3 py-2">Rejected</span>
                            @else
                                <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                            @endif
                        </td>

                        <td>
                            {{-- <button class="btn btn-sm btn-info text-white me-2"
                                    data-bs-toggle="modal"
                                    data-bs-target="#detailModal{{ $materi->id }}">
                                <i class="bi bi-eye"></i>
                            </button> --}}

                            <a href="{{ route('tutor.materi.edit', $materi->id) }}" class="btn btn-sm btn-warning me-2">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <button class="btn btn-sm btn-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal{{ $materi->id }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>

                    {{-- ==================================
                          MODAL DETAIL MATERI
                    =================================== --}}
                    <div class="modal fade" id="detailModal{{ $materi->id }}">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content rounded-4">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Detail Materi</h5>
                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body p-4">
                                    <h5 class="fw-bold">{{ $materi->judul }}</h5>
                                    <p class="text-muted">{{ $materi->kategori }}</p>

                                    <hr>

                                    <p><strong>Status:</strong> {{ $materi->status }}</p>
                                    <p><strong>Tanggal Upload:</strong> {{ optional($materi->created_at)->format('Y-m-d H:i') }}</p>

                                    <div class="mt-3">
                                        <strong>Deskripsi:</strong>
                                        <p class="mt-2">{{ $materi->deskripsi ?? 'Belum ada deskripsi.' }}</p>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ==================================
                          MODAL KONFIRMASI HAPUS
                    =================================== --}}
                    <div class="modal fade" id="deleteModal{{ $materi->id }}">
                        <div class="modal-dialog">
                            <div class="modal-content rounded-4">
                                <div class="modal-header bg-danger text-white">
                                    <h5 class="modal-title">Hapus Materi?</h5>
                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    Anda yakin ingin menghapus materi:
                                    <strong>{{ $materi->judul }}</strong>?
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <form action="#" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger px-4">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada materi yang Anda unggah.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- pagination links --}}
        <div class="mt-3">
            {{ $materiList->links() }}
        </div>

    </div>
</div>

{{-- ===========================
      SCRIPT FILTER TABEL
=========================== --}}
<script>
    const searchInput = document.getElementById("searchInput");
    const filterKategori = document.getElementById("filterKategori");
    const filterStatus = document.getElementById("filterStatus");
    const rows = document.querySelectorAll("#materiTable tbody tr");

    function filterTable() {
        const search = searchInput.value.toLowerCase();
        const kategori = filterKategori.value.toLowerCase();
        const status = filterStatus.value.toLowerCase();

        rows.forEach(row => {
            const nama = row.children[1].innerText.toLowerCase(); // kolom judul
            const kat  = row.children[2].innerText.toLowerCase();
            const stat = row.children[4].innerText.toLowerCase();

            row.style.display =
                (nama.includes(search)) &&
                (kategori === "" || kat.includes(kategori)) &&
                (status === "" || stat.includes(status))
                ? "" : "none";
        });
    }

    searchInput.addEventListener("keyup", filterTable);
    filterKategori.addEventListener("change", filterTable);
    filterStatus.addEventListener("change", filterTable);
</script>

@endsection
