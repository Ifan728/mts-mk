@extends('layout')

@section('title', 'Admin - Data Guru')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title mb-0">Data Guru MTs Miftahul Khair</h2>
        <a href="{{ route('admin.teachers.create') }}" class="btn btn-success btn-sm">
            + Tambah Guru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success small">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>NIP</th>
                        <th>JK</th>
                        <th>Mata Pelajaran</th>
                        <th>No. HP</th>
                        <th style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teachers as $t)
                        <tr>
                            <td>{{ $t->nama }}</td>
                            <td>{{ $t->nip ?? '-' }}</td>
                            <td>{{ $t->jenis_kelamin }}</td>
                            <td>{{ $t->mata_pelajaran_utama ?? '-' }}</td>
                            <td>{{ $t->no_hp ?? '-' }}</td>
                            <td>
                                <a href="{{ route('admin.teachers.edit', $t->id) }}"
                                   class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('admin.teachers.destroy', $t->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus data guru ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted small">
                                Belum ada data guru. Klik "Tambah Guru" untuk mengisi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $teachers->links() }}
        </div>
    </div>
@endsection
