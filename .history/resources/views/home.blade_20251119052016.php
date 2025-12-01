@extends('layout')

@section('title', 'Beranda - MTs Miftahul Khair')

@section('content')
    {{-- HERO SECTION --}}
    <div class="hero-section mb-4">
        <div class="row align-items-center g-4">
            <div class="col-md-3 text-center">
                <img src="{{ asset('images/logo-madrasah.png') }}" alt="Logo MTs Miftahul Khair"
                     class="img-fluid mb-2"
                     style="max-width: 210px;">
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
        <div class="col-md-8 mb-3">
            <h2 class="section-title">Berita Terbaru</h2>

            <div class="card">
                <div class="card-body">
                    @forelse($latestNews as $item)
                        <div class="mb-3 pb-2" style="border-bottom: 1px solid #e5e7eb;">
                            <a href="{{ route('news.show', $item->slug) }}" class="link-green">
                                {{ $item->title }}
                            </a>
                            <div class="text-muted-soft">
                                {{ $item->created_at->format('d M Y') }}
                            </div>
                            <div class="small text-muted mt-1">
                                {{ \Illuminate\Support\Str::limit(strip_tags($item->content), 90) }}
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Belum ada berita.</p>
                    @endforelse

                    <div class="mt-2">
                        <a href="{{ route('news.index') }}" class="link-green small">
                            Lihat semua berita &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card mb-3">
                <div class="card-header">
                    Profil Singkat
                </div>
                <div class="card-body">
                    <p class="small mb-0">
                        Berdiri sejak 24 Agustus 1992, MTs Miftahul Khair Loa Janan berkomitmen menghasilkan peserta didik
                        yang berilmu, beriman, dan berakhlak mulia melalui pendidikan Islam yang berkualitas.
                    </p>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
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

            <div class="card">
                <div class="card-header">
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
