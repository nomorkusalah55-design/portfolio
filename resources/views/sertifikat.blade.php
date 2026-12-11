@extends('layouts.app')

@section('judul', 'Sertifikat')

@section('isi')
    <h1 class="text-4xl font-extrabold leading-none sm:text-6xl">Sertifikat</h1>
    <p class="mt-3 max-w-xl text-lg">Pelatihan dan pencapaian yang sudah saya selesaikan.</p>

    <div class="mt-10 grid gap-5 sm:grid-cols-2">
        @forelse ($certificates as $c)
            <article class="bento overflow-hidden bg-white p-0">
                @if ($c->gambar)
                    <a href="{{ asset('storage/' . $c->gambar) }}" target="_blank" rel="noopener noreferrer"
                       class="block border-b-2 border-black bg-paper">
                        <img src="{{ asset('storage/' . $c->gambar) }}" alt="Sertifikat {{ $c->judul }}"
                             loading="lazy" class="aspect-[4/3] w-full object-contain">
                    </a>
                @endif

                <div class="p-5">
                    <h2 class="text-xl font-extrabold leading-tight">{{ $c->judul }}</h2>
                    <p class="mt-1 font-medium">{{ $c->penerbit }}</p>

                    @if ($c->tanggal)
                        <p class="mt-1 text-sm text-slate-400">Terbit {{ $c->tanggal->format('d-m-Y') }}</p>
                    @endif

                    @if ($c->tautan)
                        <a href="{{ $c->tautan }}" target="_blank" rel="noopener noreferrer"
                           class="btn btn-lime mt-4 text-sm">
                            Verifikasi sertifikat
                        </a>
                    @endif
                </div>
            </article>
        @empty
            <p class="text-slate-400">Belum ada sertifikat.</p>
        @endforelse
    </div>
@endsection