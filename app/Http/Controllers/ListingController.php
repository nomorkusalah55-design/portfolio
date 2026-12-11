<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ListingController extends Controller
{
    private function urut()
    {
        return Listing::orderByRaw("status = 'terjual'")->latest()->get();
    }

    private function aturan(?int $abaikanId = null): array
    {
        return [
            'username' => [
                'required', 'string', 'max:30', 'regex:/^[A-Za-z0-9._]+$/',
                Rule::unique('listings', 'username')->ignore($abaikanId),
            ],
            'niche' => ['nullable', 'string', 'max:50'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'pengikut' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'mengikuti' => ['required', 'integer', 'min:0', 'max:1000000'],
            'postingan' => ['required', 'integer', 'min:0', 'max:1000000'],
            'harga_usd' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ];
    }

    private function rapikanUsername(Request $request): void
    {
        $request->merge([
            'username' => ltrim(trim((string) $request->input('username')), '@'),
        ]);
    }

    public function index()
    {
        return view('akun', ['listings' => $this->urut()]);
    }

    public function create()
    {
        return view('admin-akun', ['listings' => $this->urut()]);
    }

    public function store(Request $request)
    {
        $this->rapikanUsername($request);
        $data = $request->validate($this->aturan());

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatar', 'public');
        }

        Listing::create($data);

        return redirect('/admin/akun')->with('sukses', 'Akun berhasil ditambahkan.');
    }

    public function edit(Listing $listing)
    {
        return view('edit-akun', ['listing' => $listing]);
    }

    public function update(Request $request, Listing $listing)
    {
        $this->rapikanUsername($request);
        $data = $request->validate($this->aturan($listing->id));

        if ($request->hasFile('avatar')) {
            if ($listing->avatar) {
                Storage::disk('public')->delete($listing->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatar', 'public');
        } else {
            unset($data['avatar']); // tidak mengunggah baru = foto lama tetap dipakai
        }

        $listing->update($data);

        return redirect('/admin/akun')->with('sukses', 'Akun diperbarui.');
    }

    public function toggle(Listing $listing)
    {
        $listing->update([
            'status' => $listing->status === 'tersedia' ? 'terjual' : 'tersedia',
        ]);

        return back()->with('sukses', 'Status diperbarui.');
    }

    public function destroy(Listing $listing)
    {
        if ($listing->avatar) {
            Storage::disk('public')->delete($listing->avatar);
        }

        $listing->delete();

        return back()->with('sukses', 'Akun dihapus dari daftar.');
    }
}