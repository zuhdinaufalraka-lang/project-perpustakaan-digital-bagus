<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpus Raka')</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ICON -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f1f5f9;
        }

        .navbar-custom {
            background: #1e293b;
        }

        .navbar-custom .nav-link,
        .navbar-custom .navbar-brand {
            color: #fff !important;
        }

        .navbar-custom .nav-link:hover {
            color: #38bdf8 !important;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .table {
            border-radius: 10px;
            overflow: hidden;
        }

        .table thead {
            background: #f8fafc;
        }

        .table-hover tbody tr:hover {
            background-color: #f1f5f9;
            transition: 0.2s;
        }

        .btn {
            border-radius: 8px;
        }

        .badge {
            font-size: 12px;
            padding: 6px 10px;
        }

        footer {
            background: #1e293b;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            📚 Perpus Raka
        </a>

        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            ☰
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('books.index') }}">
                        <i class="fas fa-book me-1"></i> Katalog
                    </a>
                </li>

            </ul>

            <ul class="navbar-nav align-items-center">

                @auth
                <li class="nav-item">
                    <span class="nav-link">
                        <i class="fas fa-user me-1"></i>
                        {{ auth()->user()->name }}
                    </span>
                </li>

                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-light ms-2">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </li>

                @else
                <li class="nav-item">
                    <a class="btn btn-primary" href="{{ route('login') }}">
                        <i class="fas fa-sign-in-alt me-1"></i> Login
                    </a>
                </li>
                @endauth

            </ul>

        </div>
    </div>
</nav>

<!-- CONTENT -->
<main class="container py-4 min-vh-100">

    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger shadow-sm">
            <i class="fas fa-times-circle me-2"></i>{{ session('error') }}
        </div>
    @endif

    @yield('content')

</main>

<!-- FOOTER -->
<footer class="text-white text-center py-3">
    <small>&copy; 2026 Perpus Raka</small>
</footer>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>