<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'MTs Miftahul Khair Loa Janan')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap 5 via CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --mk-primary: #166534;        /* hijau utama */
            --mk-primary-dark: #0b3b1c;   /* hijau tua */
            --mk-primary-soft: #e8f5e9;   /* hijau muda background */
            --mk-border-soft: #d1d5db;    /* abu garis lembut */
            --mk-text-main: #111827;      /* teks utama */
            --mk-text-muted: #6b7280;     /* teks abu */
        }

        html, body {
            height: 100%;
        }

        body {
            background: #f3f4f6;
            display: flex;
            flex-direction: column;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--mk-text-main);
        }

        .main-content {
            flex: 1 0 auto;
        }

        /* NAVBAR */
        .main-navbar {
            background: linear-gradient(90deg, var(--mk-primary-dark), var(--mk-primary));
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.18);
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: .03em;
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            font-size: 0.95rem;
            padding-inline: 0.85rem;
        }

        .navbar-nav .nav-link:hover {
            background: rgba(255, 255, 255, 0.08);
            border-radius: 999px;
        }

        /* CONTAINER UTAMA */
        .container {
            max-width: 1120px;
        }

        /* SECTION TITLE */
        .section-title {
            font-size: 1.35rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        /* CARD GLOBAL */
        .card {
            border-radius: 1rem;
            border: 1px solid #e5e7eb;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.04);
        }

        .card-header {
            border-radius: 1rem 1rem 0 0 !important;
            border-bottom: 1px solid #e5e7eb;
            background: var(--mk-primary-soft);
            color: var(--mk-primary-dark);
            font-weight: 600;
        }

        /* FOOTER */
        .footer {
            background: #111827;
            color: #e5e7eb;
            padding: 10px 0;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        /* HERO BERANDA */
        .hero-section {
            background: radial-gradient(circle at top left, #22c55e 0, var(--mk-primary) 45%, var(--mk-primary-dark) 100%);
            color: #fff;
            border-radius: 1.5rem;
            padding: 2.2rem 2.8rem;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.3);
        }

        .hero-title {
            font-size: 2.2rem;
            font-weight: 800;
        }

        .hero-lead {
            font-size: 0.96rem;
            color: #e5e7eb;
        }

        .hero-visi {
            font-size: 0.95rem;
        }

        .hero-badge {
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.7);
            padding: 0.18rem 0.75rem;
            font-size: 0.72rem;
            font-weight: 600;
            color: #f9fafb;
            background: transparent;
        }

        .btn-mk-primary {
            background: #f9fafb;
            color: var(--mk-primary-dark);
            border-radius: 999px;
            border: none;
            font-weight: 600;
            font-size: 0.9rem;
            padding-inline: 1.3rem;
        }

        .btn-mk-primary:hover {
            background: #e5e7eb;
            color: var(--mk-primary-dark);
        }

        .btn-mk-ghost {
            background: transparent;
            border-radius: 999px;
            border: 1px solid rgba(249, 250, 251, 0.9);
            color: #f9fafb;
            font-weight: 500;
            font-size: 0.9rem;
            padding-inline: 1.3rem;
        }

        .btn-mk-ghost:hover {
            background: rgba(249, 250, 251, 0.08);
        }

        .text-muted-soft {
            color: var(--mk-text-muted);
            font-size: 0.85rem;
        }

        a.link-green {
            color: var(--mk-primary);
            text-decoration: none;
            font-weight: 500;
        }

        a.link-green:hover {
            text-decoration: underline;
        }

        @media (max-width: 767.98px) {
            .hero-section {
                padding: 1.5rem;
                text-align: center;
            }

            .hero-title {
                font-size: 1.7rem;
            }

            .hero-section img {
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark main-navbar mb-4">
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
                                    <button class="dropdown-item text-danger" type="submit">Logout</button>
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
    <div class="container d-flex justify-content-between align-items-center">
        <span>&copy; {{ date('Y') }} MTs Miftahul Khair Loa Janan</span>
        <span>Sistem Informasi Madrasah</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
