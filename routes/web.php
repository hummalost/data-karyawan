<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EmployeeController::class, 'dashboard'])->name('dashboard');
Route::resource('employees', EmployeeController::class);