@extends('layout')

@section('title', 'Beranda - MTs Miftahul Khair')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body">
                <h1 class="card-title">Selamat Datang di MTs Miftahul Khair Loa Janan</h1>
                <p class="card-text">
                    MTs Miftahul Khair Loa Janan merupakan lembaga pendidikan tingkat Madrasah Tsanawiyah (MTs)
                    yang berada di bawah naungan Kementerian Agama Republik Indonesia.
                </p>
                <p class="card-text">
                    Visi madrasah:
                    <strong>“Terwujudnya peserta didik yang beriman, berakhlak mulia, cerdas, dan berwawasan luas sesuai ajaran Islam.”</strong>
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-success text-white">
                Berita Terbaru
            </div>
            <div class="card-body">
                @forelse($latestNews as $item)
                    <div class="mb-3 border-bottom pb-2">
                        <a href="{{ route('news.show', $item->slug) }}" class="fw-semibold text-success text-decoration-none">
                            {{ $item->title }}
                        </a>
                        <div class="text-muted small">
                            {{ $item->created_at->format('d M Y') }}
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Belum ada berita.</p>
                @endforelse
                <a href="{{ route('news.index') }}" class="small text-decoration-none">Lihat semua berita &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header bg-light">
                Profil Singkat
            </div>
            <div class="card-body">
                <p class="small mb-0">
                    Berdiri sejak 24 Agustus 1992, MTs Miftahul Khair Loa Janan berkomitmen menghasilkan peserta didik
                    yang berilmu, beriman, dan berakhlak mulia.
                </p>
            </div>
        </div>
        <div class="card">
            <div class="card-header bg-light">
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
