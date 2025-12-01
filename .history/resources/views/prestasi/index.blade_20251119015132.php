@extends('layout')

@section('title', 'Prestasi Siswa - MTs Miftahul Khair')

@section('content')
    <h2 class="section-title">Prestasi Siswa MTs Miftahul Khair</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            @forelse($achievements as $p)
                <div class="mb-3 border-bottom pb-2">
                    <h5 class="mb-1">{{ $p->judul }}</h5>
                    <div class="text-muted small mb-1">
                        {{ $p->tingkat ? 'Tingkat: ' . $p->tingkat . ' | ' : '' }}
                        @if($p->tanggal)
                            {{ $p->tanggal->format('d M Y') }}
                        @endif
                    </div>
                    @if($p->penyelenggara)
                        <div class="small mb-1">Penyelenggara: {{ $p->penyelenggara }}</div>
                    @endif
                    <p class="small mb-0" style="white-space: pre-line;">{{ $p->deskripsi }}</p>
                </div>
            @empty
                <p class="text-muted mb-0">Belum ada data prestasi.</p>
            @endforelse

            <div class="mt-2">
                {{ $achievements->links() }}
            </div>
        </div>
    </div>
@endsection
