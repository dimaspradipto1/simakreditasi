<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FakultasController;
use App\Http\Controllers\KerjaSamaController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramStudiController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\VisiMisiController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::controller(AuthController::class)->group(function () {
    Route::get('/', 'login')->name('login');
    Route::post('/login', 'loginProcess')->name('login.process');
    Route::get('/logout', 'logout')->name('logout');
});

Route::middleware(['auth', 'checkrole'])->group(function () {
    Route::get('/menu', [MenuController::class, 'index'])->name('menu');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', UsersController::class);
    Route::put('/users/{user}/password', [UsersController::class, 'updatePassword'])->name('users.password.update');
    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::resource('/fakultas', FakultasController::class);
    Route::resource('/programstudi', ProgramStudiController::class);
    Route::post('/programstudi/{id}/logo', [ProgramStudiController::class, 'updateLogo'])->name('programstudi.updateLogo');
    Route::resource('/visimisi', VisiMisiController::class);
    Route::resource('/kerjasama', KerjaSamaController::class);
});
