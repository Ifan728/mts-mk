@extends('layout')

@section('title', 'Beranda - MTs Miftahul Khair')

@section('content')
    <div class="hero-box">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="mb-3">Selamat Datang di MTs Miftahul Khair Loa Janan</h1>
                <p>
                    MTs Miftahul Khair Loa Janan merupakan lembaga pendidikan tingkat
                    Madrasah Tsanawiyah (MTs) di bawah naungan Kementerian Agama Republik Indonesia.
                </p>
                <p>
                    Visi madrasah:
                    <strong>“Terwujudnya peserta didik yang beriman, berakhlak mulia, cerdas,
                        dan berwawasan luas sesuai ajaran Islam.”</strong>
                </p>
                <a href="{{ route('news.index') }}" class="btn btn-light btn-sm mt-2">
                    Lihat Berita Madrasah
                </a>
            </div>
            <div class="col-md-4 mt-3 mt-md-0">
                <div class="card bg-light border-0 shadow-sm">
                    <div class="card-body small">
                        <div class="section-title">Profil Singkat</div>
                        <p class="mb-1">
                            Berdiri sejak 24 Agustus 1992, MTs Miftahul Khair Loa Janan berkomitmen
                            menghasilkan peserta didik yang berilmu, beriman, dan berakhlak mulia.
                        </p>
                        <p class="mb-0">
                            Madrasah aktif menyelenggarakan kegiatan sosial dan keagamaan bagi warga sekitar.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- kolom kiri: berita --}}
        <div class="col-lg-8">
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white">
                    <span class="section-title mb-0">Berita Terbaru</span>
                </div>
                <div class="card-body">
                    @forelse($latestNews as $item)
                        <div class="mb-3 border-bottom pb-2">
                            <a href="{{ route('news.show', $item->slug) }}"
                               class="fw-semibold text-success text-decoration-none">
                                {{ $item->title }}
                            </a>
                            <div class="text-muted small">
                                {{ $item->created_at->format('d M Y') }}
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Belum ada berita yang dipublikasikan.</p>
                    @endforelse

                    <div class="mt-2">
                        <a href="{{ route('news.index') }}" class="small text-decoration-none">
                            Lihat semua berita →
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- kolom kanan: info lainnya --}}
        <div class="col-lg-4">
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white">
                    <span class="section-title mb-0">Informasi Pendidikan</span>
                </div>
                <div class="card-body small">
                    <ul class="mb-0">
                        <li>Kurikulum perpaduan umum & keagamaan.</li>
                        <li>Kegiatan ekstrakurikuler: pramuka, hadrah, olahraga, dll.</li>
                        <li>Pembinaan akhlak dan ibadah melalui kegiatan keagamaan rutin.</li>
                    </ul>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <span class="section-title mb-0">Kontak</span>
                </div>
                <div class="card-body small">
                    Kecamatan Loa Janan, Kabupaten Kutai Kartanegara<br>
                    Kementerian Agama Republik Indonesia
                </div>
            </div>
        </div>
    </div>
@endsection
