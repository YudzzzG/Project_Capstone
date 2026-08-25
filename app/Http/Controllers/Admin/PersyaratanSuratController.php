<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\PersyaratanSuratController;
use App\Models\PersyaratanSurat;
use App\Models\KategoriSurat;
use Illuminate\Http\Request;

class PersyaratanSuratController extends Controller
{
    public function index()
    {
        $persyaratanSurats = PersyaratanSurat::with('kategoriSurat')->latest()->get();

        return view('admin.persyaratan-surat.index', compact('persyaratanSurats'));
    }

    public function create()
    {
        $kategoriSurats = KategoriSurat::all();

        return view('admin.persyaratan-surat.create', compact('kategoriSurats'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'kategori_surat_id' => 'required|exists:kategori_surats,id',
        'nama' => 'required|string|max:255',
        'keterangan' => 'nullable|string',
        'wajib' => 'boolean',
    ]);

    PersyaratanSurat::create($validated);

    return redirect()
        ->route('admin.persyaratan-surat.index')
        ->with('success', 'Persyaratan surat berhasil ditambahkan.');
}

    public function show(PersyaratanSurat $persyaratanSurat)
    {
        //
    }

    public function edit(PersyaratanSurat $persyaratanSurat)
    {
        $kategoriSurats = KategoriSurat::all();

        return view(
            'admin.persyaratan-surat.edit',
            compact('persyaratanSurat', 'kategoriSurats')
        );
    }

    public function update(Request $request, PersyaratanSurat $persyaratanSurat)
{
    $validated = $request->validate([
        'kategori_surat_id' => 'required|exists:kategori_surats,id',
        'nama' => 'required|string|max:255',
        'keterangan' => 'nullable|string',
        'wajib' => 'boolean',
    ]);

    $persyaratanSurat->update($validated);

    return redirect()
        ->route('admin.persyaratan-surat.index')
        ->with('success', 'Persyaratan surat berhasil diperbarui.');
}

   public function destroy(PersyaratanSurat $persyaratanSurat)
{
    $persyaratanSurat->delete();

    return redirect()
        ->route('admin.persyaratan-surat.index')
        ->with('success', 'Persyaratan surat berhasil dihapus.');
}
}