<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\FakultasController;
use App\Http\Controllers\ProdiController;

// Saat buka halaman utama, arahkan langsung ke daftar mahasiswa
Route::get('/', fn() => redirect()->route('mahasiswa.index'));

// CRUD Mahasiswa
Route::resource('mahasiswa', MahasiswaController::class);

// CRUD Fakultas
Route::resource('fakultas', FakultasController::class);

// CRUD Prodi
Route::resource('prodi', ProdiController::class);

