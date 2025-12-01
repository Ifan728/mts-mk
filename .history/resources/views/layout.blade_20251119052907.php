<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'MTs Miftahul Khair Loa Janan')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --mk-green-dark: #1b5e20;
            --mk-green: #2e7d32;
            --mk-green-light: #388e3c;
            --mk-bg: #f3f4f6;
        }

        html, body {
            height: 100%;
        }

        body {
            background-color: var(--mk-bg);
        }

        .main-navbar {
            background: var(--mk-green-dark);
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            font-size: 0.95rem;
        }

        .navbar-nav .nav-link.active {
            border-bottom: 2px solid #ffffff;
        }

        .footer {
            background: #111827;
            color: #e5e7eb;
            padding: 0.75rem 0;
            font-size: 0.875rem;
        }

        .footer a {
            color: #bbf7d0;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        /* HERO SECTION (beranda) */
        .hero-section {
            background: linear-gradient(135deg, var(--mk-green-dark), var(--mk-green));
            color: #fff;
            border-radius: 1rem;
            padding: 2rem 2.5rem;
            box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.15);
        }

        .hero-title {
            font-size: 2.1rem;
            font-weight: 700;
        }

        .hero-badge {
            background-color: rgba(255, 255, 255, 0.12);
            border-radius: 999px;
            padding: 0.25rem 0.9rem;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .hero-logo {
            max-width: 220px;
        }

        /* Tombol utama / ghost di hero */
        .btn-mk-primary {
            background-color: #ffffff;
            color: var(--mk-green-dark);
            border: none;
            font-weight: 600;
        }

        .btn-mk-primary:hover {
            background-color: #e5e7eb;
            color: var(--mk-green-dark);
        }

        .btn-mk-ghost {
            border: 1px solid #ffffff;
            color: #ffffff;
            font-weight: 500;
            background: transparent;
        }

        .btn-mk-ghost:hover {
            background-color: rgba(255, 255, 255, 0.11);
            color: #ffffff;
        }

        .card {
            border-radius: 0.9rem;
        }

        /* Berita item hover */
        .news-item {
            transition: background-color 0.15s ease, transform 0.15s ease;
        }

        .news-item:hover {
            background-color: #f4faf4;
            transform: translateY(-1px);
        }

        @media (max-width: 767.98px) {
            .hero-section {
                padding: 1.5rem;
                text-align: center;
            }

            .hero-title {
                font-size: 1.7rem;
            }

            .hero-logo {
                margin-bottom: 1.25rem;
            }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark main-navbar">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            MTs Miftahul Khair
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            {{-- MENU UTAMA + ADMIN + DEVELOPER --}}
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('news.index') }}" class="nav-link {{ request()->routeIs('news.*') ? 'active' : '' }}">
                        Berita
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('guru.index') }}" class="nav-link {{ request()->routeIs('guru.*') ? 'active' : '' }}">
                        Guru
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('pengumuman.index') }}" class="nav-link {{ request()->routeIs('pengumuman.*') ? 'active' : '' }}">
                        Pengumuman
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('prestasi.index') }}" class="nav-link {{ request()->routeIs('prestasi.*') ? 'active' : '' }}">
                        Prestasi
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('ppdb') }}" class="nav-link {{ request()->routeIs('ppdb') ? 'active' : '' }}">
                        PPDB
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('kontak') }}" class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}">
                        Kontak
                    </a>
                </li>

                {{-- Menu Developer --}}
                <li class="nav-item">
                    <a href="{{ route('developer') }}" class="nav-link {{ request()->routeIs('developer') ? 'active' : '' }}">
                        Developer
                    </a>
                </li>

                {{-- Menu Admin: login / dropdown setelah login --}}
                @if(session('is_admin'))
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Admin
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('admin.news.index') }}">Kelola Berita</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.teachers.index') }}">Data Guru</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.students.index') }}">Data Siswa</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.announcements.index') }}">Pengumuman</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.achievements.index') }}">Prestasi</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.registrations.index') }}">Data PPDB</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.contacts.index') }}">Pesan Kontak</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit">
                                        Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a href="{{ route('admin.login.form') }}" class="nav-link">
                            Admin
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
    <div class="container py-4">
        @yield('content')
    </div>
</main>

<footer class="footer mt-auto">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span>&copy; {{ date('Y') }} MTs Miftahul Khair Loa Janan</span>
        <span>Sistem Informasi Madrasah</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
