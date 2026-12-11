@extends('layouts.app')

@section('judul', 'Akun Instagram Dijual')

@section('isi')
    @php
        $wa = '6285696691960'; // ganti dengan nomor WhatsApp Anda (62, tanpa 0 dan tanpa +)

        $singkat = function ($n) {
            if ($n >= 1000000) {
                return rtrim(rtrim(number_format($n / 1000000, 1, '.', ''), '0'), '.') . 'M';
            }
            if ($n >= 1000) {
                return rtrim(rtrim(number_format($n / 1000, 1, '.', ''), '0'), '.') . 'K';
            }
            return (string) $n;
        };

        $usd = function ($h) {
            $h = (float) $h;
            return '$' . number_format($h, floor($h) == $h ? 0 : 2);
        };
    @endphp

    <h1 class="text-3xl font-bold mb-2">Akun Instagram Dijual</h1>
    <p class="text-slate-400 mb-8">Hubungi saya lewat WhatsApp untuk akun yang tersedia.</p>

    <div class="grid gap-5 sm:grid-cols-2">
        @forelse ($listings as $listing)
            <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900 {{ $listing->status === 'terjual' ? 'opacity-50' : '' }}">
                <div class="p-5">

                    {{-- Foto profil dengan cincin gradien ala Instagram --}}
                    <div class="flex items-center gap-4">
                        <div class="rounded-full p-[3px] bg-[linear-gradient(45deg,#feda75,#fa7e1e,#d62976,#962fbf,#4f5bd5)]">
                            <div class="rounded-full bg-slate-900 p-[3px]">
                                @if ($listing->avatar)
                                    <img src="{{ asset('storage/' . $listing->avatar) }}" alt="Foto profil {{ $listing->username }}"
                                         class="h-20 w-20 rounded-full object-cover">
                                @else
                                    <div class="flex h-20 w-20 items-center justify-center rounded-full bg-slate-800 text-2xl font-bold uppercase">
                                        {{ substr($listing->username, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="min-w-0">
                            @if ($listing->status === 'tersedia')
                                <a href="{{ $listing->link_instagram }}" target="_blank" rel="noopener noreferrer"
                                   class="block truncate font-semibold hover:underline">
                                    {{ $listing->username }}
                                </a>
                            @else
                                <p class="truncate font-semibold">{{ $listing->username }}</p>
                            @endif

                            @if ($listing->niche)
                                <span class="mt-1 inline-block rounded-full border border-slate-700 px-3 py-0.5 text-xs text-slate-300">
                                    {{ $listing->niche }}
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Statistik --}}
                    <div class="mt-5 grid grid-cols-3 text-center">
                        <div>
                            <p class="font-bold">{{ $singkat($listing->postingan) }}</p>
                            <p class="text-xs text-slate-400">Postingan</p>
                        </div>
                        <div>
                            <p class="font-bold">{{ $singkat($listing->pengikut) }}</p>
                            <p class="text-xs text-slate-400">Pengikut</p>
                        </div>
                        <div>
                            <p class="font-bold">{{ $singkat($listing->mengikuti) }}</p>
                            <p class="text-xs text-slate-400">Mengikuti</p>
                        </div>
                    </div>

                    @if ($listing->deskripsi)
                        <p class="mt-4 text-sm text-slate-300 whitespace-pre-line">{{ $listing->deskripsi }}</p>
                    @endif
                </div>

                {{-- Bagian bawah: harga dan tombol --}}
                <div class="flex items-center justify-between border-t border-slate-800 px-5 py-4">
                    <div>
                        <p class="text-2xl font-bold text-emerald-400">{{ $usd($listing->harga_usd) }}</p>
                        @if ($listing->status === 'terjual')
                            <p class="text-xs font-semibold text-red-400">Terjual</p>
                        @else
                            <p class="text-xs font-semibold text-emerald-400">Tersedia</p>
                        @endif
                    </div>

                    @if ($listing->status === 'tersedia')
                        <div class="flex gap-2">
                            <a href="{{ $listing->link_instagram }}" target="_blank" rel="noopener noreferrer"
                               class="rounded-lg border border-slate-700 px-3 py-2 text-sm hover:bg-slate-800">
                                Lihat di Instagram
                            </a>
                            <a href="https://wa.me/{{ $wa }}?text={{ urlencode('Halo, saya tertarik dengan akun @' . $listing->username) }}"
                               target="_blank" rel="noopener noreferrer"
                               class="rounded-lg bg-emerald-500 px-3 py-2 text-sm font-semibold text-slate-950 hover:bg-emerald-400">
                                WhatsApp
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-slate-400">Belum ada akun yang dijual.</p>
        @endforelse
    </div>
@endsection