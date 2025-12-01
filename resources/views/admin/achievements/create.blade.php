@extends('layout')

@section('title', 'Tambah Prestasi')

@section('content')
    <h2 class="section-title">Tambah Prestasi Siswa</h2>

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
            <form action="{{ route('admin.achievements.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Judul Prestasi</label>
                    <input type="text" name="judul" class="form-control"
                           value="{{ old('judul') }}" required>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Tingkat</label>
                        <input type="text" name="tingkat" class="form-control"
                               placeholder="Kecamatan, Kabupaten, Provinsi, Nasional"
                               value="{{ old('tingkat') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control"
                               value="{{ old('tanggal') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Penyelenggara</label>
                        <input type="text" name="penyelenggara" class="form-control"
                               value="{{ old('penyelenggara') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" rows="3"
                              class="form-control">{{ old('deskripsi') }}</textarea>
                </div>

                <a href="{{ route('admin.achievements.index') }}" class="btn btn-secondary">
                    Batal
                </a>
                <button type="submit" class="btn btn-success">
                    Simpan
                </button>
            </form>
        </div>
    </div>
@endsection
