<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// Panggil semua Controller SIMPAN milikmu
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\CommitteeController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EvaluationController;

// 1. Ubah halaman utama agar otomatis melempar user ke halaman Login
Route::get('/', function () {
    return redirect()->route('login');
});

// 2. Rute Aplikasi SIMPAN (Hanya bisa diakses jika sudah login)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Gunakan Dashboard SIMPAN buatanmu (menggantikan bawaan Breeze)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // CRUD Routing untuk Modul SIMPAN
    Route::resource('activity', ActivityController::class);
    Route::resource('committee', CommitteeController::class);
    Route::resource('task', TaskController::class);
    Route::resource('document', DocumentController::class)->except(['edit', 'update']);
    Route::resource('evaluation', EvaluationController::class);
});

// 3. Rute Profil bawaan Breeze (Biarkan saja, ini berguna kalau kamu ingin buat fitur ganti password nanti)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 4. Rute Autentikasi dari Breeze (Wajib agar login/register berfungsi)
require __DIR__.'/auth.php';