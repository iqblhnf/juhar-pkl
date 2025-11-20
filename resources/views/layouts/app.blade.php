<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>
        @if(Auth::check())
        {{ ucfirst(Auth::user()->role) }} - Sistem PKL
        @else
        Sistem PKL
        @endif
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .navbar {
            color: #fff;
        }

        footer {
            margin-top: 30px;
        }
    </style>
</head>

<body>

    @php
    $role = Auth::check() ? Auth::user()->role : null;
    @endphp

    <nav class="navbar navbar-expand-lg bg-primary shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-white" href="#">
                @if($role === 'admin')
                ADMIN PANEL
                @elseif($role === 'pembimbing')
                PEMBIMBING
                @elseif($role === 'siswa')
                SISWA
                @else
                SISTEM PKL
                @endif
            </a>

            <div class="d-flex align-items-center">
                @if(Auth::check())
                <span class="text-white me-3 small">
                    {{ Auth::user()->name }} ({{ ucfirst($role) }})
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-light">Logout</button>
                </form>
                @endif
            </div>
        </div>
    </nav>

    <div class="container py-4">
        @yield('content')
    </div>

    <footer class="text-center text-muted small">
        &copy; {{ date('Y') }} Sistem Jurnal PKL
    </footer>

</body>

</html>