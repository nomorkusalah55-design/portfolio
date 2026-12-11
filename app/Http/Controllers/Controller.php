<?php

namespace App\Http\Controllers;

use App\Models\Trade;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TradeController extends Controller
{
    private function aturan(): array
    {
        return [
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'pair' => ['required', 'string', 'max:20'],
            'hasil' => ['required', 'numeric', 'between:-1000,1000'],
            'catatan' => ['nullable', 'string', 'max:300'],
        ];
    }

    // Halaman jurnal untuk pengunjung: kalender + ringkasan + daftar
    public function publik(Request $request)
    {
        $bulanIni = now()->startOfMonth();

        // ?bulan=2026-12, kalau tidak valid atau di masa depan dipakai bulan ini
        $param = (string) $request->query('bulan', '');
        $awal = preg_match('/^(20\d{2})-(0[1-9]|1[0-2])$/', $param)
            ? Carbon::parse($param . '-01')->startOfMonth()
            : $bulanIni->copy();

        if ($awal->gt($bulanIni)) {
            $awal = $bulanIni->copy();
        }

        $akhir = $awal->copy()->endOfMonth();

        $trades = Trade::orderBy('tanggal', 'desc')->get();

        // Gabungkan entri per hari untuk bulan yang sedang dilihat
        $perHari = $trades
            ->filter(fn ($t) => $t->tanggal->between($awal, $akhir))
            ->groupBy(fn ($t) => $t->tanggal->format('Y-m-d'))
            ->map(fn ($grup) => [
                'hasil' => round($grup->sum('hasil'), 2),
                'jumlah' => $grup->count(),
                'pair' => $grup->pluck('pair')->unique()->implode(', '),
            ]);

        $jumlah = $trades->count();
        $menang = $trades->where('hasil', '>', 0)->count();

        return view('jurnal', [
            'trades' => $trades,
            'total' => round($trades->sum('hasil'), 2),
            'winRate' => $jumlah > 0 ? round($menang / $jumlah * 100) : 0,

            'perHari' => $perHari,
            'namaBulan' => $awal->copy()->locale('id')->translatedFormat('F Y'),
            'kunciBulan' => $awal->format('Y-m'),
            'offset' => $awal->dayOfWeekIso - 1, // 0 = bulan dimulai hari Senin
            'jumlahHari' => $awal->daysInMonth,
            'bulanSebelumnya' => $awal->copy()->subMonth()->format('Y-m'),
            'bulanBerikutnya' => $awal->lt($bulanIni)
                ? $awal->copy()->addMonth()->format('Y-m')
                : null,
        ]);
    }

    public function create()
    {
        return view('admin-jurnal', [
            'trades' => Trade::orderBy('tanggal', 'desc')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());
        $data['pair'] = strtoupper($data['pair']);

        Trade::create($data);

        return redirect('/admin/jurnal')->with('sukses', 'Entri berhasil ditambahkan.');
    }

    public function edit(Trade $trade)
    {
        return view('edit-jurnal', ['trade' => $trade]);
    }

    public function update(Request $request, Trade $trade)
    {
        $data = $request->validate($this->aturan());
        $data['pair'] = strtoupper($data['pair']);

        $trade->update($data);

        return redirect('/admin/jurnal')->with('sukses', 'Entri diperbarui.');
    }

    public function destroy(Trade $trade)
    {
        $trade->delete();

        return back()->with('sukses', 'Entri dihapus.');
    }
}