@extends('admin.layout')

@section('content')

<h2 class="fw-bold mb-4">
    <i class="bi bi-person-plus me-2"></i> Tambah Pengguna
</h2>

<div class="card shadow border-0 rounded-3">
    <div class="card-body p-4">

        {{-- Error Validasi --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.pengguna.store') }}" method="POST">
            @csrf

            {{-- Nama --}}
            <div class="mb-3">
                <label class="form-label">Nama Pengguna</label>
                <input type="text" name="name" class="form-control" 
                       value="{{ old('name') }}" required>
            </div>

            {{-- Email --}}
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email') }}" required>
            </div>

            {{-- Password --}}
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
                <small class="text-muted">Minimal 6 karakter.</small>
            </div>

            {{-- Peran --}}
            <div class="mb-3">
                <label class="form-label">Peran</label>
                <select name="role" class="form-select" required>
                    <option value="admin">Admin</option>
                    <option value="validator">Validator</option>
                    <option value="tutor">Tutor</option>
                    <option value="murid">Murid</option>
                </select>
            </div>

            {{-- Status --}}
            <div class="mb-4">
                <label class="form-label">Status Akun</label>
                <select name="status" class="form-select" required>
                    <option value="Aktif">Aktif</option>
                    <option value="Banned">Banned</option>
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.pengguna') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Pengguna
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
