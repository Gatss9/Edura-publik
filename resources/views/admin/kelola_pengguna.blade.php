@extends('admin.layout')

@section('content')

<h2 class="fw-bold mb-4"><i class="bi bi-people me-2"></i> Kelola Pengguna</h2>

{{-- Alert pesan --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Tombol Tambah Pengguna --}}
<a href="{{ route('admin.pengguna.create') }}" class="btn btn-primary mb-3">
    <i class="bi bi-person-plus"></i> Tambah Pengguna
</a>

<div class="card shadow border-0 rounded-3">
    <div class="card-body p-4">

        <table class="table table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Peran</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>

                    <td>
                        <span class="badge 
                            @if($user->role=='admin') bg-danger
                            @elseif($user->role=='validator') bg-warning
                            @elseif($user->role=='tutor') bg-info
                            @else bg-secondary @endif">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>

                    <td>
                        <span class="badge {{ $user->status=='Banned' ? 'bg-danger' : 'bg-success' }}">
                            {{ $user->status }}
                        </span>
                    </td>

                    <td class="text-center">
                        {{-- Edit --}}
                        <a href="{{ route('admin.pengguna.edit', $user->id) }}" 
                           class="btn btn-warning btn-sm" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>

                        {{-- Ban / Unban --}}
                        <form action="{{ route('admin.pengguna.toggleBan', $user->id) }}" 
                              method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" 
                                class="btn btn-{{ $user->status=='Banned' ? 'success' : 'danger' }} btn-sm"
                                onclick="return confirm('Yakin ingin mengubah status user ini?')"
                                title="{{ $user->status=='Banned' ? 'Unban' : 'Ban' }}">
                                <i class="bi bi-slash-circle"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>

        {{-- Pagination --}}
        <div class="d-flex justify-content-end">
            {{ $users->links() }}
        </div>

    </div>
</div>

@endsection