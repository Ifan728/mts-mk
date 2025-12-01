@extends('layout')

@section('title', 'Edit Prestasi')

@section('content')
    <h2 class="section-title">Edit Prestasi Siswa</h2>

    @if ($errors->any())
        <div class="alert alert-danger small">
            <ul class="mb-0">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.achievements.update', $achievement->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Judul Prestasi</label>
                    <input type="text" name="judul" class="form-control"
                           value="{{ old('judul', $achievement->judul) }}" required>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Tingkat</label>
                        <input type="text" name="tingkat" class="form-control"
                               value="{{ old('tingkat', $achievement->tingkat) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control"
                               value="{{ old('tanggal', optional($achievement->tanggal)->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Penyelenggara</label>
                        <input type="text" name="penyelenggara" class="form-control"
                               value="{{ old('penyelenggara', $achievement->penyelenggara) }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" rows="3"
                              class="form-control">{{ old('deskripsi', $achievement->deskripsi) }}</textarea>
                </div>

                <a href="{{ route('admin.achievements.index') }}" class="btn btn-secondary">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    Update
                </button>
            </form>
        </div>
    </div>
@endsection
