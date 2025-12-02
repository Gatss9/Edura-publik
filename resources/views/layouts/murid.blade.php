<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | EDURA</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Custom Style -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    <!-- AOS (Optional Animations) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    @stack('styles')
</head>

<body class="bg-light-orange">

    {{-- NAVBAR KHUSUS MURID --}}
    <nav class="navbar navbar-expand-lg bg-white shadow-sm py-3 fixed-top">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center fw-bold text-orange fs-4"
               href="{{ route('dashboard.murid') }}">
                <img src="{{ asset('assets/img/icon.png') }}" class="me-2" style="height: 40px;">
                EDURA
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                    data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link mx-2 {{ Request::routeIs('dashboard.murid') ? 'text-orange fw-semibold' : '' }}"
                           href="{{ route('dashboard.murid') }}">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link mx-2 {{ Request::routeIs('murid.kursus') ? 'text-orange fw-semibold' : '' }}"
                           href="{{ route('murid.kursus') }}">
                            <i class="bi bi-journal-bookmark me-1"></i> Kursus
                        </a>
                    </li>

                </ul>

                {{-- Logout --}}
                <div class="d-flex ms-lg-3 mt-3 mt-lg-0">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-danger px-4">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <div style="margin-top: 95px;">
        @yield('content')
    </div>

    {{-- FOOTER --}}
    <footer class="footer-modern mt-5">
        <div class="container text-center py-3">
            <p class="text-muted small mb-0">© 2025 EDURA. Semua Hak Dilindungi.</p>
        </div>
    </footer>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        AOS.init({ duration: 1000, once: true });
    </script>

    @stack('scripts')

</body>
</html>