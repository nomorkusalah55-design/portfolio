@extends('layouts.app')

@section('judul', 'Admin')

@section('isi')
    <h1 class="text-3xl font-bold mb-2">Halaman Admin</h1>
    <p class="text-slate-300 mb-8">Halo, {{ auth()->user()->name }}. Anda sudah login.</p>

    <div class="grid gap-4 sm:grid-cols-2 mb-10">
        <a href="/admin/jurnal"
            class="rounded-lg border border-slate-800 bg-slate-900 p-5 hover:border-emerald-500">
            <p class="font-semibold">Kelola Jurnal</p>
            <p class="text-sm text-slate-400">Tambah dan hapus entri P/L</p>
        </a>

        <a href="/admin/akun"
            class="rounded-lg border border-slate-800 bg-slate-900 p-5 hover:border-emerald-500">
            <p class="font-semibold">Kelola Akun Dijual</p>
            <p class="text-sm text-slate-400">Tambah akun dan ubah status</p>
        </a>

        <a href="/admin/galeri"
            class="rounded-lg border border-slate-800 bg-slate-900 p-5 hover:border-emerald-500">
            <p class="font-semibold">Kelola Galeri</p>
            <p class="text-sm text-slate-400">Unggah dan hapus foto</p>
        </a>

        <a href="/admin/sertifikat"
            class="rounded-lg border border-slate-800 bg-slate-900 p-5 hover:border-emerald-500">
            <p class="font-semibold">Kelola Sertifikat</p>
            <p class="text-sm text-slate-400">Tambah dan edit sertifikat</p>
        </a>

        <a href="/admin/funded"
            class="rounded-lg border border-slate-800 bg-slate-900 p-5 hover:border-emerald-500">
            <p class="font-semibold">Kelola Akun Funded</p>
            <p class="text-sm text-slate-400">Fase, nilai akun, dan status</p>
        </a>
    </div>

    <form method="POST" action="/logout">
        @csrf
        <button type="submit" class="rounded-lg border border-slate-700 px-4 py-2 hover:bg-slate-900">
            Logout
        </button>
    </form>
@endsection