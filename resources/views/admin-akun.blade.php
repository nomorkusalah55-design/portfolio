@extends('layouts.app')

@section('judul', 'Kelola Akun')

@section('isi')
    <h1 class="text-3xl font-bold mb-6">Kelola Akun Instagram Dijual</h1>

    @if (session('sukses'))
        <p class="mb-4 rounded-lg bg-emerald-500/10 px-4 py-2 text-emerald-400">
            {{ session('sukses') }}
        </p>
    @endif

    <form method="POST" action="/admin/akun" enctype="multipart/form-data"
          class="mb-10 space-y-4 rounded-lg border border-slate-800 bg-slate-900 p-6">
        @csrf

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm text-slate-400 mb-1">Username Instagram</label>
                <input type="text" name="username" value="{{ old('username') }}" placeholder="namaakun"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2 focus:outline-none focus:border-emerald-500">
                @error('username') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1">Niche (opsional)</label>
                <input type="text" name="niche" value="{{ old('niche') }}" placeholder="Fashion, Kuliner, Meme..."
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2 focus:outline-none focus:border-emerald-500">
                @error('niche') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label class="block text-sm text-slate-400 mb-1">Postingan</label>
                <input type="number" name="postingan" value="{{ old('postingan', 0) }}" min="0"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2 focus:outline-none focus:border-emerald-500">
                @error('postingan') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-400 mb-1">Pengikut</label>
                <input type="number" name="pengikut" value="{{ old('pengikut', 0) }}" min="0"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2 focus:outline-none focus:border-emerald-500">
                @error('pengikut') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-400 mb-1">Mengikuti</label>
                <input type="number" name="mengikuti" value="{{ old('mengikuti', 0) }}" min="0"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2 focus:outline-none focus:border-emerald-500">
                @error('mengikuti') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm text-slate-400 mb-1">Deskripsi (opsional)</label>
            <textarea name="deskripsi" rows="3"
                      class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2 focus:outline-none focus:border-emerald-500">{{ old('deskripsi') }}</textarea>
            @error('deskripsi') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm text-slate-400 mb-1">Harga (USD)</label>
                <input type="number" step="0.01" min="0" name="harga_usd" value="{{ old('harga_usd') }}" placeholder="150 atau 49.99"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2 focus:outline-none focus:border-emerald-500">
                @error('harga_usd') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1">Foto profil (opsional, maks. 2 MB)</label>
                <input type="file" name="avatar" accept="image/*" class="text-sm">
                @error('avatar') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <p class="text-xs text-slate-500">
            Jangan isi password atau data login akun di sini. Halaman ini bisa dilihat publik.
        </p>

        <button type="submit"
                class="rounded-lg bg-emerald-500 px-5 py-2 font-semibold text-slate-950 hover:bg-emerald-400">
            Simpan Akun
        </button>
    </form>

    <div class="space-y-2">
        @forelse ($listings as $listing)
            <div class="flex items-center justify-between gap-4 rounded-lg bg-slate-900 px-5 py-3">
                <div class="flex min-w-0 items-center gap-4">
                    @if ($listing->avatar)
                        <img src="{{ asset('storage/' . $listing->avatar) }}" alt=""
                             class="h-12 w-12 shrink-0 rounded-full object-cover">
                    @else
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-slate-800 font-bold uppercase">
                            {{ substr($listing->username, 0, 1) }}
                        </div>
                    @endif

                    <div class="min-w-0">
                        <p class="truncate font-semibold">{{ $listing->username }}</p>
                        <p class="text-sm text-slate-400">
                            {{ number_format($listing->pengikut, 0, '.', ',') }} pengikut
                            &middot; ${{ number_format($listing->harga_usd, 2) }}
                            &middot;
                            <span class="{{ $listing->status === 'tersedia' ? 'text-emerald-400' : 'text-red-400' }}">
                                {{ ucfirst($listing->status) }}
                            </span>
                        </p>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-4">
                    <form method="POST" action="/admin/akun/{{ $listing->id }}/status">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="text-sm text-slate-300 hover:text-white">
                            <a href="/admin/akun/{{ $listing->id }}/edit" class="text-sm text-slate-300 hover:text-white">Edit</a>
                            {{ $listing->status === 'tersedia' ? 'Tandai terjual' : 'Tandai tersedia' }}
                        </button>
                    </form>

                    <form method="POST" action="/admin/akun/{{ $listing->id }}"
                        onsubmit="return confirm('Yakin hapus akun ini dari daftar?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-400 hover:text-red-300">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-slate-400">Belum ada akun.</p>
        @endforelse
    </div>
@endsection