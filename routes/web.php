<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SheetController;
use App\Http\Controllers\AdminSheetController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 🟢 1. DASHBOARD PUBLIK (Bisa dibuka siapa saja)
Route::get('/', [SheetController::class, 'index'])->name('dashboard');

// 📡 API PENARIK DATA GOOGLE SHEET (Ditambahkan throttle 60 req/menit demi keamanan)
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/sheet-data', [SheetController::class, 'getData'])->name('sheet.data');
    Route::get('/api/sheet-data', [SheetController::class, 'getData'])->name('api.sheet.data');
    Route::get('/api/get-sheet-data', [SheetController::class, 'getData']);
});

// 🔴 2. OTENTIKASI ADMIN (Login & Register)
Route::get('/admin/login', [AdminSheetController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AdminSheetController::class, 'loginProcess'])->name('admin.login.process');
Route::post('/admin/logout', [AdminSheetController::class, 'logout'])->name('admin.logout');

// 📝 REGISTRASI ADMIN BARU
Route::get('/admin/register', [AdminSheetController::class, 'registerForm'])->name('admin.register');
Route::post('/admin/register', [AdminSheetController::class, 'registerProcess'])->name('admin.register.process');

// 🔒 3. PANEL ADMIN KELOLA SHEET (CRUD Lengkap)
Route::prefix('admin')->group(function () {
    Route::get('/sheets', [AdminSheetController::class, 'index'])->name('admin.sheets.index');
    Route::post('/sheets', [AdminSheetController::class, 'store'])->name('admin.sheets.store');
    Route::put('/sheets/{id}', [AdminSheetController::class, 'update'])->name('admin.sheets.update');
    Route::patch('/sheets/{id}/toggle', [AdminSheetController::class, 'toggleStatus'])->name('admin.sheets.toggle');
    Route::delete('/sheets/{id}', [AdminSheetController::class, 'destroy'])->name('admin.sheets.destroy');
});