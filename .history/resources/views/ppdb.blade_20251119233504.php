@extends('layout')

@section('title', 'PPDB - MTs Miftahul Khair Loa Janan')

@section('content')
<div class="row">
    <div class="col-lg-8 mb-3">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h2 class="mb-2 text-success">Pendaftaran Peserta Didik Baru (PPDB)</h2>
                <p class="mb-2">
                    Formulir ini digunakan untuk pendaftaran calon peserta didik baru di
                    <strong>MTs Miftahul Khair Loa Janan</strong>.
                </p>
                <ul class="mb-0">
                    <li>Isi data dengan jujur dan sesuai dokumen resmi (KK, ijazah, dll).</li>
                    <li>Setelah mengirim formulir, data akan diverifikasi oleh panitia PPDB.</li>
                    <li>Status pendaftar dapat dilihat di menu <strong>Admin &gt; Data PPDB</strong> (khusus admin).</li>
                </ul>
            </div>
        </div>

        {{-- Notifikasi sukses --}}
        @if(session('success'))
            <div class="alert alert-success small">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error validasi --}}
        @if($errors->any())
            <div class="alert alert-danger small">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5 class="mb-3">Formulir PPDB Online</h5>

                <form action="{{ route('ppdb.submit') }}" method="POST">
                    @csrf

                    {{-- NAMA LENGKAP --}}
                    <div class="mb-2">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control"
                               value="{{ old('nama_lengkap') }}" required>
                    </div>

                    <div class="row">
                        {{-- NISN --}}
                        <div class="col-md-6 mb-2">
                            <label class="form-label">NISN</label>
                            <input type="text" name="nisn" class="form-control"
                                   value="{{ old('nisn') }}">
                        </div>

                        {{-- JENIS KELAMIN --}}
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                    </div>

                    {{-- TANGGAL LAHIR --}}
                    <div class="mb-2">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control"
                               value="{{ old('tanggal_lahir') }}" required>
                    </div>

                    {{-- ASAL SEKOLAH --}}
                    <div class="mb-2">
                        <label class="form-label">Asal Sekolah</label>
                        <input type="text" name="asal_sekolah" class="form-control"
                               value="{{ old('asal_sekolah') }}">
                    </div>

                    {{-- ALAMAT RUMAH --}}
                    <div class="mb-2">
                        <label class="form-label">Alamat Rumah</label>
                        <textarea name="alamat" rows="2" class="form-control" required>{{ old('alamat') }}</textarea>
                    </div>

                    <div class="row">
                        {{-- NO HP ORANG TUA/WALI --}}
                        <div class="col-md-6 mb-2">
                            <label class="form-label">No. HP Orang Tua / Wali</label>
                            <input type="text" name="no_hp_ortu" class="form-control"
                                   value="{{ old('no_hp_ortu') }}">
                        </div>

                        {{-- NAMA ORANG TUA/WALI --}}
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Nama Orang Tua / Wali</label>
                            <input type="text" name="nama_ortu" class="form-control"
                                   value="{{ old('nama_ortu') }}">
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-success">
                            Kirim Pendaftaran
                        </button>
                        <button type="reset" class="btn btn-outline-secondary">
                            Reset
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Sidebar info PPDB --}}
    <div class="col-lg-4 mb-3">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-success text-white">
                Informasi PPDB
            </div>
            <div class="card-body small">
                <p class="mb-2">
                    <strong>Persyaratan umum:</strong>
                </p>
                <ul class="mb-2">
                    <li>Lulusan SD/MI atau sederajat.</li>
                    <li>Fotokopi KK dan Akta Kelahiran.</li>
                    <li>Pas foto terbaru (sesuai ketentuan madrasah).</li>
                </ul>
                <p class="mb-0">
                    Berkas fisik diserahkan langsung ke madrasah setelah dinyatakan
                    <strong>diterima</strong>.
                </p>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-light">
                Kontak Panitia
            </div>
            <div class="card-body small">
                <p class="mb-1">MTs Miftahul Khair Loa Janan</p>
                <p class="mb-1">Kecamatan Loa Janan, Kabupaten Kutai Kartanegara</p>
                <p class="mb-1">Kementerian Agama Republik Indonesia</p>
                <p class="mb-0"><em>Silakan datang langsung ke madrasah
                    pada jam kerja untuk informasi lebih lanjut.</em></p>
            </div>
        </div>
    </div>
</div>
@endsection
