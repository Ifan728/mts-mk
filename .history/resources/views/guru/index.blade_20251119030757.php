@extends('layout')

@section('title', 'Data Guru - MTs Miftahul Khair')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="section-title mb-0">Daftar Guru MTs Miftahul Khair</h2>
            <div class="text-muted small">
                Tenaga pendidik yang siap membimbing siswa menjadi generasi berilmu dan berakhlak mulia.
            </div>
        </div>
    </div>

    @if($teachers->isEmpty())
        <div class="alert alert-info small">
            Belum ada data guru yang dimasukkan. Silakan tambahkan melalui menu <strong>Admin &gt; Data Guru</strong>.
        </div>
    @else
        <div class="row g-3">
            @foreach($teachers as $t)
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm h-100 border-0">
                        <div class="card-body d-flex">
                            {{-- lingkaran inisial guru --}}
                            <div class="me-3">
                                @php
                                    $initial = strtoupper(mb_substr($t->nama, 0, 1));
                                @endphp
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                     style="width: 52px; height: 52px; background-color:#1987541a; color:#198754; font-weight:700;">
                                    {{ $initial }}
                                </div>
                            </div>

                            <div class="flex-grow-1">
                                <h5 class="mb-1">{{ $t->nama }}</h5>

                                <div class="mb-1">
                                    @if($t->mata_pelajaran_utama)
                                        <span class="badge text-bg-success">
                                            {{ $t->mata_pelajaran_utama }}
                                        </span>
                                    @else
                                        <span class="badge text-bg-secondary">
                                            Guru
                                        </span>
                                    @endif
                                </div>

                                <div class="small text-muted mb-1">
                                    @if($t->pendidikan_terakhir)
                                        Pendidikan: {{ $t->pendidikan_terakhir }}
                                    @endif
                                    @if($t->nip)
                                        <span class="ms-2">NIP: {{ $t->nip }}</span>
                                    @endif
                                </div>

                                <div class="small text-muted">
                                    @if($t->no_hp)
                                        <div><i class="bi bi-telephone"></i> No. HP: {{ $t->no_hp }}</div>
                                    @endif
                                    @if($t->alamat)
                                        <div><i class="bi bi-geo-alt"></i> Alamat: {{ $t->alamat }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
