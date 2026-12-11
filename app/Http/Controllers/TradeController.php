<?php

namespace App\Http\Controllers;

use App\Models\Trade;
use Illuminate\Http\Request;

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