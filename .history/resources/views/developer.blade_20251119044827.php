@extends('layout')

@section('title', 'Developer - Sistem Informasi MTs Miftahul Khair')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-4">
                    <h1 class="h3 mb-2">Tim Pengembang Sistem Informasi MTs Miftahul Khair</h1>
                    <p class="text-muted mb-1">
                        Kelompok 1 – Program Studi (isi sesuai kampus kamu)
                    </p>
                    <p class="text-muted small mb-0">
                        Proyek ini dibuat sebagai tugas mata kuliah Pemrograman Web / Basis Data
                        menggunakan framework Laravel.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Nur IfanSyah --}}
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100 text-center dev-card">
                <div class="card-body">
                    <img src="{{ asset('img/developers/ifan.jpg') }}"
                         alt="Nur IfanSyah"
                         class="rounded-circle mb-3 dev-photo">
                    <h5 class="mb-1">Nur IfanSyah</h5>
                    <div class="text-muted small mb-2">NIM 2305176006</div>
                    <div class="badge bg-success-soft text-success fw-semibold px-3 py-1 small">
                        Koordinator & Backend
                    </div>
                </div>
            </div>
        </div>

        {{-- Ahmad Syahid --}}
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100 text-center dev-card">
                <div class="card-body">
                    <img src="{{ asset('img/developers/syahid.jpg') }}"
                         alt="Ahmad Syahid"
                         class="rounded-circle mb-3 dev-photo">
                    <h5 class="mb-1">Ahmad Syahid</h5>
                    <div class="text-muted small mb-2">NIM 2305176008</div>
                    <div class="badge bg-success-soft text-success fw-semibold px-3 py-1 small">
                        Frontend & UI
                    </div>
                </div>
            </div>
        </div>

        {{-- Farhan Hakim --}}
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100 text-center dev-card">
                <div class="card-body">
                    <img src="{{ asset('img/developers/farhan.jpg') }}"
                         alt="Farhan Hakim"
                         class="rounded-circle mb-3 dev-photo">
                    <h5 class="mb-1">Farhan Hakim</h5>
                    <div class="text-muted small mb-2">NIM 2305176013</div>
                    <div class="badge bg-success-soft text-success fw-semibold px-3 py-1 small">
                        Database & Dokumentasi
                    </div>
                </div>
            </div>
        </div>

        {{-- Muhammad Ananda Aditya Saputra --}}
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100 text-center dev-card">
                <div class="card-body">
                    <img src="{{ asset('img/developers/ananda.jpg') }}"
                         alt="Muhammad Ananda Aditya Saputra"
                         class="rounded-circle mb-3 dev-photo">
                    <h5 class="mb-1">Muhammad Ananda Aditya Saputra</h5>
                    <div class="text-muted small mb-2">NIM 2305176040</div>
                    <div class="badge bg-success-soft text-success fw-semibold px-3 py-1 small">
                        Tester & Konten
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Sedikit CSS khusus untuk halaman developer --}}
    <style>
        .dev-card {
            border-radius: 1rem;
        }

        .dev-photo {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border: 3px solid #1b5e20;
        }

        .bg-success-soft {
            background-color: #e8f5e9;
            border-radius: 999px;
        }
    </style>
@endsection
