<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TaskController;

// Public routes
Route::get('/', function () {
    return redirect()->route('login');
});
Auth::routes();

// All routes that require login
Route::middleware(['auth'])->group(function () {

    // Redirect /home to the main tasks dashboard
    Route::get('/home', function () {
        return redirect()->route('tasks.index');
    })->name('home');

    // Custom Task Routes
    Route::get('/tasks/completed', [TaskController::class, 'completedIndex'])->name('tasks.completed');
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');

    // NEW ROUTE: For archiving tasks
    Route::patch('/tasks/{task}/archive', [TaskController::class, 'archive'])->name('tasks.archive');

    // Main resource route for Tasks
    Route::resource('tasks', TaskController::class);

    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::patch('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.updateProfile');
    Route::patch('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.updatePassword');
});
