<?php

use App\Http\Controllers\EmiProcessController;
use App\Http\Controllers\GetEmiDataController;
use App\Http\Controllers\LoanDetailController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::controller(LoginController::class)->group(function (): void {
    Route::get('/login', 'index')->name('login');
    Route::post('/login', 'store')->name('login.store');
    Route::post('/logout', 'destroy')->name('login.destroy');
});

Route::middleware('auth')->group(function (): void {
    Route::resource('loan-details', LoanDetailController::class);
    Route::post('process-emi', [EmiProcessController::class, '__invoke'])->name('process-emi');
    Route::get('emi-data', [GetEmiDataController::class, '__invoke'])->name('emi-data');
});
