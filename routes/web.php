<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\JadwalController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerPage']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth.custom');

/*
|--------------------------------------------------------------------------
| ADMIN-ONLY CRUD
|--------------------------------------------------------------------------
*/
Route::middleware(['auth.custom', 'role:admin'])->group(function () {
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('jurusan', JurusanController::class);
    Route::resource('matakuliah', MatakuliahController::class);
    Route::resource('dosen', DosenController::class);
    Route::resource('jadwal', JadwalController::class);
    // Kelola Pengguna (users)
    Route::resource('users', App\Http\Controllers\UserController::class);
});

/*
|--------------------------------------------------------------------------
| MAHASISWA-ONLY
|--------------------------------------------------------------------------
*/
Route::middleware(['auth.custom', 'role:mahasiswa'])->group(function () {
    Route::resource('krs', App\Http\Controllers\KrsController::class);
});

/*
|--------------------------------------------------------------------------
| PROFILE (both roles)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth.custom', 'role:admin|mahasiswa'])->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| Fallback
|--------------------------------------------------------------------------
*/
// Redirect not found routes to welcome page
Route::fallback(function () {
    return view('welcome');
});
