@extends('layouts.app')

@section('judul', 'Edit Sertifikat')

@section('isi')
    <h1 class="text-3xl font-bold mb-6">Edit Sertifikat</h1>

    <form method="POST" action="/admin/sertifikat/{{ $certificate->id }}" enctype="multipart/form-data"
          class="space-y-4 rounded-lg border border-slate-800 bg-slate-900 p-6">
        @csrf
        @method('PUT')

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm text-slate-400 mb-1">Judul sertifikat</label>
                <input type="text" name="judul" value="{{ old('judul', $certificate->judul) }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                @error('judul') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1">Penerbit</label>
                <input type="text" name="penerbit" value="{{ old('penerbit', $certificate->penerbit) }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                @error('penerbit') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm text-slate-400 mb-1">Tanggal terbit (opsional)</label>
                <input type="date" name="tanggal"
                       value="{{ old('tanggal', $certificate->tanggal?->format('Y-m-d')) }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                @error('tanggal') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1">Tautan verifikasi (opsional)</label>
                <input type="text" name="tautan" value="{{ old('tautan', $certificate->tautan) }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-2">
                @error('tautan') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm text-slate-400 mb-1">Ganti gambar (kosongkan jika tidak diganti)</label>
            @if ($certificate->gambar)
                <img src="{{ asset('storage/' . $certificate->gambar) }}" alt=""
                     class="mb-2 h-24 rounded object-cover">
            @endif
            <input type="file" name="gambar" accept="image/*" class="text-sm">
            @error('gambar') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center gap-4">
            <button type="submit"
                    class="rounded-lg bg-emerald-500 px-5 py-2 font-semibold text-slate-950 hover:bg-emerald-400">
                Simpan Perubahan
            </button>
            <a href="/admin/sertifikat" class="text-slate-400 hover:text-white">Batal</a>
        </div>
    </form>
@endsection