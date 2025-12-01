@extends('layout')

@section('title', 'Beranda - MTs Miftahul Khair')

@section('content')
    {{-- HERO SECTION --}}
    <div class="hero-section mb-4">
        <div class="row align-items-center g-4">
            <div class="col-md-3 text-center">
                <img src="{{ asset('images/logo-madrasah.png') }}" alt="Logo MTs Miftahul Khair"
                     class="img-fluid mb-2 hero-logo">
                <div class="text-white-50 small">
                    Madrasah Tsanawiyah<br>
                    di bawah naungan Kementerian Agama RI
                </div>
            </div>

            <div class="col-md-9">
                <h1 class="hero-title mb-2">
                    Selamat Datang di MTs Miftahul Khair Loa Janan
                </h1>

                <p class="hero-lead mb-2">
                    MTs Miftahul Khair Loa Janan merupakan lembaga pendidikan tingkat Madrasah Tsanawiyah (MTs)
                    yang berada di bawah naungan Kementerian Agama Republik Indonesia.
                </p>

                <p class="hero-visi mb-3">
                    Visi madrasah:
                    <span class="fw-semibold">
                        “Terwujudnya peserta didik yang beriman, berakhlak mulia, cerdas, dan berwawasan luas
                        sesuai ajaran Islam.”
                    </span>
                </p>

                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="hero-badge">Berbasis Islam</span>
                    <span class="hero-badge">Pendidikan Karakter</span>
                    <span class="hero-badge">Madrasah Berprestasi</span>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('ppdb') }}" class="btn btn-mk-primary">
                        Daftar PPDB
                    </a>
                    <a href="{{ route('news.index') }}" class="btn btn-mk-ghost">
                        Lihat Berita Madrasah
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- BERITA TERBARU + SIDEBAR --}}
    <div class="row">
        {{-- BERITA TERBARU --}}
        <div class="col-md-8 mb-3">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">Berita Terbaru</span>
                    <a href="{{ route('news.index') }}" class="text-white text-decoration-underline small">
                        Lihat semua
                    </a>
                </div>

                <div class="card-body p-0">
                    @forelse($latestNews as $item)
                        <a href="{{ route('news.show', $item->slug) }}" class="text-decoration-none text-reset">
                            <div class="p-3 news-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h5 class="mb-1">{{ $item->title }}</h5>

                                        <p class="mb-2 text-muted small">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($item->content), 120) }}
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
                            Belum ada berita.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- SIDEBAR --}}
        <div class="col-md-4 mb-3">
            <div class="card mb-3 shadow-sm border-0">
                <div class="card-header bg-white fw-semibold">
                    Profil Singkat
                </div>
                <div class="card-body">
                    <p class="small mb-0">
                        Berdiri sejak 24 Agustus 1992, MTs Miftahul Khair Loa Janan berkomitmen menghasilkan peserta didik
                        yang berilmu, beriman, dan berakhlak mulia melalui pendidikan Islam yang berkualitas.
                    </p>
                </div>
            </div>

            <div class="card mb-3 shadow-sm border-0">
                <div class="card-header bg-white fw-semibold">
                    Informasi Pendidikan
                </div>
                <div class="card-body">
                    <ul class="small mb-0">
                        <li>Kurikulum perpaduan umum & keagamaan.</li>
                        <li>Kegiatan ekstrakurikuler: pramuka, hadrah, olahraga, dan keagamaan.</li>
                        <li>Pembinaan akhlak dan ibadah melalui kegiatan rutin.</li>
                    </ul>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-semibold">
                    Kontak
                </div>
                <div class="card-body">
                    <p class="small mb-0">
                        Kecamatan Loa Janan, Kabupaten Kutai Kartanegara<br>
                        Kementerian Agama Republik Indonesia
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
