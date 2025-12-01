@extends('layout')

@section('title', 'Prestasi Siswa - MTs Miftahul Khair')

@section('content')
    <div class="row mb-3">
        <div class="col">
            <h1 class="mb-2">Prestasi Siswa MTs Miftahul Khair</h1>
            <p class="text-muted mb-0">
                Daftar prestasi akademik maupun non-akademik yang diraih oleh siswa MTs Miftahul Khair Loa Janan.
            </p>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            @forelse($achievements as $item)
                <div class="p-3 achievement-item">
                    <div class="d-flex justify-content-between flex-wrap">
                        <div>
                            <h5 class="mb-1">{{ $item->judul ?? 'Prestasi Siswa' }}</h5>

                            @if(!empty($item->nama_siswa))
                                <div class="small text-muted">
                                    Oleh: {{ $item->nama_siswa }}
                                </div>
                            @endif

                            <p class="mb-2 small text-muted">
                                {{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi ?? ''), 160) }}
                            </p>

                            @if(!empty($item->tingkat))
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    Tingkat: {{ $item->tingkat }}
                                </span>
                            @endif
                        </div>

                        <div class="text-end small text-muted mt-2 mt-md-0 ms-md-3">
                            {{ optional($item->tanggal)->format('d M Y') }}
                        </div>
                    </div>
                </div>

                @if (! $loop->last)
                    <hr class="my-0">
                @endif
            @empty
                <div class="p-3 text-muted small">
                    Belum ada data prestasi.
                </div>
            @endforelse
        </div>

        @if ($achievements instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="card-footer bg-white border-0">
                {{ $achievements->links() }}
            </div>
        @endif
    </div>
@endsection
