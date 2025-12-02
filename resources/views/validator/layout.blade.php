<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validator Panel | EDURA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    <style>
        :root {
            --orange: #ff7a00;
        }

        body {
            background: #f4f6f9;
        }

        /* SIDEBAR */
        .sidebar {
            min-height: 100vh;
            width: 260px;
            background: linear-gradient(180deg, #2c3e50, #1c2833);
            padding: 25px;
            box-shadow: 3px 0 15px rgba(0,0,0,0.12);
        }

        .sidebar .nav-link {
            color: #ecf0f1;
            border-radius: 10px;
            padding: 12px 15px;
            transition: .2s;
            font-size: 15px;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255,255,255,0.08);
            padding-left: 22px;
        }

        .sidebar .nav-link.active {
            background-color: var(--orange);
            color: white !important;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(255,122,0,0.4);
        }

        /* CONTENT */
        .content-area {
            background: #fff;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        /* USER INFO */
        .user-box {
            color: #ecf0f1;
            background: rgba(255,255,255,0.1);
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<div class="d-flex">

    {{-- SIDEBAR --}}
    <div class="sidebar">

        {{-- LOGO --}}
        <div class="d-flex align-items-center mb-4">
            <img src="{{ asset('assets/img/icon.png') }}" style="height:40px" class="me-2">
            <h4 class="fw-bold text-orange">EDURA</h4>
        </div>

        {{-- USER INFO --}}
        <div class="user-box mb-4">
            <i class="bi bi-person-circle me-2"></i>
            <strong>{{ Auth::user()->name }}</strong>
        </div>

        <h6 class="text-secondary mb-3">MENU VALIDATOR</h6>

        <ul class="nav flex-column">

            <li class="nav-item mb-2">
                <a href="{{ route('validator.dashboard') }}"
                    class="nav-link {{ request()->routeIs('validator.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('validator.pending') }}"
                    class="nav-link {{ request()->routeIs('validator.pending') ? 'active' : '' }}">
                    <i class="bi bi-hourglass-split me-2"></i> Materi Pending
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('validator.riwayat') }}"
                    class="nav-link {{ request()->routeIs('validator.riwayat') ? 'active' : '' }}">
                    <i class="bi bi-clock-history me-2"></i> Riwayat Validasi
                </a>
            </li>

        </ul>

        <hr class="text-secondary my-4">

        {{-- LOGOUT --}}
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger w-100">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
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