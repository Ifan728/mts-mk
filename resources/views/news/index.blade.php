@extends('layout')

@section('title', 'Berita - MTs Miftahul Khair')

@section('content')
<h2 class="mb-3">Berita Madrasah</h2>

<div class="row">
    @forelse($news as $item)
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <a href="{{ route('news.show', $item->slug) }}" class="fw-semibold text-success text-decoration-none">
                        {{ $item->title }}
                    </a>
                    <div class="text-muted small mb-2">
                        {{ $item->created_at->format('d M Y') }}
                    </div>
                    <p class="card-text small">
                        {{ \Illuminate\Support\Str::limit(strip_tags($item->content), 90) }}
                    </p>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada berita.</p>
    @endforelse
</div>

<div class="mt-3">
    {{ $news->links() }}
</div>
@endsection
