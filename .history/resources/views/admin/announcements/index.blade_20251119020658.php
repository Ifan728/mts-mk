@extends('layout')

@section('title', 'Admin - Pengumuman')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title mb-0">Kelola Pengumuman</h2>
        <a href="{{ route('admin.announcements.create') }}" class="btn btn-success btn-sm">
            + Tambah Pengumuman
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
                        <th>Mulai</th>
                        <th>Selesai</th>
                        <th>Aktif?</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($announcements as $a)
                        <tr>
                            <td>{{ $a->judul }}</td>
                            <td>{{ $a->start_date ? $a->start_date->format('d M Y') : '-' }}</td>
                            <td>{{ $a->end_date ? $a->end_date->format('d M Y') : '-' }}</td>
                            <td>
                                @if($a->is_active)
                                    <span class="badge text-bg-success">Aktif</span>
                                @else
                                    <span class="badge text-bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.announcements.edit', $a->id) }}"
                                   class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('admin.announcements.destroy', $a->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus pengumuman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted small">
                                Belum ada pengumuman. Klik "Tambah Pengumuman" untuk mengisi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $announcements->links() }}
        </div>
    </div>
@endsection
