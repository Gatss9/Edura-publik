@extends('admin.layout')

@section('content')

<h2 class="fw-bold mb-4">
    <i class="bi bi-pencil-square me-2"></i> Edit Pengguna
</h2>

<div class="card shadow border-0 rounded-3">
    <div class="card-body p-4">

        {{-- Alert error validasi --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mt-2 mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.pengguna.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- NAMA --}}
            <div class="mb-3">
                <label class="form-label">Nama Pengguna</label>
                <input type="text" 
                       name="name" 
                       class="form-control" 
                       value="{{ old('name', $user->name) }}" 
                       required>
            </div>

            {{-- EMAIL --}}
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" 
                       name="email" 
                       class="form-control" 
                       value="{{ old('email', $user->email) }}" 
                       required>
            </div>

            {{-- PASSWORD OPSIONAL --}}
            <div class="mb-3">
                <label class="form-label">Password (Opsional)</label>
                <input type="password" 
                       name="password" 
                       class="form-control">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti password.</small>
            </div>

            {{-- ROLE --}}
            <div class="mb-3">
                <label class="form-label">Peran</label>
                <select name="role" class="form-select" required>
                    @foreach($roles as $role)
                        <option value="{{ $role }}" 
                            {{ old('role', $user->role) == $role ? 'selected' : '' }}>
                            {{ ucfirst($role) }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- STATUS --}}
            <div class="mb-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" 
                            {{ old('status', $user->status) == $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.pengguna') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
