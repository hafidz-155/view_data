<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SheetController;

// Route untuk menampilkan halaman web
Route::get('/', [SheetController::class, 'index']);

// Route WAJIB untuk AJAX fetch dari JavaScript di Blade
Route::get('/api/sheet-data', [SheetController::class, 'index']);