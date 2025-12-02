@extends('admin.layout')

@section('content')

<h2 class="fw-bold mb-4"><i class="bi bi-people me-2"></i> Kelola Pengguna</h2>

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
                    <th>Aksi</th>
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

                    <td>
                        <button class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-danger btn-sm"><i class="bi bi-slash-circle"></i></button>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>

    </div>
</div>
@endsection