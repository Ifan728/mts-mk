@extends('layout')

@section('title', $item->title . ' - Berita')

@section('content')
<div class="card">
    <div class="card-body">
        <h2 class="card-title">{{ $item->title }}</h2>
        <div class="text-muted small mb-3">
            Dipublikasikan: {{ $item->created_at->format('d M Y') }}
        </div>
        <p class="card-text" style="white-space: pre-line;">
            {{ $item->content }}
        </p>
    </div>
</div>
@endsection
