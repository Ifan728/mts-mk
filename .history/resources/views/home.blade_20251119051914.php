{{-- resources/views/home.blade.php --}}
@extends('layout')

@section('title', 'Beranda')

@section('content')
<div class="container my-4">

    {{-- HERO SECTION --}}
    <div class="hero-section mb-4">
        <div class="row align-items-center">
            {{-- Logo madrasah --}}
            <div class="col-md-3 text-center mb-3 mb-md-0">
                <img src="{{ asset('images/logo-mts.png') }}"
                     alt="Logo MTs Miftahul Khair"
                     class="img-fluid rounded shadow-sm"
                     style="max-height: 220px; object-fit: contain; background:#ffffff;">
                <div class="mt-2 small">
                    <div>Madrasah Tsanawiyah</div>
                    <div>di bawah naungan Kementerian Agama RI</div>
                </div>
            </div>

            {{-- Teks sambutan --}}
            <div class="col-md-9 text-white">
                <h1 class="hero-title mb-2">
                    Selamat Datang di MTs Miftahul Khair Loa Janan
                </h1>
                <p class="mb-2">
                    MTs Miftahul Khair Loa Janan merupakan lembaga pendidikan tingkat Madrasah
                    Tsanawiyah (MTs) yang berada di bawah naungan Kementerian Agama Republik Indonesia.
                </p>
                <p class="mb-3">
                    Visi madrasah:
                    <strong>
                        “Terwujudnya peserta didik yang beriman, berakhlak mulia, cerdas,
                        dan berwawasan luas sesuai ajaran Islam.”
                    </strong>
                </p>

                <div class="mb-3">
                    <span class="badge bg-light text-success me-1">Berbasis Islam</span>
                    <span class="badge bg-light text-success me-1">Pendidikan Karakter</span>
                    <span class="badge bg-light text-success">Madrasah Berprestasi</span>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('ppdb') }}" class="btn btn-light btn-sm fw-semibold">
                        Daftar PPDB
                    </a>
                    <a href="{{ route('news.index') }}" class="btn btn-outline-light btn-sm">
                        Lihat Berita Madrasah
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- KONTEN BAWAH: BERITA + SIDEBAR --}}
    <div class="row">
        {{-- KOLOM BERITA TERBARU --}}
        <div class="col-md-8 mb-3">

            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">Berita Terbaru</span>
                    <a href="{{ route('news.index') }}" class="text-white text-decoration-underline small">
                        Lihat semua
                    </a>
                </div>

                <div class="card-body p-0">
                    @forelse ($latestNews as $item)
                        <a href="{{ route('news.show', $item->id) }}" class="text-decoration-none text-reset">
                            <div class="p-3 news-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h5 class="mb-1">{{ $item->judul }}</h5>
                                        <p class="mb-2 text-muted small">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 120) }}
                                        </p>
                                        <span class="small fw-semibold text-success">
                                            Baca selengkapnya →
                                        </span>
                                    </div>
                                    <span class="small text-muted ms-3 text-nowrap">
                                        {{ $item->created_at->format('d M Y') }}
                                    </span>
                                </div>
                            </div>
                        </a>

                        @if (! $loop->last)
                            <hr class="my-0">
                        @endif
                    @empty
                        <div class="p-3 text-muted small">
                            Belum ada berita yang dipublikasikan.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- KOLOM KANAN: PROFIL / INFO / KONTAK --}}
        <div class="col-md-4 mb-3">
            {{-- Profil Singkat --}}
            <div class="card shadow-sm mb-3 border-0">
                <div class="card-header bg-success text-white fw-semibold">
                    Profil Singkat
                </div>
                <div class="card-body small">
                    Berdiri sejak 24 Agustus 1992, MTs Miftahul Khair
                    Loa Janan berkomitmen menghasilkan peserta didik
                    yang berilmu, beriman, dan berakhlak mulia melalui
                    pendidikan Islam yang berkualitas.
                </div>
            </div>

            {{-- Informasi Pendidikan --}}
            <div class="card shadow-sm mb-3 border-0">
                <div class="card-header bg-success text-white fw-semibold">
                    Informasi Pendidikan
                </div>
                <div class="card-body small">
                    <ul class="mb-0">
                        <li>Kurikulum perpaduan umum & keagamaan.</li>
                        <li>Kegiatan ekstrakurikuler: pramuka, hadrah, olahraga, dan keagamaan.</li>
                        <li>Pembinaan akhlak dan ibadah melalui kegiatan rutin.</li>
                    </ul>
                </div>
            </div>

            {{-- Kontak --}}
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white fw-semibold">
                    Kontak
                </div>
                <div class="card-body small">
                    <p class="mb-1">
                        Kecamatan Loa Janan, Kabupaten Kutai Kartanegara<br>
                        Kalimantan Timur
                    </p>
                    <p class="mb-1">
                        Email: info@mtsmiftahulkhair.sch.id<br>
                        Telp: (0541) 123456
                    </p>
                    <a href="{{ route('kontak') }}" class="small text-success text-decoration-underline">
                        Kirim pesan melalui formulir kontak →
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
