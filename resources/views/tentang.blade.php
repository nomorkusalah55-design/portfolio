@extends('layouts.app')

@section('judul', 'Tentang')

@section('isi')
    @php
        $adaFoto = file_exists(public_path('images/foto.jpg'));

        // Isi 'tempat', 'periode', dan 'deskripsi' kapan saja. Yang kosong otomatis tidak tampil.
        $pengalaman = [
            [
                'judul' => 'Funded Trader',
                'tempat' => '',
                'periode' => '',
                'deskripsi' => '',
            ],
            [
                'judul' => 'Pelatihan 1 Sekolah 1 Programmer',
                'tempat' => 'Dinas Pendidikan',
                'periode' => '',
                'deskripsi' => '',
            ],
        ];

        $keahlianTeknis = [
            'Website Development',
            'Basic Web Programming',
            'Market Analysis',
            'Commodity Market Analysis',
        ];

        $keahlianLain = [
            'Digital Account Reselling',
            'Digital Business',
            'Analytical Thinking',
            'Self Learning',
        ];
    @endphp

    {{-- Perkenalan --}}
    <section class="flex flex-col items-start gap-8 md:flex-row md:items-center">
        <figure class="brut -rotate-3 shrink-0 bg-white p-2 pb-3">
            @if ($adaFoto)
                <img src="{{ asset('images/foto.jpg') }}" alt="Foto Muhammad Fajri Sumbowo"
                     class="h-40 w-40 object-cover">
            @else
                <div class="flex h-40 w-40 items-center justify-center bg-sky text-6xl font-extrabold">F</div>
            @endif
            <figcaption class="mt-2 text-center text-sm font-bold">Fajri</figcaption>
        </figure>

        <div>
            <h1 class="text-4xl font-extrabold leading-none sm:text-6xl">Muhammad Fajri Sumbowo</h1>

            <div class="mt-4 flex flex-wrap gap-2">
                <span class="chip bg-sky">Technology Enthusiast</span>
                <span class="chip bg-lime">Digital Business</span>
                <span class="chip bg-pink">Market Analysis</span>
            </div>

            <p class="mt-4 max-w-xl text-lg">
                Mahasiswa S1 Sistem Informasi Universitas Dipa Makassar angkatan 2026 yang
                memiliki ketertarikan pada pengembangan website, analisis pasar finansial,
                dan bisnis digital.
            </p>
        </div>
    </section>

    <section class="mt-12 grid gap-5 md:grid-cols-2">

        {{-- Pendidikan --}}
        <div class="bento bg-sky">
            <h2 class="text-2xl font-extrabold">Pendidikan</h2>
            <p class="mt-4 text-lg font-bold">Universitas Dipa Makassar</p>
            <p class="font-medium">Sarjana (S1) Sistem Informasi</p>
            <p class="mt-1 text-sm font-medium text-black/70">Angkatan 2026 &middot; Mahasiswa aktif</p>
        </div>

        {{-- Pengalaman --}}
        <div class="bento bg-white">
            <h2 class="text-2xl font-extrabold">Pengalaman</h2>

            <ul class="mt-4 space-y-4">
                @foreach ($pengalaman as $p)
                    <li class="border-l-4 border-black pl-4">
                        <p class="font-bold">{{ $p['judul'] }}</p>

                        @if ($p['tempat'] || $p['periode'])
                            <p class="text-sm text-slate-400">
                                {{ $p['tempat'] }}
                                @if ($p['tempat'] && $p['periode']) &middot; @endif
                                {{ $p['periode'] }}
                            </p>
                        @endif

                        @if ($p['deskripsi'])
                            <p class="mt-1 text-sm text-slate-300">{{ $p['deskripsi'] }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Keahlian --}}
        <div class="bento bg-white md:col-span-2">
            <h2 class="text-2xl font-extrabold">Keahlian</h2>

            <p class="mt-4 text-sm font-bold">Teknis</p>
            <div class="mt-2 flex flex-wrap gap-2">
                @foreach ($keahlianTeknis as $item)
                    <span class="chip bg-sky">{{ $item }}</span>
                @endforeach
            </div>

            <p class="mt-5 text-sm font-bold">Bisnis dan lainnya</p>
            <div class="mt-2 flex flex-wrap gap-2">
                @foreach ($keahlianLain as $item)
                    <span class="chip bg-lime">{{ $item }}</span>
                @endforeach
            </div>
        </div>

        {{-- Kontak --}}
        <div class="bento bg-pink md:col-span-2">
            <h2 class="text-2xl font-extrabold">Hubungi saya</h2>

            <div class="mt-5 flex flex-wrap gap-3">
                <a href="mailto:mhmmdfajri80708@gmail.com" class="btn">Kirim email</a>
                <a href="https://www.instagram.com/pajeksssz_/" target="_blank" rel="noopener noreferrer"
                   class="btn btn-lime">
                    Instagram @pajeksssz_
                </a>
            </div>
        </div>
    </section>
@endsection