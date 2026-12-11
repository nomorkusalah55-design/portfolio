<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    public function index()
    {
        return view('galeri', ['photos' => Photo::latest()->get()]);
    }

    public function create()
    {
        return view('admin-galeri', ['photos' => Photo::latest()->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:500'],
            'foto' => ['required', 'image', 'max:4096'],
        ]);

        $path = $request->file('foto')->store('galeri', 'public');

        Photo::create([
            'judul' => $data['judul'],
            'keterangan' => $data['keterangan'] ?? null,
            'path' => $path,
        ]);

        return redirect('/admin/galeri')->with('sukses', 'Foto berhasil ditambahkan.');
    }

    public function destroy(Photo $photo)
    {
        Storage::disk('public')->delete($photo->path);
        $photo->delete();

        return back()->with('sukses', 'Foto dihapus.');
    }
}