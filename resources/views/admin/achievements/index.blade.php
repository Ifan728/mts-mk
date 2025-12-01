@extends('layout')

@section('title', 'Admin - Prestasi')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title mb-0">Kelola Prestasi Siswa</h2>
        <a href="{{ route('admin.achievements.create') }}" class="btn btn-success btn-sm">
            + Tambah Prestasi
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
                        <th>Judul</th>
                        <th>Tingkat</th>
                        <th>Tanggal</th>
                        <th>Penyelenggara</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($achievements as $p)
                        <tr>
                            <td>{{ $p->judul }}</td>
                            <td>{{ $p->tingkat ?? '-' }}</td>
                            <td>{{ $p->tanggal ? $p->tanggal->format('d M Y') : '-' }}</td>
                            <td>{{ $p->penyelenggara ?? '-' }}</td>
                            <td>
                                <a href="{{ route('admin.achievements.edit', $p->id) }}"
                                   class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('admin.achievements.destroy', $p->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus prestasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted small">
                                Belum ada data prestasi. Klik "Tambah Prestasi" untuk mengisi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $achievements->links() }}
        </div>
    </div>
@endsection
