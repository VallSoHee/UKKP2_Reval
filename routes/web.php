<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\PengaduanController as AdminPengaduanController;
use App\Http\Controllers\Admin\PetugasController as AdminPetugasController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\Petugas\CustomerController;
use App\Http\Controllers\Petugas\PengaduanController as PetugasPengaduanController;
use App\Http\Controllers\Petugas\PetugasUserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();

        return match (true) {
            $user->isAdmin() => redirect()->route('admin.pengaduan.index'),
            $user->isPetugas() => redirect()->route('petugas.pengaduan.index'),
            default => redirect()->route('pengaduan.index'),
        };
    }

    return redirect()->route('login');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

// Customer only routes: pengaduan pelanggan (fitur dari serkom)
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::resource('pengaduan', PengaduanController::class)->except(['edit', 'update']);
});

// Admin only routes (fitur dari serkom)
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('admins', AdminController::class)->except(['show']);
        Route::resource('users', AdminUserController::class)->except(['show']);
        Route::resource('petugas', AdminPetugasController::class)->except(['show']);

        Route::get('/pengaduan', [AdminPengaduanController::class, 'index'])->name('pengaduan.index');
        Route::get('/pengaduan/{pengaduan}', [AdminPengaduanController::class, 'show'])->name('pengaduan.show');
        Route::put('/pengaduan/{pengaduan}', [AdminPengaduanController::class, 'update'])->name('pengaduan.update');
    });

// Petugas only routes (fitur dari serkom)
Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {
        Route::get('/petugas', [PetugasUserController::class, 'index'])->name('petugas.index');

        Route::resource('customers', CustomerController::class)->except(['show']);

        Route::get('/pengaduan', [PetugasPengaduanController::class, 'index'])->name('pengaduan.index');
        Route::get('/pengaduan/{pengaduan}', [PetugasPengaduanController::class, 'show'])->name('pengaduan.show');
        Route::put('/pengaduan/{pengaduan}', [PetugasPengaduanController::class, 'update'])->name('pengaduan.update');
    });

require __DIR__.'/settings.php';
