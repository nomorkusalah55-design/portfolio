@extends('layouts.app')

@section('judul', 'Kelola Galeri')

@section('isi')
    <h1 class="text-3xl font-bold mb-6">Kelola Galeri</h1>

    @if (session('sukses'))
        <p class="mb-4 rounded-lg bg-emerald-500/10 px-4 py-2 text-emerald-400">
            {{ session('sukses') }}
        </p>
    @endif

    <form method="POST" action="/admin/galeri" enctype="multipart/form-data"
          class="mb-10 space-y-4 rounded-lg border border-slate-800 bg-slate-900 p-6">
        @csrf

        <div>
            <label class="block text-sm text-slate-400 mb-1">Judul</label>
            <input type="text" name="judul" value="{{ old('judul') }}"
                   class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2 focus:outline-none focus:border-emerald-500">
            @error('judul') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm text-slate-400 mb-1">Keterangan (opsional)</label>
            <textarea name="keterangan" rows="2"
                      class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2 focus:outline-none focus:border-emerald-500">{{ old('keterangan') }}</textarea>
            @error('keterangan') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm text-slate-400 mb-1">Foto (maks. 4 MB)</label>
            <input type="file" name="foto" accept="image/*" class="text-sm">
            @error('foto') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <button type="submit"
                class="rounded-lg bg-emerald-500 px-5 py-2 font-semibold text-slate-950 hover:bg-emerald-400">
            Unggah
        </button>
    </form>

    <div class="space-y-2">
        @foreach ($photos as $photo)
            <div class="flex items-center justify-between rounded-lg bg-slate-900 px-4 py-3">
                <div class="flex items-center gap-4">
                    <img src="{{ asset('storage/' . $photo->path) }}" alt=""
                         class="h-12 w-12 rounded object-cover">
                    <span>{{ $photo->judul }}</span>
                </div>
                <form method="POST" action="/admin/galeri/{{ $photo->id }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm text-red-400 hover:text-red-300">Hapus</button>
                </form>
            </div>
        @endforeach
    </div>
@endsection