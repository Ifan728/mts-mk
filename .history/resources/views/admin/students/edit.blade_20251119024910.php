@extends('layout')

@section('title', 'Edit Data Siswa')

@section('content')
    <h2 class="section-title mb-3">Edit Data Siswa</h2>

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

                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">NIS</label>
                        <input type="text" name="nis" class="form-control"
                               value="{{ old('nis', $student->nis) }}" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control"
                               value="{{ old('nama', $student->nama) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Kelas (tulis manual)</label>
                        <input type="text" name="kelas" class="form-control"
                               value="{{ old('kelas', $student->kelas) }}"
                               placeholder="contoh: VII A">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin', $student->jenis_kelamin)=='L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $student->jenis_kelamin)=='P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control"
                               value="{{ old('tanggal_lahir', optional($student->tanggal_lahir)->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Tahun Masuk</label>
                        <input type="number" name="tahun_masuk" class="form-control"
                               value="{{ old('tahun_masuk', $student->tahun_masuk) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control"
                               value="{{ old('alamat', $student->alamat) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Nama Orang Tua/Wali</label>
                        <input type="text" name="nama_ortu" class="form-control"
                               value="{{ old('nama_ortu', $student->nama_ortu) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">No. HP Orang Tua</label>
                        <input type="text" name="no_hp_ortu" class="form-control"
                               value="{{ old('no_hp_ortu', $student->no_hp_ortu) }}">
                    </div>
                </div>

                <div class="mt-3">
                    <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
@endsection
