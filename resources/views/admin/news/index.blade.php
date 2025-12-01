@extends('layout')

@section('title', 'Admin - Berita')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title mb-0">Kelola Berita Madrasah</h2>
        <a href="{{ route('admin.news.create') }}" class="btn btn-success btn-sm">
            + Tambah Berita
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
                        <th style="width: 160px;">Tanggal</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($news as $item)
                        <tr>
                            <td>{{ $item->title }}</td>
                            <td>{{ $item->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('admin.news.edit', $item->id) }}"
                                   class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('admin.news.destroy', $item->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus berita ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted small">
                                Belum ada berita. Klik "Tambah Berita" untuk mengisi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $news->links() }}
        </div>
    </div>
@endsection
