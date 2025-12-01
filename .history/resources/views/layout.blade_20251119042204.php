<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'MTs Miftahul Khair Loa Janan')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap 5 via CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        html, body {
            height: 100%;
        }

        body {
            background-color: #f5f5f5;
            display: flex;
            flex-direction: column;
        }

        .main-content {
            flex: 1 0 auto; /* konten ngisi tinggi, footer di bawah */
        }

        .navbar-brand {
            font-weight: 700;
        }

        .section-title {
            font-size: 1.4rem;
            font-weight: 600;
        }

        .footer {
            background: #222;
            color: #ddd;
            padding: 10px 0;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        /* HERO BERANDA */
        .hero-section {
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
            color: #fff;
            border-radius: 1rem;
            padding: 2rem 2.5rem;
            box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.15);
        }

        .hero-title {
            font-size: 2.1rem;
            font-weight: 700;
        }

        @media (max-width: 767.98px) {
            .hero-section {
                padding: 1.5rem;
                text-align: center;
            }
        }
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
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link">Beranda</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('news.index') }}" class="nav-link">Berita</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('guru.index') }}" class="nav-link">Guru</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('pengumuman.index') }}" class="nav-link">Pengumuman</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('prestasi.index') }}" class="nav-link">Prestasi</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('ppdb') }}" class="nav-link">PPDB</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('kontak') }}" class="nav-link">Kontak</a>
                </li>

                @if(session('is_admin'))
                    {{-- Sudah login admin: dropdown Admin + Logout --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button"
                           data-bs-toggle="dropdown">
                            Admin
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.news.index') }}">
                                    Kelola Berita
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.teachers.index') }}">
                                    Data Guru
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.students.index') }}">
                                    Data Siswa
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.announcements.index') }}">
                                    Pengumuman
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.achievements.index') }}">
                                    Prestasi
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.registrations.index') }}">
                                    Data PPDB
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.contacts.index') }}">
                                    Pesan Kontak
                                </a>
                            </li>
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
                    {{-- Belum login admin: link ke halaman login admin --}}
                    <li class="nav-item">
                        <a href="{{ route('admin.login.form') }}" class="nav-link">Admin</a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>

<main class="main-content">
    <div class="container mb-4">
        @yield('content')
    </div>
</main>

<footer class="footer">
    <div class="container d-flex justify-content-between">
        <span>&copy; {{ date('Y') }} MTs Miftahul Khair Loa Janan</span>
        <span>Sistem Informasi Madrasah</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
