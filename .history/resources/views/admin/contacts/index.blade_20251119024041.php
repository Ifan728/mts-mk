@extends('layout')

@section('title', 'Admin - Pesan Kontak')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title mb-0">Pesan Kontak dari Website</h2>
        <span class="small text-muted">Pesan dikirim dari formulir di halaman Kontak.</span>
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
                        <th>Email</th>
                        <th>Subjek</th>
                        <th>Pesan</th>
                        <th>Dikirim</th>
                        <th style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $m)
                        <tr>
                            <td>{{ $m->nama }}</td>
                            <td>{{ $m->email }}</td>
                            <td>{{ $m->subjek ?? '-' }}</td>
                            <td class="small" style="max-width: 320px;">
                                {{ \Illuminate\Support\Str::limit($m->pesan, 120) }}
                            </td>
                            <td class="small text-muted">
                                {{ $m->created_at->format('d M Y H:i') }}
                            </td>
                            <td>
                                <form action="{{ route('admin.contacts.destroy', $m->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin hapus pesan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted small">
                                Belum ada pesan masuk. Form kontak ada di menu <strong>Kontak</strong> halaman depan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $messages->links() }}
        </div>
    </div>
@endsection
