<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | EDURA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .sidebar {
            min-height: 100vh;
            width: 260px;
            flex-shrink: 0;
            background: linear-gradient(180deg, #2c3e50, #1c2833);
            box-shadow: 3px 0 15px rgba(0,0,0,0.15);
            border-right: 1px solid rgba(255,255,255,0.08);
        }

        .sidebar .nav-link {
            color: #ecf0f1;
            padding: 12px 14px;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            border-radius: 10px;
            font-weight: 500;
            transition: .25s;
        }

        .sidebar .nav-link i {
            font-size: 1.2rem;
            width: 24px;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.12);
            padding-left: 20px;
        }

        .sidebar .nav-link.active {
            background-color: var(--orange);
            color: white !important;
            box-shadow: 0 4px 10px rgba(250,129,47,0.4);
            font-weight: 600;
        }

        .content-area {
            background-color: #ffffff;
            border-radius: 14px;
            padding: 35px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.07);
        }
    </style>
</head>

<body>

<div class="d-flex">

    {{-- SIDEBAR --}}
    <div class="sidebar text-white p-4">

        {{-- LOGO EDURA --}}
        <a href="{{ route('dashboard.admin') }}"
           class="navbar-brand d-flex align-items-center fw-bold fs-4 mb-4 text-orange">
            <img src="{{ asset('assets/img/icon.png') }}" class="me-2" style="height:40px;width:40px;">
            EDURA
        </a>

        <h6 class="text-secondary mb-3">MENU ADMIN</h6>

        <ul class="nav flex-column">

            <li class="nav-item">
                <a href="{{ route('dashboard.admin') }}"
                   class="nav-link {{ Request::routeIs('dashboard.admin') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Statistik Web
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.pengguna') }}"
                   class="nav-link {{ Request::routeIs('admin.pengguna') ? 'active' : '' }}">
                    <i class="bi bi-people me-2"></i> Kelola Pengguna
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.komentar') }}"
                   class="nav-link {{ Request::routeIs('admin.komentar') ? 'active' : '' }}">
                    <i class="bi bi-chat-left-text me-2"></i> Kelola Komentar
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.tutor.index') }}"
                    class="nav-link {{ Request::routeIs('admin.tutor.*') ? 'active' : '' }}">
                        <i class="bi bi-person-badge me-2"></i> Kelola Tutor
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.kursus.index') }}"
                    class="nav-link {{ Request::routeIs('admin.kursus.*') ? 'active' : '' }}">
                        <i class="bi bi-person-badge me-2"></i> Kelola Kursus
                </a>
            </li>

        </ul>

        <hr class="text-secondary my-4">

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger w-100 shadow-sm">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </button>
        </form>
    </div>

    {{-- MAIN CONTENT --}}
    <div class="flex-grow-1 p-4">
        <div class="content-area">
            @yield('content')
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>