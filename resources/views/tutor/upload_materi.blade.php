@extends('tutor.layout')

@section('content')

<div class="container-fluid">

    <h2 class="fw-bold mb-4">
        <i class="bi bi-upload me-2"></i> Upload Materi Baru
    </h2>

    <form id="formUploadMateri" method="POST" action="{{ route('materi.store') }}" enctype="multipart/form-data">
        @csrf
    <div class="row g-4">

        <label class="fw-semibold">Kursus</label>
        <select name="id_kursus" class="form-control mb-3 p-3" required>
            <option value="" disabled selected>-- Pilih Kursus --</option>
            
            @foreach($kursus as $k)
            <option value="{{ $k->id_kursus }}"
                {{ old('id_kursus') == $k->id_kursus ? 'selected' : '' }}>
                {{ $k->nama_kursus }}
            </option>
            @endforeach
        </select>
        <!-- ============================
             FORM UPLOAD MATERI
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


                        {{-- Judul --}}
                        <label class="fw-semibold">Judul Materi</label>
                        <input type="text" name="judul" class="form-control mb-3 p-3"
                               placeholder="Contoh: Belajar Dasar PHP" required>

                        {{-- Kategori --}}
                        <label class="fw-semibold">Kategori</label>
                        <select name="kategori" class="form-control mb-3 p-3" required>
                            <option value="" disabled selected>-- Pilih Kategori --</option>
                            <option>Matematika</option>
                            <option>Bahasa Inggris</option>
                            <option>Pemrograman</option>
                            <option>Desain Grafis</option>
                            <option>UI/UX</option>
                        </select>

                        {{-- Level --}}
                        <label class="fw-semibold">Level Materi</label>
                        <select name="level" class="form-control mb-3 p-3" required>
                            <option>Pemula</option>
                            <option>Menengah</option>
                            <option>Mahir</option>
                        </select>

                        {{-- Durasi --}}
                        <label class="fw-semibold">Durasi Belajar (Menit)</label>
                        <input type="number" name="durasi" class="form-control mb-3 p-3"
                               placeholder="Contoh: 45" required>

                        {{-- Deskripsi --}}
                        <label class="fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control mb-3 p-3"
                                  placeholder="Tulis ringkasan materi..." rows="5" required></textarea>

                        {{-- Jenis File --}}
                        <label class="fw-semibold">Jenis Materi</label>
                        <select name="jenis" class="form-control mb-3 p-3" required>
                            <option>Video</option>
                            <option>PDF</option>
                            <option>Modul</option>
                            <option>Slide Presentasi</option>
                        </select>

                        {{-- Link YouTube (opsional) --}}
                        <label class="fw-semibold">Link YouTube (opsional)</label>
                        <input type="url" name="youtube_url" class="form-control mb-2 p-3"
                               placeholder="https://www.youtube.com/watch?v=xxxxxxxx">
                        <small class="text-muted d-block mb-3">
                            Isi link YouTube jika materi berupa video YouTube. Jika tidak, Anda dapat upload file di bawah.
                        </small>

                        {{-- Upload Gambar Thumbnail --}}
                        <label class="fw-semibold">Gambar Thumbnail</label>
                        <input type="file" name="gambar" class="form-control mb-3 p-2"
                               accept="image/*">

                        {{-- Preview Gambar --}}
                        <img id="previewGambar" src="#" class="img-fluid mt-2 d-none rounded"
                             style="max-height: 200px; object-fit: cover;">

                        {{-- Upload File --}}
                        <label class="fw-semibold mt-3">Upload File (PDF / Video / dll)</label>
                        <input type="file" name="file_materi" class="form-control mb-2 p-2"
                               accept=".pdf, .mp4, .pptx, .docx, .zip">
                        <small class="text-muted d-block mb-3">
                            Anda boleh mengupload file <strong>atau</strong> hanya mengisi link YouTube. Minimal salah satu harus diisi.
                        </small>

                        {{-- Preview (Opsional) --}}
                        <div id="previewContainer" class="d-none mt-3">
                            <label class="fw-semibold">Preview File</label>
                            <div class="border rounded p-3 bg-light" id="previewBox"></div>
                        </div>

                        {{-- Progress Bar Dummy --}}
                        <div class="progress mt-4 mb-3 d-none" id="progressUpload">
                            <div class="progress-bar progress-bar-striped progress-bar-animated"
                                 role="progressbar" style="width: 75%"></div>
                        </div>

                        <button class="btn btn-orange px-4 py-2 fw-semibold w-100">
                            <i class="bi bi-cloud-arrow-up me-2"></i> Upload Materi
                        </button>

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
                    <i class="bi bi-info-circle me-2"></i> Tips Upload Materi
                </h5>

                <ul class="mt-3 text-muted small">
                    <li>Pastikan file tidak lebih dari <strong>150 MB</strong>.</li>
                    <li>Gunakan judul yang jelas dan mudah dipahami siswa.</li>
                    <li>Untuk video, kualitas minimal <strong>720p</strong>.</li>
                    <li>Gunakan deskripsi untuk menjelaskan apa yang akan dipelajari.</li>
                    <li>Pilih kategori agar materi mudah ditemukan siswa.</li>
                </ul>

                <hr>

                <div class="text-center">
                    <img src="{{ asset('assets/img/upload.png') }}" class="img-fluid mb-3"
                         style="max-width: 200px;">
                    <p class="small text-muted">
                        Materi yang lengkap dan menarik akan lebih mudah disetujui admin.
                    </p>
                </div>
            </div>
        </div>

    </div>

</div>

{{-- Script Preview --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Preview FILE materi (video / file biasa)
        const fileInput = document.querySelector('input[name="file_materi"]');
        if (fileInput) {
            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                const previewBox = document.getElementById("previewBox");
                const previewContainer = document.getElementById("previewContainer");

                if (!file) {
                    previewContainer.classList.add('d-none');
                    previewBox.innerHTML = '';
                    return;
                }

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
        }

        // Preview GAMBAR thumbnail
        const gambarInput = document.querySelector('input[name="gambar"]');
        if (gambarInput) {
            gambarInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                const previewImg = document.getElementById("previewGambar");

                if (!file) {
                    previewImg.classList.add('d-none');
                    previewImg.src = '#';
                    return;
                }

                previewImg.src = URL.createObjectURL(file);
                previewImg.classList.remove('d-none');
            });
        }

        // Validasi minimal: file atau link YouTube harus ada
        const form = document.getElementById('formUploadMateri');
        form.addEventListener('submit', function (e) {
            const fileField = document.querySelector('input[name="file_materi"]');
            const youtubeField = document.querySelector('input[name="youtube_url"]');

            if (!fileField.value && !youtubeField.value) {
                e.preventDefault();
                alert('Silakan upload file materi atau isi link YouTube minimal salah satu.');
            }
        });

    });
</script>

@endsection
