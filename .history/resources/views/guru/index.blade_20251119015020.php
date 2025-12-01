@extends('layout')

@section('title', 'Data Guru - MTs Miftahul Khair')

@section('content')
    <h2 class="section-title">Daftar Guru MTs Miftahul Khair</h2>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Mata Pelajaran</th>
                        <th>Pendidikan</th>
                        <th>No. HP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teachers as $t)
                        <tr>
                            <td>{{ $t->nama }}</td>
                            <td>{{ $t->mata_pelajaran_utama ?? '-' }}</td>
                            <td>{{ $t->pendidikan_terakhir ?? '-' }}</td>
                            <td>{{ $t->no_hp ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted small">
                                Belum ada data guru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
