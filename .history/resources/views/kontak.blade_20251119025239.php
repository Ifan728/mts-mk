@extends('layout')

@section('title', 'Kontak - MTs Miftahul Khair')

@section('content')
    <h2 class="section-title mb-3">Hubungi Kami</h2>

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
                    <form action="{{ route('kontak.store') }}" method="POST">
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

                        <button type="submit" class="btn btn-success">
                            Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    Informasi Madrasah
                </div>
                <div class="card-body small">
                    <p class="mb-1 fw-semibold">MTs Miftahul Khair Loa Janan</p>
                    <p class="mb-1">
                        Kecamatan Loa Janan, Kabupaten Kutai Kartanegara<br>
                        Di bawah naungan Kementerian Agama Republik Indonesia.
                    </p>
                    <p class="mb-0">
                        Silakan kirim pesan melalui form, atau datang langsung pada jam kerja madrasah.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
