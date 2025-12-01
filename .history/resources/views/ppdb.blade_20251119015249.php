@extends('layout')

@section('title', 'PPDB - MTs Miftahul Khair')

@section('content')
    <h2 class="section-title">Form Pendaftaran Peserta Didik Baru (PPDB)</h2>

    <div class="row">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success small">{{ session('success') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger small">
                            <ul class="mb-0">
                                @foreach($errors->all() as $e)
                                    <li>{{ $e }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('ppdb.submit') }}" method="POST">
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
                        <div class="mb-2">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                <option value="L" {{ old('jenis_kelamin')=='L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin')=='P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Asal Sekolah</label>
                            <input type="text" name="asal_sekolah" class="form-control"
                                   value="{{ old('asal_sekolah') }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" rows="2" class="form-control">{{ old('alamat') }}</textarea>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">No. HP</label>
                            <input type="text" name="no_hp" class="form-control"
                                   value="{{ old('no_hp') }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Nama Orang Tua/Wali</label>
                            <input type="text" name="nama_ortu" class="form-control"
                                   value="{{ old('nama_ortu') }}">
                        </div>

                        <button class="btn btn-success btn-sm">Kirim Pendaftaran</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-5 mt-3 mt-md-0">
            <div class="card shadow-sm">
                <div class="card-body small">
                    <p class="mb-1">
                        Form ini digunakan untuk pendaftaran calon peserta didik baru MTs Miftahul Khair Loa Janan.
                    </p>
                    <p class="mb-0 text-muted">
                        Data yang masuk akan diproses oleh panitia penerimaan peserta didik baru.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
