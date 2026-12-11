@extends('layouts.app')

@section('judul', 'Jurnal')

@section('isi')
    <h1 class="text-3xl font-bold mb-6">Jurnal Trading</h1>

    <div class="grid gap-4 sm:grid-cols-3 mb-10">
        <div class="rounded-lg border border-slate-800 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Total hasil</p>
            <p class="text-2xl font-bold {{ $total >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                {{ $total > 0 ? '+' : '' }}{{ $total }}%
            </p>
        </div>
        <div class="rounded-lg border border-slate-800 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Win rate</p>
            <p class="text-2xl font-bold">{{ $winRate }}%</p>
        </div>
        <div class="rounded-lg border border-slate-800 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Jumlah entri</p>
            <p class="text-2xl font-bold">{{ $trades->count() }}</p>
        </div>
    </div>

    <div class="space-y-2">
        @forelse ($trades as $trade)
            <div class="flex items-center justify-between rounded-lg bg-slate-900 px-5 py-3">
                <div>
                    <p class="font-semibold">{{ $trade->pair }}</p>
                    <p class="text-sm text-slate-400">{{ $trade->tanggal->format('d-m-Y') }}</p>
                </div>
                <span class="font-bold {{ $trade->hasil >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                    {{ $trade->hasil > 0 ? '+' : '' }}{{ $trade->hasil }}%
                </span>
            </div>
        @empty
            <p class="text-slate-400">Belum ada entri.</p>
        @endforelse
    </div>
@endsection