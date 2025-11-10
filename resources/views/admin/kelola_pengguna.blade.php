@extends('admin.layout')

@section('content')
<h2 class="fw-bold mb-4"><i class="bi bi-people me-2"></i> Kelola Pengguna</h2>

<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover table-striped" id="userTable">
                <thead class="bg-light">
                    <tr>
                        <th>#</th>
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
                            @if ($user->role == 'admin')
                                <span class="badge bg-danger">Admin</span>
                            @elseif ($user->role == 'tutor')
                                <span class="badge bg-info">Tutor</span>
                            @else
                                <span class="badge bg-secondary">Siswa</span>
                            @endif
                        </td>
                        <td>
                            @if (isset($user->status) && $user->status == 'Banned')
                                <span class="badge bg-danger">Banned</span>
                            @else
                                <span class="badge bg-success">Aktif</span>
                            @endif
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning me-2" title="Edit Peran"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-danger" title="Banned User"><i class="bi bi-slash-circle"></i></button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection