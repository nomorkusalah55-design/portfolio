@extends('layouts.app')

@section('judul', 'Kelola Akun Funded')

@section('isi')
    <h1 class="text-3xl font-bold mb-6">Kelola Akun Funded</h1>

    @if (session('sukses'))
        <p class="mb-4 rounded-lg bg-emerald-500/10 px-4 py-2 text-emerald-400">
            {{ session('sukses') }}
        </p>
    @endif

    <form method="POST" action="/admin/funded"
          class="mb-10 space-y-4 rounded-lg border border-slate-800 bg-slate-900 p-6">
        @csrf

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm text-slate-400 mb-1">Nama akun</label>
                <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Challenge 5K"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                @error('nama') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1">Nilai akun (USD)</label>
                <input type="number" step="0.01" min="1" name="ukuran" value="{{ old('ukuran') }}" placeholder="5000"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                @error('ukuran') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm text-slate-400 mb-1">Fase</label>
                <select name="fase" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                    @foreach ($fase as $kode => $label)
                        <option value="{{ $kode }}" @selected(old('fase') === $kode)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('fase') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1">Status</label>
                <select name="status" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                    @foreach ($statusList as $kode => $label)
                        <option value="{{ $kode }}" @selected(old('status', 'aktif') === $kode)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <button type="submit"
                class="rounded-lg bg-emerald-500 px-5 py-2 font-semibold text-slate-950 hover:bg-emerald-400">
            Simpan Akun
        </button>
    </form>

    <div class="space-y-2">
        @forelse ($accounts as $a)
            <div class="flex items-center justify-between gap-4 rounded-lg bg-slate-900 px-5 py-3">
                <div class="min-w-0">
                    <p class="truncate font-semibold">{{ $a->nama }}</p>
                    <p class="text-sm text-slate-400">
                        {{ $fase[$a->fase] ?? $a->fase }}
                        &middot; ${{ number_format($a->ukuran, 2) }}
                        &middot; {{ $statusList[$a->status] ?? $a->status }}
                        &middot; {{ $a->trades_count }} entri
                    </p>
                </div>

                <div class="flex shrink-0 items-center gap-4">
                    <a href="/admin/funded/{{ $a->id }}/edit" class="text-sm text-slate-300 hover:text-white">Edit</a>

                    <form method="POST" action="/admin/funded/{{ $a->id }}"
                          onsubmit="return confirm('Hapus akun ini? Entri jurnalnya tidak ikut terhapus.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-400 hover:text-red-300">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-slate-400">Belum ada akun funded.</p>
        @endforelse
    </div>
@endsection