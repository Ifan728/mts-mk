<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'MTs Miftahul Khair Loa Janan')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap 5 via CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #edf1f5;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: .5px;
        }
        .hero-box {
            background: linear-gradient(135deg, #198754, #11623a);
            color: #fff;
            border-radius: 1rem;
            padding: 2.5rem 2rem;
            margin-bottom: 1.5rem;
        }
        .hero-box h1 {
            font-size: 2.1rem;
            font-weight: 700;
        }
        .hero-box p {
            margin-bottom: .4rem;
        }
        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: .75rem;
        }
        .footer {
            background: #1f2933;
            color: #cbd2d9;
            padding: 12px 0;
            font-size: 0.9rem;
        }
    </style>
</head>
{{-- BODY sekarang jadi flex column dan tinggi minimal = tinggi layar --}}
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">MTs Miftahul Khair</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a href="{{ route('home') }}"
                       class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('news.index') }}"
                       class="nav-link {{ request()->routeIs('news.*') ? 'active' : '' }}">
                        Berita
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('guru.index') }}"
                       class="nav-link {{ request()->routeIs('guru.*') ? 'active' : '' }}">
                        Guru
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('pengumuman.index') }}"
                       class="nav-link {{ request()->routeIs('pengumuman.*') ? 'active' : '' }}">
                        Pengumuman
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('prestasi.index') }}"
                       class="nav-link {{ request()->routeIs('prestasi.*') ? 'active' : '' }}">
                        Prestasi
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('ppdb') }}"
                       class="nav-link {{ request()->routeIs('ppdb') ? 'active' : '' }}">
                        PPDB
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kontak') }}"
                       class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}">
                        Kontak
                    </a>
                </li>

                {{-- Dropdown admin --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->is('admin/*') ? 'active' : '' }}"
                       href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown">
                        Admin
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown">
                        <li><a class="dropdown-item" href="{{ route('admin.news.index') }}">Kelola Berita</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.teachers.index') }}">Data Guru</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.students.index') }}">Data Siswa</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.announcements.index') }}">Pengumuman</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.achievements.index') }}">Prestasi</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.registrations.index') }}">PPDB</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.contacts.index') }}">Pesan Kontak</a></li>
                    </ul>
                </li>

            </ul>
        </div>
    </div>
</nav>

{{-- MAIN: ini yang ngisi tinggi di antara navbar & footer --}}
<main class="flex-grow-1">
    <div class="container my-4">
        @yield('content')
    </div>
</main>

<footer class="footer mt-auto">
    <div class="container d-flex justify-content-between flex-wrap gap-2">
        <span>&copy; {{ date('Y') }} MTs Miftahul Khair Loa Janan</span>
        <span>Sistem Informasi Madrasah</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
