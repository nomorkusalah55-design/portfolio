@extends('layouts.app')

@section('judul', 'Edit Akun Funded')

@section('isi')
    <h1 class="text-3xl font-bold mb-6">Edit Akun Funded</h1>

    <form method="POST" action="/admin/funded/{{ $account->id }}"
          class="space-y-4 rounded-lg border border-slate-800 bg-slate-900 p-6">
        @csrf
        @method('PUT')

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm text-slate-400 mb-1">Nama akun</label>
                <input type="text" name="nama" value="{{ old('nama', $account->nama) }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                @error('nama') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1">Nilai akun (USD)</label>
                <input type="number" step="0.01" min="1" name="ukuran" value="{{ old('ukuran', $account->ukuran) }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                @error('ukuran') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm text-slate-400 mb-1">Fase</label>
                <select name="fase" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                    @foreach ($fase as $kode => $label)
                        <option value="{{ $kode }}" @selected(old('fase', $account->fase) === $kode)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('fase') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1">Status</label>
                <select name="status" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                    @foreach ($statusList as $kode => $label)
                        <option value="{{ $kode }}" @selected(old('status', $account->status) === $kode)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex items-center gap-4">
            <button type="submit"
                    class="rounded-lg bg-emerald-500 px-5 py-2 font-semibold text-slate-950 hover:bg-emerald-400">
                Simpan Perubahan
            </button>
            <a href="/admin/funded" class="text-slate-400 hover:text-white">Batal</a>
        </div>
    </form>
@endsection