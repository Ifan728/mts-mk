@extends('layout')

@section('title', 'Tambah Data Guru')

@section('content')
    <h2 class="section-title">Tambah Data Guru</h2>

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
            <form action="{{ route('admin.teachers.store') }}" method="POST">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control"
                               value="{{ old('nama') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">NIP (opsional)</label>
                        <input type="text" name="nip" class="form-control"
                               value="{{ old('nip') }}">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin')=='L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin')=='P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Pendidikan Terakhir</label>
                        <input type="text" name="pendidikan_terakhir" class="form-control"
                               placeholder="S1, S2, dll" value="{{ old('pendidikan_terakhir') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Mata Pelajaran Utama</label>
                        <input type="text" name="mata_pelajaran_utama" class="form-control"
                               placeholder="contoh: Matematika" value="{{ old('mata_pelajaran_utama') }}">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">No. HP</label>
                        <input type="text" name="no_hp" class="form-control"
                               value="{{ old('no_hp') }}">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" rows="2" class="form-control">{{ old('alamat') }}</textarea>
                    </div>
                </div>

                <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary">
                    Batal
                </a>
                <button type="submit" class="btn btn-success">
                    Simpan
                </button>
            </form>
        </div>
    </div>
@endsection
