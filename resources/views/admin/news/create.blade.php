@extends('layout')

@section('title', 'Tambah Berita')

@section('content')
    <h2 class="section-title">Tambah Berita Madrasah</h2>

    @if ($errors->any())
        <div class="alert alert-danger small">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.news.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Judul Berita</label>
                    <input type="text" name="title" class="form-control"
                           value="{{ old('title') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi Berita</label>
                    <textarea name="content" rows="6"
                              class="form-control" required>{{ old('content') }}</textarea>
                </div>

                <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">
                    Batal
                </a>
                <button type="submit" class="btn btn-success">
                    Simpan
                </button>
            </form>
        </div>
    </div>
@endsection
