<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\PengaduanController as SiswaPengaduanController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PengaduanManagementController;

// Welcome Page
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif (auth()->user()->isSiswa()) {
            return redirect()->route('siswa.dashboard');
        }
    }
    return view('welcome');
})->name('welcome');

// Redirect after Breeze login based on role
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } elseif (auth()->user()->isSiswa()) {
        return redirect()->route('siswa.dashboard');
    }
    return redirect()->route('welcome');
})->middleware(['auth', 'verified'])->name('dashboard');

// ==================== SISWA ROUTES ====================

Route::prefix('siswa')->name('siswa.')->middleware(['auth', 'siswa'])->group(function () {
    Route::get('dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');
    
    Route::prefix('pengaduan')->name('pengaduan.')->group(function () {
        Route::get('/', [SiswaPengaduanController::class, 'index'])->name('index');
        Route::get('create', [SiswaPengaduanController::class, 'create'])->name('create');
        Route::post('/', [SiswaPengaduanController::class, 'store'])->name('store');
        Route::get('{id}', [SiswaPengaduanController::class, 'show'])->name('show');
        Route::get('{id}/edit', [SiswaPengaduanController::class, 'edit'])->name('edit');
        Route::put('{id}', [SiswaPengaduanController::class, 'update'])->name('update');
        Route::delete('{id}', [SiswaPengaduanController::class, 'destroy'])->name('destroy');
        Route::delete('foto/{id}', [SiswaPengaduanController::class, 'deletePhoto'])->name('foto.delete');
    });
});

// ==================== ADMIN ROUTES ====================

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    Route::prefix('pengaduan')->name('pengaduan.')->group(function () {
        Route::get('/', [PengaduanManagementController::class, 'index'])->name('index');
        Route::get('{id}', [PengaduanManagementController::class, 'show'])->name('show');
        Route::get('{id}/edit', [PengaduanManagementController::class, 'edit'])->name('edit');
        Route::put('{id}', [PengaduanManagementController::class, 'update'])->name('update');
        Route::patch('{id}/status', [PengaduanManagementController::class, 'updateStatus'])->name('update-status');
        Route::post('bulk-update', [PengaduanManagementController::class, 'bulkUpdate'])->name('bulk-update');
    });
});

// Breeze authentication routes
require __DIR__.'/auth.php';