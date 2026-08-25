<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriSurat;
use Illuminate\Http\Request;

class KategoriSuratController extends Controller
{
    public function index()
    {
        $kategoriSurats = KategoriSurat::latest()->get();

        return view('admin.kategori-surat.index', compact('kategoriSurats'));
    }

    public function create()
    {
        return view('admin.kategori-surat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:aktif,tidak_aktif',
        ]);

        KategoriSurat::create($validated);

        return redirect()
            ->route('admin.kategori-surat.index')
            ->with('success', 'Kategori surat berhasil ditambahkan.');
    }

    public function show(KategoriSurat $kategoriSurat)
    {
        //
    }

    public function edit(KategoriSurat $kategoriSurat)
    {
        return view('admin.kategori-surat.edit', compact('kategoriSurat'));
    }

    public function update(Request $request, KategoriSurat $kategoriSurat)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:aktif,tidak_aktif',
        ]);

        $kategoriSurat->update($validated);

        return redirect()
            ->route('admin.kategori-surat.index')
            ->with('success', 'Kategori surat berhasil diperbarui.');
    }

    public function destroy(KategoriSurat $kategoriSurat)
    {
        $kategoriSurat->delete();

        return redirect()
            ->route('admin.kategori-surat.index')
            ->with('success', 'Kategori surat berhasil dihapus.');
    }
}
