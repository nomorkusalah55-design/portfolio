@extends('layouts.app')

@section('judul', 'Edit Entri')

@section('isi')
    <h1 class="text-3xl font-bold mb-6">Edit Entri Jurnal</h1>

    <form method="POST" action="/admin/jurnal/{{ $trade->id }}"
          class="space-y-4 rounded-lg border border-slate-800 bg-slate-900 p-6">
        @csrf
        @method('PUT')

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm text-slate-400 mb-1">Tanggal</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', $trade->tanggal->format('Y-m-d')) }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                @error('tanggal') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1">Akun</label>
                <select name="funded_account_id" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                    <option value="">Tanpa akun</option>
                    @foreach ($accounts as $a)
                        <option value="{{ $a->id }}"
                                @selected((string) old('funded_account_id', $trade->funded_account_id) === (string) $a->id)>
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
                <input type="text" name="pair" value="{{ old('pair', $trade->pair) }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                @error('pair') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1">Hasil (USD, loss pakai tanda minus)</label>
                <input type="number" step="0.01" name="hasil" value="{{ old('hasil', $trade->hasil) }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                @error('hasil') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm text-slate-400 mb-1">Catatan singkat (opsional)</label>
            <input type="text" name="catatan" value="{{ old('catatan', $trade->catatan) }}"
                   class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
            @error('catatan') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center gap-4">
            <button type="submit"
                    class="rounded-lg bg-emerald-500 px-5 py-2 font-semibold text-slate-950 hover:bg-emerald-400">
                Simpan Perubahan
            </button>
            <a href="/admin/jurnal" class="text-slate-400 hover:text-white">Batal</a>
        </div>
    </form>
@endsection