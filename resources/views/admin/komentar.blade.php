@extends('admin.layout')

@section('content')

<h2 class="fw-bold mb-4"><i class="bi bi-chat-left-text me-2"></i> Kelola Komentar</h2>

<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body p-4">

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pengguna</th>
                    <th>Komentar</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($komentar as $k)
                <tr>
                    <td>{{ $k->id }}</td>
                    <td>{{ $k->user->name }}</td>
                    <td>{{ $k->isi }}</td>
                    <td>{{ $k->created_at->diffForHumans() }}</td>

                    <td>
                        <a href="#" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>

    </div>
</div>
@endsection