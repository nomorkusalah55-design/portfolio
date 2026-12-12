@extends('layouts.app')

@section('judul', 'Beranda')

@section('isi')
    @php
        $adaFoto = file_exists(public_path('images/foto.jpg'));
        $keahlian = [
            'Website Development',
            'Market Analysis',
            'Digital Business',
            'Commodity Market Analysis',
            'Analytical Thinking',
            'Self Learning',
        ];
    @endphp

    {{-- Hero --}}
    <section class="grid items-center gap-10 pt-4 lg:grid-cols-[1.25fr_1fr]">
        <div>
            <h1 class="font-extrabold leading-[0.92] tracking-tight">
                <span class="rise block text-[length:clamp(1.75rem,4vw,2.5rem)]" style="--d: 0ms">Halo, saya</span>
                <span class="rise mt-2 block text-[length:clamp(3rem,8.5vw,5.5rem)]" style="--d: 120ms">Muhammad</span>
                <span class="rise block text-[length:clamp(3rem,8.5vw,5.5rem)]" style="--d: 240ms">Fajri</span>
                <span class="rise block text-[length:clamp(3rem,8.5vw,5.5rem)]" style="--d: 360ms">Sumbowo</span>
            </h1>

            <p class="rise mt-6 max-w-md text-lg" style="--d: 500ms">
                Mahasiswa Sistem Informasi Universitas Dipa Makassar yang tertarik pada
                pengembangan website, analisis pasar finansial, dan bisnis digital.
            </p>

            <div class="rise mt-8 flex flex-wrap gap-3" style="--d: 600ms">
                <a href="/proyek" class="btn btn-lime">Lihat proyek</a>
                <a href="/tentang" class="btn">Tentang saya</a>
            </div>
        </div>

        {{-- Papan stiker: semua bisa digeser --}}
        <div class="relative h-80 sm:h-96">
            <figure data-drag class="sticker pop left-[22%] top-[4%] w-44 rotate-3 bg-white p-2 pb-3" style="--d: 500ms">
                @if ($adaFoto)
                    <img src="{{ asset('images/foto.jpg') }}" alt="Foto Muhammad Fajri Sumbowo" draggable="false"
                         class="aspect-square w-full object-cover">
                @else
                    <div class="flex aspect-square w-full items-center justify-center bg-sky text-6xl font-extrabold">F</div>
                @endif
                <figcaption class="mt-2 text-center text-sm font-bold">Fajri, Makassar</figcaption>
            </figure>

            <span data-drag class="sticker pop right-[2%] top-[2%] rotate-6 rounded-full bg-sun px-4 py-2 text-base font-extrabold sm:text-lg" style="--d: 620ms">
                Mahasiswa SI
            </span>

            <span data-drag class="sticker pop left-[0%] top-[60%] -rotate-6 rounded-full bg-pink px-4 py-2 text-base font-extrabold sm:text-lg" style="--d: 740ms">
                Market Analysis
            </span>

            <span data-drag class="sticker pop right-[0%] top-[48%] rotate-3 rounded-full bg-sky px-4 py-2 text-base font-extrabold sm:text-lg" style="--d: 860ms">
                Technology Enthusiast
            </span>

            <span data-drag class="sticker pop left-[16%] top-[80%] -rotate-3 rounded-full bg-lime px-4 py-2 text-base font-extrabold sm:text-lg" style="--d: 980ms">
                Digital Business
            </span>

        </div>
    </section>

    {{-- Pita berjalan --}}
    <div class="marquee mt-14 -rotate-1 overflow-hidden rounded-2xl border-2 border-black bg-sun py-3 shadow-[4px_4px_0_#000]">
        <div class="marquee-track">
            @foreach ([0, 1] as $salinan)
                <div class="flex shrink-0 items-center gap-6 pr-6" @if ($salinan) aria-hidden="true" @endif>
                    @foreach ($keahlian as $item)
                        <span class="whitespace-nowrap text-xl font-extrabold">{{ $item }}</span>
                        <span aria-hidden="true">✦</span>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>

    {{-- Pintasan ke fitur lain --}}
    <section class="mt-14 grid gap-5 md:grid-cols-6">
        <a href="/jurnal" class="bento bg-pink md:col-span-4">
            <p class="text-xl font-bold">Jurnal trading</p>
            <p class="mt-8 text-5xl font-extrabold leading-none sm:text-6xl">
                {{ $totalHasil < 0 ? '-' : ($totalHasil > 0 ? '+' : '') }}${{ number_format(abs($totalHasil), 2) }}
        </p>
            <p class="mt-3 font-medium">total hasil dari {{ $jumlahTrade }} entri jurnal</p>
        </a>

        <a href="/galeri" class="bento bg-sky md:col-span-2">
            <p class="text-xl font-bold">Galeri</p>
            <p class="mt-8 text-6xl font-extrabold leading-none sm:text-7xl">{{ $jumlahFoto }}</p>
            <p class="mt-3 font-medium">foto tersimpan</p>
        </a>

        <a href="/akun" class="bento bg-lime md:col-span-2">
            <p class="text-xl font-bold">Akun dijual</p>
            <p class="mt-8 text-6xl font-extrabold leading-none sm:text-7xl">{{ $akunTersedia }}</p>
            <p class="mt-3 font-medium">akun Instagram tersedia</p>
        </a>

        <a href="/proyek" class="bento bg-white md:col-span-4">
            <p class="text-xl font-bold">Proyek pribadi</p>
            <p class="mt-8 text-3xl font-extrabold leading-tight sm:text-4xl">Sedang disiapkan.</p>
            <p class="mt-3 max-w-md font-medium">
                Halaman proyek akan diisi seiring saya belajar dan membangun.
            </p>
        </a>
    </section>
@endsection