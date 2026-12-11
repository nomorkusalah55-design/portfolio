@extends('layouts.app')

@section('judul', 'Edit Akun')

@section('isi')
    <h1 class="text-3xl font-bold mb-6">Edit Akun Instagram</h1>

    <form method="POST" action="/admin/akun/{{ $listing->id }}" enctype="multipart/form-data"
          class="space-y-4 rounded-lg border border-slate-800 bg-slate-900 p-6">
        @csrf
        @method('PUT')

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm text-slate-400 mb-1">Username Instagram</label>
                <input type="text" name="username" value="{{ old('username', $listing->username) }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2 focus:outline-none focus:border-emerald-500">
                @error('username') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1">Niche (opsional)</label>
                <input type="text" name="niche" value="{{ old('niche', $listing->niche) }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2 focus:outline-none focus:border-emerald-500">
                @error('niche') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label class="block text-sm text-slate-400 mb-1">Postingan</label>
                <input type="number" name="postingan" min="0" value="{{ old('postingan', $listing->postingan) }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2 focus:outline-none focus:border-emerald-500">
                @error('postingan') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-400 mb-1">Pengikut</label>
                <input type="number" name="pengikut" min="0" value="{{ old('pengikut', $listing->pengikut) }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2 focus:outline-none focus:border-emerald-500">
                @error('pengikut') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-400 mb-1">Mengikuti</label>
                <input type="number" name="mengikuti" min="0" value="{{ old('mengikuti', $listing->mengikuti) }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2 focus:outline-none focus:border-emerald-500">
                @error('mengikuti') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm text-slate-400 mb-1">Deskripsi (opsional)</label>
            <textarea name="deskripsi" rows="3"
                      class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2 focus:outline-none focus:border-emerald-500">{{ old('deskripsi', $listing->deskripsi) }}</textarea>
            @error('deskripsi') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm text-slate-400 mb-1">Harga (USD)</label>
                <input type="number" step="0.01" min="0" name="harga_usd" value="{{ old('harga_usd', $listing->harga_usd) }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2 focus:outline-none focus:border-emerald-500">
                @error('harga_usd') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1">Ganti foto profil (kosongkan jika tidak diganti)</label>
                @if ($listing->avatar)
                    <img src="{{ asset('storage/' . $listing->avatar) }}" alt=""
                         class="mb-2 h-14 w-14 rounded-full object-cover">
                @endif
                <input type="file" name="avatar" accept="image/*" class="text-sm">
                @error('avatar') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex items-center gap-4">
            <button type="submit"
                    class="rounded-lg bg-emerald-500 px-5 py-2 font-semibold text-slate-950 hover:bg-emerald-400">
                Simpan Perubahan
            </button>
            <a href="/admin/akun" class="text-slate-400 hover:text-white">Batal</a>
        </div>
    </form>
@endsection