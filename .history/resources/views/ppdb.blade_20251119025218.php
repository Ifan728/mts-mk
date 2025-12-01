@extends('layout')

@section('title', 'PPDB - Pendaftaran Peserta Didik Baru')

@section('content')
    <h2 class="section-title mb-3">Formulir PPDB MTs Miftahul Khair</h2>

    <div class="row">
        <div class="col-md-7">
            @if(session('success'))
                <div class="alert alert-success small">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <form action="{{ route('ppdb.store') }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control"
                                   value="{{ old('nama') }}" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">NISN</label>
                            <input type="text" name="nisn" class="form-control"
                                   value="{{ old('nisn') }}">
                        </div>

                        <div class="row mb-2">
                            <div class="col-md-4">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="L" {{ old('jenis_kelamin')=='L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin')=='P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Asal Sekolah</label>
                                <input type="text" name="asal_sekolah" class="form-control"
                                       value="{{ old('asal_sekolah') }}">
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" rows="2" class="form-control">{{ old('alamat') }}</textarea>
                        </div>

                        <div class="row mb-2">
                            <div class="col-md-6">
                                <label class="form-label">Nama Orang Tua/Wali</label>
                                <input type="text" name="nama_ortu" class="form-control"
                                       value="{{ old('nama_ortu') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. HP</label>
                                <input type="text" name="no_hp" class="form-control"
                                       value="{{ old('no_hp') }}">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success">
                            Kirim Pendaftaran
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    Informasi PPDB
                </div>
                <div class="card-body small">
                    <p class="mb-1">
                        Silakan mengisi formulir dengan data yang benar sesuai dokumen resmi
                        (KK, Akta Kelahiran, dan ijazah/rapor terakhir).
                    </p>
                    <ul class="mb-0">
                        <li>Setelah mengirim, data akan masuk ke admin.</li>
                        <li>Status pendaftaran dapat dilihat oleh admin pada menu PPDB.</li>
                        <li>Pihak madrasah akan menghubungi nomor HP yang dicantumkan.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
