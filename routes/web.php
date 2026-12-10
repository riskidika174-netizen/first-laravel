<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PegawaiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
  Route::get('/', [PegawaiController::class, 'index']);
});

Route::get('/pegawai', [PegawaiController::class, 'index'])
    ->name('pegawai.index');

Route::get('/pegawai/{id}/edit', [PegawaiController::class, 'edit'])
    ->name('pegawai.edit');

Route::put('/pegawai/{id}', [PegawaiController::class, 'update'])
    ->name('pegawai.update');

Route::delete('/pegawai/{id}', [PegawaiController::class, 'destroy'])
    ->name('pegawai.destroy');

Route::group(['prefix' => 'latihan'], function () {
    // Daftar & Pencarian Mahasiswa
    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
        ->name('mahasiswa.index');

    // Form Tambah & Proses Simpan
    Route::get('/mahasiswa/create', [MahasiswaController::class, 'create'])
        ->name('mahasiswa.create');
    Route::post('/mahasiswa/store', [MahasiswaController::class, 'store'])
        ->name('mahasiswa.store');

    // Form Edit & Proses Update
    Route::get('/mahasiswa/{id}/edit', [MahasiswaController::class, 'edit'])
        ->name('mahasiswa.edit');
    Route::post('/mahasiswa/{id}/update', [MahasiswaController::class, 'update'])
        ->name('mahasiswa.update');

    // Soft Delete, Trash, Restore & Force Delete
    Route::get('/mahasiswa/{id}/delete', [MahasiswaController::class, 'delete'])
        ->name('mahasiswa.delete');
    Route::get('/mahasiswa/trash', [MahasiswaController::class, 'trash'])
        ->name('mahasiswa.trash');
    Route::get('/mahasiswa/{id}/restore', [MahasiswaController::class, 'restore'])
        ->name('mahasiswa.restore');
    Route::get('/mahasiswa/{id}/force-delete', [MahasiswaController::class, 'forceDelete'])
        ->name('mahasiswa.forceDelete');
});
