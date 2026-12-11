@extends('layouts.app')

@section('judul', 'Kelola Jurnal')

@section('isi')
    <h1 class="text-3xl font-bold mb-6">Kelola Jurnal</h1>

    @if (session('sukses'))
        <p class="mb-4 rounded-lg bg-emerald-500/10 px-4 py-2 text-emerald-400">
            {{ session('sukses') }}
        </p>
    @endif

    <form method="POST" action="/admin/jurnal"
          class="mb-10 space-y-4 rounded-lg border border-slate-800 bg-slate-900 p-6">
        @csrf

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label class="block text-sm text-slate-400 mb-1">Tanggal</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2 focus:outline-none focus:border-emerald-500">
                @error('tanggal') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1">Pair</label>
                <input type="text" name="pair" value="{{ old('pair') }}" placeholder="XAUUSD"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2 focus:outline-none focus:border-emerald-500">
                @error('pair') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1">Hasil (%)</label>
                <input type="number" step="0.01" name="hasil" value="{{ old('hasil') }}" placeholder="2.5 atau -1"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2 focus:outline-none focus:border-emerald-500">
                @error('hasil') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm text-slate-400 mb-1">Catatan singkat (opsional)</label>
            <input type="text" name="catatan" value="{{ old('catatan') }}"
                   class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2 focus:outline-none focus:border-emerald-500">
            @error('catatan') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <button type="submit"
                class="rounded-lg bg-emerald-500 px-5 py-2 font-semibold text-slate-950 hover:bg-emerald-400">
            Simpan Entri
        </button>
    </form>

    <div class="space-y-2">
        @forelse ($trades as $trade)
            <div class="flex items-center justify-between rounded-lg bg-slate-900 px-5 py-3">
                <div>
                    <p class="font-semibold">
                        {{ $trade->pair }}
                        <span class="ml-2 font-bold {{ $trade->hasil >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                            {{ $trade->hasil > 0 ? '+' : '' }}{{ $trade->hasil }}%
                        </span>
                    </p>
                    <p class="text-sm text-slate-400">{{ $trade->tanggal->format('d-m-Y') }}</p>
                </div>

                <div class="flex items-center gap-4">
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