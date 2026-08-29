<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\PengaduanController as AdminPengaduanController;
use App\Http\Controllers\Admin\PetugasController as AdminPetugasController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\Petugas\CustomerController;
use App\Http\Controllers\Petugas\PengaduanController as PetugasPengaduanController;
use App\Http\Controllers\Petugas\PetugasUserController;
use App\Http\Controllers\ProfileController;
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
});

// Guest routes (register & login)
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

// Authenticated routes (semua role)
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Setting profil: tersedia untuk semua role lewat dropdown profil di topbar
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Customer only routes: pengaduan pelanggan (langsung jadi halaman utama setelah login)
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::resource('pengaduan', PengaduanController::class)->except(['edit', 'update']);
});

// Admin only routes
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // CRUD terpisah: data Admin, data User (customer) & data Petugas
        Route::resource('admins', AdminController::class)->except(['show']);
        Route::resource('users', AdminUserController::class)->except(['show']);
        Route::resource('petugas', AdminPetugasController::class)->except(['show']);

        // Pantau & kelola pengaduan yang masuk dari customer
        Route::get('/pengaduan', [AdminPengaduanController::class, 'index'])->name('pengaduan.index');
        Route::get('/pengaduan/{pengaduan}', [AdminPengaduanController::class, 'show'])->name('pengaduan.show');
        Route::put('/pengaduan/{pengaduan}', [AdminPengaduanController::class, 'update'])->name('pengaduan.update');
    });

// Petugas only routes
Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {
        // Read-only: petugas hanya bisa melihat daftar sesama petugas
        Route::get('/petugas', [PetugasUserController::class, 'index'])->name('petugas.index');

        // CRUD penuh untuk data customer
        Route::resource('customers', CustomerController::class)->except(['show']);

        // Pantau & tindak lanjuti pengaduan yang masuk dari customer
        Route::get('/pengaduan', [PetugasPengaduanController::class, 'index'])->name('pengaduan.index');
        Route::get('/pengaduan/{pengaduan}', [PetugasPengaduanController::class, 'show'])->name('pengaduan.show');
        Route::put('/pengaduan/{pengaduan}', [PetugasPengaduanController::class, 'update'])->name('pengaduan.update');
    });
