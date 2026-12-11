@extends('layouts.app')

@section('judul', 'Kelola Sertifikat')

@section('isi')
    <h1 class="text-3xl font-bold mb-6">Kelola Sertifikat</h1>

    @if (session('sukses'))
        <p class="mb-4 rounded-lg bg-emerald-500/10 px-4 py-2 text-emerald-400">
            {{ session('sukses') }}
        </p>
    @endif

    <form method="POST" action="/admin/sertifikat" enctype="multipart/form-data"
          class="mb-10 space-y-4 rounded-lg border border-slate-800 bg-slate-900 p-6">
        @csrf

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm text-slate-400 mb-1">Judul sertifikat</label>
                <input type="text" name="judul" value="{{ old('judul') }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                @error('judul') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1">Penerbit</label>
                <input type="text" name="penerbit" value="{{ old('penerbit') }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                @error('penerbit') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm text-slate-400 mb-1">Tanggal terbit (opsional)</label>
                <input type="date" name="tanggal" value="{{ old('tanggal') }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                @error('tanggal') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1">Tautan verifikasi (opsional)</label>
                <input type="text" name="tautan" value="{{ old('tautan') }}" placeholder="https://..."
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                @error('tautan') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm text-slate-400 mb-1">Gambar sertifikat (opsional, maks. 4 MB)</label>
            <input type="file" name="gambar" accept="image/*" class="text-sm">
            @error('gambar') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <p class="text-xs text-slate-500">
            Halaman sertifikat bisa dilihat publik. Tutup atau buramkan nomor ID dan data pribadi pada gambar sebelum diunggah.
        </p>

        <button type="submit"
                class="rounded-lg bg-emerald-500 px-5 py-2 font-semibold text-slate-950 hover:bg-emerald-400">
            Simpan Sertifikat
        </button>
    </form>

    <div class="space-y-2">
        @forelse ($certificates as $c)
            <div class="flex items-center justify-between gap-4 rounded-lg bg-slate-900 px-5 py-3">
                <div class="flex min-w-0 items-center gap-4">
                    @if ($c->gambar)
                        <img src="{{ asset('storage/' . $c->gambar) }}" alt=""
                             class="h-12 w-16 shrink-0 rounded object-cover">
                    @endif

                    <div class="min-w-0">
                        <p class="truncate font-semibold">{{ $c->judul }}</p>
                        <p class="truncate text-sm text-slate-400">
                            {{ $c->penerbit }}
                            @if ($c->tanggal) &middot; {{ $c->tanggal->format('d-m-Y') }} @endif
                        </p>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-4">
                    <a href="/admin/sertifikat/{{ $c->id }}/edit" class="text-sm text-slate-300 hover:text-white">Edit</a>

                    <form method="POST" action="/admin/sertifikat/{{ $c->id }}"
                          onsubmit="return confirm('Yakin hapus sertifikat ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-400 hover:text-red-300">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-slate-400">Belum ada sertifikat.</p>
        @endforelse
    </div>
@endsection