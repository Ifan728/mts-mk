@extends('layout')

@section('title', 'Pengumuman - MTs Miftahul Khair')

@section('content')
    <h2 class="section-title">Pengumuman Madrasah</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            @forelse($announcements as $a)
                <div class="mb-3 border-bottom pb-2">
                    <h5 class="mb-1">{{ $a->judul }}</h5>
                    <div class="text-muted small mb-1">
                        @if($a->start_date)
                            Berlaku: {{ $a->start_date->format('d M Y') }}
                            @if($a->end_date)
                                s/d {{ $a->end_date->format('d M Y') }}
                            @endif
                        @endif
                    </div>
                    <p class="small mb-0" style="white-space: pre-line;">{{ $a->isi }}</p>
                </div>
            @empty
                <p class="text-muted mb-0">Belum ada pengumuman.</p>
            @endforelse

            <div class="mt-2">
                {{ $announcements->links() }}
            </div>
        </div>
    </div>
@endsection
