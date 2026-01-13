<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorExaminationController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\PharmacistController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(['role:dokter'])->prefix('doctor')->name('doctor.')->group(function () {
        Route::get('/create', [DoctorExaminationController::class, 'create'])->name('create');
        Route::post('/store', [DoctorExaminationController::class, 'store'])->name('store');
        Route::get('/edit/{examination}', [DoctorExaminationController::class, 'edit'])->name('edit');
        Route::put('/update/{examination}', [DoctorExaminationController::class, 'update'])->name('update');

        Route::get('/history', [DoctorExaminationController::class, 'history'])->name('history');
    });

    Route::middleware(['role:apoteker'])->prefix('pharmacist')->name('pharmacist.')->group(function () {
        Route::get('/queue', [PharmacistController::class, 'index'])->name('index');
        Route::patch('/serve/{examination}', [PharmacistController::class, 'markAsServed'])->name('serve');

        Route::get('/print/{examination}', [PharmacistController::class, 'printInvoice'])->name('print');
    });

    Route::middleware(['role:superadmin'])->group(function () {
        Route::resource('users', UserController::class);
    });

    Route::get('/medicines', [MedicineController::class, 'index'])->name('medicines.index');
    Route::get('/medicines/{id}/prices', [MedicineController::class, 'getPrices'])->name('medicines.prices');

    Route::get('/users/{user}/logs', [UserController::class, 'logs'])->name('users.logs');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
