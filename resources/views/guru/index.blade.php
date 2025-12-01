@extends('layout')

@section('title', 'Data Guru - MTs Miftahul Khair')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="section-title mb-0">Daftar Guru MTs Miftahul Khair</h2>
            <div class="text-muted small">
                Tenaga pendidik yang membimbing siswa menjadi generasi berilmu dan berakhlak mulia.
            </div>
        </div>
    </div>

    @if($teachers->isEmpty())
        <div class="alert alert-info small">
            Belum ada data guru yang dimasukkan. Tambahkan melalui menu
            <strong>Admin &gt; Data Guru</strong>.
        </div>
    @else
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 30%;">Nama</th>
                            <th style="width: 25%;">Mata Pelajaran</th>
                            <th style="width: 15%;">Pendidikan</th>
                            <th style="width: 15%;">NIP</th>
                            <th style="width: 15%;">Kontak</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teachers as $t)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $t->nama }}</div>
                                    @if($t->alamat)
                                        <div class="small text-muted">
                                            {{ $t->alamat }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($t->mata_pelajaran_utama)
                                        {{ $t->mata_pelajaran_utama }}
                                    @else
                                        <span class="text-muted small">Guru</span>
                                    @endif
                                </td>
                                <td>
                                    @if($t->pendidikan_terakhir)
                                        {{ $t->pendidikan_terakhir }}
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($t->nip)
                                        {{ $t->nip }}
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($t->no_hp)
                                        <span class="small">{{ $t->no_hp }}</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
