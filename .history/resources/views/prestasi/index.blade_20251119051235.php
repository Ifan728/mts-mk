@extends('layout')

@section('title', 'Prestasi - MTs Miftahul Khair')

@section('content')
<div class="row">
    <div class="col-12 mb-3">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h2 class="mb-2 text-success">Prestasi Peserta Didik</h2>
                <p class="mb-0 text-muted">
                    Halaman ini menampilkan daftar prestasi yang diraih oleh peserta didik
                    MTs Miftahul Khair Loa Janan pada berbagai bidang dan tingkatan lomba.
                </p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        @if($achievements->count() === 0)
            <div class="card shadow-sm">
                <div class="card-body text-center text-muted">
                    Belum ada data prestasi yang ditambahkan.
                </div>
            </div>
        @else
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 40px;">No</th>
                                    <th>Judul Prestasi</th>
                                    <th style="width: 120px;">Tanggal</th>
                                    <th style="width: 120px;">Tingkat</th>
                                    <th>Penyelenggara</th>
                                    <th style="width: 260px;">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($achievements as $index => $item)
                                    <tr>
                                        <td>{{ $loop->iteration + ($achievements->currentPage() - 1) * $achievements->perPage() }}</td>
                                        <td>{{ $item->judul }}</td>
                                        <td>
                                            @if($item->tanggal)
                                                {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->tingkat)
                                                <span class="badge bg-success">
                                                    {{ strtoupper($item->tingkat) }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>{{ $item->penyelenggara ?? '-' }}</td>
                                        <td>
                                            @if($item->deskripsi)
                                                <span class="small">
                                                    {{ \Illuminate\Support\Str::limit($item->deskripsi, 110) }}
                                                </span>
                                            @else
                                                <span class="text-muted small">Tidak ada keterangan.</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                {{ $achievements->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
