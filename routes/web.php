<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CommitteeController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::resource('activity', ActivityController::class);
Route::resource('committee', CommitteeController::class);
Route::resource('task', TaskController::class);
Route::resource('document', App\Http\Controllers\DocumentController::class)->except(['edit', 'update']);
Route::resource('evaluation', EvaluationController::class);
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');