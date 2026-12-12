@extends('layouts.app')

@section('judul', 'Jurnal')

@section('isi')
    @php
        $hariIni = now()->format('Y-m-d');
        $namaHari = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        $q = $akunDipilih ? '&akun=' . $akunDipilih->id : '';

        $usd = fn ($n) => ($n < 0 ? '-' : ($n > 0 ? '+' : '')) . '$' . number_format(abs($n), 2);
        $pct = fn ($n) => ($n > 0 ? '+' : '') . number_format($n, 2) . '%';
        $nilai = fn ($n) => '$' . number_format($n, $n == floor($n) ? 0 : 2);
        $ringkas = function ($n) {
            $a = abs($n);
            $t = $a >= 1000
                ? rtrim(rtrim(number_format($a / 1000, 1, '.', ''), '0'), '.') . 'k'
                : number_format($a, 0, '.', '');

            return ($n < 0 ? '-' : ($n > 0 ? '+' : '')) . $t;
        };

        $warnaFase = ['phase1' => 'bg-sky', 'phase2' => 'bg-sun', 'funded' => 'bg-lime'];
    @endphp

    <h1 class="text-4xl font-extrabold leading-none sm:text-6xl">Jurnal trading</h1>

    {{-- Akun funded --}}
    <section class="mt-8">
        <div class="flex flex-wrap items-end justify-between gap-2">
            <h2 class="text-2xl font-extrabold">Akun funded</h2>

            @if ($akunDipilih)
                <a href="/jurnal" class="text-sm font-semibold underline decoration-2 underline-offset-4">
                    Tampilkan semua akun
                </a>
            @else
                <p class="text-sm text-slate-400">Klik kartu untuk melihat kalender per akun.</p>
            @endif
        </div>

        <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($kartu as $k)
                @php $a = $k['akun']; @endphp

                <a href="/jurnal?akun={{ $a->id }}"
                   class="bento bg-white {{ $a->status !== 'aktif' ? 'opacity-70' : '' }} {{ $akunDipilih && $akunDipilih->id === $a->id ? 'ring-[3px] ring-black ring-offset-2' : '' }}">
                    <div class="flex items-center justify-between gap-2">
                        <span class="chip {{ $warnaFase[$a->fase] ?? 'bg-white' }}">{{ $fase[$a->fase] ?? $a->fase }}</span>

                        @if ($a->status === 'aktif')
                            <span class="flex items-center gap-2 text-sm font-bold">
                                <span class="relative flex h-2.5 w-2.5">
                                    <span class="absolute inline-flex h-full w-full rounded-full bg-[#4ade80] opacity-75 motion-safe:animate-ping"></span>
                                    <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-[#16a34a]"></span>
                                </span>
                                Aktif
                            </span>
                        @else
                            <span class="text-sm font-bold">{{ $statusList[$a->status] ?? $a->status }}</span>
                        @endif
                    </div>

                    <p class="mt-4 font-bold">{{ $a->nama }}</p>
                    <p class="text-sm text-slate-400">Nilai akun</p>
                    <p class="text-4xl font-extrabold leading-none">{{ $nilai($a->ukuran) }}</p>

                    <p class="mt-4 text-sm text-slate-400">Profit / loss</p>
                    <p class="text-2xl font-extrabold leading-tight {{ $k['pl'] >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                        {{ $usd($k['pl']) }}
                        <span class="text-base">({{ $pct($k['persen']) }})</span>
                    </p>

                    <p class="mt-2 text-sm text-slate-400">
                        Saldo {{ $nilai($k['saldo']) }} &middot; {{ $k['jumlah'] }} entri
                    </p>
                </a>
            @empty
                <p class="text-slate-400 sm:col-span-2 lg:col-span-3">Belum ada akun funded.</p>
            @endforelse
        </div>
    </section>

    {{-- Kalender --}}
    <section class="bento mt-10 bg-white p-4 sm:p-6">
        <div class="flex items-center justify-between gap-3">
            <a href="/jurnal?bulan={{ $bulanSebelumnya }}{{ $q }}" aria-label="Bulan sebelumnya" class="btn px-4 py-2">&larr;</a>

            <div class="text-center">
                <h2 class="text-xl font-extrabold sm:text-2xl">{{ $namaBulan }}</h2>
                @if ($akunDipilih)
                    <p class="text-sm font-semibold">{{ $akunDipilih->nama }}</p>
                @endif
            </div>

            @if ($bulanBerikutnya)
                <a href="/jurnal?bulan={{ $bulanBerikutnya }}{{ $q }}" aria-label="Bulan berikutnya" class="btn px-4 py-2">&rarr;</a>
            @else
                <span class="btn invisible px-4 py-2" aria-hidden="true">&rarr;</span>
            @endif
        </div>

        <p class="mt-3 text-center text-sm font-semibold">
            Total {{ $namaBulan }}:
            <span class="{{ $totalBulan >= 0 ? 'text-emerald-400' : 'text-red-400' }}">{{ $usd($totalBulan) }}</span>
            dari {{ $jumlahBulan }} entri
        </p>

        <div class="mt-5 grid grid-cols-7 gap-1.5 text-center text-xs font-bold sm:gap-2">
            @foreach ($namaHari as $h)
                <div>{{ $h }}</div>
            @endforeach
        </div>

        <div class="mt-2 grid grid-cols-7 gap-1.5 sm:gap-2">
            @for ($i = 0; $i < $offset; $i++)
                <div></div>
            @endfor

            @for ($d = 1; $d <= $jumlahHari; $d++)
                @php
                    $kunci = sprintf('%s-%02d', $kunciBulan, $d);
                    $info = $perHari[$kunci] ?? null;

                    if (! $info) {
                        $warna = 'bg-white';
                    } elseif ($info['hasil'] > 0) {
                        $warna = 'bg-[#4ade80]';
                    } elseif ($info['hasil'] < 0) {
                        $warna = 'bg-[#ff6b6b]';
                    } else {
                        $warna = 'bg-sun';
                    }

                    $cincin = $kunci === $hariIni ? 'ring-[3px] ring-black ring-offset-2' : '';
                @endphp

                <div @if ($info) title="{{ $info['pair'] }} - {{ $info['jumlah'] }} entri - {{ $usd($info['hasil']) }}" @endif
                     class="flex aspect-square flex-col justify-between rounded-lg border-2 border-black p-1 sm:rounded-xl sm:p-2 {{ $warna }} {{ $cincin }}">
                    <div class="flex items-start justify-between gap-1">
                        <span class="text-[10px] font-bold leading-none sm:text-xs">{{ $d }}</span>

                        @if ($info)
                            <span class="rounded-full bg-black px-1 text-[9px] font-bold leading-4 text-white sm:px-1.5 sm:text-[11px]">
                                {{ $info['jumlah'] }}<span class="hidden sm:inline"> entri</span>
                            </span>
                        @endif
                    </div>

                    @if ($info)
                        <span class="text-[9px] font-extrabold leading-tight sm:hidden">{{ $ringkas($info['hasil']) }}</span>
                        <span class="hidden text-sm font-extrabold leading-tight sm:block">{{ $usd($info['hasil']) }}</span>
                    @endif
                </div>
            @endfor
        </div>

        <div class="mt-5 flex flex-wrap items-center gap-2">
            <span class="chip bg-[#4ade80]">Profit</span>
            <span class="chip bg-[#ff6b6b]">Drawdown (loss)</span>
            <span class="chip bg-sun">Impas</span>
            <span class="chip bg-white ring-[3px] ring-black ring-offset-2">Hari ini</span>
            <span class="text-xs text-slate-400">Angka hitam = jumlah entri hari itu.</span>
        </div>

        @if ($bulanBerikutnya)
            <a href="/jurnal{{ $akunDipilih ? '?akun=' . $akunDipilih->id : '' }}"
               class="mt-5 inline-block text-sm font-semibold underline decoration-2 underline-offset-4">
                Kembali ke bulan ini
            </a>
        @endif
    </section>

    {{-- Total keseluruhan --}}
    <section class="mt-8 grid gap-5 sm:grid-cols-3">
        <div class="bento bg-white">
            <p class="text-sm font-bold">Total hasil</p>
            <p class="mt-3 text-3xl font-extrabold leading-none lg:text-4xl {{ $total >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                {{ $usd($total) }}
            </p>
        </div>

        <div class="bento bg-sky">
            <p class="text-sm font-bold">Win rate</p>
            <p class="mt-3 text-3xl font-extrabold leading-none lg:text-4xl">{{ $winRate }}%</p>
        </div>

        <div class="bento bg-lime">
            <p class="text-sm font-bold">Jumlah entri</p>
            <p class="mt-3 text-3xl font-extrabold leading-none lg:text-4xl">{{ $trades->count() }}</p>
        </div>
    </section>

    {{-- Daftar entri --}}
    <h2 class="mt-12 text-2xl font-extrabold">Semua entri</h2>

    <section class="mt-4 space-y-3">
        @forelse ($trades as $trade)
            <div class="flex items-center justify-between gap-4 rounded-2xl border-2 border-black bg-white px-5 py-3 shadow-[3px_3px_0_#000]">
                <div class="min-w-0">
                    <p class="font-bold">{{ $trade->pair }}</p>
                    <p class="truncate text-sm text-slate-400">
                        {{ $trade->tanggal->format('d-m-Y') }}
                        &middot; {{ $trade->fundedAccount?->nama ?? 'Tanpa akun' }}
                    </p>
                </div>

                <span class="shrink-0 text-lg font-extrabold {{ $trade->hasil >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                    {{ $usd($trade->hasil) }}
                </span>
            </div>
        @empty
            <p class="text-slate-400">Belum ada entri.</p>
        @endforelse
    </section>
@endsection