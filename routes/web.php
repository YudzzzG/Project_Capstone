<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KategoriSuratController;
use App\Http\Controllers\Admin\PersyaratanSuratController;
use App\Http\Controllers\Admin\FormatSuratController;
use App\Http\Controllers\Admin\PengajuanSuratController as AdminPengajuanSuratController;
use App\Http\Controllers\Admin\MahasiswaController as AdminMahasiswaController;

use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\PengajuanSuratController as MahasiswaPengajuanSuratController;

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    if (auth()->check()) {

        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('mahasiswa.dashboard');
    }

    return redirect()->route('login');
});


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [
            AdminDashboardController::class,
            'index'
        ])->name('dashboard');


        // CRUD Kategori Surat
        Route::resource(
            'kategori-surat',
            KategoriSuratController::class
        );


        // CRUD Persyaratan Surat
        Route::resource(
            'persyaratan-surat',
            PersyaratanSuratController::class
        );


        // CRUD Format Surat
        Route::resource(
            'format-surat',
            FormatSuratController::class
        );


        // Pengajuan Surat
        // Admin hanya melihat dan mengubah status
        Route::resource(
            'pengajuan-surat',
            AdminPengajuanSuratController::class
        )->only([
            'index',
            'show',
            'update',
        ]);

        // CRUD Mahasiswa
        Route::resource(
            'mahasiswa',
            AdminMahasiswaController::class
        )->except(['show']);

        Route::post(
            '/mahasiswa/{mahasiswa}/reset-password',
            [AdminMahasiswaController::class, 'resetPassword']
        )->name('mahasiswa.reset-password');
    });


/*
|--------------------------------------------------------------------------
| MAHASISWA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {

        // Dashboard Mahasiswa
        Route::get('/dashboard', [
            MahasiswaDashboardController::class,
            'index'
        ])->name('dashboard');


        // Pengajuan Surat Mahasiswa
        Route::resource(
            'pengajuan-surat',
            MahasiswaPengajuanSuratController::class
        )->only([
            'index',
            'create',
            'store',
            'show',
        ]);

        Route::post(
            '/pengajuan-surat/{pengajuanSurat}/cancel',
            [MahasiswaPengajuanSuratController::class, 'cancel']
        )->name('pengajuan-surat.cancel');


        // Mengambil persyaratan berdasarkan kategori surat
        Route::get(
            '/pengajuan-surat/persyaratan/{kategoriSuratId}',
            [
                MahasiswaPengajuanSuratController::class,
                'getPersyaratan'
            ]
        )->name('pengajuan-surat.persyaratan');
    });


/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [
        ProfileController::class,
        'edit'
    ])->name('profile.edit');


    Route::patch('/profile', [
        ProfileController::class,
        'update'
    ])->name('profile.update');


    Route::delete('/profile', [
        ProfileController::class,
        'destroy'
    ])->name('profile.destroy');


    Route::put('/profile/foto', [
        ProfileController::class,
        'updateFoto'
    ])->name('profile.updateFoto');
});


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';