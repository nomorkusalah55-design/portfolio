@extends('layouts.app')

@section('judul', 'Galeri')

@section('isi')
    <h1 class="text-3xl font-bold mb-6">Galeri</h1>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($photos as $photo)
            <figure class="overflow-hidden rounded-lg border border-slate-800 bg-slate-900">
                <img src="{{ asset('storage/' . $photo->path) }}"
                     alt="{{ $photo->judul }}"
                     class="aspect-square w-full object-cover">
                <figcaption class="p-4">
                    <p class="font-semibold">{{ $photo->judul }}</p>
                    @if ($photo->keterangan)
                        <p class="mt-1 text-sm text-slate-400">{{ $photo->keterangan }}</p>
                    @endif
                </figcaption>
            </figure>
        @empty
            <p class="text-slate-400">Belum ada foto.</p>
        @endforelse
    </div>
@endsection