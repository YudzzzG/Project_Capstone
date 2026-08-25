<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\PengajuanSurat;
use App\Models\KategoriSurat;
use App\Models\RiwayatStatusPengajuan;
use App\Models\DokumenPengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PengajuanSuratController extends Controller
{
    public function index()
    {
        $mahasiswa = auth()->user()->mahasiswa;

        if (!$mahasiswa) {
            abort(403, 'Data mahasiswa tidak ditemukan.');
        }

        $pengajuanSurats = PengajuanSurat::with('kategoriSurat')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest()
            ->get();

        return view(
            'mahasiswa.pengajuan-surat.index',
            compact('pengajuanSurats')
        );
    }

    public function create()
    {
        $kategoriSurats = KategoriSurat::where('status', 'aktif')->get();

        return view(
            'mahasiswa.pengajuan-surat.create',
            compact('kategoriSurats')
        );
    }

    public function store(Request $request)
    {
        // Validasi kategori surat
        $request->validate([
            'kategori_surat_id' => [
                'required',
                'exists:kategori_surats,id',
            ],
        ]);

        // Ambil data mahasiswa yang sedang login
        $mahasiswa = auth()->user()->mahasiswa;

        if (!$mahasiswa) {
            abort(403, 'Data mahasiswa tidak ditemukan.');
        }

        // Ambil kategori beserta persyaratannya
        $kategoriSurat = KategoriSurat::with('persyaratanSurats')
            ->findOrFail($request->kategori_surat_id);

        // Membuat aturan validasi dokumen berdasarkan
        // persyaratan yang ada di database
        $rules = [];

        foreach ($kategoriSurat->persyaratanSurats as $persyaratan) {

            $field = 'dokumen.' . $persyaratan->id;

            if ($persyaratan->wajib) {
                $rules[$field] = [
                    'required',
                    'file',
                    'mimes:pdf,jpg,jpeg,png',
                    'max:2048',
                ];
            } else {
                $rules[$field] = [
                    'nullable',
                    'file',
                    'mimes:pdf,jpg,jpeg,png',
                    'max:2048',
                ];
            }
        }

        // Jalankan validasi dokumen
        $request->validate($rules);

        // Generate nomor pengajuan otomatis
        $nomorPengajuan = 'PS-'
            . now()->format('Ymd')
            . '-'
            . strtoupper(Str::random(6));

        // ==================================================
        // 1. BUAT DATA PENGAJUAN SURAT
        // ==================================================

        $pengajuanSurat = PengajuanSurat::create([
            'mahasiswa_id' => $mahasiswa->id,
            'kategori_surat_id' => $kategoriSurat->id,
            'nomor_pengajuan' => $nomorPengajuan,
            'tanggal_pengajuan' => now(),
            'status' => 'menunggu',
            'catatan' => null,
        ]);

        // ==================================================
        // 2. BUAT RIWAYAT STATUS AWAL
        // ==================================================

        RiwayatStatusPengajuan::create([
            'pengajuan_surat_id' => $pengajuanSurat->id,
            'status' => $pengajuanSurat->status,
            'catatan' => $pengajuanSurat->catatan,
            'updated_by' => auth()->id(),
        ]);

        // ==================================================
        // 3. UPLOAD DOKUMEN PERSYARATAN
        // ==================================================

        foreach ($kategoriSurat->persyaratanSurats as $persyaratan) {

            $file = $request->file(
                'dokumen.' . $persyaratan->id
            );

            // Kalau persyaratan tidak wajib dan tidak diupload
            if (!$file) {
                continue;
            }

            // Simpan file
            $path = $file->store(
                'dokumen-pengajuan/' . $pengajuanSurat->id,
                'public'
            );

            // Simpan informasi file ke database
            DokumenPengajuan::create([
                'pengajuan_surat_id' => $pengajuanSurat->id,
                'persyaratan_surat_id' => $persyaratan->id,
                'nama_file' => $file->getClientOriginalName(),
                'path_file' => $path,
            ]);
        }

        // ==================================================
        // 4. KEMBALI KE DAFTAR PENGAJUAN
        // ==================================================

        return redirect()
            ->route('mahasiswa.pengajuan-surat.index')
            ->with(
                'success',
                'Pengajuan surat berhasil dibuat.'
            );
    }

    public function show(PengajuanSurat $pengajuanSurat)
    {
        $mahasiswa = auth()->user()->mahasiswa;

        // Mahasiswa hanya boleh melihat pengajuannya sendiri
        if (
            !$mahasiswa ||
            $pengajuanSurat->mahasiswa_id !== $mahasiswa->id
        ) {
            abort(403);
        }

        // Ambil relasi yang diperlukan
        $pengajuanSurat->load([
            'kategoriSurat',
            'dokumenPengajuans.persyaratanSurat',
            'riwayatStatus.updatedBy',
        ]);

        return view(
            'mahasiswa.pengajuan-surat.show',
            compact('pengajuanSurat')
        );
    }

    public function getPersyaratan($kategoriSuratId)
    {
        $kategoriSurat = KategoriSurat::with('persyaratanSurats')
            ->findOrFail($kategoriSuratId);

        return response()->json(
            $kategoriSurat->persyaratanSurats
        );
    }

    public function cancel(PengajuanSurat $pengajuanSurat)
    {
        $mahasiswa = auth()->user()->mahasiswa;

        if (!$mahasiswa || $pengajuanSurat->mahasiswa_id !== $mahasiswa->id) {
            abort(403);
        }

        if (!in_array($pengajuanSurat->status, ['menunggu', 'diterima'])) {
            return back()->with('error', 'Pengajuan tidak bisa dibatalkan.');
        }

        $pengajuanSurat->update(['status' => 'dibatalkan']);

        RiwayatStatusPengajuan::create([
            'pengajuan_surat_id' => $pengajuanSurat->id,
            'status' => 'dibatalkan',
            'catatan' => 'Dibatalkan oleh mahasiswa.',
            'updated_by' => auth()->id(),
        ]);

        return redirect()
            ->route('mahasiswa.pengajuan-surat.index')
            ->with('success', 'Pengajuan berhasil dibatalkan.');
    }
}