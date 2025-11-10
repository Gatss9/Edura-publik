<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Tutor | EDURA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-orange px-3">
        <span class="navbar-brand fw-bold">Dashboard Tutor</span>

        <div class="ms-auto d-flex align-items-center">

            <a href="#" class="btn btn-light me-3">
                <i class="bi bi-bell"></i>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-dark">Logout</button>
            </form>
        </div>
    </nav>

    <main class="py-4">
        @yield('content')
    </main>

</body>
</html>