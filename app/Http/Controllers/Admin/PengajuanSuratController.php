<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanSurat;
use App\Models\RiwayatStatusPengajuan;
use Illuminate\Http\Request;

class PengajuanSuratController extends Controller
{
    public function index()
    {
        $pengajuanSurats = PengajuanSurat::with([
            'mahasiswa',
            'kategoriSurat',
        ])
        ->latest()
        ->get();

        return view(
            'admin.pengajuan-surat.index',
            compact('pengajuanSurats')
        );
    }

    public function create()
    {
        //
    }

    public function store()
    {
        //
    }

    public function show(PengajuanSurat $pengajuanSurat)
{
    $pengajuanSurat->load([
        'mahasiswa',
        'kategoriSurat',
        'dokumenPengajuans.persyaratanSurat',
        'riwayatStatus.updatedBy',
    ]);

    return view(
        'admin.pengajuan-surat.show',
        compact('pengajuanSurat')
    );
}

    public function edit(PengajuanSurat $pengajuanSurat)
    {
        //
    }

    public function update(
    Request $request,
    PengajuanSurat $pengajuanSurat
) {
    $validated = $request->validate([
        'status' => [
            'required',
            'in:menunggu,diterima,diproses,ditolak,dibatalkan,selesai',
        ],
        'catatan_admin' => [
            'nullable',
            'string',
        ],
        'file_surat' => [
            'nullable',
            'file',
            'mimes:pdf,doc,docx',
            'max:10240',
        ],
    ]);

    $data = [
        'status' => $validated['status'],
        'catatan_admin' => $validated['catatan_admin'] ?? null,
    ];

    if ($request->hasFile('file_surat')) {
        $file = $request->file('file_surat');
        $filename = time() . '_' . preg_replace('/\s+/', '-', strtolower($file->getClientOriginalName()));
        $data['file_surat'] = $file->storeAs('surat-keluar', $filename, 'public');
    }

    $pengajuanSurat->update($data);

    RiwayatStatusPengajuan::create([
        'pengajuan_surat_id' => $pengajuanSurat->id,
        'status' => $validated['status'],
        'catatan' => $validated['catatan_admin'] ?? null,
        'updated_by' => auth()->id(),
    ]);

    return redirect()
        ->route(
            'admin.pengajuan-surat.show',
            $pengajuanSurat
        )
        ->with(
            'success',
            'Status pengajuan berhasil diperbarui.'
        );
}

    public function destroy(PengajuanSurat $pengajuanSurat)
    {
        //
    }
}