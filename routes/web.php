<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

// Landing page
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Hanya untuk yang BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

// Hanya untuk yang SUDAH login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // CRUD karyawan: /karyawan, /karyawan/create, /karyawan/{id}, /karyawan/{id}/edit
    Route::resource('karyawan', EmployeeController::class)
        ->parameters(['karyawan' => 'employee'])
        ->names('employees');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});