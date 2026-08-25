<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::with('user')->latest()->get();

        return view('admin.mahasiswa.index', compact('mahasiswas'));
    }

    public function create()
    {
        return view('admin.mahasiswa.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'nim' => 'required|string|unique:mahasiswas,nim',
            'prodi' => 'required|in:Teknik Informatika,Sistem Informasi',
            'angkatan' => 'required|digits:4|integer|min:2000|max:' . (date('Y') + 1),
            'email' => 'required|email|unique:users,email',
        ], [
            'nim.unique' => 'NIM sudah terdaftar.',
            'nim.required' => 'NIM wajib diisi.',
            'prodi.required' => 'Program studi wajib dipilih.',
            'prodi.in' => 'Program studi tidak valid.',
            'angkatan.min' => 'Tahun angkatan minimal 2000.',
            'angkatan.max' => 'Tahun angkatan maksimal ' . (date('Y') + 1) . '.',
            'email.unique' => 'Email sudah terdaftar.',
        ]);

        $prefix = $validated['prodi'] === 'Teknik Informatika' ? '12' : '32';
        if (!str_starts_with($validated['nim'], $prefix)) {
            return back()->withErrors([
                'nim' => 'NIM untuk "' . $validated['prodi'] . '" harus awalan ' . $prefix . '.',
            ])->withInput();
        }

        $defaultPassword = 'password';

        $user = User::create([
            'name' => $validated['nama'],
            'email' => $validated['email'],
            'password' => Hash::make($defaultPassword),
            'role' => 'mahasiswa',
        ]);

        Mahasiswa::create([
            'user_id' => $user->id,
            'nim' => $validated['nim'],
            'nama' => $validated['nama'],
            'prodi' => $validated['prodi'],
            'angkatan' => $validated['angkatan'],
        ]);

        return redirect()
            ->route('admin.mahasiswa.index')
            ->with('success', 'Akun mahasiswa berhasil dibuat. Password default: ' . $defaultPassword);
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load('user');

        return view('admin.mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'nim' => 'required|string|unique:mahasiswas,nim,' . $mahasiswa->id,
            'prodi' => 'required|in:Teknik Informatika,Sistem Informasi',
            'angkatan' => 'required|digits:4|integer|min:2000|max:' . (date('Y') + 1),
            'email' => 'required|email|unique:users,email,' . $mahasiswa->user_id,
        ], [
            'nim.unique' => 'NIM sudah terdaftar.',
            'prodi.in' => 'Program studi tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
        ]);

        $prefix = $validated['prodi'] === 'Teknik Informatika' ? '12' : '32';
        if (!str_starts_with($validated['nim'], $prefix)) {
            return back()->withErrors([
                'nim' => 'NIM untuk "' . $validated['prodi'] . '" harus awalan ' . $prefix . '.',
            ])->withInput();
        }

        $mahasiswa->update([
            'nim' => $validated['nim'],
            'nama' => $validated['nama'],
            'prodi' => $validated['prodi'],
            'angkatan' => $validated['angkatan'],
        ]);

        $mahasiswa->user->update([
            'name' => $validated['nama'],
            'email' => $validated['email'],
        ]);

        return redirect()
            ->route('admin.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->user->delete();
        $mahasiswa->delete();

        return redirect()
            ->route('admin.mahasiswa.index')
            ->with('success', 'Akun mahasiswa berhasil dihapus.');
    }

    public function resetPassword(Mahasiswa $mahasiswa)
    {
        $mahasiswa->user->update([
            'password' => Hash::make('password'),
        ]);

        return back()
            ->with('success', 'Password berhasil direset ke "password".');
    }
}
