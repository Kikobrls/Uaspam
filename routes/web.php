<?php

use App\Http\Controllers\PayslipController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/salaries/{salary}/payslip', PayslipController::class)
    ->middleware('auth')
    ->name('salaries.payslip');
