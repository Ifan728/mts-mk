@extends('layout')

@section('title', 'Edit Berita')

@section('content')
<h2 class="mb-3">Edit Berita</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.news.update', $news->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Judul</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $news->title) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Isi Berita</label>
        <textarea name="content" rows="6" class="form-control">{{ old('content', $news->content) }}</textarea>
    </div>

    <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection
