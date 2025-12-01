@extends('layout')

@section('title', 'Beranda - MTs Miftahul Khair')

@section('content')
    {{-- HERO SECTION DENGAN LOGO & GRADIENT --}}
    <div class="hero-section mb-4">
        <div class="row align-items-center">
            <div class="col-md-3 text-center mb-3 mb-md-0">
                <img src="{{ asset('images/logo-madrasah.png') }}"
                     alt="Logo MTs Miftahul Khair"
                     class="img-fluid mb-2"
                     style="max-height: 180px;">

                <div class="small text-white-50">
                    Madrasah Tsanawiyah<br>
                    di bawah naungan Kementerian Agama RI
                </div>
            </div>

            <div class="col-md-9">
                <h1 class="hero-title mb-2">
                    Selamat Datang di MTs Miftahul Khair Loa Janan
                </h1>

                <p class="lead text-white mb-2">
                    MTs Miftahul Khair Loa Janan merupakan lembaga pendidikan tingkat Madrasah Tsanawiyah (MTs)
                    yang berada di bawah naungan Kementerian Agama Republik Indonesia.
                </p>

                <p class="mb-3 text-white">
                    Visi madrasah:
                    <strong>“Terwujudnya peserta didik yang beriman, berakhlak mulia, cerdas, dan berwawasan luas
                        sesuai ajaran Islam.”</strong>
                </p>

                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge rounded-pill bg-light text-success fw-semibold">Berbasis Islam</span>
                    <span class="badge rounded-pill bg-light text-primary fw-semibold">Pendidikan Karakter</span>
                    <span class="badge rounded-pill bg-warning text-dark fw-semibold">Berprestasi</span>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('ppdb') }}" class="btn btn-light btn-sm">
                        Daftar PPDB
                    </a>
                    <a href="{{ route('news.index') }}" class="btn btn-outline-light btn-sm">
                        Lihat Berita Madrasah
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- KONTEN BAWAH: BERITA & INFO SAMPING --}}
    <div class="row">
        {{-- KOLOM KIRI: BERITA TERBARU --}}
        <div class="col-lg-8 mb-3">
            <h5 class="section-title mb-3">Berita Terbaru</h5>

            <div class="card shadow-sm">
                <div class="card-body">
                    @forelse($latestNews as $item)
                        <div class="mb-3 pb-2 border-bottom">
                            <a href="{{ route('news.show', $item->slug) }}"
                               class="fw-semibold text-success text-decoration-none">
                                {{ $item->title }}
                            </a>
                            <div class="text-muted small mb-1">
                                {{ $item->created_at->format('d M Y') }}
                            </div>
                            <p class="mb-0 small">
                                {{ \Illuminate\Support\Str::limit(strip_tags($item->content), 110) }}
                            </p>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Belum ada berita. Silakan tambahkan dari halaman admin.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: PROFIL + INFO + KONTAK --}}
        <div class="col-lg-4">
            <div class="card mb-3 shadow-sm">
                <div class="card-header bg-success text-white">
                    Profil Singkat
                </div>
                <div class="card-body">
                    <p class="small mb-0">
                        Berdiri sejak 24 Agustus 1992, MTs Miftahul Khair Loa Janan berkomitmen menghasilkan
                        peserta didik yang berilmu, beriman, dan berakhlak mulia. Madrasah aktif menyelenggarakan
                        kegiatan sosial dan keagamaan bagi warga sekitar.
                    </p>
                </div>
            </div>

            <div class="card mb-3 shadow-sm">
                <div class="card-header bg-light">
                    Informasi Pendidikan
                </div>
                <div class="card-body">
                    <ul class="small mb-0">
                        <li>Kurikulum perpaduan umum & keagamaan.</li>
                        <li>Kegiatan ekstrakurikuler: pramuka, hadrah, olahraga, dan lainnya.</li>
                        <li>Pembinaan akhlak dan ibadah melalui kegiatan keagamaan rutin.</li>
                    </ul>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    Kontak
                </div>
                <div class="card-body small">
                    Kecamatan Loa Janan, Kabupaten Kutai Kartanegara<br>
                    Kementerian Agama Republik Indonesia<br>
                    <span class="text-muted">Informasi lebih lanjut, silakan hubungi pihak madrasah.</span>
                </div>
            </div>
        </div>
    </div>
@endsection
