<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PayslipController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/salaries/{salary}/payslip', PayslipController::class)
    ->middleware('auth')
    ->name('salaries.payslip');
