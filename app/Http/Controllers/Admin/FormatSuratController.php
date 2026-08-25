<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FormatSurat;
use App\Models\KategoriSurat;
use Illuminate\Http\Request;

class FormatSuratController extends Controller
{
    public function index()
    {
        $formatSurats = FormatSurat::with('kategoriSurat')->latest()->get();

        return view(
            'admin.format-surat.index',
            compact('formatSurats')
        );
    }

    public function create()
    {
        $kategoriSurats = KategoriSurat::all();

        return view(
            'admin.format-surat.create',
            compact('kategoriSurats')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_surat_id' => 'required|exists:kategori_surats,id',
            'nama' => 'required|string|max:255',
            'file_template' => 'required|file|mimes:docx,doc,pdf|max:10240',
        ]);

        $file = $request->file('file_template');
        $filename = time() . '_' . preg_replace('/\s+/', '-', strtolower($file->getClientOriginalName()));
        $path = $file->storeAs('format-surat', $filename, 'public');

        FormatSurat::create([
            'kategori_surat_id' => $validated['kategori_surat_id'],
            'nama_format' => $validated['nama'],
            'file_template' => $path,
        ]);

        return redirect()
            ->route('admin.format-surat.index')
            ->with('success', 'Format surat berhasil ditambahkan.');
    }

    public function show(FormatSurat $formatSurat)
    {
        //
    }

    public function edit(FormatSurat $formatSurat)
    {
        $kategoriSurats = KategoriSurat::all();

        return view(
            'admin.format-surat.edit',
            compact('formatSurat', 'kategoriSurats')
        );
    }

    public function update(Request $request, FormatSurat $formatSurat)
    {
        $validated = $request->validate([
            'kategori_surat_id' => 'required|exists:kategori_surats,id',
            'nama' => 'required|string|max:255',
            'file_template' => 'nullable|file|mimes:docx,doc,pdf|max:10240',
        ]);

        $data = [
            'kategori_surat_id' => $validated['kategori_surat_id'],
            'nama_format' => $validated['nama'],
        ];

        if ($request->hasFile('file_template')) {
            $oldPath = storage_path('app/public/' . $formatSurat->file_template);
            if ($formatSurat->file_template && file_exists($oldPath)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($formatSurat->file_template);
            }

            $file = $request->file('file_template');
            $filename = time() . '_' . preg_replace('/\s+/', '-', strtolower($file->getClientOriginalName()));
            $data['file_template'] = $file->storeAs('format-surat', $filename, 'public');
        }

        $formatSurat->update($data);

        return redirect()
            ->route('admin.format-surat.index')
            ->with('success', 'Format surat berhasil diperbarui.');
    }

    public function destroy(FormatSurat $formatSurat)
    {
        if ($formatSurat->file_template) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($formatSurat->file_template);
        }

        $formatSurat->delete();

        return redirect()
            ->route('admin.format-surat.index')
            ->with('success', 'Format surat berhasil dihapus.');
    }
}