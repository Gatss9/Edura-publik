<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDURA - Tutor Panel</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>

<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg bg-white shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold text-orange fs-4" href="#">
                <img src="{{ asset('assets/img/icon.png') }}" style="height:40px;width:40px;" class="me-2">
                EDURA
            </a>

            <div class="ms-auto d-flex align-items-center">
                <a href="#" class="btn btn-light rounded-circle me-3">
                    <i class="bi bi-bell fs-5"></i>
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-danger px-4">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <div class="row">
            {{-- Sidebar --}}
            <div class="col-md-3 col-lg-2 bg-white p-4 shadow-sm" style="min-height:100vh;">
                <h4 class="fw-bold text-orange mb-4">Menu Tutor</h4>

                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a href="{{ route('dashboard.tutor') }}" 
                        class="nav-link {{ request()->routeIs('dashboard.tutor') ? 'sidebar-active' : '' }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>

                    <li class="nav-item mb-2">
                        <a href="{{ route('tutor.upload') }}" 
                        class="nav-link {{ request()->routeIs('tutor.upload') ? 'sidebar-active' : '' }}">
                            <i class="bi bi-upload"></i> Upload Materi
                        </a>
                    </li>

                    <li class="nav-item mb-2">
                        <a href="{{ route('tutor.materi') }}" 
                        class="nav-link {{ request()->routeIs('tutor.materi') ? 'sidebar-active' : '' }}">
                            <i class="bi bi-journal-text"></i> Daftar Materi
                        </a>
                    </li>

                    <li class="nav-item mb-2">
                        <a href="{{ route('tutor.komentar') }}" 
                        class="nav-link {{ request()->routeIs('tutor.komentar') ? 'sidebar-active' : '' }}">
                            <i class="bi bi-chat-left-text"></i> Komentar Siswa
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Content --}}
            <div class="col-md-9 col-lg-10 p-4">
                @yield('content')
            </div>
        </div>
    </div>

</body>
</html>