<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Handle employees
Route::resource('/employees', EmployeeController::class);

// Handle tasks
Route::resource('/tasks', TaskController::class);
Route::get('/tasks/{task}/done', [TaskController::class, 'done'])->name('tasks.done');
Route::get('/tasks/{task}/pending', [TaskController::class, 'pending'])->name('tasks.pending');

// Handle profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
