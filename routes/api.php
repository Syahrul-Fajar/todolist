<?php
// di dalam routes/api.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

// ... (rute API lain jika ada)

// Route untuk menangani semua aksi massal, dilindungi oleh autentikasi API
Route::post('/tasks/bulk-update', [TaskController::class, 'bulkUpdate'])->middleware('auth:sanctum');
