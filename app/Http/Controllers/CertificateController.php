<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    private function aturan(): array
    {
        return [
            'judul' => ['required', 'string', 'max:150'],
            'penerbit' => ['required', 'string', 'max:100'],
            'tanggal' => ['nullable', 'date', 'before_or_equal:today'],
            'tautan' => ['nullable', 'url:http,https', 'max:255'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    private function urut()
    {
        return Certificate::orderByRaw('tanggal is null')
            ->orderBy('tanggal', 'desc')
            ->latest()
            ->get();
    }

    public function index()
    {
        return view('sertifikat', ['certificates' => $this->urut()]);
    }

    public function create()
    {
        return view('admin-sertifikat', ['certificates' => $this->urut()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('sertifikat', 'public');
        } else {
            unset($data['gambar']);
        }

        Certificate::create($data);

        return redirect('/admin/sertifikat')->with('sukses', 'Sertifikat berhasil ditambahkan.');
    }

    public function edit(Certificate $certificate)
    {
        return view('edit-sertifikat', ['certificate' => $certificate]);
    }

    public function update(Request $request, Certificate $certificate)
    {
        $data = $request->validate($this->aturan());

        if ($request->hasFile('gambar')) {
            if ($certificate->gambar) {
                Storage::disk('public')->delete($certificate->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('sertifikat', 'public');
        } else {
            unset($data['gambar']); // tidak mengunggah baru = gambar lama tetap dipakai
        }

        $certificate->update($data);

        return redirect('/admin/sertifikat')->with('sukses', 'Sertifikat diperbarui.');
    }

    public function destroy(Certificate $certificate)
    {
        if ($certificate->gambar) {
            Storage::disk('public')->delete($certificate->gambar);
        }

        $certificate->delete();

        return back()->with('sukses', 'Sertifikat dihapus.');
    }
}