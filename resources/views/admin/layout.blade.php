<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | EDURA</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    <style> 
        .sidebar { 
            min-height: 100vh; 
            width: 250px;
            flex-shrink: 0;
            background-color: #2c3e50 !important;
        } 
        .sidebar .nav-link { 
            color: #ecf0f1; 
            padding: 10px 15px;
            border-radius: 8px;
            transition: background-color 0.2s, padding-left .2s;
        }
        .sidebar .nav-link:hover {
            background-color: #34495e;
            padding-left: 20px;
        }
        .sidebar .nav-link.active {
            background-color: #34495e;
            color: var(--orange);
            font-weight: 600;
        }
    </style>
</head>

<body class="bg-light">

    <div class="d-flex">

        {{-- =============================
             SIDEBAR ADMIN
        ============================= --}}
        <div class="sidebar text-white p-3 shadow-lg">

            <a class="navbar-brand d-flex align-items-center fw-bold text-orange fs-4 mb-4" 
               href="{{ route('dashboard.admin') }}">
                EDURA
            </a>

            <h6 class="text-secondary mb-3">MENU UTAMA</h6>

            <ul class="nav flex-column">

                <li class="nav-item mb-2">
                    <a href="{{ route('dashboard.admin') }}"
                       class="nav-link {{ Request::routeIs('dashboard.admin') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="{{ route('admin.pengguna') }}"
                       class="nav-link {{ Request::routeIs('admin.pengguna') ? 'active' : '' }}">
                        <i class="bi bi-people me-2"></i> Kelola Pengguna
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="{{ route('admin.review') }}"
                       class="nav-link {{ Request::routeIs('admin.review') ? 'active' : '' }}">
                        <i class="bi bi-check2-square me-2"></i> Review Materi
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="#" class="nav-link">
                        <i class="bi bi-chat-left-text me-2"></i> Kelola Komentar
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="{{ route('dashboard.admin') }}"
                       class="nav-link {{ Request::routeIs('dashboard.admin.stats') ? 'active' : '' }}">
                        <i class="bi bi-bar-chart-line me-2"></i> Statistik
                    </a>
                </li>

            </ul>

            <hr class="text-secondary">

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-danger w-100">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </button>
            </form>
        </div>


        {{-- =============================
                MAIN CONTENT
        ============================= --}}
        <div class="flex-grow-1 p-4 p-md-5">
            @yield('content')
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>