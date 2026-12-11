@extends('layouts.app')

@section('judul', 'Login')

@section('isi')
    <div class="max-w-sm mx-auto">
        <h1 class="text-3xl font-bold mb-6">Login</h1>

        <form method="POST" action="/login" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm text-slate-400 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-900 px-4 py-2 focus:outline-none focus:border-emerald-500">
                @error('email')
                    <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1">Password</label>
                <input type="password" name="password"
                       class="w-full rounded-lg border border-slate-700 bg-slate-900 px-4 py-2 focus:outline-none focus:border-emerald-500">
                @error('password')
                    <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full rounded-lg bg-emerald-500 px-5 py-2 font-semibold text-slate-950 hover:bg-emerald-400">
                Masuk
            </button>
        </form>
    </div>
@endsection