@extends('tutor.layout')

@section('content')
<div class="container-fluid">

    <h2 class="fw-bold mb-4">
        <i class="bi bi-pencil-square me-2"></i> Edit Materi
    </h2>

    <div class="row g-4">

        <!-- ============================
             FORM EDIT MATERI
        =============================-->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">

                    {{-- Notifikasi Error --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Perhatikan kembali input Anda:</strong>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Notifikasi Sukses --}}
                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif

                    <form method="POST"
                          action="{{ route('tutor.materi.update', $materi->id) }}"
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Judul --}}
                        <label class="fw-semibold">Judul Materi</label>
                        <input type="text" name="judul" class="form-control mb-3 p-3"
                               placeholder="Contoh: Belajar Dasar PHP"
                               value="{{ old('judul', $materi->judul) }}" required>

                        {{-- Kategori --}}
                        <label class="fw-semibold">Kategori</label>
                        <select name="kategori" class="form-control mb-3 p-3" required>
                            @php
                                $kategori = old('kategori', $materi->kategori);
                                $opsi = ['Matematika','Bahasa Inggris','Pemrograman','Desain Grafis','UI/UX'];
                            @endphp
                            <option value="" disabled>-- Pilih Kategori --</option>
                            @foreach ($opsi as $o)
                                <option value="{{ $o }}" {{ $kategori === $o ? 'selected' : '' }}>
                                    {{ $o }}
                                </option>
                            @endforeach
                            {{-- jika kategori lama tidak ada di list, tetap tampilkan --}}
                            @if($kategori && !in_array($kategori, $opsi))
                                <option value="{{ $kategori }}" selected>{{ $kategori }}</option>
                            @endif
                        </select>

                        {{-- Deskripsi --}}
                        <label class="fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control mb-3 p-3"
                                  placeholder="Tulis ringkasan materi..." rows="5">{{ old('deskripsi', $materi->deskripsi) }}</textarea>

                        {{-- Status --}}
                        {{-- Status (Hanya Validator yang bisa mengubah) --}}
                        <label class="fw-semibold">Status Materi</label>
                        <input type="text" class="form-control mb-3 p-3 bg-light"
                            value="{{ $materi->status }}" disabled>

                        {{-- Alasan Penolakan (jika ada) --}}
                        @if ($materi->status === 'Ditolak' && $materi->alasan_tolak)
                            <label class="fw-semibold text-danger">Alasan Penolakan</label>
                            <textarea class="form-control mb-3 p-3 bg-light" disabled>{{ $materi->alasan_tolak }}</textarea>
                        @endif

                        {{--
                        ============================
                        OPSIONAL: hanya aktifkan jika kolom ini ada di DB
                        ============================
                        <label class="fw-semibold">Level Materi</label>
                        @php $level = old('level', $materi->level ?? null); @endphp
                        <select name="level" class="form-control mb-3 p-3">
                            <option value="">-- Pilih Level --</option>
                            <option value="Pemula"   {{ $level==='Pemula' ? 'selected' : '' }}>Pemula</option>
                            <option value="Menengah" {{ $level==='Menengah' ? 'selected' : '' }}>Menengah</option>
                            <option value="Mahir"    {{ $level==='Mahir' ? 'selected' : '' }}>Mahir</option>
                        </select>

                        <label class="fw-semibold">Durasi Belajar (Menit)</label>
                        <input type="number" name="durasi" class="form-control mb-3 p-3"
                               value="{{ old('durasi', $materi->durasi ?? null) }}" placeholder="Contoh: 45">

                        <label class="fw-semibold">Jenis Materi</label>
                        @php $jenis = old('jenis', $materi->jenis ?? null); @endphp
                        <select name="jenis" class="form-control mb-3 p-3">
                            <option value="">-- Pilih Jenis --</option>
                            <option {{ $jenis==='Video' ? 'selected' : '' }}>Video</option>
                            <option {{ $jenis==='PDF' ? 'selected' : '' }}>PDF</option>
                            <option {{ $jenis==='Modul' ? 'selected' : '' }}>Modul</option>
                            <option {{ $jenis==='Slide Presentasi' ? 'selected' : '' }}>Slide Presentasi</option>
                        </select>
                        --}}

                        {{-- File Saat Ini --}}
                        @if ($materi->file)
                            <div class="mb-3">
                                <label class="fw-semibold d-block">File Saat Ini</label>
                                <a target="_blank" href="{{ asset('materi/'.$materi->file) }}"
                                   class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-file-earmark-text me-2"></i>{{ $materi->file }}
                                </a>
                            </div>
                        @endif

                        {{-- Ganti File (opsional) --}}
                        <label class="fw-semibold">Ganti File (Opsional)</label>
                        <input type="file" name="file_materi" class="form-control mb-3 p-2"
                               accept=".pdf,.mp4,.mkv,.pptx,.docx,.zip">

                        {{-- Preview File Baru (opsional) --}}
                        <div id="previewContainer" class="d-none mt-3">
                            <label class="fw-semibold">Preview</label>
                            <div class="border rounded p-3 bg-light" id="previewBox"></div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <a href="{{ route('tutor.materi') }}" class="btn btn-secondary px-4">
                                <i class="bi bi-arrow-left me-2"></i> Batal
                            </a>
                            <button class="btn btn-orange px-4 fw-semibold">
                                <i class="bi bi-save me-2"></i> Simpan Perubahan
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>

        <!-- ============================
                 PANEL KANAN
        =============================-->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 rounded-4 p-4">
                <h5 class="fw-bold text-orange">
                    <i class="bi bi-info-circle me-2"></i> Tips Edit Materi
                </h5>

                <ul class="mt-3 text-muted small">
                    <li>Gunakan judul yang jelas dan mudah dipahami siswa.</li>
                    <li>Pastikan kategori sesuai agar materi mudah ditemukan.</li>
                    <li>Perbarui deskripsi jika ada perubahan konten.</li>
                    <li>Jika mengunggah file baru, pastikan ukuran & format sesuai.</li>
                </ul>

                <hr>

                <div class="text-center">
                    <img src="{{ asset('assets/img/upload.png') }}" class="img-fluid mb-3" style="max-width: 200px;">
                    <p class="small text-muted">
                        Perubahan akan diterapkan setelah Anda menekan tombol <b>Simpan Perubahan</b>.
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Script Preview File Baru --}}
<script>
    (function() {
        const input = document.querySelector('input[name="file_materi"]');
        if (!input) return;

        input.addEventListener('change', function(e) {
            const file = e.target.files?.[0];
            const previewBox = document.getElementById("previewBox");
            const previewContainer = document.getElementById("previewContainer");

            if (!file) return;
            previewContainer.classList.remove('d-none');

            if (file.type.includes("video")) {
                previewBox.innerHTML = `
                    <video width="100%" controls class="rounded">
                        <source src="${URL.createObjectURL(file)}">
                    </video>`;
            } else {
                previewBox.innerHTML = `
                    <p class="text-muted mb-0">
                        <i class="bi bi-file-earmark-text me-2"></i> ${file.name}
                    </p>`;
            }
        });
    })();
</script>
@endsection