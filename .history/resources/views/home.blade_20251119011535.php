@extends('layout')

@section('title', 'Beranda - MTs Miftahul Khair')

@section('content')
    <div class="hero">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="mb-3">Selamat Datang di MTs Miftahul Khair Loa Janan</h1>
                <p class="mb-1">
                    MTs Miftahul Khair Loa Janan merupakan lembaga pendidikan tingkat
                    Madrasah Tsanawiyah (MTs) di bawah naungan Kementerian Agama Republik Indonesia.
                </p>
                <p class="mb-2">
                    Visi madrasah:
                    <strong>“Terwujudnya peserta didik yang beriman, berakhlak mulia, cerdas,
                        dan berwawasan luas sesuai ajaran Islam.”</strong>
                </p>
                <a href="{{ route('news.index') }}" class="btn btn-light btn-sm mt-2">
                    Lihat Berita Madrasah
                </a>
            </div>
            <div class="col-md-4 mt-3 mt-md-0">
                <div class="card bg-light text-dark border-0">
                    <div class="card-body">
                        <h6 class="text-uppercase text-muted mb-2">Data Singkat Madrasah</h6>
                        <ul class="list-unstyled mb-0 small">
                            <li>Guru: <strong>{{ $stats['guru'] }}</strong></li>
                            <li>Siswa: <strong>{{ $stats['siswa'] }}</strong></li>
                            <li>Kelas: <strong>{{ $stats['kelas'] }}</strong></li>
                            <li>Ekstrakurikuler: <strong>{{ $stats['ekskul'] }}</strong></li>
                        </ul>
                        <div class="text-muted small mt-2">
                            (Data diambil dari basis data sistem informasi madrasah)
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- kolom kiri: berita --}}
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header bg-success text-white">
                    Berita Terbaru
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

        {{-- kolom kanan: profil & info lain --}}
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header bg-white fw-semibold">
                    Profil Singkat
                </div>
                <div class="card-body small">
                    MTs Miftahul Khair Loa Janan berdiri sejak 24 Agustus 1992.
                    Madrasah berkomitmen menghasilkan peserta didik yang berilmu, beriman,
                    dan berakhlak mulia, serta aktif dalam kegiatan sosial dan keagamaan di lingkungan sekitar.
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header bg-white fw-semibold">
                    Informasi Penting
                </div>
                <div class="card-body small">
                    <ul class="mb-0">
                        <li>Kurikulum berbasis Islam & nasional.</li>
                        <li>Kegiatan: pramuka, hadrah, olahraga, dan pembinaan keagamaan.</li>
                        <li>Lingkungan madrasah yang bersih, sehat, dan religius.</li>
                    </ul>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white fw-semibold">
                    Kontak
                </div>
                <div class="card-body small">
                    Kecamatan Loa Janan, Kabupaten Kutai Kartanegara<br>
                    Kementerian Agama Republik Indonesia
                </div>
            </div>
        </div>
    </div>
@endsection
