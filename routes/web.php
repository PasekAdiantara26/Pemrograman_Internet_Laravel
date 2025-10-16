<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', fn() => redirect()->route('mahasiswa.index'));
Route::resource('mahasiswa', MahasiswaController::class);
