<?php

namespace App\Http\Controllers;

use App\Models\FundedAccount;
use App\Models\Trade;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FundedAccountController extends Controller
{
    private function aturan(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'fase' => ['required', Rule::in(array_keys(FundedAccount::FASE))],
            'ukuran' => ['required', 'numeric', 'min:1', 'max:100000000'],
            'status' => ['required', Rule::in(array_keys(FundedAccount::STATUS))],
        ];
    }

    public function create()
    {
        return view('admin-funded', [
            'accounts' => FundedAccount::withCount('trades')->latest()->get(),
            'fase' => FundedAccount::FASE,
            'statusList' => FundedAccount::STATUS,
        ]);
    }

    public function store(Request $request)
    {
        FundedAccount::create($request->validate($this->aturan()));

        return redirect('/admin/funded')->with('sukses', 'Akun funded ditambahkan.');
    }

    public function edit(FundedAccount $fundedAccount)
    {
        return view('edit-funded', [
            'account' => $fundedAccount,
            'fase' => FundedAccount::FASE,
            'statusList' => FundedAccount::STATUS,
        ]);
    }

    public function update(Request $request, FundedAccount $fundedAccount)
    {
        $fundedAccount->update($request->validate($this->aturan()));

        return redirect('/admin/funded')->with('sukses', 'Akun funded diperbarui.');
    }

    public function destroy(FundedAccount $fundedAccount)
    {
        // Entri jurnal tidak ikut terhapus, hanya dilepas dari akun ini
        Trade::where('funded_account_id', $fundedAccount->id)->update(['funded_account_id' => null]);

        $fundedAccount->delete();

        return back()->with('sukses', 'Akun funded dihapus.');
    }
}