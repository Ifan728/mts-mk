@extends('layout')

@section('title', 'Data Guru - MTs Miftahul Khair')

@section('content')
    <h2 class="section-title mb-3">Daftar Guru MTs Miftahul Khair</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            @forelse($teachers as $t)
                <div class="row mb-3 pb-3 border-bottom">
                    <div class="col-md-8">
                        <h5 class="mb-1">{{ $t->nama }}</h5>
                        <div class="small text-muted mb-1">
                            @if($t->mata_pelajaran_utama)
                                {{ $t->mata_pelajaran_utama }}
                            @else
                                Guru
                            @endif
                        </div>
                        <div class="small">
                            @if($t->pendidikan_terakhir)
                                <span class="me-3">
                                    Pendidikan: {{ $t->pendidikan_terakhir }}
                                </span>
                            @endif
                            @if($t->nip)
                                <span class="me-3">
                                    NIP: {{ $t->nip }}
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4 small text-muted">
                        @if($t->no_hp)
                            <div>No. HP: {{ $t->no_hp }}</div>
                        @endif
                        @if($t->alamat)
                            <div>Alamat: {{ $t->alamat }}</div>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-muted mb-0">Belum ada data guru yang dimasukkan.</p>
            @endforelse
        </div>
    </div>
@endsection
