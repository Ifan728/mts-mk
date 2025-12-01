@extends('layout')

@section('title', 'Edit Data Siswa')

@section('content')
    <h2 class="section-title">Edit Data Siswa</h2>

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
            <form action="{{ route('admin.students.update', $student->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">NIS</label>
                        <input type="text" name="nis" class="form-control"
                               value="{{ old('nis', $student->nis) }}" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control"
                               value="{{ old('nama', $student->nama) }}" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin', $student->jenis_kelamin)=='L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $student->jenis_kelamin)=='P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control"
                               value="{{ old('tanggal_lahir', $student->tanggal_lahir) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Kelas</label>
                        <select name="kelas_id" class="form-select">
                            <option value="">-- Pilih --</option>
                            @foreach($classes as $c)
                                <option value="{{ $c->id }}"
                                    {{ old('kelas_id', $student->kelas_id) == $c->id ? 'selected' : '' }}>
                                    {{ $c->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Tahun Masuk</label>
                        <input type="text" name="tahun_masuk" class="form-control"
                               value="{{ old('tahun_masuk', $student->tahun_masuk) }}">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" rows="2" class="form-control">{{ old('alamat', $student->alamat) }}</textarea>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Orang Tua/Wali</label>
                        <input type="text" name="nama_ortu" class="form-control"
                               value="{{ old('nama_ortu', $student->nama_ortu) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">No. HP Orang Tua</label>
                        <input type="text" name="no_hp_ortu" class="form-control"
                               value="{{ old('no_hp_ortu', $student->no_hp_ortu) }}">
                    </div>
                </div>

                <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    Update
                </button>
            </form>
        </div>
    </div>
@endsection
