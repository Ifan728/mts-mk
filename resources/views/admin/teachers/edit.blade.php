@extends('layout')

@section('title', 'Edit Data Guru')

@section('content')
    <h2 class="section-title">Edit Data Guru</h2>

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
            <form action="{{ route('admin.teachers.update', $teacher->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control"
                               value="{{ old('nama', $teacher->nama) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">NIP (opsional)</label>
                        <input type="text" name="nip" class="form-control"
                               value="{{ old('nip', $teacher->nip) }}">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin', $teacher->jenis_kelamin)=='L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $teacher->jenis_kelamin)=='P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Pendidikan Terakhir</label>
                        <input type="text" name="pendidikan_terakhir" class="form-control"
                               value="{{ old('pendidikan_terakhir', $teacher->pendidikan_terakhir) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Mata Pelajaran Utama</label>
                        <input type="text" name="mata_pelajaran_utama" class="form-control"
                               value="{{ old('mata_pelajaran_utama', $teacher->mata_pelajaran_utama) }}">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">No. HP</label>
                        <input type="text" name="no_hp" class="form-control"
                               value="{{ old('no_hp', $teacher->no_hp) }}">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" rows="2" class="form-control">{{ old('alamat', $teacher->alamat) }}</textarea>
                    </div>
                </div>

                <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    Update
                </button>
            </form>
        </div>
    </div>
@endsection
