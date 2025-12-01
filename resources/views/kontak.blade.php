@extends('layout')

@section('title', 'Kontak - MTs Miftahul Khair')

@section('content')
<div class="row">
    <div class="col-lg-7 mb-3">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h2 class="mb-2 text-success">Formulir Kontak</h2>
                <p class="mb-0 text-muted">
                    Silakan gunakan formulir di bawah ini untuk mengirimkan pertanyaan, saran,
                    atau informasi lain kepada pihak madrasah.
                </p>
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
                <form action="{{ route('kontak.submit') }}" method="POST">
                    @csrf

                    <div class="mb-2">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control"
                               value="{{ old('nama') }}" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email') }}" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Subjek</label>
                        <input type="text" name="subjek" class="form-control"
                               value="{{ old('subjek') }}">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Pesan</label>
                        <textarea name="pesan" rows="4" class="form-control" required>{{ old('pesan') }}</textarea>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-success">
                            Kirim Pesan
                        </button>
                        <button type="reset" class="btn btn-outline-secondary">
                            Reset
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Sidebar informasi madrasah --}}
    <div class="col-lg-5 mb-3">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-success text-white">
                Informasi Madrasah
            </div>
            <div class="card-body small">
                <p class="mb-1"><strong>MTs Miftahul Khair Loa Janan</strong></p>
                <p class="mb-1">Kecamatan Loa Janan</p>
                <p class="mb-1">Kabupaten Kutai Kartanegara</p>
                <p class="mb-2">Kementerian Agama Republik Indonesia</p>
                <p class="mb-0 text-muted">
                    Untuk informasi lebih lanjut, silakan datang langsung ke madrasah pada jam kerja
                    atau hubungi panitia/pegawai terkait.
                </p>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-light">
                Catatan
            </div>
            <div class="card-body small">
                <p class="mb-0">
                    Pesan yang Anda kirim akan masuk ke sistem dan dapat dilihat oleh admin pada menu
                    <strong>Admin &gt; Pesan Kontak</strong>. Pastikan Anda mengisi data dengan benar agar mudah
                    ditindaklanjuti.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
