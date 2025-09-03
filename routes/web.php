<?php
use App\Http\Controllers\MassageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Dashboard\AdminController;
use App\Http\Controllers\Dashboard\UserController;

Route::get('/', function () { return view('welcome'); });

// Rute untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store'])->name("register.store");
    Route::get('login', [LoginController::class, 'create'])->name('login.store');
    Route::post('login', [LoginController::class, 'store'])->name('login');
    Route::get('aboutus', [UserController::class, 'aboutus'])->name('about');
    Route::post('/contact', [MassageController::class, 'store'])->name('contact.store');
});

// Rute untuk yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    // Rute User Biasa
    Route::get('/home', [UserController::class, 'index'])->middleware('role:user')->name('user.dashboard');

    // Rute Admin (dilindungi middleware 'role')
    Route::prefix('admin')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    });
});