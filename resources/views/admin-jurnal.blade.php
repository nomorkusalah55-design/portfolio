@extends('layouts.app')

@section('judul', 'Kelola Jurnal')

@section('isi')
    @php
        $usd = fn ($n) => ($n < 0 ? '-' : ($n > 0 ? '+' : '')) . '$' . number_format(abs($n), 2);
        $akunAktif = $accounts->firstWhere('status', 'aktif');
    @endphp

    <h1 class="text-3xl font-bold mb-6">Kelola Jurnal</h1>

    @if (session('sukses'))
        <p class="mb-4 rounded-lg bg-emerald-500/10 px-4 py-2 text-emerald-400">
            {{ session('sukses') }}
        </p>
    @endif

    @if ($accounts->isEmpty())
        <p class="mb-4 text-sm text-slate-400">
            Belum ada akun funded. <a href="/admin/funded" class="underline">Buat akun dulu</a> supaya entri bisa dikaitkan ke akun.
        </p>
    @endif

    <form method="POST" action="/admin/jurnal"
          class="mb-10 space-y-4 rounded-lg border border-slate-800 bg-slate-900 p-6">
        @csrf

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm text-slate-400 mb-1">Tanggal</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                @error('tanggal') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1">Akun</label>
                <select name="funded_account_id" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                    <option value="">Tanpa akun</option>
                    @foreach ($accounts as $a)
                        <option value="{{ $a->id }}"
                                @selected((string) old('funded_account_id', $akunAktif?->id) === (string) $a->id)>
                            {{ $a->nama }}
                        </option>
                    @endforeach
                </select>
                @error('funded_account_id') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm text-slate-400 mb-1">Pair</label>
                <input type="text" name="pair" value="{{ old('pair') }}" placeholder="XAUUSD"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                @error('pair') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1">Hasil (USD, loss pakai tanda minus)</label>
                <input type="number" step="0.01" name="hasil" value="{{ old('hasil') }}" placeholder="125.50 atau -40"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                @error('hasil') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm text-slate-400 mb-1">Catatan singkat (opsional)</label>
            <input type="text" name="catatan" value="{{ old('catatan') }}"
                   class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
            @error('catatan') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <button type="submit"
                class="rounded-lg bg-emerald-500 px-5 py-2 font-semibold text-slate-950 hover:bg-emerald-400">
            Simpan Entri
        </button>
    </form>

    <div class="space-y-2">
        @forelse ($trades as $trade)
            <div class="flex items-center justify-between gap-4 rounded-lg bg-slate-900 px-5 py-3">
                <div class="min-w-0">
                    <p class="font-semibold">
                        {{ $trade->pair }}
                        <span class="ml-2 font-bold {{ $trade->hasil >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                            {{ $usd($trade->hasil) }}
                        </span>
                    </p>
                    <p class="truncate text-sm text-slate-400">
                        {{ $trade->tanggal->format('d-m-Y') }}
                        &middot; {{ $trade->fundedAccount?->nama ?? 'Tanpa akun' }}
                    </p>
                </div>

                <div class="flex shrink-0 items-center gap-4">
                    <a href="/admin/jurnal/{{ $trade->id }}/edit" class="text-sm text-slate-300 hover:text-white">Edit</a>

                    <form method="POST" action="/admin/jurnal/{{ $trade->id }}"
                          onsubmit="return confirm('Yakin hapus entri ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-400 hover:text-red-300">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-slate-400">Belum ada entri.</p>
        @endforelse
    </div>
@endsection