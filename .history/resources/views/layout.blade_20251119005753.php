<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'MTs Miftahul Khair Loa Janan')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap 5 via CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #f5f5f5; }
        .navbar-brand { font-weight: 700; }
        .footer { background: #222; color: #ddd; padding: 10px 0; font-size: 0.9rem; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">MTs Miftahul Khair</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a href="{{ route('home') }}" class="nav-link">Beranda</a></li>
                <li class="nav-item"><a href="{{ route('news.index') }}" class="nav-link">Berita</a></li>
                <li class="nav-item"><a href="{{ route('admin.news.index') }}" class="nav-link">Admin</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mb-4">
    @yield('content')
</div>

<footer class="footer mt-auto">
    <div class="container d-flex justify-content-between">
        <span>&copy; {{ date('Y') }} MTs Miftahul Khair Loa Janan</span>
        <span>Sistem Informasi Madrasah</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
