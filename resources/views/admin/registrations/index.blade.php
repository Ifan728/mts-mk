@extends('layout')

@section('title', 'Admin - Data Pendaftar PPDB')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title mb-0">Data Pendaftar PPDB</h2>
        <span class="small text-muted">Menampilkan pendaftar dari formulir PPDB di halaman depan.</span>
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
                        <th>NISN</th>
                        <th>JK</th>
                        <th>Asal Sekolah</th>
                        <th>No. HP</th>
                        <th>Nama Orang Tua</th>
                        <th>Status</th>
                        <th>Daftar</th>
                        <th style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registrations as $r)
                        <tr>
                            <td>{{ $r->nama }}</td>
                            <td>{{ $r->nisn ?? '-' }}</td>
                            <td>{{ $r->jenis_kelamin }}</td>
                            <td>{{ $r->asal_sekolah ?? '-' }}</td>
                            <td>{{ $r->no_hp ?? '-' }}</td>
                            <td>{{ $r->nama_ortu ?? '-' }}</td>
                            <td>
                                @if($r->status === 'baru')
                                    <span class="badge text-bg-warning">Baru</span>
                                @elseif($r->status === 'diterima')
                                    <span class="badge text-bg-success">Diterima</span>
                                @else
                                    <span class="badge text-bg-danger">Ditolak</span>
                                @endif
                            </td>
                            <td class="small text-muted">
                                {{ $r->created_at->format('d M Y') }}
                            </td>
                            <td>
                                {{-- Ubah status --}}
                                <form action="{{ route('admin.registrations.updateStatus', $r->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="form-select form-select-sm d-inline w-auto">
                                        <option value="baru" {{ $r->status=='baru' ? 'selected' : '' }}>Baru</option>
                                        <option value="diterima" {{ $r->status=='diterima' ? 'selected' : '' }}>Diterima</option>
                                        <option value="ditolak" {{ $r->status=='ditolak' ? 'selected' : '' }}>Ditolak</option>
                                    </select>
                                    <button class="btn btn-sm btn-primary mt-1">
                                        Simpan
                                    </button>
                                </form>

                                {{-- Hapus --}}
                                <form action="{{ route('admin.registrations.destroy', $r->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus data pendaftar ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger mt-1">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted small">
                                Belum ada pendaftar. Form PPDB ada di menu <strong>PPDB</strong> halaman depan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $registrations->links() }}
        </div>
    </div>
@endsection
