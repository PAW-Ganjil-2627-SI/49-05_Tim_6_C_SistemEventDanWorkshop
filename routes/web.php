<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SpeakerController;
use App\Http\Controllers\TiketController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
<<<<<<< HEAD
use App\Http\Controllers\KursController;
=======
use App\Http\Controllers\SpeakerExternalController;

Route::get('/external', [SpeakerExternalController::class, 'index']);
>>>>>>> e7df9a731877d0843069bab1dc9372716d77f547

// Publik: boleh dibuka tanpa login (melihat daftar speaker & tiket)
Route::get('/', [SpeakerController::class, 'index'])->name('home');
Route::get('/daftar-speaker', [SpeakerController::class, 'index'])->name('speaker.index');
Route::get('/tiket', [TiketController::class, 'daftar'])->name('tiket.daftar');

Route::get('/tes-koneksi', function () {
    try {
        DB::connection()->getPdo();
        return 'DB berhasil connect!';
    } catch (\Exception $e) {
        return 'DB gagal connect: ' . $e->getMessage();
    }
})->withoutMiddleware('web');

// Hanya untuk yang BELUM login (halaman login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

// Hanya untuk yang SUDAH login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dibatasi berdasarkan peran & Policy (admin & panitia: tambah & edit/update speaker)
    Route::middleware('role:admin,panitia')->group(function () {
        Route::get('/tambah-speaker', [SpeakerController::class, 'create'])
            ->can('create', \App\Models\Speaker::class)
            ->name('speaker.create');
        Route::post('/tambah-speaker', [SpeakerController::class, 'store'])
            ->can('create', \App\Models\Speaker::class)
            ->name('speaker.store');

        Route::get('/edit-speaker/{speaker}', [SpeakerController::class, 'edit'])
            ->can('update', 'speaker')
            ->name('speaker.edit');
        Route::put('/update-speaker/{speaker}', [SpeakerController::class, 'update'])
            ->can('update', 'speaker')
            ->name('speaker.update');
    });

    // Khusus admin: hapus data speaker
    Route::delete('/hapus-speaker/{speaker}', [SpeakerController::class, 'destroy'])
        ->can('delete', 'speaker')
        ->name('speaker.destroy')
        ->middleware('role:admin');

    // Dibatasi berdasarkan peran & Policy (admin & petugas: kelola tiket)
    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/tiket/tambah', [TiketController::class, 'index'])->name('tiket.index');
        Route::post('/tiket', [TiketController::class, 'store'])->name('tiket.store');

        Route::get('/tiket/{tiket}/edit', [TiketController::class, 'edit'])
            ->name('tiket.edit')
            ->can('update', 'tiket');

        Route::put('/tiket/{id}', [TiketController::class, 'update'])->name('tiket.update');

        Route::delete('/tiket/{id}', [TiketController::class, 'destroy'])
            ->name('tiket.destroy')
            ->can('hapus-tiket');

        Route::get('/kurs', [KursController::class, 'index']);
    });
});
